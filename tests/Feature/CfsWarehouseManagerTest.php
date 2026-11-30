<?php

use App\Livewire\Warehouse\CfsWarehouseManager;
use App\Models\BusinessPartner;
use App\Models\CfsInboundReceipt;
use App\Models\CfsStuffingPlan;
use App\Models\CfsWarehouse;
use App\Models\CfsWarehouseLocation;
use App\Models\Company;
use App\Models\Shipment;
use App\Services\Operations\FreightOperationsService;
use App\Services\Warehouse\CfsWarehouseService;
use App\Support\Tenancy\TenantContext;
use Carbon\Carbon;
use Livewire\Livewire;

beforeEach(function () {
    $this->company = Company::first();
    $this->branch = $this->company->branches()->first();
    TenantContext::setContext($this->company->id, $this->branch->id);

    $this->customer = BusinessPartner::where('company_id', $this->company->id)->first();
    $this->warehouseService = app(CfsWarehouseService::class);
    $this->opsService = app(FreightOperationsService::class);

    $this->warehouse = $this->warehouseService->getDefaultWarehouse($this->company->id, $this->branch->id);

    $this->shipment = $this->opsService->createDirectShipment([
        'customer_id' => $this->customer->id,
        'direction' => 'OUTBOUND',
        'transport_mode' => 'OCEAN',
        'vessel_name' => 'EVER GENIUS',
        'voyage_no' => '0932E',
        'master_bl_no' => 'EMCU' . mt_rand(10000000, 99999999),
        'house_bl_no' => 'HBL26-' . mt_rand(100000, 999999),
    ]);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('cfs warehouse page renders successfully with livewire component', function () {
    $response = $this->get('/warehouse/cfs');

    $response->assertStatus(200);
    $response->assertSeeLivewire(CfsWarehouseManager::class);
    $response->assertSee('CFS Warehouse &amp; Container Stuffing Management', false);
    $response->assertSee('Kho CFS Cát Lái', false);
    $response->assertSee('Tổng Lượng Hàng Trong Kho', false);
});

test('cfs warehouse service initializes default warehouse with standard zones and locations', function () {
    expect($this->warehouse)->toBeInstanceOf(CfsWarehouse::class)
        ->and($this->warehouse->warehouse_code)->toBe('CFS_CATLAI')
        ->and($this->warehouse->total_capacity_cbm)->toBeGreaterThanOrEqual(5000);

    $locations = $this->warehouse->locations;
    expect($locations->count())->toBeGreaterThanOrEqual(8);

    $zoneA = $locations->firstWhere('zone_code', 'ZONE_A');
    expect($zoneA)->not->toBeNull()
        ->and($zoneA->location_code)->toStartWith('A-');

    $coolZone = $locations->firstWhere('zone_code', 'COOL_ZONE');
    expect($coolZone)->not->toBeNull()
        ->and($coolZone->location_code)->toBe('C-COOL-01');
});

test('cfs warehouse service creates inbound receipt with tally number and updates location occupancy', function () {
    $location = $this->warehouse->locations()->first();
    $initialCbm = (float) $location->current_cbm;

    $receipt = $this->warehouseService->createInboundReceipt([
        'warehouse_id' => $this->warehouse->id,
        'customer_id' => $this->customer->id,
        'shipment_id' => $this->shipment->id,
        'receipt_type' => 'INBOUND_LCL_EXPORT',
        'hbl_number' => 'HBL26-998877',
        'shipper_name' => 'CÔNG TY DỆT MAY VIỆT TIẾN',
        'consignee_name' => 'PACIFIC BRANDS US',
        'commodity_description' => 'Áo thun cotton xuất khẩu',
        'package_type' => 'CARTON',
        'declared_pieces' => 200,
        'received_pieces' => 200,
        'damaged_pieces' => 0,
        'gross_weight_kg' => 2800.0,
        'volume_cbm' => 14.5,
        'warehouse_location_id' => $location->id,
        'free_storage_days' => 5,
        'truck_plate' => '51C-123.45',
        'driver_name' => 'Lê Văn Tám',
    ]);

    expect($receipt)->toBeInstanceOf(CfsInboundReceipt::class)
        ->and($receipt->tally_number)->toStartWith('TLY26-')
        ->and($receipt->status)->toBe('STORED')
        ->and($receipt->location_code_snapshot)->toBe($location->location_code)
        ->and($receipt->storage_last_free_day)->not->toBeNull();

    $location->refresh();
    expect($location->is_occupied)->toBeTrue()
        ->and((float) $location->current_cbm)->toBe($initialCbm + 14.5);
});

test('cfs warehouse service calculates storage fees accurately with free time and overdue days', function () {
    $receipt = $this->warehouseService->createInboundReceipt([
        'warehouse_id' => $this->warehouse->id,
        'customer_id' => $this->customer->id,
        'receipt_date' => Carbon::now()->subDays(10), // stored 10 days ago
        'free_storage_days' => 5, // 5 days free -> 5 days overdue
        'volume_cbm' => 10.0,
        'daily_storage_rate_per_cbm' => 25000.0,
        'handling_in_fee' => 150000.0,
    ]);

    $fee = $this->warehouseService->calculateStorageFee($receipt, Carbon::now());

    expect($fee['total_days'])->toBe(10)
        ->and($fee['free_days'])->toBe(5)
        ->and($fee['overdue_days'])->toBe(5)
        ->and($fee['is_overdue'])->toBeTrue()
        // 5 overdue days * 10 CBM * 25,000 VND = 1,250,000 VND
        ->and($fee['storage_fee'])->toBe(1250000.0)
        ->and($fee['handling_in_fee'])->toBe(150000.0)
        // 10 CBM * 45,000 VND = 450,000 VND handling out
        ->and($fee['handling_out_fee'])->toBe(450000.0)
        ->and($fee['total_amount'])->toBe(1850000.0);
});

test('cfs warehouse service creates container stuffing consolidation plan from multiple receipts', function () {
    $receipt1 = $this->warehouseService->createInboundReceipt([
        'warehouse_id' => $this->warehouse->id,
        'customer_id' => $this->customer->id,
        'hbl_number' => 'HBL26-001',
        'received_pieces' => 50,
        'volume_cbm' => 6.2,
        'gross_weight_kg' => 900.0,
    ]);

    $receipt2 = $this->warehouseService->createInboundReceipt([
        'warehouse_id' => $this->warehouse->id,
        'customer_id' => $this->customer->id,
        'hbl_number' => 'HBL26-002',
        'received_pieces' => 120,
        'volume_cbm' => 18.3,
        'gross_weight_kg' => 2400.0,
    ]);

    $plan = $this->warehouseService->createStuffingPlan([
        'warehouse_id' => $this->warehouse->id,
        'container_number' => 'MSCU8811223',
        'seal_number' => 'VN-S9988',
        'container_type' => '40HC',
        'destination_port' => 'USLAX',
        'vessel_voyage' => 'MSC LAUREN / 2405W',
    ], [$receipt1->id, $receipt2->id]);

    expect($plan)->toBeInstanceOf(CfsStuffingPlan::class)
        ->and($plan->stuffing_number)->toStartWith('STF26-')
        ->and($plan->status)->toBe('PLANNED')
        ->and($plan->total_packages)->toBe(170)
        ->and((float) $plan->total_cbm)->toBe(24.5)
        ->and((float) $plan->total_gross_weight_kg)->toBe(3300.0)
        ->and($plan->items->count())->toBe(2);

    $receipt1->refresh();
    $receipt2->refresh();
    expect($receipt1->status)->toBe('STUFFED')
        ->and($receipt2->status)->toBe('STUFFED');
});

test('cfs warehouse service completes stuffing and releases cargo', function () {
    $receipt = $this->warehouseService->createInboundReceipt([
        'warehouse_id' => $this->warehouse->id,
        'customer_id' => $this->customer->id,
        'volume_cbm' => 5.0,
        'warehouse_location_id' => $this->warehouse->locations()->first()->id,
    ]);

    $plan = $this->warehouseService->createStuffingPlan([
        'warehouse_id' => $this->warehouse->id,
        'container_number' => 'TGHU1122334',
        'seal_number' => 'VN-S1122',
    ], [$receipt->id]);

    $this->warehouseService->completeStuffing($plan, ['seal_number' => 'VN-S1122-FINAL']);
    $plan->refresh();
    expect($plan->status)->toBe('COMPLETED')
        ->and($plan->completed_at)->not->toBeNull()
        ->and($plan->seal_number)->toBe('VN-S1122-FINAL');

    // Test releasing cargo
    $released = $this->warehouseService->releaseCargo($receipt, ['remarks' => 'D/O Release Verified']);
    expect($released->status)->toBe('RELEASED')
        ->and($released->released_at)->not->toBeNull()
        ->and($released->total_storage_fee)->toBeGreaterThan(0);
});

test('cfs warehouse livewire component allows tab switching, creating tally, and creating stuffing plan', function () {
    Livewire::test(CfsWarehouseManager::class)
        ->assertSet('activeTab', 'RECEIPTS')
        ->call('setTab', 'STUFFING')
        ->assertSet('activeTab', 'STUFFING')
        ->call('setTab', 'LAYOUT')
        ->assertSet('activeTab', 'LAYOUT')
        ->call('setTab', 'RECEIPTS')
        // Test open and save tally
        ->call('openTallyModal')
        ->assertSet('showTallyModal', true)
        ->set('tally_customer_id', $this->customer->id)
        ->set('tally_declared_pieces', 80)
        ->set('tally_received_pieces', 80)
        ->set('tally_volume_cbm', 6.0)
        ->set('tally_weight_kg', 1200.0)
        ->call('saveTally')
        ->assertHasNoErrors()
        ->assertSee('thành công');

    $latestReceipt = CfsInboundReceipt::latest('id')->first();
    expect($latestReceipt)->not->toBeNull()
        ->and($latestReceipt->received_pieces)->toBe(80);

    // Test open and save stuffing plan
    Livewire::test(CfsWarehouseManager::class)
        ->call('openStuffingModal')
        ->assertSet('showStuffingModal', true)
        ->set('stf_container_number', 'OOLU9876543')
        ->set('stf_seal_number', 'VN-OOLU01')
        ->set('stf_selected_receipt_ids', [$latestReceipt->id])
        ->call('saveStuffing')
        ->assertHasNoErrors()
        ->assertSee('Đã lập kế hoạch đóng ghép container');

    $latestStuffing = CfsStuffingPlan::latest('id')->first();
    expect($latestStuffing)->not->toBeNull()
        ->and($latestStuffing->container_number)->toBe('OOLU9876543');

    // Test print modals
    Livewire::test(CfsWarehouseManager::class)
        ->call('openPrintTally', $latestReceipt->id)
        ->assertSet('showPrintTallyModal', true)
        ->call('openPrintStuffing', $latestStuffing->id)
        ->assertSet('showPrintStuffingModal', true);
});
