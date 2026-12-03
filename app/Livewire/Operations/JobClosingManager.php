<?php

namespace App\Livewire\Operations;

use App\Models\Company;
use App\Models\Shipment;
use App\Services\Operations\FreightOperationsService;
use App\Support\Tenancy\TenantContext;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class JobClosingManager extends Component
{
    use WithPagination;

    // View Tabs: 'ALL', 'PENDING_OPS_CLOSE', 'PENDING_FIN_CLOSE', 'CLOSED'
    public string $activeTab = 'ALL';

    // Filters
    public string $search = '';
    public string $selectedMode = 'ALL';
    public int $perPage = 10;

    // Modals & Drawers
    public bool $showOpsCloseModal = false;
    public bool $showFinCloseModal = false;
    public bool $showReopenModal = false;
    public bool $showDetailDrawer = false;
    public bool $showPrintModal = false;
    public ?int $selectedShipmentId = null;

    // Feedback
    public ?string $feedbackMessage = null;
    public string $feedbackType = 'success';

    // Form inputs
    public string $closing_notes = '';
    public bool $allow_override_unbilled = false;
    public string $reopen_reason = '';

    public function mount(): void
    {
        if (!TenantContext::getCompanyId()) {
            $defaultCompanyId = Company::where('is_active', true)->value('id');
            if ($defaultCompanyId) {
                TenantContext::setCompanyId($defaultCompanyId);
            }
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedMode(): void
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
        $base = Shipment::query();
        if ($companyId) {
            $base->where('company_id', $companyId);
        }

        $totalJobs = (clone $base)->count();
        $pendingOpsClose = (clone $base)->whereNull('operational_closed_at')->count();
        $pendingFinClose = (clone $base)->whereNotNull('operational_closed_at')->whereNull('financial_closed_at')->count();
        $fullyClosed = (clone $base)->whereNotNull('financial_closed_at')->count();

        // Calculate locked gross profit across fully closed shipments in functional currency (VND)
        $closedProfitLocal = (float) (clone $base)->whereNotNull('financial_closed_at')->sum('final_gross_profit_local');

        return [
            'total_jobs' => $totalJobs,
            'pending_ops' => $pendingOpsClose,
            'pending_fin' => $pendingFinClose,
            'fully_closed' => $fullyClosed,
            'locked_profit_local' => $closedProfitLocal,
            'locked_profit_usd' => $closedProfitLocal / 25400.0,
        ];
    }

    #[Computed]
    public function shipments()
    {
        $companyId = TenantContext::getCompanyId();
        $query = Shipment::query()
            ->with(['customer', 'carrier', 'receivableCharges', 'payableCharges'])
            ->orderBy('id', 'desc');

        if ($companyId) {
            $query->where('company_id', $companyId);
        }

        if ($this->search) {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('shipment_number', 'like', $term)
                    ->orWhere('vessel_name', 'like', $term)
                    ->orWhere('voyage_no', 'like', $term)
                    ->orWhere('master_bl_no', 'like', $term)
                    ->orWhere('house_bl_no', 'like', $term)
                    ->orWhereHas('customer', fn($cq) => $cq->where('legal_name', 'like', $term)->orWhere('display_name', 'like', $term));
            });
        }

        if ($this->activeTab === 'PENDING_OPS_CLOSE') {
            $query->whereNull('operational_closed_at');
        } elseif ($this->activeTab === 'PENDING_FIN_CLOSE') {
            $query->whereNotNull('operational_closed_at')->whereNull('financial_closed_at');
        } elseif ($this->activeTab === 'CLOSED') {
            $query->whereNotNull('financial_closed_at');
        }

        if ($this->selectedMode !== 'ALL') {
            $query->where('transport_mode', $this->selectedMode);
        }

        return $query->paginate($this->perPage);
    }

    #[Computed]
    public function activeShipment(): ?Shipment
    {
        if (!$this->selectedShipmentId) {
            return null;
        }

        return Shipment::with([
            'customer',
            'carrier',
            'receivableCharges.currency',
            'payableCharges.currency',
            'invoices.partner',
            'operationalCloser',
            'financialCloser',
        ])->find($this->selectedShipmentId);
    }

    #[Computed]
    public function unbilledAudit(): array
    {
        if (!$this->activeShipment) {
            return ['unbilled_rev' => 0, 'unbilled_cost' => 0, 'is_clean' => true];
        }

        $unbilledRev = $this->activeShipment->receivableCharges()->whereNull('invoice_id')->where('status', '!=', 'CANCELLED')->count();
        $unbilledCost = $this->activeShipment->payableCharges()->whereNull('invoice_id')->where('status', '!=', 'CANCELLED')->count();

        return [
            'unbilled_rev' => $unbilledRev,
            'unbilled_cost' => $unbilledCost,
            'is_clean' => ($unbilledRev === 0 && $unbilledCost === 0),
        ];
    }

    public function openOpsCloseModal(int $id): void
    {
        $this->selectedShipmentId = $id;
        $this->closing_notes = 'Giao hàng hoàn tất và đối soát vận chuyển sạch sẽ.';
        $this->showOpsCloseModal = true;
    }

    public function closeOpsCloseModal(): void
    {
        $this->showOpsCloseModal = false;
    }

    public function openFinCloseModal(int $id): void
    {
        $this->selectedShipmentId = $id;
        $this->allow_override_unbilled = false;
        $this->closing_notes = 'Đã hoàn tất kiểm tra doanh thu, chi phí và chốt số dư lãi lỗ.';
        $this->showFinCloseModal = true;
    }

    public function closeFinCloseModal(): void
    {
        $this->showFinCloseModal = false;
    }

    public function openReopenModal(int $id): void
    {
        $this->selectedShipmentId = $id;
        $this->reopen_reason = '';
        $this->showReopenModal = true;
    }

    public function closeReopenModal(): void
    {
        $this->showReopenModal = false;
    }

    public function openDetailDrawer(int $id): void
    {
        $this->selectedShipmentId = $id;
        $this->showDetailDrawer = true;
    }

    public function closeDetailDrawer(): void
    {
        $this->showDetailDrawer = false;
    }

    public function openPrintModal(int $id): void
    {
        $this->selectedShipmentId = $id;
        $this->showPrintModal = true;
    }

    public function closePrintModal(): void
    {
        $this->showPrintModal = false;
    }

    public function executeOperationalClose(FreightOperationsService $opsService): void
    {
        if (!$this->selectedShipmentId) {
            return;
        }

        try {
            $sh = $opsService->closeOperationally($this->selectedShipmentId, $this->closing_notes);
            $this->showOpsCloseModal = false;
            $this->feedbackType = 'success';
            $this->feedbackMessage = "Lô hàng {$sh->shipment_number} đã được Đóng Vận Hành (Operational Closed). Tuyến đường và hàng hóa đã khóa.";
        } catch (\Throwable $e) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = 'Đóng vận hành thất bại: ' . $e->getMessage();
        }
    }

    public function executeFinancialClose(FreightOperationsService $opsService): void
    {
        if (!$this->selectedShipmentId) {
            return;
        }

        try {
            $sh = $opsService->closeFinancially($this->selectedShipmentId, $this->closing_notes, $this->allow_override_unbilled);
            $this->showFinCloseModal = false;
            $this->feedbackType = 'success';
            $margin = $sh->final_profit_margin_percent;
            $this->feedbackMessage = "Lô hàng {$sh->shipment_number} đã được Khóa Sổ Kế Toán (Financial Closed). Lãi gộp đã chốt với biên độ {$margin}%.";
        } catch (\Throwable $e) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = 'Khóa sổ tài chính thất bại: ' . $e->getMessage();
        }
    }

    public function executeReopen(FreightOperationsService $opsService): void
    {
        if (!$this->selectedShipmentId) {
            return;
        }

        $this->validate([
            'reopen_reason' => 'required|string|min:5|max:255',
        ]);

        try {
            $sh = $opsService->reopenShipment($this->selectedShipmentId, $this->reopen_reason);
            $this->showReopenModal = false;
            $this->feedbackType = 'success';
            $this->feedbackMessage = "Lô hàng {$sh->shipment_number} đã được mở lại thành công (Active).";
        } catch (\Throwable $e) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = 'Mở lại lô hàng thất bại: ' . $e->getMessage();
        }
    }

    public function render()
    {
        return view('livewire.operations.job-closing-manager');
    }
}
