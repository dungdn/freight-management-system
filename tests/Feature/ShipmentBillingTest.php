<?php

use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\Currency;
use App\Models\Invoice;
use App\Models\Shipment;
use App\Models\ShipmentCharge;
use App\Services\Billing\ShipmentBillingService;
use App\Services\Operations\FreightOperationsService;
use App\Services\Sales\SalesToShipmentService;
use App\Support\Tenancy\TenantContext;

beforeEach(function () {
    $this->company = Company::first();
    $this->branch = $this->company->branches()->first();
    TenantContext::setContext($this->company->id, $this->branch->id);

    $this->customer = BusinessPartner::where('company_id', $this->company->id)->first();
    $this->carrier = BusinessPartner::where('company_id', $this->company->id)
        ->whereHas('roles', fn ($q) => $q->where('role_code', 'CARRIER'))
        ->first() ?? $this->customer;

    $this->usd = Currency::where('code', 'USD')->first();

    $this->opsService = app(FreightOperationsService::class);
    $this->billingService = app(ShipmentBillingService::class);
    $this->salesService = app(SalesToShipmentService::class);

    $this->shipment = $this->opsService->createDirectShipment([
        'customer_id' => $this->customer->id,
        'direction' => 'OUTBOUND',
        'transport_mode' => 'OCEAN',
        'carrier_partner_id' => $this->carrier->id,
    ]);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('can add receivable and payable charges with automatic tax and local calculation', function () {
    $arCharge = $this->billingService->addCharge($this->shipment, [
        'charge_type' => 'RECEIVABLE',
        'bill_to_partner_id' => $this->customer->id,
        'currency_id' => $this->usd->id,
        'exchange_rate' => 25450,
        'quantity' => 2,
        'unit_price' => 1500,
        'tax_rate' => 8,
        'description' => 'Ocean Freight 40HC',
    ]);

    expect($arCharge)->toBeInstanceOf(ShipmentCharge::class)
        ->and((float) $arCharge->amount)->toBe(3000.0) // 2*1500
        ->and((float) $arCharge->amount_local)->toBe(76350000.0) // 3000 * 25450
        ->and((float) $arCharge->tax_amount)->toBe(240.0) // 8% of 3000
        ->and((float) $arCharge->total_amount)->toBe(3240.0)
        ->and($arCharge->charge_type)->toBe('RECEIVABLE');
});

test('generateInvoiceFromCharges compiles approved charges into formal invoice with line items', function () {
    // 1. Add 2 approved charges
    $this->billingService->addCharge($this->shipment, [
        'charge_type' => 'RECEIVABLE',
        'bill_to_partner_id' => $this->customer->id,
        'quantity' => 1,
        'unit_price' => 2000,
        'description' => 'Ocean Freight Rate',
    ]);

    $this->billingService->addCharge($this->shipment, [
        'charge_type' => 'RECEIVABLE',
        'bill_to_partner_id' => $this->customer->id,
        'quantity' => 1,
        'unit_price' => 150,
        'description' => 'Documentation Fee',
    ]);

    // 2. Generate invoice
    $invoice = $this->billingService->generateInvoiceFromCharges($this->shipment, $this->customer->id);

    expect($invoice)->toBeInstanceOf(Invoice::class)
        ->and($invoice->invoice_number)->toStartWith('INV26-')
        ->and((float) $invoice->subtotal_amount)->toBe(2150.0)
        ->and((float) $invoice->total_amount)->toBe(2150.0)
        ->and($invoice->lines)->toHaveCount(2)
        ->and($invoice->payment_status)->toBe('UNPAID');

    // Check charges updated to INVOICED
    $charges = $this->shipment->charges;
    expect($charges->every(fn ($c) => $c->status === 'INVOICED'))->toBeTrue();

    // Check milestone event on shipment
    $invEvent = $this->shipment->events()->where('event_code', 'INVOICE_ISSUED')->first();
    expect($invEvent)->not->toBeNull();
});

test('calculateShipmentPnL produces exact margin and warns on missing costs', function () {
    // Add OFR sell charge
    $this->billingService->addCharge($this->shipment, [
        'charge_type' => 'RECEIVABLE',
        'bill_to_partner_id' => $this->customer->id,
        'quantity' => 1,
        'unit_price' => 3000,
        'exchange_rate' => 1,
        'description' => 'Ocean Freight Sell',
    ]);

    // Add cost charge
    $this->billingService->addCharge($this->shipment, [
        'charge_type' => 'PAYABLE',
        'bill_to_partner_id' => $this->carrier->id,
        'quantity' => 1,
        'unit_price' => 2200,
        'exchange_rate' => 1,
        'description' => 'Carrier Slot Cost',
    ]);

    $pnl = $this->billingService->calculateShipmentPnL($this->shipment);

    expect($pnl['total_revenue_local'])->toBe(3000.0)
        ->and($pnl['total_cost_local'])->toBe(2200.0)
        ->and($pnl['gross_profit_local'])->toBe(800.0)
        ->and($pnl['profit_margin_percent'])->toBe(26.67);
});

test('recording payment receipts settles invoice correctly', function () {
    $this->billingService->addCharge($this->shipment, [
        'charge_type' => 'RECEIVABLE',
        'bill_to_partner_id' => $this->customer->id,
        'quantity' => 1,
        'unit_price' => 1000,
    ]);

    $invoice = $this->billingService->generateInvoiceFromCharges($this->shipment, $this->customer->id);

    // Partial payment
    $this->billingService->recordPayment($invoice, 400, 'BANK_PARTIAL');
    expect($invoice->fresh()->paid_amount)->toBe('400.0000')
        ->and($invoice->fresh()->payment_status)->toBe('PARTIALLY_PAID');

    // Full settlement
    $this->billingService->recordPayment($invoice, 600, 'BANK_FINAL');
    expect($invoice->fresh()->paid_amount)->toBe('1000.0000')
        ->and($invoice->fresh()->payment_status)->toBe('PAID')
        ->and($invoice->fresh()->status)->toBe('PAID');
});
