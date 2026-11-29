<?php

namespace App\Livewire\Accounting;

use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\Currency;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\Billing\ShipmentBillingService;
use App\Support\Tenancy\TenantContext;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class PaymentReceiptManager extends Component
{
    use WithPagination;

    // Active View Tab: 'ALL', 'RECEIPT', 'PAYMENT'
    public string $activeTab = 'ALL';

    // Filters
    public string $search = '';
    public string $selectedPartner = 'ALL';
    public string $selectedMethod = 'ALL';
    public string $selectedCurrency = 'ALL';
    public int $perPage = 10;

    // Modals & Drawers
    public bool $showCreateModal = false;
    public bool $showDetailDrawer = false;
    public bool $showPrintModal = false;
    public ?int $detailPaymentId = null;

    // Feedback
    public ?string $feedbackMessage = null;
    public string $feedbackType = 'success';

    // Form Fields
    public string $payment_type = 'RECEIPT'; // 'RECEIPT' (Customer money in) or 'PAYMENT' (Vendor out)
    public $business_partner_id = null;
    public string $voucher_number = '';
    public string $payment_method = 'BANK_TRANSFER';
    public $currency_id = null;
    public float $exchange_rate = 1.0;
    public string $amount = '';
    public string $payment_date = '';
    public string $bank_account_name = '';
    public string $bank_account_number = '';
    public string $bank_name = 'VIETCOMBANK (VCB)';
    public string $reference_number = '';
    public string $notes = '';

    // Selected allocations: array of ['invoice_id' => ..., 'allocated_amount' => ...]
    public array $allocations = [];

    public function mount(?string $type = null): void
    {
        if (!TenantContext::getCompanyId()) {
            $defaultCompanyId = Company::where('is_active', true)->value('id');
            if ($defaultCompanyId) {
                TenantContext::setCompanyId($defaultCompanyId);
            }
        }

        if ($type && in_array(strtoupper($type), ['RECEIPT', 'PAYMENT'])) {
            $this->activeTab = strtoupper($type);
            $this->payment_type = strtoupper($type);
        }

        $this->payment_date = now()->format('Y-m-d');
        $usdId = Currency::where('code', 'USD')->value('id');
        $this->currency_id = $usdId ?? 1;
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedPartner(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedMethod(): void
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
        if ($tab !== 'ALL') {
            $this->payment_type = $tab;
        }
        $this->resetPage();
    }

    #[Computed]
    public function stats(): array
    {
        $companyId = TenantContext::getCompanyId();
        $base = Payment::query();
        if ($companyId) {
            $base->where('company_id', $companyId);
        }

        $totalVouchers = (clone $base)->count();
        $totalReceiptsUSD = (clone $base)
            ->where('payment_type', 'RECEIPT')
            ->whereHas('currency', fn($q) => $q->where('code', 'USD'))
            ->sum('amount');

        $totalPaymentsUSD = (clone $base)
            ->where('payment_type', 'PAYMENT')
            ->whereHas('currency', fn($q) => $q->where('code', 'USD'))
            ->sum('amount');

        $unallocatedUSD = (clone $base)
            ->where('unallocated_amount', '>', 0)
            ->whereHas('currency', fn($q) => $q->where('code', 'USD'))
            ->sum('unallocated_amount');

        return [
            'total_vouchers' => $totalVouchers,
            'total_receipts_usd' => $totalReceiptsUSD,
            'total_payments_usd' => $totalPaymentsUSD,
            'unallocated_usd' => $unallocatedUSD,
        ];
    }

    #[Computed]
    public function payments()
    {
        $companyId = TenantContext::getCompanyId();
        $query = Payment::query()
            ->with(['partner', 'currency', 'allocations.invoice'])
            ->orderBy('id', 'desc');

        if ($companyId) {
            $query->where('company_id', $companyId);
        }

        // Search
        if ($this->search) {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('voucher_number', 'like', $term)
                    ->orWhere('reference_number', 'like', $term)
                    ->orWhere('notes', 'like', $term)
                    ->orWhereHas('partner', fn($pq) => $pq->where('legal_name', 'like', $term)->orWhere('display_name', 'like', $term));
            });
        }

        // Tab Filter
        if ($this->activeTab !== 'ALL') {
            $query->where('payment_type', $this->activeTab);
        }

        // Additional Filters
        if ($this->selectedPartner !== 'ALL') {
            $query->where('business_partner_id', $this->selectedPartner);
        }

        if ($this->selectedMethod !== 'ALL') {
            $query->where('payment_method', $this->selectedMethod);
        }

        if ($this->selectedCurrency !== 'ALL') {
            $query->where('currency_id', $this->selectedCurrency);
        }

        return $query->paginate($this->perPage);
    }

    #[Computed]
    public function partners()
    {
        return BusinessPartner::where('status', 'ACTIVE')
            ->orderBy('display_name')
            ->get();
    }

    #[Computed]
    public function currencies()
    {
        return Currency::where('is_active', true)->get();
    }

    #[Computed]
    public function openInvoices()
    {
        if (!$this->business_partner_id) {
            return [];
        }

        $typeCondition = $this->payment_type === 'RECEIPT'
            ? ['CUSTOMER_INVOICE', 'DEBIT_NOTE']
            : ['VENDOR_BILL', 'CREDIT_NOTE'];

        return Invoice::where('business_partner_id', $this->business_partner_id)
            ->whereIn('invoice_type', $typeCondition)
            ->where('payment_status', '!=', 'PAID')
            ->get();
    }

    #[Computed]
    public function activePayment(): ?Payment
    {
        if (!$this->detailPaymentId) {
            return null;
        }

        return Payment::with(['partner', 'currency', 'creator', 'allocations.invoice.shipment'])
            ->find($this->detailPaymentId);
    }

    public function openCreate(string $type = 'RECEIPT'): void
    {
        $this->resetValidation();
        $this->payment_type = $type;
        $this->voucher_number = '';
        $this->business_partner_id = null;
        $this->amount = '';
        $this->payment_date = now()->format('Y-m-d');
        $this->reference_number = ($type === 'RECEIPT' ? 'BANK-IN-' : 'UNC-OUT-') . now()->format('ymd');
        $this->bank_name = 'VIETCOMBANK (VCB) - HCM BRANCH';
        $this->bank_account_name = 'CARGO FMS LOGISTICS CORP';
        $this->bank_account_number = '0071001234567';
        $this->notes = '';
        $this->allocations = [];
        $this->showCreateModal = true;
    }

    public function closeCreate(): void
    {
        $this->showCreateModal = false;
    }

    public function openDetailDrawer(int $paymentId): void
    {
        $this->detailPaymentId = $paymentId;
        $this->showDetailDrawer = true;
    }

    public function closeDetailDrawer(): void
    {
        $this->showDetailDrawer = false;
    }

    public function openPrintModal(int $paymentId): void
    {
        $this->detailPaymentId = $paymentId;
        $this->showPrintModal = true;
    }

    public function closePrintModal(): void
    {
        $this->showPrintModal = false;
    }

    public function autoFillAllocation(int $invoiceId, float $unpaidAmount): void
    {
        $this->allocations[$invoiceId] = (string) $unpaidAmount;
        $this->calculateTotalFromAllocations();
    }

    public function calculateTotalFromAllocations(): void
    {
        $sum = 0;
        foreach ($this->allocations as $invId => $allocAmt) {
            $sum += (float) $allocAmt;
        }

        if ($sum > 0) {
            $this->amount = (string) $sum;
        }
    }

    public function savePayment(ShipmentBillingService $billingService): void
    {
        $this->validate([
            'payment_type' => 'required|in:RECEIPT,PAYMENT',
            'business_partner_id' => 'required|exists:business_partners,id',
            'payment_method' => 'required|string|max:30',
            'currency_id' => 'required|exists:currencies,id',
            'exchange_rate' => 'required|numeric|min:0.000001',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'reference_number' => 'nullable|string|max:100',
        ]);

        $formattedAllocations = [];
        foreach ($this->allocations as $invId => $allocAmt) {
            if ((float) $allocAmt > 0) {
                $formattedAllocations[] = [
                    'invoice_id' => (int) $invId,
                    'allocated_amount' => (float) $allocAmt,
                ];
            }
        }

        try {
            $payment = $billingService->createPaymentVoucher([
                'payment_type' => $this->payment_type,
                'business_partner_id' => $this->business_partner_id,
                'voucher_number' => $this->voucher_number ?: null,
                'payment_method' => $this->payment_method,
                'currency_id' => $this->currency_id,
                'exchange_rate' => $this->exchange_rate,
                'amount' => (float) $this->amount,
                'payment_date' => $this->payment_date,
                'bank_account_name' => $this->bank_account_name,
                'bank_account_number' => $this->bank_account_number,
                'bank_name' => $this->bank_name,
                'reference_number' => $this->reference_number,
                'notes' => $this->notes,
            ], $formattedAllocations);

            $this->showCreateModal = false;
            $this->feedbackType = 'success';
            $label = $payment->payment_type === 'RECEIPT' ? 'Phiếu Thu (Receipt)' : 'Ủy Nhiệm Chi / Phiếu Chi (Payment)';
            $this->feedbackMessage = "{$label} #{$payment->voucher_number} đã được lập thành công.";
            $this->detailPaymentId = $payment->id;
            $this->showDetailDrawer = true;
        } catch (\Throwable $e) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = 'Lỗi khi lập chứng từ: ' . $e->getMessage();
        }
    }

    public function render()
    {
        return view('livewire.accounting.payment-receipt-manager');
    }
}
