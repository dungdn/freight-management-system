<div class="space-y-6">
    <!-- Feedback Alerts -->
    @if ($feedbackMessage)
        <div class="flex items-center justify-between rounded-xl p-4 border {{ $feedbackType === 'success' ? 'bg-emerald-50 text-emerald-800 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-800' : 'bg-rose-50 text-rose-800 border-rose-200 dark:bg-rose-500/10 dark:text-rose-400 dark:border-rose-800' }}">
            <div class="flex items-center gap-3">
                <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span class="text-xs font-semibold">{{ $feedbackMessage }}</span>
            </div>
            <button type="button" wire:click="$set('feedbackMessage', null)" class="text-gray-400 hover:text-gray-600">&times;</button>
        </div>
    @endif

    <!-- 4 Commercial & Billing KPI Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" /></svg>
                </div>
                <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">CRM Pipeline</span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Yêu Cầu Báo Giá Đang Mở</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white/90">{{ $this->kpis['open_inquiries'] }} <span class="text-sm font-medium text-gray-500">/ {{ $this->kpis['total_inquiries'] }}</span></h3>
                    <span class="text-xs text-gray-500">Inquiries</span>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">Confirmed</span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Đơn Hàng Xác Nhận (Sales Orders)</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $this->kpis['sales_orders_count'] }} <span class="text-sm font-medium text-gray-500">đơn</span></h3>
                    <span class="text-xs text-gray-500">OPS Turnover</span>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
                </div>
                <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">Credit Control</span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Tổng Hạn Mức Tín Dụng Cấp</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-xl font-bold text-amber-600 dark:text-amber-400">{{ number_format($this->kpis['total_credit_limit'], 0, ',', '.') }}</h3>
                    <span class="text-xs text-gray-500">VND</span>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-purple-50 text-purple-600 dark:bg-purple-500/10 dark:text-purple-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                </div>
                <span class="rounded-full bg-purple-50 px-2.5 py-0.5 text-xs font-semibold text-purple-700 dark:bg-purple-500/10 dark:text-purple-400">AR - AP</span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Biên Lợi Nhuận Cước (Charges Margin)</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-xl font-bold text-purple-600 dark:text-purple-400">{{ number_format($this->kpis['net_margin_local'], 0, ',', '.') }}</h3>
                    <span class="text-xs text-gray-500">VND</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Tab Bar -->
    <div class="flex border-b border-gray-200 dark:border-gray-800 overflow-x-auto">
        <button type="button" wire:click="setTab('INQUIRIES')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'INQUIRIES' ? 'border-blue-600 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Yêu Cầu Báo Giá (Customer Inquiries)
        </button>
        <button type="button" wire:click="setTab('SALES_ORDERS')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'SALES_ORDERS' ? 'border-emerald-600 text-emerald-600 dark:text-emerald-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Đơn Hàng Xác Nhận (Sales Orders)
        </button>
        <button type="button" wire:click="setTab('CREDIT_PROFILES')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'CREDIT_PROFILES' ? 'border-amber-600 text-amber-600 dark:text-amber-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Hạn Mức Tín Dụng (Credit Profiles)
        </button>
        <button type="button" wire:click="setTab('SALES_ASSIGNMENTS')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'SALES_ASSIGNMENTS' ? 'border-purple-600 text-purple-600 dark:text-purple-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Phân Công Sales (Sales Assignments)
        </button>
        <button type="button" wire:click="setTab('CHARGES')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'CHARGES' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Bảng Cước &amp; Chi Phí Lô Hàng (Shipment Charges &amp; Costing)
        </button>
    </div>

    <!-- TAB 1: CUSTOMER INQUIRIES -->
    @if ($activeTab === 'INQUIRIES')
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
            <div class="p-4 border-b border-gray-100 dark:border-gray-800 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <input type="text" wire:model.live.debounce.300ms="searchKeyword" wire:keydown.enter.prevent="$set('searchKeyword', $event.target.value)" placeholder="Tìm mã Inquiry hoặc mô tả hàng hóa..."
                    class="w-full max-w-sm rounded-xl border border-gray-200 bg-white py-2 px-3 text-xs dark:border-gray-800 dark:bg-gray-900 dark:text-white" />
                <button type="button" wire:click="$set('showInquiryModal', true)" class="rounded-xl bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-blue-700">+ Tạo Inquiry Mới</button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead class="bg-gray-50/50 dark:bg-white/2 border-b border-gray-100 dark:border-gray-800">
                        <tr>
                            <th class="px-4 py-3 text-start">Mã Inquiry</th>
                            <th class="px-4 py-3 text-start">Khách Hàng</th>
                            <th class="px-4 py-3 text-start">Phương Thức &amp; Mô Tả Hàng</th>
                            <th class="px-4 py-3 text-start">Ngày Dự Kiến / Sản Lượng</th>
                            <th class="px-4 py-3 text-start">Trạng Thái</th>
                            <th class="px-4 py-3 text-end">Chuyển Đổi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($this->inquiriesList as $inq)
                            <tr>
                                <td class="px-4 py-3 font-bold text-blue-600 dark:text-blue-400">{{ $inq->inquiry_number }}</td>
                                <td class="px-4 py-3 font-medium text-gray-800 dark:text-white">{{ $inq->customer?->legal_name ?? 'N/A' }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="rounded bg-gray-100 dark:bg-gray-800 px-1.5 py-0.5 text-[10px] font-bold">{{ $inq->transport_mode }} / {{ $inq->direction }}</span>
                                        @if ($inq->originLocation || $inq->destinationLocation)
                                            <span class="rounded bg-blue-50 dark:bg-blue-500/10 px-1.5 py-0.5 text-[10px] font-semibold text-blue-700 dark:text-blue-300">
                                                {{ $inq->originLocation?->code ?: $inq->originLocation?->name ?: 'TBA' }} &rarr; {{ $inq->destinationLocation?->code ?: $inq->destinationLocation?->name ?: 'TBA' }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="mt-0.5 text-gray-700 dark:text-gray-300">{{ $inq->cargo_summary }}</div>
                                </td>
                                <td class="px-4 py-3 text-gray-500">
                                    <div>ETD: {{ $inq->requested_ship_date?->format('d/m/Y') ?? 'N/A' }}</div>
                                    <div class="text-[10px]">{{ number_format((float) $inq->est_gross_weight_kg, 0) }} kg / {{ number_format((float) $inq->est_volume_cbm, 1) }} CBM</div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $inq->status === 'QUOTED' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400' : 'bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400' }}">
                                        {{ $inq->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    @if ($inq->status !== 'QUOTED' && $inq->status !== 'WON')
                                        <button type="button" wire:click="convertInquiry({{ $inq->id }})" class="rounded-lg bg-emerald-600 px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-emerald-700">
                                            Lập Báo Giá (Quote)
                                        </button>
                                    @else
                                        <a href="{{ route('sales.quotations') }}" class="text-brand-600 font-semibold hover:underline">Xem Báo Giá &rarr;</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Chưa có yêu cầu báo giá nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- TAB 2: SALES ORDERS -->
    @if ($activeTab === 'SALES_ORDERS')
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
            <div class="p-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                <div class="text-sm font-bold text-gray-800 dark:text-white">Danh Sách Đơn Hàng Xác Nhận (Sales Orders Turnover)</div>
                <a href="{{ route('sales.quotations') }}" class="rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-semibold text-white hover:bg-brand-600">Quản Lý Báo Giá &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead class="bg-gray-50/50 dark:bg-white/2 border-b border-gray-100 dark:border-gray-800">
                        <tr>
                            <th class="px-4 py-3 text-start">Số Sales Order</th>
                            <th class="px-4 py-3 text-start">Khách Hàng / Báo Giá Nguồn</th>
                            <th class="px-4 py-3 text-end">Giá Trị Đơn Hàng</th>
                            <th class="px-4 py-3 text-start">Trạng Thái</th>
                            <th class="px-4 py-3 text-end">Bàn Giao Operations</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($this->salesOrdersList as $so)
                            <tr>
                                <td class="px-4 py-3 font-bold text-emerald-700 dark:text-emerald-400">{{ $so->sales_order_number }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-800 dark:text-white">{{ $so->customer?->legal_name ?? 'N/A' }}</div>
                                    <div class="text-[10px] text-gray-500">Quote: {{ $so->quotation?->quotation_number ?? 'Direct' }}</div>
                                </td>
                                <td class="px-4 py-3 text-end font-bold text-gray-800 dark:text-white">
                                    {{ number_format((float) $so->total_amount, 2, ',', '.') }} {{ $so->currency?->code ?? 'USD' }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $so->shipment ? 'bg-blue-50 text-blue-700 dark:bg-blue-500/10 dark:text-blue-400' : 'bg-amber-50 text-amber-700' }}">
                                        {{ $so->shipment ? 'Đã Chuyển Job' : $so->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    @if ($so->shipment)
                                        <span class="font-mono font-bold text-brand-600 dark:text-brand-400">{{ $so->shipment->shipment_number }}</span>
                                    @else
                                        <button type="button" wire:click="convertOrderToShipment({{ $so->id }})" class="rounded-lg bg-brand-500 px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-brand-600">
                                            Tạo Lô Hàng (Convert)
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">Chưa có Sales Order nào. Chấp thuận báo giá tại mục Quotations để tạo Sales Order.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- TAB 3: PARTNER CREDIT PROFILES -->
    @if ($activeTab === 'CREDIT_PROFILES')
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
            <div class="p-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                <div class="text-sm font-bold text-gray-800 dark:text-white">Hồ Sơ Hạn Mức Tín Dụng Khách Hàng (Partner Credit Profiles)</div>
                <button type="button" wire:click="$set('showCreditModal', true)" class="rounded-xl bg-amber-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-amber-700">+ Cấp / Điều Chỉnh Hạn Mức</button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead class="bg-gray-50/50 dark:bg-white/2 border-b border-gray-100 dark:border-gray-800">
                        <tr>
                            <th class="px-4 py-3 text-start">Đối Tác / Khách Hàng</th>
                            <th class="px-4 py-3 text-end">Hạn Mức Tín Dụng</th>
                            <th class="px-4 py-3 text-center">Số Ngày Nợ (Credit Days)</th>
                            <th class="px-4 py-3 text-start">Hiệu Lực</th>
                            <th class="px-4 py-3 text-end">Trạng Thái</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($this->creditProfilesList as $cp)
                            <tr>
                                <td class="px-4 py-3 font-bold text-gray-800 dark:text-white">{{ $cp->partner?->legal_name ?? 'N/A' }}</td>
                                <td class="px-4 py-3 text-end font-mono font-bold text-amber-600 dark:text-amber-400">
                                    {{ number_format((float) $cp->credit_limit, 0, ',', '.') }} {{ $cp->currency?->code ?? 'VND' }}
                                </td>
                                <td class="px-4 py-3 text-center font-semibold">{{ $cp->credit_days }} ngày</td>
                                <td class="px-4 py-3 text-gray-500">{{ $cp->effective_from?->format('d/m/Y') }} &rarr; {{ $cp->effective_to?->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-end">
                                    <button type="button" wire:click="toggleCreditStatus({{ $cp->id }})" class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $cp->is_active ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400' : 'bg-rose-50 text-rose-700' }}">
                                        {{ $cp->is_active ? 'Active' : 'Credit Hold' }}
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- TAB 4: PARTNER SALES ASSIGNMENTS -->
    @if ($activeTab === 'SALES_ASSIGNMENTS')
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
            <div class="p-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                <div class="text-sm font-bold text-gray-800 dark:text-white">Phân Công Chuyên Viên Kinh Doanh Theo Đối Tác (Sales Assignments)</div>
                <button type="button" wire:click="$set('showAssignmentModal', true)" class="rounded-xl bg-purple-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-purple-700">+ Phân Công Mới</button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead class="bg-gray-50/50 dark:bg-white/2 border-b border-gray-100 dark:border-gray-800">
                        <tr>
                            <th class="px-4 py-3 text-start">Khách Hàng / Đối Tác</th>
                            <th class="px-4 py-3 text-start">Nhân Viên Phụ Trách</th>
                            <th class="px-4 py-3 text-start">Vai Trò Phụ Trách</th>
                            <th class="px-4 py-3 text-start">Hiệu Lực Từ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($this->salesAssignmentsList as $sa)
                            <tr>
                                <td class="px-4 py-3 font-bold text-gray-800 dark:text-white">{{ $sa->partner?->legal_name ?? 'N/A' }}</td>
                                <td class="px-4 py-3 font-medium text-purple-700 dark:text-purple-400">{{ $sa->salesUser?->name ?? 'N/A' }}</td>
                                <td class="px-4 py-3"><span class="rounded bg-purple-50 dark:bg-purple-500/10 px-2 py-0.5 text-[10px] font-semibold text-purple-700 dark:text-purple-300">{{ $sa->assignment_type }}</span></td>
                                <td class="px-4 py-3 text-gray-500">{{ $sa->effective_from?->format('d/m/Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- TAB 5: SHIPMENT CHARGES & COSTING MATRIX -->
    @if ($activeTab === 'CHARGES')
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
            <div class="p-4 border-b border-gray-100 dark:border-gray-800 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-2">
                    <select wire:model.live="filterChargeType" class="rounded-xl border border-gray-200 bg-white py-2 px-3 text-xs dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                        <option value="ALL">Tất cả (AR &amp; AP)</option>
                        <option value="RECEIVABLE">Doanh Thu (AR / Receivable)</option>
                        <option value="PAYABLE">Chi Phí (AP / Payable)</option>
                    </select>
                    <input type="text" wire:model.live.debounce.300ms="searchKeyword" wire:keydown.enter.prevent="$set('searchKeyword', $event.target.value)" placeholder="Tìm diễn giải cước..."
                        class="rounded-xl border border-gray-200 bg-white py-2 px-3 text-xs dark:border-gray-800 dark:bg-gray-900 dark:text-white" />
                </div>
                <button type="button" wire:click="$set('showChargeModal', true)" class="rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-semibold text-white hover:bg-brand-600">+ Thêm Dòng Phí AR/AP</button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead class="bg-gray-50/50 dark:bg-white/2 border-b border-gray-100 dark:border-gray-800">
                        <tr>
                            <th class="px-4 py-3 text-start">Lô Hàng / Loại</th>
                            <th class="px-4 py-3 text-start">Đối Tác Thanh Toán</th>
                            <th class="px-4 py-3 text-start">Diễn Giải Phí</th>
                            <th class="px-4 py-3 text-end">Nguyên Tệ</th>
                            <th class="px-4 py-3 text-end">Quy Đổi (VND)</th>
                            <th class="px-4 py-3 text-end">Trạng Thái</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($this->shipmentChargesList as $ch)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-bold text-gray-800 dark:text-white">{{ $ch->shipment?->shipment_number ?? 'N/A' }}</div>
                                    <span class="rounded px-1.5 py-0.5 text-[10px] font-bold {{ $ch->charge_type === 'RECEIVABLE' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400' : 'bg-rose-50 text-rose-700 dark:bg-rose-500/10 dark:text-rose-400' }}">
                                        {{ $ch->charge_type }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $ch->billToPartner?->legal_name ?? 'N/A' }}</td>
                                <td class="px-4 py-3 font-medium text-gray-800 dark:text-white">{{ $ch->description }}</td>
                                <td class="px-4 py-3 text-end font-mono">{{ number_format((float) $ch->total_amount, 2, ',', '.') }} {{ $ch->currency?->code ?? 'USD' }}</td>
                                <td class="px-4 py-3 text-end font-bold text-gray-800 dark:text-white">{{ number_format((float) $ch->amount_local, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-end">
                                    @if ($ch->status !== 'APPROVED' && $ch->status !== 'INVOICED')
                                        <button type="button" wire:click="approveShipmentCharge({{ $ch->id }})" class="rounded-lg bg-emerald-600 px-2 py-1 text-[10px] font-semibold text-white">Duyệt Phí</button>
                                    @else
                                        <span class="rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">{{ $ch->status }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Chưa có dòng phí cước nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($this->shipmentChargesList->hasPages())
                <div class="p-4 border-t border-gray-100 dark:border-gray-800">{{ $this->shipmentChargesList->links() }}</div>
            @endif
        </div>
    @endif

    <!-- MODAL: CREATE INQUIRY -->
    @if ($showInquiryModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                <h3 class="text-sm font-bold text-gray-800 dark:text-white pb-3 border-b border-gray-100 dark:border-gray-800">Tạo Yêu Cầu Báo Giá Mới (Customer Inquiry)</h3>
                <div class="mt-4 space-y-3">
                    <div>
                        <label class="block text-xs font-semibold">Khách Hàng *</label>
                        <select wire:model="inq_partner_id" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                            @foreach ($this->partnersList as $p)
                                <option value="{{ $p->id }}">{{ $p->legal_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <div>
                            <label class="block text-xs font-semibold">Mode</label>
                            <select wire:model="inq_mode" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                                <option value="OCEAN">OCEAN</option>
                                <option value="AIR">AIR</option>
                                <option value="ROAD">ROAD</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold">Hướng</label>
                            <select wire:model="inq_direction" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                                <option value="OUTBOUND">OUTBOUND</option>
                                <option value="INBOUND">INBOUND</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold">Ngày Dự Kiến</label>
                            <input type="date" wire:model="inq_ship_date" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold">Cảng / Điểm Đi (POL)</label>
                            <select wire:model="inq_origin_location_id" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                                <option value="">-- Chọn điểm đi --</option>
                                @foreach ($this->locationsList as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->code ? $loc->code . ' - ' : '' }}{{ $loc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold">Cảng / Điểm Đến (POD)</label>
                            <select wire:model="inq_destination_location_id" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                                <option value="">-- Chọn điểm đến --</option>
                                @foreach ($this->locationsList as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->code ? $loc->code . ' - ' : '' }}{{ $loc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Tóm Tắt Hàng Hóa &amp; Tuyến *</label>
                        <input type="text" wire:model="inq_cargo_summary" placeholder="vd: 1x40HC Hàng may mặc từ Cát Lái đi Rotterdam" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                    </div>
                </div>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" wire:click="$set('showInquiryModal', false)" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold">Hủy</button>
                    <button type="button" wire:click="saveInquiry" class="rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white">Lưu Inquiry</button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL: CREDIT PROFILE -->
    @if ($showCreditModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                <h3 class="text-sm font-bold text-gray-800 dark:text-white pb-3 border-b border-gray-100 dark:border-gray-800">Cấp / Điều Chỉnh Hạn Mức Tín Dụng</h3>
                <div class="mt-4 space-y-3">
                    <div>
                        <label class="block text-xs font-semibold">Khách Hàng *</label>
                        <select wire:model="cr_partner_id" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                            @foreach ($this->partnersList as $p)
                                <option value="{{ $p->id }}">{{ $p->legal_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold">Hạn Mức *</label>
                            <input type="number" step="10000000" wire:model="cr_limit" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold">Số Ngày Nợ *</label>
                            <input type="number" wire:model="cr_days" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                    </div>
                </div>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" wire:click="$set('showCreditModal', false)" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold">Hủy</button>
                    <button type="button" wire:click="saveCreditProfile" class="rounded-xl bg-amber-600 px-4 py-2 text-xs font-semibold text-white">Lưu Hạn Mức</button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL: SALES ASSIGNMENT -->
    @if ($showAssignmentModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                <h3 class="text-sm font-bold text-gray-800 dark:text-white pb-3 border-b border-gray-100 dark:border-gray-800">Phân Công Nhân Viên Kinh Doanh</h3>
                <div class="mt-4 space-y-3">
                    <div>
                        <label class="block text-xs font-semibold">Khách Hàng *</label>
                        <select wire:model="as_partner_id" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                            @foreach ($this->partnersList as $p)
                                <option value="{{ $p->id }}">{{ $p->legal_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Nhân Viên Sales *</label>
                        <select wire:model="as_sales_user_id" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                            @foreach ($this->usersList as $u)
                                <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Vai Trò</label>
                        <select wire:model="as_type" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                            <option value="PRIMARY">PRIMARY (Chính)</option>
                            <option value="SECONDARY">SECONDARY (Hỗ trợ)</option>
                        </select>
                    </div>
                </div>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" wire:click="$set('showAssignmentModal', false)" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold">Hủy</button>
                    <button type="button" wire:click="saveSalesAssignment" class="rounded-xl bg-purple-600 px-4 py-2 text-xs font-semibold text-white">Lưu Phân Công</button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL: ADD SHIPMENT CHARGE -->
    @if ($showChargeModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                <h3 class="text-sm font-bold text-gray-800 dark:text-white pb-3 border-b border-gray-100 dark:border-gray-800">Thêm Dòng Phí Cước Lô Hàng (AR / AP Charge)</h3>
                <div class="mt-4 space-y-3">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold">Lô Hàng (Shipment) *</label>
                            <select wire:model="ch_shipment_id" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                                @foreach ($this->shipmentsList as $sh)
                                    <option value="{{ $sh->id }}">{{ $sh->shipment_number }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold">Loại Phí *</label>
                            <select wire:model="ch_type" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                                <option value="RECEIVABLE">RECEIVABLE (Doanh Thu AR)</option>
                                <option value="PAYABLE">PAYABLE (Chi Phí AP)</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Đối Tác *</label>
                        <select wire:model="ch_partner_id" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                            @foreach ($this->partnersList as $p)
                                <option value="{{ $p->id }}">{{ $p->legal_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Diễn Giải Phí *</label>
                        <input type="text" wire:model="ch_description" placeholder="vd: Ocean Freight 40HC VNSGN-USLAX" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <div>
                            <label class="block text-xs font-semibold">Số Lượng *</label>
                            <input type="number" step="0.01" wire:model="ch_quantity" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold">Đơn Giá *</label>
                            <input type="number" step="0.01" wire:model="ch_unit_price" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold">Tỷ Giá</label>
                            <input type="number" step="1" wire:model="ch_exchange_rate" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                    </div>
                </div>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" wire:click="$set('showChargeModal', false)" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold">Hủy</button>
                    <button type="button" wire:click="saveShipmentCharge" class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white">Lưu Dòng Phí</button>
                </div>
            </div>
        </div>
    @endif
</div>
