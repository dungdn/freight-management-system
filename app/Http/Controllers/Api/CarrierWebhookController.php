<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Integration\CarrierIntegrationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CarrierWebhookController extends Controller
{
    public function handle(string $carrierCode, Request $request, CarrierIntegrationService $service): JsonResponse
    {
        $payload = $request->all();
        $signature = $request->header('X-Carrier-Signature') ?? $request->header('X-DCSA-Signature');

        try {
            $event = $service->processIncomingWebhook($carrierCode, $payload, $signature);

            return response()->json([
                'success' => true,
                'carrier' => strtoupper($carrierCode),
                'message' => 'Carrier event ingested successfully',
                'event_id' => $event->id,
                'status' => $event->processing_status,
                'matched_shipment' => $event->shipment?->shipment_number,
            ], 202);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 400);
        }
    }
}
