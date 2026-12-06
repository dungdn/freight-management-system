<div class="space-y-6">
    <!-- Notification Toast / Alerts -->
    @if ($feedbackMessage)
        <div class="flex items-center justify-between gap-3 rounded-xl border p-4 text-sm {{ $feedbackType === 'success' ? 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900/50 dark:bg-emerald-950/20 dark:text-emerald-300' : 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900/50 dark:bg-rose-950/20 dark:text-rose-300' }}">
            <div class="flex items-center gap-3">
                @if ($feedbackType === 'success')
                    <svg class="size-5 shrink-0 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                @else
                    <svg class="size-5 shrink-0 text-rose-600 dark:text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                @endif
                <span class="font-medium">{{ $feedbackMessage }}</span>
            </div>
            <button type="button" wire:click="$set('feedbackMessage', null)" class="text-xs opacity-70 hover:opacity-100">
                &times; Close
            </button>
        </div>
    @endif

    <!-- Navigation Tab Bar -->
    <div class="flex border-b border-gray-200 dark:border-gray-800">
        <button type="button" wire:click="setTab('ALL')"
            class="border-b-2 py-3 px-5 text-xs font-semibold transition-colors {{ $activeTab === 'ALL' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Tất Cả Chứng Từ (All Notes)
        </button>
        <button type="button" wire:click="setTab('DEBIT_NOTE')"
            class="border-b-2 py-3 px-5 text-xs font-semibold transition-colors {{ $activeTab === 'DEBIT_NOTE' ? 'border-blue-600 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Giấy Báo Nợ (Debit Notes - DN)
        </button>
        <button type="button" wire:click="setTab('CREDIT_NOTE')"
            class="border-b-2 py-3 px-5 text-xs font-semibold transition-colors {{ $activeTab === 'CREDIT_NOTE' ? 'border-purple-600 text-purple-600 dark:text-purple-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Giấy Báo Có (Credit Notes - CN)
        </button>
    </div>

    <!-- 4 KPI Overview Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Total Agent Notes</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                    {{ $this->kpis['total_notes'] }}
                </h4>
                <span class="text-xs text-brand-600 dark:text-brand-400 font-medium">DN & CN</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Debit Notes (Receivable)</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-blue-600 dark:text-blue-400 font-mono">
                    ${{ number_format($this->kpis['debit_notes_total'], 2) }}
                </h4>
                <span class="text-xs text-blue-600 font-medium">Báo Nợ Đại Lý</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Credit Notes (Payable / Rebates)</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-purple-600 dark:text-purple-400 font-mono">
                    ${{ number_format($this->kpis['credit_notes_total'], 2) }}
                </h4>
                <span class="text-xs text-purple-600 font-medium">Báo Có / Giảm Trừ</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Net Receivable Balance</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 font-mono">
                    ${{ number_format($this->kpis['net_balance'], 2) }}
                </h4>
                <span class="text-xs text-emerald-600 font-medium">Chênh Lệch Thu - Trả</span>
            </div>
        </div>
    </div>

    <!-- Main Notes Table Card -->
    <div class="rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 dark:border-gray-800 dark:bg-white/3">
        <!-- Toolbar -->
        <div class="mb-5 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-1 flex-wrap items-center gap-3">
                <!-- Search -->
                <div class="relative w-full sm:w-64">
                    <span class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3 text-gray-400">
                        <x-svg.search class="size-4" />
                    </span>
                    <input type="text" wire:model.live.debounce.300ms="search" wire:keydown.enter.prevent="$set('search', $event.target.value)"
                        placeholder="Search Note #, Agent, Job #..."
                        class="w-full rounded-lg border border-gray-200 bg-transparent py-2 pe-3 ps-9 text-xs text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white/90" />
                </div>

                <!-- Status Filter -->
                <div class="w-full sm:w-36">
                    <select wire:model.live="selectedStatus"
                        class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                        <option value="ALL">All Status</option>
                        <option value="DRAFT">Draft</option>
                        <option value="APPROVED">Approved</option>
                        <option value="ISSUED">Issued</option>
                        <option value="PAID">Paid</option>
                    </select>
                </div>

                <!-- Payment Status Filter -->
                <div class="w-full sm:w-36">
                    <select wire:model.live="selectedPayment"
                        class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                        <option value="ALL">All Payments</option>
                        <option value="UNPAID">Chưa thanh toán</option>
                        <option value="PARTIALLY_PAID">Thanh toán 1 phần</option>
                        <option value="PAID">Đã tất toán</option>
                    </select>
                </div>

                <!-- Currency Filter -->
                <div class="w-full sm:w-32">
                    <select wire:model.live="selectedCurrency"
                        class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                        <option value="ALL">All Currencies</option>
                        <option value="USD">USD ($)</option>
                        <option value="EUR">EUR (€)</option>
                        <option value="VND">VND (đ)</option>
                    </select>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2">
                <button type="button" wire:click="openCreate('DEBIT_NOTE')"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-3.5 py-2 text-xs font-medium text-white shadow-theme-xs hover:bg-blue-700">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Lập Giấy Báo Nợ (Debit Note)</span>
                </button>

                <button type="button" wire:click="openCreate('CREDIT_NOTE')"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-purple-600 px-3.5 py-2 text-xs font-medium text-white shadow-theme-xs hover:bg-purple-700">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Lập Giấy Báo Có (Credit Note)</span>
                </button>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-start text-xs text-gray-600 dark:text-gray-400">
                <thead class="border-b border-gray-100 bg-gray-50/50 text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:border-gray-800 dark:bg-white/2 dark:text-gray-400">
                    <tr>
                        <th class="py-3 px-4 text-start">Số Chứng Từ & Loại</th>
                        <th class="py-3 px-4 text-start">Đại Lý / Đối Tác</th>
                        <th class="py-3 px-4 text-start">Lô Hàng (Job)</th>
                        <th class="py-3 px-4 text-center">Ngày Phát Hành</th>
                        <th class="py-3 px-4 text-end">Tổng Tiền</th>
                        <th class="py-3 px-4 text-end">Đã Thanh Toán</th>
                        <th class="py-3 px-4 text-center">Thanh Toán</th>
                        <th class="py-3 px-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($this->notes as $note)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-white/2">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center rounded-md px-1.5 py-0.5 text-[10px] font-bold {{ $note->invoice_type === 'DEBIT_NOTE' ? 'bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300' : 'bg-purple-50 text-purple-700 dark:bg-purple-950/40 dark:text-purple-300' }}">
                                        {{ $note->invoice_type === 'DEBIT_NOTE' ? 'DEBIT NOTE' : 'CREDIT NOTE' }}
                                    </span>
                                    <span class="font-mono font-bold text-gray-900 dark:text-white">
                                        {{ $note->invoice_number }}
                                    </span>
                                </div>
                                <div class="text-[11px] text-gray-400 mt-0.5 truncate max-w-[200px]">
                                    {{ $note->remarks }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-medium text-gray-900 dark:text-white">
                                    {{ $note->partner?->display_name ?: $note->partner?->legal_name }}
                                </div>
                                <div class="text-[11px] text-gray-400">
                                    {{ $note->partner?->tax_code ? 'Tax: ' . $note->partner?->tax_code : 'Overseas Partner' }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-mono">
                                @if ($note->shipment)
                                    <div class="font-semibold text-brand-600 dark:text-brand-400">
                                        {{ $note->shipment->shipment_number }}
                                    </div>
                                    <div class="text-[10px] text-gray-400">
                                        {{ $note->shipment->master_bl_no ? 'MBL: ' . $note->shipment->master_bl_no : ($note->shipment->flight_no ? 'Flight: ' . $note->shipment->flight_no : 'Sea/Air Job') }}
                                    </div>
                                @else
                                    <span class="text-gray-400 italic">Non-job Billing</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center font-mono">
                                {{ $note->issue_date?->format('d/m/Y') }}
                                <div class="text-[10px] text-gray-400">Hạn: {{ $note->due_date?->format('d/m/Y') }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-end font-mono">
                                <div class="font-bold text-sm {{ $note->invoice_type === 'DEBIT_NOTE' ? 'text-blue-600 dark:text-blue-400' : 'text-purple-600 dark:text-purple-400' }}">
                                    {{ number_format((float)$note->total_amount, 2) }}
                                    <span class="text-xs font-normal text-gray-500">{{ $note->currency?->code }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-end font-mono">
                                <div class="font-medium text-emerald-600 dark:text-emerald-400">
                                    {{ number_format((float)$note->paid_amount, 2) }}
                                </div>
                                <div class="text-[10px] text-gray-400">
                                    Còn: {{ number_format(max(0, (float)$note->total_amount - (float)$note->paid_amount), 2) }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @php
                                    $pBadge = match($note->payment_status) {
                                        'PAID' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/30 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900/40',
                                        'PARTIALLY_PAID' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/30 dark:text-amber-400 border border-amber-200 dark:border-amber-900/40',
                                        default => 'bg-rose-50 text-rose-700 dark:bg-rose-950/30 dark:text-rose-400 border border-rose-200 dark:border-rose-900/40',
                                    };
                                    $pText = match($note->payment_status) {
                                        'PAID' => 'ĐÃ TẤT TOÁN',
                                        'PARTIALLY_PAID' => 'THANH TOÁN 1 PHẦN',
                                        default => 'CHƯA THANH TOÁN',
                                    };
                                @endphp
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-bold {{ $pBadge }}">
                                    {{ $pText }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-end">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" wire:click="openDetail({{ $note->id }})"
                                        class="rounded-md border border-gray-200 bg-white px-2 py-1 text-[11px] font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                        Chi tiết
                                    </button>

                                    @if ($note->payment_status !== 'PAID')
                                        <button type="button" wire:click="openPayment({{ $note->id }})"
                                            class="rounded-md bg-emerald-600 px-2 py-1 text-[11px] font-medium text-white shadow-theme-xs hover:bg-emerald-700">
                                            Thanh toán
                                        </button>
                                    @endif

                                    <button type="button" wire:click="openPrint({{ $note->id }})"
                                        class="rounded-md border border-gray-200 bg-white p-1 text-gray-600 hover:text-brand-600 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300"
                                        title="In Giấy Báo Nợ / Báo Có">
                                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24-1.03-.48-2.147-.48-3.329A8.001 8.001 0 0119.78 8.5H21a2 2 0 012 2v6a2 2 0 01-2 2h-1.5M6 19h12a2 2 0 002-2v-4a2 2 0 00-2-2H6a2 2 0 00-2 2v4a2 2 0 002 2zm0-10V5a2 2 0 012-2h8a2 2 0 012 2v4" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-gray-400">
                                Không tìm thấy chứng từ Debit Note / Credit Note nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $this->notes->links() }}
        </div>
    </div>

    <!-- Create Agent Note Modal -->
    @if ($showCreateModal)
        <div class="fixed inset-0 z-9999 flex items-center justify-center bg-gray-900/50 backdrop-blur-xs p-4">
            <div class="w-full max-w-3xl rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 max-h-[90vh] overflow-y-auto animate-in zoom-in-95 duration-150">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4 dark:border-gray-800">
                    <div>
                        <h3 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <span class="rounded px-2 py-0.5 text-xs font-bold {{ $note_type === 'DEBIT_NOTE' ? 'bg-blue-100 text-blue-700 dark:bg-blue-950/50 dark:text-blue-300' : 'bg-purple-100 text-purple-700 dark:bg-purple-950/50 dark:text-purple-300' }}">
                                {{ $note_type === 'DEBIT_NOTE' ? 'DEBIT NOTE' : 'CREDIT NOTE' }}
                            </span>
                            Khởi Tạo Chứng Từ Đại Lý Mới (New Agent Note)
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            Phát hành Debit Note thu phí / phân chia lợi nhuận (Profit Split) hoặc Credit Note giảm trừ cho đại lý nước ngoài.
                        </p>
                    </div>
                    <button type="button" wire:click="closeCreate" class="text-gray-400 hover:text-gray-600">
                        &times;
                    </button>
                </div>

                <div class="mt-4 space-y-4 text-xs">
                    <!-- Note Type Toggle & Partner Selection -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Loại Chứng Từ (Note Type) <span class="text-rose-500">*</span>
                            </label>
                            <select wire:model.live="note_type"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 font-bold focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                                <option value="DEBIT_NOTE">DEBIT NOTE (Giấy Báo Nợ - Thu Tiền)</option>
                                <option value="CREDIT_NOTE">CREDIT NOTE (Giấy Báo Có - Trả/Giảm)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Đối Tác / Đại Lý (Overseas Partner) <span class="text-rose-500">*</span>
                            </label>
                            <select wire:model="selected_partner_id"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                                <option value="">-- Chọn đại lý / đối tác --</option>
                                @foreach ($this->availablePartners as $p)
                                    <option value="{{ $p->id }}">{{ $p->display_name ?: $p->legal_name }}</option>
                                @endforeach
                            </select>
                            @error('selected_partner_id') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Lô Hàng Liên Quan (Linked Job)
                            </label>
                            <select wire:model.live="selected_shipment_id"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                                <option value="">-- Không liên kết job cụ thể --</option>
                                @foreach ($this->availableShipments as $sh)
                                    <option value="{{ $sh->id }}">
                                        {{ $sh->shipment_number }} &bull; {{ $sh->master_bl_no ?? $sh->flight_no ?? 'Job' }} ({{ $sh->customer?->legal_name }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Currency, Exchange Rate & Dates -->
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Tiền Tệ (Currency) <span class="text-rose-500">*</span>
                            </label>
                            <select wire:model="currency_id"
                                class="w-full font-bold font-mono rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                                @foreach ($this->currencies as $cur)
                                    <option value="{{ $cur->id }}">{{ $cur->code }} ({{ $cur->symbol }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Tỷ Giá Quy Đổi (Ex Rate)</label>
                            <input type="number" wire:model="exchange_rate" step="0.0001"
                                class="w-full font-mono rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white" />
                        </div>

                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Ngày Phát Hành</label>
                            <input type="date" wire:model="issue_date"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white" />
                        </div>

                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Hạn Thanh Toán (Due Date)</label>
                            <input type="date" wire:model="due_date"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white" />
                        </div>
                    </div>

                    <!-- Dynamic Line Items -->
                    <div class="rounded-xl border border-gray-200 bg-gray-50/50 p-4 dark:border-gray-800 dark:bg-white/2">
                        <div class="flex items-center justify-between mb-3">
                            <span class="font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300 text-[11px]">
                                Danh Mục Khoản Phí (Charges & Profit Share Breakdown)
                            </span>
                            <button type="button" wire:click="addLine"
                                class="inline-flex items-center gap-1 rounded-md bg-gray-900 px-2.5 py-1 text-[11px] font-medium text-white hover:bg-gray-800 dark:bg-white dark:text-gray-900">
                                + Thêm dòng phí
                            </button>
                        </div>

                        <div class="space-y-2">
                            @php $calcTotal = 0; @endphp
                            @foreach ($lines as $index => $line)
                                @php
                                    $lineAmount = (float)($line['quantity'] ?? 1) * (float)($line['unit_price'] ?? 0);
                                    $calcTotal += $lineAmount;
                                @endphp
                                <div class="grid grid-cols-12 gap-2 items-center rounded-lg bg-white p-2.5 dark:bg-gray-800 border border-gray-100 dark:border-gray-700">
                                    <div class="col-span-6">
                                        <input type="text" wire:model="lines.{{ $index }}.description"
                                            placeholder="Tên khoản phí, ví dụ: 50% Profit Share, Destination Handling"
                                            class="w-full rounded-md border border-gray-200 bg-transparent py-1.5 px-2.5 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:text-white" />
                                    </div>
                                    <div class="col-span-2">
                                        <input type="text" wire:model="lines.{{ $index }}.unit" placeholder="Đơn vị (SET/BL)"
                                            class="w-full text-center uppercase rounded-md border border-gray-200 bg-transparent py-1.5 px-2 text-xs text-gray-800 dark:border-gray-700 dark:text-white" />
                                    </div>
                                    <div class="col-span-1">
                                        <input type="number" wire:model.live="lines.{{ $index }}.quantity" min="1" step="0.1"
                                            class="w-full text-center font-mono rounded-md border border-gray-200 bg-transparent py-1.5 px-1 text-xs text-gray-800 dark:border-gray-700 dark:text-white" />
                                    </div>
                                    <div class="col-span-2">
                                        <input type="number" wire:model.live="lines.{{ $index }}.unit_price" step="0.01" placeholder="Đơn giá"
                                            class="w-full text-end font-mono rounded-md border border-gray-200 bg-transparent py-1.5 px-2 text-xs text-gray-800 dark:border-gray-700 dark:text-white" />
                                    </div>
                                    <div class="col-span-1 text-end">
                                        @if (count($lines) > 1)
                                            <button type="button" wire:click="removeLine({{ $index }})"
                                                class="rounded p-1 text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-950/30">
                                                &times;
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @endforeach

                            <div class="flex items-center justify-between pt-2 px-2 text-xs font-bold text-gray-800 dark:text-white border-t border-gray-200 dark:border-gray-700">
                                <span>TỔNG CỘNG CHỨNG TỪ:</span>
                                <span class="font-mono text-sm text-brand-600 dark:text-brand-400">
                                    {{ number_format($calcTotal, 2) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Remarks -->
                    <div>
                        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Ghi Chú & Điều Khoản (Remarks)</label>
                        <textarea wire:model="remarks" rows="2"
                            class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white"></textarea>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3 border-t border-gray-100 pt-4 dark:border-gray-800">
                    <button type="button" wire:click="closeCreate"
                        class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                        Đóng
                    </button>
                    <button type="button" wire:click="createNote"
                        class="rounded-lg {{ $note_type === 'DEBIT_NOTE' ? 'bg-blue-600 hover:bg-blue-700' : 'bg-purple-600 hover:bg-purple-700' }} px-5 py-2 text-xs font-medium text-white">
                        Phát Hành {{ $note_type === 'DEBIT_NOTE' ? 'Debit Note' : 'Credit Note' }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Record Payment / Settlement Modal -->
    @if ($showPaymentModal)
        <div class="fixed inset-0 z-9999 flex items-center justify-center bg-gray-900/50 backdrop-blur-xs p-4">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 animate-in zoom-in-95 duration-150">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4 dark:border-gray-800">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white">
                        Ghi Nhận Thanh Toán / Cấn Trừ Đại Lý
                    </h3>
                    <button type="button" wire:click="closePayment" class="text-gray-400 hover:text-gray-600">
                        &times;
                    </button>
                </div>

                <div class="mt-4 space-y-4 text-xs">
                    <div>
                        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Số Tiền Thanh Toán (Amount) <span class="text-rose-500">*</span>
                        </label>
                        <input type="number" wire:model="payment_amount" step="0.01"
                            class="w-full font-mono font-bold rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white" />
                        @error('payment_amount') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Mã Điện Chuyển Tiền / Số Chứng Từ (SWIFT / Wire Ref) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" wire:model="payment_reference" placeholder="SWIFT MT103, VCB Wire Ref..."
                            class="w-full font-mono rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white" />
                        @error('payment_reference') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" wire:click="closePayment"
                        class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                        Hủy
                    </button>
                    <button type="button" wire:click="recordPayment"
                        class="rounded-lg bg-emerald-600 px-4 py-2 text-xs font-medium text-white hover:bg-emerald-700">
                        Lưu Thanh Toán
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Slide-over Detail Drawer -->
    @if ($showDetailDrawer && $this->detailNote)
        @php $note = $this->detailNote; @endphp
        <div class="fixed inset-0 z-9999 flex justify-end bg-gray-900/50 backdrop-blur-xs">
            <div class="w-full max-w-2xl bg-white dark:bg-gray-900 shadow-2xl flex flex-col h-full animate-in slide-in-from-right duration-200">
                <!-- Drawer Header -->
                <div class="p-6 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="rounded px-2 py-0.5 text-xs font-bold {{ $note->invoice_type === 'DEBIT_NOTE' ? 'bg-blue-100 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300' : 'bg-purple-100 text-purple-700 dark:bg-purple-950/40 dark:text-purple-300' }}">
                                {{ $note->invoice_type === 'DEBIT_NOTE' ? 'DEBIT NOTE' : 'CREDIT NOTE' }}
                            </span>
                            <h3 class="text-lg font-bold font-mono text-gray-900 dark:text-white">
                                {{ $note->invoice_number }}
                            </h3>
                            <span class="rounded bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 px-2 py-0.5 text-xs font-semibold">
                                {{ $note->payment_status }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            Đối tác: <strong>{{ $note->partner?->display_name ?: $note->partner?->legal_name }}</strong>
                        </p>
                    </div>
                    <button type="button" wire:click="closeDetail" class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 dark:hover:bg-white/5">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto p-6 space-y-6 text-xs">
                    <!-- Summary Box -->
                    <div class="grid grid-cols-2 gap-4 rounded-xl border border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-white/2 p-4">
                        <div>
                            <span class="text-gray-400">Tổng Số Tiền:</span>
                            <div class="text-lg font-bold font-mono text-brand-600 dark:text-brand-400 mt-0.5">
                                {{ number_format((float)$note->total_amount, 2) }} {{ $note->currency?->code }}
                            </div>
                        </div>
                        <div>
                            <span class="text-gray-400">Tình Trạng Thanh Toán:</span>
                            <div class="font-bold text-gray-800 dark:text-white mt-0.5">
                                Đã trả: {{ number_format((float)$note->paid_amount, 2) }} / Còn: {{ number_format(max(0, (float)$note->total_amount - (float)$note->paid_amount), 2) }}
                            </div>
                        </div>
                        <div>
                            <span class="text-gray-400">Ngày Phát Hành / Hạn:</span>
                            <div class="font-medium text-gray-700 dark:text-gray-300 mt-0.5">
                                {{ $note->issue_date?->format('d/m/Y') }} &rarr; {{ $note->due_date?->format('d/m/Y') }}
                            </div>
                        </div>
                        <div>
                            <span class="text-gray-400">Lô Hàng Liên Quan (Job):</span>
                            <div class="font-bold font-mono text-brand-600 dark:text-brand-400 mt-0.5">
                                {{ $note->shipment?->shipment_number ?? 'Không có (Direct Billing)' }}
                            </div>
                        </div>
                    </div>

                    <!-- Line Items Table -->
                    <div>
                        <span class="font-bold uppercase tracking-wider text-gray-500 text-[10px] block mb-2">Chi Tiết Khoản Phí & Phân Chia Lợi Nhuận:</span>
                        <div class="overflow-x-auto rounded-xl border border-gray-100 dark:border-gray-800">
                            <table class="w-full text-xs">
                                <thead class="bg-gray-50 dark:bg-white/2 text-gray-500 text-[10px] uppercase">
                                    <tr>
                                        <th class="py-2 px-3 text-start">Khoản phí</th>
                                        <th class="py-2 px-3 text-center">Đơn vị</th>
                                        <th class="py-2 px-3 text-center">SL</th>
                                        <th class="py-2 px-3 text-end">Đơn giá</th>
                                        <th class="py-2 px-3 text-end">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-gray-800 font-mono">
                                    @foreach ($note->lines as $line)
                                        <tr>
                                            <td class="py-2 px-3 font-sans">{{ $line->description }}</td>
                                            <td class="py-2 px-3 text-center">{{ $line->unit }}</td>
                                            <td class="py-2 px-3 text-center">{{ number_format((float)$line->quantity, 1) }}</td>
                                            <td class="py-2 px-3 text-end">{{ number_format((float)$line->unit_price, 2) }}</td>
                                            <td class="py-2 px-3 text-end font-bold text-gray-900 dark:text-white">{{ number_format((float)$line->total_amount, 2) }}</td>
                                        </tr>
                                    @endforeach
                                    <tr class="bg-gray-50 dark:bg-white/5 font-bold text-gray-900 dark:text-white">
                                        <td colspan="4" class="py-2 px-3 text-end font-sans">TỔNG CỘNG:</td>
                                        <td class="py-2 px-3 text-end font-mono text-brand-600 dark:text-brand-400">
                                            {{ number_format((float)$note->total_amount, 2) }} {{ $note->currency?->code }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Bank Details Box -->
                    <div class="rounded-xl border border-blue-100 bg-blue-50/40 p-4 dark:border-blue-900/40 dark:bg-blue-950/20 text-xs">
                        <span class="font-bold text-blue-900 dark:text-blue-300 uppercase block mb-1">
                            Thông Tin Điện Chuyển Tiền Quốc Tế (Banking Instructions):
                        </span>
                        <div class="space-y-1 text-gray-700 dark:text-gray-300 font-mono text-[11px]">
                            <div>Beneficiary: <strong>CARGO FMS LOGISTICS VIETNAM CO., LTD.</strong></div>
                            <div>Bank: <strong>JOINT STOCK COMMERCIAL BANK FOR FOREIGN TRADE OF VIETNAM (VIETCOMBANK)</strong></div>
                            <div>Branch: HO CHI MINH CITY BRANCH &bull; SWIFT: <strong>BFTV VNVX</strong></div>
                            <div>USD Account: <strong>0071 0088 99001</strong> &bull; EUR Account: <strong>0071 0088 99002</strong></div>
                            <div>Intermediary Bank: CITIBANK N.A. NEW YORK (SWIFT: CITI US 33)</div>
                        </div>
                    </div>
                </div>

                <!-- Drawer Footer Actions -->
                <div class="p-6 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between">
                    <button type="button" wire:click="openPrint({{ $note->id }})"
                        class="rounded-lg bg-gray-100 px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300">
                        In Chứng Từ (Print Note)
                    </button>

                    @if ($note->payment_status !== 'PAID')
                        <button type="button" wire:click="openPayment({{ $note->id }})"
                            class="rounded-lg bg-emerald-600 px-4 py-2 text-xs font-medium text-white hover:bg-emerald-700">
                            Ghi Nhận Thanh Toán
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Print Modal: International Bilingual Debit / Credit Note -->
    @if ($showPrintModal && $this->detailNote)
        @php $note = $this->detailNote; @endphp
        <div class="fixed inset-0 z-9999 flex items-center justify-center bg-gray-900/60 backdrop-blur-xs p-2 sm:p-4 print:p-0">
            <div class="w-full max-w-4xl rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 max-h-[95vh] overflow-y-auto print:max-h-none print:shadow-none print:p-0 animate-in zoom-in-95 duration-150">
                <!-- Toolbar for Print Modal -->
                <div class="flex items-center justify-between border-b border-gray-200 pb-4 dark:border-gray-800 print:hidden">
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider">
                        {{ $note->invoice_type === 'DEBIT_NOTE' ? 'DEBIT NOTE (GIẤY BÁO NỢ)' : 'CREDIT NOTE (GIẤY BÁO CÓ)' }}
                    </h3>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="window.print()"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-gray-900 px-4 py-2 text-xs font-medium text-white hover:bg-gray-800 dark:bg-white dark:text-gray-900">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            <span>In Chứng Từ (Print)</span>
                        </button>
                        <button type="button" wire:click="closePrint" class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 dark:hover:bg-white/5">
                            &times;
                        </button>
                    </div>
                </div>

                <!-- Printable Content -->
                <div class="mt-4 bg-white text-black p-4 sm:p-6 border-2 border-black rounded-lg text-xs leading-normal">
                    <!-- Note Header -->
                    <div class="grid grid-cols-2 border-b-2 border-black pb-3">
                        <div>
                            <h1 class="text-xl font-black uppercase text-black">
                                CARGO FMS LOGISTICS VIETNAM CO., LTD.
                            </h1>
                            <p class="text-[10px] text-gray-700">SUITE 802, DIAMOND PLAZA, 34 LE DUAN, DISTRICT 1, HO CHI MINH CITY, VIETNAM</p>
                            <p class="text-[10px] text-gray-700">TEL: +84 28 3822 5588 &bull; EMAIL: ACCOUNTING@CARGOFMS.COM &bull; TAX: 0312345678</p>
                        </div>
                        <div class="text-end font-mono">
                            <div class="text-2xl font-black text-black">
                                {{ $note->invoice_type === 'DEBIT_NOTE' ? 'DEBIT NOTE' : 'CREDIT NOTE' }}
                            </div>
                            <div class="text-base font-bold text-gray-800 mt-0.5">{{ $note->invoice_number }}</div>
                            <div class="text-[10px] text-gray-600">DATE: {{ $note->issue_date?->format('d/m/Y') }} &bull; DUE: {{ $note->due_date?->format('d/m/Y') }}</div>
                        </div>
                    </div>

                    <!-- Recipient & Shipment Info -->
                    <div class="grid grid-cols-2 border-b border-black py-3 text-[10px]">
                        <div class="border-e border-black pe-3">
                            <span class="text-gray-500 uppercase font-bold block">TO (AGENT / CLIENT):</span>
                            <div class="font-bold text-sm text-black mt-0.5">{{ $note->partner?->legal_name }}</div>
                            <div class="text-gray-700">{{ $note->partner?->display_name }}</div>
                            <div class="text-gray-600 mt-1">Tax / Reg: {{ $note->partner?->tax_code ?? 'N/A' }}</div>
                        </div>
                        <div class="ps-3 font-mono">
                            <span class="text-gray-500 uppercase font-bold font-sans block">SHIPMENT DETAILS:</span>
                            @if ($note->shipment)
                                <div>JOB REF: <strong>{{ $note->shipment->shipment_number }}</strong></div>
                                <div>MBL / MAWB: <strong>{{ $note->shipment->master_bl_no ?? 'N/A' }}</strong></div>
                                <div>HBL / HAWB: <strong>{{ $note->shipment->house_bl_no ?? 'N/A' }}</strong></div>
                                <div>ROUTING: {{ $note->shipment->originLocation?->name ?? $note->shipment->originAirport?->iata_code }} &rarr; {{ $note->shipment->destinationLocation?->name ?? $note->shipment->destinationAirport?->iata_code }}</div>
                            @else
                                <div class="text-gray-500 italic font-sans">DIRECT OVERSEAS AGENT CLEARING ACCOUNT</div>
                            @endif
                        </div>
                    </div>

                    <!-- Line Items Table -->
                    <div class="py-3">
                        <table class="w-full border-collapse border border-black text-[10px]">
                            <thead class="bg-gray-100 text-black uppercase font-bold border-b border-black">
                                <tr>
                                    <th class="border border-black py-1.5 px-2 text-center w-8">NO</th>
                                    <th class="border border-black py-1.5 px-2 text-start">DESCRIPTION / PARTICULARS</th>
                                    <th class="border border-black py-1.5 px-2 text-center w-16">UNIT</th>
                                    <th class="border border-black py-1.5 px-2 text-center w-12">QTY</th>
                                    <th class="border border-black py-1.5 px-2 text-end w-24">RATE ({{ $note->currency?->code }})</th>
                                    <th class="border border-black py-1.5 px-2 text-end w-28">AMOUNT ({{ $note->currency?->code }})</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($note->lines as $idx => $line)
                                    <tr>
                                        <td class="border border-black py-1.5 px-2 text-center font-mono">{{ $idx + 1 }}</td>
                                        <td class="border border-black py-1.5 px-2 font-bold">{{ $line->description }}</td>
                                        <td class="border border-black py-1.5 px-2 text-center font-mono">{{ $line->unit }}</td>
                                        <td class="border border-black py-1.5 px-2 text-center font-mono">{{ number_format((float)$line->quantity, 1) }}</td>
                                        <td class="border border-black py-1.5 px-2 text-end font-mono">{{ number_format((float)$line->unit_price, 2) }}</td>
                                        <td class="border border-black py-1.5 px-2 text-end font-mono font-bold">{{ number_format((float)$line->total_amount, 2) }}</td>
                                    </tr>
                                @endforeach
                                <tr class="bg-gray-100 font-bold border-t-2 border-black">
                                    <td colspan="5" class="border border-black py-1.5 px-2 text-end uppercase">
                                        TOTAL AMOUNT ({{ $note->currency?->code }}):
                                    </td>
                                    <td class="border border-black py-1.5 px-2 text-end font-mono text-xs">
                                        {{ number_format((float)$note->total_amount, 2) }} {{ $note->currency?->code }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Bank Instructions & Signatures -->
                    <div class="grid grid-cols-2 gap-4 border-t-2 border-black pt-3 text-[10px]">
                        <div class="border border-black p-2.5 font-mono">
                            <span class="font-bold uppercase font-sans text-gray-700 block mb-1">REMITTANCE BANK DETAILS (USD / EUR):</span>
                            <div>BENEFICIARY: <strong>CARGO FMS LOGISTICS VIETNAM CO., LTD.</strong></div>
                            <div>BANK: <strong>VIETCOMBANK - HO CHI MINH CITY BRANCH</strong></div>
                            <div>SWIFT CODE: <strong>BFTV VNVX</strong></div>
                            <div>USD ACCOUNT: <strong>0071 0088 99001</strong></div>
                            <div>EUR ACCOUNT: <strong>0071 0088 99002</strong></div>
                            <div class="text-[9px] text-gray-500 mt-1">Please quote note number <strong>{{ $note->invoice_number }}</strong> on your payment instruction.</div>
                        </div>

                        <div class="text-end flex flex-col justify-between items-end">
                            <div>
                                <p class="text-gray-600">Ho Chi Minh City, {{ $note->issue_date?->format('d/m/Y') }}</p>
                                <p class="font-bold uppercase mt-1">CARGO FMS LOGISTICS VIETNAM CO., LTD.</p>
                            </div>
                            <div class="border-t border-dotted border-black pt-1 text-center w-56 mt-12">
                                <span class="font-bold uppercase text-[9px]">CHIEF ACCOUNTANT / AUTHORIZED SIGNATURE</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
