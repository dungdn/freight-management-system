<?php

use App\Livewire\Docs\DeliveryOrderManager;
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
        'direction' => 'INBOUND',
        'transport_mode' => 'OCEAN',
        'vessel_name' => 'ONE HONOLULU',
        'voyage_no' => '2608E',
    ]);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('delivery order page renders successfully with livewire component', function () {
    $response = $this->get('/docs/delivery-orders');

    $response->assertStatus(200);
    $response->assertSeeLivewire(DeliveryOrderManager::class);
    $response->assertSee('Delivery Orders');
    $response->assertSee('Lệnh Giao Hàng');
});

test('document issuance service can generate, issue, and release electronic delivery order', function () {
    $doc = $this->docService->createDeliveryOrder($this->shipment, [
        'consignee_name' => 'LG ELECTRONICS VIETNAM HAIPHONG CO., LTD',
        'consignee_address' => 'TRANG DUE INDUSTRIAL PARK, HAI PHONG',
        'shipper_name' => 'LG DISPLAY CO., LTD KOREA',
        'free_time_days' => 14,
        'e_do_pin' => 'EDO-TEST1234',
    ]);

    expect($doc)->not->toBeNull()
        ->and($doc->document_number)->toStartWith('DO26-')
        ->and($doc->status)->toBe('DRAFT')
        ->and($doc->consignee_name)->toBe('LG ELECTRONICS VIETNAM HAIPHONG CO., LTD')
        ->and($doc->items)->not->toBeEmpty();

    // Issue D/O
    $issuedDoc = $this->docService->issueDeliveryOrder($doc);
    expect($issuedDoc->status)->toBe('ISSUED')
        ->and($issuedDoc->revisions)->not->toBeEmpty();

    // Verify milestone recorded
    $lastEvent = $this->shipment->events()->first();
    expect($lastEvent)->not->toBeNull()
        ->and($lastEvent->event_code)->toBe('DO_ISSUED');

    // Release electronic e-DO
    $releasedDoc = $this->docService->releaseDeliveryOrder($issuedDoc, 'CAT_LAI_TOS');
    expect($releasedDoc->status)->toBe('RELEASED')
        ->and($releasedDoc->remarks)->toContain('e-DO RELEASED TO PORT SYSTEM');
});

test('delivery order livewire manager can create, issue, and trigger print modal', function () {
    Livewire::test(DeliveryOrderManager::class)
        ->set('selected_shipment_id', $this->shipment->id)
        ->set('consignee_name', 'VINFAST COMMERCIAL & SERVICE LLC')
        ->set('consignee_address', 'DINH VU ECONOMIC ZONE, HAI PHONG')
        ->set('shipper_name' ,'SIEMENS AG GERMANY')
        ->set('free_time_days', 7)
        ->call('storeDeliveryOrder')
        ->assertHasNoErrors()
        ->assertSet('showCreateModal', false);

    $doTypeId = DocumentType::where('code', 'DO')->value('id');
    $doc = ShipmentDocument::where('shipment_id', $this->shipment->id)
        ->where('document_type_id', $doTypeId)
        ->first();

    expect($doc)->not->toBeNull()
        ->and($doc->document_number)->toStartWith('DO26-')
        ->and($doc->consignee_name)->toBe('VINFAST COMMERCIAL & SERVICE LLC');

    // Issue via Livewire
    Livewire::test(DeliveryOrderManager::class)
        ->call('issueDocument', $doc->id)
        ->assertHasNoErrors();

    expect($doc->fresh()->status)->toBe('ISSUED');

    // Open Print Modal via Livewire
    Livewire::test(DeliveryOrderManager::class)
        ->call('printDocument', $doc->id)
        ->assertSet('showPrintModal', true)
        ->assertSet('detailDocumentId', $doc->id)
        ->assertSee('LỆNH GIAO HÀNG')
        ->assertSee('DELIVERY ORDER')
        ->assertSee($doc->document_number);
});
