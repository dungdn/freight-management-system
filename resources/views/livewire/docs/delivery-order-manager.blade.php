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

    <!-- 4 Delivery Order KPI Overview Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Total D/O Generated</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                    {{ $stats['total'] }}
                </h4>
                <span class="text-xs text-brand-600 dark:text-brand-400 font-medium">Inbound Orders</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Draft / In Preparation</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-amber-600 dark:text-amber-400">
                    {{ $stats['draft'] }}
                </h4>
                <span class="text-xs text-amber-600 font-medium">Pending Invoicing</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Issued to Consignee</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                    {{ $stats['issued'] }}
                </h4>
                <span class="text-xs text-blue-600 font-medium">Official D/O Ready</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">e-DO Released to Terminal</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                    {{ $stats['released'] }}
                </h4>
                <span class="text-xs text-emerald-600 font-medium">Electronic Clearance</span>
            </div>
        </div>
    </div>

    <!-- Main Delivery Order Table Card -->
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
                        placeholder="Search D/O #, Job #, Consignee, Container..."
                        class="w-full rounded-lg border border-gray-200 bg-transparent py-2 pe-3 ps-9 text-xs text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white/90" />
                </div>

                <!-- Status Filter -->
                <div class="w-full sm:w-44">
                    <select wire:model.live="selectedStatus"
                        class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                        <option value="ALL">All Status</option>
                        <option value="DRAFT">Draft</option>
                        <option value="ISSUED">Issued to Consignee</option>
                        <option value="RELEASED">Released (e-DO)</option>
                    </select>
                </div>
            </div>

            <!-- New D/O Action Button -->
            <button type="button" wire:click="openCreate"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-500 px-4 py-2.5 text-xs font-semibold text-white shadow-xs hover:bg-brand-600 transition">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Generate Delivery Order (Lệnh Giao Hàng)</span>
            </button>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-start text-xs">
                <thead class="border-y border-gray-100 bg-gray-50/50 dark:border-gray-800 dark:bg-white/[0.02]">
                    <tr>
                        <th class="py-3 px-3 text-start font-semibold text-gray-600 dark:text-gray-300">D/O Number & PIN</th>
                        <th class="py-3 px-3 text-start font-semibold text-gray-600 dark:text-gray-300">Shipment & MBL</th>
                        <th class="py-3 px-3 text-start font-semibold text-gray-600 dark:text-gray-300">Consignee (Importer)</th>
                        <th class="py-3 px-3 text-start font-semibold text-gray-600 dark:text-gray-300">Vessel & Discharge Port</th>
                        <th class="py-3 px-3 text-start font-semibold text-gray-600 dark:text-gray-300">Arrival / Free Time</th>
                        <th class="py-3 px-3 text-start font-semibold text-gray-600 dark:text-gray-300">Status</th>
                        <th class="py-3 px-3 text-end font-semibold text-gray-600 dark:text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($documents as $doc)
                        <tr class="hover:bg-gray-50/60 dark:hover:bg-white/[0.02] transition-colors">
                            <!-- D/O Number & PIN -->
                            <td class="py-3 px-3">
                                <button type="button" wire:click="viewDetail({{ $doc->id }})" class="font-bold text-brand-600 hover:underline dark:text-brand-400">
                                    {{ $doc->document_number }}
                                </button>
                                @if (preg_match('/EDO-[A-Z0-9]+/', $doc->remarks ?? '', $matches))
                                    <div class="mt-0.5 inline-flex items-center gap-1 font-mono text-[10px] text-emerald-700 bg-emerald-50 dark:bg-emerald-950/40 dark:text-emerald-400 px-1.5 py-0.5 rounded">
                                        <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                        <span>{{ $matches[0] }}</span>
                                    </div>
                                @endif
                            </td>

                            <!-- Shipment & MBL -->
                            <td class="py-3 px-3">
                                <a href="/operations/shipments" class="font-medium text-gray-900 dark:text-white/90 hover:underline">
                                    {{ $doc->shipment?->shipment_number }}
                                </a>
                                <p class="text-[11px] text-gray-500 dark:text-gray-400">
                                    MBL: {{ $doc->shipment?->master_bl_no ?? 'Pending' }}
                                </p>
                            </td>

                            <!-- Consignee -->
                            <td class="py-3 px-3">
                                <p class="font-medium text-gray-800 dark:text-white/90 truncate max-w-[200px]" title="{{ $doc->consignee_name }}">
                                    {{ $doc->consignee_name }}
                                </p>
                                <p class="text-[11px] text-gray-500 dark:text-gray-400">
                                    {{ $doc->items->count() }} container(s) / {{ number_format($doc->items->sum('gross_weight_kg')) }} kg
                                </p>
                            </td>

                            <!-- Vessel & Discharge Port -->
                            <td class="py-3 px-3">
                                <p class="font-medium text-gray-800 dark:text-gray-200">
                                    {{ $doc->vessel_name }} {{ $doc->voyage_no }}
                                </p>
                                <p class="text-[11px] text-gray-500 dark:text-gray-400 truncate max-w-[180px]">
                                    {{ $doc->port_of_discharge }}
                                </p>
                            </td>

                            <!-- Arrival / Free Time -->
                            <td class="py-3 px-3">
                                <p class="font-medium text-gray-800 dark:text-gray-200">
                                    {{ $doc->shipped_on_board_date ? \Carbon\Carbon::parse($doc->shipped_on_board_date)->format('d M Y') : 'TBD' }}
                                </p>
                                <p class="text-[11px] text-emerald-600 dark:text-emerald-400 font-medium">
                                    7 days Free Demurrage
                                </p>
                            </td>

                            <!-- Status -->
                            <td class="py-3 px-3">
                                @if ($doc->status === 'DRAFT')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-medium text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">
                                        <span class="size-1.5 rounded-full bg-amber-500"></span>
                                        Draft D/O
                                    </span>
                                @elseif ($doc->status === 'ISSUED')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-blue-50 px-2.5 py-0.5 text-[11px] font-medium text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">
                                        <span class="size-1.5 rounded-full bg-blue-500"></span>
                                        Issued to Importer
                                    </span>
                                @elseif ($doc->status === 'RELEASED')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                                        <span class="size-1.5 rounded-full bg-emerald-500"></span>
                                        e-DO Released
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2.5 py-0.5 text-[11px] font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                        {{ $doc->status }}
                                    </span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="py-3 px-3 text-end">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" wire:click="viewDetail({{ $doc->id }})" title="View Details"
                                        class="rounded-lg p-1.5 text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-white/5">
                                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </button>

                                    @if ($doc->status === 'DRAFT')
                                        <button type="button" wire:click="issueDocument({{ $doc->id }})" title="Issue D/O to Consignee"
                                            class="inline-flex items-center gap-1 rounded-lg bg-blue-50 px-2.5 py-1 text-[11px] font-medium text-blue-700 hover:bg-blue-100 dark:bg-blue-900/30 dark:text-blue-300">
                                            <span>Issue D/O</span>
                                        </button>
                                    @elseif ($doc->status === 'ISSUED')
                                        <button type="button" wire:click="releaseElectronicDO({{ $doc->id }})" title="Authorize e-DO Release to Port"
                                            class="inline-flex items-center gap-1 rounded-lg bg-emerald-50 px-2.5 py-1 text-[11px] font-medium text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-900/30 dark:text-emerald-300">
                                            <span>Release e-DO</span>
                                        </button>
                                    @endif

                                    <button type="button" wire:click="printDocument({{ $doc->id }})" title="Print Formal Delivery Order"
                                        class="inline-flex items-center gap-1 rounded-lg bg-gray-100 px-2.5 py-1 text-[11px] font-medium text-gray-700 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300">
                                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                        <span>Print</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-gray-500 dark:text-gray-400">
                                No Delivery Orders found matching the criteria. Click "Generate Delivery Order" to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $documents->links() }}
        </div>
    </div>

    <!-- Create Delivery Order Modal -->
    @if ($showCreateModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center overflow-y-auto bg-black/50 p-4">
            <div class="relative w-full max-w-2xl rounded-2xl bg-white p-6 shadow-xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                <div class="mb-4 flex items-center justify-between border-b border-gray-100 pb-3 dark:border-gray-800">
                    <div>
                        <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">
                            Tạo Lệnh Giao Hàng (Generate Delivery Order)
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Issue import delivery order & electronic clearance for destination terminal
                        </p>
                    </div>
                    <button type="button" wire:click="$set('showCreateModal', false)" class="text-gray-400 hover:text-gray-500">
                        &times;
                    </button>
                </div>

                <form wire:submit="storeDeliveryOrder" class="space-y-4 text-xs">
                    <!-- Shipment Selector -->
                    <div>
                        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Select Shipment (Job No) <span class="text-rose-500">*</span>
                        </label>
                        <select wire:model.live="selected_shipment_id"
                            class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                            <option value="">-- Choose Import/Inbound Shipment --</option>
                            @foreach ($availableShipments as $s)
                                <option value="{{ $s->id }}">
                                    {{ $s->shipment_number }} — {{ $s->customer?->partner_name ?? 'N/A' }} ({{ $s->direction }} {{ $s->transport_mode }})
                                </option>
                            @endforeach
                        </select>
                        @error('selected_shipment_id') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Consignee Name -->
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Consignee (Người nhận hàng) <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" wire:model="consignee_name"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                            @error('consignee_name') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                        </div>

                        <!-- Shipper Name -->
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Shipper (Người gửi hàng)
                            </label>
                            <input type="text" wire:model="shipper_name"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                        </div>

                        <!-- Consignee Address -->
                        <div class="sm:col-span-2">
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Delivery / Consignee Address
                            </label>
                            <input type="text" wire:model="consignee_address"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                        </div>

                        <!-- Vessel & Voyage -->
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Vessel Name</label>
                            <input type="text" wire:model="vessel_name"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Voyage No</label>
                            <input type="text" wire:model="voyage_no"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                        </div>

                        <!-- Port of Loading & Port of Discharge -->
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Port of Loading (Cảng xếp)</label>
                            <input type="text" wire:model="port_of_loading"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Port of Discharge / CFS (Cảng dỡ)</label>
                            <input type="text" wire:model="port_of_discharge"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                        </div>

                        <!-- Arrival Date & Free Time Demurrage -->
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Arrival Date (ETA/ATA)</label>
                            <input type="date" wire:model="arrival_date"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Free Time Demurrage (Days)</label>
                            <input type="number" wire:model="free_time_days" min="1" max="60"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                        </div>
                    </div>

                    <!-- e-DO PIN Code -->
                    <div class="rounded-xl border border-emerald-100 bg-emerald-50/50 p-3 dark:border-emerald-950/50 dark:bg-emerald-950/20 flex items-center justify-between">
                        <div>
                            <span class="text-xs font-semibold text-emerald-900 dark:text-emerald-300">Generated e-DO PIN / Barcode Token:</span>
                            <div class="font-mono text-sm font-bold text-emerald-700 dark:text-emerald-400">{{ $e_do_pin }}</div>
                        </div>
                        <button type="button" wire:click="generateNewPin" class="text-xs text-emerald-600 hover:underline">
                            Regenerate
                        </button>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                        <button type="button" wire:click="$set('showCreateModal', false)"
                            class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
                            Cancel
                        </button>
                        <button type="submit"
                            class="rounded-xl bg-brand-500 px-5 py-2 text-xs font-semibold text-white hover:bg-brand-600 transition shadow-xs">
                            Confirm & Generate D/O
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Slide-over Drawer for D/O Detail -->
    @if ($showDetailDrawer && $currentDocument)
        @php $doc = $currentDocument; @endphp
        <div class="fixed inset-0 z-99999 flex justify-end bg-black/40">
            <div class="relative w-full max-w-xl bg-white shadow-2xl dark:bg-gray-900 flex flex-col h-full border-s border-gray-200 dark:border-gray-800">
                <!-- Header -->
                <div class="flex items-center justify-between border-b border-gray-100 p-5 dark:border-gray-800">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-base font-bold font-mono text-brand-600 dark:text-brand-400">
                                {{ $doc->document_number }}
                            </h3>
                            <span class="rounded bg-brand-50 dark:bg-brand-950/40 text-brand-600 px-2 py-0.5 text-xs font-medium">
                                {{ $doc->status }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            Linked Job: <strong>{{ $doc->shipment?->shipment_number }}</strong>
                        </p>
                    </div>
                    <button type="button" wire:click="$set('showDetailDrawer', false)" class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 dark:hover:bg-white/5">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Body -->
                <div class="flex-1 overflow-y-auto p-5 space-y-5 text-xs">
                    <!-- e-DO Security Badge -->
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50/50 p-4 dark:border-emerald-900/50 dark:bg-emerald-950/20 flex items-center justify-between">
                        <div>
                            <span class="text-xs font-bold text-emerald-800 dark:text-emerald-300 uppercase tracking-wider">MÃ ĐIỆN TỬ E-DO / TERMINAL PICKUP PIN:</span>
                            <div class="text-base font-mono font-bold text-emerald-700 dark:text-emerald-400 mt-0.5">
                                @if (preg_match('/EDO-[A-Z0-9]+/', $doc->remarks ?? '', $m))
                                    {{ $m[0] }}
                                @else
                                    EDO-ONLINE-VALIDATED
                                @endif
                            </div>
                        </div>
                        <span class="rounded bg-emerald-100 px-2.5 py-1 text-[11px] font-semibold text-emerald-800 dark:bg-emerald-900/60 dark:text-emerald-300">
                            Customs Sync OK
                        </span>
                    </div>

                    <!-- Vessel & Routing -->
                    <div class="grid grid-cols-2 gap-3 rounded-xl border border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-white/2 p-4">
                        <div>
                            <span class="text-gray-400">Vessel & Voyage:</span>
                            <div class="font-bold text-gray-800 dark:text-white/90 mt-0.5">{{ $doc->vessel_name }} {{ $doc->voyage_no }}</div>
                        </div>
                        <div>
                            <span class="text-gray-400">Arrival Date:</span>
                            <div class="font-bold text-gray-800 dark:text-white/90 mt-0.5">{{ $doc->shipped_on_board_date }}</div>
                        </div>
                        <div>
                            <span class="text-gray-400">Port of Loading:</span>
                            <div class="font-medium text-gray-700 dark:text-gray-300 mt-0.5">{{ $doc->port_of_loading }}</div>
                        </div>
                        <div>
                            <span class="text-gray-400">Port of Discharge:</span>
                            <div class="font-medium text-gray-700 dark:text-gray-300 mt-0.5">{{ $doc->port_of_discharge }}</div>
                        </div>
                    </div>

                    <!-- Consignee & Shipper -->
                    <div class="space-y-3">
                        <div class="p-3 rounded-xl border border-gray-100 dark:border-gray-800">
                            <span class="font-bold uppercase tracking-wider text-gray-500 text-[10px]">Consignee (Người nhận hàng):</span>
                            <p class="font-bold text-gray-900 dark:text-white mt-1">{{ $doc->consignee_name }}</p>
                            <p class="text-gray-500 text-[11px] mt-0.5">{{ $doc->consignee_address }}</p>
                        </div>
                        <div class="p-3 rounded-xl border border-gray-100 dark:border-gray-800">
                            <span class="font-bold uppercase tracking-wider text-gray-500 text-[10px]">Overseas Shipper:</span>
                            <p class="font-semibold text-gray-800 dark:text-white/90 mt-1">{{ $doc->shipper_name }}</p>
                        </div>
                    </div>

                    <!-- Container & Cargo List -->
                    <div>
                        <span class="font-bold uppercase tracking-wider text-gray-500 text-[10px] block mb-2">Chi tiết Container & Hàng hóa:</span>
                        <div class="overflow-x-auto rounded-xl border border-gray-100 dark:border-gray-800">
                            <table class="w-full text-xs">
                                <thead class="bg-gray-50 dark:bg-white/2 text-gray-500">
                                    <tr>
                                        <th class="py-2 px-3 text-start">Container / Seal</th>
                                        <th class="py-2 px-3 text-start">Description</th>
                                        <th class="py-2 px-3 text-center">Packages</th>
                                        <th class="py-2 px-3 text-end">Gross Wt</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                    @foreach ($doc->items as $it)
                                        <tr>
                                            <td class="py-2 px-3 font-mono font-medium text-brand-600 dark:text-brand-400">{{ $it->container_number }} <span class="text-gray-400">/ {{ $it->seal_number }}</span></td>
                                            <td class="py-2 px-3">{{ $it->description_of_goods }}</td>
                                            <td class="py-2 px-3 text-center">{{ number_format($it->package_count) }} {{ $it->package_type }}</td>
                                            <td class="py-2 px-3 text-end font-mono">{{ number_format($it->gross_weight_kg) }} kg</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Remarks & Instructions -->
                    @if ($doc->remarks)
                        <div class="rounded-xl border border-gray-100 bg-gray-50/50 p-3 dark:border-gray-800 dark:bg-white/2">
                            <span class="font-bold uppercase tracking-wider text-gray-500 text-[10px] block mb-1">Ghi chú & Hướng dẫn Cảng / Kho CFS:</span>
                            <p class="whitespace-pre-line text-gray-700 dark:text-gray-300 leading-relaxed font-mono text-[11px]">{{ $doc->remarks }}</p>
                        </div>
                    @endif
                </div>

                <!-- Footer Actions -->
                <div class="p-5 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between">
                    <button type="button" wire:click="printDocument({{ $doc->id }})" class="rounded-xl bg-gray-100 px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300">
                        Print Formal D/O Layout
                    </button>

                    <div class="flex items-center gap-2">
                        @if ($doc->status === 'DRAFT')
                            <button type="button" wire:click="issueDocument({{ $doc->id }})" class="rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700 transition">
                                Issue D/O to Importer
                            </button>
                        @elseif ($doc->status === 'ISSUED')
                            <button type="button" wire:click="releaseElectronicDO({{ $doc->id }})" class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700 transition">
                                Authorize e-DO Release
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Formal Printable Delivery Order Modal -->
    @if ($showPrintModal && $currentDocument)
        @php $doc = $currentDocument; @endphp
        <div class="fixed inset-0 z-99999 flex items-center justify-center overflow-y-auto bg-black/60 p-4">
            <div class="relative w-full max-w-4xl rounded-2xl bg-white p-8 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800 my-8">
                <!-- Action bar above print preview -->
                <div class="mb-6 flex items-center justify-between border-b pb-4 dark:border-gray-800">
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm font-bold text-gray-800 dark:text-white">Print Preview: {{ $doc->document_number }}</span>
                        <span class="rounded bg-emerald-50 text-emerald-700 px-2 py-0.5 text-xs font-semibold">Official Format</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <button type="button" onclick="window.print()" class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-600 transition shadow-xs inline-flex items-center gap-1.5">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            <span>Print Delivery Order</span>
                        </button>
                        <button type="button" wire:click="$set('showPrintModal', false)" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
                            Close
                        </button>
                    </div>
                </div>

                <!-- Printable Document Sheet (Vietnamese / International Maritime Standards) -->
                <div class="rounded-xl border-2 border-gray-300 bg-white p-8 text-black text-xs font-sans shadow-inner">
                    <!-- Header -->
                    <div class="border-b-2 border-black pb-4 mb-4 flex items-start justify-between">
                        <div>
                            <h2 class="text-base font-extrabold uppercase tracking-wide">CARGO FMS LOGISTICS VIETNAM CO., LTD</h2>
                            <p class="text-[10px] text-gray-700 mt-0.5">Floor 8, Maritime Financial Tower, District 1, Ho Chi Minh City, Vietnam</p>
                            <p class="text-[10px] text-gray-700">Tel: (+84-28) 3822-8888 · Email: docs.import@cargofms.com · Tax ID: 0314889922</p>
                        </div>
                        <div class="text-end">
                            <h1 class="text-xl font-black uppercase text-blue-900 tracking-wider">LỆNH GIAO HÀNG</h1>
                            <div class="text-xs font-bold text-gray-700 uppercase tracking-widest">(DELIVERY ORDER)</div>
                            <div class="mt-2 text-sm font-mono font-bold text-red-600">No: {{ $doc->document_number }}</div>
                            <div class="text-[10px] text-gray-600">Date: {{ \Carbon\Carbon::parse($doc->issue_date)->format('d/m/Y') }}</div>
                        </div>
                    </div>

                    <!-- Destination Authority Box -->
                    <div class="mb-4 rounded border border-black p-2.5 bg-gray-50/50">
                        <div class="font-bold text-[11px] uppercase">
                            KÍNH GỬI (TO): CẢNG BIỂN / CHI CỤC HẢI QUAN / KHO BÃI CFS / ICD NƠI HÀNG ĐẾN
                        </div>
                        <div class="text-[11px] mt-1 text-gray-800">
                            Đề nghị Quý Cảng/Kho cho giao thẳng lô hàng nhập khẩu dưới đây cho người nhận hàng (Consignee) sau khi đã hoàn tất thủ tục hải quan và nộp đủ các loại phí liên quan:
                        </div>
                    </div>

                    <!-- Importer / Routing Grid -->
                    <div class="grid grid-cols-2 gap-3 border border-black p-3 mb-4">
                        <div>
                            <div class="text-[10px] font-bold uppercase text-gray-600">NGƯỜI NHẬN HÀNG (CONSIGNEE):</div>
                            <div class="text-xs font-bold uppercase mt-0.5">{{ $doc->consignee_name }}</div>
                            <div class="text-[11px] text-gray-700 mt-0.5">{{ $doc->consignee_address }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] font-bold uppercase text-gray-600">NGƯỜI GỬI HÀNG (SHIPPER):</div>
                            <div class="text-xs font-medium uppercase mt-0.5">{{ $doc->shipper_name }}</div>
                            <div class="text-[10px] text-gray-600 mt-0.5">As per Master B/L: {{ $doc->shipment?->master_bl_no ?? 'DIRECT' }}</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-4 gap-2 border border-black p-3 mb-4 bg-gray-50/30 text-[11px]">
                        <div>
                            <span class="text-gray-600 text-[10px] block">TÀU VẬN TẢI (VESSEL):</span>
                            <span class="font-bold">{{ $doc->vessel_name }}</span>
                        </div>
                        <div>
                            <span class="text-gray-600 text-[10px] block">CHUYẾN (VOYAGE):</span>
                            <span class="font-bold">{{ $doc->voyage_no }}</span>
                        </div>
                        <div>
                            <span class="text-gray-600 text-[10px] block">CẢNG XẾP (POL):</span>
                            <span class="font-semibold">{{ $doc->port_of_loading }}</span>
                        </div>
                        <div>
                            <span class="text-gray-600 text-[10px] block">CẢNG DỠ (POD/TERMINAL):</span>
                            <span class="font-semibold">{{ $doc->port_of_discharge }}</span>
                        </div>
                    </div>

                    <!-- Goods & Container Particulars Table -->
                    <table class="w-full border-collapse border border-black text-[11px] mb-4">
                        <thead>
                            <tr class="bg-gray-100 font-bold border-b border-black">
                                <th class="border border-black p-2 text-start">SỐ CONTAINER / SỐ SEAL</th>
                                <th class="border border-black p-2 text-start">TÊN HÀNG HÓA & KÝ MÃ HIỆU</th>
                                <th class="border border-black p-2 text-center">SỐ LƯỢNG KIỆN</th>
                                <th class="border border-black p-2 text-end">TRỌNG LƯỢNG (GW)</th>
                                <th class="border border-black p-2 text-end">THỂ TÍCH (CBM)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($doc->items as $it)
                                <tr class="border-b border-black">
                                    <td class="border border-black p-2 font-mono font-bold">{{ $it->container_number }} <span class="text-gray-600 font-normal">/ {{ $it->seal_number }}</span></td>
                                    <td class="border border-black p-2">{{ $it->description_of_goods }}</td>
                                    <td class="border border-black p-2 text-center">{{ number_format($it->package_count) }} {{ $it->package_type }}</td>
                                    <td class="border border-black p-2 text-end font-mono">{{ number_format($it->gross_weight_kg) }} kg</td>
                                    <td class="border border-black p-2 text-end font-mono">{{ number_format($it->measurement_cbm, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="font-bold bg-gray-50 border-t border-black">
                                <td colspan="2" class="border border-black p-2 text-end uppercase">Tổng cộng (TOTAL):</td>
                                <td class="border border-black p-2 text-center">{{ number_format($doc->items->sum('package_count')) }} PKGS</td>
                                <td class="border border-black p-2 text-end font-mono">{{ number_format($doc->items->sum('gross_weight_kg')) }} kg</td>
                                <td class="border border-black p-2 text-end font-mono">{{ number_format($doc->items->sum('measurement_cbm'), 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>

                    <!-- Notes, Free time & Electronic Pin Barcode -->
                    <div class="border border-black p-3 mb-6 flex items-start justify-between bg-emerald-50/20">
                        <div class="text-[10px] space-y-1">
                            <div class="font-bold text-gray-900 uppercase">HƯỚNG DẪN GIAO NHẬN TẠI CẢNG (PORT INSTRUCTIONS):</div>
                            <div>• Cước vận chuyển và Local Charges tại Việt Nam: <strong>ĐÃ THANH TOÁN ĐỦ (PAID IN FULL)</strong>.</div>
                            <div>• Hạn miễn phí lưu kho bãi / Cont (Free time Demurrage): <strong>07 NGÀY KỂ TỪ NGÀY TÀU CẬP CẢNG</strong>.</div>
                            <div>• Người nhận hàng có trách nhiệm nộp cược cont và xuất trình e-DO này cho cơ quan Hải quan & Điều độ Cảng.</div>
                        </div>
                        <div class="text-center font-mono border-2 border-emerald-600 p-2 rounded bg-white">
                            <div class="text-[9px] uppercase tracking-widest text-gray-500">MÃ TRA CỨU E-DO</div>
                            <div class="text-sm font-black text-emerald-800">
                                @if (preg_match('/EDO-[A-Z0-9]+/', $doc->remarks ?? '', $m))
                                    {{ $m[0] }}
                                @else
                                    EDO-SYS-AUTH
                                @endif
                            </div>
                            <div class="text-[8px] text-gray-400 mt-0.5">SCAN / VERIFY ONLINE</div>
                        </div>
                    </div>

                    <!-- Signatures -->
                    <div class="grid grid-cols-3 gap-4 text-center pt-2">
                        <div>
                            <div class="font-bold text-[10px] uppercase">ĐẠI DIỆN KHÁCH HÀNG (CONSIGNEE)</div>
                            <div class="text-[9px] text-gray-500 italic">(Ký, ghi rõ họ tên & đóng dấu)</div>
                            <div class="h-16"></div>
                        </div>
                        <div>
                            <div class="font-bold text-[10px] uppercase">NHÂN VIÊN LÀM THỦ TỤC</div>
                            <div class="text-[9px] text-gray-500 italic">(Ký & ghi rõ họ tên)</div>
                            <div class="h-16 flex items-end justify-center font-medium text-[10px]">
                                {{ auth()->user()?->name ?? 'Import Docs Clerk' }}
                            </div>
                        </div>
                        <div>
                            <div class="font-bold text-[10px] uppercase text-blue-900">ĐẠI DIỆN HÃNG VẬN TẢI / FMS LOGISTICS</div>
                            <div class="text-[9px] text-gray-500 italic">(Ký tên & Đóng dấu tròn)</div>
                            <div class="h-16 flex items-center justify-center">
                                <span class="rounded-full border-2 border-red-500 text-red-500 px-3 py-1 font-bold text-[10px] uppercase tracking-widest rotate-[-5deg]">
                                    ★ CARGO FMS - ISSUED ★
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
