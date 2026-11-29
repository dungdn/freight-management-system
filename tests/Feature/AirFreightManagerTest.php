<?php

use App\Livewire\Operations\AirFreightManager;
use App\Models\Airport;
use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\Shipment;
use App\Services\Operations\FreightOperationsService;
use App\Support\Tenancy\TenantContext;
use Livewire\Livewire;

beforeEach(function () {
    $this->company = Company::first();
    $this->branch = $this->company->branches()->first();
    TenantContext::setContext($this->company->id, $this->branch->id);

    $this->customer = BusinessPartner::where('company_id', $this->company->id)->first();
    $this->airline = BusinessPartner::whereHas('roles', fn($q) => $q->where('role_code', 'CARRIER'))->first();
    $this->originAirport = Airport::where('iata_code', 'SGN')->first();
    $this->destAirport = Airport::where('iata_code', 'LAX')->first();

    $this->opsService = app(FreightOperationsService::class);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('air freight page renders successfully with livewire component', function () {
    $response = $this->get('/operations/air-freight');

    $response->assertStatus(200);
    $response->assertSeeLivewire(AirFreightManager::class);
    $response->assertSee('Air Freight Operations');
    $response->assertSee('Lập Lô Hàng Air Mới');
});

test('freight operations service correctly calculates IATA volumetric and chargeable weights', function () {
    // 10 cartons, 50x40x30 cm:
    // Volumetric weight = (50 * 40 * 30 / 6000) * 10 = 100 kg.
    // Case 1: Gross Weight = 75 kg => Chargeable Weight = 100 kg (VW > GW)
    $shipment1 = $this->opsService->createAirShipment([
        'customer_id' => $this->customer->id,
        'carrier_partner_id' => $this->airline->id,
        'flight_no' => 'VN416',
        'flight_date' => '2026-12-01',
        'origin_airport_id' => $this->originAirport->id,
        'destination_airport_id' => $this->destAirport->id,
    ], [
        [
            'package_type_code' => 'CARTONS',
            'package_count' => 10,
            'length_cm' => 50,
            'width_cm' => 40,
            'height_cm' => 30,
            'gross_weight_kg' => 75.0,
            'description' => 'GARMENTS',
        ],
    ]);

    expect((float) $shipment1->cargoItems->first()->volumetric_weight_kg)->toBe(100.0)
        ->and((float) $shipment1->chargeable_weight_kg)->toBe(100.0);

    // Case 2: Gross Weight = 135 kg => Chargeable Weight = 135 kg (GW > VW)
    $shipment2 = $this->opsService->createAirShipment([
        'customer_id' => $this->customer->id,
        'carrier_partner_id' => $this->airline->id,
        'flight_no' => 'KE684',
        'flight_date' => '2026-12-02',
        'origin_airport_id' => $this->originAirport->id,
        'destination_airport_id' => $this->destAirport->id,
    ], [
        [
            'package_type_code' => 'CRATES',
            'package_count' => 10,
            'length_cm' => 50,
            'width_cm' => 40,
            'height_cm' => 30,
            'gross_weight_kg' => 135.0,
            'description' => 'AUTO PARTS',
        ],
    ]);

    expect((float) $shipment2->cargoItems->first()->volumetric_weight_kg)->toBe(100.0)
        ->and((float) $shipment2->chargeable_weight_kg)->toBe(135.0);
});

test('air freight manager can create new air consignment with dimensional calculator', function () {
    $uniqueMawb = (string) mt_rand(10000000, 99999999);

    Livewire::test(AirFreightManager::class)
        ->set('customer_id', $this->customer->id)
        ->set('carrier_partner_id', $this->airline->id)
        ->set('direction', 'OUTBOUND')
        ->set('origin_airport_id', $this->originAirport->id)
        ->set('destination_airport_id', $this->destAirport->id)
        ->set('flight_no', 'SQ178')
        ->set('flight_date', '2026-12-10')
        ->set('awb_prefix', '618')
        ->set('mawb_number', $uniqueMawb)
        ->set('hawb_number', 'HAWB26-9901')
        ->set('package_count', 8)
        ->set('length_cm', 60.0)
        ->set('width_cm', 50.0)
        ->set('height_cm', 40.0)
        ->set('gross_weight_kg', 110.0)
        ->assertSet('calculated_volumetric_weight', 160.0)
        ->assertSet('calculated_chargeable_weight', 160.0)
        ->call('createAirShipment')
        ->assertHasNoErrors()
        ->assertSet('showCreateModal', false)
        ->assertSet('showDetailDrawer', true);

    $sh = Shipment::where('master_bl_no', $uniqueMawb)->first();
    expect($sh)->not->toBeNull()
        ->and($sh->transport_mode)->toBe('AIR')
        ->and($sh->flight_no)->toBe('SQ178')
        ->and($sh->awb_prefix)->toBe('618')
        ->and((float) $sh->chargeable_weight_kg)->toBe(160.0)
        ->and($sh->operational_status)->toBe('AIR_BOOKING_PLACED');
});

test('air freight manager advances operational milestones smoothly', function () {
    $uniqueMawb = (string) mt_rand(10000000, 99999999);

    $shipment = $this->opsService->createAirShipment([
        'customer_id' => $this->customer->id,
        'carrier_partner_id' => $this->airline->id,
        'flight_no' => 'CX766',
        'flight_date' => '2026-12-15',
        'origin_airport_id' => $this->originAirport->id,
        'destination_airport_id' => $this->destAirport->id,
        'awb_prefix' => '160',
        'master_bl_no' => $uniqueMawb,
    ]);

    $comp = Livewire::test(AirFreightManager::class);

    // 1. Cargo Screened
    $comp->call('openMilestone', $shipment->id, 'CARGO_SCREENED')
        ->call('advanceMilestone');
    expect($shipment->fresh()->operational_status)->toBe('CARGO_SCREENED');

    // 2. Tendered to Airline
    $comp->call('openMilestone', $shipment->id, 'TENDERED_TO_AIRLINE')
        ->call('advanceMilestone');
    expect($shipment->fresh()->operational_status)->toBe('TENDERED_TO_AIRLINE');

    // 3. Flight Departed
    $comp->call('openMilestone', $shipment->id, 'FLIGHT_DEPARTED')
        ->call('advanceMilestone');
    expect($shipment->fresh()->operational_status)->toBe('IN_TRANSIT');

    // 4. Flight Arrived
    $comp->call('openMilestone', $shipment->id, 'FLIGHT_ARRIVED')
        ->call('advanceMilestone');
    expect($shipment->fresh()->operational_status)->toBe('ARRIVED');
});

test('air freight manager can trigger print preview for air cargo manifest', function () {
    $uniqueMawb = (string) mt_rand(10000000, 99999999);

    $shipment = $this->opsService->createAirShipment([
        'customer_id' => $this->customer->id,
        'carrier_partner_id' => $this->airline->id,
        'flight_no' => 'QR971',
        'flight_date' => '2026-12-20',
        'origin_airport_id' => $this->originAirport->id,
        'destination_airport_id' => $this->destAirport->id,
        'awb_prefix' => '157',
        'master_bl_no' => $uniqueMawb,
    ]);

    Livewire::test(AirFreightManager::class)
        ->call('openPrint', $shipment->id)
        ->assertSet('showPrintModal', true)
        ->assertSee('MASTER AIR WAYBILL')
        ->assertSee('QR971');
});
