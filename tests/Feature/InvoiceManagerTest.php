<?php

use App\Livewire\Billing\InvoiceManager;
use App\Models\BusinessPartner;
use App\Models\Company;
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
    $this->opsService = app(FreightOperationsService::class);
    $this->billingService = app(ShipmentBillingService::class);

    $this->shipment = $this->opsService->createDirectShipment([
        'customer_id' => $this->customer->id,
        'direction' => 'OUTBOUND',
        'transport_mode' => 'OCEAN',
    ]);

    // Add unbilled charge to shipment
    $this->charge = $this->billingService->addCharge($this->shipment, [
        'charge_type' => 'RECEIVABLE',
        'bill_to_partner_id' => $this->customer->id,
        'quantity' => 2,
        'unit_price' => 1250,
        'description' => 'Freight Transport Service',
    ]);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('invoices page renders successfully with livewire component', function () {
    $response = $this->get('/accounting/invoices');

    $response->assertStatus(200);
    $response->assertSeeLivewire(InvoiceManager::class);
    $response->assertSee('Customer Invoices');
    $response->assertSee('Generate Invoice');
});

test('invoice manager livewire component generates invoice from unbilled charges', function () {
    Livewire::test(InvoiceManager::class)
        ->set('selected_shipment_id', $this->shipment->id)
        ->set('selected_partner_id', $this->customer->id)
        ->set('selected_charge_ids', [(string) $this->charge->id])
        ->call('generateInvoice')
        ->assertHasNoErrors()
        ->assertSet('showGenerateModal', false)
        ->assertSet('showDetailDrawer', true);

    $invoice = Invoice::where('shipment_id', $this->shipment->id)->first();
    expect($invoice)->not->toBeNull()
        ->and($invoice->invoice_number)->toStartWith('INV26-')
        ->and((float) $invoice->total_amount)->toBe(2500.0)
        ->and($this->charge->fresh()->status)->toBe('INVOICED');
});

test('invoice manager records payment receipt and updates status', function () {
    $invoice = $this->billingService->generateInvoiceFromCharges($this->shipment, $this->customer->id);

    Livewire::test(InvoiceManager::class)
        ->call('openPayment', $invoice->id)
        ->set('payment_amount', '2500.00')
        ->set('payment_reference', 'VCB-WIRE-2026')
        ->call('submitPayment')
        ->assertHasNoErrors()
        ->assertSet('showPaymentModal', false);

    expect($invoice->fresh()->payment_status)->toBe('PAID')
        ->and($invoice->fresh()->paid_amount)->toBe('2500.0000');
});
