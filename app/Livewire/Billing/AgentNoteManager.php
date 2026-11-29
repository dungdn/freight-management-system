<?php

namespace App\Livewire\Billing;

use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\Currency;
use App\Models\Invoice;
use App\Models\Shipment;
use App\Services\Billing\ShipmentBillingService;
use App\Support\Tenancy\TenantContext;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class AgentNoteManager extends Component
{
    use WithPagination;

    // Active View Tab: 'ALL', 'DEBIT_NOTE', 'CREDIT_NOTE'
    public string $activeTab = 'ALL';

    // Filters
    public string $search = '';
    public string $selectedStatus = 'ALL';
    public string $selectedPayment = 'ALL';
    public string $selectedCurrency = 'ALL';
    public int $perPage = 10;

    // Modals & Drawers
    public bool $showCreateModal = false;
    public bool $showDetailDrawer = false;
    public bool $showPrintModal = false;
    public bool $showPaymentModal = false;
    public ?int $detailNoteId = null;

    // Feedback
    public ?string $feedbackMessage = null;
    public string $feedbackType = 'success';

    // Create Note Form Fields
    public string $note_type = 'DEBIT_NOTE';
    public $selected_shipment_id = null;
    public $selected_partner_id = null;
    public $currency_id = null;
    public float $exchange_rate = 1.0;
    public string $issue_date = '';
    public string $due_date = '';
    public string $remarks = '';

    // Line Items array: [['description' => '', 'unit' => 'SET', 'quantity' => 1, 'unit_price' => 0, 'amount' => 0]]
    public array $lines = [];

    // Settlement / Payment Form Fields
    public string $payment_amount = '';
    public string $payment_reference = '';

    public function mount(?string $type = null): void
    {
        if (!TenantContext::getCompanyId()) {
            $defaultCompanyId = Company::where('is_active', true)->value('id');
            if ($defaultCompanyId) {
                TenantContext::setCompanyId($defaultCompanyId);
            }
        }

        if ($type && in_array(strtoupper($type), ['DEBIT_NOTE', 'CREDIT_NOTE'])) {
            $this->activeTab = strtoupper($type);
            $this->note_type = strtoupper($type);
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
        if ($tab !== 'ALL') {
            $this->note_type = $tab;
        }
        $this->resetPage();
    }

    public function initDefaultLines(): void
    {
        $this->lines = [
            [
                'description' => '50% OVERSEAS AGENT PROFIT SHARE (PROFIT SPLIT)',
                'unit' => 'SET',
                'quantity' => 1,
                'unit_price' => 350.0,
                'tax_rate' => 0,
            ],
            [
                'description' => 'DESTINATION AGENT HANDLING & DOCUMENTATION FEE',
                'unit' => 'BL',
                'quantity' => 1,
                'unit_price' => 50.0,
                'tax_rate' => 0,
            ],
        ];
    }

    public function addLine(): void
    {
        $this->lines[] = [
            'description' => 'ADDITIONAL AGENT SURCHARGE',
            'unit' => 'SET',
            'quantity' => 1,
            'unit_price' => 0.0,
            'tax_rate' => 0,
        ];
    }

    public function removeLine(int $index): void
    {
        unset($this->lines[$index]);
        $this->lines = array_values($this->lines);
    }

    public function openCreate(?string $type = null): void
    {
        $this->resetValidation();
        if ($type) {
            $this->note_type = $type;
        } elseif ($this->activeTab !== 'ALL') {
            $this->note_type = $this->activeTab;
        }

        $this->selected_shipment_id = null;
        $this->selected_partner_id = null;
        $this->issue_date = now()->format('Y-m-d');
        $this->due_date = now()->addDays(30)->format('Y-m-d');
        $this->remarks = $this->note_type === 'DEBIT_NOTE'
            ? 'Debit Note for overseas freight charges and profit split settlement.'
            : 'Credit Note for overseas agent profit share adjustment and commission refund.';

        $this->initDefaultLines();
        $this->showCreateModal = true;
    }

    public function updatedSelectedShipmentId($value): void
    {
        if (!$value) {
            return;
        }

        $sh = Shipment::with(['parties.partner', 'customer', 'carrier'])->find($value);
        if ($sh) {
            // Find overseas agent or customer
            $agentParty = $sh->parties->firstWhere('party_role', 'DESTINATION_AGENT')
                ?? $sh->parties->firstWhere('party_role', 'OVERSEAS_AGENT')
                ?? $sh->parties->firstWhere('party_role', 'DELIVERY_AGENT');

            if ($agentParty) {
                $this->selected_partner_id = $agentParty->business_partner_id;
            } elseif ($sh->customer_id) {
                $this->selected_partner_id = $sh->customer_id;
            }
        }
    }

    public function closeCreate(): void
    {
        $this->showCreateModal = false;
    }

    public function createNote(): void
    {
        $this->validate([
            'note_type' => 'required|in:DEBIT_NOTE,CREDIT_NOTE',
            'selected_partner_id' => 'required',
            'currency_id' => 'required',
            'issue_date' => 'required|date',
            'due_date' => 'required|date',
            'lines' => 'required|array|min:1',
            'lines.*.description' => 'required|string|max:190',
            'lines.*.unit_price' => 'required|numeric',
        ]);

        try {
            $service = app(ShipmentBillingService::class);

            $note = $service->createAgentNote([
                'note_type' => $this->note_type,
                'business_partner_id' => $this->selected_partner_id,
                'shipment_id' => $this->selected_shipment_id,
                'currency_id' => $this->currency_id,
                'exchange_rate' => $this->exchange_rate,
                'issue_date' => $this->issue_date,
                'due_date' => $this->due_date,
                'remarks' => $this->remarks,
            ], $this->lines);

            $this->showCreateModal = false;
            $this->feedbackType = 'success';
            $this->feedbackMessage = "{$note->invoice_type} #{$note->invoice_number} created successfully! Total: " . number_format((float)$note->total_amount, 2) . " {$note->currency?->code}.";

            $this->openDetail($note->id);
        } catch (\Throwable $e) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = $e->getMessage();
        }
    }

    public function openPayment(int $noteId): void
    {
        $note = Invoice::findOrFail($noteId);
        $this->detailNoteId = $noteId;
        $this->payment_amount = (string) max(0, (float) $note->total_amount - (float) $note->paid_amount);
        $this->payment_reference = 'SWIFT-' . strtoupper(substr(md5((string) mt_rand()), 0, 8));
        $this->showPaymentModal = true;
    }

    public function closePayment(): void
    {
        $this->showPaymentModal = false;
    }

    public function recordPayment(): void
    {
        $this->validate([
            'payment_amount' => 'required|numeric|min:0.01',
            'payment_reference' => 'required|string|max:100',
        ]);

        try {
            $service = app(ShipmentBillingService::class);
            $note = $service->recordPayment(
                $this->detailNoteId,
                (float) $this->payment_amount,
                $this->payment_reference
            );

            $this->showPaymentModal = false;
            $this->feedbackType = 'success';
            $this->feedbackMessage = "Settlement of " . number_format((float)$this->payment_amount, 2) . " recorded for {$note->invoice_number}! Status: {$note->payment_status}.";
        } catch (\Throwable $e) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = $e->getMessage();
        }
    }

    public function openDetail(int $id): void
    {
        $this->detailNoteId = $id;
        $this->showDetailDrawer = true;
    }

    public function closeDetail(): void
    {
        $this->showDetailDrawer = false;
        $this->detailNoteId = null;
    }

    public function openPrint(int $id): void
    {
        $this->detailNoteId = $id;
        $this->showPrintModal = true;
    }

    public function closePrint(): void
    {
        $this->showPrintModal = false;
    }

    #[Computed]
    public function notes()
    {
        $query = Invoice::query()
            ->whereIn('invoice_type', ['DEBIT_NOTE', 'CREDIT_NOTE'])
            ->with(['partner', 'currency', 'shipment', 'lines'])
            ->latest('id');

        if ($this->activeTab !== 'ALL') {
            $query->where('invoice_type', $this->activeTab);
        }

        if (!empty($this->search)) {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('invoice_number', 'like', $term)
                    ->orWhere('remarks', 'like', $term)
                    ->orWhereHas('partner', fn($p) => $p->where('legal_name', 'like', $term)->orWhere('display_name', 'like', $term))
                    ->orWhereHas('shipment', fn($s) => $s->where('shipment_number', 'like', $term)->orWhere('master_bl_no', 'like', $term)->orWhere('house_bl_no', 'like', $term));
            });
        }

        if ($this->selectedStatus !== 'ALL') {
            $query->where('status', $this->selectedStatus);
        }

        if ($this->selectedPayment !== 'ALL') {
            $query->where('payment_status', $this->selectedPayment);
        }

        if ($this->selectedCurrency !== 'ALL') {
            $query->whereHas('currency', fn($c) => $c->where('code', $this->selectedCurrency));
        }

        return $query->paginate($this->perPage);
    }

    #[Computed]
    public function kpis(): array
    {
        $base = Invoice::whereIn('invoice_type', ['DEBIT_NOTE', 'CREDIT_NOTE']);

        $debitBase = (clone $base)->where('invoice_type', 'DEBIT_NOTE');
        $creditBase = (clone $base)->where('invoice_type', 'CREDIT_NOTE');

        $debitTotal = (float) (clone $debitBase)->sum('total_amount');
        $creditTotal = (float) (clone $creditBase)->sum('total_amount');

        return [
            'total_notes' => (clone $base)->count(),
            'debit_notes_total' => $debitTotal,
            'credit_notes_total' => $creditTotal,
            'net_balance' => $debitTotal - $creditTotal,
            'settled_count' => (clone $base)->where('payment_status', 'PAID')->count(),
        ];
    }

    #[Computed]
    public function detailNote(): ?Invoice
    {
        if (!$this->detailNoteId) {
            return null;
        }

        return Invoice::with([
            'partner',
            'currency',
            'shipment.carrier',
            'shipment.customer',
            'shipment.originLocation',
            'shipment.destinationLocation',
            'shipment.originAirport',
            'shipment.destinationAirport',
            'lines',
            'creator',
        ])->find($this->detailNoteId);
    }

    #[Computed]
    public function availableShipments()
    {
        return Shipment::with(['customer', 'carrier'])
            ->where('status', '!=', 'CANCELLED')
            ->latest('id')
            ->limit(30)
            ->get();
    }

    #[Computed]
    public function availablePartners()
    {
        return BusinessPartner::where('status', 'ACTIVE')->orderBy('legal_name')->get();
    }

    #[Computed]
    public function currencies()
    {
        return Currency::where('is_active', true)->get();
    }

    public function render()
    {
        return view('livewire.billing.agent-note-manager');
    }
}
