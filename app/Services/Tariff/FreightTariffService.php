<?php

namespace App\Services\Tariff;

use App\Models\BusinessPartner;
use App\Models\Currency;
use App\Models\FreightTariff;
use App\Models\FreightTariffLine;
use App\Models\Location;
use App\Models\TariffSurchargeRule;
use App\Services\Sequence\NumberingSequenceService;
use App\Support\Tenancy\TenantContext;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class FreightTariffService
{
    public function __construct(
        protected NumberingSequenceService $sequenceService
    ) {}

    /**
     * Get or initialize baseline standard freight tariffs and surcharge rules.
     */
    public function seedBaselineTariffsIfNeeded(?int $companyId = null, ?int $branchId = null): void
    {
        $companyId = $companyId ?? (TenantContext::getCompanyId() ?: 1);
        $branchId = $branchId ?? (TenantContext::getBranchId() ?: 3);

        if (FreightTariff::where('company_id', $companyId)->count() > 0) {
            return;
        }

        $currencyUsd = Currency::where('code', 'USD')->first();

        // 1. Ocean FCL Export: VNSGN -> USLAX (Selling)
        $tariffLax = $this->createTariff([
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'tariff_name' => 'Biểu Cước Tuyến TP.HCM đi Los Angeles (USLAX) - Ocean FCL',
            'rate_type' => 'SELLING',
            'transport_mode' => 'OCEAN',
            'origin_port_code' => 'VNSGN',
            'destination_port_code' => 'USLAX',
            'currency_id' => $currencyUsd?->id,
            'currency_code' => 'USD',
            'transit_time_days' => 19,
            'routing_details' => 'Direct service qua Tân Cảng Cái Mép (TCIT)',
            'valid_from' => Carbon::now()->startOfMonth(),
            'valid_to' => Carbon::now()->addMonths(3)->endOfMonth(),
            'status' => 'ACTIVE',
            'notes' => 'Giá bán chuẩn cho hàng may mặc, đồ gỗ và tiêu dùng xuất khẩu',
        ], [
            ['charge_name' => 'Ocean Freight 20GP', 'rate_basis' => 'PER_20GP', 'unit_price' => 2150.0],
            ['charge_name' => 'Ocean Freight 40GP', 'rate_basis' => 'PER_40GP', 'unit_price' => 2650.0],
            ['charge_name' => 'Ocean Freight 40HC', 'rate_basis' => 'PER_40HC', 'unit_price' => 2850.0],
        ]);

        // 2. Ocean FCL Export: VNSGN -> USLAX (Buying from Maersk)
        $maersk = BusinessPartner::where('company_id', $companyId)
            ->where(function ($q) {
                $q->where('partner_code', 'like', '%MAERSK%')
                  ->orWhere('legal_name', 'like', '%Maersk%');
            })->first();

        $this->createTariff([
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'tariff_name' => 'Hợp Đồng Cước Đầu Vào Hãng Tàu Maersk - Tuyến US West Coast',
            'rate_type' => 'BUYING',
            'transport_mode' => 'OCEAN',
            'carrier_partner_id' => $maersk?->id,
            'origin_port_code' => 'VNSGN',
            'destination_port_code' => 'USLAX',
            'currency_id' => $currencyUsd?->id,
            'currency_code' => 'USD',
            'transit_time_days' => 18,
            'routing_details' => 'Maersk TP6 Service direct to APM Terminals Pier 400 LAX',
            'valid_from' => Carbon::now()->startOfMonth(),
            'valid_to' => Carbon::now()->addMonths(2)->endOfMonth(),
            'status' => 'ACTIVE',
            'notes' => 'Giá mua đại lý cam kết khối lượng 50 FEU/tháng',
        ], [
            ['charge_name' => 'Ocean Freight 20GP Buy', 'rate_basis' => 'PER_20GP', 'unit_price' => 1850.0],
            ['charge_name' => 'Ocean Freight 40GP Buy', 'rate_basis' => 'PER_40GP', 'unit_price' => 2300.0],
            ['charge_name' => 'Ocean Freight 40HC Buy', 'rate_basis' => 'PER_40HC', 'unit_price' => 2450.0],
        ]);

        // 3. Air Freight: SGN -> FRA (Frankfurt Airport)
        $this->createTariff([
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'tariff_name' => 'Biểu Cước Hàng Không Tuyến SGN - Frankfurt (FRA) Cargo',
            'rate_type' => 'SELLING',
            'transport_mode' => 'AIR',
            'origin_port_code' => 'SGN',
            'destination_port_code' => 'FRA',
            'currency_id' => $currencyUsd?->id,
            'currency_code' => 'USD',
            'transit_time_days' => 2,
            'routing_details' => 'Chuyến bay thẳng VN31 SGN-FRA',
            'valid_from' => Carbon::now()->startOfMonth(),
            'valid_to' => Carbon::now()->addMonth()->endOfMonth(),
            'status' => 'ACTIVE',
            'notes' => 'Cước hàng không chung (GCR). Phụ phí nhiên liệu & an ninh tính riêng theo kg.',
        ], [
            ['charge_name' => 'Air Freight Normal (-45kg)', 'rate_basis' => 'PER_KG_NORMAL', 'unit_price' => 6.50, 'min_amount' => 75.0],
            ['charge_name' => 'Air Freight +45kg', 'rate_basis' => 'PER_KG_45PLUS', 'unit_price' => 5.80],
            ['charge_name' => 'Air Freight +100kg', 'rate_basis' => 'PER_KG_100PLUS', 'unit_price' => 5.20],
            ['charge_name' => 'Air Freight +300kg', 'rate_basis' => 'PER_KG_300PLUS', 'unit_price' => 4.60],
            ['charge_name' => 'Air Freight +500kg', 'rate_basis' => 'PER_KG_500PLUS', 'unit_price' => 4.10],
        ]);

        // 4. Standard Surcharges Rules
        $surcharges = [
            ['code' => 'THC', 'name' => 'Terminal Handling Charge (THC Hồ Chí Minh)', 'mode' => 'OCEAN', 'basis' => 'PER_CONTAINER', 'price' => 140.0],
            ['code' => 'BAF', 'name' => 'Bunker Adjustment Factor (Phụ phí biến động giá dầu BAF)', 'mode' => 'OCEAN', 'basis' => 'PER_CONTAINER', 'price' => 85.0],
            ['code' => 'LSS', 'name' => 'Low Sulphur Surcharge (Phụ phí giảm thải lưu huỳnh LSS)', 'mode' => 'OCEAN', 'basis' => 'PER_CONTAINER', 'price' => 50.0],
            ['code' => 'FSC', 'name' => 'Fuel Surcharge Air Cargo (Phụ phí nhiên liệu máy bay FSC)', 'mode' => 'AIR', 'basis' => 'PER_KG', 'price' => 0.85],
            ['code' => 'SSC', 'name' => 'Security Surcharge Air Cargo (Phụ phí an ninh soi chiếu SSC)', 'mode' => 'AIR', 'basis' => 'PER_KG', 'price' => 0.15],
            ['code' => 'AWB', 'name' => 'Air Waybill Documentation Fee (Phí phát hành vận đơn AWB)', 'mode' => 'AIR', 'basis' => 'PER_SHIPMENT', 'price' => 35.0],
        ];

        foreach ($surcharges as $sc) {
            TariffSurchargeRule::firstOrCreate(
                ['company_id' => $companyId, 'surcharge_code' => $sc['code']],
                [
                    'branch_id' => $branchId,
                    'surcharge_name' => $sc['name'],
                    'transport_mode' => $sc['mode'],
                    'rate_basis' => $sc['basis'],
                    'unit_price' => $sc['price'],
                    'currency_code' => 'USD',
                    'is_active' => true,
                    'effective_from' => Carbon::now()->startOfYear(),
                    'effective_to' => Carbon::now()->endOfYear(),
                ]
            );
        }
    }

    /**
     * Create a new freight tariff with lines.
     */
    public function createTariff(array $data, array $lines = []): FreightTariff
    {
        $companyId = $data['company_id'] ?? (TenantContext::getCompanyId() ?: 1);
        $branchId = $data['branch_id'] ?? (TenantContext::getBranchId() ?: 3);

        try {
            $tariffCode = $this->sequenceService->generate('TARIFF', $branchId, $companyId);
        } catch (\Throwable) {
            $tariffCode = 'TRF26-' . str_pad((string) mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
        }

        return DB::transaction(function () use ($companyId, $branchId, $tariffCode, $data, $lines) {
            $tariff = FreightTariff::create([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'tariff_code' => $tariffCode,
                'tariff_name' => $data['tariff_name'],
                'rate_type' => $data['rate_type'] ?? 'SELLING',
                'transport_mode' => $data['transport_mode'] ?? 'OCEAN',
                'carrier_partner_id' => $data['carrier_partner_id'] ?? null,
                'customer_partner_id' => $data['customer_partner_id'] ?? null,
                'origin_location_id' => $data['origin_location_id'] ?? null,
                'destination_location_id' => $data['destination_location_id'] ?? null,
                'origin_port_code' => $data['origin_port_code'] ?? 'VNSGN',
                'destination_port_code' => $data['destination_port_code'] ?? 'USLAX',
                'currency_id' => $data['currency_id'] ?? null,
                'currency_code' => $data['currency_code'] ?? 'USD',
                'transit_time_days' => (int) ($data['transit_time_days'] ?? 0),
                'routing_details' => $data['routing_details'] ?? null,
                'valid_from' => Carbon::parse($data['valid_from'] ?? now()),
                'valid_to' => Carbon::parse($data['valid_to'] ?? now()->addMonths(1)),
                'status' => $data['status'] ?? 'ACTIVE',
                'notes' => $data['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);

            foreach ($lines as $line) {
                FreightTariffLine::create([
                    'freight_tariff_id' => $tariff->id,
                    'charge_code_id' => $line['charge_code_id'] ?? null,
                    'charge_name' => $line['charge_name'],
                    'charge_type' => $line['charge_type'] ?? 'FREIGHT',
                    'rate_basis' => $line['rate_basis'] ?? 'PER_40HC',
                    'unit_price' => (float) ($line['unit_price'] ?? 0),
                    'currency_code' => $line['currency_code'] ?? $tariff->currency_code,
                    'min_amount' => (float) ($line['min_amount'] ?? 0),
                    'is_mandatory' => $line['is_mandatory'] ?? true,
                    'notes' => $line['notes'] ?? null,
                ]);
            }

            return $tariff->load('lines');
        });
    }

    /**
     * Find active applicable tariffs for a given trade route.
     */
    public function findApplicableTariffs(
        string $transportMode,
        string $rateType = 'SELLING',
        ?string $originPort = null,
        ?string $destPort = null,
        ?int $carrierId = null,
        ?int $customerId = null
    ): Collection {
        $today = Carbon::today();

        $query = FreightTariff::with(['lines', 'carrier', 'customer'])
            ->where('transport_mode', $transportMode)
            ->where('rate_type', $rateType)
            ->where('status', 'ACTIVE')
            ->where('valid_from', '<=', $today)
            ->where('valid_to', '>=', $today);

        if (!empty($originPort)) {
            $query->where('origin_port_code', $originPort);
        }

        if (!empty($destPort)) {
            $query->where('destination_port_code', $destPort);
        }

        if ($carrierId) {
            $query->where(function ($q) use ($carrierId) {
                $q->where('carrier_partner_id', $carrierId)
                  ->orWhereNull('carrier_partner_id');
            });
        }

        if ($customerId) {
            $query->where(function ($q) use ($customerId) {
                $q->where('customer_partner_id', $customerId)
                  ->orWhereNull('customer_partner_id');
            });
        }

        return $query->get();
    }

    /**
     * Calculate auto-rating quote including base freight and surcharges.
     */
    public function calculateAutoRating(array $params): array
    {
        $mode = $params['transport_mode'] ?? 'OCEAN';
        $originPort = $params['origin_port_code'] ?? 'VNSGN';
        $destPort = $params['destination_port_code'] ?? 'USLAX';

        // 1. Find Selling Tariff
        $sellingTariff = $this->findApplicableTariffs($mode, 'SELLING', $originPort, $destPort)->first();
        // 2. Find Buying Tariff (Cost benchmark)
        $buyingTariff = $this->findApplicableTariffs($mode, 'BUYING', $originPort, $destPort)->first();

        $breakdowns = [];
        $totalSelling = 0.0;
        $totalBuying = 0.0;

        if ($mode === 'OCEAN') {
            $basis = $params['container_basis'] ?? 'PER_40HC';
            $qty = max(1, (int) ($params['container_quantity'] ?? 1));

            // Matching Selling Line
            $sellingLine = $sellingTariff?->lines->firstWhere('rate_basis', $basis)
                ?? $sellingTariff?->lines->first();
            $sellUnitPrice = $sellingLine ? (float) $sellingLine->unit_price : 2850.0;
            $sellBase = $sellUnitPrice * $qty;

            // Matching Buying Line
            $buyingLine = $buyingTariff?->lines->firstWhere('rate_basis', $basis)
                ?? $buyingTariff?->lines->first();
            $buyUnitPrice = $buyingLine ? (float) $buyingLine->unit_price : ($sellUnitPrice * 0.85);
            $buyBase = $buyUnitPrice * $qty;

            $breakdowns[] = [
                'charge_name' => "Ocean Freight ({$basis})",
                'rate_basis' => $basis,
                'quantity' => $qty,
                'sell_unit_price' => $sellUnitPrice,
                'sell_amount' => $sellBase,
                'buy_unit_price' => $buyUnitPrice,
                'buy_amount' => $buyBase,
            ];

            // Mandatory Ocean Surcharges (THC, BAF, LSS)
            $surchargeRules = TariffSurchargeRule::where('transport_mode', 'OCEAN')
                ->where('is_active', true)
                ->get();

            foreach ($surchargeRules as $sc) {
                $scAmt = (float) $sc->unit_price * $qty;
                $breakdowns[] = [
                    'charge_name' => $sc->surcharge_name,
                    'rate_basis' => $sc->rate_basis,
                    'quantity' => $qty,
                    'sell_unit_price' => (float) $sc->unit_price,
                    'sell_amount' => $scAmt,
                    'buy_unit_price' => (float) $sc->unit_price,
                    'buy_amount' => $scAmt, // pass-through cost
                ];
            }
        } elseif ($mode === 'AIR') {
            $weight = max(1.0, (float) ($params['chargeable_weight_kg'] ?? 100.0));

            // Determine appropriate weight break
            $rateBasis = match (true) {
                $weight >= 500 => 'PER_KG_500PLUS',
                $weight >= 300 => 'PER_KG_300PLUS',
                $weight >= 100 => 'PER_KG_100PLUS',
                $weight >= 45 => 'PER_KG_45PLUS',
                default => 'PER_KG_NORMAL',
            };

            $airLine = $sellingTariff?->lines->firstWhere('rate_basis', $rateBasis)
                ?? $sellingTariff?->lines->first();
            $sellUnitPrice = $airLine ? (float) $airLine->unit_price : 4.50;
            $sellBase = max((float) ($airLine?->min_amount ?? 0), $sellUnitPrice * $weight);

            $buyUnitPrice = $sellUnitPrice * 0.82;
            $buyBase = $buyUnitPrice * $weight;

            $breakdowns[] = [
                'charge_name' => "Air Freight ({$rateBasis})",
                'rate_basis' => $rateBasis,
                'quantity' => $weight,
                'sell_unit_price' => $sellUnitPrice,
                'sell_amount' => $sellBase,
                'buy_unit_price' => $buyUnitPrice,
                'buy_amount' => $buyBase,
            ];

            // Air Surcharges (FSC, SSC, AWB)
            $airSurcharges = TariffSurchargeRule::where('transport_mode', 'AIR')
                ->where('is_active', true)
                ->get();

            foreach ($airSurcharges as $sc) {
                $scQty = $sc->rate_basis === 'PER_SHIPMENT' ? 1 : $weight;
                $scAmt = (float) $sc->unit_price * $scQty;
                $breakdowns[] = [
                    'charge_name' => $sc->surcharge_name,
                    'rate_basis' => $sc->rate_basis,
                    'quantity' => $scQty,
                    'sell_unit_price' => (float) $sc->unit_price,
                    'sell_amount' => $scAmt,
                    'buy_unit_price' => (float) $sc->unit_price,
                    'buy_amount' => $scAmt,
                ];
            }
        }

        foreach ($breakdowns as $item) {
            $totalSelling += $item['sell_amount'];
            $totalBuying += $item['buy_amount'];
        }

        $grossProfit = round($totalSelling - $totalBuying, 2);
        $profitMargin = $totalSelling > 0 ? round(($grossProfit / $totalSelling) * 100, 1) : 0;

        return [
            'transport_mode' => $mode,
            'origin_port' => $originPort,
            'destination_port' => $destPort,
            'selling_tariff_code' => $sellingTariff?->tariff_code ?? 'BENCHMARK',
            'buying_tariff_code' => $buyingTariff?->tariff_code ?? 'BENCHMARK',
            'currency' => 'USD',
            'breakdowns' => $breakdowns,
            'total_selling' => round($totalSelling, 2),
            'total_buying' => round($totalBuying, 2),
            'projected_profit' => $grossProfit,
            'projected_margin_percent' => $profitMargin,
        ];
    }

    /**
     * Check for tariffs expiring within a threshold number of days.
     */
    public function checkExpiringTariffs(int $daysThreshold = 14): Collection
    {
        $today = Carbon::today();
        $targetDate = $today->copy()->addDays($daysThreshold);

        return FreightTariff::with(['carrier', 'customer'])
            ->where('status', 'ACTIVE')
            ->where('valid_to', '>=', $today)
            ->where('valid_to', '<=', $targetDate)
            ->orderBy('valid_to', 'asc')
            ->get();
    }
}
