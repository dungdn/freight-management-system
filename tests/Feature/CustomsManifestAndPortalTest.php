<?php

use App\Livewire\Operations\CustomsManifestManager;
use App\Livewire\Portal\CustomerSelfServicePortal;
use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\CustomsManifest;
use App\Models\SalesInquiry;
use App\Models\Shipment;
use App\Models\ShipmentCargoItem;
use App\Services\Edi\CustomsManifestService;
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
    $this->manifestService = app(CustomsManifestService::class);

    $this->shipment = $this->opsService->createDirectShipment([
        'customer_id' => $this->customer->id,
        'carrier_partner_id' => $this->carrier ? $this->carrier->id : null,
        'direction' => 'OUTBOUND',
        'transport_mode' => 'OCEAN',
        'vessel_name' => 'EVER GENIUS',
        'voyage_no' => '0932E',
        'master_bl_no' => 'EMCU' . mt_rand(10000000, 99999999),
        'house_bl_no' => 'HBL26-' . mt_rand(100000, 999999),
    ]);

    ShipmentCargoItem::create([
        'shipment_id' => $this->shipment->id,
        'container_number' => 'EITU' . mt_rand(1000000, 9999999),
        'seal_number' => 'VN-EMC01',
        'package_count' => 450,
        'gross_weight_kg' => 22000,
        'volume_cbm' => 58.2,
    ]);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('customs manifest page renders successfully with livewire component', function () {
    $response = $this->get('/operations/customs-manifest');

    $response->assertStatus(200);
    $response->assertSeeLivewire(CustomsManifestManager::class);
    $response->assertSee('Vietnam Customs E-Manifest &amp; EDIFACT', false);
    $response->assertSee('Tổng Số Bản Khai', false);
});

test('customer self service portal renders successfully with livewire component', function () {
    $response = $this->get('/portal');

    $response->assertStatus(200);
    $response->assertSeeLivewire(CustomerSelfServicePortal::class);
    $response->assertSee('Customer Self-Service Portal', false);
    $response->assertSee('Cổng Dịch Vụ Khách Hàng', false);
});

test('customs manifest service can create, validate, and generate VNACCS XML and EDIFACT CUSCAR', function () {
    $manifest = $this->manifestService->createDraftManifest($this->shipment, [
        'customs_sub_department_code' => '02CI',
    ]);

    expect($manifest)->toBeInstanceOf(CustomsManifest::class)
        ->and($manifest->manifest_ref_no)->toStartWith('MNF26-')
        ->and($manifest->status)->toBe('DRAFT')
        ->and($manifest->total_packages)->toBe(450)
        ->and((float) $manifest->total_gross_weight_kg)->toBe(22000.0);

    // Validate
    $validation = $this->manifestService->validateManifest($manifest);
    expect($validation['is_valid'])->toBeTrue()
        ->and($manifest->fresh()->status)->toBe('VALIDATED');

    // Generate VNACCS XML
    $xml = $this->manifestService->generateVnaccsXml($manifest);
    expect($xml)->toContain('<Declaration')
        ->and($xml)->toContain('<MessageReference>' . $manifest->manifest_ref_no . '</MessageReference>')
        ->and($xml)->toContain('<MasterBillOfLadingNumber>' . $this->shipment->master_bl_no . '</MasterBillOfLadingNumber>')
        ->and($manifest->fresh()->submission_xml)->not->toBeEmpty();

    // Generate EDIFACT CUSCAR
    $edi = $this->manifestService->generateEdifactCuscar($manifest);
    expect($edi)->toContain('UNB+UNOA:2')
        ->and($edi)->toContain('CUSCAR:D:95B:UN:CUSRES')
        ->and($edi)->toContain($manifest->manifest_ref_no);
});

test('customs manifest service can submit to national single window and record acceptance', function () {
    $manifest = $this->manifestService->createDraftManifest($this->shipment);

    $submitted = $this->manifestService->submitToNationalSingleWindow($manifest);

    expect($submitted->status)->toBe('SUBMITTED')
        ->and($submitted->nsw_declaration_id)->toStartWith('NSW-VN-')
        ->and($submitted->submitted_at)->not->toBeNull();

    // Acceptance
    $accepted = $this->manifestService->recordCustomsAcceptance($submitted, 'ACCEPTED', 'Thông quan thành công');

    expect($accepted->status)->toBe('ACCEPTED')
        ->and($accepted->cleared_at)->not->toBeNull();
});

test('customs manifest livewire manager can create, validate, and trigger file downloads', function () {
    $component = Livewire::test(CustomsManifestManager::class)
        ->call('openCreateModal', $this->shipment->id)
        ->assertSet('showCreateModal', true)
        ->call('createManifest')
        ->assertSet('showCreateModal', false);

    $manifest = CustomsManifest::where('shipment_id', $this->shipment->id)->first();
    expect($manifest)->not->toBeNull();

    $component->call('validateDeclaration', $manifest->id);
    expect($manifest->fresh()->status)->toBe('VALIDATED');

    // Test XML and EDI downloads
    $component->call('downloadXml', $manifest->id)
        ->assertFileDownloaded("VNACCS_MANIFEST_{$manifest->manifest_ref_no}.xml");

    $component->call('downloadEdi', $manifest->id)
        ->assertFileDownloaded("EDIFACT_CUSCAR_{$manifest->manifest_ref_no}.edi");

    // Modal print preview
    $component->call('openPrint', $manifest->id)
        ->assertSet('showPrintModal', true)
        ->call('closePrint')
        ->assertSet('showPrintModal', false);
});

test('customer self service portal can switch tabs, open tracking drawer, and submit inquiry', function () {
    $component = Livewire::test(CustomerSelfServicePortal::class)
        ->set('selectedCustomerId', $this->customer->id)
        ->call('setTab', 'DOCUMENTS')
        ->assertSet('activeTab', 'DOCUMENTS')
        ->call('setTab', 'INQUIRY')
        ->assertSet('activeTab', 'INQUIRY');

    // Submit inquiry
    $component->set('inquiryOrigin', 'Cảng Cát Lái (VNSGN)')
        ->set('inquiryDestination', 'Cảng Los Angeles (USLAX)')
        ->set('inquiryMode', 'OCEAN')
        ->set('inquiryCargoDesc', 'Hàng May Mặc Xuất Khẩu')
        ->set('inquiryWeight', '15000')
        ->set('inquiryVolume', '45')
        ->set('inquiryReadyDate', '2026-12-05')
        ->set('inquiryNotes', 'Yêu cầu container 40HC sạch')
        ->call('submitInquiry');

    expect($component->get('portalSuccessMessage'))->toContain('Yêu cầu báo giá / booking')
        ->and(SalesInquiry::where('business_partner_id', $this->customer->id)->count())->toBeGreaterThan(0);

    // Open tracking
    $component->call('openTracking', $this->shipment->id)
        ->assertSet('showTrackingDrawer', true)
        ->call('closeTracking')
        ->assertSet('showTrackingDrawer', false);
});
