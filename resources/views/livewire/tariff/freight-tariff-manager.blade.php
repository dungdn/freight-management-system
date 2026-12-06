<div class="space-y-6">
    <!-- Feedback Alerts -->
    @if ($feedbackMessage)
        <div class="flex items-center justify-between rounded-xl p-4 border {{ $feedbackType === 'success' ? 'bg-emerald-50 text-emerald-800 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-800' : 'bg-red-50 text-red-800 border-red-200 dark:bg-red-500/10 dark:text-red-400 dark:border-red-800' }}">
            <div class="flex items-center gap-3">
                @if ($feedbackType === 'success')
                    <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                @else
                    <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                @endif
                <span class="text-xs font-semibold">{{ $feedbackMessage }}</span>
            </div>
            <button type="button" wire:click="$set('feedbackMessage', null)" class="text-gray-400 hover:text-gray-600">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
    @endif

    <!-- 4 High-level Freight Tariff KPI Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        <!-- Active Tariffs -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" /></svg>
                </div>
                <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">
                    Active Matrix
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Biểu Cước Đang Hiệu Lực</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                        {{ $this->metrics['active_tariffs'] }} <span class="text-sm font-medium text-gray-500">biểu cước</span>
                    </h3>
                    <span class="text-xs text-gray-500">Ocean, Air & Drayage</span>
                </div>
            </div>
        </div>

        <!-- Trade Lanes -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                </div>
                <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                    Trade Lanes
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Tuyến Vận Tải Thiết Lập</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                        {{ $this->metrics['trade_lanes'] }} <span class="text-sm font-medium text-gray-500">tuyến</span>
                    </h3>
                    <span class="text-xs text-gray-500">POL &rarr; POD</span>
                </div>
            </div>
        </div>

        <!-- Active Surcharges -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-purple-50 text-purple-600 dark:bg-purple-500/10 dark:text-purple-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <span class="rounded-full bg-purple-50 px-2.5 py-0.5 text-xs font-semibold text-purple-700 dark:bg-purple-500/10 dark:text-purple-400">
                    Surcharges
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Quy Tắc Phụ Phí Chuẩn</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-purple-600 dark:text-purple-400">
                        {{ $this->metrics['active_surcharges'] }} <span class="text-sm font-medium text-gray-500">phụ phí</span>
                    </h3>
                    <span class="text-xs text-gray-500">THC, BAF, LSS, FSC</span>
                </div>
            </div>
        </div>

        <!-- Expiration Alert -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                </div>
                <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">
                    Alert
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Cảnh Báo Hết Hạn (&le; 14 ngày)</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-amber-600 dark:text-amber-400">
                        {{ $this->metrics['expiring_count'] }} <span class="text-sm font-medium text-gray-500">biểu cước</span>
                    </h3>
                    <span class="text-xs text-gray-500">Cần gia hạn</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Header Action Bar -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3">
        <div class="flex items-center gap-3">
            <div class="flex size-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400 font-bold text-sm">
                TRF
            </div>
            <div>
                <h2 class="text-sm font-bold text-gray-800 dark:text-white">
                    Quản Lý Biểu Cước Vận Tải Đa Phương Thức & Công Cụ Tra Giá Tự Động
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Bảng giá cước đường biển (FCL/LCL), đường hàng không và vận chuyển nội địa; cơ chế tự động tính phụ phí và tỷ suất lợi nhuận.
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" wire:click="openTariffModal"
                class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-4 py-2.5 text-xs font-semibold text-white shadow-theme-xs hover:bg-brand-600 transition-colors">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                Tạo Biểu Cước Mới
            </button>
            <button type="button" wire:click="openSurchargeModal"
                class="inline-flex items-center gap-2 rounded-xl bg-purple-600 px-4 py-2.5 text-xs font-semibold text-white shadow-theme-xs hover:bg-purple-700 transition-colors">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                Thêm Quy Tắc Phụ Phí
            </button>
        </div>
    </div>

    <!-- Navigation Tab Bar -->
    <div class="flex border-b border-gray-200 dark:border-gray-800 overflow-x-auto">
        <button type="button" wire:click="setTab('TARIFFS')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'TARIFFS' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Biểu Cước Vận Tải (Tariff Catalog)
        </button>
        <button type="button" wire:click="setTab('SIMULATOR')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'SIMULATOR' ? 'border-emerald-600 text-emerald-600 dark:text-emerald-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Công Cụ Tra Cước & Tự Động Tính Giá (Auto-Rating Simulator)
        </button>
        <button type="button" wire:click="setTab('SURCHARGES')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'SURCHARGES' ? 'border-purple-600 text-purple-600 dark:text-purple-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Quy Tắc Phụ Phí & Phí Địa Phương (Surcharges Matrix)
        </button>
    </div>

    <!-- TAB 1: TARIFF CATALOG -->
    @if ($activeTab === 'TARIFFS')
        <div class="space-y-4">
            <!-- Filter Bar -->
            <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <!-- Search Input -->
                    <div class="relative min-w-[280px]">
                        <span class="absolute inset-y-0 start-0 flex items-center ps-3 text-gray-400">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        </span>
                        <input type="text" wire:model.live.debounce.300ms="searchKeyword" wire:keydown.enter.prevent="$set('searchKeyword', $event.target.value)"
                            placeholder="Tìm mã biểu cước, tên tuyến, POL, POD..."
                            class="w-full rounded-xl border border-gray-300 bg-transparent py-2 ps-9 pe-4 text-xs focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:text-white" />
                    </div>

                    <!-- Filter Buttons -->
                    <div class="flex items-center gap-2 overflow-x-auto">
                        <!-- Mode Filter -->
                        <select wire:model.live="filterMode" class="rounded-lg border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                            <option value="ALL">Tất cả phương thức</option>
                            <option value="OCEAN">Đường Biển (Ocean)</option>
                            <option value="AIR">Đường Hàng Không (Air)</option>
                            <option value="ROAD">Đường Bộ (Road)</option>
                        </select>

                        <!-- Type Filter -->
                        <select wire:model.live="filterType" class="rounded-lg border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                            <option value="ALL">Tất cả loại giá</option>
                            <option value="SELLING">Giá Bán Khách Hàng (Selling)</option>
                            <option value="BUYING">Giá Mua Hãng Tàu (Buying)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Tariffs Table -->
            <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-start text-xs">
                        <thead class="border-b border-gray-200 text-gray-500 dark:border-gray-800 dark:text-gray-400">
                            <tr>
                                <th class="p-3 text-start font-semibold">Mã Biểu Cước / Tên Tuyến</th>
                                <th class="p-3 text-start font-semibold">Tuyến Vận Tải (POL &rarr; POD)</th>
                                <th class="p-3 text-center font-semibold">Phương Thức / Loại Giá</th>
                                <th class="p-3 text-start font-semibold">Đơn Giá Cơ Sở (Freight Lines)</th>
                                <th class="p-3 text-center font-semibold">Thời Hạn Hiệu Lực</th>
                                <th class="p-3 text-center font-semibold">Trạng Thái</th>
                                <th class="p-3 text-end font-semibold">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($this->tariffs as $trf)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-white/2 transition-colors">
                                    <td class="p-3">
                                        <div class="font-bold text-brand-600 dark:text-brand-400">{{ $trf->tariff_code }}</div>
                                        <div class="font-semibold text-gray-800 dark:text-white truncate max-w-[240px]">{{ $trf->tariff_name }}</div>
                                        <div class="text-[10px] text-gray-500">
                                            {{ $trf->carrier ? 'Hãng tàu: ' . $trf->carrier->legal_name : ($trf->customer ? 'Hợp đồng KH: ' . $trf->customer->legal_name : 'Áp dụng chung') }}
                                        </div>
                                    </td>
                                    <td class="p-3">
                                        <div class="flex items-center gap-1.5 font-bold text-gray-700 dark:text-gray-300">
                                            <span class="rounded bg-gray-100 px-1.5 py-0.5 text-[11px] font-bold dark:bg-gray-700">{{ $trf->origin_port_code }}</span>
                                            <span>&rarr;</span>
                                            <span class="rounded bg-blue-50 px-1.5 py-0.5 text-[11px] font-bold text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">{{ $trf->destination_port_code }}</span>
                                        </div>
                                        <div class="text-[10px] text-gray-400 mt-0.5">Thời gian vận chuyển: {{ $trf->transit_time_days }} ngày</div>
                                    </td>
                                    <td class="p-3 text-center">
                                        <div class="inline-block rounded px-2 py-0.5 text-[10px] font-bold {{ $trf->transport_mode === 'AIR' ? 'bg-sky-50 text-sky-700 dark:bg-sky-500/10 dark:text-sky-400' : 'bg-indigo-50 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-400' }}">
                                            {{ $trf->transport_mode }}
                                        </div>
                                        <div class="mt-1">
                                            <span class="inline-block rounded-full px-2 py-0.5 text-[10px] font-bold {{ $trf->rate_type === 'SELLING' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400' : 'bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400' }}">
                                                {{ $trf->rate_type }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="p-3">
                                        <div class="space-y-1">
                                            @foreach ($trf->lines->take(3) as $ln)
                                                <div class="flex justify-between text-[11px]">
                                                    <span class="text-gray-500">{{ $ln->rate_basis }}:</span>
                                                    <span class="font-bold text-gray-800 dark:text-white">{{ number_format($ln->unit_price, 2) }} {{ $ln->currency_code }}</span>
                                                </div>
                                            @endforeach
                                            @if ($trf->lines->count() > 3)
                                                <span class="text-[10px] text-gray-400">+{{ $trf->lines->count() - 3 }} dòng cước khác</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="p-3 text-center">
                                        <div class="text-[11px] text-gray-600 dark:text-gray-400">
                                            {{ $trf->valid_from->format('d/m/Y') }} &ndash; {{ $trf->valid_to->format('d/m/Y') }}
                                        </div>
                                        @php
                                            $daysLeft = (int) now()->diffInDays($trf->valid_to, false);
                                        @endphp
                                        @if ($daysLeft < 0)
                                            <span class="text-[10px] text-red-500 font-bold">Đã hết hạn</span>
                                        @elseif ($daysLeft <= 14)
                                            <span class="text-[10px] text-amber-500 font-bold">Còn {{ $daysLeft }} ngày</span>
                                        @else
                                            <span class="text-[10px] text-emerald-600">Còn {{ $daysLeft }} ngày</span>
                                        @endif
                                    </td>
                                    <td class="p-3 text-center">
                                        <span class="inline-block rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $trf->status === 'ACTIVE' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400' : 'bg-gray-100 text-gray-600' }}">
                                            {{ $trf->status }}
                                        </span>
                                    </td>
                                    <td class="p-3 text-end">
                                        <button type="button" wire:click="openPrintModal({{ $trf->id }})"
                                            class="rounded-md bg-brand-50 px-2.5 py-1 text-[11px] font-semibold text-brand-600 hover:bg-brand-100 dark:bg-brand-500/10 dark:text-brand-400">
                                            Xem & In Biểu Cước
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-8 text-center text-xs text-gray-400">
                                        Chưa có biểu cước nào. Nhấp "Tạo Biểu Cước Mới" để thiết lập biểu cước đầu tiên.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $this->tariffs->links() }}
                </div>
            </div>
        </div>
    @endif

    <!-- TAB 2: AUTO-RATING SIMULATOR -->
    @if ($activeTab === 'SIMULATOR')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Config Form -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/3 space-y-4 text-xs">
                <div>
                    <h3 class="text-sm font-bold text-gray-800 dark:text-white">Thiết Lập Thông Số Tra Cước</h3>
                    <p class="text-xs text-gray-500">Mô phỏng áp giá tự động cho yêu cầu báo giá của khách hàng</p>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Phương Thức Vận Chuyển</label>
                    <select wire:model.live="sim_mode" wire:change="runSimulation" class="w-full rounded-lg border border-gray-300 p-2.5 text-xs dark:border-gray-700 dark:bg-gray-900">
                        <option value="OCEAN">Đường Biển Container (Ocean FCL)</option>
                        <option value="AIR">Đường Hàng Không (Air Cargo)</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Cảng Đi (POL)</label>
                        <input type="text" wire:model.live.debounce.300ms="sim_origin" wire:change="runSimulation" class="w-full rounded-lg border border-gray-300 p-2 text-xs font-bold dark:border-gray-700 dark:bg-gray-900" />
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Cảng Đến (POD)</label>
                        <input type="text" wire:model.live.debounce.300ms="sim_destination" wire:change="runSimulation" class="w-full rounded-lg border border-gray-300 p-2 text-xs font-bold text-blue-600 dark:border-gray-700 dark:bg-gray-900" />
                    </div>
                </div>

                @if ($sim_mode === 'OCEAN')
                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Loại Container</label>
                        <select wire:model.live="sim_container_basis" wire:change="runSimulation" class="w-full rounded-lg border border-gray-300 p-2.5 text-xs dark:border-gray-700 dark:bg-gray-900">
                            <option value="PER_20GP">Container 20GP</option>
                            <option value="PER_40GP">Container 40GP</option>
                            <option value="PER_40HC">Container 40HC (Cao)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Số Lượng Container</label>
                        <input type="number" min="1" wire:model.live.debounce.300ms="sim_container_quantity" wire:change="runSimulation" class="w-full rounded-lg border border-gray-300 p-2 text-xs font-bold dark:border-gray-700 dark:bg-gray-900" />
                    </div>
                @else
                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Trọng Lượng Tính Cước (Chargeable Weight kg)</label>
                        <input type="number" step="0.5" min="1" wire:model.live.debounce.300ms="sim_air_weight_kg" wire:change="runSimulation" class="w-full rounded-lg border border-gray-300 p-2 text-xs font-bold text-blue-600 dark:border-gray-700 dark:bg-gray-900" />
                    </div>
                @endif

                <button type="button" wire:click="runSimulation"
                    class="w-full rounded-xl bg-emerald-600 py-2.5 text-xs font-semibold text-white hover:bg-emerald-700 transition-colors">
                    Tính Toán Lại Giá & Lợi Nhuận
                </button>
            </div>

            <!-- Right Simulation Result Card -->
            <div class="lg:col-span-2 space-y-4">
                @if ($sim_result)
                    <!-- Top Summary -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3">
                            <span class="text-xs text-gray-500 font-medium">Tổng Giá Bán (Selling)</span>
                            <div class="text-xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">
                                ${{ number_format($sim_result['total_selling'], 2) }}
                            </div>
                            <span class="text-[10px] text-gray-400">Theo biểu cước {{ $sim_result['selling_tariff_code'] }}</span>
                        </div>

                        <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3">
                            <span class="text-xs text-gray-500 font-medium">Tổng Giá Mua (Buying Cost)</span>
                            <div class="text-xl font-bold text-gray-800 dark:text-white mt-1">
                                ${{ number_format($sim_result['total_buying'], 2) }}
                            </div>
                            <span class="text-[10px] text-gray-400">Theo giá hãng tàu {{ $sim_result['buying_tariff_code'] }}</span>
                        </div>

                        <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3">
                            <span class="text-xs text-gray-500 font-medium">Lợi Nhuận Gộp Ước Tính</span>
                            <div class="text-xl font-bold text-purple-600 dark:text-purple-400 mt-1">
                                +${{ number_format($sim_result['projected_profit'], 2) }}
                            </div>
                            <span class="text-[10px] font-bold text-emerald-600">Tỷ suất: {{ $sim_result['projected_margin_percent'] }}%</span>
                        </div>
                    </div>

                    <!-- Breakdown Table -->
                    <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3">
                        <h4 class="font-bold text-xs text-gray-800 dark:text-white mb-3">Chi Tiết Cước & Phụ Phí Vận Tải Tự Động</h4>
                        <div class="overflow-x-auto">
                            <table class="w-full text-start text-xs">
                                <thead class="border-b border-gray-200 text-gray-500 dark:border-gray-800">
                                    <tr>
                                        <th class="p-2.5 text-start font-semibold">Tên Khoản Cước / Phụ Phí</th>
                                        <th class="p-2.5 text-center font-semibold">Đơn Vị Tính</th>
                                        <th class="p-2.5 text-center font-semibold">Số Lượng</th>
                                        <th class="p-2.5 text-end font-semibold">Đơn Giá Bán</th>
                                        <th class="p-2.5 text-end font-semibold">Thành Tiền Bán</th>
                                        <th class="p-2.5 text-end font-semibold">Giá Mua</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                    @foreach ($sim_result['breakdowns'] as $bk)
                                        <tr>
                                            <td class="p-2.5 font-medium text-gray-800 dark:text-white">{{ $bk['charge_name'] }}</td>
                                            <td class="p-2.5 text-center text-gray-500">{{ $bk['rate_basis'] }}</td>
                                            <td class="p-2.5 text-center font-bold">{{ $bk['quantity'] }}</td>
                                            <td class="p-2.5 text-end text-gray-700 dark:text-gray-300">${{ number_format($bk['sell_unit_price'], 2) }}</td>
                                            <td class="p-2.5 text-end font-bold text-emerald-600">${{ number_format($bk['sell_amount'], 2) }}</td>
                                            <td class="p-2.5 text-end text-gray-400">${{ number_format($bk['buy_amount'], 2) }}</td>
                                        </tr>
                                    @endforeach
                                    <tr class="bg-gray-50/50 dark:bg-white/2 font-bold">
                                        <td colspan="4" class="p-2.5 text-end uppercase">Tổng Cộng Báo Giá Dự Kiến:</td>
                                        <td class="p-2.5 text-end text-emerald-600 text-sm">${{ number_format($sim_result['total_selling'], 2) }}</td>
                                        <td class="p-2.5 text-end text-gray-600">${{ number_format($sim_result['total_buying'], 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- TAB 3: SURCHARGES MATRIX -->
    @if ($activeTab === 'SURCHARGES')
        <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead class="border-b border-gray-200 text-gray-500 dark:border-gray-800 dark:text-gray-400">
                        <tr>
                            <th class="p-3 text-start font-semibold">Mã Phụ Phí</th>
                            <th class="p-3 text-start font-semibold">Tên Đầy Đủ Phụ Phí</th>
                            <th class="p-3 text-center font-semibold">Phương Thức</th>
                            <th class="p-3 text-center font-semibold">Quy Cách Tính</th>
                            <th class="p-3 text-end font-semibold">Đơn Giá Chuẩn</th>
                            <th class="p-3 text-center font-semibold">Trạng Thái</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($this->surcharges as $sc)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-white/2 transition-colors">
                                <td class="p-3 font-bold text-purple-600 dark:text-purple-400">{{ $sc->surcharge_code }}</td>
                                <td class="p-3 font-semibold text-gray-800 dark:text-white">{{ $sc->surcharge_name }}</td>
                                <td class="p-3 text-center">
                                    <span class="rounded bg-gray-100 px-2 py-0.5 text-[10px] font-bold dark:bg-gray-700">{{ $sc->transport_mode }}</span>
                                </td>
                                <td class="p-3 text-center text-gray-500">{{ $sc->rate_basis }}</td>
                                <td class="p-3 text-end font-bold text-gray-800 dark:text-white">
                                    ${{ number_format($sc->unit_price, 2) }} {{ $sc->currency_code }}
                                </td>
                                <td class="p-3 text-center">
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                                        Đang Áp Dụng
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-gray-400">Chưa có phụ phí nào.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- MODAL 1: CREATE NEW TARIFF -->
    @if ($showTariffModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-2xl rounded-2xl bg-white p-6 shadow-theme-xl dark:bg-gray-800 border border-gray-200 dark:border-gray-700 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-3 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-base font-bold text-gray-800 dark:text-white">Tạo Biểu Cước Vận Tải Mới</h3>
                    <button type="button" wire:click="closeTariffModal" class="text-gray-400 hover:text-gray-600">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <form wire:submit="saveTariff" class="mt-4 space-y-4 text-xs">
                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Tên Biểu Cước <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="new_tariff_name" class="w-full rounded-lg border border-gray-300 p-2 text-xs font-semibold dark:border-gray-700 dark:bg-gray-900" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Loại Biểu Cước</label>
                            <select wire:model="new_rate_type" class="w-full rounded-lg border border-gray-300 p-2 text-xs dark:border-gray-700 dark:bg-gray-900">
                                <option value="SELLING">Giá Bán Khách Hàng (Selling)</option>
                                <option value="BUYING">Giá Mua Hãng Tàu (Buying)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Phương Thức</label>
                            <select wire:model="new_transport_mode" class="w-full rounded-lg border border-gray-300 p-2 text-xs dark:border-gray-700 dark:bg-gray-900">
                                <option value="OCEAN">Đường Biển (Ocean)</option>
                                <option value="AIR">Đường Hàng Không (Air)</option>
                                <option value="ROAD">Đường Bộ (Road)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Hãng Vận Tải</label>
                            <select wire:model="new_carrier_id" class="w-full rounded-lg border border-gray-300 p-2 text-xs dark:border-gray-700 dark:bg-gray-900">
                                <option value="">-- Áp dụng chung --</option>
                                @foreach ($this->carriers as $cr)
                                    <option value="{{ $cr->id }}">{{ $cr->legal_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Cảng Đi (POL)</label>
                            <input type="text" wire:model="new_origin_port" class="w-full rounded-lg border border-gray-300 p-2 text-xs font-bold dark:border-gray-700 dark:bg-gray-900" />
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Cảng Đến (POD)</label>
                            <input type="text" wire:model="new_destination_port" class="w-full rounded-lg border border-gray-300 p-2 text-xs font-bold text-blue-600 dark:border-gray-700 dark:bg-gray-900" />
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Hiệu Lực Từ</label>
                            <input type="date" wire:model="new_valid_from" class="w-full rounded-lg border border-gray-300 p-2 text-xs dark:border-gray-700 dark:bg-gray-900" />
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Hiệu Lực Đến</label>
                            <input type="date" wire:model="new_valid_to" class="w-full rounded-lg border border-gray-300 p-2 text-xs dark:border-gray-700 dark:bg-gray-900" />
                        </div>
                    </div>

                    <!-- Tariff Lines -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="font-bold text-gray-700 dark:text-gray-300">Các Dòng Cước Phí</span>
                            <button type="button" wire:click="addTariffLine" class="text-brand-600 font-semibold hover:underline">
                                + Thêm Dòng Cước
                            </button>
                        </div>
                        <div class="space-y-2">
                            @foreach ($new_lines as $idx => $line)
                                <div class="flex items-center gap-2">
                                    <input type="text" wire:model="new_lines.{{ $idx }}.charge_name" placeholder="Tên cước" class="flex-1 rounded-lg border border-gray-300 p-1.5 text-xs dark:border-gray-700 dark:bg-gray-900" />
                                    <select wire:model="new_lines.{{ $idx }}.rate_basis" class="w-32 rounded-lg border border-gray-300 p-1.5 text-xs dark:border-gray-700 dark:bg-gray-900">
                                        <option value="PER_20GP">20GP</option>
                                        <option value="PER_40GP">40GP</option>
                                        <option value="PER_40HC">40HC</option>
                                        <option value="PER_CBM">CBM</option>
                                        <option value="PER_KG_NORMAL">Kg</option>
                                        <option value="PER_TRIP">Chuyến</option>
                                    </select>
                                    <input type="number" step="0.01" wire:model="new_lines.{{ $idx }}.unit_price" placeholder="Đơn giá" class="w-28 rounded-lg border border-gray-300 p-1.5 text-xs font-bold text-end dark:border-gray-700 dark:bg-gray-900" />
                                    <button type="button" wire:click="removeTariffLine({{ $idx }})" class="text-red-500 hover:text-red-700 p-1">
                                        &times;
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <button type="button" wire:click="closeTariffModal" class="rounded-xl border border-gray-300 px-4 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
                            Hủy Bỏ
                        </button>
                        <button type="submit" class="rounded-xl bg-brand-500 px-5 py-2 text-xs font-semibold text-white hover:bg-brand-600">
                            Lưu Biểu Cước
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- MODAL 2: ADD SURCHARGE RULE -->
    @if ($showSurchargeModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-theme-xl dark:bg-gray-800 border border-gray-200 dark:border-gray-700">
                <h3 class="text-base font-bold text-gray-800 dark:text-white">Thêm Quy Tắc Phụ Phí Vận Tải Mới</h3>
                <form wire:submit="saveSurcharge" class="mt-4 space-y-3 text-xs">
                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Mã Phụ Phí (Code) <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="sc_code" placeholder="e.g. THC, BAF, LSS, FSC" class="w-full rounded-lg border border-gray-300 p-2 text-xs font-bold dark:border-gray-700 dark:bg-gray-900" />
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Tên Đầy Đủ Phụ Phí <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="sc_name" class="w-full rounded-lg border border-gray-300 p-2 text-xs dark:border-gray-700 dark:bg-gray-900" />
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Phương Thức</label>
                            <select wire:model="sc_mode" class="w-full rounded-lg border border-gray-300 p-2 text-xs dark:border-gray-700 dark:bg-gray-900">
                                <option value="OCEAN">Đường Biển</option>
                                <option value="AIR">Hàng Không</option>
                                <option value="ROAD">Đường Bộ</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Quy Cách Tính</label>
                            <select wire:model="sc_basis" class="w-full rounded-lg border border-gray-300 p-2 text-xs dark:border-gray-700 dark:bg-gray-900">
                                <option value="PER_CONTAINER">Mỗi Container</option>
                                <option value="PER_KG">Mỗi kg</option>
                                <option value="PER_CBM">Mỗi CBM</option>
                                <option value="PER_SHIPMENT">Mỗi Lô Hàng</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Đơn Giá Chuẩn ($ USD) <span class="text-red-500">*</span></label>
                        <input type="number" step="0.01" wire:model="sc_price" class="w-full rounded-lg border border-gray-300 p-2 text-xs font-bold text-purple-600 dark:border-gray-700 dark:bg-gray-900" />
                    </div>
                    <div class="flex justify-end gap-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <button type="button" wire:click="closeSurchargeModal" class="rounded-xl border border-gray-300 px-4 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
                            Hủy
                        </button>
                        <button type="submit" class="rounded-xl bg-purple-600 px-5 py-2 text-xs font-semibold text-white hover:bg-purple-700">
                            Lưu Quy Tắc
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- PRINTABLE MODAL: FREIGHT TARIFF SHEET -->
    @if ($showPrintModal && $this->selectedTariff)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm print:p-0 print:bg-white">
            <div class="w-full max-w-3xl rounded-2xl bg-white p-8 shadow-theme-xl dark:bg-gray-900 border border-gray-200 dark:border-gray-700 max-h-[95vh] overflow-y-auto print:border-none print:shadow-none print:max-w-none print:p-0">
                <div class="flex items-center justify-between pb-4 border-b border-gray-200 dark:border-gray-700 print:hidden">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Bản Báo Biểu Cước Vận Tải (Tariff Sheet)</span>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="window.print()" class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-600">
                            In Biểu Cước (Print)
                        </button>
                        <button type="button" wire:click="$set('showPrintModal', false)" class="rounded-xl border border-gray-300 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
                            Đóng
                        </button>
                    </div>
                </div>

                <!-- Printable Content -->
                <div class="mt-6 text-gray-900 dark:text-gray-100 font-sans text-xs space-y-6">
                    <div class="flex justify-between items-start border-b-2 border-gray-900 pb-4">
                        <div>
                            <h2 class="text-sm font-bold uppercase tracking-wide">CÔNG TY CỔ PHẦN TIẾP VẬN VÀ GIAO NHẬN CARGO FMS</h2>
                            <p class="text-[11px] text-gray-600">PHÒNG THƯƠNG MẠI & BẢO TRỢ BIỂU CƯỚC QUỐC TẾ</p>
                            <p class="text-[10px] text-gray-500">Tòa nhà Maritime, 45 Võ Thị Sáu, Quận 1, TP. Hồ Chí Minh</p>
                        </div>
                        <div class="text-end">
                            <div class="text-base font-black text-brand-600 tracking-wider">FREIGHT TARIFF NOTICE</div>
                            <div class="text-xs font-bold">Mã số: {{ $this->selectedTariff->tariff_code }}</div>
                            <div class="text-[10px] text-gray-500">Ngày phát hành: {{ now()->format('d/m/Y') }}</div>
                        </div>
                    </div>

                    <div class="text-center py-2">
                        <h1 class="text-base font-bold uppercase tracking-wider">{{ $this->selectedTariff->tariff_name }}</h1>
                        <p class="text-[11px] text-gray-500 italic">OFFICIAL MULTIMODAL FREIGHT RATE SHEET & SURCHARGES</p>
                    </div>

                    <!-- Route Details -->
                    <div class="grid grid-cols-2 gap-4 border border-gray-300 p-3 rounded-lg text-[11px]">
                        <div>
                            <div><span class="font-bold">Cảng Xuất Phát (POL):</span> {{ $this->selectedTariff->origin_port_code }}</div>
                            <div><span class="font-bold">Cảng Đích Đến (POD):</span> {{ $this->selectedTariff->destination_port_code }}</div>
                            <div><span class="font-bold">Phương Thức:</span> {{ $this->selectedTariff->transport_mode }} ({{ $this->selectedTariff->rate_type }})</div>
                        </div>
                        <div>
                            <div><span class="font-bold">Thời Gian Hiệu Lực:</span> {{ $this->selectedTariff->valid_from->format('d/m/Y') }} &ndash; {{ $this->selectedTariff->valid_to->format('d/m/Y') }}</div>
                            <div><span class="font-bold">Thời Gian Vận Chuyển:</span> {{ $this->selectedTariff->transit_time_days }} ngày</div>
                            <div><span class="font-bold">Lộ Trình / Hãng Tàu:</span> {{ $this->selectedTariff->routing_details ?: 'Direct transit' }}</div>
                        </div>
                    </div>

                    <!-- Freight Lines Table -->
                    <table class="w-full border-collapse border border-gray-400 text-center text-[11px]">
                        <thead>
                            <tr class="bg-gray-100 font-bold">
                                <th class="border border-gray-400 p-2 text-start">Tên Khoản Cước</th>
                                <th class="border border-gray-400 p-2 text-center">Quy Cách Tính</th>
                                <th class="border border-gray-400 p-2 text-end">Đơn Giá Chuẩn</th>
                                <th class="border border-gray-400 p-2 text-center">Đồng Tiền</th>
                                <th class="border border-gray-400 p-2 text-start">Ghi Chú</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($this->selectedTariff->lines as $ln)
                                <tr>
                                    <td class="border border-gray-400 p-2 text-start font-medium">{{ $ln->charge_name }}</td>
                                    <td class="border border-gray-400 p-2 text-center font-bold">{{ $ln->rate_basis }}</td>
                                    <td class="border border-gray-400 p-2 text-end font-bold text-brand-600">${{ number_format($ln->unit_price, 2) }}</td>
                                    <td class="border border-gray-400 p-2 text-center">{{ $ln->currency_code }}</td>
                                    <td class="border border-gray-400 p-2 text-start text-gray-500">{{ $ln->notes ?: 'Cước chính ngạch' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="border border-gray-300 p-3 rounded-lg text-[11px]">
                        <span class="font-bold">Ghi Chú Biểu Cước & Điều Kiện Áp Dụng:</span>
                        {{ $this->selectedTariff->notes ?: 'Biểu cước chưa bao gồm thuế VAT (nếu có) và các chi phí kiểm hóa/lưu bãi phát sinh đặc biệt tại cảng đích.' }}
                    </div>

                    <div class="grid grid-cols-2 gap-8 text-center pt-8">
                        <div>
                            <div class="font-bold uppercase">NGƯỜI LẬP BIỂU CƯỚC</div>
                            <div class="text-[10px] text-gray-500 italic">(Ký và ghi rõ họ tên)</div>
                            <div class="mt-16 font-semibold">{{ $this->selectedTariff->creator?->name ?? 'PRICING DESK' }}</div>
                        </div>
                        <div>
                            <div class="font-bold uppercase">GIÁM ĐỐC KHỐI THƯƠNG MẠI</div>
                            <div class="text-[10px] text-gray-500 italic">(Ký, đóng dấu duyệt giá)</div>
                            <div class="mt-16 font-semibold">NGUYỄN ANH TUẤN</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
