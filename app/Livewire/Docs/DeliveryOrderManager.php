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

class DeliveryOrderManager extends Component
{
    use WithPagination;

    // Filters
    public string $search = '';
    public string $selectedStatus = 'ALL';
    public int $perPage = 10;

    // Modals & Drawers
    public bool $showCreateModal = false;
    public bool $showDetailDrawer = false;
    public bool $showPrintModal = false;
    public ?int $detailDocumentId = null;

    // Feedback
    public ?string $feedbackMessage = null;
    public string $feedbackType = 'success';

    // Create Modal form fields
    public $selected_shipment_id = null;
    public string $consignee_name = '';
    public string $consignee_address = '';
    public string $shipper_name = '';
    public string $vessel_name = '';
    public string $voyage_no = '';
    public string $port_of_loading = '';
    public string $port_of_discharge = '';
    public string $place_of_delivery = '';
    public int $free_time_days = 7;
    public string $arrival_date = '';
    public string $e_do_pin = '';
    public string $remarks = '';

    public function mount(): void
    {
        if (!TenantContext::getCompanyId()) {
            $defaultCompanyId = Company::where('is_active', true)->value('id');
            if ($defaultCompanyId) {
                TenantContext::setCompanyId($defaultCompanyId);
            }
        }

        $this->arrival_date = now()->format('Y-m-d');
        $this->generateNewPin();
    }

    public function generateNewPin(): void
    {
        $this->e_do_pin = 'EDO-' . strtoupper(substr(md5(uniqid((string) mt_rand(), true)), 0, 8));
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
        $this->selected_shipment_id = null;
        $this->consignee_name = '';
        $this->consignee_address = '';
        $this->shipper_name = '';
        $this->vessel_name = '';
        $this->voyage_no = '';
        $this->port_of_loading = '';
        $this->port_of_discharge = '';
        $this->place_of_delivery = '';
        $this->free_time_days = 7;
        $this->arrival_date = now()->format('Y-m-d');
        $this->generateNewPin();
        $this->remarks = '';

        $this->showCreateModal = true;
    }

    public function updatedSelectedShipmentId($value): void
    {
        if (!$value) {
            return;
        }

        $shipment = Shipment::with(['customer', 'parties.partner', 'originLocation', 'destinationLocation', 'cargoItems'])->find($value);
        if ($shipment) {
            $shipper = $shipment->parties->firstWhere('party_role', 'SHIPPER');
            $consignee = $shipment->parties->firstWhere('party_role', 'CONSIGNEE');

            $this->consignee_name = $consignee?->name_snapshot ?? $shipment->customer?->legal_name ?? '';
            $this->consignee_address = $consignee?->address_snapshot ?? ($shipment->customer?->primaryAddress?->address_line1 ?? 'HO CHI MINH CITY, VIETNAM');
            $this->shipper_name = $shipper?->name_snapshot ?? 'OVERSEAS SHIPPER / SUPPLIER';
            $this->vessel_name = $shipment->vessel_name ?? '';
            $this->voyage_no = $shipment->voyage_no ?? '';
            $this->port_of_loading = $shipment->originLocation?->location_name ?? 'PORT OF LOADING';
            $this->port_of_discharge = $shipment->destinationLocation?->location_name ?? 'CAT LAI PORT, HO CHI MINH CITY';
            $this->place_of_delivery = $shipment->destinationLocation?->location_name ?? 'CAT LAI PORT / ICD TRANSIMEX';
            $this->arrival_date = $shipment->actual_arrival?->format('Y-m-d') ?? $shipment->eta?->format('Y-m-d') ?? now()->format('Y-m-d');
        }
    }

