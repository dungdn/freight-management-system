<?php

namespace App\Livewire\Accounting;

use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\Currency;
use App\Models\Invoice;
use App\Models\Shipment;
use App\Models\ShipmentCharge;
use App\Services\Billing\ShipmentBillingService;
use App\Support\Tenancy\TenantContext;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class CarrierPayableManager extends Component
{
    use WithPagination;

    // Active View Tab: 'ALL', 'MATCHED', 'PENDING_APPROVAL', 'APPROVED', 'PAID'
    public string $activeTab = 'ALL';

    // Filters
    public string $search = '';
    public string $selectedVendor = 'ALL';
    public string $selectedStatus = 'ALL';
    public string $selectedPayment = 'ALL';
    public string $selectedCurrency = 'ALL';
    public int $perPage = 10;

    // Modals & Drawers
    public bool $showCreateModal = false;
    public bool $showDetailDrawer = false;
    public bool $showPrintModal = false;
    public bool $showPaymentModal = false;
    public bool $showMatchModal = false;
    public ?int $detailBillId = null;

    // Feedback
    public ?string $feedbackMessage = null;
    public string $feedbackType = 'success';

    // Create Vendor Bill Form Fields
    public $selected_shipment_id = null;
    public $selected_vendor_id = null;
    public string $bill_number = '';
    public $currency_id = null;
    public float $exchange_rate = 1.0;
    public string $issue_date = '';
    public string $due_date = '';
    public string $remarks = '';

    // Line items array for Direct Bill
    public array $lines = [];

    // Matching form fields
    public $match_shipment_id = null;
    public $match_vendor_id = null;
    public array $selected_charge_ids = [];

    // Settlement / Payment Form Fields
    public string $payment_amount = '';
    public string $payment_reference = '';

    public function mount(): void
    {
        if (!TenantContext::getCompanyId()) {
            $defaultCompanyId = Company::where('is_active', true)->value('id');
            if ($defaultCompanyId) {
                TenantContext::setCompanyId($defaultCompanyId);
            }
        }

        $this->issue_date = now()->format('Y-m-d');
        $this->due_date = now()->addDays(30)->format('Y-m-d');

        $usdId = Currency::where('code', 'USD')->value('id');
        $this->currency_id = $usdId ?? 1;

        $this->initDefaultLines();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedVendor(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedStatus(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedPayment(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedCurrency(): void
    {
        $this->resetPage();
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function initDefaultLines(): void
    {
        $this->lines = [
            [
                'description' => 'OCEAN / AIR CARRIER FREIGHT & SURCHARGES',
                'unit' => 'CONTAINER',
                'quantity' => 1,
                'unit_price' => 1250.0,
                'tax_rate' => 0,
            ],
            [
                'description' => 'TERMINAL HANDLING CHARGE (THC) AT ORIGIN/DEST',
                'unit' => 'SET',
                'quantity' => 1,
                'unit_price' => 180.0,
                'tax_rate' => 5.26,
            ],
        ];
    }

    public function addLine(): void
    {
        $this->lines[] = [
            'description' => '',
            'unit' => 'SET',
            'quantity' => 1,
            'unit_price' => 0.0,
            'tax_rate' => 0,
        ];
    }

    public function removeLine(int $index): void
    {
        if (isset($this->lines[$index])) {
            unset($this->lines[$index]);
            $this->lines = array_values($this->lines);
        }
    }

    #[Computed]
    public function stats(): array
    {
        $companyId = TenantContext::getCompanyId();
        $base = Invoice::query()->where('invoice_type', 'VENDOR_BILL');
        if ($companyId) {
            $base->where('company_id', $companyId);
        }

        $totalBills = (clone $base)->count();
        $unpaidAmountUSD = (clone $base)
            ->where('payment_status', '!=', 'PAID')
            ->whereHas('currency', fn($q) => $q->where('code', 'USD'))
            ->sum('total_amount');

        $approvedCount = (clone $base)->where('status', 'APPROVED')->where('payment_status', '!=', 'PAID')->count();
        $paidCount = (clone $base)->where('payment_status', 'PAID')->count();

        return [
            'total_bills' => $totalBills,
            'unpaid_amount_usd' => $unpaidAmountUSD,
            'approved_for_disbursement' => $approvedCount,
            'paid_bills' => $paidCount,
        ];
    }

    #[Computed]
    public function vendorBills()
    {
        $companyId = TenantContext::getCompanyId();
        $query = Invoice::query()
            ->with(['partner', 'currency', 'shipment', 'lines'])
            ->where('invoice_type', 'VENDOR_BILL');

        if ($companyId) {
            $query->where('company_id', $companyId);
        }

        // Search
        if ($this->search) {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('invoice_number', 'like', $term)
                    ->orWhere('remarks', 'like', $term)
                    ->orWhereHas('partner', fn($pq) => $pq->where('legal_name', 'like', $term)->orWhere('display_name', 'like', $term))
                    ->orWhereHas('shipment', fn($sq) => $sq->where('shipment_number', 'like', $term));
            });
        }

        // Tab Filter
        if ($this->activeTab === 'APPROVED') {
            $query->where('status', 'APPROVED')->where('payment_status', '!=', 'PAID');
        } elseif ($this->activeTab === 'PAID') {
            $query->where('payment_status', 'PAID');
        } elseif ($this->activeTab === 'PENDING_APPROVAL') {
            $query->where('status', 'DRAFT');
        } elseif ($this->activeTab === 'MATCHED') {
            $query->whereNotNull('shipment_id');
        }

        // Additional Filters
        if ($this->selectedVendor !== 'ALL') {
            $query->where('business_partner_id', $this->selectedVendor);
        }

        if ($this->selectedStatus !== 'ALL') {
            $query->where('status', $this->selectedStatus);
        }

        if ($this->selectedPayment !== 'ALL') {
            $query->where('payment_status', $this->selectedPayment);
        }

        if ($this->selectedCurrency !== 'ALL') {
            $query->where('currency_id', $this->selectedCurrency);
        }

        return $query->orderBy('id', 'desc')->paginate($this->perPage);
    }

    #[Computed]
    public function vendors()
    {
        return BusinessPartner::where('status', 'ACTIVE')
            ->orderBy('display_name')
            ->get();
    }

    #[Computed]
    public function shipments()
    {
        return Shipment::with('carrier')
            ->orderBy('id', 'desc')
            ->limit(30)
            ->get();
    }

    #[Computed]
    public function currencies()
    {
        return Currency::where('is_active', true)->get();
    }

    #[Computed]
    public function activeBill(): ?Invoice
    {
        if (!$this->detailBillId) {
            return null;
        }

        return Invoice::with(['lines.chargeCode', 'partner', 'currency', 'shipment.customer', 'shipment.carrier'])
            ->find($this->detailBillId);
    }

    #[Computed]
    public function availablePayableCharges(): array
    {
        if (!$this->match_shipment_id || !$this->match_vendor_id) {
            return [];
        }

        return ShipmentCharge::where('shipment_id', $this->match_shipment_id)
            ->where('bill_to_partner_id', $this->match_vendor_id)
            ->where('charge_type', 'PAYABLE')
            ->where('status', 'APPROVED')
            ->whereNull('invoice_id')
            ->get()
            ->toArray();
    }

    public function openCreateModal(): void
    {
        $this->resetValidation();
        $this->bill_number = '';
        $this->selected_shipment_id = null;
        $this->selected_vendor_id = null;
        $this->remarks = '';
        $this->initDefaultLines();
        $this->showCreateModal = true;
    }

    public function closeCreateModal(): void
    {
        $this->showCreateModal = false;
    }

    public function openMatchModal(): void
    {
        $this->resetValidation();
        $this->match_shipment_id = null;
        $this->match_vendor_id = null;
        $this->selected_charge_ids = [];
        $this->showMatchModal = true;
    }

    public function closeMatchModal(): void
    {
        $this->showMatchModal = false;
    }

    public function openDetailDrawer(int $billId): void
    {
        $this->detailBillId = $billId;
        $this->showDetailDrawer = true;
    }

    public function closeDetailDrawer(): void
    {
        $this->showDetailDrawer = false;
    }

    public function openPrintModal(int $billId): void
    {
        $this->detailBillId = $billId;
        $this->showPrintModal = true;
    }

    public function closePrintModal(): void
    {
        $this->showPrintModal = false;
    }

    public function openPaymentModal(int $billId): void
    {
        $this->detailBillId = $billId;
        $bill = Invoice::find($billId);
        if ($bill) {
            $unpaid = max(0, (float) $bill->total_amount - (float) $bill->paid_amount);
            $this->payment_amount = (string) $unpaid;
            $this->payment_reference = 'BANK-TRF-' . now()->format('ymd');
        }
        $this->showPaymentModal = true;
    }

    public function closePaymentModal(): void
    {
        $this->showPaymentModal = false;
    }

    public function saveDirectBill(ShipmentBillingService $billingService): void
    {
        $this->validate([
            'selected_vendor_id' => 'required|exists:business_partners,id',
            'currency_id' => 'required|exists:currencies,id',
            'exchange_rate' => 'required|numeric|min:0.000001',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:issue_date',
            'lines' => 'required|array|min:1',
            'lines.*.description' => 'required|string|max:255',
            'lines.*.unit' => 'required|string|max:20',
            'lines.*.quantity' => 'required|numeric|min:0.01',
            'lines.*.unit_price' => 'required|numeric|min:0',
        ]);

        try {
            $bill = $billingService->createDirectVendorBill([
                'business_partner_id' => $this->selected_vendor_id,
                'shipment_id' => $this->selected_shipment_id ?: null,
                'bill_number' => $this->bill_number ?: null,
                'currency_id' => $this->currency_id,
                'exchange_rate' => $this->exchange_rate,
                'issue_date' => $this->issue_date,
                'due_date' => $this->due_date,
                'remarks' => $this->remarks,
            ], $this->lines);

            $this->showCreateModal = false;
            $this->feedbackType = 'success';
            $this->feedbackMessage = "Vendor Bill #{$bill->invoice_number} successfully registered.";
            $this->detailBillId = $bill->id;
            $this->showDetailDrawer = true;
        } catch (\Throwable $e) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = 'Failed to register vendor bill: ' . $e->getMessage();
        }
    }

    public function saveMatchedBill(ShipmentBillingService $billingService): void
    {
        $this->validate([
            'match_shipment_id' => 'required|exists:shipments,id',
            'match_vendor_id' => 'required|exists:business_partners,id',
            'selected_charge_ids' => 'required|array|min:1',
        ]);

        try {
            $shipment = Shipment::findOrFail($this->match_shipment_id);
            $bill = $billingService->generateVendorBill(
                $shipment,
                $this->match_vendor_id,
                $this->selected_charge_ids,
                ['remarks' => "Matched carrier payables for {$shipment->shipment_number}"]
            );

            $this->showMatchModal = false;
            $this->feedbackType = 'success';
            $this->feedbackMessage = "Matched Vendor Bill #{$bill->invoice_number} created with " . count($this->selected_charge_ids) . " shipment charges.";
            $this->detailBillId = $bill->id;
            $this->showDetailDrawer = true;
        } catch (\Throwable $e) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = 'Failed to match vendor bill: ' . $e->getMessage();
        }
    }

    public function approveForDisbursement(int $billId, ShipmentBillingService $billingService): void
    {
        try {
            $bill = $billingService->approveVendorDisbursement($billId);
            $this->feedbackType = 'success';
            $this->feedbackMessage = "Vendor Bill #{$bill->invoice_number} approved for disbursement queue.";
        } catch (\Throwable $e) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = 'Disbursement approval failed: ' . $e->getMessage();
        }
    }

    public function recordVendorSettlement(ShipmentBillingService $billingService): void
    {
        $this->validate([
            'payment_amount' => 'required|numeric|min:0.01',
            'payment_reference' => 'nullable|string|max:100',
        ]);

        if (!$this->detailBillId) {
            return;
        }

        try {
            $bill = $billingService->recordPayment(
                $this->detailBillId,
                (float) $this->payment_amount,
                $this->payment_reference
            );

            $this->showPaymentModal = false;
            $this->feedbackType = 'success';
            $this->feedbackMessage = "Payment of {$bill->currency?->code} {$this->payment_amount} successfully recorded for #{$bill->invoice_number}.";
        } catch (\Throwable $e) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = 'Payment settlement failed: ' . $e->getMessage();
        }
    }

    public function render()
    {
        return view('livewire.accounting.carrier-payable-manager');
    }
}
