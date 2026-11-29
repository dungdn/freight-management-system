<?php

namespace App\Livewire\Operations;

use App\Models\Company;
use App\Models\ContainerTracking;
use App\Models\Shipment;
use App\Services\Operations\ContainerTrackingService;
use App\Support\Tenancy\TenantContext;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class ContainerOperationsManager extends Component
{
    use WithPagination;

    // View Tabs: 'ALL', 'AT_PORT', 'AT_FACTORY', 'OVERDUE_DEM_DET', 'RETURNED'
    public string $activeTab = 'ALL';

    // Filters
    public string $search = '';
    public string $selectedStatus = 'ALL';
    public string $selectedCondition = 'ALL';
    public int $perPage = 10;

    // Modals & Drawers
    public bool $showInitModal = false;
    public bool $showGateOutModal = false;
    public bool $showReturnModal = false;
    public bool $showDetailDrawer = false;
    public bool $showPrintModal = false;
    public ?int $detailTrackingId = null;

    // Feedback
    public ?string $feedbackMessage = null;
    public string $feedbackType = 'success';

    // Form fields for initialize
    public $init_shipment_id = null;
    public string $init_discharge_port = 'Cát Lái (VNSGN)';
    public int $init_dem_free_days = 7;
    public int $init_det_free_days = 7;

    // Form fields for Gate-out
    public string $gate_out_datetime = '';

    // Form fields for Return
    public string $return_datetime = '';
    public string $return_depot = 'Depot Tân Cảng Suối Tiên';
    public string $eir_number = '';
    public string $container_condition = 'SOUND';
    public float $damage_repair_cost = 0;
    public string $inspection_notes = '';

    public function mount(): void
    {
        if (!TenantContext::getCompanyId()) {
            $defaultCompanyId = Company::where('is_active', true)->value('id');
            if ($defaultCompanyId) {
                TenantContext::setCompanyId($defaultCompanyId);
            }
        }

        $this->gate_out_datetime = now()->format('Y-m-d\TH:i');
        $this->return_datetime = now()->format('Y-m-d\TH:i');
        $this->eir_number = 'EIR-' . now()->format('ymd') . '-' . mt_rand(100, 999);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedStatus(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedCondition(): void
    {
        $this->resetPage();
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    #[Computed]
    public function stats(): array
    {
        $companyId = TenantContext::getCompanyId();
        $base = ContainerTracking::query();
        if ($companyId) {
            $base->where('company_id', $companyId);
        }

        $totalContainers = (clone $base)->count();
        $atPortCount = (clone $base)->whereIn('status', ['ON_VESSEL', 'DISCHARGED'])->count();
        $atFactoryCount = (clone $base)->whereIn('status', ['GATE_OUT_PORT', 'DELIVERED_FACTORY', 'UNSTUFFED'])->count();
        $overdueCount = (clone $base)->where(function ($q) {
            $q->where('demurrage_overdue_days', '>', 0)
              ->orWhere('detention_overdue_days', '>', 0);
        })->count();
        $returnedCount = (clone $base)->where('status', 'RETURNED_EMPTY')->count();

        $totalDemDetUSD = (clone $base)->sum('demurrage_charge_amount') + (clone $base)->sum('detention_charge_amount');

        return [
            'total_containers' => $totalContainers,
            'at_port' => $atPortCount,
            'at_factory' => $atFactoryCount,
            'overdue_count' => $overdueCount,
            'returned_count' => $returnedCount,
            'total_penalty_usd' => $totalDemDetUSD,
        ];
    }

    #[Computed]
    public function containers()
    {
        $companyId = TenantContext::getCompanyId();
        $query = ContainerTracking::query()
            ->with(['shipment.carrier', 'shipment.customer', 'containerType'])
            ->orderBy('id', 'desc');

        if ($companyId) {
            $query->where('company_id', $companyId);
        }

        if ($this->search) {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('container_number', 'like', $term)
                    ->orWhere('seal_number', 'like', $term)
                    ->orWhere('eir_number', 'like', $term)
                    ->orWhereHas('shipment', fn($sq) => $sq->where('shipment_number', 'like', $term));
            });
        }

        if ($this->activeTab === 'AT_PORT') {
            $query->whereIn('status', ['ON_VESSEL', 'DISCHARGED']);
        } elseif ($this->activeTab === 'AT_FACTORY') {
            $query->whereIn('status', ['GATE_OUT_PORT', 'DELIVERED_FACTORY', 'UNSTUFFED']);
        } elseif ($this->activeTab === 'OVERDUE_DEM_DET') {
            $query->where(function ($q) {
                $q->where('demurrage_overdue_days', '>', 0)
                  ->orWhere('detention_overdue_days', '>', 0);
            });
        } elseif ($this->activeTab === 'RETURNED') {
            $query->where('status', 'RETURNED_EMPTY');
        }

        if ($this->selectedStatus !== 'ALL') {
            $query->where('status', $this->selectedStatus);
        }

        if ($this->selectedCondition !== 'ALL') {
            $query->where('container_condition', $this->selectedCondition);
        }

        return $query->paginate($this->perPage);
    }

    #[Computed]
    public function shipments()
    {
        return Shipment::with(['carrier', 'customer', 'cargoItems'])
            ->orderBy('id', 'desc')
            ->limit(30)
            ->get();
    }

    #[Computed]
    public function activeTracking(): ?ContainerTracking
    {
        if (!$this->detailTrackingId) {
            return null;
        }

        return ContainerTracking::with(['shipment.carrier', 'shipment.customer', 'containerType'])
            ->find($this->detailTrackingId);
    }

    public function openInitModal(): void
    {
        $this->resetValidation();
        $this->init_shipment_id = null;
        $this->init_discharge_port = 'Cát Lái (VNSGN)';
        $this->init_dem_free_days = 7;
        $this->init_det_free_days = 7;
        $this->showInitModal = true;
    }

    public function closeInitModal(): void
    {
        $this->showInitModal = false;
    }

    public function openGateOutModal(int $id): void
    {
        $this->detailTrackingId = $id;
        $this->gate_out_datetime = now()->format('Y-m-d\TH:i');
        $this->showGateOutModal = true;
    }

    public function closeGateOutModal(): void
    {
        $this->showGateOutModal = false;
    }

    public function openReturnModal(int $id): void
    {
        $this->detailTrackingId = $id;
        $this->return_datetime = now()->format('Y-m-d\TH:i');
        $this->eir_number = 'EIR-' . now()->format('ymd') . '-' . mt_rand(100, 999);
        $this->container_condition = 'SOUND';
        $this->damage_repair_cost = 0;
        $this->inspection_notes = '';
        $this->showReturnModal = true;
    }

    public function closeReturnModal(): void
    {
        $this->showReturnModal = false;
    }

    public function openDetailDrawer(int $id): void
    {
        $this->detailTrackingId = $id;
        $this->showDetailDrawer = true;
    }

    public function closeDetailDrawer(): void
    {
        $this->showDetailDrawer = false;
    }

    public function openPrintModal(int $id): void
    {
        $this->detailTrackingId = $id;
        $this->showPrintModal = true;
    }

    public function closePrintModal(): void
    {
        $this->showPrintModal = false;
    }

    public function initializeTracking(ContainerTrackingService $trackingService): void
    {
        $this->validate([
            'init_shipment_id' => 'required|exists:shipments,id',
            'init_discharge_port' => 'required|string|max:100',
            'init_dem_free_days' => 'required|integer|min:1|max:60',
            'init_det_free_days' => 'required|integer|min:1|max:60',
        ]);

        try {
            $count = $trackingService->initializeFromShipment($this->init_shipment_id, [
                'discharge_port' => $this->init_discharge_port,
                'demurrage_free_days' => $this->init_dem_free_days,
                'detention_free_days' => $this->init_det_free_days,
            ]);

            $this->showInitModal = false;
            $this->feedbackType = 'success';
            $this->feedbackMessage = "Đã khởi tạo theo dõi DEM/DET cho {$count} container.";
        } catch (\Throwable $e) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = 'Lỗi khởi tạo theo dõi: ' . $e->getMessage();
        }
    }

    public function executeGateOut(ContainerTrackingService $trackingService): void
    {
        if (!$this->detailTrackingId) {
            return;
        }

        try {
            $ct = $trackingService->recordGateOut($this->detailTrackingId, $this->gate_out_datetime);
            $this->showGateOutModal = false;
            $this->feedbackType = 'success';
            $this->feedbackMessage = "Container {$ct->container_number} đã được ghi nhận Kéo ra khỏi Cảng (Bắt đầu tính hạn DET).";
        } catch (\Throwable $e) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = 'Lỗi cập nhật Gate-out: ' . $e->getMessage();
        }
    }

    public function executeEmptyReturn(ContainerTrackingService $trackingService): void
    {
        if (!$this->detailTrackingId) {
            return;
        }

        $this->validate([
            'return_depot' => 'required|string|max:100',
            'eir_number' => 'required|string|max:50',
            'container_condition' => 'required|in:SOUND,DAMAGED,DIRTY',
            'damage_repair_cost' => 'nullable|numeric|min:0',
        ]);

        try {
            $ct = $trackingService->recordEmptyReturn($this->detailTrackingId, [
                'empty_returned_at' => $this->return_datetime,
                'empty_return_depot' => $this->return_depot,
                'eir_number' => $this->eir_number,
                'container_condition' => $this->container_condition,
                'damage_repair_cost' => $this->damage_repair_cost,
                'inspection_notes' => $this->inspection_notes,
            ]);

            $this->showReturnModal = false;
            $this->feedbackType = 'success';
            $this->feedbackMessage = "Container {$ct->container_number} đã hoàn tất hạ vỏ rỗng tại {$ct->empty_return_depot} (EIR: {$ct->eir_number}).";
        } catch (\Throwable $e) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = 'Lỗi hạ vỏ rỗng: ' . $e->getMessage();
        }
    }

    public function render()
    {
        return view('livewire.operations.container-operations-manager');
    }
}
