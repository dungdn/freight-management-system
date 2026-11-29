<?php

namespace App\Livewire\Operations;

use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\ContainerTracking;
use App\Models\Shipment;
use App\Services\Operations\CargoTrackingService;
use App\Support\Tenancy\TenantContext;
use Livewire\Attributes\Computed;
use Livewire\Component;

class GlobalTrackingManager extends Component
{
    // Search keyword
    public string $keyword = '';

    // Active Tab: 'TRACKING' (Cargo Tracking) or 'SOA' (Customer Statement of Account)
    public string $activeTab = 'TRACKING';

    // Selected items for modal/drawer
    public ?int $selectedShipmentId = null;
    public ?int $selectedCustomerId = null;
    public bool $showTimelineDrawer = false;
    public bool $showPrintTraceModal = false;
    public bool $showSoaModal = false;

    public function mount(?string $search = null): void
    {
        if (!TenantContext::getCompanyId()) {
            $defaultCompanyId = Company::where('is_active', true)->value('id');
            if ($defaultCompanyId) {
                TenantContext::setCompanyId($defaultCompanyId);
            }
        }

        if ($search) {
            $this->keyword = trim($search);
        }
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    #[Computed]
    public function searchResults()
    {
        $trackingService = app(CargoTrackingService::class);

        if (empty(trim($this->keyword))) {
            return Shipment::with(['customer', 'carrier', 'events'])
                ->orderBy('id', 'desc')
                ->limit(10)
                ->get();
        }

        return $trackingService->search($this->keyword);
    }

    #[Computed]
    public function customers()
    {
        return BusinessPartner::where('status', 'ACTIVE')
            ->whereHas('roles', fn($q) => $q->whereIn('role_code', ['CUSTOMER', 'SHIPPER', 'CONSIGNEE']))
            ->orderBy('display_name')
            ->get();
    }

    #[Computed]
    public function selectedShipmentTrace(): ?array
    {
        if (!$this->selectedShipmentId) {
            return null;
        }

        $shipment = Shipment::find($this->selectedShipmentId);
        if (!$shipment) {
            return null;
        }

        return app(CargoTrackingService::class)->getTraceTimeline($shipment);
    }

    #[Computed]
    public function customerStatement(): ?array
    {
        if (!$this->selectedCustomerId) {
            return null;
        }

        $customer = BusinessPartner::find($this->selectedCustomerId);
        if (!$customer) {
            return null;
        }

        return app(CargoTrackingService::class)->generateCustomerStatement($customer);
    }

    public function openTimeline(int $shipmentId): void
    {
        $this->selectedShipmentId = $shipmentId;
        $this->showTimelineDrawer = true;
    }

    public function closeTimeline(): void
    {
        $this->showTimelineDrawer = false;
    }

    public function openPrintTrace(int $shipmentId): void
    {
        $this->selectedShipmentId = $shipmentId;
        $this->showPrintTraceModal = true;
    }

    public function closePrintTrace(): void
    {
        $this->showPrintTraceModal = false;
    }

    public function openSoa(int $customerId): void
    {
        $this->selectedCustomerId = $customerId;
        $this->showSoaModal = true;
    }

    public function closeSoa(): void
    {
        $this->showSoaModal = false;
    }

    public function render()
    {
        return view('livewire.operations.global-tracking-manager');
    }
}
