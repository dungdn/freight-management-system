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

    <!-- 4 Master Data & System Config KPI Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">UN/LOCODE &amp; IATA</span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Cảng Biển &amp; Sân Bay</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white/90">{{ $this->kpis['ports_count'] }} <span class="text-sm font-medium text-gray-500">cảng</span></h3>
                    <span class="text-xs text-gray-500">{{ $this->kpis['airports_count'] }} sân bay</span>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                </div>
                <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">Catalog</span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Danh Mục Mã Phí Cước</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $this->kpis['charges_count'] }} <span class="text-sm font-medium text-gray-500">mã phí</span></h3>
                    <span class="text-xs text-gray-500">O/F, THC, D/O, CFS</span>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">FX Desk</span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Tỷ Giá USD / VND Hiện Hành</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-xl font-bold text-amber-600 dark:text-amber-400">{{ number_format($this->kpis['latest_usd_vnd'], 0, ',', '.') }}</h3>
                    <span class="text-xs text-gray-500">{{ $this->kpis['fx_rates_count'] }} kỳ tỷ giá</span>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-purple-50 text-purple-600 dark:bg-purple-500/10 dark:text-purple-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                </div>
                <span class="rounded-full bg-purple-50 px-2.5 py-0.5 text-xs font-semibold text-purple-700 dark:bg-purple-500/10 dark:text-purple-400">Org &amp; Seq</span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Chi Nhánh &amp; Dải Số Chứng Từ</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ $this->kpis['branches_count'] }} <span class="text-sm font-medium text-gray-500">chi nhánh</span></h3>
                    <span class="text-xs text-gray-500">{{ $this->kpis['sequences_count'] }} dải số</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Tab Bar -->
    <div class="flex border-b border-gray-200 dark:border-gray-800 overflow-x-auto">
        <button type="button" wire:click="setTab('PORTS')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'PORTS' ? 'border-blue-600 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Cảng Biển &amp; Sân Bay (Ports &amp; Airports)
        </button>
        <button type="button" wire:click="setTab('CHARGES')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'CHARGES' ? 'border-emerald-600 text-emerald-600 dark:text-emerald-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Danh Mục Mã Phí (Charge Codes)
        </button>
        <button type="button" wire:click="setTab('FX_RATES')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'FX_RATES' ? 'border-amber-600 text-amber-600 dark:text-amber-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Tỷ Giá Hối Đoái (Exchange Rates)
        </button>
        <button type="button" wire:click="setTab('BRANCHES')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'BRANCHES' ? 'border-purple-600 text-purple-600 dark:text-purple-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Công Ty &amp; Chi Nhánh (Branches &amp; Depts)
        </button>
        <button type="button" wire:click="setTab('SEQUENCES')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'SEQUENCES' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Dải Số Chứng Từ (Numbering Sequences)
        </button>
    </div>

    <!-- TAB 1: PORTS & AIRPORTS -->
    @if ($activeTab === 'PORTS')
        <div class="space-y-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3">
                <input type="text" wire:model.live.debounce.300ms="searchKeyword" wire:keydown.enter.prevent="$set('searchKeyword', $event.target.value)" placeholder="Tìm mã UN/LOCODE, mã IATA hoặc tên cảng/sân bay..."
                    class="w-full max-w-sm rounded-xl border border-gray-200 bg-white py-2 px-3 text-xs dark:border-gray-800 dark:bg-gray-900 dark:text-white" />
                <div class="flex items-center gap-2">
                    <button type="button" wire:click="$set('showPortModal', true)" class="rounded-xl bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-blue-700">+ Thêm Cảng Biển</button>
                    <button type="button" wire:click="$set('showAirportModal', true)" class="rounded-xl bg-sky-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-sky-700">+ Thêm Sân Bay</button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Seaports Table -->
                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
                    <div class="p-4 border-b border-gray-100 dark:border-gray-800 font-bold text-xs text-gray-800 dark:text-white">Danh Mục Cảng Biển Quốc Tế (UN/LOCODE)</div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-start text-xs">
                            <thead class="bg-gray-50/50 dark:bg-white/2 border-b border-gray-100 dark:border-gray-800">
                                <tr>
                                    <th class="px-4 py-2.5 text-start">UN/LOCODE</th>
                                    <th class="px-4 py-2.5 text-start">Tên Cảng</th>
                                    <th class="px-4 py-2.5 text-start">Loại</th>
                                    <th class="px-4 py-2.5 text-end">Trạng Thái</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                @foreach ($this->portsList as $p)
                                    <tr>
                                        <td class="px-4 py-2.5 font-mono font-bold text-blue-600 dark:text-blue-400">{{ $p->unlocode }}</td>
                                        <td class="px-4 py-2.5 font-medium text-gray-800 dark:text-white">{{ $p->name }}</td>
                                        <td class="px-4 py-2.5 text-gray-500">{{ $p->port_type ?: 'SEAPORT' }}</td>
                                        <td class="px-4 py-2.5 text-end">
                                            <button type="button" wire:click="togglePort({{ $p->id }})" class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $p->is_active ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400' : 'bg-gray-100 text-gray-500' }}">
                                                {{ $p->is_active ? 'Active' : 'Inactive' }}
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Airports Table -->
                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
                    <div class="p-4 border-b border-gray-100 dark:border-gray-800 font-bold text-xs text-gray-800 dark:text-white">Danh Mục Sân Bay Hàng Không (IATA / ICAO)</div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-start text-xs">
                            <thead class="bg-gray-50/50 dark:bg-white/2 border-b border-gray-100 dark:border-gray-800">
                                <tr>
                                    <th class="px-4 py-2.5 text-start">IATA / ICAO</th>
                                    <th class="px-4 py-2.5 text-start">Tên Sân Bay</th>
                                    <th class="px-4 py-2.5 text-end">Trạng Thái</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                @foreach ($this->airportsList as $a)
                                    <tr>
                                        <td class="px-4 py-2.5 font-mono font-bold text-sky-600 dark:text-sky-400">{{ $a->iata_code }} <span class="text-gray-400 font-normal">{{ $a->icao_code ? '/ ' . $a->icao_code : '' }}</span></td>
                                        <td class="px-4 py-2.5 font-medium text-gray-800 dark:text-white">{{ $a->name }}</td>
                                        <td class="px-4 py-2.5 text-end">
                                            <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $a->is_active ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400' : 'bg-gray-100 text-gray-500' }}">
                                                {{ $a->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- TAB 2: CHARGE CODES -->
    @if ($activeTab === 'CHARGES')
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
            <div class="p-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between gap-3">
                <input type="text" wire:model.live.debounce.300ms="searchKeyword" wire:keydown.enter.prevent="$set('searchKeyword', $event.target.value)" placeholder="Tìm mã phí (OF, THC, DO, CFS...)..."
                    class="w-full max-w-xs rounded-xl border border-gray-200 bg-white py-2 px-3 text-xs dark:border-gray-800 dark:bg-gray-900 dark:text-white" />
                <button type="button" wire:click="$set('showChargeModal', true)" class="rounded-xl bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-emerald-700">+ Tạo Mã Phí Mới</button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead class="bg-gray-50/50 dark:bg-white/2 border-b border-gray-100 dark:border-gray-800">
                        <tr>
                            <th class="px-4 py-3 text-start">Mã Phí</th>
                            <th class="px-4 py-3 text-start">Tên Loại Phí / Dịch Vụ</th>
                            <th class="px-4 py-3 text-start">Nhóm Phí</th>
                            <th class="px-4 py-3 text-start">Đơn Vị Tính Mặc Định</th>
                            <th class="px-4 py-3 text-start">Thuế GTGT</th>
                            <th class="px-4 py-3 text-end">Trạng Thái</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($this->chargeCodesList as $cc)
                            <tr>
                                <td class="px-4 py-3 font-mono font-bold text-emerald-700 dark:text-emerald-400">{{ $cc->code }}</td>
                                <td class="px-4 py-3 font-medium text-gray-800 dark:text-white">{{ $cc->name }}</td>
                                <td class="px-4 py-3 text-gray-500">{{ $cc->category?->name ?? 'General' }}</td>
                                <td class="px-4 py-3 font-semibold text-gray-700 dark:text-gray-300">{{ $cc->default_unit }}</td>
                                <td class="px-4 py-3">{{ $cc->is_taxable ? ($cc->taxCode?->code ?? 'Taxable') : 'Miễn thuế' }}</td>
                                <td class="px-4 py-3 text-end">
                                    <button type="button" wire:click="toggleCharge({{ $cc->id }})" class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $cc->is_active ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400' : 'bg-gray-100 text-gray-500' }}">
                                        {{ $cc->is_active ? 'Đang dùng' : 'Ngưng dùng' }}
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- TAB 3: EXCHANGE RATES -->
    @if ($activeTab === 'FX_RATES')
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
            <div class="p-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-gray-800 dark:text-white">Bảng Niêm Yết Tỷ Giá Ngoại Tệ (FX Exchange Rates)</h3>
                    <p class="text-xs text-gray-500">Áp dụng cho quy đổi hóa đơn đa tiền tệ, tính P&amp;L lô hàng và đánh giá chênh lệch tỷ giá cuối kỳ.</p>
                </div>
                <button type="button" wire:click="$set('showFxModal', true)" class="rounded-xl bg-amber-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-amber-700">+ Cập Nhật Tỷ Giá Mới</button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead class="bg-gray-50/50 dark:bg-white/2 border-b border-gray-100 dark:border-gray-800">
                        <tr>
                            <th class="px-4 py-3 text-start">Cặp Tiền Tệ</th>
                            <th class="px-4 py-3 text-start">Loại Tỷ Giá</th>
                            <th class="px-4 py-3 text-end">Tỷ Giá Quy Đổi</th>
                            <th class="px-4 py-3 text-start">Hiệu Lực Từ</th>
                            <th class="px-4 py-3 text-start">Nguồn Tham Chiếu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($this->exchangeRatesList as $fx)
                            <tr>
                                <td class="px-4 py-3 font-bold text-gray-800 dark:text-white">{{ $fx->fromCurrency?->code }} &rarr; {{ $fx->toCurrency?->code }}</td>
                                <td class="px-4 py-3"><span class="rounded bg-amber-50 px-2 py-0.5 text-[10px] font-semibold text-amber-700 dark:bg-amber-500/10 dark:text-amber-300">{{ $fx->rate_type }}</span></td>
                                <td class="px-4 py-3 text-end font-mono font-bold text-emerald-700 dark:text-emerald-400">{{ number_format((float) $fx->rate, 2, ',', '.') }}</td>
                                <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $fx->effective_at?->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 font-semibold text-gray-500">{{ $fx->source }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- TAB 4: COMPANY, BRANCHES & DEPARTMENTS -->
    @if ($activeTab === 'BRANCHES')
        <div class="space-y-6">
            @if ($this->companyProfile)
                <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <span class="rounded bg-brand-50 px-2 py-0.5 text-[10px] font-bold text-brand-700 dark:bg-brand-500/10 dark:text-brand-300">{{ $this->companyProfile->code }}</span>
                        <h3 class="text-base font-bold text-gray-800 dark:text-white mt-1">{{ $this->companyProfile->legal_name }}</h3>
                        <p class="text-xs text-gray-500">MST: <strong>{{ $this->companyProfile->tax_code }}</strong> | Múi giờ: {{ $this->companyProfile->timezone }}</p>
                    </div>
                    <button type="button" wire:click="$set('showBranchModal', true)" class="rounded-xl bg-purple-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-purple-700">+ Thêm Chi Nhánh Mới</button>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
                    <div class="p-4 border-b border-gray-100 dark:border-gray-800 font-bold text-xs text-gray-800 dark:text-white">Danh Sách Chi Nhánh &amp; Văn Phòng (Branches)</div>
                    <table class="w-full text-start text-xs">
                        <thead class="bg-gray-50/50 dark:bg-white/2 border-b border-gray-100 dark:border-gray-800">
                            <tr>
                                <th class="px-4 py-2.5 text-start">Mã CN</th>
                                <th class="px-4 py-2.5 text-start">Tên Chi Nhánh</th>
                                <th class="px-4 py-2.5 text-end">Trạng Thái</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @foreach ($this->branchesList as $br)
                                <tr>
                                    <td class="px-4 py-2.5 font-mono font-bold text-purple-600 dark:text-purple-400">{{ $br->code }}</td>
                                    <td class="px-4 py-2.5 font-medium text-gray-800 dark:text-white">
                                        {{ $br->name }}
                                        @if ($br->is_head_office)
                                            <span class="ms-1 rounded bg-blue-50 px-1.5 py-0.5 text-[9px] font-bold text-blue-700">HQ</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2.5 text-end">
                                        <button type="button" wire:click="toggleBranch({{ $br->id }})" class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $br->is_active ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400' : 'bg-gray-100 text-gray-500' }}">
                                            {{ $br->is_active ? 'Active' : 'Inactive' }}
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
                    <div class="p-4 border-b border-gray-100 dark:border-gray-800 font-bold text-xs text-gray-800 dark:text-white">Cơ Cấu Phòng Ban Nghiệp Vụ (Departments)</div>
                    <table class="w-full text-start text-xs">
                        <thead class="bg-gray-50/50 dark:bg-white/2 border-b border-gray-100 dark:border-gray-800">
                            <tr>
                                <th class="px-4 py-2.5 text-start">Mã PB</th>
                                <th class="px-4 py-2.5 text-start">Tên Phòng Ban</th>
                                <th class="px-4 py-2.5 text-end">Trạng Thái</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @foreach ($this->departmentsList as $dept)
                                <tr>
                                    <td class="px-4 py-2.5 font-mono font-bold text-gray-700 dark:text-gray-300">{{ $dept->code }}</td>
                                    <td class="px-4 py-2.5 font-medium text-gray-800 dark:text-white">{{ $dept->name }}</td>
                                    <td class="px-4 py-2.5 text-end">
                                        <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">Active</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- TAB 5: NUMBERING SEQUENCES -->
    @if ($activeTab === 'SEQUENCES')
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
            <div class="p-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-gray-800 dark:text-white">Cấu Hình Dải Số Tự Động Toàn Hệ Thống (Atomic Document Numbering Sequences)</h3>
                    <p class="text-xs text-gray-500">Đảm bảo cấp số chứng từ liên tục, không trùng lặp bằng khóa mức dòng (row-level locking).</p>
                </div>
                <button type="button" wire:click="openEditSequenceModal()" class="rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-semibold text-white hover:bg-brand-600">+ Thêm Dải Số Mới</button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead class="bg-gray-50/50 dark:bg-white/2 border-b border-gray-100 dark:border-gray-800">
                        <tr>
                            <th class="px-4 py-3 text-start">Loại Chứng Từ</th>
                            <th class="px-4 py-3 text-start">Tiền Tố (Prefix)</th>
                            <th class="px-4 py-3 text-start">Kỳ Reset</th>
                            <th class="px-4 py-3 text-start">Số Tiếp Theo (Preview)</th>
                            <th class="px-4 py-3 text-end">Cấu Hình</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($this->sequencesList as $seq)
                            <tr>
                                <td class="px-4 py-3 font-bold text-gray-800 dark:text-white">{{ $seq->document_type }}</td>
                                <td class="px-4 py-3 font-mono text-brand-600 dark:text-brand-400 font-bold">{{ $seq->prefix }}</td>
                                <td class="px-4 py-3 text-gray-500">{{ $seq->period_key }} ({{ $seq->reset_policy }})</td>
                                <td class="px-4 py-3">
                                    <span class="rounded bg-gray-100 dark:bg-gray-800 px-2 py-0.5 font-mono font-bold text-gray-800 dark:text-white">
                                        {{ $seq->prefix . str_pad((string) $seq->next_number, $seq->padding, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <button type="button" wire:click="openEditSequenceModal({{ $seq->id }})" class="rounded-lg bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 px-2.5 py-1 text-[11px] font-semibold text-gray-700 dark:text-gray-300">Sửa</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- MODAL: ADD PORT -->
    @if ($showPortModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                <h3 class="text-sm font-bold text-gray-800 dark:text-white pb-3 border-b border-gray-100 dark:border-gray-800">Thêm Cảng Biển (UN/LOCODE)</h3>
                <div class="mt-4 space-y-3">
                    <div>
                        <label class="block text-xs font-semibold">Mã UN/LOCODE (5 ký tự) *</label>
                        <input type="text" maxlength="5" wire:model="p_unlocode" placeholder="vd: NLRTM" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs uppercase dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        @error('p_unlocode') <span class="text-[10px] text-rose-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Tên Cảng *</label>
                        <input type="text" wire:model="p_name" placeholder="vd: Port of Rotterdam" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Quốc Gia</label>
                        <select wire:model="p_country_id" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                            @foreach ($this->countriesList as $ct)
                                <option value="{{ $ct->id }}">{{ $ct->iso2 }} - {{ $ct->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" wire:click="$set('showPortModal', false)" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold">Hủy</button>
                    <button type="button" wire:click="savePort" class="rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white">Lưu Cảng</button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL: ADD AIRPORT -->
    @if ($showAirportModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                <h3 class="text-sm font-bold text-gray-800 dark:text-white pb-3 border-b border-gray-100 dark:border-gray-800">Thêm Sân Bay (IATA)</h3>
                <div class="mt-4 space-y-3">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold">Mã IATA (3 ký tự) *</label>
                            <input type="text" maxlength="3" wire:model="a_iata_code" placeholder="vd: HKG" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs uppercase dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold">Mã ICAO</label>
                            <input type="text" maxlength="4" wire:model="a_icao_code" placeholder="vd: VHHH" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs uppercase dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Tên Sân Bay *</label>
                        <input type="text" wire:model="a_name" placeholder="vd: Hong Kong International Airport" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Quốc Gia</label>
                        <select wire:model="a_country_id" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                            @foreach ($this->countriesList as $ct)
                                <option value="{{ $ct->id }}">{{ $ct->iso2 }} - {{ $ct->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" wire:click="$set('showAirportModal', false)" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold">Hủy</button>
                    <button type="button" wire:click="saveAirport" class="rounded-xl bg-sky-600 px-4 py-2 text-xs font-semibold text-white">Lưu Sân Bay</button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL: ADD CHARGE CODE -->
    @if ($showChargeModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                <h3 class="text-sm font-bold text-gray-800 dark:text-white pb-3 border-b border-gray-100 dark:border-gray-800">Tạo Mã Phí Vận Tải Mới</h3>
                <div class="mt-4 space-y-3">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold">Mã Phí *</label>
                            <input type="text" wire:model="c_code" placeholder="vd: EFS" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs uppercase dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold">Đơn Vị Tính *</label>
                            <input type="text" wire:model="c_unit" placeholder="CONTAINER / BL / KG" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs uppercase dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Tên Loại Phí *</label>
                        <input type="text" wire:model="c_name" placeholder="vd: Emergency Fuel Surcharge" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Nhóm Phí</label>
                        <select wire:model="c_category_id" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                            @foreach ($this->chargeCategoriesList as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" wire:click="$set('showChargeModal', false)" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold">Hủy</button>
                    <button type="button" wire:click="saveChargeCode" class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white">Lưu Mã Phí</button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL: ADD EXCHANGE RATE -->
    @if ($showFxModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                <h3 class="text-sm font-bold text-gray-800 dark:text-white pb-3 border-b border-gray-100 dark:border-gray-800">Cập Nhật Tỷ Giá Hối Đoái</h3>
                <div class="mt-4 space-y-3">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold">Từ Ngoại Tệ</label>
                            <select wire:model="fx_from_currency_id" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                                @foreach ($this->currenciesList as $cur)
                                    <option value="{{ $cur->id }}">{{ $cur->code }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold">Quy Đổi Ra</label>
                            <select wire:model="fx_to_currency_id" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                                @foreach ($this->currenciesList as $cur)
                                    <option value="{{ $cur->id }}">{{ $cur->code }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold">Tỷ Giá *</label>
                            <input type="number" step="0.01" wire:model="fx_rate" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold">Nguồn (VCB / SBV)</label>
                            <input type="text" wire:model="fx_source" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs uppercase dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Thời Điểm Hiệu Lực</label>
                        <input type="datetime-local" wire:model="fx_effective_at" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                    </div>
                </div>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" wire:click="$set('showFxModal', false)" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold">Hủy</button>
                    <button type="button" wire:click="saveExchangeRate" class="rounded-xl bg-amber-600 px-4 py-2 text-xs font-semibold text-white">Lưu Tỷ Giá</button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL: ADD BRANCH -->
    @if ($showBranchModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                <h3 class="text-sm font-bold text-gray-800 dark:text-white pb-3 border-b border-gray-100 dark:border-gray-800">Thêm Chi Nhánh Mới</h3>
                <div class="mt-4 space-y-3">
                    <div>
                        <label class="block text-xs font-semibold">Mã Chi Nhánh *</label>
                        <input type="text" wire:model="b_code" placeholder="vd: DAD_BR" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs uppercase dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Tên Chi Nhánh *</label>
                        <input type="text" wire:model="b_name" placeholder="vd: Da Nang Central Branch" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                    </div>
                </div>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" wire:click="$set('showBranchModal', false)" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold">Hủy</button>
                    <button type="button" wire:click="saveBranch" class="rounded-xl bg-purple-600 px-4 py-2 text-xs font-semibold text-white">Lưu Chi Nhánh</button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL: EDIT / ADD SEQUENCE -->
    @if ($showSequenceModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                <h3 class="text-sm font-bold text-gray-800 dark:text-white pb-3 border-b border-gray-100 dark:border-gray-800">Cấu Hình Dải Số Chứng Từ</h3>
                <div class="mt-4 space-y-3">
                    <div>
                        <label class="block text-xs font-semibold">Loại Chứng Từ (Document Type) *</label>
                        <input type="text" wire:model="s_document_type" placeholder="vd: CUSTOM_DOC" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs uppercase dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <div>
                            <label class="block text-xs font-semibold">Tiền Tố *</label>
                            <input type="text" wire:model="s_prefix" placeholder="CD26-" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs uppercase dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold">Độ Dài Số</label>
                            <input type="number" wire:model="s_padding" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold">Số Kế Tiếp</label>
                            <input type="number" wire:model="s_next_number" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                    </div>
                </div>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" wire:click="$set('showSequenceModal', false)" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold">Hủy</button>
                    <button type="button" wire:click="saveSequence" class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white">Lưu Cấu Hình</button>
                </div>
            </div>
        </div>
    @endif
</div>
