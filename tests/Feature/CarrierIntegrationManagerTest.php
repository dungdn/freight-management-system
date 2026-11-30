<?php

use App\Livewire\Operations\CarrierIntegrationManager;
use App\Models\BusinessPartner;
use App\Models\CarrierApiConfig;
use App\Models\Company;
use App\Models\ContainerTracking;
use App\Models\LogisticsWebhookEvent;
use App\Models\Shipment;
use App\Models\ShipmentCargoItem;
use App\Services\Integration\CarrierIntegrationService;
use App\Services\Operations\FreightOperationsService;
use App\Support\Tenancy\TenantContext;
use Livewire\Livewire;

beforeEach(function () {
    $this->company = Company::first();
    $this->branch = $this->company->branches()->first();
    TenantContext::setContext($this->company->id, $this->branch->id);

    $this->customer = BusinessPartner::where('company_id', $this->company->id)->first();
    $this->carrier = BusinessPartner::where('company_id', $this->company->id)
        ->where('id', '!=', $this->customer->id)
        ->first();

    $this->opsService = app(FreightOperationsService::class);
    $this->integrationService = app(CarrierIntegrationService::class);

    $this->mblNo = 'MSCU' . mt_rand(10000000, 99999999);
    $this->containerNo = 'MSCU' . mt_rand(1000000, 9999999);

    $this->shipment = $this->opsService->createDirectShipment([
        'customer_id' => $this->customer->id,
        'carrier_partner_id' => $this->carrier ? $this->carrier->id : null,
        'direction' => 'INBOUND',
        'transport_mode' => 'OCEAN',
        'vessel_name' => 'MSC LAUREN',
        'voyage_no' => '2405W',
        'master_bl_no' => $this->mblNo,
        'house_bl_no' => 'HBL26-' . mt_rand(100000, 999999),
    ]);

    ShipmentCargoItem::create([
        'shipment_id' => $this->shipment->id,
        'container_number' => $this->containerNo,
        'seal_number' => 'VN-MSC01',
        'package_count' => 300,
        'gross_weight_kg' => 18500,
        'volume_cbm' => 45.0,
    ]);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('carrier integrations page renders successfully with livewire component', function () {
    $response = $this->get('/operations/carrier-integrations');

    $response->assertStatus(200);
    $response->assertSeeLivewire(CarrierIntegrationManager::class);
    $response->assertSee('Carrier Integrations', false);
    $response->assertSee('Tổng Số Sự Kiện Hãng Tàu', false);
    $response->assertSee('Bộ Giả Lập Bắn Sự Kiện Hãng Tàu', false);
});

test('carrier integration service seeds default configs and lists adapters', function () {
    $configs = $this->integrationService->getCarrierConfigs();

    expect($configs->count())->toBeGreaterThanOrEqual(5);

    $maersk = $configs->firstWhere('carrier_code', 'MAERSK');
    expect($maersk)->not->toBeNull()
        ->and($maersk->protocol)->toBe('DCSA')
        ->and($maersk->is_active)->toBeTrue();

    $vna = $configs->firstWhere('carrier_code', 'VIETNAM_AIRLINES');
    expect($vna)->not->toBeNull()
        ->and($vna->protocol)->toBe('IATA_ONE_RECORD')
        ->and($vna->transport_mode)->toBe('AIR');
});

test('carrier integration service processes DCSA ocean carrier webhook payload', function () {
    $dcsaPayload = [
        'carrier' => 'MSC',
        'protocol' => 'DCSA',
        'eventType' => 'EQUIPMENT',
        'eventClassifierCode' => 'ACT',
        'eventDateTime' => now()->toISOString(),
        'transportCall' => [
            'vesselName' => 'MSC LAUREN',
            'voyageNumber' => '2405W',
            'UNLocationCode' => 'VNVUT',
            'facilityCode' => 'TCIT',
        ],
        'documentReferences' => [
            [
                'documentReferenceType' => 'BBR',
                'documentReferenceValue' => $this->mblNo,
            ],
        ],
        'equipmentReference' => $this->containerNo,
        'standardEventCode' => 'DISCHARGED',
    ];

    $event = $this->integrationService->processIncomingWebhook(
        'MSC',
        $dcsaPayload,
        ['x-carrier-signature' => 'test-sig-123']
    );

    expect($event)->toBeInstanceOf(LogisticsWebhookEvent::class)
        ->and($event->processing_status)->toBe('PROCESSED')
        ->and($event->carrier_code)->toBe('MSC')
        ->and($event->event_code)->toBe('DISCHARGED')
        ->and($event->shipment_id)->toBe($this->shipment->id)
        ->and($event->master_bl_no)->toBe($this->mblNo)
        ->and($event->container_number)->toBe($this->containerNo);

    // Refresh shipment and verify operational status advanced
    $this->shipment->refresh();
    expect($this->shipment->operational_status)->toBe('DISCHARGED');
});

test('carrier integration service updates container tracking DEM/DET status on discharge', function () {
    $containerTracking = ContainerTracking::create([
        'company_id' => $this->company->id,
        'branch_id' => $this->branch->id,
        'shipment_id' => $this->shipment->id,
        'container_number' => $this->containerNo,
        'status' => 'ON_VESSEL',
        'discharge_port' => 'TCIT',
        'demurrage_free_days' => 5,
        'detention_free_days' => 7,
    ]);

    $dcsaPayload = [
        'carrier' => 'MSC',
        'protocol' => 'DCSA',
        'documentReferences' => [
            ['documentReferenceType' => 'BBR', 'documentReferenceValue' => $this->mblNo],
        ],
        'equipmentReference' => $this->containerNo,
        'standardEventCode' => 'DISCHARGED',
        'eventDateTime' => now()->toIso8601String(),
    ];

    $this->integrationService->processIncomingWebhook('MSC', $dcsaPayload);

    $containerTracking->refresh();
    expect($containerTracking->status)->toBe('DISCHARGED')
        ->and($containerTracking->discharged_at)->not->toBeNull()
        ->and($containerTracking->demurrage_last_free_day)->not->toBeNull();
});

test('carrier integration service handles IATA ONE Record for air shipments', function () {
    $awbNo = '738-' . mt_rand(10000000, 99999999);

    $airShipment = $this->opsService->createDirectShipment([
        'customer_id' => $this->customer->id,
        'direction' => 'OUTBOUND',
        'transport_mode' => 'AIR',
        'master_bl_no' => $awbNo,
        'house_bl_no' => 'HAWB26-' . mt_rand(100000, 999999),
    ]);

    $iataPayload = [
        'carrier' => 'VIETNAM_AIRLINES',
        'protocol' => 'IATA_ONE_RECORD',
        'airWaybillNumber' => $awbNo,
        'flightNumber' => 'VN107',
        'statusCode' => 'DEP',
        'station' => 'SGN',
        'eventTimestamp' => now()->toIso8601String(),
        'description' => 'Aircraft departed SGN on schedule',
    ];

    $event = $this->integrationService->processIncomingWebhook('VIETNAM_AIRLINES', $iataPayload);

    expect($event->processing_status)->toBe('PROCESSED')
        ->and($event->shipment_id)->toBe($airShipment->id)
        ->and($event->event_code)->toBe('DEP');

    $airShipment->refresh();
    expect($airShipment->operational_status)->toBe('IN_TRANSIT');
});

test('carrier webhook API endpoint receives incoming payload and returns 202 JSON', function () {
    $payload = [
        'carrier' => 'MAERSK',
        'protocol' => 'DCSA',
        'documentReferences' => [
            ['documentReferenceType' => 'BBR', 'documentReferenceValue' => $this->mblNo],
        ],
        'equipmentReference' => $this->containerNo,
        'standardEventCode' => 'DEPARTED',
        'eventDateTime' => now()->toIso8601String(),
    ];

    $response = $this->postJson('/api/webhooks/carrier/MAERSK', $payload);

    $response->assertStatus(202);
    $response->assertJson([
        'success' => true,
        'carrier' => 'MAERSK',
        'status' => 'PROCESSED',
    ]);
});

test('carrier integration livewire component allows simulation and tab switching', function () {
    Livewire::test(CarrierIntegrationManager::class)
        ->assertSet('activeTab', 'EVENTS')
        ->set('simShipmentId', $this->shipment->id)
        ->set('simCarrierCode', 'MAERSK')
        ->set('simEventCode', 'DISCHARGED')
        ->set('simContainerNo', $this->containerNo)
        ->call('triggerSimulation')
        ->assertHasNoErrors()
        ->assertSee('Bắn sự kiện giả lập thành công');

    $latestEvent = LogisticsWebhookEvent::latest('id')->first();
    expect($latestEvent)->not->toBeNull()
        ->and($latestEvent->container_number)->toBe($this->containerNo);

    Livewire::test(CarrierIntegrationManager::class)
        ->call('openPayload', $latestEvent->id)
        ->assertSet('selectedEventId', $latestEvent->id)
        ->call('setTab', 'CONFIGS')
        ->assertSet('activeTab', 'CONFIGS')
        ->assertSee('Cấu Hình Kết Nối API Hãng Vận Chuyển', false);
});
