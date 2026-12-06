<div class="space-y-6">
    <!-- Portal Header & Customer Profile Switcher -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-blue-700 via-brand-600 to-indigo-800 p-6 text-white shadow-xl dark:from-gray-900 dark:to-gray-800 border dark:border-gray-800">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="space-y-1">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/20 px-3 py-0.5 text-xs font-medium backdrop-blur-sm">
                    <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                    24/7 Shipper & Consignee Portal
                </span>
                <h2 class="text-2xl font-black tracking-tight">Cổng Dịch Vụ Khách Hàng (Customer Portal)</h2>
                <p class="text-xs text-white/80">
                    Tra cứu tiến độ lô hàng, kho chứng từ vận tải điện tử (B/L, D/O, A/N), hóa đơn và gửi yêu cầu đặt chỗ trực tuyến.
                </p>
            </div>

            <!-- Customer Switcher -->
            <div class="rounded-xl bg-white/10 p-3 backdrop-blur-md border border-white/10 text-xs">
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-white/70 mb-1">
                    Tài Khoản Doanh Nghiệp (Customer Account)
                </label>
                <select wire:model.live="selectedCustomerId"
                    class="rounded-lg border border-white/20 bg-white/20 px-3 py-1.5 text-xs font-semibold text-white focus:outline-hidden">
                    @foreach ($this->customers as $c)
                        <option value="{{ $c->id }}" class="text-gray-800">
                            {{ $c->display_name ?: $c->legal_name }}@if ($c->partner_code) ({{ $c->partner_code }})@endif
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Feedback Message -->
    @if ($portalSuccessMessage)
        <div class="flex items-center justify-between rounded-xl bg-emerald-50 p-4 text-emerald-800 dark:bg-emerald-500/10 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
            <div class="flex items-center gap-3">
                <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span class="text-xs font-semibold">{{ $portalSuccessMessage }}</span>
            </div>
            <button type="button" wire:click="$set('portalSuccessMessage', null)" class="text-emerald-600 hover:text-emerald-800">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
    @endif

    <!-- 4 Portal Metric Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        <!-- In-Transit Shipments -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                </div>
                <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">
                    In-Transit
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Đang Vận Chuyển</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                        {{ $this->portalKpis['active_shipments'] }} <span class="text-xs font-normal text-gray-400">lô hàng</span>
                    </h3>
                    <span class="text-xs text-gray-500">Đang hoạt động</span>
                </div>
            </div>
        </div>

        <!-- Completed Shipments -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                    Đã Giao
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Đã Hoàn Tất Giao Hàng</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                        {{ $this->portalKpis['completed_shipments'] }} <span class="text-xs font-normal text-gray-400">lô hàng</span>
                    </h3>
                    <span class="text-xs text-gray-500">Delivered</span>
                </div>
            </div>
        </div>

        <!-- Documents in Locker -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-purple-50 text-purple-600 dark:bg-purple-500/10 dark:text-purple-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                </div>
                <span class="rounded-full bg-purple-50 px-2.5 py-0.5 text-xs font-semibold text-purple-700 dark:bg-purple-500/10 dark:text-purple-400">
                    E-Locker
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Chứng Từ Sẵn Sàng Tải</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-purple-600 dark:text-purple-400">
                        {{ $this->portalKpis['documents_count'] }} <span class="text-xs font-normal text-gray-400">văn bản</span>
                    </h3>
                    <span class="text-xs text-gray-500">B/L, D/O, A/N</span>
                </div>
            </div>
        </div>

        <!-- Account Balance -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">
                    SOA Balance
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Công Nợ Hiện Tại</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-amber-600 dark:text-amber-400">
                        {{ number_format($this->portalKpis['open_balance'] / 1000000, 1) }} <span class="text-xs font-normal text-gray-400">Tr. VND</span>
                    </h3>
                    <span class="text-xs text-gray-500">Hóa đơn chưa thu</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Tab Bar -->
    <div class="flex border-b border-gray-200 dark:border-gray-800 overflow-x-auto">
        <button type="button" wire:click="setTab('SHIPMENTS')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'SHIPMENTS' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Danh Sách Lô Hàng & Lộ Trình (My Shipments)
        </button>
        <button type="button" wire:click="setTab('DOCUMENTS')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'DOCUMENTS' ? 'border-purple-600 text-purple-600 dark:text-purple-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Kho Chứng Từ Điện Tử (Digital Documents Locker)
        </button>
        <button type="button" wire:click="setTab('INQUIRY')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'INQUIRY' ? 'border-emerald-600 text-emerald-600 dark:text-emerald-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Gửi Yêu Cầu Đặt Chỗ / Báo Giá Mới (New Booking Request)
        </button>
    </div>

    <!-- TAB 1: MY SHIPMENTS -->
    @if ($activeTab === 'SHIPMENTS')
        <div class="space-y-4">
            <!-- Search Bar -->
            <div class="rounded-xl border border-gray-200 bg-white p-3 dark:border-gray-800 dark:bg-white/3">
                <div class="relative">
                    <span class="absolute inset-y-0 start-0 flex items-center ps-3 text-gray-400">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </span>
                    <input type="text" wire:model.live.debounce.300ms="searchShipment" wire:keydown.enter.prevent="$set('searchShipment', $event.target.value)"
                        placeholder="Tìm theo số vận đơn (B/L No), số Job hoặc tên tàu..."
                        class="w-full rounded-lg border border-gray-300 bg-white ps-9 pe-3 py-1.5 text-xs text-gray-700 placeholder-gray-400 shadow-xs focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200" />
                </div>
            </div>

            <!-- Shipments Cards / List -->
            <div class="space-y-3">
                @forelse ($this->shipments as $s)
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-xs hover:border-brand-300 dark:border-gray-800 dark:bg-white/3 transition">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                            <!-- Left: Basic Identifiers -->
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="rounded-sm bg-brand-50 px-2 py-0.5 text-[11px] font-bold text-brand-700 dark:bg-brand-500/10 dark:text-brand-400">
                                        {{ $s->shipment_number }}
                                    </span>
                                    <span class="rounded-sm bg-gray-100 px-2 py-0.5 text-[10px] font-semibold text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                                        {{ $s->transport_mode }} · {{ $s->direction }}
                                    </span>
                                    @if ($s->status === 'COMPLETED')
                                        <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                                            HOÀN TẤT
                                        </span>
                                    @else
                                        <span class="rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-bold text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">
                                            {{ $s->operational_status ?: 'IN_PROGRESS' }}
                                        </span>
                                    @endif
                                </div>

                                <div class="text-sm font-bold text-gray-800 dark:text-white/90">
                                    @php
                                        $origDisplay = $s->originLocation ? ($s->originLocation->code ?: $s->originLocation->name) : null;
                                        $destDisplay = $s->destinationLocation ? ($s->destinationLocation->code ?: $s->destinationLocation->name) : null;
                                    @endphp
                                    @if ($origDisplay || $destDisplay)
                                        {{ $origDisplay ?: 'TBA' }}
                                        <span class="text-brand-500">→</span>
                                        {{ $destDisplay ?: 'TBA' }}
                                    @else
                                        <span class="text-gray-400 font-medium text-xs">Chưa chỉ định tuyến cảng</span>
                                    @endif
                                </div>

                                <div class="text-xs text-gray-500">
                                    @if ($s->transport_mode === 'AIR')
                                        Chuyến bay: <span class="font-semibold text-gray-700 dark:text-gray-300">{{ $s->flight_no ?: 'Chưa có' }}</span> · MAWB: <span class="font-mono font-bold">{{ $s->master_bl_no ?: 'N/A' }}</span>
                                    @else
                                        Tàu: <span class="font-semibold text-gray-700 dark:text-gray-300">{{ $s->vessel_name ?: 'Chưa gán tàu' }}@if ($s->voyage_no) ({{ $s->voyage_no }})@endif</span> · MBL: <span class="font-mono font-bold">{{ $s->master_bl_no ?: 'N/A' }}</span>
                                    @endif
                                    · HBL: <span class="font-mono font-semibold">{{ $s->house_bl_no ?: 'Chưa phát hành' }}</span>
                                </div>
                            </div>

                            <!-- Center: Milestones / Dates -->
                            <div class="flex items-center gap-6 text-xs text-gray-600 dark:text-gray-400">
                                <div>
                                    <div class="text-[10px] text-gray-400 uppercase">Khởi Hành (ETD)</div>
                                    <div class="font-semibold">{{ $s->etd ? $s->etd->format('d/m/Y') : 'TBA' }}</div>
                                </div>
                                <div class="text-gray-300 dark:text-gray-600">→</div>
                                <div>
                                    <div class="text-[10px] text-gray-400 uppercase">Dự Kiến Đến (ETA)</div>
                                    <div class="font-semibold text-brand-600 dark:text-brand-400">{{ $s->eta ? $s->eta->format('d/m/Y') : 'TBA' }}</div>
                                </div>
                            </div>

                            <!-- Right: Action Button -->
                            <div class="flex items-center gap-2">
                                <button type="button" wire:click="openTracking({{ $s->id }})"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-brand-500 px-3 py-1.5 text-xs font-semibold text-white shadow-xs hover:bg-brand-600">
                                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                    <span>Xem Lộ Trình & Timeline</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-gray-200 bg-white p-8 text-center text-xs text-gray-400 dark:border-gray-800 dark:bg-white/3">
                        Không tìm thấy lô hàng nào cho tài khoản này.
                    </div>
                @endforelse
            </div>
        </div>
    @endif

    <!-- TAB 2: DIGITAL DOCUMENTS LOCKER -->
    @if ($activeTab === 'DOCUMENTS')
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3 overflow-hidden">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold text-gray-800 dark:text-white/90">
                        Kho Hồ Sơ & Chứng Từ Vận Tải Điện Tử
                    </h3>
                    <p class="text-xs text-gray-500">Tải về trực tiếp House B/L, Delivery Orders, Arrival Notices và Hóa đơn VAT</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead class="border-b border-gray-200 bg-gray-50 text-gray-600 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400">
                        <tr>
                            <th class="p-3 text-start">Số Chứng Từ</th>
                            <th class="p-3 text-start">Loại Chứng Từ</th>
                            <th class="p-3 text-start">Lô Hàng Liên Quan</th>
                            <th class="p-3 text-center">Ngày Phát Hành</th>
                            <th class="p-3 text-center">Trạng Thái</th>
                            <th class="p-3 text-end">Tải Về</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($this->documents as $doc)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/40">
                                <td class="p-3 font-mono font-bold text-brand-600 dark:text-brand-400">
                                    {{ $doc->document_number }}
                                </td>
                                <td class="p-3">
                                    <div class="font-semibold text-gray-800 dark:text-white/90">
                                        {{ $doc->documentType ? $doc->documentType->name : 'Transport Document' }}
                                    </div>
                                    <div class="text-[10px] text-gray-400">{{ $doc->documentType ? $doc->documentType->code : 'DOC' }}</div>
                                </td>
                                <td class="p-3 font-semibold text-gray-700 dark:text-gray-300">
                                    {{ $doc->shipment ? $doc->shipment->shipment_number : 'N/A' }}
                                </td>
                                <td class="p-3 text-center text-gray-600 dark:text-gray-400">
                                    {{ $doc->issue_date ? $doc->issue_date->format('d/m/Y') : 'N/A' }}
                                </td>
                                <td class="p-3 text-center">
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                                        ĐÃ PHÁT HÀNH
                                    </span>
                                </td>
                                <td class="p-3 text-end">
                                    @if ($doc->documentType && $doc->documentType->code === 'HBL')
                                        <a href="/docs/hbl" class="inline-flex items-center gap-1 rounded-md bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-700 hover:bg-brand-100 dark:bg-brand-500/10 dark:text-brand-400">
                                            Xem B/L
                                        </a>
                                    @elseif ($doc->documentType && $doc->documentType->code === 'DO')
                                        <a href="/docs/delivery-orders" class="inline-flex items-center gap-1 rounded-md bg-purple-50 px-2.5 py-1 text-xs font-semibold text-purple-700 hover:bg-purple-100 dark:bg-purple-500/10 dark:text-purple-400">
                                            Xem Lệnh D/O
                                        </a>
                                    @else
                                        <a href="/docs/arrival-notices" class="inline-flex items-center gap-1 rounded-md bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-700 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300">
                                            Xem Bản In
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-xs text-gray-400">
                                    Chưa có chứng từ vận tải nào được phát hành cho tài khoản này.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- TAB 3: NEW BOOKING / INQUIRY REQUEST -->
    @if ($activeTab === 'INQUIRY')
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/3 max-w-2xl">
            <h3 class="text-base font-bold text-gray-800 dark:text-white mb-1">
                Gửi Yêu Cầu Báo Giá & Đặt Chỗ (New Freight Booking Request)
            </h3>
            <p class="text-xs text-gray-500 mb-5">
                Vui lòng điền thông tin lô hàng cần xuất/nhập, bộ phận tư vấn & điều vận sẽ phản hồi xác nhận trong vòng 1 giờ làm việc.
            </p>

            <form wire:submit="submitInquiry" class="space-y-4 text-xs">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">
                            Cảng / Địa Điểm Xếp Hàng (Origin) <span class="text-red-500">*</span>
                        </label>
                        <input type="text" wire:model="inquiryOrigin" placeholder="e.g. Cảng Cát Lái (VNSGN) hoặc Thượng Hải"
                            class="w-full rounded-lg border border-gray-300 bg-white p-2.5 dark:border-gray-700 dark:bg-gray-800" />
                        @error('inquiryOrigin') <span class="text-red-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">
                            Cảng / Địa Điểm Giao Hàng (Destination) <span class="text-red-500">*</span>
                        </label>
                        <input type="text" wire:model="inquiryDestination" placeholder="e.g. Los Angeles (USLAX) hoặc Hamburg"
                            class="w-full rounded-lg border border-gray-300 bg-white p-2.5 dark:border-gray-700 dark:bg-gray-800" />
                        @error('inquiryDestination') <span class="text-red-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Phương Thức Vận Chuyển</label>
                        <select wire:model="inquiryMode"
                            class="w-full rounded-lg border border-gray-300 bg-white p-2.5 dark:border-gray-700 dark:bg-gray-800">
                            <option value="OCEAN">Vận Tải Đường Biển (Ocean Freight - FCL/LCL)</option>
                            <option value="AIR">Vận Tải Hàng Không (Air Freight Express)</option>
                            <option value="LAND">Vận Tải Nội Địa & Xe Tải (Trucking Drayage)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">
                            Ngày Hàng Sẵn Sàng (Cargo Ready Date) <span class="text-red-500">*</span>
                        </label>
                        <input type="date" wire:model="inquiryReadyDate"
                            class="w-full rounded-lg border border-gray-300 bg-white p-2.5 dark:border-gray-700 dark:bg-gray-800" />
                        @error('inquiryReadyDate') <span class="text-red-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">
                        Mô Tả Loại Hàng Hóa <span class="text-red-500">*</span>
                    </label>
                    <input type="text" wire:model="inquiryCargoDesc" placeholder="e.g. Hàng Dệt May, Giày Da, Hàng Điện Tử..."
                        class="w-full rounded-lg border border-gray-300 bg-white p-2.5 dark:border-gray-700 dark:bg-gray-800" />
                    @error('inquiryCargoDesc') <span class="text-red-500 text-[11px]">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Tổng Trọng Lượng Ước Tính (KG)</label>
                        <input type="text" wire:model="inquiryWeight" placeholder="e.g. 15000"
                            class="w-full rounded-lg border border-gray-300 bg-white p-2.5 dark:border-gray-700 dark:bg-gray-800" />
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Tổng Thể Tích Ước Tính (CBM)</label>
                        <input type="text" wire:model="inquiryVolume" placeholder="e.g. 45"
                            class="w-full rounded-lg border border-gray-300 bg-white p-2.5 dark:border-gray-700 dark:bg-gray-800" />
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Ghi Chú & Yêu Cầu Đặc Biệt</label>
                    <textarea wire:model="inquiryNotes" rows="3" placeholder="Yêu cầu hun trùng, chứng nhận CO, nhiệt độ container lạnh..."
                        class="w-full rounded-lg border border-gray-300 bg-white p-2.5 dark:border-gray-700 dark:bg-gray-800"></textarea>
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full rounded-lg bg-emerald-600 px-4 py-3 text-xs font-bold text-white shadow-xs hover:bg-emerald-700 transition">
                        Gửi Yêu Cầu Đặt Chỗ Ngay
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- TIMELINE TRACKING DRAWER -->
    @if ($showTrackingDrawer && $this->selectedShipmentTrace)
        @php $trace = $this->selectedShipmentTrace; @endphp
        <div class="fixed inset-0 z-999 flex justify-end bg-black/50 backdrop-blur-xs">
            <div class="w-full max-w-xl bg-white p-6 shadow-2xl dark:bg-gray-900 border-s dark:border-gray-800 overflow-y-auto space-y-5">
                <div class="flex items-center justify-between border-b pb-3 dark:border-gray-800">
                    <div>
                        <h3 class="text-base font-bold text-gray-800 dark:text-white">
                            Tiến Độ Lô Hàng: {{ $trace['shipment_number'] }}
                        </h3>
                        <p class="text-xs text-gray-500">Phương tiện: {{ $trace['vessel_voyage'] }} | Tuyến: {{ $trace['routing']['origin'] }} → {{ $trace['routing']['destination'] }}</p>
                    </div>
                    <button type="button" wire:click="closeTracking" class="rounded-lg p-1 text-gray-400 hover:bg-gray-100">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <!-- Milestone Timeline -->
                <div class="space-y-4">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300">
                        Nhật Ký Mốc Vận Hành (Milestone Trace)
                    </h4>
                    <div class="relative border-s-2 border-brand-200 ps-4 space-y-6 dark:border-brand-900">
                        @forelse ($trace['timeline'] as $evt)
                            <div class="relative">
                                <span class="absolute -start-6.5 top-0.5 flex size-5 items-center justify-center rounded-full bg-brand-500 text-white ring-4 ring-white dark:ring-gray-900">
                                    <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                </span>
                                <div class="font-bold text-xs text-gray-800 dark:text-white">
                                    {{ $evt['event_code'] }}
                                </div>
                                <div class="text-[11px] text-gray-500">{{ $evt['notes'] }}</div>
                                <div class="text-[10px] text-gray-400 mt-0.5">
                                    {{ $evt['occurred_at'] }} · Nguồn: {{ $evt['source'] }}
                                </div>
                            </div>
                        @empty
                            <div class="text-xs text-gray-400">Chưa ghi nhận mốc sự kiện nào.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
