<?php

namespace App\Livewire\Billing;

use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\Invoice;
use App\Models\Shipment;
use App\Models\ShipmentCharge;
use App\Services\Billing\ShipmentBillingService;
use App\Support\Tenancy\TenantContext;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class InvoiceManager extends Component
{
    use WithPagination;

    // Filters
    public string $search = '';
    public string $selectedStatus = 'ALL';
    public string $selectedPayment = 'ALL';
    public string $selectedType = 'ALL';
    public int $perPage = 10;

    // Modals & Drawers
    public bool $showGenerateModal = false;
    public bool $showDetailDrawer = false;
    public bool $showPrintModal = false;
    public bool $showPaymentModal = false;
    public ?int $detailInvoiceId = null;

    // Feedback
    public ?string $feedbackMessage = null;
    public string $feedbackType = 'success';

    // Generate Invoice Form fields
    public $selected_shipment_id = null;
    public $selected_partner_id = null;
    public array $selected_charge_ids = [];
    public string $invoice_type = 'CUSTOMER_INVOICE';
    public string $issue_date = '';
    public string $due_date = '';
    public string $remarks = '';

    // Payment Form fields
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
    }

    public function updatingSearch(): void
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

    public function updatingSelectedType(): void
    {
        $this->resetPage();
    }

    public function openGenerate(): void
    {
        $this->resetValidation();
        $this->selected_shipment_id = null;
        $this->selected_partner_id = null;
        $this->selected_charge_ids = [];
        $this->invoice_type = 'CUSTOMER_INVOICE';
        $this->issue_date = now()->format('Y-m-d');
        $this->due_date = now()->addDays(30)->format('Y-m-d');
        $this->remarks = '';

        $this->showGenerateModal = true;
    }

    public function updatedSelectedShipmentId($value): void
    {
        if (!$value) {
            $this->selected_partner_id = null;
            $this->selected_charge_ids = [];
            return;
        }

        $shipment = Shipment::with(['customer', 'charges'])->find($value);
        if ($shipment) {
            $this->selected_partner_id = $shipment->customer_id;
            $this->selected_charge_ids = $shipment->charges()
                ->where('status', 'APPROVED')
                ->whereNull('invoice_id')
                ->pluck('id')
                ->map(fn($id) => (string) $id)
                ->toArray();
        }
    }

    public function closeGenerate(): void
    {
        $this->showGenerateModal = false;
    }

    public function openDetail(int $id): void
    {
        $this->detailInvoiceId = $id;
        $this->showDetailDrawer = true;
    }

    public function closeDetail(): void
    {
        $this->showDetailDrawer = false;
        $this->detailInvoiceId = null;
    }

    public function openPrint(int $id): void
    {
        $this->detailInvoiceId = $id;
        $this->showPrintModal = true;
    }

    public function closePrint(): void
    {
        $this->showPrintModal = false;
    }

    public function openPayment(int $id): void
    {
        $this->detailInvoiceId = $id;
        $invoice = Invoice::find($id);
        $due = (float) $invoice->total_amount - (float) $invoice->paid_amount;
        $this->payment_amount = (string) max(0, $due);
        $this->payment_reference = 'BANK_TRANSFER_' . now()->format('Ymd');
        $this->showPaymentModal = true;
    }

    public function closePayment(): void
    {
        $this->showPaymentModal = false;
    }

    public function generateInvoice(): void
    {
        $this->validate([
            'selected_shipment_id' => 'required',
            'selected_partner_id' => 'required',
            'selected_charge_ids' => 'required|array|min:1',
        ]);

        try {
            $service = app(ShipmentBillingService::class);
            $shipment = Shipment::findOrFail($this->selected_shipment_id);

            $invoice = $service->generateInvoiceFromCharges(
                $shipment,
                (int) $this->selected_partner_id,
                array_map('intval', $this->selected_charge_ids),
                [
                    'invoice_type' => $this->invoice_type,
                    'issue_date' => $this->issue_date,
                    'due_date' => $this->due_date,
                    'remarks' => $this->remarks,
                ]
            );

            $this->showGenerateModal = false;
            $this->feedbackType = 'success';
            $this->feedbackMessage = "Invoice #{$invoice->invoice_number} created successfully!";

            $this->openDetail($invoice->id);
        } catch (\Throwable $e) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = $e->getMessage();
        }
    }

    public function submitPayment(): void
    {
        $this->validate([
            'payment_amount' => 'required|numeric|min:0.01',
        ]);

        if (!$this->detailInvoiceId) {
            return;
        }

        try {
            $service = app(ShipmentBillingService::class);
            $invoice = $service->recordPayment(
                $this->detailInvoiceId,
                (float) $this->payment_amount,
                $this->payment_reference
            );

            $this->showPaymentModal = false;
            $this->feedbackType = 'success';
            $this->feedbackMessage = "Payment of " . number_format((float) $this->payment_amount, 2) . " recorded. Status: {$invoice->payment_status}";
        } catch (\Throwable $e) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = $e->getMessage();
        }
    }

    #[Computed]
    public function invoices()
    {
        $query = Invoice::query()
            ->with(['partner', 'shipment', 'currency', 'lines'])
            ->latest('id');

        if (!empty($this->search)) {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('invoice_number', 'like', $term)
                    ->orWhereHas('partner', fn ($p) => $p->where('legal_name', 'like', $term))
                    ->orWhereHas('shipment', fn ($s) => $s->where('shipment_number', 'like', $term));
            });
        }

        if ($this->selectedStatus !== 'ALL') {
            $query->where('status', $this->selectedStatus);
        }

        if ($this->selectedPayment !== 'ALL') {
            $query->where('payment_status', $this->selectedPayment);
        }

        if ($this->selectedType !== 'ALL') {
            $query->where('invoice_type', $this->selectedType);
        }

        return $query->paginate($this->perPage);
    }

    #[Computed]
    public function detailInvoice(): ?Invoice
    {
        if (!$this->detailInvoiceId) {
            return null;
        }

        return Invoice::with([
            'partner',
            'shipment.customer',
            'shipment.carrier',
            'currency',
            'paymentTerm',
            'lines.chargeCode',
            'charges',
            'creator',
        ])->find($this->detailInvoiceId);
    }

    #[Computed]
    public function availableShipments()
    {
        return Shipment::with('customer')
            ->whereHas('charges', fn ($q) => $q->where('status', 'APPROVED')->whereNull('invoice_id'))
            ->latest('id')
            ->get();
    }

    #[Computed]
    public function availablePartners()
    {
        return BusinessPartner::where('status', 'ACTIVE')->orderBy('legal_name')->get();
    }

    #[Computed]
    public function unbilledCharges()
    {
        if (!$this->selected_shipment_id) {
            return collect();
        }

        return ShipmentCharge::with('chargeCode')
            ->where('shipment_id', $this->selected_shipment_id)
            ->where('status', 'APPROVED')
            ->whereNull('invoice_id')
            ->get();
    }

    public function render()
    {
        return view('livewire.billing.invoice-manager');
    }
}
