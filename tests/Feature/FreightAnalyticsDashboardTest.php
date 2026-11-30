<?php

use App\Livewire\Analytics\FreightAnalyticsDashboard;
use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\Currency;
use App\Models\Invoice;
use App\Models\Shipment;
use App\Models\ShipmentCargoItem;
use App\Models\ShipmentCharge;
use App\Services\Analytics\FreightAnalyticsService;
use App\Services\Billing\ShipmentBillingService;
use App\Services\Operations\FreightOperationsService;
use App\Support\Tenancy\TenantContext;
use Carbon\Carbon;
use Livewire\Livewire;

beforeEach(function () {
    $this->company = Company::first();
    $this->branch = $this->company->branches()->first();
    TenantContext::setContext($this->company->id, $this->branch->id);

    $this->customer = BusinessPartner::where('company_id', $this->company->id)->first();
    $this->carrier = BusinessPartner::where('company_id', $this->company->id)
        ->where('id', '!=', $this->customer->id)
        ->first();

    $this->usd = Currency::where('code', 'USD')->first();
    $this->vnd = Currency::where('code', 'VND')->first();

    $this->opsService = app(FreightOperationsService::class);
    $this->analyticsService = app(FreightAnalyticsService::class);
    $this->billingService = app(ShipmentBillingService::class);

    // Create a shipment with items and charges
    $this->shipment = $this->opsService->createDirectShipment([
        'customer_id' => $this->customer->id,
        'carrier_partner_id' => $this->carrier ? $this->carrier->id : null,
        'direction' => 'OUTBOUND',
        'transport_mode' => 'OCEAN',
        'vessel_name' => 'ONE HONOLULU',
        'voyage_no' => '2026E',
        'master_bl_no' => 'ONEY' . mt_rand(10000000, 99999999),
        'house_bl_no' => 'HBL26-' . mt_rand(100000, 999999),
    ]);

    // Add cargo item
    ShipmentCargoItem::create([
        'shipment_id' => $this->shipment->id,
        'container_number' => 'TCKU' . mt_rand(1000000, 9999999),
        'package_quantity' => 200,
        'gross_weight_kg' => 15000,
        'volume_cbm' => 45.5,
    ]);

    // Add receivable & payable charges
    $this->billingService->addCharge($this->shipment, [
        'charge_type' => 'RECEIVABLE',
        'bill_to_partner_id' => $this->customer->id,
        'quantity' => 1,
        'unit_price' => 25000000,
        'exchange_rate' => 1,
        'currency_id' => $this->vnd->id,
        'description' => 'Ocean Freight Sell',
    ]);

    if ($this->carrier) {
        $this->billingService->addCharge($this->shipment, [
            'charge_type' => 'PAYABLE',
            'bill_to_partner_id' => $this->carrier->id,
            'quantity' => 1,
            'unit_price' => 18000000,
            'exchange_rate' => 1,
            'currency_id' => $this->vnd->id,
            'description' => 'Carrier Slot Cost',
        ]);
    }
});

afterEach(function () {
    TenantContext::clearContext();
});

test('analytics page renders successfully with livewire component', function () {
    $response = $this->get('/analytics');

    $response->assertStatus(200);
    $response->assertSeeLivewire(FreightAnalyticsDashboard::class);
    $response->assertSee('Operations &amp; Executive BI Analytics', false);
    $response->assertSee('Kỳ Báo Cáo', false);
    $response->assertSee('Tổng Số Lô Hàng', false);
});

test('freight analytics service calculates executive kpis accurately', function () {
    $kpis = $this->analyticsService->getExecutiveKpis('ALL', $this->branch->id);

    expect($kpis['total_shipments'])->toBeGreaterThan(0)
        ->and($kpis['total_revenue'])->toBeGreaterThan(0)
        ->and($kpis['total_cost'])->toBeGreaterThan(0)
        ->and($kpis['gross_profit'])->toBe($kpis['total_revenue'] - $kpis['total_cost'])
        ->and($kpis['profit_margin_percent'])->toBeGreaterThan(0);
});

