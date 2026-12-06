<div class="space-y-6">
    <!-- Feedback Notifications -->
    @if ($actionMessage)
        <div class="flex items-center justify-between rounded-xl bg-emerald-50 p-4 text-emerald-800 dark:bg-emerald-500/10 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
            <div class="flex items-center gap-3">
                <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span class="text-xs font-semibold">{{ $actionMessage }}</span>
            </div>
            <button type="button" wire:click="$set('actionMessage', null)" class="text-emerald-600 hover:text-emerald-800 dark:hover:text-emerald-300">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
    @endif

    @if ($errorMessage)
        <div class="flex items-center justify-between rounded-xl bg-red-50 p-4 text-red-800 dark:bg-red-500/10 dark:text-red-400 border border-red-200 dark:border-red-800">
            <div class="flex items-center gap-3">
                <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span class="text-xs font-semibold">{{ $errorMessage }}</span>
            </div>
            <button type="button" wire:click="$set('errorMessage', null)" class="text-red-600 hover:text-red-800 dark:hover:text-red-300">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
    @endif

    <!-- 4 KPI Header Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        <!-- Total Manifests -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                </div>
                <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">
                    NSW Gateway
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Tổng Số Bản Khai</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                        {{ \App\Models\CustomsManifest::count() }} <span class="text-xs font-normal text-gray-400">hồ sơ</span>
                    </h3>
                    <span class="text-xs text-gray-500">VNACCS & EDIFACT</span>
                </div>
            </div>
        </div>

        <!-- Pending / Validated -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">
                    Chờ Truyền
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Bản Thảo / Đã Soát Lỗi</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-amber-600 dark:text-amber-400">
                        {{ \App\Models\CustomsManifest::whereIn('status', ['DRAFT', 'VALIDATED'])->count() }}
                    </h3>
                    <span class="text-xs text-gray-500">Ready to Submit</span>
                </div>
            </div>
        </div>

        <!-- Submitted to NSW -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-purple-50 text-purple-600 dark:bg-purple-500/10 dark:text-purple-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-2m-4-1v8m0 0l3-3m-3 3L9 8m-5 5h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 00.707.293h3.172a1 1 0 00.707-.293l2.414-2.414a1 1 0 01.707-.293H20" /></svg>
                </div>
                <span class="rounded-full bg-purple-50 px-2.5 py-0.5 text-xs font-semibold text-purple-700 dark:bg-purple-500/10 dark:text-purple-400">
                    Đã Nộp Một Cửa
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Chờ Hải Quan Phản Hồi</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-purple-600 dark:text-purple-400">
                        {{ \App\Models\CustomsManifest::where('status', 'SUBMITTED')->count() }}
                    </h3>
                    <span class="text-xs text-gray-500">NSW Pending</span>
                </div>
            </div>
        </div>

        <!-- Cleared / Accepted -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                    Đã Thông Quan
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Bản Khai Được Chấp Nhận</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                        {{ \App\Models\CustomsManifest::where('status', 'ACCEPTED')->count() }}
                    </h3>
                    <span class="text-xs text-gray-500">Manifest Cleared</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Action Bar -->
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <!-- Search & Filters -->
            <div class="flex flex-1 flex-wrap items-center gap-3">
                <div class="relative min-w-[260px]">
                    <span class="absolute inset-y-0 start-0 flex items-center ps-3 text-gray-400">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </span>
                    <input type="text" wire:model.live.debounce.300ms="searchKeyword" wire:keydown.enter.prevent="$set('searchKeyword', $event.target.value)"
                        placeholder="Tìm số tờ khai, mã NSW, tàu/chuyến, số B/L..."
                        class="w-full rounded-lg border border-gray-300 bg-white ps-9 pe-3 py-1.5 text-xs text-gray-700 placeholder-gray-400 shadow-xs focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200" />
                </div>

                <div class="flex items-center gap-1 overflow-x-auto rounded-lg border border-gray-200 p-1 dark:border-gray-700">
                    @foreach (['ALL' => 'Tất cả', 'DRAFT' => 'Bản thảo', 'VALIDATED' => 'Đã soát lỗi', 'SUBMITTED' => 'Đã nộp NSW', 'ACCEPTED' => 'Đã duyệt'] as $val => $lbl)
                        <button type="button" wire:click="filterStatus('{{ $val }}')"
                            class="rounded-md px-2.5 py-1 text-xs font-semibold whitespace-nowrap transition-colors {{ $selectedStatus === $val ? 'bg-brand-500 text-white' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-800' }}">
                            {{ $lbl }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Action Button -->
            <button type="button" wire:click="openCreateModal"
                class="inline-flex items-center gap-1.5 rounded-lg bg-brand-500 px-3.5 py-2 text-xs font-semibold text-white shadow-xs hover:bg-brand-600 transition">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                <span>Tạo Bản Khai E-Manifest Mới</span>
            </button>
        </div>
    </div>

    <!-- Main Manifest Table -->
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start text-xs">
                <thead class="border-b border-gray-200 bg-gray-50 text-gray-600 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400">
                    <tr>
                        <th class="p-3 text-start">Mã Tờ Khai</th>
                        <th class="p-3 text-start">Lô Hàng & Vận Đơn</th>
                        <th class="p-3 text-start">Phương Tiện / Chuyến</th>
                        <th class="p-3 text-start">Tuyến Vận Tải (POL → POD)</th>
                        <th class="p-3 text-center">Sản Lượng</th>
                        <th class="p-3 text-center">Trạng Thái NSW</th>
                        <th class="p-3 text-end">Thao Tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($this->manifests as $m)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/40">
                            <td class="p-3">
                                <div class="font-bold text-brand-600 dark:text-brand-400">{{ $m->manifest_ref_no }}</div>
                                <div class="text-[10px] text-gray-400">
                                    Chi cục: <span class="font-mono font-semibold text-gray-600 dark:text-gray-300">{{ $m->customs_sub_department_code }}</span>
                                </div>
                                @if ($m->nsw_declaration_id)
                                    <div class="mt-0.5 font-mono text-[10px] text-purple-600 dark:text-purple-400">
                                        NSW: {{ $m->nsw_declaration_id }}
                                    </div>
                                @endif
                            </td>
                            <td class="p-3">
                                <div class="font-semibold text-gray-800 dark:text-white/90">
                                    {{ $m->shipment ? $m->shipment->shipment_number : 'N/A' }}
                                </div>
                                <div class="text-[11px] text-gray-500">
                                    MBL: <span class="font-mono font-bold">{{ $m->shipment ? ($m->shipment->master_bl_no ?: 'Chưa có') : 'N/A' }}</span>
                                </div>
                                <div class="text-[10px] text-gray-400">
                                    {{ $m->shipment && $m->shipment->customer ? $m->shipment->customer->display_name : 'Unknown Customer' }}
                                </div>
                            </td>
                            <td class="p-3">
                                @if ($m->declaration_type === 'VNACCS_AIR')
                                    <div class="font-semibold text-gray-800 dark:text-white/90">Bay: {{ $m->flight_no }}</div>
                                    <div class="text-[10px] text-gray-400">Hãng: {{ $m->carrier_code }}</div>
                                @else
                                    <div class="font-semibold text-gray-800 dark:text-white/90">{{ $m->vessel_name }}</div>
                                    <div class="text-[10px] text-gray-400">Chuyến: {{ $m->voyage_no }} · CallSign: {{ $m->call_sign }}</div>
                                @endif
                            </td>
                            <td class="p-3">
                                <div class="font-medium text-gray-800 dark:text-gray-200">
                                    {{ $m->port_of_loading }} → {{ $m->port_of_discharge }}
                                </div>
                                <div class="text-[10px] text-gray-400">
                                    Khởi hành: {{ $m->departure_date ? $m->departure_date->format('d/m/Y') : 'N/A' }}
                                </div>
                            </td>
                            <td class="p-3 text-center">
                                <div class="font-semibold">{{ $m->total_packages }} kiện</div>
                                <div class="text-[10px] text-gray-500">{{ number_format($m->total_gross_weight_kg) }} kg · {{ $m->total_containers }} cont</div>
                            </td>
                            <td class="p-3 text-center">
                                @if ($m->status === 'ACCEPTED')
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                                        ĐÃ DUYỆT
                                    </span>
                                @elseif ($m->status === 'SUBMITTED')
                                    <span class="inline-flex rounded-full bg-purple-50 px-2.5 py-0.5 text-[11px] font-bold text-purple-700 dark:bg-purple-500/10 dark:text-purple-400">
                                        ĐÃ NỘP NSW
                                    </span>
                                @elseif ($m->status === 'VALIDATED')
                                    <span class="inline-flex rounded-full bg-blue-50 px-2.5 py-0.5 text-[11px] font-bold text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">
                                        ĐÃ SOÁT LỖI
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-gray-100 px-2.5 py-0.5 text-[11px] font-bold text-gray-600 dark:bg-gray-800 dark:text-gray-400">
                                        BẢN THẢO
                                    </span>
                                @endif
                            </td>
                            <td class="p-3 text-end">
                                <div class="flex items-center justify-end gap-1.5">
                                    @if ($m->status === 'DRAFT')
                                        <button type="button" wire:click="validateDeclaration({{ $m->id }})"
                                            title="Kiểm tra tính hợp lệ của tờ khai"
                                            class="rounded-md border border-blue-300 bg-blue-50 px-2 py-1 text-[11px] font-semibold text-blue-700 hover:bg-blue-100 dark:border-blue-700 dark:bg-blue-900/20 dark:text-blue-400">
                                            Soát Lỗi
                                        </button>
                                    @endif

                                    @if (in_array($m->status, ['DRAFT', 'VALIDATED']))
                                        <button type="button" wire:click="submitToNsw({{ $m->id }})"
                                            title="Nộp bản khai lên Một Cửa Quốc Gia"
                                            class="rounded-md bg-purple-600 px-2 py-1 text-[11px] font-semibold text-white hover:bg-purple-700">
                                            Nộp NSW
                                        </button>
                                    @endif

                                    @if ($m->status === 'SUBMITTED')
                                        <button type="button" wire:click="approveCustoms({{ $m->id }})"
                                            title="Ghi nhận hải quan chấp nhận thông quan"
                                            class="rounded-md bg-emerald-600 px-2 py-1 text-[11px] font-semibold text-white hover:bg-emerald-700">
                                            Duyệt HQ
                                        </button>
                                    @endif

                                    <button type="button" wire:click="downloadXml({{ $m->id }})"
                                        title="Tải tệp XML VNACCS"
                                        class="rounded-md border border-gray-300 bg-white p-1 text-gray-600 hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                                    </button>

                                    <button type="button" wire:click="openDetail({{ $m->id }})"
                                        title="Xem chi tiết bản khai"
                                        class="rounded-md border border-gray-300 bg-white p-1 text-gray-600 hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                    </button>

                                    <button type="button" wire:click="openPrint({{ $m->id }})"
                                        title="In bản khai E-Manifest"
                                        class="rounded-md bg-brand-500 p-1 text-white hover:bg-brand-600">
                                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H9v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6 text-center text-xs text-gray-400">
                                Chưa có bản khai E-Manifest nào. Nhấn "Tạo Bản Khai E-Manifest Mới" để bắt đầu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $this->manifests->links() }}
        </div>
    </div>

    <!-- CREATE MANIFEST MODAL -->
    @if ($showCreateModal)
        <div class="fixed inset-0 z-999 flex items-center justify-center overflow-y-auto bg-black/60 p-4 backdrop-blur-xs">
            <div class="relative w-full max-w-2xl rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 border dark:border-gray-800">
                <div class="flex items-center justify-between border-b pb-3 dark:border-gray-800">
                    <h3 class="text-base font-bold text-gray-800 dark:text-white">
                        Khởi Tạo Tờ Khai E-Manifest Hải Quan Mới
                    </h3>
                    <button type="button" wire:click="closeCreateModal" class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <div class="mt-4 space-y-4 text-xs">
                    <div>
                        <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">
                            Chọn Lô Hàng Khai Báo (Shipment / Job) <span class="text-red-500">*</span>
                        </label>
                        <select wire:model.live="selectedShipmentId"
                            class="w-full rounded-lg border border-gray-300 bg-white p-2 text-xs font-medium dark:border-gray-700 dark:bg-gray-800">
                            <option value="">-- Chọn một lô hàng có Master B/L --</option>
                            @foreach ($this->eligibleShipments as $s)
                                <option value="{{ $s->id }}">
                                    {{ $s->shipment_number }} | MBL: {{ $s->master_bl_no }} | {{ $s->customer ? $s->customer->display_name : 'No Customer' }} ({{ $s->transport_mode }})
                                </option>
                            @endforeach
                        </select>
                        @error('selectedShipmentId') <span class="text-red-500 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Chi Cục Hải Quan Tiếp Nhận</label>
                            <select wire:model="newCustomsSubDept"
                                class="w-full rounded-lg border border-gray-300 bg-white p-2 text-xs font-medium dark:border-gray-700 dark:bg-gray-800">
                                <option value="02CI">02CI - Chi cục Hải quan KV1 (Cảng Cát Lái - TP.HCM)</option>
                                <option value="02K1">02K1 - Chi cục Hải quan KV2 (Cảng Cái Mép - BRVT)</option>
                                <option value="01B1">01B1 - Chi cục Hải quan Sân bay Quốc tế Nội Bài (Hà Nội)</option>
                                <option value="02B1">02B1 - Chi cục Hải quan Sân bay Tân Sơn Nhất (TP.HCM)</option>
                                <option value="03EE">03EE - Chi cục Hải quan Cảng Hải Phòng KV3</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Tên Tàu Vận Chuyển (Vessel Name)</label>
                            <input type="text" wire:model="newVesselName" placeholder="e.g. EVER APEX"
                                class="w-full rounded-lg border border-gray-300 bg-white p-2 text-xs dark:border-gray-700 dark:bg-gray-800" />
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Số Chuyến (Voyage No)</label>
                            <input type="text" wire:model="newVoyageNo" placeholder="e.g. 0241W"
                                class="w-full rounded-lg border border-gray-300 bg-white p-2 text-xs dark:border-gray-700 dark:bg-gray-800" />
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Hô Hiệu (Call Sign)</label>
                            <input type="text" wire:model="newCallSign"
                                class="w-full rounded-lg border border-gray-300 bg-white p-2 text-xs dark:border-gray-700 dark:bg-gray-800" />
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Số IMO</label>
                            <input type="text" wire:model="newImoNumber"
                                class="w-full rounded-lg border border-gray-300 bg-white p-2 text-xs dark:border-gray-700 dark:bg-gray-800" />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Cảng Xếp Hàng (POL)</label>
                            <input type="text" wire:model="newPol" placeholder="VNSGN"
                                class="w-full rounded-lg border border-gray-300 bg-white p-2 text-xs dark:border-gray-700 dark:bg-gray-800" />
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 dark:text-gray-300 mb-1">Cảng Dỡ Hàng (POD)</label>
                            <input type="text" wire:model="newPod" placeholder="USLAX"
                                class="w-full rounded-lg border border-gray-300 bg-white p-2 text-xs dark:border-gray-700 dark:bg-gray-800" />
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-2 border-t pt-4 dark:border-gray-800">
                    <button type="button" wire:click="closeCreateModal"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
                        Hủy
                    </button>
                    <button type="button" wire:click="createManifest"
                        class="rounded-lg bg-brand-500 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-600">
                        Khởi Tạo Tờ Khai E-Manifest
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- DETAIL DRAWER -->
    @if ($showDetailDrawer && $this->selectedManifest)
        @php $man = $this->selectedManifest; @endphp
        <div class="fixed inset-0 z-999 flex justify-end bg-black/50 backdrop-blur-xs">
            <div class="w-full max-w-xl bg-white p-6 shadow-2xl dark:bg-gray-900 border-s dark:border-gray-800 overflow-y-auto space-y-5">
                <div class="flex items-center justify-between border-b pb-3 dark:border-gray-800">
                    <div>
                        <h3 class="text-base font-bold text-gray-800 dark:text-white">
                            Chi Tiết Tờ Khai E-Manifest: {{ $man->manifest_ref_no }}
                        </h3>
                        <p class="text-xs text-gray-500">Mã tiếp nhận NSW: {{ $man->nsw_declaration_id ?: 'Chưa nộp' }}</p>
                    </div>
                    <button type="button" wire:click="closeDetail" class="rounded-lg p-1 text-gray-400 hover:bg-gray-100">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <!-- Conveyance & Cargo Info -->
                <div class="grid grid-cols-2 gap-3 text-xs bg-gray-50 dark:bg-gray-800/40 p-4 rounded-xl border">
                    <div>
                        <span class="text-gray-500">Loại tờ khai:</span>
                        <div class="font-bold text-gray-800 dark:text-white">{{ $man->declaration_type }}</div>
                    </div>
                    <div>
                        <span class="text-gray-500">Chi cục tiếp nhận:</span>
                        <div class="font-bold text-gray-800 dark:text-white">{{ $man->customs_sub_department_code }}</div>
                    </div>
                    <div>
                        <span class="text-gray-500">Tàu / Chuyến:</span>
                        <div class="font-semibold">{{ $man->vessel_name }} ({{ $man->voyage_no }})</div>
                    </div>
                    <div>
                        <span class="text-gray-500">Hành trình:</span>
                        <div class="font-semibold">{{ $man->port_of_loading }} → {{ $man->port_of_discharge }}</div>
                    </div>
                    <div>
                        <span class="text-gray-500">Tổng kiện & Trọng lượng:</span>
                        <div class="font-semibold">{{ $man->total_packages }} kiện | {{ number_format($man->total_gross_weight_kg) }} kg</div>
                    </div>
                    <div>
                        <span class="text-gray-500">Số container:</span>
                        <div class="font-semibold">{{ $man->total_containers }} containers</div>
                    </div>
                </div>

                <!-- Customs Feedback -->
                @if ($man->customs_feedback)
                    <div class="rounded-xl bg-purple-50 p-4 text-xs dark:bg-purple-500/10 border border-purple-200 dark:border-purple-800">
                        <div class="font-bold text-purple-800 dark:text-purple-300">Phản Hồi Từ Cổng Một Cửa Quốc Gia (NSW):</div>
                        <div class="mt-1 text-purple-700 dark:text-purple-400">{{ $man->customs_feedback }}</div>
                    </div>
                @endif

                <!-- Raw XML View -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300">
                            Nội Dung Bản Khai VNACCS XML
                        </span>
                        <div class="flex items-center gap-2">
                            <button type="button" wire:click="downloadXml({{ $man->id }})"
                                class="text-xs font-semibold text-brand-600 hover:underline">
                                Tải XML
                            </button>
                            <button type="button" wire:click="downloadEdi({{ $man->id }})"
                                class="text-xs font-semibold text-purple-600 hover:underline">
                                Tải EDIFACT
                            </button>
                        </div>
                    </div>
                    <pre class="max-h-60 overflow-y-auto rounded-lg bg-gray-900 p-3 text-[11px] font-mono text-emerald-400 leading-relaxed">{{ $man->submission_xml }}</pre>
                </div>
            </div>
        </div>
    @endif

    <!-- PRINT OFFICIAL CUSTOMS MANIFEST MODAL -->
    @if ($showPrintModal && $this->selectedManifest)
        @php $man = $this->selectedManifest; @endphp
        <div class="fixed inset-0 z-9999 flex items-center justify-center overflow-y-auto bg-black/60 p-4 backdrop-blur-xs">
            <div class="relative w-full max-w-4xl rounded-2xl bg-white p-8 shadow-2xl dark:bg-gray-900 border dark:border-gray-800">
                <div class="flex items-center justify-between border-b pb-4 dark:border-gray-800">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">
                            Bản In Bản Khai Hàng Hóa Điện Tử E-Manifest Hải Quan
                        </h3>
                        <p class="text-xs text-gray-500">Mẫu khai báo tiếp nhận Cổng Thông Tin Một Cửa Quốc Gia (NSW)</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="window.print()"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-brand-500 px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-600">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H9v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                            In Ngay (Print)
                        </button>
                        <button type="button" wire:click="closePrint"
                            class="rounded-lg p-1 text-gray-400 hover:bg-gray-100">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>
                </div>

                <!-- Printable Manifest Body -->
                <div class="mt-6 space-y-6 text-xs text-gray-800 dark:text-gray-100 font-sans" id="printable-customs-manifest">
                    <div class="text-center space-y-1">
                        <div class="font-bold uppercase tracking-wider text-sm">CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</div>
                        <div class="font-medium italic text-[11px]">Độc lập - Tự do - Hạnh phúc</div>
                        <div class="pt-2 text-base font-black uppercase tracking-wide">
                            BẢN KHAI HÀNG HÓA VẬN TẢI ĐIỆN TỬ (CARGO E-MANIFEST)
                        </div>
                        <div class="text-[11px] text-gray-500 italic">
                            (Áp dụng nộp Cổng thông tin một cửa quốc gia - Tổng cục Hải quan Việt Nam)
                        </div>
                    </div>

                    <!-- Header Details Grid -->
                    <div class="grid grid-cols-2 gap-4 border p-4 rounded-xl bg-gray-50 dark:bg-gray-800/40">
                        <div>
                            <div><strong>Số Bản Khai Nội Bộ:</strong> {{ $man->manifest_ref_no }}</div>
                            <div><strong>Số Tiếp Nhận NSW:</strong> <span class="font-mono font-bold">{{ $man->nsw_declaration_id ?: 'CHƯA TRUYỀN' }}</span></div>
                            <div><strong>Chi Cục Hải Quan:</strong> {{ $man->customs_sub_department_code }}</div>
                            <div><strong>Phương Thức:</strong> {{ $man->declaration_type }}</div>
                        </div>
                        <div>
                            <div><strong>Tên Tàu / Số Chuyến:</strong> {{ $man->vessel_name }} ({{ $man->voyage_no }})</div>
                            <div><strong>Hô Hiệu / Số IMO:</strong> {{ $man->call_sign }} / {{ $man->imo_number }}</div>
                            <div><strong>Hành Trình:</strong> {{ $man->port_of_loading }} → {{ $man->port_of_discharge }}</div>
                            <div><strong>Ngày Đến Dự Kiến (ETA):</strong> {{ $man->arrival_date ? $man->arrival_date->format('d/m/Y') : 'N/A' }}</div>
                        </div>
                    </div>

                    <!-- Bills of Lading Items Table -->
                    <div>
                        <h4 class="font-bold uppercase text-[11px] mb-2 text-gray-700 dark:text-gray-300">
                            Danh Sách Vận Đơn Vận Tải (Bills of Lading List)
                        </h4>
                        <table class="w-full border border-collapse text-start">
                            <thead class="bg-gray-100 dark:bg-gray-800 border-b">
                                <tr>
                                    <th class="border p-2 text-start">Master B/L</th>
                                    <th class="border p-2 text-start">House B/L</th>
                                    <th class="border p-2 text-start">Người Nhận Hàng (Consignee)</th>
                                    <th class="border p-2 text-center">Số Kiện</th>
                                    <th class="border p-2 text-end">Trọng Lượng (KGS)</th>
                                    <th class="border p-2 text-start">Mô Tả Hàng Hóa</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="border p-2 font-mono font-bold">{{ $man->shipment ? $man->shipment->master_bl_no : 'N/A' }}</td>
                                    <td class="border p-2 font-mono">{{ $man->shipment ? $man->shipment->house_bl_no : 'N/A' }}</td>
                                    <td class="border p-2">
                                        <div class="font-semibold">{{ $man->shipment && $man->shipment->customer ? $man->shipment->customer->display_name : 'CONSIGNEE CO LTD' }}</div>
                                        <div class="text-[10px] text-gray-500">MST: {{ $man->shipment && $man->shipment->customer ? ($man->shipment->customer->tax_id ?: '0312345678') : '0312345678' }}</div>
                                    </td>
                                    <td class="border p-2 text-center">{{ $man->total_packages }} CTN</td>
                                    <td class="border p-2 text-end font-semibold">{{ number_format($man->total_gross_weight_kg) }}</td>
                                    <td class="border p-2">COMMERCIAL MERCHANDISE - GENERAL CARGO</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Container List -->
                    @if ($man->shipment && $man->shipment->cargoItems)
                        <div>
                            <h4 class="font-bold uppercase text-[11px] mb-2 text-gray-700 dark:text-gray-300">
                                Danh Sách Container & Số Chì (Container & Seal List)
                            </h4>
                            <table class="w-full border border-collapse text-start">
                                <thead class="bg-gray-100 dark:bg-gray-800 border-b">
                                    <tr>
                                        <th class="border p-2 text-start">Số Container</th>
                                        <th class="border p-2 text-start">Số Chì (Seal No)</th>
                                        <th class="border p-2 text-center">Loại Vỏ</th>
                                        <th class="border p-2 text-end">Trọng Lượng (KGS)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($man->shipment->cargoItems as $item)
                                        @if ($item->container_number)
                                            <tr>
                                                <td class="border p-2 font-mono font-bold">{{ $item->container_number }}</td>
                                                <td class="border p-2 font-mono">{{ $item->seal_number ?: 'VN-ML01' }}</td>
                                                <td class="border p-2 text-center">40HC</td>
                                                <td class="border p-2 text-end">{{ number_format($item->gross_weight_kg) }}</td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <!-- Signatures -->
                    <div class="grid grid-cols-2 gap-6 pt-6 text-center">
                        <div>
                            <div class="font-bold uppercase">Người Khai Báo Hải Quan (Forwarder)</div>
                            <div class="text-[10px] text-gray-400 italic">(Ký, ghi rõ họ tên và đóng dấu)</div>
                            <div class="mt-14 font-semibold">{{ auth()->user()->name ?? 'Specialist' }}</div>
                        </div>
                        <div>
                            <div class="font-bold uppercase">Xác Nhận Của Cơ Quan Hải Quan</div>
                            <div class="text-[10px] text-gray-400 italic">(Tiếp nhận qua Cổng Một Cửa Quốc Gia)</div>
                            <div class="mt-14 font-semibold text-emerald-600">
                                {{ $man->status === 'ACCEPTED' ? 'ĐÃ PHÊ DUYỆT THÔNG QUAN' : 'ĐÃ TIẾP NHẬN HỒ SƠ' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
