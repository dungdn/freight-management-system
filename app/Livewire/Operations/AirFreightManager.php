<?php

namespace App\Livewire\Operations;

use App\Models\Airport;
use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\Shipment;
use App\Services\Operations\FreightOperationsService;
use App\Support\Tenancy\TenantContext;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class AirFreightManager extends Component
{
    use WithPagination;

    // Filters
    public string $search = '';
    public string $selectedDirection = 'ALL';
    public string $selectedStatus = 'ALL';
    public int $perPage = 10;

    // Modals & Drawers
    public bool $showCreateModal = false;
    public bool $showDetailDrawer = false;
    public bool $showMilestoneModal = false;
    public bool $showPrintModal = false;
    public ?int $detailShipmentId = null;

    // Feedback
    public ?string $feedbackMessage = null;
    public string $feedbackType = 'success';

    // Create Modal fields
    public $customer_id = null;
    public string $direction = 'OUTBOUND';
    public $carrier_partner_id = null;
    public string $awb_prefix = '738';
    public string $mawb_number = '';
    public string $hawb_number = '';
    public string $flight_no = 'VN416';
    public string $flight_date = '';
    public $origin_airport_id = null;
    public $destination_airport_id = null;
    public string $air_terminal = 'TCS (SGN)';
    public string $cargo_security_status = 'SPX';
    public string $awb_cutoff = '';
    public string $description = 'COMMERCIAL GENERAL CARGO (SPARE PARTS & GARMENTS)';

    // Dimensional Cargo Calculator
    public int $package_count = 10;
    public string $package_type_code = 'CARTONS';
    public float $length_cm = 50.0;
    public float $width_cm = 40.0;
    public float $height_cm = 30.0;
    public float $gross_weight_kg = 80.0;
    public float $calculated_volumetric_weight = 100.0;
    public float $calculated_cbm = 0.60;
    public float $calculated_chargeable_weight = 100.0;

    // Milestone Modal
    public ?int $milestone_shipment_id = null;
    public string $target_milestone = '';
    public string $milestone_notes = '';

    public function mount(): void
    {
        if (!TenantContext::getCompanyId()) {
            $defaultCompanyId = Company::where('is_active', true)->value('id');
            if ($defaultCompanyId) {
                TenantContext::setCompanyId($defaultCompanyId);
            }
        }

        $this->flight_date = now()->addDays(2)->format('Y-m-d');
        $this->awb_cutoff = now()->addDays(2)->setTime(6, 0)->format('Y-m-d\TH:i');

        $sgn = Airport::where('iata_code', 'SGN')->value('id');
        $lax = Airport::where('iata_code', 'LAX')->value('id');
        $this->origin_airport_id = $sgn;
        $this->destination_airport_id = $lax;

        $vnAir = BusinessPartner::where('partner_code', 'VN_AIR')->value('id')
            ?? BusinessPartner::whereHas('roles', fn($q) => $q->where('role_code', 'CARRIER'))->value('id');
        $this->carrier_partner_id = $vnAir;

        $this->calculateWeights();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedDirection(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedStatus(): void
    {
        $this->resetPage();
    }

    public function updatedPackageCount(): void
    {
        $this->calculateWeights();
    }

    public function updatedLengthCm(): void
    {
        $this->calculateWeights();
    }

    public function updatedWidthCm(): void
    {
        $this->calculateWeights();
    }

    public function updatedHeightCm(): void
    {
        $this->calculateWeights();
    }

    public function updatedGrossWeightKg(): void
    {
        $this->calculateWeights();
    }

    public function calculateWeights(): void
    {
        $pkgs = max(1, (int) $this->package_count);
        $l = max(0, (float) $this->length_cm);
        $w = max(0, (float) $this->width_cm);
        $h = max(0, (float) $this->height_cm);
        $gw = max(0, (float) $this->gross_weight_kg);

        // Standard IATA Volumetric: (L x W x H / 6000) * count
        $volWeight = (($l * $w * $h) / 6000) * $pkgs;
        $cbm = (($l * $w * $h) / 1000000) * $pkgs;

        $rawCw = max($gw, $volWeight);
        // Round up to nearest 0.5 kg
        $cw = ceil($rawCw * 2) / 2;

        $this->calculated_volumetric_weight = round($volWeight, 2);
        $this->calculated_cbm = round($cbm, 3);
        $this->calculated_chargeable_weight = round($cw, 2);
    }

    public function openCreate(): void
    {
        $this->resetValidation();
        $this->mawb_number = (string) mt_rand(10000000, 99999999);
        $this->hawb_number = 'HAWB26-' . strtoupper(substr(md5((string) mt_rand()), 0, 5));
        $this->calculateWeights();
        $this->showCreateModal = true;
    }

    public function closeCreate(): void
    {
        $this->showCreateModal = false;
    }

    public function createAirShipment(): void
    {
        $this->validate([
            'customer_id' => 'required',
            'origin_airport_id' => 'required',
            'destination_airport_id' => 'required',
            'flight_no' => 'required|string|max:50',
            'flight_date' => 'required|date',
            'gross_weight_kg' => 'required|numeric|min:0.1',
        ]);

        try {
            $service = app(FreightOperationsService::class);

            $shipment = $service->createAirShipment([
                'customer_id' => $this->customer_id,
                'carrier_partner_id' => $this->carrier_partner_id,
                'direction' => $this->direction,
                'origin_airport_id' => $this->origin_airport_id,
                'destination_airport_id' => $this->destination_airport_id,
                'flight_no' => $this->flight_no,
                'flight_date' => $this->flight_date,
                'awb_prefix' => $this->awb_prefix,
                'master_bl_no' => $this->mawb_number,
                'house_bl_no' => $this->hawb_number,
                'air_terminal' => $this->air_terminal,
                'cargo_security_status' => $this->cargo_security_status,
                'awb_cutoff' => $this->awb_cutoff,
            ], [
                [
                    'package_type_code' => $this->package_type_code,
                    'package_count' => $this->package_count,
                    'length_cm' => $this->length_cm,
                    'width_cm' => $this->width_cm,
                    'height_cm' => $this->height_cm,
                    'gross_weight_kg' => $this->gross_weight_kg,
                    'description' => $this->description,
                ],
            ]);

            $this->showCreateModal = false;
            $this->feedbackType = 'success';
            $this->feedbackMessage = "Air Freight shipment #{$shipment->shipment_number} (MAWB: {$shipment->mawb_display}) created successfully! Chargeable Weight: {$shipment->chargeable_weight_kg} kg.";
            $this->openDetail($shipment->id);
        } catch (\Throwable $e) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = $e->getMessage();
        }
    }

    public function openMilestone(int $shipmentId, string $milestone): void
    {
        $this->milestone_shipment_id = $shipmentId;
        $this->target_milestone = $milestone;
        $this->milestone_notes = match($milestone) {
            'CARGO_SCREENED' => 'Passed airport terminal X-ray screening. Security status: SPX.',
            'TENDERED_TO_AIRLINE' => 'Cargo handed over to airline terminal warehouse & accepted on flight manifest.',
            'FLIGHT_DEPARTED' => 'Flight departed on schedule.',
            'FLIGHT_ARRIVED' => 'Flight safely arrived at destination airport terminal.',
            'CUSTOMS_CLEARED' => 'Airport customs import/export clearance completed.',
            'CARGO_RETRIEVED' => 'Cargo retrieved from airport cargo terminal by consignee.',
            default => 'Air shipment milestone recorded.',
        };
        $this->showMilestoneModal = true;
    }

    public function closeMilestone(): void
    {
        $this->showMilestoneModal = false;
        $this->milestone_shipment_id = null;
    }

    public function advanceMilestone(): void
    {
        if (!$this->milestone_shipment_id || !$this->target_milestone) {
            return;
        }

        try {
            $service = app(FreightOperationsService::class);
            $service->recordMilestoneEvent(
                $this->milestone_shipment_id,
                $this->target_milestone,
                $this->milestone_notes
            );

            $this->showMilestoneModal = false;
            $this->feedbackType = 'success';
            $this->feedbackMessage = "Milestone [{$this->target_milestone}] recorded successfully!";
        } catch (\Throwable $e) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = $e->getMessage();
        }
    }

    public function openDetail(int $id): void
    {
        $this->detailShipmentId = $id;
        $this->showDetailDrawer = true;
    }

    public function closeDetail(): void
    {
        $this->showDetailDrawer = false;
        $this->detailShipmentId = null;
    }

    public function openPrint(int $id): void
    {
        $this->detailShipmentId = $id;
        $this->showPrintModal = true;
    }

    public function closePrint(): void
    {
        $this->showPrintModal = false;
    }

    #[Computed]
    public function shipments()
    {
        $query = Shipment::query()
            ->where('transport_mode', 'AIR')
            ->with(['customer', 'carrier', 'originAirport', 'destinationAirport', 'cargoItems'])
            ->latest('id');

        if (!empty($this->search)) {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('shipment_number', 'like', $term)
                    ->orWhere('master_bl_no', 'like', $term)
                    ->orWhere('house_bl_no', 'like', $term)
                    ->orWhere('flight_no', 'like', $term)
                    ->orWhereHas('customer', fn($c) => $c->where('legal_name', 'like', $term)->orWhere('display_name', 'like', $term))
                    ->orWhereHas('carrier', fn($c) => $c->where('legal_name', 'like', $term)->orWhere('display_name', 'like', $term))
                    ->orWhereHas('originAirport', fn($a) => $a->where('iata_code', 'like', $term)->orWhere('name', 'like', $term))
                    ->orWhereHas('destinationAirport', fn($a) => $a->where('iata_code', 'like', $term)->orWhere('name', 'like', $term));
            });
        }

        if ($this->selectedDirection !== 'ALL') {
            $query->where('direction', $this->selectedDirection);
        }

        if ($this->selectedStatus !== 'ALL') {
            $query->where('operational_status', $this->selectedStatus);
        }

        return $query->paginate($this->perPage);
    }

    #[Computed]
    public function kpis(): array
    {
        $base = Shipment::where('transport_mode', 'AIR');

        return [
            'total_air_jobs' => (clone $base)->count(),
            'total_chargeable_weight' => (float) (clone $base)->sum('chargeable_weight_kg'),
            'in_flight' => (clone $base)->where('operational_status', 'IN_TRANSIT')->count(),
            'screened_cleared' => (clone $base)->whereIn('operational_status', ['CARGO_SCREENED', 'CUSTOMS_CLEARED'])->count(),
        ];
    }

    #[Computed]
    public function detailShipment(): ?Shipment
    {
        if (!$this->detailShipmentId) {
            return null;
        }

        return Shipment::with([
            'customer',
            'carrier',
            'originAirport.country',
            'destinationAirport.country',
            'cargoItems',
            'events.recorder',
        ])->find($this->detailShipmentId);
    }

    #[Computed]
    public function airports()
    {
        return Airport::where('is_active', true)->orderBy('iata_code')->get();
    }

    #[Computed]
    public function airlines()
    {
        return BusinessPartner::whereHas('roles', fn($q) => $q->where('role_code', 'CARRIER'))->orderBy('display_name')->get();
    }

    #[Computed]
    public function customers()
    {
        return BusinessPartner::where('status', 'ACTIVE')->orderBy('legal_name')->get();
    }

    public function render()
    {
        return view('livewire.operations.air-freight-manager');
    }
}
