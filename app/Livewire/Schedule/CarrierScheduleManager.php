<?php

namespace App\Livewire\Schedule;

use App\Models\Airport;
use App\Models\BusinessPartner;
use App\Models\CarrierSchedule;
use App\Models\Port;
use App\Models\ScheduleDelayAlert;
use App\Services\Schedule\CarrierScheduleService;
use App\Support\Tenancy\TenantContext;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class CarrierScheduleManager extends Component
{
    use WithPagination;

    public string $activeTab = 'SCHEDULES'; // SCHEDULES, CALENDAR, ALERTS
    public string $searchKeyword = '';
    public string $filterMode = 'ALL';
    public string $filterStatus = 'ALL';
    public string $filterCarrier = 'ALL';

    // Modals
    public bool $showCreateModal = false;
    public bool $showDelayModal = false;
    public bool $showDetailDrawer = false;
    public bool $showPrintModal = false;
    public ?int $selectedScheduleId = null;

    // Create Form Fields
    public string $new_transport_mode = 'OCEAN';
    public ?int $new_carrier_id = null;
    public string $new_service_name = '';
    public string $new_vessel_name = '';
    public string $new_voyage_no = '';
    public ?int $new_origin_port_id = null;
    public ?int $new_destination_port_id = null;
    public ?int $new_origin_airport_id = null;
    public ?int $new_destination_airport_id = null;
    public string $new_etd = '';
    public string $new_eta = '';
    public string $new_si_cutoff = '';
    public string $new_vgm_cutoff = '';
    public string $new_cy_cutoff = '';
    public string $new_cfs_cutoff = '';
    public string $new_terminal_berth = '';
    public string $new_remarks = '';

    // Delay Form Fields
    public ?int $delay_schedule_id = null;
    public string $delay_revised_etd = '';
    public string $delay_revised_eta = '';
    public string $delay_reason = 'Port Congestion & Terminal Berth Delay';
    public bool $delay_sync_shipments = true;

    // Feedback
    public ?string $feedbackMessage = null;
    public string $feedbackType = 'success';

    public function mount(CarrierScheduleService $service): void
    {
        $service->seedBaselineSchedulesIfNeeded();

        // Initialize default dates for new schedule form
        $now = Carbon::now();
        $this->new_etd = $now->copy()->addDays(3)->format('Y-m-d\TH:i');
        $this->new_eta = $now->copy()->addDays(20)->format('Y-m-d\TH:i');
        $this->new_si_cutoff = $now->copy()->addDays(1)->format('Y-m-d\TH:i');
        $this->new_cy_cutoff = $now->copy()->addDays(2)->format('Y-m-d\TH:i');

        $portSgn = Port::where('unlocode', 'VNSGN')->first();
        $portLax = Port::where('unlocode', 'USLAX')->first();
        $this->new_origin_port_id = $portSgn?->id;
        $this->new_destination_port_id = $portLax?->id;
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function updatedSearchKeyword(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->showCreateModal = true;
    }

    public function closeCreateModal(): void
    {
        $this->showCreateModal = false;
    }

    public function saveSchedule(?CarrierScheduleService $service = null): void
    {
        $service = $service ?? app(CarrierScheduleService::class);
        $this->validate([
            'new_vessel_name' => 'required|string|max:120',
            'new_voyage_no' => 'required|string|max:60',
            'new_etd' => 'required|date',
            'new_eta' => 'required|date|after:new_etd',
        ]);

        $companyId = TenantContext::getCompanyId() ?: 1;
        $branchId = TenantContext::getBranchId() ?: 3;

        $schedule = $service->createSchedule([
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'transport_mode' => $this->new_transport_mode,
            'carrier_partner_id' => $this->new_carrier_id,
            'service_name' => $this->new_service_name ?: 'Standard Service Route',
            'vessel_name' => $this->new_vessel_name,
            'voyage_no' => $this->new_voyage_no,
            'origin_port_id' => $this->new_transport_mode === 'OCEAN' ? $this->new_origin_port_id : null,
            'destination_port_id' => $this->new_transport_mode === 'OCEAN' ? $this->new_destination_port_id : null,
            'origin_airport_id' => $this->new_transport_mode === 'AIR' ? $this->new_origin_airport_id : null,
            'destination_airport_id' => $this->new_transport_mode === 'AIR' ? $this->new_destination_airport_id : null,
            'etd' => $this->new_etd,
            'eta' => $this->new_eta,
            'si_cutoff' => $this->new_si_cutoff ?: null,
            'vgm_cutoff' => $this->new_vgm_cutoff ?: null,
            'cy_cutoff' => $this->new_cy_cutoff ?: null,
            'cfs_cutoff' => $this->new_cfs_cutoff ?: null,
            'terminal_berth' => $this->new_terminal_berth,
            'remarks' => $this->new_remarks,
            'status' => 'SCHEDULED',
        ]);

        $this->showCreateModal = false;
        $this->feedbackMessage = "Đã khởi tạo thành công lịch trình {$schedule->schedule_code} ({$schedule->vessel_name} - Chuyến {$schedule->voyage_no})!";
        $this->feedbackType = 'success';
    }

    public function openDelayModal(int $scheduleId): void
    {
        $this->delay_schedule_id = $scheduleId;
        $schedule = CarrierSchedule::find($scheduleId);

        if ($schedule) {
            $this->delay_revised_etd = $schedule->etd ? $schedule->etd->addDays(2)->format('Y-m-d\TH:i') : '';
            $this->delay_revised_eta = $schedule->eta ? $schedule->eta->addDays(2)->format('Y-m-d\TH:i') : '';
        }

        $this->showDelayModal = true;
    }

    public function closeDelayModal(): void
    {
        $this->showDelayModal = false;
    }

    public function saveDelay(?CarrierScheduleService $service = null): void
    {
        $service = $service ?? app(CarrierScheduleService::class);
        if (!$this->delay_schedule_id) {
            return;
        }

        $schedule = CarrierSchedule::findOrFail($this->delay_schedule_id);

        $service->updateScheduleDates(
            $schedule,
            [
                'etd' => $this->delay_revised_etd ?: null,
                'eta' => $this->delay_revised_eta ?: null,
            ],
            $this->delay_reason,
            $this->delay_sync_shipments
        );

        $this->showDelayModal = false;
        $this->feedbackMessage = "Đã ghi nhận thay đổi lịch tàu trễ chuyến cho {$schedule->vessel_name} ({$schedule->voyage_no}). Cảnh báo trễ và ETA lô hàng đã được cập nhật!";
        $this->feedbackType = 'warning';
    }

    public function notifyAlert(int $alertId, ?CarrierScheduleService $service = null): void
    {
        $service = $service ?? app(CarrierScheduleService::class);
        $alert = ScheduleDelayAlert::findOrFail($alertId);
        $service->notifyImpactedStakeholders($alert);

        $this->feedbackMessage = "Đã phát thông báo trễ lịch tàu {$alert->alert_reference} tới toàn bộ khách hàng và đối tác liên quan!";
        $this->feedbackType = 'success';
    }

    public function resolveAlert(int $alertId, ?CarrierScheduleService $service = null): void
    {
        $service = $service ?? app(CarrierScheduleService::class);
        $alert = ScheduleDelayAlert::findOrFail($alertId);
        $service->resolveDelayAlert($alert);

        $this->feedbackMessage = "Đã đánh dấu hoàn tất xử lý cảnh báo trễ lịch trình {$alert->alert_reference}.";
        $this->feedbackType = 'success';
    }

    public function openDetailDrawer(int $scheduleId): void
    {
        $this->selectedScheduleId = $scheduleId;
        $this->showDetailDrawer = true;
    }

    public function closeDetailDrawer(): void
    {
        $this->showDetailDrawer = false;
    }

    public function openPrintModal(?int $scheduleId = null): void
    {
        if ($scheduleId) {
            $this->selectedScheduleId = $scheduleId;
        } elseif (!$this->selectedScheduleId) {
            $this->selectedScheduleId = CarrierSchedule::first()?->id;
        }
        $this->showPrintModal = true;
    }

    public function closePrintModal(): void
    {
        $this->showPrintModal = false;
    }

    #[Computed]
    public function kpis(): array
    {
        return app(CarrierScheduleService::class)->getScheduleKPIs();
    }

    #[Computed]
    public function schedules()
    {
        $query = CarrierSchedule::query()
            ->with(['carrier', 'originPort', 'destinationPort', 'originAirport', 'destinationAirport'])
            ->orderBy('etd', 'asc');

        if ($this->filterMode !== 'ALL') {
            $query->where('transport_mode', $this->filterMode);
        }

        if ($this->filterStatus !== 'ALL') {
            $query->where('status', $this->filterStatus);
        }

        if ($this->filterCarrier !== 'ALL') {
            $query->where('carrier_partner_id', $this->filterCarrier);
        }

        if (!empty($this->searchKeyword)) {
            $kw = '%' . trim($this->searchKeyword) . '%';
            $query->where(function ($q) use ($kw) {
                $q->where('schedule_code', 'like', $kw)
                  ->orWhere('vessel_name', 'like', $kw)
                  ->orWhere('voyage_no', 'like', $kw)
                  ->orWhere('service_name', 'like', $kw);
            });
        }

        return $query->paginate(10);
    }

    #[Computed]
    public function calendarDays(): array
    {
        $now = Carbon::now();
        $days = [];

        // Build 14-day rolling window
        for ($i = -2; $i < 12; $i++) {
            $date = $now->copy()->addDays($i);
            $dateKey = $date->format('Y-m-d');

            $schedulesOnDate = CarrierSchedule::query()
                ->with(['carrier', 'originPort', 'destinationPort'])
                ->whereDate('etd', $dateKey)
                ->get();

            $days[] = [
                'date' => $date,
                'isToday' => $date->isToday(),
                'isPast' => $date->isPast() && !$date->isToday(),
                'schedules' => $schedulesOnDate,
            ];
        }

        return $days;
    }

    #[Computed]
    public function delayAlerts()
    {
        return ScheduleDelayAlert::query()
            ->with(['carrierSchedule.carrier', 'carrierSchedule.originPort', 'carrierSchedule.destinationPort'])
            ->orderByDesc('id')
            ->get();
    }

    #[Computed]
    public function selectedSchedule(): ?CarrierSchedule
    {
        if (!$this->selectedScheduleId) {
            return null;
        }

        return CarrierSchedule::with([
            'carrier',
            'originPort',
            'destinationPort',
            'originAirport',
            'destinationAirport',
            'delayAlerts',
        ])->find($this->selectedScheduleId);
    }

    #[Computed]
    public function carriersList()
    {
        return BusinessPartner::whereHas('roles', function ($q) {
            $q->whereIn('role_code', ['CARRIER', 'AIRLINE', 'VENDOR']);
        })->orWhere('status', 'ACTIVE')->orderBy('legal_name')->get();
    }

    #[Computed]
    public function portsList()
    {
        return Port::orderBy('unlocode')->get();
    }

    #[Computed]
    public function airportsList()
    {
        return Airport::orderBy('iata_code')->get();
    }

    public function render()
    {
        return view('livewire.schedule.carrier-schedule-manager');
    }
}
