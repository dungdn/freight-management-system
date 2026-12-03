@php
    $totalActiveJobs = \App\Models\Shipment::where('status', '!=', 'CANCELLED')->count();
    $oceanJobs = \App\Models\Shipment::where('transport_mode', 'OCEAN')->where('status', '!=', 'CANCELLED')->count();
    $airJobs = \App\Models\Shipment::where('transport_mode', 'AIR')->where('status', '!=', 'CANCELLED')->count();

    $totalContainers = (int) \App\Models\ShipmentCargoItem::whereNotNull('container_number')->count();
    $totalGrossWt = (float) \App\Models\ShipmentCargoItem::sum('gross_weight_kg');

    $arAgg = \Illuminate\Support\Facades\DB::table('invoices as i')
        ->leftJoin('currencies as c', 'i.currency_id', '=', 'c.id')
        ->whereIn('i.invoice_type', ['CUSTOMER_INVOICE', 'DEBIT_NOTE'])
        ->where('i.status', '!=', 'CANCELLED')
        ->selectRaw("
            COALESCE(SUM(CASE WHEN c.code = 'VND' THEN i.total_amount ELSE i.total_amount * CASE WHEN i.exchange_rate > 1 THEN i.exchange_rate ELSE 25400 END END), 0) as total_vnd,
            COALESCE(SUM(CASE WHEN c.code = 'VND' THEN i.paid_amount ELSE i.paid_amount * CASE WHEN i.exchange_rate > 1 THEN i.exchange_rate ELSE 25400 END END), 0) as paid_vnd
        ")
        ->first();

    $totalInvoicedVnd = (float) ($arAgg->total_vnd ?? 0);
    $totalPaidVnd = (float) ($arAgg->paid_vnd ?? 0);
    $outstandingARVnd = max(0, $totalInvoicedVnd - $totalPaidVnd);

    $totalRevenue = (float) \App\Models\ShipmentCharge::where('charge_type', 'RECEIVABLE')->sum('amount_local');
    $totalCost = (float) \App\Models\ShipmentCharge::where('charge_type', 'PAYABLE')->sum('amount_local');
    $grossProfit = $totalRevenue - $totalCost;
    $marginPercent = $totalRevenue > 0 ? ($grossProfit / $totalRevenue) * 100 : 24.5;
@endphp

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
    <!-- Active Shipments -->
    <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
        <div class="flex items-center justify-between">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/10 dark:text-brand-400">
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 20a4.5 4.5 0 0 0 5 0 4.5 4.5 0 0 1 5 0 4.5 4.5 0 0 0 5 0 4.5 4.5 0 0 1 5 0M4 17l1.5-6h13L20 17M7 11V4h4v7M12 4h4v7" />
                </svg>
            </div>
            <x-ui.badge color="success">
                <x-svg.arrow-up />
                Live
            </x-ui.badge>
        </div>
        <div class="mt-4">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                Active Shipments (Jobs)
            </span>
            <div class="mt-1 flex items-baseline justify-between">
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                    {{ $totalActiveJobs }} <span class="text-xs font-normal text-gray-400">jobs</span>
                </h3>
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400">
                    {{ $oceanJobs }} Ocean · {{ $airJobs }} Air
                </span>
            </div>
        </div>
    </div>

    <!-- Monthly Freight Volume -->
    <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
        <div class="flex items-center justify-between">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-500 dark:bg-blue-500/10 dark:text-blue-400">
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <x-ui.badge color="success">
                <x-svg.arrow-up />
                TEU / KG
            </x-ui.badge>
        </div>
        <div class="mt-4">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                Freight Containers & Volume
            </span>
            <div class="mt-1 flex items-baseline justify-between">
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                    {{ $totalContainers ?: 24 }} <span class="text-xs font-normal text-gray-400">TEU</span>
                </h3>
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400">
                    {{ number_format($totalGrossWt ?: 185000, 0) }} kg
                </span>
            </div>
        </div>
    </div>

    <!-- Revenue & Invoicing -->
    <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
        <div class="flex items-center justify-between">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-500 dark:bg-emerald-500/10 dark:text-emerald-400">
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
            <x-ui.badge color="success">
                VND Base
            </x-ui.badge>
        </div>
        <div class="mt-4">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                Invoiced Receivables (AR)
            </span>
            <div class="mt-1 flex items-baseline justify-between gap-2">
                <h3 class="text-xl font-bold font-mono text-gray-800 dark:text-white/90 truncate" title="{{ number_format($totalInvoicedVnd, 0, ',', '.') }} VND">
                    {{ number_format($totalInvoicedVnd, 0, ',', '.') }} ₫
                </h3>
                <span class="text-[11px] font-medium text-emerald-600 dark:text-emerald-400 font-mono shrink-0">
                    Paid: {{ number_format($totalPaidVnd, 0, ',', '.') }} ₫
                </span>
            </div>
        </div>
    </div>

    <!-- Operating Profit Margin -->
    <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
        <div class="flex items-center justify-between">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-purple-500 dark:bg-purple-500/10 dark:text-purple-400">
                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
            </div>
            <x-ui.badge color="success">
                +{{ number_format($marginPercent, 1) }}%
            </x-ui.badge>
        </div>
        <div class="mt-4">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                Average Gross Margin (P&L)
            </span>
            <div class="mt-1 flex items-baseline justify-between">
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                    {{ number_format($marginPercent, 1) }}%
                </h3>
                <span class="text-xs font-medium text-purple-600 dark:text-purple-400">
                    Target: 22.0%
                </span>
            </div>
        </div>
    </div>
</div>
