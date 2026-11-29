<?php

use App\Livewire\Operations\GlobalTrackingManager;
use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\ContainerTracking;
use App\Models\Currency;
use App\Models\Shipment;
use App\Services\Billing\ShipmentBillingService;
use App\Services\Operations\CargoTrackingService;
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
    $this->trackingService = app(CargoTrackingService::class);
    $this->billingService = app(ShipmentBillingService::class);

    $this->shipment = $this->opsService->createDirectShipment([
        'customer_id' => $this->customer->id,
        'direction' => 'OUTBOUND',
        'transport_mode' => 'OCEAN',
        'vessel_name' => 'EVER BRAVE',
        'voyage_no' => '0412W',
        'master_bl_no' => 'MSKU' . mt_rand(10000000, 99999999),
        'house_bl_no' => 'HBL26-' . mt_rand(100000, 999999),
    ]);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('cargo tracking page renders successfully with livewire component', function () {
    $response = $this->get('/operations/tracking');

    $response->assertStatus(200);
    $response->assertSeeLivewire(GlobalTrackingManager::class);
    $response->assertSee('Cargo Tracking');
    $response->assertSee('Customer Statement (SOA)');
    $response->assertSee('Tra Cứu Vận Đơn');
});

test('cargo tracking service can search by shipment number, master BL, or vessel', function () {
    $resultsByNumber = $this->trackingService->search($this->shipment->shipment_number);
    expect($resultsByNumber)->toHaveCount(1)
        ->and($resultsByNumber->first()->id)->toBe($this->shipment->id);

    $resultsByVessel = $this->trackingService->search('EVER BRAVE');
    expect($resultsByVessel->count())->toBeGreaterThanOrEqual(1);

    $resultsByMbl = $this->trackingService->search($this->shipment->master_bl_no);
    expect($resultsByMbl)->toHaveCount(1);
});

test('cargo tracking service generates trace timeline and container status', function () {
    // Add container tracking
    ContainerTracking::create([
        'company_id' => $this->company->id,
        'branch_id' => $this->branch->id,
        'shipment_id' => $this->shipment->id,
        'container_number' => 'TGHU8888888',
        'status' => 'DISCHARGED',
        'demurrage_free_days' => 7,
        'detention_free_days' => 7,
    ]);

    $timeline = $this->trackingService->getTraceTimeline($this->shipment);

    expect($timeline)->toHaveKey('shipment_number', $this->shipment->shipment_number)
        ->and($timeline)->toHaveKey('timeline')
        ->and($timeline['containers'])->toHaveCount(1)
        ->and($timeline['containers'][0]['container_number'])->toBe('TGHU8888888');
});

test('trace api returns json timeline successfully', function () {
    $response = $this->getJson("/api/trace/{$this->shipment->shipment_number}");

    $response->assertStatus(200);
    $response->assertJson([
        'success' => true,
        'data' => [
            'shipment_number' => $this->shipment->shipment_number,
        ],
    ]);
});

test('cargo tracking service generates customer statement of account (SOA)', function () {
    // Create an invoice
    $charge = $this->billingService->addCharge($this->shipment, [
        'charge_type' => 'RECEIVABLE',
        'bill_to_partner_id' => $this->customer->id,
        'currency_id' => $this->usd->id,
        'unit' => 'SET',
        'quantity' => 1,
        'unit_price' => 1200.0,
        'description' => 'FREIGHT REVENUE FOR SOA TEST',
    ]);

    $invoice = $this->billingService->generateInvoiceFromCharges($this->shipment, $this->customer->id, [$charge->id]);

    $soa = $this->trackingService->generateCustomerStatement($this->customer);

    expect($soa)->toHaveKey('customer')
        ->and($soa)->toHaveKey('summary')
        ->and($soa['summary']['total_billed_usd'])->toBeGreaterThanOrEqual(1200.0)
        ->and($soa['invoices'])->not->toBeEmpty();
});

test('global tracking livewire component can search and open modals', function () {
    Livewire::test(GlobalTrackingManager::class)
        ->set('keyword', $this->shipment->shipment_number)
        ->assertSee($this->shipment->shipment_number)
        ->call('openTimeline', $this->shipment->id)
        ->assertSet('showTimelineDrawer', true)
        ->assertSet('selectedShipmentId', $this->shipment->id)
        ->call('openPrintTrace', $this->shipment->id)
        ->assertSet('showPrintTraceModal', true)
        ->set('activeTab', 'SOA')
        ->call('openSoa', $this->customer->id)
        ->assertSet('showSoaModal', true)
        ->assertSet('selectedCustomerId', $this->customer->id);
});
