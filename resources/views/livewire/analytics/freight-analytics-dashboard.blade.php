<div class="space-y-6">
    <!-- Top Filter & Action Bar -->
    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-xs dark:border-gray-800 dark:bg-white/3">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <!-- Filter Controls -->
            <div class="flex flex-wrap items-center gap-3">
                <!-- Period Filter -->
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-1">
                        Kỳ Báo Cáo (Period)
                    </label>
                    <select wire:model.live="selectedPeriod"
                        class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 shadow-xs focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200">
                        <option value="ALL">Toàn bộ thời gian (All Time)</option>
                        <option value="THIS_MONTH">Tháng này (This Month)</option>
                        <option value="LAST_MONTH">Tháng trước (Last Month)</option>
                        <option value="THIS_QUARTER">Quý này (This Quarter)</option>
                        <option value="THIS_YEAR">Năm nay (Year to Date)</option>
                    </select>
                </div>

                <!-- Branch Filter -->
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-1">
                        Chi Nhánh (Branch)
                    </label>
                    <select wire:model.live="selectedBranchId"
                        class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 shadow-xs focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200">
                        <option value="">Tất cả Chi nhánh (All Branches)</option>
                        @foreach ($this->branches as $branch)
                            <option value="{{ $branch->id }}">{{ $branch->code }} - {{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Transport Mode Filter -->
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-1">
                        Phương Thức (Mode)
                    </label>
                    <select wire:model.live="selectedMode"
                        class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 shadow-xs focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200">
                        <option value="ALL">Tất cả phương thức</option>
                        <option value="OCEAN">Đường Biển (Ocean FCL/LCL)</option>
                        <option value="AIR">Đường Hàng Không (Air Freight)</option>
                        <option value="LAND">Vận Tải Đường Bộ (Trucking)</option>
                    </select>
                </div>
            </div>

            <!-- Export & Print Actions -->
            <div class="flex items-center gap-2 self-end lg:self-center">
                <button type="button" wire:click="exportCsv"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-semibold text-gray-700 shadow-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 transition">
                    <svg class="size-4 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Xuất Excel / CSV</span>
                </button>

                <button type="button" wire:click="openPrintReport"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-brand-500 px-3.5 py-2 text-xs font-semibold text-white shadow-xs hover:bg-brand-600 transition">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H9v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>In Báo Cáo Quản Trị</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 4 High-level Executive KPI Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        <!-- KPI 1: Total Jobs & Modes -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                    </svg>
                </div>
                <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">
                    {{ $this->kpis['closed_jobs'] }} Đã quyết toán
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                    Tổng Số Lô Hàng (Jobs)
                </span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                        {{ number_format($this->kpis['total_shipments']) }}
                    </h3>
                    <span class="text-xs text-gray-500 dark:text-gray-400">
                        {{ $this->kpis['ocean_shipments'] }} Biển · {{ $this->kpis['air_shipments'] }} Bay
                    </span>
                </div>
            </div>
        </div>

        <!-- KPI 2: Freight Throughput (TEU / Weight / CBM) -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-purple-50 text-purple-600 dark:bg-purple-500/10 dark:text-purple-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <span class="rounded-full bg-purple-50 px-2.5 py-0.5 text-xs font-semibold text-purple-700 dark:bg-purple-500/10 dark:text-purple-400">
                    Throughput
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                    Sản Lượng Vận Tải (Throughput)
                </span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                        {{ number_format($this->kpis['total_teu']) }} <span class="text-xs font-normal text-gray-400">TEU</span>
                    </h3>
                    <span class="text-xs text-gray-500 dark:text-gray-400">
                        {{ number_format($this->kpis['total_cbm'], 1) }} CBM · {{ number_format($this->kpis['total_gross_weight_kg'] / 1000, 1) }} Tấn
                    </span>
                </div>
            </div>
        </div>

        <!-- KPI 3: Revenue & Gross Profit Margin -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                    Margin: {{ $this->kpis['profit_margin_percent'] }}%
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                    Lợi Nhuận Gộp (Gross Profit)
                </span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                        {{ number_format($this->kpis['gross_profit'] / 1000000, 1) }} <span class="text-xs font-normal text-gray-400">Tr. VND</span>
                    </h3>
                    <span class="text-xs text-gray-500 dark:text-gray-400">
                        DThu: {{ number_format($this->kpis['total_revenue'] / 1000000, 1) }} Tr
                    </span>
                </div>
            </div>
        </div>

        <!-- KPI 4: AR / AP Exposure & Overdue -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <span class="rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-700 dark:bg-red-500/10 dark:text-red-400">
                    Quá hạn: {{ number_format($this->kpis['overdue_ar'] / 1000000, 1) }} Tr
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                    Dư Nợ Khách Hàng (Open AR)
                </span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-amber-600 dark:text-amber-400">
                        {{ number_format($this->kpis['outstanding_ar'] / 1000000, 1) }} <span class="text-xs font-normal text-gray-400">Tr. VND</span>
                    </h3>
                    <span class="text-xs text-gray-500 dark:text-gray-400">
                        Phải trả AP: {{ number_format($this->kpis['outstanding_ap'] / 1000000, 1) }} Tr
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="flex border-b border-gray-200 dark:border-gray-800 overflow-x-auto">
        <button type="button" wire:click="setTab('PROFITABILITY')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'PROFITABILITY' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Lợi Nhuận Khách Hàng & Hãng Vận Chuyển (Profitability)
        </button>
        <button type="button" wire:click="setTab('VOLUME')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'VOLUME' ? 'border-purple-600 text-purple-600 dark:text-purple-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Sản Lượng Vận Tải & Tuyến Đường (Trade Lanes Throughput)
        </button>
        <button type="button" wire:click="setTab('AGING')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'AGING' ? 'border-amber-600 text-amber-600 dark:text-amber-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Phân Tích Tuổi Nợ AR / AP (Aging Analysis)
        </button>
        <button type="button" wire:click="setTab('EXCEPTIONS')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'EXCEPTIONS' ? 'border-red-600 text-red-600 dark:text-red-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Cảnh Báo Vận Hành & DEM/DET (Exceptions & Delays)
        </button>
    </div>

    <!-- TAB 1: PROFITABILITY BREAKDOWN -->
    @if ($activeTab === 'PROFITABILITY')
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Top Customers by Gross Profit -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-bold text-gray-800 dark:text-white/90">
                        Top Khách Hàng Sinh Lời Cao Nhất
                    </h3>
                    <span class="text-xs text-gray-500 dark:text-gray-400">Xếp hạng theo Lợi nhuận gộp</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-start text-xs">
                        <thead class="border-b border-gray-200 bg-gray-50 text-gray-600 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400">
                            <tr>
                                <th class="p-2.5 text-start">Khách Hàng</th>
                                <th class="p-2.5 text-center">Jobs</th>
                                <th class="p-2.5 text-end">Doanh Thu</th>
                                <th class="p-2.5 text-end">Lợi Nhuận Gộp</th>
                                <th class="p-2.5 text-end">Margin</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($this->customerProfitability as $row)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/40">
                                    <td class="p-2.5">
                                        <div class="font-semibold text-gray-800 dark:text-white/90">{{ $row['name'] }}</div>
                                        <div class="text-[10px] text-gray-400">{{ $row['code'] }}</div>
                                    </td>
                                    <td class="p-2.5 text-center font-medium">{{ $row['shipment_count'] }}</td>
                                    <td class="p-2.5 text-end text-gray-600 dark:text-gray-300">
                                        {{ number_format($row['total_revenue']) }} đ
                                    </td>
                                    <td class="p-2.5 text-end font-bold text-emerald-600 dark:text-emerald-400">
                                        {{ number_format($row['gross_profit']) }} đ
                                    </td>
                                    <td class="p-2.5 text-end">
                                        <span class="inline-flex rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                                            {{ $row['profit_margin_percent'] }}%
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-4 text-center text-xs text-gray-400">Không có dữ liệu lợi nhuận khách hàng trong kỳ.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Carrier Cost & Volume Performance -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-bold text-gray-800 dark:text-white/90">
                        Hiệu Quả & Chi Phí Hãng Vận Chuyển (Carrier Costs)
                    </h3>
                    <span class="text-xs text-gray-500 dark:text-gray-400">Shipping Lines & Airlines</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-start text-xs">
                        <thead class="border-b border-gray-200 bg-gray-50 text-gray-600 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400">
                            <tr>
                                <th class="p-2.5 text-start">Hãng Vận Tải</th>
                                <th class="p-2.5 text-center">Jobs</th>
                                <th class="p-2.5 text-center">Containers</th>
                                <th class="p-2.5 text-end">Tổng Cước Chi Trả</th>
                                <th class="p-2.5 text-end">Chi Phí TB / Job</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($this->carrierPerformance as $row)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/40">
                                    <td class="p-2.5">
                                        <div class="font-semibold text-gray-800 dark:text-white/90">{{ $row['name'] }}</div>
                                        <div class="text-[10px] text-gray-400">{{ $row['code'] }}</div>
                                    </td>
                                    <td class="p-2.5 text-center font-medium">{{ $row['shipment_count'] }}</td>
                                    <td class="p-2.5 text-center">{{ $row['containers_count'] }}</td>
                                    <td class="p-2.5 text-end font-semibold text-gray-800 dark:text-gray-200">
                                        {{ number_format($row['total_cost']) }} đ
                                    </td>
                                    <td class="p-2.5 text-end text-gray-600 dark:text-gray-400">
                                        {{ number_format($row['avg_cost_per_job']) }} đ
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-4 text-center text-xs text-gray-400">Không có dữ liệu chi phí hãng vận chuyển.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- TAB 2: VOLUME & TRADE LANES -->
    @if ($activeTab === 'VOLUME')
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-gray-800 dark:text-white/90">
                    Sản Lượng & Lợi Nhuận Theo Tuyến Vận Tải (Trade Lanes Throughput)
                </h3>
                <span class="text-xs text-gray-500 dark:text-gray-400">Cảng Bốc (POL) → Cảng Dỡ (POD)</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead class="border-b border-gray-200 bg-gray-50 text-gray-600 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400">
                        <tr>
                            <th class="p-2.5 text-start">Tuyến Vận Tải (Origin → Destination)</th>
                            <th class="p-2.5 text-center">Mode</th>
                            <th class="p-2.5 text-center">Số Lô Hàng</th>
                            <th class="p-2.5 text-center">Containers / TEU</th>
                            <th class="p-2.5 text-center">Volume (CBM)</th>
                            <th class="p-2.5 text-end">Doanh Thu</th>
                            <th class="p-2.5 text-end">Lợi Nhuận Gộp</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($this->tradeLaneVolume as $row)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/40">
                                <td class="p-2.5 font-bold text-gray-800 dark:text-white/90">
                                    {{ $row['lane'] }}
                                </td>
                                <td class="p-2.5 text-center">
                                    <span class="rounded-sm bg-gray-100 px-2 py-0.5 text-[10px] font-semibold text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                        {{ $row['mode'] }}
                                    </span>
                                </td>
                                <td class="p-2.5 text-center font-semibold">{{ $row['shipment_count'] }}</td>
                                <td class="p-2.5 text-center">{{ $row['teu'] }} TEU</td>
                                <td class="p-2.5 text-center">{{ $row['cbm'] }}</td>
                                <td class="p-2.5 text-end text-gray-600 dark:text-gray-300">
                                    {{ number_format($row['total_revenue']) }} đ
                                </td>
                                <td class="p-2.5 text-end font-bold text-emerald-600 dark:text-emerald-400">
                                    {{ number_format($row['gross_profit']) }} đ
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-4 text-center text-xs text-gray-400">Không có dữ liệu tuyến vận tải trong kỳ.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- TAB 3: AR / AP AGING ANALYSIS -->
    @if ($activeTab === 'AGING')
        <div class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- AR Aging Table -->
                <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-sm font-bold text-gray-800 dark:text-white/90">
                                Phân Tích Tuổi Nợ Phải Thu Khách Hàng (AR Aging)
                            </h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Customer Invoices & Debit Notes</p>
                        </div>
                        <span class="rounded-full bg-brand-50 px-2.5 py-1 text-xs font-bold text-brand-600 dark:bg-brand-500/10 dark:text-brand-400">
                            Tổng: {{ number_format($this->agingSummary['ar']['total']) }} đ
                        </span>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50 dark:bg-gray-800/50">
                            <span class="text-xs font-medium text-gray-700 dark:text-gray-300">Trong hạn (Current - Not Due)</span>
                            <span class="text-xs font-bold text-gray-800 dark:text-white">
                                {{ number_format($this->agingSummary['ar']['current']) }} đ
                            </span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-amber-50/60 dark:bg-amber-500/5">
                            <span class="text-xs font-medium text-amber-800 dark:text-amber-400">Quá hạn 1 - 30 Ngày</span>
                            <span class="text-xs font-bold text-amber-700 dark:text-amber-300">
                                {{ number_format($this->agingSummary['ar']['1_30']) }} đ
                            </span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-orange-50/60 dark:bg-orange-500/5">
                            <span class="text-xs font-medium text-orange-800 dark:text-orange-400">Quá hạn 31 - 60 Ngày</span>
                            <span class="text-xs font-bold text-orange-700 dark:text-orange-300">
                                {{ number_format($this->agingSummary['ar']['31_60']) }} đ
                            </span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-red-50/60 dark:bg-red-500/5">
                            <span class="text-xs font-medium text-red-800 dark:text-red-400">Quá hạn 61 - 90 Ngày</span>
                            <span class="text-xs font-bold text-red-700 dark:text-red-300">
                                {{ number_format($this->agingSummary['ar']['61_90']) }} đ
                            </span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-red-100/70 dark:bg-red-500/10">
                            <span class="text-xs font-bold text-red-900 dark:text-red-300">Quá hạn Trên 90 Ngày (Khó đòi)</span>
                            <span class="text-xs font-black text-red-700 dark:text-red-400">
                                {{ number_format($this->agingSummary['ar']['over_90']) }} đ
                            </span>
                        </div>
                    </div>
                </div>

                <!-- AP Aging Table -->
                <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-sm font-bold text-gray-800 dark:text-white/90">
                                Phân Tích Tuổi Nợ Phải Trả Nhà Cung Cấp (AP Aging)
                            </h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Carrier Bills, Vendor Bills & Credit Notes</p>
                        </div>
                        <span class="rounded-full bg-purple-50 px-2.5 py-1 text-xs font-bold text-purple-600 dark:bg-purple-500/10 dark:text-purple-400">
                            Tổng: {{ number_format($this->agingSummary['ap']['total']) }} đ
                        </span>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50 dark:bg-gray-800/50">
                            <span class="text-xs font-medium text-gray-700 dark:text-gray-300">Trong hạn (Current - Not Due)</span>
                            <span class="text-xs font-bold text-gray-800 dark:text-white">
                                {{ number_format($this->agingSummary['ap']['current']) }} đ
                            </span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-amber-50/60 dark:bg-amber-500/5">
                            <span class="text-xs font-medium text-amber-800 dark:text-amber-400">Quá hạn 1 - 30 Ngày</span>
                            <span class="text-xs font-bold text-amber-700 dark:text-amber-300">
                                {{ number_format($this->agingSummary['ap']['1_30']) }} đ
                            </span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-orange-50/60 dark:bg-orange-500/5">
                            <span class="text-xs font-medium text-orange-800 dark:text-orange-400">Quá hạn 31 - 60 Ngày</span>
                            <span class="text-xs font-bold text-orange-700 dark:text-orange-300">
                                {{ number_format($this->agingSummary['ap']['31_60']) }} đ
                            </span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-red-50/60 dark:bg-red-500/5">
                            <span class="text-xs font-medium text-red-800 dark:text-red-400">Quá hạn 61 - 90 Ngày</span>
                            <span class="text-xs font-bold text-red-700 dark:text-red-300">
                                {{ number_format($this->agingSummary['ap']['61_90']) }} đ
                            </span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-red-100/70 dark:bg-red-500/10">
                            <span class="text-xs font-bold text-red-900 dark:text-red-300">Quá hạn Trên 90 Ngày</span>
                            <span class="text-xs font-black text-red-700 dark:text-red-400">
                                {{ number_format($this->agingSummary['ap']['over_90']) }} đ
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- TAB 4: EXCEPTIONS & DELAYS -->
    @if ($activeTab === 'EXCEPTIONS')
        <div class="space-y-6">
            <!-- Delayed Shipments -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-bold text-red-600 dark:text-red-400 flex items-center gap-2">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        Lô Hàng Trễ Hạn Đến (Delayed Shipments - Overdue ETA)
                    </h3>
                    <span class="text-xs text-gray-500 dark:text-gray-400">Quá ngày ETA nhưng chưa có ATA</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-start text-xs">
                        <thead class="border-b border-gray-200 bg-gray-50 text-gray-600 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400">
                            <tr>
                                <th class="p-2.5 text-start">Mã Lô Hàng</th>
                                <th class="p-2.5 text-start">Khách Hàng</th>
                                <th class="p-2.5 text-start">Hãng Vận Tải</th>
                                <th class="p-2.5 text-center">Dự Kiến Đến (ETA)</th>
                                <th class="p-2.5 text-center">Trạng Thái</th>
                                <th class="p-2.5 text-end">Hành Động</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($this->exceptions['delayed_shipments'] as $s)
                                <tr class="hover:bg-red-50/20 dark:hover:bg-red-900/10">
                                    <td class="p-2.5 font-bold text-brand-600 dark:text-brand-400">
                                        {{ $s->shipment_number }}
                                    </td>
                                    <td class="p-2.5 text-gray-800 dark:text-white/90">
                                        {{ $s->customer ? $s->customer->display_name : 'N/A' }}
                                    </td>
                                    <td class="p-2.5 text-gray-600 dark:text-gray-400">
                                        {{ $s->carrier ? $s->carrier->display_name : 'N/A' }}
                                    </td>
                                    <td class="p-2.5 text-center font-semibold text-red-600 dark:text-red-400">
                                        {{ $s->eta ? $s->eta->format('d/m/Y H:i') : 'N/A' }}
                                    </td>
                                    <td class="p-2.5 text-center">
                                        <span class="rounded-full bg-red-50 px-2 py-0.5 text-[10px] font-bold text-red-700 dark:bg-red-500/10 dark:text-red-400">
                                            OVERDUE
                                        </span>
                                    </td>
                                    <td class="p-2.5 text-end">
                                        <a href="/operations/shipments" class="text-xs font-semibold text-brand-600 hover:underline">
                                            Cập nhật
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-4 text-center text-xs text-gray-400">Không có lô hàng nào bị trễ hạn ETA.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Overdue Container DEM/DET -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-bold text-amber-600 dark:text-amber-400 flex items-center gap-2">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                        Cảnh Báo Phạt Lưu Bãi / Lưu Vỏ (DEM / DET Overdue Penalties)
                    </h3>
                    <span class="text-xs text-gray-500 dark:text-gray-400">Containers phát sinh chi phí lưu</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-start text-xs">
                        <thead class="border-b border-gray-200 bg-gray-50 text-gray-600 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400">
                            <tr>
                                <th class="p-2.5 text-start">Số Container</th>
                                <th class="p-2.5 text-start">Lô Hàng (Job)</th>
                                <th class="p-2.5 text-center">Quá hạn DEM (Bãi)</th>
                                <th class="p-2.5 text-center">Quá hạn DET (Vỏ)</th>
                                <th class="p-2.5 text-end">Tổng Tiền Phạt DEM</th>
                                <th class="p-2.5 text-end">Hành Động</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($this->exceptions['container_alerts'] as $c)
                                <tr class="hover:bg-amber-50/20 dark:hover:bg-amber-900/10">
                                    <td class="p-2.5 font-mono font-bold text-gray-800 dark:text-white/90">
                                        {{ $c->container_number }}
                                    </td>
                                    <td class="p-2.5 text-brand-600 dark:text-brand-400">
                                        {{ $c->shipment ? $c->shipment->shipment_number : 'N/A' }}
                                    </td>
                                    <td class="p-2.5 text-center font-semibold text-amber-600">
                                        {{ $c->demurrage_overdue_days }} ngày
                                    </td>
                                    <td class="p-2.5 text-center font-semibold text-orange-600">
                                        {{ $c->detention_overdue_days }} ngày
                                    </td>
                                    <td class="p-2.5 text-end font-bold text-red-600">
                                        {{ number_format($c->demurrage_charge_amount) }} đ
                                    </td>
                                    <td class="p-2.5 text-end">
                                        <a href="/operations/ocean-import" class="text-xs font-semibold text-brand-600 hover:underline">
                                            Theo dõi
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-4 text-center text-xs text-gray-400">Không có container nào bị phạt lưu bãi/lưu vỏ.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- PRINT EXECUTIVE REPORT MODAL -->
    @if ($showPrintReportModal)
        <div class="fixed inset-0 z-9999 flex items-center justify-center overflow-y-auto bg-black/60 p-4 backdrop-blur-xs">
            <div class="relative w-full max-w-4xl rounded-2xl bg-white p-8 shadow-2xl dark:bg-gray-900 border dark:border-gray-800">
                <div class="flex items-center justify-between border-b pb-4 dark:border-gray-800">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">
                            Bản In Báo Cáo Quản Trị & Hiệu Quả Kinh Doanh Vận Tải
                        </h3>
                        <p class="text-xs text-gray-500">Executive Management & Operational BI Report</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="window.print()"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-brand-500 px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-600">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H9v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                            In Ngay (Print)
                        </button>
                        <button type="button" wire:click="closePrintReport"
                            class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-500 dark:hover:bg-gray-800">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>
                </div>

                <!-- Printable Report Body -->
                <div class="mt-6 space-y-6 text-gray-800 dark:text-gray-100 font-sans" id="printable-executive-report">
                    <!-- Header -->
                    <div class="text-center space-y-1 border-b pb-4 dark:border-gray-800">
                        <h2 class="text-xl font-black uppercase tracking-wide">
                            BÁO CÁO QUẢN TRỊ & KẾT QUẢ KINH DOANH VẬN TẢI
                        </h2>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            EXECUTIVE FREIGHT OPERATIONS & PROFITABILITY PERFORMANCE REPORT
                        </p>
                        <p class="text-xs text-gray-400">
                            Kỳ báo cáo: <span class="font-bold text-gray-700 dark:text-gray-300">{{ $selectedPeriod }}</span> |
                            Chi nhánh: <span class="font-bold text-gray-700 dark:text-gray-300">{{ $selectedBranchId ? 'Branch #'.$selectedBranchId : 'Toàn Công Ty (All Branches)' }}</span> |
                            Ngày xuất biểu: {{ date('d/m/Y H:i') }}
                        </p>
                    </div>

                    <!-- Summary KPI Grid -->
                    <div class="grid grid-cols-4 gap-4 text-center border p-4 rounded-xl bg-gray-50 dark:bg-gray-800/40 text-xs">
                        <div>
                            <div class="text-gray-500">Tổng Số Lô Hàng</div>
                            <div class="text-lg font-bold text-gray-800 dark:text-white">{{ $this->kpis['total_shipments'] }}</div>
                        </div>
                        <div>
                            <div class="text-gray-500">Sản Lượng (TEU / CBM)</div>
                            <div class="text-lg font-bold text-gray-800 dark:text-white">{{ $this->kpis['total_teu'] }} TEU / {{ $this->kpis['total_cbm'] }} CBM</div>
                        </div>
                        <div>
                            <div class="text-gray-500">Tổng Lợi Nhuận Gộp</div>
                            <div class="text-lg font-bold text-emerald-600">{{ number_format($this->kpis['gross_profit']) }} đ</div>
                        </div>
                        <div>
                            <div class="text-gray-500">Tỷ Suất Lợi Nhuận</div>
                            <div class="text-lg font-bold text-brand-600">{{ $this->kpis['profit_margin_percent'] }}%</div>
                        </div>
                    </div>

                    <!-- Top 5 Customers Table -->
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-2">
                            1. Top 5 Khách Hàng Doanh Thu & Lợi Nhuận Cao Nhất
                        </h4>
                        <table class="w-full text-xs border border-collapse">
                            <thead class="bg-gray-100 dark:bg-gray-800 border-b">
                                <tr>
                                    <th class="border p-2 text-start">Khách Hàng</th>
                                    <th class="border p-2 text-center">Jobs</th>
                                    <th class="border p-2 text-end">Doanh Thu (VND)</th>
                                    <th class="border p-2 text-end">Chi Phí (VND)</th>
                                    <th class="border p-2 text-end">Lợi Nhuận Gộp (VND)</th>
                                    <th class="border p-2 text-end">Margin</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($this->customerProfitability->take(5) as $c)
                                    <tr>
                                        <td class="border p-2 font-medium">{{ $c['name'] }}</td>
                                        <td class="border p-2 text-center">{{ $c['shipment_count'] }}</td>
                                        <td class="border p-2 text-end">{{ number_format($c['total_revenue']) }}</td>
                                        <td class="border p-2 text-end">{{ number_format($c['total_cost']) }}</td>
                                        <td class="border p-2 text-end font-bold">{{ number_format($c['gross_profit']) }}</td>
                                        <td class="border p-2 text-end">{{ $c['profit_margin_percent'] }}%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- AR Aging Distribution -->
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-2">
                            2. Phân Tích Tuổi Nợ Công Nợ Khách Hàng (AR Aging Exposure)
                        </h4>
                        <div class="grid grid-cols-5 gap-2 text-center text-xs border p-3 rounded-lg">
                            <div class="border-r">
                                <div class="text-gray-500">Trong Hạn</div>
                                <div class="font-bold">{{ number_format($this->agingSummary['ar']['current']) }} đ</div>
                            </div>
                            <div class="border-r">
                                <div class="text-amber-600 font-semibold">1 - 30 Ngày</div>
                                <div class="font-bold">{{ number_format($this->agingSummary['ar']['1_30']) }} đ</div>
                            </div>
                            <div class="border-r">
                                <div class="text-orange-600 font-semibold">31 - 60 Ngày</div>
                                <div class="font-bold">{{ number_format($this->agingSummary['ar']['31_60']) }} đ</div>
                            </div>
                            <div class="border-r">
                                <div class="text-red-600 font-semibold">61 - 90 Ngày</div>
                                <div class="font-bold">{{ number_format($this->agingSummary['ar']['61_90']) }} đ</div>
                            </div>
                            <div>
                                <div class="text-red-700 font-bold">> 90 Ngày</div>
                                <div class="font-bold text-red-600">{{ number_format($this->agingSummary['ar']['over_90']) }} đ</div>
                            </div>
                        </div>
                    </div>

                    <!-- Signatures -->
                    <div class="grid grid-cols-3 gap-6 pt-8 text-center text-xs">
                        <div>
                            <div class="font-bold uppercase">Người Lập Biểu</div>
                            <div class="text-[10px] text-gray-400 italic">(Ký, ghi rõ họ tên)</div>
                            <div class="mt-14 font-semibold">{{ auth()->user()->name ?? 'Specialist' }}</div>
                        </div>
                        <div>
                            <div class="font-bold uppercase">Kế Toán Trưởng</div>
                            <div class="text-[10px] text-gray-400 italic">(Ký, ghi rõ họ tên)</div>
                            <div class="mt-14 font-semibold">Trưởng Phòng Tài Chính</div>
                        </div>
                        <div>
                            <div class="font-bold uppercase">Ban Tổng Giám Đốc</div>
                            <div class="text-[10px] text-gray-400 italic">(Ký duyệt, đóng dấu)</div>
                            <div class="mt-14 font-semibold">Tổng Giám Đốc Điều Hành</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
