<?php

namespace App\Services\Integration;

use App\Models\CarrierApiConfig;
use App\Models\ContainerTracking;
use App\Models\LogisticsWebhookEvent;
use App\Models\Shipment;
use App\Models\ShipmentCargoItem;
use App\Models\ShipmentEvent;
use App\Services\Operations\ContainerTrackingService;
use App\Support\Tenancy\TenantContext;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CarrierIntegrationService
{
    public function __construct(
        protected ContainerTrackingService $containerService
    ) {}

    /**
     * Parse and process an incoming carrier webhook payload.
     */
    public function processIncomingWebhook(string $carrierCode, array $payload, string|array|null $signature = null): LogisticsWebhookEvent
    {
        if (is_array($signature)) {
            $signature = $signature['x-carrier-signature'] ?? ($signature['X-Carrier-Signature'] ?? null);
        }

        $carrierCode = strtoupper($carrierCode);

        // Normalize payload fields based on standard carrier formats
        $normalized = $this->normalizeCarrierPayload($carrierCode, $payload);

        $companyId = TenantContext::getCompanyId() ?: 1;
        $branchId = TenantContext::getBranchId() ?: 3;

        // Find or create CarrierApiConfig
        $config = CarrierApiConfig::firstOrCreate(
            ['company_id' => $companyId, 'carrier_code' => $carrierCode],
            [
                'branch_id' => $branchId,
                'carrier_name' => $this->getCarrierName($carrierCode),
                'adapter_type' => $normalized['transport_mode'] === 'AIR' ? 'AIR_ONE_RECORD' : 'OCEAN_DCSA',
                'status' => 'ACTIVE',
            ]
        );

        // Attempt shipment matching
        $shipment = $this->findMatchingShipment($normalized['master_bl_no'], $normalized['container_number']);

        $status = $shipment ? 'PROCESSED' : 'MATCH_FAILED';
        $notes = $shipment
            ? "Đã khớp tự động với Lô hàng {$shipment->shipment_number}"
            : "Chưa tìm thấy Lô hàng tương ứng với MBL: {$normalized['master_bl_no']} hoặc Cont: {$normalized['container_number']}";

        $webhookEvent = LogisticsWebhookEvent::create([
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'carrier_api_config_id' => $config->id,
            'shipment_id' => $shipment?->id,
            'carrier_code' => $carrierCode,
            'transport_mode' => $normalized['transport_mode'],
            'master_bl_no' => $normalized['master_bl_no'],
            'container_number' => $normalized['container_number'],
            'event_code' => $normalized['event_code'],
            'event_time' => $normalized['event_time'],
            'location_code' => $normalized['location_code'],
            'location_name' => $normalized['location_name'],
            'vessel_voyage' => $normalized['vessel_voyage'],
            'raw_payload' => json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            'processing_status' => $status,
            'processing_notes' => $notes,
            'processed_at' => Carbon::now(),
        ]);

        // If matched, apply shipment & container operational updates
        if ($shipment) {
            $this->applyShipmentAndContainerUpdates($shipment, $normalized);
        }

        // Update config counters
        $config->increment('events_count');
        $config->update(['last_event_at' => Carbon::now()]);

        return $webhookEvent;
    }

    /**
     * Get or initialize all configured carrier adapters for tenant.
     */
    public function getCarrierConfigs()
    {
        $companyId = TenantContext::getCompanyId() ?: 1;
        $branchId = TenantContext::getBranchId() ?: 3;

        $existing = CarrierApiConfig::where('company_id', $companyId)->get();
        if ($existing->isNotEmpty()) {
            return $existing;
        }

        $defaults = [
            ['code' => 'MAERSK', 'name' => 'A.P. Moller - Maersk (DCSA API)', 'type' => 'OCEAN_DCSA'],
            ['code' => 'MSC', 'name' => 'Mediterranean Shipping Company (MSC Feed)', 'type' => 'OCEAN_DCSA'],
            ['code' => 'CMA_CGM', 'name' => 'CMA CGM Group (DCSA Webhook)', 'type' => 'OCEAN_DCSA'],
            ['code' => 'ONE', 'name' => 'Ocean Network Express (ONE Telemetry)', 'type' => 'OCEAN_DCSA'],
            ['code' => 'VIETNAM_AIRLINES', 'name' => 'Vietnam Airlines Cargo (ONE Record)', 'type' => 'AIR_ONE_RECORD'],
        ];

        foreach ($defaults as $d) {
            CarrierApiConfig::create([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'carrier_code' => $d['code'],
                'carrier_name' => $d['name'],
                'adapter_type' => $d['type'],
                'status' => 'ACTIVE',
                'auth_secret' => 'whsec_' . md5($d['code']),
                'webhook_url' => url('/api/webhooks/carrier/' . strtolower($d['code'])),
            ]);
        }

        return CarrierApiConfig::where('company_id', $companyId)->get();
    }

    /**
     * Apply operational updates to shipment milestones and container lifecycle.
     */
    protected function applyShipmentAndContainerUpdates(Shipment $shipment, array $normalized): void
    {
        $mappedMilestone = $this->mapEventToMilestone($normalized['event_code']);

        // 1. Log chronological ShipmentEvent
        ShipmentEvent::create([
            'shipment_id' => $shipment->id,
            'event_code' => $mappedMilestone,
            'actual_at' => $normalized['event_time'],
            'event_source' => 'CARRIER_API_' . $normalized['carrier_code'],
            'notes' => "Hãng vận chuyển {$normalized['carrier_code']} tự động bắn sự kiện: {$normalized['event_code']} tại {$normalized['location_code']} ({$normalized['vessel_voyage']})",
            'recorded_by' => auth()->id(),
        ]);

        // 2. Advance shipment operational status
        $newStatus = match ($mappedMilestone) {
            'CARGO_LOADED', 'DEPARTED', 'FLIGHT_DEPARTED' => 'IN_TRANSIT',
            'CONTAINER_DISCHARGED', 'DISCHARGED' => 'DISCHARGED',
            'CONTAINER_GATE_OUT' => 'CUSTOMS_CLEARED',
            'CONTAINER_RETURNED', 'POD_RECEIVED' => 'DELIVERED',
            'ARRIVED', 'FLIGHT_ARRIVED' => 'ARRIVED',
            default => $shipment->operational_status,
        };

        $shipment->update([
            'operational_status' => $newStatus,
        ]);

        // 3. Container lifecycle updates
        if (!empty($normalized['container_number'])) {
            $tracking = ContainerTracking::where('shipment_id', $shipment->id)
                ->where('container_number', $normalized['container_number'])
                ->first();

            if ($tracking) {
                if (in_array(strtoupper($normalized['event_code']), ['DISCHARGED', 'CONTAINER_DISCHARGED', 'DISC'])) {
                    $tracking->update([
                        'status' => 'DISCHARGED',
                        'discharged_at' => $normalized['event_time'],
                        'demurrage_last_free_day' => Carbon::parse($normalized['event_time'])->addDays($tracking->demurrage_free_days ?: 7),
                    ]);
                } elseif (in_array(strtoupper($normalized['event_code']), ['GATE_OUT', 'GATE_OUT_PORT', 'GTOT'])) {
                    $tracking->update([
                        'status' => 'GATE_OUT_PORT',
                        'gate_out_at' => $normalized['event_time'],
                        'detention_last_free_day' => Carbon::parse($normalized['event_time'])->addDays($tracking->detention_free_days ?: 7),
                    ]);
                } elseif (in_array(strtoupper($normalized['event_code']), ['EMPTY_RETURNED', 'RETURNED_EMPTY', 'RETN'])) {
                    $tracking->update([
                        'status' => 'RETURNED_EMPTY',
                        'empty_returned_at' => $normalized['event_time'],
                    ]);
                }
            }
        }
    }

    /**
     * Find shipment by Master B/L or Container Number.
     */
    public function findMatchingShipment(?string $masterBlNo, ?string $containerNumber): ?Shipment
    {
        if (!empty($masterBlNo)) {
            $shipment = Shipment::where('master_bl_no', $masterBlNo)->first();
            if ($shipment) {
                return $shipment;
            }
        }

        if (!empty($containerNumber)) {
            // Find via container tracking
            $tracking = ContainerTracking::where('container_number', $containerNumber)->latest('id')->first();
            if ($tracking && $tracking->shipment) {
                return $tracking->shipment;
            }

            // Find via cargo item
            $cargoItem = ShipmentCargoItem::where('container_number', $containerNumber)->latest('id')->first();
            if ($cargoItem && $cargoItem->shipment) {
                return $cargoItem->shipment;
            }
        }

        return null;
    }

    /**
     * Retry matching on a previously failed webhook event.
     */
    public function retryFailedEvent(LogisticsWebhookEvent $event): bool
    {
        $shipment = $this->findMatchingShipment($event->master_bl_no, $event->container_number);

        if (!$shipment) {
            $event->update([
                'processing_status' => 'MATCH_FAILED',
                'processing_notes' => 'Thử lại nhưng vẫn chưa tìm thấy lô hàng tương ứng.',
                'processed_at' => Carbon::now(),
            ]);
            return false;
        }

        $event->update([
            'shipment_id' => $shipment->id,
            'processing_status' => 'PROCESSED',
            'processing_notes' => "Đã khớp thành công với Lô hàng {$shipment->shipment_number} sau khi xử lý lại.",
            'processed_at' => Carbon::now(),
        ]);

        $normalized = [
            'carrier_code' => $event->carrier_code,
            'event_code' => $event->event_code,
            'event_time' => $event->event_time,
            'location_code' => $event->location_code,
            'vessel_voyage' => $event->vessel_voyage,
            'container_number' => $event->container_number,
        ];

        $this->applyShipmentAndContainerUpdates($shipment, $normalized);

        return true;
    }

    /**
     * Simulate a synthetic carrier telemetry test ping.
     */
    public function simulateCarrierEvent(
        int $shipmentId,
        string $eventCode,
        ?string $containerNo = null,
        ?string $location = 'VNSGN',
        string $carrierCode = 'MAERSK'
    ): LogisticsWebhookEvent {
        $shipment = Shipment::with('cargoItems')->findOrFail($shipmentId);

        $container = $containerNo ?: ($shipment->cargoItems->first()?->container_number ?: 'MSKU' . mt_rand(1000000, 9999999));
        $vessel = $shipment->vessel_name ? "{$shipment->vessel_name} / {$shipment->voyage_no}" : 'VESSEL SIMULATOR';

        $syntheticPayload = [
            'carrierCode' => $carrierCode,
            'eventType' => 'EQUIPMENT',
            'eventClassifierCode' => 'ACT',
            'eventDateTime' => Carbon::now()->toIso8601String(),
            'eventCode' => $eventCode,
            'transportCall' => [
                'UNLocationCode' => $location,
                'vessel' => ['vesselName' => $shipment->vessel_name ?: 'MAERSK MC-KINNEY MOLLER'],
                'carrierVoyageNumber' => $shipment->voyage_no ?: '2601E',
            ],
            'equipmentReference' => $container,
            'documentReferences' => [
                ['documentReferenceType' => 'BKG', 'documentReferenceValue' => $shipment->shipment_number],
                ['documentReferenceType' => 'CBR', 'documentReferenceValue' => $shipment->master_bl_no ?: 'MSKU98112345'],
            ],
        ];

        return $this->processIncomingWebhook($carrierCode, $syntheticPayload);
    }

    /**
     * Normalize carrier payload from DCSA, IATA or generic formats.
     */
    protected function normalizeCarrierPayload(string $carrierCode, array $payload): array
    {
        // Check for DCSA standard format
        if (isset($payload['transportCall']) || isset($payload['equipmentReference']) || ($payload['protocol'] ?? '') === 'DCSA') {
            $mbl = null;
            if (isset($payload['documentReferences']) && is_array($payload['documentReferences'])) {
                foreach ($payload['documentReferences'] as $doc) {
                    if (in_array($doc['documentReferenceType'] ?? '', ['CBR', 'MBL', 'BOL', 'BBR', 'TRD'])) {
                        $mbl = $doc['documentReferenceValue'] ?? null;
                    }
                }
            }

            $vessel = null;
            if (isset($payload['transportCall']['vessel']['vesselName'])) {
                $vessel = $payload['transportCall']['vessel']['vesselName'] . ' / ' . ($payload['transportCall']['carrierVoyageNumber'] ?? '');
            } elseif (isset($payload['transportCall']['vesselName'])) {
                $vessel = $payload['transportCall']['vesselName'] . ' / ' . ($payload['transportCall']['voyageNumber'] ?? '');
            }

            $rawEvent = $payload['eventCode'] ?? ($payload['standardEventCode'] ?? ($payload['eventType'] ?? ($payload['event_code'] ?? 'CONTAINER_MOVEMENT')));
            if ($rawEvent === 'EQUIPMENT' && isset($payload['standardEventCode'])) {
                $rawEvent = $payload['standardEventCode'];
            }

            return [
                'carrier_code' => $carrierCode,
                'transport_mode' => 'OCEAN',
                'master_bl_no' => $mbl ?: ($payload['master_bl_no'] ?? null),
                'container_number' => $payload['equipmentReference'] ?? ($payload['container_number'] ?? null),
                'event_code' => $rawEvent,
                'event_time' => isset($payload['eventDateTime']) ? Carbon::parse($payload['eventDateTime']) : Carbon::now(),
                'location_code' => $payload['transportCall']['UNLocationCode'] ?? ($payload['location_code'] ?? 'VNSGN'),
                'location_name' => $payload['transportCall']['facilityName'] ?? ($payload['transportCall']['facilityCode'] ?? ($payload['location_name'] ?? null)),
                'vessel_voyage' => $vessel ?: ($payload['vessel_voyage'] ?? null),
            ];
        }

        // Check for IATA ONE Record format
        if (isset($payload['airWaybillNumber']) || isset($payload['flightNumber']) || ($payload['protocol'] ?? '') === 'IATA_ONE_RECORD') {
            $eventTime = isset($payload['eventTimestamp'])
                ? Carbon::parse($payload['eventTimestamp'])
                : (isset($payload['eventTime']) ? Carbon::parse($payload['eventTime']) : Carbon::now());

            return [
                'carrier_code' => $carrierCode,
                'transport_mode' => 'AIR',
                'master_bl_no' => $payload['airWaybillNumber'] ?? ($payload['master_bl_no'] ?? null),
                'container_number' => null,
                'event_code' => $payload['statusCode'] ?? ($payload['event_code'] ?? 'FLIGHT_MOVEMENT'),
                'event_time' => $eventTime,
                'location_code' => $payload['station'] ?? ($payload['airportCode'] ?? ($payload['location_code'] ?? 'SGN')),
                'location_name' => $payload['airportName'] ?? null,
                'vessel_voyage' => 'Flight ' . ($payload['flightNumber'] ?? ''),
            ];
        }

        // Generic / Fallback format
        return [
            'carrier_code' => $carrierCode,
            'transport_mode' => $payload['transport_mode'] ?? 'OCEAN',
            'master_bl_no' => $payload['master_bl_no'] ?? null,
            'container_number' => $payload['container_number'] ?? null,
            'event_code' => $payload['event_code'] ?? 'TELEMETRY_PING',
            'event_time' => isset($payload['event_time']) ? Carbon::parse($payload['event_time']) : Carbon::now(),
            'location_code' => $payload['location_code'] ?? 'VNSGN',
            'location_name' => $payload['location_name'] ?? null,
            'vessel_voyage' => $payload['vessel_voyage'] ?? null,
        ];
    }

    /**
     * Map carrier event codes to FMS standard shipment milestones.
     */
    protected function mapEventToMilestone(string $eventCode): string
    {
        return match (strtoupper($eventCode)) {
            'LOADED', 'VESSEL_LOADED', 'LOAD' => 'CARGO_LOADED',
            'DEPARTED', 'DEPA', 'DEP', 'VESSEL_DEPARTED' => 'DEPARTED',
            'DISCHARGED', 'CONTAINER_DISCHARGED', 'DISC', 'RCF' => 'CONTAINER_DISCHARGED',
            'GATE_OUT', 'GATE_OUT_PORT', 'GTOT' => 'CONTAINER_GATE_OUT',
            'EMPTY_RETURNED', 'RETURNED_EMPTY', 'RETN' => 'CONTAINER_RETURNED',
            'ARRIVED', 'ARR', 'FLIGHT_ARRIVED' => 'ARRIVED',
            'DELIVERED', 'DLV', 'POD' => 'POD_RECEIVED',
            default => strtoupper($eventCode),
        };
    }

    /**
     * Display names for major global carriers.
     */
    protected function getCarrierName(string $code): string
    {
        return match (strtoupper($code)) {
            'MAERSK' => 'A.P. Moller - Maersk (DCSA API)',
            'MSC' => 'Mediterranean Shipping Company (MSC Feed)',
            'ONE' => 'Ocean Network Express (ONE Telemetry)',
            'COSCO' => 'COSCO Shipping Lines (Cargo Stream)',
            'EVERGREEN' => 'Evergreen Marine Corporation (EMC)',
            'CMA_CGM' => 'CMA CGM Group (DCSA Webhook)',
            'HAPAG_LLOYD' => 'Hapag-Lloyd AG (Live Events)',
            'VN_AIRLINES' => 'Vietnam Airlines Cargo (ONE Record)',
            'KOREAN_AIR' => 'Korean Air Cargo (e-AWB Stream)',
            default => "{$code} Logistics Network",
        };
    }
}
