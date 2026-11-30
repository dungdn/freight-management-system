<?php

namespace App\Livewire\Warehouse;

use App\Models\BusinessPartner;
use App\Models\CfsInboundReceipt;
use App\Models\CfsStuffingPlan;
use App\Models\CfsWarehouse;
use App\Models\CfsWarehouseLocation;
use App\Models\Shipment;
use App\Services\Warehouse\CfsWarehouseService;
use App\Support\Tenancy\TenantContext;
use Carbon\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class CfsWarehouseManager extends Component
{
    use WithPagination;

    public string $activeTab = 'RECEIPTS'; // RECEIPTS, STUFFING, LAYOUT
    public string $searchKeyword = '';
    public string $filterStatus = 'ALL';
    public string $filterZone = 'ALL';

    // Modals
    public bool $showTallyModal = false;
    public bool $showStuffingModal = false;
    public bool $showLocationModal = false;
    public bool $showFeeModal = false;
    public bool $showPrintTallyModal = false;
    public bool $showPrintStuffingModal = false;

    public ?int $selectedReceiptId = null;
    public ?int $selectedStuffingId = null;
    public ?int $targetLocationId = null;

    // Tally Form fields
    public ?int $tally_customer_id = null;
    public ?int $tally_shipment_id = null;
    public string $tally_receipt_type = 'INBOUND_LCL_EXPORT';
    public string $tally_hbl_number = '';
    public string $tally_mbl_number = '';
    public string $tally_shipper_name = '';
    public string $tally_consignee_name = '';
    public string $tally_commodity = 'Hàng may mặc & thủ công mỹ nghệ xuất khẩu';
    public string $tally_package_type = 'CARTON';
    public int $tally_declared_pieces = 100;
    public int $tally_received_pieces = 100;
    public int $tally_damaged_pieces = 0;
    public int $tally_shortage_pieces = 0;
    public float $tally_weight_kg = 1500.0;
    public float $tally_volume_cbm = 8.5;
    public ?int $tally_location_id = null;
    public string $tally_truck_plate = '51C-892.45';
    public string $tally_driver_name = 'Nguyễn Văn Hùng';
    public string $tally_condition_remarks = 'Nguyên đai nguyên kiện, bao bì tem nhãn đầy đủ';

    // Stuffing Plan Form fields
    public string $stf_container_number = '';
    public string $stf_seal_number = '';
    public string $stf_container_type = '40HC';
    public string $stf_destination_port = 'USLAX';
    public string $stf_master_bl_no = '';
    public string $stf_vessel_voyage = '';
    public array $stf_selected_receipt_ids = [];
    public string $stf_supervisor_name = 'Trần Minh Hoàng';
    public string $stf_notes = 'Đóng ghép hàng container LCL xuất khẩu cảng Los Angeles';

    // Feedback
    public ?string $feedbackMessage = null;
    public string $feedbackType = 'success';

    public function mount(): void
    {
        $warehouseService = app(CfsWarehouseService::class);
        $warehouseService->getDefaultWarehouse();
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function updatedSearchKeyword(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function warehouse(): ?CfsWarehouse
    {
        return app(CfsWarehouseService::class)->getDefaultWarehouse();
    }

    #[Computed]
    public function receipts()
    {
        $query = CfsInboundReceipt::with(['customer', 'shipment', 'location'])
            ->where('warehouse_id', $this->warehouse?->id)
            ->orderBy('id', 'desc');

        if (!empty(trim($this->searchKeyword))) {
            $kw = '%' . trim($this->searchKeyword) . '%';
            $query->where(function ($q) use ($kw) {
                $q->where('tally_number', 'like', $kw)
                  ->orWhere('hbl_number', 'like', $kw)
                  ->orWhere('mbl_number', 'like', $kw)
                  ->orWhere('shipper_name', 'like', $kw)
                  ->orWhere('consignee_name', 'like', $kw)
                  ->orWhere('truck_plate', 'like', $kw);
            });
        }

        if ($this->filterStatus !== 'ALL') {
            $query->where('status', $this->filterStatus);
        }

        return $query->paginate(10);
    }

    #[Computed]
    public function stuffingPlans()
    {
        $query = CfsStuffingPlan::with(['items.inboundReceipt', 'warehouse'])
            ->where('warehouse_id', $this->warehouse?->id)
            ->orderBy('id', 'desc');

        if (!empty(trim($this->searchKeyword))) {
            $kw = '%' . trim($this->searchKeyword) . '%';
            $query->where(function ($q) use ($kw) {
                $q->where('stuffing_number', 'like', $kw)
                  ->orWhere('container_number', 'like', $kw)
                  ->orWhere('seal_number', 'like', $kw)
                  ->orWhere('destination_port', 'like', $kw);
            });
        }

        return $query->paginate(10);
    }

    #[Computed]
    public function locations()
    {
        $query = CfsWarehouseLocation::where('warehouse_id', $this->warehouse?->id)
            ->orderBy('zone_code')
            ->orderBy('rack_number')
            ->orderBy('bin_number');

        if ($this->filterZone !== 'ALL') {
            $query->where('zone_code', $this->filterZone);
        }

        return $query->get();
    }

    #[Computed]
    public function metrics(): array
    {
        $wh = $this->warehouse;
        if (!$wh) {
            return [
                'total_cbm' => 0,
                'total_packages' => 0,
                'today_receipts' => 0,
                'active_stuffing' => 0,
                'utilization_percent' => 0,
            ];
        }

        $activeReceipts = CfsInboundReceipt::where('warehouse_id', $wh->id)
            ->whereIn('status', ['RECEIVED', 'STORED'])
            ->get();

        $totalCbm = (float) $activeReceipts->sum('volume_cbm');
        $totalPackages = (int) $activeReceipts->sum('received_pieces');
        $todayReceipts = CfsInboundReceipt::where('warehouse_id', $wh->id)
            ->whereDate('receipt_date', Carbon::today())
            ->count();
        $activeStuffing = CfsStuffingPlan::where('warehouse_id', $wh->id)
            ->whereIn('status', ['PLANNED', 'IN_PROGRESS'])
            ->count();

        $capacity = (float) $wh->total_capacity_cbm ?: 5000.0;
        $utilization = round(($totalCbm / $capacity) * 100, 1);

        return [
            'total_cbm' => $totalCbm,
            'total_packages' => $totalPackages,
            'today_receipts' => $todayReceipts,
            'active_stuffing' => $activeStuffing,
            'utilization_percent' => $utilization,
        ];
    }

    #[Computed]
    public function customers()
    {
        return BusinessPartner::where('company_id', TenantContext::getCompanyId() ?: 1)
            ->orderBy('legal_name')
            ->take(30)
            ->get();
    }

    #[Computed]
    public function eligibleShipments()
    {
        return Shipment::where('status', '!=', 'CANCELLED')
            ->orderBy('id', 'desc')
            ->take(20)
            ->get();
    }

    #[Computed]
    public function eligibleReceiptsForStuffing()
    {
        return CfsInboundReceipt::where('warehouse_id', $this->warehouse?->id)
            ->whereIn('status', ['RECEIVED', 'STORED'])
            ->orderBy('id', 'desc')
            ->get();
    }

    #[Computed]
    public function selectedReceipt(): ?CfsInboundReceipt
    {
        if (!$this->selectedReceiptId) {
            return null;
        }

        return CfsInboundReceipt::with(['customer', 'shipment', 'location', 'warehouse'])
            ->find($this->selectedReceiptId);
    }

    #[Computed]
    public function selectedStuffing(): ?CfsStuffingPlan
    {
        if (!$this->selectedStuffingId) {
            return null;
        }

        return CfsStuffingPlan::with(['items.inboundReceipt.customer', 'warehouse'])
            ->find($this->selectedStuffingId);
    }

    #[Computed]
    public function feeCalculation(): ?array
    {
        if (!$this->selectedReceipt) {
            return null;
        }

        return app(CfsWarehouseService::class)->calculateStorageFee($this->selectedReceipt);
    }

    // Modal Triggers
    public function openTallyModal(): void
    {
        $this->tally_customer_id = $this->customers->first()?->id;
        $this->tally_hbl_number = 'HBL26-' . mt_rand(100000, 999999);
        $this->tally_mbl_number = 'EMCU' . mt_rand(10000000, 99999999);
        $this->tally_shipper_name = 'CÔNG TY TNHH MAY MẶC XUẤT KHẨU VIỆT TIẾN';
        $this->tally_consignee_name = 'PACIFIC LOGISTICS & SUPPLY CHAIN INC (US)';
        $this->showTallyModal = true;
    }

    public function closeTallyModal(): void
    {
        $this->showTallyModal = false;
    }

    public function saveTally(CfsWarehouseService $service): void
    {
        $this->validate([
            'tally_customer_id' => 'required|exists:business_partners,id',
            'tally_declared_pieces' => 'required|numeric|min:1',
            'tally_volume_cbm' => 'required|numeric|min:0.01',
            'tally_weight_kg' => 'required|numeric|min:0.01',
        ]);

        try {
            $receipt = $service->createInboundReceipt([
                'warehouse_id' => $this->warehouse?->id,
                'customer_id' => $this->tally_customer_id,
                'shipment_id' => $this->tally_shipment_id,
                'receipt_type' => $this->tally_receipt_type,
                'hbl_number' => $this->tally_hbl_number,
                'mbl_number' => $this->tally_mbl_number,
                'shipper_name' => $this->tally_shipper_name,
                'consignee_name' => $this->tally_consignee_name,
                'commodity_description' => $this->tally_commodity,
                'package_type' => $this->tally_package_type,
                'declared_pieces' => $this->tally_declared_pieces,
                'received_pieces' => $this->tally_received_pieces,
                'damaged_pieces' => $this->tally_damaged_pieces,
                'shortage_pieces' => $this->tally_shortage_pieces,
                'gross_weight_kg' => $this->tally_weight_kg,
                'volume_cbm' => $this->tally_volume_cbm,
                'warehouse_location_id' => $this->tally_location_id,
                'truck_plate' => $this->tally_truck_plate,
                'driver_name' => $this->tally_driver_name,
                'condition_remarks' => $this->tally_condition_remarks,
            ]);

            $this->feedbackMessage = "Tạo phiếu kiểm đếm Tally {$receipt->tally_number} thành công!";
            $this->feedbackType = 'success';
            $this->showTallyModal = false;
        } catch (\Throwable $e) {
            $this->feedbackMessage = "Lỗi tạo phiếu Tally: " . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function openStuffingModal(): void
    {
        $this->stf_container_number = 'EMCU' . mt_rand(1000000, 9999999);
        $this->stf_seal_number = 'VN-S' . mt_rand(10000, 99999);
        $this->stf_selected_receipt_ids = $this->eligibleReceiptsForStuffing->pluck('id')->take(3)->toArray();
        $this->showStuffingModal = true;
    }

    public function closeStuffingModal(): void
    {
        $this->showStuffingModal = false;
    }

    public function saveStuffing(CfsWarehouseService $service): void
    {
        $this->validate([
            'stf_container_number' => 'required|string',
            'stf_seal_number' => 'required|string',
            'stf_selected_receipt_ids' => 'required|array|min:1',
        ]);

        try {
            $plan = $service->createStuffingPlan([
                'warehouse_id' => $this->warehouse?->id,
                'container_number' => $this->stf_container_number,
                'seal_number' => $this->stf_seal_number,
                'container_type' => $this->stf_container_type,
                'destination_port' => $this->stf_destination_port,
                'master_bl_no' => $this->stf_master_bl_no,
                'vessel_voyage' => $this->stf_vessel_voyage,
                'supervisor_name' => $this->stf_supervisor_name,
                'stuffing_notes' => $this->stf_notes,
            ], $this->stf_selected_receipt_ids);

            $this->feedbackMessage = "Đã lập kế hoạch đóng ghép container {$plan->stuffing_number} với " . count($this->stf_selected_receipt_ids) . " kiện hàng LCL!";
            $this->feedbackType = 'success';
            $this->showStuffingModal = false;
            $this->activeTab = 'STUFFING';
        } catch (\Throwable $e) {
            $this->feedbackMessage = "Lỗi lập kế hoạch đóng ghép: " . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function completeStuffing(int $stuffingId, CfsWarehouseService $service): void
    {
        $plan = CfsStuffingPlan::findOrFail($stuffingId);
        $service->completeStuffing($plan);

        $this->feedbackMessage = "Đã xác nhận hoàn tất đóng ghép & niêm chì container {$plan->container_number}!";
        $this->feedbackType = 'success';
    }

    public function openLocationModal(int $receiptId): void
    {
        $this->selectedReceiptId = $receiptId;
        $this->targetLocationId = $this->selectedReceipt?->warehouse_location_id;
        $this->showLocationModal = true;
    }

    public function assignLocation(CfsWarehouseService $service): void
    {
        if (!$this->selectedReceiptId || !$this->targetLocationId) {
            return;
        }

        $receipt = CfsInboundReceipt::findOrFail($this->selectedReceiptId);
        $service->assignLocation($receipt, $this->targetLocationId);

        $this->feedbackMessage = "Đã xếp hàng vào vị trí kho {$receipt->fresh()->location_code_snapshot} thành công!";
        $this->feedbackType = 'success';
        $this->showLocationModal = false;
    }

    public function openFeeModal(int $receiptId): void
    {
        $this->selectedReceiptId = $receiptId;
        $this->showFeeModal = true;
    }

    public function releaseCargo(CfsWarehouseService $service): void
    {
        if (!$this->selectedReceiptId) {
            return;
        }

        $receipt = CfsInboundReceipt::findOrFail($this->selectedReceiptId);
        $service->releaseCargo($receipt);

        $this->feedbackMessage = "Đã hoàn tất xuất kho giao hàng cho phiếu Tally {$receipt->tally_number}!";
        $this->feedbackType = 'success';
        $this->showFeeModal = false;
    }

    public function openPrintTally(int $receiptId): void
    {
        $this->selectedReceiptId = $receiptId;
        $this->showPrintTallyModal = true;
    }

    public function openPrintStuffing(int $stuffingId): void
    {
        $this->selectedStuffingId = $stuffingId;
        $this->showPrintStuffingModal = true;
    }

    public function render()
    {
        return view('livewire.warehouse.cfs-warehouse-manager');
    }
}
