<?php

namespace App\Livewire\Portal;

use App\Models\BusinessPartner;
use App\Models\Invoice;
use App\Models\SalesInquiry;
use App\Models\Shipment;
use App\Models\ShipmentDocument;
use App\Services\Operations\CargoTrackingService;
use App\Services\Sequence\NumberingSequenceService;
use Livewire\Attributes\Computed;
use Livewire\Component;

class CustomerSelfServicePortal extends Component
{
    public ?int $selectedCustomerId = null;
    public string $activeTab = 'SHIPMENTS'; // SHIPMENTS, DOCUMENTS, INQUIRY
    public string $searchShipment = '';

    // Selected shipment for tracking timeline
    public ?int $viewShipmentId = null;
    public bool $showTrackingDrawer = false;

    // Quick Inquiry Form
    public string $inquiryOrigin = '';
    public string $inquiryDestination = '';
    public string $inquiryMode = 'OCEAN';
    public string $inquiryCargoDesc = '';
    public string $inquiryWeight = '';
    public string $inquiryVolume = '';
    public string $inquiryReadyDate = '';
    public string $inquiryNotes = '';

    public ?string $portalSuccessMessage = null;

    public function mount(): void
    {
        if (!$this->selectedCustomerId) {
            $firstCust = BusinessPartner::where('status', 'ACTIVE')
                ->whereHas('roles', fn($q) => $q->whereIn('role_code', ['CUSTOMER', 'SHIPPER', 'CONSIGNEE']))
                ->first();
            if ($firstCust) {
                $this->selectedCustomerId = $firstCust->id;
            }
        }

        $this->inquiryReadyDate = now()->addDays(3)->format('Y-m-d');
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function selectCustomer(int $customerId): void
    {
        $this->selectedCustomerId = $customerId;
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
    public function currentCustomer(): ?BusinessPartner
    {
        if (!$this->selectedCustomerId) {
            return null;
        }

        return BusinessPartner::find($this->selectedCustomerId);
    }

    #[Computed]
    public function shipments()
    {
        if (!$this->selectedCustomerId) {
            return collect();
        }

        $query = Shipment::where('customer_id', $this->selectedCustomerId)
            ->with(['originLocation', 'destinationLocation', 'carrier', 'events', 'cargoItems', 'documents'])
            ->orderBy('id', 'desc');

        if (!empty(trim($this->searchShipment))) {
            $kw = '%' . trim($this->searchShipment) . '%';
            $query->where(function ($q) use ($kw) {
                $q->where('shipment_number', 'like', $kw)
                  ->orWhere('master_bl_no', 'like', $kw)
                  ->orWhere('house_bl_no', 'like', $kw)
                  ->orWhere('vessel_name', 'like', $kw);
            });
        }

        return $query->get();
    }

    #[Computed]
    public function portalKpis(): array
    {
        $shipments = $this->shipments();

        $activeCount = $shipments->whereNotIn('status', ['COMPLETED', 'CANCELLED'])->count();
        $completedCount = $shipments->where('status', 'COMPLETED')->count();

        // Invoices & Balance
        $invoices = Invoice::where('business_partner_id', $this->selectedCustomerId)
            ->where('status', '!=', 'CANCELLED')
            ->get();

        $totalInvoiced = (float) $invoices->sum('total_amount');
        $totalPaid = (float) $invoices->sum('paid_amount');
        $openBalance = max(0, $totalInvoiced - $totalPaid);

        // Documents count
        $docCount = ShipmentDocument::whereHas('shipment', function ($q) {
            $q->where('customer_id', $this->selectedCustomerId);
        })->where('status', 'ISSUED')->count();

        return [
            'active_shipments' => $activeCount,
            'completed_shipments' => $completedCount,
            'open_balance' => $openBalance,
            'documents_count' => $docCount,
        ];
    }

    #[Computed]
    public function documents()
    {
        if (!$this->selectedCustomerId) {
            return collect();
        }

        return ShipmentDocument::whereHas('shipment', function ($q) {
            $q->where('customer_id', $this->selectedCustomerId);
        })
        ->where('status', 'ISSUED')
        ->with(['shipment', 'documentType'])
        ->latest('issue_date')
        ->get();
    }

    #[Computed]
    public function selectedShipmentTrace(): ?array
    {
        if (!$this->viewShipmentId) {
            return null;
        }

        $shipment = Shipment::find($this->viewShipmentId);
        if (!$shipment) {
            return null;
        }

        return app(CargoTrackingService::class)->getTraceTimeline($shipment);
    }

    public function openTracking(int $shipmentId): void
    {
        $this->viewShipmentId = $shipmentId;
        $this->showTrackingDrawer = true;
    }

    public function closeTracking(): void
    {
        $this->showTrackingDrawer = false;
        $this->viewShipmentId = null;
    }

    /**
     * Submit a new customer inquiry or booking request.
     */
    public function submitInquiry(NumberingSequenceService $sequenceService): void
    {
        $this->validate([
            'inquiryOrigin' => 'required|string',
            'inquiryDestination' => 'required|string',
            'inquiryCargoDesc' => 'required|string',
            'inquiryReadyDate' => 'required|date',
        ]);

        $customer = $this->currentCustomer();
        if (!$customer) {
            return;
        }

        $inquiryNo = $sequenceService->generate('INQUIRY');

        SalesInquiry::create([
            'company_id' => $customer->company_id,
            'branch_id' => $customer->branch_id,
            'inquiry_number' => $inquiryNo,
            'business_partner_id' => $customer->id,
            'direction' => 'OUTBOUND',
            'transport_mode' => $this->inquiryMode ?: 'OCEAN',
            'status' => 'OPEN',
            'requested_ship_date' => $this->inquiryReadyDate,
            'cargo_summary' => $this->inquiryCargoDesc,
            'est_gross_weight_kg' => is_numeric($this->inquiryWeight) ? (float) $this->inquiryWeight : 0,
            'est_volume_cbm' => is_numeric($this->inquiryVolume) ? (float) $this->inquiryVolume : 0,
            'notes' => "Đăng ký từ Customer Portal: {$this->inquiryOrigin} -> {$this->inquiryDestination}. Mode: {$this->inquiryMode}. Ghi chú: {$this->inquiryNotes}",
        ]);

        $this->portalSuccessMessage = "Yêu cầu báo giá / booking ({$inquiryNo}) của Quý khách đã được gửi tới đội ngũ Vận hành!";

        // Reset form
        $this->inquiryOrigin = '';
        $this->inquiryDestination = '';
        $this->inquiryCargoDesc = '';
        $this->inquiryWeight = '';
        $this->inquiryVolume = '';
        $this->inquiryNotes = '';
    }

    public function render()
    {
        return view('livewire.portal.customer-self-service-portal');
    }
}
