<?php

namespace App\Services\Warehouse;

use App\Models\BusinessPartner;
use App\Models\CfsInboundReceipt;
use App\Models\CfsStuffingItem;
use App\Models\CfsStuffingPlan;
use App\Models\CfsWarehouse;
use App\Models\CfsWarehouseLocation;
use App\Models\Shipment;
use App\Models\ShipmentEvent;
use App\Services\Sequence\NumberingSequenceService;
use App\Support\Tenancy\TenantContext;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CfsWarehouseService
{
    public function __construct(
        protected NumberingSequenceService $sequenceService
    ) {}

    /**
     * Get or initialize default CFS Warehouse with standard rack/bin layout.
     */
    public function getDefaultWarehouse(?int $companyId = null, ?int $branchId = null): CfsWarehouse
    {
        $companyId = $companyId ?? (TenantContext::getCompanyId() ?: 1);
        $branchId = $branchId ?? (TenantContext::getBranchId() ?: 3);

        $warehouse = CfsWarehouse::firstOrCreate(
            ['company_id' => $companyId, 'warehouse_code' => 'CFS_CATLAI'],
            [
                'branch_id' => $branchId,
                'warehouse_name' => 'Kho CFS Cát Lái - Tổng Công Ty Tân Cảng',
                'warehouse_type' => 'CFS',
                'address' => 'Cổng 1 Cảng Cát Lái, Phường Cát Lái, TP. Thủ Đức, TP. Hồ Chí Minh',
                'customs_sub_department_code' => '02CI',
                'total_capacity_cbm' => 5000.0,
                'total_area_sqm' => 3200.0,
                'status' => 'ACTIVE',
            ]
        );

        // Seed standard rack & bin locations if empty
        if ($warehouse->locations()->count() === 0) {
            $locations = [
                // Zone A (General Cargo)
                ['zone' => 'ZONE_A', 'rack' => 'R01', 'bin' => 'B01', 'code' => 'A-R01-B01', 'cbm' => 35.0],
                ['zone' => 'ZONE_A', 'rack' => 'R01', 'bin' => 'B02', 'code' => 'A-R01-B02', 'cbm' => 35.0],
                ['zone' => 'ZONE_A', 'rack' => 'R02', 'bin' => 'B01', 'code' => 'A-R02-B01', 'cbm' => 40.0],
                ['zone' => 'ZONE_A', 'rack' => 'R02', 'bin' => 'B02', 'code' => 'A-R02-B02', 'cbm' => 40.0],
                // Zone B (E-commerce & High Value)
                ['zone' => 'ZONE_B', 'rack' => 'R01', 'bin' => 'B01', 'code' => 'B-R01-B01', 'cbm' => 25.0],
                ['zone' => 'ZONE_B', 'rack' => 'R01', 'bin' => 'B02', 'code' => 'B-R01-B02', 'cbm' => 25.0],
                ['zone' => 'ZONE_B', 'rack' => 'R02', 'bin' => 'B01', 'code' => 'B-R02-B01', 'cbm' => 30.0],
                // Special Zones
                ['zone' => 'COOL_ZONE', 'rack' => 'C01', 'bin' => 'B01', 'code' => 'C-COOL-01', 'cbm' => 50.0],
                ['zone' => 'HAZMAT', 'rack' => 'H01', 'bin' => 'B01', 'code' => 'H-HAZ-01', 'cbm' => 20.0],
            ];

            foreach ($locations as $loc) {
                CfsWarehouseLocation::create([
                    'warehouse_id' => $warehouse->id,
                    'zone_code' => $loc['zone'],
                    'rack_number' => $loc['rack'],
                    'bin_number' => $loc['bin'],
                    'location_code' => $loc['code'],
                    'max_cbm' => $loc['cbm'],
                    'current_cbm' => 0.0,
                    'is_occupied' => false,
                    'status' => 'AVAILABLE',
                ]);
            }
        }

        return $warehouse;
    }

    /**
     * Create an inbound cargo receipt & physical tally sheet.
     */
    public function createInboundReceipt(array $attributes): CfsInboundReceipt
    {
        $companyId = $attributes['company_id'] ?? (TenantContext::getCompanyId() ?: 1);
        $branchId = $attributes['branch_id'] ?? (TenantContext::getBranchId() ?: 3);

        $warehouse = isset($attributes['warehouse_id'])
            ? CfsWarehouse::findOrFail($attributes['warehouse_id'])
            : $this->getDefaultWarehouse($companyId, $branchId);

        // Generate atomic tally sheet number
        try {
            $tallyNumber = $this->sequenceService->generate('TALLY', $branchId, $companyId);
        } catch (\Throwable) {
            $tallyNumber = 'TLY26-' . str_pad((string) mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
        }

        $receiptDate = isset($attributes['receipt_date']) ? Carbon::parse($attributes['receipt_date']) : Carbon::now();
        $freeDays = (int) ($attributes['free_storage_days'] ?? 5);
        $lastFreeDay = $receiptDate->copy()->addDays($freeDays);

        $locationId = $attributes['warehouse_location_id'] ?? null;
        $locationCodeSnapshot = null;
        if ($locationId) {
            $loc = CfsWarehouseLocation::find($locationId);
            if ($loc) {
                $locationCodeSnapshot = $loc->location_code;
                $vol = (float) ($attributes['volume_cbm'] ?? 0);
                $loc->increment('current_cbm', $vol);
                $loc->update([
                    'is_occupied' => true,
                    'status' => $loc->current_cbm >= $loc->max_cbm ? 'FULL' : 'AVAILABLE',
                ]);
            }
        }

        $receipt = CfsInboundReceipt::create([
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'warehouse_id' => $warehouse->id,
            'shipment_id' => $attributes['shipment_id'] ?? null,
            'customer_id' => $attributes['customer_id'] ?? null,
            'tally_number' => $tallyNumber,
            'receipt_date' => $receiptDate,
            'receipt_type' => $attributes['receipt_type'] ?? 'INBOUND_LCL_EXPORT',
            'hbl_number' => $attributes['hbl_number'] ?? null,
            'mbl_number' => $attributes['mbl_number'] ?? null,
            'shipper_name' => $attributes['shipper_name'] ?? null,
            'consignee_name' => $attributes['consignee_name'] ?? null,
            'commodity_description' => $attributes['commodity_description'] ?? 'Tập kết hàng xuất khẩu kho CFS',
            'package_type' => $attributes['package_type'] ?? 'CARTON',
            'declared_pieces' => (int) ($attributes['declared_pieces'] ?? 0),
            'received_pieces' => (int) ($attributes['received_pieces'] ?? $attributes['declared_pieces'] ?? 0),
            'damaged_pieces' => (int) ($attributes['damaged_pieces'] ?? 0),
            'shortage_pieces' => (int) ($attributes['shortage_pieces'] ?? 0),
            'gross_weight_kg' => (float) ($attributes['gross_weight_kg'] ?? 0),
            'volume_cbm' => (float) ($attributes['volume_cbm'] ?? 0),
            'warehouse_location_id' => $locationId,
            'location_code_snapshot' => $locationCodeSnapshot,
            'free_storage_days' => $freeDays,
            'storage_last_free_day' => $lastFreeDay,
            'daily_storage_rate_per_cbm' => (float) ($attributes['daily_storage_rate_per_cbm'] ?? 25000.0),
            'handling_in_fee' => (float) ($attributes['handling_in_fee'] ?? 150000.0),
            'total_storage_fee' => 0,
            'status' => $locationId ? 'STORED' : 'RECEIVED',
            'tally_clerk_name' => $attributes['tally_clerk_name'] ?? auth()->user()?->name ?? 'Tally Clerk',
            'driver_name' => $attributes['driver_name'] ?? null,
            'truck_plate' => $attributes['truck_plate'] ?? null,
            'condition_remarks' => $attributes['condition_remarks'] ?? 'Hàng nguyên đai nguyên kiện, không móp méo',
            'received_by' => auth()->id(),
        ]);

        // If linked to shipment, record ShipmentEvent
        if ($receipt->shipment_id && $receipt->shipment) {
            ShipmentEvent::create([
                'shipment_id' => $receipt->shipment_id,
                'event_code' => 'CFS_CARGO_RECEIVED',
                'actual_at' => $receipt->receipt_date,
                'event_source' => 'WAREHOUSE_CFS',
                'notes' => "Hàng đã nhập kho CFS ({$warehouse->warehouse_code}): Phiếu Tally {$receipt->tally_number}, SL: {$receipt->received_pieces} kiện, Thể tích: {$receipt->volume_cbm} CBM",
                'recorded_by' => auth()->id(),
            ]);
        }

        return $receipt;
    }

    /**
     * Assign or move cargo to a specific warehouse rack/bin location.
     */
    public function assignLocation(CfsInboundReceipt $receipt, int $locationId): CfsInboundReceipt
    {
        $newLocation = CfsWarehouseLocation::findOrFail($locationId);

        // Deduct from old location if any
        if ($receipt->warehouse_location_id && $receipt->location) {
            $oldLoc = $receipt->location;
            $oldLoc->decrement('current_cbm', min((float)$oldLoc->current_cbm, (float)$receipt->volume_cbm));
            $oldLoc->update([
                'is_occupied' => $oldLoc->current_cbm > 0,
                'status' => 'AVAILABLE',
            ]);
        }

        // Add to new location
        $newLocation->increment('current_cbm', (float)$receipt->volume_cbm);
        $newLocation->update([
            'is_occupied' => true,
            'status' => $newLocation->current_cbm >= $newLocation->max_cbm ? 'FULL' : 'AVAILABLE',
        ]);

        $receipt->update([
            'warehouse_location_id' => $newLocation->id,
            'location_code_snapshot' => $newLocation->location_code,
            'status' => 'STORED',
        ]);

        return $receipt->fresh();
    }

    /**
     * Calculate accrued storage fees based on storage duration and free time.
     */
    public function calculateStorageFee(CfsInboundReceipt $receipt, ?Carbon $releaseDate = null): array
    {
        $releaseDate = $releaseDate ?? Carbon::now();
        $receiptDate = $receipt->receipt_date;

        $totalDays = max(1, (int) $receiptDate->diffInDays($releaseDate));
        $freeDays = (int) $receipt->free_storage_days;
        $overdueDays = max(0, $totalDays - $freeDays);

        $storageRate = (float) $receipt->daily_storage_rate_per_cbm;
        $volume = (float) $receipt->volume_cbm;

        // Daily rate * CBM * Overdue days
        $storageFee = round($overdueDays * $volume * $storageRate, 2);
        $handlingIn = (float) $receipt->handling_in_fee;
        $handlingOut = round($volume * 45000.0, 2); // standard CFS handling out fee
        $totalAmount = $storageFee + $handlingIn + $handlingOut;

        return [
            'total_days' => $totalDays,
            'free_days' => $freeDays,
            'overdue_days' => $overdueDays,
            'volume_cbm' => $volume,
            'daily_rate' => $storageRate,
            'storage_fee' => $storageFee,
            'handling_in_fee' => $handlingIn,
            'handling_out_fee' => $handlingOut,
            'total_amount' => $totalAmount,
            'is_overdue' => $overdueDays > 0,
        ];
    }

    /**
     * Release cargo from CFS warehouse upon delivery order or customs clearance.
     */
    public function releaseCargo(CfsInboundReceipt $receipt, array $releaseData = []): CfsInboundReceipt
    {
        $feeSummary = $this->calculateStorageFee($receipt, Carbon::now());

        // Free location capacity
        if ($receipt->warehouse_location_id && $receipt->location) {
            $loc = $receipt->location;
            $loc->decrement('current_cbm', min((float)$loc->current_cbm, (float)$receipt->volume_cbm));
            $loc->update([
                'is_occupied' => $loc->current_cbm > 0,
                'status' => 'AVAILABLE',
            ]);
        }

        $receipt->update([
            'status' => 'RELEASED',
            'released_at' => Carbon::now(),
            'total_storage_fee' => $feeSummary['total_amount'],
            'condition_remarks' => $receipt->condition_remarks . ' | Đã xuất kho giao hàng: ' . ($releaseData['remarks'] ?? 'Đầy đủ chứng từ D/O & Tờ khai HQ'),
        ]);

        if ($receipt->shipment_id && $receipt->shipment) {
            ShipmentEvent::create([
                'shipment_id' => $receipt->shipment_id,
                'event_code' => 'CFS_CARGO_RELEASED',
                'actual_at' => Carbon::now(),
                'event_source' => 'WAREHOUSE_CFS',
                'notes' => "Hàng lẻ đã xuất kho CFS theo phiếu Tally {$receipt->tally_number}. Phí lưu kho & nâng hạ: " . number_format($feeSummary['total_amount']) . " VND",
                'recorded_by' => auth()->id(),
            ]);
        }

        return $receipt->fresh();
    }

    /**
     * Create container stuffing consolidation plan combining multiple CFS cargo receipts.
     */
    public function createStuffingPlan(array $planData, array $receiptIds = []): CfsStuffingPlan
    {
        $companyId = $planData['company_id'] ?? (TenantContext::getCompanyId() ?: 1);
        $branchId = $planData['branch_id'] ?? (TenantContext::getBranchId() ?: 3);

        $warehouse = isset($planData['warehouse_id'])
            ? CfsWarehouse::findOrFail($planData['warehouse_id'])
            : $this->getDefaultWarehouse($companyId, $branchId);

        try {
            $stuffingNumber = $this->sequenceService->generate('STUFFING', $branchId, $companyId);
        } catch (\Throwable) {
            $stuffingNumber = 'STF26-' . str_pad((string) mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
        }

        return DB::transaction(function () use ($companyId, $branchId, $warehouse, $stuffingNumber, $planData, $receiptIds) {
            $plan = CfsStuffingPlan::create([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'warehouse_id' => $warehouse->id,
                'stuffing_number' => $stuffingNumber,
                'plan_type' => $planData['plan_type'] ?? 'CONSOLIDATION_STUFFING',
                'container_number' => $planData['container_number'] ?? ('EMCU' . mt_rand(1000000, 9999999)),
                'seal_number' => $planData['seal_number'] ?? ('VN-SEAL' . mt_rand(1000, 9999)),
                'container_type' => $planData['container_type'] ?? '40HC',
                'master_bl_no' => $planData['master_bl_no'] ?? null,
                'vessel_voyage' => $planData['vessel_voyage'] ?? null,
                'destination_port' => $planData['destination_port'] ?? 'USLAX',
                'scheduled_at' => isset($planData['scheduled_at']) ? Carbon::parse($planData['scheduled_at']) : Carbon::now()->addDay(),
                'status' => 'PLANNED',
                'supervisor_name' => $planData['supervisor_name'] ?? auth()->user()?->name ?? 'CFS Supervisor',
                'stuffing_notes' => $planData['stuffing_notes'] ?? 'Kế hoạch đóng ghép hàng container LCL xuất khẩu',
                'created_by' => auth()->id(),
            ]);

            $totalCbm = 0.0;
            $totalWeight = 0.0;
            $totalPackages = 0;
            $seq = 1;

            if (!empty($receiptIds)) {
                $receipts = CfsInboundReceipt::whereIn('id', $receiptIds)->get();
                foreach ($receipts as $rc) {
                    CfsStuffingItem::create([
                        'stuffing_plan_id' => $plan->id,
                        'inbound_receipt_id' => $rc->id,
                        'hbl_number' => $rc->hbl_number,
                        'packages_stuffed' => $rc->received_pieces,
                        'stuffed_cbm' => $rc->volume_cbm,
                        'stuffed_weight_kg' => $rc->gross_weight_kg,
                        'sequence_order' => $seq++,
                        'notes' => "Đóng ghép từ Tally {$rc->tally_number}",
                    ]);

                    $totalCbm += (float) $rc->volume_cbm;
                    $totalWeight += (float) $rc->gross_weight_kg;
                    $totalPackages += (int) $rc->received_pieces;

                    // Update receipt status
                    $rc->update(['status' => 'STUFFED']);
                }
            }

            $plan->update([
                'total_cbm' => $totalCbm,
                'total_gross_weight_kg' => $totalWeight,
                'total_packages' => $totalPackages,
            ]);

            return $plan->load('items.inboundReceipt');
        });
    }

    /**
     * Mark container stuffing operation completed and sealed.
     */
    public function completeStuffing(CfsStuffingPlan $plan, array $completionData = []): CfsStuffingPlan
    {
        $plan->update([
            'status' => 'COMPLETED',
            'completed_at' => Carbon::now(),
            'seal_number' => $completionData['seal_number'] ?? $plan->seal_number,
            'supervisor_name' => $completionData['supervisor_name'] ?? $plan->supervisor_name,
            'stuffing_notes' => $plan->stuffing_notes . ' | Đã đóng hàng hoàn tất & bấm seal lúc ' . Carbon::now()->format('d/m/Y H:i'),
        ]);

        return $plan->fresh();
    }

    /**
     * Get warehouse capacity utilization metrics.
     */
    public function getWarehouseUtilizationSummary(int $warehouseId): array
    {
        $warehouse = CfsWarehouse::with('locations')->findOrFail($warehouseId);

        $totalLocations = $warehouse->locations->count();
        $occupiedLocations = $warehouse->locations->where('is_occupied', true)->count();
        $availableLocations = $warehouse->locations->where('status', 'AVAILABLE')->count();

        $totalCapacityCbm = (float) $warehouse->total_capacity_cbm;
        $currentStoredCbm = (float) CfsInboundReceipt::where('warehouse_id', $warehouseId)
            ->whereIn('status', ['RECEIVED', 'STORED'])
            ->sum('volume_cbm');

        $utilizationPercent = $totalCapacityCbm > 0
            ? round(($currentStoredCbm / $totalCapacityCbm) * 100, 1)
            : 0;

        return [
            'warehouse_name' => $warehouse->warehouse_name,
            'total_capacity_cbm' => $totalCapacityCbm,
            'current_stored_cbm' => $currentStoredCbm,
            'utilization_percent' => $utilizationPercent,
            'total_locations' => $totalLocations,
            'occupied_locations' => $occupiedLocations,
            'available_locations' => $availableLocations,
            'active_receipts_count' => CfsInboundReceipt::where('warehouse_id', $warehouseId)->whereIn('status', ['RECEIVED', 'STORED'])->count(),
            'active_stuffing_count' => CfsStuffingPlan::where('warehouse_id', $warehouseId)->whereIn('status', ['PLANNED', 'IN_PROGRESS'])->count(),
        ];
    }
}
