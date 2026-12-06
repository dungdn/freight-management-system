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

    <!-- 4 Air Freight KPI Overview Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Total Air Consignments</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                    {{ $this->kpis['total_air_jobs'] }}
                </h4>
                <span class="text-xs text-sky-600 dark:text-sky-400 font-medium">Export & Import</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Total Chargeable Weight</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-brand-600 dark:text-brand-400 font-mono">
                    {{ number_format($this->kpis['total_chargeable_weight'], 1) }} <span class="text-xs font-normal text-gray-500">kg</span>
                </h4>
                <span class="text-xs text-gray-400 font-medium">IATA 1:6 Ratio</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">In Flight / Transshipment</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                    {{ $this->kpis['in_flight'] }}
                </h4>
                <span class="text-xs text-blue-600 font-medium">Airborne</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Security Screened / Cleared</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                    {{ $this->kpis['screened_cleared'] }}
                </h4>
                <span class="text-xs text-emerald-600 font-medium">SPX Verified</span>
            </div>
        </div>
    </div>

    <!-- Main Air Freight Table Card -->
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
                        placeholder="Search MAWB, Flight #, Airport..."
                        class="w-full rounded-lg border border-gray-200 bg-transparent py-2 pe-3 ps-9 text-xs text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white/90" />
                </div>

                <!-- Direction Filter -->
                <div class="w-full sm:w-36">
                    <select wire:model.live="selectedDirection"
                        class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                        <option value="ALL">All Directions</option>
                        <option value="OUTBOUND">Air Export</option>
                        <option value="INBOUND">Air Import</option>
                    </select>
                </div>

                <!-- Status Filter -->
                <div class="w-full sm:w-44">
                    <select wire:model.live="selectedStatus"
                        class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                        <option value="ALL">All Milestones</option>
                        <option value="AIR_BOOKING_PLACED">Booking Placed</option>
                        <option value="CARGO_SCREENED">Cargo Screened (SPX)</option>
                        <option value="TENDERED_TO_AIRLINE">Tendered to Airline</option>
                        <option value="IN_TRANSIT">Flight In Transit</option>
                        <option value="ARRIVED">Arrived at Airport</option>
                        <option value="CUSTOMS_CLEARED">Customs Cleared</option>
                        <option value="DELIVERED">Cargo Retrieved</option>
                    </select>
                </div>
            </div>

            <!-- Action Button -->
            <div class="flex items-center gap-2">
                <button type="button" wire:click="openCreate"
                    class="inline-flex items-center gap-2 rounded-lg bg-sky-600 px-4 py-2 text-xs font-medium text-white shadow-theme-xs hover:bg-sky-700">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Lập Lô Hàng Air Mới (New Air Shipment)</span>
                </button>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-start text-xs text-gray-600 dark:text-gray-400">
                <thead class="border-b border-gray-100 bg-gray-50/50 text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:border-gray-800 dark:bg-white/2 dark:text-gray-400">
                    <tr>
                        <th class="py-3 px-4 text-start">Job # & Direction</th>
                        <th class="py-3 px-4 text-start">MAWB & HAWB</th>
                        <th class="py-3 px-4 text-start">Airline & Flight</th>
                        <th class="py-3 px-4 text-start">Airport Routing</th>
                        <th class="py-3 px-4 text-end">Gross Wt</th>
                        <th class="py-3 px-4 text-end">Chargeable Wt</th>
                        <th class="py-3 px-4 text-center">Security & Terminal</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($this->shipments as $sh)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-white/2">
                            <td class="py-3.5 px-4">
                                <div class="font-mono font-bold text-gray-900 dark:text-white">
                                    {{ $sh->shipment_number }}
                                </div>
                                <div class="mt-0.5">
                                    <span class="inline-flex items-center rounded px-1.5 py-0.2 text-[10px] font-semibold {{ $sh->direction === 'OUTBOUND' ? 'bg-sky-50 text-sky-700 dark:bg-sky-950/40 dark:text-sky-300' : 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300' }}">
                                        {{ $sh->direction === 'OUTBOUND' ? 'AIR EXPORT' : 'AIR IMPORT' }}
                                    </span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-mono font-bold text-brand-600 dark:text-brand-400">
                                    {{ $sh->mawb_display ?? 'PENDING MAWB' }}
                                </div>
                                <div class="font-mono text-[11px] text-gray-500 dark:text-gray-400">
                                    HAWB: {{ $sh->house_bl_no ?? 'N/A' }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-medium text-gray-900 dark:text-white">
                                    {{ $sh->flight_no }} &bull; {{ $sh->carrier?->display_name ?? 'Airline' }}
                                </div>
                                <div class="text-[11px] text-gray-500 dark:text-gray-400">
                                    Flight Date: {{ $sh->flight_date?->format('d/m/Y') ?? 'TBD' }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-1.5 font-bold font-mono text-gray-800 dark:text-gray-200">
                                    <span class="rounded bg-gray-100 dark:bg-white/5 px-1.5 py-0.5 text-xs text-sky-700 dark:text-sky-300">
                                        {{ $sh->originAirport?->iata_code ?? 'ORG' }}
                                    </span>
                                    <span>&rarr;</span>
                                    <span class="rounded bg-gray-100 dark:bg-white/5 px-1.5 py-0.5 text-xs text-sky-700 dark:text-sky-300">
                                        {{ $sh->destinationAirport?->iata_code ?? 'DST' }}
                                    </span>
                                </div>
                                <div class="text-[10px] text-gray-400 truncate max-w-[150px]">
                                    {{ $sh->destinationAirport?->name ?? 'Destination' }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-end font-mono">
                                {{ number_format((float)$sh->cargoItems->sum('gross_weight_kg'), 1) }} kg
                                <div class="text-[10px] text-gray-400">
                                    {{ number_format((float)$sh->cargoItems->sum('package_count')) }} pkgs
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-end font-mono">
                                <span class="font-bold text-brand-600 dark:text-brand-400 text-xs">
                                    {{ number_format((float)$sh->chargeable_weight_kg, 1) }} kg
                                </span>
                                <div class="text-[10px] text-gray-400">
                                    {{ number_format((float)$sh->cargoItems->sum('volume_cbm'), 3) }} CBM
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex items-center rounded-md px-1.5 py-0.5 text-[10px] font-bold {{ $sh->cargo_security_status === 'SPX' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300' : 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300' }}">
                                    {{ $sh->cargo_security_status }}
                                </span>
                                <div class="text-[10px] text-gray-400 mt-0.5">
                                    {{ $sh->air_terminal }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @php
                                    $badge = match($sh->operational_status) {
                                        'AIR_BOOKING_PLACED' => ['bg' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/30 dark:text-amber-400 border-amber-200', 'label' => 'BOOKED'],
                                        'CARGO_SCREENED' => ['bg' => 'bg-blue-50 text-blue-700 dark:bg-blue-950/30 dark:text-blue-400 border-blue-200', 'label' => 'SCREENED (SPX)'],
                                        'TENDERED_TO_AIRLINE' => ['bg' => 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/30 dark:text-indigo-400 border-indigo-200', 'label' => 'TENDERED'],
                                        'IN_TRANSIT' => ['bg' => 'bg-sky-50 text-sky-700 dark:bg-sky-950/30 dark:text-sky-400 border-sky-200', 'label' => 'IN FLIGHT'],
                                        'ARRIVED' => ['bg' => 'bg-purple-50 text-purple-700 dark:bg-purple-950/30 dark:text-purple-400 border-purple-200', 'label' => 'ARRIVED'],
                                        'CUSTOMS_CLEARED' => ['bg' => 'bg-teal-50 text-teal-700 dark:bg-teal-950/30 dark:text-teal-400 border-teal-200', 'label' => 'CLEARED'],
                                        'DELIVERED' => ['bg' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/30 dark:text-emerald-400 border-emerald-200', 'label' => 'RETRIEVED'],
                                        default => ['bg' => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300 border-gray-200', 'label' => $sh->operational_status ?? 'DRAFT'],
                                    };
                                @endphp
                                <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[10px] font-semibold {{ $badge['bg'] }}">
                                    {{ $badge['label'] }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-end">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" wire:click="openDetail({{ $sh->id }})"
                                        class="rounded-md border border-gray-200 bg-white px-2 py-1 text-[11px] font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                        Chi tiết
                                    </button>

                                    <!-- Quick Milestone Step -->
                                    @if ($sh->operational_status === 'AIR_BOOKING_PLACED')
                                        <button type="button" wire:click="openMilestone({{ $sh->id }}, 'CARGO_SCREENED')"
                                            class="rounded-md bg-blue-600 px-2 py-1 text-[11px] font-medium text-white shadow-theme-xs hover:bg-blue-700">
                                            Soi chiếu (SPX)
                                        </button>
                                    @elseif ($sh->operational_status === 'CARGO_SCREENED')
                                        <button type="button" wire:click="openMilestone({{ $sh->id }}, 'TENDERED_TO_AIRLINE')"
                                            class="rounded-md bg-indigo-600 px-2 py-1 text-[11px] font-medium text-white shadow-theme-xs hover:bg-indigo-700">
                                            Bàn giao hãng bay
                                        </button>
                                    @elseif ($sh->operational_status === 'TENDERED_TO_AIRLINE')
                                        <button type="button" wire:click="openMilestone({{ $sh->id }}, 'FLIGHT_DEPARTED')"
                                            class="rounded-md bg-sky-600 px-2 py-1 text-[11px] font-medium text-white shadow-theme-xs hover:bg-sky-700">
                                            Bay (Departed)
                                        </button>
                                    @elseif ($sh->operational_status === 'IN_TRANSIT')
                                        <button type="button" wire:click="openMilestone({{ $sh->id }}, 'FLIGHT_ARRIVED')"
                                            class="rounded-md bg-purple-600 px-2 py-1 text-[11px] font-medium text-white shadow-theme-xs hover:bg-purple-700">
                                            Hạ cánh (Arrived)
                                        </button>
                                    @elseif ($sh->operational_status === 'ARRIVED')
                                        <button type="button" wire:click="openMilestone({{ $sh->id }}, 'CUSTOMS_CLEARED')"
                                            class="rounded-md bg-teal-600 px-2 py-1 text-[11px] font-medium text-white shadow-theme-xs hover:bg-teal-700">
                                            Thông quan
                                        </button>
                                    @elseif ($sh->operational_status === 'CUSTOMS_CLEARED')
                                        <button type="button" wire:click="openMilestone({{ $sh->id }}, 'CARGO_RETRIEVED')"
                                            class="rounded-md bg-emerald-600 px-2 py-1 text-[11px] font-medium text-white shadow-theme-xs hover:bg-emerald-700">
                                            Giao hàng (POD)
                                        </button>
                                    @endif

                                    <button type="button" wire:click="openPrint({{ $sh->id }})"
                                        class="rounded-md border border-gray-200 bg-white p-1 text-gray-600 hover:text-sky-600 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300"
                                        title="In Bản kê hàng không (IATA Air Cargo Manifest & Flight Slip)">
                                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24-1.03-.48-2.147-.48-3.329A8.001 8.001 0 0119.78 8.5H21a2 2 0 012 2v6a2 2 0 01-2 2h-1.5M6 19h12a2 2 0 002-2v-4a2 2 0 00-2-2H6a2 2 0 00-2 2v4a2 2 0 002 2zm0-10V5a2 2 0 012-2h8a2 2 0 012 2v4" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-8 text-center text-gray-400">
                                Chưa có lô hàng vận tải hàng không (Air Freight) nào được ghi nhận.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $this->shipments->links() }}
        </div>
    </div>

    <!-- Create Air Shipment Modal with Live Volumetric Calculator -->
    @if ($showCreateModal)
        <div class="fixed inset-0 z-9999 flex items-center justify-center bg-gray-900/50 backdrop-blur-xs p-4">
            <div class="w-full max-w-3xl rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 max-h-[90vh] overflow-y-auto animate-in zoom-in-95 duration-150">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4 dark:border-gray-800">
                    <div>
                        <h3 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <span class="rounded bg-sky-100 dark:bg-sky-950/50 text-sky-700 dark:text-sky-300 px-2 py-0.5 text-xs font-bold">IATA</span>
                            Lập Lô Hàng Vận Tải Hàng Không Mới (New Air Consignment)
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            Tự động tính toán trọng lượng thể tích (Volumetric Weight) và trọng lượng tính cước (Chargeable Weight) theo chuẩn hàng không quốc tế.
                        </p>
                    </div>
                    <button type="button" wire:click="closeCreate" class="text-gray-400 hover:text-gray-600">
                        &times;
                    </button>
                </div>

                <div class="mt-4 space-y-4 text-xs">
                    <!-- General & Commercial Fields -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Khách Hàng (Customer) <span class="text-rose-500">*</span>
                            </label>
                            <select wire:model="customer_id"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                                <option value="">-- Chọn khách hàng --</option>
                                @foreach ($this->customers as $cust)
                                    <option value="{{ $cust->id }}">{{ $cust->legal_name }}</option>
                                @endforeach
                            </select>
                            @error('customer_id') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Chiều Vận Chuyển (Direction) <span class="text-rose-500">*</span>
                            </label>
                            <select wire:model="direction"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                                <option value="OUTBOUND">AIR EXPORT (Hàng Xuất Khẩu)</option>
                                <option value="INBOUND">AIR IMPORT (Hàng Nhập Khẩu)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Hãng Hàng Không (Airline Carrier) <span class="text-rose-500">*</span>
                            </label>
                            <select wire:model="carrier_partner_id"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                                @foreach ($this->airlines as $al)
                                    <option value="{{ $al->id }}">{{ $al->display_name ?: $al->legal_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- MAWB, HAWB, Prefix -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Tiền Tố AWB (Airline Prefix) <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" wire:model="awb_prefix" placeholder="738, 180, 618"
                                class="w-full font-mono font-bold rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Số Vận Đơn Chủ (MAWB No) <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" wire:model="mawb_number" placeholder="Ví dụ: 12345675"
                                class="w-full font-mono font-bold rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Số Vận Đơn Nhà (HAWB No)
                            </label>
                            <input type="text" wire:model="hawb_number" placeholder="Ví dụ: HAWB26-0001"
                                class="w-full font-mono rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white" />
                        </div>
                    </div>

                    <!-- Flight & Routing Details -->
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Số Hiệu Chuyến Bay (Flight #) <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" wire:model="flight_no" placeholder="VN416, KE684"
                                class="w-full font-mono font-bold uppercase rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white" />
                            @error('flight_no') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Ngày Bay (Flight Date) <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" wire:model="flight_date"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white" />
                            @error('flight_date') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Sân Bay Đi (AOD) <span class="text-rose-500">*</span>
                            </label>
                            <select wire:model="origin_airport_id"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                                @foreach ($this->airports as $ap)
                                    <option value="{{ $ap->id }}">{{ $ap->iata_code }} &bull; {{ $ap->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Sân Bay Đến (AOA) <span class="text-rose-500">*</span>
                            </label>
                            <select wire:model="destination_airport_id"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                                @foreach ($this->airports as $ap)
                                    <option value="{{ $ap->id }}">{{ $ap->iata_code }} &bull; {{ $ap->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Terminal & Security Details -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Kho Hàng Không (Cargo Terminal)</label>
                            <input type="text" wire:model="air_terminal" placeholder="TCS (SGN), SCSC, NCTS"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Trạng Thái An Ninh (Security Status)</label>
                            <select wire:model="cargo_security_status"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                                <option value="SPX">SPX (Secure for Passenger & Cargo Aircraft)</option>
                                <option value="SCO">SCO (Secure for All-Cargo Aircraft Only)</option>
                                <option value="NSC">NSC (Non-Secure Cargo - Requires Screening)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Giờ Cắt Máng AWB (AWB Cut-off)</label>
                            <input type="datetime-local" wire:model="awb_cutoff"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white" />
                        </div>
                    </div>

                    <!-- LIVE IATA VOLUMETRIC & CHARGEABLE WEIGHT CALCULATOR BOX -->
                    <div class="rounded-xl border-2 border-sky-200 bg-sky-50/40 p-4 dark:border-sky-900/60 dark:bg-sky-950/20">
                        <div class="flex items-center justify-between mb-3 border-b border-sky-200/60 pb-2 dark:border-sky-900/40">
                            <div class="flex items-center gap-2">
                                <svg class="size-4 text-sky-600 dark:text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                                <span class="font-bold text-gray-900 dark:text-white uppercase tracking-wider text-[11px]">
                                    Bộ Tính Trọng Lượng Thể Tích & Trọng Lượng Tính Cước (IATA Dimensional Calculator)
                                </span>
                            </div>
                            <span class="text-[10px] text-sky-700 dark:text-sky-300 font-semibold">
                                Chuẩn IATA: (D x R x C / 6.000) &bull; 1 CBM = 167 kg
                            </span>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-6 gap-3">
                            <div>
                                <label class="block font-medium text-gray-600 dark:text-gray-400 mb-1">Số Kiện</label>
                                <input type="number" wire:model.live="package_count" min="1"
                                    class="w-full font-mono text-center rounded-lg border border-gray-200 bg-white py-1.5 px-2 text-xs text-gray-800 dark:border-gray-800 dark:bg-gray-900 dark:text-white" />
                            </div>
                            <div>
                                <label class="block font-medium text-gray-600 dark:text-gray-400 mb-1">Dài (L) cm</label>
                                <input type="number" wire:model.live="length_cm" min="0" step="0.5"
                                    class="w-full font-mono text-center rounded-lg border border-gray-200 bg-white py-1.5 px-2 text-xs text-gray-800 dark:border-gray-800 dark:bg-gray-900 dark:text-white" />
                            </div>
                            <div>
                                <label class="block font-medium text-gray-600 dark:text-gray-400 mb-1">Rộng (W) cm</label>
                                <input type="number" wire:model.live="width_cm" min="0" step="0.5"
                                    class="w-full font-mono text-center rounded-lg border border-gray-200 bg-white py-1.5 px-2 text-xs text-gray-800 dark:border-gray-800 dark:bg-gray-900 dark:text-white" />
                            </div>
                            <div>
                                <label class="block font-medium text-gray-600 dark:text-gray-400 mb-1">Cao (H) cm</label>
                                <input type="number" wire:model.live="height_cm" min="0" step="0.5"
                                    class="w-full font-mono text-center rounded-lg border border-gray-200 bg-white py-1.5 px-2 text-xs text-gray-800 dark:border-gray-800 dark:bg-gray-900 dark:text-white" />
                            </div>
                            <div>
                                <label class="block font-medium text-gray-600 dark:text-gray-400 mb-1">Cân Nặng (GW) kg</label>
                                <input type="number" wire:model.live="gross_weight_kg" min="0" step="0.5"
                                    class="w-full font-mono text-center rounded-lg border border-gray-200 bg-white py-1.5 px-2 text-xs text-gray-800 dark:border-gray-800 dark:bg-gray-900 dark:text-white" />
                            </div>
                            <div>
                                <label class="block font-medium text-gray-600 dark:text-gray-400 mb-1">Loại Kiện</label>
                                <input type="text" wire:model="package_type_code"
                                    class="w-full text-center uppercase rounded-lg border border-gray-200 bg-white py-1.5 px-2 text-xs text-gray-800 dark:border-gray-800 dark:bg-gray-900 dark:text-white" />
                            </div>
                        </div>

                        <!-- Live Calculation Result Cards -->
                        <div class="mt-3 grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div class="rounded-lg bg-white p-3 dark:bg-gray-900 border border-sky-100 dark:border-sky-950">
                                <span class="text-[10px] text-gray-500 uppercase block">Trọng lượng thể tích (VW):</span>
                                <div class="font-mono font-bold text-sm text-sky-700 dark:text-sky-300 mt-0.5">
                                    {{ number_format($calculated_volumetric_weight, 2) }} kg
                                </div>
                                <span class="text-[10px] text-gray-400">Thể tích: {{ $calculated_cbm }} m³</span>
                            </div>

                            <div class="rounded-lg bg-white p-3 dark:bg-gray-900 border border-sky-100 dark:border-sky-950">
                                <span class="text-[10px] text-gray-500 uppercase block">Trọng lượng thực tế (GW):</span>
                                <div class="font-mono font-bold text-sm text-gray-800 dark:text-white mt-0.5">
                                    {{ number_format($gross_weight_kg, 2) }} kg
                                </div>
                                <span class="text-[10px] text-gray-400">{{ $package_count }} kiện x {{ number_format($gross_weight_kg / max(1, $package_count), 1) }} kg</span>
                            </div>

                            <div class="rounded-lg bg-sky-600 p-3 text-white shadow-sm">
                                <span class="text-[10px] text-sky-100 uppercase font-bold block">Trọng lượng tính cước (CW):</span>
                                <div class="font-mono font-black text-lg text-white mt-0.5">
                                    {{ number_format($calculated_chargeable_weight, 2) }} kg
                                </div>
                                <span class="text-[10px] text-sky-200">
                                    {{ $calculated_volumetric_weight > $gross_weight_kg ? 'Tính theo Thể Tích (VW > GW)' : 'Tính theo Cân Nặng (GW >= VW)' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Cargo Description -->
                    <div>
                        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Mô Tả Hàng Hóa (Nature and Quantity of Goods)</label>
                        <textarea wire:model="description" rows="2"
                            class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white"></textarea>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3 border-t border-gray-100 pt-4 dark:border-gray-800">
                    <button type="button" wire:click="closeCreate"
                        class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                        Hủy
                    </button>
                    <button type="button" wire:click="createAirShipment"
                        class="rounded-lg bg-sky-600 px-5 py-2 text-xs font-medium text-white hover:bg-sky-700">
                        Khởi Tạo Lô Hàng Air
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Milestone Advancement Modal -->
    @if ($showMilestoneModal)
        <div class="fixed inset-0 z-9999 flex items-center justify-center bg-gray-900/50 backdrop-blur-xs p-4">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 animate-in zoom-in-95 duration-150">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4 dark:border-gray-800">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white">
                        Cập Nhật Mốc Vận Hành Hàng Không
                    </h3>
                    <button type="button" wire:click="closeMilestone" class="text-gray-400 hover:text-gray-600">
                        &times;
                    </button>
                </div>

                <div class="mt-4 space-y-4 text-xs">
                    <div>
                        <span class="text-gray-500 block mb-1">Mốc Tiếp Theo:</span>
                        <div class="rounded-lg bg-sky-50 p-2.5 font-bold font-mono text-sky-700 dark:bg-sky-950/40 dark:text-sky-300 border border-sky-100 dark:border-sky-900/40">
                            {{ $target_milestone }}
                        </div>
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Ghi Chú Mốc Vận Hành (Operational Notes)
                        </label>
                        <textarea wire:model="milestone_notes" rows="3"
                            class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white"></textarea>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" wire:click="closeMilestone"
                        class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                        Đóng
                    </button>
                    <button type="button" wire:click="advanceMilestone"
                        class="rounded-lg bg-sky-600 px-4 py-2 text-xs font-medium text-white hover:bg-sky-700">
                        Xác Nhận Cập Nhật
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Slide-over Detail Drawer -->
    @if ($showDetailDrawer && $this->detailShipment)
        @php $sh = $this->detailShipment; @endphp
        <div class="fixed inset-0 z-9999 flex justify-end bg-gray-900/50 backdrop-blur-xs">
            <div class="w-full max-w-2xl bg-white dark:bg-gray-900 shadow-2xl flex flex-col h-full animate-in slide-in-from-right duration-200">
                <!-- Drawer Header -->
                <div class="p-6 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="rounded bg-sky-100 text-sky-700 dark:bg-sky-950/40 dark:text-sky-300 px-2 py-0.5 text-xs font-bold">
                                AIR FREIGHT
                            </span>
                            <h3 class="text-lg font-bold font-mono text-gray-900 dark:text-white">
                                {{ $sh->shipment_number }}
                            </h3>
                            <span class="rounded bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 px-2 py-0.5 text-xs font-semibold">
                                {{ $sh->operational_status }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            MAWB: <strong>{{ $sh->mawb_display ?? 'N/A' }}</strong> &bull;
                            HAWB: <strong>{{ $sh->house_bl_no ?? 'N/A' }}</strong>
                        </p>
                    </div>
                    <button type="button" wire:click="closeDetail" class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 dark:hover:bg-white/5">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto p-6 space-y-6 text-xs">
                    <!-- Flight & Routing Summary -->
                    <div class="grid grid-cols-2 gap-4 rounded-xl border border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-white/2 p-4">
                        <div>
                            <span class="text-gray-400">Hãng Hàng Không:</span>
                            <div class="font-bold text-gray-800 dark:text-white mt-0.5">{{ $sh->carrier?->display_name ?? $sh->carrier?->legal_name }}</div>
                        </div>
                        <div>
                            <span class="text-gray-400">Chuyến Bay & Ngày Bay:</span>
                            <div class="font-bold font-mono text-gray-800 dark:text-white mt-0.5">{{ $sh->flight_no }} &bull; {{ $sh->flight_date?->format('d/m/Y') }}</div>
                        </div>
                        <div>
                            <span class="text-gray-400">Sân Bay Khởi Hành (AOD):</span>
                            <div class="font-medium text-gray-700 dark:text-gray-300 mt-0.5">{{ $sh->originAirport?->iata_code }} &bull; {{ $sh->originAirport?->name }}</div>
                        </div>
                        <div>
                            <span class="text-gray-400">Sân Bay Điểm Đến (AOA):</span>
                            <div class="font-medium text-gray-700 dark:text-gray-300 mt-0.5">{{ $sh->destinationAirport?->iata_code }} &bull; {{ $sh->destinationAirport?->name }}</div>
                        </div>
                        <div>
                            <span class="text-gray-400">Kho Hàng Không (Terminal):</span>
                            <div class="text-gray-700 dark:text-gray-300 mt-0.5">{{ $sh->air_terminal }}</div>
                        </div>
                        <div>
                            <span class="text-gray-400">An Ninh Soi Chiếu:</span>
                            <div class="font-bold text-emerald-600 dark:text-emerald-400 mt-0.5">{{ $sh->cargo_security_status }} (Cargo Screened)</div>
                        </div>
                    </div>

                    <!-- Cargo Particulars & Weights Breakdown -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="font-bold uppercase tracking-wider text-gray-500 text-[10px]">Quy Cách Kiện Hàng & Kích Thước (Dimensions):</span>
                            <span class="text-[11px] font-mono font-bold text-brand-600 dark:text-brand-400">
                                Chargeable Wt: {{ number_format((float)$sh->chargeable_weight_kg, 1) }} kg
                            </span>
                        </div>

                        <div class="overflow-x-auto rounded-xl border border-gray-100 dark:border-gray-800">
                            <table class="w-full text-xs">
                                <thead class="bg-gray-50 dark:bg-white/2 text-gray-500 text-[10px] uppercase">
                                    <tr>
                                        <th class="py-2 px-3 text-center">Kiện</th>
                                        <th class="py-2 px-3 text-center">Kích thước (D x R x C cm)</th>
                                        <th class="py-2 px-3 text-end">Cân Nặng (GW)</th>
                                        <th class="py-2 px-3 text-end">Thể Tích (VW)</th>
                                        <th class="py-2 px-3 text-end">Tính Cước (CW)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-gray-800 font-mono">
                                    @foreach ($sh->cargoItems as $item)
                                        <tr>
                                            <td class="py-2 px-3 text-center">{{ number_format((float)$item->package_count) }} {{ $item->package_type_code }}</td>
                                            <td class="py-2 px-3 text-center">{{ $item->length_cm }} x {{ $item->width_cm }} x {{ $item->height_cm }} cm</td>
                                            <td class="py-2 px-3 text-end">{{ number_format((float)$item->gross_weight_kg, 1) }} kg</td>
                                            <td class="py-2 px-3 text-end text-sky-600">{{ number_format((float)$item->volumetric_weight_kg, 1) }} kg</td>
                                            <td class="py-2 px-3 text-end font-bold text-brand-600 dark:text-brand-400">{{ number_format((float)$item->chargeable_weight_kg, 1) }} kg</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Operational Milestones Timeline -->
                    <div>
                        <span class="font-bold uppercase tracking-wider text-gray-500 text-[10px] block mb-2">Nhật Ký Mốc Vận Hành (Air Milestones Timeline):</span>
                        <div class="space-y-2">
                            @foreach ($sh->events as $ev)
                                <div class="flex items-start justify-between rounded-lg border border-gray-100 dark:border-gray-800 p-2 text-xs">
                                    <div>
                                        <span class="font-bold font-mono text-gray-900 dark:text-white">[{{ $ev->event_code }}]</span>
                                        <span class="text-gray-500">&bull; {{ $ev->notes }}</span>
                                    </div>
                                    <span class="text-[10px] text-gray-400 font-mono">
                                        {{ $ev->actual_at?->format('d/m/Y H:i') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Drawer Footer Actions -->
                <div class="p-6 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between">
                    <button type="button" wire:click="openPrint({{ $sh->id }})"
                        class="rounded-lg bg-gray-100 px-3 py-2 text-xs font-medium text-gray-700 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300">
                        In Bản Kê Hàng Không
                    </button>

                    <div class="flex items-center gap-2">
                        @if ($sh->operational_status === 'AIR_BOOKING_PLACED')
                            <button type="button" wire:click="openMilestone({{ $sh->id }}, 'CARGO_SCREENED')"
                                class="rounded-lg bg-blue-600 px-4 py-2 text-xs font-medium text-white hover:bg-blue-700">
                                Soi chiếu (SPX)
                            </button>
                        @elseif ($sh->operational_status === 'CARGO_SCREENED')
                            <button type="button" wire:click="openMilestone({{ $sh->id }}, 'TENDERED_TO_AIRLINE')"
                                class="rounded-lg bg-indigo-600 px-4 py-2 text-xs font-medium text-white hover:bg-indigo-700">
                                Bàn giao kho sân bay
                            </button>
                        @elseif ($sh->operational_status === 'TENDERED_TO_AIRLINE')
                            <button type="button" wire:click="openMilestone({{ $sh->id }}, 'FLIGHT_DEPARTED')"
                                class="rounded-lg bg-sky-600 px-4 py-2 text-xs font-medium text-white hover:bg-sky-700">
                                Xác nhận bay (Departed)
                            </button>
                        @elseif ($sh->operational_status === 'IN_TRANSIT')
                            <button type="button" wire:click="openMilestone({{ $sh->id }}, 'FLIGHT_ARRIVED')"
                                class="rounded-lg bg-purple-600 px-4 py-2 text-xs font-medium text-white hover:bg-purple-700">
                                Xác nhận hạ cánh (Arrived)
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Print Modal: IATA Air Cargo Manifest & Flight Dispatch Slip -->
    @if ($showPrintModal && $this->detailShipment)
        @php $sh = $this->detailShipment; @endphp
        <div class="fixed inset-0 z-9999 flex items-center justify-center bg-gray-900/60 backdrop-blur-xs p-2 sm:p-4 print:p-0">
            <div class="w-full max-w-4xl rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 max-h-[95vh] overflow-y-auto print:max-h-none print:shadow-none print:p-0 animate-in zoom-in-95 duration-150">
                <!-- Toolbar for Print Modal -->
                <div class="flex items-center justify-between border-b border-gray-200 pb-4 dark:border-gray-800 print:hidden">
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider">
                        Bản Kê Vận Tải Hàng Không & Phiếu Xuất Kho Sân Bay (IATA Cargo Manifest)
                    </h3>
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
                <div class="mt-4 bg-white text-black p-4 sm:p-6 border-2 border-black rounded-lg text-xs leading-normal">
                    <!-- Manifest Header -->
                    <div class="grid grid-cols-2 border-b-2 border-black pb-3">
                        <div>
                            <div class="text-[10px] font-bold text-gray-600 uppercase">HÃNG HÀNG KHÔNG / AIRLINE CARRIER:</div>
                            <h1 class="text-xl font-black uppercase text-black">
                                {{ $sh->carrier?->legal_name ?? $sh->carrier?->display_name ?? 'AIRLINE CARGO' }}
                            </h1>
                            <p class="text-[10px] text-gray-700">IATA AIRLINE CODE: {{ $sh->awb_prefix }} &bull; CARGO TERMINAL: {{ $sh->air_terminal }}</p>
                        </div>
                        <div class="text-end font-mono">
                            <div class="text-[10px] font-bold text-gray-600 uppercase">MASTER AIR WAYBILL (MAWB):</div>
                            <div class="text-2xl font-black text-black">{{ $sh->mawb_display ?? 'PENDING' }}</div>
                            <div class="text-[11px] text-gray-700 mt-0.5">HAWB: {{ $sh->house_bl_no ?? 'DIRECT CONSIGNMENT' }}</div>
                        </div>
                    </div>

                    <!-- Flight & Routing Grid -->
                    <div class="grid grid-cols-4 border-b border-black py-2 text-[10px]">
                        <div>
                            <span class="text-gray-500 uppercase block">SỐ HIỆU CHUYẾN BAY:</span>
                            <strong class="text-xs font-mono">{{ $sh->flight_no }}</strong>
                        </div>
                        <div>
                            <span class="text-gray-500 uppercase block">NGÀY BAY (FLIGHT DATE):</span>
                            <strong class="text-xs font-mono">{{ $sh->flight_date?->format('d/m/Y') }}</strong>
                        </div>
                        <div>
                            <span class="text-gray-500 uppercase block">SÂN BAY ĐI (AOD):</span>
                            <strong class="text-xs font-mono">{{ $sh->originAirport?->iata_code }} ({{ $sh->originAirport?->name }})</strong>
                        </div>
                        <div>
                            <span class="text-gray-500 uppercase block">SÂN BAY ĐẾN (AOA):</span>
                            <strong class="text-xs font-mono">{{ $sh->destinationAirport?->iata_code }} ({{ $sh->destinationAirport?->name }})</strong>
                        </div>
                    </div>

                    <!-- Parties & Security Notice -->
                    <div class="grid grid-cols-2 border-b border-black py-2 text-[10px]">
                        <div class="border-e border-black pe-3">
                            <span class="text-gray-500 uppercase block font-bold">KHÁCH HÀNG / CHỦ HÀNG (SHIPPER):</span>
                            <div class="font-bold text-black mt-0.5">{{ $sh->customer?->legal_name }}</div>
                            <div class="text-gray-600">Đơn vị giao hàng: CARGO FMS LOGISTICS VIETNAM</div>
                        </div>
                        <div class="ps-3">
                            <span class="text-gray-500 uppercase block font-bold">AN NINH HÀNG KHÔNG (SECURITY DECLARATION):</span>
                            <div class="font-bold text-black mt-0.5">STATUS: {{ $sh->cargo_security_status }} (SPX - PASSENGER & CARGO SECURE)</div>
                            <div class="text-gray-600">Screening method: X-Ray & Physical Inspection &bull; Terminal: {{ $sh->air_terminal }}</div>
                        </div>
                    </div>

                    <!-- Cargo Particulars Table -->
                    <div class="py-3">
                        <table class="w-full border-collapse border border-black text-[10px]">
                            <thead class="bg-gray-100 text-black uppercase font-bold border-b border-black">
                                <tr>
                                    <th class="border border-black py-1.5 px-2 text-center">SỐ KIỆN</th>
                                    <th class="border border-black py-1.5 px-2 text-center">KÍCH THƯỚC (D x R x C cm)</th>
                                    <th class="border border-black py-1.5 px-2 text-end">TRỌNG LƯỢNG THỰC (GW)</th>
                                    <th class="border border-black py-1.5 px-2 text-end">TRỌNG LƯỢNG THỂ TÍCH (VW)</th>
                                    <th class="border border-black py-1.5 px-2 text-end">TRỌNG LƯỢNG TÍNH CƯỚC (CW)</th>
                                    <th class="border border-black py-1.5 px-2 text-start">TÊN HÀNG & GHI CHÚ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sh->cargoItems as $it)
                                    <tr>
                                        <td class="border border-black py-1 px-2 text-center font-mono font-bold">{{ number_format((float)$it->package_count) }} {{ $it->package_type_code }}</td>
                                        <td class="border border-black py-1 px-2 text-center font-mono">{{ $it->length_cm }} x {{ $it->width_cm }} x {{ $it->height_cm }} cm</td>
                                        <td class="border border-black py-1 px-2 text-end font-mono">{{ number_format((float)$it->gross_weight_kg, 1) }} kg</td>
                                        <td class="border border-black py-1 px-2 text-end font-mono">{{ number_format((float)$it->volumetric_weight_kg, 1) }} kg</td>
                                        <td class="border border-black py-1 px-2 text-end font-mono font-bold">{{ number_format((float)$it->chargeable_weight_kg, 1) }} kg</td>
                                        <td class="border border-black py-1 px-2">{{ $it->description }}</td>
                                    </tr>
                                @endforeach
                                <tr class="bg-gray-100 font-bold border-t-2 border-black">
                                    <td class="border border-black py-1.5 px-2 text-center font-mono">{{ number_format((float)$sh->cargoItems->sum('package_count')) }} PKGS</td>
                                    <td class="border border-black py-1.5 px-2 text-center uppercase font-mono">TỔNG CỘNG (TOTAL):</td>
                                    <td class="border border-black py-1.5 px-2 text-end font-mono">{{ number_format((float)$sh->cargoItems->sum('gross_weight_kg'), 1) }} kg</td>
                                    <td class="border border-black py-1.5 px-2 text-end font-mono">{{ number_format((float)$sh->cargoItems->sum('volumetric_weight_kg'), 1) }} kg</td>
                                    <td class="border border-black py-1.5 px-2 text-end font-mono text-xs">{{ number_format((float)$sh->chargeable_weight_kg, 1) }} KG</td>
                                    <td class="border border-black py-1.5 px-2 font-mono">Vol: {{ number_format((float)$sh->cargoItems->sum('volume_cbm'), 3) }} CBM</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Signatures -->
                    <div class="grid grid-cols-3 pt-4 text-[10px] text-center border-t border-black">
                        <div>
                            <p class="font-bold uppercase">ĐẠI LÝ GIAO HÀNG (FORWARDER)</p>
                            <p class="text-gray-500 mt-0.5">Cargo FMS Logistics Operations</p>
                            <div class="mt-12 text-gray-500">(Ký & ghi rõ họ tên)</div>
                        </div>
                        <div>
                            <p class="font-bold uppercase">BỘ PHẬN SOI CHIẾU AN NINH</p>
                            <p class="text-gray-500 mt-0.5">Airport Cargo Security Screening</p>
                            <div class="mt-12 text-gray-500">ĐÃ SOI CHIẾU SPX &bull; CONG 2</div>
                        </div>
                        <div>
                            <p class="font-bold uppercase">KHO HÀNG KHÔNG NHẬN HÀNG</p>
                            <p class="text-gray-500 mt-0.5">{{ $sh->air_terminal }} Receiving Lead</p>
                            <div class="mt-12 text-gray-500">(Ký nhận đủ hàng theo MAWB)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
