<?php

namespace App\Livewire\Master;

use App\Models\Airport;
use App\Models\Branch;
use App\Models\ChargeCategory;
use App\Models\ChargeCode;
use App\Models\Company;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Department;
use App\Models\ExchangeRate;
use App\Models\NumberingSequence;
use App\Models\Port;
use App\Models\TaxCode;
use App\Services\Master\MasterDataService;
use App\Support\Tenancy\TenantContext;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Throwable;

class MasterDataWorkbench extends Component
{
    public string $activeTab = 'PORTS'; // PORTS, CHARGES, FX_RATES, BRANCHES, SEQUENCES
    public string $searchKeyword = '';

    // Modals
    public bool $showPortModal = false;
    public bool $showAirportModal = false;
    public bool $showChargeModal = false;
    public bool $showFxModal = false;
    public bool $showBranchModal = false;
    public bool $showSequenceModal = false;

    // Port form
    public string $p_unlocode = '';
    public string $p_name = '';
    public ?int $p_country_id = null;
    public string $p_port_type = 'SEAPORT';

    // Airport form
    public string $a_iata_code = '';
    public string $a_icao_code = '';
    public string $a_name = '';
    public ?int $a_country_id = null;

    // Charge Code form
    public string $c_code = '';
    public string $c_name = '';
    public ?int $c_category_id = null;
    public string $c_unit = 'CONTAINER';
    public ?int $c_tax_code_id = null;
    public bool $c_is_taxable = true;

    // Exchange Rate form
    public ?int $fx_from_currency_id = null;
    public ?int $fx_to_currency_id = null;
    public string $fx_rate_type = 'COMMERCIAL';
    public float $fx_rate = 25450.0;
    public string $fx_effective_at = '';
    public string $fx_source = 'VCB';

    // Branch form
    public string $b_code = '';
    public string $b_name = '';
    public bool $b_is_head_office = false;

    // Sequence form
    public string $s_document_type = '';
    public string $s_prefix = '';
    public int $s_padding = 5;
    public int $s_next_number = 1;
    public string $s_reset_policy = 'YEARLY';

    // Feedback
    public ?string $feedbackMessage = null;
    public string $feedbackType = 'success';

    public function mount(string $initialTab = 'PORTS'): void
    {
        $validTabs = ['PORTS', 'CHARGES', 'FX_RATES', 'BRANCHES', 'SEQUENCES'];
        $this->activeTab = in_array(strtoupper($initialTab), $validTabs) ? strtoupper($initialTab) : 'PORTS';

        $vnId = Country::where('iso2', 'VN')->value('id') ?? Country::first()?->id;
        $this->p_country_id = $vnId;
        $this->a_country_id = $vnId;
        $this->c_category_id = ChargeCategory::first()?->id;
        $this->c_tax_code_id = TaxCode::first()?->id;
        $this->fx_from_currency_id = Currency::where('code', 'USD')->value('id');
        $this->fx_to_currency_id = Currency::where('code', 'VND')->value('id');
        $this->fx_effective_at = now()->format('Y-m-d\TH:i');
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->searchKeyword = '';
    }

    public function savePort(): void
    {
        $this->validate([
            'p_unlocode' => 'required|string|size:5|unique:ports,unlocode',
            'p_name' => 'required|string|max:160',
            'p_country_id' => 'required|exists:countries,id',
        ]);

        $port = app(MasterDataService::class)->createPort([
            'country_id' => $this->p_country_id,
            'unlocode' => $this->p_unlocode,
            'name' => $this->p_name,
            'port_type' => $this->p_port_type,
        ]);

        $this->showPortModal = false;
        $this->p_unlocode = '';
        $this->p_name = '';
        $this->feedbackMessage = "Đã bổ sung cảng biển {$port->unlocode} - {$port->name} vào danh mục toàn cầu.";
        $this->feedbackType = 'success';
    }

    public function togglePort(int $portId): void
    {
        $port = Port::findOrFail($portId);
        app(MasterDataService::class)->togglePortActive($port);
        $this->feedbackMessage = "Đã cập nhật trạng thái hoạt động của cảng {$port->unlocode}.";
        $this->feedbackType = 'success';
    }

