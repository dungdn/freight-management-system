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

    <!-- 4 High-level Warehouse KPI Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        <!-- Total Stored Volume -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                </div>
                <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">
                    CFS In-Stock
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Tổng Lượng Hàng Trong Kho</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                        {{ number_format($this->metrics['total_cbm'], 2) }} <span class="text-sm font-medium text-gray-500">CBM</span>
                    </h3>
                    <span class="text-xs text-gray-500">{{ number_format($this->metrics['total_packages']) }} kiện</span>
                </div>
            </div>
        </div>

        <!-- Inbound Today -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                </div>
                <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                    Hôm Nay
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Phiếu Tally Nhập Kho</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                        {{ $this->metrics['today_receipts'] }} <span class="text-sm font-medium text-gray-500">phiếu</span>
                    </h3>
                    <span class="text-xs text-gray-500">Đã kiểm đếm</span>
                </div>
            </div>
        </div>

        <!-- Active Stuffing Operations -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-purple-50 text-purple-600 dark:bg-purple-500/10 dark:text-purple-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                </div>
                <span class="rounded-full bg-purple-50 px-2.5 py-0.5 text-xs font-semibold text-purple-700 dark:bg-purple-500/10 dark:text-purple-400">
                    Consolidation
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Kế Hoạch Đóng Ghép Cont</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-purple-600 dark:text-purple-400">
                        {{ $this->metrics['active_stuffing'] }} <span class="text-sm font-medium text-gray-500">container</span>
                    </h3>
                    <span class="text-xs text-gray-500">LCL Consol</span>
                </div>
            </div>
        </div>

        <!-- Capacity Utilization -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" /></svg>
                </div>
                <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">
                    Capacity
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Tỷ Lệ Lấp Đầy Kho CFS</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-amber-600 dark:text-amber-400">
                        {{ $this->metrics['utilization_percent'] }}%
                    </h3>
                    <span class="text-xs text-gray-500">{{ number_format($this->warehouse?->total_capacity_cbm) }} CBM</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Header Action Bar -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3">
        <div class="flex items-center gap-3">
            <div class="flex size-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400 font-bold text-sm">
                CFS
            </div>
            <div>
                <h2 class="text-sm font-bold text-gray-800 dark:text-white">
                    {{ $this->warehouse?->warehouse_name }}
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Mã kho: <span class="font-semibold text-gray-700 dark:text-gray-300">{{ $this->warehouse?->warehouse_code }}</span> | Hải quan quản lý: {{ $this->warehouse?->customs_sub_department_code }} | {{ $this->warehouse?->address }}
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" wire:click="openTallyModal"
                class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-4 py-2.5 text-xs font-semibold text-white shadow-theme-xs hover:bg-brand-600 transition-colors">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                Tạo Phiếu Tally Nhập Kho
            </button>
            <button type="button" wire:click="openStuffingModal"
                class="inline-flex items-center gap-2 rounded-xl bg-purple-600 px-4 py-2.5 text-xs font-semibold text-white shadow-theme-xs hover:bg-purple-700 transition-colors">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                Lập Kế Hoạch Đóng Ghép Cont
            </button>
        </div>
    </div>

    <!-- Navigation Tab Bar -->
    <div class="flex border-b border-gray-200 dark:border-gray-800 overflow-x-auto">
        <button type="button" wire:click="setTab('RECEIPTS')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'RECEIPTS' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Phiếu Nhập Kho & Tally Hàng Lẻ (Inbound Cargo Receipts)
        </button>
        <button type="button" wire:click="setTab('STUFFING')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'STUFFING' ? 'border-purple-600 text-purple-600 dark:text-purple-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Kế Hoạch Đóng Ghép Container (Stuffing & Consolidation Plans)
        </button>
        <button type="button" wire:click="setTab('LAYOUT')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'LAYOUT' ? 'border-amber-600 text-amber-600 dark:text-amber-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Sơ Đồ Vị Trí Kệ Kho (Rack & Bin Location Map)
        </button>
    </div>

    <!-- TAB 1: INBOUND RECEIPTS & TALLY SHEETS -->
    @if ($activeTab === 'RECEIPTS')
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
                            placeholder="Tìm số Tally, House B/L, Master B/L, Shipper, biển số xe..."
                            class="w-full rounded-xl border border-gray-300 bg-transparent py-2 ps-9 pe-4 text-xs focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:text-white" />
                    </div>

                    <!-- Filter Status -->
                    <div class="flex items-center gap-2 overflow-x-auto">
                        @foreach (['ALL' => 'Tất Cả Trạng Thái', 'RECEIVED' => 'Đã Kiểm Đếm', 'STORED' => 'Đã Xếp Kệ', 'STUFFED' => 'Đã Đóng Cont', 'RELEASED' => 'Đã Xuất Kho'] as $stKey => $stLabel)
                            <button type="button" wire:click="$set('filterStatus', '{{ $stKey }}')"
                                class="rounded-lg px-3 py-1.5 text-xs font-semibold whitespace-nowrap transition-colors {{ $filterStatus === $stKey ? 'bg-brand-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300' }}">
                                {{ $stLabel }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Receipts Table -->
            <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-start text-xs">
                        <thead class="border-b border-gray-200 text-gray-500 dark:border-gray-800 dark:text-gray-400">
                            <tr>
                                <th class="p-3 text-start font-semibold">Số Tally / Ngày Nhận</th>
                                <th class="p-3 text-start font-semibold">Khách Hàng / Shipper</th>
                                <th class="p-3 text-start font-semibold">Chứng Từ Vận Tải</th>
                                <th class="p-3 text-end font-semibold">Số Kiện / CBM / Trọng Lượng</th>
                                <th class="p-3 text-center font-semibold">Vị Trí Kệ Kho</th>
                                <th class="p-3 text-center font-semibold">Trạng Thái</th>
                                <th class="p-3 text-end font-semibold">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($this->receipts as $rc)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-white/2 transition-colors">
                                    <td class="p-3">
                                        <div class="font-bold text-brand-600 dark:text-brand-400">{{ $rc->tally_number }}</div>
                                        <div class="text-[11px] text-gray-400">{{ $rc->receipt_date?->format('d/m/Y H:i') }}</div>
                                        <div class="text-[10px] text-gray-500">Xe: {{ $rc->truck_plate ?: 'N/A' }}</div>
                                    </td>
                                    <td class="p-3">
                                        <div class="font-semibold text-gray-800 dark:text-white truncate max-w-[200px]">{{ $rc->customer?->legal_name ?: $rc->shipper_name }}</div>
                                        <div class="text-[11px] text-gray-500 truncate max-w-[200px]">{{ $rc->commodity_description }}</div>
                                    </td>
                                    <td class="p-3">
                                        <div class="font-medium text-gray-700 dark:text-gray-300">HBL: {{ $rc->hbl_number ?: 'N/A' }}</div>
                                        <div class="text-[11px] text-gray-400">MBL: {{ $rc->mbl_number ?: 'N/A' }}</div>
                                        @if ($rc->shipment)
                                            <span class="inline-block rounded bg-blue-50 px-1.5 py-0.5 text-[10px] font-medium text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">
                                                {{ $rc->shipment->shipment_number }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-3 text-end">
                                        <div class="font-bold text-gray-800 dark:text-white">{{ $rc->received_pieces }} {{ $rc->package_type }}</div>
                                        <div class="text-[11px] font-semibold text-blue-600 dark:text-blue-400">{{ number_format($rc->volume_cbm, 3) }} CBM</div>
                                        <div class="text-[10px] text-gray-400">{{ number_format($rc->gross_weight_kg, 1) }} kg</div>
                                        @if ($rc->damaged_pieces > 0)
                                            <span class="text-[10px] text-red-500 font-bold">Rách vỡ: {{ $rc->damaged_pieces }}</span>
                                        @endif
                                    </td>
                                    <td class="p-3 text-center">
                                        @if ($rc->location_code_snapshot)
                                            <span class="inline-flex items-center gap-1 rounded-md bg-amber-50 px-2.5 py-1 text-xs font-bold text-amber-700 dark:bg-amber-500/10 dark:text-amber-400 border border-amber-200 dark:border-amber-800">
                                                <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                                                {{ $rc->location_code_snapshot }}
                                            </span>
                                        @else
                                            <span class="text-[11px] text-gray-400 italic">Chưa xếp kệ</span>
                                        @endif
                                    </td>
                                    <td class="p-3 text-center">
                                        @php
                                            $stClass = match($rc->status) {
                                                'RECEIVED' => 'bg-blue-50 text-blue-700 dark:bg-blue-500/10 dark:text-blue-400',
                                                'STORED' => 'bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400',
                                                'STUFFED' => 'bg-purple-50 text-purple-700 dark:bg-purple-500/10 dark:text-purple-400',
                                                'RELEASED' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400',
                                                default => 'bg-gray-100 text-gray-600',
                                            };
                                        @endphp
                                        <span class="inline-block rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $stClass }}">
                                            {{ $rc->status }}
                                        </span>
                                    </td>
                                    <td class="p-3 text-end">
                                        <div class="flex items-center justify-end gap-1.5">
                                            @if ($rc->status !== 'RELEASED' && $rc->status !== 'STUFFED')
                                                <button type="button" wire:click="openLocationModal({{ $rc->id }})"
                                                    class="rounded-md border border-gray-300 bg-white px-2 py-1 text-[11px] font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                                    Xếp Kệ
                                                </button>
                                                <button type="button" wire:click="openFeeModal({{ $rc->id }})"
                                                    class="rounded-md bg-emerald-600 px-2 py-1 text-[11px] font-semibold text-white hover:bg-emerald-700">
                                                    Tính Phí / Xuất
                                                </button>
                                            @endif
                                            <button type="button" wire:click="openPrintTally({{ $rc->id }})"
                                                class="rounded-md bg-brand-50 px-2 py-1 text-[11px] font-semibold text-brand-600 hover:bg-brand-100 dark:bg-brand-500/10 dark:text-brand-400">
                                                In Tally
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-8 text-center text-xs text-gray-400">
                                        Chưa có phiếu kiểm đếm CFS nào được ghi nhận. Nhấp "Tạo Phiếu Tally Nhập Kho" để lập phiếu mới.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $this->receipts->links() }}
                </div>
            </div>
        </div>
    @endif

    <!-- TAB 2: CONTAINER STUFFING & CONSOLIDATION PLANS -->
    @if ($activeTab === 'STUFFING')
        <div class="space-y-4">
            <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-start text-xs">
                        <thead class="border-b border-gray-200 text-gray-500 dark:border-gray-800 dark:text-gray-400">
                            <tr>
                                <th class="p-3 text-start font-semibold">Mã Kế Hoạch / Ngày Đóng</th>
                                <th class="p-3 text-start font-semibold">Số Container / Seal / Loại</th>
                                <th class="p-3 text-start font-semibold">Cảng Đến / Chuyến Tàu</th>
                                <th class="p-3 text-end font-semibold">Tổng CBM / Kiện / Tải Trọng</th>
                                <th class="p-3 text-center font-semibold">Số Kiện Hàng Ghép (HBL)</th>
                                <th class="p-3 text-center font-semibold">Trạng Thái</th>
                                <th class="p-3 text-end font-semibold">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($this->stuffingPlans as $stf)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-white/2 transition-colors">
                                    <td class="p-3">
                                        <div class="font-bold text-purple-600 dark:text-purple-400">{{ $stf->stuffing_number }}</div>
                                        <div class="text-[11px] text-gray-400">{{ $stf->scheduled_at?->format('d/m/Y H:i') }}</div>
                                        <div class="text-[10px] text-gray-500">GS: {{ $stf->supervisor_name }}</div>
                                    </td>
                                    <td class="p-3">
                                        <div class="font-bold text-gray-800 dark:text-white">{{ $stf->container_number }}</div>
                                        <div class="text-[11px] text-gray-500">Seal: {{ $stf->seal_number ?: 'Chưa bấm seal' }}</div>
                                        <span class="inline-block rounded bg-purple-50 px-1.5 py-0.5 text-[10px] font-bold text-purple-700 dark:bg-purple-500/10 dark:text-purple-400">
                                            {{ $stf->container_type }}
                                        </span>
                                    </td>
                                    <td class="p-3">
                                        <div class="font-semibold text-gray-700 dark:text-gray-300">Cảng đến: {{ $stf->destination_port }}</div>
                                        <div class="text-[11px] text-gray-400">{{ $stf->vessel_voyage ?: 'Chưa gán tàu' }}</div>
                                        <div class="text-[10px] text-gray-500">MBL: {{ $stf->master_bl_no ?: 'Chưa cấp MBL' }}</div>
                                    </td>
                                    <td class="p-3 text-end">
                                        <div class="font-bold text-purple-600 dark:text-purple-400">{{ number_format($stf->total_cbm, 3) }} CBM</div>
                                        <div class="text-[11px] text-gray-700 dark:text-gray-300">{{ number_format($stf->total_packages) }} kiện</div>
                                        <div class="text-[10px] text-gray-400">{{ number_format($stf->total_gross_weight_kg, 1) }} kg</div>
                                    </td>
                                    <td class="p-3 text-center">
                                        <span class="inline-flex size-7 items-center justify-center rounded-full bg-blue-50 text-xs font-bold text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">
                                            {{ $stf->items->count() }}
                                        </span>
                                    </td>
                                    <td class="p-3 text-center">
                                        @if ($stf->status === 'COMPLETED')
                                            <span class="inline-block rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                                                Đã Niêm Chì
                                            </span>
                                        @else
                                            <span class="inline-block rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">
                                                Đang Đóng Hàng
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-3 text-end">
                                        <div class="flex items-center justify-end gap-1.5">
                                            @if ($stf->status !== 'COMPLETED')
                                                <button type="button" wire:click="completeStuffing({{ $stf->id }})"
                                                    class="rounded-md bg-purple-600 px-2 py-1 text-[11px] font-semibold text-white hover:bg-purple-700">
                                                    Hoàn Tất & Niêm Chì
                                                </button>
                                            @endif
                                            <button type="button" wire:click="openPrintStuffing({{ $stf->id }})"
                                                class="rounded-md border border-gray-300 bg-white px-2 py-1 text-[11px] font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                                In Biên Bản Đóng Hàng
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-8 text-center text-xs text-gray-400">
                                        Chưa có kế hoạch đóng ghép container nào. Nhấp "Lập Kế Hoạch Đóng Ghép Cont" để tạo mới.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $this->stuffingPlans->links() }}
                </div>
            </div>
        </div>
    @endif

    <!-- TAB 3: WAREHOUSE RACK & BIN LAYOUT -->
    @if ($activeTab === 'LAYOUT')
        <div class="space-y-4">
            <!-- Zone Filter -->
            <div class="flex items-center gap-2 overflow-x-auto rounded-2xl border border-gray-200 bg-white p-3 dark:border-gray-800 dark:bg-white/3">
                <span class="text-xs font-semibold text-gray-500 ps-2">Phân Khu Kho:</span>
                @foreach (['ALL' => 'Tất Cả Các Khu', 'ZONE_A' => 'Khu A (Hàng Tổng Hợp)', 'ZONE_B' => 'Khu B (Hàng Giá Trị Cao)', 'COOL_ZONE' => 'Kho Lạnh (Cool Zone)', 'HAZMAT' => 'Khu Hàng Nguy Hiểm (Hazmat)'] as $zKey => $zLabel)
                    <button type="button" wire:click="$set('filterZone', '{{ $zKey }}')"
                        class="rounded-lg px-3 py-1.5 text-xs font-semibold whitespace-nowrap transition-colors {{ $filterZone === $zKey ? 'bg-amber-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300' }}">
                        {{ $zLabel }}
                    </button>
                @endforeach
            </div>

            <!-- Rack & Bin Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach ($this->locations as $loc)
                    @php
                        $pct = $loc->max_cbm > 0 ? min(100, round(($loc->current_cbm / $loc->max_cbm) * 100)) : 0;
                        $cardBg = $loc->is_occupied ? 'border-amber-300 bg-amber-50/30 dark:border-amber-700/50' : 'border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3';
                    @endphp
                    <div class="rounded-2xl border p-4 transition-all hover:shadow-theme-xs {{ $cardBg }}">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-sm text-gray-800 dark:text-white">{{ $loc->location_code }}</span>
                            <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $loc->is_occupied ? 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-400' : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-400' }}">
                                {{ $loc->is_occupied ? 'Đang Chứa Hàng' : 'Còn Trống' }}
                            </span>
                        </div>

                        <div class="mt-2 text-xs text-gray-500">
                            Phân khu: <span class="font-medium text-gray-700 dark:text-gray-300">{{ $loc->zone_code }}</span> | Kệ: {{ $loc->rack_number }} | Ô: {{ $loc->bin_number }}
                        </div>

                        <div class="mt-3">
                            <div class="flex justify-between text-[11px] font-medium text-gray-600 dark:text-gray-400 mb-1">
                                <span>Thể tích: {{ number_format($loc->current_cbm, 1) }} / {{ number_format($loc->max_cbm, 1) }} CBM</span>
                                <span>{{ $pct }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-1.5 dark:bg-gray-700 overflow-hidden">
                                <div class="h-1.5 rounded-full {{ $pct > 80 ? 'bg-red-500' : ($pct > 50 ? 'bg-amber-500' : 'bg-emerald-500') }}" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>

                        <!-- Active Stored Cargo items preview -->
                        <div class="mt-3 pt-3 border-t border-gray-100 dark:border-gray-800 text-[11px]">
                            @php
                                $locReceipts = $loc->receipts()->whereIn('status', ['RECEIVED', 'STORED'])->get();
                            @endphp
                            @if ($locReceipts->isNotEmpty())
                                <div class="font-semibold text-gray-700 dark:text-gray-300 mb-1">Lô hàng đang lưu:</div>
                                <div class="space-y-1">
                                    @foreach ($locReceipts as $lrc)
                                        <div class="flex justify-between text-gray-500">
                                            <span class="truncate max-w-[140px]">{{ $lrc->tally_number }} ({{ $lrc->hbl_number ?: 'No HBL' }})</span>
                                            <span class="font-semibold text-blue-600">{{ number_format($lrc->volume_cbm, 2) }} CBM</span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-gray-400 italic">Sẵn sàng nhận hàng mới</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- MODAL 1: CREATE INBOUND TALLY SHEET -->
    @if ($showTallyModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-2xl rounded-2xl bg-white p-6 shadow-theme-xl dark:bg-gray-800 border border-gray-200 dark:border-gray-700 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-4 border-b border-gray-200 dark:border-gray-700">
                    <div>
                        <h3 class="text-base font-bold text-gray-800 dark:text-white">Tạo Phiếu Kiểm Đếm Tally Nhập Kho CFS</h3>
                        <p class="text-xs text-gray-500">Nhập thông tin kiểm đếm vật lý, ghi nhận số lượng và phân loại hàng xuất nhập khẩu</p>
                    </div>
                    <button type="button" wire:click="closeTallyModal" class="text-gray-400 hover:text-gray-600">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <form wire:submit="saveTally" class="mt-4 space-y-4 text-xs">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Loại Phiếu Nhập Kho <span class="text-red-500">*</span></label>
                            <select wire:model="tally_receipt_type" class="w-full rounded-lg border border-gray-300 bg-white p-2 text-xs dark:border-gray-700 dark:bg-gray-900">
                                <option value="INBOUND_LCL_EXPORT">Tập kết hàng lẻ đóng ghép xuất khẩu (LCL Export)</option>
                                <option value="STRIPPED_LCL_IMPORT">Rút ruột container hàng lẻ nhập khẩu (LCL Import)</option>
                                <option value="BONDED_STORAGE">Lưu kho ngoại quan tạm nhập tái xuất (Bonded)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Khách Hàng / Chủ Hàng <span class="text-red-500">*</span></label>
                            <select wire:model="tally_customer_id" class="w-full rounded-lg border border-gray-300 bg-white p-2 text-xs dark:border-gray-700 dark:bg-gray-900">
                                <option value="">-- Chọn khách hàng --</option>
                                @foreach ($this->customers as $cust)
                                    <option value="{{ $cust->id }}">{{ $cust->legal_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Số House B/L (HBL)</label>
                            <input type="text" wire:model="tally_hbl_number" placeholder="e.g. HBL26-00123" class="w-full rounded-lg border border-gray-300 p-2 text-xs dark:border-gray-700 dark:bg-gray-900" />
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Số Master B/L (MBL)</label>
                            <input type="text" wire:model="tally_mbl_number" placeholder="e.g. EMCU12345678" class="w-full rounded-lg border border-gray-300 p-2 text-xs dark:border-gray-700 dark:bg-gray-900" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Người Gửi Hàng (Shipper)</label>
                            <input type="text" wire:model="tally_shipper_name" class="w-full rounded-lg border border-gray-300 p-2 text-xs dark:border-gray-700 dark:bg-gray-900" />
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Người Nhận Hàng (Consignee)</label>
                            <input type="text" wire:model="tally_consignee_name" class="w-full rounded-lg border border-gray-300 p-2 text-xs dark:border-gray-700 dark:bg-gray-900" />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 bg-gray-50 p-3 rounded-xl dark:bg-white/2">
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Kiện Khai Báo <span class="text-red-500">*</span></label>
                            <input type="number" wire:model="tally_declared_pieces" class="w-full rounded-lg border border-gray-300 p-2 text-xs font-bold dark:border-gray-700 dark:bg-gray-900" />
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Kiện Thực Nhận <span class="text-red-500">*</span></label>
                            <input type="number" wire:model="tally_received_pieces" class="w-full rounded-lg border border-gray-300 p-2 text-xs font-bold text-emerald-600 dark:border-gray-700 dark:bg-gray-900" />
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Thể Tích CBM <span class="text-red-500">*</span></label>
                            <input type="number" step="0.001" wire:model="tally_volume_cbm" class="w-full rounded-lg border border-gray-300 p-2 text-xs font-bold text-blue-600 dark:border-gray-700 dark:bg-gray-900" />
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Trọng Lượng (kg) <span class="text-red-500">*</span></label>
                            <input type="number" step="0.1" wire:model="tally_weight_kg" class="w-full rounded-lg border border-gray-300 p-2 text-xs font-bold dark:border-gray-700 dark:bg-gray-900" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Vị Trí Xếp Kệ Kho</label>
                            <select wire:model="tally_location_id" class="w-full rounded-lg border border-gray-300 p-2 text-xs dark:border-gray-700 dark:bg-gray-900">
                                <option value="">-- Chưa chỉ định vị trí --</option>
                                @foreach ($this->locations as $lc)
                                    <option value="{{ $lc->id }}">{{ $lc->location_code }} (Còn {{ number_format($lc->max_cbm - $lc->current_cbm, 1) }} CBM)</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Biển Số Xe Tải</label>
                            <input type="text" wire:model="tally_truck_plate" class="w-full rounded-lg border border-gray-300 p-2 text-xs dark:border-gray-700 dark:bg-gray-900" />
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Tài Xế Giao Hàng</label>
                            <input type="text" wire:model="tally_driver_name" class="w-full rounded-lg border border-gray-300 p-2 text-xs dark:border-gray-700 dark:bg-gray-900" />
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Tình Trạng Hàng Hóa & Ghi Chú Giám Định</label>
                        <input type="text" wire:model="tally_condition_remarks" class="w-full rounded-lg border border-gray-300 p-2 text-xs dark:border-gray-700 dark:bg-gray-900" />
                    </div>

                    <div class="flex justify-end gap-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <button type="button" wire:click="closeTallyModal" class="rounded-xl border border-gray-300 px-4 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
                            Hủy Bỏ
                        </button>
                        <button type="submit" class="rounded-xl bg-brand-500 px-5 py-2 text-xs font-semibold text-white hover:bg-brand-600">
                            Lưu Phiếu Tally Nhập Kho
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- MODAL 2: CREATE STUFFING CONSOLIDATION PLAN -->
    @if ($showStuffingModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-2xl rounded-2xl bg-white p-6 shadow-theme-xl dark:bg-gray-800 border border-gray-200 dark:border-gray-700 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-4 border-b border-gray-200 dark:border-gray-700">
                    <div>
                        <h3 class="text-base font-bold text-gray-800 dark:text-white">Lập Kế Hoạch Đóng Ghép Container (CFS Stuffing)</h3>
                        <p class="text-xs text-gray-500">Gộp nhiều lô hàng lẻ (LCL) vào 1 container FCL xuất khẩu</p>
                    </div>
                    <button type="button" wire:click="closeStuffingModal" class="text-gray-400 hover:text-gray-600">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <form wire:submit="saveStuffing" class="mt-4 space-y-4 text-xs">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Số Container <span class="text-red-500">*</span></label>
                            <input type="text" wire:model="stf_container_number" class="w-full rounded-lg border border-gray-300 p-2 text-xs font-bold dark:border-gray-700 dark:bg-gray-900" />
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Số Niêm Chì (Seal) <span class="text-red-500">*</span></label>
                            <input type="text" wire:model="stf_seal_number" class="w-full rounded-lg border border-gray-300 p-2 text-xs dark:border-gray-700 dark:bg-gray-900" />
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Loại Container</label>
                            <select wire:model="stf_container_type" class="w-full rounded-lg border border-gray-300 p-2 text-xs dark:border-gray-700 dark:bg-gray-900">
                                <option value="20GP">20GP (33 CBM)</option>
                                <option value="40GP">40GP (67 CBM)</option>
                                <option value="40HC">40HC (76 CBM)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Cảng Đến (POD)</label>
                            <input type="text" wire:model="stf_destination_port" class="w-full rounded-lg border border-gray-300 p-2 text-xs dark:border-gray-700 dark:bg-gray-900" />
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Tên Tàu / Số Chuyến</label>
                            <input type="text" wire:model="stf_vessel_voyage" placeholder="e.g. EVER GENIUS / 0932E" class="w-full rounded-lg border border-gray-300 p-2 text-xs dark:border-gray-700 dark:bg-gray-900" />
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Giám Sát Đóng Hàng</label>
                            <input type="text" wire:model="stf_supervisor_name" class="w-full rounded-lg border border-gray-300 p-2 text-xs dark:border-gray-700 dark:bg-gray-900" />
                        </div>
                    </div>

                    <!-- Receipt Selection List -->
                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">
                            Chọn Các Lô Hàng Lẻ Cần Đóng Ghép Vào Container <span class="text-red-500">*</span>
                        </label>
                        <div class="max-h-48 overflow-y-auto rounded-xl border border-gray-200 dark:border-gray-700 divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($this->eligibleReceiptsForStuffing as $el)
                                <label class="flex items-center justify-between p-2.5 hover:bg-gray-50 dark:hover:bg-white/2 cursor-pointer">
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" wire:model="stf_selected_receipt_ids" value="{{ $el->id }}"
                                            class="rounded text-purple-600 focus:ring-purple-500" />
                                        <div>
                                            <span class="font-bold text-gray-800 dark:text-white">{{ $el->tally_number }}</span>
                                            <span class="text-gray-400"> | HBL: {{ $el->hbl_number ?: 'N/A' }} | {{ $el->shipper_name }}</span>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <span class="font-bold text-purple-600">{{ number_format($el->volume_cbm, 2) }} CBM</span>
                                        <span class="text-gray-400"> ({{ $el->received_pieces }} kiện)</span>
                                    </div>
                                </label>
                            @empty
                                <div class="p-4 text-center text-gray-400">
                                    Hiện không có lô hàng lẻ nào đang lưu kho sẵn sàng đóng ghép.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <button type="button" wire:click="closeStuffingModal" class="rounded-xl border border-gray-300 px-4 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
                            Hủy Bỏ
                        </button>
                        <button type="submit" class="rounded-xl bg-purple-600 px-5 py-2 text-xs font-semibold text-white hover:bg-purple-700">
                            Lập Kế Hoạch Đóng Ghép Cont
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- MODAL 3: ASSIGN LOCATION -->
    @if ($showLocationModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-theme-xl dark:bg-gray-800 border border-gray-200 dark:border-gray-700">
                <h3 class="text-base font-bold text-gray-800 dark:text-white">Xếp Hàng Vào Vị Trí Kệ Kho</h3>
                <p class="text-xs text-gray-500 mt-1">
                    Phiếu Tally: <span class="font-bold text-brand-600">{{ $this->selectedReceipt?->tally_number }}</span> ({{ $this->selectedReceipt?->volume_cbm }} CBM)
                </p>

                <div class="mt-4 space-y-3 text-xs">
                    <label class="block font-semibold text-gray-700 dark:text-gray-300">Chọn Ô Kệ / Vị Trí Kho:</label>
                    <select wire:model="targetLocationId" class="w-full rounded-lg border border-gray-300 p-2.5 text-xs dark:border-gray-700 dark:bg-gray-900">
                        <option value="">-- Chọn vị trí ô kệ --</option>
                        @foreach ($this->locations as $lc)
                            <option value="{{ $lc->id }}">
                                {{ $lc->location_code }} ({{ $lc->zone_code }}) | Còn trống: {{ number_format($lc->max_cbm - $lc->current_cbm, 1) }} CBM
                            </option>
                        @endforeach
                    </select>

                    <div class="flex justify-end gap-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <button type="button" wire:click="$set('showLocationModal', false)" class="rounded-xl border border-gray-300 px-4 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
                            Hủy
                        </button>
                        <button type="button" wire:click="assignLocation" class="rounded-xl bg-brand-500 px-5 py-2 text-xs font-semibold text-white hover:bg-brand-600">
                            Xác Nhận Lưu Kho
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 4: STORAGE FEE & RELEASE CARGO -->
    @if ($showFeeModal && $this->feeCalculation)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-theme-xl dark:bg-gray-800 border border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between pb-3 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-base font-bold text-gray-800 dark:text-white">Bảng Tính Phí Lưu Kho & Xuất Hàng CFS</h3>
                    <button type="button" wire:click="$set('showFeeModal', false)" class="text-gray-400 hover:text-gray-600">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <div class="mt-4 space-y-3 text-xs">
                    <div class="flex justify-between p-2 rounded-lg bg-gray-50 dark:bg-white/2">
                        <span class="text-gray-500">Phiếu Tally:</span>
                        <span class="font-bold text-gray-800 dark:text-white">{{ $this->selectedReceipt?->tally_number }}</span>
                    </div>
                    <div class="flex justify-between p-2 rounded-lg bg-gray-50 dark:bg-white/2">
                        <span class="text-gray-500">Thể tích tính phí:</span>
                        <span class="font-bold text-blue-600">{{ $this->feeCalculation['volume_cbm'] }} CBM</span>
                    </div>
                    <div class="flex justify-between p-2 rounded-lg bg-gray-50 dark:bg-white/2">
                        <span class="text-gray-500">Thời gian lưu kho:</span>
                        <span>{{ $this->feeCalculation['total_days'] }} ngày (Miễn phí: {{ $this->feeCalculation['free_days'] }} ngày)</span>
                    </div>
                    <div class="flex justify-between p-2 rounded-lg bg-gray-50 dark:bg-white/2">
                        <span class="text-gray-500">Số ngày quá hạn tính phí:</span>
                        <span class="font-bold {{ $this->feeCalculation['overdue_days'] > 0 ? 'text-red-500' : 'text-emerald-600' }}">
                            {{ $this->feeCalculation['overdue_days'] }} ngày
                        </span>
                    </div>

                    <div class="border-t border-dashed border-gray-200 dark:border-gray-700 pt-3 space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-500">1. Phí bốc xếp / nâng hạ nhập kho:</span>
                            <span class="font-semibold">{{ number_format($this->feeCalculation['handling_in_fee']) }} VND</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">2. Phí lưu kho phát sinh:</span>
                            <span class="font-semibold">{{ number_format($this->feeCalculation['storage_fee']) }} VND</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">3. Phí nâng hạ xuất kho:</span>
                            <span class="font-semibold">{{ number_format($this->feeCalculation['handling_out_fee']) }} VND</span>
                        </div>
                        <div class="flex justify-between p-3 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 text-emerald-800 dark:text-emerald-400 font-bold text-sm">
                            <span>TỔNG CỘNG PHÍ KHO:</span>
                            <span>{{ number_format($this->feeCalculation['total_amount']) }} VND</span>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <button type="button" wire:click="$set('showFeeModal', false)" class="rounded-xl border border-gray-300 px-4 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
                            Đóng
                        </button>
                        <button type="button" wire:click="releaseCargo" class="rounded-xl bg-emerald-600 px-5 py-2 text-xs font-semibold text-white hover:bg-emerald-700">
                            Xác Nhận Xuất Kho Giao Hàng
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- PRINTABLE MODAL 1: CFS INBOUND CARGO TALLY SHEET -->
    @if ($showPrintTallyModal && $this->selectedReceipt)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm print:p-0 print:bg-white">
            <div class="w-full max-w-3xl rounded-2xl bg-white p-8 shadow-theme-xl dark:bg-gray-900 border border-gray-200 dark:border-gray-700 max-h-[95vh] overflow-y-auto print:border-none print:shadow-none print:max-w-none print:p-0">
                <div class="flex items-center justify-between pb-4 border-b border-gray-200 dark:border-gray-700 print:hidden">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Bản In Phiếu Tally Kiểm Đếm Kho CFS</span>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="window.print()" class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-600">
                            In Phiếu Tally (Print)
                        </button>
                        <button type="button" wire:click="$set('showPrintTallyModal', false)" class="rounded-xl border border-gray-300 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
                            Đóng
                        </button>
                    </div>
                </div>

                <!-- Printable Document Layout -->
                <div class="mt-6 text-gray-900 dark:text-gray-100 font-sans text-xs space-y-6">
                    <!-- Letterhead -->
                    <div class="flex justify-between items-start border-b-2 border-gray-900 pb-4">
                        <div>
                            <h2 class="text-sm font-bold uppercase tracking-wide">CÔNG TY CỔ PHẦN TIẾP VẬN VÀ KHO VẬN CARGO FMS</h2>
                            <p class="text-[11px] text-gray-600">HỆ THỐNG KHO CFS & LOGISTICS TRUNG CHUYỂN QUỐC TẾ</p>
                            <p class="text-[10px] text-gray-500">{{ $this->selectedReceipt->warehouse?->address }}</p>
                            <p class="text-[10px] text-gray-500">Mã kho Hải quan: {{ $this->selectedReceipt->warehouse?->customs_sub_department_code }} | Tel: (028) 3822-8888</p>
                        </div>
                        <div class="text-end">
                            <div class="text-base font-black text-brand-600 tracking-wider">TALLY SHEET</div>
                            <div class="text-xs font-bold">Số: {{ $this->selectedReceipt->tally_number }}</div>
                            <div class="text-[10px] text-gray-500">Ngày lập: {{ $this->selectedReceipt->receipt_date?->format('d/m/Y H:i') }}</div>
                        </div>
                    </div>

                    <!-- Title -->
                    <div class="text-center py-2">
                        <h1 class="text-base font-bold uppercase tracking-wider">PHIẾU KIỂM ĐẾM & BIÊN BẢN GIAO NHẬN HÀNG KHO CFS</h1>
                        <p class="text-[11px] text-gray-500 italic">CFS INBOUND CARGO RECEIVING & TALLY INSPECTION REPORT</p>
                    </div>

                    <!-- Parties & Transport Details -->
                    <div class="grid grid-cols-2 gap-4 border border-gray-300 p-3 rounded-lg text-[11px]">
                        <div>
                            <div><span class="font-bold">Khách Hàng:</span> {{ $this->selectedReceipt->customer?->legal_name ?: 'Khách hàng vãng lai' }}</div>
                            <div><span class="font-bold">Người Gửi (Shipper):</span> {{ $this->selectedReceipt->shipper_name }}</div>
                            <div><span class="font-bold">Người Nhận (Consignee):</span> {{ $this->selectedReceipt->consignee_name }}</div>
                            <div><span class="font-bold">Tài Xế Giao Hàng:</span> {{ $this->selectedReceipt->driver_name ?: 'Chưa cập nhật' }}</div>
                        </div>
                        <div>
                            <div><span class="font-bold">Số House B/L:</span> {{ $this->selectedReceipt->hbl_number ?: 'N/A' }}</div>
                            <div><span class="font-bold">Số Master B/L:</span> {{ $this->selectedReceipt->mbl_number ?: 'N/A' }}</div>
                            <div><span class="font-bold">Biển Số Xe Vận Chuyển:</span> {{ $this->selectedReceipt->truck_plate ?: 'N/A' }}</div>
                            <div><span class="font-bold">Vị Trí Kệ Lưu Kho:</span> <span class="font-bold text-amber-600">{{ $this->selectedReceipt->location_code_snapshot ?: 'Chưa xếp kệ' }}</span></div>
                        </div>
                    </div>

                    <!-- Cargo Details Table -->
                    <table class="w-full border-collapse border border-gray-400 text-center text-[11px]">
                        <thead>
                            <tr class="bg-gray-100 font-bold">
                                <th class="border border-gray-400 p-2 text-start">Mô Tả Hàng Hóa</th>
                                <th class="border border-gray-400 p-2">Quy Cách</th>
                                <th class="border border-gray-400 p-2">Kiện Khai Báo</th>
                                <th class="border border-gray-400 p-2">Kiện Thực Nhận</th>
                                <th class="border border-gray-400 p-2">Rách Vỡ</th>
                                <th class="border border-gray-400 p-2">Thiếu Hụt</th>
                                <th class="border border-gray-400 p-2">Thể Tích (CBM)</th>
                                <th class="border border-gray-400 p-2">Trọng Lượng (kg)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border border-gray-400 p-2 text-start font-medium">{{ $this->selectedReceipt->commodity_description }}</td>
                                <td class="border border-gray-400 p-2">{{ $this->selectedReceipt->package_type }}</td>
                                <td class="border border-gray-400 p-2">{{ $this->selectedReceipt->declared_pieces }}</td>
                                <td class="border border-gray-400 p-2 font-bold">{{ $this->selectedReceipt->received_pieces }}</td>
                                <td class="border border-gray-400 p-2 {{ $this->selectedReceipt->damaged_pieces > 0 ? 'font-bold text-red-600' : '' }}">{{ $this->selectedReceipt->damaged_pieces }}</td>
                                <td class="border border-gray-400 p-2 {{ $this->selectedReceipt->shortage_pieces > 0 ? 'font-bold text-red-600' : '' }}">{{ $this->selectedReceipt->shortage_pieces }}</td>
                                <td class="border border-gray-400 p-2 font-bold text-blue-600">{{ number_format($this->selectedReceipt->volume_cbm, 3) }}</td>
                                <td class="border border-gray-400 p-2">{{ number_format($this->selectedReceipt->gross_weight_kg, 1) }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Remarks -->
                    <div class="border border-gray-300 p-3 rounded-lg text-[11px]">
                        <span class="font-bold">Tình Trạng Hàng Khi Nhận:</span> {{ $this->selectedReceipt->condition_remarks }}
                    </div>

                    <!-- Signatures -->
                    <div class="grid grid-cols-3 gap-6 text-center pt-8">
                        <div>
                            <div class="font-bold uppercase">NGƯỜI GIAO HÀNG / TÀI XẾ</div>
                            <div class="text-[10px] text-gray-500 italic">(Ký và ghi rõ họ tên)</div>
                            <div class="mt-16 font-semibold">{{ $this->selectedReceipt->driver_name ?: '................................' }}</div>
                        </div>
                        <div>
                            <div class="font-bold uppercase">NHÂN VIÊN KIỂM ĐẾM (TALLY)</div>
                            <div class="text-[10px] text-gray-500 italic">(Ký và ghi rõ họ tên)</div>
                            <div class="mt-16 font-semibold">{{ $this->selectedReceipt->tally_clerk_name }}</div>
                        </div>
                        <div>
                            <div class="font-bold uppercase">THỦ KHO CFS</div>
                            <div class="text-[10px] text-gray-500 italic">(Ký, đóng dấu xác nhận)</div>
                            <div class="mt-16 font-semibold">BÙI VĂN THUẬN</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- PRINTABLE MODAL 2: CONTAINER STUFFING REPORT -->
    @if ($showPrintStuffingModal && $this->selectedStuffing)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm print:p-0 print:bg-white">
            <div class="w-full max-w-3xl rounded-2xl bg-white p-8 shadow-theme-xl dark:bg-gray-900 border border-gray-200 dark:border-gray-700 max-h-[95vh] overflow-y-auto print:border-none print:shadow-none print:max-w-none print:p-0">
                <div class="flex items-center justify-between pb-4 border-b border-gray-200 dark:border-gray-700 print:hidden">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Biên Bản Đóng Ghép Container (Stuffing Report)</span>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="window.print()" class="rounded-xl bg-purple-600 px-4 py-2 text-xs font-semibold text-white hover:bg-purple-700">
                            In Biên Bản (Print)
                        </button>
                        <button type="button" wire:click="$set('showPrintStuffingModal', false)" class="rounded-xl border border-gray-300 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
                            Đóng
                        </button>
                    </div>
                </div>

                <!-- Printable Stuffing Layout -->
                <div class="mt-6 text-gray-900 dark:text-gray-100 font-sans text-xs space-y-6">
                    <div class="flex justify-between items-start border-b-2 border-gray-900 pb-4">
                        <div>
                            <h2 class="text-sm font-bold uppercase tracking-wide">CÔNG TY CỔ PHẦN TIẾP VẬN VÀ KHO VẬN CARGO FMS</h2>
                            <p class="text-[11px] text-gray-600">TRUNG TÂM KHAI THÁC CFS & ĐÓNG GHÉP CONTAINER XUẤT KHẨU</p>
                            <p class="text-[10px] text-gray-500">{{ $this->selectedStuffing->warehouse?->warehouse_name }} | {{ $this->selectedStuffing->warehouse?->address }}</p>
                        </div>
                        <div class="text-end">
                            <div class="text-base font-black text-purple-600 tracking-wider">STUFFING REPORT</div>
                            <div class="text-xs font-bold">Mã kế hoạch: {{ $this->selectedStuffing->stuffing_number }}</div>
                            <div class="text-[10px] text-gray-500">Ngày lập: {{ $this->selectedStuffing->scheduled_at?->format('d/m/Y') }}</div>
                        </div>
                    </div>

                    <div class="text-center py-2">
                        <h1 class="text-base font-bold uppercase tracking-wider">BIÊN BẢN ĐÓNG GHÉP HÀNG & NIÊM PHONG CONTAINER CFS</h1>
                        <p class="text-[11px] text-gray-500 italic">CONTAINER STUFFING PLAN & SEALING INSPECTION REPORT</p>
                    </div>

                    <!-- Container & Voyage Summary -->
                    <div class="grid grid-cols-2 gap-4 border border-gray-300 p-3 rounded-lg text-[11px]">
                        <div>
                            <div><span class="font-bold">Số Container:</span> <span class="font-bold text-purple-600 text-sm">{{ $this->selectedStuffing->container_number }}</span></div>
                            <div><span class="font-bold">Số Niêm Chì (Seal No):</span> <span class="font-bold text-red-600">{{ $this->selectedStuffing->seal_number ?: 'Chưa bấm chì' }}</span></div>
                            <div><span class="font-bold">Loại Container:</span> {{ $this->selectedStuffing->container_type }}</div>
                        </div>
                        <div>
                            <div><span class="font-bold">Cảng Đến (POD):</span> {{ $this->selectedStuffing->destination_port }}</div>
                            <div><span class="font-bold">Tên Tàu / Số Chuyến:</span> {{ $this->selectedStuffing->vessel_voyage ?: 'N/A' }}</div>
                            <div><span class="font-bold">Số Master B/L:</span> {{ $this->selectedStuffing->master_bl_no ?: 'N/A' }}</div>
                        </div>
                    </div>

                    <!-- Stuffed Items Table -->
                    <table class="w-full border-collapse border border-gray-400 text-center text-[11px]">
                        <thead>
                            <tr class="bg-gray-100 font-bold">
                                <th class="border border-gray-400 p-2">STT</th>
                                <th class="border border-gray-400 p-2 text-start">Số Phiếu Tally</th>
                                <th class="border border-gray-400 p-2 text-start">Số House B/L (HBL)</th>
                                <th class="border border-gray-400 p-2 text-start">Chủ Hàng / Shipper</th>
                                <th class="border border-gray-400 p-2">Số Kiện</th>
                                <th class="border border-gray-400 p-2">Thể Tích (CBM)</th>
                                <th class="border border-gray-400 p-2">Trọng Lượng (kg)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($this->selectedStuffing->items as $idx => $it)
                                <tr>
                                    <td class="border border-gray-400 p-2">{{ $idx + 1 }}</td>
                                    <td class="border border-gray-400 p-2 text-start font-medium">{{ $it->inboundReceipt?->tally_number }}</td>
                                    <td class="border border-gray-400 p-2 text-start font-bold">{{ $it->hbl_number ?: 'N/A' }}</td>
                                    <td class="border border-gray-400 p-2 text-start">{{ $it->inboundReceipt?->shipper_name }}</td>
                                    <td class="border border-gray-400 p-2">{{ $it->packages_stuffed }}</td>
                                    <td class="border border-gray-400 p-2 font-bold text-purple-600">{{ number_format($it->stuffed_cbm, 3) }}</td>
                                    <td class="border border-gray-400 p-2">{{ number_format($it->stuffed_weight_kg, 1) }}</td>
                                </tr>
                            @endforeach
                            <tr class="bg-gray-50 font-bold">
                                <td colspan="4" class="border border-gray-400 p-2 text-end uppercase">TỔNG CỘNG HÀNG ĐÓNG TRONG CONTAINER:</td>
                                <td class="border border-gray-400 p-2">{{ $this->selectedStuffing->total_packages }}</td>
                                <td class="border border-gray-400 p-2 text-purple-600">{{ number_format($this->selectedStuffing->total_cbm, 3) }} CBM</td>
                                <td class="border border-gray-400 p-2">{{ number_format($this->selectedStuffing->total_gross_weight_kg, 1) }} kg</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="border border-gray-300 p-3 rounded-lg text-[11px]">
                        <span class="font-bold">Ghi Chú Đóng Hàng & Quy Cách Xếp Cont:</span> {{ $this->selectedStuffing->stuffing_notes }}
                    </div>

                    <!-- Signatures -->
                    <div class="grid grid-cols-3 gap-6 text-center pt-8">
                        <div>
                            <div class="font-bold uppercase">ĐỘI TRƯỞNG BỐC XẾP</div>
                            <div class="text-[10px] text-gray-500 italic">(Ký và ghi rõ họ tên)</div>
                            <div class="mt-16 font-semibold">NGUYỄN VĂN HÙNG</div>
                        </div>
                        <div>
                            <div class="font-bold uppercase">GIÁM SÁT ĐÓNG HÀNG</div>
                            <div class="text-[10px] text-gray-500 italic">(Ký và ghi rõ họ tên)</div>
                            <div class="mt-16 font-semibold">{{ $this->selectedStuffing->supervisor_name }}</div>
                        </div>
                        <div>
                            <div class="font-bold uppercase">HẢI QUAN GIÁM SÁT CFS</div>
                            <div class="text-[10px] text-gray-500 italic">(Ký, đóng dấu niêm phong)</div>
                            <div class="mt-16 font-semibold">................................</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
