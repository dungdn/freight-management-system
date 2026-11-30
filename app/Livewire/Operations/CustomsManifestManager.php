<?php

namespace App\Livewire\Operations;

use App\Models\CustomsManifest;
use App\Models\Shipment;
use App\Services\Edi\CustomsManifestService;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CustomsManifestManager extends Component
{
    use WithPagination;

    public string $searchKeyword = '';
    public string $selectedStatus = 'ALL';
    public string $selectedType = 'ALL';

    public bool $showCreateModal = false;
    public bool $showDetailDrawer = false;
    public bool $showPrintModal = false;

    public ?int $selectedShipmentId = null;
    public ?int $selectedManifestId = null;

    // Create Modal Form Fields
    public string $newCustomsSubDept = '02CI';
    public string $newVesselName = '';
    public string $newVoyageNo = '';
    public string $newFlightNo = '';
    public string $newCallSign = '3WVR';
    public string $newImoNumber = '9811002';
    public string $newPol = 'VNSGN';
    public string $newPod = 'USLAX';

    // Feedback message
    public ?string $actionMessage = null;
    public ?string $errorMessage = null;

    public function updatedSearchKeyword(): void
    {
        $this->resetPage();
    }

    public function filterStatus(string $status): void
    {
        $this->selectedStatus = $status;
        $this->resetPage();
    }

    public function filterType(string $type): void
    {
        $this->selectedType = $type;
        $this->resetPage();
    }

    #[Computed]
    public function manifests()
    {
        $query = CustomsManifest::with(['shipment.customer', 'shipment.carrier'])
            ->orderBy('id', 'desc');

        if (!empty(trim($this->searchKeyword))) {
            $kw = '%' . trim($this->searchKeyword) . '%';
            $query->where(function ($q) use ($kw) {
                $q->where('manifest_ref_no', 'like', $kw)
                  ->orWhere('nsw_declaration_id', 'like', $kw)
                  ->orWhere('vessel_name', 'like', $kw)
                  ->orWhere('voyage_no', 'like', $kw)
                  ->orWhere('flight_no', 'like', $kw)
                  ->orWhereHas('shipment', function ($sq) use ($kw) {
                      $sq->where('shipment_number', 'like', $kw)
                        ->orWhere('master_bl_no', 'like', $kw)
                        ->orWhere('house_bl_no', 'like', $kw);
                  });
            });
        }

        if ($this->selectedStatus !== 'ALL') {
            $query->where('status', $this->selectedStatus);
        }

        if ($this->selectedType !== 'ALL') {
            $query->where('declaration_type', $this->selectedType);
        }

        return $query->paginate(10);
    }

    #[Computed]
    public function eligibleShipments()
    {
        return Shipment::where('status', '!=', 'CANCELLED')
            ->whereNotNull('master_bl_no')
            ->with(['customer', 'carrier'])
            ->latest('id')
            ->take(20)
            ->get();
    }

    #[Computed]
    public function selectedManifest(): ?CustomsManifest
    {
        if (!$this->selectedManifestId) {
            return null;
        }

        return CustomsManifest::with(['shipment.customer', 'shipment.carrier', 'shipment.cargoItems'])->find($this->selectedManifestId);
    }

    public function openCreateModal(?int $shipmentId = null): void
    {
        $this->resetErrorBag();
        $this->errorMessage = null;

        $this->selectedShipmentId = $shipmentId;
        if ($shipmentId) {
            $shipment = Shipment::find($shipmentId);
            if ($shipment) {
                $this->newVesselName = $shipment->vessel_name ?? '';
                $this->newVoyageNo = $shipment->voyage_no ?? '';
                $this->newFlightNo = $shipment->flight_no ?? '';
                $this->newPol = $shipment->originLocation ? ($shipment->originLocation->unlocode ?: $shipment->originLocation->name) : 'VNSGN';
                $this->newPod = $shipment->destinationLocation ? ($shipment->destinationLocation->unlocode ?: $shipment->destinationLocation->name) : 'USLAX';
                $this->newCustomsSubDept = $shipment->transport_mode === 'AIR' ? '01B1' : '02CI';
            }
        }

        $this->showCreateModal = true;
    }

    public function closeCreateModal(): void
    {
        $this->showCreateModal = false;
        $this->selectedShipmentId = null;
    }

    public function createManifest(CustomsManifestService $manifestService): void
    {
        $this->validate([
            'selectedShipmentId' => 'required|exists:shipments,id',
            'newCustomsSubDept' => 'required|string',
        ]);

        $shipment = Shipment::findOrFail($this->selectedShipmentId);

        try {
            $manifest = $manifestService->createDraftManifest($shipment, [
                'customs_sub_department_code' => $this->newCustomsSubDept,
                'vessel_name' => $this->newVesselName,
                'voyage_no' => $this->newVoyageNo,
                'flight_no' => $this->newFlightNo,
                'call_sign' => $this->newCallSign,
                'imo_number' => $this->newImoNumber,
                'port_of_loading' => $this->newPol,
                'port_of_discharge' => $this->newPod,
            ]);

            $this->actionMessage = "Đã khởi tạo bản khai E-Manifest {$manifest->manifest_ref_no} thành công!";
            $this->closeCreateModal();
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function validateDeclaration(int $manifestId, CustomsManifestService $manifestService): void
    {
        $manifest = CustomsManifest::findOrFail($manifestId);
        $result = $manifestService->validateManifest($manifest);

        if ($result['is_valid']) {
            $this->actionMessage = "Hồ sơ {$manifest->manifest_ref_no} đã được kiểm tra hợp lệ, sẵn sàng truyền lên NSW!";
        } else {
            $this->errorMessage = "Hồ sơ chưa đạt tiêu chuẩn: " . implode('; ', $result['errors']);
        }
    }

    public function submitToNsw(int $manifestId, CustomsManifestService $manifestService): void
    {
        $manifest = CustomsManifest::findOrFail($manifestId);

        try {
            $manifestService->submitToNationalSingleWindow($manifest);
            $this->actionMessage = "Đã nộp thành công hồ sơ {$manifest->manifest_ref_no} lên Cổng một cửa quốc gia (Mã NSW: {$manifest->nsw_declaration_id})!";
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function approveCustoms(int $manifestId, CustomsManifestService $manifestService): void
    {
        $manifest = CustomsManifest::findOrFail($manifestId);
        $manifestService->recordCustomsAcceptance($manifest, 'ACCEPTED');

        $this->actionMessage = "Hải quan đã phê duyệt thông quan bản khai {$manifest->manifest_ref_no}!";
    }

    public function openDetail(int $manifestId): void
    {
        $this->selectedManifestId = $manifestId;
        $this->showDetailDrawer = true;
    }

    public function closeDetail(): void
    {
        $this->showDetailDrawer = false;
    }

    public function openPrint(int $manifestId): void
    {
        $this->selectedManifestId = $manifestId;
        $this->showPrintModal = true;
    }

    public function closePrint(): void
    {
        $this->showPrintModal = false;
    }

    public function downloadXml(int $manifestId, CustomsManifestService $manifestService): StreamedResponse
    {
        $manifest = CustomsManifest::findOrFail($manifestId);
        $xml = $manifest->submission_xml ?: $manifestService->generateVnaccsXml($manifest);

        $headers = [
            'Content-Type' => 'application/xml; charset=utf-8',
        ];

        return response()->streamDownload(function () use ($xml) {
            echo $xml;
        }, "VNACCS_MANIFEST_{$manifest->manifest_ref_no}.xml", $headers);
    }

    public function downloadEdi(int $manifestId, CustomsManifestService $manifestService): StreamedResponse
    {
        $manifest = CustomsManifest::findOrFail($manifestId);
        $edi = $manifestService->generateEdifactCuscar($manifest);

        $headers = [
            'Content-Type' => 'text/plain; charset=utf-8',
        ];

        return response()->streamDownload(function () use ($edi) {
            echo $edi;
        }, "EDIFACT_CUSCAR_{$manifest->manifest_ref_no}.edi", $headers);
    }

    public function render()
    {
        return view('livewire.operations.customs-manifest-manager');
    }
}
