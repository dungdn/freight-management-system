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
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Total B/L Issued</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                    {{ \App\Models\ShipmentDocument::count() }}
                </h4>
                <span class="text-xs text-brand-600 dark:text-brand-400 font-medium">House B/L & HAWB</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Draft & Reviewing</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-amber-600 dark:text-amber-400">
                    {{ \App\Models\ShipmentDocument::whereIn('status', ['DRAFT', 'UNDER_REVIEW'])->count() }}
                </h4>
                <span class="text-xs text-amber-600 font-medium">Pending Approval</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Original B/L Issued</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                    {{ \App\Models\ShipmentDocument::where('release_type', 'ORIGINAL')->where('status', 'ISSUED')->count() }}
                </h4>
                <span class="text-xs text-blue-600 font-medium">3/3 Sets Printed</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Telex & Surrendered</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                    {{ \App\Models\ShipmentDocument::whereIn('status', ['RELEASED', 'SURRENDERED'])->count() }}
                </h4>
                <span class="text-xs text-emerald-600 font-medium">Electronic Release</span>
            </div>
        </div>
    </div>

    <!-- Main House B/L Table Card -->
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
                        placeholder="Search HBL #, Job #, Shipper..."
                        class="w-full rounded-lg border border-gray-200 bg-transparent py-2 pe-3 ps-9 text-xs text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white/90" />
                </div>

                <!-- Status Filter -->
                <div class="w-full sm:w-40">
                    <select wire:model.live="selectedStatus"
                        class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                        <option value="ALL">All Status</option>
                        <option value="DRAFT">Draft</option>
                        <option value="APPROVED">Approved</option>
                        <option value="ISSUED">Issued</option>
                        <option value="RELEASED">Released (Telex)</option>
                        <option value="SURRENDERED">Surrendered</option>
                    </select>
                </div>

                <!-- Release Type Filter -->
                <div class="w-full sm:w-40">
                    <select wire:model.live="selectedRelease"
                        class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                        <option value="ALL">All Release Types</option>
                        <option value="ORIGINAL">Original B/L (3/3)</option>
                        <option value="TELEX_RELEASE">Telex Release</option>
                        <option value="SEA_WAYBILL">Sea Waybill</option>
                    </select>
                </div>
            </div>

            <!-- Issue HBL Button -->
            <button type="button" wire:click="openGenerate"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-xs font-medium text-white shadow-theme-xs hover:bg-brand-600 focus:outline-hidden">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Issue House B/L</span>
            </button>
        </div>

        <!-- Documents Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-start text-xs text-gray-700 dark:text-gray-300">
                <thead class="border-b border-gray-100 bg-gray-50/75 text-gray-500 dark:border-gray-800 dark:bg-white/2 dark:text-gray-400">
                    <tr>
                        <th class="py-3 px-4 text-start font-semibold">B/L Number</th>
                        <th class="py-3 px-4 text-start font-semibold">Shipment Job</th>
                        <th class="py-3 px-4 text-start font-semibold">Shipper / Consignee</th>
                        <th class="py-3 px-4 text-start font-semibold">Vessel & Routing</th>
                        <th class="py-3 px-4 text-center font-semibold">Terms / Release</th>
                        <th class="py-3 px-4 text-center font-semibold">B/L Status</th>
                        <th class="py-3 px-4 text-end font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($this->documents as $doc)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-white/2 transition-colors">
                            <!-- B/L Number -->
                            <td class="py-3.5 px-4 font-mono font-medium text-brand-600 dark:text-brand-400">
                                <button type="button" wire:click="openDetail({{ $doc->id }})" class="hover:underline">
                                    {{ $doc->document_number }}
                                </button>
                                <span class="ms-1 text-[10px] text-gray-400 font-sans">
                                    Rev {{ $doc->revisions->count() ?: 1 }}
                                </span>
                            </td>

                            <!-- Shipment Job -->
                            <td class="py-3.5 px-4">
                                <div class="font-mono font-semibold text-gray-800 dark:text-white/90">
                                    {{ $doc->shipment?->shipment_number }}
                                </div>
                                <div class="text-[11px] text-gray-400">
                                    {{ $doc->shipment?->customer?->legal_name }}
                                </div>
                            </td>

                            <!-- Shipper & Consignee -->
                            <td class="py-3.5 px-4 max-w-xs truncate">
                                <div class="font-medium text-gray-800 dark:text-white/90 truncate">
                                    Shipper: {{ $doc->shipper_name }}
                                </div>
                                <div class="text-[11px] text-gray-400 truncate">
                                    To: {{ $doc->consignee_name }}
                                </div>
                            </td>

                            <!-- Vessel & Routing -->
                            <td class="py-3.5 px-4">
                                <div class="font-medium text-gray-800 dark:text-white/90">
                                    {{ $doc->vessel_name ?? '—' }} {{ $doc->voyage_no ? "({$doc->voyage_no})" : '' }}
                                </div>
                                <div class="text-[11px] text-gray-400">
                                    {{ $doc->port_of_loading }} &rarr; {{ $doc->port_of_discharge }}
                                </div>
                            </td>

                            <!-- Terms & Release -->
                            <td class="py-3.5 px-4 text-center">
                                <span class="font-mono font-semibold text-[11px] {{ $doc->freight_term === 'PREPAID' ? 'text-blue-600 dark:text-blue-400' : 'text-purple-600 dark:text-purple-400' }}">
                                    {{ $doc->freight_term }}
                                </span>
                                <div class="text-[10px] text-gray-400">
                                    {{ str_replace('_', ' ', $doc->release_type) }}
                                </div>
                            </td>

                            <!-- Status Badge -->
                            <td class="py-3.5 px-4 text-center">
                                @php
                                    $st = $doc->status;
                                    $badge = match ($st) {
                                        'DRAFT' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-400',
                                        'APPROVED' => 'bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-400',
                                        'ISSUED' => 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-400',
                                        'RELEASED' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-400',
                                        'SURRENDERED' => 'bg-teal-50 text-teal-700 dark:bg-teal-950/40 dark:text-teal-400',
                                        default => 'bg-gray-50 text-gray-700 dark:bg-gray-800 dark:text-gray-300'
                                    };
                                @endphp
                                <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $badge }}">
                                    <span class="size-1.5 rounded-full bg-current"></span>
                                    {{ $st }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="py-3.5 px-4 text-end">
                                <div class="flex items-center justify-end gap-1.5">
                                    <!-- Print / View B/L -->
                                    <button type="button" wire:click="openPrint({{ $doc->id }})"
                                        class="rounded-lg p-1.5 text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-white/5"
                                        title="Print / View B/L Layout">
                                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                        </svg>
                                    </button>

                                    <!-- Detail Drawer -->
                                    <button type="button" wire:click="openDetail({{ $doc->id }})"
                                        class="rounded-lg p-1.5 text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5"
                                        title="View Details">
                                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>

                                    @if ($doc->status === 'DRAFT')
                                        <button type="button" wire:click="approveHbl({{ $doc->id }})"
                                            class="rounded bg-blue-50 px-2 py-1 text-[11px] font-medium text-blue-600 hover:bg-blue-100 dark:bg-blue-950/40 dark:text-blue-400">
                                            Approve
                                        </button>
                                    @elseif ($doc->status === 'APPROVED')
                                        <button type="button" wire:click="issueHbl({{ $doc->id }}, 'ORIGINAL')"
                                            class="rounded bg-indigo-600 px-2 py-1 text-[11px] font-medium text-white hover:bg-indigo-700">
                                            Issue 3/3
                                        </button>
                                    @elseif ($doc->status === 'ISSUED' && $doc->release_type === 'ORIGINAL')
                                        <button type="button" wire:click="releaseTelexHbl({{ $doc->id }})"
                                            class="rounded bg-emerald-50 px-2 py-1 text-[11px] font-medium text-emerald-600 hover:bg-emerald-100 dark:bg-emerald-950/40 dark:text-emerald-400"
                                            title="Telex Release">
                                            Telex
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                No House Bills of Lading found. Click <strong class="text-brand-500 font-semibold cursor-pointer" wire:click="openGenerate">Issue House B/L</strong> to create from an active shipment.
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

    <!-- Generate HBL Modal -->
    @if ($showGenerateModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-xs overflow-y-auto"
            @keydown.escape.window="$wire.closeGenerate()">
            <div class="relative w-full max-w-2xl rounded-2xl border border-gray-200 bg-white p-6 shadow-2xl dark:border-gray-800 dark:bg-gray-900 my-8">
                <div class="flex items-center justify-between pb-4 border-b border-gray-100 dark:border-gray-800">
                    <div>
                        <h3 class="text-base font-bold text-gray-800 dark:text-white/90">Issue House Bill of Lading (HBL)</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Pulls routing and cargo details directly from active operational shipment</p>
                    </div>
                    <button type="button" wire:click="closeGenerate" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                </div>

                <form wire:submit="generateHbl" class="mt-5 space-y-4">
                    <!-- Shipment Selector -->
                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Select Source Shipment Job *</label>
                        <select wire:model.live="selected_shipment_id" class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white/90">
                            <option value="">-- Choose Shipment --</option>
                            @foreach ($this->availableShipments as $s)
                                <option value="{{ $s->id }}">
                                    {{ $s->shipment_number }} — {{ $s->customer?->legal_name }} ({{ $s->transport_mode }} {{ $s->direction }})
                                </option>
                            @endforeach
                        </select>
                        @error('selected_shipment_id') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <!-- Shipper Box -->
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Shipper (Consignor) *</label>
                            <input type="text" wire:model="shipper_name" placeholder="Shipper legal name..." class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white/90 mb-2" />
                            <textarea wire:model="shipper_address" rows="2" placeholder="Shipper full address..." class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white/90"></textarea>
                        </div>

                        <!-- Consignee Box -->
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Consignee *</label>
                            <input type="text" wire:model="consignee_name" placeholder="Consignee or TO ORDER..." class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white/90 mb-2" />
                            <textarea wire:model="consignee_address" rows="2" placeholder="Consignee full address..." class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white/90"></textarea>
                        </div>

                        <!-- Notify Party -->
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Notify Party</label>
                            <input type="text" wire:model="notify_party_name" placeholder="Notify party or SAME AS CONSIGNEE..." class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white/90" />
                        </div>

                        <!-- Freight Term & Issue Place -->
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Freight Term *</label>
                            <select wire:model="freight_term" class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white/90">
                                <option value="PREPAID">FREIGHT PREPAID (Export)</option>
                                <option value="COLLECT">FREIGHT COLLECT (Import)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Place & Date of Issue</label>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="text" wire:model="issue_place" placeholder="Issue place..." class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white/90" />
                                <input type="date" wire:model="issue_date" class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white/90" />
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100 dark:border-gray-800">
                        <button type="button" wire:click="closeGenerate" class="rounded-lg border border-gray-200 px-4 py-2 text-xs font-medium text-gray-600 hover:bg-gray-50 dark:border-gray-800 dark:text-gray-300">
                            Cancel
                        </button>
                        <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2 text-xs font-medium text-white shadow-theme-xs hover:bg-brand-600">
                            Generate Draft B/L
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Detail Drawer -->
    @if ($showDetailDrawer && $this->detailDocument)
        @php $doc = $this->detailDocument; @endphp
        <div class="fixed inset-0 z-50 overflow-hidden bg-gray-900/50 backdrop-blur-xs"
            @keydown.escape.window="$wire.closeDetail()">
            <div class="fixed inset-y-0 end-0 flex max-w-full ps-10">
                <div class="w-screen max-w-2xl bg-white shadow-2xl dark:bg-gray-900 flex flex-col">
                    <div class="flex items-center justify-between p-6 border-b border-gray-100 dark:border-gray-800">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-lg font-bold font-mono text-brand-600 dark:text-brand-400">
                                    {{ $doc->document_number }}
                                </h3>
                                <span class="rounded bg-brand-50 dark:bg-brand-950/40 text-brand-600 px-2 py-0.5 text-xs font-medium">
                                    {{ $doc->status }} ({{ $doc->release_type }})
                                </span>
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                Linked Job: <strong>{{ $doc->shipment?->shipment_number }}</strong>
                            </p>
                        </div>
                        <button type="button" wire:click="closeDetail" class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 dark:hover:bg-white/5">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="flex-1 overflow-y-auto p-6 space-y-5 text-xs">
                        <!-- Key Metadata -->
                        <div class="grid grid-cols-2 gap-4 rounded-xl border border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-white/2 p-4">
                            <div>
                                <span class="text-gray-400">Vessel & Voyage:</span>
                                <div class="font-bold text-gray-800 dark:text-white/90 mt-0.5">{{ $doc->vessel_name }} {{ $doc->voyage_no }}</div>
                            </div>
                            <div>
                                <span class="text-gray-400">Freight Term:</span>
                                <div class="font-bold text-gray-800 dark:text-white/90 mt-0.5">{{ $doc->freight_term }} (Payable: {{ $doc->freight_payable_at }})</div>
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

                        <!-- Parties -->
                        <div class="space-y-3">
                            <div>
                                <span class="font-bold uppercase tracking-wider text-gray-500 text-[10px]">Shipper:</span>
                                <p class="font-semibold text-gray-800 dark:text-white/90">{{ $doc->shipper_name }}</p>
                                <p class="text-gray-500 text-[11px]">{{ $doc->shipper_address }}</p>
                            </div>
                            <div>
                                <span class="font-bold uppercase tracking-wider text-gray-500 text-[10px]">Consignee:</span>
                                <p class="font-semibold text-gray-800 dark:text-white/90">{{ $doc->consignee_name }}</p>
                                <p class="text-gray-500 text-[11px]">{{ $doc->consignee_address }}</p>
                            </div>
                        </div>

                        <!-- Goods & Containers -->
                        <div>
                            <span class="font-bold uppercase tracking-wider text-gray-500 text-[10px] block mb-2">Particulars of Goods & Containers:</span>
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
                                                <td class="py-2 px-3 font-mono font-medium">{{ $it->container_number }} / {{ $it->seal_number }}</td>
                                                <td class="py-2 px-3">{{ $it->description_of_goods }}</td>
                                                <td class="py-2 px-3 text-center">{{ number_format((float)$it->package_count, 0) }} {{ $it->package_type }}</td>
                                                <td class="py-2 px-3 text-end font-mono">{{ number_format((float)$it->gross_weight_kg, 2) }} kg</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Drawer Footer Actions -->
                    <div class="p-6 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between">
                        <button type="button" wire:click="openPrint({{ $doc->id }})" class="rounded-lg bg-gray-100 px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300">
                            Print B/L Layout
                        </button>

                        <div class="flex items-center gap-2">
                            @if ($doc->status === 'DRAFT')
                                <button type="button" wire:click="approveHbl({{ $doc->id }})" class="rounded-lg bg-blue-600 px-4 py-2 text-xs font-medium text-white hover:bg-blue-700">
                                    Approve B/L
                                </button>
                            @elseif ($doc->status === 'APPROVED')
                                <button type="button" wire:click="issueHbl({{ $doc->id }}, 'ORIGINAL')" class="rounded-lg bg-indigo-600 px-4 py-2 text-xs font-medium text-white hover:bg-indigo-700">
                                    Issue Original Set (3/3)
                                </button>
                            @elseif ($doc->status === 'ISSUED' && $doc->release_type === 'ORIGINAL')
                                <button type="button" wire:click="releaseTelexHbl({{ $doc->id }})" class="rounded-lg bg-emerald-600 px-4 py-2 text-xs font-medium text-white hover:bg-emerald-700">
                                    Authorize Telex Release
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Printable Bill of Lading View Modal (Standard International Maritime Layout) -->
    @if ($showPrintModal && $this->detailDocument)
        @php $doc = $this->detailDocument; @endphp
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/80 backdrop-blur-xs overflow-y-auto"
            @keydown.escape.window="$wire.closePrint()">
            <div class="relative w-full max-w-4xl rounded-2xl bg-white text-gray-900 shadow-2xl p-6 sm:p-8 my-8 print:p-0 print:m-0 print:shadow-none print:w-full">
                <!-- Action bar (hidden on print) -->
                <div class="flex items-center justify-between pb-4 mb-4 border-b border-gray-200 print:hidden">
                    <div class="flex items-center gap-2">
                        <span class="font-mono font-bold text-sm text-brand-600">{{ $doc->document_number }}</span>
                        <span class="rounded bg-gray-100 px-2 py-0.5 text-xs font-semibold">{{ $doc->release_type }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 rounded-lg bg-brand-500 px-4 py-1.5 text-xs font-medium text-white hover:bg-brand-600 shadow-theme-xs">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            <span>Print Document</span>
                        </button>
                        <button type="button" wire:click="closePrint" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                    </div>
                </div>

                <!-- Bill of Lading Document Container -->
                <div class="border-2 border-black font-sans text-[11px] leading-tight bg-white p-4">
                    <!-- Header Box -->
                    <div class="grid grid-cols-12 border-b-2 border-black pb-2">
                        <div class="col-span-7 pr-3">
                            <h2 class="text-base font-black uppercase tracking-wider text-black">
                                CARGO FMS LOGISTICS CO., LTD
                            </h2>
                            <p class="text-[9px] uppercase text-gray-700">International Freight Forwarding & Multimodal Transport Operator</p>
                            <p class="text-[9px] text-gray-600 mt-1">Head Office: Suite 1205, Diamond Plaza, 34 Le Duan, Dist. 1, Ho Chi Minh City, Vietnam</p>
                        </div>
                        <div class="col-span-5 text-right pl-3 border-l-2 border-black">
                            <h3 class="text-xs font-black uppercase tracking-tight">BILL OF LADING</h3>
                            <div class="text-[9px] uppercase text-gray-600 mt-0.5">FOR MULTIMODAL TRANSPORT OR PORT-TO-PORT SHIPMENT</div>
                            <div class="mt-2 text-xs font-mono font-black text-black">B/L NO: {{ $doc->document_number }}</div>
                            <div class="text-[9px] text-gray-500 font-mono">BOOKING REF: {{ $doc->shipment?->shipment_number }}</div>
                        </div>
                    </div>

                    <!-- Shipper / Consignee / Notify Grid -->
                    <div class="grid grid-cols-12 border-b-2 border-black">
                        <!-- Left: Shipper, Consignee, Notify Party -->
                        <div class="col-span-7 border-r-2 border-black">
                            <!-- Shipper Box -->
                            <div class="p-2 border-b border-black min-h-20">
                                <span class="text-[8px] font-bold uppercase tracking-wider block text-gray-600">Shipper / Consignor:</span>
                                <div class="font-bold text-black uppercase mt-0.5">{{ $doc->shipper_name }}</div>
                                <div class="whitespace-pre-line text-gray-800 text-[10px]">{{ $doc->shipper_address }}</div>
                            </div>

                            <!-- Consignee Box -->
                            <div class="p-2 border-b border-black min-h-20">
                                <span class="text-[8px] font-bold uppercase tracking-wider block text-gray-600">Consignee (or order of):</span>
                                <div class="font-bold text-black uppercase mt-0.5">{{ $doc->consignee_name }}</div>
                                <div class="whitespace-pre-line text-gray-800 text-[10px]">{{ $doc->consignee_address }}</div>
                            </div>

                            <!-- Notify Party Box -->
                            <div class="p-2 min-h-16">
                                <span class="text-[8px] font-bold uppercase tracking-wider block text-gray-600">Notify Party (Carrier not responsible for failure to notify):</span>
                                <div class="font-bold text-black uppercase mt-0.5">{{ $doc->notify_party_name }}</div>
                                <div class="whitespace-pre-line text-gray-800 text-[10px]">{{ $doc->notify_party_address }}</div>
                            </div>
                        </div>

                        <!-- Right: Clauses & Release Watermark -->
                        <div class="col-span-5 p-3 flex flex-col justify-between bg-gray-50/50">
                            <div>
                                <span class="text-[8px] font-bold uppercase block text-gray-600">Release Classification:</span>
                                <div class="text-sm font-black font-mono mt-1 text-black">
                                    {{ $doc->release_type === 'ORIGINAL' ? 'ORIGINAL (3/3)' : 'TELEX RELEASE / SURRENDERED' }}
                                </div>
                                <p class="text-[8px] text-gray-600 mt-2 leading-relaxed">
                                    Taken in charge in apparent good order and condition, unless otherwise noted herein, at the place of receipt for transport and delivery as specified.
                                </p>
                            </div>
                            <div class="border-t border-gray-300 pt-2 text-[8px] text-gray-500">
                                Multi-modal Transport Operator Standard Liability Clauses Apply.
                            </div>
                        </div>
                    </div>

                    <!-- Routing Grid (Pre-carriage, Vessel, POL, POD, Delivery) -->
                    <div class="grid grid-cols-12 border-b-2 border-black text-[10px]">
                        <div class="col-span-3 p-1.5 border-r border-black">
                            <span class="text-[8px] font-bold uppercase block text-gray-600">Ocean Vessel & Voyage:</span>
                            <div class="font-bold uppercase">{{ $doc->vessel_name }} {{ $doc->voyage_no }}</div>
                        </div>
                        <div class="col-span-3 p-1.5 border-r border-black">
                            <span class="text-[8px] font-bold uppercase block text-gray-600">Port of Loading (POL):</span>
                            <div class="font-bold uppercase">{{ $doc->port_of_loading }}</div>
                        </div>
                        <div class="col-span-3 p-1.5 border-r border-black">
                            <span class="text-[8px] font-bold uppercase block text-gray-600">Port of Discharge (POD):</span>
                            <div class="font-bold uppercase">{{ $doc->port_of_discharge }}</div>
                        </div>
                        <div class="col-span-3 p-1.5">
                            <span class="text-[8px] font-bold uppercase block text-gray-600">Place of Delivery:</span>
                            <div class="font-bold uppercase">{{ $doc->place_of_delivery }}</div>
                        </div>
                    </div>

                    <!-- Particulars of Goods Table -->
                    <div class="border-b-2 border-black min-h-48">
                        <table class="w-full text-start text-[10px]">
                            <thead class="border-b border-black text-[8px] uppercase tracking-wider font-bold bg-gray-100">
                                <tr>
                                    <th class="py-1 px-2 text-start w-1/4">Container & Seal No. / Marks</th>
                                    <th class="py-1 px-2 text-center w-1/6">No. of Packages</th>
                                    <th class="py-1 px-2 text-start w-1/3">Description of Goods</th>
                                    <th class="py-1 px-2 text-end w-1/6">Gross Weight (KG)</th>
                                    <th class="py-1 px-2 text-end w-1/12">CBM</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($doc->items as $it)
                                    <tr>
                                        <td class="py-2 px-2 align-top font-mono">
                                            <strong>{{ $it->container_number }}</strong>
                                            @if ($it->seal_number) <span class="block text-[9px] text-gray-600">SEAL: {{ $it->seal_number }}</span> @endif
                                            <span class="block text-[8px] text-gray-500">{{ $it->marks_and_numbers }}</span>
                                        </td>
                                        <td class="py-2 px-2 align-top text-center font-bold">
                                            {{ number_format((float)$it->package_count, 0) }} {{ $it->package_type }}
                                        </td>
                                        <td class="py-2 px-2 align-top uppercase">
                                            {{ $it->description_of_goods }}
                                        </td>
                                        <td class="py-2 px-2 align-top text-end font-mono font-bold">
                                            {{ number_format((float)$it->gross_weight_kg, 2) }}
                                        </td>
                                        <td class="py-2 px-2 align-top text-end font-mono">
                                            {{ number_format((float)$it->measurement_cbm, 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Freight & Signature Box -->
                    <div class="grid grid-cols-12 text-[9px]">
                        <div class="col-span-4 p-2 border-r border-black">
                            <span class="text-[8px] font-bold uppercase block text-gray-600">Freight & Charges:</span>
                            <div class="text-xs font-black font-mono text-black mt-1">FREIGHT {{ $doc->freight_term }}</div>
                            <span class="text-[8px] text-gray-600 block mt-1">Payable at: {{ $doc->freight_payable_at }}</span>
                        </div>
                        <div class="col-span-3 p-2 border-r border-black">
                            <span class="text-[8px] font-bold uppercase block text-gray-600">No. of Original B/Ls:</span>
                            <div class="text-xs font-black font-mono text-black mt-1">{{ $doc->number_of_original_bl }} (THREE)</div>
                            <span class="text-[8px] text-gray-600 block mt-1">Date: {{ $doc->issue_date?->format('d/m/Y') }}</span>
                        </div>
                        <div class="col-span-5 p-2 flex flex-col justify-between min-h-20">
                            <div>
                                <span class="text-[8px] font-bold uppercase block text-gray-600">Signed for and on behalf of the Carrier / MTO:</span>
                                <div class="text-[9px] font-bold text-black uppercase mt-0.5">CARGO FMS LOGISTICS CO., LTD</div>
                            </div>
                            <div class="border-t border-black pt-1 text-center text-[8px] text-gray-500 uppercase">
                                As Carrier / Authorized Agent
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
