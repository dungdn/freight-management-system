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

    /**
     * Create a Delivery Order (D/O - Lệnh Giao Hàng) draft for import/inbound cargo.
     */
    public function createDeliveryOrder(int|Shipment $shipment, array $overrides = []): ShipmentDocument
    {
        $sh = $shipment instanceof Shipment ? $shipment : Shipment::findOrFail($shipment);
        $sh->load(['customer', 'parties.partner', 'cargoItems', 'originLocation', 'destinationLocation']);

        $docType = DocumentType::where('code', 'DO')->firstOrFail();
        $existing = ShipmentDocument::where('shipment_id', $sh->id)
            ->where('document_type_id', $docType->id)
            ->first();

        if ($existing && $existing->status === 'DRAFT') {
            return $existing->load('items');
        }

        return DB::transaction(function () use ($sh, $docType, $overrides) {
            $companyId = $sh->company_id;
            $branchId = $sh->branch_id;

            $doNumber = $this->sequenceService->generate('DO', $branchId, $companyId);

            $shipperParty = $sh->parties->firstWhere('party_role', 'SHIPPER');
            $consigneeParty = $sh->parties->firstWhere('party_role', 'CONSIGNEE');
            $notifyParty = $sh->parties->firstWhere('party_role', 'NOTIFY_PARTY');

            $consigneeName = $overrides['consignee_name'] ?? ($consigneeParty?->name_snapshot ?? $sh->customer?->legal_name ?? 'CONSIGNEE / CARGO RECEIVER');
            $consigneeAddress = $overrides['consignee_address'] ?? ($consigneeParty?->address_snapshot ?? 'HO CHI MINH CITY / HAI PHONG, VIETNAM');

            $shipperName = $overrides['shipper_name'] ?? ($shipperParty?->name_snapshot ?? 'OVERSEAS SHIPPER / SUPPLIER');
            $shipperAddress = $overrides['shipper_address'] ?? ($shipperParty?->address_snapshot ?? null);

            $notifyName = $overrides['notify_party_name'] ?? ($notifyParty?->name_snapshot ?? 'SAME AS CONSIGNEE');
            $notifyAddress = $overrides['notify_party_address'] ?? ($notifyParty?->address_snapshot ?? null);

            $freeTimeDays = $overrides['free_time_days'] ?? 7;
            $demurrageExpiry = now()->addDays($freeTimeDays)->format('d/m/Y');
            $eDoPin = $overrides['e_do_pin'] ?? ('EDO-' . strtoupper(substr(md5(uniqid((string) mt_rand(), true)), 0, 8)));

            $defaultRemarks = "KÍNH GỬI: CẢNG / CFS / ICD & CHI CỤC HẢI QUAN CỬA KHẨU\n" .
                "Đề nghị Quý Cảng/Kho giao toàn bộ lô hàng theo chi tiết dưới đây cho người nhận hàng có tên trên Lệnh này.\n" .
                "• Mã PIN e-DO / Tra cứu điện tử: {$eDoPin}\n" .
                "• Hạn lưu kho bãi / Miễn phí lưu cont (Free time Demurrage): {$freeTimeDays} ngày (Hết hạn: {$demurrageExpiry})\n" .
                "• Cước vận chuyển và phụ phí địa phương (Local charges): ĐÃ THANH TOÁN ĐỦ.";

            $document = ShipmentDocument::create([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'shipment_id' => $sh->id,
                'document_type_id' => $docType->id,
                'document_number' => $doNumber,
                'status' => 'DRAFT',
                'release_type' => $overrides['release_type'] ?? 'ORIGINAL',
                'shipper_name' => $shipperName,
                'shipper_address' => $shipperAddress,
                'consignee_name' => $consigneeName,
                'consignee_address' => $consigneeAddress,
                'notify_party_name' => $notifyName,
                'notify_party_address' => $notifyAddress,
                'vessel_name' => $overrides['vessel_name'] ?? ($sh->vessel_name ?? 'VESSEL TBD'),
                'voyage_no' => $overrides['voyage_no'] ?? ($sh->voyage_no ?? 'V.01'),
                'port_of_loading' => $overrides['port_of_loading'] ?? ($sh->originLocation?->name ?? 'PORT OF LOADING'),
                'port_of_discharge' => $overrides['port_of_discharge'] ?? ($sh->destinationLocation?->name ?? 'CAT LAI PORT, HO CHI MINH CITY'),
                'place_of_receipt' => $overrides['place_of_receipt'] ?? ($sh->originLocation?->name ?? 'ORIGIN CFS'),
                'place_of_delivery' => $overrides['place_of_delivery'] ?? ($sh->destinationLocation?->name ?? 'CAT LAI / ICD TRANSIMEX'),
                'freight_term' => $overrides['freight_term'] ?? 'PREPAID',
                'freight_payable_at' => $overrides['freight_payable_at'] ?? 'HO CHI MINH CITY',
                'number_of_original_bl' => $overrides['number_of_original_do'] ?? 1,
                'issue_place' => $overrides['issue_place'] ?? 'HO CHI MINH CITY, VIETNAM',
                'issue_date' => $overrides['issue_date'] ?? now()->toDateString(),
                'shipped_on_board_date' => $overrides['arrival_date'] ?? ($sh->actual_arrival?->toDateString() ?? $sh->eta?->toDateString() ?? now()->toDateString()),
                'remarks' => $overrides['remarks'] ?? $defaultRemarks,
                'clauses' => $overrides['clauses'] ?? 'Người nhận hàng chịu trách nhiệm làm thủ tục thông quan và đóng phí hạ bãi cược cont theo quy định.',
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
                        'marks_and_numbers' => $item->marks_and_numbers ?? 'AS PER B/L',
                        'gross_weight_kg' => $item->gross_weight_kg ?? 0,
                        'measurement_cbm' => $item->volume_cbm ?? 0,
                    ]);
                }
            } else {
                ShipmentDocumentItem::create([
                    'shipment_document_id' => $document->id,
                    'container_number' => 'TCNU8839201',
                    'seal_number' => 'VN99234',
                    'package_type' => 'PALLETS',
                    'package_count' => 20,
                    'description_of_goods' => 'IMPORTED INDUSTRIAL SPARE PARTS & MACHINERY',
                    'marks_and_numbers' => 'N/M',
                    'gross_weight_kg' => 4500,
                    'measurement_cbm' => 22.5,
                ]);
            }

            return $document->load('items');
        });
    }

    /**
     * Issue formal Delivery Order and capture snapshot revision.
     */
    public function issueDeliveryOrder(int|ShipmentDocument $document): ShipmentDocument
    {
        $doc = $document instanceof ShipmentDocument ? $document : ShipmentDocument::findOrFail($document);
        $doc->load(['items', 'shipment']);

        return DB::transaction(function () use ($doc) {
            $nextRev = (int) $doc->revisions()->max('revision_number') + 1;

            $snapshot = array_merge($doc->toArray(), [
                'items' => $doc->items->toArray(),
                'issued_at' => now()->toIso8601String(),
                'issued_by' => auth()->user()?->name ?? 'System Documentation Clerk',
            ]);

            ShipmentDocumentRevision::create([
                'shipment_document_id' => $doc->id,
                'revision_number' => $nextRev,
                'document_snapshot' => $snapshot,
                'status' => 'ISSUED',
                'change_summary' => "Issued formal Delivery Order #{$doc->document_number}",
                'created_by' => auth()->id(),
            ]);

            $doc->update([
                'status' => 'ISSUED',
                'issue_date' => $doc->issue_date ?? now()->toDateString(),
            ]);

            $this->operationsService->recordMilestoneEvent(
                $doc->shipment,
                'DO_ISSUED',
                "Delivery Order #{$doc->document_number} issued to Consignee."
            );

            return $doc;
        });
    }

    /**
     * Release Delivery Order electronically (e-DO to Port/Terminal).
     */
    public function releaseDeliveryOrder(int|ShipmentDocument $document, ?string $terminalCode = null): ShipmentDocument
    {
        $doc = $document instanceof ShipmentDocument ? $document : ShipmentDocument::findOrFail($document);

        return DB::transaction(function () use ($doc, $terminalCode) {
            $doc->update([
                'status' => 'RELEASED',
                'release_type' => 'EXPRESS',
                'remarks' => trim(($doc->remarks ?? '') . "\n[e-DO RELEASED TO PORT SYSTEM: " . ($terminalCode ?? 'TOS_CAT_LAI') . " AT " . now()->toDateTimeString() . "]"),
            ]);

            $this->operationsService->recordMilestoneEvent(
                $doc->shipment,
                'DO_RELEASED',
                "Electronic D/O #{$doc->document_number} transmitted and released to terminal ({$terminalCode})."
            );

            return $doc;
        });
    }

    /**
     * Create an Arrival Notice (A/N - Giấy Báo Hàng Đến) draft for incoming shipments.
     */
    public function createArrivalNotice(int|Shipment $shipment, array $overrides = []): ShipmentDocument
    {
        $sh = $shipment instanceof Shipment ? $shipment : Shipment::findOrFail($shipment);
        $sh->load(['customer', 'parties.partner', 'cargoItems', 'originLocation', 'destinationLocation', 'carrier']);

        $docType = DocumentType::where('code', 'AN')->firstOrFail();
        $existing = ShipmentDocument::where('shipment_id', $sh->id)
            ->where('document_type_id', $docType->id)
            ->first();

        if ($existing && $existing->status === 'DRAFT') {
            return $existing->load('items');
        }

        return DB::transaction(function () use ($sh, $docType, $overrides) {
            $companyId = $sh->company_id;
            $branchId = $sh->branch_id;

            $anNumber = $this->sequenceService->generate('AN', $branchId, $companyId);

            $shipperParty = $sh->parties->firstWhere('party_role', 'SHIPPER');
            $consigneeParty = $sh->parties->firstWhere('party_role', 'CONSIGNEE');
            $notifyParty = $sh->parties->firstWhere('party_role', 'NOTIFY_PARTY');

            $consigneeName = $overrides['consignee_name'] ?? ($consigneeParty?->name_snapshot ?? $sh->customer?->legal_name ?? 'CONSIGNEE / CARGO RECEIVER');
            $consigneeAddress = $overrides['consignee_address'] ?? ($consigneeParty?->address_snapshot ?? 'HO CHI MINH CITY / HAI PHONG, VIETNAM');

            $shipperName = $overrides['shipper_name'] ?? ($shipperParty?->name_snapshot ?? 'OVERSEAS SHIPPER / SUPPLIER');
            $shipperAddress = $overrides['shipper_address'] ?? ($shipperParty?->address_snapshot ?? null);

            $notifyName = $overrides['notify_party_name'] ?? ($notifyParty?->name_snapshot ?? 'SAME AS CONSIGNEE');
            $notifyAddress = $overrides['notify_party_address'] ?? ($notifyParty?->address_snapshot ?? null);

            $estimatedArrival = $overrides['arrival_date'] ?? ($sh->eta?->toDateString() ?? $sh->actual_arrival?->toDateString() ?? now()->addDays(2)->toDateString());
            $freeTimeDays = $overrides['free_time_days'] ?? 7;
            $cfsWarehouse = $overrides['cfs_warehouse'] ?? ($sh->destinationLocation?->name ?? 'CAT LAI PORT / ICD TRANSIMEX');

            $defaultRemarks = "THÔNG BÁO HÀNG ĐẾN (ARRIVAL NOTICE) & HƯỚNG DẪN NHẬN LỆNH GIAO HÀNG (D/O):\n" .
                "1. Tàu/Chuyến: " . ($sh->vessel_name ?? 'TBD') . " " . ($sh->voyage_no ?? '') . " dự kiến cập cảng: " . \Carbon\Carbon::parse($estimatedArrival)->format('d/m/Y') . ".\n" .
                "2. Kho CFS / Bãi dỡ cont: {$cfsWarehouse}.\n" .
                "3. Thời gian miễn phí lưu bãi/cont (Free time): {$freeTimeDays} ngày kể từ ngày dỡ hàng.\n" .
                "4. Đề nghị Quý khách mang theo: Giấy giới thiệu, CCCD, Vận đơn gốc (nếu B/L gốc) hoặc xác nhận Telex, và hoàn tất thanh toán cước & phí địa phương để nhận D/O.\n" .
                "5. Tài khoản thanh toán: VIETCOMBANK - STK: 0071001234567 - CTK: CARGO FMS LOGISTICS VIETNAM.";

            $document = ShipmentDocument::create([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'shipment_id' => $sh->id,
                'document_type_id' => $docType->id,
                'document_number' => $anNumber,
                'status' => 'DRAFT',
                'release_type' => 'ORIGINAL',
                'shipper_name' => $shipperName,
                'shipper_address' => $shipperAddress,
                'consignee_name' => $consigneeName,
                'consignee_address' => $consigneeAddress,
                'notify_party_name' => $notifyName,
                'notify_party_address' => $notifyAddress,
                'vessel_name' => $overrides['vessel_name'] ?? ($sh->vessel_name ?? 'VESSEL TBD'),
                'voyage_no' => $overrides['voyage_no'] ?? ($sh->voyage_no ?? 'V.01'),
                'port_of_loading' => $overrides['port_of_loading'] ?? ($sh->originLocation?->name ?? 'PORT OF LOADING'),
                'port_of_discharge' => $overrides['port_of_discharge'] ?? ($sh->destinationLocation?->name ?? 'CAT LAI PORT, HO CHI MINH CITY'),
                'place_of_receipt' => $overrides['place_of_receipt'] ?? ($sh->originLocation?->name ?? 'ORIGIN CFS'),
                'place_of_delivery' => $overrides['place_of_delivery'] ?? $cfsWarehouse,
                'freight_term' => $overrides['freight_term'] ?? ($sh->direction === 'INBOUND' ? 'COLLECT' : 'PREPAID'),
                'freight_payable_at' => $overrides['freight_payable_at'] ?? 'HO CHI MINH CITY',
                'number_of_original_bl' => 1,
                'issue_place' => $overrides['issue_place'] ?? 'HO CHI MINH CITY, VIETNAM',
                'issue_date' => $overrides['issue_date'] ?? now()->toDateString(),
                'shipped_on_board_date' => $estimatedArrival,
                'remarks' => $overrides['remarks'] ?? $defaultRemarks,
                'clauses' => $overrides['clauses'] ?? 'Mọi chi phí phát sinh do chậm trễ nhận hàng/trả cont rỗng do người nhận hàng chi trả theo biểu phí hiện hành.',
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
                        'marks_and_numbers' => $item->marks_and_numbers ?? 'AS PER B/L',
                        'gross_weight_kg' => $item->gross_weight_kg ?? 0,
                        'measurement_cbm' => $item->volume_cbm ?? 0,
                    ]);
                }
            } else {
                ShipmentDocumentItem::create([
                    'shipment_document_id' => $document->id,
                    'container_number' => 'MSKU9012345',
                    'seal_number' => 'ML88123',
                    'package_type' => 'CARTONS',
                    'package_count' => 50,
                    'description_of_goods' => 'COMMERCIAL IMPORT CONSIGNMENT',
                    'marks_and_numbers' => 'N/M',
                    'gross_weight_kg' => 3200,
                    'measurement_cbm' => 16.8,
                ]);
            }

            return $document->load('items');
        });
    }

    /**
     * Dispatch / Issue Arrival Notice to Consignee.
     */
    public function dispatchArrivalNotice(int|ShipmentDocument $document): ShipmentDocument
    {
        $doc = $document instanceof ShipmentDocument ? $document : ShipmentDocument::findOrFail($document);
        $doc->load(['items', 'shipment']);

        return DB::transaction(function () use ($doc) {
            $nextRev = (int) $doc->revisions()->max('revision_number') + 1;

            $snapshot = array_merge($doc->toArray(), [
                'items' => $doc->items->toArray(),
                'dispatched_at' => now()->toIso8601String(),
                'dispatched_by' => auth()->user()?->name ?? 'System Inbound Clerk',
            ]);

            ShipmentDocumentRevision::create([
                'shipment_document_id' => $doc->id,
                'revision_number' => $nextRev,
                'document_snapshot' => $snapshot,
                'status' => 'ISSUED',
                'change_summary' => "Dispatched Arrival Notice #{$doc->document_number} to Consignee",
                'created_by' => auth()->id(),
            ]);

            $doc->update([
                'status' => 'ISSUED',
                'issue_date' => $doc->issue_date ?? now()->toDateString(),
            ]);

            $this->operationsService->recordMilestoneEvent(
                $doc->shipment,
                'AN_SENT',
                "Arrival Notice #{$doc->document_number} dispatched to Consignee ({$doc->consignee_name})."
            );

            return $doc;
        });
    }

    /**
     * Seamlessly convert / generate a Delivery Order from an Arrival Notice.
     */
    public function convertArrivalNoticeToDeliveryOrder(int|ShipmentDocument $document, array $overrides = []): ShipmentDocument
    {
        $anDoc = $document instanceof ShipmentDocument ? $document : ShipmentDocument::findOrFail($document);
        $anDoc->load(['shipment', 'items']);

        return DB::transaction(function () use ($anDoc, $overrides) {
            $doOverrides = array_merge([
                'consignee_name' => $anDoc->consignee_name,
                'consignee_address' => $anDoc->consignee_address,
                'shipper_name' => $anDoc->shipper_name,
                'vessel_name' => $anDoc->vessel_name,
                'voyage_no' => $anDoc->voyage_no,
                'port_of_loading' => $anDoc->port_of_loading,
                'port_of_discharge' => $anDoc->port_of_discharge,
                'place_of_delivery' => $anDoc->place_of_delivery,
                'arrival_date' => $anDoc->shipped_on_board_date,
            ], $overrides);

            $deliveryOrder = $this->createDeliveryOrder($anDoc->shipment, $doOverrides);

            // Update A/N remarks to link the generated D/O
            $anDoc->update([
                'remarks' => trim(($anDoc->remarks ?? '') . "\n[CONVERTED TO D/O: #{$deliveryOrder->document_number} AT " . now()->toDateTimeString() . "]"),
            ]);

            return $deliveryOrder;
        });
    }

    /**
     * Create a Master B/L (MBL / MAWB) draft for a shipment / carrier booking.
     */
    public function createMblDraft(int|Shipment $shipment, array $overrides = []): ShipmentDocument
    {
        $sh = $shipment instanceof Shipment ? $shipment : Shipment::findOrFail($shipment);
        $sh->load(['customer', 'carrier', 'parties.partner', 'cargoItems', 'originLocation', 'destinationLocation']);

        $docTypeCode = ($sh->transport_mode === 'AIR') ? 'MAWB' : 'MBL';
        $docType = DocumentType::where('code', $docTypeCode)->first()
            ?? DocumentType::where('code', 'MBL')->firstOrFail();

        $existing = ShipmentDocument::where('shipment_id', $sh->id)
            ->where('document_type_id', $docType->id)
            ->first();

        if ($existing && $existing->status === 'DRAFT') {
            return $existing->load('items');
        }

        return DB::transaction(function () use ($sh, $docType, $overrides) {
            $companyId = $sh->company_id;
            $branchId = $sh->branch_id;

            // Generate or assign Master B/L Number
            $mblNumber = !empty($overrides['carrier_bl_no'])
                ? trim($overrides['carrier_bl_no'])
                : (!empty($sh->master_bl_no)
                    ? $sh->master_bl_no
                    : $this->sequenceService->generate('MBL', $branchId, $companyId));

            // Default Shipper on MBL is typically the Forwarder / Origin Agent
            $shipperName = $overrides['shipper_name'] ?? 'CARGO FMS LOGISTICS VIETNAM CO., LTD.';
            $shipperAddress = $overrides['shipper_address'] ?? "SUITE 802, DIAMOND PLAZA, 34 LE DUAN BLVD\nDISTRICT 1, HO CHI MINH CITY, VIETNAM\nTEL: +84 28 3822 5588 | EMAIL: DOCS@CARGOFMS.COM";

            // Default Consignee is typically Overseas Agent / Delivery Agent
            $agentParty = $sh->parties->firstWhere('party_role', 'DESTINATION_AGENT')
                ?? $sh->parties->firstWhere('party_role', 'OVERSEAS_AGENT')
                ?? $sh->parties->firstWhere('party_role', 'CONSIGNEE');

            $consigneeName = $overrides['consignee_name'] ?? ($agentParty?->name_snapshot ?? 'GLOBAL FREIGHT ALLIANCE DESTINATION PARTNER / TO ORDER');
            $consigneeAddress = $overrides['consignee_address'] ?? ($agentParty?->address_snapshot ?? "LOGISTICS TERMINAL & DISTRIBUTION HUB\nPORT OF DISCHARGE CUSTOMS ZONE");

            $notifyName = $overrides['notify_party_name'] ?? 'SAME AS CONSIGNEE';
            $notifyAddress = $overrides['notify_party_address'] ?? null;

            $freightTerm = $overrides['freight_term'] ?? ($sh->direction === 'INBOUND' ? 'COLLECT' : 'PREPAID');
            $carrierName = $sh->carrier?->display_name ?? $sh->carrier?->legal_name ?? 'OCEAN CARRIER LINE';

            $document = ShipmentDocument::create([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'shipment_id' => $sh->id,
                'document_type_id' => $docType->id,
                'document_number' => $mblNumber,
                'status' => 'DRAFT',
                'release_type' => $overrides['release_type'] ?? 'ORIGINAL',
                'shipper_name' => $shipperName,
                'shipper_address' => $shipperAddress,
                'consignee_name' => $consigneeName,
                'consignee_address' => $consigneeAddress,
                'notify_party_name' => $notifyName,
                'notify_party_address' => $notifyAddress,
                'vessel_name' => $overrides['vessel_name'] ?? ($sh->vessel_name ?? 'VESSEL TBD'),
                'voyage_no' => $overrides['voyage_no'] ?? ($sh->voyage_no ?? 'V.01'),
                'port_of_loading' => $overrides['port_of_loading'] ?? ($sh->originLocation?->name ?? 'CAT LAI PORT, HO CHI MINH CITY'),
                'port_of_discharge' => $overrides['port_of_discharge'] ?? ($sh->destinationLocation?->name ?? 'PORT OF DISCHARGE'),
                'place_of_receipt' => $overrides['place_of_receipt'] ?? ($sh->originLocation?->name ?? 'HO CHI MINH CITY'),
                'place_of_delivery' => $overrides['place_of_delivery'] ?? ($sh->destinationLocation?->name ?? 'DESTINATION PORT TERMINAL'),
                'freight_term' => $freightTerm,
                'freight_payable_at' => $overrides['freight_payable_at'] ?? ($freightTerm === 'PREPAID' ? 'HO CHI MINH CITY, VIETNAM' : 'DESTINATION PORT'),
                'number_of_original_bl' => $overrides['number_of_original_bl'] ?? 3,
                'issue_place' => $overrides['issue_place'] ?? 'HO CHI MINH CITY, VIETNAM',
                'issue_date' => $overrides['issue_date'] ?? now()->toDateString(),
                'shipped_on_board_date' => $overrides['shipped_on_board_date'] ?? ($sh->actual_departure?->toDateString() ?? $sh->etd?->toDateString() ?? now()->toDateString()),
                'remarks' => $overrides['remarks'] ?? "CARRIER: {$carrierName}\nCLEAN ON BOARD. SHIPPED ON BOARD OCEAN VESSEL.\nFCL/FCL CONSOLIDATION. SHIPPER'S LOAD, STOW, COUNT AND SEAL.",
                'clauses' => $overrides['clauses'] ?? 'CARRIER BILL OF LADING TERMS AND CONDITIONS AS PER MASTER CONTRACT / BILL OF LADING.',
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
                        'marks_and_numbers' => $item->marks_and_numbers ?? 'CONSOLIDATED CARGO AS PER ATTACHED MANIFEST',
                        'gross_weight_kg' => $item->gross_weight_kg ?? 0,
                        'measurement_cbm' => $item->volume_cbm ?? 0,
                    ]);
                }
            } else {
                ShipmentDocumentItem::create([
                    'shipment_document_id' => $document->id,
                    'container_number' => 'MSKU7788990',
                    'seal_number' => 'ML554433',
                    'package_type' => 'CONTAINER',
                    'package_count' => 1,
                    'description_of_goods' => 'CONSOLIDATED COMMERCIAL SHIPMENT - SAID TO CONTAIN GENERAL MERCHANDISE',
                    'marks_and_numbers' => 'N/M',
                    'gross_weight_kg' => 12500,
                    'measurement_cbm' => 45.0,
                ]);
            }

            // Sync master_bl_no on shipment
            $sh->update(['master_bl_no' => $document->document_number]);

            return $document->load('items');
        });
    }

    /**
     * Confirm Master B/L with Carrier B/L number and Shipped On Board date.
     */
    public function confirmCarrierMbl(int|ShipmentDocument $document, string $carrierBlNo, ?string $onBoardDate = null): ShipmentDocument
    {
        $doc = $document instanceof ShipmentDocument ? $document : ShipmentDocument::findOrFail($document);
        $doc->load(['items', 'shipment']);

        return DB::transaction(function () use ($doc, $carrierBlNo, $onBoardDate) {
            $nextRev = (int) $doc->revisions()->max('revision_number') + 1;
            $cleanCarrierBlNo = trim($carrierBlNo);

            $updateData = [
                'document_number' => $cleanCarrierBlNo,
                'status' => 'ISSUED',
                'issue_date' => $doc->issue_date ?? now()->toDateString(),
            ];

            if ($onBoardDate) {
                $updateData['shipped_on_board_date'] = $onBoardDate;
            }

            $doc->update($updateData);

            // Record snapshot revision
            $snapshot = array_merge($doc->toArray(), [
                'items' => $doc->items->toArray(),
                'carrier_bl_no' => $cleanCarrierBlNo,
                'confirmed_at' => now()->toIso8601String(),
                'confirmed_by' => auth()->user()?->name ?? 'System Documentation Clerk',
            ]);

            ShipmentDocumentRevision::create([
                'shipment_document_id' => $doc->id,
                'revision_number' => $nextRev,
                'document_snapshot' => $snapshot,
                'status' => 'ISSUED',
                'change_summary' => "Confirmed carrier Master B/L #{$cleanCarrierBlNo}",
                'created_by' => auth()->id(),
            ]);

            // Sync shipment
            $doc->shipment->update([
                'master_bl_no' => $cleanCarrierBlNo,
            ]);

            // Milestone event
            $this->operationsService->recordMilestoneEvent(
                $doc->shipment,
                'MBL_CONFIRMED',
                "Carrier Master B/L #{$cleanCarrierBlNo} confirmed with on-board date " . ($doc->shipped_on_board_date?->toDateString() ?? now()->toDateString())
            );

            return $doc;
        });
    }

    /**
     * Surrender Master B/L at Origin / Record Carrier Telex Release.
     */
    public function surrenderMblAtOrigin(int|ShipmentDocument $document, ?string $telexReference = null): ShipmentDocument
    {
        $doc = $document instanceof ShipmentDocument ? $document : ShipmentDocument::findOrFail($document);

        return DB::transaction(function () use ($doc, $telexReference) {
            $telexNote = $telexReference ?? ('TLX-' . strtoupper(substr(md5(uniqid((string) mt_rand(), true)), 0, 8)));

            $doc->update([
                'status' => 'SURRENDERED',
                'release_type' => 'TELEX_RELEASE',
                'remarks' => trim(($doc->remarks ?? '') . "\n[CARRIER MBL SURRENDERED / TELEX RELEASE: {$telexNote} AT " . now()->toDateTimeString() . "]"),
            ]);

            $this->operationsService->recordMilestoneEvent(
                $doc->shipment,
                'MBL_SURRENDERED',
                "Carrier Master B/L #{$doc->document_number} surrendered at origin (Ref: {$telexNote})."
            );

            return $doc;
        });
    }
}
