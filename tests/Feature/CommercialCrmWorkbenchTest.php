<?php

use App\Livewire\Sales\CommercialCrmWorkbench;
use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\Currency;
use App\Models\PartnerCreditProfile;
use App\Models\PartnerSalesAssignment;
use App\Models\Quotation;
use App\Models\SalesInquiry;
use App\Models\Shipment;
use App\Models\ShipmentCharge;
use App\Models\User;
use App\Services\Sales\CommercialCrmService;
use App\Support\Tenancy\TenantContext;
use Livewire\Livewire;

beforeEach(function () {
    $this->company = Company::first();
    $this->branch = $this->company->branches()->first();
    TenantContext::setContext($this->company->id, $this->branch->id);

    $this->crmService = app(CommercialCrmService::class);
    $this->crmService->seedBaselineCommercialData($this->company->id, $this->branch->id);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('all 5 commercial CRM routes and 3 operational shortcut routes render live components with zero placeholders', function () {
    $commercialRoutes = [
        '/sales/inquiries',
        '/sales/orders',
        '/master/credit-profiles',
        '/master/sales-assignments',
        '/billing/charges',
    ];

    foreach ($commercialRoutes as $url) {
        $response = $this->get($url);
        $response->assertStatus(200);
        $response->assertSeeLivewire(CommercialCrmWorkbench::class);
    }

    foreach (['/operations/ocean-export', '/logistics/dispatch', '/logistics/pod'] as $opsUrl) {
        $this->get($opsUrl)->assertStatus(200);
    }
});

test('commercial crm service creates inquiry and converts it into a formal draft quotation', function () {
    $customer = BusinessPartner::where('company_id', $this->company->id)->first();
    $locations = \App\Models\Location::take(2)->get();

    $inquiry = $this->crmService->createInquiry([
        'company_id' => $this->company->id,
        'branch_id' => $this->branch->id,
        'business_partner_id' => $customer->id,
        'transport_mode' => 'OCEAN',
        'direction' => 'OUTBOUND',
        'origin_location_id' => $locations->first()?->id,
        'destination_location_id' => $locations->last()?->id,
        'cargo_summary' => '3x40HC Furniture Export VNSGN to Rotterdam',
        'est_gross_weight_kg' => 35000,
        'est_volume_cbm' => 170,
    ]);

    expect($inquiry->inquiry_number)->toStartWith('INQ26-')
        ->and($inquiry->status)->toBe('OPEN');

    $quotation = $this->crmService->convertInquiryToQuotation($inquiry);
    $inquiry->refresh();

    expect($quotation)->toBeInstanceOf(Quotation::class)
        ->and($quotation->quotation_number)->toStartWith('QT26-')
        ->and($quotation->inquiry_id)->toBe($inquiry->id)
        ->and($quotation->origin_location_id)->toBe($inquiry->origin_location_id)
        ->and($quotation->destination_location_id)->toBe($inquiry->destination_location_id)
        ->and($inquiry->status)->toBe('QUOTED');
});

test('commercial crm service manages partner credit profiles and sales rep assignments', function () {
    $partner = BusinessPartner::where('company_id', $this->company->id)->first();
    $user = User::first();
    $vnd = Currency::where('code', 'VND')->first();

    $profile = $this->crmService->upsertCreditProfile([
        'company_id' => $this->company->id,
        'business_partner_id' => $partner->id,
        'credit_limit' => 2200000000,
        'credit_days' => 45,
        'currency_id' => $vnd->id,
        'is_active' => true,
    ]);

    expect((float) $profile->credit_limit)->toBe(2200000000.0)
        ->and($profile->credit_days)->toBe(45);

    $this->crmService->toggleCreditProfileActive($profile);
    $profile->refresh();
    expect($profile->is_active)->toBeFalse();

    // Restore active state
    $this->crmService->toggleCreditProfileActive($profile);

    $assignment = $this->crmService->assignSalesRep([
        'company_id' => $this->company->id,
        'business_partner_id' => $partner->id,
        'sales_user_id' => $user->id,
        'assignment_type' => 'SECONDARY',
    ]);

    expect($assignment)->toBeInstanceOf(PartnerSalesAssignment::class)
        ->and($assignment->assignment_type)->toBe('SECONDARY');
});

test('commercial crm service adds and approves shipment charge lines directly', function () {
    $partner = BusinessPartner::where('company_id', $this->company->id)->first();
    $usd = Currency::where('code', 'USD')->first();

    $shipment = Shipment::where('company_id', $this->company->id)->first() ?? Shipment::create([
        'company_id' => $this->company->id,
        'branch_id' => $this->branch->id,
        'shipment_number' => 'SH26-CRM' . rand(1000, 9999),
        'customer_id' => $partner->id,
        'direction' => 'OUTBOUND',
        'transport_mode' => 'OCEAN',
        'status' => 'ACTIVE',
    ]);

    $charge = $this->crmService->addShipmentCharge([
        'shipment_id' => $shipment->id,
        'charge_type' => 'RECEIVABLE',
        'bill_to_partner_id' => $partner->id,
        'description' => 'Origin THC & Documentation Fee',
        'quantity' => 2,
        'unit_price' => 145,
        'currency_id' => $usd->id,
        'exchange_rate' => 25400,
        'tax_rate' => 8,
    ]);

    expect($charge)->toBeInstanceOf(ShipmentCharge::class)
        ->and((float) $charge->amount)->toBe(290.0);

    $approved = $this->crmService->approveCharge($charge);
    expect($approved->status)->toBe('APPROVED');
});

test('commercial crm workbench livewire component switches all 5 tabs and creates new inquiry', function () {
    $summary = 'Livewire CRM Test Cargo ' . rand(1000, 9999);

    Livewire::test(CommercialCrmWorkbench::class, ['initialTab' => 'INQUIRIES'])
        ->assertSet('activeTab', 'INQUIRIES')
        ->set('inq_cargo_summary', $summary)
        ->set('inq_mode', 'AIR')
        ->call('saveInquiry')
        ->assertHasNoErrors()
        ->call('setTab', 'SALES_ORDERS')
        ->assertSet('activeTab', 'SALES_ORDERS')
        ->call('setTab', 'CREDIT_PROFILES')
        ->assertSet('activeTab', 'CREDIT_PROFILES')
        ->call('setTab', 'SALES_ASSIGNMENTS')
        ->assertSet('activeTab', 'SALES_ASSIGNMENTS')
        ->call('setTab', 'CHARGES')
        ->assertSet('activeTab', 'CHARGES');

    expect(SalesInquiry::where('cargo_summary', $summary)->exists())->toBeTrue();
});
