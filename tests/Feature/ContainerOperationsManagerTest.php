<?php

use App\Livewire\Operations\ContainerOperationsManager;
use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\ContainerTracking;
use App\Models\Shipment;
use App\Services\Operations\ContainerTrackingService;
use App\Services\Operations\FreightOperationsService;
use App\Support\Tenancy\TenantContext;
use Livewire\Livewire;

beforeEach(function () {
    $this->company = Company::first();
    $this->branch = $this->company->branches()->first();
    TenantContext::setContext($this->company->id, $this->branch->id);

    $this->customer = BusinessPartner::where('company_id', $this->company->id)->first();
    $this->opsService = app(FreightOperationsService::class);
    $this->trackingService = app(ContainerTrackingService::class);

    $this->shipment = $this->opsService->createDirectShipment([
        'customer_id' => $this->customer->id,
        'direction' => 'INBOUND',
        'transport_mode' => 'OCEAN',
        'vessel_name' => 'ONE HONOLULU',
        'voyage_no' => '0241E',
        'destination_code' => 'VNSGN',
    ]);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('ocean import and container operations page renders successfully with livewire component', function () {
    $response = $this->get('/operations/ocean-import');

    $response->assertStatus(200);
    $response->assertSeeLivewire(ContainerOperationsManager::class);
    $response->assertSee('Ocean Import FCL & Container DEM/DET');
    $response->assertSee('Khởi Tạo Theo Dõi DEM/DET');
});

test('container tracking service can initialize containers from shipment and calculate free days', function () {
    $count = $this->trackingService->initializeFromShipment($this->shipment, [
        'discharge_port' => 'Cát Lái (VNSGN)',
        'demurrage_free_days' => 7,
        'detention_free_days' => 5,
        'vessel_ata' => now()->subDays(2)->toDateTimeString(),
    ]);

    expect($count)->toBeGreaterThan(0);

    $tracking = ContainerTracking::where('shipment_id', $this->shipment->id)->first();
    expect($tracking)->not->toBeNull()
        ->and($tracking->status)->toBe('DISCHARGED')
        ->and($tracking->demurrage_free_days)->toBe(7)
        ->and($tracking->detention_free_days)->toBe(5)
        ->and($tracking->demurrage_last_free_day)->not->toBeNull();
});

test('container tracking service records gate-out and empty return with EIR inspection', function () {
    $this->trackingService->initializeFromShipment($this->shipment, [
        'demurrage_free_days' => 7,
        'detention_free_days' => 5,
    ]);

    $tracking = ContainerTracking::where('shipment_id', $this->shipment->id)->first();

    // 1. Gate out
    $gatedOut = $this->trackingService->recordGateOut($tracking, now()->subDays(2)->toDateTimeString());
    expect($gatedOut->status)->toBe('GATE_OUT_PORT')
        ->and($gatedOut->gate_out_at)->not->toBeNull();

    // 2. Empty return
    $returned = $this->trackingService->recordEmptyReturn($gatedOut, [
        'empty_returned_at' => now()->toDateTimeString(),
        'empty_return_depot' => 'Depot Sotrans Thu Duc',
        'eir_number' => 'EIR-2026-TEST-001',
        'container_condition' => 'SOUND',
        'damage_repair_cost' => 0,
        'inspection_notes' => 'Container cleaned and undamaged.',
    ]);

    expect($returned->status)->toBe('RETURNED_EMPTY')
        ->and($returned->eir_number)->toBe('EIR-2026-TEST-001')
        ->and($returned->empty_return_depot)->toBe('Depot Sotrans Thu Duc')
        ->and($returned->container_condition)->toBe('SOUND');
});

test('container operations manager livewire component can initialize and advance container lifecycle', function () {
    Livewire::test(ContainerOperationsManager::class)
        ->call('openInitModal')
        ->set('init_shipment_id', $this->shipment->id)
        ->set('init_discharge_port', 'Tân Cảng Cát Lái')
        ->set('init_dem_free_days', 7)
        ->set('init_det_free_days', 7)
        ->call('initializeTracking')
        ->assertHasNoErrors()
        ->assertSet('showInitModal', false)
        ->assertSet('feedbackType', 'success');

    $tracking = ContainerTracking::where('shipment_id', $this->shipment->id)->first();
    expect($tracking)->not->toBeNull();

    // Gate out via Livewire
    Livewire::test(ContainerOperationsManager::class)
        ->call('openGateOutModal', $tracking->id)
        ->set('gate_out_datetime', now()->format('Y-m-d\TH:i'))
        ->call('executeGateOut')
        ->assertHasNoErrors()
        ->assertSet('showGateOutModal', false)
        ->assertSet('feedbackType', 'success');

    expect($tracking->fresh()->status)->toBe('GATE_OUT_PORT');

    // Return empty via Livewire
    Livewire::test(ContainerOperationsManager::class)
        ->call('openReturnModal', $tracking->id)
        ->set('return_depot', 'Depot ICD Transimex')
        ->set('eir_number', 'EIR-TEST-999')
        ->set('container_condition', 'DIRTY')
        ->set('damage_repair_cost', 25.0)
        ->call('executeEmptyReturn')
        ->assertHasNoErrors()
        ->assertSet('showReturnModal', false)
        ->assertSet('feedbackType', 'success');

    $refreshed = $tracking->fresh();
    expect($refreshed->status)->toBe('RETURNED_EMPTY')
        ->and($refreshed->empty_return_depot)->toBe('Depot ICD Transimex')
        ->and($refreshed->container_condition)->toBe('DIRTY')
        ->and((float) $refreshed->damage_repair_cost)->toBe(25.0);
});

test('container operations manager can trigger print preview for EIR inspection voucher', function () {
    $this->trackingService->initializeFromShipment($this->shipment);
    $tracking = ContainerTracking::where('shipment_id', $this->shipment->id)->first();

    Livewire::test(ContainerOperationsManager::class)
        ->call('openPrintModal', $tracking->id)
        ->assertSet('showPrintModal', true)
        ->assertSet('detailTrackingId', $tracking->id);
});