test('freight analytics service calculates customer profitability and carrier performance', function () {
    $customers = $this->analyticsService->getProfitabilityByCustomer('ALL', $this->branch->id);
    expect($customers)->not->toBeEmpty();

    $firstCustomer = $customers->first();
    expect($firstCustomer)->toHaveKeys(['partner_id', 'name', 'code', 'shipment_count', 'total_revenue', 'total_cost', 'gross_profit', 'profit_margin_percent']);

    if ($this->carrier) {
        $carriers = $this->analyticsService->getProfitabilityByCarrier('ALL', $this->branch->id);
        expect($carriers)->not->toBeEmpty();
        $firstCarrier = $carriers->first();
        expect($firstCarrier)->toHaveKeys(['carrier_id', 'name', 'code', 'shipment_count', 'total_cost', 'avg_cost_per_job']);
    }
});

test('freight analytics service computes AR and AP aging buckets', function () {
    // Create invoices in different aging buckets
    Invoice::create([
        'company_id' => $this->company->id,
        'branch_id' => $this->branch->id,
        'invoice_number' => 'INV-TEST-CURR-' . mt_rand(100, 999),
        'invoice_type' => 'CUSTOMER_INVOICE',
        'shipment_id' => $this->shipment->id,
        'business_partner_id' => $this->customer->id,
        'currency_id' => $this->vnd->id,
        'exchange_rate' => 1.0,
        'subtotal_amount' => 5000000,
        'tax_amount' => 500000,
        'total_amount' => 5500000,
        'paid_amount' => 0,
        'status' => 'ISSUED',
        'payment_status' => 'UNPAID',
        'issue_date' => Carbon::now()->subDays(2),
        'due_date' => Carbon::now()->addDays(15), // Current (not overdue)
    ]);

    Invoice::create([
        'company_id' => $this->company->id,
        'branch_id' => $this->branch->id,
        'invoice_number' => 'INV-TEST-OD1-' . mt_rand(100, 999),
        'invoice_type' => 'CUSTOMER_INVOICE',
        'shipment_id' => $this->shipment->id,
        'business_partner_id' => $this->customer->id,
        'currency_id' => $this->vnd->id,
        'exchange_rate' => 1.0,
        'subtotal_amount' => 8000000,
        'tax_amount' => 800000,
        'total_amount' => 8800000,
        'paid_amount' => 0,
        'status' => 'ISSUED',
        'payment_status' => 'UNPAID',
        'issue_date' => Carbon::now()->subDays(20),
        'due_date' => Carbon::now()->subDays(10), // 1-30 days overdue
    ]);

    $aging = $this->analyticsService->getArApAgingSummary($this->branch->id);

    expect($aging)->toHaveKeys(['ar', 'ap'])
        ->and($aging['ar']['current'])->toBeGreaterThanOrEqual(5500000)
        ->and($aging['ar']['1_30'])->toBeGreaterThanOrEqual(8800000)
        ->and($aging['ar']['total'])->toBeGreaterThanOrEqual(14300000);
});

test('freight analytics dashboard livewire component can switch tabs and open print modal', function () {
    Livewire::test(FreightAnalyticsDashboard::class)
        ->assertSet('activeTab', 'PROFITABILITY')
        ->call('setTab', 'VOLUME')
        ->assertSet('activeTab', 'VOLUME')
        ->call('setTab', 'AGING')
        ->assertSet('activeTab', 'AGING')
        ->call('setTab', 'EXCEPTIONS')
        ->assertSet('activeTab', 'EXCEPTIONS')
        ->call('filterPeriod', 'THIS_MONTH')
        ->assertSet('selectedPeriod', 'THIS_MONTH')
        ->call('openPrintReport')
        ->assertSet('showPrintReportModal', true)
        ->call('closePrintReport')
        ->assertSet('showPrintReportModal', false);
});

test('freight analytics dashboard can export customer profitability to csv stream', function () {
    Livewire::test(FreightAnalyticsDashboard::class)
        ->call('exportCsv')
        ->assertFileDownloaded();
});
