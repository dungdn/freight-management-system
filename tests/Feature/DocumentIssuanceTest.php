<?php

use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\Shipment;
use App\Models\ShipmentDocument;
use App\Services\Documentation\DocumentIssuanceService;
use App\Services\Operations\FreightOperationsService;
use App\Support\Tenancy\TenantContext;

beforeEach(function () {
    $this->company = Company::first();
    $this->branch = $this->company->branches()->first();
    TenantContext::setContext($this->company->id, $this->branch->id);

    $this->customer = BusinessPartner::where('company_id', $this->company->id)->first();
    $this->opsService = app(FreightOperationsService::class);
    $this->docService = app(DocumentIssuanceService::class);

    // Create a sample shipment for documentation testing
    $this->shipment = $this->opsService->createDirectShipment([
        'customer_id' => $this->customer->id,
        'direction' => 'OUTBOUND',
        'transport_mode' => 'OCEAN',
        'vessel_name' => 'MSC BEATRICE',
        'voyage_no' => '2401E',
        'etd' => now()->addDays(2),
        'eta' => now()->addDays(25),
    ], [
        [
            'container_number' => 'MSCU1234567',
            'seal_number' => 'SL889900',
            'package_count' => 800,
            'package_type_code' => 'CTN',
            'gross_weight_kg' => 18500,
            'volume_cbm' => 58,
            'description' => 'Electronic Circuit Boards and Components',
        ]
    ]);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('document issuance service creates draft HBL from shipment with items and numbering', function () {
    $doc = $this->docService->createHblDraft($this->shipment, [
        'shipper_name' => 'VINFAST AUTO LOGISTICS',
        'consignee_name' => 'TO ORDER OF VIETINBANK',
        'freight_term' => 'PREPAID',
    ]);

    expect($doc)->toBeInstanceOf(ShipmentDocument::class)
        ->and($doc->document_number)->toStartWith('HBL26-')
        ->and($doc->status)->toBe('DRAFT')
        ->and($doc->release_type)->toBe('ORIGINAL')
        ->and($doc->shipper_name)->toBe('VINFAST AUTO LOGISTICS')
        ->and($doc->consignee_name)->toBe('TO ORDER OF VIETINBANK')
        ->and($doc->items)->toHaveCount(1)
        ->and($doc->items->first()->container_number)->toBe('MSCU1234567')
        ->and($this->shipment->fresh()->house_bl_no)->toBe($doc->document_number);
});

test('approving and issuing document creates immutable revision snapshot and records milestone', function () {
    $doc = $this->docService->createHblDraft($this->shipment);

    // 1. Approve
    $this->docService->approveDocument($doc);
    expect($doc->fresh()->status)->toBe('APPROVED');

    // 2. Issue formal Original 3/3
    $this->docService->issueDocument($doc, 'ORIGINAL');

    $freshDoc = $doc->fresh();
    expect($freshDoc->status)->toBe('ISSUED')
        ->and($freshDoc->release_type)->toBe('ORIGINAL')
        ->and($freshDoc->revisions)->toHaveCount(1);

    $revision = $freshDoc->revisions->first();
    expect($revision->revision_number)->toBe(1)
        ->and($revision->document_snapshot)->toBeArray()
        ->and($revision->document_snapshot['document_number'])->toBe($doc->document_number);

    // Check milestone event on shipment
    $hblEvent = $this->shipment->events()->where('event_code', 'HBL_ISSUED')->first();
    expect($hblEvent)->not->toBeNull();
});

test('releasing telex updates release type and logs milestone', function () {
    $doc = $this->docService->createHblDraft($this->shipment);
    $this->docService->issueDocument($doc);

    $this->docService->releaseTelex($doc, 'TLX-VN-2026-999');

    $fresh = $doc->fresh();
    expect($fresh->release_type)->toBe('TELEX_RELEASE')
        ->and($fresh->status)->toBe('RELEASED')
        ->and($fresh->remarks)->toContain('TELEX RELEASE AUTHORIZED');

    $telexEvent = $this->shipment->events()->where('event_code', 'TELEX_RELEASED')->first();
    expect($telexEvent)->not->toBeNull();
});
