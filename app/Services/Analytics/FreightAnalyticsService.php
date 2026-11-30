<?php

namespace App\Services\Analytics;

use App\Models\BusinessPartner;
use App\Models\ContainerTracking;
use App\Models\Invoice;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentCargoItem;
use App\Models\ShipmentCharge;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class FreightAnalyticsService
{
    /**
     * Get high-level executive KPI metrics.
     */
    public function getExecutiveKpis(?string $period = 'ALL', ?int $branchId = null, ?string $mode = null): array
    {
        $shipmentsQuery = Shipment::query()->where('status', '!=', 'CANCELLED');
        $this->applyScopeFilters($shipmentsQuery, $period, $branchId, $mode);

        $shipmentIds = (clone $shipmentsQuery)->pluck('id')->toArray();
        $totalShipments = count($shipmentIds);

        $oceanShipments = (clone $shipmentsQuery)->where('transport_mode', 'OCEAN')->count();
        $airShipments = (clone $shipmentsQuery)->where('transport_mode', 'AIR')->count();
        $truckShipments = (clone $shipmentsQuery)->whereIn('transport_mode', ['LAND', 'INLAND_TRUCKING'])->count();
        $closedJobs = (clone $shipmentsQuery)->whereNotNull('financial_closed_at')->count();

        // Cargo volume metrics
        $cargoQuery = ShipmentCargoItem::whereIn('shipment_id', $shipmentIds);
        $totalContainers = (clone $cargoQuery)->whereNotNull('container_number')->count();

        // Estimate TEU: 40' containers count as 2 TEU, 20' count as 1 TEU
        $totalTeu = (int) (clone $cargoQuery)->whereNotNull('container_number')->count();
        $totalCbm = (float) (clone $cargoQuery)->sum('volume_cbm');
        $totalGrossWeightKg = (float) (clone $cargoQuery)->sum('gross_weight_kg');
        $totalChargeableWeightKg = (float) (clone $cargoQuery)->sum('chargeable_weight_kg');

        // Financial metrics from ShipmentCharge
        $chargesQuery = ShipmentCharge::whereIn('shipment_id', $shipmentIds)->where('status', '!=', 'CANCELLED');
        $totalRevenue = (float) (clone $chargesQuery)->where('charge_type', 'RECEIVABLE')->sum('amount_local');
        $totalCost = (float) (clone $chargesQuery)->where('charge_type', 'PAYABLE')->sum('amount_local');
        $grossProfit = $totalRevenue - $totalCost;
        $profitMarginPercent = $totalRevenue > 0 ? round(($grossProfit / $totalRevenue) * 100, 2) : 0.0;

        // AR/AP Metrics from Invoices
        $invoicesQuery = Invoice::query()->where('status', '!=', 'CANCELLED');
        if ($branchId) {
            $invoicesQuery->where('branch_id', $branchId);
        }
        $this->applyDateFilter($invoicesQuery, $period, 'issue_date');

        $arInvoices = (clone $invoicesQuery)->whereIn('invoice_type', ['CUSTOMER_INVOICE', 'DEBIT_NOTE'])->get();
        $totalInvoicedAr = (float) $arInvoices->sum('total_amount');
        $totalPaidAr = (float) $arInvoices->sum('paid_amount');
        $outstandingAr = max(0, $totalInvoicedAr - $totalPaidAr);

        $now = Carbon::now()->startOfDay();
        $overdueAr = (float) $arInvoices
            ->filter(fn($inv) => $inv->due_date && Carbon::parse($inv->due_date)->startOfDay()->isPast() && ($inv->total_amount - $inv->paid_amount) > 0)
            ->sum(fn($inv) => max(0, $inv->total_amount - $inv->paid_amount));

        $apInvoices = (clone $invoicesQuery)->whereIn('invoice_type', ['VENDOR_BILL', 'CREDIT_NOTE'])->get();
        $totalBilledAp = (float) $apInvoices->sum('total_amount');
        $totalPaidAp = (float) $apInvoices->sum('paid_amount');
        $outstandingAp = max(0, $totalBilledAp - $totalPaidAp);

        return [
            'total_shipments' => $totalShipments,
            'ocean_shipments' => $oceanShipments,
            'air_shipments' => $airShipments,
            'truck_shipments' => $truckShipments,
            'closed_jobs' => $closedJobs,
            'total_containers' => $totalContainers,
            'total_teu' => $totalTeu,
            'total_cbm' => round($totalCbm, 2),
            'total_gross_weight_kg' => round($totalGrossWeightKg, 2),
            'total_chargeable_weight_kg' => round($totalChargeableWeightKg, 2),
            'total_revenue' => $totalRevenue,
            'total_cost' => $totalCost,
            'gross_profit' => $grossProfit,
            'profit_margin_percent' => $profitMarginPercent,
            'outstanding_ar' => $outstandingAr,
            'overdue_ar' => $overdueAr,
            'outstanding_ap' => $outstandingAp,
        ];
    }

    /**
     * Get profitability breakdown by customer.
     */
    public function getProfitabilityByCustomer(?string $period = 'ALL', ?int $branchId = null, int $limit = 10): Collection
    {
        $shipmentsQuery = Shipment::query()->where('status', '!=', 'CANCELLED')->with(['customer', 'charges']);
        $this->applyScopeFilters($shipmentsQuery, $period, $branchId);

        $shipments = $shipmentsQuery->get();

        $byCustomer = $shipments->groupBy('customer_id')->map(function ($group) {
            $customer = $group->first()->customer;
            $customerName = $customer ? $customer->display_name : 'Unknown Customer';
            $customerCode = $customer ? $customer->code : 'N/A';

            $totalRevenue = 0.0;
            $totalCost = 0.0;
            $totalContainers = 0;

            foreach ($group as $shipment) {
                foreach ($shipment->charges as $charge) {
                    if ($charge->status === 'CANCELLED') {
                        continue;
                    }
                    if ($charge->charge_type === 'RECEIVABLE') {
                        $totalRevenue += (float) $charge->amount_local;
                    } elseif ($charge->charge_type === 'PAYABLE') {
                        $totalCost += (float) $charge->amount_local;
                    }
                }
            }

            $grossProfit = $totalRevenue - $totalCost;
            $margin = $totalRevenue > 0 ? round(($grossProfit / $totalRevenue) * 100, 2) : 0.0;

            return [
                'partner_id' => $group->first()->customer_id,
                'name' => $customerName,
                'code' => $customerCode,
                'shipment_count' => $group->count(),
                'total_revenue' => $totalRevenue,
                'total_cost' => $totalCost,
                'gross_profit' => $grossProfit,
                'profit_margin_percent' => $margin,
            ];
        });

        return $byCustomer->sortByDesc('gross_profit')->values()->take($limit);
    }

    /**
     * Get carrier performance & cost breakdown.
     */
    public function getProfitabilityByCarrier(?string $period = 'ALL', ?int $branchId = null, int $limit = 10): Collection
    {
        $shipmentsQuery = Shipment::query()
            ->where('status', '!=', 'CANCELLED')
            ->whereNotNull('carrier_partner_id')
            ->with(['carrier', 'charges', 'cargoItems']);

        $this->applyScopeFilters($shipmentsQuery, $period, $branchId);

        $shipments = $shipmentsQuery->get();

        $byCarrier = $shipments->groupBy('carrier_partner_id')->map(function ($group) {
            $carrier = $group->first()->carrier;
            $carrierName = $carrier ? $carrier->display_name : 'Direct Carrier';
            $carrierCode = $carrier ? $carrier->code : 'N/A';

            $totalCost = 0.0;
            $totalContainers = 0;

            foreach ($group as $shipment) {
                $totalContainers += $shipment->cargoItems->whereNotNull('container_number')->count();
                foreach ($shipment->charges as $charge) {
                    if ($charge->status !== 'CANCELLED' && $charge->charge_type === 'PAYABLE') {
                        $totalCost += (float) $charge->amount_local;
                    }
                }
            }

            $count = $group->count();
            $avgCost = $count > 0 ? round($totalCost / $count, 2) : 0.0;

            return [
                'carrier_id' => $group->first()->carrier_partner_id,
                'name' => $carrierName,
                'code' => $carrierCode,
                'shipment_count' => $count,
                'containers_count' => $totalContainers,
                'total_cost' => $totalCost,
                'avg_cost_per_job' => $avgCost,
            ];
        });

        return $byCarrier->sortByDesc('shipment_count')->values()->take($limit);
    }

    /**
     * Get volume throughput and profitability by trade lane (origin -> destination).
     */
    public function getVolumeThroughputByTradeLane(?string $period = 'ALL', ?int $branchId = null, int $limit = 10): Collection
    {
        $shipmentsQuery = Shipment::query()
            ->where('status', '!=', 'CANCELLED')
            ->with(['originLocation', 'destinationLocation', 'charges', 'cargoItems']);

        $this->applyScopeFilters($shipmentsQuery, $period, $branchId);

        $shipments = $shipmentsQuery->get();

        $byLane = $shipments->groupBy(function ($s) {
            $origin = $s->originLocation ? ($s->originLocation->unlocode ?: $s->originLocation->name) : 'ORIGIN';
            $dest = $s->destinationLocation ? ($s->destinationLocation->unlocode ?: $s->destinationLocation->name) : 'DEST';
            return "{$origin} → {$dest}";
        })->map(function ($group, $laneKey) {
            $totalRevenue = 0.0;
            $totalCost = 0.0;
            $totalTeu = 0;
            $totalCbm = 0.0;

            foreach ($group as $shipment) {
                $totalTeu += $shipment->cargoItems->whereNotNull('container_number')->count();
                $totalCbm += (float) $shipment->cargoItems->sum('volume_cbm');
                foreach ($shipment->charges as $charge) {
                    if ($charge->status === 'CANCELLED') {
                        continue;
                    }
                    if ($charge->charge_type === 'RECEIVABLE') {
                        $totalRevenue += (float) $charge->amount_local;
                    } elseif ($charge->charge_type === 'PAYABLE') {
                        $totalCost += (float) $charge->amount_local;
                    }
                }
            }

            $grossProfit = $totalRevenue - $totalCost;

            return [
                'lane' => $laneKey,
                'mode' => $group->first()->transport_mode,
                'shipment_count' => $group->count(),
                'teu' => $totalTeu,
                'cbm' => round($totalCbm, 2),
                'total_revenue' => $totalRevenue,
                'total_cost' => $totalCost,
                'gross_profit' => $grossProfit,
            ];
        });

        return $byLane->sortByDesc('shipment_count')->values()->take($limit);
    }

    /**
     * Get AR and AP Aging Analysis buckets (Current, 1-30, 31-60, 61-90, >90 days).
     */
    public function getArApAgingSummary(?int $branchId = null): array
    {
        $now = Carbon::now()->startOfDay();

        $invoicesQuery = Invoice::query()->where('status', '!=', 'CANCELLED');
        if ($branchId) {
            $invoicesQuery->where('branch_id', $branchId);
        }

        $allInvoices = $invoicesQuery->get();

        $arBuckets = [
            'current' => 0.0,
            '1_30' => 0.0,
            '31_60' => 0.0,
            '61_90' => 0.0,
            'over_90' => 0.0,
            'total' => 0.0,
        ];

        $apBuckets = [
            'current' => 0.0,
            '1_30' => 0.0,
            '31_60' => 0.0,
            '61_90' => 0.0,
            'over_90' => 0.0,
            'total' => 0.0,
        ];

        foreach ($allInvoices as $inv) {
            $balance = max(0, (float) $inv->total_amount - (float) $inv->paid_amount);
            if ($balance <= 0) {
                continue;
            }

            $isAr = in_array($inv->invoice_type, ['CUSTOMER_INVOICE', 'DEBIT_NOTE']);

            if ($isAr) {
                $arBuckets['total'] += $balance;
                if (!$inv->due_date || Carbon::parse($inv->due_date)->startOfDay()->greaterThanOrEqualTo($now)) {
                    $arBuckets['current'] += $balance;
                } else {
                    $daysOverdue = Carbon::parse($inv->due_date)->startOfDay()->diffInDays($now);
                    if ($daysOverdue <= 30) {
                        $arBuckets['1_30'] += $balance;
                    } elseif ($daysOverdue <= 60) {
                        $arBuckets['31_60'] += $balance;
                    } elseif ($daysOverdue <= 90) {
                        $arBuckets['61_90'] += $balance;
                    } else {
                        $arBuckets['over_90'] += $balance;
                    }
                }
            } else {
                $apBuckets['total'] += $balance;
                if (!$inv->due_date || Carbon::parse($inv->due_date)->startOfDay()->greaterThanOrEqualTo($now)) {
                    $apBuckets['current'] += $balance;
                } else {
                    $daysOverdue = Carbon::parse($inv->due_date)->startOfDay()->diffInDays($now);
                    if ($daysOverdue <= 30) {
                        $apBuckets['1_30'] += $balance;
                    } elseif ($daysOverdue <= 60) {
                        $apBuckets['31_60'] += $balance;
                    } elseif ($daysOverdue <= 90) {
                        $apBuckets['61_90'] += $balance;
                    } else {
                        $apBuckets['over_90'] += $balance;
                    }
                }
            }
        }

        return [
            'ar' => $arBuckets,
            'ap' => $apBuckets,
        ];
    }

    /**
     * Get operational exceptions, delays and pending closures.
     */
    public function getOperationalExceptionsAndDelays(?int $branchId = null): array
    {
        $now = Carbon::now();

        // 1. Delayed shipments: Active shipments past ETA without ATA
        $delayedShipmentsQuery = Shipment::query()
            ->whereNotIn('status', ['COMPLETED', 'CANCELLED'])
            ->whereNotNull('eta')
            ->where('eta', '<', $now)
            ->whereNull('actual_arrival')
            ->with(['customer', 'carrier', 'originLocation', 'destinationLocation']);

        if ($branchId) {
            $delayedShipmentsQuery->where('branch_id', $branchId);
        }

        $delayedShipments = $delayedShipmentsQuery->orderBy('eta')->take(10)->get();

        // 2. Overdue Container Demurrage & Detention
        $containerDemDet = ContainerTracking::query()
            ->where(function ($q) {
                $q->where('demurrage_overdue_days', '>', 0)
                  ->orWhere('detention_overdue_days', '>', 0)
                  ->orWhere('demurrage_charge_amount', '>', 0);
            })
            ->with(['shipment.customer'])
            ->orderByDesc('demurrage_charge_amount')
            ->take(10)
            ->get();

        // 3. Operational closed but pending financial closing for > 5 days
        $pendingFinancialClosingQuery = Shipment::query()
            ->whereNotNull('operational_closed_at')
            ->whereNull('financial_closed_at')
            ->where('operational_closed_at', '<', $now->copy()->subDays(5))
            ->with(['customer', 'operationalCloser']);

        if ($branchId) {
            $pendingFinancialClosingQuery->where('branch_id', $branchId);
        }

        $pendingFinancialClosings = $pendingFinancialClosingQuery->orderBy('operational_closed_at')->take(10)->get();

        return [
            'delayed_shipments' => $delayedShipments,
            'container_alerts' => $containerDemDet,
            'pending_financial_closings' => $pendingFinancialClosings,
        ];
    }

    /**
     * Helper to apply period, branch and mode filters.
     */
    protected function applyScopeFilters(Builder $query, ?string $period, ?int $branchId = null, ?string $mode = null): void
    {
        $this->applyDateFilter($query, $period, 'created_at');

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        if ($mode && $mode !== 'ALL') {
            $query->where('transport_mode', $mode);
        }
    }

    /**
     * Apply date range based on standard period presets.
     */
    protected function applyDateFilter(Builder $query, ?string $period, string $column = 'created_at'): void
    {
        if (empty($period) || $period === 'ALL') {
            return;
        }

        $now = Carbon::now();

        switch ($period) {
            case 'THIS_MONTH':
                $query->whereBetween($column, [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()]);
                break;
            case 'LAST_MONTH':
                $lastMonth = $now->copy()->subMonth();
                $query->whereBetween($column, [$lastMonth->copy()->startOfMonth(), $lastMonth->copy()->endOfMonth()]);
                break;
            case 'THIS_QUARTER':
                $query->whereBetween($column, [$now->copy()->startOfQuarter(), $now->copy()->endOfQuarter()]);
                break;
            case 'THIS_YEAR':
                $query->whereBetween($column, [$now->copy()->startOfYear(), $now->copy()->endOfYear()]);
                break;
        }
    }
}
