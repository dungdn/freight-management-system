<?php

use App\Livewire\Schedule\CarrierScheduleManager;
use App\Models\BusinessPartner;
use App\Models\CarrierSchedule;
use App\Models\Company;
use App\Models\Port;
use App\Models\ScheduleDelayAlert;
use App\Models\Shipment;
use App\Models\ShipmentEvent;
use App\Services\Schedule\CarrierScheduleService;
use App\Support\Tenancy\TenantContext;
use Carbon\Carbon;
use Livewire\Livewire;

beforeEach(function () {
    $this->company = Company::first();
    $this->branch = $this->company->branches()->first();
    TenantContext::setContext($this->company->id, $this->branch->id);

    $this->scheduleService = app(CarrierScheduleService::class);
    $this->scheduleService->seedBaselineSchedulesIfNeeded($this->company->id, $this->branch->id);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('schedules page renders successfully with livewire component', function () {
    $response = $this->get('/operations/schedules');

    $response->assertStatus(200);
    $response->assertSeeLivewire(CarrierScheduleManager::class);
    $response->assertSee('Carrier Sailing Schedules');
    $response->assertSee('Tổng Lịch Tàu & Chuyến Bay', false);
    $response->assertSee('Tàu Đang Hành Trình', false);
    $response->assertSee('Chuyến Trễ Lịch', false);
});

test('carrier schedule service seeds baseline schedules and initial delay alert', function () {
    $schedules = CarrierSchedule::where('company_id', $this->company->id)->get();
    expect($schedules->count())->toBeGreaterThanOrEqual(5);

    $oceanSchedule = $schedules->firstWhere('transport_mode', 'OCEAN');
    expect($oceanSchedule)->not->toBeNull()
        ->and($oceanSchedule->schedule_code)->toStartWith('SCH26-')
        ->and($oceanSchedule->vessel_name)->not->toBeEmpty();

    $delayedSchedule = $schedules->firstWhere('status', 'DELAYED');
    expect($delayedSchedule)->not->toBeNull()
        ->and($delayedSchedule->is_delayed)->toBeTrue()
        ->and($delayedSchedule->delay_days)->toBeGreaterThan(0);

    $alerts = ScheduleDelayAlert::where('company_id', $this->company->id)->get();
    expect($alerts->count())->toBeGreaterThanOrEqual(1);
    expect($alerts->first()->alert_reference)->toStartWith('DLY26-');
});

test('carrier schedule service creates new custom schedule with sequential code', function () {
    $portSgn = Port::where('unlocode', 'VNSGN')->first();
    $portSha = Port::where('unlocode', 'CNSHA')->first();

    $schedule = $this->scheduleService->createSchedule([
        'company_id' => $this->company->id,
        'branch_id' => $this->branch->id,
        'transport_mode' => 'OCEAN',
        'service_name' => 'Intra-Asia Loop 9 (IA9)',
        'vessel_name' => 'WAN HAI 315',
        'voyage_no' => '2612N',
        'origin_port_id' => $portSgn?->id,
        'destination_port_id' => $portSha?->id,
        'etd' => Carbon::now()->addDays(4),
        'eta' => Carbon::now()->addDays(9),
        'transit_days' => 5,
        'status' => 'SCHEDULED',
        'terminal_berth' => 'Cat Lai Berth 03',
        'remarks' => 'Direct container service to Shanghai',
    ]);

    expect($schedule)->toBeInstanceOf(CarrierSchedule::class)
        ->and($schedule->schedule_code)->toStartWith('SCH26-')
        ->and($schedule->vessel_name)->toBe('WAN HAI 315')
        ->and($schedule->voyage_no)->toBe('2612N')
        ->and($schedule->transit_days)->toBe(5)
        ->and($schedule->origin_display)->toContain('VNSGN');
});

test('carrier schedule service detects delay when new ETA is later and creates delay alert', function () {
    $now = Carbon::now();
    $schedule = $this->scheduleService->createSchedule([
        'company_id' => $this->company->id,
        'branch_id' => $this->branch->id,
        'transport_mode' => 'OCEAN',
        'service_name' => 'Europe Express (EUX)',
        'vessel_name' => 'MSC LORETO',
        'voyage_no' => '2615W',
        'etd' => $now->copy()->addDays(2),
        'eta' => $now->copy()->addDays(25),
        'status' => 'SCHEDULED',
    ]);

    expect($schedule->is_delayed)->toBeFalse();

    // Extend ETA by 4 days due to port congestion
    $updated = $this->scheduleService->updateScheduleDates(
        $schedule,
        ['eta' => $now->copy()->addDays(29)],
        'Typhoon warning in South China Sea causing port closure',
        false
    );

    expect($updated->is_delayed)->toBeTrue()
        ->and($updated->status)->toBe('DELAYED')
        ->and($updated->delay_days)->toBeGreaterThanOrEqual(4)
        ->and($updated->delay_reason)->toContain('Typhoon');

    $alert = ScheduleDelayAlert::where('carrier_schedule_id', $schedule->id)->first();
    expect($alert)->not->toBeNull()
        ->and($alert->alert_reference)->toStartWith('DLY26-')
        ->and($alert->delay_days)->toBeGreaterThanOrEqual(4);
});

test('carrier schedule service synchronizes delay to linked shipments and writes event', function () {
    $now = Carbon::now();
    $vesselName = 'COSCO GLORY';
    $voyageNo = '2688E';

    // Create a shipment on this vessel
    $shipmentNumber = 'SH26-TEST' . rand(100000, 999999);
    $shipment = Shipment::create([
        'company_id' => $this->company->id,
        'branch_id' => $this->branch->id,
        'shipment_number' => $shipmentNumber,
        'vessel_name' => $vesselName,
        'voyage_no' => $voyageNo,
        'direction' => 'OUTBOUND',
        'transport_mode' => 'OCEAN',
        'status' => 'ACTIVE',
        'operational_status' => 'IN_TRANSIT',
        'etd' => $now->copy()->subDays(2),
        'eta' => $now->copy()->addDays(15),
    ]);

    $schedule = $this->scheduleService->createSchedule([
        'company_id' => $this->company->id,
        'branch_id' => $this->branch->id,
        'transport_mode' => 'OCEAN',
        'vessel_name' => $vesselName,
        'voyage_no' => $voyageNo,
        'etd' => $now->copy()->subDays(2),
        'eta' => $now->copy()->addDays(15),
        'status' => 'SAILING',
    ]);

    // Push ETA back by 3 days with shipment sync enabled
    $newEta = $now->copy()->addDays(18);
    $this->scheduleService->updateScheduleDates(
        $schedule,
        ['eta' => $newEta],
        'Canal transit backlog',
        true
    );

    $shipment->refresh();
    expect($shipment->eta->format('Y-m-d H:i'))->toBe($newEta->format('Y-m-d H:i'));

    $event = ShipmentEvent::where('shipment_id', $shipment->id)
        ->where('event_code', 'VESSEL_DELAYED')
        ->first();
    expect($event)->not->toBeNull()
        ->and($event->notes)->toContain('Canal transit backlog');
});

test('carrier schedule service notifies and resolves delay alerts', function () {
    $alert = ScheduleDelayAlert::where('company_id', $this->company->id)->first();
    expect($alert)->not->toBeNull();

    $this->scheduleService->notifyImpactedStakeholders($alert);
    $alert->refresh();
    expect($alert->status)->toBe('NOTIFIED');

    $this->scheduleService->resolveDelayAlert($alert);
    $alert->refresh();
    expect($alert->status)->toBe('RESOLVED');
});

test('carrier schedule manager livewire component allows tab switching, creating schedule, and reporting delay', function () {
    $portSgn = Port::where('unlocode', 'VNSGN')->first();
    $portLax = Port::where('unlocode', 'USLAX')->first();

    $component = Livewire::test(CarrierScheduleManager::class)
        ->assertSet('activeTab', 'SCHEDULES')
        ->call('setTab', 'CALENDAR')
        ->assertSet('activeTab', 'CALENDAR')
        ->call('setTab', 'ALERTS')
        ->assertSet('activeTab', 'ALERTS')
        ->call('setTab', 'SCHEDULES')
        ->set('new_transport_mode', 'OCEAN')
        ->set('new_vessel_name', 'HMM RAON')
        ->set('new_voyage_no', '2633E')
        ->set('new_service_name', 'Far East Express')
        ->set('new_origin_port_id', $portSgn?->id)
        ->set('new_destination_port_id', $portLax?->id)
        ->set('new_etd', Carbon::now()->addDays(5)->format('Y-m-d\TH:i'))
        ->set('new_eta', Carbon::now()->addDays(22)->format('Y-m-d\TH:i'))
        ->call('saveSchedule')
        ->assertSet('showCreateModal', false)
        ->assertHasNoErrors();

    expect(CarrierSchedule::where('vessel_name', 'HMM RAON')->exists())->toBeTrue();

    $newSchedule = CarrierSchedule::where('vessel_name', 'HMM RAON')->first();

    // Test delay reporting via component
    $component->call('openDelayModal', $newSchedule->id)
        ->assertSet('showDelayModal', true)
        ->set('delay_revised_eta', Carbon::now()->addDays(25)->format('Y-m-d\TH:i'))
        ->set('delay_reason', 'Berth wait at destination terminal')
        ->call('saveDelay')
        ->assertSet('showDelayModal', false);

    $newSchedule->refresh();
    expect($newSchedule->is_delayed)->toBeTrue()
        ->and($newSchedule->status)->toBe('DELAYED');

    // Test print modal
    $component->call('openPrintModal', $newSchedule->id)
        ->assertSet('showPrintModal', true)
        ->assertSee('OFFICIAL CARRIER SAILING SCHEDULE & CUT-OFF ADVICE', false);
});
