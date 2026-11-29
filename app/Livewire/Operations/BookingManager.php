<?php

namespace App\Livewire\Operations;

use App\Models\Booking;
use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\Location;
use App\Models\Shipment;
use App\Services\Operations\FreightOperationsService;
use App\Support\Tenancy\TenantContext;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class BookingManager extends Component
{
    use WithPagination;

    // Filters
    public string $search = '';
    public string $selectedStatus = 'ALL';
    public int $perPage = 10;

    // Modals & Drawers
    public bool $showCreateModal = false;
    public bool $showConfirmModal = false;
    public bool $showDetailDrawer = false;
    public bool $showPrintModal = false;
    public ?int $selectedBookingId = null;

    // Feedback
    public ?string $feedbackMessage = null;
    public string $feedbackType = 'success';

    // Create Modal Form Fields
    public $carrier_partner_id = null;
    public string $booking_reference = '';
    public string $vessel_name = '';
    public string $voyage_no = '';
    public $pol_location_id = null;
    public $pod_location_id = null;
    public string $etd = '';
    public string $eta = '';
    public string $si_cutoff = '';
    public string $vgm_cutoff = '';
    public string $cy_cutoff = '';
    public string $equipment_summary = '1x40HC';
    public string $empty_pickup_depot = 'CAT LAI DEPOT / ICD TRANSIMEX';
    public string $full_return_terminal = 'CAT LAI TERMINAL / CAI MEP TCIT';
    public string $remarks = '';
    public array $selected_shipment_ids = [];

    // Quick Confirm fields
    public string $confirm_reference = '';
    public string $confirm_cy_cutoff = '';

    public function mount(): void
    {
        if (!TenantContext::getCompanyId()) {
            $defaultCompanyId = Company::where('is_active', true)->value('id');
            if ($defaultCompanyId) {
                TenantContext::setCompanyId($defaultCompanyId);
            }
        }

        $this->etd = now()->addDays(5)->format('Y-m-d\TH:i');
        $this->eta = now()->addDays(12)->format('Y-m-d\TH:i');
        $this->cy_cutoff = now()->addDays(4)->format('Y-m-d\TH:i');
        $this->si_cutoff = now()->addDays(3)->format('Y-m-d\TH:i');
        $this->vgm_cutoff = now()->addDays(4)->format('Y-m-d\TH:i');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedStatus(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->resetValidation();
        $this->carrier_partner_id = null;
        $this->booking_reference = '';
        $this->vessel_name = '';
        $this->voyage_no = '';
        $this->pol_location_id = null;
        $this->pod_location_id = null;
        $this->etd = now()->addDays(5)->format('Y-m-d\TH:i');
        $this->eta = now()->addDays(12)->format('Y-m-d\TH:i');
        $this->cy_cutoff = now()->addDays(4)->format('Y-m-d\TH:i');
        $this->si_cutoff = now()->addDays(3)->format('Y-m-d\TH:i');
        $this->vgm_cutoff = now()->addDays(4)->format('Y-m-d\TH:i');
        $this->equipment_summary = '1x40HC';
        $this->empty_pickup_depot = 'CAT LAI DEPOT / ICD TRANSIMEX';
        $this->full_return_terminal = 'CAT LAI TERMINAL / CAI MEP TCIT';
        $this->remarks = '';
        $this->selected_shipment_ids = [];

        $this->showCreateModal = true;
    }

    public function storeBooking(FreightOperationsService $service): void
    {
        $this->validate([
            'carrier_partner_id' => 'required|exists:business_partners,id',
            'vessel_name' => 'required|string|max:100',
            'voyage_no' => 'required|string|max:50',
            'equipment_summary' => 'required|string|max:120',
        ]);

        try {
            $data = [
                'carrier_partner_id' => $this->carrier_partner_id,
                'booking_reference' => $this->booking_reference ?: null,
                'vessel_name' => $this->vessel_name,
                'voyage_no' => $this->voyage_no,
                'pol_location_id' => $this->pol_location_id ?: null,
                'pod_location_id' => $this->pod_location_id ?: null,
                'etd' => $this->etd ?: null,
                'eta' => $this->eta ?: null,
                'si_cutoff' => $this->si_cutoff ?: null,
                'vgm_cutoff' => $this->vgm_cutoff ?: null,
                'cy_cutoff' => $this->cy_cutoff ?: null,
                'equipment_summary' => $this->equipment_summary,
                'empty_pickup_depot' => $this->empty_pickup_depot,
                'full_return_terminal' => $this->full_return_terminal,
                'remarks' => $this->remarks ?: null,
                'status' => $this->booking_reference ? 'CONFIRMED' : 'REQUESTED',
            ];

            $bk = $service->createStandaloneBooking($data, $this->selected_shipment_ids);

            $this->showCreateModal = false;
            $this->feedbackMessage = "Carrier Booking #{$bk->booking_number} created successfully.";
            $this->feedbackType = 'success';
        } catch (\Throwable $e) {
            $this->feedbackMessage = "Failed to create booking: " . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function openConfirm(int $id): void
    {
        $this->selectedBookingId = $id;
        $bk = Booking::find($id);
        $this->confirm_reference = $bk?->booking_reference ?? '';
        $this->confirm_cy_cutoff = $bk?->cy_cutoff?->format('Y-m-d\TH:i') ?? now()->addDays(3)->format('Y-m-d\TH:i');
        $this->showConfirmModal = true;
    }

    public function confirmCarrierBooking(FreightOperationsService $service): void
    {
        $this->validate([
            'confirm_reference' => 'required|string|max:100',
        ]);

        try {
            $bk = $service->confirmBooking($this->selectedBookingId, [
                'booking_reference' => $this->confirm_reference,
                'cy_cutoff' => $this->confirm_cy_cutoff,
            ]);

            $this->showConfirmModal = false;
            $this->feedbackMessage = "Booking #{$bk->booking_number} confirmed with CRO: {$bk->booking_reference}.";
            $this->feedbackType = 'success';
        } catch (\Throwable $e) {
            $this->feedbackMessage = "Confirmation error: " . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function viewDetail(int $id): void
    {
        $this->selectedBookingId = $id;
        $this->showDetailDrawer = true;
    }

    public function printDocument(int $id): void
    {
        $this->selectedBookingId = $id;
        $this->showPrintModal = true;
    }

    #[Computed]
    public function carriers()
    {
        return BusinessPartner::where('company_id', TenantContext::getCompanyId())
            ->where('status', 'ACTIVE')
            ->where(function ($q) {
                $q->whereHas('roles', fn ($rq) => $rq->whereIn('role_code', ['CARRIER', 'SHIPPING_LINE', 'AIRLINE']))
                    ->orWhere('partner_kind', 'ORGANIZATION');
            })
            ->orderBy('legal_name')
            ->limit(40)
            ->get();
    }

    #[Computed]
    public function locations()
    {
        return Location::where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    #[Computed]
    public function availableShipments()
    {
        return Shipment::where('company_id', TenantContext::getCompanyId())
            ->with(['customer', 'originLocation', 'destinationLocation'])
            ->latest('id')
            ->limit(30)
            ->get();
    }

    #[Computed]
    public function stats()
    {
        $base = Booking::where('company_id', TenantContext::getCompanyId());

        return [
            'total' => (clone $base)->count(),
            'requested' => (clone $base)->where('status', 'REQUESTED')->count(),
            'confirmed' => (clone $base)->where('status', 'CONFIRMED')->count(),
            'cutoff_urgent' => (clone $base)->where('status', 'CONFIRMED')
                ->whereNotNull('cy_cutoff')
                ->where('cy_cutoff', '<=', now()->addHours(48))
                ->where('cy_cutoff', '>=', now())
                ->count(),
        ];
    }

    #[Computed]
    public function currentBooking()
    {
        if (!$this->selectedBookingId) {
            return null;
        }

        return Booking::with([
            'carrier',
            'polLocation',
            'podLocation',
            'shipments.customer',
            'creator',
        ])->find($this->selectedBookingId);
    }

    #[Computed]
    public function bookings()
    {
        return Booking::with([
            'carrier',
            'polLocation',
            'podLocation',
            'shipments',
        ])
            ->where('company_id', TenantContext::getCompanyId())
            ->when($this->search, function ($query, $term) {
                $query->where(function ($q) use ($term) {
                    $q->where('booking_number', 'like', "%{$term}%")
                        ->orWhere('booking_reference', 'like', "%{$term}%")
                        ->orWhere('vessel_name', 'like', "%{$term}%")
                        ->orWhere('equipment_summary', 'like', "%{$term}%")
                        ->orWhereHas('carrier', fn ($cq) => $cq->where('legal_name', 'like', "%{$term}%"))
                        ->orWhereHas('shipments', fn ($sq) => $sq->where('shipment_number', 'like', "%{$term}%"));
                });
            })
            ->when($this->selectedStatus !== 'ALL', fn ($q) => $q->where('status', $this->selectedStatus))
            ->latest('id')
            ->paginate($this->perPage);
    }

    public function render()
    {
        return view('livewire.operations.booking-manager', [
            'bookings' => $this->bookings,
            'stats' => $this->stats,
            'carriers' => $this->carriers,
            'locations' => $this->locations,
            'availableShipments' => $this->availableShipments,
            'currentBooking' => $this->currentBooking,
        ]);
    }
}