    public function storeDeliveryOrder(DocumentIssuanceService $service): void
    {
        $this->validate([
            'selected_shipment_id' => 'required|exists:shipments,id',
            'consignee_name' => 'required|string|max:190',
            'free_time_days' => 'required|integer|min:1|max:30',
            'arrival_date' => 'required|date',
        ]);

        try {
            $overrides = [
                'consignee_name' => $this->consignee_name,
                'consignee_address' => $this->consignee_address,
                'shipper_name' => $this->shipper_name,
                'vessel_name' => $this->vessel_name,
                'voyage_no' => $this->voyage_no,
                'port_of_loading' => $this->port_of_loading,
                'port_of_discharge' => $this->port_of_discharge,
                'place_of_delivery' => $this->place_of_delivery,
                'free_time_days' => $this->free_time_days,
                'arrival_date' => $this->arrival_date,
                'e_do_pin' => $this->e_do_pin,
            ];

            if ($this->remarks) {
                $overrides['remarks'] = $this->remarks;
            }

            $doc = $service->createDeliveryOrder($this->selected_shipment_id, $overrides);

            $this->showCreateModal = false;
            $this->feedbackMessage = "Delivery Order draft {$doc->document_number} generated successfully.";
            $this->feedbackType = 'success';
        } catch (\Throwable $e) {
            $this->feedbackMessage = "Failed to generate D/O: " . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function issueDocument(int $id, DocumentIssuanceService $service): void
    {
        try {
            $doc = $service->issueDeliveryOrder($id);
            $this->feedbackMessage = "Delivery Order {$doc->document_number} successfully issued to Consignee.";
            $this->feedbackType = 'success';
        } catch (\Throwable $e) {
            $this->feedbackMessage = "Issue error: " . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function releaseElectronicDO(int $id, DocumentIssuanceService $service, string $terminal = 'CAT_LAI_TOS'): void
    {
        try {
            $doc = $service->releaseDeliveryOrder($id, $terminal);
            $this->feedbackMessage = "e-DO {$doc->document_number} released and transmitted to port terminal successfully.";
            $this->feedbackType = 'success';
        } catch (\Throwable $e) {
            $this->feedbackMessage = "e-DO Release error: " . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function viewDetail(int $id): void
    {
        $this->detailDocumentId = $id;
        $this->showDetailDrawer = true;
    }

    public function printDocument(int $id): void
    {
        $this->detailDocumentId = $id;
        $this->showPrintModal = true;
    }

    #[Computed]
    public function availableShipments()
    {
        return Shipment::with(['customer', 'originLocation', 'destinationLocation'])
            ->latest('id')
            ->limit(30)
            ->get();
    }

    #[Computed]
    public function stats()
    {
        $doTypeId = DocumentType::where('code', 'DO')->value('id');

        $base = ShipmentDocument::where('document_type_id', $doTypeId);

        return [
            'total' => (clone $base)->count(),
            'draft' => (clone $base)->where('status', 'DRAFT')->count(),
            'issued' => (clone $base)->where('status', 'ISSUED')->count(),
            'released' => (clone $base)->where('status', 'RELEASED')->count(),
        ];
    }

    #[Computed]
    public function currentDocument()
    {
        if (!$this->detailDocumentId) {
            return null;
        }

        return ShipmentDocument::with([
            'shipment.customer',
            'shipment.originLocation',
            'shipment.destinationLocation',
            'shipment.carrier',
            'items',
            'revisions.creator',
            'documentType',
        ])->find($this->detailDocumentId);
    }

    #[Computed]
    public function documents()
    {
        $doTypeId = DocumentType::where('code', 'DO')->value('id');

        return ShipmentDocument::with([
            'shipment.customer',
            'shipment.originLocation',
            'shipment.destinationLocation',
            'items',
        ])
            ->where('document_type_id', $doTypeId)
            ->when($this->search, function ($query, $term) {
                $query->where(function ($q) use ($term) {
                    $q->where('document_number', 'like', "%{$term}%")
                        ->orWhere('consignee_name', 'like', "%{$term}%")
                        ->orWhere('vessel_name', 'like', "%{$term}%")
                        ->orWhereHas('shipment', function ($sq) use ($term) {
                            $sq->where('shipment_number', 'like', "%{$term}%")
                                ->orWhere('master_bl_no', 'like', "%{$term}%");
                        })
                        ->orWhereHas('items', function ($iq) use ($term) {
                            $iq->where('container_number', 'like', "%{$term}%")
                                ->orWhere('seal_number', 'like', "%{$term}%");
                        });
                });
            })
            ->when($this->selectedStatus !== 'ALL', fn ($q) => $q->where('status', $this->selectedStatus))
            ->latest('id')
            ->paginate($this->perPage);
    }

    public function render()
    {
        return view('livewire.docs.delivery-order-manager', [
            'documents' => $this->documents,
            'stats' => $this->stats,
            'availableShipments' => $this->availableShipments,
            'currentDocument' => $this->currentDocument,
        ]);
    }
}
