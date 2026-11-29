<?php

namespace App\Services\Operations;

use App\Models\Booking;
use App\Models\BusinessPartner;
use App\Models\Shipment;
use App\Models\ShipmentCargoItem;
use App\Models\ShipmentEvent;
use App\Models\ShipmentLeg;
use App\Models\ShipmentParty;
use App\Models\TransportOrder;
use App\Services\Sequence\NumberingSequenceService;
use App\Support\Tenancy\TenantContext;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class FreightOperationsService
{
    public function __construct(
        protected NumberingSequenceService $sequenceService
    ) {}

    /**
     * Create an operational shipment directly (without sales order).
     */
    public function createDirectShipment(array $data, array $cargoItems = [], array $legs = []): Shipment
    {
        $companyId = $data['company_id'] ?? TenantContext::getCompanyId();
        $branchId = $data['branch_id'] ?? TenantContext::getBranchId();

        if (!$companyId) {
            throw new InvalidArgumentException('Company context is required to create a shipment.');
        }

        return DB::transaction(function () use ($data, $cargoItems, $legs, $companyId, $branchId) {
            $shipmentNumber = $this->sequenceService->generate('SHIPMENT', $branchId, $companyId);

            $shipment = Shipment::create([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'shipment_number' => $shipmentNumber,
                'customer_id' => $data['customer_id'] ?? null,
                'direction' => $data['direction'] ?? 'OUTBOUND',
                'transport_mode' => $data['transport_mode'] ?? 'OCEAN',
                'service_type_id' => $data['service_type_id'] ?? null,
                'status' => 'ACTIVE',
                'operational_status' => 'BOOKING_PENDING',
                'origin_location_id' => $data['origin_location_id'] ?? null,
                'destination_location_id' => $data['destination_location_id'] ?? null,
                'vessel_name' => $data['vessel_name'] ?? null,
                'voyage_no' => $data['voyage_no'] ?? null,
                'master_bl_no' => $data['master_bl_no'] ?? null,
                'house_bl_no' => $data['house_bl_no'] ?? null,
                'carrier_partner_id' => $data['carrier_partner_id'] ?? null,
                'etd' => $data['etd'] ?? null,
                'eta' => $data['eta'] ?? null,
                'opened_at' => now(),
                'created_by' => auth()->id(),
            ]);

            // Add Shipper party if customer is set
            if (!empty($data['customer_id'])) {
                $customer = BusinessPartner::find($data['customer_id']);
                if ($customer) {
                    $role = ($shipment->direction === 'INBOUND') ? 'CONSIGNEE' : 'SHIPPER';
                    ShipmentParty::create([
                        'shipment_id' => $shipment->id,
                        'party_role' => $role,
                        'business_partner_id' => $customer->id,
                        'name_snapshot' => $customer->legal_name,
                        'created_at' => now(),
                    ]);
                }
            }

            // Add Cargo items
            foreach ($cargoItems as $item) {
                $this->addCargoItem($shipment, $item);
            }

            // Add Legs
            foreach ($legs as $leg) {
                $this->addRoutingLeg($shipment, $leg);
            }

            // Initial milestone event
            $this->recordMilestoneEvent($shipment, 'JOB_OPENED', 'Shipment job opened in operational workbench');

            return $shipment->load(['cargoItems', 'legs', 'parties', 'events']);
        });
    }

    /**
     * Record a milestone event and advance shipment operational status.
     */
    public function recordMilestoneEvent(
        int|Shipment $shipment,
        string $eventCode,
        ?string $notes = null,
        string $eventSource = 'MANUAL',
        ?string $actualAt = null
    ): ShipmentEvent {
        $sh = $shipment instanceof Shipment ? $shipment : Shipment::findOrFail($shipment);
        $time = $actualAt ? \Illuminate\Support\Carbon::parse($actualAt) : now();

        return DB::transaction(function () use ($sh, $eventCode, $notes, $eventSource, $time) {
            $event = ShipmentEvent::create([
                'shipment_id' => $sh->id,
                'event_code' => $eventCode,
                'planned_at' => null,
                'actual_at' => $time,
                'event_source' => $eventSource,
                'notes' => $notes,
                'recorded_by' => auth()->id(),
            ]);

            // Advance shipment operational status based on event
            $updates = [];
            switch (strtoupper($eventCode)) {
                case 'BOOKING_CONFIRMED':
                case 'AIR_BOOKING_PLACED':
                    $updates['operational_status'] = $eventCode;
                    $updates['status'] = 'ACTIVE';
                    break;
                case 'CARGO_RECEIVED':
                case 'CARGO_SCREENED':
                case 'TENDERED_TO_AIRLINE':
                    $updates['operational_status'] = $eventCode;
                    $updates['status'] = 'ACTIVE';
                    break;
                case 'CUSTOMS_CLEARED':
                    $updates['operational_status'] = 'CUSTOMS_CLEARED';
                    break;
                case 'DEPARTED':
                case 'FLIGHT_DEPARTED':
                    $updates['operational_status'] = 'IN_TRANSIT';
                    $updates['actual_departure'] = $time;
                    $updates['status'] = 'ACTIVE';
                    break;
                case 'ARRIVED':
                case 'FLIGHT_ARRIVED':
                    $updates['operational_status'] = 'ARRIVED';
                    $updates['actual_arrival'] = $time;
                    break;
                case 'DELIVERED':
                case 'CARGO_RETRIEVED':
                    $updates['operational_status'] = 'DELIVERED';
                    $updates['status'] = 'COMPLETED';
                    $updates['completed_at'] = $time;
                    break;
                case 'JOB_CLOSED':
                    $updates['status'] = 'CLOSED';
                    $updates['closed_at'] = $time;
                    break;
            }

            if (!empty($updates)) {
                $sh->update($updates);
            }

            return $event;
        });
    }

    /**
     * Add a cargo item to a shipment.
     */
    public function addCargoItem(int|Shipment $shipment, array $data): ShipmentCargoItem
    {
        $shipmentId = $shipment instanceof Shipment ? $shipment->id : $shipment;

        return ShipmentCargoItem::create([
            'shipment_id' => $shipmentId,
            'package_type_id' => $data['package_type_id'] ?? null,
            'package_type_code' => $data['package_type_code'] ?? null,
            'package_count' => $data['package_count'] ?? 1,
            'gross_weight_kg' => $data['gross_weight_kg'] ?? 0,
            'volume_cbm' => $data['volume_cbm'] ?? 0,
            'container_type_id' => $data['container_type_id'] ?? null,
            'container_number' => $data['container_number'] ?? null,
            'seal_number' => $data['seal_number'] ?? null,
            'description' => $data['description'] ?? 'General Cargo',
            'marks_and_numbers' => $data['marks_and_numbers'] ?? null,
        ]);
    }

    /**
     * Add a routing leg to a shipment.
     */
    public function addRoutingLeg(int|Shipment $shipment, array $data): ShipmentLeg
    {
        $sh = $shipment instanceof Shipment ? $shipment : Shipment::findOrFail($shipment);

        $nextSeq = (int) $sh->legs()->max('leg_sequence') + 1;

        return ShipmentLeg::create([
            'shipment_id' => $sh->id,
            'leg_sequence' => $data['leg_sequence'] ?? $nextSeq,
            'transport_mode' => $data['transport_mode'] ?? $sh->transport_mode,
            'origin_location_id' => $data['origin_location_id'] ?? $sh->origin_location_id,
            'destination_location_id' => $data['destination_location_id'] ?? $sh->destination_location_id,
            'planned_departure' => $data['planned_departure'] ?? $sh->etd,
            'actual_departure' => $data['actual_departure'] ?? null,
            'planned_arrival' => $data['planned_arrival'] ?? $sh->eta,
            'actual_arrival' => $data['actual_arrival'] ?? null,
            'carrier_partner_id' => $data['carrier_partner_id'] ?? $sh->carrier_partner_id,
            'vessel_name' => $data['vessel_name'] ?? $sh->vessel_name,
            'voyage_no' => $data['voyage_no'] ?? $sh->voyage_no,
        ]);
    }

    /**
     * Create and link a carrier booking for the shipment.
     */
    public function createCarrierBooking(
        int|Shipment $shipment,
        ?int $carrierPartnerId = null,
        ?string $bookingReference = null
    ): Booking {
        $sh = $shipment instanceof Shipment ? $shipment : Shipment::findOrFail($shipment);
        $companyId = $sh->company_id;
        $branchId = $sh->branch_id;
        $carrierId = $carrierPartnerId ?? $sh->carrier_partner_id;

        return DB::transaction(function () use ($sh, $companyId, $branchId, $carrierId, $bookingReference) {
            $bookingNumber = $this->sequenceService->generate('BOOKING', $branchId, $companyId);

            $booking = Booking::create([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'booking_number' => $bookingNumber,
                'carrier_partner_id' => $carrierId,
                'booking_reference' => $bookingReference,
                'vessel_name' => $sh->vessel_name,
                'voyage_no' => $sh->voyage_no,
                'pol_location_id' => $sh->origin_location_id,
                'pod_location_id' => $sh->destination_location_id,
                'etd' => $sh->etd,
                'eta' => $sh->eta,
                'status' => 'CONFIRMED',
                'confirmed_at' => now(),
                'created_by' => auth()->id(),
            ]);

            $sh->bookings()->attach($booking->id, ['linked_at' => now()]);

            $this->recordMilestoneEvent(
                $sh,
                'BOOKING_CONFIRMED',
                "Carrier booking confirmed with ref: " . ($bookingReference ?? $bookingNumber)
            );

            return $booking;
        });
    }

    /**
     * Create an operational carrier booking with comprehensive cut-off schedule and container allocation.
     */
    public function createStandaloneBooking(array $data, array $linkedShipmentIds = []): Booking
    {
        $companyId = $data['company_id'] ?? TenantContext::getCompanyId();
        $branchId = $data['branch_id'] ?? TenantContext::getBranchId();

        if (!$companyId) {
            throw new InvalidArgumentException('Company context is required to create a carrier booking.');
        }

        return DB::transaction(function () use ($data, $linkedShipmentIds, $companyId, $branchId) {
            $bookingNumber = $this->sequenceService->generate('BOOKING', $branchId, $companyId);
            $status = $data['status'] ?? 'REQUESTED';
            $isConfirmed = ($status === 'CONFIRMED');

            $booking = Booking::create([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'booking_number' => $bookingNumber,
                'carrier_partner_id' => $data['carrier_partner_id'] ?? null,
                'booking_reference' => $data['booking_reference'] ?? null,
                'vessel_name' => $data['vessel_name'] ?? null,
                'voyage_no' => $data['voyage_no'] ?? null,
                'pol_location_id' => $data['pol_location_id'] ?? null,
                'pod_location_id' => $data['pod_location_id'] ?? null,
                'etd' => !empty($data['etd']) ? \Carbon\Carbon::parse($data['etd']) : null,
                'eta' => !empty($data['eta']) ? \Carbon\Carbon::parse($data['eta']) : null,
                'si_cutoff' => !empty($data['si_cutoff']) ? \Carbon\Carbon::parse($data['si_cutoff']) : null,
                'vgm_cutoff' => !empty($data['vgm_cutoff']) ? \Carbon\Carbon::parse($data['vgm_cutoff']) : null,
                'cy_cutoff' => !empty($data['cy_cutoff']) ? \Carbon\Carbon::parse($data['cy_cutoff']) : null,
                'equipment_summary' => $data['equipment_summary'] ?? '1x40HC',
                'empty_pickup_depot' => $data['empty_pickup_depot'] ?? 'ICD SOTRANS / CAT LAI DEPOT',
                'full_return_terminal' => $data['full_return_terminal'] ?? 'CAT LAI TERMINAL / CAI MEP TCIT',
                'remarks' => $data['remarks'] ?? null,
                'status' => $status,
                'confirmed_at' => $isConfirmed ? now() : null,
                'created_by' => auth()->id(),
            ]);

            if (!empty($linkedShipmentIds)) {
                $booking->shipments()->syncWithPivotValues($linkedShipmentIds, ['linked_at' => now()]);

                if ($isConfirmed) {
                    foreach ($booking->shipments as $sh) {
                        $this->recordMilestoneEvent(
                            $sh,
                            'BOOKING_CONFIRMED',
                            "Carrier Booking {$booking->booking_number} ({$booking->booking_reference}) confirmed."
                        );
                    }
                }
            }

            return $booking->load(['carrier', 'polLocation', 'podLocation', 'shipments']);
        });
    }

    /**
     * Confirm an existing requested booking with carrier reference.
     */
    public function confirmBooking(int|Booking $booking, array $confirmationData = []): Booking
    {
        $bk = $booking instanceof Booking ? $booking : Booking::findOrFail($booking);

        return DB::transaction(function () use ($bk, $confirmationData) {
            $updates = [
                'status' => 'CONFIRMED',
                'confirmed_at' => now(),
            ];

            if (!empty($confirmationData['booking_reference'])) {
                $updates['booking_reference'] = $confirmationData['booking_reference'];
            }
            if (!empty($confirmationData['vessel_name'])) {
                $updates['vessel_name'] = $confirmationData['vessel_name'];
            }
            if (!empty($confirmationData['voyage_no'])) {
                $updates['voyage_no'] = $confirmationData['voyage_no'];
            }
            if (!empty($confirmationData['cy_cutoff'])) {
                $updates['cy_cutoff'] = \Carbon\Carbon::parse($confirmationData['cy_cutoff']);
            }
            if (!empty($confirmationData['si_cutoff'])) {
                $updates['si_cutoff'] = \Carbon\Carbon::parse($confirmationData['si_cutoff']);
            }

            $bk->update($updates);

            foreach ($bk->shipments as $sh) {
                $this->recordMilestoneEvent(
                    $sh,
                    'BOOKING_CONFIRMED',
                    "Carrier Booking {$bk->booking_number} confirmed by carrier (" . ($bk->booking_reference ?? 'REF') . ")"
                );
            }

            return $bk->load(['carrier', 'shipments']);
        });
    }

    /**
     * Create a domestic Transport Order (Lệnh Điều Xe / Kéo Cont).
     */
    public function createTransportOrder(array $data): TransportOrder
    {
        $companyId = $data['company_id'] ?? TenantContext::getCompanyId();
        $branchId = $data['branch_id'] ?? TenantContext::getBranchId();

        if (!$companyId) {
            throw new InvalidArgumentException('Company context is required to create a transport order.');
        }

        return DB::transaction(function () use ($data, $companyId, $branchId) {
            $orderNumber = $this->sequenceService->generate('TRANSPORT_ORDER', $branchId, $companyId);

            $order = TransportOrder::create([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'order_number' => $orderNumber,
                'shipment_id' => $data['shipment_id'] ?? null,
                'transporter_partner_id' => $data['transporter_partner_id'] ?? null,
                'status' => $data['status'] ?? 'PLANNED',
                'transport_type' => $data['transport_type'] ?? 'CONTAINER_DRAYAGE',
                'vehicle_plate' => $data['vehicle_plate'] ?? null,
                'trailer_plate' => $data['trailer_plate'] ?? null,
                'driver_name' => $data['driver_name'] ?? null,
                'driver_phone' => $data['driver_phone'] ?? null,
                'driver_license_no' => $data['driver_license_no'] ?? null,
                'container_number' => $data['container_number'] ?? null,
                'seal_number' => $data['seal_number'] ?? null,
                'equipment_type' => $data['equipment_type'] ?? '40HC',
                'cargo_weight_kg' => $data['cargo_weight_kg'] ?? 0,
                'pickup_location_id' => $data['pickup_location_id'] ?? null,
                'pickup_address' => $data['pickup_address'] ?? 'CAT LAI PORT / TERMINAL',
                'pickup_time' => !empty($data['pickup_time']) ? \Carbon\Carbon::parse($data['pickup_time']) : null,
                'delivery_location_id' => $data['delivery_location_id'] ?? null,
                'delivery_address' => $data['delivery_address'] ?? 'CUSTOMER FACTORY / WAREHOUSE',
                'delivery_time' => !empty($data['delivery_time']) ? \Carbon\Carbon::parse($data['delivery_time']) : null,
                'special_instructions' => $data['special_instructions'] ?? null,
                'created_by' => auth()->id(),
            ]);

            return $order->load(['shipment', 'transporter', 'pickupLocation', 'deliveryLocation']);
        });
    }

    /**
     * Dispatch Transport Order to driver & trucking vendor.
     */
    public function dispatchTransportOrder(int|TransportOrder $order, array $driverData = []): TransportOrder
    {
        $to = $order instanceof TransportOrder ? $order : TransportOrder::findOrFail($order);

        return DB::transaction(function () use ($to, $driverData) {
            $updates = [
                'status' => 'DISPATCHED',
                'actual_pickup_at' => $to->actual_pickup_at ?? now(),
            ];

            if (!empty($driverData['vehicle_plate'])) {
                $updates['vehicle_plate'] = $driverData['vehicle_plate'];
            }
            if (!empty($driverData['trailer_plate'])) {
                $updates['trailer_plate'] = $driverData['trailer_plate'];
            }
            if (!empty($driverData['driver_name'])) {
                $updates['driver_name'] = $driverData['driver_name'];
            }
            if (!empty($driverData['driver_phone'])) {
                $updates['driver_phone'] = $driverData['driver_phone'];
            }

            $to->update($updates);

            if ($to->shipment) {
                $this->recordMilestoneEvent(
                    $to->shipment,
                    'CARGO_DISPATCHED',
                    "Transport Order #{$to->order_number} dispatched on truck {$to->vehicle_plate} (Driver: {$to->driver_name})"
                );
            }

            return $to->load(['shipment', 'transporter']);
        });
    }

    /**
     * Complete Proof of Delivery (POD) upon cargo handover.
     */
    public function completeProofOfDelivery(int|TransportOrder $order, array $podData): TransportOrder
    {
        $to = $order instanceof TransportOrder ? $order : TransportOrder::findOrFail($order);

        return DB::transaction(function () use ($to, $podData) {
            $podRef = $podData['pod_document_reference'] ?? ('EPOD-' . strtoupper(substr(md5(uniqid((string) mt_rand(), true)), 0, 8)));

            $to->update([
                'status' => 'DELIVERED',
                'actual_delivery_at' => !empty($podData['actual_delivery_at']) ? \Carbon\Carbon::parse($podData['actual_delivery_at']) : now(),
                'pod_signed_by' => $podData['pod_signed_by'] ?? 'Warehouse Receiving Lead',
                'pod_signed_at' => now(),
                'pod_document_reference' => $podRef,
                'pod_remarks' => $podData['pod_remarks'] ?? 'Received in good condition, seal intact.',
            ]);

            if ($to->shipment) {
                $this->recordMilestoneEvent(
                    $to->shipment,
                    'POD_RECEIVED',
                    "Cargo safely delivered. POD signed by {$to->pod_signed_by} (Ref: {$podRef})."
                );
            }

            return $to->load(['shipment', 'transporter']);
        });
    }

    /**
     * Create an Air Freight operational shipment with IATA volumetric & chargeable weight calculation.
     */
    public function createAirShipment(array $data, array $cargoItems = []): Shipment
    {
        $companyId = $data['company_id'] ?? TenantContext::getCompanyId();
        $branchId = $data['branch_id'] ?? TenantContext::getBranchId();

        if (!$companyId || !$branchId) {
            throw new InvalidArgumentException('Company and Branch must be set in context to create an air shipment.');
        }

        return DB::transaction(function () use ($data, $cargoItems, $companyId, $branchId) {
            $shipmentNumber = $this->sequenceService->generate('SHIPMENT', $branchId, $companyId);

            $flightDate = !empty($data['flight_date']) ? \Carbon\Carbon::parse($data['flight_date']) : now()->addDays(2);

            $shipment = Shipment::create([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'shipment_number' => $shipmentNumber,
                'customer_id' => $data['customer_id'] ?? null,
                'carrier_partner_id' => $data['carrier_partner_id'] ?? null,
                'direction' => $data['direction'] ?? 'OUTBOUND',
                'transport_mode' => 'AIR',
                'service_type_id' => $data['service_type_id'] ?? null,
                'status' => 'ACTIVE',
                'operational_status' => 'AIR_BOOKING_PLACED',
                'origin_airport_id' => $data['origin_airport_id'] ?? null,
                'destination_airport_id' => $data['destination_airport_id'] ?? null,
                'flight_no' => $data['flight_no'] ?? 'VN416',
                'flight_date' => $flightDate->toDateString(),
                'awb_prefix' => $data['awb_prefix'] ?? '738',
                'master_bl_no' => $data['master_bl_no'] ?? ($data['mawb_number'] ?? null),
                'house_bl_no' => $data['house_bl_no'] ?? ($data['hawb_number'] ?? null),
                'air_terminal' => $data['air_terminal'] ?? 'TCS (SGN)',
                'cargo_security_status' => $data['cargo_security_status'] ?? 'SPX',
                'awb_cutoff' => $data['awb_cutoff'] ?? $flightDate->copy()->subHours(6),
                'etd' => $data['etd'] ?? $flightDate->copy()->setTime(10, 0),
                'eta' => $data['eta'] ?? $flightDate->copy()->setTime(18, 30),
                'opened_at' => now(),
                'created_by' => auth()->id(),
            ]);

            $totalChargeableWeight = 0;

            if (!empty($cargoItems)) {
                foreach ($cargoItems as $item) {
                    $pkgCount = (float) ($item['package_count'] ?? 1);
                    $grossWeight = (float) ($item['gross_weight_kg'] ?? 0);
                    $len = isset($item['length_cm']) ? (float) $item['length_cm'] : null;
                    $wid = isset($item['width_cm']) ? (float) $item['width_cm'] : null;
                    $hgt = isset($item['height_cm']) ? (float) $item['height_cm'] : null;

                    if ($len && $wid && $hgt) {
                        $volumetricWeight = (($len * $wid * $hgt) / 6000) * $pkgCount;
                        $cbm = (($len * $wid * $hgt) / 1000000) * $pkgCount;
                    } elseif (!empty($item['volume_cbm'])) {
                        $cbm = (float) $item['volume_cbm'];
                        $volumetricWeight = $cbm * 166.67;
                    } else {
                        $cbm = 0;
                        $volumetricWeight = 0;
                    }

                    $rawCw = max($grossWeight, $volumetricWeight);
                    // Standard IATA rounding: round up to nearest 0.5 kg
                    $chargeableWeight = ceil($rawCw * 2) / 2;
                    $totalChargeableWeight += $chargeableWeight;

                    ShipmentCargoItem::create([
                        'shipment_id' => $shipment->id,
                        'package_type_id' => $item['package_type_id'] ?? null,
                        'package_type_code' => $item['package_type_code'] ?? 'CARTONS',
                        'package_count' => $pkgCount,
                        'length_cm' => $len,
                        'width_cm' => $wid,
                        'height_cm' => $hgt,
                        'volumetric_weight_kg' => round($volumetricWeight, 4),
                        'chargeable_weight_kg' => round($chargeableWeight, 4),
                        'gross_weight_kg' => round($grossWeight, 4),
                        'volume_cbm' => round($cbm, 4),
                        'description' => $item['description'] ?? 'AIR CARGO CONSIGNMENT',
                        'marks_and_numbers' => $item['marks_and_numbers'] ?? 'N/M',
                    ]);
                }
            } else {
                // Default placeholder air cargo item
                $pkgCount = 5;
                $len = 60;
                $wid = 50;
                $hgt = 40;
                $grossWeight = 85.0;
                $volumetricWeight = (($len * $wid * $hgt) / 6000) * $pkgCount; // 100.0 kg
                $cbm = (($len * $wid * $hgt) / 1000000) * $pkgCount; // 0.60 cbm
                $chargeableWeight = max($grossWeight, $volumetricWeight); // 100.0 kg
                $totalChargeableWeight = $chargeableWeight;

                ShipmentCargoItem::create([
                    'shipment_id' => $shipment->id,
                    'package_type_code' => 'CARTONS',
                    'package_count' => $pkgCount,
                    'length_cm' => $len,
                    'width_cm' => $wid,
                    'height_cm' => $hgt,
                    'volumetric_weight_kg' => $volumetricWeight,
                    'chargeable_weight_kg' => $chargeableWeight,
                    'gross_weight_kg' => $grossWeight,
                    'volume_cbm' => $cbm,
                    'description' => 'ELECTRONIC SPARE PARTS & SAMPLES',
                    'marks_and_numbers' => 'N/M',
                ]);
            }

            $shipment->update([
                'chargeable_weight_kg' => $totalChargeableWeight,
            ]);

            $destName = $shipment->destinationAirport?->iata_code ?? 'DESTINATION';
            $this->recordMilestoneEvent(
                $shipment,
                'AIR_BOOKING_PLACED',
                "Air consignment booked on flight {$shipment->flight_no} to {$destName} (CW: {$totalChargeableWeight} kg)"
            );

            return $shipment->load(['cargoItems', 'originAirport', 'destinationAirport', 'carrier', 'customer']);
        });
    }

    /**
     * Step 1 of Closing: Operational Closing.
     * Locks cargo details, routing legs, container assignments, and marks job delivery complete.
     */
    public function closeOperationally(int|Shipment $shipment, ?string $notes = null): Shipment
    {
        $sh = $shipment instanceof Shipment ? $shipment : Shipment::findOrFail($shipment);

        if ($sh->isOperationallyClosed()) {
            throw new \RuntimeException("Shipment {$sh->shipment_number} is already operationally closed.");
        }

        return DB::transaction(function () use ($sh, $notes) {
            $sh->update([
                'operational_closed_at' => now(),
                'operational_closed_by' => auth()->id(),
                'status' => 'COMPLETED',
                'operational_status' => 'DELIVERED',
                'completed_at' => $sh->completed_at ?? now(),
                'closing_notes' => trim(($sh->closing_notes ?? '') . "\n[OPS CLOSED: " . now()->toDateTimeString() . " by " . (auth()->user()?->name ?? 'SYSTEM') . ": {$notes}]"),
            ]);

            $this->recordMilestoneEvent(
                $sh,
                'JOB_OPS_CLOSED',
                "Operational closing executed by " . (auth()->user()?->name ?? 'SYSTEM') . ". Cargo & routes locked."
            );

            return $sh->fresh();
        });
    }

    /**
     * Step 2 of Closing: Financial Closing.
     * Checks unbilled charges, locks PnL, snapshots final margin, and closes shipment accounting ledger.
     */
    public function closeFinancially(int|Shipment $shipment, ?string $notes = null, bool $allowWarningOverride = false): Shipment
    {
        $sh = $shipment instanceof Shipment ? $shipment : Shipment::findOrFail($shipment);

        if (!$sh->isOperationallyClosed()) {
            throw new \RuntimeException("Shipment {$sh->shipment_number} must be operationally closed before financial closing.");
        }

        if ($sh->isFinanciallyClosed()) {
            throw new \RuntimeException("Shipment {$sh->shipment_number} is already financially closed.");
        }

        // Audit unbilled charges check
        $unbilledReceivable = $sh->receivableCharges()->whereNull('invoice_id')->where('status', '!=', 'CANCELLED')->count();
        $unbilledPayable = $sh->payableCharges()->whereNull('invoice_id')->where('status', '!=', 'CANCELLED')->count();

        if (($unbilledReceivable > 0 || $unbilledPayable > 0) && !$allowWarningOverride) {
            throw new \RuntimeException("Shipment has {$unbilledReceivable} unbilled revenue and {$unbilledPayable} unbilled cost charges. Invoicing required before financial closing.");
        }

        return DB::transaction(function () use ($sh, $notes) {
            $finalRevenue = $sh->totalRevenueLocal();
            $finalCost = $sh->totalCostLocal();
            $finalGrossProfit = $finalRevenue - $finalCost;
            $finalMarginPercent = $finalRevenue > 0 ? round(($finalGrossProfit / $finalRevenue) * 100, 2) : 0.0;

            $sh->update([
                'financial_closed_at' => now(),
                'financial_closed_by' => auth()->id(),
                'final_revenue_local' => $finalRevenue,
                'final_cost_local' => $finalCost,
                'final_gross_profit_local' => $finalGrossProfit,
                'final_profit_margin_percent' => $finalMarginPercent,
                'closed_at' => now(),
                'closing_notes' => trim(($sh->closing_notes ?? '') . "\n[FINANCIALLY CLOSED: " . now()->toDateTimeString() . " by " . (auth()->user()?->name ?? 'SYSTEM') . " - Final Profit: " . number_format($finalGrossProfit, 2) . " VND ({$finalMarginPercent}%): {$notes}]"),
            ]);

            $this->recordMilestoneEvent(
                $sh,
                'JOB_FINANCIALLY_CLOSED',
                "Financial closing executed. Final profit locked at " . number_format($finalGrossProfit, 2) . " VND ({$finalMarginPercent}% margin)."
            );

            return $sh->fresh();
        });
    }

    /**
     * Reopen an operationally or financially closed shipment (Requires Manager Authorization).
     */
    public function reopenShipment(int|Shipment $shipment, string $reason): Shipment
    {
        $sh = $shipment instanceof Shipment ? $shipment : Shipment::findOrFail($shipment);

        return DB::transaction(function () use ($sh, $reason) {
            $sh->update([
                'operational_closed_at' => null,
                'operational_closed_by' => null,
                'financial_closed_at' => null,
                'financial_closed_by' => null,
                'status' => 'ACTIVE',
                'closing_notes' => trim(($sh->closing_notes ?? '') . "\n[REOPENED: " . now()->toDateTimeString() . " by " . (auth()->user()?->name ?? 'SYSTEM') . ": {$reason}]"),
            ]);

            $this->recordMilestoneEvent(
                $sh,
                'JOB_REOPENED',
                "Shipment reopened by " . (auth()->user()?->name ?? 'SYSTEM') . ". Reason: {$reason}"
            );

            return $sh->fresh();
        });
    }
}
