<?php

namespace App\Livewire\Logistics;

use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\TransportOrder;
use App\Services\Operations\FreightOperationsService;
use App\Support\Tenancy\TenantContext;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class TransportOrderManager extends Component
{
    use WithPagination;

    // Filters
    public string $search = '';
    public string $selectedStatus = 'ALL';
    public int $perPage = 10;

    // Modals & Drawers
    public bool $showCreateModal = false;
    public bool $showDispatchModal = false;
    public bool $showPodModal = false;
    public bool $showDetailDrawer = false;
    public bool $showPrintModal = false;
    public ?int $selectedOrderId = null;

    // Feedback
    public ?string $feedbackMessage = null;
    public string $feedbackType = 'success';

    // Create Modal Form Fields
    public $shipment_id = null;
    public $transporter_partner_id = null;
    public string $transport_type = 'CONTAINER_DRAYAGE';
    public string $vehicle_plate = '';
    public string $trailer_plate = '';
    public string $driver_name = '';
    public string $driver_phone = '';
    public string $driver_license_no = '';
    public string $container_number = '';
    public string $seal_number = '';
    public string $equipment_type = '40HC';
    public float $cargo_weight_kg = 0;
    public $pickup_location_id = null;
    public string $pickup_address = '';
    public string $pickup_time = '';
    public $delivery_location_id = null;
    public string $delivery_address = '';
    public string $delivery_time = '';
    public string $special_instructions = '';

    // Quick Dispatch fields
    public string $dispatch_vehicle_plate = '';
    public string $dispatch_trailer_plate = '';
    public string $dispatch_driver_name = '';
    public string $dispatch_driver_phone = '';

    // POD fields
    public string $pod_signed_by = '';
    public string $pod_actual_delivery_at = '';
    public string $pod_remarks = '';
    public string $pod_document_reference = '';

    public function mount(): void
    {
        if (!TenantContext::getCompanyId()) {
            $defaultCompanyId = Company::where('is_active', true)->value('id');
            if ($defaultCompanyId) {
                TenantContext::setCompanyId($defaultCompanyId);
            }
        }

        $this->pickup_time = now()->addHours(6)->format('Y-m-d\TH:i');
        $this->delivery_time = now()->addHours(14)->format('Y-m-d\TH:i');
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
        $this->shipment_id = null;
        $this->transporter_partner_id = null;
        $this->transport_type = 'CONTAINER_DRAYAGE';
        $this->vehicle_plate = '';
        $this->trailer_plate = '';
        $this->driver_name = '';
        $this->driver_phone = '';
        $this->driver_license_no = '';
        $this->container_number = '';
        $this->seal_number = '';
        $this->equipment_type = '40HC';
        $this->cargo_weight_kg = 0;
        $this->pickup_location_id = null;
        $this->pickup_address = 'CAT LAI PORT / ICD SOTRANS';
        $this->pickup_time = now()->addHours(6)->format('Y-m-d\TH:i');
        $this->delivery_location_id = null;
        $this->delivery_address = 'CUSTOMER FACTORY / WAREHOUSE';
        $this->delivery_time = now()->addHours(14)->format('Y-m-d\TH:i');
        $this->special_instructions = 'Kéo cont cẩn thận, kiểm tra seal nguyên vẹn và nộp phiếu EIR.';

        $this->showCreateModal = true;
    }

    public function updatedShipmentId($value): void
    {
        if (!$value) {
            return;
        }

        $shipment = Shipment::with(['customer.primaryAddress', 'originLocation', 'destinationLocation', 'cargoItems'])->find($value);
        if ($shipment) {
            $cargo = $shipment->cargoItems->first();
            if ($cargo) {
                $this->container_number = $cargo->container_number ?? '';
                $this->seal_number = $cargo->seal_number ?? '';
                $this->cargo_weight_kg = (float) ($cargo->gross_weight_kg ?? 0);
            }

            if ($shipment->direction === 'INBOUND') {
                $this->pickup_location_id = $shipment->destination_location_id;
                $this->pickup_address = $shipment->destinationLocation?->name ?? 'CAT LAI PORT';
                $this->delivery_address = $shipment->customer?->primaryAddress?->address_line1 ?? 'CONSIGNEE FACTORY';
            } else {
                $this->pickup_address = $shipment->customer?->primaryAddress?->address_line1 ?? 'SHIPPER FACTORY';
                $this->delivery_location_id = $shipment->origin_location_id;
                $this->delivery_address = $shipment->originLocation?->name ?? 'CAT LAI TERMINAL';
            }
        }
    }

    public function storeTransportOrder(FreightOperationsService $service): void
    {
        $this->validate([
            'transporter_partner_id' => 'required|exists:business_partners,id',
            'equipment_type' => 'required|string|max:20',
            'pickup_address' => 'required|string|max:255',
            'delivery_address' => 'required|string|max:255',
        ]);

        try {
            $data = [
                'shipment_id' => $this->shipment_id ?: null,
                'transporter_partner_id' => $this->transporter_partner_id,
                'transport_type' => $this->transport_type,
                'vehicle_plate' => $this->vehicle_plate ?: null,
                'trailer_plate' => $this->trailer_plate ?: null,
                'driver_name' => $this->driver_name ?: null,
                'driver_phone' => $this->driver_phone ?: null,
                'driver_license_no' => $this->driver_license_no ?: null,
                'container_number' => $this->container_number ?: null,
                'seal_number' => $this->seal_number ?: null,
                'equipment_type' => $this->equipment_type,
                'cargo_weight_kg' => $this->cargo_weight_kg,
                'pickup_location_id' => $this->pickup_location_id ?: null,
                'pickup_address' => $this->pickup_address,
                'pickup_time' => $this->pickup_time ?: null,
                'delivery_location_id' => $this->delivery_location_id ?: null,
                'delivery_address' => $this->delivery_address,
                'delivery_time' => $this->delivery_time ?: null,
                'special_instructions' => $this->special_instructions ?: null,
                'status' => $this->driver_name ? 'DISPATCHED' : 'PLANNED',
            ];

            $order = $service->createTransportOrder($data);

            $this->showCreateModal = false;
            $this->feedbackMessage = "Transport Order #{$order->order_number} created successfully.";
            $this->feedbackType = 'success';
        } catch (\Throwable $e) {
            $this->feedbackMessage = "Failed to create Transport Order: " . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function openDispatch(int $id): void
    {
        $this->selectedOrderId = $id;
        $order = TransportOrder::find($id);
        $this->dispatch_vehicle_plate = $order?->vehicle_plate ?? '';
        $this->dispatch_trailer_plate = $order?->trailer_plate ?? '';
        $this->dispatch_driver_name = $order?->driver_name ?? '';
        $this->dispatch_driver_phone = $order?->driver_phone ?? '';
        $this->showDispatchModal = true;
    }

    public function dispatchOrder(FreightOperationsService $service): void
    {
        $this->validate([
            'dispatch_vehicle_plate' => 'required|string|max:30',
            'dispatch_driver_name' => 'required|string|max:100',
        ]);

        try {
            $order = $service->dispatchTransportOrder($this->selectedOrderId, [
                'vehicle_plate' => $this->dispatch_vehicle_plate,
                'trailer_plate' => $this->dispatch_trailer_plate,
                'driver_name' => $this->dispatch_driver_name,
                'driver_phone' => $this->dispatch_driver_phone,
            ]);

            $this->showDispatchModal = false;
            $this->feedbackMessage = "Transport Order #{$order->order_number} dispatched to driver {$order->driver_name} ({$order->vehicle_plate}).";
            $this->feedbackType = 'success';
        } catch (\Throwable $e) {
            $this->feedbackMessage = "Dispatch error: " . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function openPod(int $id): void
    {
        $this->selectedOrderId = $id;
        $order = TransportOrder::find($id);
        $this->pod_signed_by = $order?->pod_signed_by ?? '';
        $this->pod_actual_delivery_at = now()->format('Y-m-d\TH:i');
        $this->pod_remarks = $order?->pod_remarks ?? 'Cargo delivered in good order and seal intact.';
        $this->pod_document_reference = 'EPOD-' . strtoupper(substr(md5(uniqid((string) mt_rand(), true)), 0, 8));
        $this->showPodModal = true;
    }

    public function recordPod(FreightOperationsService $service): void
    {
        $this->validate([
            'pod_signed_by' => 'required|string|max:100',
        ]);

        try {
            $order = $service->completeProofOfDelivery($this->selectedOrderId, [
                'pod_signed_by' => $this->pod_signed_by,
                'actual_delivery_at' => $this->pod_actual_delivery_at,
                'pod_remarks' => $this->pod_remarks,
                'pod_document_reference' => $this->pod_document_reference,
            ]);

            $this->showPodModal = false;
            $this->feedbackMessage = "Proof of Delivery recorded for Order #{$order->order_number}. Cargo marked as DELIVERED.";
            $this->feedbackType = 'success';
        } catch (\Throwable $e) {
            $this->feedbackMessage = "POD error: " . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function viewDetail(int $id): void
    {
        $this->selectedOrderId = $id;
        $this->showDetailDrawer = true;
    }

    public function printDocument(int $id): void
    {
        $this->selectedOrderId = $id;
        $this->showPrintModal = true;
    }

    #[Computed]
    public function transporters()
    {
        return BusinessPartner::where('company_id', TenantContext::getCompanyId())
            ->where('status', 'ACTIVE')
            ->where(function ($q) {
                $q->whereHas('roles', fn ($rq) => $rq->whereIn('role_code', ['VENDOR', 'CARRIER', 'TRUCKER', 'TRANSPORTER']))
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
        $base = TransportOrder::where('company_id', TenantContext::getCompanyId());

        return [
            'total' => (clone $base)->count(),
            'planned' => (clone $base)->where('status', 'PLANNED')->count(),
            'dispatched' => (clone $base)->whereIn('status', ['DISPATCHED', 'IN_TRANSIT'])->count(),
            'delivered' => (clone $base)->where('status', 'DELIVERED')->count(),
        ];
    }

    #[Computed]
    public function currentOrder()
    {
        if (!$this->selectedOrderId) {
            return null;
        }

        return TransportOrder::with([
            'shipment.customer',
            'transporter',
            'pickupLocation',
            'deliveryLocation',
            'creator',
        ])->find($this->selectedOrderId);
    }

    #[Computed]
    public function orders()
    {
        return TransportOrder::with([
            'shipment.customer',
            'transporter',
            'pickupLocation',
            'deliveryLocation',
        ])
            ->where('company_id', TenantContext::getCompanyId())
            ->when($this->search, function ($query, $term) {
                $query->where(function ($q) use ($term) {
                    $q->where('order_number', 'like', "%{$term}%")
                        ->orWhere('vehicle_plate', 'like', "%{$term}%")
                        ->orWhere('driver_name', 'like', "%{$term}%")
                        ->orWhere('container_number', 'like', "%{$term}%")
                        ->orWhere('seal_number', 'like', "%{$term}%")
                        ->orWhereHas('transporter', fn ($tq) => $tq->where('legal_name', 'like', "%{$term}%"))
                        ->orWhereHas('shipment', fn ($sq) => $sq->where('shipment_number', 'like', "%{$term}%"));
                });
            })
            ->when($this->selectedStatus !== 'ALL', fn ($q) => $q->where('status', $this->selectedStatus))
            ->latest('id')
            ->paginate($this->perPage);
    }

    public function render()
    {
        return view('livewire.logistics.transport-order-manager', [
            'orders' => $this->orders,
            'stats' => $this->stats,
            'transporters' => $this->transporters,
            'locations' => $this->locations,
            'availableShipments' => $this->availableShipments,
            'currentOrder' => $this->currentOrder,
        ]);
    }
}
