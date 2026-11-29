<?php

use App\Livewire\Docs\HblManager;
use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\Shipment;
use App\Models\ShipmentDocument;
use App\Services\Operations\FreightOperationsService;
use App\Support\Tenancy\TenantContext;
use Livewire\Livewire;

beforeEach(function () {
    $this->company = Company::first();
    $this->branch = $this->company->branches()->first();
    TenantContext::setContext($this->company->id, $this->branch->id);

    $this->customer = BusinessPartner::where('company_id', $this->company->id)->first();
    $this->opsService = app(FreightOperationsService::class);

    $this->shipment = $this->opsService->createDirectShipment([
        'customer_id' => $this->customer->id,
        'direction' => 'OUTBOUND',
        'transport_mode' => 'OCEAN',
        'vessel_name' => 'EVER GENIUS',
        'voyage_no' => '0555-012W',
    ]);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('hbl documentation page renders successfully with livewire component', function () {
    $response = $this->get('/docs/hbl');

    $response->assertStatus(200);
    $response->assertSeeLivewire(HblManager::class);
    $response->assertSee('House Bill of Lading');
    $response->assertSee('Issue House B/L');
});

test('hbl manager can generate draft B/L from shipment', function () {
    Livewire::test(HblManager::class)
        ->set('selected_shipment_id', $this->shipment->id)
        ->set('shipper_name', 'SAMSUNG ELECTRONICS VIETNAM')
        ->set('shipper_address', 'YEN PHONG INDUSTRIAL ZONE, BAC NINH')
        ->set('consignee_name', 'SAMSUNG AMERICA INC')
        ->set('consignee_address', 'RIDGEFIELD PARK, NJ, USA')
        ->set('freight_term', 'PREPAID')
        ->call('generateHbl')
        ->assertHasNoErrors()
        ->assertSet('showGenerateModal', false)
        ->assertSet('showDetailDrawer', true);

    $doc = ShipmentDocument::where('shipment_id', $this->shipment->id)->first();
    expect($doc)->not->toBeNull()
        ->and($doc->document_number)->toStartWith('HBL26-')
        ->and($doc->shipper_name)->toBe('SAMSUNG ELECTRONICS VIETNAM')
        ->and($doc->consignee_name)->toBe('SAMSUNG AMERICA INC');
});

test('hbl manager can approve and issue B/L seamlessly', function () {
    $comp = Livewire::test(HblManager::class)
        ->set('selected_shipment_id', $this->shipment->id)
        ->set('shipper_name', 'LG ELECTRONICS VIETNAM')
        ->set('consignee_name', 'LG US LOGISTICS')
        ->set('freight_term', 'PREPAID')
        ->call('generateHbl');

    $doc = ShipmentDocument::where('shipment_id', $this->shipment->id)->first();

    // 1. Approve
    $comp->call('approveHbl', $doc->id);
    expect($doc->fresh()->status)->toBe('APPROVED');

    // 2. Issue Original 3/3
    $comp->call('issueHbl', $doc->id, 'ORIGINAL');
    expect($doc->fresh()->status)->toBe('ISSUED')
        ->and($doc->fresh()->release_type)->toBe('ORIGINAL');

    // 3. Release Telex
    $comp->call('releaseTelexHbl', $doc->id);
    expect($doc->fresh()->status)->toBe('RELEASED')
        ->and($doc->fresh()->release_type)->toBe('TELEX_RELEASE');
});
