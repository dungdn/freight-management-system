<?php

use App\Livewire\Master\MasterDataWorkbench;
use App\Models\Airport;
use App\Models\Branch;
use App\Models\ChargeCode;
use App\Models\Company;
use App\Models\Country;
use App\Models\Currency;
use App\Models\ExchangeRate;
use App\Models\NumberingSequence;
use App\Models\Port;
use App\Models\SystemAuditLog;
use App\Services\Master\MasterDataService;
use App\Support\Tenancy\TenantContext;
use Livewire\Livewire;

beforeEach(function () {
    $this->company = Company::first();
    $this->branch = $this->company->branches()->first();
    TenantContext::setContext($this->company->id, $this->branch->id);

    $this->masterService = app(MasterDataService::class);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('all 5 master data and system workbench routes render livewire component on correct tabs', function () {
    $routes = [
        '/master/ports-airports',
        '/master/charge-codes',
        '/master/exchange-rates',
        '/system/branches',
        '/system/sequences',
    ];

    foreach ($routes as $url) {
        $response = $this->get($url);
        $response->assertStatus(200);
        $response->assertSeeLivewire(MasterDataWorkbench::class);
    }
});

test('master data service creates and toggles ports and airports with audit logging', function () {
    $country = Country::first();
    $unlocode = 'Z' . strtoupper(substr(md5((string) rand()), 0, 4));
    $iata = 'Z' . strtoupper(substr(md5((string) rand()), 0, 2));

    $port = $this->masterService->createPort([
        'country_id' => $country->id,
        'unlocode' => $unlocode,
        'name' => 'Test International Seaport',
        'port_type' => 'SEAPORT',
    ]);

    expect($port->unlocode)->toBe($unlocode)
        ->and($port->is_active)->toBeTrue();

    $this->masterService->togglePortActive($port);
    $port->refresh();
    expect($port->is_active)->toBeFalse();

    $airport = $this->masterService->createAirport([
        'country_id' => $country->id,
        'iata_code' => $iata,
        'icao_code' => 'V' . $iata,
        'name' => 'Test Cargo Hub Airport',
    ]);

    expect($airport->iata_code)->toBe($iata)
        ->and(SystemAuditLog::where('action', 'PORT_CREATED')->where('entity_reference', $unlocode)->exists())->toBeTrue()
        ->and(SystemAuditLog::where('action', 'AIRPORT_CREATED')->where('entity_reference', $iata)->exists())->toBeTrue();
});

test('master data service creates charge codes and records commercial FX exchange rates', function () {
    $code = 'TST' . rand(100, 999);
    $charge = $this->masterService->createChargeCode([
        'company_id' => $this->company->id,
        'code' => $code,
        'name' => 'Test Congestion Surcharge',
        'default_unit' => 'CONTAINER',
        'is_taxable' => true,
    ]);

    expect($charge->code)->toBe($code)
        ->and($charge->is_active)->toBeTrue();

    $usd = Currency::where('code', 'USD')->first();
    $vnd = Currency::where('code', 'VND')->first();

    $fx = $this->masterService->createExchangeRate([
        'company_id' => $this->company->id,
        'from_currency_id' => $usd->id,
        'to_currency_id' => $vnd->id,
        'rate_type' => 'COMMERCIAL',
        'rate' => 25580.50,
        'effective_at' => now(),
        'source' => 'VCB',
    ]);

    expect((float) $fx->rate)->toBe(25580.5)
        ->and($fx->source)->toBe('VCB')
        ->and(SystemAuditLog::where('action', 'EXCHANGE_RATE_UPDATED')->exists())->toBeTrue();
});

test('master data service creates branch and configures numbering sequences with preview', function () {
    $branchCode = 'BR' . rand(100, 999);
    $branch = $this->masterService->createBranch([
        'company_id' => $this->company->id,
        'code' => $branchCode,
        'name' => 'Can Tho Mekong Branch',
        'is_head_office' => false,
    ]);

    expect($branch->code)->toBe($branchCode);

    $docType = 'TEST_DOC_' . rand(100, 999);
    $seq = $this->masterService->upsertNumberingSequence([
        'company_id' => $this->company->id,
        'document_type' => $docType,
        'prefix' => 'TD26-',
        'padding' => 5,
        'next_number' => 42,
        'reset_policy' => 'YEARLY',
    ]);

    expect($this->masterService->previewNextNumber($seq))->toBe('TD26-00042');
});

test('master data workbench livewire component switches all 5 tabs and creates charge code & sequence', function () {
    $chargeCode = 'LW' . rand(1000, 9999);
    $docType = 'LW_SEQ_' . rand(100, 999);

    Livewire::test(MasterDataWorkbench::class, ['initialTab' => 'PORTS'])
        ->assertSet('activeTab', 'PORTS')
        ->call('setTab', 'CHARGES')
        ->assertSet('activeTab', 'CHARGES')
        ->set('c_code', $chargeCode)
        ->set('c_name', 'Livewire Terminal Handling Test')
        ->set('c_unit', 'BL')
        ->call('saveChargeCode')
        ->assertHasNoErrors()
        ->call('setTab', 'FX_RATES')
        ->assertSet('activeTab', 'FX_RATES')
        ->call('setTab', 'BRANCHES')
        ->assertSet('activeTab', 'BRANCHES')
        ->call('setTab', 'SEQUENCES')
        ->assertSet('activeTab', 'SEQUENCES')
        ->call('openEditSequenceModal')
        ->assertSet('showSequenceModal', true)
        ->set('s_document_type', $docType)
        ->set('s_prefix', 'LW26-')
        ->set('s_padding', 5)
        ->set('s_next_number', 7)
        ->call('saveSequence')
        ->assertSet('showSequenceModal', false)
        ->assertHasNoErrors();

    expect(ChargeCode::where('code', $chargeCode)->exists())->toBeTrue();
    expect(NumberingSequence::where('document_type', $docType)->exists())->toBeTrue();
});
