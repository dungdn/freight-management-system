<?php

namespace App\Livewire\Analytics;

use App\Models\Branch;
use App\Services\Analytics\FreightAnalyticsService;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FreightAnalyticsDashboard extends Component
{
    public string $selectedPeriod = 'ALL';
    public ?int $selectedBranchId = null;
    public string $selectedMode = 'ALL';
    public string $activeTab = 'PROFITABILITY';
    public bool $showPrintReportModal = false;

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function filterPeriod(string $period): void
    {
        $this->selectedPeriod = $period;
    }

    public function filterMode(string $mode): void
    {
        $this->selectedMode = $mode;
    }

    public function filterBranch(?int $branchId): void
    {
        $this->selectedBranchId = $branchId ? (int) $branchId : null;
    }

    public function openPrintReport(): void
    {
        $this->showPrintReportModal = true;
    }

    public function closePrintReport(): void
    {
        $this->showPrintReportModal = false;
    }

    #[Computed]
    public function branches()
    {
        return Branch::orderBy('name')->get();
    }

    #[Computed]
    public function kpis(): array
    {
        return app(FreightAnalyticsService::class)->getExecutiveKpis(
            $this->selectedPeriod,
            $this->selectedBranchId,
            $this->selectedMode
        );
    }

    #[Computed]
    public function customerProfitability()
    {
        return app(FreightAnalyticsService::class)->getProfitabilityByCustomer(
            $this->selectedPeriod,
            $this->selectedBranchId,
            10
        );
    }

    #[Computed]
    public function carrierPerformance()
    {
        return app(FreightAnalyticsService::class)->getProfitabilityByCarrier(
            $this->selectedPeriod,
            $this->selectedBranchId,
            10
        );
    }

    #[Computed]
    public function tradeLaneVolume()
    {
        return app(FreightAnalyticsService::class)->getVolumeThroughputByTradeLane(
            $this->selectedPeriod,
            $this->selectedBranchId,
            10
        );
    }

    #[Computed]
    public function agingSummary(): array
    {
        return app(FreightAnalyticsService::class)->getArApAgingSummary($this->selectedBranchId);
    }

    #[Computed]
    public function exceptions(): array
    {
        return app(FreightAnalyticsService::class)->getOperationalExceptionsAndDelays($this->selectedBranchId);
    }

    /**
     * Export customer profitability to CSV.
     */
    public function exportCsv(): StreamedResponse
    {
        $customers = $this->customerProfitability();

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
        ];

        return response()->streamDownload(function () use ($customers) {
            $handle = fopen('php://output', 'w');
            // Add UTF-8 BOM for Excel compatibility
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, ['Customer Code', 'Customer Name', 'Shipments', 'Total Revenue (VND)', 'Total Cost (VND)', 'Gross Profit (VND)', 'Margin %']);

            foreach ($customers as $c) {
                fputcsv($handle, [
                    $c['code'],
                    $c['name'],
                    $c['shipment_count'],
                    number_format($c['total_revenue'], 0, '.', ','),
                    number_format($c['total_cost'], 0, '.', ','),
                    number_format($c['gross_profit'], 0, '.', ','),
                    $c['profit_margin_percent'].'%',
                ]);
            }

            fclose($handle);
        }, 'fms-profitability-report-'.date('YmdHis').'.csv', $headers);
    }

    public function render()
    {
        return view('livewire.analytics.freight-analytics-dashboard');
    }
}
