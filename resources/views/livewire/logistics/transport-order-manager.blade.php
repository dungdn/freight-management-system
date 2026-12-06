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

    <!-- 4 Transport Order KPI Overview Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Total Transport Orders</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                    {{ $stats['total'] }}
                </h4>
                <span class="text-xs text-brand-600 dark:text-brand-400 font-medium">Inland Haulage</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Planned / Awaiting Truck</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-amber-600 dark:text-amber-400">
                    {{ $stats['planned'] }}
                </h4>
                <span class="text-xs text-amber-600 font-medium">Pending Dispatch</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Dispatched & On Road</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                    {{ $stats['dispatched'] }}
                </h4>
                <span class="text-xs text-blue-600 font-medium">In Transit / Drayage</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Delivered / POD Signed</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                    {{ $stats['delivered'] }}
                </h4>
                <span class="text-xs text-emerald-600 font-medium">Completed Deliveries</span>
            </div>
        </div>
    </div>

    <!-- Main Transport Orders Table Card -->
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
                        placeholder="Search Order #, Driver, Plate, Container..."
                        class="w-full rounded-lg border border-gray-200 bg-transparent py-2 pe-3 ps-9 text-xs text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:text-white/90" />
                </div>

                <!-- Status Filter -->
                <div class="w-full sm:w-44">
                    <select wire:model.live="selectedStatus"
                        class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                        <option value="ALL">All Status</option>
                        <option value="PLANNED">Planned</option>
                        <option value="DISPATCHED">Dispatched / In Transit</option>
                        <option value="DELIVERED">Delivered (POD)</option>
                    </select>
                </div>
            </div>

            <!-- New Order Action Button -->
            <button type="button" wire:click="openCreate"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-500 px-4 py-2.5 text-xs font-semibold text-white shadow-xs hover:bg-brand-600 transition">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Create Transport Order (Lệnh Điều Xe)</span>
            </button>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-start text-xs">
                <thead class="border-y border-gray-100 bg-gray-50/50 dark:border-gray-800 dark:bg-white/[0.02]">
                    <tr>
                        <th class="py-3 px-3 text-start font-semibold text-gray-600 dark:text-gray-300">Order # / Type</th>
                        <th class="py-3 px-3 text-start font-semibold text-gray-600 dark:text-gray-300">Shipment Job & Customer</th>
                        <th class="py-3 px-3 text-start font-semibold text-gray-600 dark:text-gray-300">Transporter & Driver</th>
                        <th class="py-3 px-3 text-start font-semibold text-gray-600 dark:text-gray-300">Routing (Pickup → Delivery)</th>
                        <th class="py-3 px-3 text-start font-semibold text-gray-600 dark:text-gray-300">Container / Equipment</th>
                        <th class="py-3 px-3 text-start font-semibold text-gray-600 dark:text-gray-300">Status</th>
                        <th class="py-3 px-3 text-end font-semibold text-gray-600 dark:text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($orders as $to)
                        <tr class="hover:bg-gray-50/60 dark:hover:bg-white/[0.02] transition-colors">
                            <!-- Order # & Type -->
                            <td class="py-3 px-3">
                                <button type="button" wire:click="viewDetail({{ $to->id }})" class="font-bold text-brand-600 hover:underline dark:text-brand-400">
                                    {{ $to->order_number }}
                                </button>
                                <div class="mt-0.5 text-[11px] text-gray-500 dark:text-gray-400 font-mono">
                                    {{ str_replace('_', ' ', $to->transport_type) }}
                                </div>
                            </td>

                            <!-- Shipment & Customer -->
                            <td class="py-3 px-3">
                                @if ($to->shipment)
                                    <a href="/operations/shipments" class="font-medium text-gray-900 dark:text-white/90 hover:underline">
                                        {{ $to->shipment->shipment_number }}
                                    </a>
                                    <p class="text-[11px] text-gray-500 dark:text-gray-400 truncate max-w-[170px]" title="{{ $to->shipment->customer?->legal_name }}">
                                        {{ $to->shipment->customer?->partner_name ?? 'N/A' }}
                                    </p>
                                @else
                                    <span class="text-gray-400 italic">Direct Haulage</span>
                                @endif
                            </td>

                            <!-- Transporter & Driver -->
                            <td class="py-3 px-3">
                                <p class="font-semibold text-gray-800 dark:text-white/90">
                                    {{ $to->transporter?->partner_name ?? 'Transporter TBD' }}
                                </p>
                                <div class="flex items-center gap-1.5 text-[11px] text-gray-600 dark:text-gray-300 mt-0.5">
                                    @if ($to->vehicle_plate)
                                        <span class="font-mono font-bold text-brand-700 dark:text-brand-300 bg-brand-50 dark:bg-brand-950/40 px-1 rounded">{{ $to->vehicle_plate }}</span>
                                    @endif
                                    <span>{{ $to->driver_name ?: 'Driver unassigned' }}</span>
                                </div>
                            </td>

                            <!-- Routing -->
                            <td class="py-3 px-3">
                                <div class="space-y-0.5 max-w-[220px]">
                                    <p class="text-[11px] font-medium text-gray-800 dark:text-gray-200 truncate" title="{{ $to->pickup_address }}">
                                        <span class="text-gray-400 font-bold">FROM:</span> {{ $to->pickup_address }}
                                    </p>
                                    <p class="text-[11px] font-medium text-gray-800 dark:text-gray-200 truncate" title="{{ $to->delivery_address }}">
                                        <span class="text-gray-400 font-bold">TO:</span> {{ $to->delivery_address }}
                                    </p>
                                </div>
                            </td>

                            <!-- Container & Equipment -->
                            <td class="py-3 px-3">
                                <span class="rounded bg-gray-100 px-1.5 py-0.5 text-[11px] font-bold font-mono text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                    {{ $to->equipment_type }}
                                </span>
                                @if ($to->container_number)
                                    <p class="mt-0.5 font-mono text-[11px] font-medium text-brand-600 dark:text-brand-400">
                                        {{ $to->container_number }}
                                    </p>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="py-3 px-3">
                                @if ($to->status === 'DELIVERED')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                                        <span class="size-1.5 rounded-full bg-emerald-500"></span>
                                        Delivered (POD)
                                    </span>
                                @elseif ($to->status === 'DISPATCHED' || $to->status === 'IN_TRANSIT')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-blue-50 px-2.5 py-0.5 text-[11px] font-medium text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">
                                        <span class="size-1.5 rounded-full bg-blue-500"></span>
                                        On Road
                                    </span>
                                @elseif ($to->status === 'PLANNED')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-medium text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">
                                        <span class="size-1.5 rounded-full bg-amber-500"></span>
                                        Planned
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2.5 py-0.5 text-[11px] font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                        {{ $to->status }}
                                    </span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="py-3 px-3 text-end">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" wire:click="viewDetail({{ $to->id }})" title="View Details"
                                        class="rounded-lg p-1.5 text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-white/5">
                                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </button>

                                    @if ($to->status === 'PLANNED')
                                        <button type="button" wire:click="openDispatch({{ $to->id }})" title="Dispatch Driver & Vehicle"
                                            class="inline-flex items-center gap-1 rounded-lg bg-blue-50 px-2.5 py-1 text-[11px] font-medium text-blue-700 hover:bg-blue-100 dark:bg-blue-900/30 dark:text-blue-300">
                                            <span>Dispatch</span>
                                        </button>
                                    @elseif ($to->status === 'DISPATCHED' || $to->status === 'IN_TRANSIT')
                                        <button type="button" wire:click="openPod({{ $to->id }})" title="Record Proof of Delivery"
                                            class="inline-flex items-center gap-1 rounded-lg bg-emerald-50 px-2.5 py-1 text-[11px] font-medium text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-900/30 dark:text-emerald-300">
                                            <span>Record POD</span>
                                        </button>
                                    @endif

                                    <button type="button" wire:click="printDocument({{ $to->id }})" title="Print Dispatch Order & POD"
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
                                No Transport Orders found. Click "Create Transport Order" to issue a trucking dispatch order.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    </div>

    <!-- Create Transport Order Modal -->
    @if ($showCreateModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center overflow-y-auto bg-black/50 p-4">
            <div class="relative w-full max-w-3xl rounded-2xl bg-white p-6 shadow-xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800 my-6">
                <div class="mb-4 flex items-center justify-between border-b border-gray-100 pb-3 dark:border-gray-800">
                    <div>
                        <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">
                            Tạo Lệnh Điều Xe Vận Chuyển (Create Transport Order)
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Assign trucking vendor, driver, vehicle and route for container drayage
                        </p>
                    </div>
                    <button type="button" wire:click="$set('showCreateModal', false)" class="text-gray-400 hover:text-gray-500">
                        &times;
                    </button>
                </div>

                <form wire:submit="storeTransportOrder" class="space-y-4 text-xs">
                    <!-- Linked Shipment -->
                    <div>
                        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Link to Freight Shipment (Job No)
                        </label>
                        <select wire:model.live="shipment_id"
                            class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                            <option value="">-- Direct / Unlinked Haulage --</option>
                            @foreach ($availableShipments as $s)
                                <option value="{{ $s->id }}">{{ $s->shipment_number }} — {{ $s->customer?->partner_name }} ({{ $s->direction }} {{ $s->transport_mode }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Transporter Vendor -->
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Trucking Vendor / Transporter <span class="text-rose-500">*</span>
                            </label>
                            <select wire:model="transporter_partner_id"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                                <option value="">-- Choose Transporter / Nhà Xe --</option>
                                @foreach ($transporters as $tr)
                                    <option value="{{ $tr->id }}">{{ $tr->partner_name }}</option>
                                @endforeach
                            </select>
                            @error('transporter_partner_id') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                        </div>

                        <!-- Transport Type -->
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Transport Service Type</label>
                            <select wire:model="transport_type"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-700 focus:border-brand-500 focus:outline-hidden dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                                <option value="CONTAINER_DRAYAGE">Container Drayage (Kéo Container)</option>
                                <option value="CFS_TRUCKING">CFS / LCL Trucking (Xe Tải Giao Hàng Lẻ)</option>
                                <option value="CROSS_BORDER">Cross-Border Trucking (Vận Tải Quá Cảnh)</option>
                                <option value="AIRPORT_TRANSFER">Airport Transfer (Vận Tải Sân Bay)</option>
                            </select>
                        </div>

                        <!-- Vehicle & Trailer Plate -->
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Truck Plate (Biển Số Đầu Kéo)</label>
                            <input type="text" wire:model="vehicle_plate" placeholder="e.g. 51D-892.11"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90 font-mono" />
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Chassis / Trailer Plate (Biển Số Rơ-moóc)</label>
                            <input type="text" wire:model="trailer_plate" placeholder="e.g. 51R-123.45"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90 font-mono" />
                        </div>

                        <!-- Driver Info -->
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Driver Name (Họ Tên Tài Xế)</label>
                            <input type="text" wire:model="driver_name" placeholder="e.g. Nguyen Van Binh"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Driver Phone (SĐT Tài Xế)</label>
                            <input type="text" wire:model="driver_phone" placeholder="e.g. 0912 345 678"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                        </div>

                        <!-- Container & Equipment -->
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Container Number</label>
                            <input type="text" wire:model="container_number" placeholder="e.g. TCNU8839201"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90 font-mono" />
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Seal Number</label>
                            <input type="text" wire:model="seal_number" placeholder="e.g. VN99234"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90 font-mono" />
                        </div>

                        <!-- Equipment Type & Weight -->
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Equipment Type <span class="text-rose-500">*</span></label>
                            <input type="text" wire:model="equipment_type" placeholder="e.g. 40HC, 20GP, 5T Truck"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                            @error('equipment_type') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Cargo Gross Weight (kg)</label>
                            <input type="number" step="0.01" wire:model="cargo_weight_kg" placeholder="e.g. 21500"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90 font-mono" />
                        </div>

                        <!-- Pickup Details -->
                        <div class="sm:col-span-2">
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Pickup Address (Địa Điểm Lấy Hàng / Cont) <span class="text-rose-500">*</span></label>
                            <input type="text" wire:model="pickup_address"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                            @error('pickup_address') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                        </div>

                        <!-- Delivery Details -->
                        <div class="sm:col-span-2">
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Delivery Address (Địa Điểm Giao Hàng) <span class="text-rose-500">*</span></label>
                            <input type="text" wire:model="delivery_address"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                            @error('delivery_address') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                        </div>

                        <!-- Timing -->
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Scheduled Pickup Time</label>
                            <input type="datetime-local" wire:model="pickup_time"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Scheduled Delivery Time</label>
                            <input type="datetime-local" wire:model="delivery_time"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Special Driver Instructions</label>
                            <textarea wire:model="special_instructions" rows="2"
                                class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90"></textarea>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                        <button type="button" wire:click="$set('showCreateModal', false)"
                            class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
                            Cancel
                        </button>
                        <button type="submit"
                            class="rounded-xl bg-brand-500 px-5 py-2 text-xs font-semibold text-white hover:bg-brand-600 transition shadow-xs">
                            Confirm & Generate Order
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Quick Dispatch Modal -->
    @if ($showDispatchModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center overflow-y-auto bg-black/50 p-4">
            <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                <div class="mb-4 flex items-center justify-between border-b pb-3 dark:border-gray-800">
                    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">
                        Điều Xe & Khởi Hành (Dispatch Truck)
                    </h3>
                    <button type="button" wire:click="$set('showDispatchModal', false)" class="text-gray-400 hover:text-gray-500">
                        &times;
                    </button>
                </div>

                <form wire:submit="dispatchOrder" class="space-y-4 text-xs">
                    <div>
                        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Truck Plate (Biển số xe kéo) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" wire:model="dispatch_vehicle_plate" placeholder="e.g. 51D-892.11"
                            class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs font-mono font-bold text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                        @error('dispatch_vehicle_plate') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Trailer Plate (Biển số rơ-moóc)
                        </label>
                        <input type="text" wire:model="dispatch_trailer_plate" placeholder="e.g. 51R-123.45"
                            class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs font-mono text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Driver Name (Tên tài xế) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" wire:model="dispatch_driver_name" placeholder="e.g. Nguyen Van Binh"
                            class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                        @error('dispatch_driver_name') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Driver Phone (SĐT)
                        </label>
                        <input type="text" wire:model="dispatch_driver_phone" placeholder="e.g. 0912 345 678"
                            class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-3 border-t dark:border-gray-800">
                        <button type="button" wire:click="$set('showDispatchModal', false)"
                            class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
                            Cancel
                        </button>
                        <button type="submit"
                            class="rounded-xl bg-blue-600 px-5 py-2 text-xs font-semibold text-white hover:bg-blue-700 transition">
                            Confirm Dispatch
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Record POD Modal -->
    @if ($showPodModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center overflow-y-auto bg-black/50 p-4">
            <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                <div class="mb-4 flex items-center justify-between border-b pb-3 dark:border-gray-800">
                    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">
                        Xác Nhận Giao Hàng & Ký POD (Proof of Delivery)
                    </h3>
                    <button type="button" wire:click="$set('showPodModal', false)" class="text-gray-400 hover:text-gray-500">
                        &times;
                    </button>
                </div>

                <form wire:submit="recordPod" class="space-y-4 text-xs">
                    <div>
                        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Recipient Name (Người Ký Nhận Hàng) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" wire:model="pod_signed_by" placeholder="e.g. Tran Van An (Thủ kho)"
                            class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90 font-bold" />
                        @error('pod_signed_by') <span class="text-rose-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Actual Delivery Timestamp
                        </label>
                        <input type="datetime-local" wire:model="pod_actual_delivery_at"
                            class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                            e-POD Reference Code
                        </label>
                        <input type="text" wire:model="pod_document_reference"
                            class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs font-mono text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90" />
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Condition & Remarks (Tình trạng hàng hóa)
                        </label>
                        <textarea wire:model="pod_remarks" rows="2"
                            class="w-full rounded-lg border border-gray-200 bg-transparent py-2 px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-800 dark:text-white/90"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-3 border-t dark:border-gray-800">
                        <button type="button" wire:click="$set('showPodModal', false)"
                            class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
                            Cancel
                        </button>
                        <button type="submit"
                            class="rounded-xl bg-emerald-600 px-5 py-2 text-xs font-semibold text-white hover:bg-emerald-700 transition">
                            Complete Delivery & Sign POD
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Slide-over Detail Drawer -->
    @if ($showDetailDrawer && $currentOrder)
        @php $to = $currentOrder; @endphp
        <div class="fixed inset-0 z-99999 flex justify-end bg-black/40">
            <div class="relative w-full max-w-xl bg-white shadow-2xl dark:bg-gray-900 flex flex-col h-full border-s border-gray-200 dark:border-gray-800">
                <!-- Header -->
                <div class="flex items-center justify-between border-b border-gray-100 p-5 dark:border-gray-800">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-base font-bold font-mono text-brand-600 dark:text-brand-400">
                                {{ $to->order_number }}
                            </h3>
                            <span class="rounded bg-brand-50 dark:bg-brand-950/40 text-brand-600 px-2 py-0.5 text-xs font-medium">
                                {{ $to->status }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            Linked Job: <strong>{{ $to->shipment?->shipment_number ?? 'Direct Trucking' }}</strong>
                        </p>
                    </div>
                    <button type="button" wire:click="$set('showDetailDrawer', false)" class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 dark:hover:bg-white/5">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Body -->
                <div class="flex-1 overflow-y-auto p-5 space-y-5 text-xs">
                    <!-- POD Status Banner if delivered -->
                    @if ($to->status === 'DELIVERED')
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50/50 p-4 dark:border-emerald-900/50 dark:bg-emerald-950/20">
                            <span class="text-xs font-bold text-emerald-800 dark:text-emerald-300 uppercase tracking-wider block mb-1">ĐÃ GIAO HÀNG & KÝ BIÊN BẢN (POD COMPLETED):</span>
                            <div class="grid grid-cols-2 gap-2 mt-1">
                                <div>
                                    <span class="text-gray-500 text-[10px]">Người nhận hàng:</span>
                                    <div class="font-bold text-gray-900 dark:text-white">{{ $to->pod_signed_by }}</div>
                                </div>
                                <div>
                                    <span class="text-gray-500 text-[10px]">Thời gian ký nhận:</span>
                                    <div class="font-bold text-gray-900 dark:text-white">{{ $to->actual_delivery_at?->format('d/m/Y H:i') }}</div>
                                </div>
                                <div class="col-span-2">
                                    <span class="text-gray-500 text-[10px]">Mã tham chiếu e-POD:</span>
                                    <div class="font-mono text-emerald-700 dark:text-emerald-400 font-bold">{{ $to->pod_document_reference }}</div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Vehicle & Driver Card -->
                    <div class="grid grid-cols-2 gap-3 rounded-xl border border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-white/2 p-4">
                        <div>
                            <span class="text-gray-400">Đơn vị vận tải (Transporter):</span>
                            <div class="font-bold text-gray-800 dark:text-white/90 mt-0.5">{{ $to->transporter?->partner_name }}</div>
                        </div>
                        <div>
                            <span class="text-gray-400">Tài xế & SĐT:</span>
                            <div class="font-bold text-gray-800 dark:text-white/90 mt-0.5">{{ $to->driver_name }} ({{ $to->driver_phone }})</div>
                        </div>
                        <div>
                            <span class="text-gray-400">Biển số đầu kéo:</span>
                            <div class="font-mono font-bold text-brand-600 dark:text-brand-400 mt-0.5">{{ $to->vehicle_plate ?: 'TBD' }}</div>
                        </div>
                        <div>
                            <span class="text-gray-400">Biển số rơ-moóc:</span>
                            <div class="font-mono text-gray-700 dark:text-gray-300 mt-0.5">{{ $to->trailer_plate ?: 'N/A' }}</div>
                        </div>
                    </div>

                    <!-- Container & Cargo -->
                    <div class="p-4 rounded-xl border border-gray-100 dark:border-gray-800">
                        <span class="font-bold uppercase tracking-wider text-gray-500 text-[10px] block mb-2">Thông tin Container & Trọng lượng:</span>
                        <div class="grid grid-cols-3 gap-2">
                            <div>
                                <span class="text-gray-400 text-[10px] block">Số Container:</span>
                                <span class="font-mono font-bold text-brand-600 dark:text-brand-400">{{ $to->container_number ?: 'TBD' }}</span>
                            </div>
                            <div>
                                <span class="text-gray-400 text-[10px] block">Số Chì (Seal):</span>
                                <span class="font-mono text-gray-800 dark:text-white">{{ $to->seal_number ?: 'N/A' }}</span>
                            </div>
                            <div>
                                <span class="text-gray-400 text-[10px] block">Loại vỏ cont:</span>
                                <span class="font-bold text-gray-800 dark:text-white">{{ $to->equipment_type }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Route Details -->
                    <div class="space-y-3">
                        <div class="p-3 rounded-xl border border-gray-100 dark:border-gray-800">
                            <span class="font-bold uppercase tracking-wider text-gray-500 text-[10px]">Điểm lấy hàng / cont (Pickup):</span>
                            <p class="font-medium text-gray-800 dark:text-white/90 mt-1">{{ $to->pickup_address }}</p>
                            @if ($to->pickup_time)
                                <p class="text-gray-500 text-[11px] mt-0.5">Giờ bốc dự kiến: {{ $to->pickup_time->format('d/m/Y H:i') }}</p>
                            @endif
                        </div>
                        <div class="p-3 rounded-xl border border-gray-100 dark:border-gray-800">
                            <span class="font-bold uppercase tracking-wider text-gray-500 text-[10px]">Điểm giao hàng / dỡ cont (Delivery):</span>
                            <p class="font-medium text-gray-800 dark:text-white/90 mt-1">{{ $to->delivery_address }}</p>
                            @if ($to->delivery_time)
                                <p class="text-gray-500 text-[11px] mt-0.5">Giờ giao dự kiến: {{ $to->delivery_time->format('d/m/Y H:i') }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Instructions -->
                    @if ($to->special_instructions)
                        <div class="rounded-xl border border-gray-100 bg-gray-50/50 p-3 dark:border-gray-800 dark:bg-white/2">
                            <span class="font-bold uppercase tracking-wider text-gray-500 text-[10px] block mb-1">Chỉ dẫn tài xế:</span>
                            <p class="text-gray-700 dark:text-gray-300 leading-relaxed">{{ $to->special_instructions }}</p>
                        </div>
                    @endif
                </div>

                <!-- Footer Actions -->
                <div class="p-5 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between">
                    <button type="button" wire:click="printDocument({{ $to->id }})" class="rounded-xl bg-gray-100 px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300">
                        Print Transport Slip
                    </button>

                    <div class="flex items-center gap-2">
                        @if ($to->status === 'PLANNED')
                            <button type="button" wire:click="openDispatch({{ $to->id }})" class="rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700 transition">
                                Dispatch Driver
                            </button>
                        @elseif ($to->status === 'DISPATCHED' || $to->status === 'IN_TRANSIT')
                            <button type="button" wire:click="openPod({{ $to->id }})" class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700 transition">
                                Sign POD
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Formal Printable Transport Order & POD Modal -->
    @if ($showPrintModal && $currentOrder)
        @php $to = $currentOrder; @endphp
        <div class="fixed inset-0 z-99999 flex items-center justify-center overflow-y-auto bg-black/60 p-4">
            <div class="relative w-full max-w-4xl rounded-2xl bg-white p-8 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800 my-8">
                <!-- Action bar above print preview -->
                <div class="mb-6 flex items-center justify-between border-b pb-4 dark:border-gray-800">
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm font-bold text-gray-800 dark:text-white">Print Preview: {{ $to->order_number }}</span>
                        <span class="rounded bg-blue-50 text-blue-700 px-2 py-0.5 text-xs font-semibold">Official Dispatch Order & POD</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <button type="button" onclick="window.print()" class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-600 transition shadow-xs inline-flex items-center gap-1.5">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            <span>Print Dispatch Slip & POD</span>
                        </button>
                        <button type="button" wire:click="$set('showPrintModal', false)" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
                            Close
                        </button>
                    </div>
                </div>

                <!-- Printable Document Sheet (Standard Vietnam Transport Order & POD) -->
                <div class="rounded-xl border-2 border-gray-300 bg-white p-8 text-black text-xs font-sans shadow-inner">
                    <!-- Header -->
                    <div class="border-b-2 border-black pb-4 mb-4 flex items-start justify-between">
                        <div>
                            <h2 class="text-base font-extrabold uppercase tracking-wide">CARGO FMS LOGISTICS VIETNAM CO., LTD</h2>
                            <p class="text-[10px] text-gray-700 mt-0.5">Floor 8, Maritime Financial Tower, District 1, Ho Chi Minh City, Vietnam</p>
                            <p class="text-[10px] text-gray-700">Dispatch Desk: (+84-28) 3822-8888 · trucking.ops@cargofms.com · Tax ID: 0314889922</p>
                        </div>
                        <div class="text-end">
                            <h1 class="text-lg font-black uppercase text-blue-900 tracking-wider">LỆNH ĐIỀU XE & BIÊN BẢN GIAO NHẬN</h1>
                            <div class="text-xs font-bold text-gray-700 uppercase tracking-widest">(TRANSPORT ORDER & POD)</div>
                            <div class="mt-2 text-sm font-mono font-bold text-blue-800">No: {{ $to->order_number }}</div>
                            <div class="text-[10px] text-gray-600">Date: {{ now()->format('d/m/Y') }} · Job: {{ $to->shipment?->shipment_number ?? 'DIRECT' }}</div>
                        </div>
                    </div>

                    <!-- Transporter & Vehicle Info Grid -->
                    <div class="grid grid-cols-2 gap-3 border border-black p-3 mb-4">
                        <div>
                            <div class="text-[10px] font-bold uppercase text-gray-600">ĐƠN VỊ VẬN TẢI (TRANSPORTER):</div>
                            <div class="text-xs font-bold uppercase mt-0.5 text-blue-900">{{ $to->transporter?->partner_name ?? 'TRANSPORTER' }}</div>
                            <div class="text-[10px] text-gray-600 mt-0.5">Loại hình: {{ str_replace('_', ' ', $to->transport_type) }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] font-bold uppercase text-gray-600">PHƯƠNG TIỆN & TÀI XẾ (DRIVER & TRUCK):</div>
                            <div class="text-xs font-bold uppercase mt-0.5">Xe: <span class="font-mono">{{ $to->vehicle_plate }}</span> / Moóc: <span class="font-mono">{{ $to->trailer_plate ?: 'N/A' }}</span></div>
                            <div class="text-[10px] text-gray-600 mt-0.5">Tài xế: <strong>{{ $to->driver_name }}</strong> · SĐT: {{ $to->driver_phone }}</div>
                        </div>
                    </div>

                    <!-- Container & Cargo Particulars -->
                    <div class="grid grid-cols-4 gap-2 border border-black p-3 mb-4 bg-gray-50/30 text-[11px]">
                        <div>
                            <span class="text-gray-600 text-[10px] block">SỐ CONTAINER:</span>
                            <span class="font-mono font-bold text-blue-900">{{ $to->container_number ?: 'TBD' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-600 text-[10px] block">SỐ CHÌ (SEAL):</span>
                            <span class="font-mono font-bold">{{ $to->seal_number ?: 'TBD' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-600 text-[10px] block">LOẠI VỎ CONT:</span>
                            <span class="font-semibold">{{ $to->equipment_type }}</span>
                        </div>
                        <div>
                            <span class="text-gray-600 text-[10px] block">TRỌNG LƯỢNG HÀNG (GW):</span>
                            <span class="font-mono font-bold">{{ number_format($to->cargo_weight_kg) }} kg</span>
                        </div>
                    </div>

                    <!-- Routing Table -->
                    <table class="w-full border-collapse border border-black text-[11px] mb-4">
                        <thead>
                            <tr class="bg-gray-100 font-bold border-b border-black">
                                <th class="border border-black p-2 text-start">LỘ TRÌNH VẬN CHUYỂN</th>
                                <th class="border border-black p-2 text-start">ĐỊA ĐIỂM (LOCATION / ADDRESS)</th>
                                <th class="border border-black p-2 text-start">THỜI GIAN THỰC HIỆN</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b border-black">
                                <td class="border border-black p-2 font-bold text-blue-900">1. ĐIỂM BỐC HÀNG / LẤY CONT:</td>
                                <td class="border border-black p-2 font-medium">{{ $to->pickup_address }}</td>
                                <td class="border border-black p-2 font-mono">{{ $to->pickup_time ? $to->pickup_time->format('d/m/Y H:i') : 'Theo lệnh điều độ' }}</td>
                            </tr>
                            <tr class="border-b border-black">
                                <td class="border border-black p-2 font-bold text-emerald-900">2. ĐIỂM GIAO HÀNG / HẠ CONT:</td>
                                <td class="border border-black p-2 font-medium">{{ $to->delivery_address }}</td>
                                <td class="border border-black p-2 font-mono">{{ $to->delivery_time ? $to->delivery_time->format('d/m/Y H:i') : 'Theo lệnh điều độ' }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Cargo Condition Checklist -->
                    <div class="border border-black p-3 mb-4 bg-gray-50/20 text-[10px]">
                        <div class="font-bold text-gray-900 uppercase mb-1">BIÊN BẢN KIỂM TRA TÌNH TRẠNG VỎ CONTAINER TRƯỚC KHI KHỞI HÀNH:</div>
                        <div class="grid grid-cols-4 gap-2">
                            <div>[ ] Khóa & Tay cầm: Tốt</div>
                            <div>[ ] Số Chì / Seal: Nguyên vẹn</div>
                            <div>[ ] Vách & Nóc: Không thủng</div>
                            <div>[ ] Sàn gỗ: Khô ráo, sạch sẽ</div>
                        </div>
                    </div>

                    <!-- Proof of Delivery (POD) Sign-off Section -->
                    <div class="border-2 border-dashed border-black p-4 mb-6 bg-emerald-50/20">
                        <div class="font-bold text-xs uppercase text-emerald-900 mb-2">
                            XÁC NHẬN GIAO HÀNG & KÝ BIÊN BẢN (PROOF OF DELIVERY - POD)
                        </div>
                        <div class="grid grid-cols-2 gap-4 text-[10px]">
                            <div>
                                <div>• Tên người nhận hàng: <strong>{{ $to->pod_signed_by ?: '..................................................' }}</strong></div>
                                <div class="mt-1">• Thời điểm nhận hàng thực tế: <strong>{{ $to->actual_delivery_at ? $to->actual_delivery_at->format('d/m/Y H:i') : '...... giờ ..... ngày ...../...../2026' }}</strong></div>
                                <div class="mt-1">• Tình trạng hàng hóa: <strong>{{ $to->pod_remarks ?: 'Hàng đủ số lượng, seal nguyên vẹn không móp méo.' }}</strong></div>
                            </div>
                            <div class="text-end">
                                <div class="font-mono text-emerald-800 font-bold">MÃ XÁC NHẬN E-POD: {{ $to->pod_document_reference ?: 'EPOD-PENDING' }}</div>
                                <div class="text-gray-500 italic mt-1">Đã kiểm tra và đối chiếu chứng từ kèm theo</div>
                            </div>
                        </div>
                    </div>

                    <!-- Signatures -->
                    <div class="grid grid-cols-3 gap-4 text-center pt-2">
                        <div>
                            <div class="font-bold text-[10px] uppercase">LÁI XE VẬN CHUYỂN</div>
                            <div class="text-[9px] text-gray-500 italic">(Ký & ghi rõ họ tên)</div>
                            <div class="h-16 flex items-end justify-center font-medium text-[10px]">
                                {{ $to->driver_name ?: 'Driver' }}
                            </div>
                        </div>
                        <div>
                            <div class="font-bold text-[10px] uppercase">ĐIỀU ĐỘ VẬN TẢI (DISPATCHER)</div>
                            <div class="text-[9px] text-gray-500 italic">(Ký & xác nhận giờ xuất bến)</div>
                            <div class="h-16 flex items-end justify-center font-medium text-[10px]">
                                {{ auth()->user()?->name ?? 'Dispatch Controller' }}
                            </div>
                        </div>
                        <div>
                            <div class="font-bold text-[10px] uppercase text-blue-900">ĐẠI DIỆN NGƯỜI NHẬN HÀNG (POD)</div>
                            <div class="text-[9px] text-gray-500 italic">(Ký tên, ghi rõ họ tên & Đóng dấu)</div>
                            <div class="h-16 flex items-center justify-center">
                                @if ($to->status === 'DELIVERED')
                                    <span class="rounded-full border-2 border-emerald-600 text-emerald-600 px-3 py-1 font-bold text-[10px] uppercase tracking-widest rotate-[-5deg]">
                                        ★ POD CONFIRMED ★
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
