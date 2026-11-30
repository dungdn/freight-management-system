<?php

namespace App\Services\Schedule;

use App\Models\BusinessPartner;
use App\Models\CarrierSchedule;
use App\Models\Port;
use App\Models\Airport;
use App\Models\ScheduleDelayAlert;
use App\Models\Shipment;
use App\Models\ShipmentEvent;
use App\Models\Booking;
use App\Services\Sequence\NumberingSequenceService;
use App\Support\Tenancy\TenantContext;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CarrierScheduleService
{
    public function __construct(
        protected NumberingSequenceService $sequenceService
    ) {}

    /**
     * Seed baseline carrier sailing and flight schedules if none exist.
     */
    public function seedBaselineSchedulesIfNeeded(?int $companyId = null, ?int $branchId = null): void
    {
        $companyId = $companyId ?? (TenantContext::getCompanyId() ?: 1);
        $branchId = $branchId ?? (TenantContext::getBranchId() ?: 3);

        if (CarrierSchedule::where('company_id', $companyId)->count() > 0) {
            return;
        }

        $oneCarrier = BusinessPartner::where('legal_name', 'like', '%Ocean Network Express%')->first();
        $vnAirlines = BusinessPartner::where('legal_name', 'like', '%Vietnam Airlines%')->first();
        $sqCarrier = BusinessPartner::where('legal_name', 'like', '%Singapore Airlines%')->first();
        $genericCarrier = BusinessPartner::first();

        $portSgn = Port::where('unlocode', 'VNSGN')->first();
        $portLax = Port::where('unlocode', 'USLAX')->first();
        $portSin = Port::where('unlocode', 'SGSIN')->first();
        $portSha = Port::where('unlocode', 'CNSHA')->first();

        $airSgn = Airport::where('iata_code', 'SGN')->first();
        $airIcn = Airport::where('iata_code', 'ICN')->first();

        $now = Carbon::now();

        // 1. ONE APUS / 2601E - Trans-Pacific Express (Ocean - Sailing)
        $this->createSchedule([
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'transport_mode' => 'OCEAN',
            'carrier_partner_id' => $oneCarrier?->id ?? $genericCarrier?->id,
            'service_name' => 'Trans-Pacific Express (TPX)',
            'vessel_name' => 'ONE APUS',
            'voyage_no' => '2601E',
            'origin_port_id' => $portSgn?->id,
            'destination_port_id' => $portLax?->id,
            'etd' => $now->copy()->subDays(3)->setTime(18, 0),
            'eta' => $now->copy()->addDays(16)->setTime(8, 0),
            'transit_days' => 19,
            'si_cutoff' => $now->copy()->subDays(5)->setTime(12, 0),
            'vgm_cutoff' => $now->copy()->subDays(4)->setTime(17, 0),
            'cy_cutoff' => $now->copy()->subDays(3)->setTime(12, 0),
            'cfs_cutoff' => $now->copy()->subDays(4)->setTime(12, 0),
            'actual_departure' => $now->copy()->subDays(3)->setTime(19, 30),
            'status' => 'SAILING',
            'terminal_berth' => 'TCIT Berth 02 (Tan Cang - Cai Mep)',
            'remarks' => 'Direct Trans-Pacific sailing with weekly departure frequency.',
        ]);

        // 2. MAERSK MC-KINNEY MOLLER / 2603W - Europe-Asia Loop (Ocean - Open CY)
        $this->createSchedule([
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'transport_mode' => 'OCEAN',
            'carrier_partner_id' => $genericCarrier?->id,
            'service_name' => 'Asia-Europe Direct (AE1)',
            'vessel_name' => 'MAERSK MC-KINNEY MOLLER',
            'voyage_no' => '2603W',
            'origin_port_id' => $portSgn?->id,
            'destination_port_id' => $portSha?->id,
            'etd' => $now->copy()->addDays(2)->setTime(14, 0),
            'eta' => $now->copy()->addDays(7)->setTime(10, 0),
            'transit_days' => 5,
            'si_cutoff' => $now->copy()->addDays(1)->setTime(11, 0),
            'vgm_cutoff' => $now->copy()->addDays(1)->setTime(16, 0),
            'cy_cutoff' => $now->copy()->addDays(2)->setTime(06, 0),
            'cfs_cutoff' => $now->copy()->addDays(1)->setTime(12, 0),
            'status' => 'OPEN',
            'terminal_berth' => 'Cat Lai Terminal B5',
            'remarks' => 'Accepting FCL export containers at Cat Lai CY.',
        ]);

        // 3. CMA CGM MARCO POLO / 2604N - Intra-Asia (Ocean - Delayed)
        $delayedSchedule = $this->createSchedule([
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'transport_mode' => 'OCEAN',
            'carrier_partner_id' => $genericCarrier?->id,
            'service_name' => 'Intra-Asia Loop 1 (IA1)',
            'vessel_name' => 'CMA CGM MARCO POLO',
            'voyage_no' => '2604N',
            'origin_port_id' => $portSgn?->id,
            'destination_port_id' => $portSin?->id,
            'etd' => $now->copy()->addDays(1)->setTime(20, 0),
            'eta' => $now->copy()->addDays(5)->setTime(12, 0),
            'transit_days' => 4,
            'si_cutoff' => $now->copy()->subHours(12),
            'vgm_cutoff' => $now->copy()->subHours(6),
            'cy_cutoff' => $now->copy()->addHours(6),
            'cfs_cutoff' => $now->copy()->subHours(8),
            'status' => 'DELAYED',
            'is_delayed' => true,
            'delay_days' => 3,
            'delay_reason' => 'Port Congestion & Severe Weather at Singapore PSA Anchorage',
            'terminal_berth' => 'VICT Berth 01',
            'remarks' => 'Vessel delayed by 72 hours due to inbound queue at transshipment port.',
        ]);

        // Create initial delay alert for the delayed schedule
        $alertRef = $this->sequenceService->generate('DELAY_ALERT', $branchId, $companyId);
        ScheduleDelayAlert::create([
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'carrier_schedule_id' => $delayedSchedule->id,
            'alert_reference' => $alertRef,
            'original_etd' => $now->copy()->subDays(2)->setTime(20, 0),
            'revised_etd' => $now->copy()->addDays(1)->setTime(20, 0),
            'original_eta' => $now->copy()->addDays(2)->setTime(12, 0),
            'revised_eta' => $now->copy()->addDays(5)->setTime(12, 0),
            'delay_hours' => 72,
            'delay_days' => 3,
            'delay_reason' => 'Port Congestion & Severe Weather at Singapore PSA Anchorage',
            'impact_summary' => 'Vessel departure pushed back 3 days; impacted transshipment connections at Singapore hub.',
            'impacted_shipments_count' => 2,
            'impacted_bookings_count' => 1,
            'notified_customers_count' => 2,
            'status' => 'NOTIFIED',
            'created_by' => null,
        ]);

        // 4. EVER GIVEN / 2605E - Trans-Pacific Scheduled
        $this->createSchedule([
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'transport_mode' => 'OCEAN',
            'carrier_partner_id' => $oneCarrier?->id ?? $genericCarrier?->id,
            'service_name' => 'Pacific Express North (PEN)',
            'vessel_name' => 'EVER GIVEN',
            'voyage_no' => '2605E',
            'origin_port_id' => $portSgn?->id,
            'destination_port_id' => $portLax?->id,
            'etd' => $now->copy()->addDays(7)->setTime(16, 0),
            'eta' => $now->copy()->addDays(27)->setTime(12, 0),
            'transit_days' => 20,
            'si_cutoff' => $now->copy()->addDays(5)->setTime(12, 0),
            'vgm_cutoff' => $now->copy()->addDays(6)->setTime(17, 0),
            'cy_cutoff' => $now->copy()->addDays(7)->setTime(06, 0),
            'cfs_cutoff' => $now->copy()->addDays(5)->setTime(17, 0),
            'status' => 'SCHEDULED',
            'terminal_berth' => 'TCIT Berth 01',
            'remarks' => 'Booking space open for West Coast discharge.',
        ]);

        // 5. VN814 / VN814-26A - Air Cargo Express (Air)
        $this->createSchedule([
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'transport_mode' => 'AIR',
            'carrier_partner_id' => $vnAirlines?->id ?? $genericCarrier?->id,
            'service_name' => 'SGN-ICN Air Cargo Daily Express',
            'vessel_name' => 'Airbus A350-900 Cargo',
            'voyage_no' => 'VN814-26A',
            'origin_airport_id' => $airSgn?->id,
            'destination_airport_id' => $airIcn?->id,
            'etd' => $now->copy()->addDays(1)->setTime(23, 40),
            'eta' => $now->copy()->addDays(2)->setTime(6, 40),
            'transit_days' => 1,
            'si_cutoff' => $now->copy()->addDays(1)->setTime(14, 0),
            'cfs_cutoff' => $now->copy()->addDays(1)->setTime(17, 0),
            'status' => 'SCHEDULED',
            'terminal_berth' => 'TCS Cargo Terminal (Tan Son Nhat)',
            'remarks' => 'Direct belly-hold air freight service to Seoul Incheon.',
        ]);
    }

    /**
     * Create a new carrier schedule with sequential schedule_code.
     */
    public function createSchedule(array $data): CarrierSchedule
    {
        $companyId = $data['company_id'] ?? (TenantContext::getCompanyId() ?: 1);
        $branchId = $data['branch_id'] ?? (TenantContext::getBranchId() ?: 3);

        $scheduleCode = $data['schedule_code'] ?? $this->sequenceService->generate('SCHEDULE', $branchId, $companyId);

        $etd = Carbon::parse($data['etd']);
        $eta = Carbon::parse($data['eta']);
        $transitDays = $data['transit_days'] ?? max(1, $eta->diffInDays($etd));

        return CarrierSchedule::create([
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'schedule_code' => $scheduleCode,
            'transport_mode' => $data['transport_mode'] ?? 'OCEAN',
            'carrier_partner_id' => $data['carrier_partner_id'] ?? null,
            'service_name' => $data['service_name'] ?? null,
            'vessel_name' => $data['vessel_name'] ?? null,
            'voyage_no' => $data['voyage_no'] ?? null,
            'origin_port_id' => $data['origin_port_id'] ?? null,
            'destination_port_id' => $data['destination_port_id'] ?? null,
            'origin_airport_id' => $data['origin_airport_id'] ?? null,
            'destination_airport_id' => $data['destination_airport_id'] ?? null,
            'etd' => $etd,
            'eta' => $eta,
            'transit_days' => $transitDays,
            'si_cutoff' => !empty($data['si_cutoff']) ? Carbon::parse($data['si_cutoff']) : null,
            'vgm_cutoff' => !empty($data['vgm_cutoff']) ? Carbon::parse($data['vgm_cutoff']) : null,
            'cy_cutoff' => !empty($data['cy_cutoff']) ? Carbon::parse($data['cy_cutoff']) : null,
            'cfs_cutoff' => !empty($data['cfs_cutoff']) ? Carbon::parse($data['cfs_cutoff']) : null,
            'actual_departure' => !empty($data['actual_departure']) ? Carbon::parse($data['actual_departure']) : null,
            'actual_arrival' => !empty($data['actual_arrival']) ? Carbon::parse($data['actual_arrival']) : null,
            'status' => $data['status'] ?? 'SCHEDULED',
            'is_delayed' => $data['is_delayed'] ?? false,
            'delay_days' => $data['delay_days'] ?? 0,
            'delay_reason' => $data['delay_reason'] ?? null,
            'terminal_berth' => $data['terminal_berth'] ?? null,
            'remarks' => $data['remarks'] ?? null,
            'created_by' => $data['created_by'] ?? auth()->id(),
        ]);
    }

    /**
     * Update schedule dates, automatically detecting delays and generating alerts.
     */
    public function updateScheduleDates(
        CarrierSchedule $schedule,
        array $newDates,
        ?string $delayReason = null,
        bool $syncShipments = true
    ): CarrierSchedule {
        $originalEtd = $schedule->etd ? $schedule->etd->copy() : null;
        $originalEta = $schedule->eta ? $schedule->eta->copy() : null;

        $newEtd = !empty($newDates['etd']) ? Carbon::parse($newDates['etd']) : $originalEtd;
        $newEta = !empty($newDates['eta']) ? Carbon::parse($newDates['eta']) : $originalEta;

        $isDelayed = false;
        $delayDays = 0;
        $delayHours = 0;

        // Check if ETA or ETD is delayed
        if ($originalEta && $newEta->gt($originalEta)) {
            $isDelayed = true;
            $delayHours = abs((int) $originalEta->diffInHours($newEta));
            $delayDays = max(1, abs((int) $originalEta->diffInDays($newEta)));
        } elseif ($originalEtd && $newEtd->gt($originalEtd)) {
            $isDelayed = true;
            $delayHours = abs((int) $originalEtd->diffInHours($newEtd));
            $delayDays = max(1, abs((int) $originalEtd->diffInDays($newEtd)));
        }

        $schedule->etd = $newEtd;
        $schedule->eta = $newEta;
        $schedule->transit_days = max(1, abs((int) $newEta->diffInDays($newEtd)));

        if (!empty($newDates['actual_departure'])) {
            $schedule->actual_departure = Carbon::parse($newDates['actual_departure']);
            $schedule->status = 'SAILING';
        }

        if (!empty($newDates['actual_arrival'])) {
            $schedule->actual_arrival = Carbon::parse($newDates['actual_arrival']);
            $schedule->status = 'ARRIVED';
        }

        if ($isDelayed) {
            $schedule->is_delayed = true;
            $schedule->delay_days = $delayDays;
            $schedule->delay_reason = $delayReason ?? 'Operational delay / Port congestion';
            if ($schedule->status !== 'ARRIVED' && $schedule->status !== 'CANCELLED') {
                $schedule->status = 'DELAYED';
            }

            // Create Delay Alert
            $alertRef = $this->sequenceService->generate('DELAY_ALERT', $schedule->branch_id, $schedule->company_id);
            $impactedShipments = $this->findMatchingShipments($schedule);
            $impactedBookings = $this->findMatchingBookings($schedule);

            $alert = ScheduleDelayAlert::create([
                'company_id' => $schedule->company_id,
                'branch_id' => $schedule->branch_id,
                'carrier_schedule_id' => $schedule->id,
                'alert_reference' => $alertRef,
                'original_etd' => $originalEtd,
                'revised_etd' => $newEtd,
                'original_eta' => $originalEta,
                'revised_eta' => $newEta,
                'delay_hours' => $delayHours,
                'delay_days' => $delayDays,
                'delay_reason' => $delayReason ?? 'Operational delay / Port congestion',
                'impact_summary' => "Lịch trình tàu {$schedule->vessel_name} chuyến {$schedule->voyage_no} bị trễ {$delayDays} ngày ({$delayHours} giờ).",
                'impacted_shipments_count' => $impactedShipments->count(),
                'impacted_bookings_count' => $impactedBookings->count(),
                'notified_customers_count' => 0,
                'status' => 'PENDING',
                'created_by' => auth()->id(),
            ]);

            // Sync impacted shipments if requested
            if ($syncShipments && $impactedShipments->isNotEmpty()) {
                foreach ($impactedShipments as $shipment) {
                    $shipment->update([
                        'etd' => $newEtd,
                        'eta' => $newEta,
                    ]);

                    ShipmentEvent::create([
                        'shipment_id' => $shipment->id,
                        'event_code' => 'VESSEL_DELAYED',
                        'planned_at' => $newEta,
                        'actual_at' => now(),
                        'event_source' => 'SCHEDULE_SERVICE',
                        'notes' => "Cảnh báo trễ lịch tàu: {$schedule->vessel_name} chuyến {$schedule->voyage_no} trễ {$delayDays} ngày. Lý do: {$schedule->delay_reason}. ETA mới: {$newEta->format('d/m/Y H:i')}",
                        'recorded_by' => auth()->id(),
                    ]);
                }
            }
        }

        $schedule->save();

        return $schedule;
    }

    /**
     * Notify impacted stakeholders and advance alert status.
     */
    public function notifyImpactedStakeholders(ScheduleDelayAlert $alert): ScheduleDelayAlert
    {
        $alert->update([
            'status' => 'NOTIFIED',
            'notified_customers_count' => max(1, $alert->impacted_shipments_count),
        ]);

        return $alert;
    }

    /**
     * Resolve delay alert.
     */
    public function resolveDelayAlert(ScheduleDelayAlert $alert): ScheduleDelayAlert
    {
        $alert->update(['status' => 'RESOLVED']);

        if ($alert->carrierSchedule && $alert->carrierSchedule->status === 'DELAYED') {
            $alert->carrierSchedule->update(['status' => 'SAILING']);
        }

        return $alert;
    }

    /**
     * Find active shipments matching this schedule's vessel and voyage.
     */
    public function findMatchingShipments(CarrierSchedule $schedule): Collection
    {
        $query = Shipment::query();

        if ($schedule->vessel_name && $schedule->voyage_no) {
            $query->where(function ($q) use ($schedule) {
                $q->where('vessel_name', $schedule->vessel_name)
                  ->where('voyage_no', $schedule->voyage_no);
            });
        } elseif ($schedule->carrier_partner_id) {
            $query->where('carrier_partner_id', $schedule->carrier_partner_id);
        } else {
            return collect();
        }

        return $query->get();
    }

    /**
     * Find bookings matching this schedule's vessel and voyage.
     */
    public function findMatchingBookings(CarrierSchedule $schedule): Collection
    {
        $query = Booking::query();

        if ($schedule->vessel_name && $schedule->voyage_no) {
            $query->where(function ($q) use ($schedule) {
                $q->where('vessel_name', $schedule->vessel_name)
                  ->where('voyage_no', $schedule->voyage_no);
            });
        } elseif ($schedule->carrier_partner_id) {
            $query->where('carrier_partner_id', $schedule->carrier_partner_id);
        } else {
            return collect();
        }

        return $query->get();
    }

    /**
     * Calculate summary KPI cards for schedules dashboard.
     */
    public function getScheduleKPIs(?int $companyId = null, ?int $branchId = null): array
    {
        $companyId = $companyId ?? (TenantContext::getCompanyId() ?: 1);

        $query = CarrierSchedule::where('company_id', $companyId);
        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        $now = Carbon::now();
        $startOfWeek = $now->copy()->startOfWeek();
        $endOfWeek = $now->copy()->endOfWeek();

        $totalSchedules = (clone $query)->count();
        $sailingCount = (clone $query)->where('status', 'SAILING')->count();
        $upcomingDepartures = (clone $query)->whereBetween('etd', [$now, $endOfWeek->copy()->addDays(7)])->count();
        $delayedCount = (clone $query)->where('status', 'DELAYED')->count();
        $pendingAlerts = ScheduleDelayAlert::where('company_id', $companyId)
            ->where('status', 'PENDING')
            ->count();

        return [
            'total_schedules' => $totalSchedules,
            'sailing_count' => $sailingCount,
            'upcoming_departures' => $upcomingDepartures,
            'delayed_count' => $delayedCount,
            'pending_alerts' => $pendingAlerts,
        ];
    }
}
