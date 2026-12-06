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

    <!-- 4 Financial & Invoicing KPI Cards -->
    @php
        $arNorm = \Illuminate\Support\Facades\DB::table('invoices as i')
            ->leftJoin('currencies as c', 'i.currency_id', '=', 'c.id')
            ->where('i.invoice_type', 'CUSTOMER_INVOICE')
            ->where('i.status', '!=', 'CANCELLED')
            ->selectRaw("
                COALESCE(SUM(CASE WHEN c.code = 'VND' THEN i.total_amount ELSE i.total_amount * CASE WHEN i.exchange_rate > 1 THEN i.exchange_rate ELSE 25400 END END), 0) as total_vnd,
                COALESCE(SUM(CASE WHEN c.code = 'VND' THEN i.paid_amount ELSE i.paid_amount * CASE WHEN i.exchange_rate > 1 THEN i.exchange_rate ELSE 25400 END END), 0) as paid_vnd
            ")
            ->first();
        $arTotalVnd = (float) ($arNorm->total_vnd ?? 0);
        $arPaidVnd = (float) ($arNorm->paid_vnd ?? 0);
        $arDueVnd = max(0, $arTotalVnd - $arPaidVnd);
    @endphp
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Total Invoiced (AR)</span>
            <div class="mt-2 flex items-baseline justify-between gap-2">
                <h4 class="text-xl font-bold font-mono text-gray-800 dark:text-white/90 truncate">
                    {{ number_format($arTotalVnd, 0, ',', '.') }}
                </h4>
                <span class="text-xs text-brand-600 dark:text-brand-400 font-medium font-mono shrink-0">VND</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Collected Payments</span>
            <div class="mt-2 flex items-baseline justify-between gap-2">
                <h4 class="text-xl font-bold font-mono text-emerald-600 dark:text-emerald-400 truncate">
                    {{ number_format($arPaidVnd, 0, ',', '.') }}
                </h4>
                <span class="text-xs text-emerald-600 font-medium shrink-0">VND</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Outstanding Receivables</span>
            <div class="mt-2 flex items-baseline justify-between gap-2">
                <h4 class="text-xl font-bold font-mono text-amber-600 dark:text-amber-400 truncate">
                    {{ number_format($arDueVnd, 0, ',', '.') }}
                </h4>
                <span class="text-xs text-amber-600 font-medium shrink-0">VND</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Active Charges Count</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                    {{ \App\Models\ShipmentCharge::count() }}
                </h4>
                <span class="text-xs text-blue-600 font-medium">AR/AP Line Items</span>
            </div>
        </div>
    </div>

    <!-- Main Invoices Table Card -->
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
                        placeholder="Search Invoice #, Partner, Job #..."
                        class="w-full rounded-lg border border-gray-200 bg-transparent py-2 pe-3 ps-9 text-xs text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white/90" />
                </div>

                <!-- Invoice Type Filter -->
                <div class="w-full sm:w-40">
                    <select wire:model.live="selectedType"
                        class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                        <option value="ALL">All Types</option>
                        <option value="CUSTOMER_INVOICE">Customer Invoices (AR)</option>
                        <option value="VENDOR_BILL">Vendor Bills (AP)</option>
                    </select>
                </div>

                <!-- Payment Status Filter -->
                <div class="w-full sm:w-40">
                    <select wire:model.live="selectedPayment"
                        class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                        <option value="ALL">All Payments</option>
                        <option value="UNPAID">Unpaid</option>
                        <option value="PARTIALLY_PAID">Partially Paid</option>
                        <option value="PAID">Fully Paid</option>
                    </select>
                </div>
            </div>

            <!-- New Invoice Button -->
            <button type="button" wire:click="openGenerate"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-xs font-medium text-white shadow-theme-xs hover:bg-brand-600 focus:outline-hidden">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Generate Invoice</span>
            </button>
        </div>

        <!-- Invoices Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-start text-xs text-gray-700 dark:text-gray-300">
                <thead class="border-b border-gray-100 bg-gray-50/75 text-gray-500 dark:border-gray-800 dark:bg-white/2 dark:text-gray-400">
                    <tr>
                        <th class="py-3 px-4 text-start font-semibold">Invoice Number</th>
                        <th class="py-3 px-4 text-start font-semibold">Billed Partner</th>
                        <th class="py-3 px-4 text-start font-semibold">Shipment Job</th>
                        <th class="py-3 px-4 text-start font-semibold">Issue / Due Date</th>
                        <th class="py-3 px-4 text-end font-semibold">Total Amount</th>
                        <th class="py-3 px-4 text-center font-semibold">Payment Status</th>
                        <th class="py-3 px-4 text-end font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($this->invoices as $inv)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-white/2 transition-colors">
                            <!-- Invoice Number -->
                            <td class="py-3.5 px-4 font-mono font-medium text-brand-600 dark:text-brand-400">
                                <button type="button" wire:click="openDetail({{ $inv->id }})" class="hover:underline">
                                    {{ $inv->invoice_number }}
                                </button>
                                <span class="block text-[10px] text-gray-400 font-sans">
                                    {{ $inv->invoice_type === 'CUSTOMER_INVOICE' ? 'Customer AR' : 'Vendor AP' }}
                                </span>
                            </td>

                            <!-- Partner -->
                            <td class="py-3.5 px-4">
                                <div class="font-medium text-gray-800 dark:text-white/90">
                                    {{ $inv->partner?->legal_name }}
                                </div>
                                <div class="text-[11px] text-gray-400 font-mono">
                                    {{ $inv->partner?->partner_code }}
                                </div>
                            </td>

                            <!-- Shipment -->
                            <td class="py-3.5 px-4 font-mono">
                                <span class="font-medium text-gray-800 dark:text-white/90">
                                    {{ $inv->shipment?->shipment_number ?? 'Direct Invoice' }}
                                </span>
                            </td>

                            <!-- Issue / Due Date -->
                            <td class="py-3.5 px-4">
                                <div>Issue: {{ $inv->issue_date ? $inv->issue_date->format('d/m/Y') : '—' }}</div>
                                <div class="text-[11px] text-gray-400">Due: {{ $inv->due_date ? $inv->due_date->format('d/m/Y') : '—' }}</div>
                            </td>

                            <!-- Total & Paid Amount -->
                            <td class="py-3.5 px-4 text-end font-mono">
                                <div class="font-bold text-gray-800 dark:text-white/90">
                                    {{ number_format((float) $inv->total_amount, 2) }} {{ $inv->currency?->code ?? 'USD' }}
                                </div>
                                <div class="text-[11px] {{ (float)$inv->paid_amount >= (float)$inv->total_amount ? 'text-emerald-600' : 'text-gray-400' }}">
                                    Paid: {{ number_format((float) $inv->paid_amount, 2) }}
                                </div>
                            </td>

                            <!-- Payment Status Badge -->
                            <td class="py-3.5 px-4 text-center">
                                @if ($inv->payment_status === 'PAID')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-400">
                                        <span class="size-1.5 rounded-full bg-emerald-500"></span> Fully Paid
                                    </span>
                                @elseif ($inv->payment_status === 'PARTIALLY_PAID')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-blue-50 px-2.5 py-0.5 text-[11px] font-semibold text-blue-700 dark:bg-blue-950/40 dark:text-blue-400">
                                        <span class="size-1.5 rounded-full bg-blue-500"></span> Part Paid
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-amber-700 dark:bg-amber-950/40 dark:text-amber-400">
                                        <span class="size-1.5 rounded-full bg-amber-500"></span> Unpaid
                                    </span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="py-3.5 px-4 text-end">
                                <div class="flex items-center justify-end gap-1.5">
                                    <!-- Print Tax Invoice -->
                                    <button type="button" wire:click="openPrint({{ $inv->id }})"
                                        class="rounded-lg p-1.5 text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-white/5"
                                        title="Print VAT Invoice">
                                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                        </svg>
                                    </button>

                                    <!-- Detail Drawer -->
                                    <button type="button" wire:click="openDetail({{ $inv->id }})"
                                        class="rounded-lg p-1.5 text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5"
                                        title="View Details">
                                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>

                                    <!-- Record Payment -->
                                    @if ($inv->payment_status !== 'PAID')
                                        <button type="button" wire:click="openPayment({{ $inv->id }})"
                                            class="rounded bg-emerald-50 px-2 py-1 text-[11px] font-medium text-emerald-600 hover:bg-emerald-100 dark:bg-emerald-950/40 dark:text-emerald-400"
                                            title="Record Payment Receipt">
                                            Receipt
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                No invoices found. Click <strong class="text-brand-500 font-semibold cursor-pointer" wire:click="openGenerate">Generate Invoice</strong> to bill shipment charges.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $this->invoices->links() }}
        </div>
    </div>

    <!-- Generate Invoice Modal -->
    @if ($showGenerateModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-xs overflow-y-auto"
            @keydown.escape.window="$wire.closeGenerate()">
            <div class="relative w-full max-w-2xl rounded-2xl border border-gray-200 bg-white p-6 shadow-2xl dark:border-gray-800 dark:bg-gray-900 my-8">
                <div class="flex items-center justify-between pb-4 border-b border-gray-100 dark:border-gray-800">
                    <div>
                        <h3 class="text-base font-bold text-gray-800 dark:text-white/90">Generate Invoice / Billing Document</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Compile unbilled approved shipment charges into a formal billing invoice</p>
                    </div>
                    <button type="button" wire:click="closeGenerate" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                </div>

                <form wire:submit="generateInvoice" class="mt-5 space-y-4">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <!-- Select Shipment -->
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Source Shipment Job *</label>
                            <select wire:model.live="selected_shipment_id" class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white/90">
                                <option value="">-- Choose Shipment --</option>
                                @foreach ($this->availableShipments as $s)
                                    <option value="{{ $s->id }}">{{ $s->shipment_number }} — {{ $s->customer?->legal_name }}</option>
                                @endforeach
                            </select>
                            @error('selected_shipment_id') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                        </div>

                        <!-- Select Partner -->
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Bill-to Business Partner *</label>
                            <select wire:model="selected_partner_id" class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white/90">
                                <option value="">-- Choose Partner --</option>
                                @foreach ($this->availablePartners as $p)
                                    <option value="{{ $p->id }}">{{ $p->legal_name }} ({{ $p->partner_code }})</option>
                                @endforeach
                            </select>
                            @error('selected_partner_id') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                        </div>

                        <!-- Invoice Type -->
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Invoice Document Type</label>
                            <select wire:model="invoice_type" class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white/90">
                                <option value="CUSTOMER_INVOICE">Customer Invoice (AR)</option>
                                <option value="VENDOR_BILL">Vendor Bill (AP)</option>
                            </select>
                        </div>

                        <!-- Due Date -->
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Payment Due Date</label>
                            <input type="date" wire:model="due_date" class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white/90" />
                        </div>
                    </div>

                    <!-- Unbilled Charges Checklist -->
                    <div class="pt-3 border-t border-gray-100 dark:border-gray-800">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-gray-400 mb-2">Select Unbilled Charges to Include</h4>
                        <div class="space-y-2 max-h-48 overflow-y-auto">
                            @forelse ($this->unbilledCharges as $ch)
                                <label class="flex items-center justify-between p-2.5 rounded-lg border border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-white/2 hover:bg-gray-100/50 cursor-pointer">
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" wire:model="selected_charge_ids" value="{{ $ch->id }}" class="rounded text-brand-500 focus:ring-brand-500" />
                                        <span class="text-xs font-semibold text-gray-800 dark:text-white/90">{{ $ch->description }}</span>
                                        <span class="text-[10px] text-gray-400">({{ $ch->charge_type }})</span>
                                    </div>
                                    <span class="font-mono font-bold text-xs text-brand-600">
                                        {{ number_format((float)$ch->amount, 2) }} {{ $ch->currency?->code ?? 'USD' }}
                                    </span>
                                </label>
                            @empty
                                <div class="text-center py-4 text-xs text-gray-400">
                                    Select a shipment above to load approved unbilled charges.
                                </div>
                            @endforelse
                        </div>
                        @error('selected_charge_ids') <span class="text-rose-500 text-[11px] block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100 dark:border-gray-800">
                        <button type="button" wire:click="closeGenerate" class="rounded-lg border border-gray-200 px-4 py-2 text-xs font-medium text-gray-600 hover:bg-gray-50 dark:border-gray-800 dark:text-gray-300">
                            Cancel
                        </button>
                        <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2 text-xs font-medium text-white shadow-theme-xs hover:bg-brand-600">
                            Generate & Issue Invoice
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Record Payment Modal -->
    @if ($showPaymentModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-xs"
            @keydown.escape.window="$wire.closePayment()">
            <div class="relative w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-2xl dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-gray-800">
                    <h3 class="text-sm font-bold text-gray-800 dark:text-white/90">Record Payment Receipt</h3>
                    <button type="button" wire:click="closePayment" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                </div>

                <form wire:submit="submitPayment" class="mt-4 space-y-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Receipt Amount *</label>
                        <input type="number" step="0.01" wire:model="payment_amount" class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs font-mono font-bold text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white/90" />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Payment Reference / Bank Transaction</label>
                        <input type="text" wire:model="payment_reference" placeholder="e.g. VCB-TXN-123456" class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white/90" />
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-gray-100 dark:border-gray-800">
                        <button type="button" wire:click="closePayment" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs text-gray-600 hover:bg-gray-50 dark:border-gray-800 dark:text-gray-300">
                            Cancel
                        </button>
                        <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-1.5 text-xs font-medium text-white shadow-theme-xs hover:bg-emerald-700">
                            Confirm Receipt
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Invoice Detail Drawer -->
    @if ($showDetailDrawer && $this->detailInvoice)
        @php $inv = $this->detailInvoice; @endphp
        <div class="fixed inset-0 z-50 overflow-hidden bg-gray-900/50 backdrop-blur-xs"
            @keydown.escape.window="$wire.closeDetail()">
            <div class="fixed inset-y-0 end-0 flex max-w-full ps-10">
                <div class="w-screen max-w-2xl bg-white shadow-2xl dark:bg-gray-900 flex flex-col">
                    <div class="flex items-center justify-between p-6 border-b border-gray-100 dark:border-gray-800">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-lg font-bold font-mono text-brand-600 dark:text-brand-400">
                                    {{ $inv->invoice_number }}
                                </h3>
                                <span class="rounded bg-brand-50 dark:bg-brand-950/40 text-brand-600 px-2 py-0.5 text-xs font-medium">
                                    {{ $inv->payment_status }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                Customer: <strong>{{ $inv->partner?->legal_name }}</strong>
                            </p>
                        </div>
                        <button type="button" wire:click="closeDetail" class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 dark:hover:bg-white/5">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="flex-1 overflow-y-auto p-6 space-y-5 text-xs">
                        <!-- Summary Financials -->
                        <div class="grid grid-cols-3 gap-3 rounded-xl border border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-white/2 p-4 text-center">
                            <div>
                                <span class="text-gray-400">Subtotal</span>
                                <div class="font-mono font-bold text-gray-800 dark:text-white/90 text-sm mt-0.5">{{ number_format((float)$inv->subtotal_amount, 2) }}</div>
                            </div>
                            <div>
                                <span class="text-gray-400">VAT Tax</span>
                                <div class="font-mono font-bold text-gray-800 dark:text-white/90 text-sm mt-0.5">{{ number_format((float)$inv->tax_amount, 2) }}</div>
                            </div>
                            <div>
                                <span class="text-gray-400">Total Invoice</span>
                                <div class="font-mono font-bold text-brand-600 text-sm mt-0.5">{{ number_format((float)$inv->total_amount, 2) }}</div>
                            </div>
                        </div>

                        <!-- Line Items -->
                        <div>
                            <span class="font-bold uppercase tracking-wider text-gray-500 text-[10px] block mb-2">Invoice Line Items:</span>
                            <div class="overflow-x-auto rounded-xl border border-gray-100 dark:border-gray-800">
                                <table class="w-full text-xs">
                                    <thead class="bg-gray-50 dark:bg-white/2 text-gray-500">
                                        <tr>
                                            <th class="py-2 px-3 text-start">Description</th>
                                            <th class="py-2 px-3 text-center">Unit</th>
                                            <th class="py-2 px-3 text-end">Qty</th>
                                            <th class="py-2 px-3 text-end">Rate</th>
                                            <th class="py-2 px-3 text-end">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                        @foreach ($inv->lines as $line)
                                            <tr>
                                                <td class="py-2 px-3 font-medium">{{ $line->description }}</td>
                                                <td class="py-2 px-3 text-center text-gray-500">{{ $line->unit }}</td>
                                                <td class="py-2 px-3 text-end font-mono">{{ number_format((float)$line->quantity, 2) }}</td>
                                                <td class="py-2 px-3 text-end font-mono">{{ number_format((float)$line->unit_price, 2) }}</td>
                                                <td class="py-2 px-3 text-end font-mono font-bold">{{ number_format((float)$line->amount, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Shipment Profitability Snapshot -->
                        @if ($inv->shipment)
                            @php
                                $pnl = app(\App\Services\Billing\ShipmentBillingService::class)->calculateShipmentPnL($inv->shipment);
                            @endphp
                            <div class="p-4 rounded-xl border border-emerald-100 bg-emerald-50/50 dark:border-emerald-900/30 dark:bg-emerald-950/20">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-bold text-emerald-800 dark:text-emerald-300">Shipment Profitability (Job {{ $inv->shipment->shipment_number }})</span>
                                    <span class="rounded bg-emerald-600 text-white font-mono font-bold text-[10px] px-2 py-0.5">
                                        Margin: {{ $pnl['profit_margin_percent'] }}%
                                    </span>
                                </div>
                                <div class="grid grid-cols-3 gap-2 text-center text-xs">
                                    <div>
                                        <span class="text-gray-500">Revenue:</span>
                                        <div class="font-bold font-mono">{{ number_format($pnl['total_revenue_local'], 2) }}</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Cost:</span>
                                        <div class="font-bold font-mono">{{ number_format($pnl['total_cost_local'], 2) }}</div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Gross Profit:</span>
                                        <div class="font-bold font-mono text-emerald-600">+{{ number_format($pnl['gross_profit_local'], 2) }}</div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="p-6 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between">
                        <button type="button" wire:click="openPrint({{ $inv->id }})" class="rounded-lg bg-gray-100 px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300">
                            Print VAT Invoice
                        </button>
                        @if ($inv->payment_status !== 'PAID')
                            <button type="button" wire:click="openPayment({{ $inv->id }})" class="rounded-lg bg-emerald-600 px-4 py-2 text-xs font-medium text-white hover:bg-emerald-700">
                                Record Payment Receipt
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Printable VAT Tax Invoice Layout -->
    @if ($showPrintModal && $this->detailInvoice)
        @php $inv = $this->detailInvoice; @endphp
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/80 backdrop-blur-xs overflow-y-auto"
            @keydown.escape.window="$wire.closePrint()">
            <div class="relative w-full max-w-3xl rounded-2xl bg-white text-gray-900 shadow-2xl p-6 sm:p-8 my-8 print:p-0 print:m-0 print:shadow-none print:w-full">
                <!-- Action bar -->
                <div class="flex items-center justify-between pb-4 mb-4 border-b border-gray-200 print:hidden">
                    <span class="font-mono font-bold text-sm text-brand-600">{{ $inv->invoice_number }}</span>
                    <div class="flex items-center gap-3">
                        <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 rounded-lg bg-brand-500 px-4 py-1.5 text-xs font-medium text-white hover:bg-brand-600 shadow-theme-xs">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            <span>Print VAT Invoice</span>
                        </button>
                        <button type="button" wire:click="closePrint" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                    </div>
                </div>

                <!-- VAT Invoice Container -->
                <div class="font-sans text-xs leading-tight bg-white p-4 border border-gray-300">
                    <!-- Header -->
                    <div class="flex justify-between items-start border-b-2 border-gray-900 pb-3">
                        <div>
                            <h2 class="text-base font-black uppercase text-gray-900">CARGO FMS LOGISTICS CO., LTD</h2>
                            <p class="text-[10px] text-gray-600">Tax Code: 0109988776 | Tel: (+84) 28 3822 5588</p>
                            <p class="text-[10px] text-gray-600">Suite 1205, Diamond Plaza, 34 Le Duan, Dist. 1, Ho Chi Minh City</p>
                        </div>
                        <div class="text-right">
                            <h3 class="text-sm font-black uppercase text-brand-600">FREIGHT TAX INVOICE</h3>
                            <div class="font-mono font-bold text-xs mt-1">NO: {{ $inv->invoice_number }}</div>
                            <div class="text-[10px] text-gray-500">Date: {{ $inv->issue_date?->format('d/m/Y') }}</div>
                        </div>
                    </div>

                    <!-- Customer Info -->
                    <div class="py-3 border-b border-gray-200">
                        <span class="text-[10px] font-bold uppercase text-gray-500">Customer / Billed To:</span>
                        <div class="font-bold text-sm text-gray-900 mt-0.5">{{ $inv->partner?->legal_name }}</div>
                        <div class="text-[11px] text-gray-600">Tax Code: {{ $inv->partner?->tax_code ?? 'N/A' }}</div>
                        <div class="text-[11px] text-gray-500">Shipment Job: {{ $inv->shipment?->shipment_number ?? 'Direct Billing' }}</div>
                    </div>

                    <!-- Items Table -->
                    <div class="py-3 min-h-40">
                        <table class="w-full text-xs">
                            <thead class="border-b-2 border-gray-900 text-[10px] uppercase font-bold bg-gray-50">
                                <tr>
                                    <th class="py-2 px-2 text-start">Description of Service / Freight</th>
                                    <th class="py-2 px-2 text-center">Unit</th>
                                    <th class="py-2 px-2 text-end">Qty</th>
                                    <th class="py-2 px-2 text-end">Unit Price</th>
                                    <th class="py-2 px-2 text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($inv->lines as $line)
                                    <tr>
                                        <td class="py-2 px-2 font-medium">{{ $line->description }}</td>
                                        <td class="py-2 px-2 text-center text-gray-500">{{ $line->unit }}</td>
                                        <td class="py-2 px-2 text-end font-mono">{{ number_format((float)$line->quantity, 2) }}</td>
                                        <td class="py-2 px-2 text-end font-mono">{{ number_format((float)$line->unit_price, 2) }}</td>
                                        <td class="py-2 px-2 text-end font-mono font-bold">{{ number_format((float)$line->amount, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Totals & Bank details -->
                    <div class="border-t-2 border-gray-900 pt-3 grid grid-cols-2">
                        <div class="text-[10px] text-gray-600">
                            <span class="font-bold text-gray-900 block mb-1">Bank Transfer Information:</span>
                            <p>Account Name: CARGO FMS LOGISTICS CO., LTD</p>
                            <p>Account No (USD): 0071 0008 99999 (Vietcombank HCMC)</p>
                            <p>Swift Code: BFTVVNVX</p>
                        </div>
                        <div class="text-right space-y-1 font-mono text-xs">
                            <div>Subtotal: {{ number_format((float)$inv->subtotal_amount, 2) }} {{ $inv->currency?->code ?? 'USD' }}</div>
                            <div>VAT (8% / 10%): {{ number_format((float)$inv->tax_amount, 2) }} {{ $inv->currency?->code ?? 'USD' }}</div>
                            <div class="text-sm font-black text-gray-900 border-t border-gray-300 pt-1">
                                Total: {{ number_format((float)$inv->total_amount, 2) }} {{ $inv->currency?->code ?? 'USD' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
