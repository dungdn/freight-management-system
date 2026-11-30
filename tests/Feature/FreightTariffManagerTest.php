<?php

use App\Livewire\Tariff\FreightTariffManager;
use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\FreightTariff;
use App\Models\TariffSurchargeRule;
use App\Services\Tariff\FreightTariffService;
use App\Support\Tenancy\TenantContext;
use Carbon\Carbon;
use Livewire\Livewire;

beforeEach(function () {
    $this->company = Company::first();
    $this->branch = $this->company->branches()->first();
    TenantContext::setContext($this->company->id, $this->branch->id);

    $this->customer = BusinessPartner::where('company_id', $this->company->id)->first();
    $this->tariffService = app(FreightTariffService::class);

    $this->tariffService->seedBaselineTariffsIfNeeded($this->company->id, $this->branch->id);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('freight tariffs page renders successfully with livewire component', function () {
    $response = $this->get('/sales/tariffs');

    $response->assertStatus(200);
    $response->assertSeeLivewire(FreightTariffManager::class);
    $response->assertSee('Freight Rate Tariffs &amp; Auto-Rating Matrix', false);
    $response->assertSee('Biểu Cước Đang Hiệu Lực', false);
    $response->assertSee('Tuyến Vận Tải Thiết Lập', false);
});

test('freight tariff service seeds baseline tariffs and surcharge rules', function () {
    $tariffs = FreightTariff::where('company_id', $this->company->id)->get();
    expect($tariffs->count())->toBeGreaterThanOrEqual(2);

    $oceanTariff = $tariffs->firstWhere('transport_mode', 'OCEAN');
    expect($oceanTariff)->not->toBeNull()
        ->and($oceanTariff->tariff_code)->toStartWith('TRF26-')
        ->and($oceanTariff->origin_port_code)->toBe('VNSGN')
        ->and($oceanTariff->lines->count())->toBeGreaterThanOrEqual(3);

    $surcharges = TariffSurchargeRule::where('company_id', $this->company->id)->get();
    expect($surcharges->count())->toBeGreaterThanOrEqual(5);

    $thc = $surcharges->firstWhere('surcharge_code', 'THC');
    expect($thc)->not->toBeNull()
        ->and((float) $thc->unit_price)->toBe(140.0)
        ->and($thc->is_active)->toBeTrue();
});

test('freight tariff service creates new custom tariff with lines', function () {
    $newTariff = $this->tariffService->createTariff([
        'company_id' => $this->company->id,
        'branch_id' => $this->branch->id,
        'tariff_name' => 'Biểu Cước Tuyến Hải Phòng đi Hamburg (DEHAM)',
        'rate_type' => 'SELLING',
        'transport_mode' => 'OCEAN',
        'origin_port_code' => 'VNHPH',
        'destination_port_code' => 'DEHAM',
        'currency_code' => 'USD',
        'transit_time_days' => 28,
        'valid_from' => Carbon::now()->startOfMonth(),
        'valid_to' => Carbon::now()->addMonths(2)->endOfMonth(),
        'status' => 'ACTIVE',
    ], [
        ['charge_name' => 'Ocean Freight 20GP', 'rate_basis' => 'PER_20GP', 'unit_price' => 1450.0],
        ['charge_name' => 'Ocean Freight 40HC', 'rate_basis' => 'PER_40HC', 'unit_price' => 1950.0],
    ]);

    expect($newTariff)->toBeInstanceOf(FreightTariff::class)
        ->and($newTariff->tariff_code)->toStartWith('TRF26-')
        ->and($newTariff->status)->toBe('ACTIVE')
        ->and($newTariff->lines->count())->toBe(2);

    $line40 = $newTariff->lines->firstWhere('rate_basis', 'PER_40HC');
    expect($line40)->not->toBeNull()
        ->and((float) $line40->unit_price)->toBe(1950.0);
});

test('freight tariff service finds applicable tariffs by trade lane and mode', function () {
    $tariffs = $this->tariffService->findApplicableTariffs('OCEAN', 'SELLING', 'VNSGN', 'USLAX');

    expect($tariffs->count())->toBeGreaterThanOrEqual(1);

    $matched = $tariffs->first();
    expect($matched->origin_port_code)->toBe('VNSGN')
        ->and($matched->destination_port_code)->toBe('USLAX')
        ->and($matched->rate_type)->toBe('SELLING');
});

test('freight tariff service calculates auto rating with base freight and mandatory surcharges', function () {
    $rating = $this->tariffService->calculateAutoRating([
        'transport_mode' => 'OCEAN',
        'origin_port_code' => 'VNSGN',
        'destination_port_code' => 'USLAX',
        'container_basis' => 'PER_40HC',
        'container_quantity' => 2,
    ]);

    expect($rating['transport_mode'])->toBe('OCEAN')
        ->and($rating['currency'])->toBe('USD')
        ->and($rating['total_selling'])->toBeGreaterThan(5000.0)
        ->and($rating['total_buying'])->toBeGreaterThan(4000.0)
        ->and($rating['projected_profit'])->toBeGreaterThan(0)
        ->and($rating['projected_margin_percent'])->toBeGreaterThan(0);

    // Verify surcharges are present (THC, BAF, LSS)
    $breakdownNames = collect($rating['breakdowns'])->pluck('charge_name')->toArray();
    expect($breakdownNames)->toContain('Ocean Freight (PER_40HC)')
        ->and(collect($breakdownNames)->filter(fn($n) => str_contains($n, 'THC'))->count())->toBeGreaterThan(0);
});

test('freight tariff service calculates auto rating for air cargo weight breaks', function () {
    $rating = $this->tariffService->calculateAutoRating([
        'transport_mode' => 'AIR',
        'origin_port_code' => 'SGN',
        'destination_port_code' => 'FRA',
        'chargeable_weight_kg' => 650.0,
    ]);

    expect($rating['transport_mode'])->toBe('AIR')
        ->and($rating['total_selling'])->toBeGreaterThan(2000.0);

    $airFreightLine = collect($rating['breakdowns'])->firstWhere('rate_basis', 'PER_KG_500PLUS');
    expect($airFreightLine)->not->toBeNull()
        ->and($airFreightLine['quantity'])->toBe(650.0);
});

test('freight tariff manager livewire component allows tab switching, creating tariff, and running simulation', function () {
    Livewire::test(FreightTariffManager::class)
        ->assertSet('activeTab', 'TARIFFS')
        ->call('setTab', 'SIMULATOR')
        ->assertSet('activeTab', 'SIMULATOR')
        ->call('setTab', 'SURCHARGES')
        ->assertSet('activeTab', 'SURCHARGES')
        ->call('setTab', 'TARIFFS')
        // Test open and save tariff
        ->call('openTariffModal')
        ->assertSet('showTariffModal', true)
        ->set('new_tariff_name', 'Biểu Cước Test Đà Nẵng - Singapore')
        ->set('new_origin_port', 'VNDAD')
        ->set('new_destination_port', 'SGSIN')
        ->call('saveTariff')
        ->assertHasNoErrors()
        ->assertSee('thành công');

    $latestTariff = FreightTariff::latest('id')->first();
    expect($latestTariff)->not->toBeNull()
        ->and($latestTariff->origin_port_code)->toBe('VNDAD');

    // Test simulation
    Livewire::test(FreightTariffManager::class)
        ->set('sim_mode', 'OCEAN')
        ->set('sim_container_quantity', 3)
        ->call('runSimulation')
        ->assertSet('sim_result.transport_mode', 'OCEAN');

    // Test print modal
    Livewire::test(FreightTariffManager::class)
        ->call('openPrintModal', $latestTariff->id)
        ->assertSet('showPrintModal', true)
        ->assertSee('FREIGHT TARIFF NOTICE');
});
