<?php

namespace App\Livewire\Docs;

use App\Models\Company;
use App\Models\DocumentType;
use App\Models\Shipment;
use App\Models\ShipmentDocument;
use App\Services\Documentation\DocumentIssuanceService;
use App\Support\Tenancy\TenantContext;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class MblManager extends Component
{
    use WithPagination;

    // Filters
    public string $search = '';
    public string $selectedStatus = 'ALL';
    public string $selectedRelease = 'ALL';
    public int $perPage = 10;

    // Modals & Drawers
    public bool $showGenerateModal = false;
    public bool $showConfirmModal = false;
    public bool $showDetailDrawer = false;
    public bool $showPrintModal = false;
    public ?int $detailDocumentId = null;
    public string $printViewMode = 'mbl'; // 'mbl' or 'manifest'

    // Feedback
    public ?string $feedbackMessage = null;
    public string $feedbackType = 'success';

    // Generate Modal fields
    public $selected_shipment_id = null;
    public string $carrier_bl_no = '';
    public string $shipper_name = '';
    public string $shipper_address = '';
    public string $consignee_name = '';
    public string $consignee_address = '';
    public string $notify_party_name = 'SAME AS CONSIGNEE';
    public string $notify_party_address = '';
    public string $vessel_name = '';
    public string $voyage_no = '';
    public string $port_of_loading = '';
    public string $port_of_discharge = '';
    public string $freight_term = 'PREPAID';
    public string $freight_payable_at = 'HO CHI MINH CITY, VIETNAM';
    public int $number_of_original_bl = 3;
    public string $issue_place = 'HO CHI MINH CITY, VIETNAM';
    public string $issue_date = '';
    public string $shipped_on_board_date = '';
    public string $remarks = '';

    // Confirm Carrier Modal fields
    public ?int $confirm_mbl_id = null;
    public string $confirm_carrier_bl_no = '';
    public string $confirm_on_board_date = '';

    public function mount(): void
    {
        if (!TenantContext::getCompanyId()) {
            $defaultCompanyId = Company::where('is_active', true)->value('id');
            if ($defaultCompanyId) {
                TenantContext::setCompanyId($defaultCompanyId);
            }
        }

        $this->issue_date = now()->format('Y-m-d');
        $this->shipped_on_board_date = now()->format('Y-m-d');
        $this->confirm_on_board_date = now()->format('Y-m-d');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedStatus(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedRelease(): void
    {
        $this->resetPage();
    }

    public function openGenerate(): void
    {
        $this->resetValidation();
        $this->selected_shipment_id = null;
        $this->carrier_bl_no = '';
        $this->shipper_name = 'CARGO FMS LOGISTICS VIETNAM CO., LTD.';
        $this->shipper_address = "SUITE 802, DIAMOND PLAZA, 34 LE DUAN BLVD\nDISTRICT 1, HO CHI MINH CITY, VIETNAM\nTEL: +84 28 3822 5588";
        $this->consignee_name = 'GLOBAL FREIGHT ALLIANCE OVERSEAS AGENT / TO ORDER';
        $this->consignee_address = "LOGISTICS TERMINAL & DISTRIBUTION HUB\nPORT OF DISCHARGE CUSTOMS ZONE";
        $this->notify_party_name = 'SAME AS CONSIGNEE';
        $this->notify_party_address = '';
        $this->vessel_name = '';
        $this->voyage_no = '';
        $this->port_of_loading = '';
        $this->port_of_discharge = '';
        $this->freight_term = 'PREPAID';
        $this->freight_payable_at = 'HO CHI MINH CITY, VIETNAM';
        $this->number_of_original_bl = 3;
        $this->issue_place = 'HO CHI MINH CITY, VIETNAM';
        $this->issue_date = now()->format('Y-m-d');
        $this->shipped_on_board_date = now()->format('Y-m-d');
        $this->remarks = "CLEAN ON BOARD. SHIPPED ON BOARD OCEAN VESSEL.\nFCL/FCL CONSOLIDATION. SHIPPER'S LOAD, STOW, COUNT AND SEAL.";

        $this->showGenerateModal = true;
    }

    public function updatedSelectedShipmentId($value): void
    {
        if (!$value) {
            return;
        }

        $shipment = Shipment::with(['customer', 'carrier', 'originLocation', 'destinationLocation', 'parties.partner'])->find($value);
        if ($shipment) {
            $this->carrier_bl_no = $shipment->master_bl_no ?? '';
            $this->vessel_name = $shipment->vessel_name ?? '';
            $this->voyage_no = $shipment->voyage_no ?? '';
            $this->port_of_loading = $shipment->originLocation?->name ?? 'CAT LAI PORT, HO CHI MINH CITY';
            $this->port_of_discharge = $shipment->destinationLocation?->name ?? 'PORT OF DISCHARGE';
            $this->freight_term = ($shipment->direction === 'INBOUND') ? 'COLLECT' : 'PREPAID';
            $this->freight_payable_at = ($this->freight_term === 'PREPAID') ? 'HO CHI MINH CITY, VIETNAM' : 'DESTINATION PORT';

            $carrierName = $shipment->carrier?->display_name ?? $shipment->carrier?->legal_name ?? 'OCEAN CARRIER';
            $this->remarks = "CARRIER: {$carrierName}\nCLEAN ON BOARD. SHIPPED ON BOARD OCEAN VESSEL.\nFCL/FCL CONSOLIDATION. SHIPPER'S LOAD, STOW, COUNT AND SEAL.";

            $agentParty = $shipment->parties->firstWhere('party_role', 'DESTINATION_AGENT')
                ?? $shipment->parties->firstWhere('party_role', 'OVERSEAS_AGENT');

            if ($agentParty) {
                $this->consignee_name = $agentParty->name_snapshot ?? $this->consignee_name;
                $this->consignee_address = $agentParty->address_snapshot ?? $this->consignee_address;
            }
        }
    }

    public function closeGenerate(): void
    {
        $this->showGenerateModal = false;
    }

    public function generateMbl(): void
    {
        $this->validate([
            'selected_shipment_id' => 'required',
            'shipper_name' => 'required|string|max:190',
            'consignee_name' => 'required|string|max:190',
            'freight_term' => 'required',
        ]);

        $service = app(DocumentIssuanceService::class);
        $shipment = Shipment::findOrFail($this->selected_shipment_id);

        $doc = $service->createMblDraft($shipment, [
            'carrier_bl_no' => $this->carrier_bl_no,
            'shipper_name' => $this->shipper_name,
            'shipper_address' => $this->shipper_address,
            'consignee_name' => $this->consignee_name,
            'consignee_address' => $this->consignee_address,
            'notify_party_name' => $this->notify_party_name,
            'notify_party_address' => $this->notify_party_address,
            'vessel_name' => $this->vessel_name,
            'voyage_no' => $this->voyage_no,
            'port_of_loading' => $this->port_of_loading,
            'port_of_discharge' => $this->port_of_discharge,
            'freight_term' => $this->freight_term,
            'freight_payable_at' => $this->freight_payable_at,
            'number_of_original_bl' => $this->number_of_original_bl,
            'issue_place' => $this->issue_place,
            'issue_date' => $this->issue_date,
            'shipped_on_board_date' => $this->shipped_on_board_date,
            'remarks' => $this->remarks,
        ]);

        $this->showGenerateModal = false;
        $this->feedbackType = 'success';
        $this->feedbackMessage = "Master B/L #{$doc->document_number} draft generated successfully!";

        $this->openDetail($doc->id);
    }

    public function openConfirmModal(int $id): void
    {
        $doc = ShipmentDocument::findOrFail($id);
        $this->confirm_mbl_id = $doc->id;
        $this->confirm_carrier_bl_no = $doc->document_number;
        $this->confirm_on_board_date = $doc->shipped_on_board_date?->format('Y-m-d') ?? now()->format('Y-m-d');
        $this->showConfirmModal = true;
    }

    public function closeConfirmModal(): void
    {
        $this->showConfirmModal = false;
        $this->confirm_mbl_id = null;
    }

    public function confirmCarrierBl(): void
    {
        $this->validate([
            'confirm_mbl_id' => 'required',
            'confirm_carrier_bl_no' => 'required|string|min:4|max:50',
            'confirm_on_board_date' => 'required|date',
        ]);

        try {
            $service = app(DocumentIssuanceService::class);
            $doc = $service->confirmCarrierMbl(
                $this->confirm_mbl_id,
                $this->confirm_carrier_bl_no,
                $this->confirm_on_board_date
            );

            $this->showConfirmModal = false;
            $this->feedbackType = 'success';
            $this->feedbackMessage = "Carrier Master B/L #{$doc->document_number} officially confirmed and recorded!";
        } catch (\Throwable $e) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = $e->getMessage();
        }
    }

    public function surrenderMbl(int $id): void
    {
        try {
            $service = app(DocumentIssuanceService::class);
            $doc = $service->surrenderMblAtOrigin($id);

            $this->feedbackType = 'success';
            $this->feedbackMessage = "Carrier Master B/L #{$doc->document_number} surrendered at origin (Telex Released)!";
        } catch (\Throwable $e) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = $e->getMessage();
        }
    }

    public function openDetail(int $id): void
    {
        $this->detailDocumentId = $id;
        $this->showDetailDrawer = true;
    }

    public function closeDetail(): void
    {
        $this->showDetailDrawer = false;
        $this->detailDocumentId = null;
    }

    public function openPrint(int $id, string $mode = 'mbl'): void
    {
        $this->detailDocumentId = $id;
        $this->printViewMode = $mode;
        $this->showPrintModal = true;
    }

    public function closePrint(): void
    {
        $this->showPrintModal = false;
    }

    #[Computed]
    public function documents()
    {
        $mblTypeIds = DocumentType::whereIn('code', ['MBL', 'MAWB'])->pluck('id');

        $query = ShipmentDocument::query()
            ->whereIn('document_type_id', $mblTypeIds)
            ->with(['shipment.carrier', 'shipment.customer', 'items', 'revisions'])
            ->latest('id');

        if (!empty($this->search)) {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('document_number', 'like', $term)
                    ->orWhere('shipper_name', 'like', $term)
                    ->orWhere('consignee_name', 'like', $term)
                    ->orWhere('vessel_name', 'like', $term)
                    ->orWhereHas('shipment', function ($sub) use ($term) {
                        $sub->where('shipment_number', 'like', $term)
                            ->orWhere('master_bl_no', 'like', $term)
                            ->orWhereHas('carrier', function ($c) use ($term) {
                                $c->where('legal_name', 'like', $term)
                                    ->orWhere('display_name', 'like', $term);
                            });
                    });
            });
        }

        if ($this->selectedStatus !== 'ALL') {
            $query->where('status', $this->selectedStatus);
        }

        if ($this->selectedRelease !== 'ALL') {
            $query->where('release_type', $this->selectedRelease);
        }

        return $query->paginate($this->perPage);
    }

    #[Computed]
    public function kpis(): array
    {
        $mblTypeIds = DocumentType::whereIn('code', ['MBL', 'MAWB'])->pluck('id');
        $base = ShipmentDocument::whereIn('document_type_id', $mblTypeIds);

        return [
            'total_mbl' => (clone $base)->count(),
            'pending_confirm' => (clone $base)->whereIn('status', ['DRAFT', 'UNDER_REVIEW', 'APPROVED'])->count(),
            'confirmed_mbl' => (clone $base)->where('status', 'ISSUED')->count(),
            'surrendered_mbl' => (clone $base)->whereIn('status', ['SURRENDERED', 'RELEASED'])->count(),
        ];
    }

    #[Computed]
    public function detailDocument(): ?ShipmentDocument
    {
        if (!$this->detailDocumentId) {
            return null;
        }

        return ShipmentDocument::with([
            'shipment.customer',
            'shipment.carrier',
            'shipment.originLocation',
            'shipment.destinationLocation',
            'documentType',
            'items',
            'revisions.creator',
            'creator',
        ])->find($this->detailDocumentId);
    }

    #[Computed]
    public function consolidatedHbls()
    {
        if (!$this->detailDocumentId) {
            return collect();
        }

        $doc = $this->detailDocument;
        if (!$doc) {
            return collect();
        }

        $hblTypeId = DocumentType::where('code', 'HBL')->value('id');

        return ShipmentDocument::query()
            ->where('document_type_id', $hblTypeId)
            ->where(function ($q) use ($doc) {
                $q->where('shipment_id', $doc->shipment_id)
                    ->orWhereHas('shipment', function ($sub) use ($doc) {
                        $sub->where('master_bl_no', $doc->document_number);
                    });
            })
            ->with(['shipment.customer', 'items'])
            ->get();
    }

    #[Computed]
    public function availableShipments()
    {
        return Shipment::with(['customer', 'carrier'])
            ->where('status', '!=', 'CANCELLED')
            ->latest('id')
            ->limit(30)
            ->get();
    }

    public function render()
    {
        return view('livewire.docs.mbl-manager');
    }
}
