<?php

namespace App\Services\Master;

use App\Models\Airport;
use App\Models\Branch;
use App\Models\ChargeCategory;
use App\Models\ChargeCode;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Department;
use App\Models\ExchangeRate;
use App\Models\NumberingSequence;
use App\Models\Port;
use App\Services\System\EnterpriseGovernanceService;
use App\Support\Tenancy\TenantContext;
use Carbon\Carbon;

class MasterDataService
{
    public function __construct(
        protected EnterpriseGovernanceService $governanceService
    ) {}

    public function createPort(array $data): Port
    {
        $port = Port::create([
            'country_id' => $data['country_id'] ?? Country::where('iso2', 'VN')->value('id') ?? Country::first()?->id,
            'unlocode' => strtoupper(trim($data['unlocode'])),
            'name' => trim($data['name']),
            'port_type' => $data['port_type'] ?? 'SEAPORT',
            'timezone' => $data['timezone'] ?? 'Asia/Ho_Chi_Minh',
            'is_active' => true,
        ]);

        $this->governanceService->recordAuditLog(
            module: 'SYSTEM',
            action: 'PORT_CREATED',
            summary: "Thêm cảng biển mới {$port->unlocode} - {$port->name}",
            entityType: 'Port',
            entityId: $port->id,
            entityReference: $port->unlocode
        );

        return $port;
    }

    public function togglePortActive(Port $port): Port
    {
        $port->update(['is_active' => !$port->is_active]);

        return $port->fresh();
    }

    public function createAirport(array $data): Airport
    {
        $airport = Airport::create([
            'country_id' => $data['country_id'] ?? Country::where('iso2', 'VN')->value('id') ?? Country::first()?->id,
            'iata_code' => strtoupper(trim($data['iata_code'])),
            'icao_code' => !empty($data['icao_code']) ? strtoupper(trim($data['icao_code'])) : null,
            'name' => trim($data['name']),
            'timezone' => $data['timezone'] ?? 'Asia/Ho_Chi_Minh',
            'is_active' => true,
        ]);

        $this->governanceService->recordAuditLog(
            module: 'SYSTEM',
            action: 'AIRPORT_CREATED',
            summary: "Thêm sân bay mới {$airport->iata_code} - {$airport->name}",
            entityType: 'Airport',
            entityId: $airport->id,
            entityReference: $airport->iata_code
        );

        return $airport;
    }

    public function toggleAirportActive(Airport $airport): Airport
    {
        $airport->update(['is_active' => !$airport->is_active]);

        return $airport->fresh();
    }

    public function createChargeCode(array $data): ChargeCode
    {
        $companyId = $data['company_id'] ?? (TenantContext::getCompanyId() ?: 1);
        $categoryId = $data['charge_category_id'] ?? ChargeCategory::first()?->id;

        $charge = ChargeCode::create([
            'company_id' => $companyId,
            'charge_category_id' => $categoryId,
            'code' => strtoupper(trim($data['code'])),
            'name' => trim($data['name']),
            'default_unit' => strtoupper(trim($data['default_unit'] ?? 'CONTAINER')),
            'tax_code_id' => $data['tax_code_id'] ?? null,
            'is_taxable' => (bool) ($data['is_taxable'] ?? true),
            'is_active' => true,
        ]);

        $this->governanceService->recordAuditLog(
            module: 'SYSTEM',
            action: 'CHARGE_CODE_CREATED',
            summary: "Tạo mã phí vận tải {$charge->code} - {$charge->name} (ĐVT: {$charge->default_unit})",
            entityType: 'ChargeCode',
            entityId: $charge->id,
            entityReference: $charge->code,
            companyId: $companyId
        );

        return $charge;
    }

    public function toggleChargeCodeActive(ChargeCode $charge): ChargeCode
    {
        $charge->update(['is_active' => !$charge->is_active]);

        return $charge->fresh();
    }

    public function createExchangeRate(array $data): ExchangeRate
    {
        $companyId = $data['company_id'] ?? (TenantContext::getCompanyId() ?: 1);
        $vndId = Currency::where('code', 'VND')->value('id');

        $fx = ExchangeRate::create([
            'company_id' => $companyId,
            'from_currency_id' => $data['from_currency_id'],
            'to_currency_id' => $data['to_currency_id'] ?? $vndId,
            'rate_type' => strtoupper($data['rate_type'] ?? 'COMMERCIAL'),
            'rate' => (float) $data['rate'],
            'effective_at' => Carbon::parse($data['effective_at'] ?? now()),
            'source' => strtoupper(trim($data['source'] ?? 'VCB')),
            'created_by' => auth()->id(),
        ]);

        $fx->load(['fromCurrency', 'toCurrency']);

        $this->governanceService->recordAuditLog(
            module: 'ACCOUNTING',
            action: 'EXCHANGE_RATE_UPDATED',
            summary: "Cập nhật tỷ giá {$fx->fromCurrency?->code}/{$fx->toCurrency?->code} = " . number_format((float) $fx->rate, 2, ',', '.') . " (Nguồn: {$fx->source})",
            entityType: 'ExchangeRate',
            entityId: $fx->id,
            entityReference: "{$fx->fromCurrency?->code}-{$fx->toCurrency?->code}",
            newValues: ['rate' => (float) $fx->rate, 'rate_type' => $fx->rate_type, 'source' => $fx->source],
            companyId: $companyId
        );

        return $fx;
    }

