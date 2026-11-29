<?php

use App\Livewire\Billing\AgentNoteManager;
use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\Currency;
use App\Models\Invoice;
use App\Models\Shipment;
use App\Services\Billing\ShipmentBillingService;
use App\Services\Operations\FreightOperationsService;
use App\Support\Tenancy\TenantContext;
use Livewire\Livewire;

beforeEach(function () {
    $this->company = Company::first();
    $this->branch = $this->company->branches()->first();
    TenantContext::setContext($this->company->id, $this->branch->id);

    $this->customer = BusinessPartner::where('company_id', $this->company->id)->first();
    $this->usd = Currency::where('code', 'USD')->first();

    $this->opsService = app(FreightOperationsService::class);
    $this->billingService = app(ShipmentBillingService::class);

    $this->shipment = $this->opsService->createDirectShipment([
        'customer_id' => $this->customer->id,
        'direction' => 'OUTBOUND',
        'transport_mode' => 'OCEAN',
        'vessel_name' => 'EVER LUNAR',
        'voyage_no' => '0299W',
    ]);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('debit notes page renders successfully with livewire component', function () {
    $response = $this->get('/billing/debit-notes');

    $response->assertStatus(200);
    $response->assertSeeLivewire(AgentNoteManager::class);
    $response->assertSee('Debit Notes');
    $response->assertSee('Lập Giấy Báo Nợ');
});

test('credit notes page renders successfully with livewire component', function () {
    $response = $this->get('/billing/credit-notes');

    $response->assertStatus(200);
    $response->assertSeeLivewire(AgentNoteManager::class);
    $response->assertSee('Credit Notes');
    $response->assertSee('Lập Giấy Báo Có');
});

test('shipment billing service generates debit note and credit note from shipment charges', function () {
    // 1. Add receivable charge
    $charge1 = $this->billingService->addCharge($this->shipment, [
        'charge_type' => 'RECEIVABLE',
        'bill_to_partner_id' => $this->customer->id,
        'currency_id' => $this->usd->id,
        'unit' => 'SET',
        'quantity' => 1,
        'unit_price' => 500.0,
        'description' => 'DESTINATION AGENT PROFIT SPLIT (50%)',
    ]);

    // 2. Generate Debit Note
    $debitNote = $this->billingService->generateDebitNote($this->shipment, $this->customer->id, [$charge1->id]);

    expect($debitNote)->not->toBeNull()
        ->and($debitNote->invoice_number)->toStartWith('DN26-')
        ->and($debitNote->invoice_type)->toBe('DEBIT_NOTE')
        ->and((float) $debitNote->total_amount)->toBe(500.0)
        ->and($charge1->fresh()->status)->toBe('INVOICED');

    // 3. Add payable / rebate charge
    $charge2 = $this->billingService->addCharge($this->shipment, [
        'charge_type' => 'RECEIVABLE',
        'bill_to_partner_id' => $this->customer->id,
        'currency_id' => $this->usd->id,
        'unit' => 'SET',
        'quantity' => 1,
        'unit_price' => 150.0,
        'description' => 'AGENT COMMISSION REBATE',
    ]);

    // 4. Generate Credit Note
    $creditNote = $this->billingService->generateCreditNote($this->shipment, $this->customer->id, [$charge2->id]);

    expect($creditNote)->not->toBeNull()
        ->and($creditNote->invoice_number)->toStartWith('CN26-')
        ->and($creditNote->invoice_type)->toBe('CREDIT_NOTE')
        ->and((float) $creditNote->total_amount)->toBe(150.0)
        ->and($charge2->fresh()->status)->toBe('INVOICED');
});

test('agent note manager can create manual agent debit note with line items', function () {
    Livewire::test(AgentNoteManager::class)
        ->call('openCreate', 'DEBIT_NOTE')
        ->set('selected_partner_id', $this->customer->id)
        ->set('selected_shipment_id', $this->shipment->id)
        ->set('currency_id', $this->usd->id)
        ->set('lines', [
            [
                'description' => '50% OVERSEAS AGENT PROFIT SHARE',
                'unit' => 'SET',
                'quantity' => 1,
                'unit_price' => 450.0,
                'tax_rate' => 0,
            ],
            [
                'description' => 'TELEX RELEASE SURCHARGE',
                'unit' => 'BL',
                'quantity' => 1,
                'unit_price' => 35.0,
                'tax_rate' => 0,
            ],
        ])
        ->call('createNote')
        ->assertHasNoErrors()
        ->assertSet('showCreateModal', false)
        ->assertSet('showDetailDrawer', true);

    $note = Invoice::where('shipment_id', $this->shipment->id)
        ->where('invoice_type', 'DEBIT_NOTE')
        ->latest('id')
        ->first();

    expect($note)->not->toBeNull()
        ->and($note->invoice_number)->toStartWith('DN26-')
        ->and((float) $note->total_amount)->toBe(485.0)
        ->and($note->lines->count())->toBe(2);
});

test('agent note manager records settlement payment and updates status', function () {
    $note = $this->billingService->createAgentNote([
        'note_type' => 'DEBIT_NOTE',
        'business_partner_id' => $this->customer->id,
        'shipment_id' => $this->shipment->id,
        'currency_id' => $this->usd->id,
    ], [
        [
            'description' => 'PROFIT SPLIT',
            'quantity' => 1,
            'unit_price' => 300.0,
        ],
    ]);

    expect($note->payment_status)->toBe('UNPAID');

    Livewire::test(AgentNoteManager::class)
        ->call('openPayment', $note->id)
        ->set('payment_amount', '300.00')
        ->set('payment_reference', 'SWIFT-VCB99881122')
        ->call('recordPayment')
        ->assertHasNoErrors()
        ->assertSet('showPaymentModal', false);

    $freshNote = $note->fresh();
    expect($freshNote->payment_status)->toBe('PAID')
        ->and((float) $freshNote->paid_amount)->toBe(300.0);
});

test('agent note manager triggers print preview modal with bank remittance info', function () {
    $note = $this->billingService->createAgentNote([
        'note_type' => 'DEBIT_NOTE',
        'business_partner_id' => $this->customer->id,
        'shipment_id' => $this->shipment->id,
        'currency_id' => $this->usd->id,
    ]);

    Livewire::test(AgentNoteManager::class)
        ->call('openPrint', $note->id)
        ->assertSet('showPrintModal', true)
        ->assertSee('DEBIT NOTE')
        ->assertSee('BFTV VNVX');
});
