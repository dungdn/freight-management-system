<div class="space-y-6">
    <!-- Feedback Alerts -->
    @if ($actionMessage)
        <div class="flex items-center justify-between rounded-xl bg-emerald-50 p-4 text-emerald-800 dark:bg-emerald-500/10 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
            <div class="flex items-center gap-3">
                <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span class="text-xs font-semibold">{{ $actionMessage }}</span>
            </div>
            <button type="button" wire:click="$set('actionMessage', null)" class="text-emerald-600 hover:text-emerald-800">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
    @endif

    @if ($errorMessage)
        <div class="flex items-center justify-between rounded-xl bg-red-50 p-4 text-red-800 dark:bg-red-500/10 dark:text-red-400 border border-red-200 dark:border-red-800">
            <div class="flex items-center gap-3">
                <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span class="text-xs font-semibold">{{ $errorMessage }}</span>
            </div>
            <button type="button" wire:click="$set('errorMessage', null)" class="text-red-600 hover:text-red-800">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
    @endif

    <!-- 4 High-level Telemetry KPI Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        <!-- Total Events -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                </div>
                <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">
                    Telemetry Stream
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Tổng Số Sự Kiện Hãng Tàu</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                        {{ number_format($this->metrics['total_events']) }}
                    </h3>
                    <span class="text-xs text-gray-500">DCSA & ONE Record</span>
                </div>
            </div>
        </div>

        <!-- Matched & Processed -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                    Auto-Matched
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Đã Khớp Tự Động Với Lô Hàng</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                        {{ number_format($this->metrics['processed_events']) }}
                    </h3>
                    <span class="text-xs text-gray-500">Milestone Synced</span>
                </div>
            </div>
        </div>

        <!-- Failed / Unmatched Review -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                </div>
                <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">
                    Pending Match
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Chưa Khớp Vận Đơn / Cont</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-amber-600 dark:text-amber-400">
                        {{ number_format($this->metrics['failed_events']) }}
                    </h3>
                    <span class="text-xs text-gray-500">Cần rà soát</span>
                </div>
            </div>
        </div>

        <!-- Connected Carriers -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-purple-50 text-purple-600 dark:bg-purple-500/10 dark:text-purple-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" /></svg>
                </div>
                <span class="rounded-full bg-purple-50 px-2.5 py-0.5 text-xs font-semibold text-purple-700 dark:bg-purple-500/10 dark:text-purple-400">
                    Carriers
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Hãng Vận Tải Đang Kết Nối</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-purple-600 dark:text-purple-400">
                        {{ $this->metrics['active_carriers_count'] }} <span class="text-xs font-normal text-gray-400">hãng</span>
                    </h3>
                    <span class="text-xs text-gray-500">Ocean Lines & Air</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Tab Bar -->
    <div class="flex border-b border-gray-200 dark:border-gray-800 overflow-x-auto">
        <button type="button" wire:click="setTab('EVENTS')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'EVENTS' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Luồng Dữ Liệu Sự Kiện (Live Telemetry Stream)
        </button>
        <button type="button" wire:click="setTab('SIMULATOR')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'SIMULATOR' ? 'border-purple-600 text-purple-600 dark:text-purple-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Bộ Giả Lập Bắn Sự Kiện Hãng Tàu (Carrier Event Simulator)
        </button>
        <button type="button" wire:click="setTab('CONFIGS')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'CONFIGS' ? 'border-emerald-600 text-emerald-600 dark:text-emerald-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Cấu Hình Kết Nối API Hãng Vận Chuyển (Carrier API Adapters)
        </button>
    </div>

    <!-- TAB 1: LIVE EVENT STREAM -->
    @if ($activeTab === 'EVENTS')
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
                            placeholder="Tìm số Container, Master B/L, mã sự kiện hoặc địa điểm..."
                            class="w-full rounded-lg border border-gray-300 bg-white ps-9 pe-3 py-1.5 text-xs text-gray-700 placeholder-gray-400 shadow-xs focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200" />
                    </div>

                    <!-- Carrier & Status Filters -->
                    <div class="flex flex-wrap items-center gap-2">
                        <select wire:model.live="selectedCarrier"
                            class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200">
                            <option value="ALL">Tất cả hãng tàu</option>
                            <option value="MAERSK">Maersk Line</option>
                            <option value="MSC">MSC</option>
                            <option value="ONE">ONE</option>
                            <option value="COSCO">COSCO</option>
                            <option value="VN_AIRLINES">Vietnam Airlines</option>
                        </select>

                        <div class="flex items-center gap-1 rounded-lg border border-gray-200 p-1 dark:border-gray-700">
                            @foreach (['ALL' => 'Tất cả', 'PROCESSED' => 'Đã khớp', 'MATCH_FAILED' => 'Chưa khớp'] as $val => $lbl)
                                <button type="button" wire:click="filterStatus('{{ $val }}')"
                                    class="rounded-md px-2.5 py-1 text-xs font-semibold transition-colors {{ $selectedStatus === $val ? 'bg-brand-500 text-white' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-800' }}">
                                    {{ $lbl }}
                                </button>
                            @endforeach
                        </div>

                        <button type="button" wire:click="openPrintLog"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 shadow-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                            <svg class="size-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H9v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                            <span>In Đối Soát Telemetry</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Table of Webhook Events -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-start text-xs">
                        <thead class="border-b border-gray-200 bg-gray-50 text-gray-600 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400">
                            <tr>
                                <th class="p-3 text-start">Hãng Vận Tải</th>
                                <th class="p-3 text-start">Sự Kiện & Thời Điểm</th>
                                <th class="p-3 text-start">Container / Vận Đơn</th>
                                <th class="p-3 text-start">Địa Điểm & Tàu</th>
                                <th class="p-3 text-center">Trạng Thái Khớp</th>
                                <th class="p-3 text-end">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($this->events as $evt)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/40">
                                    <td class="p-3">
                                        <span class="inline-flex items-center gap-1.5 rounded-sm bg-blue-50 px-2 py-0.5 text-xs font-bold text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">
                                            {{ $evt->carrier_code }}
                                        </span>
                                        <div class="text-[10px] text-gray-400 mt-0.5">{{ $evt->transport_mode }}</div>
                                    </td>
                                    <td class="p-3">
                                        <div class="font-bold text-gray-800 dark:text-white/90">
                                            {{ $evt->event_code }}
                                        </div>
                                        <div class="text-[10px] text-gray-400">
                                            {{ $evt->event_time ? $evt->event_time->format('d/m/Y H:i:s') : 'N/A' }}
                                        </div>
                                    </td>
                                    <td class="p-3 font-mono">
                                        @if ($evt->container_number)
                                            <div class="font-bold text-brand-600 dark:text-brand-400">
                                                Cont: {{ $evt->container_number }}
                                            </div>
                                        @endif
                                        @if ($evt->master_bl_no)
                                            <div class="text-[11px] text-gray-600 dark:text-gray-300">
                                                MBL: {{ $evt->master_bl_no }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="p-3">
                                        <div class="font-semibold text-gray-800 dark:text-gray-200">
                                            {{ $evt->location_code }}
                                        </div>
                                        <div class="text-[10px] text-gray-400 truncate max-w-[180px]">
                                            {{ $evt->vessel_voyage ?: 'N/A' }}
                                        </div>
                                    </td>
                                    <td class="p-3 text-center">
                                        @if ($evt->processing_status === 'PROCESSED')
                                            <span class="inline-flex rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                                                ĐÃ KHỚP LÔ HÀNG
                                            </span>
                                            @if ($evt->shipment)
                                                <div class="mt-0.5 text-[10px] font-mono text-brand-600">
                                                    {{ $evt->shipment->shipment_number }}
                                                </div>
                                            @endif
                                        @else
                                            <span class="inline-flex rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-bold text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">
                                                CHƯA KHỚP
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-3 text-end">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <button type="button" wire:click="openPayload({{ $evt->id }})"
                                                class="rounded-md border border-gray-300 bg-white px-2 py-1 text-[11px] font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                                Xem JSON
                                            </button>

                                            @if ($evt->processing_status !== 'PROCESSED')
                                                <button type="button" wire:click="retryEvent({{ $evt->id }})"
                                                    class="rounded-md bg-amber-500 px-2 py-1 text-[11px] font-semibold text-white hover:bg-amber-600">
                                                    Thử Lại
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-6 text-center text-xs text-gray-400">
                                        Chưa có sự kiện telemetry nào được ghi nhận. Sử dụng Tab "Bộ Giả Lập" để bắn thử sự kiện.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $this->events->links() }}
                </div>
            </div>
        </div>
    @endif

    <!-- TAB 2: CARRIER TELEMETRY SIMULATOR -->
    @if ($activeTab === 'SIMULATOR')
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/3 max-w-2xl">
            <div class="mb-4">
                <h3 class="text-base font-bold text-gray-800 dark:text-white">
                    Bộ Giả Lập Bắn Sự Kiện Hãng Vận Tải (Carrier Event Sandbox)
                </h3>
                <p class="text-xs text-gray-500">
                    Mô phỏng tín hiệu webhook từ Maersk, MSC, ONE, Cosco hoặc Vietnam Airlines để kiểm tra dòng cập nhật tự động mốc sự kiện & DEM/DET.
                </p>
            </div>

            <form wire:submit="triggerSimulation" class="space-y-4 text-xs">
                <div>
                    <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">
                        Chọn Lô Hàng Thử Nghiệm <span class="text-red-500">*</span>
                    </label>
                    <select wire:model="simShipmentId"
                        class="w-full rounded-lg border border-gray-300 bg-white p-2.5 text-xs font-medium dark:border-gray-700 dark:bg-gray-800">
                        <option value="">-- Chọn lô hàng cần bắn sự kiện --</option>
                        @foreach ($this->eligibleShipments as $sh)
                            <option value="{{ $sh->id }}">
                                {{ $sh->shipment_number }} | MBL: {{ $sh->master_bl_no }} | Cont: {{ $sh->cargoItems->first()?->container_number }} ({{ $sh->vessel_name ?: 'Flight' }})
                            </option>
                        @endforeach
                    </select>
                    @error('simShipmentId') <span class="text-red-500 text-[11px]">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Hãng Vận Tải Giả Lập</label>
                        <select wire:model="simCarrierCode"
                            class="w-full rounded-lg border border-gray-300 bg-white p-2.5 dark:border-gray-700 dark:bg-gray-800">
                            <option value="MAERSK">Maersk Line (DCSA)</option>
                            <option value="MSC">MSC Mediterranean Shipping</option>
                            <option value="ONE">Ocean Network Express (ONE)</option>
                            <option value="COSCO">COSCO Shipping Lines</option>
                            <option value="VN_AIRLINES">Vietnam Airlines Cargo</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Mốc Sự Kiện (Event Milestone)</label>
                        <select wire:model="simEventCode"
                            class="w-full rounded-lg border border-gray-300 bg-white p-2.5 dark:border-gray-700 dark:bg-gray-800">
                            <option value="LOADED">LOADED - Đã bốc container lên tàu tại cảng đi</option>
                            <option value="DEPARTED">DEPARTED - Tàu rời cảng xuất phát (ATD)</option>
                            <option value="DISCHARGED">DISCHARGED - Dỡ container xuống bãi cảng đến (Bắt đầu tính DEM)</option>
                            <option value="GATE_OUT">GATE_OUT - Kéo container ra khỏi cảng về kho (Bắt đầu tính DET)</option>
                            <option value="EMPTY_RETURNED">EMPTY_RETURNED - Trả vỏ rỗng về depot chỉ định (Hoàn tất DET)</option>
                            <option value="DELIVERED">DELIVERED - Đã giao hàng thành công tại nhà máy</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Mã Cảng / Địa Điểm (UN/LOCODE)</label>
                        <input type="text" wire:model="simLocation" placeholder="e.g. VNSGN hoặc USLAX"
                            class="w-full rounded-lg border border-gray-300 bg-white p-2.5 dark:border-gray-700 dark:bg-gray-800" />
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Số Container Cụ Thể (Tùy chọn)</label>
                        <input type="text" wire:model="simContainerNo" placeholder="Mặc định lấy từ lô hàng"
                            class="w-full rounded-lg border border-gray-300 bg-white p-2.5 dark:border-gray-700 dark:bg-gray-800" />
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full rounded-lg bg-purple-600 px-4 py-3 text-xs font-bold text-white shadow-xs hover:bg-purple-700 transition">
                        Bắn Tín Hiệu Telemetry Ngay (Emit Webhook)
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- TAB 3: CARRIER API CONFIGS -->
    @if ($activeTab === 'CONFIGS')
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($this->configs as $cfg)
                <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="rounded-md bg-blue-50 px-2.5 py-1 text-xs font-bold text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">
                            {{ $cfg->carrier_code }}
                        </span>
                        <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                            {{ $cfg->status }}
                        </span>
                    </div>

                    <div>
                        <h4 class="text-sm font-bold text-gray-800 dark:text-white">{{ $cfg->carrier_name }}</h4>
                        <div class="text-xs text-gray-500 mt-0.5">Chuẩn giao thức: {{ $cfg->adapter_type }}</div>
                    </div>

                    <div class="rounded-lg bg-gray-50 dark:bg-gray-800/50 p-2.5 text-[11px] font-mono text-gray-600 dark:text-gray-300 break-all">
                        {{ $cfg->webhook_url }}
                    </div>

                    <div class="flex items-center justify-between text-xs text-gray-500 border-t pt-3 dark:border-gray-800">
                        <span>Đã tiếp nhận: <strong>{{ $cfg->events_count }} sự kiện</strong></span>
                        <span>{{ $cfg->last_event_at ? $cfg->last_event_at->diffForHumans() : 'Chưa có dữ liệu' }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- JSON PAYLOAD MODAL -->
    @if ($showPayloadModal && $this->selectedEvent)
        @php $ev = $this->selectedEvent; @endphp
        <div class="fixed inset-0 z-999 flex items-center justify-center overflow-y-auto bg-black/60 p-4 backdrop-blur-xs">
            <div class="relative w-full max-w-2xl rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 border dark:border-gray-800">
                <div class="flex items-center justify-between border-b pb-3 dark:border-gray-800">
                    <div>
                        <h3 class="text-sm font-bold text-gray-800 dark:text-white">
                            Raw Telemetry JSON Payload: {{ $ev->carrier_code }} - {{ $ev->event_code }}
                        </h3>
                        <p class="text-xs text-gray-400">{{ $ev->event_time ? $ev->event_time->format('d/m/Y H:i:s') : '' }}</p>
                    </div>
                    <button type="button" wire:click="closePayload" class="rounded-lg p-1 text-gray-400 hover:bg-gray-100">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <div class="mt-4">
                    <pre class="max-h-80 overflow-y-auto rounded-lg bg-gray-900 p-4 text-[11px] font-mono text-emerald-400 leading-relaxed">{{ $ev->raw_payload }}</pre>
                </div>

                <div class="mt-4 flex justify-end">
                    <button type="button" wire:click="closePayload"
                        class="rounded-lg bg-gray-100 px-4 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300">
                        Đóng
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- PRINT TELEMETRY RECONCILIATION LOG MODAL -->
    @if ($showPrintLogModal)
        <div class="fixed inset-0 z-9999 flex items-center justify-center overflow-y-auto bg-black/60 p-4 backdrop-blur-xs">
            <div class="relative w-full max-w-4xl rounded-2xl bg-white p-8 shadow-2xl dark:bg-gray-900 border dark:border-gray-800">
                <div class="flex items-center justify-between border-b pb-4 dark:border-gray-800">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">
                            Nhật Ký Đối Soát Tín Hiệu Telemetry Hãng Vận Chuyển
                        </h3>
                        <p class="text-xs text-gray-500">Carrier API & Webhooks Audit Reconciliation Report</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="window.print()"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-brand-500 px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-600">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H9v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                            In Ngay (Print)
                        </button>
                        <button type="button" wire:click="closePrintLog"
                            class="rounded-lg p-1 text-gray-400 hover:bg-gray-100">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>
                </div>

                <!-- Printable Report Body -->
                <div class="mt-6 space-y-6 text-xs text-gray-800 dark:text-gray-100 font-sans" id="printable-carrier-log">
                    <div class="text-center space-y-1">
                        <div class="font-bold uppercase tracking-wider text-sm">CARGO FMS - EDI INTEGRATION GATEWAY</div>
                        <div class="text-base font-black uppercase tracking-wide">
                            BẢNG ĐỐI SOÁT TÍN HIỆU TELEMETRY & WEBHOOK HÃNG TÀU
                        </div>
                        <div class="text-[11px] text-gray-500">
                            Thời điểm xuất báo cáo: {{ date('d/m/Y H:i:s') }}
                        </div>
                    </div>

                    <table class="w-full border border-collapse text-start">
                        <thead class="bg-gray-100 dark:bg-gray-800 border-b">
                            <tr>
                                <th class="border p-2 text-start">Hãng Vận Tải</th>
                                <th class="border p-2 text-start">Sự Kiện</th>
                                <th class="border p-2 text-start">Container / MBL</th>
                                <th class="border p-2 text-start">Địa Điểm</th>
                                <th class="border p-2 text-start">Thời Điểm</th>
                                <th class="border p-2 text-center">Khớp Lô Hàng</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($this->events->take(15) as $ev)
                                <tr>
                                    <td class="border p-2 font-bold">{{ $ev->carrier_code }}</td>
                                    <td class="border p-2">{{ $ev->event_code }}</td>
                                    <td class="border p-2 font-mono">{{ $ev->container_number ?: $ev->master_bl_no }}</td>
                                    <td class="border p-2">{{ $ev->location_code }}</td>
                                    <td class="border p-2">{{ $ev->event_time ? $ev->event_time->format('d/m/Y H:i') : '' }}</td>
                                    <td class="border p-2 text-center font-mono font-semibold text-brand-600">
                                        {{ $ev->shipment ? $ev->shipment->shipment_number : 'CHƯA KHỚP' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="grid grid-cols-2 gap-6 pt-6 text-center">
                        <div>
                            <div class="font-bold uppercase">Người Trích Xuất Dữ Liệu</div>
                            <div class="mt-14 font-semibold">{{ auth()->user()->name ?? 'EDI Specialist' }}</div>
                        </div>
                        <div>
                            <div class="font-bold uppercase">Trưởng Phòng Điều Vận FMS</div>
                            <div class="mt-14 font-semibold">Bộ Phận IT & Vận Hành</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