    public function createBranch(array $data): Branch
    {
        $companyId = $data['company_id'] ?? (TenantContext::getCompanyId() ?: 1);

        $branch = Branch::create([
            'company_id' => $companyId,
            'code' => strtoupper(trim($data['code'])),
            'name' => trim($data['name']),
            'timezone' => $data['timezone'] ?? 'Asia/Ho_Chi_Minh',
            'is_head_office' => (bool) ($data['is_head_office'] ?? false),
            'is_active' => true,
        ]);

        $this->governanceService->recordAuditLog(
            module: 'SYSTEM',
            action: 'BRANCH_CREATED',
            summary: "Khởi tạo chi nhánh mới {$branch->code} - {$branch->name}",
            entityType: 'Branch',
            entityId: $branch->id,
            entityReference: $branch->code,
            companyId: $companyId
        );

        return $branch;
    }

    public function toggleBranchActive(Branch $branch): Branch
    {
        $branch->update(['is_active' => !$branch->is_active]);

        return $branch->fresh();
    }

    public function upsertNumberingSequence(array $data): NumberingSequence
    {
        $companyId = $data['company_id'] ?? (TenantContext::getCompanyId() ?: 1);
        $docType = strtoupper(trim($data['document_type']));
        $periodKey = trim($data['period_key'] ?? date('Y'));
        $branchScopeId = (int) ($data['branch_scope_id'] ?? 0);

        $seq = NumberingSequence::updateOrCreate(
            [
                'company_id' => $companyId,
                'branch_scope_id' => $branchScopeId,
                'document_type' => $docType,
                'period_key' => $periodKey,
            ],
            [
                'prefix' => strtoupper(trim($data['prefix'])),
                'padding' => max(3, min(10, (int) ($data['padding'] ?? 5))),
                'next_number' => max(1, (int) ($data['next_number'] ?? 1)),
                'reset_policy' => strtoupper($data['reset_policy'] ?? 'YEARLY'),
            ]
        );

        $this->governanceService->recordAuditLog(
            module: 'SYSTEM',
            action: 'SEQUENCE_CONFIGURED',
            summary: "Cấu hình dải số chứng từ {$seq->document_type}: tiền tố {$seq->prefix}, số tiếp theo {$seq->next_number}",
            entityType: 'NumberingSequence',
            entityId: $seq->id,
            entityReference: $seq->document_type,
            severity: 'WARNING',
            companyId: $companyId
        );

        return $seq;
    }

    public function previewNextNumber(NumberingSequence $seq): string
    {
        return $seq->prefix . str_pad((string) $seq->next_number, $seq->padding, '0', STR_PAD_LEFT);
    }

    public function getMasterDataKPIs(?int $companyId = null): array
    {
        $companyId = $companyId ?? (TenantContext::getCompanyId() ?: 1);

        $portsCount = Port::where('is_active', true)->count();
        $airportsCount = Airport::where('is_active', true)->count();
        $chargesCount = ChargeCode::withoutGlobalScopes()->where('company_id', $companyId)->where('is_active', true)->count();
        $fxRatesCount = ExchangeRate::withoutGlobalScopes()->where('company_id', $companyId)->count();
        $branchesCount = Branch::withoutGlobalScopes()->where('company_id', $companyId)->where('is_active', true)->count();
        $departmentsCount = Department::withoutGlobalScopes()->where('company_id', $companyId)->count();
        $sequencesCount = NumberingSequence::withoutGlobalScopes()->where('company_id', $companyId)->count();

        $usdId = Currency::where('code', 'USD')->value('id');
        $vndId = Currency::where('code', 'VND')->value('id');
        $latestUsdVnd = ExchangeRate::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('from_currency_id', $usdId)
            ->where('to_currency_id', $vndId)
            ->orderByDesc('effective_at')
            ->orderByDesc('id')
            ->value('rate') ?? 25400;

        return [
            'ports_count' => $portsCount,
            'airports_count' => $airportsCount,
            'charges_count' => $chargesCount,
            'fx_rates_count' => $fxRatesCount,
            'latest_usd_vnd' => (float) $latestUsdVnd,
            'branches_count' => $branchesCount,
            'departments_count' => $departmentsCount,
            'sequences_count' => $sequencesCount,
        ];
    }
}
