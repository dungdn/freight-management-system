<?php

namespace App\Livewire\Tariff;

use App\Models\BusinessPartner;
use App\Models\Currency;
use App\Models\FreightTariff;
use App\Models\FreightTariffLine;
use App\Models\TariffSurchargeRule;
use App\Services\Tariff\FreightTariffService;
use App\Support\Tenancy\TenantContext;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class FreightTariffManager extends Component
{
    use WithPagination;

    public string $activeTab = 'TARIFFS'; // TARIFFS, SIMULATOR, SURCHARGES
    public string $searchKeyword = '';
    public string $filterMode = 'ALL';
    public string $filterType = 'ALL';
    public string $filterStatus = 'ALL';

    // Modals
    public bool $showTariffModal = false;
    public bool $showSurchargeModal = false;
    public bool $showPrintModal = false;
    public ?int $selectedTariffId = null;

    // Tariff Form fields
    public string $new_tariff_name = '';
    public string $new_rate_type = 'SELLING';
    public string $new_transport_mode = 'OCEAN';
    public ?int $new_carrier_id = null;
    public string $new_origin_port = 'VNSGN';
    public string $new_destination_port = 'USLAX';
    public string $new_currency_code = 'USD';
    public int $new_transit_days = 20;
    public string $new_valid_from = '';
    public string $new_valid_to = '';
    public string $new_notes = '';
    public array $new_lines = [];

    // Surcharge Form fields
    public string $sc_code = 'THC';
    public string $sc_name = 'Terminal Handling Charge';
    public string $sc_mode = 'OCEAN';
    public string $sc_basis = 'PER_CONTAINER';
    public float $sc_price = 140.0;
    public string $sc_currency = 'USD';

    // Auto-Rating Simulator fields
    public string $sim_mode = 'OCEAN';
    public string $sim_origin = 'VNSGN';
    public string $sim_destination = 'USLAX';
    public string $sim_container_basis = 'PER_40HC';
    public int $sim_container_quantity = 2;
    public float $sim_air_weight_kg = 650.0;
    public ?array $sim_result = null;

    // Feedback
    public ?string $feedbackMessage = null;
    public string $feedbackType = 'success';

    public function mount(): void
    {
        $service = app(FreightTariffService::class);
        $service->seedBaselineTariffsIfNeeded();

        $this->new_valid_from = Carbon::now()->format('Y-m-d');
        $this->new_valid_to = Carbon::now()->addMonths(3)->format('Y-m-d');

        // Run default simulation
        $this->runSimulation();
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function updatedSearchKeyword(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function tariffs()
    {
        $query = FreightTariff::with(['lines', 'carrier', 'customer'])
            ->where('company_id', TenantContext::getCompanyId() ?: 1)
            ->orderBy('id', 'desc');

        if (!empty(trim($this->searchKeyword))) {
            $kw = '%' . trim($this->searchKeyword) . '%';
            $query->where(function ($q) use ($kw) {
                $q->where('tariff_code', 'like', $kw)
                  ->orWhere('tariff_name', 'like', $kw)
                  ->orWhere('origin_port_code', 'like', $kw)
                  ->orWhere('destination_port_code', 'like', $kw);
            });
        }

        if ($this->filterMode !== 'ALL') {
            $query->where('transport_mode', $this->filterMode);
        }

        if ($this->filterType !== 'ALL') {
            $query->where('rate_type', $this->filterType);
        }

        if ($this->filterStatus !== 'ALL') {
            $query->where('status', $this->filterStatus);
        }

        return $query->paginate(10);
    }

    #[Computed]
    public function surcharges()
    {
        return TariffSurchargeRule::where('company_id', TenantContext::getCompanyId() ?: 1)
            ->orderBy('transport_mode')
            ->orderBy('surcharge_code')
            ->get();
    }

    #[Computed]
    public function carriers()
    {
        return BusinessPartner::where('company_id', TenantContext::getCompanyId() ?: 1)
            ->orderBy('legal_name')
            ->take(30)
            ->get();
    }

    #[Computed]
    public function metrics(): array
    {
        $companyId = TenantContext::getCompanyId() ?: 1;
        $activeTariffs = FreightTariff::where('company_id', $companyId)->where('status', 'ACTIVE')->count();
        $tradeLanes = FreightTariff::where('company_id', $companyId)
            ->distinct()
            ->count(DB::raw("CONCAT(origin_port_code, '-', destination_port_code)"));
        $activeSurcharges = TariffSurchargeRule::where('company_id', $companyId)->where('is_active', true)->count();
        $expiringCount = app(FreightTariffService::class)->checkExpiringTariffs(14)->count();

        return [
            'active_tariffs' => $activeTariffs,
            'trade_lanes' => $tradeLanes,
            'active_surcharges' => $activeSurcharges,
            'expiring_count' => $expiringCount,
        ];
    }

    #[Computed]
    public function selectedTariff(): ?FreightTariff
    {
        if (!$this->selectedTariffId) {
            return null;
        }

        return FreightTariff::with(['lines', 'carrier', 'customer', 'creator'])->find($this->selectedTariffId);
    }

    public function openTariffModal(): void
    {
        $this->new_tariff_name = 'Biểu Cước Tuyến ' . $this->new_origin_port . ' đi ' . $this->new_destination_port;
        $this->new_lines = [
            ['charge_name' => 'Freight Charge 20GP', 'rate_basis' => 'PER_20GP', 'unit_price' => 1950.0],
            ['charge_name' => 'Freight Charge 40HC', 'rate_basis' => 'PER_40HC', 'unit_price' => 2750.0],
        ];
        $this->showTariffModal = true;
    }

    public function closeTariffModal(): void
    {
        $this->showTariffModal = false;
    }

    public function addTariffLine(): void
    {
        $this->new_lines[] = [
            'charge_name' => 'Freight Charge Extra',
            'rate_basis' => 'PER_40HC',
            'unit_price' => 100.0,
        ];
    }

    public function removeTariffLine(int $index): void
    {
        unset($this->new_lines[$index]);
        $this->new_lines = array_values($this->new_lines);
    }

    public function saveTariff(FreightTariffService $service): void
    {
        $this->validate([
            'new_tariff_name' => 'required|string|min:3',
            'new_origin_port' => 'required|string',
            'new_destination_port' => 'required|string',
            'new_lines' => 'required|array|min:1',
        ]);

        try {
            $tariff = $service->createTariff([
                'tariff_name' => $this->new_tariff_name,
                'rate_type' => $this->new_rate_type,
                'transport_mode' => $this->new_transport_mode,
                'carrier_partner_id' => $this->new_carrier_id,
                'origin_port_code' => strtoupper($this->new_origin_port),
                'destination_port_code' => strtoupper($this->new_destination_port),
                'currency_code' => $this->new_currency_code,
                'transit_time_days' => $this->new_transit_days,
                'valid_from' => $this->new_valid_from,
                'valid_to' => $this->new_valid_to,
                'notes' => $this->new_notes,
            ], $this->new_lines);

            $this->feedbackMessage = "Tạo biểu cước mới {$tariff->tariff_code} thành công!";
            $this->feedbackType = 'success';
            $this->showTariffModal = false;
        } catch (\Throwable $e) {
            $this->feedbackMessage = "Lỗi tạo biểu cước: " . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function openSurchargeModal(): void
    {
        $this->showSurchargeModal = true;
    }

    public function closeSurchargeModal(): void
    {
        $this->showSurchargeModal = false;
    }

    public function saveSurcharge(): void
    {
        $this->validate([
            'sc_code' => 'required|string|max:20',
            'sc_name' => 'required|string|max:100',
            'sc_price' => 'required|numeric|min:0',
        ]);

        try {
            TariffSurchargeRule::create([
                'company_id' => TenantContext::getCompanyId() ?: 1,
                'branch_id' => TenantContext::getBranchId() ?: 3,
                'surcharge_code' => strtoupper($this->sc_code),
                'surcharge_name' => $this->sc_name,
                'transport_mode' => $this->sc_mode,
                'rate_basis' => $this->sc_basis,
                'unit_price' => $this->sc_price,
                'currency_code' => $this->sc_currency,
                'is_active' => true,
                'effective_from' => Carbon::now()->startOfYear(),
                'effective_to' => Carbon::now()->endOfYear(),
            ]);

            $this->feedbackMessage = "Thêm quy tắc phụ phí {$this->sc_code} thành công!";
            $this->feedbackType = 'success';
            $this->showSurchargeModal = false;
        } catch (\Throwable $e) {
            $this->feedbackMessage = "Lỗi lưu phụ phí: " . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function runSimulation(): void
    {
        $service = app(FreightTariffService::class);
        $this->sim_result = $service->calculateAutoRating([
            'transport_mode' => $this->sim_mode,
            'origin_port_code' => $this->sim_origin,
            'destination_port_code' => $this->sim_destination,
            'container_basis' => $this->sim_container_basis,
            'container_quantity' => $this->sim_container_quantity,
            'chargeable_weight_kg' => $this->sim_air_weight_kg,
        ]);
    }

    public function openPrintModal(int $tariffId): void
    {
        $this->selectedTariffId = $tariffId;
        $this->showPrintModal = true;
    }

    public function render()
    {
        return view('livewire.tariff.freight-tariff-manager');
    }
}
