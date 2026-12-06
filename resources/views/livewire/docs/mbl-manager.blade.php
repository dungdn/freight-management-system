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

    <!-- 4 Documentation KPI Overview Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Total Master B/L & MAWB</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                    {{ $this->kpis['total_mbl'] }}
                </h4>
                <span class="text-xs text-brand-600 dark:text-brand-400 font-medium">Carrier Consignments</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Pending Carrier Confirm</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-amber-600 dark:text-amber-400">
                    {{ $this->kpis['pending_confirm'] }}
                </h4>
                <span class="text-xs text-amber-600 font-medium">SI Submitted / Draft</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Carrier Confirmed / On Board</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                    {{ $this->kpis['confirmed_mbl'] }}
                </h4>
                <span class="text-xs text-blue-600 font-medium">Official MBL Issued</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Surrendered / Telex Release</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-purple-600 dark:text-purple-400">
                    {{ $this->kpis['surrendered_mbl'] }}
                </h4>
                <span class="text-xs text-purple-600 font-medium">Origin Surrendered</span>
            </div>
        </div>
    </div>

    <!-- Main Master B/L Table Card -->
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
                        placeholder="Search MBL #, Carrier, Vessel, Job #..."
                        class="w-full rounded-lg border border-gray-200 bg-transparent py-2 pe-3 ps-9 text-xs text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white/90" />
                </div>

                <!-- Status Filter -->
                <div class="w-full sm:w-40">
                    <select wire:model.live="selectedStatus"
                        class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                        <option value="ALL">All Status</option>
                        <option value="DRAFT">Draft</option>
                        <option value="APPROVED">Approved</option>
                        <option value="ISSUED">Confirmed / Issued</option>
                        <option value="SURRENDERED">Surrendered</option>
                        <option value="RELEASED">Released</option>
                    </select>
                </div>

                <!-- Release Type Filter -->
                <div class="w-full sm:w-40">
                    <select wire:model.live="selectedRelease"
                        class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                        <option value="ALL">All Release Types</option>
                        <option value="ORIGINAL">Original B/L (3/3)</option>
                        <option value="TELEX_RELEASE">Telex Release</option>
                        <option value="SEA_WAYBILL">Sea Waybill / Express</option>
                    </select>
                </div>
            </div>

            <!-- Action Button -->
            <div class="flex items-center gap-2">
                <button type="button" wire:click="openGenerate"
                    class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-xs font-medium text-white shadow-theme-xs hover:bg-brand-600">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Lập Vận Đơn Chủ (New Master B/L)</span>
                </button>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-start text-xs text-gray-600 dark:text-gray-400">
                <thead class="border-b border-gray-100 bg-gray-50/50 text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:border-gray-800 dark:bg-white/2 dark:text-gray-400">
                    <tr>
                        <th class="py-3 px-4 text-start">Master B/L No & Type</th>
                        <th class="py-3 px-4 text-start">Carrier & Shipment</th>
                        <th class="py-3 px-4 text-start">Vessel / Voyage & Routing</th>
                        <th class="py-3 px-4 text-start">Shipper / Forwarder</th>
                        <th class="py-3 px-4 text-start">Consignee / Agent</th>
                        <th class="py-3 px-4 text-center">On-Board Date</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($this->documents as $doc)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-white/2">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center rounded-md px-1.5 py-0.5 text-[10px] font-semibold {{ $doc->documentType?->code === 'MAWB' ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-400' : 'bg-brand-50 text-brand-700 dark:bg-brand-950/40 dark:text-brand-400' }}">
                                        {{ $doc->documentType?->code ?? 'MBL' }}
                                    </span>
                                    <span class="font-mono font-bold text-gray-900 dark:text-white">
                                        {{ $doc->document_number }}
                                    </span>
                                </div>
                                <div class="mt-0.5 text-[11px] text-gray-500 dark:text-gray-400">
                                    {{ $doc->release_type }} &bull; {{ $doc->freight_term }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-medium text-gray-900 dark:text-white">
                                    {{ $doc->shipment?->carrier?->display_name ?? $doc->shipment?->carrier?->legal_name ?? 'Shipping Line' }}
                                </div>
                                <div class="font-mono text-[11px] text-brand-600 dark:text-brand-400">
                                    Job: {{ $doc->shipment?->shipment_number ?? 'N/A' }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-medium text-gray-900 dark:text-white">
                                    {{ $doc->vessel_name }} {{ $doc->voyage_no }}
                                </div>
                                <div class="text-[11px] text-gray-500 dark:text-gray-400">
                                    {{ $doc->port_of_loading }} &rarr; {{ $doc->port_of_discharge }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-medium text-gray-800 dark:text-gray-200 truncate max-w-[160px]" title="{{ $doc->shipper_name }}">
                                    {{ $doc->shipper_name }}
                                </div>
                                <div class="text-[11px] text-gray-400 truncate max-w-[160px]">
                                    {{ $doc->issue_place }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-medium text-gray-800 dark:text-gray-200 truncate max-w-[160px]" title="{{ $doc->consignee_name }}">
                                    {{ $doc->consignee_name }}
                                </div>
                                <div class="text-[11px] text-gray-400 truncate max-w-[160px]">
                                    Notify: {{ $doc->notify_party_name }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-center font-mono">
                                {{ $doc->shipped_on_board_date?->format('d/m/Y') ?? $doc->issue_date?->format('d/m/Y') ?? '—' }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @php
                                    $badgeClasses = match($doc->status) {
                                        'DRAFT' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/30 dark:text-amber-400 border border-amber-200 dark:border-amber-900/40',
                                        'APPROVED' => 'bg-blue-50 text-blue-700 dark:bg-blue-950/30 dark:text-blue-400 border border-blue-200 dark:border-blue-900/40',
                                        'ISSUED' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/30 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900/40',
                                        'SURRENDERED' => 'bg-purple-50 text-purple-700 dark:bg-purple-950/30 dark:text-purple-400 border border-purple-200 dark:border-purple-900/40',
                                        'RELEASED' => 'bg-teal-50 text-teal-700 dark:bg-teal-950/30 dark:text-teal-400 border border-teal-200 dark:border-teal-900/40',
                                        default => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
                                    };
                                @endphp
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $badgeClasses }}">
                                    {{ $doc->status === 'ISSUED' ? 'CONFIRMED' : $doc->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-end">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" wire:click="openDetail({{ $doc->id }})"
                                        class="rounded-md border border-gray-200 bg-white px-2 py-1 text-[11px] font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                                        title="View Details & Consolidation Manifest">
                                        Chi tiết
                                    </button>

                                    @if (in_array($doc->status, ['DRAFT', 'APPROVED', 'UNDER_REVIEW']))
                                        <button type="button" wire:click="openConfirmModal({{ $doc->id }})"
                                            class="rounded-md bg-blue-600 px-2 py-1 text-[11px] font-medium text-white shadow-theme-xs hover:bg-blue-700"
                                            title="Confirm Official Carrier B/L">
                                            Xác nhận B/L
                                        </button>
                                    @endif

                                    @if ($doc->status === 'ISSUED')
                                        <button type="button" wire:click="surrenderMbl({{ $doc->id }})"
                                            wire:confirm="Xác nhận nộp surrendered vận đơn chủ MBL này (Telex Release)?"
                                            class="rounded-md bg-purple-600 px-2 py-1 text-[11px] font-medium text-white shadow-theme-xs hover:bg-purple-700"
                                            title="Surrender MBL / Telex Release">
                                            Surrendered
                                        </button>
                                    @endif

                                    <button type="button" wire:click="openPrint({{ $doc->id }}, 'mbl')"
                                        class="rounded-md border border-gray-200 bg-white p-1 text-gray-600 hover:text-brand-600 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300"
                                        title="In Vận đơn chủ (Master B/L)">
                                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24-1.03-.48-2.147-.48-3.329A8.001 8.001 0 0119.78 8.5H21a2 2 0 012 2v6a2 2 0 01-2 2h-1.5M6 19h12a2 2 0 002-2v-4a2 2 0 00-2-2H6a2 2 0 00-2 2v4a2 2 0 002 2zm0-10V5a2 2 0 012-2h8a2 2 0 012 2v4" />
                                        </svg>
                                    </button>

                                    <button type="button" wire:click="openPrint({{ $doc->id }}, 'manifest')"
                                        class="rounded-md border border-gray-200 bg-white p-1 text-gray-600 hover:text-indigo-600 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300"
                                        title="In Bảng Kê Manifest Gom Hàng (Consolidation Manifest)">
                                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-gray-400">
                                Không tìm thấy vận đơn chủ Master B/L nào phù hợp.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $this->documents->links() }}
        </div>
    </div>

    <!-- Slide-over Detail & Consolidation Manifest Drawer -->
    @if ($showDetailDrawer && $this->detailDocument)
        @php $doc = $this->detailDocument; @endphp
        <div class="fixed inset-0 z-9999 flex justify-end bg-gray-900/50 backdrop-blur-xs">
            <div class="w-full max-w-2xl bg-white dark:bg-gray-900 shadow-2xl flex flex-col h-full animate-in slide-in-from-right duration-200">
                <!-- Drawer Header -->
                <div class="p-6 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-semibold bg-brand-50 text-brand-700 dark:bg-brand-950/40 dark:text-brand-400">
                                {{ $doc->documentType?->code ?? 'MBL' }}
                            </span>
                            <h3 class="text-lg font-bold font-mono text-brand-600 dark:text-brand-400">
                                {{ $doc->document_number }}
                            </h3>
                            <span class="rounded bg-gray-100 dark:bg-white/5 text-gray-700 dark:text-gray-300 px-2 py-0.5 text-xs font-medium">
                                {{ $doc->status }} ({{ $doc->release_type }})
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            Carrier: <strong>{{ $doc->shipment?->carrier?->display_name ?? 'Shipping Line' }}</strong> &bull;
                            Linked Shipment: <strong>{{ $doc->shipment?->shipment_number }}</strong>
                        </p>
                    </div>
                    <button type="button" wire:click="closeDetail" class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 dark:hover:bg-white/5">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto p-6 space-y-6 text-xs">
                    <!-- Routing & Vessel Info -->
                    <div class="grid grid-cols-2 gap-4 rounded-xl border border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-white/2 p-4">
                        <div>
                            <span class="text-gray-400">Tàu & Chuyến (Vessel / Voyage):</span>
                            <div class="font-bold text-gray-800 dark:text-white/90 mt-0.5">{{ $doc->vessel_name }} {{ $doc->voyage_no }}</div>
                        </div>
                        <div>
                            <span class="text-gray-400">Cước vận chuyển (Freight Term):</span>
                            <div class="font-bold text-gray-800 dark:text-white/90 mt-0.5">{{ $doc->freight_term }} (Payable: {{ $doc->freight_payable_at }})</div>
                        </div>
                        <div>
                            <span class="text-gray-400">Cảng xếp hàng (Port of Loading):</span>
                            <div class="font-medium text-gray-700 dark:text-gray-300 mt-0.5">{{ $doc->port_of_loading }}</div>
                        </div>
                        <div>
                            <span class="text-gray-400">Cảng dỡ hàng (Port of Discharge):</span>
                            <div class="font-medium text-gray-700 dark:text-gray-300 mt-0.5">{{ $doc->port_of_discharge }}</div>
                        </div>
                        <div>
                            <span class="text-gray-400">Nơi nhận hàng (Place of Receipt):</span>
                            <div class="text-gray-600 dark:text-gray-400 mt-0.5">{{ $doc->place_of_receipt ?? 'N/A' }}</div>
                        </div>
                        <div>
                            <span class="text-gray-400">Nơi giao hàng (Place of Delivery):</span>
                            <div class="text-gray-600 dark:text-gray-400 mt-0.5">{{ $doc->place_of_delivery ?? 'N/A' }}</div>
                        </div>
                    </div>

                    <!-- Parties -->
                    <div class="space-y-3">
                        <div class="rounded-xl border border-gray-100 dark:border-gray-800 p-3">
                            <span class="font-bold uppercase tracking-wider text-gray-500 text-[10px]">Người gửi hàng (Shipper / Forwarder):</span>
                            <p class="font-semibold text-gray-800 dark:text-white/90 mt-1">{{ $doc->shipper_name }}</p>
                            <p class="text-gray-500 text-[11px] whitespace-pre-line">{{ $doc->shipper_address }}</p>
                        </div>
                        <div class="rounded-xl border border-gray-100 dark:border-gray-800 p-3">
                            <span class="font-bold uppercase tracking-wider text-gray-500 text-[10px]">Người nhận hàng (Consignee / Destination Agent):</span>
                            <p class="font-semibold text-gray-800 dark:text-white/90 mt-1">{{ $doc->consignee_name }}</p>
                            <p class="text-gray-500 text-[11px] whitespace-pre-line">{{ $doc->consignee_address }}</p>
                        </div>
                        <div class="rounded-xl border border-gray-100 dark:border-gray-800 p-3">
                            <span class="font-bold uppercase tracking-wider text-gray-500 text-[10px]">Bên thông báo (Notify Party):</span>
                            <p class="font-semibold text-gray-800 dark:text-white/90 mt-1">{{ $doc->notify_party_name }}</p>
                        </div>
                    </div>

                    <!-- Containers & Master Cargo -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="font-bold uppercase tracking-wider text-gray-500 text-[10px]">Container & Hàng Hóa Trên Master B/L:</span>
                            <span class="text-[11px] text-gray-400">{{ $doc->items->count() }} container(s)</span>
                        </div>
                        <div class="overflow-x-auto rounded-xl border border-gray-100 dark:border-gray-800">
                            <table class="w-full text-xs">
                                <thead class="bg-gray-50 dark:bg-white/2 text-gray-500 text-[10px] uppercase">
                                    <tr>
                                        <th class="py-2 px-3 text-start">Container / Seal</th>
                                        <th class="py-2 px-3 text-start">Mô tả hàng hóa</th>
                                        <th class="py-2 px-3 text-center">Kiện</th>
                                        <th class="py-2 px-3 text-end">Trọng lượng (GW)</th>
                                        <th class="py-2 px-3 text-end">Thể tích (CBM)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                    @foreach ($doc->items as $it)
                                        <tr>
                                            <td class="py-2 px-3 font-mono font-medium text-gray-900 dark:text-white">
                                                {{ $it->container_number }} <br>
                                                <span class="text-[10px] text-gray-400">Seal: {{ $it->seal_number ?? 'N/A' }}</span>
                                            </td>
                                            <td class="py-2 px-3 max-w-[180px]">{{ $it->description_of_goods }}</td>
                                            <td class="py-2 px-3 text-center">{{ number_format((float)$it->package_count, 0) }} {{ $it->package_type }}</td>
                                            <td class="py-2 px-3 text-end font-mono">{{ number_format((float)$it->gross_weight_kg, 2) }} kg</td>
                                            <td class="py-2 px-3 text-end font-mono">{{ number_format((float)$it->measurement_cbm, 3) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Consolidation Manifest / Associated House B/Ls -->
                    <div class="rounded-xl border border-indigo-100 bg-indigo-50/30 p-4 dark:border-indigo-950/40 dark:bg-indigo-950/10">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-2">
                                <svg class="size-4 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                                <span class="font-bold text-gray-900 dark:text-white uppercase tracking-wider text-[11px]">
                                    Bản Kê Gom Hàng (Consolidation Manifest & House B/Ls)
                                </span>
                            </div>
                            <span class="rounded bg-indigo-100 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300 font-bold px-2 py-0.5 text-[10px]">
                                {{ $this->consolidatedHbls->count() }} HBLs Consolidated
                            </span>
                        </div>

                        @if ($this->consolidatedHbls->isNotEmpty())
                            <div class="overflow-x-auto rounded-lg border border-indigo-200/50 dark:border-indigo-900/50 bg-white dark:bg-gray-800">
                                <table class="w-full text-xs">
                                    <thead class="bg-indigo-50/70 dark:bg-indigo-950/30 text-[10px] text-gray-600 dark:text-gray-400 uppercase">
                                        <tr>
                                            <th class="py-2 px-3 text-start">House B/L No</th>
                                            <th class="py-2 px-3 text-start">Khách Hàng / Shipper</th>
                                            <th class="py-2 px-3 text-center">Số Kiện</th>
                                            <th class="py-2 px-3 text-end">GW (kg)</th>
                                            <th class="py-2 px-3 text-end">CBM</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                        @php
                                            $totPkgs = 0;
                                            $totGw = 0;
                                            $totCbm = 0;
                                        @endphp
                                        @foreach ($this->consolidatedHbls as $hbl)
                                            @php
                                                $hblPkgs = $hbl->items->sum('package_count');
                                                $hblGw = $hbl->items->sum('gross_weight_kg');
                                                $hblCbm = $hbl->items->sum('measurement_cbm');
                                                $totPkgs += $hblPkgs;
                                                $totGw += $hblGw;
                                                $totCbm += $hblCbm;
                                            @endphp
                                            <tr>
                                                <td class="py-2 px-3 font-mono font-bold text-brand-600 dark:text-brand-400">
                                                    {{ $hbl->document_number }}
                                                </td>
                                                <td class="py-2 px-3 text-gray-800 dark:text-gray-200">
                                                    {{ $hbl->shipper_name }} &rarr; {{ $hbl->consignee_name }}
                                                </td>
                                                <td class="py-2 px-3 text-center font-mono">{{ number_format($hblPkgs) }}</td>
                                                <td class="py-2 px-3 text-end font-mono">{{ number_format($hblGw, 2) }}</td>
                                                <td class="py-2 px-3 text-end font-mono">{{ number_format($hblCbm, 3) }}</td>
                                            </tr>
                                        @endforeach
                                        <tr class="bg-gray-50 dark:bg-white/5 font-bold text-gray-900 dark:text-white">
                                            <td class="py-2 px-3" colspan="2">TỔNG CỘNG HÀNG GOM (TOTAL):</td>
                                            <td class="py-2 px-3 text-center font-mono">{{ number_format($totPkgs) }}</td>
                                            <td class="py-2 px-3 text-end font-mono">{{ number_format($totGw, 2) }} kg</td>
                                            <td class="py-2 px-3 text-end font-mono">{{ number_format($totCbm, 3) }} m³</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-xs text-gray-500 italic">
                                Chưa có House B/L nào được liên kết với số Master B/L này.
                            </p>
                        @endif
                    </div>

                    <!-- Audit Log & Revisions -->
                    @if ($doc->revisions->isNotEmpty())
                        <div>
                            <span class="font-bold uppercase tracking-wider text-gray-500 text-[10px] block mb-2">Lịch Sử Phiên Bản (Revision History):</span>
                            <div class="space-y-2">
                                @foreach ($doc->revisions as $rev)
                                    <div class="flex items-start justify-between rounded-lg border border-gray-100 dark:border-gray-800 p-2 text-xs">
                                        <div>
                                            <span class="font-semibold text-gray-800 dark:text-white">Rev {{ $rev->revision_number }}</span>
                                            <span class="text-gray-400">&bull; {{ $rev->change_summary }}</span>
                                        </div>
                                        <span class="text-[10px] text-gray-400 font-mono">
                                            {{ $rev->created_at->format('d/m/Y H:i') }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Drawer Footer Actions -->
                <div class="p-6 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <button type="button" wire:click="openPrint({{ $doc->id }}, 'mbl')"
                            class="rounded-lg bg-gray-100 px-3 py-2 text-xs font-medium text-gray-700 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300">
                            In Master B/L
                        </button>
                        <button type="button" wire:click="openPrint({{ $doc->id }}, 'manifest')"
                            class="rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 dark:bg-indigo-950/40 dark:text-indigo-300 px-3 py-2 text-xs font-medium">
                            In Bản Kê Manifest
                        </button>
                    </div>

                    <div class="flex items-center gap-2">
                        @if (in_array($doc->status, ['DRAFT', 'APPROVED', 'UNDER_REVIEW']))
                            <button type="button" wire:click="openConfirmModal({{ $doc->id }})"
                                class="rounded-lg bg-blue-600 px-4 py-2 text-xs font-medium text-white hover:bg-blue-700">
                                Xác Nhận Carrier B/L
                            </button>
                        @elseif ($doc->status === 'ISSUED')
                            <button type="button" wire:click="surrenderMbl({{ $doc->id }})"
                                wire:confirm="Xác nhận nộp surrendered vận đơn chủ MBL này (Telex Release)?"
                                class="rounded-lg bg-purple-600 px-4 py-2 text-xs font-medium text-white hover:bg-purple-700">
                                Nộp Surrendered / Telex
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Confirm Carrier Master B/L Modal -->
    @if ($showConfirmModal)
        <div class="fixed inset-0 z-9999 flex items-center justify-center bg-gray-900/50 backdrop-blur-xs p-4">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 animate-in zoom-in-95 duration-150">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4 dark:border-gray-800">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white">
                        Xác Nhận Số Vận Đơn Chủ (Carrier Master B/L)
                    </h3>
                    <button type="button" wire:click="closeConfirmModal" class="text-gray-400 hover:text-gray-600">
                        &times;
                    </button>
                </div>

                <div class="mt-4 space-y-4 text-xs">
                    <div>
                        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Số Vận Đơn Hãng Tàu (Carrier B/L No) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" wire:model="confirm_carrier_bl_no"
                            placeholder="Ví dụ: ONEU123456789, MAEU99887766"
                            class="w-full font-mono font-bold rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white" />
                        @error('confirm_carrier_bl_no') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Ngày Hàng Lên Tàu (Shipped On-Board Date) <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" wire:model="confirm_on_board_date"
                            class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white" />
                        @error('confirm_on_board_date') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div class="rounded-lg bg-blue-50/50 p-3 text-[11px] text-blue-700 dark:bg-blue-950/20 dark:text-blue-300 border border-blue-100 dark:border-blue-900/30">
                        Hệ thống sẽ cập nhật trạng thái vận đơn chủ thành <strong>CONFIRMED (ISSUED)</strong>, đồng bộ số Master B/L vào lô hàng (Shipment) và ghi nhận mốc vận hành <strong>MBL_CONFIRMED</strong>.
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" wire:click="closeConfirmModal"
                        class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                        Hủy
                    </button>
                    <button type="button" wire:click="confirmCarrierBl"
                        class="rounded-lg bg-blue-600 px-4 py-2 text-xs font-medium text-white hover:bg-blue-700">
                        Lưu Xác Nhận
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Generate Master B/L Modal -->
    @if ($showGenerateModal)
        <div class="fixed inset-0 z-9999 flex items-center justify-center bg-gray-900/50 backdrop-blur-xs p-4">
            <div class="w-full max-w-2xl rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 max-h-[90vh] overflow-y-auto animate-in zoom-in-95 duration-150">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4 dark:border-gray-800">
                    <div>
                        <h3 class="text-base font-bold text-gray-900 dark:text-white">
                            Lập Vận Đơn Chủ Mới (Draft Master B/L / MAWB)
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Khởi tạo Master Bill of Lading từ lô hàng hoặc booking hãng tàu.
                        </p>
                    </div>
                    <button type="button" wire:click="closeGenerate" class="text-gray-400 hover:text-gray-600">
                        &times;
                    </button>
                </div>

                <div class="mt-4 space-y-4 text-xs">
                    <!-- Shipment Selector -->
                    <div>
                        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Chọn Lô Hàng / Booking <span class="text-rose-500">*</span>
                        </label>
                        <select wire:model.live="selected_shipment_id"
                            class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                            <option value="">-- Chọn lô hàng cần lập MBL --</option>
                            @foreach ($this->availableShipments as $sh)
                                <option value="{{ $sh->id }}">
                                    {{ $sh->shipment_number }} — {{ $sh->customer?->legal_name }} ({{ $sh->carrier?->display_name ?? 'Carrier TBD' }} &bull; {{ $sh->direction }})
                                </option>
                            @endforeach
                        </select>
                        @error('selected_shipment_id') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <!-- Carrier B/L No -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Số Vận Đơn Hãng Tàu (Carrier B/L No)
                            </label>
                            <input type="text" wire:model="carrier_bl_no"
                                placeholder="Để trống để sinh tự động (MBL26-xxxxx)"
                                class="w-full font-mono rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Điều Kiện Cước (Freight Term) <span class="text-rose-500">*</span>
                            </label>
                            <select wire:model="freight_term"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                                <option value="PREPAID">FREIGHT PREPAID (Trả trước)</option>
                                <option value="COLLECT">FREIGHT COLLECT (Trả sau tại đích)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Vessel, Voyage, POL, POD -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Tên Tàu (Vessel Name)</label>
                            <input type="text" wire:model="vessel_name"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Số Chuyến (Voyage No)</label>
                            <input type="text" wire:model="voyage_no"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Cảng Xếp Hàng (POL)</label>
                            <input type="text" wire:model="port_of_loading"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Cảng Dỡ Hàng (POD)</label>
                            <input type="text" wire:model="port_of_discharge"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white" />
                        </div>
                    </div>

                    <!-- Shipper (Forwarder) -->
                    <div>
                        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Người Gửi Hàng Trên MBL (Shipper / Forwarder) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" wire:model="shipper_name"
                            class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white" />
                        <textarea wire:model="shipper_address" rows="2"
                            placeholder="Địa chỉ Forwarder / Chi nhánh"
                            class="mt-1.5 w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white"></textarea>
                    </div>

                    <!-- Consignee (Agent) -->
                    <div>
                        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Người Nhận Hàng Trên MBL (Consignee / Destination Agent) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" wire:model="consignee_name"
                            class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white" />
                        <textarea wire:model="consignee_address" rows="2"
                            placeholder="Địa chỉ đại lý cảng đến"
                            class="mt-1.5 w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white"></textarea>
                    </div>

                    <!-- Dates & Places -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Ngày Hàng Lên Tàu</label>
                            <input type="date" wire:model="shipped_on_board_date"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Ngày Phát Hành (Issue Date)</label>
                            <input type="date" wire:model="issue_date"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Nơi Phát Hành</label>
                            <input type="text" wire:model="issue_place"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white" />
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3 border-t border-gray-100 pt-4 dark:border-gray-800">
                    <button type="button" wire:click="closeGenerate"
                        class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                        Đóng
                    </button>
                    <button type="button" wire:click="generateMbl"
                        class="rounded-lg bg-brand-500 px-5 py-2 text-xs font-medium text-white hover:bg-brand-600">
                        Khởi Tạo Master B/L
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Print & Layout Modal -->
    @if ($showPrintModal && $this->detailDocument)
        @php
            $doc = $this->detailDocument;
            $hbls = $this->consolidatedHbls;
        @endphp
        <div class="fixed inset-0 z-9999 flex items-center justify-center bg-gray-900/60 backdrop-blur-xs p-2 sm:p-4 print:p-0">
            <div class="w-full max-w-4xl rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 max-h-[95vh] overflow-y-auto print:max-h-none print:shadow-none print:p-0 animate-in zoom-in-95 duration-150">
                <!-- Toolbar for Print Modal -->
                <div class="flex items-center justify-between border-b border-gray-200 pb-4 dark:border-gray-800 print:hidden">
                    <div class="flex items-center gap-2">
                        <button type="button" wire:click="$set('printViewMode', 'mbl')"
                            class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $printViewMode === 'mbl' ? 'bg-brand-500 text-white' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300' }}">
                            Vận Đơn Chủ (Master B/L)
                        </button>
                        <button type="button" wire:click="$set('printViewMode', 'manifest')"
                            class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $printViewMode === 'manifest' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300' }}">
                            Bản Kê Hàng Hóa (Consolidation Manifest)
                        </button>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button" onclick="window.print()"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-gray-900 px-4 py-2 text-xs font-medium text-white hover:bg-gray-800 dark:bg-white dark:text-gray-900">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            <span>In Văn Bản (Print)</span>
                        </button>
                        <button type="button" wire:click="closePrint" class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 dark:hover:bg-white/5">
                            &times;
                        </button>
                    </div>
                </div>

                <!-- Printable Content -->
                <div class="mt-4 bg-white text-black p-4 sm:p-6 border border-gray-300 rounded-lg text-xs leading-normal">
                    @if ($printViewMode === 'mbl')
                        <!-- MASTER BILL OF LADING LAYOUT -->
                        <div class="border-2 border-black p-4">
                            <!-- Header Grid -->
                            <div class="grid grid-cols-2 border-b-2 border-black pb-3">
                                <div>
                                    <div class="text-[10px] uppercase font-bold text-gray-600">CARRIER / OCEAN TRANSPORT LINE:</div>
                                    <h1 class="text-xl font-black uppercase tracking-wider text-black">
                                        {{ $doc->shipment?->carrier?->legal_name ?? $doc->shipment?->carrier?->display_name ?? 'OCEAN CONTAINER LINE' }}
                                    </h1>
                                    <p class="text-[10px] text-gray-700">CARRIER CODE: {{ $doc->shipment?->carrier?->code ?? 'OCL' }} &bull; MULTIMODAL TRANSPORT BILL OF LADING</p>
                                </div>
                                <div class="text-end">
                                    <div class="text-[10px] uppercase font-bold text-gray-600">MASTER B/L NUMBER:</div>
                                    <div class="text-2xl font-black font-mono text-black">{{ $doc->document_number }}</div>
                                    <div class="mt-1 inline-block border border-black px-2 py-0.5 text-[10px] font-bold uppercase">
                                        {{ $doc->release_type }} &bull; {{ $doc->freight_term }}
                                    </div>
                                </div>
                            </div>

                            <!-- Parties Section -->
                            <div class="grid grid-cols-2 border-b-2 border-black">
                                <div class="border-e-2 border-black p-2">
                                    <div class="text-[9px] font-bold uppercase text-gray-500">SHIPPER / EXPORTER (Name & Full Address):</div>
                                    <div class="font-bold text-black mt-1">{{ $doc->shipper_name }}</div>
                                    <div class="text-[10px] text-gray-800 whitespace-pre-line mt-0.5">{{ $doc->shipper_address }}</div>
                                </div>
                                <div class="p-2">
                                    <div class="text-[9px] font-bold uppercase text-gray-500">CONSIGNEE (Name & Address / To Order):</div>
                                    <div class="font-bold text-black mt-1">{{ $doc->consignee_name }}</div>
                                    <div class="text-[10px] text-gray-800 whitespace-pre-line mt-0.5">{{ $doc->consignee_address }}</div>
                                </div>
                            </div>

                            <!-- Notify Party Section -->
                            <div class="border-b-2 border-black p-2">
                                <div class="text-[9px] font-bold uppercase text-gray-500">NOTIFY PARTY (Carrier not responsible for failure to notify):</div>
                                <div class="font-bold text-black">{{ $doc->notify_party_name }}</div>
                                <div class="text-[10px] text-gray-800">{{ $doc->notify_party_address ?? 'SAME AS CONSIGNEE' }}</div>
                            </div>

                            <!-- Vessel & Routing Grid -->
                            <div class="grid grid-cols-4 border-b-2 border-black text-[10px]">
                                <div class="border-e border-black p-2">
                                    <div class="text-[9px] font-bold uppercase text-gray-500">VESSEL & VOYAGE:</div>
                                    <div class="font-bold text-black">{{ $doc->vessel_name }} {{ $doc->voyage_no }}</div>
                                </div>
                                <div class="border-e border-black p-2">
                                    <div class="text-[9px] font-bold uppercase text-gray-500">PORT OF LOADING:</div>
                                    <div class="font-bold text-black">{{ $doc->port_of_loading }}</div>
                                </div>
                                <div class="border-e border-black p-2">
                                    <div class="text-[9px] font-bold uppercase text-gray-500">PORT OF DISCHARGE:</div>
                                    <div class="font-bold text-black">{{ $doc->port_of_discharge }}</div>
                                </div>
                                <div class="p-2">
                                    <div class="text-[9px] font-bold uppercase text-gray-500">PLACE OF DELIVERY:</div>
                                    <div class="font-bold text-black">{{ $doc->place_of_delivery ?? $doc->port_of_discharge }}</div>
                                </div>
                            </div>

                            <!-- Cargo Table -->
                            <div class="border-b-2 border-black">
                                <table class="w-full text-[10px]">
                                    <thead class="border-b border-black bg-gray-100 text-gray-800 uppercase font-bold">
                                        <tr>
                                            <th class="py-2 px-2 text-start border-e border-black w-1/4">CONTAINER & SEAL NO</th>
                                            <th class="py-2 px-2 text-start border-e border-black w-2/5">DESCRIPTION OF GOODS & PACKAGES</th>
                                            <th class="py-2 px-2 text-end border-e border-black w-1/6">GROSS WEIGHT</th>
                                            <th class="py-2 px-2 text-end w-1/6">MEASUREMENT</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-300">
                                        @foreach ($doc->items as $it)
                                            <tr>
                                                <td class="py-2 px-2 border-e border-black font-mono">
                                                    <strong>{{ $it->container_number }}</strong><br>
                                                    SEAL: {{ $it->seal_number ?? 'N/A' }}
                                                </td>
                                                <td class="py-2 px-2 border-e border-black">
                                                    <div class="font-bold">{{ number_format((float)$it->package_count) }} {{ $it->package_type }}</div>
                                                    <div>{{ $it->description_of_goods }}</div>
                                                    <div class="text-[9px] text-gray-600 mt-0.5">MARKS: {{ $it->marks_and_numbers }}</div>
                                                </td>
                                                <td class="py-2 px-2 border-e border-black text-end font-mono">
                                                    {{ number_format((float)$it->gross_weight_kg, 2) }} KGS
                                                </td>
                                                <td class="py-2 px-2 text-end font-mono">
                                                    {{ number_format((float)$it->measurement_cbm, 3) }} CBM
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Footer Freight & Signature -->
                            <div class="grid grid-cols-2 pt-3 text-[10px]">
                                <div class="space-y-1">
                                    <div><strong>FREIGHT & CHARGES:</strong> {{ $doc->freight_term }} &bull; PAYABLE AT: {{ $doc->freight_payable_at }}</div>
                                    <div><strong>NO. OF ORIGINAL B/L:</strong> {{ $doc->number_of_original_bl }} (THREE)</div>
                                    <div><strong>PLACE & DATE OF ISSUE:</strong> {{ $doc->issue_place }}, {{ $doc->issue_date?->format('d/m/Y') }}</div>
                                    <div><strong>SHIPPED ON BOARD DATE:</strong> {{ $doc->shipped_on_board_date?->format('d/m/Y') }}</div>
                                    <div class="text-[8px] text-gray-500 mt-2 italic">
                                        {{ $doc->clauses }}
                                    </div>
                                </div>
                                <div class="text-end flex flex-col justify-between items-end">
                                    <div class="border border-black p-2 text-center w-56">
                                        <div class="text-[8px] uppercase font-bold text-gray-500">FOR AND ON BEHALF OF THE CARRIER</div>
                                        <div class="font-bold uppercase text-black mt-1">{{ $doc->shipment?->carrier?->legal_name ?? 'CARRIER LINE' }}</div>
                                        <div class="mt-8 border-t border-dotted border-black pt-1 text-[9px]">AS AGENT FOR CARRIER / MASTER SIGNATURE</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- CONSOLIDATION CARGO MANIFEST LAYOUT -->
                        <div class="p-2 space-y-4">
                            <!-- Manifest Header -->
                            <div class="text-center border-b-2 border-black pb-3">
                                <h1 class="text-xl font-black uppercase tracking-wider text-black">
                                    BẢN KÊ HÀNG HÓA VẬN ĐƠN CHỦ (CONSOLIDATION CARGO MANIFEST)
                                </h1>
                                <p class="text-[11px] font-semibold text-gray-700 uppercase">
                                    MASTER B/L NO: {{ $doc->document_number }} &bull; TÀU/CHUYẾN: {{ $doc->vessel_name }} {{ $doc->voyage_no }}
                                </p>
                            </div>

                            <!-- Master Details Box -->
                            <div class="grid grid-cols-3 gap-3 border border-black p-3 text-[11px]">
                                <div>
                                    <span class="text-gray-500 uppercase text-[9px] block">HÃNG VẬN TẢI (CARRIER):</span>
                                    <strong>{{ $doc->shipment?->carrier?->legal_name ?? $doc->shipment?->carrier?->display_name }}</strong>
                                </div>
                                <div>
                                    <span class="text-gray-500 uppercase text-[9px] block">CẢNG XẾP / CẢNG DỠ (POL / POD):</span>
                                    <strong>{{ $doc->port_of_loading }} &rarr; {{ $doc->port_of_discharge }}</strong>
                                </div>
                                <div>
                                    <span class="text-gray-500 uppercase text-[9px] block">NGÀY HÀNG LÊN TÀU (ON-BOARD):</span>
                                    <strong>{{ $doc->shipped_on_board_date?->format('d/m/Y') }}</strong>
                                </div>
                                <div>
                                    <span class="text-gray-500 uppercase text-[9px] block">ĐƠN VỊ GOM HÀNG (CONSOLIDATOR):</span>
                                    <strong>{{ $doc->shipper_name }}</strong>
                                </div>
                                <div>
                                    <span class="text-gray-500 uppercase text-[9px] block">ĐẠI LÝ DỠ HÀNG (DE-CONSOLIDATOR / AGENT):</span>
                                    <strong>{{ $doc->consignee_name }}</strong>
                                </div>
                                <div>
                                    <span class="text-gray-500 uppercase text-[9px] block">HÌNH THỨC GIẢI PHÓNG HÀNG:</span>
                                    <strong class="font-mono">{{ $doc->release_type }} ({{ $doc->freight_term }})</strong>
                                </div>
                            </div>

                            <!-- Consolidated House Bills Table -->
                            <div>
                                <h3 class="text-xs font-bold uppercase tracking-wider text-black mb-1">
                                    DANH MỤC VẬN ĐƠN CON GOM HÀNG (CONSOLIDATED HOUSE BILLS OF LADING):
                                </h3>
                                <table class="w-full border-collapse border border-black text-[10px]">
                                    <thead class="bg-gray-100 text-black uppercase font-bold border-b border-black">
                                        <tr>
                                            <th class="border border-black py-1.5 px-2 text-center w-8">STT</th>
                                            <th class="border border-black py-1.5 px-2 text-start">HOUSE B/L NO</th>
                                            <th class="border border-black py-1.5 px-2 text-start">NGƯỜI GỬI (SHIPPER)</th>
                                            <th class="border border-black py-1.5 px-2 text-start">NGƯỜI NHẬN (CONSIGNEE)</th>
                                            <th class="border border-black py-1.5 px-2 text-start">MÔ TẢ HÀNG HÓA</th>
                                            <th class="border border-black py-1.5 px-2 text-center">SỐ KIỆN</th>
                                            <th class="border border-black py-1.5 px-2 text-end">TRỌNG LƯỢNG (KG)</th>
                                            <th class="border border-black py-1.5 px-2 text-end">THỂ TÍCH (CBM)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $mTotPkgs = 0;
                                            $mTotGw = 0;
                                            $mTotCbm = 0;
                                        @endphp
                                        @forelse ($hbls as $index => $hbl)
                                            @php
                                                $hPkgs = $hbl->items->sum('package_count');
                                                $hGw = $hbl->items->sum('gross_weight_kg');
                                                $hCbm = $hbl->items->sum('measurement_cbm');
                                                $mTotPkgs += $hPkgs;
                                                $mTotGw += $hGw;
                                                $mTotCbm += $hCbm;
                                            @endphp
                                            <tr>
                                                <td class="border border-black py-1 px-2 text-center font-mono">{{ $index + 1 }}</td>
                                                <td class="border border-black py-1 px-2 font-mono font-bold">{{ $hbl->document_number }}</td>
                                                <td class="border border-black py-1 px-2 truncate max-w-[120px]">{{ $hbl->shipper_name }}</td>
                                                <td class="border border-black py-1 px-2 truncate max-w-[120px]">{{ $hbl->consignee_name }}</td>
                                                <td class="border border-black py-1 px-2">{{ $hbl->items->first()?->description_of_goods ?? 'GENERAL CARGO' }}</td>
                                                <td class="border border-black py-1 px-2 text-center font-mono">{{ number_format($hPkgs) }}</td>
                                                <td class="border border-black py-1 px-2 text-end font-mono">{{ number_format($hGw, 2) }}</td>
                                                <td class="border border-black py-1 px-2 text-end font-mono">{{ number_format($hCbm, 3) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="border border-black py-3 text-center text-gray-500 italic">
                                                    Chưa ghi nhận danh mục HBL gom hàng riêng biệt. Hàng đóng theo Master B/L FCL/FCL.
                                                </td>
                                            </tr>
                                        @endforelse
                                        <tr class="bg-gray-100 font-bold border-t-2 border-black">
                                            <td colspan="5" class="border border-black py-1.5 px-2 text-end uppercase">
                                                TỔNG CỘNG MANIFEST (GRAND TOTAL):
                                            </td>
                                            <td class="border border-black py-1.5 px-2 text-center font-mono">{{ number_format($mTotPkgs) }}</td>
                                            <td class="border border-black py-1.5 px-2 text-end font-mono">{{ number_format($mTotGw, 2) }} kg</td>
                                            <td class="border border-black py-1.5 px-2 text-end font-mono">{{ number_format($mTotCbm, 3) }} m³</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Containers & Seals Summary -->
                            <div class="border border-black p-3 text-[10px]">
                                <span class="font-bold uppercase text-gray-700 block mb-1">DANH SÁCH CONTAINER & CHÌ NIÊM PHONG (CONTAINER & SEAL SUMMARY):</span>
                                <div class="flex flex-wrap gap-4 font-mono">
                                    @foreach ($doc->items as $it)
                                        <div class="rounded bg-gray-50 border border-gray-300 px-2 py-1">
                                            Cont: <strong>{{ $it->container_number }}</strong> &bull; Seal: <strong>{{ $it->seal_number ?? 'N/A' }}</strong> ({{ $it->package_type }})
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Customs Declaration & Signature -->
                            <div class="grid grid-cols-2 pt-4 text-[10px]">
                                <div>
                                    <p class="font-bold uppercase text-gray-700">GHI CHÚ HẢI QUAN & CFS ĐÍCH:</p>
                                    <p class="text-gray-600 mt-1">
                                        Bản kê hàng hóa này được lập để khai báo hải quan điện tử một cửa quốc gia (NSW) và đối chiếu bàn giao hàng hóa tại kho CFS cảng đến theo quy định hàng gom quốc tế.
                                    </p>
                                </div>
                                <div class="text-end">
                                    <div class="inline-block text-center w-64">
                                        <p class="text-[10px] text-gray-600">{{ $doc->issue_place }}, ngày {{ now()->format('d') }} tháng {{ now()->format('m') }} năm {{ now()->format('Y') }}</p>
                                        <p class="font-bold uppercase mt-1">NGƯỜI LẬP BẢNG KÊ (CONSOLIDATOR)</p>
                                        <div class="mt-12 text-[10px] text-gray-500">(Ký, đóng dấu & ghi rõ họ tên)</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
