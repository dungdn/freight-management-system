@php
    $stageBooking = \App\Models\Shipment::whereIn('operational_status', ['BOOKING_PENDING', 'BOOKING_CONFIRMED'])->count();
    $stageCargo = \App\Models\Shipment::where('operational_status', 'CARGO_RECEIVED')->count();
    $stageTransit = \App\Models\Shipment::where('operational_status', 'IN_TRANSIT')->count();
    $stageArrived = \App\Models\Shipment::whereIn('operational_status', ['ARRIVED', 'CUSTOMS_CLEARED'])->count();
    $stageDelivered = \App\Models\Shipment::where('operational_status', 'DELIVERED')->count();
    $totalActive = \App\Models\Shipment::where('status', '!=', 'CANCELLED')->count();
@endphp

<div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
    <div class="mb-4 flex items-center justify-between">
        <div>
            <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">
                Freight Milestone Pipeline
            </h3>
            <p class="text-xs text-gray-500 dark:text-gray-400">
                Current operational status of all active shipments
            </p>
        </div>
        <span class="rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-600 dark:bg-brand-500/10 dark:text-brand-400">
            {{ $totalActive }} Active Shipments
        </span>
    </div>

    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
        <!-- Stage 1 -->
        <div class="rounded-xl border border-gray-100 bg-gray-50/70 p-3.5 dark:border-gray-800 dark:bg-white/[0.02]">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">Stage 1</span>
                <span class="inline-block size-2 rounded-full bg-blue-500"></span>
            </div>
            <div class="mt-2">
                <h4 class="text-lg font-bold text-gray-800 dark:text-white/90">{{ $stageBooking }}</h4>
                <p class="text-xs font-medium text-gray-600 dark:text-gray-300">Booked & Confirmed</p>
                <span class="mt-1 block text-[11px] text-gray-400">Carrier slot assigned</span>
            </div>
        </div>

        <!-- Stage 2 -->
        <div class="rounded-xl border border-purple-200/60 bg-purple-50/40 p-3.5 dark:border-purple-900/30 dark:bg-purple-950/10">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-purple-700 dark:text-purple-400">Stage 2</span>
                <span class="inline-block size-2 rounded-full bg-purple-500 animate-pulse"></span>
            </div>
            <div class="mt-2">
                <h4 class="text-lg font-bold text-purple-900 dark:text-purple-200">{{ $stageCargo }}</h4>
                <p class="text-xs font-medium text-purple-800 dark:text-purple-300">Cargo Received</p>
                <span class="mt-1 block text-[11px] text-purple-600/80 dark:text-purple-400/80">Port terminal gate-in</span>
            </div>
        </div>

        <!-- Stage 3 -->
        <div class="rounded-xl border border-gray-100 bg-gray-50/70 p-3.5 dark:border-gray-800 dark:bg-white/[0.02]">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">Stage 3</span>
                <span class="inline-block size-2 rounded-full bg-brand-500"></span>
            </div>
            <div class="mt-2">
                <h4 class="text-lg font-bold text-gray-800 dark:text-white/90">{{ $stageTransit }}</h4>
                <p class="text-xs font-medium text-gray-600 dark:text-gray-300">On Board / In Transit</p>
                <span class="mt-1 block text-[11px] text-gray-400">Vessel & Flight main leg</span>
            </div>
        </div>

        <!-- Stage 4 -->
        <div class="rounded-xl border border-gray-100 bg-gray-50/70 p-3.5 dark:border-gray-800 dark:bg-white/[0.02]">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">Stage 4</span>
                <span class="inline-block size-2 rounded-full bg-teal-500"></span>
            </div>
            <div class="mt-2">
                <h4 class="text-lg font-bold text-gray-800 dark:text-white/90">{{ $stageArrived }}</h4>
                <p class="text-xs font-medium text-gray-600 dark:text-gray-300">Port Arrival & Clearance</p>
                <span class="mt-1 block text-[11px] text-gray-400">AN & Customs release</span>
            </div>
        </div>

        <!-- Stage 5 -->
        <div class="rounded-xl border border-emerald-200/60 bg-emerald-50/40 p-3.5 dark:border-emerald-900/30 dark:bg-emerald-950/10">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-emerald-700 dark:text-emerald-400">Stage 5</span>
                <span class="inline-block size-2 rounded-full bg-emerald-500"></span>
            </div>
            <div class="mt-2">
                <h4 class="text-lg font-bold text-emerald-900 dark:text-emerald-200">{{ $stageDelivered }}</h4>
                <p class="text-xs font-medium text-emerald-800 dark:text-emerald-300">Delivered (POD)</p>
                <span class="mt-1 block text-[11px] text-emerald-600/80 dark:text-emerald-400/80">Completed consignments</span>
            </div>
        </div>
    </div>
</div>
