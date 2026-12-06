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
    <div class="flex border-b border-gray-200 dark:border-gray-800 overflow-x-auto">
        <button type="button" wire:click="setTab('ALL')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'ALL' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Tất Cả Chứng Từ Thu - Chi (All Vouchers)
        </button>
        <button type="button" wire:click="setTab('RECEIPT')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'RECEIPT' ? 'border-emerald-600 text-emerald-600 dark:text-emerald-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Phiếu Thu Tiền / Báo Có (Customer Receipts)
        </button>
        <button type="button" wire:click="setTab('PAYMENT')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'PAYMENT' ? 'border-rose-600 text-rose-600 dark:text-rose-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Phiếu Chi / Ủy Nhiệm Chi (Vendor Disbursements)
        </button>
    </div>

    <!-- 4 KPI Overview Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Total Vouchers</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                    {{ $this->stats['total_vouchers'] }}
                </h4>
                <span class="text-xs text-brand-600 dark:text-brand-400 font-medium">Phiếu Thu & Chi</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Total Receipts (USD)</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 font-mono">
                    ${{ number_format($this->stats['total_receipts_usd'], 2) }}
                </h4>
                <span class="text-xs text-emerald-600 font-medium">Tiền Khách Thu</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Total Disbursements (USD)</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-rose-600 dark:text-rose-400 font-mono">
                    ${{ number_format($this->stats['total_payments_usd'], 2) }}
                </h4>
                <span class="text-xs text-rose-600 font-medium">Tiền Đã Chi Vendor</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Unallocated Balance (USD)</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-amber-600 dark:text-amber-400 font-mono">
                    ${{ number_format($this->stats['unallocated_usd'], 2) }}
                </h4>
                <span class="text-xs text-amber-600 font-medium">Chưa Phân Bổ</span>
            </div>
        </div>
    </div>

    <!-- Action Bar & Filter Strip -->
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <!-- Search & Filters -->
            <div class="flex flex-1 flex-wrap items-center gap-3">
                <div class="relative min-w-[220px] flex-1">
                    <input type="text" wire:model.live.debounce.300ms="search" wire:keydown.enter.prevent="$set('search', $event.target.value)"
                        placeholder="Tìm số phiếu, số tham chiếu UNC, đối tác..."
                        class="w-full rounded-xl border border-gray-200 bg-transparent py-2.5 ps-10 pe-4 text-xs text-gray-800 outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white" />
                    <svg class="absolute start-3 top-3 size-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                <select wire:model.live="selectedPartner"
                    class="rounded-xl border border-gray-200 bg-transparent py-2.5 px-3 text-xs text-gray-800 outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white dark:bg-gray-900">
                    <option value="ALL">Tất cả Đối Tác (Partners)</option>
                    @foreach ($this->partners as $partner)
                        <option value="{{ $partner->id }}">{{ $partner->display_name ?? $partner->legal_name }}</option>
                    @endforeach
                </select>

                <select wire:model.live="selectedMethod"
                    class="rounded-xl border border-gray-200 bg-transparent py-2.5 px-3 text-xs text-gray-800 outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white dark:bg-gray-900">
                    <option value="ALL">Phương thức thanh toán (All)</option>
                    <option value="BANK_TRANSFER">Chuyển Khoản Ngân Hàng (Bank Transfer)</option>
                    <option value="CASH">Tiền Mặt (Cash)</option>
                    <option value="CHEQUE">Séc (Cheque)</option>
                    <option value="LETTER_OF_CREDIT">Thư Tín Dụng (L/C)</option>
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2.5">
                <button type="button" wire:click="openCreate('RECEIPT')"
                    class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-semibold text-white shadow-theme-xs hover:bg-emerald-700">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Lập Phiếu Thu (Receipt)
                </button>

                <button type="button" wire:click="openCreate('PAYMENT')"
                    class="inline-flex items-center gap-2 rounded-xl bg-rose-600 px-4 py-2.5 text-xs font-semibold text-white shadow-theme-xs hover:bg-rose-700">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4" />
                    </svg>
                    Lập Phiếu Chi (Payment)
                </button>
            </div>
        </div>
    </div>

    <!-- Main Payments Table -->
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="overflow-x-auto">
            <table class="w-full text-start text-xs text-gray-600 dark:text-gray-300">
                <thead class="border-b border-gray-200 bg-gray-50/60 font-semibold text-gray-700 dark:border-gray-800 dark:bg-white/5 dark:text-gray-200">
                    <tr>
                        <th class="py-3.5 ps-5 pe-3 text-start">Số Chứng Từ / Ngày</th>
                        <th class="px-3 py-3.5 text-start">Loại Nghiệp Vụ</th>
                        <th class="px-3 py-3.5 text-start">Đối Tác Giao Dịch</th>
                        <th class="px-3 py-3.5 text-start">Hình Thức & Tham Chiếu</th>
                        <th class="px-3 py-3.5 text-end">Số Tiền (Amount)</th>
                        <th class="px-3 py-3.5 text-end">Chưa Phân Bổ</th>
                        <th class="px-3 py-3.5 text-center">Trạng Thái</th>
                        <th class="py-3.5 ps-3 pe-5 text-end">Thao Tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($this->payments as $p)
                        <tr class="hover:bg-gray-50/80 dark:hover:bg-white/2 transition-colors">
                            <td class="py-3.5 ps-5 pe-3">
                                <div class="font-semibold text-gray-800 dark:text-white">
                                    {{ $p->voucher_number }}
                                </div>
                                <div class="text-[11px] text-gray-400">
                                    {{ $p->payment_date ? \Carbon\Carbon::parse($p->payment_date)->format('d/m/Y') : 'N/A' }}
                                </div>
                            </td>
                            <td class="px-3 py-3.5">
                                @if ($p->payment_type === 'RECEIPT')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-400">
                                        <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12" /></svg>
                                        Phiếu Thu Tiền
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-rose-50 px-2.5 py-0.5 text-[11px] font-semibold text-rose-700 dark:bg-rose-950/40 dark:text-rose-400">
                                        <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6" /></svg>
                                        Phiếu Chi Tiền
                                    </span>
                                @endif
                            </td>
                            <td class="px-3 py-3.5">
                                <div class="font-medium text-gray-800 dark:text-white truncate max-w-[200px]" title="{{ $p->partner?->legal_name }}">
                                    {{ $p->partner?->display_name ?? $p->partner?->legal_name ?? 'N/A' }}
                                </div>
                                <div class="text-[10px] text-gray-400 font-mono">
                                    {{ $p->partner?->partner_code ?? 'N/A' }}
                                </div>
                            </td>
                            <td class="px-3 py-3.5">
                                <div class="font-medium text-gray-700 dark:text-gray-300">
                                    {{ str_replace('_', ' ', $p->payment_method) }}
                                </div>
                                <div class="text-[10px] text-gray-400 font-mono">
                                    Ref: {{ $p->reference_number ?: '---' }}
                                </div>
                            </td>
                            <td class="px-3 py-3.5 text-end font-mono font-bold {{ $p->payment_type === 'RECEIPT' ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                {{ $p->currency?->code ?? 'USD' }} {{ number_format($p->amount, 2) }}
                            </td>
                            <td class="px-3 py-3.5 text-end font-mono text-gray-600 dark:text-gray-400">
                                {{ $p->currency?->code ?? 'USD' }} {{ number_format($p->unallocated_amount, 2) }}
                            </td>
                            <td class="px-3 py-3.5 text-center">
                                <span class="inline-flex rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-semibold text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300">
                                    {{ $p->status }}
                                </span>
                            </td>
                            <td class="py-3.5 ps-3 pe-5 text-end">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" wire:click="openDetailDrawer({{ $p->id }})" title="Chi tiết chứng từ"
                                        class="rounded-lg p-1.5 text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-white/5 dark:text-gray-400">
                                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>

                                    <button type="button" wire:click="openPrintModal({{ $p->id }})" title="In Phiếu Thu / Chi / UNC"
                                        class="rounded-lg p-1.5 text-purple-600 hover:bg-purple-50 dark:hover:bg-purple-950/30">
                                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-gray-400">
                                Chưa có chứng từ thu chi nào. Nhấn "Lập Phiếu Thu" hoặc "Lập Phiếu Chi" để bắt đầu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-200 p-4 dark:border-gray-800">
            {{ $this->payments->links() }}
        </div>
    </div>

    <!-- MODAL 1: Create Receipt / Payment Voucher -->
    @if ($showCreateModal)
        <div class="fixed inset-0 z-999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-3xl rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 dark:border dark:border-gray-800 space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3 dark:border-gray-800">
                    <h3 class="text-base font-bold text-gray-800 dark:text-white">
                        {{ $payment_type === 'RECEIPT' ? 'Lập Phiếu Thu Tiền (Cash/Bank Receipt Voucher)' : 'Lập Phiếu Chi / Ủy Nhiệm Chi (Payment Voucher / UNC)' }}
                    </h3>
                    <button type="button" wire:click="closeCreate" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">
                            {{ $payment_type === 'RECEIPT' ? 'Khách Hàng Nộp Tiền *' : 'Đơn Vị Thụ Hưởng / Nhà Cung Cấp *' }}
                        </label>
                        <select wire:model.live="business_partner_id"
                            class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white dark:bg-gray-800">
                            <option value="">-- Chọn Đối Tác --</option>
                            @foreach ($this->partners as $p)
                                <option value="{{ $p->id }}">{{ $p->display_name ?? $p->legal_name }}</option>
                            @endforeach
                        </select>
                        @error('business_partner_id') <span class="text-[10px] text-rose-500">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Số Chứng Từ (Để trống tự sinh)</label>
                        <input type="text" wire:model="voucher_number" placeholder="{{ $payment_type === 'RECEIPT' ? 'RC26-xxxxx' : 'PAY26-xxxxx' }}"
                            class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white" />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Ngày Giao Dịch (Payment Date) *</label>
                        <input type="date" wire:model="payment_date"
                            class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white" />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Phương Thức Thanh Toán *</label>
                        <select wire:model="payment_method"
                            class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white dark:bg-gray-800">
                            <option value="BANK_TRANSFER">Chuyển Khoản Ngân Hàng (Bank Transfer)</option>
                            <option value="CASH">Tiền Mặt (Cash)</option>
                            <option value="CHEQUE">Séc (Cheque)</option>
                            <option value="LETTER_OF_CREDIT">L/C</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Tiền Tệ (Currency) *</label>
                        <select wire:model="currency_id"
                            class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white dark:bg-gray-800">
                            @foreach ($this->currencies as $c)
                                <option value="{{ $c->id }}">{{ $c->code }} - {{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Tổng Số Tiền Thanh Toán *</label>
                        <input type="number" step="0.01" wire:model="amount" placeholder="0.00"
                            class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 font-mono font-bold dark:border-gray-800 dark:text-white" />
                        @error('amount') <span class="text-[10px] text-rose-500">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Banking details -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 border-t border-gray-100 pt-3 dark:border-gray-800">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Ngân Hàng (Bank Name)</label>
                        <input type="text" wire:model="bank_name"
                            class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Số Tài Khoản (Account No)</label>
                        <input type="text" wire:model="bank_account_number"
                            class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Số Tham Chiếu / UNC No.</label>
                        <input type="text" wire:model="reference_number"
                            class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white" />
                    </div>
                </div>

                <!-- Open Invoices Allocation Section -->
                <div class="space-y-2 border-t border-gray-100 pt-3 dark:border-gray-800">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-gray-700 dark:text-gray-300">
                            Phân Bổ Hóa Đơn Mở (Invoice & Note Allocation):
                        </span>
                        <span class="text-[11px] text-gray-400">Chọn và nhập số tiền cấn trừ cho từng hóa đơn</span>
                    </div>

                    @if (!empty($this->openInvoices))
                        <div class="max-h-48 overflow-y-auto rounded-xl border border-gray-200 dark:border-gray-800 divide-y divide-gray-100 dark:divide-gray-800">
                            @foreach ($this->openInvoices as $inv)
                                @php
                                    $unpaid = max(0, (float) $inv->total_amount - (float) $inv->paid_amount);
                                @endphp
                                <div class="flex items-center justify-between p-2.5 text-xs hover:bg-gray-50 dark:hover:bg-white/2">
                                    <div class="space-y-0.5">
                                        <div class="font-bold text-gray-800 dark:text-white flex items-center gap-2">
                                            <span>{{ $inv->invoice_number }}</span>
                                            <span class="text-[10px] rounded px-1.5 py-0.5 {{ $inv->invoice_type === 'CUSTOMER_INVOICE' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                                {{ $inv->invoice_type }}
                                            </span>
                                        </div>
                                        <div class="text-[10px] text-gray-400">
                                            Hạn TT: {{ $inv->due_date ? \Carbon\Carbon::parse($inv->due_date)->format('d/m/Y') : 'N/A' }}
                                            | Tổng: ${{ number_format($inv->total_amount, 2) }}
                                            | Còn: <span class="text-rose-600 font-bold">${{ number_format($unpaid, 2) }}</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button type="button" wire:click="autoFillAllocation({{ $inv->id }}, {{ $unpaid }})"
                                            class="text-[10px] text-brand-600 hover:underline">
                                            Toàn bộ
                                        </button>
                                        <input type="number" step="0.01" wire:model.live.debounce.300ms="allocations.{{ $inv->id }}"
                                            placeholder="0.00"
                                            class="w-28 rounded-lg border border-gray-200 p-1 text-xs text-end font-mono dark:border-gray-800 dark:bg-transparent dark:text-white" />
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-xl border border-dashed border-gray-200 p-4 text-center text-xs text-gray-400 dark:border-gray-800">
                            @if ($business_partner_id)
                                Không có hóa đơn chưa thanh toán nào cho đối tác này. Bạn có thể lưu thành khoản thu/chi tạm ứng (unallocated).
                            @else
                                Vui lòng chọn Đối Tác để xem danh sách hóa đơn cần quyết toán.
                            @endif
                        </div>
                    @endif
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Ghi Chú / Diễn Giải (Notes)</label>
                    <textarea wire:model="notes" rows="2" placeholder="Diễn giải chi tiết lý do thu/chi tiền..."
                        class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100 dark:border-gray-800">
                    <button type="button" wire:click="closeCreate"
                        class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-800 dark:text-gray-300">
                        Đóng
                    </button>
                    <button type="button" wire:click="savePayment"
                        class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-600">
                        Lưu Chứng Từ & Phân Bổ
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- DRAWER: Payment Details & Allocations -->
    @if ($showDetailDrawer && $this->activePayment)
        <div class="fixed inset-0 z-999 flex justify-end bg-gray-900/50 backdrop-blur-xs">
            <div class="w-full max-w-xl h-full bg-white dark:bg-gray-900 shadow-2xl p-6 overflow-y-auto space-y-5">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4 dark:border-gray-800">
                    <div>
                        <span class="text-xs font-semibold uppercase {{ $this->activePayment->payment_type === 'RECEIPT' ? 'text-emerald-600' : 'text-rose-600' }}">
                            {{ $this->activePayment->payment_type === 'RECEIPT' ? 'Phiếu Thu Tiền (Receipt Voucher)' : 'Phiếu Chi / UNC (Payment Voucher)' }}
                        </span>
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">{{ $this->activePayment->voucher_number }}</h3>
                    </div>
                    <button type="button" wire:click="closeDetailDrawer" class="text-gray-400 hover:text-gray-600 text-xl">&times;</button>
                </div>

                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/2">
                        <span class="text-gray-400 block text-[10px] uppercase font-semibold">Đối Tác Giao Dịch</span>
                        <span class="font-bold text-gray-800 dark:text-white">{{ $this->activePayment->partner?->legal_name }}</span>
                        <span class="text-gray-500 block text-[11px]">MST: {{ $this->activePayment->partner?->tax_code ?? 'N/A' }}</span>
                    </div>

                    <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/2">
                        <span class="text-gray-400 block text-[10px] uppercase font-semibold">Ngày Thanh Toán & Ngân Hàng</span>
                        <span class="font-bold text-gray-800 dark:text-white">
                            {{ $this->activePayment->payment_date ? \Carbon\Carbon::parse($this->activePayment->payment_date)->format('d/m/Y') : 'N/A' }}
                        </span>
                        <span class="text-gray-500 block text-[11px]">{{ $this->activePayment->bank_name ?: 'Tiền mặt' }}</span>
                    </div>

                    <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/2">
                        <span class="text-gray-400 block text-[10px] uppercase font-semibold">Tổng Tiền Giao Dịch</span>
                        <span class="text-base font-bold font-mono {{ $this->activePayment->payment_type === 'RECEIPT' ? 'text-emerald-600' : 'text-rose-600' }}">
                            {{ $this->activePayment->currency?->code ?? 'USD' }} {{ number_format($this->activePayment->amount, 2) }}
                        </span>
                    </div>

                    <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/2">
                        <span class="text-gray-400 block text-[10px] uppercase font-semibold">Chưa Phân Bổ (Unallocated)</span>
                        <span class="text-base font-bold font-mono text-amber-600">
                            {{ $this->activePayment->currency?->code ?? 'USD' }} {{ number_format($this->activePayment->unallocated_amount, 2) }}
                        </span>
                    </div>
                </div>

                <!-- Allocations List -->
                <div class="space-y-2">
                    <span class="text-xs font-semibold text-gray-700 dark:text-gray-300">Danh Sách Hóa Đơn Được Quyết Toán:</span>
                    <div class="rounded-xl border border-gray-100 dark:border-gray-800 overflow-hidden">
                        <table class="w-full text-xs">
                            <thead class="bg-gray-50 dark:bg-white/5 border-b border-gray-100 dark:border-gray-800 text-gray-500">
                                <tr>
                                    <th class="p-2 text-start">Số Hóa Đơn</th>
                                    <th class="p-2 text-start">Lô Hàng (Job)</th>
                                    <th class="p-2 text-end">Tiền Phân Bổ</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                @forelse ($this->activePayment->allocations as $alloc)
                                    <tr>
                                        <td class="p-2 font-medium text-gray-800 dark:text-white">
                                            {{ $alloc->invoice?->invoice_number }}
                                        </td>
                                        <td class="p-2 text-blue-600">
                                            {{ $alloc->invoice?->shipment?->shipment_number ?? 'Direct' }}
                                        </td>
                                        <td class="p-2 text-end font-bold font-mono text-gray-800 dark:text-white">
                                            ${{ number_format($alloc->allocated_amount, 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="p-3 text-center text-gray-400">
                                            Khoản tiền này chưa được phân bổ vào hóa đơn cụ thể (Tiền giữ hộ / Tạm ứng).
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($this->activePayment->notes)
                    <div class="rounded-xl bg-gray-50 p-3 text-xs dark:bg-white/2">
                        <span class="text-gray-400 block text-[10px] uppercase font-semibold">Ghi Chú / Diễn Giải:</span>
                        <p class="mt-1 text-gray-700 dark:text-gray-300">{{ $this->activePayment->notes }}</p>
                    </div>
                @endif

                <div class="flex items-center justify-between gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <button type="button" wire:click="openPrintModal({{ $this->activePayment->id }})"
                        class="rounded-xl border border-purple-600 bg-purple-50 px-4 py-2 text-xs font-semibold text-purple-700 hover:bg-purple-100 dark:bg-purple-950/30 dark:text-purple-300">
                        In Phiếu Thu / Chi / UNC
                    </button>
                    <button type="button" wire:click="closeDetailDrawer"
                        class="rounded-xl bg-gray-100 px-4 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-200 dark:bg-white/10 dark:text-white">
                        Đóng
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 2: Printable Receipt / Payment Voucher / Bank UNC -->
    @if ($showPrintModal && $this->activePayment)
        <div class="fixed inset-0 z-999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-4xl rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 dark:border dark:border-gray-800 space-y-4 max-h-[95vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3 dark:border-gray-800">
                    <span class="text-xs font-semibold uppercase text-brand-600">Print Preview</span>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="window.print()"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-brand-500 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-brand-600">
                            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            Print Document
                        </button>
                        <button type="button" wire:click="closePrintModal" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                    </div>
                </div>

                <!-- Printable Document Sheet -->
                <div class="rounded-xl border border-gray-300 bg-white p-8 text-black shadow-inner print:border-none print:p-0 print:shadow-none space-y-6">
                    <!-- Header -->
                    <div class="flex items-start justify-between border-b border-gray-800 pb-4">
                        <div>
                            <h2 class="text-xl font-bold tracking-tight uppercase">CÔNG TY CỔ PHẦN TIẾP VẬN QUỐC TẾ CARGO FMS</h2>
                            <p class="text-xs text-gray-600">CARGO FMS LOGISTICS & FORWARDING CORPORATION</p>
                            <p class="text-xs text-gray-600">Tầng 8, Tòa nhà Pearl Plaza, 561A Điện Biên Phủ, P. 25, Q. Bình Thạnh, TP. Hồ Chí Minh</p>
                            <p class="text-xs text-gray-600">Tel: (028) 3840 9999 | Email: finance@cargofms.com | MST: 0314567890</p>
                        </div>
                        <div class="text-end">
                            <div class="inline-block rounded border border-gray-800 px-3 py-1 font-mono font-bold text-sm bg-gray-100">
                                {{ $this->activePayment->voucher_number }}
                            </div>
                            <div class="text-xs text-gray-600 mt-1">
                                Ngày / Date: {{ $this->activePayment->payment_date ? \Carbon\Carbon::parse($this->activePayment->payment_date)->format('d/m/Y') : now()->format('d/m/Y') }}
                            </div>
                        </div>
                    </div>

                    <!-- Title -->
                    <div class="text-center space-y-1">
                        <h1 class="text-xl font-black uppercase tracking-wider">
                            {{ $this->activePayment->payment_type === 'RECEIPT' ? 'PHIẾU THU TIỀN (RECEIPT VOUCHER)' : 'PHIẾU CHI / ỦY NHIỆM CHI (PAYMENT VOUCHER)' }}
                        </h1>
                        <p class="text-xs font-semibold uppercase text-gray-700 tracking-wider">
                            {{ $this->activePayment->payment_method === 'BANK_TRANSFER' ? 'BANK TRANSFER PAYMENT SETTLEMENT' : 'CASH / PETTY PAYMENT SETTLEMENT' }}
                        </p>
                    </div>

                    <!-- Info Box -->
                    <div class="grid grid-cols-2 gap-6 rounded-lg border border-gray-300 p-4 text-xs">
                        <div class="space-y-1">
                            <div><span class="font-bold">{{ $this->activePayment->payment_type === 'RECEIPT' ? 'Khách Hàng Nộp Tiền:' : 'Đơn Vị Nhận Tiền:' }}</span> {{ $this->activePayment->partner?->legal_name }}</div>
                            <div><span class="font-bold">Mã Số Thuế:</span> {{ $this->activePayment->partner?->tax_code ?? 'N/A' }}</div>
                            <div><span class="font-bold">Địa Chỉ:</span> {{ $this->activePayment->partner?->address ?? 'TP. Hồ Chí Minh, Việt Nam' }}</div>
                            <div><span class="font-bold">Hình Thức:</span> {{ str_replace('_', ' ', $this->activePayment->payment_method) }}</div>
                        </div>
                        <div class="space-y-1">
                            <div><span class="font-bold">Ngân Hàng:</span> {{ $this->activePayment->bank_name ?: 'Quỹ Tiền Mặt' }}</div>
                            <div><span class="font-bold">Số Tài Khoản:</span> {{ $this->activePayment->bank_account_number ?: '---' }}</div>
                            <div><span class="font-bold">Số Tham Chiếu UNC:</span> {{ $this->activePayment->reference_number ?: '---' }}</div>
                            <div><span class="font-bold">Lý Do:</span> {{ $this->activePayment->notes ?: 'Thanh toán cước vận chuyển và dịch vụ logistics' }}</div>
                        </div>
                    </div>

                    <!-- Allocations Table -->
                    <table class="w-full text-xs border border-gray-300">
                        <thead class="bg-gray-100 border-b border-gray-300 font-bold">
                            <tr>
                                <th class="p-2 border-e border-gray-300 text-center w-10">STT</th>
                                <th class="p-2 border-e border-gray-300 text-start">Số Hóa Đơn / Chứng Từ Gốc</th>
                                <th class="p-2 border-e border-gray-300 text-start">Lô Hàng / Diễn Giải</th>
                                <th class="p-2 text-end w-40">Số Tiền Cấn Trừ ({{ $this->activePayment->currency?->code ?? 'USD' }})</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($this->activePayment->allocations as $idx => $alloc)
                                <tr>
                                    <td class="p-2 border-e border-gray-300 text-center">{{ $idx + 1 }}</td>
                                    <td class="p-2 border-e border-gray-300 font-semibold">{{ $alloc->invoice?->invoice_number }}</td>
                                    <td class="p-2 border-e border-gray-300">{{ $alloc->invoice?->shipment?->shipment_number ?? 'Thanh toán trực tiếp' }}</td>
                                    <td class="p-2 text-end font-mono font-bold">{{ number_format($alloc->allocated_amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="p-2 border-e border-gray-300 text-center">1</td>
                                    <td class="p-2 border-e border-gray-300 font-semibold">TẠM ỨNG / GIỮ HỘ</td>
                                    <td class="p-2 border-e border-gray-300">Tiền đặt cọc hoặc tiền chưa phân bổ vào hóa đơn</td>
                                    <td class="p-2 text-end font-mono font-bold">{{ number_format($this->activePayment->amount, 2) }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="border-t-2 border-gray-400 bg-gray-50 font-bold">
                            <tr>
                                <td colspan="3" class="p-2 border-e border-gray-300 text-end uppercase">Tổng Số Tiền Thực Giao Dịch:</td>
                                <td class="p-2 text-end font-mono text-sm">
                                    {{ $this->activePayment->currency?->code ?? 'USD' }} {{ number_format($this->activePayment->amount, 2) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>

                    <!-- Signatures Block -->
                    <div class="grid grid-cols-4 gap-4 pt-10 text-center text-xs">
                        <div class="space-y-12">
                            <span class="font-bold block">NGƯỜI LẬP BIỂU<br><span class="font-normal text-[11px] text-gray-600">(Prepared By)</span></span>
                            <span class="block text-gray-400">....................................</span>
                        </div>
                        <div class="space-y-12">
                            <span class="font-bold block">NGƯỜI NỘP / NHẬN<br><span class="font-normal text-[11px] text-gray-600">(Payer / Payee)</span></span>
                            <span class="block text-gray-400">....................................</span>
                        </div>
                        <div class="space-y-12">
                            <span class="font-bold block">THỦ QUỸ<br><span class="font-normal text-[11px] text-gray-600">(Cashier)</span></span>
                            <span class="block text-gray-400">....................................</span>
                        </div>
                        <div class="space-y-12">
                            <span class="font-bold block">KẾ TOÁN TRƯỞNG<br><span class="font-normal text-[11px] text-gray-600">(Chief Accountant)</span></span>
                            <span class="block text-gray-400">....................................</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
