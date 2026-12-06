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
            Tất Cả Lô Hàng (All Shipments)
        </button>
        <button type="button" wire:click="setTab('PENDING_OPS_CLOSE')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'PENDING_OPS_CLOSE' ? 'border-amber-600 text-amber-600 dark:text-amber-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Chờ Đóng Vận Hành (Pending Ops Close)
        </button>
        <button type="button" wire:click="setTab('PENDING_FIN_CLOSE')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'PENDING_FIN_CLOSE' ? 'border-purple-600 text-purple-600 dark:text-purple-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Chờ Khóa Sổ Tài Chính (Pending Financial Close)
        </button>
        <button type="button" wire:click="setTab('CLOSED')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'CLOSED' ? 'border-emerald-600 text-emerald-600 dark:text-emerald-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Đã Khóa Sổ Hoàn Toàn (Fully Closed & Locked)
        </button>
    </div>

    <!-- 4 KPI Overview Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Total Freight Jobs</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                    {{ $this->stats['total_jobs'] }}
                </h4>
                <span class="text-xs text-brand-600 dark:text-brand-400 font-medium">Toàn hệ thống</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Pending Ops Closing</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-amber-600 dark:text-amber-400 font-mono">
                    {{ $this->stats['pending_ops'] }}
                </h4>
                <span class="text-xs text-amber-600 font-medium">Đang chạy vận hành</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Audit & Fin Closing Queue</span>
            <div class="mt-2 flex items-baseline justify-between">
                <h4 class="text-2xl font-bold text-purple-600 dark:text-purple-400 font-mono">
                    {{ $this->stats['pending_fin'] }}
                </h4>
                <span class="text-xs text-purple-600 font-medium">Chờ đối soát PnL</span>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
            <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Locked Profit (VND)</span>
            <div class="mt-2 flex items-baseline justify-between gap-2">
                <h4 class="text-xl font-bold text-emerald-600 dark:text-emerald-400 font-mono truncate">
                    {{ number_format($this->stats['locked_profit_local'], 0, ',', '.') }} ₫
                </h4>
                <span class="text-xs text-emerald-600 font-medium shrink-0">{{ $this->stats['fully_closed'] }} Jobs Chốt Sổ</span>
            </div>
        </div>
    </div>

    <!-- Action Bar & Filter Strip -->
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-1 flex-wrap items-center gap-3">
                <div class="relative min-w-[240px] flex-1">
                    <input type="text" wire:model.live.debounce.300ms="search" wire:keydown.enter.prevent="$set('search', $event.target.value)"
                        placeholder="Tìm số Job No, B/L No, tàu chuyến, khách hàng..."
                        class="w-full rounded-xl border border-gray-200 bg-transparent py-2.5 ps-10 pe-4 text-xs text-gray-800 outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white" />
                    <svg class="absolute start-3 top-3 size-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                <select wire:model.live="selectedMode"
                    class="rounded-xl border border-gray-200 bg-transparent py-2.5 px-3 text-xs text-gray-800 outline-none focus:border-brand-500 dark:border-gray-800 dark:text-white dark:bg-gray-900">
                    <option value="ALL">Tất cả Phương thức (Mode)</option>
                    <option value="OCEAN">Đường Biển (Ocean)</option>
                    <option value="AIR">Đường Hàng Không (Air)</option>
                    <option value="ROAD">Đường Bộ (Road/Haulage)</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Main Jobs Table -->
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
        <div class="overflow-x-auto">
            <table class="w-full text-start text-xs text-gray-600 dark:text-gray-300">
                <thead class="border-b border-gray-200 bg-gray-50/60 font-semibold text-gray-700 dark:border-gray-800 dark:bg-white/5 dark:text-gray-200">
                    <tr>
                        <th class="py-3.5 ps-5 pe-3 text-start">Mã Lô Hàng (Job No)</th>
                        <th class="px-3 py-3.5 text-start">Khách Hàng / Hãng Vận Chuyển</th>
                        <th class="px-3 py-3.5 text-start">Tuyến Vận Tải</th>
                        <th class="px-3 py-3.5 text-end">Doanh Thu (VND)</th>
                        <th class="px-3 py-3.5 text-end">Chi Phí (VND)</th>
                        <th class="px-3 py-3.5 text-end">Lãi Gộp & Biên Độ</th>
                        <th class="px-3 py-3.5 text-center">Đóng Vận Hành</th>
                        <th class="px-3 py-3.5 text-center">Khóa Sổ Kế Toán</th>
                        <th class="py-3.5 ps-3 pe-5 text-end">Thao Tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($this->shipments as $sh)
                        @php
                            $rev = $sh->totalRevenueLocal();
                            $cost = $sh->totalCostLocal();
                            $profit = $rev - $cost;
                            $margin = $rev > 0 ? round(($profit / $rev) * 100, 1) : 0.0;
                        @endphp
                        <tr class="hover:bg-gray-50/80 dark:hover:bg-white/2 transition-colors">
                            <td class="py-3.5 ps-5 pe-3">
                                <div class="font-bold text-gray-800 dark:text-white flex items-center gap-1.5">
                                    <span>{{ $sh->shipment_number }}</span>
                                    <span class="rounded bg-blue-50 px-1.5 py-0.5 text-[10px] font-semibold text-blue-700 dark:bg-blue-950/40 dark:text-blue-300">
                                        {{ $sh->transport_mode }}
                                    </span>
                                </div>
                                <div class="text-[10px] text-gray-400 font-mono">
                                    {{ $sh->master_bl_no ?: ($sh->flight_no ?: 'No carrier BL') }}
                                </div>
                            </td>
                            <td class="px-3 py-3.5">
                                <div class="font-medium text-gray-800 dark:text-white truncate max-w-[180px]">
                                    {{ $sh->customer?->display_name ?? $sh->customer?->legal_name ?? 'N/A' }}
                                </div>
                                <div class="text-[10px] text-gray-400 truncate max-w-[150px]">
                                    {{ $sh->carrier?->display_name ?? 'Carrier Line' }}
                                </div>
                            </td>
                            <td class="px-3 py-3.5">
                                <div class="font-medium text-gray-700 dark:text-gray-300">
                                    {{ $sh->origin_code ?: 'ORIGIN' }} &rarr; {{ $sh->destination_code ?: 'DEST' }}
                                </div>
                                <div class="text-[10px] text-gray-400">
                                    {{ $sh->vessel_name ? $sh->vessel_name . ' / ' . $sh->voyage_no : 'Tàu/Chuyến' }}
                                </div>
                            </td>
                            <td class="px-3 py-3.5 text-end font-mono text-gray-800 dark:text-white">
                                {{ number_format($rev, 0) }} ₫
                            </td>
                            <td class="px-3 py-3.5 text-end font-mono text-rose-600 dark:text-rose-400">
                                {{ number_format($cost, 0) }} ₫
                            </td>
                            <td class="px-3 py-3.5 text-end font-mono">
                                <div class="font-bold {{ $profit >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600' }}">
                                    {{ number_format($profit, 0) }} ₫
                                </div>
                                <div class="text-[10px] text-gray-400">
                                    Margin: {{ $margin }}%
                                </div>
                            </td>
                            <td class="px-3 py-3.5 text-center">
                                @if ($sh->isOperationallyClosed())
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-semibold text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300">
                                        <svg class="size-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                                        OPS CLOSED
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-semibold text-amber-800 dark:bg-amber-950/50 dark:text-amber-300">
                                        RUNNING
                                    </span>
                                @endif
                            </td>
                            <td class="px-3 py-3.5 text-center">
                                @if ($sh->isFinanciallyClosed())
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-0.5 text-[10px] font-semibold text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300">
                                        <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                                        LOCKED
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-gray-100 px-2 py-0.5 text-[10px] font-semibold text-gray-600 dark:bg-white/10 dark:text-gray-300">
                                        OPEN
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 ps-3 pe-5 text-end">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" wire:click="openDetailDrawer({{ $sh->id }})" title="Xem hồ sơ & audit đối soát"
                                        class="rounded-lg p-1.5 text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-white/5 dark:text-gray-400">
                                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>

                                    @if (!$sh->isOperationallyClosed())
                                        <button type="button" wire:click="openOpsCloseModal({{ $sh->id }})" title="Đóng Vận Hành (Ops Close)"
                                            class="rounded-lg p-1.5 text-amber-600 hover:bg-amber-50 dark:hover:bg-amber-950/30">
                                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </button>
                                    @elseif (!$sh->isFinanciallyClosed())
                                        <button type="button" wire:click="openFinCloseModal({{ $sh->id }})" title="Khóa Sổ Kế Toán (Financial Close)"
                                            class="rounded-lg p-1.5 text-purple-600 hover:bg-purple-50 dark:hover:bg-purple-950/30">
                                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                            </svg>
                                        </button>
                                    @else
                                        <button type="button" wire:click="openReopenModal({{ $sh->id }})" title="Mở Lại Lô Hàng (Reopen Job)"
                                            class="rounded-lg p-1.5 text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/30">
                                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                            </svg>
                                        </button>
                                    @endif

                                    <button type="button" wire:click="openPrintModal({{ $sh->id }})" title="In Biên Bản Quyết Toán Lô Hàng (Job Closing PnL Statement)"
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
                            <td colspan="9" class="py-10 text-center text-gray-400">
                                Không tìm thấy lô hàng nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-200 p-4 dark:border-gray-800">
            {{ $this->shipments->links() }}
        </div>
    </div>

    <!-- MODAL 1: Operational Closing Modal -->
    @if ($showOpsCloseModal && $this->activeShipment)
        <div class="fixed inset-0 z-999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 dark:border dark:border-gray-800 space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3 dark:border-gray-800">
                    <h3 class="text-base font-bold text-gray-800 dark:text-white">
                        Xác Nhận Đóng Vận Hành (Operational Close)
                    </h3>
                    <button type="button" wire:click="closeOpsCloseModal" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                </div>

                <div class="rounded-xl bg-amber-50 p-3 text-xs text-amber-800 dark:bg-amber-950/30 dark:text-amber-300 space-y-1">
                    <p class="font-bold">Lưu ý quan trọng trước khi đóng vận hành:</p>
                    <p>&bull; Toàn bộ thông tin container, số seal, trọng lượng và routing legs sẽ bị khóa sửa đổi.</p>
                    <p>&bull; Trạng thái lô hàng sẽ chuyển thành <b>COMPLETED / DELIVERED</b> để chuyển tiếp qua bộ phận Kế toán.</p>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Ghi Chú Đóng Vận Hành (Ops Notes)</label>
                    <textarea wire:model="closing_notes" rows="2" class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100 dark:border-gray-800">
                    <button type="button" wire:click="closeOpsCloseModal" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-800 dark:text-gray-300">
                        Hủy
                    </button>
                    <button type="button" wire:click="executeOperationalClose" class="rounded-xl bg-amber-600 px-4 py-2 text-xs font-semibold text-white hover:bg-amber-700">
                        Xác Nhận Đóng Vận Hành
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 2: Financial Closing Modal -->
    @if ($showFinCloseModal && $this->activeShipment)
        <div class="fixed inset-0 z-999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 dark:border dark:border-gray-800 space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3 dark:border-gray-800">
                    <h3 class="text-base font-bold text-gray-800 dark:text-white">
                        Khóa Sổ Tài Chính & Chốt Lãi Lỗ (Financial Close)
                    </h3>
                    <button type="button" wire:click="closeFinCloseModal" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                </div>

                <!-- Audit Checks -->
                <div class="rounded-xl p-3.5 text-xs space-y-2 {{ $this->unbilledAudit['is_clean'] ? 'bg-emerald-50 text-emerald-800 dark:bg-emerald-950/30 dark:text-emerald-300' : 'bg-rose-50 text-rose-800 dark:bg-rose-950/30 dark:text-rose-300' }}">
                    <div class="font-bold flex items-center gap-1.5">
                        @if ($this->unbilledAudit['is_clean'])
                            <span>&check; Đạt tiêu chuẩn kiểm toán: Tất cả chi phí và doanh thu đã lên hóa đơn.</span>
                        @else
                            <span>&excl; Cảnh báo kiểm toán chi phí chưa lên hóa đơn:</span>
                        @endif
                    </div>
                    @if (!$this->unbilledAudit['is_clean'])
                        <div class="space-y-0.5 text-[11px]">
                            @if ($this->unbilledAudit['unbilled_rev'] > 0)
                                <p>&bull; Còn {{ $this->unbilledAudit['unbilled_rev'] }} khoản thu (Receivable) chưa xuất hóa đơn khách hàng.</p>
                            @endif
                            @if ($this->unbilledAudit['unbilled_cost'] > 0)
                                <p>&bull; Còn {{ $this->unbilledAudit['unbilled_cost'] }} khoản chi phí (Payable) chưa nhận hóa đơn từ hãng tàu/vendor.</p>
                            @endif
                        </div>
                    @endif
                </div>

                @if (!$this->unbilledAudit['is_clean'])
                    <label class="flex items-center gap-2 text-xs text-gray-700 dark:text-gray-300 cursor-pointer">
                        <input type="checkbox" wire:model="allow_override_unbilled" class="rounded border-gray-300 text-purple-600 focus:ring-purple-500" />
                        <span>Tôi có thẩm quyền Giám đốc/Kế toán trưởng phê duyệt bỏ qua cảnh báo chi phí thiếu.</span>
                    </label>
                @endif

                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/2">
                        <span class="text-gray-400 block text-[10px] font-semibold uppercase">Doanh Thu Chốt (Revenue)</span>
                        <span class="text-sm font-bold font-mono text-gray-800 dark:text-white">{{ number_format($this->activeShipment->totalRevenueLocal(), 0) }} ₫</span>
                    </div>
                    <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/2">
                        <span class="text-gray-400 block text-[10px] font-semibold uppercase">Chi Phí Chốt (Cost)</span>
                        <span class="text-sm font-bold font-mono text-rose-600">{{ number_format($this->activeShipment->totalCostLocal(), 0) }} ₫</span>
                    </div>
                    <div class="col-span-2 rounded-xl bg-gray-50 p-3 dark:bg-white/2 flex justify-between items-center">
                        <div>
                            <span class="text-gray-400 block text-[10px] font-semibold uppercase">Lãi Gộp Khóa Sổ (Gross Profit)</span>
                            <span class="text-base font-bold font-mono text-emerald-600">{{ number_format($this->activeShipment->grossProfitLocal(), 0) }} ₫</span>
                        </div>
                        <span class="text-xs font-bold font-mono bg-emerald-100 text-emerald-800 px-2 py-1 rounded">
                            Margin: {{ $this->activeShipment->profitMarginPercent() }}%
                        </span>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Ghi Chú Khóa Sổ (Closing Notes)</label>
                    <textarea wire:model="closing_notes" rows="2" class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100 dark:border-gray-800">
                    <button type="button" wire:click="closeFinCloseModal" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-800 dark:text-gray-300">
                        Hủy
                    </button>
                    <button type="button" wire:click="executeFinancialClose" class="rounded-xl bg-purple-600 px-4 py-2 text-xs font-semibold text-white hover:bg-purple-700">
                        Khóa Sổ & Chốt Lãi Lỗ
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 3: Reopen Shipment Modal -->
    @if ($showReopenModal && $this->activeShipment)
        <div class="fixed inset-0 z-999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 dark:border dark:border-gray-800 space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3 dark:border-gray-800">
                    <h3 class="text-base font-bold text-gray-800 dark:text-white">
                        Mở Lại Lô Hàng Đã Khóa (Reopen Shipment)
                    </h3>
                    <button type="button" wire:click="closeReopenModal" class="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
                </div>

                <div class="rounded-xl bg-rose-50 p-3 text-xs text-rose-800 dark:bg-rose-950/30 dark:text-rose-300">
                    Việc mở lại lô hàng đã khóa sổ sẽ hủy chốt lãi lỗ và cho phép kế toán / điều hành bổ sung thêm chi phí phát sinh ngoài dự kiến.
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Lý Do Mở Lại (Reopen Reason) *</label>
                    <textarea wire:model="reopen_reason" rows="2" placeholder="Nêu rõ lý do phát sinh chi phí hoặc hóa đơn điều chỉnh..."
                        class="w-full rounded-xl border border-gray-200 bg-transparent p-2 text-xs text-gray-800 dark:border-gray-800 dark:text-white"></textarea>
                    @error('reopen_reason') <span class="text-[10px] text-rose-500">{{ $message }}</span> @enderror
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100 dark:border-gray-800">
                    <button type="button" wire:click="closeReopenModal" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-800 dark:text-gray-300">
                        Hủy
                    </button>
                    <button type="button" wire:click="executeReopen" class="rounded-xl bg-rose-600 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-700">
                        Xác Nhận Mở Lại
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- DRAWER: Job Closing Audit Details -->
    @if ($showDetailDrawer && $this->activeShipment)
        <div class="fixed inset-0 z-999 flex justify-end bg-gray-900/50 backdrop-blur-xs">
            <div class="w-full max-w-xl h-full bg-white dark:bg-gray-900 shadow-2xl p-6 overflow-y-auto space-y-5">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4 dark:border-gray-800">
                    <div>
                        <span class="text-xs font-semibold uppercase text-brand-600">Shipment Audit & Closing Sheet</span>
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">{{ $this->activeShipment->shipment_number }}</h3>
                    </div>
                    <button type="button" wire:click="closeDetailDrawer" class="text-gray-400 hover:text-gray-600 text-xl">&times;</button>
                </div>

                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/2">
                        <span class="text-gray-400 block text-[10px] uppercase font-semibold">Khách Hàng</span>
                        <span class="font-bold text-gray-800 dark:text-white">{{ $this->activeShipment->customer?->legal_name }}</span>
                    </div>

                    <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/2">
                        <span class="text-gray-400 block text-[10px] uppercase font-semibold">Tuyến Vận Tải</span>
                        <span class="font-bold text-gray-800 dark:text-white">{{ $this->activeShipment->origin_code }} &rarr; {{ $this->activeShipment->destination_code }}</span>
                    </div>

                    <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/2">
                        <span class="text-gray-400 block text-[10px] uppercase font-semibold">Trạng Thái Đóng Vận Hành</span>
                        @if ($this->activeShipment->isOperationallyClosed())
                            <span class="font-bold text-emerald-600">ĐÃ ĐÓNG ({{ \Carbon\Carbon::parse($this->activeShipment->operational_closed_at)->format('d/m/Y H:i') }})</span>
                        @else
                            <span class="text-amber-600 font-semibold">CHƯA ĐÓNG</span>
                        @endif
                    </div>

                    <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/2">
                        <span class="text-gray-400 block text-[10px] uppercase font-semibold">Trạng Thái Khóa Sổ Tài Chính</span>
                        @if ($this->activeShipment->isFinanciallyClosed())
                            <span class="font-bold text-purple-600">ĐÃ KHÓA SỔ ({{ \Carbon\Carbon::parse($this->activeShipment->financial_closed_at)->format('d/m/Y H:i') }})</span>
                        @else
                            <span class="text-gray-500 font-semibold">CHƯA KHÓA</span>
                        @endif
                    </div>
                </div>

                <!-- Charges Breakdown -->
                <div class="space-y-2">
                    <span class="text-xs font-semibold text-gray-700 dark:text-gray-300">Khoản Thu Khách Hàng (Receivables):</span>
                    <div class="rounded-xl border border-gray-100 dark:border-gray-800 overflow-hidden text-xs">
                        <table class="w-full">
                            <thead class="bg-gray-50 dark:bg-white/5 border-b border-gray-100 dark:border-gray-800 text-gray-500">
                                <tr>
                                    <th class="p-2 text-start">Khoản Mục</th>
                                    <th class="p-2 text-end">Số Tiền</th>
                                    <th class="p-2 text-center">Hóa Đơn</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                @foreach ($this->activeShipment->receivableCharges as $rc)
                                    <tr>
                                        <td class="p-2">{{ $rc->description }}</td>
                                        <td class="p-2 text-end font-mono font-bold">{{ number_format($rc->amount_local, 0) }} ₫</td>
                                        <td class="p-2 text-center">
                                            @if ($rc->invoice_id)
                                                <span class="rounded bg-emerald-100 text-emerald-800 px-1 py-0.5 text-[10px]">INVOICED</span>
                                            @else
                                                <span class="rounded bg-rose-100 text-rose-800 px-1 py-0.5 text-[10px]">UNBILLED</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="space-y-2">
                    <span class="text-xs font-semibold text-gray-700 dark:text-gray-300">Khoản Chi Phí Hãng Vận Tải / Cảng (Payables):</span>
                    <div class="rounded-xl border border-gray-100 dark:border-gray-800 overflow-hidden text-xs">
                        <table class="w-full">
                            <thead class="bg-gray-50 dark:bg-white/5 border-b border-gray-100 dark:border-gray-800 text-gray-500">
                                <tr>
                                    <th class="p-2 text-start">Khoản Mục</th>
                                    <th class="p-2 text-end">Số Tiền</th>
                                    <th class="p-2 text-center">Hóa Đơn</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                @foreach ($this->activeShipment->payableCharges as $pc)
                                    <tr>
                                        <td class="p-2">{{ $pc->description }}</td>
                                        <td class="p-2 text-end font-mono font-bold text-rose-600">{{ number_format($pc->amount_local, 0) }} ₫</td>
                                        <td class="p-2 text-center">
                                            @if ($pc->invoice_id)
                                                <span class="rounded bg-emerald-100 text-emerald-800 px-1 py-0.5 text-[10px]">BILLED</span>
                                            @else
                                                <span class="rounded bg-rose-100 text-rose-800 px-1 py-0.5 text-[10px]">UNBILLED</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($this->activeShipment->closing_notes)
                    <div class="rounded-xl bg-gray-50 p-3 text-xs dark:bg-white/2">
                        <span class="text-gray-400 block text-[10px] uppercase font-semibold">Lịch Sử & Ghi Chú Đóng Sổ:</span>
                        <pre class="mt-1 font-mono text-[11px] whitespace-pre-wrap text-gray-700 dark:text-gray-300">{{ $this->activeShipment->closing_notes }}</pre>
                    </div>
                @endif

                <div class="flex items-center justify-between gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <button type="button" wire:click="openPrintModal({{ $this->activeShipment->id }})"
                        class="rounded-xl border border-brand-500 bg-brand-50 px-4 py-2 text-xs font-semibold text-brand-700 hover:bg-brand-100 dark:bg-brand-950/30 dark:text-brand-300">
                        In Quyết Toán Lô Hàng
                    </button>
                    <button type="button" wire:click="closeDetailDrawer" class="rounded-xl bg-gray-100 px-4 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-200 dark:bg-white/10 dark:text-white">
                        Đóng
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 4: Printable Job Profitability Statement (Bản Quyết Toán Lãi Lỗ Lô Hàng) -->
    @if ($showPrintModal && $this->activeShipment)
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
                            Print PnL Statement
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
                            <p class="text-xs text-gray-600">Phòng Tài Chính - Kế Toán & Quản Trị Chi Phí Vận Hành (Finance & Controlling)</p>
                            <p class="text-xs text-gray-600">Tầng 8, Pearl Plaza, 561A Điện Biên Phủ, P. 25, Q. Bình Thạnh, TP. Hồ Chí Minh</p>
                        </div>
                        <div class="text-end">
                            <div class="inline-block rounded border border-gray-800 px-3 py-1 font-mono font-bold text-sm bg-gray-100">
                                {{ $this->activeShipment->shipment_number }}
                            </div>
                            <div class="text-xs text-gray-600 mt-1">
                                Ngày Chốt Sổ: {{ $this->activeShipment->financial_closed_at ? \Carbon\Carbon::parse($this->activeShipment->financial_closed_at)->format('d/m/Y') : now()->format('d/m/Y') }}
                            </div>
                        </div>
                    </div>

                    <!-- Title -->
                    <div class="text-center space-y-1">
                        <h1 class="text-lg font-black uppercase tracking-wider">
                            BẢN QUYẾT TOÁN HIỆU QUẢ KINH DOANH LÔ HÀNG (JOB CLOSING P&L)
                        </h1>
                        <p class="text-xs font-semibold uppercase text-gray-700 tracking-wider">
                            FINAL SHIPMENT PROFITABILITY & RECONCILIATION STATEMENT
                        </p>
                    </div>

                    <!-- Job Summary Box -->
                    <div class="grid grid-cols-2 gap-6 rounded-lg border border-gray-300 p-4 text-xs">
                        <div class="space-y-1.5">
                            <div><span class="font-bold">Khách Hàng (Shipper/Client):</span> {{ $this->activeShipment->customer?->legal_name }}</div>
                            <div><span class="font-bold">Hãng Vận Tải (Carrier):</span> {{ $this->activeShipment->carrier?->legal_name ?? 'N/A' }}</div>
                            <div><span class="font-bold">Số Vận Đơn (B/L No):</span> {{ $this->activeShipment->master_bl_no ?: ($this->activeShipment->flight_no ?: '---') }}</div>
                            <div><span class="font-bold">Tàu / Chuyến:</span> {{ $this->activeShipment->vessel_name ? $this->activeShipment->vessel_name . ' / ' . $this->activeShipment->voyage_no : '---' }}</div>
                        </div>
                        <div class="space-y-1.5">
                            <div><span class="font-bold">Cảng Đi &rarr; Cảng Đến:</span> {{ $this->activeShipment->origin_code }} &rarr; {{ $this->activeShipment->destination_code }}</div>
                            <div><span class="font-bold">Phương Thức:</span> {{ $this->activeShipment->transport_mode }} ({{ $this->activeShipment->direction }})</div>
                            <div><span class="font-bold">Người Đóng Vận Hành:</span> {{ $this->activeShipment->operationalCloser?->name ?? 'SYSTEM' }}</div>
                            <div><span class="font-bold">Người Khóa Sổ Kế Toán:</span> {{ $this->activeShipment->financialCloser?->name ?? 'SYSTEM' }}</div>
                        </div>
                    </div>

                    <!-- Financial Summary Table -->
                    <table class="w-full text-xs border border-gray-300">
                        <thead class="bg-gray-100 border-b border-gray-300 font-bold">
                            <tr>
                                <th class="p-2 border-e border-gray-300 text-start">Khoản Mục Doanh Thu & Chi Phí</th>
                                <th class="p-2 border-e border-gray-300 text-center w-24">Loại Tiền</th>
                                <th class="p-2 text-end w-44">Quy Đổi Bản Tệ (VND)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <!-- Revenue items -->
                            <tr class="bg-blue-50/50 font-bold">
                                <td colspan="3" class="p-2 uppercase text-blue-900">A. DOANH THU THU KHÁCH HÀNG (RECEIVABLES):</td>
                            </tr>
                            @foreach ($this->activeShipment->receivableCharges as $rc)
                                <tr>
                                    <td class="p-2 border-e border-gray-300 ps-6">&bull; {{ $rc->description }}</td>
                                    <td class="p-2 border-e border-gray-300 text-center font-mono">{{ $rc->currency?->code ?? 'USD' }}</td>
                                    <td class="p-2 text-end font-mono font-bold">{{ number_format($rc->amount_local, 0) }} ₫</td>
                                </tr>
                            @endforeach
                            <tr class="border-t border-gray-300 bg-gray-50 font-bold">
                                <td colspan="2" class="p-2 border-e border-gray-300 text-end uppercase text-blue-900">TỔNG DOANH THU (TOTAL REVENUE):</td>
                                <td class="p-2 text-end font-mono text-sm text-blue-900">{{ number_format($this->activeShipment->totalRevenueLocal(), 0) }} ₫</td>
                            </tr>

                            <!-- Cost items -->
                            <tr class="bg-rose-50/50 font-bold">
                                <td colspan="3" class="p-2 uppercase text-rose-900">B. CHI PHÍ ĐẦU VÀO VẬN HÀNH (PAYABLE COSTS):</td>
                            </tr>
                            @foreach ($this->activeShipment->payableCharges as $pc)
                                <tr>
                                    <td class="p-2 border-e border-gray-300 ps-6">&bull; {{ $pc->description }}</td>
                                    <td class="p-2 border-e border-gray-300 text-center font-mono">{{ $pc->currency?->code ?? 'USD' }}</td>
                                    <td class="p-2 text-end font-mono font-bold text-rose-700">{{ number_format($pc->amount_local, 0) }} ₫</td>
                                </tr>
                            @endforeach
                            <tr class="border-t border-gray-300 bg-gray-50 font-bold">
                                <td colspan="2" class="p-2 border-e border-gray-300 text-end uppercase text-rose-900">TỔNG CHI PHÍ (TOTAL COSTS):</td>
                                <td class="p-2 text-end font-mono text-sm text-rose-700">{{ number_format($this->activeShipment->totalCostLocal(), 0) }} ₫</td>
                            </tr>
                        </tbody>
                        <tfoot class="border-t-2 border-gray-600 bg-emerald-50 font-bold text-emerald-950">
                            <tr>
                                <td colspan="2" class="p-3 border-e border-gray-300 text-end uppercase text-sm">LÃI GỘP LÔ HÀNG (NET GROSS PROFIT):</td>
                                <td class="p-3 text-end font-mono text-base font-black text-emerald-700">
                                    {{ number_format($this->activeShipment->grossProfitLocal(), 0) }} ₫
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2" class="p-2 border-e border-gray-300 text-end uppercase">TỶ SUẤT LỢI NHUẬN TRÊN DOANH THU (PROFIT MARGIN):</td>
                                <td class="p-2 text-end font-mono font-bold text-emerald-700">
                                    {{ $this->activeShipment->profitMarginPercent() }}%
                                </td>
                            </tr>
                        </tfoot>
                    </table>

                    <!-- Signatures Block -->
                    <div class="grid grid-cols-3 gap-6 pt-10 text-center text-xs">
                        <div class="space-y-12">
                            <span class="font-bold block">NGƯỜI LẬP BẢNG<br><span class="font-normal text-[11px] text-gray-600">(Forwarding Operator)</span></span>
                            <span class="block text-gray-400">....................................</span>
                        </div>
                        <div class="space-y-12">
                            <span class="font-bold block">KẾ TOÁN ĐỐI SOÁT<br><span class="font-normal text-[11px] text-gray-600">(Controlling Accountant)</span></span>
                            <span class="block text-gray-400">....................................</span>
                        </div>
                        <div class="space-y-12">
                            <span class="font-bold block">KẾ TOÁN TRƯỞNG / GIÁM ĐỐC<br><span class="font-normal text-[11px] text-gray-600">(Approved & Locked By)</span></span>
                            <span class="block text-gray-400">....................................</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
