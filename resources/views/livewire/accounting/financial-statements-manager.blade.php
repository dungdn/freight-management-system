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

    <!-- 4 High-level Financial Reporting KPI Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        <!-- Gross Profit (B02-DN) -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                </div>
                <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                    Margin {{ $this->incomeStatement['gross_margin_pct'] }}%
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Lợi Nhuận Gộp (B02-DN)</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-xl font-bold text-emerald-600 dark:text-emerald-400">
                        {{ number_format($this->incomeStatement['gross_profit'], 0, ',', '.') }}
                    </h3>
                    <span class="text-xs text-gray-500">VND</span>
                </div>
            </div>
        </div>

        <!-- Total Assets (B01-DN) -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" /></svg>
                </div>
                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $this->balanceSheet['is_balanced'] ? 'bg-blue-50 text-blue-700 dark:bg-blue-500/10 dark:text-blue-400' : 'bg-rose-50 text-rose-700' }}">
                    {{ $this->balanceSheet['is_balanced'] ? 'Cân Đối 100%' : 'Lệch' }}
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Tổng Tài Sản (B01-DN)</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white/90">
                        {{ number_format($this->balanceSheet['total_assets'], 0, ',', '.') }}
                    </h3>
                    <span class="text-xs text-gray-500">VND</span>
                </div>
            </div>
        </div>

        <!-- Net VAT Position -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" /></svg>
                </div>
                <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">
                    {{ $this->vatReport['net_vat_payable'] >= 0 ? 'Phải Nộp NSNN' : 'Được Khấu Trừ' }}
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Vị Thế Thuế GTGT (VAT)</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-xl font-bold text-amber-600 dark:text-amber-400">
                        {{ number_format(abs($this->vatReport['net_vat_payable']), 0, ',', '.') }}
                    </h3>
                    <span class="text-xs text-gray-500">VND</span>
                </div>
            </div>
        </div>

        <!-- Bank Reconciliation Match Rate -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-purple-50 text-purple-600 dark:bg-purple-500/10 dark:text-purple-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z" /></svg>
                </div>
                <span class="rounded-full bg-purple-50 px-2.5 py-0.5 text-xs font-semibold text-purple-700 dark:bg-purple-500/10 dark:text-purple-400">
                    {{ $this->bankReconciliation ? $this->bankReconciliation['matched_count'] . '/' . $this->bankReconciliation['total_lines'] . ' Matched' : 'N/A' }}
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Tỷ Lệ Đối Soát Ngân Hàng</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-purple-600 dark:text-purple-400">
                        {{ $this->bankReconciliation ? $this->bankReconciliation['match_rate_pct'] : 100 }}%
                    </h3>
                    <span class="text-xs text-gray-500">Bank Recon</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Header Action & Filter Bar -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3">
        <div class="flex items-center gap-3">
            <div class="flex size-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400 font-bold text-sm">
                BCTC
            </div>
            <div>
                <h2 class="text-sm font-bold text-gray-800 dark:text-white">
                    Báo Cáo Tài Chính (B01-DN, B02-DN), Tờ Khai Thuế GTGT & Đối Chiếu Ngân Hàng
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Tổng hợp tự động từ Sổ Cái chuẩn VAS Thông Tư 200/2014/TT-BTC, xuất bảng kê thuế GTGT và đối soát sổ phụ ngân hàng.
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <select wire:model.live="selectedPeriodCode"
                class="rounded-xl border border-gray-200 bg-white py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                <option value="">Toàn bộ năm tài chính</option>
                @foreach ($this->fiscalPeriods as $fp)
                    <option value="{{ $fp->period_code }}">{{ $fp->period_code }} - {{ $fp->period_name }}</option>
                @endforeach
            </select>

            <button type="button" wire:click="exportVatCsv"
                class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-emerald-700 transition-colors">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                Xuất Bảng Kê VAT (CSV)
            </button>

            <button type="button" wire:click="openPrintStatements"
                class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-semibold text-white hover:bg-brand-600 transition-colors">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                In BCTC (B01 &amp; B02)
            </button>
        </div>
    </div>

    <!-- Navigation Tab Bar -->
    <div class="flex border-b border-gray-200 dark:border-gray-800 overflow-x-auto">
        <button type="button" wire:click="setTab('PNL')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'PNL' ? 'border-emerald-600 text-emerald-600 dark:text-emerald-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Kết Quả Kinh Doanh (P&amp;L — B02-DN)
        </button>
        <button type="button" wire:click="setTab('BALANCE_SHEET')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'BALANCE_SHEET' ? 'border-blue-600 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Bảng Cân Đối Kế Toán (Balance Sheet — B01-DN)
        </button>
        <button type="button" wire:click="setTab('VAT')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'VAT' ? 'border-amber-600 text-amber-600 dark:text-amber-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Bảng Kê Thuế GTGT (VAT Reports)
        </button>
        <button type="button" wire:click="setTab('BANK_RECON')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'BANK_RECON' ? 'border-purple-600 text-purple-600 dark:text-purple-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Đối Chiếu Sổ Phụ Ngân Hàng (Bank Reconciliation)
        </button>
    </div>

    <!-- TAB 1: INCOME STATEMENT (B02-DN) -->
    @if ($activeTab === 'PNL')
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-gray-800">
                <div>
                    <h3 class="text-sm font-bold text-gray-800 dark:text-white">
                        Báo Cáo Kết Quả Hoạt Động Kinh Doanh (Mẫu số B02-DN / Thông Tư 200)
                    </h3>
                    <p class="text-xs text-gray-500">Kỳ báo cáo: {{ $this->incomeStatement['period_name'] }} | Đơn vị: VND</p>
                </div>
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                    Net Margin: {{ $this->incomeStatement['net_margin_pct'] }}%
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead class="border-b border-gray-200 bg-gray-50/50 dark:border-gray-800 dark:bg-white/2">
                        <tr>
                            <th class="px-4 py-3 text-start font-semibold text-gray-600 dark:text-gray-300 w-24">Mã Số</th>
                            <th class="px-4 py-3 text-start font-semibold text-gray-600 dark:text-gray-300">Chỉ Tiêu Báo Cáo (Line Item)</th>
                            <th class="px-4 py-3 text-end font-semibold text-gray-600 dark:text-gray-300 w-56">Số Tiền Kỳ Này (VND)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($this->incomeStatement['lines'] as $line)
                            <tr class="{{ $line['highlight'] ? 'bg-gray-50/80 dark:bg-white/5 font-bold' : '' }}">
                                <td class="px-4 py-3 font-mono text-gray-500">{{ $line['code'] }}</td>
                                <td class="px-4 py-3">
                                    <div class="text-gray-800 dark:text-white">{{ $line['title'] }}</div>
                                    <div class="text-[10px] text-gray-400">{{ $line['title_en'] }}</div>
                                </td>
                                <td class="px-4 py-3 text-end {{ $line['highlight'] ? ($line['amount'] >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400') : 'text-gray-800 dark:text-white' }}">
                                    {{ number_format($line['amount'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- TAB 2: BALANCE SHEET (B01-DN) -->
    @if ($activeTab === 'BALANCE_SHEET')
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- ASSETS SIDE -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-gray-800">
                    <h3 class="text-sm font-bold text-blue-700 dark:text-blue-400 uppercase">A. TÀI SẢN (ASSETS)</h3>
                    <span class="text-xs font-semibold text-gray-500">Mẫu B01-DN</span>
                </div>

                <table class="w-full text-start text-xs">
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($this->balanceSheet['assets'] as $item)
                            <tr>
                                <td class="py-3 font-mono text-gray-400 w-16">{{ $item['code'] }}</td>
                                <td class="py-3 text-gray-800 dark:text-white">{{ $item['title'] }}</td>
                                <td class="py-3 text-end font-semibold text-gray-800 dark:text-white">{{ number_format($item['amount'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="border-t-2 border-blue-200 dark:border-blue-800 font-bold">
                        <tr>
                            <td colspan="2" class="py-3.5 text-blue-700 dark:text-blue-400 uppercase">TỔNG CỘNG TÀI SẢN (270)</td>
                            <td class="py-3.5 text-end text-blue-700 dark:text-blue-400 text-sm">
                                {{ number_format($this->balanceSheet['total_assets'], 0, ',', '.') }} VND
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- LIABILITIES & EQUITY SIDE -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-gray-800">
                    <h3 class="text-sm font-bold text-emerald-700 dark:text-emerald-400 uppercase">B. NGUỒN VỐN (LIABILITIES &amp; EQUITY)</h3>
                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $this->balanceSheet['is_balanced'] ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400' : 'bg-rose-50 text-rose-700' }}">
                        {{ $this->balanceSheet['is_balanced'] ? 'TÀI SẢN = NGUỒN VỐN' : 'CHƯA CÂN ĐỐI' }}
                    </span>
                </div>

                <table class="w-full text-start text-xs">
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        <tr class="bg-gray-50/50 dark:bg-white/2 font-bold">
                            <td colspan="2" class="py-2 text-amber-700 dark:text-amber-400">I. NỢ PHẢI TRẢ (LIABILITIES)</td>
                            <td class="py-2 text-end text-amber-700 dark:text-amber-400">{{ number_format($this->balanceSheet['total_liabilities'], 0, ',', '.') }}</td>
                        </tr>
                        @foreach ($this->balanceSheet['liabilities'] as $item)
                            <tr>
                                <td class="py-2.5 font-mono text-gray-400 w-16">{{ $item['code'] }}</td>
                                <td class="py-2.5 text-gray-800 dark:text-white">{{ $item['title'] }}</td>
                                <td class="py-2.5 text-end font-semibold text-gray-800 dark:text-white">{{ number_format($item['amount'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach

                        <tr class="bg-gray-50/50 dark:bg-white/2 font-bold">
                            <td colspan="2" class="py-2 text-purple-700 dark:text-purple-400">II. VỐN CHỦ SỞ HỮU (EQUITY)</td>
                            <td class="py-2 text-end text-purple-700 dark:text-purple-400">{{ number_format($this->balanceSheet['total_equity'], 0, ',', '.') }}</td>
                        </tr>
                        @foreach ($this->balanceSheet['equity'] as $item)
                            <tr>
                                <td class="py-2.5 font-mono text-gray-400 w-16">{{ $item['code'] }}</td>
                                <td class="py-2.5 text-gray-800 dark:text-white">{{ $item['title'] }}</td>
                                <td class="py-2.5 text-end font-semibold text-gray-800 dark:text-white">{{ number_format($item['amount'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="border-t-2 border-emerald-200 dark:border-emerald-800 font-bold">
                        <tr>
                            <td colspan="2" class="py-3.5 text-emerald-700 dark:text-emerald-400 uppercase">TỔNG CỘNG NGUỒN VỐN (440)</td>
                            <td class="py-3.5 text-end text-emerald-700 dark:text-emerald-400 text-sm">
                                {{ number_format($this->balanceSheet['total_liabilities_and_equity'], 0, ',', '.') }} VND
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    @endif

    <!-- TAB 3: VAT TAX REPORTS -->
    @if ($activeTab === 'VAT')
        <div class="space-y-6">
            <!-- VAT Summary Strip -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3">
                    <div class="text-xs text-gray-500">Thuế GTGT Đầu Ra (Output VAT - TK 33311)</div>
                    <div class="mt-1 text-lg font-bold text-rose-600 dark:text-rose-400">
                        {{ number_format($this->vatReport['effective_output_vat'], 0, ',', '.') }} VND
                    </div>
                    <div class="text-[10px] text-gray-400">Số hóa đơn bán ra: {{ count($this->vatReport['output_invoices']) }}</div>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3">
                    <div class="text-xs text-gray-500">Thuế GTGT Đầu Vào Khấu Trừ (Input VAT - TK 1331)</div>
                    <div class="mt-1 text-lg font-bold text-emerald-600 dark:text-emerald-400">
                        {{ number_format($this->vatReport['effective_input_vat'], 0, ',', '.') }} VND
                    </div>
                    <div class="text-[10px] text-gray-400">Số hóa đơn mua vào: {{ count($this->vatReport['input_invoices']) }}</div>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3">
                    <div class="text-xs text-gray-500">Chênh Lệch Thuế GTGT Kỳ Này</div>
                    <div class="mt-1 text-lg font-bold text-amber-600 dark:text-amber-400">
                        {{ number_format($this->vatReport['net_vat_payable'], 0, ',', '.') }} VND
                    </div>
                    <div class="text-[10px] text-gray-400">{{ $this->vatReport['net_vat_payable'] >= 0 ? 'Số thuế GTGT phải nộp NSNN' : 'Thuế GTGT còn được khấu trừ chuyển kỳ sau' }}</div>
                </div>
            </div>

            <!-- Output VAT Register -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
                <h3 class="text-sm font-bold text-gray-800 dark:text-white mb-3">
                    1. Bảng Kê Hóa Đơn Chứng Từ Hàng Hóa, Dịch Vụ Bán Ra (Output VAT Register)
                </h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-start text-xs">
                        <thead class="border-b border-gray-200 bg-gray-50/50 dark:border-gray-800 dark:bg-white/2">
                            <tr>
                                <th class="px-3 py-2.5 text-start">Số Hóa Đơn</th>
                                <th class="px-3 py-2.5 text-start">Ngày HĐ</th>
                                <th class="px-3 py-2.5 text-start">Khách Hàng / MST</th>
                                <th class="px-3 py-2.5 text-end">Doanh Số Chưa Thuế</th>
                                <th class="px-3 py-2.5 text-end">Thuế Suất</th>
                                <th class="px-3 py-2.5 text-end">Thuế GTGT (VND)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($this->vatReport['output_invoices'] as $r)
                                <tr>
                                    <td class="px-3 py-2.5 font-bold text-gray-800 dark:text-white">{{ $r['invoice_number'] }}</td>
                                    <td class="px-3 py-2.5">{{ $r['issue_date'] }}</td>
                                    <td class="px-3 py-2.5">
                                        <div class="font-medium text-gray-800 dark:text-white">{{ $r['partner_name'] }}</div>
                                        <div class="text-[10px] text-gray-400">MST: {{ $r['tax_code'] }}</div>
                                    </td>
                                    <td class="px-3 py-2.5 text-end">{{ number_format($r['net_amount_local'], 0, ',', '.') }}</td>
                                    <td class="px-3 py-2.5 text-end">{{ $r['vat_rate_pct'] }}%</td>
                                    <td class="px-3 py-2.5 text-end font-bold text-rose-600 dark:text-rose-400">{{ number_format($r['vat_amount_local'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-3 py-6 text-center text-gray-500">Chưa có hóa đơn bán ra phát hành trong kỳ.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Input VAT Register -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
                <h3 class="text-sm font-bold text-gray-800 dark:text-white mb-3">
                    2. Bảng Kê Hóa Đơn Chứng Từ Hàng Hóa, Dịch Vụ Mua Vào (Input VAT Register)
                </h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-start text-xs">
                        <thead class="border-b border-gray-200 bg-gray-50/50 dark:border-gray-800 dark:bg-white/2">
                            <tr>
                                <th class="px-3 py-2.5 text-start">Số Chứng Từ / Bill</th>
                                <th class="px-3 py-2.5 text-start">Ngày HĐ</th>
                                <th class="px-3 py-2.5 text-start">Nhà Cung Cấp / Hãng Tàu</th>
                                <th class="px-3 py-2.5 text-end">Giá Trị Chưa Thuế</th>
                                <th class="px-3 py-2.5 text-end">Thuế Suất</th>
                                <th class="px-3 py-2.5 text-end">Thuế GTGT Khấu Trừ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($this->vatReport['input_invoices'] as $r)
                                <tr>
                                    <td class="px-3 py-2.5 font-bold text-gray-800 dark:text-white">{{ $r['invoice_number'] }}</td>
                                    <td class="px-3 py-2.5">{{ $r['issue_date'] }}</td>
                                    <td class="px-3 py-2.5">
                                        <div class="font-medium text-gray-800 dark:text-white">{{ $r['partner_name'] }}</div>
                                        <div class="text-[10px] text-gray-400">MST: {{ $r['tax_code'] }}</div>
                                    </td>
                                    <td class="px-3 py-2.5 text-end">{{ number_format($r['net_amount_local'], 0, ',', '.') }}</td>
                                    <td class="px-3 py-2.5 text-end">{{ $r['vat_rate_pct'] }}%</td>
                                    <td class="px-3 py-2.5 text-end font-bold text-emerald-600 dark:text-emerald-400">{{ number_format($r['vat_amount_local'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-3 py-6 text-center text-gray-500">Chưa có hóa đơn mua vào phát hành trong kỳ.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- TAB 4: BANK RECONCILIATION WORKBENCH -->
    @if ($activeTab === 'BANK_RECON')
        <div class="space-y-4">
            <!-- Bank Account Selector & Controls -->
            <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div class="flex items-center gap-3">
                    <label class="text-xs font-semibold text-gray-700 dark:text-gray-300">Tài Khoản Ngân Hàng:</label>
                    <select wire:model.live="selectedBankAccountId"
                        class="rounded-xl border border-gray-200 bg-white py-2 px-3 text-xs text-gray-800 dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                        @foreach ($this->bankAccounts as $ba)
                            <option value="{{ $ba->id }}">{{ $ba->account_code }} — {{ $ba->account_number }} ({{ $ba->currency_code }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" wire:click="runAutoMatch"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-purple-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-purple-700">
                        Tự Động Đối Soát (Auto-Match GL)
                    </button>
                    <button type="button" wire:click="openAddStatementModal"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-semibold text-white hover:bg-brand-600">
                        + Nhập Dòng Sao Kê
                    </button>
                </div>
            </div>

            <!-- Book vs Bank Balance Comparison -->
            @if ($this->bankReconciliation)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3">
                        <div class="text-xs text-gray-500">Số Dư Sổ Kế Toán (GL Book Balance - TK {{ $this->bankReconciliation['bank_account']->glAccount?->account_code }})</div>
                        <div class="mt-1 text-lg font-bold text-blue-600 dark:text-blue-400">
                            {{ number_format($this->bankReconciliation['book_balance'], 0, ',', '.') }} {{ $this->bankReconciliation['bank_account']->currency_code }}
                        </div>
                    </div>
                    <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3">
                        <div class="text-xs text-gray-500">Số Dư Sao Kê Ngân Hàng (Bank Statement Balance)</div>
                        <div class="mt-1 text-lg font-bold text-emerald-600 dark:text-emerald-400">
                            {{ number_format($this->bankReconciliation['statement_balance'], 0, ',', '.') }} {{ $this->bankReconciliation['bank_account']->currency_code }}
                        </div>
                    </div>
                    <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3">
                        <div class="text-xs text-gray-500">Chênh Lệch Chưa Đối Soát (Unreconciled Variance)</div>
                        <div class="mt-1 text-lg font-bold {{ abs($this->bankReconciliation['difference']) < 0.01 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                            {{ number_format($this->bankReconciliation['difference'], 0, ',', '.') }} {{ $this->bankReconciliation['bank_account']->currency_code }}
                        </div>
                    </div>
                </div>
            @endif

            <!-- Bank Statement Lines Table -->
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
                <div class="overflow-x-auto">
                    <table class="w-full text-start text-xs">
                        <thead class="border-b border-gray-200 bg-gray-50/50 dark:border-gray-800 dark:bg-white/2">
                            <tr>
                                <th class="px-4 py-3 text-start font-semibold">Ngày GD / Ref</th>
                                <th class="px-4 py-3 text-start font-semibold">Nội Dung Sao Kê Ngân Hàng</th>
                                <th class="px-4 py-3 text-end font-semibold">Ghi Có (Tiền Vào)</th>
                                <th class="px-4 py-3 text-end font-semibold">Ghi Nợ (Tiền Ra)</th>
                                <th class="px-4 py-3 text-start font-semibold">Khớp Bút Toán GL</th>
                                <th class="px-4 py-3 text-start font-semibold">Trạng Thái</th>
                                <th class="px-4 py-3 text-end font-semibold">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($this->statementLines as $line)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-white/2">
                                    <td class="px-4 py-3">
                                        <div class="font-bold text-gray-800 dark:text-white">{{ $line->transaction_ref }}</div>
                                        <div class="text-[10px] text-gray-500">{{ $line->statement_date->format('d/m/Y') }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-gray-800 dark:text-white">{{ $line->description }}</td>
                                    <td class="px-4 py-3 text-end font-semibold text-emerald-600 dark:text-emerald-400">
                                        {{ $line->credit_amount > 0 ? '+' . number_format((float) $line->credit_amount, 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-end font-semibold text-rose-600 dark:text-rose-400">
                                        {{ $line->debit_amount > 0 ? '-' . number_format((float) $line->debit_amount, 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        @if ($line->matchedJournalEntry)
                                            <span class="rounded bg-blue-50 px-2 py-0.5 text-[10px] font-bold text-blue-700 dark:bg-blue-500/10 dark:text-blue-300">
                                                {{ $line->matchedJournalEntry->entry_number }}
                                            </span>
                                        @else
                                            <span class="text-gray-400 text-[11px]">Chưa liên kết</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $line->status_badge['class'] }}">
                                            {{ $line->status_badge['label'] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-end">
                                        @if ($line->reconciliation_status === 'UNMATCHED')
                                            <button type="button" wire:click="manualMatch({{ $line->id }})"
                                                class="rounded-lg bg-emerald-600 px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-emerald-700">
                                                Khớp Thủ Công
                                            </button>
                                        @else
                                            <button type="button" wire:click="unmatchLine({{ $line->id }})"
                                                class="rounded-lg bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 px-2.5 py-1 text-[11px] font-semibold text-gray-600 dark:text-gray-300">
                                                Hủy Khớp
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">Chưa có dòng sao kê nào cho tài khoản ngân hàng này.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 1: ADD BANK STATEMENT LINE -->
    @if ($showAddStatementModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                <div class="flex items-center justify-between pb-4 border-b border-gray-100 dark:border-gray-800">
                    <h3 class="text-sm font-bold text-gray-800 dark:text-white">Nhập Giao Dịch Sao Kê Ngân Hàng</h3>
                    <button type="button" wire:click="closeAddStatementModal" class="text-gray-400 hover:text-gray-600">&times;</button>
                </div>

                <div class="mt-4 space-y-3">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Ngày Giao Dịch *</label>
                            <input type="date" wire:model="stmt_date" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Mã Tham Chiếu NH *</label>
                            <input type="text" wire:model="stmt_ref" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Loại Giao Dịch</label>
                            <select wire:model="stmt_direction" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                                <option value="CREDIT">Ghi Có — Tiền Vào (+)</option>
                                <option value="DEBIT">Ghi Nợ — Tiền Ra (-)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Số Tiền *</label>
                            <input type="number" step="1000" min="0" wire:model="stmt_amount" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Diễn Giải Giao Dịch *</label>
                        <input type="text" wire:model="stmt_description" placeholder="vd: Khách hàng thanh toán cước biển..." class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-2 border-t border-gray-100 pt-4 dark:border-gray-800">
                    <button type="button" wire:click="closeAddStatementModal" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 dark:border-gray-800 dark:text-gray-300">Hủy</button>
                    <button type="button" wire:click="saveStatementLine" class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-600">Lưu Dòng Sao Kê</button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 2: PRINTABLE STATUTORY FINANCIAL STATEMENTS (B01-DN & B02-DN) -->
    @if ($showPrintStatementsModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/70 p-4 backdrop-blur-sm">
            <div class="w-full max-w-5xl rounded-2xl bg-white p-8 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800 max-h-[92vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-4 border-b border-gray-200 dark:border-gray-800">
                    <h3 class="text-sm font-bold text-gray-800 dark:text-white">Bản In Bộ Báo Cáo Tài Chính Chuẩn Thông Tư 200 (B01-DN &amp; B02-DN)</h3>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="window.print()" class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white">In Báo Cáo</button>
                        <button type="button" wire:click="closePrintStatements" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 dark:border-gray-800 dark:text-gray-300">Đóng</button>
                    </div>
                </div>

                <div class="mt-6 border border-gray-200 p-8 rounded-xl bg-white text-gray-900 space-y-6">
                    <div class="flex justify-between border-b-2 border-gray-800 pb-4">
                        <div>
                            <div class="text-base font-black uppercase">CARGO FMS LOGISTICS VIETNAM CO., LTD</div>
                            <div class="text-xs text-gray-600">Tầng 8, Tòa Nhà Tân Cảng, TP. Hồ Chí Minh</div>
                        </div>
                        <div class="text-end text-xs">
                            <div class="font-bold">Mẫu số B01-DN &amp; B02-DN</div>
                            <div class="text-[10px] text-gray-500">(Ban hành theo Thông tư số 200/2014/TT-BTC)</div>
                        </div>
                    </div>

                    <div class="text-center">
                        <h2 class="text-lg font-black uppercase">BỘ BÁO CÁO TÀI CHÍNH TỔNG HỢP</h2>
                        <div class="text-xs font-semibold text-gray-600">OFFICIAL STATUTORY FINANCIAL STATEMENTS — {{ $this->incomeStatement['period_name'] }}</div>
                    </div>

                    <!-- Section 1: B02-DN -->
                    <div>
                        <h4 class="text-xs font-black uppercase mb-2">I. BÁO CÁO KẾT QUẢ HOẠT ĐỘNG KINH DOANH (MẪU B02-DN)</h4>
                        <table class="w-full text-xs border border-gray-300">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="border p-2 text-start w-16">Mã Số</th>
                                    <th class="border p-2 text-start">Chỉ Tiêu</th>
                                    <th class="border p-2 text-end w-44">Số Tiền (VND)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($this->incomeStatement['lines'] as $l)
                                    <tr class="{{ $l['highlight'] ? 'bg-gray-50 font-bold' : '' }}">
                                        <td class="border p-2">{{ $l['code'] }}</td>
                                        <td class="border p-2">{{ $l['title'] }}</td>
                                        <td class="border p-2 text-end">{{ number_format($l['amount'], 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Section 2: B01-DN -->
                    <div>
                        <h4 class="text-xs font-black uppercase mb-2">II. BẢNG CÂN ĐỐI KẾ TOÁN (MẪU B01-DN)</h4>
                        <div class="grid grid-cols-2 gap-4">
                            <table class="w-full text-xs border border-gray-300">
                                <thead class="bg-gray-100">
                                    <tr><th class="border p-2 text-start">TÀI SẢN</th><th class="border p-2 text-end">VND</th></tr>
                                </thead>
                                <tbody>
                                    @foreach ($this->balanceSheet['assets'] as $a)
                                        <tr><td class="border p-2">{{ $a['title'] }}</td><td class="border p-2 text-end">{{ number_format($a['amount'], 0, ',', '.') }}</td></tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-gray-100 font-bold">
                                    <tr><td class="border p-2">TỔNG TÀI SẢN</td><td class="border p-2 text-end">{{ number_format($this->balanceSheet['total_assets'], 0, ',', '.') }}</td></tr>
                                </tfoot>
                            </table>

                            <table class="w-full text-xs border border-gray-300">
                                <thead class="bg-gray-100">
                                    <tr><th class="border p-2 text-start">NGUỒN VỐN</th><th class="border p-2 text-end">VND</th></tr>
                                </thead>
                                <tbody>
                                    @foreach ($this->balanceSheet['liabilities'] as $li)
                                        <tr><td class="border p-2">{{ $li['title'] }}</td><td class="border p-2 text-end">{{ number_format($li['amount'], 0, ',', '.') }}</td></tr>
                                    @endforeach
                                    @foreach ($this->balanceSheet['equity'] as $eq)
                                        <tr><td class="border p-2">{{ $eq['title'] }}</td><td class="border p-2 text-end">{{ number_format($eq['amount'], 0, ',', '.') }}</td></tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-gray-100 font-bold">
                                    <tr><td class="border p-2">TỔNG NGUỒN VỐN</td><td class="border p-2 text-end">{{ number_format($this->balanceSheet['total_liabilities_and_equity'], 0, ',', '.') }}</td></tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4 pt-6 text-center text-xs">
                        <div><div class="font-bold">NGƯỜI LẬP BIỂU</div><div class="h-14"></div><div>(Ký, họ tên)</div></div>
                        <div><div class="font-bold">KẾ TOÁN TRƯỞNG</div><div class="h-14"></div><div>(Ký, họ tên)</div></div>
                        <div><div class="font-bold">TỔNG GIÁM ĐỐC</div><div class="h-14"></div><div>(Ký, đóng dấu)</div></div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
