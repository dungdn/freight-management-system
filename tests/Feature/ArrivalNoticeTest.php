<?php

use App\Livewire\Docs\ArrivalNoticeManager;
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
        'vessel_name' => 'EVER GENIUS',
        'voyage_no' => '0555-012W',
    ]);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('arrival notice page renders successfully with livewire component', function () {
    $response = $this->get('/docs/arrival-notices');

    $response->assertStatus(200);
    $response->assertSeeLivewire(ArrivalNoticeManager::class);
    $response->assertSee('Arrival Notices');
    $response->assertSee('Giấy Báo Hàng Đến');
});

test('document issuance service can generate, dispatch, and convert arrival notice to delivery order', function () {
    $doc = $this->docService->createArrivalNotice($this->shipment, [
        'consignee_name' => 'SAMSUNG ELECTRONICS VIETNAM CO., LTD',
        'consignee_address' => 'YEN PHONG INDUSTRIAL ZONE, BAC NINH',
        'shipper_name' => 'SAMSUNG DISPLAY CO., LTD KOREA',
        'free_time_days' => 14,
        'cfs_warehouse' => 'CAT LAI CFS WAREHOUSE 02',
    ]);

    expect($doc)->not->toBeNull()
        ->and($doc->document_number)->toStartWith('AN26-')
        ->and($doc->status)->toBe('DRAFT')
        ->and($doc->consignee_name)->toBe('SAMSUNG ELECTRONICS VIETNAM CO., LTD')
        ->and($doc->items)->not->toBeEmpty();

    // Dispatch A/N
    $dispatchedDoc = $this->docService->dispatchArrivalNotice($doc);
    expect($dispatchedDoc->status)->toBe('ISSUED')
        ->and($dispatchedDoc->revisions)->not->toBeEmpty();

    // Verify milestone recorded
    $lastEvent = $this->shipment->events()->first();
    expect($lastEvent)->not->toBeNull()
        ->and($lastEvent->event_code)->toBe('AN_SENT');

    // Convert to Delivery Order
    $doDoc = $this->docService->convertArrivalNoticeToDeliveryOrder($dispatchedDoc);
    expect($doDoc)->not->toBeNull()
        ->and($doDoc->document_number)->toStartWith('DO26-')
        ->and($doDoc->consignee_name)->toBe('SAMSUNG ELECTRONICS VIETNAM CO., LTD')
        ->and($dispatchedDoc->fresh()->remarks)->toContain('CONVERTED TO D/O');
});

test('arrival notice livewire manager can create, dispatch, and trigger print modal', function () {
    Livewire::test(ArrivalNoticeManager::class)
        ->set('selected_shipment_id', $this->shipment->id)
        ->set('consignee_name', 'VINFAST AUTO LLC')
        ->set('consignee_address', 'CAT HAI ISLAND, HAI PHONG')
        ->set('shipper_name', 'BOSCH AUTOMOTIVE GMBH')
        ->set('free_time_days', 7)
        ->call('storeArrivalNotice')
        ->assertHasNoErrors()
        ->assertSet('showCreateModal', false);

    $anTypeId = DocumentType::where('code', 'AN')->value('id');
    $doc = ShipmentDocument::where('shipment_id', $this->shipment->id)
        ->where('document_type_id', $anTypeId)
        ->first();

    expect($doc)->not->toBeNull()
        ->and($doc->document_number)->toStartWith('AN26-')
        ->and($doc->consignee_name)->toBe('VINFAST AUTO LLC');

    // Dispatch via Livewire
    Livewire::test(ArrivalNoticeManager::class)
        ->call('dispatchNotice', $doc->id)
        ->assertHasNoErrors();

    expect($doc->fresh()->status)->toBe('ISSUED');

    // Convert to D/O via Livewire
    Livewire::test(ArrivalNoticeManager::class)
        ->call('convertToDeliveryOrder', $doc->id)
        ->assertHasNoErrors();

    expect($doc->fresh()->remarks)->toContain('CONVERTED TO D/O');

    // Open Print Modal via Livewire
    Livewire::test(ArrivalNoticeManager::class)
        ->call('printDocument', $doc->id)
        ->assertSet('showPrintModal', true)
        ->assertSet('detailDocumentId', $doc->id)
        ->assertSee('GIẤY BÁO HÀNG ĐẾN')
        ->assertSee('ARRIVAL NOTICE')
        ->assertSee($doc->document_number);
});
