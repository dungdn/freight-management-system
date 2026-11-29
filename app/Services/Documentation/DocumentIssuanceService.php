<?php

namespace App\Services\Documentation;

use App\Models\DocumentType;
use App\Models\Shipment;
use App\Models\ShipmentDocument;
use App\Models\ShipmentDocumentItem;
use App\Models\ShipmentDocumentRevision;
use App\Services\Operations\FreightOperationsService;
use App\Services\Sequence\NumberingSequenceService;
use App\Support\Tenancy\TenantContext;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class DocumentIssuanceService
{
    public function __construct(
        protected NumberingSequenceService $sequenceService,
        protected FreightOperationsService $operationsService
    ) {}

    /**
     * Create an HBL (House Bill of Lading) draft from a Shipment.
     */
    public function createHblDraft(int|Shipment $shipment, array $overrides = []): ShipmentDocument
    {
        $sh = $shipment instanceof Shipment ? $shipment : Shipment::findOrFail($shipment);
        $sh->load(['customer', 'parties.partner', 'cargoItems', 'originLocation', 'destinationLocation']);

        // Check if an active HBL document already exists for this shipment
        $docType = DocumentType::where('code', 'HBL')->firstOrFail();
        $existing = ShipmentDocument::where('shipment_id', $sh->id)
            ->where('document_type_id', $docType->id)
            ->first();

        if ($existing && $existing->status === 'DRAFT') {
            return $existing->load('items');
        }

        return DB::transaction(function () use ($sh, $docType, $overrides) {
            $companyId = $sh->company_id;
            $branchId = $sh->branch_id;

            // Generate HBL Number via NumberingSequenceService (e.g. HBL26-000001)
            $hblNumber = $this->sequenceService->generate('HBL', $branchId, $companyId);

            // Resolve Shipper, Consignee, Notify party snapshots
            $shipperParty = $sh->parties->firstWhere('party_role', 'SHIPPER');
            $consigneeParty = $sh->parties->firstWhere('party_role', 'CONSIGNEE');
            $notifyParty = $sh->parties->firstWhere('party_role', 'NOTIFY_PARTY');

            $shipperName = $overrides['shipper_name'] ?? ($shipperParty?->name_snapshot ?? $sh->customer?->legal_name ?? 'SHIPPER NAME');
            $shipperAddress = $overrides['shipper_address'] ?? ($shipperParty?->address_snapshot ?? 'HANOI / HO CHI MINH CITY, VIETNAM');

            $consigneeName = $overrides['consignee_name'] ?? ($consigneeParty?->name_snapshot ?? 'TO ORDER OF SHIPPER');
            $consigneeAddress = $overrides['consignee_address'] ?? ($consigneeParty?->address_snapshot ?? 'SAME AS NOTIFY PARTY');

            $notifyName = $overrides['notify_party_name'] ?? ($notifyParty?->name_snapshot ?? 'SAME AS CONSIGNEE');
            $notifyAddress = $overrides['notify_party_address'] ?? ($notifyParty?->address_snapshot ?? null);

            $freightTerm = $overrides['freight_term'] ?? ($sh->direction === 'INBOUND' ? 'COLLECT' : 'PREPAID');

            $document = ShipmentDocument::create([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'shipment_id' => $sh->id,
                'document_type_id' => $docType->id,
                'document_number' => $hblNumber,
                'status' => 'DRAFT',
                'release_type' => $overrides['release_type'] ?? 'ORIGINAL',
                'shipper_name' => $shipperName,
                'shipper_address' => $shipperAddress,
                'consignee_name' => $consigneeName,
                'consignee_address' => $consigneeAddress,
                'notify_party_name' => $notifyName,
                'notify_party_address' => $notifyAddress,
                'vessel_name' => $overrides['vessel_name'] ?? $sh->vessel_name,
                'voyage_no' => $overrides['voyage_no'] ?? $sh->voyage_no,
                'port_of_loading' => $overrides['port_of_loading'] ?? ($sh->originLocation?->name ?? 'CAT LAI PORT, HO CHI MINH CITY'),
                'port_of_discharge' => $overrides['port_of_discharge'] ?? ($sh->destinationLocation?->name ?? 'PORT OF DESTINATION'),
                'place_of_receipt' => $overrides['place_of_receipt'] ?? ($sh->originLocation?->name ?? 'HO CHI MINH CITY'),
                'place_of_delivery' => $overrides['place_of_delivery'] ?? ($sh->destinationLocation?->name ?? 'DESTINATION TERMINAL'),
                'freight_term' => $freightTerm,
                'freight_payable_at' => $overrides['freight_payable_at'] ?? ($freightTerm === 'PREPAID' ? 'HO CHI MINH CITY, VIETNAM' : 'DESTINATION'),
                'number_of_original_bl' => $overrides['number_of_original_bl'] ?? 3,
                'issue_place' => $overrides['issue_place'] ?? 'HO CHI MINH CITY, VIETNAM',
                'issue_date' => $overrides['issue_date'] ?? now()->toDateString(),
                'shipped_on_board_date' => $overrides['shipped_on_board_date'] ?? ($sh->actual_departure?->toDateString() ?? $sh->etd?->toDateString() ?? now()->toDateString()),
                'remarks' => $overrides['remarks'] ?? 'CLEAN ON BOARD. SHIPPED ON BOARD IN APPARENT GOOD ORDER AND CONDITION.',
                'clauses' => $overrides['clauses'] ?? 'CARRIER STANDARD MULTIMODAL TRANSPORT BILL OF LADING TERMS APPLY.',
                'created_by' => auth()->id(),
            ]);

            // Copy cargo items to document items
            if ($sh->cargoItems->isNotEmpty()) {
                foreach ($sh->cargoItems as $item) {
                    ShipmentDocumentItem::create([
                        'shipment_document_id' => $document->id,
                        'container_number' => $item->container_number,
                        'seal_number' => $item->seal_number,
                        'package_type' => $item->package_type_code ?? 'PACKAGES',
                        'package_count' => $item->package_count,
                        'description_of_goods' => $item->description,
                        'marks_and_numbers' => $item->marks_and_numbers ?? 'AS PER INVOICE & PACKING LIST',
                        'gross_weight_kg' => $item->gross_weight_kg ?? 0,
                        'measurement_cbm' => $item->volume_cbm ?? 0,
                    ]);
                }
            } else {
                // Default placeholder cargo item
                ShipmentDocumentItem::create([
                    'shipment_document_id' => $document->id,
                    'container_number' => 'ONEU1234567',
                    'seal_number' => 'SL987654',
                    'package_type' => 'PACKAGES',
                    'package_count' => 100,
                    'description_of_goods' => 'SAID TO CONTAIN GENERAL COMMERCIAL CARGO',
                    'marks_and_numbers' => 'N/M',
                    'gross_weight_kg' => 5000,
                    'measurement_cbm' => 25,
                ]);
            }

            // Sync house_bl_no on shipment
            $sh->update(['house_bl_no' => $hblNumber]);

            return $document->load('items');
        });
    }

    /**
     * Approve a Bill of Lading.
     */
    public function approveDocument(int|ShipmentDocument $document): ShipmentDocument
    {
        $doc = $document instanceof ShipmentDocument ? $document : ShipmentDocument::findOrFail($document);
        $doc->update(['status' => 'APPROVED']);
        return $doc;
    }

    /**
     * Issue a formal Bill of Lading and save revision snapshot.
     */
    public function issueDocument(int|ShipmentDocument $document, string $releaseType = 'ORIGINAL'): ShipmentDocument
    {
        $doc = $document instanceof ShipmentDocument ? $document : ShipmentDocument::findOrFail($document);
        $doc->load(['items', 'shipment']);

        return DB::transaction(function () use ($doc, $releaseType) {
            $nextRev = (int) $doc->revisions()->max('revision_number') + 1;

            // Snapshot all data
            $snapshot = array_merge($doc->toArray(), [
                'items' => $doc->items->toArray(),
                'issued_at' => now()->toIso8601String(),
                'issued_by' => auth()->user()?->name ?? 'System User',
            ]);

            ShipmentDocumentRevision::create([
                'shipment_document_id' => $doc->id,
                'revision_number' => $nextRev,
                'document_snapshot' => $snapshot,
                'status' => 'ISSUED',
                'change_summary' => "Issued formal Bill of Lading with release type {$releaseType}",
                'created_by' => auth()->id(),
            ]);

            $doc->update([
                'status' => 'ISSUED',
                'release_type' => $releaseType,
                'issue_date' => $doc->issue_date ?? now()->toDateString(),
            ]);

            // Record milestone on shipment
            $this->operationsService->recordMilestoneEvent(
                $doc->shipment,
                'HBL_ISSUED',
                "House Bill of Lading #{$doc->document_number} issued ({$releaseType})"
            );

            return $doc;
        });
    }

    /**
     * Release via Telex (Electronic Release without original bills).
     */
    public function releaseTelex(int|ShipmentDocument $document, ?string $telexReference = null): ShipmentDocument
    {
        $doc = $document instanceof ShipmentDocument ? $document : ShipmentDocument::findOrFail($document);

        return DB::transaction(function () use ($doc, $telexReference) {
            $doc->update([
                'release_type' => 'TELEX_RELEASE',
                'status' => 'RELEASED',
                'remarks' => trim(($doc->remarks ?? '') . "\nTELEX RELEASE AUTHORIZED: " . ($telexReference ?? 'ELECTRONIC SURRENDER')),
            ]);

            $this->operationsService->recordMilestoneEvent(
                $doc->shipment,
                'TELEX_RELEASED',
                "HBL #{$doc->document_number} released electronically via Telex."
            );

            return $doc;
        });
    }

    /**
     * Surrender physical original bills of lading.
     */
    public function surrenderOriginals(int|ShipmentDocument $document): ShipmentDocument
    {
        $doc = $document instanceof ShipmentDocument ? $document : ShipmentDocument::findOrFail($document);
        $doc->update(['status' => 'SURRENDERED']);

        $this->operationsService->recordMilestoneEvent(
            $doc->shipment,
            'BL_SURRENDERED',
            "Original Bills of Lading for HBL #{$doc->document_number} surrendered at origin."
        );

        return $doc;
    }
}
