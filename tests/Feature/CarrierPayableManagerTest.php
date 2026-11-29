<?php

use App\Livewire\Accounting\CarrierPayableManager;
use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\Currency;
use App\Models\Invoice;
use App\Models\Shipment;
use App\Models\ShipmentCharge;
use App\Services\Billing\ShipmentBillingService;
use App\Services\Operations\FreightOperationsService;
use App\Support\Tenancy\TenantContext;
use Livewire\Livewire;

beforeEach(function () {
    $this->company = Company::first();
    $this->branch = $this->company->branches()->first();
    TenantContext::setContext($this->company->id, $this->branch->id);

    $this->vendor = BusinessPartner::where('company_id', $this->company->id)->first();
    $this->usd = Currency::where('code', 'USD')->first();

    $this->opsService = app(FreightOperationsService::class);
    $this->billingService = app(ShipmentBillingService::class);

    $this->shipment = $this->opsService->createDirectShipment([
        'customer_id' => $this->vendor->id,
        'direction' => 'OUTBOUND',
        'transport_mode' => 'OCEAN',
        'vessel_name' => 'EVER BLOSSOM',
        'voyage_no' => '0842E',
    ]);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('carrier payables page renders successfully with livewire component', function () {
    $response = $this->get('/accounting/payables');

    $response->assertStatus(200);
    $response->assertSeeLivewire(CarrierPayableManager::class);
    $response->assertSee('Carrier & Vendor Payables Matching');
    $response->assertSee('3-Way Job Matching');
});

test('shipment billing service generates vendor bill from payable shipment charges', function () {
    // 1. Add payable charge
    $charge = $this->billingService->addCharge($this->shipment, [
        'charge_type' => 'PAYABLE',
        'bill_to_partner_id' => $this->vendor->id,
        'currency_id' => $this->usd->id,
        'unit' => 'CONTAINER',
        'quantity' => 2,
        'unit_price' => 1100.0,
        'description' => 'OCEAN FREIGHT COST (ONE LINE)',
    ]);

    expect($charge->charge_type)->toBe('PAYABLE')
        ->and((float) $charge->total_amount)->toBe(2200.0);

    // 2. Generate Vendor Bill
    $vendorBill = $this->billingService->generateVendorBill($this->shipment, $this->vendor->id, [$charge->id]);

    expect($vendorBill)->not->toBeNull()
        ->and($vendorBill->invoice_number)->toStartWith('BILL26-')
        ->and($vendorBill->invoice_type)->toBe('VENDOR_BILL')
        ->and((float) $vendorBill->total_amount)->toBe(2200.0)
        ->and($vendorBill->status)->toBe('APPROVED')
        ->and($charge->fresh()->status)->toBe('INVOICED')
        ->and($charge->fresh()->invoice_id)->toBe($vendorBill->id);
});

test('shipment billing service creates direct vendor bill with multiple cost lines', function () {
    $bill = $this->billingService->createDirectVendorBill([
        'business_partner_id' => $this->vendor->id,
        'currency_id' => $this->usd->id,
        'issue_date' => now()->toDateString(),
        'due_date' => now()->addDays(20)->toDateString(),
        'remarks' => 'Direct port terminal bill',
    ], [
        [
            'description' => 'TERMINAL HANDLING CHARGE (THC)',
            'unit' => 'SET',
            'quantity' => 1,
            'unit_price' => 150.0,
            'tax_rate' => 0,
        ],
        [
            'description' => 'CONTAINER CLEANING & SEAL FEE',
            'unit' => 'CONTAINER',
            'quantity' => 2,
            'unit_price' => 25.0,
            'tax_rate' => 0,
        ],
    ]);

    expect($bill)->not->toBeNull()
        ->and($bill->invoice_number)->toStartWith('BILL26-')
        ->and($bill->invoice_type)->toBe('VENDOR_BILL')
        ->and((float) $bill->total_amount)->toBe(200.0)
        ->and($bill->lines)->toHaveCount(2);
});

test('carrier payable manager can create direct vendor bill via livewire', function () {
    Livewire::test(CarrierPayableManager::class)
        ->call('openCreateModal')
        ->set('selected_vendor_id', $this->vendor->id)
        ->set('currency_id', $this->usd->id)
        ->set('issue_date', now()->format('Y-m-d'))
        ->set('due_date', now()->addDays(15)->format('Y-m-d'))
        ->set('lines', [
            [
                'description' => 'TRUCKING DRAYAGE FEE SGN - CAT LAI',
                'unit' => 'TRIP',
                'quantity' => 1,
                'unit_price' => 300.0,
                'tax_rate' => 0,
            ],
        ])
        ->call('saveDirectBill')
        ->assertHasNoErrors()
        ->assertSet('showCreateModal', false)
        ->assertSet('feedbackType', 'success');

    $this->assertDatabaseHas('invoices', [
        'invoice_type' => 'VENDOR_BILL',
        'business_partner_id' => $this->vendor->id,
        'total_amount' => 300.0,
    ]);
});

test('carrier payable manager can approve disbursement and record payment settlement', function () {
    $bill = $this->billingService->createDirectVendorBill([
        'business_partner_id' => $this->vendor->id,
        'currency_id' => $this->usd->id,
        'issue_date' => now()->toDateString(),
        'due_date' => now()->addDays(15)->toDateString(),
    ], [
        [
            'description' => 'CFS WAREHOUSING SURCHARGE',
            'unit' => 'CBM',
            'quantity' => 10,
            'unit_price' => 15.0,
            'tax_rate' => 0,
        ],
    ]);

    expect((float) $bill->total_amount)->toBe(150.0);

    // Livewire approval and settlement
    Livewire::test(CarrierPayableManager::class)
        ->call('approveForDisbursement', $bill->id)
        ->assertSet('feedbackType', 'success')
        ->call('openPaymentModal', $bill->id)
        ->set('payment_amount', '150.00')
        ->set('payment_reference', 'VCB-TRF-20261129-001')
        ->call('recordVendorSettlement')
        ->assertHasNoErrors()
        ->assertSet('showPaymentModal', false)
        ->assertSet('feedbackType', 'success');

    $refreshed = $bill->fresh();
    expect($refreshed->status)->toBe('PAID')
        ->and($refreshed->payment_status)->toBe('PAID')
        ->and((float) $refreshed->paid_amount)->toBe(150.0)
        ->and($refreshed->remarks)->toContain('VCB-TRF-20261129-001');
});
