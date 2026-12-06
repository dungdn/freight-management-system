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
            Tất Cả Hóa Đơn Nhà Cung Cấp (All Vendor Bills)
        </button>
        <button type="button" wire:click="setTab('MATCHED')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'MATCHED' ? 'border-blue-600 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Đã Đối Chiếu Job (Matched to Shipments)
        </button>
        <button type="button" wire:click="setTab('APPROVED')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'APPROVED' ? 'border-amber-600 text-amber-600 dark:text-amber-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Chờ Chi Tiền (Approved for Disbursement)
        </button>
        <button type="button" wire:click="setTab('PAID')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'PAID' ? 'border-emerald-600 text-emerald-600 dark:text-emerald-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Đã Thanh Toán (Paid & Settled)
        </button>
    </div>

    <!-- 4 KPI Overview Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Total Vendor Bills</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                    {{ $this->stats['total_bills'] }}
                </h4>
                <span class="text-xs text-brand-600 dark:text-brand-400 font-medium">Hãng tàu / Xe / Cảng</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Outstanding Payables (USD)</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-rose-600 dark:text-rose-400 font-mono">
                    ${{ number_format($this->stats['unpaid_amount_usd'], 2) }}
                </h4>
                <span class="text-xs text-rose-600 font-medium">Công Nợ Phải Trả</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Approved for Payment</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-amber-600 dark:text-amber-400 font-mono">
                    {{ $this->stats['approved_for_disbursement'] }}
                </h4>
                <span class="text-xs text-amber-600 font-medium">Đã Duyệt Chi</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Settled Bills</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 font-mono">
                    {{ $this->stats['paid_bills'] }}
                </h4>
                <span class="text-xs text-emerald-600 font-medium">Đã Quyết Toán</span>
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
                        placeholder="Tìm theo số Bill, nhà cung cấp, Job No..."
                        class="w-full rounded-xl border border-gray-200 bg-transparent py-2.5 ps-10 pe-4 text-xs text-gray-800 outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white" />
                    <svg class="absolute start-3 top-3 size-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                <select wire:model.live="selectedVendor"
                    class="rounded-xl border border-gray-200 bg-transparent py-2.5 px-3 text-xs text-gray-800 outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white dark:bg-gray-900">
                    <option value="ALL">Tất cả Nhà Cung Cấp (Vendors)</option>
                    @foreach ($this->vendors as $vendor)
                        <option value="{{ $vendor->id }}">{{ $vendor->display_name ?? $vendor->legal_name }}</option>
                    @endforeach
                </select>

                <select wire:model.live="selectedPayment"
                    class="rounded-xl border border-gray-200 bg-transparent py-2.5 px-3 text-xs text-gray-800 outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white dark:bg-gray-900">
                    <option value="ALL">Trạng thái thanh toán (All)</option>
                    <option value="UNPAID">Chưa thanh toán (UNPAID)</option>
                    <option value="PARTIALLY_PAID">Thanh toán một phần (PARTIAL)</option>
                    <option value="PAID">Đã quyết toán (PAID)</option>
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2.5">
                <button type="button" wire:click="openMatchModal"
                    class="inline-flex items-center gap-2 rounded-xl border border-blue-600 bg-blue-50 px-4 py-2.5 text-xs font-semibold text-blue-700 hover:bg-blue-100 dark:border-blue-500/40 dark:bg-blue-950/30 dark:text-blue-300">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                    3-Way Job Matching
                </button>

                <button type="button" wire:click="openCreateModal"
                    class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-4 py-2.5 text-xs font-semibold text-white shadow-theme-xs hover:bg-brand-600">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Thêm Hóa Đơn Phải Trả
                </button>
            </div>
        </div>
    </div>

    <!-- Main Vendor Bills Table -->
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="overflow-x-auto">
            <table class="w-full text-start text-xs text-gray-600 dark:text-gray-300">
                <thead class="border-b border-gray-200 bg-gray-50/60 font-semibold text-gray-700 dark:border-gray-800 dark:bg-white/5 dark:text-gray-200">
                    <tr>
                        <th class="py-3.5 ps-5 pe-3 text-start">Số Bill / Ngày lập</th>
                        <th class="px-3 py-3.5 text-start">Nhà Cung Cấp (Vendor/Carrier)</th>
                        <th class="px-3 py-3.5 text-start">Job Lô Hàng (Shipment)</th>
                        <th class="px-3 py-3.5 text-start">Kỳ Hạn (Due Date)</th>
                        <th class="px-3 py-3.5 text-end">Tổng Tiền (Total)</th>
                        <th class="px-3 py-3.5 text-end">Đã Thanh Toán</th>
                        <th class="px-3 py-3.5 text-center">Duyệt Chi</th>
                        <th class="px-3 py-3.5 text-center">Thanh Toán</th>
                        <th class="py-3.5 ps-3 pe-5 text-end">Thao Tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($this->vendorBills as $bill)
                        <tr class="hover:bg-gray-50/80 dark:hover:bg-white/2 transition-colors">
                            <td class="py-3.5 ps-5 pe-3">
                                <div class="font-semibold text-gray-800 dark:text-white">
                                    {{ $bill->invoice_number }}
                                </div>
                                <div class="text-[11px] text-gray-400">
                                    {{ $bill->issue_date ? \Carbon\Carbon::parse($bill->issue_date)->format('d/m/Y') : 'N/A' }}
                                </div>
                            </td>
                            <td class="px-3 py-3.5">
                                <div class="font-medium text-gray-800 dark:text-white truncate max-w-[200px]" title="{{ $bill->partner?->legal_name }}">
                                    {{ $bill->partner?->display_name ?? $bill->partner?->legal_name ?? 'N/A' }}
                                </div>
                                <div class="text-[10px] text-gray-400 font-mono">
                                    MST: {{ $bill->partner?->tax_code ?? 'N/A' }}
                                </div>
                            </td>
                            <td class="px-3 py-3.5">
                                @if ($bill->shipment)
                                    <span class="inline-flex items-center gap-1.5 rounded-lg bg-blue-50 px-2 py-0.5 text-[11px] font-semibold text-blue-700 dark:bg-blue-950/40 dark:text-blue-300">
                                        <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                        </svg>
                                        {{ $bill->shipment->shipment_number }}
                                    </span>
                                @else
                                    <span class="text-gray-400 italic">Direct / Overhead</span>
                                @endif
                            </td>
                            <td class="px-3 py-3.5">
                                @if ($bill->due_date)
                                    <div class="text-xs {{ \Carbon\Carbon::parse($bill->due_date)->isPast() && $bill->payment_status !== 'PAID' ? 'text-rose-600 font-semibold' : 'text-gray-600 dark:text-gray-400' }}">
                                        {{ \Carbon\Carbon::parse($bill->due_date)->format('d/m/Y') }}
                                    </div>
                                @else
                                    <span class="text-gray-400">---</span>
                                @endif
                            </td>
                            <td class="px-3 py-3.5 text-end font-mono font-bold text-gray-800 dark:text-white">
                                {{ $bill->currency?->code ?? 'USD' }} {{ number_format($bill->total_amount, 2) }}
                            </td>
                            <td class="px-3 py-3.5 text-end font-mono text-emerald-600 dark:text-emerald-400">
                                {{ $bill->currency?->code ?? 'USD' }} {{ number_format($bill->paid_amount, 2) }}
                            </td>
                            <td class="px-3 py-3.5 text-center">
                                @if ($bill->status === 'APPROVED')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-400">
                                        Đã Duyệt Chi
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2.5 py-0.5 text-[11px] font-medium text-gray-600 dark:bg-white/10 dark:text-gray-300">
                                        Chờ Duyệt
                                    </span>
                                @endif
                            </td>
                            <td class="px-3 py-3.5 text-center">
                                @if ($bill->payment_status === 'PAID')
                                    <span class="inline-flex rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-semibold text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300">
                                        PAID
                                    </span>
                                @elseif ($bill->payment_status === 'PARTIALLY_PAID')
                                    <span class="inline-flex rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-semibold text-amber-800 dark:bg-amber-950/50 dark:text-amber-300">
                                        PARTIAL
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-rose-100 px-2 py-0.5 text-[10px] font-semibold text-rose-800 dark:bg-rose-950/50 dark:text-rose-300">
                                        UNPAID
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 ps-3 pe-5 text-end">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" wire:click="openDetailDrawer({{ $bill->id }})" title="Chi tiết"
                                        class="rounded-lg p-1.5 text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-white/5 dark:text-gray-400">
                                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>

                                    @if ($bill->payment_status !== 'PAID')
                                        <button type="button" wire:click="openPaymentModal({{ $bill->id }})" title="Thanh Toán Chi"
                                            class="rounded-lg p-1.5 text-emerald-600 hover:bg-emerald-50 dark:hover:bg-emerald-950/30">
                                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                        </button>
                                    @endif

                                    <button type="button" wire:click="openPrintModal({{ $bill->id }})" title="In Phiếu Đối Chiếu & Đề Nghị Chi"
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
                            <td colspan="9" class="py-10 text-center text-gray-400">
                                Chưa có hóa đơn nhà cung cấp nào. Nhấn "Thêm Hóa Đơn Phải Trả" hoặc "3-Way Job Matching" để bắt đầu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-200 p-4 dark:border-gray-800">
            {{ $this->vendorBills->links() }}
        </div>
    </div>

    <!-- MODAL 1: 3-Way Job Matching (Shipment Charges to Vendor Bill) -->
    @if ($showMatchModal)
        <div class="fixed inset-0 z-999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-2xl rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 dark:border dark:border-gray-800 space-y-5">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3 dark:border-gray-800">
                    <h3 class="text-base font-bold text-gray-800 dark:text-white">
                        Đối Chiếu 3 Bên & Tạo Hóa Đơn Phải Trả (3-Way Matching)
                    </h3>
                    <button type="button" wire:click="closeMatchModal" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Chọn Lô Hàng (Shipment Job) *</label>
                        <select wire:model.live="match_shipment_id"
                            class="w-full rounded-xl border border-gray-200 bg-transparent p-2.5 text-xs text-gray-800 dark:border-gray-800 dark:text-white dark:bg-gray-800">
                            <option value="">-- Chọn Shipment --</option>
                            @foreach ($this->shipments as $sh)
                                <option value="{{ $sh->id }}">{{ $sh->shipment_number }} ({{ $sh->origin_code }} -> {{ $sh->destination_code }})</option>
                            @endforeach
                        </select>
                        @error('match_shipment_id') <span class="text-[11px] text-rose-500">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Nhà Cung Cấp / Hãng Tàu (Vendor) *</label>
                        <select wire:model.live="match_vendor_id"
                            class="w-full rounded-xl border border-gray-200 bg-transparent p-2.5 text-xs text-gray-800 dark:border-gray-800 dark:text-white dark:bg-gray-800">
                            <option value="">-- Chọn Nhà Cung Cấp --</option>
                            @foreach ($this->vendors as $v)
                                <option value="{{ $v->id }}">{{ $v->display_name ?? $v->legal_name }}</option>
                            @endforeach
                        </select>
                        @error('match_vendor_id') <span class="text-[11px] text-rose-500">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Available Payable Charges Selection -->
                <div class="space-y-2">
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">
                        Chi Phí Đầu Vào Đã Ước Tính (Estimated Payable Charges):
                    </label>

                    @if (!empty($this->availablePayableCharges))
                        <div class="max-h-56 overflow-y-auto rounded-xl border border-gray-200 dark:border-gray-800 divide-y divide-gray-100 dark:divide-gray-800">
                            @foreach ($this->availablePayableCharges as $charge)
                                <label class="flex items-center justify-between p-3 hover:bg-gray-50 dark:hover:bg-white/2 cursor-pointer">
                                    <div class="flex items-center gap-3">
                                        <input type="checkbox" wire:model="selected_charge_ids" value="{{ $charge['id'] }}"
                                            class="rounded border-gray-300 text-brand-600 focus:ring-brand-500" />
                                        <div>
                                            <div class="font-medium text-xs text-gray-800 dark:text-white">{{ $charge['description'] }}</div>
                                            <div class="text-[10px] text-gray-400">Qty: {{ $charge['quantity'] }} {{ $charge['unit'] }} &times; ${{ number_format($charge['unit_price'], 2) }}</div>
                                        </div>
                                    </div>
                                    <div class="font-mono font-bold text-xs text-gray-800 dark:text-white">
                                        ${{ number_format($charge['total_amount'], 2) }}
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-xl border border-dashed border-gray-200 p-4 text-center text-xs text-gray-400 dark:border-gray-800">
                            @if ($match_shipment_id && $match_vendor_id)
                                Không tìm thấy khoản chi phí PAYABLE nào chưa xuất hóa đơn cho vendor này trong lô hàng.
                            @else
                                Vui lòng chọn Lô Hàng và Nhà Cung Cấp để tải danh sách chi phí đối chiếu.
                            @endif
                        </div>
                    @endif
                    @error('selected_charge_ids') <span class="text-[11px] text-rose-500">{{ $message }}</span> @enderror
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100 dark:border-gray-800">
                    <button type="button" wire:click="closeMatchModal"
                        class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-800 dark:text-gray-300">
                        Hủy Bỏ
                    </button>
                    <button type="button" wire:click="saveMatchedBill"
                        class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-600">
                        Xác Nhận Đối Chiếu & Sinh Hóa Đơn
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 2: Direct Vendor Bill Creation -->
    @if ($showCreateModal)
        <div class="fixed inset-0 z-999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-3xl rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 dark:border dark:border-gray-800 space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3 dark:border-gray-800">
                    <h3 class="text-base font-bold text-gray-800 dark:text-white">
                        Tạo Mới Hóa Đơn Nhà Cung Cấp (Carrier / Vendor Bill)
                    </h3>
                    <button type="button" wire:click="closeCreateModal" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Nhà Cung Cấp (Vendor) *</label>
                        <select wire:model="selected_vendor_id"
                            class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white dark:bg-gray-800">
                            <option value="">-- Chọn Nhà Cung Cấp --</option>
                            @foreach ($this->vendors as $v)
                                <option value="{{ $v->id }}">{{ $v->display_name ?? $v->legal_name }}</option>
                            @endforeach
                        </select>
                        @error('selected_vendor_id') <span class="text-[10px] text-rose-500">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Lô Hàng Liên Quan (Optional)</label>
                        <select wire:model="selected_shipment_id"
                            class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white dark:bg-gray-800">
                            <option value="">-- Không gắn Job cụ thể --</option>
                            @foreach ($this->shipments as $sh)
                                <option value="{{ $sh->id }}">{{ $sh->shipment_number }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Số Hóa Đơn Nhà Cung Cấp (Bill No.)</label>
                        <input type="text" wire:model="bill_number" placeholder="Để trống để tự sinh BILL26-xxxxx"
                            class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white" />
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
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Ngày Hóa Đơn (Issue Date) *</label>
                        <input type="date" wire:model="issue_date"
                            class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white" />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Hạn Thanh Toán (Due Date) *</label>
                        <input type="date" wire:model="due_date"
                            class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white" />
                    </div>
                </div>

                <!-- Lines Table -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-gray-700 dark:text-gray-300">Chi Tiết Hạng Mục Chi Phí (Payable Line Items):</span>
                        <button type="button" wire:click="addLine" class="text-xs text-brand-600 hover:underline font-medium">+ Thêm dòng chi phí</button>
                    </div>

                    <div class="rounded-xl border border-gray-200 dark:border-gray-800 overflow-hidden">
                        <table class="w-full text-xs">
                            <thead class="bg-gray-50 dark:bg-white/5 border-b border-gray-200 dark:border-gray-800 text-gray-600 dark:text-gray-300">
                                <tr>
                                    <th class="p-2 text-start">Diễn Giải Chi Phí</th>
                                    <th class="p-2 w-20 text-start">ĐVT</th>
                                    <th class="p-2 w-20 text-end">Số Lượng</th>
                                    <th class="p-2 w-28 text-end">Đơn Giá</th>
                                    <th class="p-2 w-20 text-end">Thuế %</th>
                                    <th class="p-2 w-10 text-center"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                @foreach ($lines as $index => $line)
                                    <tr>
                                        <td class="p-2">
                                            <input type="text" wire:model="lines.{{ $index }}.description" placeholder="Mô tả chi phí..."
                                                class="w-full rounded-lg border border-gray-200 p-1.5 text-xs dark:border-gray-800 dark:bg-transparent dark:text-white" />
                                        </td>
                                        <td class="p-2">
                                            <input type="text" wire:model="lines.{{ $index }}.unit"
                                                class="w-full rounded-lg border border-gray-200 p-1.5 text-xs text-center dark:border-gray-800 dark:bg-transparent dark:text-white" />
                                        </td>
                                        <td class="p-2">
                                            <input type="number" step="0.01" wire:model="lines.{{ $index }}.quantity"
                                                class="w-full rounded-lg border border-gray-200 p-1.5 text-xs text-end dark:border-gray-800 dark:bg-transparent dark:text-white" />
                                        </td>
                                        <td class="p-2">
                                            <input type="number" step="0.01" wire:model="lines.{{ $index }}.unit_price"
                                                class="w-full rounded-lg border border-gray-200 p-1.5 text-xs text-end dark:border-gray-800 dark:bg-transparent dark:text-white" />
                                        </td>
                                        <td class="p-2">
                                            <input type="number" step="0.01" wire:model="lines.{{ $index }}.tax_rate"
                                                class="w-full rounded-lg border border-gray-200 p-1.5 text-xs text-end dark:border-gray-800 dark:bg-transparent dark:text-white" />
                                        </td>
                                        <td class="p-2 text-center">
                                            <button type="button" wire:click="removeLine({{ $index }})" class="text-rose-500 hover:text-rose-700">&times;</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Ghi Chú (Remarks)</label>
                    <textarea wire:model="remarks" rows="2" placeholder="Ghi chú thanh toán hoặc số tham chiếu hóa đơn..."
                        class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100 dark:border-gray-800">
                    <button type="button" wire:click="closeCreateModal"
                        class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-800 dark:text-gray-300">
                        Đóng
                    </button>
                    <button type="button" wire:click="saveDirectBill"
                        class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-600">
                        Lưu Hóa Đơn Nhà Cung Cấp
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- DRAWER: Vendor Bill Details -->
    @if ($showDetailDrawer && $this->activeBill)
        <div class="fixed inset-0 z-999 flex justify-end bg-gray-900/50 backdrop-blur-xs">
            <div class="w-full max-w-xl h-full bg-white dark:bg-gray-900 shadow-2xl p-6 overflow-y-auto space-y-5">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4 dark:border-gray-800">
                    <div>
                        <span class="text-xs font-semibold text-brand-600 uppercase">Vendor Bill Details</span>
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">{{ $this->activeBill->invoice_number }}</h3>
                    </div>
                    <button type="button" wire:click="closeDetailDrawer" class="text-gray-400 hover:text-gray-600 text-xl">&times;</button>
                </div>

                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/2">
                        <span class="text-gray-400 block text-[10px] uppercase font-semibold">Nhà Cung Cấp</span>
                        <span class="font-bold text-gray-800 dark:text-white">{{ $this->activeBill->partner?->legal_name }}</span>
                        <span class="text-gray-500 block text-[11px]">MST: {{ $this->activeBill->partner?->tax_code ?? 'N/A' }}</span>
                    </div>

                    <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/2">
                        <span class="text-gray-400 block text-[10px] uppercase font-semibold">Job Lô Hàng</span>
                        @if ($this->activeBill->shipment)
                            <span class="font-bold text-blue-600">{{ $this->activeBill->shipment->shipment_number }}</span>
                            <span class="text-gray-500 block text-[11px]">{{ $this->activeBill->shipment->origin_code }} -> {{ $this->activeBill->shipment->destination_code }}</span>
                        @else
                            <span class="text-gray-500 italic">Chi phí chung / Direct</span>
                        @endif
                    </div>

                    <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/2">
                        <span class="text-gray-400 block text-[10px] uppercase font-semibold">Ngày Phát Hành / Kỳ Hạn</span>
                        <span class="font-medium text-gray-800 dark:text-white">
                            {{ $this->activeBill->issue_date ? \Carbon\Carbon::parse($this->activeBill->issue_date)->format('d/m/Y') : 'N/A' }}
                            &rarr;
                            {{ $this->activeBill->due_date ? \Carbon\Carbon::parse($this->activeBill->due_date)->format('d/m/Y') : 'N/A' }}
                        </span>
                    </div>

                    <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/2">
                        <span class="text-gray-400 block text-[10px] uppercase font-semibold">Trạng Thái & Duyệt Chi</span>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="rounded px-2 py-0.5 text-[10px] font-semibold {{ $this->activeBill->status === 'APPROVED' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $this->activeBill->status }}
                            </span>
                            <span class="rounded px-2 py-0.5 text-[10px] font-semibold {{ $this->activeBill->payment_status === 'PAID' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                {{ $this->activeBill->payment_status }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Lines Table -->
                <div class="space-y-2">
                    <span class="text-xs font-semibold text-gray-700 dark:text-gray-300">Chi Tiết Hạng Mục Chi:</span>
                    <div class="rounded-xl border border-gray-100 dark:border-gray-800 overflow-hidden">
                        <table class="w-full text-xs">
                            <thead class="bg-gray-50 dark:bg-white/5 border-b border-gray-100 dark:border-gray-800 text-gray-500">
                                <tr>
                                    <th class="p-2 text-start">Khoản Mục</th>
                                    <th class="p-2 text-end">SL &times; Đơn Giá</th>
                                    <th class="p-2 text-end">Thành Tiền</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                @foreach ($this->activeBill->lines as $line)
                                    <tr>
                                        <td class="p-2">
                                            <div class="font-medium text-gray-800 dark:text-white">{{ $line->description }}</div>
                                            <div class="text-[10px] text-gray-400">{{ $line->unit }}</div>
                                        </td>
                                        <td class="p-2 text-end text-gray-600 dark:text-gray-300 font-mono">
                                            {{ $line->quantity }} &times; ${{ number_format($line->unit_price, 2) }}
                                        </td>
                                        <td class="p-2 text-end font-bold text-gray-800 dark:text-white font-mono">
                                            ${{ number_format($line->total_amount, 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-gray-50/50 dark:bg-white/2 border-t border-gray-100 dark:border-gray-800 font-semibold">
                                <tr>
                                    <td colspan="2" class="p-2 text-end text-gray-600">Tổng Cộng (Total):</td>
                                    <td class="p-2 text-end text-sm font-bold font-mono text-gray-800 dark:text-white">
                                        {{ $this->activeBill->currency?->code ?? 'USD' }} {{ number_format($this->activeBill->total_amount, 2) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="p-2 text-end text-gray-600">Đã Thanh Toán (Paid):</td>
                                    <td class="p-2 text-end text-sm font-bold font-mono text-emerald-600">
                                        {{ $this->activeBill->currency?->code ?? 'USD' }} {{ number_format($this->activeBill->paid_amount, 2) }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                @if ($this->activeBill->remarks)
                    <div class="rounded-xl bg-gray-50 p-3 text-xs dark:bg-white/2">
                        <span class="text-gray-400 block text-[10px] uppercase font-semibold">Ghi Chú / Lịch Sử Chi:</span>
                        <pre class="mt-1 font-mono text-[11px] whitespace-pre-wrap text-gray-700 dark:text-gray-300">{{ $this->activeBill->remarks }}</pre>
                    </div>
                @endif

                <!-- Drawer Action Buttons -->
                <div class="flex items-center justify-between gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <button type="button" wire:click="openPrintModal({{ $this->activeBill->id }})"
                        class="rounded-xl border border-purple-600 bg-purple-50 px-4 py-2 text-xs font-semibold text-purple-700 hover:bg-purple-100 dark:bg-purple-950/30 dark:text-purple-300">
                        In Phiếu Đề Nghị Chi
                    </button>

                    <div class="flex items-center gap-2">
                        @if ($this->activeBill->payment_status !== 'PAID')
                            <button type="button" wire:click="openPaymentModal({{ $this->activeBill->id }})"
                                class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700">
                                Thanh Toán Ngay
                            </button>
                        @endif

                        <button type="button" wire:click="approveForDisbursement({{ $this->activeBill->id }})"
                            class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-600">
                            Duyệt Chi Tiền
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 3: Record Vendor Payment / Settlement -->
    @if ($showPaymentModal && $this->activeBill)
        <div class="fixed inset-0 z-999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 dark:border dark:border-gray-800 space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3 dark:border-gray-800">
                    <h3 class="text-base font-bold text-gray-800 dark:text-white">
                        Ghi Nhận Thanh Toán Cho Nhà Cung Cấp
                    </h3>
                    <button type="button" wire:click="closePaymentModal" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                </div>

                <div class="rounded-xl bg-gray-50 p-3 text-xs dark:bg-white/2 space-y-1">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Hóa Đơn:</span>
                        <span class="font-bold text-gray-800 dark:text-white">{{ $this->activeBill->invoice_number }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Nhà Cung Cấp:</span>
                        <span class="font-medium text-gray-800 dark:text-white">{{ $this->activeBill->partner?->display_name ?? $this->activeBill->partner?->legal_name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Tổng Tiền / Còn Phải Trả:</span>
                        <span class="font-mono font-bold text-rose-600">
                            {{ $this->activeBill->currency?->code ?? 'USD' }}
                            {{ number_format(max(0, $this->activeBill->total_amount - $this->activeBill->paid_amount), 2) }}
                        </span>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Số Tiền Thanh Toán (Payment Amount) *</label>
                    <input type="number" step="0.01" wire:model="payment_amount"
                        class="w-full rounded-xl border border-gray-200 bg-transparent p-2.5 text-xs text-gray-800 font-mono font-bold dark:border-gray-800 dark:text-white" />
                    @error('payment_amount') <span class="text-[10px] text-rose-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Tham Chiếu Chuyển Khoản (Bank Ref / Voucher)</label>
                    <input type="text" wire:model="payment_reference" placeholder="Số UNC, mã giao dịch ngân hàng..."
                        class="w-full rounded-xl border border-gray-200 bg-transparent p-2.5 text-xs text-gray-800 dark:border-gray-800 dark:text-white" />
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100 dark:border-gray-800">
                    <button type="button" wire:click="closePaymentModal"
                        class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-800 dark:text-gray-300">
                        Hủy
                    </button>
                    <button type="button" wire:click="recordVendorSettlement"
                        class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700">
                        Xác Nhận Chi Tiền
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 4: Printable Payment Request & Cost Matching Voucher -->
    @if ($showPrintModal && $this->activeBill)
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
                            <p class="text-xs text-gray-600">Tel: (028) 3840 9999 | Email: ap@cargofms.com | MST: 0314567890</p>
                        </div>
                        <div class="text-end">
                            <div class="inline-block rounded border border-gray-800 px-3 py-1 font-mono font-bold text-sm bg-gray-100">
                                {{ $this->activeBill->invoice_number }}
                            </div>
                            <div class="text-xs text-gray-600 mt-1">
                                Ngày / Date: {{ $this->activeBill->issue_date ? \Carbon\Carbon::parse($this->activeBill->issue_date)->format('d/m/Y') : now()->format('d/m/Y') }}
                            </div>
                        </div>
                    </div>

                    <!-- Title -->
                    <div class="text-center space-y-1">
                        <h1 class="text-lg font-black uppercase tracking-wider">
                            PHIẾU ĐỀ NGHỊ THANH TOÁN & ĐỐI CHIẾU CÔNG NỢ NHÀ CUNG CẤP
                        </h1>
                        <p class="text-xs font-semibold uppercase text-gray-700 tracking-wider">
                            VENDOR PAYMENT REQUEST & COST 3-WAY MATCHING VOUCHER
                        </p>
                    </div>

                    <!-- Vendor & Job Info -->
                    <div class="grid grid-cols-2 gap-6 rounded-lg border border-gray-300 p-4 text-xs">
                        <div class="space-y-1">
                            <div><span class="font-bold">Đơn Vị Thụ Hưởng / Vendor:</span> {{ $this->activeBill->partner?->legal_name }}</div>
                            <div><span class="font-bold">Mã Số Thuế / Tax Code:</span> {{ $this->activeBill->partner?->tax_code ?? 'N/A' }}</div>
                            <div><span class="font-bold">Địa Chỉ / Address:</span> {{ $this->activeBill->partner?->address ?? 'Ho Chi Minh City, Vietnam' }}</div>
                            <div><span class="font-bold">Hạn Thanh Toán / Due Date:</span> {{ $this->activeBill->due_date ? \Carbon\Carbon::parse($this->activeBill->due_date)->format('d/m/Y') : 'N/A' }}</div>
                        </div>
                        <div class="space-y-1">
                            <div><span class="font-bold">Số Lô Hàng / Shipment Job:</span> {{ $this->activeBill->shipment?->shipment_number ?? 'Direct Cost / Administrative' }}</div>
                            <div><span class="font-bold">Cảng Đi &rarr; Cảng Đến:</span> {{ $this->activeBill->shipment?->origin_code ?? '---' }} &rarr; {{ $this->activeBill->shipment?->destination_code ?? '---' }}</div>
                            <div><span class="font-bold">Chủ Hàng / Customer:</span> {{ $this->activeBill->shipment?->customer?->display_name ?? '---' }}</div>
                            <div><span class="font-bold">Hãng Vận Tải / Carrier:</span> {{ $this->activeBill->shipment?->carrier?->display_name ?? '---' }}</div>
                        </div>
                    </div>

                    <!-- Cost Lines Table -->
                    <table class="w-full text-xs border border-gray-300">
                        <thead class="bg-gray-100 border-b border-gray-300 font-bold">
                            <tr>
                                <th class="p-2 border-e border-gray-300 text-center w-10">STT</th>
                                <th class="p-2 border-e border-gray-300 text-start">Nội Dung Chi Phí (Cost Description)</th>
                                <th class="p-2 border-e border-gray-300 text-center w-20">ĐVT</th>
                                <th class="p-2 border-e border-gray-300 text-end w-20">Số Lượng</th>
                                <th class="p-2 border-e border-gray-300 text-end w-28">Đơn Giá</th>
                                <th class="p-2 text-end w-32">Thành Tiền ({{ $this->activeBill->currency?->code ?? 'USD' }})</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($this->activeBill->lines as $idx => $line)
                                <tr>
                                    <td class="p-2 border-e border-gray-300 text-center">{{ $idx + 1 }}</td>
                                    <td class="p-2 border-e border-gray-300">
                                        <div class="font-semibold">{{ $line->description }}</div>
                                    </td>
                                    <td class="p-2 border-e border-gray-300 text-center">{{ $line->unit }}</td>
                                    <td class="p-2 border-e border-gray-300 text-end font-mono">{{ number_format($line->quantity, 2) }}</td>
                                    <td class="p-2 border-e border-gray-300 text-end font-mono">{{ number_format($line->unit_price, 2) }}</td>
                                    <td class="p-2 text-end font-mono font-bold">{{ number_format($line->total_amount, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="border-t-2 border-gray-400 bg-gray-50 font-bold">
                            <tr>
                                <td colspan="5" class="p-2 border-e border-gray-300 text-end uppercase">Tổng Cộng Tiền Phải Trả (Total Payable Amount):</td>
                                <td class="p-2 text-end font-mono text-sm">
                                    {{ $this->activeBill->currency?->code ?? 'USD' }} {{ number_format($this->activeBill->total_amount, 2) }}
                                </td>
                            </tr>
                            <tr>
                                <td colspan="5" class="p-2 border-e border-gray-300 text-end uppercase">Số Tiền Đã Thanh Toán (Paid to Date):</td>
                                <td class="p-2 text-end font-mono text-sm text-emerald-700">
                                    {{ $this->activeBill->currency?->code ?? 'USD' }} {{ number_format($this->activeBill->paid_amount, 2) }}
                                </td>
                            </tr>
                            <tr>
                                <td colspan="5" class="p-2 border-e border-gray-300 text-end uppercase text-rose-700">Số Tiền Đề Nghị Chi Lần Này (Remaining Balance Due):</td>
                                <td class="p-2 text-end font-mono text-sm text-rose-700">
                                    {{ $this->activeBill->currency?->code ?? 'USD' }} {{ number_format(max(0, $this->activeBill->total_amount - $this->activeBill->paid_amount), 2) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>

                    <!-- Signatures Block -->
                    <div class="grid grid-cols-4 gap-4 pt-10 text-center text-xs">
                        <div class="space-y-12">
                            <span class="font-bold block">NGƯỜI LẬP PHIẾU<br><span class="font-normal text-[11px] text-gray-600">(Prepared By)</span></span>
                            <span class="block text-gray-400">....................................</span>
                        </div>
                        <div class="space-y-12">
                            <span class="font-bold block">KẾ TOÁN ĐỐI CHIẾU<br><span class="font-normal text-[11px] text-gray-600">(AP Accountant)</span></span>
                            <span class="block text-gray-400">....................................</span>
                        </div>
                        <div class="space-y-12">
                            <span class="font-bold block">KẾ TOÁN TRƯỞNG<br><span class="font-normal text-[11px] text-gray-600">(Chief Accountant)</span></span>
                            <span class="block text-gray-400">....................................</span>
                        </div>
                        <div class="space-y-12">
                            <span class="font-bold block">GIÁM ĐỐC DUYỆT CHI<br><span class="font-normal text-[11px] text-gray-600">(Managing Director)</span></span>
                            <span class="block text-gray-400">....................................</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
