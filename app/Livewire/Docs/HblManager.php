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

class HblManager extends Component
{
    use WithPagination;

    // Filters
    public string $search = '';
    public string $selectedStatus = 'ALL';
    public string $selectedRelease = 'ALL';
    public int $perPage = 10;

    // Modals & Drawers
    public bool $showGenerateModal = false;
    public bool $showDetailDrawer = false;
    public bool $showPrintModal = false;
    public ?int $detailDocumentId = null;

    // Feedback
    public ?string $feedbackMessage = null;
    public string $feedbackType = 'success';

    // Generate Modal fields
    public $selected_shipment_id = null;
    public string $shipper_name = '';
    public string $shipper_address = '';
    public string $consignee_name = '';
    public string $consignee_address = '';
    public string $notify_party_name = 'SAME AS CONSIGNEE';
    public string $notify_party_address = '';
    public string $freight_term = 'PREPAID';
    public int $number_of_original_bl = 3;
    public string $issue_place = 'HO CHI MINH CITY, VIETNAM';
    public string $issue_date = '';

    public function mount(): void
    {
        if (!TenantContext::getCompanyId()) {
            $defaultCompanyId = Company::where('is_active', true)->value('id');
            if ($defaultCompanyId) {
                TenantContext::setCompanyId($defaultCompanyId);
            }
        }

        $this->issue_date = now()->format('Y-m-d');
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
        $this->shipper_name = '';
        $this->shipper_address = '';
        $this->consignee_name = '';
        $this->consignee_address = '';
        $this->notify_party_name = 'SAME AS CONSIGNEE';
        $this->notify_party_address = '';
        $this->freight_term = 'PREPAID';
        $this->number_of_original_bl = 3;
        $this->issue_place = 'HO CHI MINH CITY, VIETNAM';
        $this->issue_date = now()->format('Y-m-d');

        $this->showGenerateModal = true;
    }

    public function updatedSelectedShipmentId($value): void
    {
        if (!$value) {
            return;
        }

        $shipment = Shipment::with(['customer', 'parties.partner'])->find($value);
        if ($shipment) {
            $shipperParty = $shipment->parties->firstWhere('party_role', 'SHIPPER');
            $consigneeParty = $shipment->parties->firstWhere('party_role', 'CONSIGNEE');
            $notifyParty = $shipment->parties->firstWhere('party_role', 'NOTIFY_PARTY');

            $this->shipper_name = $shipperParty?->name_snapshot ?? $shipment->customer?->legal_name ?? '';
            $this->shipper_address = $shipperParty?->address_snapshot ?? 'HANOI / HO CHI MINH CITY, VIETNAM';

            $this->consignee_name = $consigneeParty?->name_snapshot ?? 'TO ORDER OF SHIPPER';
            $this->consignee_address = $consigneeParty?->address_snapshot ?? 'SAME AS NOTIFY PARTY';

            $this->notify_party_name = $notifyParty?->name_snapshot ?? 'SAME AS CONSIGNEE';
            $this->notify_party_address = $notifyParty?->address_snapshot ?? '';

            $this->freight_term = ($shipment->direction === 'INBOUND') ? 'COLLECT' : 'PREPAID';
        }
    }

    public function closeGenerate(): void
    {
        $this->showGenerateModal = false;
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

    public function openPrint(int $id): void
    {
        $this->detailDocumentId = $id;
        $this->showPrintModal = true;
    }

    public function closePrint(): void
    {
        $this->showPrintModal = false;
    }

    public function generateHbl(): void
    {
        $this->validate([
            'selected_shipment_id' => 'required',
            'shipper_name' => 'required|string|max:190',
            'consignee_name' => 'required|string|max:190',
            'freight_term' => 'required',
        ]);

        $service = app(DocumentIssuanceService::class);
        $shipment = Shipment::findOrFail($this->selected_shipment_id);

        $doc = $service->createHblDraft($shipment, [
            'shipper_name' => $this->shipper_name,
            'shipper_address' => $this->shipper_address,
            'consignee_name' => $this->consignee_name,
            'consignee_address' => $this->consignee_address,
            'notify_party_name' => $this->notify_party_name,
            'notify_party_address' => $this->notify_party_address,
            'freight_term' => $this->freight_term,
            'number_of_original_bl' => $this->number_of_original_bl,
            'issue_place' => $this->issue_place,
            'issue_date' => $this->issue_date,
        ]);

        $this->showGenerateModal = false;
        $this->feedbackType = 'success';
        $this->feedbackMessage = "House Bill of Lading #{$doc->document_number} draft generated successfully!";

        $this->openDetail($doc->id);
    }

    public function approveHbl(int $id): void
    {
        try {
            $service = app(DocumentIssuanceService::class);
            $service->approveDocument($id);

            $this->feedbackType = 'success';
            $this->feedbackMessage = "Bill of Lading approved and ready for formal issuance!";
        } catch (\Throwable $e) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = $e->getMessage();
        }
    }

    public function issueHbl(int $id, string $releaseType = 'ORIGINAL'): void
    {
        try {
            $service = app(DocumentIssuanceService::class);
            $doc = $service->issueDocument($id, $releaseType);

            $this->feedbackType = 'success';
            $this->feedbackMessage = "Formal Bill of Lading #{$doc->document_number} issued successfully ({$releaseType})!";
        } catch (\Throwable $e) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = $e->getMessage();
        }
    }

    public function releaseTelexHbl(int $id): void
    {
        try {
            $service = app(DocumentIssuanceService::class);
            $doc = $service->releaseTelex($id, 'ELECTRONIC_RELEASE_' . now()->format('Ymd'));

            $this->feedbackType = 'success';
            $this->feedbackMessage = "Telex Release processed for HBL #{$doc->document_number}!";
        } catch (\Throwable $e) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = $e->getMessage();
        }
    }

    #[Computed]
    public function documents()
    {
        $hblTypeId = DocumentType::where('code', 'HBL')->value('id');

        $query = ShipmentDocument::query()
            ->where('document_type_id', $hblTypeId)
            ->with(['shipment.customer', 'items', 'revisions'])
            ->latest('id');

        if (!empty($this->search)) {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('document_number', 'like', $term)
                    ->orWhere('shipper_name', 'like', $term)
                    ->orWhere('consignee_name', 'like', $term)
                    ->orWhere('vessel_name', 'like', $term)
                    ->orWhereHas('shipment', function ($sub) use ($term) {
                        $sub->where('shipment_number', 'like', $term);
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
    public function availableShipments()
    {
        return Shipment::with('customer')
            ->where('status', '!=', 'CANCELLED')
            ->latest('id')
            ->limit(30)
            ->get();
    }

    public function render()
    {
        return view('livewire.docs.hbl-manager');
    }
}
