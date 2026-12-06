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

    <!-- 4 Booking KPI Overview Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Total Bookings</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                    {{ $stats['total'] }}
                </h4>
                <span class="text-xs text-brand-600 dark:text-brand-400 font-medium">Carrier Slots</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Requested / Pending CRO</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-amber-600 dark:text-amber-400">
                    {{ $stats['requested'] }}
                </h4>
                <span class="text-xs text-amber-600 font-medium">Awaiting Line Confirm</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Confirmed (CRO Ready)</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                    {{ $stats['confirmed'] }}
                </h4>
                <span class="text-xs text-emerald-600 font-medium">Ready for Empty Pickup</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Cut-off Alerts (&lt;48h)</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-rose-600 dark:text-rose-400">
                    {{ $stats['cutoff_urgent'] }}
                </h4>
                <span class="text-xs text-rose-600 font-medium">Urgent Gate-in / SI</span>
            </div>
        </div>
    </div>

    <!-- Main Carrier Booking Table Card -->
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
                        placeholder="Search Booking #, CRO, Carrier, Vessel..."
                        class="w-full rounded-lg border border-gray-200 bg-transparent py-2 pe-3 ps-9 text-xs text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white/90" />
                </div>

                <!-- Status Filter -->
                <div class="w-full sm:w-44">
                    <select wire:model.live="selectedStatus"
                        class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                        <option value="ALL">All Status</option>
                        <option value="REQUESTED">Requested (Pending)</option>
                        <option value="CONFIRMED">Confirmed</option>
                        <option value="CANCELLED">Cancelled</option>
                    </select>
                </div>
            </div>

            <!-- New Booking Action Button -->
            <button type="button" wire:click="openCreate"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-500 px-4 py-2.5 text-xs font-semibold text-white shadow-xs hover:bg-brand-600 transition">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Request Carrier Booking (Đặt Chỗ Hãng Tàu)</span>
            </button>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-start text-xs">
                <thead class="border-y border-gray-100 bg-gray-50/50 dark:border-gray-800 dark:bg-white/[0.02]">
                    <tr>
                        <th class="py-3 px-3 text-start font-semibold text-gray-600 dark:text-gray-300">Booking # / CRO Ref</th>
                        <th class="py-3 px-3 text-start font-semibold text-gray-600 dark:text-gray-300">Carrier / Shipping Line</th>
                        <th class="py-3 px-3 text-start font-semibold text-gray-600 dark:text-gray-300">Vessel & Voyage / Route</th>
                        <th class="py-3 px-3 text-start font-semibold text-gray-600 dark:text-gray-300">Cut-off Schedule</th>
                        <th class="py-3 px-3 text-start font-semibold text-gray-600 dark:text-gray-300">Equipment & Depots</th>
                        <th class="py-3 px-3 text-start font-semibold text-gray-600 dark:text-gray-300">Status</th>
                        <th class="py-3 px-3 text-end font-semibold text-gray-600 dark:text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($bookings as $bk)
                        <tr class="hover:bg-gray-50/60 dark:hover:bg-white/[0.02] transition-colors">
                            <!-- Booking # & CRO Ref -->
                            <td class="py-3 px-3">
                                <button type="button" wire:click="viewDetail({{ $bk->id }})" class="font-bold text-brand-600 hover:underline dark:text-brand-400">
                                    {{ $bk->booking_number }}
                                </button>
                                <div class="mt-0.5">
                                    @if ($bk->booking_reference)
                                        <span class="inline-flex items-center gap-1 font-mono text-[10px] text-emerald-700 bg-emerald-50 dark:bg-emerald-950/40 dark:text-emerald-400 px-1.5 py-0.5 rounded font-bold">
                                            CRO: {{ $bk->booking_reference }}
                                        </span>
                                    @else
                                        <span class="text-[10px] text-amber-600 dark:text-amber-400 italic">
                                            Pending CRO
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Carrier -->
                            <td class="py-3 px-3">
                                <p class="font-semibold text-gray-800 dark:text-white/90">
                                    {{ $bk->carrier?->display_name ?? $bk->carrier?->legal_name ?? 'Chưa chỉ định hãng tàu' }}
                                </p>
                                <p class="text-[11px] text-gray-500 dark:text-gray-400">
                                    {{ $bk->shipments->count() }} Linked Job(s)
                                </p>
                            </td>

                            <!-- Vessel & Route -->
                            <td class="py-3 px-3">
                                <p class="font-medium text-gray-900 dark:text-white/90">
                                    {{ trim(($bk->vessel_name ?? '') . ' ' . ($bk->voyage_no ?? '')) ?: 'Chưa gán tàu/chuyến' }}
                                </p>
                                <div class="flex items-center gap-1 text-[11px] text-gray-500 dark:text-gray-400 mt-0.5">
                                    @php
                                        $polLabel = $bk->polLocation?->code ?: $bk->polLocation?->name;
                                        $podLabel = $bk->podLocation?->code ?: $bk->podLocation?->name;
                                    @endphp
                                    @if ($polLabel || $podLabel)
                                        <span>{{ $polLabel ?: 'TBA' }}</span>
                                        <span>→</span>
                                        <span>{{ $podLabel ?: 'TBA' }}</span>
                                    @else
                                        <span class="italic text-gray-400">Chưa cập nhật cảng</span>
                                    @endif
                                    @if ($bk->etd)
                                        <span class="text-gray-400">· ETD: {{ $bk->etd->format('d/m') }}</span>
                                    @endif
                                </div>
                            </td>

                            <!-- Cut-off Schedule -->
                            <td class="py-3 px-3">
                                @if ($bk->cy_cutoff)
                                    <div class="font-medium {{ $bk->cy_cutoff->isPast() ? 'text-gray-400 line-through' : ($bk->cy_cutoff->diffInHours() <= 48 ? 'text-rose-600 font-bold' : 'text-gray-800 dark:text-gray-200') }}">
                                        CY: {{ $bk->cy_cutoff->format('d/m H:i') }}
                                    </div>
                                @endif
                                @if ($bk->si_cutoff)
                                    <div class="text-[11px] text-gray-500 dark:text-gray-400">
                                        SI: {{ $bk->si_cutoff->format('d/m H:i') }}
                                    </div>
                                @endif
                            </td>

                            <!-- Equipment & Depots -->
                            <td class="py-3 px-3">
                                <span class="rounded bg-brand-50 px-2 py-0.5 font-mono text-[11px] font-bold text-brand-700 dark:bg-brand-950/40 dark:text-brand-300">
                                    {{ $bk->equipment_summary }}
                                </span>
                                <p class="text-[10px] text-gray-500 dark:text-gray-400 truncate max-w-[180px] mt-0.5" title="{{ $bk->empty_pickup_depot }}">
                                    Depot: {{ $bk->empty_pickup_depot }}
                                </p>
                            </td>

                            <!-- Status -->
                            <td class="py-3 px-3">
                                @if ($bk->status === 'CONFIRMED')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                                        <span class="size-1.5 rounded-full bg-emerald-500"></span>
                                        Confirmed (CRO)
                                    </span>
                                @elseif ($bk->status === 'REQUESTED')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-medium text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">
                                        <span class="size-1.5 rounded-full bg-amber-500"></span>
                                        Requested
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2.5 py-0.5 text-[11px] font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                        {{ $bk->status }}
                                    </span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="py-3 px-3 text-end">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" wire:click="viewDetail({{ $bk->id }})" title="View Details"
                                        class="rounded-lg p-1.5 text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-white/5">
                                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </button>

                                    @if ($bk->status === 'REQUESTED')
                                        <button type="button" wire:click="openConfirm({{ $bk->id }})" title="Confirm CRO from Carrier"
                                            class="inline-flex items-center gap-1 rounded-lg bg-emerald-50 px-2.5 py-1 text-[11px] font-medium text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-900/30 dark:text-emerald-300">
                                            <span>Confirm CRO</span>
                                        </button>
                                    @endif

                                    <button type="button" wire:click="printDocument({{ $bk->id }})" title="Print Shipping Order / CRO"
                                        class="inline-flex items-center gap-1 rounded-lg bg-gray-100 px-2.5 py-1 text-[11px] font-medium text-gray-700 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300">
                                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                        <span>Print CRO</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-gray-500 dark:text-gray-400">
                                No Carrier Bookings found. Click "Request Carrier Booking" to record a new space reservation.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $bookings->links() }}
        </div>
    </div>

    <!-- Create Booking Modal -->
    @if ($showCreateModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center overflow-y-auto bg-black/50 p-4">
            <div class="relative w-full max-w-3xl rounded-2xl bg-white p-6 shadow-xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800 my-6">
                <div class="mb-4 flex items-center justify-between border-b border-gray-100 pb-3 dark:border-gray-800">
                    <div>
                        <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">
                            Đặt Chỗ Vận Tải (Carrier Booking Request / Confirmation)
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Book shipping line vessel space, specify cutoffs, and allocate empty container pickup
                        </p>
                    </div>
                    <button type="button" wire:click="$set('showCreateModal', false)" class="text-gray-400 hover:text-gray-500">
                        &times;
                    </button>
                </div>

                <form wire:submit="storeBooking" class="space-y-4 text-xs">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Carrier Selection -->
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Shipping Line / Carrier <span class="text-rose-500">*</span>
                            </label>
                            <select wire:model="carrier_partner_id"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                                <option value="">-- Choose Shipping Line / Airline --</option>
                                @foreach ($carriers as $c)
                                    <option value="{{ $c->id }}">{{ $c->partner_name }}</option>
                                @endforeach
                            </select>
                            @error('carrier_partner_id') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                        </div>

                        <!-- Booking Reference (CRO) -->
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Carrier Booking Ref / CRO # (Optional if pending)
                            </label>
                            <input type="text" wire:model="booking_reference" placeholder="e.g. ONEB12998341"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90 font-mono" />
                        </div>

                        <!-- Vessel & Voyage -->
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Vessel Name <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" wire:model="vessel_name" placeholder="e.g. ONE CONTINUITY"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                            @error('vessel_name') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Voyage No <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" wire:model="voyage_no" placeholder="e.g. 0244E"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                            @error('voyage_no') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                        </div>

                        <!-- POL & POD Locations -->
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Port of Loading (POL)</label>
                            <select wire:model="pol_location_id"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                                <option value="">-- Choose POL --</option>
                                @foreach ($locations as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->location_name }} ({{ $loc->location_code }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Port of Discharge (POD)</label>
                            <select wire:model="pod_location_id"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                                <option value="">-- Choose POD --</option>
                                @foreach ($locations as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->location_name }} ({{ $loc->location_code }})</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- ETD & ETA -->
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">ETD Date/Time</label>
                            <input type="datetime-local" wire:model="etd"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">ETA Date/Time</label>
                            <input type="datetime-local" wire:model="eta"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                        </div>

                        <!-- Cut-off Times -->
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">CY Cut-off (Closing Time)</label>
                            <input type="datetime-local" wire:model="cy_cutoff"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90 font-medium" />
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">SI Cut-off (Shipping Instruction)</label>
                            <input type="datetime-local" wire:model="si_cutoff"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                        </div>

                        <!-- Equipment & Depots -->
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Equipment Allocation <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" wire:model="equipment_summary" placeholder="e.g. 2x40HC, 1x20GP"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90 font-mono" />
                            @error('equipment_summary') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">VGM Cut-off</label>
                            <input type="datetime-local" wire:model="vgm_cutoff"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                        </div>

                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Empty Pickup Depot (Bãi Lấy Vỏ Cont)</label>
                            <input type="text" wire:model="empty_pickup_depot" placeholder="e.g. SOTRANS ICD / CAT LAI DEPOT"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Full Return Terminal (Bãi Hạ Cont Hàng)</label>
                            <input type="text" wire:model="full_return_terminal" placeholder="e.g. CAT LAI TERMINAL"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                        </div>

                        <!-- Link Shipments -->
                        <div class="sm:col-span-2">
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Assign to Shipments (Jobs)
                            </label>
                            <div class="max-h-32 overflow-y-auto rounded-lg border border-gray-200 p-2 dark:border-gray-800 space-y-1">
                                @forelse ($availableShipments as $s)
                                    <label class="flex items-center gap-2 p-1 rounded hover:bg-gray-50 dark:hover:bg-white/5 cursor-pointer">
                                        <input type="checkbox" wire:model="selected_shipment_ids" value="{{ $s->id }}"
                                            class="rounded border-gray-300 text-brand-600 focus:ring-brand-500" />
                                        <span class="font-mono font-bold">{{ $s->shipment_number }}</span>
                                        <span class="text-gray-500">· {{ $s->customer?->partner_name }}</span>
                                    </label>
                                @empty
                                    <p class="text-gray-400 italic">No available active shipments.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                        <button type="button" wire:click="$set('showCreateModal', false)"
                            class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
                            Cancel
                        </button>
                        <button type="submit"
                            class="rounded-xl bg-brand-500 px-5 py-2 text-xs font-semibold text-white hover:bg-brand-600 transition shadow-xs">
                            Confirm Booking Request
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Quick Confirm CRO Modal -->
    @if ($showConfirmModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center overflow-y-auto bg-black/50 p-4">
            <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                <div class="mb-4 flex items-center justify-between border-b pb-3 dark:border-gray-800">
                    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">
                        Xác Nhận Đặt Chỗ (Confirm Carrier CRO)
                    </h3>
                    <button type="button" wire:click="$set('showConfirmModal', false)" class="text-gray-400 hover:text-gray-500">
                        &times;
                    </button>
                </div>

                <form wire:submit="confirmCarrierBooking" class="space-y-4 text-xs">
                    <div>
                        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Carrier Confirmation Ref / CRO # <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" wire:model="confirm_reference" placeholder="e.g. ONE-CRO-998823"
                            class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs font-mono font-bold text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                        @error('confirm_reference') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Confirmed CY Cut-off Time
                        </label>
                        <input type="datetime-local" wire:model="confirm_cy_cutoff"
                            class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-3 border-t dark:border-gray-800">
                        <button type="button" wire:click="$set('showConfirmModal', false)"
                            class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
                            Cancel
                        </button>
                        <button type="submit"
                            class="rounded-xl bg-emerald-600 px-5 py-2 text-xs font-semibold text-white hover:bg-emerald-700 transition">
                            Save Confirmation & CRO
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Slide-over Detail Drawer -->
    @if ($showDetailDrawer && $currentBooking)
        @php $bk = $currentBooking; @endphp
        <div class="fixed inset-0 z-99999 flex justify-end bg-black/40">
            <div class="relative w-full max-w-xl bg-white shadow-2xl dark:bg-gray-900 flex flex-col h-full border-s border-gray-200 dark:border-gray-800">
                <!-- Header -->
                <div class="flex items-center justify-between border-b border-gray-100 p-5 dark:border-gray-800">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-base font-bold font-mono text-brand-600 dark:text-brand-400">
                                {{ $bk->booking_number }}
                            </h3>
                            <span class="rounded bg-brand-50 dark:bg-brand-950/40 text-brand-600 px-2 py-0.5 text-xs font-medium">
                                {{ $bk->status }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            Carrier: <strong>{{ $bk->carrier?->partner_name }}</strong> · Ref: <strong>{{ $bk->booking_reference ?: 'Pending CRO' }}</strong>
                        </p>
                    </div>
                    <button type="button" wire:click="$set('showDetailDrawer', false)" class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 dark:hover:bg-white/5">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Body -->
                <div class="flex-1 overflow-y-auto p-5 space-y-5 text-xs">
                    <!-- Routing & Vessel -->
                    <div class="grid grid-cols-2 gap-3 rounded-xl border border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-white/2 p-4">
                        <div>
                            <span class="text-gray-400">Vessel & Voyage:</span>
                            <div class="font-bold text-gray-800 dark:text-white/90 mt-0.5">{{ $bk->vessel_name }} {{ $bk->voyage_no }}</div>
                        </div>
                        <div>
                            <span class="text-gray-400">Allocated Equipment:</span>
                            <div class="font-bold font-mono text-brand-600 dark:text-brand-400 mt-0.5">{{ $bk->equipment_summary }}</div>
                        </div>
                        <div>
                            <span class="text-gray-400">Port of Loading (POL):</span>
                            <div class="font-medium text-gray-700 dark:text-gray-300 mt-0.5">{{ $bk->polLocation?->location_name ?? 'POL' }}</div>
                        </div>
                        <div>
                            <span class="text-gray-400">Port of Discharge (POD):</span>
                            <div class="font-medium text-gray-700 dark:text-gray-300 mt-0.5">{{ $bk->podLocation?->location_name ?? 'POD' }}</div>
                        </div>
                    </div>

                    <!-- Cut-off Times -->
                    <div class="rounded-xl border border-rose-100 bg-rose-50/40 p-4 dark:border-rose-950/50 dark:bg-rose-950/10">
                        <span class="font-bold uppercase tracking-wider text-rose-900 dark:text-rose-300 text-[10px] block mb-2">Lịch Trình Cut-off Hãng Tàu (Closing Schedule):</span>
                        <div class="grid grid-cols-3 gap-2">
                            <div>
                                <span class="text-gray-500 text-[10px] block">CY Cut-off (Hạ cont):</span>
                                <span class="font-bold text-rose-700 dark:text-rose-400">{{ $bk->cy_cutoff ? $bk->cy_cutoff->format('d/m/Y H:i') : 'TBD' }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500 text-[10px] block">SI Cut-off (Nộp SI):</span>
                                <span class="font-bold text-gray-800 dark:text-white">{{ $bk->si_cutoff ? $bk->si_cutoff->format('d/m/Y H:i') : 'TBD' }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500 text-[10px] block">VGM Cut-off:</span>
                                <span class="font-bold text-gray-800 dark:text-white">{{ $bk->vgm_cutoff ? $bk->vgm_cutoff->format('d/m/Y H:i') : 'TBD' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Depots -->
                    <div class="space-y-2">
                        <div class="p-3 rounded-xl border border-gray-100 dark:border-gray-800">
                            <span class="font-bold uppercase tracking-wider text-gray-500 text-[10px]">Bãi cấp container rỗng (Empty Depot):</span>
                            <p class="font-semibold text-gray-800 dark:text-white/90 mt-0.5">{{ $bk->empty_pickup_depot }}</p>
                        </div>
                        <div class="p-3 rounded-xl border border-gray-100 dark:border-gray-800">
                            <span class="font-bold uppercase tracking-wider text-gray-500 text-[10px]">Cảng hạ cont hàng (Full Return Terminal):</span>
                            <p class="font-semibold text-gray-800 dark:text-white/90 mt-0.5">{{ $bk->full_return_terminal }}</p>
                        </div>
                    </div>

                    <!-- Linked Shipments -->
                    <div>
                        <span class="font-bold uppercase tracking-wider text-gray-500 text-[10px] block mb-2">Các Lô Hàng Đã Gán (Linked Jobs):</span>
                        <div class="overflow-x-auto rounded-xl border border-gray-100 dark:border-gray-800">
                            <table class="w-full text-xs">
                                <thead class="bg-gray-50 dark:bg-white/2 text-gray-500">
                                    <tr>
                                        <th class="py-2 px-3 text-start">Shipment Job No</th>
                                        <th class="py-2 px-3 text-start">Customer</th>
                                        <th class="py-2 px-3 text-end">Linked At</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                    @forelse ($bk->shipments as $sh)
                                        <tr>
                                            <td class="py-2 px-3 font-mono font-medium text-brand-600 dark:text-brand-400">
                                                <a href="/operations/shipments" class="hover:underline">{{ $sh->shipment_number }}</a>
                                            </td>
                                            <td class="py-2 px-3">{{ $sh->customer?->partner_name }}</td>
                                            <td class="py-2 px-3 text-end text-gray-400">{{ $sh->pivot->linked_at ? \Carbon\Carbon::parse($sh->pivot->linked_at)->format('d/m H:i') : '' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="py-3 px-3 text-center text-gray-400 italic">No shipments linked yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="p-5 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between">
                    <button type="button" wire:click="printDocument({{ $bk->id }})" class="rounded-xl bg-gray-100 px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300">
                        Print Shipping Order / CRO
                    </button>

                    @if ($bk->status === 'REQUESTED')
                        <button type="button" wire:click="openConfirm({{ $bk->id }})" class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700 transition">
                            Confirm CRO
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Formal Printable Shipping Order / Container Release Order (CRO) Modal -->
    @if ($showPrintModal && $currentBooking)
        @php $bk = $currentBooking; @endphp
        <div class="fixed inset-0 z-99999 flex items-center justify-center overflow-y-auto bg-black/60 p-4">
            <div class="relative w-full max-w-4xl rounded-2xl bg-white p-8 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800 my-8">
                <!-- Action bar above print preview -->
                <div class="mb-6 flex items-center justify-between border-b pb-4 dark:border-gray-800">
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm font-bold text-gray-800 dark:text-white">Print Preview: {{ $bk->booking_number }}</span>
                        <span class="rounded bg-emerald-50 text-emerald-700 px-2 py-0.5 text-xs font-semibold">Official CRO Document</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <button type="button" onclick="window.print()" class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-600 transition shadow-xs inline-flex items-center gap-1.5">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            <span>Print Shipping Order (CRO)</span>
                        </button>
                        <button type="button" wire:click="$set('showPrintModal', false)" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
                            Close
                        </button>
                    </div>
                </div>

                <!-- Printable Document Sheet (Standard Vietnam Shipping Order & Container Release Order) -->
                <div class="rounded-xl border-2 border-gray-300 bg-white p-8 text-black text-xs font-sans shadow-inner">
                    <!-- Header -->
                    <div class="border-b-2 border-black pb-4 mb-4 flex items-start justify-between">
                        <div>
                            <h2 class="text-base font-extrabold uppercase tracking-wide">CARGO FMS LOGISTICS VIETNAM CO., LTD</h2>
                            <p class="text-[10px] text-gray-700 mt-0.5">Floor 8, Maritime Financial Tower, District 1, Ho Chi Minh City, Vietnam</p>
                            <p class="text-[10px] text-gray-700">Booking Desk: (+84-28) 3822-8888 · booking.ops@cargofms.com · Tax ID: 0314889922</p>
                        </div>
                        <div class="text-end">
                            <h1 class="text-lg font-black uppercase text-blue-900 tracking-wider">SHIPPING ORDER & CONTAINER RELEASE</h1>
                            <div class="text-xs font-bold text-gray-700 uppercase tracking-widest">(LỆNH CẤP CONTAINER RỖNG & HẠ BÃI)</div>
                            <div class="mt-2 text-sm font-mono font-bold text-emerald-800">CRO: {{ $bk->booking_reference ?: $bk->booking_number }}</div>
                            <div class="text-[10px] text-gray-600">Booking No: {{ $bk->booking_number }} · Date: {{ now()->format('d/m/Y') }}</div>
                        </div>
                    </div>

                    <!-- Destination Authority Box -->
                    <div class="mb-4 rounded border border-black p-2.5 bg-gray-50/50">
                        <div class="font-bold text-[11px] uppercase">
                            KÍNH GỬI (TO): BAN ĐIỀU ĐỘ BÃI CONT RỖNG (DEPOT) & CẢNG BIỂN NƠI XẾP HÀNG (TERMINAL)
                        </div>
                        <div class="text-[11px] mt-1 text-gray-800">
                            Đề nghị Quý Bãi cont cấp vỏ container rỗng đạt tiêu chuẩn đóng hàng cho phương tiện vận tải và tiếp nhận hạ bãi xếp tàu theo các chi tiết đặt chỗ dưới đây:
                        </div>
                    </div>

                    <!-- Booking Key Info Grid -->
                    <div class="grid grid-cols-2 gap-3 border border-black p-3 mb-4">
                        <div>
                            <div class="text-[10px] font-bold uppercase text-gray-600">HÃNG TÀU / CARRIER:</div>
                            <div class="text-xs font-bold uppercase mt-0.5 text-blue-900">{{ $bk->carrier?->partner_name ?? 'CARRIER' }}</div>
                            <div class="text-[10px] text-gray-600 mt-0.5">Carrier Booking Ref: <strong class="font-mono">{{ $bk->booking_reference ?: 'PENDING' }}</strong></div>
                        </div>
                        <div>
                            <div class="text-[10px] font-bold uppercase text-gray-600">SỐ LƯỢNG & LOẠI VỎ CONT CẦN CẤP:</div>
                            <div class="text-sm font-bold uppercase mt-0.5 font-mono text-emerald-800">{{ $bk->equipment_summary }}</div>
                            <div class="text-[10px] text-gray-600 mt-0.5">Tiêu chuẩn: Cấp cont sạch, không thủng rách, kín sáng, sàn gỗ tốt</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-4 gap-2 border border-black p-3 mb-4 bg-gray-50/30 text-[11px]">
                        <div>
                            <span class="text-gray-600 text-[10px] block">TÀU VẬN TẢI (VESSEL):</span>
                            <span class="font-bold">{{ $bk->vessel_name }}</span>
                        </div>
                        <div>
                            <span class="text-gray-600 text-[10px] block">CHUYẾN (VOYAGE):</span>
                            <span class="font-bold">{{ $bk->voyage_no }}</span>
                        </div>
                        <div>
                            <span class="text-gray-600 text-[10px] block">CẢNG BỐC (POL):</span>
                            <span class="font-semibold">{{ $bk->polLocation?->location_name ?? 'POL' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-600 text-[10px] block">CẢNG DỠ (POD):</span>
                            <span class="font-semibold">{{ $bk->podLocation?->location_name ?? 'POD' }}</span>
                        </div>
                    </div>

                    <!-- Cutoff Schedule Table -->
                    <table class="w-full border-collapse border border-black text-[11px] mb-4">
                        <thead>
                            <tr class="bg-gray-100 font-bold border-b border-black">
                                <th class="border border-black p-2 text-start">MỤC HẠN ĐỊNH (CUT-OFF ITEMS)</th>
                                <th class="border border-black p-2 text-start">THỜI ĐIỂM HẾT HẠN (DEADLINE)</th>
                                <th class="border border-black p-2 text-start">ĐỊA ĐIỂM THỰC HIỆN / HƯỚNG DẪN</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b border-black">
                                <td class="border border-black p-2 font-bold text-rose-800">CY CUT-OFF (HẠ BÃI CONT HÀNG):</td>
                                <td class="border border-black p-2 font-mono font-bold text-rose-800">
                                    {{ $bk->cy_cutoff ? $bk->cy_cutoff->format('d/m/Y H:i') : 'TBD' }}
                                </td>
                                <td class="border border-black p-2">Hạ bãi tại: <strong>{{ $bk->full_return_terminal }}</strong></td>
                            </tr>
                            <tr class="border-b border-black">
                                <td class="border border-black p-2 font-bold">SI CUT-OFF (NỘP CHI TIẾT B/L):</td>
                                <td class="border border-black p-2 font-mono font-bold">
                                    {{ $bk->si_cutoff ? $bk->si_cutoff->format('d/m/Y H:i') : 'TBD' }}
                                </td>
                                <td class="border border-black p-2">Gửi qua hệ thống hoặc email: docs.export@cargofms.com</td>
                            </tr>
                            <tr class="border-b border-black">
                                <td class="border border-black p-2 font-bold">VGM CUT-OFF (XÁC NHẬN KHỐI LƯỢNG):</td>
                                <td class="border border-black p-2 font-mono font-bold">
                                    {{ $bk->vgm_cutoff ? $bk->vgm_cutoff->format('d/m/Y H:i') : 'TBD' }}
                                </td>
                                <td class="border border-black p-2">Cân xe và nộp phiếu VGM điện tử trước khi hạ bãi</td>
                            </tr>
                            <tr class="border-b border-black bg-gray-50/50">
                                <td class="border border-black p-2 font-bold">ĐỊA ĐIỂM LẤY VỎ RỖNG:</td>
                                <td colspan="2" class="border border-black p-2 font-bold">
                                    {{ $bk->empty_pickup_depot }}
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Driver / Trucking Gate Pass Box -->
                    <div class="border border-black p-3 mb-6 bg-gray-50/30 text-[10px] space-y-1">
                        <div class="font-bold text-gray-900 uppercase">THÔNG TIN TÀI XẾ & PHƯƠNG TIỆN NHẬN VỎ (DÀNH CHO ĐƠN VỊ VẬN TẢI):</div>
                        <div class="grid grid-cols-3 gap-3 pt-1">
                            <div>• Biển số xe kéo: .......................................</div>
                            <div>• Biển số rơ-moóc: .....................................</div>
                            <div>• Số CCCD/Tài xế: .....................................</div>
                        </div>
                        <div class="pt-1 text-gray-600 italic">
                            * Lưu ý: Tài xế kiểm tra kỹ tình trạng vỏ container trước khi ký nhận biên bản bàn giao vỏ rỗng tại bãi (EIR).
                        </div>
                    </div>

                    <!-- Signatures -->
                    <div class="grid grid-cols-3 gap-4 text-center pt-2">
                        <div>
                            <div class="font-bold text-[10px] uppercase">ĐẠI DIỆN ĐƠN VỊ VẬN TẢI / LÁI XE</div>
                            <div class="text-[9px] text-gray-500 italic">(Ký & ghi rõ họ tên)</div>
                            <div class="h-16"></div>
                        </div>
                        <div>
                            <div class="font-bold text-[10px] uppercase">ĐIỀU ĐỘ BÃI CONT RỖNG (DEPOT)</div>
                            <div class="text-[9px] text-gray-500 italic">(Xác nhận cấp vỏ & số seal)</div>
                            <div class="h-16"></div>
                        </div>
                        <div>
                            <div class="font-bold text-[10px] uppercase text-blue-900">BỘ PHẬN ĐẶT CHỖ (BOOKING DESK)</div>
                            <div class="text-[9px] text-gray-500 italic">(Ký tên & Đóng dấu xác nhận)</div>
                            <div class="h-16 flex items-center justify-center">
                                <span class="rounded-full border-2 border-emerald-600 text-emerald-600 px-3 py-1 font-bold text-[10px] uppercase tracking-widest rotate-[-5deg]">
                                    ★ CARRIER BOOKING OK ★
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