    public function saveAirport(): void
    {
        $this->validate([
            'a_iata_code' => 'required|string|size:3|unique:airports,iata_code',
            'a_name' => 'required|string|max:160',
            'a_country_id' => 'required|exists:countries,id',
        ]);

        $airport = app(MasterDataService::class)->createAirport([
            'country_id' => $this->a_country_id,
            'iata_code' => $this->a_iata_code,
            'icao_code' => $this->a_icao_code ?: null,
            'name' => $this->a_name,
        ]);

        $this->showAirportModal = false;
        $this->a_iata_code = '';
        $this->a_icao_code = '';
        $this->a_name = '';
        $this->feedbackMessage = "Đã bổ sung sân bay {$airport->iata_code} - {$airport->name} vào danh mục hàng không.";
        $this->feedbackType = 'success';
    }

    public function saveChargeCode(): void
    {
        $this->validate([
            'c_code' => 'required|string|max:30',
            'c_name' => 'required|string|max:160',
            'c_unit' => 'required|string|max:30',
        ]);

        try {
            $charge = app(MasterDataService::class)->createChargeCode([
                'charge_category_id' => $this->c_category_id,
                'code' => $this->c_code,
                'name' => $this->c_name,
                'default_unit' => $this->c_unit,
                'tax_code_id' => $this->c_tax_code_id,
                'is_taxable' => $this->c_is_taxable,
            ]);

            $this->showChargeModal = false;
            $this->c_code = '';
            $this->c_name = '';
            $this->feedbackMessage = "Đã tạo mã phí mới {$charge->code} - {$charge->name}.";
            $this->feedbackType = 'success';
        } catch (Throwable $e) {
            $this->feedbackMessage = 'Lỗi tạo mã phí: ' . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function toggleCharge(int $chargeId): void
    {
        $charge = ChargeCode::findOrFail($chargeId);
        app(MasterDataService::class)->toggleChargeCodeActive($charge);
        $this->feedbackMessage = "Đã chuyển trạng thái mã phí {$charge->code}.";
        $this->feedbackType = 'success';
    }

    public function saveExchangeRate(): void
    {
        $this->validate([
            'fx_from_currency_id' => 'required|exists:currencies,id',
            'fx_to_currency_id' => 'required|exists:currencies,id',
            'fx_rate' => 'required|numeric|gt:0',
            'fx_effective_at' => 'required|date',
        ]);

        $fx = app(MasterDataService::class)->createExchangeRate([
            'from_currency_id' => $this->fx_from_currency_id,
            'to_currency_id' => $this->fx_to_currency_id,
            'rate_type' => $this->fx_rate_type,
            'rate' => $this->fx_rate,
            'effective_at' => $this->fx_effective_at,
            'source' => $this->fx_source,
        ]);

        $this->showFxModal = false;
        $this->feedbackMessage = "Đã niêm yết tỷ giá mới {$fx->fromCurrency?->code}/{$fx->toCurrency?->code} = " . number_format((float) $fx->rate, 2, ',', '.') . " (Nguồn: {$fx->source}).";
        $this->feedbackType = 'success';
    }

    public function saveBranch(): void
    {
        $this->validate([
            'b_code' => 'required|string|max:30',
            'b_name' => 'required|string|max:160',
        ]);

        try {
            $branch = app(MasterDataService::class)->createBranch([
                'code' => $this->b_code,
                'name' => $this->b_name,
                'is_head_office' => $this->b_is_head_office,
            ]);

            $this->showBranchModal = false;
            $this->b_code = '';
            $this->b_name = '';
            $this->feedbackMessage = "Đã khởi tạo chi nhánh {$branch->code} - {$branch->name}.";
            $this->feedbackType = 'success';
        } catch (Throwable $e) {
            $this->feedbackMessage = 'Lỗi tạo chi nhánh: ' . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function toggleBranch(int $branchId): void
    {
        $branch = Branch::findOrFail($branchId);
        app(MasterDataService::class)->toggleBranchActive($branch);
        $this->feedbackMessage = "Đã cập nhật trạng thái chi nhánh {$branch->code}.";
        $this->feedbackType = 'success';
    }

    public function openEditSequenceModal(?int $sequenceId = null): void
    {
        if ($sequenceId) {
            $seq = NumberingSequence::findOrFail($sequenceId);
            $this->s_document_type = $seq->document_type;
            $this->s_prefix = $seq->prefix;
            $this->s_padding = $seq->padding;
            $this->s_next_number = $seq->next_number;
            $this->s_reset_policy = $seq->reset_policy ?? 'YEARLY';
        } else {
            $this->s_document_type = '';
            $this->s_prefix = '';
            $this->s_padding = 5;
            $this->s_next_number = 1;
            $this->s_reset_policy = 'YEARLY';
        }
        $this->showSequenceModal = true;
    }

    public function saveSequence(): void
    {
        $this->validate([
            's_document_type' => 'required|string|max:40',
            's_prefix' => 'required|string|max:20',
            's_padding' => 'required|integer|min:3|max:10',
            's_next_number' => 'required|integer|min:1',
        ]);

        $seq = app(MasterDataService::class)->upsertNumberingSequence([
            'document_type' => $this->s_document_type,
            'prefix' => $this->s_prefix,
            'padding' => $this->s_padding,
            'next_number' => $this->s_next_number,
            'reset_policy' => $this->s_reset_policy,
        ]);

        $this->showSequenceModal = false;
        $this->feedbackMessage = "Đã lưu cấu hình dải số {$seq->document_type} (Tiền tố: {$seq->prefix}).";
        $this->feedbackType = 'success';
    }

    #[Computed]
    public function kpis(): array
    {
        return app(MasterDataService::class)->getMasterDataKPIs();
    }

    #[Computed]
    public function portsList()
    {
        $q = Port::with('country')->orderBy('unlocode');
        if (!empty($this->searchKeyword)) {
            $kw = '%' . trim($this->searchKeyword) . '%';
            $q->where(fn ($sub) => $sub->where('unlocode', 'like', $kw)->orWhere('name', 'like', $kw));
        }

        return $q->get();
    }

    #[Computed]
    public function airportsList()
    {
        $q = Airport::with('country')->orderBy('iata_code');
        if (!empty($this->searchKeyword)) {
            $kw = '%' . trim($this->searchKeyword) . '%';
            $q->where(fn ($sub) => $sub->where('iata_code', 'like', $kw)->orWhere('name', 'like', $kw));
        }

        return $q->get();
    }

    #[Computed]
    public function chargeCodesList()
    {
        $q = ChargeCode::with(['category', 'taxCode'])->orderBy('code');
        if (!empty($this->searchKeyword)) {
            $kw = '%' . trim($this->searchKeyword) . '%';
            $q->where(fn ($sub) => $sub->where('code', 'like', $kw)->orWhere('name', 'like', $kw));
        }

        return $q->get();
    }

    #[Computed]
    public function exchangeRatesList()
    {
        return ExchangeRate::with(['fromCurrency', 'toCurrency'])
            ->orderByDesc('effective_at')
            ->orderByDesc('id')
            ->get();
    }

    #[Computed]
    public function companyProfile(): ?Company
    {
        $companyId = TenantContext::getCompanyId() ?: 1;

        return Company::find($companyId);
    }

    #[Computed]
    public function branchesList()
    {
        return Branch::orderBy('id')->get();
    }

    #[Computed]
    public function departmentsList()
    {
        return Department::orderBy('code')->get();
    }

    #[Computed]
    public function sequencesList()
    {
        return NumberingSequence::orderBy('document_type')->get();
    }

    #[Computed]
    public function countriesList()
    {
        return Country::orderBy('name')->get();
    }

    #[Computed]
    public function currenciesList()
    {
        return Currency::orderBy('code')->get();
    }

    #[Computed]
    public function chargeCategoriesList()
    {
        return ChargeCategory::orderBy('name')->get();
    }

    #[Computed]
    public function taxCodesList()
    {
        return TaxCode::orderBy('code')->get();
    }

    public function render()
    {
        return view('livewire.master.master-data-workbench');
    }
}
