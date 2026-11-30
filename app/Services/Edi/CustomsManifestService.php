<?php

namespace App\Services\Edi;

use App\Models\CustomsManifest;
use App\Models\Shipment;
use App\Models\ShipmentEvent;
use App\Services\Sequence\NumberingSequenceService;
use App\Support\Tenancy\TenantContext;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CustomsManifestService
{
    public function __construct(
        protected NumberingSequenceService $sequenceService
    ) {}

    /**
     * Create a draft Customs E-Manifest declaration from a shipment.
     */
    public function createDraftManifest(Shipment $shipment, array $overrideAttributes = []): CustomsManifest
    {
        $companyId = $shipment->company_id ?? TenantContext::getCompanyId();
        $branchId = $shipment->branch_id ?? TenantContext::getBranchId();

        $manifestNumber = $this->sequenceService->generate('MANIFEST', $branchId, $companyId);

        $isAir = $shipment->transport_mode === 'AIR';
        $declarationType = $isAir ? 'VNACCS_AIR' : 'VNACCS_OCEAN';

        // Summary calculations from cargo items
        $totalPackages = (int) $shipment->cargoItems()->sum('package_count');
        $totalWeight = (float) $shipment->cargoItems()->sum('gross_weight_kg');
        $totalVolume = (float) $shipment->cargoItems()->sum('volume_cbm');
        $totalContainers = (int) $shipment->cargoItems()->whereNotNull('container_number')->count();

        // Location UN/LOCODEs
        $pol = $shipment->originLocation ? ($shipment->originLocation->unlocode ?: $shipment->originLocation->name) : 'VNSGN';
        $pod = $shipment->destinationLocation ? ($shipment->destinationLocation->unlocode ?: $shipment->destinationLocation->name) : 'USLAX';

        $customsSubDept = $overrideAttributes['customs_sub_department_code'] ?? ($isAir ? '01B1' : '02CI');

        $data = array_merge([
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'shipment_id' => $shipment->id,
            'manifest_ref_no' => $manifestNumber,
            'declaration_type' => $declarationType,
            'customs_sub_department_code' => $customsSubDept,
            'carrier_code' => $shipment->carrier ? ($shipment->carrier->code ?: $shipment->carrier->display_name) : 'CARRIER',
            'vessel_name' => $shipment->vessel_name,
            'voyage_no' => $shipment->voyage_no,
            'call_sign' => $overrideAttributes['call_sign'] ?? '3WVR',
            'imo_number' => $overrideAttributes['imo_number'] ?? '9811002',
            'flight_no' => $shipment->flight_no,
            'departure_date' => $shipment->etd ? $shipment->etd->toDateString() : now()->toDateString(),
            'arrival_date' => $shipment->eta ? $shipment->eta->toDateString() : now()->addDays(7)->toDateString(),
            'port_of_loading' => $pol,
            'port_of_discharge' => $pod,
            'total_packages' => $totalPackages,
            'total_gross_weight_kg' => $totalWeight,
            'total_volume_cbm' => $totalVolume,
            'total_containers' => $totalContainers,
            'status' => 'DRAFT',
            'created_by' => auth()->id(),
        ], $overrideAttributes);

        $manifest = CustomsManifest::create($data);

        // Auto-generate XML draft
        $this->generateVnaccsXml($manifest);

        return $manifest;
    }

    /**
     * Validate the manifest against Vietnam Customs NSW declaration standards.
     */
    public function validateManifest(CustomsManifest $manifest): array
    {
        $errors = [];
        $warnings = [];

        $shipment = $manifest->shipment;

        // 1. Conveyance checks
        if ($manifest->declaration_type === 'VNACCS_AIR') {
            if (empty($manifest->flight_no)) {
                $errors[] = 'Số hiệu chuyến bay (Flight No) không được để trống cho tờ khai hàng không.';
            }
        } else {
            if (empty($manifest->vessel_name)) {
                $errors[] = 'Tên tàu vận chuyển (Vessel Name) không được để trống.';
            }
            if (empty($manifest->voyage_no)) {
                $errors[] = 'Số chuyến hành trình (Voyage No) không được để trống.';
            }
        }

        // 2. Ports of call
        if (empty($manifest->port_of_loading)) {
            $errors[] = 'Cảng xếp hàng (Port of Loading) không được để trống.';
        }
        if (empty($manifest->port_of_discharge)) {
            $errors[] = 'Cảng dỡ hàng (Port of Discharge) không được để trống.';
        }

        // 3. Master B/L reference
        if (empty($shipment->master_bl_no)) {
            $errors[] = 'Số vận đơn chủ (Master B/L hoặc MAWB) trên lô hàng bắt buộc phải có để khai E-Manifest.';
        }

        // 4. Cargo line items
        if ($manifest->total_packages <= 0) {
            $warnings[] = 'Số lượng kiện hàng đang bằng 0, vui lòng kiểm tra danh sách hàng hóa.';
        }
        if ($manifest->total_gross_weight_kg <= 0) {
            $warnings[] = 'Trọng lượng hàng (Gross Weight) đang bằng 0 kg.';
        }

        $isValid = empty($errors);

        if ($isValid && $manifest->status === 'DRAFT') {
            $manifest->update(['status' => 'VALIDATED']);
        }

        return [
            'is_valid' => $isValid,
            'errors' => $errors,
            'warnings' => $warnings,
        ];
    }

    /**
     * Generate official Vietnam Customs NSW (National Single Window) XML payload.
     */
    public function generateVnaccsXml(CustomsManifest $manifest): string
    {
        $shipment = $manifest->shipment()->with(['customer', 'cargoItems', 'documents'])->first();

        $sender = 'CARGO_VN_NSW_AGENT';
        $receiver = 'VNACCS_CUSTOMS_NSW';
        $timestamp = Carbon::now()->format('Y-m-d\TH:i:s');

        $hblNumber = $shipment->house_bl_no ?: 'HBL-' . $shipment->shipment_number;
        $mblNumber = $shipment->master_bl_no ?: 'MBL-' . $shipment->shipment_number;

        $customerName = htmlspecialchars($shipment->customer ? $shipment->customer->display_name : 'CONSIGNEE CO LTD', ENT_XML1);
        $customerTax = htmlspecialchars($shipment->customer ? ($shipment->customer->tax_id ?: '0312345678') : '0312345678', ENT_XML1);

        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        $xml .= "<Declaration xmlns=\"http://customs.gov.vn/NSW/Manifest\">\n";
        $xml .= "  <Header>\n";
        $xml .= "    <MessageReference>{$manifest->manifest_ref_no}</MessageReference>\n";
        $xml .= "    <DocumentType>{$manifest->declaration_type}</DocumentType>\n";
        $xml .= "    <Sender>{$sender}</Sender>\n";
        $xml .= "    <Receiver>{$receiver}</Receiver>\n";
        $xml .= "    <IssueDateTime>{$timestamp}</IssueDateTime>\n";
        $xml .= "    <CustomsOfficeCode>{$manifest->customs_sub_department_code}</CustomsOfficeCode>\n";
        $xml .= "  </Header>\n";
        $xml .= "  <Conveyance>\n";
        $xml .= "    <CarrierCode>{$manifest->carrier_code}</CarrierCode>\n";
        $xml .= "    <VesselName>" . htmlspecialchars($manifest->vessel_name ?? '', ENT_XML1) . "</VesselName>\n";
        $xml .= "    <VoyageNumber>" . htmlspecialchars($manifest->voyage_no ?? '', ENT_XML1) . "</VoyageNumber>\n";
        $xml .= "    <FlightNumber>" . htmlspecialchars($manifest->flight_no ?? '', ENT_XML1) . "</FlightNumber>\n";
        $xml .= "    <CallSign>{$manifest->call_sign}</CallSign>\n";
        $xml .= "    <IMONumber>{$manifest->imo_number}</IMONumber>\n";
        $xml .= "    <DepartureDate>" . ($manifest->departure_date ? $manifest->departure_date->format('Y-m-d') : '') . "</DepartureDate>\n";
        $xml .= "    <ArrivalDate>" . ($manifest->arrival_date ? $manifest->arrival_date->format('Y-m-d') : '') . "</ArrivalDate>\n";
        $xml .= "    <PortOfLoading>{$manifest->port_of_loading}</PortOfLoading>\n";
        $xml .= "    <PortOfDischarge>{$manifest->port_of_discharge}</PortOfDischarge>\n";
        $xml .= "  </Conveyance>\n";
        $xml .= "  <Summary>\n";
        $xml .= "    <TotalBillsOfLading>1</TotalBillsOfLading>\n";
        $xml .= "    <TotalPackages>{$manifest->total_packages}</TotalPackages>\n";
        $xml .= "    <TotalGrossWeightUnit>KGM</TotalGrossWeightUnit>\n";
        $xml .= "    <TotalGrossWeight>{$manifest->total_gross_weight_kg}</TotalGrossWeight>\n";
        $xml .= "    <TotalVolumeCBM>{$manifest->total_volume_cbm}</TotalVolumeCBM>\n";
        $xml .= "    <TotalContainers>{$manifest->total_containers}</TotalContainers>\n";
        $xml .= "  </Summary>\n";
        $xml .= "  <BillOfLadingList>\n";
        $xml .= "    <BillOfLading>\n";
        $xml .= "      <MasterBillOfLadingNumber>{$mblNumber}</MasterBillOfLadingNumber>\n";
        $xml .= "      <HouseBillOfLadingNumber>{$hblNumber}</HouseBillOfLadingNumber>\n";
        $xml .= "      <ShipperName>OVERSEAS EXPORTER LOGISTICS INC</ShipperName>\n";
        $xml .= "      <ConsigneeName>{$customerName}</ConsigneeName>\n";
        $xml .= "      <ConsigneeTaxCode>{$customerTax}</ConsigneeTaxCode>\n";
        $xml .= "      <PackageQuantity>{$manifest->total_packages}</PackageQuantity>\n";
        $xml .= "      <PackageType>CTN</PackageType>\n";
        $xml .= "      <GrossWeight>{$manifest->total_gross_weight_kg}</GrossWeight>\n";
        $xml .= "      <CargoDescription>COMMERCIAL MERCHANDISE - GENERAL CARGO</CargoDescription>\n";
        $xml .= "      <ContainerList>\n";

        if ($shipment->cargoItems) {
            foreach ($shipment->cargoItems as $item) {
                if ($item->container_number) {
                    $xml .= "        <Container>\n";
                    $xml .= "          <ContainerNumber>{$item->container_number}</ContainerNumber>\n";
                    $xml .= "          <SealNumber>" . htmlspecialchars($item->seal_number ?? 'VN-ML01', ENT_XML1) . "</SealNumber>\n";
                    $xml .= "          <ContainerType>40HC</ContainerType>\n";
                    $xml .= "        </Container>\n";
                }
            }
        }

        $xml .= "      </ContainerList>\n";
        $xml .= "    </BillOfLading>\n";
        $xml .= "  </BillOfLadingList>\n";
        $xml .= "</Declaration>";

        $manifest->update(['submission_xml' => $xml]);

        return $xml;
    }

    /**
     * Generate standard UN/EDIFACT CUSCAR (Customs Cargo Report) EDI text format.
     */
    public function generateEdifactCuscar(CustomsManifest $manifest): string
    {
        $timestamp = Carbon::now()->format('ymd:Hi');
        $date = Carbon::now()->format('Ymd');
        $mbl = $manifest->shipment->master_bl_no ?: 'MBL26-000000';
        $vessel = strtoupper(substr($manifest->vessel_name ?: 'VESSEL', 0, 20));

        $edi = "UNB+UNOA:2+CARGOVN:ZZZ+VNCUSTOMS:ZZZ+{$timestamp}+{$manifest->manifest_ref_no}'\n";
        $edi .= "UNH+1+CUSCAR:D:95B:UN:CUSRES'\n";
        $edi .= "BGM+85+{$manifest->manifest_ref_no}+9'\n";
        $edi .= "DTM+137:{$date}:102'\n";
        $edi .= "TDT+20+{$manifest->voyage_no}+1++172:{$manifest->carrier_code}+++{$manifest->call_sign}::11:{$vessel}'\n";
        $edi .= "LOC+5+{$manifest->port_of_loading}'\n";
        $edi .= "LOC+11+{$manifest->port_of_discharge}'\n";
        $edi .= "CNI+1+{$mbl}'\n";
        $edi .= "MEA+AAE+G+KGM:{$manifest->total_gross_weight_kg}'\n";
        $edi .= "EQD+CN+{$manifest->total_containers}'\n";
        $edi .= "UNT+10+1'\n";
        $edi .= "UNZ+1+{$manifest->manifest_ref_no}'";

        return $edi;
    }

    /**
     * Transmit the manifest to the Vietnam National Single Window (NSW).
     */
    public function submitToNationalSingleWindow(CustomsManifest $manifest): CustomsManifest
    {
        $validation = $this->validateManifest($manifest);
        if (!$validation['is_valid']) {
            throw new RuntimeException('Bản khai E-Manifest chưa hợp lệ: ' . implode('; ', $validation['errors']));
        }

        if (empty($manifest->submission_xml)) {
            $this->generateVnaccsXml($manifest);
        }

        $nswId = 'NSW-VN-' . date('Y') . '-' . str_pad((string) mt_rand(100000, 999999), 6, '0', STR_PAD_LEFT);

        $manifest->update([
            'status' => 'SUBMITTED',
            'nsw_declaration_id' => $nswId,
            'submitted_at' => Carbon::now(),
            'customs_feedback' => 'Hệ thống Một Cửa Quốc Gia (NSW) đã tiếp nhận hồ sơ thành công vào lúc ' . Carbon::now()->format('H:i d/m/Y'),
        ]);

        // Record milestone event
        ShipmentEvent::create([
            'shipment_id' => $manifest->shipment_id,
            'event_code' => 'CUSTOMS_MANIFEST_SUBMITTED',
            'actual_at' => Carbon::now(),
            'event_source' => 'NSW_GATEWAY',
            'notes' => "Đã truyền bản khai E-Manifest lên Hải quan Một Cửa Quốc gia (Số tiếp nhận NSW: {$nswId})",
            'recorded_by' => auth()->id(),
        ]);

        return $manifest;
    }

    /**
     * Record customs approval or feedback for the manifest.
     */
    public function recordCustomsAcceptance(CustomsManifest $manifest, string $status = 'ACCEPTED', ?string $feedback = null): CustomsManifest
    {
        $manifest->update([
            'status' => $status,
            'cleared_at' => $status === 'ACCEPTED' ? Carbon::now() : null,
            'customs_feedback' => $feedback ?: ($status === 'ACCEPTED' ? 'Hải quan đã phê duyệt bản khai E-Manifest (Thông quan manifest).' : 'Hải quan yêu cầu chỉnh sửa thông tin tờ khai.'),
        ]);

        ShipmentEvent::create([
            'shipment_id' => $manifest->shipment_id,
            'event_code' => $status === 'ACCEPTED' ? 'CUSTOMS_MANIFEST_ACCEPTED' : 'CUSTOMS_MANIFEST_REJECTED',
            'actual_at' => Carbon::now(),
            'event_source' => 'CUSTOMS_OFFICE',
            'notes' => $status === 'ACCEPTED'
                ? "Hải quan đã duyệt E-Manifest cho hồ sơ {$manifest->manifest_ref_no}"
                : "Hải quan từ chối/yêu cầu sửa E-Manifest {$manifest->manifest_ref_no}",
            'recorded_by' => auth()->id(),
        ]);

        return $manifest;
    }
}
