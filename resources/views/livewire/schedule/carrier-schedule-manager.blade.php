<div class="space-y-6">
    <!-- Feedback Alerts -->
    @if ($feedbackMessage)
        <div class="flex items-center justify-between rounded-xl p-4 border {{ $feedbackType === 'success' ? 'bg-emerald-50 text-emerald-800 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-800' : 'bg-amber-50 text-amber-800 border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-800' }}">
            <div class="flex items-center gap-3">
                @if ($feedbackType === 'success')
                    <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                @else
                    <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                @endif
                <span class="text-xs font-semibold">{{ $feedbackMessage }}</span>
            </div>
            <button type="button" wire:click="$set('feedbackMessage', null)" class="text-gray-400 hover:text-gray-600">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
    @endif

    <!-- 4 High-level Schedule KPI Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        <!-- Total Active Schedules -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                </div>
                <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">
                    Schedules
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Tổng Lịch Tàu & Chuyến Bay</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                        {{ $this->kpis['total_schedules'] }} <span class="text-sm font-medium text-gray-500">lịch trình</span>
                    </h3>
                    <span class="text-xs text-gray-500">Ocean & Air</span>
                </div>
            </div>
        </div>

        <!-- Vessels Sailing (At Sea) -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                </div>
                <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">
                    At Sea
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Tàu Đang Hành Trình</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-amber-600 dark:text-amber-400">
                        {{ $this->kpis['sailing_count'] }} <span class="text-sm font-medium text-gray-500">chuyến</span>
                    </h3>
                    <span class="text-xs text-gray-500">In-Transit</span>
                </div>
            </div>
        </div>

        <!-- Upcoming Departures This Week -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                    Next 7 Days
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Khởi Hành Tuần Này</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                        {{ $this->kpis['upcoming_departures'] }} <span class="text-sm font-medium text-gray-500">chuyến</span>
                    </h3>
                    <span class="text-xs text-gray-500">CY / CFS Open</span>
                </div>
            </div>
        </div>

        <!-- Delayed Voyages & Alerts -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-rose-50 text-rose-600 dark:bg-rose-500/10 dark:text-rose-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                </div>
                <span class="rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-semibold text-rose-700 dark:bg-rose-500/10 dark:text-rose-400">
                    {{ $this->kpis['pending_alerts'] }} Alerts
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Chuyến Trễ Lịch (Delayed)</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-rose-600 dark:text-rose-400">
                        {{ $this->kpis['delayed_count'] }} <span class="text-sm font-medium text-gray-500">tàu trễ</span>
                    </h3>
                    <span class="text-xs text-gray-500">Cần đồng bộ ETA</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Header Action Bar -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3">
        <div class="flex items-center gap-3">
            <div class="flex size-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400 font-bold text-sm">
                SCH
            </div>
            <div>
                <h2 class="text-sm font-bold text-gray-800 dark:text-white">
                    Quản Lý Lịch Tàu Biển, Lịch Chuyến Bay & Cảnh Báo Trễ Lịch Trình
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Theo dõi lịch trình vận chuyển quốc tế (Vessel/Voyage/Flight), hạn chót cut-off cảng/kho CFS, cảnh báo trễ chuyến và tự động đồng bộ ETA.
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" wire:click="openCreateModal"
                class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-4 py-2.5 text-xs font-semibold text-white shadow-theme-xs hover:bg-brand-600 transition-colors">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                Thêm Lịch Trình Mới
            </button>
            <button type="button" wire:click="openPrintModal"
                class="inline-flex items-center gap-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700 dark:text-gray-300 px-4 py-2.5 text-xs font-semibold transition-colors">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                In Lịch Tàu
            </button>
        </div>
    </div>

    <!-- Navigation Tab Bar -->
    <div class="flex border-b border-gray-200 dark:border-gray-800 overflow-x-auto">
        <button type="button" wire:click="setTab('SCHEDULES')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'SCHEDULES' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Ma Trận Lịch Trình (Schedules Grid)
        </button>
        <button type="button" wire:click="setTab('CALENDAR')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'CALENDAR' ? 'border-emerald-600 text-emerald-600 dark:text-emerald-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Lịch Khởi Hành 14 Ngày (Departure Timeline)
        </button>
        <button type="button" wire:click="setTab('ALERTS')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'ALERTS' ? 'border-rose-600 text-rose-600 dark:text-rose-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Cảnh Báo Trễ Lịch & Đồng Bộ Lô Hàng (Delay Alerts)
            @if ($this->kpis['pending_alerts'] > 0)
                <span class="ms-1.5 rounded-full bg-rose-500 px-1.5 py-0.5 text-[10px] font-bold text-white">
                    {{ $this->kpis['pending_alerts'] }}
                </span>
            @endif
        </button>
    </div>

    <!-- TAB 1: SCHEDULES MATRIX -->
    @if ($activeTab === 'SCHEDULES')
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
                            placeholder="Tìm tàu, chuyến, hãng tàu, tuyến dịch vụ..."
                            class="w-full rounded-xl border border-gray-200 bg-white py-2 ps-9 pe-4 text-xs text-gray-800 placeholder-gray-400 focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white" />
                    </div>

                    <!-- Filters -->
                    <div class="flex flex-wrap items-center gap-2">
                        <!-- Mode Filter -->
                        <select wire:model.live="filterMode"
                            class="rounded-xl border border-gray-200 bg-white py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                            <option value="ALL">Tất cả phương thức</option>
                            <option value="OCEAN">Đường Biển (Ocean)</option>
                            <option value="AIR">Đường Hàng Không (Air)</option>
                        </select>

                        <!-- Status Filter -->
                        <select wire:model.live="filterStatus"
                            class="rounded-xl border border-gray-200 bg-white py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                            <option value="ALL">Tất cả trạng thái</option>
                            <option value="SCHEDULED">Đã Lên Lịch (Scheduled)</option>
                            <option value="OPEN">Đang Nhận Hàng (Open CY)</option>
                            <option value="SAILING">Đang Hành Trình (Sailing)</option>
                            <option value="ARRIVED">Đã Đến Cảng (Arrived)</option>
                            <option value="DELAYED">Trễ Lịch (Delayed)</option>
                        </select>

                        <!-- Carrier Filter -->
                        <select wire:model.live="filterCarrier"
                            class="rounded-xl border border-gray-200 bg-white py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 max-w-[200px]">
                            <option value="ALL">Tất cả hãng vận chuyển</option>
                            @foreach ($this->carriersList as $carrier)
                                <option value="{{ $carrier->id }}">{{ $carrier->legal_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Schedules Table -->
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
                <div class="overflow-x-auto">
                    <table class="w-full text-start text-xs">
                        <thead class="border-b border-gray-200 bg-gray-50/50 dark:border-gray-800 dark:bg-white/2">
                            <tr>
                                <th class="px-4 py-3.5 text-start font-semibold text-gray-600 dark:text-gray-300">Mã Lịch Trình / Mode</th>
                                <th class="px-4 py-3.5 text-start font-semibold text-gray-600 dark:text-gray-300">Hãng Vận Chuyển / Tuyến</th>
                                <th class="px-4 py-3.5 text-start font-semibold text-gray-600 dark:text-gray-300">Tàu / Chuyến (Vessel / Voyage)</th>
                                <th class="px-4 py-3.5 text-start font-semibold text-gray-600 dark:text-gray-300">Hành Trình (POL &rarr; POD)</th>
                                <th class="px-4 py-3.5 text-start font-semibold text-gray-600 dark:text-gray-300">ETD / Hạn Cut-Off</th>
                                <th class="px-4 py-3.5 text-start font-semibold text-gray-600 dark:text-gray-300">ETA / Transit</th>
                                <th class="px-4 py-3.5 text-start font-semibold text-gray-600 dark:text-gray-300">Trạng Thái</th>
                                <th class="px-4 py-3.5 text-end font-semibold text-gray-600 dark:text-gray-300">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($this->schedules as $item)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-white/2 transition-colors">
                                    <!-- Schedule Code & Mode -->
                                    <td class="px-4 py-3.5">
                                        <div class="flex items-center gap-2">
                                            @if ($item->transport_mode === 'AIR')
                                                <span class="flex size-7 items-center justify-center rounded-lg bg-sky-50 text-sky-600 dark:bg-sky-500/10 dark:text-sky-400 font-bold text-[10px]">
                                                    AIR
                                                </span>
                                            @else
                                                <span class="flex size-7 items-center justify-center rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400 font-bold text-[10px]">
                                                    SEA
                                                </span>
                                            @endif
                                            <div>
                                                <span class="font-bold text-gray-800 dark:text-white">{{ $item->schedule_code }}</span>
                                                <div class="text-[10px] text-gray-500">{{ $item->created_at->format('d/m/Y') }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Carrier & Service Loop -->
                                    <td class="px-4 py-3.5">
                                        <div class="font-medium text-gray-800 dark:text-white truncate max-w-[180px]">
                                            {{ $item->carrier ? $item->carrier->legal_name : 'N/A' }}
                                        </div>
                                        <div class="text-[10px] text-brand-600 dark:text-brand-400 font-semibold">
                                            {{ $item->service_name ?: 'Standard Service' }}
                                        </div>
                                    </td>

                                    <!-- Vessel & Voyage -->
                                    <td class="px-4 py-3.5">
                                        <div class="font-bold text-gray-800 dark:text-white">
                                            {{ $item->vessel_name }}
                                        </div>
                                        <div class="inline-flex items-center gap-1 text-[11px] font-semibold text-gray-600 dark:text-gray-300">
                                            <span class="text-gray-400">Voyage:</span> {{ $item->voyage_no }}
                                        </div>
                                    </td>

                                    <!-- Origin & Destination -->
                                    <td class="px-4 py-3.5">
                                        <div class="flex items-center gap-1 text-[11px] font-medium text-gray-800 dark:text-white">
                                            <span>{{ $item->origin_display }}</span>
                                            <svg class="size-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                            <span>{{ $item->destination_display }}</span>
                                        </div>
                                        <div class="text-[10px] text-gray-500">
                                            {{ $item->terminal_berth ?: 'Chưa chỉ định cầu cảng' }}
                                        </div>
                                    </td>

                                    <!-- ETD & Cut-offs -->
                                    <td class="px-4 py-3.5">
                                        <div class="font-bold text-gray-800 dark:text-white">
                                            {{ $item->etd ? $item->etd->format('d/m/Y H:i') : 'N/A' }}
                                        </div>
                                        @if ($item->cy_cutoff)
                                            <div class="text-[10px] text-amber-600 dark:text-amber-400">
                                                CY Cut-off: {{ $item->cy_cutoff->format('d/m H:i') }}
                                            </div>
                                        @endif
                                        @if ($item->si_cutoff)
                                            <div class="text-[10px] text-gray-500">
                                                SI: {{ $item->si_cutoff->format('d/m H:i') }}
                                            </div>
                                        @endif
                                    </td>

                                    <!-- ETA & Transit Days -->
                                    <td class="px-4 py-3.5">
                                        <div class="font-bold text-gray-800 dark:text-white">
                                            {{ $item->eta ? $item->eta->format('d/m/Y H:i') : 'N/A' }}
                                        </div>
                                        <div class="text-[10px] text-gray-500">
                                            {{ $item->transit_days }} ngày hành trình
                                        </div>
                                    </td>

                                    <!-- Status Badge -->
                                    <td class="px-4 py-3.5">
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $item->status_badge['class'] }}">
                                            @if ($item->status === 'DELAYED')
                                                <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                                Trễ {{ $item->delay_days }} ngày
                                            @else
                                                {{ $item->status_badge['label'] }}
                                            @endif
                                        </span>
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-4 py-3.5 text-end">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <button type="button" wire:click="openDetailDrawer({{ $item->id }})"
                                                class="rounded-lg p-1.5 text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5"
                                                title="Xem chi tiết lịch trình">
                                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                            </button>
                                            <button type="button" wire:click="openDelayModal({{ $item->id }})"
                                                class="rounded-lg p-1.5 text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-500/10"
                                                title="Báo cáo trễ chuyến / Thay đổi ETA">
                                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                            </button>
                                            <button type="button" wire:click="openPrintModal({{ $item->id }})"
                                                class="rounded-lg p-1.5 text-blue-500 hover:bg-blue-50 dark:hover:bg-blue-500/10"
                                                title="In thông báo lịch tàu">
                                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                        Không tìm thấy lịch trình vận chuyển nào phù hợp với bộ lọc tìm kiếm.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($this->schedules->hasPages())
                    <div class="border-t border-gray-100 p-4 dark:border-gray-800">
                        {{ $this->schedules->links() }}
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- TAB 2: 14-DAY DEPARTURE TIMELINE -->
    @if ($activeTab === 'CALENDAR')
        <div class="space-y-4">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
                <div class="flex items-center justify-between pb-4 border-b border-gray-100 dark:border-gray-800">
                    <div>
                        <h3 class="text-sm font-bold text-gray-800 dark:text-white">
                            Dòng Thời Gian Lịch Khởi Hành Tàu Biển & Chuyến Bay (14-Day Timeline)
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Theo dõi trực quan các chuyến tàu khởi hành theo từng ngày, hạn giờ cắt máng CY Cut-off và tình trạng nhận container.
                        </p>
                    </div>
                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                        Rolling 14 Days
                    </span>
                </div>

                <!-- Calendar Timeline Grid -->
                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-7 gap-3">
                    @foreach ($this->calendarDays as $day)
                        <div class="rounded-xl border p-3 flex flex-col justify-between min-h-[140px] {{ $day['isToday'] ? 'border-brand-500 bg-brand-50/20 dark:border-brand-500 dark:bg-brand-500/5' : ($day['isPast'] ? 'border-gray-100 bg-gray-50/50 dark:border-gray-800 dark:bg-white/1' : 'border-gray-200 bg-white dark:border-gray-800 dark:bg-white/2') }}">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="text-[11px] font-bold uppercase {{ $day['isToday'] ? 'text-brand-600 dark:text-brand-400' : 'text-gray-500' }}">
                                        {{ $day['date']->isoFormat('ddd') }}
                                    </span>
                                    <span class="inline-flex size-6 items-center justify-center rounded-full text-xs font-bold {{ $day['isToday'] ? 'bg-brand-500 text-white' : 'text-gray-800 dark:text-white' }}">
                                        {{ $day['date']->format('d') }}
                                    </span>
                                </div>
                                <div class="text-[10px] text-gray-400">{{ $day['date']->format('m/Y') }}</div>

                                <!-- Schedules on this date -->
                                <div class="mt-2 space-y-1.5">
                                    @forelse ($day['schedules'] as $sch)
                                        <div wire:click="openDetailDrawer({{ $sch->id }})"
                                            class="cursor-pointer rounded-lg p-1.5 text-[10px] border transition-all hover:scale-[1.02] {{ $sch->status === 'DELAYED' ? 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-800 dark:bg-rose-950/40 dark:text-rose-300' : ($sch->status === 'SAILING' ? 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-800 dark:bg-amber-950/40 dark:text-amber-300' : 'border-blue-200 bg-blue-50 text-blue-800 dark:border-blue-800 dark:bg-blue-950/40 dark:text-blue-300') }}">
                                            <div class="font-bold truncate">{{ $sch->vessel_name }}</div>
                                            <div class="flex items-center justify-between text-[9px] text-gray-500 dark:text-gray-400">
                                                <span>{{ $sch->voyage_no }}</span>
                                                <span>{{ $sch->etd->format('H:i') }}</span>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-[10px] text-gray-400 italic py-2 text-center">
                                            Không có chuyến
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- TAB 3: DELAY ALERTS & IMPACT -->
    @if ($activeTab === 'ALERTS')
        <div class="space-y-4">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
                <div class="flex items-center justify-between pb-4 border-b border-gray-100 dark:border-gray-800">
                    <div>
                        <h3 class="text-sm font-bold text-gray-800 dark:text-white">
                            Nhật Ký Cảnh Báo Trễ Chuyến & Tác Động Vận Hành (Schedule Delay Alerts)
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Cảnh báo tự động khi tàu/chuyến bay dời ngày khởi hành (ETD) hoặc dời ngày cập cảng (ETA). Cho phép gửi thông báo tới khách hàng và cập nhật ETA lô hàng.
                        </p>
                    </div>
                    <span class="rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700 dark:bg-rose-500/10 dark:text-rose-400">
                        Operational Alerts
                    </span>
                </div>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-start text-xs">
                        <thead class="border-b border-gray-200 bg-gray-50/50 dark:border-gray-800 dark:bg-white/2">
                            <tr>
                                <th class="px-4 py-3.5 text-start font-semibold text-gray-600 dark:text-gray-300">Mã Cảnh Báo</th>
                                <th class="px-4 py-3.5 text-start font-semibold text-gray-600 dark:text-gray-300">Tàu & Tuyến Bị Ảnh Hưởng</th>
                                <th class="px-4 py-3.5 text-start font-semibold text-gray-600 dark:text-gray-300">Lịch Cũ &rarr; Lịch Mới</th>
                                <th class="px-4 py-3.5 text-start font-semibold text-gray-600 dark:text-gray-300">Thời Gian Trễ / Lý Do</th>
                                <th class="px-4 py-3.5 text-start font-semibold text-gray-600 dark:text-gray-300">Lô Hàng / Booking Ảnh Hưởng</th>
                                <th class="px-4 py-3.5 text-start font-semibold text-gray-600 dark:text-gray-300">Trạng Thái Xử Lý</th>
                                <th class="px-4 py-3.5 text-end font-semibold text-gray-600 dark:text-gray-300">Hành Động</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($this->delayAlerts as $alert)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-white/2 transition-colors">
                                    <td class="px-4 py-3.5 font-bold text-gray-800 dark:text-white">
                                        {{ $alert->alert_reference }}
                                        <div class="text-[10px] text-gray-500">{{ $alert->created_at->format('d/m/Y H:i') }}</div>
                                    </td>

                                    <td class="px-4 py-3.5">
                                        <div class="font-bold text-gray-800 dark:text-white">
                                            {{ $alert->carrierSchedule ? $alert->carrierSchedule->vessel_name : 'N/A' }}
                                        </div>
                                        <div class="text-[10px] text-brand-600 dark:text-brand-400">
                                            Chuyến: {{ $alert->carrierSchedule ? $alert->carrierSchedule->voyage_no : 'N/A' }}
                                        </div>
                                    </td>

                                    <td class="px-4 py-3.5">
                                        <div class="text-[11px] text-gray-500 line-through">
                                            ETA: {{ $alert->original_eta ? $alert->original_eta->format('d/m/Y H:i') : 'N/A' }}
                                        </div>
                                        <div class="text-[11px] font-bold text-rose-600 dark:text-rose-400">
                                            ETA mới: {{ $alert->revised_eta ? $alert->revised_eta->format('d/m/Y H:i') : 'N/A' }}
                                        </div>
                                    </td>

                                    <td class="px-4 py-3.5">
                                        <div class="font-bold text-rose-600 dark:text-rose-400">
                                            +{{ $alert->delay_days }} ngày ({{ $alert->delay_hours }}h)
                                        </div>
                                        <div class="text-[10px] text-gray-600 dark:text-gray-300 max-w-[200px] truncate" title="{{ $alert->delay_reason }}">
                                            {{ $alert->delay_reason }}
                                        </div>
                                    </td>

                                    <td class="px-4 py-3.5">
                                        <div class="flex items-center gap-2">
                                            <span class="rounded bg-gray-100 dark:bg-gray-800 px-1.5 py-0.5 font-bold text-gray-700 dark:text-gray-300">
                                                {{ $alert->impacted_shipments_count }} Shipments
                                            </span>
                                            <span class="rounded bg-gray-100 dark:bg-gray-800 px-1.5 py-0.5 font-bold text-gray-700 dark:text-gray-300">
                                                {{ $alert->impacted_bookings_count }} Bookings
                                            </span>
                                        </div>
                                    </td>

                                    <td class="px-4 py-3.5">
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $alert->status_badge['class'] }}">
                                            {{ $alert->status_badge['label'] }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3.5 text-end">
                                        <div class="flex items-center justify-end gap-1.5">
                                            @if ($alert->status === 'PENDING')
                                                <button type="button" wire:click="notifyAlert({{ $alert->id }})"
                                                    class="inline-flex items-center gap-1 rounded-lg bg-blue-500 px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-blue-600">
                                                    Gửi Thông Báo
                                                </button>
                                            @endif
                                            @if ($alert->status !== 'RESOLVED')
                                                <button type="button" wire:click="resolveAlert({{ $alert->id }})"
                                                    class="inline-flex items-center gap-1 rounded-lg bg-emerald-600 px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-emerald-700">
                                                    Đã Xử Lý
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                        Không có cảnh báo trễ lịch nào được ghi nhận.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 1: CREATE SCHEDULE -->
    @if ($showCreateModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-3xl rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-4 border-b border-gray-100 dark:border-gray-800">
                    <div>
                        <h3 class="text-sm font-bold text-gray-800 dark:text-white">
                            Khởi Tạo Lịch Trình Tàu Biển / Chuyến Bay Mới
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Nhập thông tin hành trình vận chuyển, số hiệu tàu, cut-off cảng và thời gian dự kiến.
                        </p>
                    </div>
                    <button type="button" wire:click="closeCreateModal" class="text-gray-400 hover:text-gray-600">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <div class="mt-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Phương Thức Vận Chuyển</label>
                            <select wire:model.live="new_transport_mode" class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                                <option value="OCEAN">Đường Biển (Ocean Freight)</option>
                                <option value="AIR">Đường Hàng Không (Air Freight)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Hãng Vận Chuyển (Carrier / Airline)</label>
                            <select wire:model="new_carrier_id" class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                                <option value="">-- Chọn Hãng Vận Chuyển --</option>
                                @foreach ($this->carriersList as $carrier)
                                    <option value="{{ $carrier->id }}">{{ $carrier->legal_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Tên Tuyến / Dịch Vụ</label>
                            <input type="text" wire:model="new_service_name" placeholder="vd: Trans-Pacific Express (TPX)"
                                class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                {{ $new_transport_mode === 'AIR' ? 'Loại Máy Bay / Model' : 'Tên Tàu (Vessel Name)' }} *
                            </label>
                            <input type="text" wire:model="new_vessel_name" placeholder="vd: ONE APUS hoặc B777F"
                                class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                            @error('new_vessel_name') <span class="text-[10px] text-red-500">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                {{ $new_transport_mode === 'AIR' ? 'Số Hiệu Chuyến Bay (Flight No)' : 'Số Chuyến (Voyage No)' }} *
                            </label>
                            <input type="text" wire:model="new_voyage_no" placeholder="vd: 2601E hoặc VN814"
                                class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                            @error('new_voyage_no') <span class="text-[10px] text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    @if ($new_transport_mode === 'OCEAN')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Cảng Đi (POL)</label>
                                <select wire:model="new_origin_port_id" class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                                    @foreach ($this->portsList as $p)
                                        <option value="{{ $p->id }}">{{ $p->unlocode }} - {{ $p->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Cảng Đến (POD)</label>
                                <select wire:model="new_destination_port_id" class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                                    @foreach ($this->portsList as $p)
                                        <option value="{{ $p->id }}">{{ $p->unlocode }} - {{ $p->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Sân Bay Đi (AOD)</label>
                                <select wire:model="new_origin_airport_id" class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                                    @foreach ($this->airportsList as $a)
                                        <option value="{{ $a->id }}">{{ $a->iata_code }} - {{ $a->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Sân Bay Đến (AOA)</label>
                                <select wire:model="new_destination_airport_id" class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                                    @foreach ($this->airportsList as $a)
                                        <option value="{{ $a->id }}">{{ $a->iata_code }} - {{ $a->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Dự Kiến Rời Cảng (ETD) *</label>
                            <input type="datetime-local" wire:model="new_etd"
                                class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Dự Kiến Cập Cảng (ETA) *</label>
                            <input type="datetime-local" wire:model="new_eta"
                                class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                    </div>

                    <!-- Cut-off times -->
                    <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/2 border border-gray-100 dark:border-gray-800">
                        <span class="text-[11px] font-bold text-gray-700 dark:text-gray-300">Thời Hạn Hạn Chót (Operational Cut-Offs)</span>
                        <div class="mt-2 grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-[10px] text-gray-500">SI Cut-off</label>
                                <input type="datetime-local" wire:model="new_si_cutoff" class="mt-1 w-full rounded-lg border border-gray-200 bg-white p-1.5 text-xs dark:border-gray-700 dark:bg-gray-800 dark:text-white" />
                            </div>
                            <div>
                                <label class="block text-[10px] text-gray-500">CY Cut-off (Gate-in)</label>
                                <input type="datetime-local" wire:model="new_cy_cutoff" class="mt-1 w-full rounded-lg border border-gray-200 bg-white p-1.5 text-xs dark:border-gray-700 dark:bg-gray-800 dark:text-white" />
                            </div>
                            <div>
                                <label class="block text-[10px] text-gray-500">VGM / CFS Cut-off</label>
                                <input type="datetime-local" wire:model="new_cfs_cutoff" class="mt-1 w-full rounded-lg border border-gray-200 bg-white p-1.5 text-xs dark:border-gray-700 dark:bg-gray-800 dark:text-white" />
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Vị Trí Cầu Cảng / Terminal Berth</label>
                        <input type="text" wire:model="new_terminal_berth" placeholder="vd: TCIT Berth 02 (Tân Cảng Cái Mép)"
                            class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Ghi Chú Vận Hành</label>
                        <textarea wire:model="new_remarks" rows="2" placeholder="vd: Tiếp nhận container hàng lạnh, hạ bãi trước 12:00..."
                            class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white"></textarea>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-2 border-t border-gray-100 pt-4 dark:border-gray-800">
                    <button type="button" wire:click="closeCreateModal" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-800 dark:text-gray-300 dark:hover:bg-white/5">
                        Hủy Bỏ
                    </button>
                    <button type="button" wire:click="saveSchedule" class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-600">
                        Lưu Lịch Trình
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 2: REPORT DELAY -->
    @if ($showDelayModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-xl rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                <div class="flex items-center justify-between pb-4 border-b border-gray-100 dark:border-gray-800">
                    <div class="flex items-center gap-2 text-rose-600 dark:text-rose-400">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                        <h3 class="text-sm font-bold text-gray-800 dark:text-white">
                            Báo Cáo Thay Đổi Lịch Tàu & Trễ Chuyến (Report Delay)
                        </h3>
                    </div>
                    <button type="button" wire:click="closeDelayModal" class="text-gray-400 hover:text-gray-600">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <div class="mt-4 space-y-4">
                    <div class="rounded-xl bg-amber-50 p-3 text-xs text-amber-800 dark:bg-amber-500/10 dark:text-amber-300 border border-amber-200 dark:border-amber-800">
                        Ghi nhận ngày ETD/ETA mới sẽ tự động kích hoạt cảnh báo trễ chuyến và cập nhật tới các lô hàng (Shipment/Booking) đang đi trên chuyến tàu này.
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">ETD Điều Chỉnh</label>
                            <input type="datetime-local" wire:model="delay_revised_etd"
                                class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">ETA Điều Chỉnh *</label>
                            <input type="datetime-local" wire:model="delay_revised_eta"
                                class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Lý Do Trễ Lịch Trình</label>
                        <input type="text" wire:model="delay_reason" placeholder="vd: Kẹt cảng tại Singapore PSA / Bão nhiệt đới..."
                            class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" id="sync_shipments" wire:model="delay_sync_shipments" class="rounded border-gray-300 text-brand-500 focus:ring-brand-500" />
                        <label for="sync_shipments" class="text-xs text-gray-700 dark:text-gray-300 cursor-pointer">
                            Tự động đồng bộ ETA mới và ghi nhận sự kiện (Event) tới các lô hàng liên quan
                        </label>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-2 border-t border-gray-100 pt-4 dark:border-gray-800">
                    <button type="button" wire:click="closeDelayModal" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-800 dark:text-gray-300 dark:hover:bg-white/5">
                        Hủy Bỏ
                    </button>
                    <button type="button" wire:click="saveDelay" class="rounded-xl bg-rose-600 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-700">
                        Xác Nhận Trễ Chuyến
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 3: DETAIL DRAWER -->
    @if ($showDetailDrawer && $this->selectedSchedule)
        <div class="fixed inset-0 z-99999 flex justify-end bg-gray-900/50 backdrop-blur-sm">
            <div class="h-full w-full max-w-lg bg-white p-6 shadow-2xl dark:bg-gray-900 overflow-y-auto border-s border-gray-200 dark:border-gray-800">
                <div class="flex items-center justify-between pb-4 border-b border-gray-100 dark:border-gray-800">
                    <div>
                        <span class="rounded bg-brand-50 px-2 py-0.5 text-[10px] font-bold text-brand-700 dark:bg-brand-500/10 dark:text-brand-300">
                            {{ $this->selectedSchedule->schedule_code }}
                        </span>
                        <h3 class="text-base font-bold text-gray-800 dark:text-white mt-1">
                            {{ $this->selectedSchedule->vessel_name }} - {{ $this->selectedSchedule->voyage_no }}
                        </h3>
                    </div>
                    <button type="button" wire:click="closeDetailDrawer" class="text-gray-400 hover:text-gray-600">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <div class="mt-4 space-y-4">
                    <!-- Schedule Status Badge -->
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-500">Trạng Thái:</span>
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $this->selectedSchedule->status_badge['class'] }}">
                            {{ $this->selectedSchedule->status_badge['label'] }}
                        </span>
                    </div>

                    <!-- Routing Specs -->
                    <div class="rounded-xl border border-gray-100 p-4 dark:border-gray-800 bg-gray-50/50 dark:bg-white/1 space-y-2">
                        <div class="text-xs font-bold text-gray-800 dark:text-white">Thông Tin Hành Trình</div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-gray-500">Hãng Vận Chuyển:</span>
                            <span class="font-medium text-gray-800 dark:text-white">{{ $this->selectedSchedule->carrier?->legal_name ?? 'N/A' }}</span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-gray-500">Tuyến Dịch Vụ:</span>
                            <span class="font-medium text-brand-600 dark:text-brand-400">{{ $this->selectedSchedule->service_name ?: 'Standard' }}</span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-gray-500">Cảng Đi (POL):</span>
                            <span class="font-medium text-gray-800 dark:text-white">{{ $this->selectedSchedule->origin_display }}</span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-gray-500">Cảng Đến (POD):</span>
                            <span class="font-medium text-gray-800 dark:text-white">{{ $this->selectedSchedule->destination_display }}</span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-gray-500">Cầu Cảng / Terminal:</span>
                            <span class="font-medium text-gray-800 dark:text-white">{{ $this->selectedSchedule->terminal_berth ?: 'N/A' }}</span>
                        </div>
                    </div>

                    <!-- Cut-Offs Timeline -->
                    <div class="rounded-xl border border-gray-100 p-4 dark:border-gray-800 space-y-2">
                        <div class="text-xs font-bold text-gray-800 dark:text-white">Thời Gian Cắt Máng & Khởi Hành</div>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div class="rounded-lg bg-gray-50 p-2 dark:bg-white/2">
                                <span class="text-[10px] text-gray-400">ETD:</span>
                                <div class="font-bold text-gray-800 dark:text-white">{{ $this->selectedSchedule->etd?->format('d/m/Y H:i') ?? 'N/A' }}</div>
                            </div>
                            <div class="rounded-lg bg-gray-50 p-2 dark:bg-white/2">
                                <span class="text-[10px] text-gray-400">ETA:</span>
                                <div class="font-bold text-gray-800 dark:text-white">{{ $this->selectedSchedule->eta?->format('d/m/Y H:i') ?? 'N/A' }}</div>
                            </div>
                            <div class="rounded-lg bg-gray-50 p-2 dark:bg-white/2">
                                <span class="text-[10px] text-gray-400">CY Cut-off:</span>
                                <div class="font-medium text-amber-600 dark:text-amber-400">{{ $this->selectedSchedule->cy_cutoff?->format('d/m H:i') ?? 'N/A' }}</div>
                            </div>
                            <div class="rounded-lg bg-gray-50 p-2 dark:bg-white/2">
                                <span class="text-[10px] text-gray-400">SI Cut-off:</span>
                                <div class="font-medium text-gray-700 dark:text-gray-300">{{ $this->selectedSchedule->si_cutoff?->format('d/m H:i') ?? 'N/A' }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Delay Alerts History -->
                    @if ($this->selectedSchedule->delayAlerts->isNotEmpty())
                        <div class="rounded-xl border border-rose-200 p-4 dark:border-rose-900 bg-rose-50/20 dark:bg-rose-950/10 space-y-2">
                            <div class="text-xs font-bold text-rose-700 dark:text-rose-400">Lịch Sử Cảnh Báo Trễ Chuyến</div>
                            @foreach ($this->selectedSchedule->delayAlerts as $dAlert)
                                <div class="text-xs border-b border-rose-100 dark:border-rose-900/40 pb-2 last:border-0 last:pb-0">
                                    <div class="flex items-center justify-between font-bold text-rose-800 dark:text-rose-300">
                                        <span>{{ $dAlert->alert_reference }} (+{{ $dAlert->delay_days }} ngày)</span>
                                        <span class="text-[10px]">{{ $dAlert->created_at->format('d/m/Y') }}</span>
                                    </div>
                                    <div class="text-[11px] text-gray-600 dark:text-gray-400 mt-0.5">
                                        {{ $dAlert->delay_reason }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if ($this->selectedSchedule->remarks)
                        <div class="text-xs text-gray-500 italic">
                            Ghi chú: {{ $this->selectedSchedule->remarks }}
                        </div>
                    @endif
                </div>

                <div class="mt-6 flex items-center justify-between border-t border-gray-100 pt-4 dark:border-gray-800">
                    <button type="button" wire:click="openDelayModal({{ $this->selectedSchedule->id }})"
                        class="rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 dark:bg-rose-500/10 dark:text-rose-300 px-4 py-2 text-xs font-semibold">
                        Báo Cáo Trễ Lịch
                    </button>
                    <button type="button" wire:click="openPrintModal({{ $this->selectedSchedule->id }})"
                        class="rounded-xl bg-brand-500 hover:bg-brand-600 text-white px-4 py-2 text-xs font-semibold">
                        In Lịch Tàu
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 4: PRINTABLE CARRIER SAILING SCHEDULE NOTICE -->
    @if ($showPrintModal && $this->selectedSchedule)
        <div class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/70 p-4 backdrop-blur-sm">
            <div class="w-full max-w-4xl rounded-2xl bg-white p-8 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800 max-h-[92vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-4 border-b border-gray-200 dark:border-gray-800">
                    <div>
                        <h3 class="text-sm font-bold text-gray-800 dark:text-white">
                            Bản In Thông Báo Lịch Tàu & Cập Nhật Lịch Trình (Official Sailing Schedule Notice)
                        </h3>
                        <p class="text-xs text-gray-500">Chuẩn tài liệu thông báo gửi khách hàng và đối tác giao nhận logistics</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="window.print()" class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-600">
                            In Bản Cứng (Print)
                        </button>
                        <button type="button" wire:click="closePrintModal" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-800 dark:text-gray-300">
                            Đóng
                        </button>
                    </div>
                </div>

                <!-- Printable Document Sheet -->
                <div class="mt-6 border border-gray-200 p-8 rounded-xl bg-white text-gray-900 space-y-6 shadow-sm">
                    <!-- Header -->
                    <div class="flex items-start justify-between border-b-2 border-gray-800 pb-4">
                        <div>
                            <h1 class="text-lg font-black tracking-tight text-gray-900 uppercase">CARGO FMS LOGISTICS & SHIPPING CO., LTD</h1>
                            <p class="text-xs text-gray-600">Phòng Vận Tải Quốc Tế & Điều Phối Lịch Tàu (Ocean & Air Freight Desk)</p>
                            <p class="text-[11px] text-gray-500">Floor 8, Tan Cang Building, 722 Dien Bien Phu, Binh Thanh, HCMC, Vietnam</p>
                        </div>
                        <div class="text-end">
                            <div class="text-xs font-bold text-brand-600">{{ $this->selectedSchedule->schedule_code }}</div>
                            <div class="text-[10px] text-gray-500">Ngày phát hành: {{ now()->format('d/m/Y') }}</div>
                        </div>
                    </div>

                    <!-- Title -->
                    <div class="text-center py-2">
                        <h2 class="text-base font-black tracking-wide text-gray-900 uppercase">
                            THÔNG BÁO LỊCH TÀU VẬN CHUYỂN QUỐC TẾ
                        </h2>
                        <span class="text-xs font-semibold text-gray-600 uppercase">
                            OFFICIAL CARRIER SAILING SCHEDULE & CUT-OFF ADVICE
                        </span>
                    </div>

                    <!-- Vessel Specs Grid -->
                    <div class="grid grid-cols-2 gap-4 text-xs">
                        <div class="rounded border p-3 space-y-1.5">
                            <div class="flex justify-between"><span class="text-gray-500">Hãng Tàu (Carrier):</span> <span class="font-bold">{{ $this->selectedSchedule->carrier?->legal_name ?? 'N/A' }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-500">Tên Tàu (Vessel):</span> <span class="font-bold">{{ $this->selectedSchedule->vessel_name }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-500">Số Chuyến (Voyage):</span> <span class="font-bold">{{ $this->selectedSchedule->voyage_no }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-500">Tuyến Dịch Vụ:</span> <span class="font-bold text-brand-600">{{ $this->selectedSchedule->service_name ?: 'Standard Service' }}</span></div>
                        </div>
                        <div class="rounded border p-3 space-y-1.5">
                            <div class="flex justify-between"><span class="text-gray-500">Cảng Xuất Hàng (POL):</span> <span class="font-bold">{{ $this->selectedSchedule->origin_display }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-500">Cảng Dỡ Hàng (POD):</span> <span class="font-bold">{{ $this->selectedSchedule->destination_display }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-500">Cầu Cảng / Terminal:</span> <span class="font-bold">{{ $this->selectedSchedule->terminal_berth ?: 'Cat Lai / TCIT' }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-500">Thời Gian Hành Trình:</span> <span class="font-bold">{{ $this->selectedSchedule->transit_days }} ngày</span></div>
                        </div>
                    </div>

                    <!-- Cut-Off Schedule Matrix -->
                    <table class="w-full text-xs border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border p-2 text-start font-bold">Hạng Mục Lịch Trình (Milestone)</th>
                                <th class="border p-2 text-start font-bold">Thời Gian Dự Kiến (Original)</th>
                                <th class="border p-2 text-start font-bold">Thời Gian Điều Chỉnh (Updated)</th>
                                <th class="border p-2 text-start font-bold">Ghi Chú Vận Hành</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border p-2 font-medium">Hạn Chót Nộp SI (SI Cut-off)</td>
                                <td class="border p-2">{{ $this->selectedSchedule->si_cutoff?->format('d/m/Y H:i') ?? 'N/A' }}</td>
                                <td class="border p-2 font-bold text-emerald-700">{{ $this->selectedSchedule->si_cutoff?->format('d/m/Y H:i') ?? 'Đúng giờ' }}</td>
                                <td class="border p-2 text-gray-500">Nộp qua cổng EDI hoặc email docs</td>
                            </tr>
                            <tr>
                                <td class="border p-2 font-medium">Hạn Chót Vào Bãi (CY Cut-off)</td>
                                <td class="border p-2">{{ $this->selectedSchedule->cy_cutoff?->format('d/m/Y H:i') ?? 'N/A' }}</td>
                                <td class="border p-2 font-bold text-amber-700">{{ $this->selectedSchedule->cy_cutoff?->format('d/m/Y H:i') ?? 'Đúng giờ' }}</td>
                                <td class="border p-2 text-gray-500">Hạ bãi container xuất khẩu trước giờ này</td>
                            </tr>
                            <tr>
                                <td class="border p-2 font-medium">Khởi Hành (ETD)</td>
                                <td class="border p-2">{{ $this->selectedSchedule->etd?->format('d/m/Y H:i') ?? 'N/A' }}</td>
                                <td class="border p-2 font-bold text-blue-700">{{ $this->selectedSchedule->etd?->format('d/m/Y H:i') ?? 'N/A' }}</td>
                                <td class="border p-2 text-gray-500">Dự kiến rời cảng xuất</td>
                            </tr>
                            <tr>
                                <td class="border p-2 font-medium">Cập Cảng Đến (ETA)</td>
                                <td class="border p-2">{{ $this->selectedSchedule->eta?->format('d/m/Y H:i') ?? 'N/A' }}</td>
                                <td class="border p-2 font-bold {{ $this->selectedSchedule->is_delayed ? 'text-rose-700' : 'text-green-700' }}">
                                    {{ $this->selectedSchedule->eta?->format('d/m/Y H:i') ?? 'N/A' }}
                                    @if ($this->selectedSchedule->is_delayed)
                                        (+{{ $this->selectedSchedule->delay_days }} ngày)
                                    @endif
                                </td>
                                <td class="border p-2 text-gray-500">
                                    {{ $this->selectedSchedule->delay_reason ?: 'Lịch trình ổn định' }}
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    @if ($this->selectedSchedule->is_delayed)
                        <div class="rounded border border-rose-300 bg-rose-50 p-3 text-xs text-rose-900">
                            <strong>LƯU Ý THAY ĐỔI LỊCH TRÌNH:</strong> Do tình trạng {{ $this->selectedSchedule->delay_reason }}, lịch tàu cập cảng dự kiến được điều chỉnh dời lại {{ $this->selectedSchedule->delay_days }} ngày. Quý khách hàng vui lòng liên hệ bộ phận Logistics để phối hợp thủ tục nhận hàng và giải phóng vỏ container.
                        </div>
                    @endif

                    <!-- Signatures -->
                    <div class="grid grid-cols-2 gap-4 pt-6 text-xs text-center">
                        <div>
                            <div class="font-bold">ĐẠI DIỆN HÃNG VẬN CHUYỂN / ĐIỀU ĐỘ</div>
                            <div class="text-gray-400 text-[10px]">Carrier / Vessel Dispatcher</div>
                            <div class="h-16"></div>
                            <div class="font-bold">{{ $this->selectedSchedule->carrier?->legal_name ?? 'Shipping Line Agent' }}</div>
                        </div>
                        <div>
                            <div class="font-bold">BỘ PHẬN ĐIỀU HÀNH LOGISTICS FMS</div>
                            <div class="text-gray-400 text-[10px]">Freight Operations Manager</div>
                            <div class="h-16"></div>
                            <div class="font-bold underline">BỘ PHẬN ĐIỀU PHỐI HÀNH TRÌNH</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
