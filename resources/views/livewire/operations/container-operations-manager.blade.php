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
            Tất Cả Container Đang Quản Lý (All Containers)
        </button>
        <button type="button" wire:click="setTab('AT_PORT')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'AT_PORT' ? 'border-blue-600 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Tại Cảng Dỡ Hàng (At Port / Demurrage)
        </button>
        <button type="button" wire:click="setTab('AT_FACTORY')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'AT_FACTORY' ? 'border-purple-600 text-purple-600 dark:text-purple-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Tại Nhà Máy / Rút Ruột (At Factory / Detention)
        </button>
        <button type="button" wire:click="setTab('OVERDUE_DEM_DET')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'OVERDUE_DEM_DET' ? 'border-rose-600 text-rose-600 dark:text-rose-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Cảnh Báo Quá Hạn DEM/DET (Overdue Risk)
        </button>
        <button type="button" wire:click="setTab('RETURNED')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'RETURNED' ? 'border-emerald-600 text-emerald-600 dark:text-emerald-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Đã Hạ Vỏ Rỗng (Empty Returned)
        </button>
    </div>

    <!-- 4 KPI Overview Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Total Containers Tracked</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                    {{ $this->stats['total_containers'] }}
                </h4>
                <span class="text-xs text-brand-600 dark:text-brand-400 font-medium">Theo dõi FCL Import</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">At Port (DEM Window)</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-blue-600 dark:text-blue-400 font-mono">
                    {{ $this->stats['at_port'] }}
                </h4>
                <span class="text-xs text-blue-600 font-medium">Lưu Bãi Cảng</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">At Factory / Moving (DET Window)</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-purple-600 dark:text-purple-400 font-mono">
                    {{ $this->stats['at_factory'] }}
                </h4>
                <span class="text-xs text-purple-600 font-medium">Mượn Vỏ Lưu Kho</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Overdue DEM/DET Incurred</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-rose-600 dark:text-rose-400 font-mono">
                    ${{ number_format($this->stats['total_penalty_usd'], 2) }}
                </h4>
                <span class="text-xs text-rose-600 font-medium">{{ $this->stats['overdue_count'] }} Cntr Quá Hạn</span>
            </div>
        </div>
    </div>

    <!-- Action Bar & Filter Strip -->
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <!-- Search & Filters -->
            <div class="flex flex-1 flex-wrap items-center gap-3">
                <div class="relative min-w-[240px] flex-1">
                    <input type="text" wire:model.live.debounce.300ms="search" wire:keydown.enter.prevent="$set('search', $event.target.value)"
                        placeholder="Tìm số container, số chì, số EIR, Job No..."
                        class="w-full rounded-xl border border-gray-200 bg-transparent py-2.5 ps-10 pe-4 text-xs text-gray-800 outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white" />
                    <svg class="absolute start-3 top-3 size-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                <select wire:model.live="selectedCondition"
                    class="rounded-xl border border-gray-200 bg-transparent py-2.5 px-3 text-xs text-gray-800 outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white dark:bg-gray-900">
                    <option value="ALL">Tình trạng vỏ (All Conditions)</option>
                    <option value="SOUND">Vỏ tốt (SOUND)</option>
                    <option value="DAMAGED">Hư hỏng (DAMAGED)</option>
                    <option value="DIRTY">Cần vệ sinh (DIRTY)</option>
                </select>
            </div>

            <!-- Action Button -->
            <button type="button" wire:click="openInitModal"
                class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-4 py-2.5 text-xs font-semibold text-white shadow-theme-xs hover:bg-brand-600">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Khởi Tạo Theo Dõi DEM/DET
            </button>
        </div>
    </div>

    <!-- Main Container Trackings Table -->
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="overflow-x-auto">
            <table class="w-full text-start text-xs text-gray-600 dark:text-gray-300">
                <thead class="border-b border-gray-200 bg-gray-50/60 font-semibold text-gray-700 dark:border-gray-800 dark:bg-white/5 dark:text-gray-200">
                    <tr>
                        <th class="py-3.5 ps-5 pe-3 text-start">Số Container / Seal</th>
                        <th class="px-3 py-3.5 text-start">Lô Hàng & Hãng Tàu</th>
                        <th class="px-3 py-3.5 text-start">Vị Trí Hiện Tại</th>
                        <th class="px-3 py-3.5 text-center">Hạn DEM (Cảng)</th>
                        <th class="px-3 py-3.5 text-center">Hạn DET (Vỏ)</th>
                        <th class="px-3 py-3.5 text-end">Phạt DEM/DET</th>
                        <th class="px-3 py-3.5 text-center">Trạng Thái</th>
                        <th class="py-3.5 ps-3 pe-5 text-end">Thao Tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($this->containers as $ct)
                        <tr class="hover:bg-gray-50/80 dark:hover:bg-white/2 transition-colors">
                            <td class="py-3.5 ps-5 pe-3">
                                <div class="font-bold text-gray-800 dark:text-white flex items-center gap-1.5">
                                    <span>{{ $ct->container_number }}</span>
                                    <span class="rounded bg-gray-100 px-1 py-0.5 text-[10px] text-gray-600 dark:bg-white/10 dark:text-gray-300">
                                        {{ $ct->containerType?->code ?? "40'HC" }}
                                    </span>
                                </div>
                                <div class="text-[10px] text-gray-400 font-mono">
                                    Seal: {{ $ct->seal_number ?: '---' }}
                                </div>
                            </td>
                            <td class="px-3 py-3.5">
                                <div class="font-medium text-blue-600 dark:text-blue-400">
                                    {{ $ct->shipment?->shipment_number }}
                                </div>
                                <div class="text-[10px] text-gray-400 truncate max-w-[150px]">
                                    {{ $ct->shipment?->carrier?->display_name ?? 'Shipping Line' }}
                                </div>
                            </td>
                            <td class="px-3 py-3.5">
                                @if ($ct->status === 'RETURNED_EMPTY')
                                    <div class="font-medium text-emerald-600 dark:text-emerald-400">
                                        {{ $ct->empty_return_depot }}
                                    </div>
                                    <div class="text-[10px] text-gray-400 font-mono">
                                        EIR: {{ $ct->eir_number }}
                                    </div>
                                @elseif (in_array($ct->status, ['GATE_OUT_PORT', 'DELIVERED_FACTORY', 'UNSTUFFED']))
                                    <div class="font-medium text-purple-600 dark:text-purple-400">
                                        Kho Khách Hàng / Trên Đường
                                    </div>
                                    <div class="text-[10px] text-gray-400">
                                        Gate-out: {{ $ct->gate_out_at ? \Carbon\Carbon::parse($ct->gate_out_at)->format('d/m H:i') : 'N/A' }}
                                    </div>
                                @else
                                    <div class="font-medium text-gray-800 dark:text-white">
                                        {{ $ct->discharge_port ?: 'Cảng Dỡ' }}
                                    </div>
                                    <div class="text-[10px] text-gray-400">
                                        Dỡ tàu: {{ $ct->discharged_at ? \Carbon\Carbon::parse($ct->discharged_at)->format('d/m H:i') : 'N/A' }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-3 py-3.5 text-center">
                                @if ($ct->demurrage_last_free_day)
                                    <div class="text-xs {{ $ct->demurrage_overdue_days > 0 ? 'text-rose-600 font-bold' : 'text-gray-700 dark:text-gray-300' }}">
                                        {{ \Carbon\Carbon::parse($ct->demurrage_last_free_day)->format('d/m/Y') }}
                                    </div>
                                    @if ($ct->demurrage_overdue_days > 0)
                                        <span class="text-[10px] text-rose-500 font-semibold block">Quá {{ $ct->demurrage_overdue_days }} ngày</span>
                                    @else
                                        <span class="text-[10px] text-emerald-600 block">Còn trong hạn</span>
                                    @endif
                                @else
                                    <span class="text-gray-400">---</span>
                                @endif
                            </td>
                            <td class="px-3 py-3.5 text-center">
                                @if ($ct->detention_last_free_day)
                                    <div class="text-xs {{ $ct->detention_overdue_days > 0 ? 'text-rose-600 font-bold' : 'text-gray-700 dark:text-gray-300' }}">
                                        {{ \Carbon\Carbon::parse($ct->detention_last_free_day)->format('d/m/Y') }}
                                    </div>
                                    @if ($ct->detention_overdue_days > 0)
                                        <span class="text-[10px] text-rose-500 font-semibold block">Quá {{ $ct->detention_overdue_days }} ngày</span>
                                    @else
                                        <span class="text-[10px] text-emerald-600 block">Còn trong hạn</span>
                                    @endif
                                @else
                                    <span class="text-gray-400">Chưa Gate-out</span>
                                @endif
                            </td>
                            <td class="px-3 py-3.5 text-end font-mono">
                                @php
                                    $penalty = (float) $ct->demurrage_charge_amount + (float) $ct->detention_charge_amount;
                                @endphp
                                @if ($penalty > 0)
                                    <span class="font-bold text-rose-600 dark:text-rose-400">
                                        ${{ number_format($penalty, 2) }}
                                    </span>
                                @else
                                    <span class="text-gray-400">$0.00</span>
                                @endif
                            </td>
                            <td class="px-3 py-3.5 text-center">
                                @if ($ct->status === 'RETURNED_EMPTY')
                                    <span class="inline-flex rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-semibold text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300">
                                        RETURNED
                                    </span>
                                @elseif (in_array($ct->status, ['GATE_OUT_PORT', 'DELIVERED_FACTORY', 'UNSTUFFED']))
                                    <span class="inline-flex rounded-full bg-purple-100 px-2 py-0.5 text-[10px] font-semibold text-purple-800 dark:bg-purple-950/50 dark:text-purple-300">
                                        AT_FACTORY
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-blue-100 px-2 py-0.5 text-[10px] font-semibold text-blue-800 dark:bg-blue-950/50 dark:text-blue-300">
                                        AT_PORT
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 ps-3 pe-5 text-end">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" wire:click="openDetailDrawer({{ $ct->id }})" title="Chi tiết container"
                                        class="rounded-lg p-1.5 text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-white/5 dark:text-gray-400">
                                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>

                                    @if (!$ct->gate_out_at)
                                        <button type="button" wire:click="openGateOutModal({{ $ct->id }})" title="Kéo Cảng (Gate-out)"
                                            class="rounded-lg p-1.5 text-purple-600 hover:bg-purple-50 dark:hover:bg-purple-950/30">
                                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                            </svg>
                                        </button>
                                    @elseif ($ct->status !== 'RETURNED_EMPTY')
                                        <button type="button" wire:click="openReturnModal({{ $ct->id }})" title="Hạ Vỏ Rỗng (Return Depot)"
                                            class="rounded-lg p-1.5 text-emerald-600 hover:bg-emerald-50 dark:hover:bg-emerald-950/30">
                                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </button>
                                    @endif

                                    <button type="button" wire:click="openPrintModal({{ $ct->id }})" title="In Biên Bản Giao Nhận & Giám Định Vỏ (EIR)"
                                        class="rounded-lg p-1.5 text-brand-600 hover:bg-brand-50 dark:hover:bg-brand-950/30">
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
                                Chưa có container nào trong danh sách theo dõi. Nhấn "Khởi Tạo Theo Dõi DEM/DET" để bắt đầu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-200 p-4 dark:border-gray-800">
            {{ $this->containers->links() }}
        </div>
    </div>

    <!-- MODAL 1: Initialize Container Tracking -->
    @if ($showInitModal)
        <div class="fixed inset-0 z-999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 dark:border dark:border-gray-800 space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3 dark:border-gray-800">
                    <h3 class="text-base font-bold text-gray-800 dark:text-white">
                        Khởi Tạo Theo Dõi Vỏ Container & Hạn DEM/DET
                    </h3>
                    <button type="button" wire:click="closeInitModal" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                </div>

                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Chọn Lô Hàng (Shipment Job) *</label>
                        <select wire:model="init_shipment_id"
                            class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white dark:bg-gray-800">
                            <option value="">-- Chọn Shipment --</option>
                            @foreach ($this->shipments as $sh)
                                <option value="{{ $sh->id }}">{{ $sh->shipment_number }} ({{ $sh->origin_code }} &rarr; {{ $sh->destination_code }})</option>
                            @endforeach
                        </select>
                        @error('init_shipment_id') <span class="text-[10px] text-rose-500">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Cảng Dỡ Hàng (Discharge Port) *</label>
                        <input type="text" wire:model="init_discharge_port"
                            class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white" />
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Số Ngày Free DEM (Lưu bãi cảng) *</label>
                            <input type="number" wire:model="init_dem_free_days"
                                class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Số Ngày Free DET (Mượn vỏ) *</label>
                            <input type="number" wire:model="init_det_free_days"
                                class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white" />
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100 dark:border-gray-800">
                    <button type="button" wire:click="closeInitModal"
                        class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-800 dark:text-gray-300">
                        Đóng
                    </button>
                    <button type="button" wire:click="initializeTracking"
                        class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-600">
                        Bắt Đầu Theo Dõi
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 2: Record Gate-Out -->
    @if ($showGateOutModal && $this->activeTracking)
        <div class="fixed inset-0 z-999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 dark:border dark:border-gray-800 space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3 dark:border-gray-800">
                    <h3 class="text-base font-bold text-gray-800 dark:text-white">
                        Xác Nhận Kéo Hàng Ra Khỏi Cảng (Gate-out)
                    </h3>
                    <button type="button" wire:click="closeGateOutModal" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                </div>

                <div class="rounded-xl bg-gray-50 p-3 text-xs dark:bg-white/2 space-y-1">
                    <div><span class="text-gray-500">Container:</span> <span class="font-bold text-gray-800 dark:text-white">{{ $this->activeTracking->container_number }}</span></div>
                    <div><span class="text-gray-500">Cảng Dỡ:</span> <span class="font-medium text-gray-800 dark:text-white">{{ $this->activeTracking->discharge_port }}</span></div>
                    <div class="text-[11px] text-amber-600 pt-1">
                        &rarr; Sau khi Kéo Cảng, đồng hồ tính ngày miễn phí vỏ (Detention) sẽ bắt đầu đếm.
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Thời Điểm Gate-out Thực Tế *</label>
                    <input type="datetime-local" wire:model="gate_out_datetime"
                        class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white" />
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100 dark:border-gray-800">
                    <button type="button" wire:click="closeGateOutModal"
                        class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-800 dark:text-gray-300">
                        Hủy
                    </button>
                    <button type="button" wire:click="executeGateOut"
                        class="rounded-xl bg-purple-600 px-4 py-2 text-xs font-semibold text-white hover:bg-purple-700">
                        Xác Nhận Gate-out
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 3: Record Empty Return -->
    @if ($showReturnModal && $this->activeTracking)
        <div class="fixed inset-0 z-999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 dark:border dark:border-gray-800 space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3 dark:border-gray-800">
                    <h3 class="text-base font-bold text-gray-800 dark:text-white">
                        Ghi Nhận Hạ Vỏ Rỗng Về Bãi (Empty Return & EIR)
                    </h3>
                    <button type="button" wire:click="closeReturnModal" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Bãi Hạ Vỏ (Depot) *</label>
                        <input type="text" wire:model="return_depot"
                            class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white" />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Số Phiếu Hạ Vỏ (EIR No.) *</label>
                        <input type="text" wire:model="eir_number"
                            class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 font-mono dark:border-gray-800 dark:text-white" />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Thời Điểm Hạ Vỏ *</label>
                        <input type="datetime-local" wire:model="return_datetime"
                            class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white" />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Tình Trạng Vỏ Container *</label>
                        <select wire:model="container_condition"
                            class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white dark:bg-gray-800">
                            <option value="SOUND">Tốt / Nguyên Vẹn (SOUND)</option>
                            <option value="DAMAGED">Hư Hỏng / Móp Méo (DAMAGED)</option>
                            <option value="DIRTY">Bẩn / Cần Vệ Sinh (DIRTY)</option>
                        </select>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Chi Phí Vệ Sinh / Sửa Chữa Vỏ (USD)</label>
                        <input type="number" step="0.01" wire:model="damage_repair_cost"
                            class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 font-mono dark:border-gray-800 dark:text-white" />
                    </div>

                    <div class="col-span-2">
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Ghi Chú Giám Định Vỏ (Inspection Notes)</label>
                        <textarea wire:model="inspection_notes" rows="2" placeholder="Chi tiết vết móp, rách bạt, dơ sàn..."
                            class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white"></textarea>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100 dark:border-gray-800">
                    <button type="button" wire:click="closeReturnModal"
                        class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-800 dark:text-gray-300">
                        Hủy
                    </button>
                    <button type="button" wire:click="executeEmptyReturn"
                        class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700">
                        Hoàn Tất Hạ Vỏ
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- DRAWER: Container Tracking Details -->
    @if ($showDetailDrawer && $this->activeTracking)
        <div class="fixed inset-0 z-999 flex justify-end bg-gray-900/50 backdrop-blur-xs">
            <div class="w-full max-w-xl h-full bg-white dark:bg-gray-900 shadow-2xl p-6 overflow-y-auto space-y-5">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4 dark:border-gray-800">
                    <div>
                        <span class="text-xs font-semibold uppercase text-brand-600">Container Lifecycle & DEM/DET</span>
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">{{ $this->activeTracking->container_number }}</h3>
                    </div>
                    <button type="button" wire:click="closeDetailDrawer" class="text-gray-400 hover:text-gray-600 text-xl">&times;</button>
                </div>

                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/2">
                        <span class="text-gray-400 block text-[10px] uppercase font-semibold">Lô Hàng Liên Quan</span>
                        <span class="font-bold text-blue-600">{{ $this->activeTracking->shipment?->shipment_number }}</span>
                        <span class="text-gray-500 block text-[11px]">{{ $this->activeTracking->shipment?->carrier?->display_name ?? 'Carrier' }}</span>
                    </div>

                    <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/2">
                        <span class="text-gray-400 block text-[10px] uppercase font-semibold">Trạng Thái Vòng Đời</span>
                        <span class="font-bold text-gray-800 dark:text-white">{{ $this->activeTracking->status }}</span>
                        <span class="text-gray-500 block text-[11px]">Tình trạng: {{ $this->activeTracking->container_condition }}</span>
                    </div>
                </div>

                <!-- Timeline / Milestones -->
                <div class="space-y-3 rounded-xl border border-gray-100 p-4 text-xs dark:border-gray-800">
                    <span class="font-semibold text-gray-800 dark:text-white block mb-2">Lịch Trình Vận Hành Container:</span>

                    <div class="flex items-start gap-3">
                        <div class="size-2 rounded-full bg-blue-500 mt-1.5 shrink-0"></div>
                        <div>
                            <div class="font-medium text-gray-800 dark:text-white">Dỡ Tàu (Discharged)</div>
                            <div class="text-[11px] text-gray-400">
                                {{ $this->activeTracking->discharged_at ? \Carbon\Carbon::parse($this->activeTracking->discharged_at)->format('d/m/Y H:i') : 'Chưa cập bến' }}
                                tại {{ $this->activeTracking->discharge_port }}
                            </div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="size-2 rounded-full {{ $this->activeTracking->gate_out_at ? 'bg-purple-500' : 'bg-gray-300' }} mt-1.5 shrink-0"></div>
                        <div>
                            <div class="font-medium text-gray-800 dark:text-white">Kéo Ra Khỏi Cảng (Gate-out)</div>
                            <div class="text-[11px] text-gray-400">
                                {{ $this->activeTracking->gate_out_at ? \Carbon\Carbon::parse($this->activeTracking->gate_out_at)->format('d/m/Y H:i') : 'Chưa kéo cảng' }}
                            </div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="size-2 rounded-full {{ $this->activeTracking->empty_returned_at ? 'bg-emerald-500' : 'bg-gray-300' }} mt-1.5 shrink-0"></div>
                        <div>
                            <div class="font-medium text-gray-800 dark:text-white">Hạ Vỏ Rỗng (Empty Returned)</div>
                            <div class="text-[11px] text-gray-400">
                                {{ $this->activeTracking->empty_returned_at ? \Carbon\Carbon::parse($this->activeTracking->empty_returned_at)->format('d/m/Y H:i') : 'Chưa hạ vỏ' }}
                                tại {{ $this->activeTracking->empty_return_depot }} (EIR: {{ $this->activeTracking->eir_number ?: '---' }})
                            </div>
                        </div>
                    </div>
                </div>

                <!-- DEM / DET Breakdown -->
                <div class="rounded-xl bg-gray-50 p-4 text-xs dark:bg-white/2 space-y-3">
                    <span class="font-semibold text-gray-800 dark:text-white block">Đối Soát Chi Phí DEM/DET:</span>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-lg bg-white p-3 dark:bg-gray-800 border border-gray-100 dark:border-gray-700">
                            <span class="text-gray-400 block text-[10px] font-semibold">Lưu Bãi Cảng (Demurrage)</span>
                            <div class="text-xs mt-1">Hạn chót: <b>{{ $this->activeTracking->demurrage_last_free_day ? \Carbon\Carbon::parse($this->activeTracking->demurrage_last_free_day)->format('d/m/Y') : 'N/A' }}</b></div>
                            <div class="text-xs text-rose-600 font-mono font-bold mt-1">
                                Phạt: ${{ number_format($this->activeTracking->demurrage_charge_amount, 2) }}
                                ({{ $this->activeTracking->demurrage_overdue_days }} ngày)
                            </div>
                        </div>

                        <div class="rounded-lg bg-white p-3 dark:bg-gray-800 border border-gray-100 dark:border-gray-700">
                            <span class="text-gray-400 block text-[10px] font-semibold">Lưu Vỏ (Detention)</span>
                            <div class="text-xs mt-1">Hạn chót: <b>{{ $this->activeTracking->detention_last_free_day ? \Carbon\Carbon::parse($this->activeTracking->detention_last_free_day)->format('d/m/Y') : 'N/A' }}</b></div>
                            <div class="text-xs text-rose-600 font-mono font-bold mt-1">
                                Phạt: ${{ number_format($this->activeTracking->detention_charge_amount, 2) }}
                                ({{ $this->activeTracking->detention_overdue_days }} ngày)
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <button type="button" wire:click="openPrintModal({{ $this->activeTracking->id }})"
                        class="rounded-xl border border-brand-500 bg-brand-50 px-4 py-2 text-xs font-semibold text-brand-700 hover:bg-brand-100 dark:bg-brand-950/30 dark:text-brand-300">
                        In Biên Bản Hạ Vỏ EIR
                    </button>
                    <button type="button" wire:click="closeDetailDrawer"
                        class="rounded-xl bg-gray-100 px-4 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-200 dark:bg-white/10 dark:text-white">
                        Đóng
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 4: Printable Equipment Interchange Receipt (EIR) -->
    @if ($showPrintModal && $this->activeTracking)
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
                            Print EIR Receipt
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
                            <p class="text-xs text-gray-600">Bộ phận Quản lý Khai thác Cảng & Vỏ Container (Container Logistics & Port Ops)</p>
                            <p class="text-xs text-gray-600">Depot Hotline: (028) 3840 9999 | Email: depot-ops@cargofms.com</p>
                        </div>
                        <div class="text-end">
                            <div class="inline-block rounded border border-gray-800 px-3 py-1 font-mono font-bold text-sm bg-gray-100">
                                {{ $this->activeTracking->eir_number ?: ('EIR-' . now()->format('ymd') . '-001') }}
                            </div>
                            <div class="text-xs text-gray-600 mt-1">
                                Ngày: {{ now()->format('d/m/Y H:i') }}
                            </div>
                        </div>
                    </div>

                    <!-- Title -->
                    <div class="text-center space-y-1">
                        <h1 class="text-lg font-black uppercase tracking-wider">
                            BIÊN BẢN BÀN GIAO & GIÁM ĐỊNH VỎ CONTAINER (EIR)
                        </h1>
                        <p class="text-xs font-semibold uppercase text-gray-700 tracking-wider">
                            EQUIPMENT INTERCHANGE RECEIPT & EMPTY RETURN INSPECTION
                        </p>
                    </div>

                    <!-- Details Table -->
                    <div class="grid grid-cols-2 gap-6 rounded-lg border border-gray-300 p-4 text-xs">
                        <div class="space-y-1.5">
                            <div><span class="font-bold">Số Container:</span> <span class="font-mono text-sm font-bold">{{ $this->activeTracking->container_number }}</span></div>
                            <div><span class="font-bold">Loại Container:</span> {{ $this->activeTracking->containerType?->code ?? "40' High Cube" }}</div>
                            <div><span class="font-bold">Số Chì (Seal No):</span> {{ $this->activeTracking->seal_number ?: '---' }}</div>
                            <div><span class="font-bold">Hãng Tàu (Carrier):</span> {{ $this->activeTracking->shipment?->carrier?->legal_name ?? '---' }}</div>
                            <div><span class="font-bold">Số Lô Hàng (Job No):</span> {{ $this->activeTracking->shipment?->shipment_number }}</div>
                        </div>
                        <div class="space-y-1.5">
                            <div><span class="font-bold">Cảng Dỡ Hàng:</span> {{ $this->activeTracking->discharge_port }}</div>
                            <div><span class="font-bold">Bãi Hạ Vỏ (Depot):</span> {{ $this->activeTracking->empty_return_depot ?: 'Depot Tân Cảng Suối Tiên' }}</div>
                            <div><span class="font-bold">Ngày Giờ Hạ Vỏ:</span> {{ $this->activeTracking->empty_returned_at ? \Carbon\Carbon::parse($this->activeTracking->empty_returned_at)->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }}</div>
                            <div>
                                <span class="font-bold">Tình Trạng Vỏ:</span>
                                <span class="rounded px-2 py-0.5 font-bold {{ $this->activeTracking->container_condition === 'SOUND' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                    {{ $this->activeTracking->container_condition }}
                                </span>
                            </div>
                            <div><span class="font-bold">Phí Vệ Sinh/Sửa Chữa:</span> ${{ number_format($this->activeTracking->damage_repair_cost, 2) }}</div>
                        </div>
                    </div>

                    <!-- Inspection Notes -->
                    <div class="rounded-lg border border-gray-300 p-4 text-xs space-y-1">
                        <span class="font-bold block uppercase">Kết Quả Giám Định Ngoại Quan Vỏ Container:</span>
                        <p class="text-gray-700 italic">
                            {{ $this->activeTracking->inspection_notes ?: 'Container sạch sẽ, nguyên vẹn, sàn khô ráo, không móp méo, đạt tiêu chuẩn hạ bãi tái sử dụng (Cargo Worthy).' }}
                        </p>
                    </div>

                    <!-- Signatures Block -->
                    <div class="grid grid-cols-3 gap-6 pt-10 text-center text-xs">
                        <div class="space-y-12">
                            <span class="font-bold block">TÀI XẾ GIAO VỎ<br><span class="font-normal text-[11px] text-gray-600">(Truck Driver)</span></span>
                            <span class="block text-gray-400">....................................</span>
                        </div>
                        <div class="space-y-12">
                            <span class="font-bold block">GIÁM ĐỊNH VIÊN BÃI<br><span class="font-normal text-[11px] text-gray-600">(Depot Surveyor)</span></span>
                            <span class="block text-gray-400">....................................</span>
                        </div>
                        <div class="space-y-12">
                            <span class="font-bold block">ĐẠI DIỆN HÃNG TÀU / DEPOT<br><span class="font-normal text-[11px] text-gray-600">(Depot Authorized Signer)</span></span>
                            <span class="block text-gray-400">....................................</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
