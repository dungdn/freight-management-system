<?php

namespace App\Livewire\Operations;

use App\Models\CarrierApiConfig;
use App\Models\LogisticsWebhookEvent;
use App\Models\Shipment;
use App\Services\Integration\CarrierIntegrationService;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class CarrierIntegrationManager extends Component
{
    use WithPagination;

    public string $searchKeyword = '';
    public string $selectedCarrier = 'ALL';
    public string $selectedStatus = 'ALL';
    public string $activeTab = 'EVENTS'; // EVENTS, SIMULATOR, CONFIGS

    public bool $showPayloadModal = false;
    public bool $showPrintLogModal = false;
    public ?int $selectedEventId = null;

    // Simulator form
    public ?int $simShipmentId = null;
    public string $simCarrierCode = 'MAERSK';
    public string $simEventCode = 'DISCHARGED';
    public string $simContainerNo = '';
    public string $simLocation = 'VNSGN';

    public ?string $actionMessage = null;
    public ?string $errorMessage = null;

    public function mount(): void
    {
        $this->ensureDefaultConfigsSeeded();
    }

    public function updatedSearchKeyword(): void
    {
        $this->resetPage();
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function filterStatus(string $status): void
    {
        $this->selectedStatus = $status;
        $this->resetPage();
    }

    public function filterCarrier(string $carrier): void
    {
        $this->selectedCarrier = $carrier;
        $this->resetPage();
    }

    #[Computed]
    public function events()
    {
        $query = LogisticsWebhookEvent::with(['shipment.customer', 'carrierConfig'])
            ->orderBy('id', 'desc');

        if (!empty(trim($this->searchKeyword))) {
            $kw = '%' . trim($this->searchKeyword) . '%';
            $query->where(function ($q) use ($kw) {
                $q->where('master_bl_no', 'like', $kw)
                  ->orWhere('container_number', 'like', $kw)
                  ->orWhere('event_code', 'like', $kw)
                  ->orWhere('location_code', 'like', $kw)
                  ->orWhere('vessel_voyage', 'like', $kw)
                  ->orWhereHas('shipment', function ($sq) use ($kw) {
                      $sq->where('shipment_number', 'like', $kw);
                  });
            });
        }

        if ($this->selectedCarrier !== 'ALL') {
            $query->where('carrier_code', $this->selectedCarrier);
        }

        if ($this->selectedStatus !== 'ALL') {
            $query->where('processing_status', $this->selectedStatus);
        }

        return $query->paginate(10);
    }

    #[Computed]
    public function configs()
    {
        return CarrierApiConfig::withCount('events')->orderBy('carrier_code')->get();
    }

    #[Computed]
    public function eligibleShipments()
    {
        return Shipment::where('status', '!=', 'CANCELLED')
            ->with(['customer', 'carrier', 'cargoItems'])
            ->latest('id')
            ->take(20)
            ->get();
    }

    #[Computed]
    public function selectedEvent(): ?LogisticsWebhookEvent
    {
        if (!$this->selectedEventId) {
            return null;
        }

        return LogisticsWebhookEvent::with(['shipment.customer', 'carrierConfig'])->find($this->selectedEventId);
    }

    #[Computed]
    public function metrics(): array
    {
        return [
            'total_events' => LogisticsWebhookEvent::count(),
            'processed_events' => LogisticsWebhookEvent::where('processing_status', 'PROCESSED')->count(),
            'failed_events' => LogisticsWebhookEvent::where('processing_status', 'MATCH_FAILED')->count(),
            'active_carriers_count' => CarrierApiConfig::where('status', 'ACTIVE')->count(),
        ];
    }

    public function openPayload(int $eventId): void
    {
        $this->selectedEventId = $eventId;
        $this->showPayloadModal = true;
    }

    public function closePayload(): void
    {
        $this->showPayloadModal = false;
        $this->selectedEventId = null;
    }

    public function openPrintLog(): void
    {
        $this->showPrintLogModal = true;
    }

    public function closePrintLog(): void
    {
        $this->showPrintLogModal = false;
    }

    public function retryEvent(int $eventId, CarrierIntegrationService $service): void
    {
        $event = LogisticsWebhookEvent::findOrFail($eventId);
        $success = $service->retryFailedEvent($event);

        if ($success) {
            $this->actionMessage = "Sự kiện {$event->event_code} đã khớp thành công với lô hàng {$event->shipment?->shipment_number}!";
        } else {
            $this->errorMessage = "Không thể khớp sự kiện với bất kỳ lô hàng nào trong hệ thống.";
        }
    }

    public function triggerSimulation(CarrierIntegrationService $service): void
    {
        $this->validate([
            'simShipmentId' => 'required|exists:shipments,id',
            'simCarrierCode' => 'required|string',
            'simEventCode' => 'required|string',
        ]);

        try {
            $event = $service->simulateCarrierEvent(
                $this->simShipmentId,
                $this->simEventCode,
                $this->simContainerNo ?: null,
                $this->simLocation ?: 'VNSGN',
                $this->simCarrierCode
            );

            $this->actionMessage = "Bắn sự kiện giả lập thành công! Mã sự kiện: {$event->event_code} đã được tự động xử lý và cập nhật vào tiến độ Lô hàng.";
            $this->activeTab = 'EVENTS';
        } catch (\Throwable $e) {
            $this->errorMessage = "Lỗi khi bắn sự kiện: " . $e->getMessage();
        }
    }

    protected function ensureDefaultConfigsSeeded(): void
    {
        $defaults = [
            ['code' => 'MAERSK', 'name' => 'A.P. Moller - Maersk (DCSA API)', 'type' => 'OCEAN_DCSA'],
            ['code' => 'MSC', 'name' => 'Mediterranean Shipping Company (MSC Feed)', 'type' => 'OCEAN_DCSA'],
            ['code' => 'ONE', 'name' => 'Ocean Network Express (ONE Telemetry)', 'type' => 'OCEAN_DCSA'],
            ['code' => 'COSCO', 'name' => 'COSCO Shipping Lines (Cargo Stream)', 'type' => 'OCEAN_DCSA'],
            ['code' => 'VN_AIRLINES', 'name' => 'Vietnam Airlines Cargo (ONE Record)', 'type' => 'AIR_ONE_RECORD'],
        ];

        foreach ($defaults as $d) {
            CarrierApiConfig::firstOrCreate(
                ['carrier_code' => $d['code']],
                [
                    'company_id' => 1,
                    'branch_id' => 3,
                    'carrier_name' => $d['name'],
                    'adapter_type' => $d['type'],
                    'status' => 'ACTIVE',
                    'auth_secret' => 'whsec_' . md5($d['code']),
                    'webhook_url' => url('/api/webhooks/carrier/' . strtolower($d['code'])),
                ]
            );
        }
    }

    public function render()
    {
        return view('livewire.operations.carrier-integration-manager');
    }
}
