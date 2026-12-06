<div class="space-y-6">
    <!-- Navigation Tab Bar -->
    <div class="flex border-b border-gray-200 dark:border-gray-800 overflow-x-auto">
        <button type="button" wire:click="setTab('TRACKING')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'TRACKING' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Tra Cứu Lộ Trình & Vận Đơn (Global Cargo Trace & Tracking)
        </button>
        <button type="button" wire:click="setTab('SOA')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'SOA' ? 'border-purple-600 text-purple-600 dark:text-purple-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Bảng Kê Công Nợ Khách Hàng (Statement of Account - SOA)
        </button>
    </div>

    @if ($activeTab === 'TRACKING')
        <!-- Search Banner with Hero Box -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-brand-600 to-blue-700 p-8 text-white shadow-xl dark:from-gray-900 dark:to-gray-800 border dark:border-gray-800">
            <div class="max-w-2xl space-y-3">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/20 px-3 py-1 text-xs font-medium backdrop-blur-sm">
                    <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                    Real-time Multi-modal Tracking Engine
                </span>
                <h2 class="text-2xl font-black tracking-tight">Tra Cứu Vận Đơn & Container Toàn Cầu</h2>
                <p class="text-xs text-white/80">
                    Nhập số Container, Master B/L, House B/L, Booking No hoặc Job No để kiểm tra vị trí container, hạn miễn phí DEM/DET và toàn bộ lịch sử mốc sự kiện.
                </p>

                <!-- Search Input Bar -->
                <div class="pt-2">
                    <div class="relative flex items-center">
                        <input type="text" wire:model.live.debounce.300ms="keyword" wire:keydown.enter.prevent="$set('keyword', $event.target.value)"
                            placeholder="Nhập số Container (VD: TGHU1234567), B/L No (VD: HBL26-000001), hoặc Job No..."
                            class="w-full rounded-2xl border-2 border-white/30 bg-white/10 py-3.5 ps-12 pe-28 text-sm text-white placeholder-white/60 backdrop-blur-md outline-none transition focus:border-white focus:bg-white focus:text-gray-900 focus:placeholder-gray-400" />
                        <svg class="absolute start-4 size-5 text-white/70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        @if ($keyword)
                            <button type="button" wire:click="$set('keyword', '')"
                                class="absolute end-4 rounded-lg bg-black/20 px-2 py-1 text-xs font-semibold text-white/90 hover:bg-black/40">
                                Xóa
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Results List -->
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">
                    Kết Quả Tra Cứu ({{ count($this->searchResults) }} lô hàng phù hợp)
                </span>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                @forelse ($this->searchResults as $item)
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs transition hover:shadow-theme-md dark:border-gray-800 dark:bg-white/3 space-y-4">
                        <div class="flex items-start justify-between">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h4 class="font-bold text-gray-800 dark:text-white text-base">{{ $item->shipment_number }}</h4>
                                    <span class="rounded bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-blue-700 dark:bg-blue-950/40 dark:text-blue-300">
                                        {{ $item->transport_mode }} - {{ $item->direction }}
                                    </span>
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                    {{ $item->customer?->display_name ?? $item->customer?->legal_name ?? 'Khách Hàng' }}
                                </div>
                            </div>

                            <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $item->status === 'COMPLETED' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-950/50 dark:text-amber-300' }}">
                                {{ $item->operational_status ?: $item->status }}
                            </span>
                        </div>

                        <!-- Routing details -->
                        <div class="grid grid-cols-2 gap-2 rounded-xl bg-gray-50 p-3 text-xs dark:bg-white/2">
                            <div>
                                <span class="text-[10px] uppercase font-semibold text-gray-400 block">Tuyến Vận Chuyển</span>
                                <span class="font-bold text-gray-800 dark:text-white">{{ $item->origin_code ?: 'N/A' }} &rarr; {{ $item->destination_code ?: 'N/A' }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] uppercase font-semibold text-gray-400 block">Tàu / Chuyến / Flight</span>
                                <span class="font-bold text-gray-800 dark:text-white">{{ $item->vessel_name ? $item->vessel_name . ' / ' . $item->voyage_no : ($item->flight_no ?: '---') }}</span>
                            </div>
                        </div>

                        <!-- Latest Milestone Event -->
                        @php
                            $latestEvent = $item->events->sortByDesc('actual_at')->first();
                        @endphp
                        <div class="border-t border-gray-100 pt-3 dark:border-gray-800 flex items-center justify-between text-xs">
                            <div>
                                <span class="text-[10px] text-gray-400 block">Mốc Sự Kiện Mới Nhất:</span>
                                <span class="font-semibold text-brand-600 dark:text-brand-400">{{ $latestEvent?->event_code ?: 'JOB_OPENED' }}</span>
                                <span class="text-[10px] text-gray-400">({{ $latestEvent?->actual_at ? \Carbon\Carbon::parse($latestEvent->actual_at)->format('d/m/Y H:i') : 'Mới tạo' }})</span>
                            </div>

                            <div class="flex items-center gap-2">
                                <button type="button" wire:click="openTimeline({{ $item->id }})"
                                    class="rounded-xl border border-gray-200 bg-gray-50 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-100 dark:border-gray-800 dark:bg-white/5 dark:text-gray-300">
                                    Chi Tiết Timeline
                                </button>
                                <button type="button" wire:click="openPrintTrace({{ $item->id }})"
                                    class="rounded-xl bg-brand-500 px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-600">
                                    In Phiếu Trace
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 rounded-2xl border border-dashed border-gray-200 p-12 text-center text-xs text-gray-400 dark:border-gray-800">
                        Không tìm thấy lô hàng nào khớp với từ khóa "{{ $keyword }}". Vui lòng kiểm tra lại số Container hoặc số B/L.
                    </div>
                @endforelse
            </div>
        </div>
    @else
        <!-- STATEMENT OF ACCOUNT (SOA) TAB -->
        <div class="space-y-4">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-gray-800 dark:text-white">Bảng Kê Đối Soát Công Nợ Khách Hàng (Customer Statement of Account)</h3>
                    <p class="text-xs text-gray-500">Xem và trích xuất bảng kê công nợ tổng hợp tất cả hóa đơn và số dư chưa thanh toán theo khách hàng.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach ($this->customers as $cust)
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3 space-y-3">
                        <div class="flex items-start justify-between">
                            <div>
                                <span class="text-[10px] font-mono text-gray-400">{{ $cust->partner_code }}</span>
                                <h4 class="font-bold text-sm text-gray-800 dark:text-white">{{ $cust->display_name ?? $cust->legal_name }}</h4>
                                <div class="text-[11px] text-gray-500">MST: {{ $cust->tax_code ?? 'N/A' }}</div>
                            </div>
                        </div>

                        <div class="border-t border-gray-100 pt-3 dark:border-gray-800 flex items-center justify-between">
                            <span class="text-xs text-gray-500">Bảng kê SOA chi tiết</span>
                            <button type="button" wire:click="openSoa({{ $cust->id }})"
                                class="rounded-xl bg-purple-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-purple-700">
                                Trích Xuất SOA
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- DRAWER: Shipment Timeline & Container Live Status -->
    @if ($showTimelineDrawer && $this->selectedShipmentTrace)
        @php
            $trace = $this->selectedShipmentTrace;
        @endphp
        <div class="fixed inset-0 z-999 flex justify-end bg-gray-900/50 backdrop-blur-xs">
            <div class="w-full max-w-xl h-full bg-white dark:bg-gray-900 shadow-2xl p-6 overflow-y-auto space-y-5">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4 dark:border-gray-800">
                    <div>
                        <span class="text-xs font-semibold uppercase text-brand-600">Shipment Live Status & Timeline</span>
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">{{ $trace['shipment_number'] }}</h3>
                    </div>
                    <button type="button" wire:click="closeTimeline" class="text-gray-400 hover:text-gray-600 text-xl">&times;</button>
                </div>

                <!-- Info Grid -->
                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/2">
                        <span class="text-gray-400 block text-[10px] uppercase font-semibold">Khách Hàng / Carrier</span>
                        <span class="font-bold text-gray-800 dark:text-white">{{ $trace['customer'] }}</span>
                        <span class="text-gray-500 block text-[11px]">{{ $trace['carrier'] }}</span>
                    </div>

                    <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/2">
                        <span class="text-gray-400 block text-[10px] uppercase font-semibold">Tuyến & Tàu/Chuyến</span>
                        <span class="font-bold text-blue-600">{{ $trace['routing']['origin'] }} &rarr; {{ $trace['routing']['destination'] }}</span>
                        <span class="text-gray-500 block text-[11px]">{{ $trace['vessel_voyage'] }}</span>
                    </div>
                </div>

                <!-- Container list -->
                @if (!empty($trace['containers']))
                    <div class="space-y-2">
                        <span class="text-xs font-semibold text-gray-700 dark:text-gray-300">Containers & Hạn DEM/DET:</span>
                        <div class="rounded-xl border border-gray-100 dark:border-gray-800 divide-y divide-gray-100 dark:divide-gray-800 text-xs">
                            @foreach ($trace['containers'] as $c)
                                <div class="p-3 space-y-1">
                                    <div class="flex items-center justify-between">
                                        <span class="font-mono font-bold text-gray-800 dark:text-white">{{ $c['container_number'] }}</span>
                                        <span class="rounded bg-emerald-100 text-emerald-800 px-2 py-0.5 text-[10px] font-semibold">
                                            {{ $c['status'] }}
                                        </span>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2 text-[11px] text-gray-500 pt-1">
                                        <div>Free DEM: <b>{{ $c['demurrage_free_days'] }} ngày</b> (Hạn: {{ $c['dem_last_free_day'] ?: 'N/A' }})</div>
                                        <div>Free DET: <b>{{ $c['detention_free_days'] }} ngày</b> (Hạn: {{ $c['det_last_free_day'] ?: 'N/A' }})</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Timeline Stream -->
                <div class="space-y-3">
                    <span class="text-xs font-semibold text-gray-700 dark:text-gray-300">Lịch Trình Mốc Sự Kiện (Milestone Events):</span>
                    <div class="relative ps-6 space-y-4 border-s-2 border-gray-200 dark:border-gray-800 ms-2">
                        @foreach ($trace['timeline'] as $ev)
                            <div class="relative">
                                <div class="absolute -start-[31px] top-1 size-3 rounded-full border-2 border-white bg-brand-500"></div>
                                <div class="text-xs font-bold text-gray-800 dark:text-white">{{ $ev['event_code'] }}</div>
                                <div class="text-[10px] text-gray-400">{{ \Carbon\Carbon::parse($ev['occurred_at'])->format('d/m/Y H:i') }}</div>
                                <div class="text-[11px] text-gray-600 dark:text-gray-300 mt-0.5">{{ $ev['notes'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center justify-between gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <button type="button" wire:click="openPrintTrace({{ $this->selectedShipmentId }})"
                        class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-600">
                        In Phiếu Tra Cứu
                    </button>
                    <button type="button" wire:click="closeTimeline"
                        class="rounded-xl bg-gray-100 px-4 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-200 dark:bg-white/10 dark:text-white">
                        Đóng
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 1: Printable Tracking Certificate / Slip -->
    @if ($showPrintTraceModal && $this->selectedShipmentTrace)
        @php
            $trace = $this->selectedShipmentTrace;
        @endphp
        <div class="fixed inset-0 z-999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-4xl rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 dark:border dark:border-gray-800 space-y-4 max-h-[95vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3 dark:border-gray-800">
                    <span class="text-xs font-semibold uppercase text-brand-600">Print Preview</span>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="window.print()"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-brand-500 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-brand-600">
                            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                            Print Trace Slip
                        </button>
                        <button type="button" wire:click="closePrintTrace" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                    </div>
                </div>

                <div class="rounded-xl border border-gray-300 bg-white p-8 text-black shadow-inner print:border-none print:p-0 print:shadow-none space-y-6 text-xs">
                    <div class="flex items-start justify-between border-b border-gray-800 pb-4">
                        <div>
                            <h2 class="text-xl font-bold tracking-tight uppercase">CÔNG TY CỔ PHẦN TIẾP VẬN QUỐC TẾ CARGO FMS</h2>
                            <p class="text-xs text-gray-600">HỆ THỐNG TRUY XUẤT LỘ TRÌNH VẬN TẢI QUỐC TẾ (GLOBAL CARGO TRACE & TRACKING)</p>
                        </div>
                        <div class="text-end">
                            <div class="font-mono font-bold text-sm bg-gray-100 px-3 py-1 border border-gray-800 inline-block rounded">
                                {{ $trace['shipment_number'] }}
                            </div>
                            <div class="text-[11px] text-gray-600 mt-1">Tra cứu lúc: {{ now()->format('d/m/Y H:i:s') }}</div>
                        </div>
                    </div>

                    <div class="text-center space-y-1">
                        <h1 class="text-lg font-black uppercase">PHIẾU THEO DÕI HÀNH TRÌNH VẬN ĐƠN & VỊ TRÍ CONTAINER</h1>
                        <p class="text-[11px] uppercase text-gray-600 font-semibold">SHIPMENT EVENT MILESTONES & CONTAINER STATUS REPORT</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4 rounded-lg border border-gray-300 p-3">
                        <div><span class="font-bold">Khách Hàng / Shipper:</span> {{ $trace['customer'] }}</div>
                        <div><span class="font-bold">Hãng Vận Tải:</span> {{ $trace['carrier'] }}</div>
                        <div><span class="font-bold">Tuyến Vận Tải:</span> {{ $trace['routing']['origin'] }} &rarr; {{ $trace['routing']['destination'] }}</div>
                        <div><span class="font-bold">Tàu / Chuyến:</span> {{ $trace['vessel_voyage'] }}</div>
                    </div>

                    <!-- Milestones list -->
                    <table class="w-full border border-gray-300 text-start">
                        <thead class="bg-gray-100 border-b border-gray-300 font-bold">
                            <tr>
                                <th class="p-2 border-e border-gray-300 w-36">Thời Gian Ghi Nhận</th>
                                <th class="p-2 border-e border-gray-300 w-44">Mốc Sự Kiện</th>
                                <th class="p-2">Diễn Giải Chi Tiết</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($trace['timeline'] as $ev)
                                <tr>
                                    <td class="p-2 border-e border-gray-300 font-mono">{{ \Carbon\Carbon::parse($ev['occurred_at'])->format('d/m/Y H:i') }}</td>
                                    <td class="p-2 border-e border-gray-300 font-bold">{{ $ev['event_code'] }}</td>
                                    <td class="p-2">{{ $ev['notes'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 2: Printable Statement of Account (SOA) -->
    @if ($showSoaModal && $this->customerStatement)
        @php
            $soa = $this->customerStatement;
        @endphp
        <div class="fixed inset-0 z-999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-4xl rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 dark:border dark:border-gray-800 space-y-4 max-h-[95vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3 dark:border-gray-800">
                    <span class="text-xs font-semibold uppercase text-purple-600">Statement Preview</span>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="window.print()"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-purple-600 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-purple-700">
                            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                            Print Customer SOA
                        </button>
                        <button type="button" wire:click="closeSoa" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                    </div>
                </div>

                <div class="rounded-xl border border-gray-300 bg-white p-8 text-black shadow-inner print:border-none print:p-0 print:shadow-none space-y-6 text-xs">
                    <div class="flex items-start justify-between border-b border-gray-800 pb-4">
                        <div>
                            <h2 class="text-xl font-bold tracking-tight uppercase">CÔNG TY CỔ PHẦN TIẾP VẬN QUỐC TẾ CARGO FMS</h2>
                            <p class="text-xs text-gray-600">PHÒNG KẾ TOÁN CÔNG NỢ & TÀI CHÍNH (ACCOUNT RECEIVABLES & CREDIT CONTROL)</p>
                            <p class="text-xs text-gray-600">Tầng 8, Pearl Plaza, 561A Điện Biên Phủ, P. 25, Q. Bình Thạnh, TP. Hồ Chí Minh</p>
                        </div>
                        <div class="text-end">
                            <div class="font-bold text-sm">BẢNG KÊ CÔNG NỢ KHÁCH HÀNG</div>
                            <div class="font-mono text-xs text-gray-600">Ngày lập: {{ $soa['summary']['generated_at'] }}</div>
                        </div>
                    </div>

                    <!-- Customer Info Box -->
                    <div class="grid grid-cols-2 gap-4 rounded-lg border border-gray-300 p-3">
                        <div>
                            <div><span class="font-bold">Khách Hàng / Customer:</span> {{ $soa['customer']['legal_name'] }}</div>
                            <div><span class="font-bold">Mã Khách Hàng:</span> {{ $soa['customer']['partner_code'] }}</div>
                            <div><span class="font-bold">Mã Số Thuế:</span> {{ $soa['customer']['tax_code'] ?? 'N/A' }}</div>
                        </div>
                        <div class="text-end space-y-1">
                            <div><span class="font-bold">Tổng Tiền Đã Xuất Hóa Đơn:</span> <span class="font-mono font-bold">${{ number_format($soa['summary']['total_billed_usd'], 2) }}</span></div>
                            <div><span class="font-bold">Số Tiền Đã Thanh Toán:</span> <span class="font-mono text-emerald-700">${{ number_format($soa['summary']['total_paid_usd'], 2) }}</span></div>
                            <div><span class="font-bold text-rose-700">DƯ NỢ CÒN PHẢI THU (BALANCE DUE):</span> <span class="font-mono font-bold text-rose-700 text-sm">${{ number_format($soa['summary']['total_outstanding_usd'], 2) }}</span></div>
                        </div>
                    </div>

                    <!-- Invoices Table -->
                    <table class="w-full border border-gray-300">
                        <thead class="bg-gray-100 border-b border-gray-300 font-bold">
                            <tr>
                                <th class="p-2 border-e border-gray-300 text-start">Số Hóa Đơn</th>
                                <th class="p-2 border-e border-gray-300 text-start">Lô Hàng</th>
                                <th class="p-2 border-e border-gray-300 text-center">Ngày Lập &rarr; Hạn TT</th>
                                <th class="p-2 border-e border-gray-300 text-end">Tổng Tiền ($)</th>
                                <th class="p-2 border-e border-gray-300 text-end">Đã Thu ($)</th>
                                <th class="p-2 border-e border-gray-300 text-end">Còn Phải Thu ($)</th>
                                <th class="p-2 text-center">Trạng Thái</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($soa['invoices'] as $inv)
                                <tr>
                                    <td class="p-2 border-e border-gray-300 font-bold font-mono">{{ $inv['invoice_number'] }}</td>
                                    <td class="p-2 border-e border-gray-300 text-blue-600 font-medium">{{ $inv['shipment_number'] }}</td>
                                    <td class="p-2 border-e border-gray-300 text-center font-mono text-[11px]">{{ $inv['issue_date'] }} &rarr; {{ $inv['due_date'] }}</td>
                                    <td class="p-2 border-e border-gray-300 text-end font-mono">{{ number_format($inv['total_amount'], 2) }}</td>
                                    <td class="p-2 border-e border-gray-300 text-end font-mono text-emerald-700">{{ number_format($inv['paid_amount'], 2) }}</td>
                                    <td class="p-2 border-e border-gray-300 text-end font-mono font-bold {{ $inv['balance_due'] > 0 ? 'text-rose-700' : 'text-gray-400' }}">{{ number_format($inv['balance_due'], 2) }}</td>
                                    <td class="p-2 text-center font-semibold text-[10px]">{{ $inv['payment_status'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="border-t-2 border-gray-400 bg-gray-50 font-bold">
                            <tr>
                                <td colspan="5" class="p-2 border-e border-gray-300 text-end uppercase">Tổng Dư Nợ Khách Hàng (Total Outstanding Balance):</td>
                                <td class="p-2 border-e border-gray-300 text-end font-mono text-sm text-rose-700">${{ number_format($soa['summary']['total_outstanding_usd'], 2) }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>

                    <div class="grid grid-cols-2 gap-6 pt-10 text-center text-xs">
                        <div class="space-y-12">
                            <span class="font-bold block">KẾ TOÁN CÔNG NỢ (AR ACCOUNTANT)<br><span class="font-normal text-[11px] text-gray-600">(Prepared By)</span></span>
                            <span class="block text-gray-400">....................................</span>
                        </div>
                        <div class="space-y-12">
                            <span class="font-bold block">ĐẠI DIỆN KHÁCH HÀNG ĐỐI SOÁT<br><span class="font-normal text-[11px] text-gray-600">(Customer Confirmation)</span></span>
                            <span class="block text-gray-400">....................................</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
