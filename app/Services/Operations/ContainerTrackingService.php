<?php

namespace App\Services\Operations;

use App\Models\ContainerTracking;
use App\Models\Shipment;
use App\Models\ShipmentCargoItem;
use App\Support\Tenancy\TenantContext;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ContainerTrackingService
{
    public function __construct(
        protected FreightOperationsService $operationsService
    ) {}

    /**
     * Initialize container tracking records from shipment cargo items.
     */
    public function initializeFromShipment(int|Shipment $shipment, array $defaults = []): int
    {
        $sh = $shipment instanceof Shipment ? $shipment : Shipment::findOrFail($shipment);
        $sh->load(['cargoItems', 'legs']);

        $companyId = $sh->company_id;
        $branchId = $sh->branch_id;
        $dischargePort = $defaults['discharge_port'] ?? ($sh->destination_code ?? 'VNSGN');
        $demFreeDays = (int) ($defaults['demurrage_free_days'] ?? 7);
        $detFreeDays = (int) ($defaults['detention_free_days'] ?? 7);
        $vesselAta = !empty($defaults['vessel_ata']) ? Carbon::parse($defaults['vessel_ata']) : now();

        $count = 0;

        DB::transaction(function () use ($sh, $companyId, $branchId, $dischargePort, $demFreeDays, $detFreeDays, $vesselAta, &$count) {
            $items = $sh->cargoItems;
            
            // If shipment has no pre-defined cargo items, create default container items
            if ($items->isEmpty()) {
                $defaultItem = ShipmentCargoItem::create([
                    'shipment_id' => $sh->id,
                    'package_type_code' => 'CNTR',
                    'package_count' => 1,
                    'gross_weight_kg' => 22000,
                    'volume_cbm' => 65.5,
                    'container_number' => 'TGHU' . mt_rand(1000000, 9999999),
                    'seal_number' => 'ML-VN' . mt_rand(10000, 99999),
                    'description' => 'ELECTRONICS & GENERAL FREIGHT FCL',
                ]);
                $items = collect([$defaultItem]);
            }

            foreach ($items as $item) {
                $containerNumber = $item->container_number ?: ('TGHU' . mt_rand(1000000, 9999999));
                $sealNumber = $item->seal_number ?: ('ML-VN' . mt_rand(10000, 99999));

                $tracking = ContainerTracking::firstOrCreate(
                    [
                        'shipment_id' => $sh->id,
                        'container_number' => $containerNumber,
                    ],
                    [
                        'company_id' => $companyId,
                        'branch_id' => $branchId,
                        'cargo_item_id' => $item->id,
                        'seal_number' => $sealNumber,
                        'container_type_id' => $item->container_type_id,
                        'status' => 'DISCHARGED',
                        'discharge_port' => $dischargePort,
                        'empty_return_depot' => 'Depot Tan Cang Suoi Tien',
                        'vessel_ata' => $vesselAta,
                        'discharged_at' => $vesselAta->copy()->addHours(6),
                        'demurrage_free_days' => $demFreeDays,
                        'detention_free_days' => $detFreeDays,
                        'demurrage_daily_rate' => 35.0,
                        'detention_daily_rate' => 45.0,
                    ]
                );

                $tracking->recalculateDemDet();
                $count++;
            }

            $this->operationsService->recordMilestoneEvent(
                $sh,
                'CONTAINER_DISCHARGED',
                "{$count} container(s) discharged and tracked for DEM/DET at {$dischargePort}"
            );
        });

        return $count;
    }

    /**
     * Record Container Gate-Out from Port (Start of Detention window).
     */
    public function recordGateOut(int|ContainerTracking $tracking, ?string $gateOutAt = null): ContainerTracking
    {
        $ct = $tracking instanceof ContainerTracking ? $tracking : ContainerTracking::findOrFail($tracking);
        $timestamp = $gateOutAt ? Carbon::parse($gateOutAt) : now();

        DB::transaction(function () use ($ct, $timestamp) {
            $ct->update([
                'status' => 'GATE_OUT_PORT',
                'gate_out_at' => $timestamp,
            ]);

            $ct->recalculateDemDet();

            if ($ct->shipment) {
                $this->operationsService->recordMilestoneEvent(
                    $ct->shipment,
                    'CONTAINER_GATE_OUT',
                    "Container {$ct->container_number} gated out from port {$ct->discharge_port}"
                );
            }
        });

        return $ct->fresh();
    }

    /**
     * Record Container Unstuffing (Cargo stripped at factory / warehouse).
     */
    public function recordUnstuffing(int|ContainerTracking $tracking, ?string $unstuffedAt = null): ContainerTracking
    {
        $ct = $tracking instanceof ContainerTracking ? $tracking : ContainerTracking::findOrFail($tracking);
        $timestamp = $unstuffedAt ? Carbon::parse($unstuffedAt) : now();

        $ct->update([
            'status' => 'UNSTUFFED',
            'unstuffed_at' => $timestamp,
        ]);

        $ct->recalculateDemDet();
        return $ct->fresh();
    }

    /**
     * Record Container Empty Return to designated depot (End of Detention window).
     */
    public function recordEmptyReturn(int|ContainerTracking $tracking, array $data): ContainerTracking
    {
        $ct = $tracking instanceof ContainerTracking ? $tracking : ContainerTracking::findOrFail($tracking);
        $returnedAt = !empty($data['empty_returned_at']) ? Carbon::parse($data['empty_returned_at']) : now();
        $depot = $data['empty_return_depot'] ?? $ct->empty_return_depot ?? 'Tan Cang Depot';
        $eirNumber = $data['eir_number'] ?? ('EIR-' . now()->format('ymd') . '-' . mt_rand(100, 999));
        $condition = $data['container_condition'] ?? 'SOUND';
        $repairCost = (float) ($data['damage_repair_cost'] ?? 0);
        $notes = $data['inspection_notes'] ?? null;

        DB::transaction(function () use ($ct, $returnedAt, $depot, $eirNumber, $condition, $repairCost, $notes) {
            $ct->update([
                'status' => 'RETURNED_EMPTY',
                'empty_returned_at' => $returnedAt,
                'empty_return_depot' => $depot,
                'eir_number' => $eirNumber,
                'container_condition' => $condition,
                'damage_repair_cost' => $repairCost,
                'inspection_notes' => $notes,
            ]);

            $ct->recalculateDemDet();

            if ($ct->shipment) {
                $this->operationsService->recordMilestoneEvent(
                    $ct->shipment,
                    'CONTAINER_RETURNED',
                    "Empty Container {$ct->container_number} returned to {$depot} (EIR: {$eirNumber}, Condition: {$condition})"
                );
            }
        });

        return $ct->fresh();
    }
}
