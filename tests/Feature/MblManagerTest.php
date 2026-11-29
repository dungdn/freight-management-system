<?php

use App\Livewire\Docs\MblManager;
use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\DocumentType;
use App\Models\Shipment;
use App\Models\ShipmentDocument;
use App\Services\Documentation\DocumentIssuanceService;
use App\Services\Operations\FreightOperationsService;
use App\Support\Tenancy\TenantContext;
use Livewire\Livewire;

beforeEach(function () {
    $this->company = Company::first();
    $this->branch = $this->company->branches()->first();
    TenantContext::setContext($this->company->id, $this->branch->id);

    $this->customer = BusinessPartner::where('company_id', $this->company->id)->first();
    $this->opsService = app(FreightOperationsService::class);
    $this->docService = app(DocumentIssuanceService::class);

    $this->shipment = $this->opsService->createDirectShipment([
        'customer_id' => $this->customer->id,
        'direction' => 'OUTBOUND',
        'transport_mode' => 'OCEAN',
        'vessel_name' => 'ONE HARBOUR',
        'voyage_no' => '045E',
    ]);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('mbl documentation page renders successfully with livewire component', function () {
    $response = $this->get('/docs/mbl');

    $response->assertStatus(200);
    $response->assertSeeLivewire(MblManager::class);
    $response->assertSee('Master Bill of Lading');
    $response->assertSee('Lập Vận Đơn Chủ');
});

test('mbl manager can generate draft Master B/L from shipment', function () {
    Livewire::test(MblManager::class)
        ->set('selected_shipment_id', $this->shipment->id)
        ->set('shipper_name', 'CARGO FMS LOGISTICS VIETNAM CO., LTD.')
        ->set('consignee_name', 'GLOBAL FREIGHT PARTNERS USA INC')
        ->set('freight_term', 'PREPAID')
        ->set('vessel_name', 'ONE HARBOUR')
        ->set('voyage_no', '045E')
        ->call('generateMbl')
        ->assertHasNoErrors()
        ->assertSet('showGenerateModal', false)
        ->assertSet('showDetailDrawer', true);

    $mblTypeId = DocumentType::where('code', 'MBL')->value('id');
    $doc = ShipmentDocument::where('shipment_id', $this->shipment->id)
        ->where('document_type_id', $mblTypeId)
        ->first();

    expect($doc)->not->toBeNull()
        ->and($doc->document_number)->toStartWith('MBL26-')
        ->and($doc->shipper_name)->toBe('CARGO FMS LOGISTICS VIETNAM CO., LTD.')
        ->and($doc->consignee_name)->toBe('GLOBAL FREIGHT PARTNERS USA INC')
        ->and($this->shipment->fresh()->master_bl_no)->toBe($doc->document_number);
});

test('mbl manager can confirm carrier official b/l number and update shipment', function () {
    $carrierBl = 'ONEU' . mt_rand(10000000, 99999999);

    // Generate draft first
    $doc = $this->docService->createMblDraft($this->shipment, [
        'shipper_name' => 'CARGO FMS LOGISTICS VIETNAM',
        'consignee_name' => 'OVERSEAS PARTNER AGENT',
    ]);

    expect($doc->status)->toBe('DRAFT');

    // Confirm Carrier B/L
    Livewire::test(MblManager::class)
        ->set('confirm_mbl_id', $doc->id)
        ->set('confirm_carrier_bl_no', $carrierBl)
        ->set('confirm_on_board_date', '2026-11-29')
        ->call('confirmCarrierBl')
        ->assertHasNoErrors()
        ->assertSet('showConfirmModal', false);

    $docFresh = $doc->fresh();
    expect($docFresh->status)->toBe('ISSUED')
        ->and($docFresh->document_number)->toBe($carrierBl)
        ->and($this->shipment->fresh()->master_bl_no)->toBe($carrierBl);
});

test('mbl manager can surrender master b/l at origin via telex release', function () {
    $mskuBl = 'MSKU' . mt_rand(10000000, 99999999);
    $doc = $this->docService->createMblDraft($this->shipment);
    $this->docService->confirmCarrierMbl($doc, $mskuBl);

    Livewire::test(MblManager::class)
        ->call('surrenderMbl', $doc->id)
        ->assertHasNoErrors();

    $docFresh = $doc->fresh();
    expect($docFresh->status)->toBe('SURRENDERED')
        ->and($docFresh->release_type)->toBe('TELEX_RELEASE')
        ->and($docFresh->remarks)->toContain('CARRIER MBL SURRENDERED');
});

test('mbl manager correctly links consolidated house b/ls in consolidation manifest', function () {
    $cosuBl = 'COSU' . mt_rand(10000000, 99999999);

    // Create MBL
    $mbl = $this->docService->createMblDraft($this->shipment, [
        'carrier_bl_no' => $cosuBl,
    ]);

    // Create HBL for this shipment
    $hbl = $this->docService->createHblDraft($this->shipment, [
        'shipper_name' => 'DIRECT SHIPPER CO LTD',
        'consignee_name' => 'DIRECT BUYER CORP',
    ]);

    $comp = Livewire::test(MblManager::class)
        ->call('openDetail', $mbl->id);

    $hbls = $comp->get('consolidatedHbls');
    expect($hbls->count())->toBeGreaterThanOrEqual(1)
        ->and($hbls->first()->document_number)->toBe($hbl->document_number);
});
