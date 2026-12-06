<div class="space-y-6">
    <!-- Feedback Alerts -->
    @if ($feedbackMessage)
        <div class="flex items-center justify-between rounded-xl p-4 border {{ $feedbackType === 'success' ? 'bg-emerald-50 text-emerald-800 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-800' : 'bg-rose-50 text-rose-800 border-rose-200 dark:bg-rose-500/10 dark:text-rose-400 dark:border-rose-800' }}">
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

    <!-- 4 High-level Financial Accounting & GL KPI Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        <!-- Posted Journal Entries -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                </div>
                <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">
                    General Ledger
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Bút Toán Đã Ghi Sổ (Posted)</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                        {{ $this->kpis['posted_entries'] }} <span class="text-sm font-medium text-gray-500">bút toán</span>
                    </h3>
                    <span class="text-xs text-gray-500">{{ $this->kpis['draft_entries'] }} nháp</span>
                </div>
            </div>
        </div>

        <!-- Cash & Bank Balance (TK 111 / 112) -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                    TK 111 / 112
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Số Dư Quỹ & Ngân Hàng</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-xl font-bold text-emerald-600 dark:text-emerald-400">
                        {{ number_format($this->kpis['cash_and_bank'], 0, ',', '.') }}
                    </h3>
                    <span class="text-xs text-gray-500">VND</span>
                </div>
            </div>
        </div>

        <!-- Recorded Revenue (TK 511 / 515) -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-purple-50 text-purple-600 dark:bg-purple-500/10 dark:text-purple-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                </div>
                <span class="rounded-full bg-purple-50 px-2.5 py-0.5 text-xs font-semibold text-purple-700 dark:bg-purple-500/10 dark:text-purple-400">
                    TK 511 / 632
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Tổng Doanh Thu Sổ Cái</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-xl font-bold text-purple-600 dark:text-purple-400">
                        {{ number_format($this->kpis['total_revenue'], 0, ',', '.') }}
                    </h3>
                    <span class="text-xs text-gray-500">VND</span>
                </div>
            </div>
        </div>

        <!-- Double-Entry Balance Verification -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl {{ $this->kpis['is_balanced'] ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400' : 'bg-rose-50 text-rose-600 dark:bg-rose-500/10 dark:text-rose-400' }}">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $this->kpis['is_balanced'] ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400' : 'bg-rose-50 text-rose-700 dark:bg-rose-500/10 dark:text-rose-400' }}">
                    {{ $this->kpis['is_balanced'] ? 'Balanced 100%' : 'Imbalanced' }}
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Kiểm Tra Cân Đối Nợ / Có</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-xl font-bold {{ $this->kpis['is_balanced'] ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                        {{ $this->kpis['is_balanced'] ? 'Cân Bằng Chuẩn' : 'Lệch Số Dư' }}
                    </h3>
                    <span class="text-xs text-gray-500">VAS TT200</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Header Action Bar -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3">
        <div class="flex items-center gap-3">
            <div class="flex size-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400 font-bold text-sm">
                GL
            </div>
            <div>
                <h2 class="text-sm font-bold text-gray-800 dark:text-white">
                    Kế Toán Tổng Hợp, Hệ Thống Tài Khoản (TT200) & Sổ Cái (General Ledger)
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Tự động định khoản bút toán kép (Nợ/Có) từ chứng từ AR/AP/Thu-Chi, lập Bảng cân đối số phát sinh và khóa sổ kỳ kế toán.
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" wire:click="openCreateJournalModal"
                class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-4 py-2.5 text-xs font-semibold text-white shadow-theme-xs hover:bg-brand-600 transition-colors">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                Lập Phiếu Kế Toán
            </button>
            <button type="button" wire:click="syncOperationalDocuments"
                class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-semibold text-white shadow-theme-xs hover:bg-emerald-700 transition-colors">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                Đồng Bộ AR/AP Vào Sổ Cái
            </button>
            <button type="button" wire:click="openPrintTrialBalance"
                class="inline-flex items-center gap-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700 dark:text-gray-300 px-4 py-2.5 text-xs font-semibold transition-colors">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                In Cân Đối Phát Sinh
            </button>
        </div>
    </div>

    <!-- Navigation Tab Bar -->
    <div class="flex border-b border-gray-200 dark:border-gray-800 overflow-x-auto">
        <button type="button" wire:click="setTab('JOURNALS')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'JOURNALS' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Sổ Nhật Ký Chung (General Journal)
        </button>
        <button type="button" wire:click="setTab('TRIAL_BALANCE')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'TRIAL_BALANCE' ? 'border-emerald-600 text-emerald-600 dark:text-emerald-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Bảng Cân Đối Số Phát Sinh (Trial Balance)
        </button>
        <button type="button" wire:click="setTab('COA')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'COA' ? 'border-purple-600 text-purple-600 dark:text-purple-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Hệ Thống Tài Khoản (Chart of Accounts - TT200)
        </button>
        <button type="button" wire:click="setTab('PERIODS')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'PERIODS' ? 'border-amber-600 text-amber-600 dark:text-amber-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Kỳ Kế Toán & Khóa Sổ (Fiscal Periods)
        </button>
    </div>

    <!-- TAB 1: GENERAL JOURNAL -->
    @if ($activeTab === 'JOURNALS')
        <div class="space-y-4">
            <!-- Filter Bar -->
            <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <div class="relative min-w-[280px]">
                        <span class="absolute inset-y-0 start-0 flex items-center ps-3 text-gray-400">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        </span>
                        <input type="text" wire:model.live.debounce.300ms="searchKeyword" wire:keydown.enter.prevent="$set('searchKeyword', $event.target.value)"
                            placeholder="Tìm số phiếu JE, số tham chiếu, diễn giải..."
                            class="w-full rounded-xl border border-gray-200 bg-white py-2 ps-9 pe-4 text-xs text-gray-800 placeholder-gray-400 focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white" />
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <select wire:model.live="filterEntryType"
                            class="rounded-xl border border-gray-200 bg-white py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                            <option value="ALL">Tất cả loại chứng từ</option>
                            <option value="MANUAL">Phiếu Kế Toán Tổng Hợp</option>
                            <option value="AR_INVOICE">Hóa Đơn Bán Hàng (AR)</option>
                            <option value="AP_BILL">Hóa Đơn Chi Phí (AP)</option>
                            <option value="CASH_RECEIPT">Thu Tiền Khách Hàng</option>
                            <option value="BANK_PAYMENT">Chi Tiền / UNC</option>
                            <option value="REVERSAL">Bút Toán Đảo</option>
                        </select>

                        <select wire:model.live="filterStatus"
                            class="rounded-xl border border-gray-200 bg-white py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                            <option value="ALL">Tất cả trạng thái</option>
                            <option value="POSTED">Đã Ghi Sổ (Posted)</option>
                            <option value="DRAFT">Nháp (Draft)</option>
                            <option value="REVERSED">Đã Đảo (Reversed)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Journal Entries Table -->
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
                <div class="overflow-x-auto">
                    <table class="w-full text-start text-xs">
                        <thead class="border-b border-gray-200 bg-gray-50/50 dark:border-gray-800 dark:bg-white/2">
                            <tr>
                                <th class="px-4 py-3.5 text-start font-semibold text-gray-600 dark:text-gray-300">Số Phiếu / Ngày</th>
                                <th class="px-4 py-3.5 text-start font-semibold text-gray-600 dark:text-gray-300">Loại / Tham Chiếu</th>
                                <th class="px-4 py-3.5 text-start font-semibold text-gray-600 dark:text-gray-300">Diễn Giải & Định Khoản (Nợ / Có)</th>
                                <th class="px-4 py-3.5 text-end font-semibold text-gray-600 dark:text-gray-300">Tổng Phát Sinh Nợ</th>
                                <th class="px-4 py-3.5 text-end font-semibold text-gray-600 dark:text-gray-300">Tổng Phát Sinh Có</th>
                                <th class="px-4 py-3.5 text-start font-semibold text-gray-600 dark:text-gray-300">Trạng Thái</th>
                                <th class="px-4 py-3.5 text-end font-semibold text-gray-600 dark:text-gray-300">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($this->journalEntries as $entry)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-white/2 transition-colors">
                                    <td class="px-4 py-3.5">
                                        <div class="font-bold text-gray-800 dark:text-white">{{ $entry->entry_number }}</div>
                                        <div class="text-[10px] text-gray-500">{{ $entry->entry_date->format('d/m/Y') }}</div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="font-semibold text-brand-600 dark:text-brand-400">{{ $entry->entry_type_label }}</div>
                                        <div class="text-[10px] text-gray-500">Ref: {{ $entry->reference_no ?: 'N/A' }}</div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="font-medium text-gray-800 dark:text-white">{{ $entry->description }}</div>
                                        <div class="mt-1 flex flex-wrap gap-1">
                                            @foreach ($entry->lines as $line)
                                                <span class="inline-flex items-center rounded px-1.5 py-0.5 text-[10px] font-medium {{ $line->debit_amount > 0 ? 'bg-blue-50 text-blue-700 dark:bg-blue-500/10 dark:text-blue-300' : 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300' }}">
                                                    {{ $line->debit_amount > 0 ? 'Nợ' : 'Có' }} {{ $line->glAccount?->account_code }}: {{ number_format((float) ($line->debit_amount > 0 ? $line->debit_amount : $line->credit_amount), 0, ',', '.') }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 text-end font-bold text-gray-800 dark:text-white">
                                        {{ number_format((float) $entry->total_debit, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3.5 text-end font-bold text-gray-800 dark:text-white">
                                        {{ number_format((float) $entry->total_credit, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $entry->status_badge['class'] }}">
                                            {{ $entry->status_badge['label'] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 text-end">
                                        <div class="flex items-center justify-end gap-1.5">
                                            @if ($entry->status === 'DRAFT')
                                                <button type="button" wire:click="postDraftEntry({{ $entry->id }})"
                                                    class="rounded-lg bg-emerald-600 px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-emerald-700">
                                                    Ghi Sổ
                                                </button>
                                            @endif
                                            @if ($entry->status === 'POSTED' && $entry->entry_type !== 'REVERSAL')
                                                <button type="button" wire:click="reverseEntry({{ $entry->id }})"
                                                    class="rounded-lg bg-rose-50 px-2.5 py-1 text-[11px] font-semibold text-rose-700 hover:bg-rose-100 dark:bg-rose-500/10 dark:text-rose-300">
                                                    Đảo Bút Toán
                                                </button>
                                            @endif
                                            <button type="button" wire:click="openPrintVoucher({{ $entry->id }})"
                                                class="rounded-lg p-1.5 text-blue-500 hover:bg-blue-50 dark:hover:bg-blue-500/10"
                                                title="In Phiếu Kế Toán Tổng Hợp">
                                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                        Chưa có bút toán kế toán nào phù hợp với điều kiện lọc.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($this->journalEntries->hasPages())
                    <div class="border-t border-gray-100 p-4 dark:border-gray-800">
                        {{ $this->journalEntries->links() }}
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- TAB 2: TRIAL BALANCE -->
    @if ($activeTab === 'TRIAL_BALANCE')
        <div class="space-y-4">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between pb-4 border-b border-gray-100 dark:border-gray-800">
                    <div>
                        <h3 class="text-sm font-bold text-gray-800 dark:text-white">
                            Bảng Cân Đối Số Phát Sinh Tài Khoản (Trial Balance — Mẫu S06-DN / TT200)
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Kỳ báo cáo: <span class="font-semibold text-gray-800 dark:text-white">{{ $this->trialBalance['period_name'] }}</span>. Bấm vào mã tài khoản để xem Sổ Chi Tiết Tài Khoản.
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <select wire:model.live="selectedPeriodCode"
                            class="rounded-xl border border-gray-200 bg-white py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                            <option value="">Toàn bộ năm tài chính</option>
                            @foreach ($this->fiscalPeriods as $fp)
                                <option value="{{ $fp->period_code }}">{{ $fp->period_code }} - {{ $fp->period_name }}</option>
                            @endforeach
                        </select>
                        <button type="button" wire:click="openPrintTrialBalance"
                            class="rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-semibold text-white hover:bg-brand-600">
                            In Báo Cáo
                        </button>
                    </div>
                </div>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-start text-xs">
                        <thead class="border-b border-gray-200 bg-gray-50/50 dark:border-gray-800 dark:bg-white/2">
                            <tr>
                                <th class="px-4 py-3 text-start font-semibold text-gray-600 dark:text-gray-300">Số Hiệu TK</th>
                                <th class="px-4 py-3 text-start font-semibold text-gray-600 dark:text-gray-300">Tên Tài Khoản</th>
                                <th class="px-4 py-3 text-end font-semibold text-gray-600 dark:text-gray-300">Phát Sinh Nợ</th>
                                <th class="px-4 py-3 text-end font-semibold text-gray-600 dark:text-gray-300">Phát Sinh Có</th>
                                <th class="px-4 py-3 text-end font-semibold text-gray-600 dark:text-gray-300">Số Dư Cuối Nợ</th>
                                <th class="px-4 py-3 text-end font-semibold text-gray-600 dark:text-gray-300">Số Dư Cuối Có</th>
                                <th class="px-4 py-3 text-end font-semibold text-gray-600 dark:text-gray-300">Sổ Cái</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($this->trialBalance['rows'] as $row)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-white/2 transition-colors">
                                    <td class="px-4 py-3 font-bold text-brand-600 dark:text-brand-400">
                                        {{ $row['account_code'] }}
                                    </td>
                                    <td class="px-4 py-3 font-medium text-gray-800 dark:text-white">
                                        {{ $row['account_name'] }}
                                    </td>
                                    <td class="px-4 py-3 text-end text-gray-700 dark:text-gray-300">
                                        {{ number_format($row['period_debit'], 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-end text-gray-700 dark:text-gray-300">
                                        {{ number_format($row['period_credit'], 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-end font-semibold text-blue-700 dark:text-blue-400">
                                        {{ $row['closing_debit'] > 0 ? number_format($row['closing_debit'], 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-end font-semibold text-emerald-700 dark:text-emerald-400">
                                        {{ $row['closing_credit'] > 0 ? number_format($row['closing_credit'], 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-end">
                                        <button type="button" wire:click="openAccountLedger({{ $row['account_id'] }})"
                                            class="rounded-lg bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 px-2.5 py-1 text-[11px] font-semibold text-gray-700 dark:text-gray-300">
                                            Xem Sổ TK
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                        Không có số liệu phát sinh trong kỳ kế toán đã chọn.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="border-t-2 border-gray-300 bg-gray-50 font-bold dark:border-gray-700 dark:bg-white/5">
                            <tr>
                                <td colspan="2" class="px-4 py-3 text-gray-800 dark:text-white uppercase">
                                    Tổng Cộng Cân Đối (Grand Totals)
                                </td>
                                <td class="px-4 py-3 text-end text-gray-900 dark:text-white">
                                    {{ number_format($this->trialBalance['totals']['period_debit'], 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-end text-gray-900 dark:text-white">
                                    {{ number_format($this->trialBalance['totals']['period_credit'], 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-end text-blue-700 dark:text-blue-400">
                                    {{ number_format($this->trialBalance['totals']['closing_debit'], 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-end text-emerald-700 dark:text-emerald-400">
                                    {{ number_format($this->trialBalance['totals']['closing_credit'], 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <span class="rounded-full px-2 py-0.5 text-[10px] {{ $this->trialBalance['is_balanced'] ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                        {{ $this->trialBalance['is_balanced'] ? 'CÂN BẰNG' : 'LỆCH' }}
                                    </span>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- TAB 3: CHART OF ACCOUNTS (TT200) -->
    @if ($activeTab === 'COA')
        <div class="space-y-4">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
                <div class="flex items-center justify-between pb-4 border-b border-gray-100 dark:border-gray-800">
                    <div>
                        <h3 class="text-sm font-bold text-gray-800 dark:text-white">
                            Hệ Thống Tài Khoản Kế Toán Doanh Nghiệp (VAS Thông Tư 200/2014/TT-BTC)
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Danh mục tài khoản kế toán chuẩn ngành Giao nhận Vận tải Quốc tế & Logistics.
                        </p>
                    </div>
                    <button type="button" wire:click="openCreateAccountModal"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-purple-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-purple-700">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        Thêm Tài Khoản Mới
                    </button>
                </div>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-start text-xs">
                        <thead class="border-b border-gray-200 bg-gray-50/50 dark:border-gray-800 dark:bg-white/2">
                            <tr>
                                <th class="px-4 py-3 text-start font-semibold text-gray-600 dark:text-gray-300">Số Hiệu TK</th>
                                <th class="px-4 py-3 text-start font-semibold text-gray-600 dark:text-gray-300">Tên Tài Khoản (VN / EN)</th>
                                <th class="px-4 py-3 text-start font-semibold text-gray-600 dark:text-gray-300">Phân Loại</th>
                                <th class="px-4 py-3 text-start font-semibold text-gray-600 dark:text-gray-300">Tính Chất Số Dư</th>
                                <th class="px-4 py-3 text-start font-semibold text-gray-600 dark:text-gray-300">Cho Phép Hạch Toán</th>
                                <th class="px-4 py-3 text-end font-semibold text-gray-600 dark:text-gray-300">Chi Tiết</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @foreach ($this->chartOfAccounts as $acc)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-white/2 transition-colors {{ !$acc->is_postable ? 'bg-gray-50/60 dark:bg-white/2 font-semibold' : '' }}">
                                    <td class="px-4 py-3 font-bold text-gray-800 dark:text-white {{ $acc->level > 1 ? 'ps-8' : '' }}">
                                        {{ $acc->account_code }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="text-gray-800 dark:text-white">{{ $acc->account_name }}</div>
                                        @if ($acc->account_name_en)
                                            <div class="text-[10px] text-gray-500">{{ $acc->account_name_en }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $acc->type_badge['class'] }}">
                                            {{ $acc->type_badge['label'] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-gray-600 dark:text-gray-300">
                                        {{ $acc->normal_balance === 'DEBIT' ? 'Dư Nợ (Debit)' : 'Dư Có (Credit)' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        @if ($acc->is_postable)
                                            <span class="text-emerald-600 dark:text-emerald-400 font-semibold">Hạch toán chi tiết</span>
                                        @else
                                            <span class="text-gray-400">TK Tổng hợp (Nhóm)</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-end">
                                        @if ($acc->is_postable)
                                            <button type="button" wire:click="openAccountLedger({{ $acc->id }})"
                                                class="rounded-lg bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 px-2.5 py-1 text-[11px] font-semibold text-gray-700 dark:text-gray-300">
                                                Sổ Chi Tiết
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- TAB 4: FISCAL PERIODS -->
    @if ($activeTab === 'PERIODS')
        <div class="space-y-4">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
                <div class="pb-4 border-b border-gray-100 dark:border-gray-800">
                    <h3 class="text-sm font-bold text-gray-800 dark:text-white">
                        Quản Lý Kỳ Kế Toán & Kiểm Soát Khóa Sổ (Fiscal Periods Lock/Close)
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        Khóa sổ kỳ tài chính ngăn chặn việc chỉnh sửa hoặc phát sinh bút toán hồi tố sau khi hoàn thành báo cáo thuế & quyết toán.
                    </p>
                </div>

                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($this->fiscalPeriods as $fp)
                        <div class="rounded-xl border border-gray-200 dark:border-gray-800 p-4 flex flex-col justify-between gap-3 bg-white dark:bg-white/2">
                            <div class="flex items-start justify-between">
                                <div>
                                    <div class="text-sm font-bold text-gray-800 dark:text-white">{{ $fp->period_code }}</div>
                                    <div class="text-xs text-gray-500">{{ $fp->period_name }}</div>
                                    <div class="text-[10px] text-gray-400 mt-1">
                                        {{ $fp->start_date->format('d/m/Y') }} &rarr; {{ $fp->end_date->format('d/m/Y') }}
                                    </div>
                                </div>
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $fp->status_badge['class'] }}">
                                    {{ $fp->status_badge['label'] }}
                                </span>
                            </div>

                            <div class="flex items-center justify-end gap-1.5 pt-2 border-t border-gray-100 dark:border-gray-800">
                                @if ($fp->status !== 'OPEN')
                                    <button type="button" wire:click="updatePeriodStatus({{ $fp->id }}, 'OPEN')"
                                        class="rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300 px-2.5 py-1 text-[11px] font-semibold">
                                        Mở Kỳ
                                    </button>
                                @endif
                                @if ($fp->status === 'OPEN')
                                    <button type="button" wire:click="updatePeriodStatus({{ $fp->id }}, 'LOCKED')"
                                        class="rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300 px-2.5 py-1 text-[11px] font-semibold">
                                        Tạm Khóa
                                    </button>
                                    <button type="button" wire:click="updatePeriodStatus({{ $fp->id }}, 'CLOSED')"
                                        class="rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300 px-2.5 py-1 text-[11px] font-semibold">
                                        Khóa Sổ
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 1: CREATE MANUAL JOURNAL ENTRY -->
    @if ($showCreateJournalModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-4xl rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800 max-h-[92vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-4 border-b border-gray-100 dark:border-gray-800">
                    <div>
                        <h3 class="text-sm font-bold text-gray-800 dark:text-white">
                            Lập Phiếu Kế Toán Tổng Hợp (Double-Entry Journal Entry)
                        </h3>
                        <p class="text-xs text-gray-500">Tổng phát sinh Nợ bắt buộc phải cân bằng tuyệt đối với Tổng phát sinh Có.</p>
                    </div>
                    <button type="button" wire:click="closeCreateJournalModal" class="text-gray-400 hover:text-gray-600">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <div class="mt-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Ngày Hạch Toán *</label>
                            <input type="date" wire:model="je_entry_date" class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Loại Chứng Từ</label>
                            <select wire:model="je_entry_type" class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                                <option value="MANUAL">Phiếu Kế Toán Tổng Hợp</option>
                                <option value="FX_REVALUATION">Đánh Giá Chênh Lệch Tỷ Giá</option>
                                <option value="CLOSING">Kết Chuyển Cuối Kỳ</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Số Tham Chiếu (Ref No)</label>
                            <input type="text" wire:model="je_reference_no" placeholder="vd: PKT-2026-01" class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Diễn Giải Chung *</label>
                        <input type="text" wire:model="je_description" placeholder="vd: Phân bổ chi phí quản lý và phí ngân hàng tháng 12..."
                            class="mt-1 w-full rounded-xl border border-gray-200 bg-white p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        @error('je_description') <span class="text-[10px] text-rose-500">{{ $message }}</span> @enderror
                    </div>

                    <!-- Lines Builder -->
                    <div class="rounded-xl border border-gray-200 dark:border-gray-800 p-3 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-gray-700 dark:text-gray-300">Chi Tiết Định Khoản Nợ / Có</span>
                            <button type="button" wire:click="addJournalLine" class="rounded-lg bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-300 px-2.5 py-1 text-[11px] font-semibold">
                                + Thêm Dòng
                            </button>
                        </div>

                        <div class="space-y-2">
                            @foreach ($je_lines as $idx => $line)
                                <div class="grid grid-cols-12 gap-2 items-center">
                                    <div class="col-span-4">
                                        <select wire:model.live="je_lines.{{ $idx }}.gl_account_id" class="w-full rounded-lg border border-gray-200 bg-white p-1.5 text-xs dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                            @foreach ($this->postableAccounts as $acc)
                                                <option value="{{ $acc->id }}">{{ $acc->account_code }} - {{ $acc->account_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-span-3">
                                        <input type="text" wire:model="je_lines.{{ $idx }}.description" placeholder="Diễn giải dòng..."
                                            class="w-full rounded-lg border border-gray-200 bg-white p-1.5 text-xs dark:border-gray-700 dark:bg-gray-800 dark:text-white" />
                                    </div>
                                    <div class="col-span-2">
                                        <input type="number" step="1000" min="0" wire:model.live="je_lines.{{ $idx }}.debit_amount" placeholder="Nợ (Debit)"
                                            class="w-full rounded-lg border border-gray-200 bg-white p-1.5 text-end text-xs dark:border-gray-700 dark:bg-gray-800 dark:text-white" />
                                    </div>
                                    <div class="col-span-2">
                                        <input type="number" step="1000" min="0" wire:model.live="je_lines.{{ $idx }}.credit_amount" placeholder="Có (Credit)"
                                            class="w-full rounded-lg border border-gray-200 bg-white p-1.5 text-end text-xs dark:border-gray-700 dark:bg-gray-800 dark:text-white" />
                                    </div>
                                    <div class="col-span-1 text-end">
                                        @if (count($je_lines) > 2)
                                            <button type="button" wire:click="removeJournalLine({{ $idx }})" class="text-rose-500 hover:text-rose-700 p-1">
                                                &times;
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Live Balance Summary -->
                        <div class="mt-3 flex items-center justify-between rounded-lg p-3 text-xs font-bold {{ $this->draftLineTotals['balanced'] ? 'bg-emerald-50 text-emerald-800 dark:bg-emerald-500/10 dark:text-emerald-300' : 'bg-amber-50 text-amber-800 dark:bg-amber-500/10 dark:text-amber-300' }}">
                            <span>Tổng Nợ: {{ number_format($this->draftLineTotals['debit'], 0, ',', '.') }} VND</span>
                            <span>Tổng Có: {{ number_format($this->draftLineTotals['credit'], 0, ',', '.') }} VND</span>
                            <span>Chênh lệch: {{ number_format($this->draftLineTotals['diff'], 0, ',', '.') }} VND</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" id="je_auto_post" wire:model="je_auto_post" class="rounded border-gray-300 text-brand-500" />
                        <label for="je_auto_post" class="text-xs text-gray-700 dark:text-gray-300 cursor-pointer">
                            Ghi sổ cái ngay lập tức (Post immediately to General Ledger)
                        </label>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-2 border-t border-gray-100 pt-4 dark:border-gray-800">
                    <button type="button" wire:click="closeCreateJournalModal" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 dark:border-gray-800 dark:text-gray-300">
                        Hủy Bỏ
                    </button>
                    <button type="button" wire:click="saveJournalEntry" class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-600">
                        Lưu & Hạch Toán
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 2: CREATE GL ACCOUNT -->
    @if ($showCreateAccountModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                <div class="flex items-center justify-between pb-4 border-b border-gray-100 dark:border-gray-800">
                    <h3 class="text-sm font-bold text-gray-800 dark:text-white">Thêm Tài Khoản Kế Toán (Chart of Accounts)</h3>
                    <button type="button" wire:click="closeCreateAccountModal" class="text-gray-400 hover:text-gray-600">&times;</button>
                </div>

                <div class="mt-4 space-y-3">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Số Hiệu Tài Khoản *</label>
                            <input type="text" wire:model="acc_code" placeholder="vd: 6428" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Loại Tài Khoản</label>
                            <select wire:model="acc_type" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                                <option value="ASSET">Tài Sản (Asset)</option>
                                <option value="LIABILITY">Nợ Phải Trả (Liability)</option>
                                <option value="EQUITY">Vốn Chủ Sở Hữu (Equity)</option>
                                <option value="REVENUE">Doanh Thu (Revenue)</option>
                                <option value="EXPENSE">Chi Phí (Expense)</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Tên Tài Khoản (Tiếng Việt) *</label>
                        <input type="text" wire:model="acc_name" placeholder="vd: Chi phí dịch vụ mua ngoài khác" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Tên Tiếng Anh</label>
                            <input type="text" wire:model="acc_name_en" placeholder="Other External Services" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Tính Chất Số Dư</label>
                            <select wire:model="acc_normal_balance" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                                <option value="DEBIT">Dư Nợ (Debit)</option>
                                <option value="CREDIT">Dư Có (Credit)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-2 border-t border-gray-100 pt-4 dark:border-gray-800">
                    <button type="button" wire:click="closeCreateAccountModal" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 dark:border-gray-800 dark:text-gray-300">Hủy</button>
                    <button type="button" wire:click="saveAccount" class="rounded-xl bg-purple-600 px-4 py-2 text-xs font-semibold text-white hover:bg-purple-700">Lưu Tài Khoản</button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 3: ACCOUNT LEDGER DETAIL -->
    @if ($showAccountLedgerModal && $this->selectedAccountLedger)
        <div class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-4xl rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-4 border-b border-gray-100 dark:border-gray-800">
                    <div>
                        <h3 class="text-sm font-bold text-gray-800 dark:text-white">
                            Sổ Chi Tiết Tài Khoản: {{ $this->selectedAccountLedger['account']->account_code }} — {{ $this->selectedAccountLedger['account']->account_name }}
                        </h3>
                        <p class="text-xs text-gray-500">Số dư cuối kỳ: <strong class="text-brand-600">{{ number_format($this->selectedAccountLedger['ending_balance'], 0, ',', '.') }} VND</strong></p>
                    </div>
                    <button type="button" wire:click="closeAccountLedger" class="text-gray-400 hover:text-gray-600">&times;</button>
                </div>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-start text-xs">
                        <thead class="border-b border-gray-200 bg-gray-50 dark:border-gray-800 dark:bg-white/2">
                            <tr>
                                <th class="px-3 py-2.5 text-start font-semibold">Ngày</th>
                                <th class="px-3 py-2.5 text-start font-semibold">Số Phiếu</th>
                                <th class="px-3 py-2.5 text-start font-semibold">Diễn Giải</th>
                                <th class="px-3 py-2.5 text-end font-semibold">Phát Sinh Nợ</th>
                                <th class="px-3 py-2.5 text-end font-semibold">Phát Sinh Có</th>
                                <th class="px-3 py-2.5 text-end font-semibold">Số Dư Lũy Kế</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($this->selectedAccountLedger['entries'] as $row)
                                <tr>
                                    <td class="px-3 py-2">{{ $row['entry_date'] }}</td>
                                    <td class="px-3 py-2 font-bold">{{ $row['entry_number'] }}</td>
                                    <td class="px-3 py-2">{{ $row['description'] }}</td>
                                    <td class="px-3 py-2 text-end">{{ $row['debit_amount'] > 0 ? number_format($row['debit_amount'], 0, ',', '.') : '-' }}</td>
                                    <td class="px-3 py-2 text-end">{{ $row['credit_amount'] > 0 ? number_format($row['credit_amount'], 0, ',', '.') : '-' }}</td>
                                    <td class="px-3 py-2 text-end font-bold text-gray-800 dark:text-white">{{ number_format($row['running_balance'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-3 py-6 text-center text-gray-500">Chưa có giao dịch phát sinh trên tài khoản này.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 4: PRINTABLE GENERAL JOURNAL VOUCHER (PHIẾU KẾ TOÁN TỔNG HỢP) -->
    @if ($showPrintVoucherModal && $this->selectedEntry)
        <div class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/70 p-4 backdrop-blur-sm">
            <div class="w-full max-w-4xl rounded-2xl bg-white p-8 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800 max-h-[92vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-4 border-b border-gray-200 dark:border-gray-800">
                    <h3 class="text-sm font-bold text-gray-800 dark:text-white">Bản In Phiếu Kế Toán Tổng Hợp (General Journal Voucher)</h3>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="window.print()" class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white">In Phiếu</button>
                        <button type="button" wire:click="closePrintVoucher" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 dark:border-gray-800 dark:text-gray-300">Đóng</button>
                    </div>
                </div>

                <div class="mt-6 border border-gray-200 p-8 rounded-xl bg-white text-gray-900 space-y-6">
                    <div class="flex justify-between border-b-2 border-gray-800 pb-4">
                        <div>
                            <div class="text-base font-black uppercase">CARGO FMS LOGISTICS VIETNAM CO., LTD</div>
                            <div class="text-xs text-gray-600">Phòng Tài Chính Kế Toán Tổng Hợp (Finance & GL Dept)</div>
                        </div>
                        <div class="text-end text-xs">
                            <div class="font-bold">Mẫu số: 01-PKT / TT200</div>
                            <div class="text-brand-600 font-bold">Số phiếu: {{ $this->selectedEntry->entry_number }}</div>
                            <div>Ngày: {{ $this->selectedEntry->entry_date->format('d/m/Y') }}</div>
                        </div>
                    </div>

                    <div class="text-center">
                        <h2 class="text-lg font-black uppercase">PHIẾU KẾ TOÁN TỔNG HỢP</h2>
                        <div class="text-xs font-semibold text-gray-500 uppercase">OFFICIAL GENERAL JOURNAL VOUCHER</div>
                    </div>

                    <div class="text-xs space-y-1">
                        <div><strong>Diễn giải:</strong> {{ $this->selectedEntry->description }}</div>
                        <div><strong>Chứng từ tham chiếu:</strong> {{ $this->selectedEntry->reference_no ?: 'N/A' }} | <strong>Loại:</strong> {{ $this->selectedEntry->entry_type_label }}</div>
                    </div>

                    <table class="w-full text-xs border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border p-2 text-start">Tài Khoản</th>
                                <th class="border p-2 text-start">Tên Tài Khoản</th>
                                <th class="border p-2 text-start">Nội Dung Chi Tiết</th>
                                <th class="border p-2 text-end">Phát Sinh Nợ (VND)</th>
                                <th class="border p-2 text-end">Phát Sinh Có (VND)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($this->selectedEntry->lines as $line)
                                <tr>
                                    <td class="border p-2 font-bold">{{ $line->glAccount?->account_code }}</td>
                                    <td class="border p-2">{{ $line->glAccount?->account_name }}</td>
                                    <td class="border p-2">{{ $line->description }}</td>
                                    <td class="border p-2 text-end">{{ $line->debit_amount > 0 ? number_format((float) $line->debit_amount, 0, ',', '.') : '' }}</td>
                                    <td class="border p-2 text-end">{{ $line->credit_amount > 0 ? number_format((float) $line->credit_amount, 0, ',', '.') : '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50 font-bold">
                            <tr>
                                <td colspan="3" class="border p-2 text-end uppercase">Tổng Cộng (Total)</td>
                                <td class="border p-2 text-end">{{ number_format((float) $this->selectedEntry->total_debit, 0, ',', '.') }}</td>
                                <td class="border p-2 text-end">{{ number_format((float) $this->selectedEntry->total_credit, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>

                    <div class="grid grid-cols-3 gap-4 pt-6 text-center text-xs">
                        <div><div class="font-bold">NGƯỜI LẬP PHIẾU</div><div class="h-14"></div><div>(Ký, họ tên)</div></div>
                        <div><div class="font-bold">KẾ TOÁN TRƯỞNG</div><div class="h-14"></div><div>(Ký, họ tên)</div></div>
                        <div><div class="font-bold">GIÁM ĐỐC TÀI CHÍNH</div><div class="h-14"></div><div>(Ký, đóng dấu)</div></div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 5: PRINTABLE TRIAL BALANCE REPORT (BẢNG CÂN ĐỐI SỐ PHÁT SINH - MẪU S06-DN) -->
    @if ($showPrintTrialBalanceModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/70 p-4 backdrop-blur-sm">
            <div class="w-full max-w-5xl rounded-2xl bg-white p-8 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800 max-h-[92vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-4 border-b border-gray-200 dark:border-gray-800">
                    <h3 class="text-sm font-bold text-gray-800 dark:text-white">Bản In Bảng Cân Đối Số Phát Sinh (Trial Balance - Mẫu S06-DN)</h3>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="window.print()" class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white">In Báo Cáo</button>
                        <button type="button" wire:click="closePrintTrialBalance" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 dark:border-gray-800 dark:text-gray-300">Đóng</button>
                    </div>
                </div>

                <div class="mt-6 border border-gray-200 p-8 rounded-xl bg-white text-gray-900 space-y-6">
                    <div class="flex justify-between border-b-2 border-gray-800 pb-4">
                        <div>
                            <div class="text-base font-black uppercase">CARGO FMS LOGISTICS VIETNAM CO., LTD</div>
                            <div class="text-xs text-gray-600">Địa chỉ: Tầng 8, Tòa Nhà Tân Cảng, TP. Hồ Chí Minh</div>
                        </div>
                        <div class="text-end text-xs">
                            <div class="font-bold">Mẫu số S06-DN</div>
                            <div class="text-[10px] text-gray-500">(Ban hành theo Thông tư số 200/2014/TT-BTC)</div>
                        </div>
                    </div>

                    <div class="text-center">
                        <h2 class="text-lg font-black uppercase">BẢNG CÂN ĐỐI SỐ PHÁT SINH TÀI KHOẢN</h2>
                        <div class="text-xs font-semibold text-gray-600">OFFICIAL GENERAL LEDGER TRIAL BALANCE — {{ $this->trialBalance['period_name'] }}</div>
                        <div class="text-[11px] text-gray-500">Đơn vị tính: VND</div>
                    </div>

                    <table class="w-full text-xs border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border p-2 text-start">Số Hiệu TK</th>
                                <th class="border p-2 text-start">Tên Tài Khoản</th>
                                <th class="border p-2 text-end">Phát Sinh Nợ</th>
                                <th class="border p-2 text-end">Phát Sinh Có</th>
                                <th class="border p-2 text-end">Số Dư Cuối Nợ</th>
                                <th class="border p-2 text-end">Số Dư Cuối Có</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($this->trialBalance['rows'] as $row)
                                <tr>
                                    <td class="border p-2 font-bold">{{ $row['account_code'] }}</td>
                                    <td class="border p-2">{{ $row['account_name'] }}</td>
                                    <td class="border p-2 text-end">{{ number_format($row['period_debit'], 0, ',', '.') }}</td>
                                    <td class="border p-2 text-end">{{ number_format($row['period_credit'], 0, ',', '.') }}</td>
                                    <td class="border p-2 text-end">{{ $row['closing_debit'] > 0 ? number_format($row['closing_debit'], 0, ',', '.') : '' }}</td>
                                    <td class="border p-2 text-end">{{ $row['closing_credit'] > 0 ? number_format($row['closing_credit'], 0, ',', '.') : '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-100 font-bold">
                            <tr>
                                <td colspan="2" class="border p-2 uppercase">Tổng Cộng (Total)</td>
                                <td class="border p-2 text-end">{{ number_format($this->trialBalance['totals']['period_debit'], 0, ',', '.') }}</td>
                                <td class="border p-2 text-end">{{ number_format($this->trialBalance['totals']['period_credit'], 0, ',', '.') }}</td>
                                <td class="border p-2 text-end">{{ number_format($this->trialBalance['totals']['closing_debit'], 0, ',', '.') }}</td>
                                <td class="border p-2 text-end">{{ number_format($this->trialBalance['totals']['closing_credit'], 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>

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
