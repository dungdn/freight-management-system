<div class="space-y-6">
    <!-- Feedback Alerts -->
    @if ($feedbackMessage)
        <div class="flex items-center justify-between rounded-xl p-4 border {{ $feedbackType === 'success' ? 'bg-emerald-50 text-emerald-800 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-800' : ($feedbackType === 'warning' ? 'bg-amber-50 text-amber-800 border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-800' : 'bg-rose-50 text-rose-800 border-rose-200 dark:bg-rose-500/10 dark:text-rose-400 dark:border-rose-800') }}">
            <div class="flex items-center gap-3">
                <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span class="text-xs font-semibold">{{ $feedbackMessage }}</span>
            </div>
            <button type="button" wire:click="$set('feedbackMessage', null)" class="text-gray-400 hover:text-gray-600">&times;</button>
        </div>
    @endif

    <!-- 4 High-level Governance KPI Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        <!-- Active Users -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                </div>
                <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">
                    Multi-Branch
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Nhân Sự Đang Hoạt Động</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                        {{ $this->kpis['active_users'] }} <span class="text-sm font-medium text-gray-500">/ {{ $this->kpis['total_users'] }}</span>
                    </h3>
                    <span class="text-xs text-gray-500">Active Accounts</span>
                </div>
            </div>
        </div>

        <!-- RBAC Roles & Permissions -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-purple-50 text-purple-600 dark:bg-purple-500/10 dark:text-purple-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                </div>
                <span class="rounded-full bg-purple-50 px-2.5 py-0.5 text-xs font-semibold text-purple-700 dark:bg-purple-500/10 dark:text-purple-400">
                    Spatie RBAC
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Vai Trò &amp; Phân Quyền</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-purple-600 dark:text-purple-400">
                        {{ $this->kpis['roles_count'] }} <span class="text-sm font-medium text-gray-500">vai trò</span>
                    </h3>
                    <span class="text-xs text-gray-500">{{ $this->kpis['permissions_count'] }} quyền chi tiết</span>
                </div>
            </div>
        </div>

        <!-- Pending Approval Workflows -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                </div>
                <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">
                    Workflow Queue
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Yêu Cầu Chờ Phê Duyệt</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-amber-600 dark:text-amber-400">
                        {{ $this->kpis['pending_approvals'] }} <span class="text-sm font-medium text-gray-500">hồ sơ</span>
                    </h3>
                    <span class="text-xs text-gray-500">Cần xử lý</span>
                </div>
            </div>
        </div>

        <!-- Audit Trail Events -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex items-center justify-between">
                <div class="flex size-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <span class="rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-semibold text-rose-700 dark:bg-rose-500/10 dark:text-rose-400">
                    {{ $this->kpis['critical_audit_count'] }} High-Risk
                </span>
            </div>
            <div class="mt-4">
                <span class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Nhật Ký Kiểm Toán Hệ Thống</span>
                <div class="mt-1 flex items-baseline justify-between">
                    <h3 class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                        {{ $this->kpis['audit_count'] }} <span class="text-sm font-medium text-gray-500">bản ghi</span>
                    </h3>
                    <span class="text-xs text-gray-500">Immutable Log</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Header Action Bar -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3">
        <div class="flex items-center gap-3">
            <div class="flex size-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400 font-bold text-sm">
                SEC
            </div>
            <div>
                <h2 class="text-sm font-bold text-gray-800 dark:text-white">
                    Quản Trị Bảo Mật Doanh Nghiệp, Ma Trận Phân Quyền RBAC, Phê Duyệt &amp; Kiểm Toán
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Quản lý tài khoản nhân sự đa chi nhánh, cấu hình phân quyền theo vai trò Spatie RBAC, duyệt chứng từ vượt hạn mức và truy vết kiểm toán toàn hệ thống.
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" wire:click="openCreateUserModal"
                class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-3.5 py-2 text-xs font-semibold text-white hover:bg-brand-600">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                Thêm Nhân Sự
            </button>
            <button type="button" wire:click="openApprovalModal"
                class="inline-flex items-center gap-2 rounded-xl bg-amber-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-amber-700">
                Tạo Yêu Cầu Duyệt
            </button>
            <button type="button" wire:click="openPrintAudit"
                class="inline-flex items-center gap-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700 dark:text-gray-300 px-3.5 py-2 text-xs font-semibold">
                In Báo Cáo Kiểm Toán
            </button>
        </div>
    </div>

    <!-- Navigation Tab Bar -->
    <div class="flex border-b border-gray-200 dark:border-gray-800 overflow-x-auto">
        <button type="button" wire:click="setTab('USERS')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'USERS' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Nhân Sự &amp; Phạm Vi Chi Nhánh (Users &amp; Branch Scope)
        </button>
        <button type="button" wire:click="setTab('RBAC_MATRIX')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'RBAC_MATRIX' ? 'border-purple-600 text-purple-600 dark:text-purple-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Ma Trận Phân Quyền RBAC (Roles &amp; Permissions)
        </button>
        <button type="button" wire:click="setTab('APPROVALS')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'APPROVALS' ? 'border-amber-600 text-amber-600 dark:text-amber-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Hàng Đợi Phê Duyệt (Approval Workflows)
            @if ($this->kpis['pending_approvals'] > 0)
                <span class="ms-1.5 rounded-full bg-amber-500 px-1.5 py-0.5 text-[10px] font-bold text-white">{{ $this->kpis['pending_approvals'] }}</span>
            @endif
        </button>
        <button type="button" wire:click="setTab('AUDIT_TRAIL')"
            class="border-b-2 py-3 px-5 text-xs font-semibold whitespace-nowrap transition-colors {{ $activeTab === 'AUDIT_TRAIL' ? 'border-emerald-600 text-emerald-600 dark:text-emerald-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            Nhật Ký Kiểm Toán (System Audit Trail)
        </button>
    </div>

    <!-- TAB 1: USERS & MULTI-BRANCH ACCESS -->
    @if ($activeTab === 'USERS')
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
            <div class="p-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                <input type="text" wire:model.live.debounce.300ms="searchKeyword" wire:keydown.enter.prevent="$set('searchKeyword', $event.target.value)" placeholder="Tìm nhân sự theo tên hoặc email..."
                    class="w-full max-w-xs rounded-xl border border-gray-200 bg-white py-2 px-3 text-xs dark:border-gray-800 dark:bg-gray-900 dark:text-white" />
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead class="border-b border-gray-200 bg-gray-50/50 dark:border-gray-800 dark:bg-white/2">
                        <tr>
                            <th class="px-4 py-3 text-start font-semibold">Nhân Sự &amp; Email</th>
                            <th class="px-4 py-3 text-start font-semibold">Vai Trò RBAC (Role)</th>
                            <th class="px-4 py-3 text-start font-semibold">Chi Nhánh Truy Cập (Multi-Branch)</th>
                            <th class="px-4 py-3 text-start font-semibold">Trạng Thái</th>
                            <th class="px-4 py-3 text-end font-semibold">Quản Trị</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($this->usersList as $usr)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-white/2">
                                <td class="px-4 py-3">
                                    <div class="font-bold text-gray-800 dark:text-white">{{ $usr->name }}</div>
                                    <div class="text-[10px] text-gray-500">{{ $usr->email }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    @forelse ($usr->roles as $r)
                                        <span class="inline-flex items-center rounded-full bg-purple-50 px-2.5 py-0.5 text-[10px] font-semibold text-purple-700 dark:bg-purple-500/10 dark:text-purple-300 border border-purple-200 dark:border-purple-800">
                                            {{ $r->name }}
                                        </span>
                                    @empty
                                        <span class="text-gray-400">Chưa gán vai trò</span>
                                    @endforelse
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-1">
                                        @forelse ($usr->branchAccess->where('is_active', true) as $ba)
                                            <span class="rounded bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-blue-700 dark:bg-blue-500/10 dark:text-blue-300">
                                                {{ $ba->branch?->code ?? 'BR-' . $ba->branch_id }}
                                            </span>
                                        @empty
                                            <span class="text-gray-400 text-[10px]">Chưa phân chi nhánh</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $usr->is_active ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400' : 'bg-rose-50 text-rose-700 dark:bg-rose-500/10 dark:text-rose-400' }}">
                                        {{ $usr->is_active ? 'Hoạt Động (Active)' : 'Đã Khóa (Suspended)' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <button type="button" wire:click="openEditUserModal({{ $usr->id }})"
                                        class="rounded-lg bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 px-3 py-1 text-[11px] font-semibold text-gray-700 dark:text-gray-300">
                                        Phân Quyền &amp; Chi Nhánh
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- TAB 2: RBAC PERMISSIONS MATRIX -->
    @if ($activeTab === 'RBAC_MATRIX')
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3 space-y-4">
            <div class="pb-3 border-b border-gray-100 dark:border-gray-800">
                <h3 class="text-sm font-bold text-gray-800 dark:text-white">
                    Ma Trận Phân Quyền Nghiệp Vụ Theo Vai Trò (Interactive Spatie RBAC Matrix)
                </h3>
                <p class="text-xs text-gray-500">
                    Bấm trực tiếp vào ô quyền để cấp hoặc thu hồi quyền tức thì cho từng vai trò. Mọi thay đổi đều được ghi log kiểm toán tự động.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-start text-xs">
                    <thead class="border-b border-gray-200 bg-gray-50/50 dark:border-gray-800 dark:bg-white/2">
                        <tr>
                            <th class="px-4 py-3 text-start font-semibold">Phân Hệ &amp; Quyền Nghiệp Vụ</th>
                            @foreach ($this->rolesList as $role)
                                <th class="px-3 py-3 text-center font-semibold text-purple-700 dark:text-purple-400">{{ $role->name }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($this->permissionCatalog as $groupName => $perms)
                            <tr class="bg-gray-50/80 dark:bg-white/5">
                                <td colspan="{{ count($this->rolesList) + 1 }}" class="px-4 py-2 font-bold text-gray-700 dark:text-gray-200 uppercase text-[11px]">
                                    {{ $groupName }}
                                </td>
                            </tr>
                            @foreach ($perms as $permCode => $permLabel)
                                <tr class="hover:bg-gray-50/40 dark:hover:bg-white/2">
                                    <td class="px-4 py-2.5">
                                        <div class="font-medium text-gray-800 dark:text-white">{{ $permLabel }}</div>
                                        <div class="text-[10px] font-mono text-gray-400">{{ $permCode }}</div>
                                    </td>
                                    @foreach ($this->rolesList as $role)
                                        @php $hasPerm = $role->permissions->contains('name', $permCode); @endphp
                                        <td class="px-3 py-2.5 text-center">
                                            <button type="button" wire:click="togglePermission({{ $role->id }}, '{{ $permCode }}')"
                                                class="inline-flex size-6 items-center justify-center rounded-md border transition-colors {{ $hasPerm ? 'bg-emerald-500 border-emerald-600 text-white' : 'bg-white border-gray-300 text-transparent hover:border-brand-400 dark:bg-gray-800 dark:border-gray-700' }}">
                                                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                            </button>
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- TAB 3: APPROVAL WORKFLOWS QUEUE -->
    @if ($activeTab === 'APPROVALS')
        <div class="space-y-4">
            <div class="flex items-center justify-between rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3">
                <div class="text-xs font-semibold text-gray-700 dark:text-gray-300">
                    Hàng Đợi Phê Duyệt Tập Trung (Báo Giá, Giải Ngân AP, Mở Khóa Sổ Lô Hàng)
                </div>
                <select wire:model.live="filterApprovalStatus"
                    class="rounded-xl border border-gray-200 bg-white py-2 px-3 text-xs dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                    <option value="ALL">Tất cả trạng thái</option>
                    <option value="PENDING">Chờ Phê Duyệt (Pending)</option>
                    <option value="APPROVED">Đã Phê Duyệt (Approved)</option>
                    <option value="REJECTED">Đã Từ Chối (Rejected)</option>
                </select>
            </div>

            <div class="grid grid-cols-1 gap-4">
                @forelse ($this->approvalRequests as $req)
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/3 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div class="space-y-1.5 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-bold text-xs text-brand-600 dark:text-brand-400">{{ $req->request_number }}</span>
                                <span class="rounded bg-gray-100 dark:bg-gray-800 px-2 py-0.5 text-[10px] font-semibold text-gray-700 dark:text-gray-300">{{ $req->type_label }}</span>
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $req->status_badge['class'] }}">{{ $req->status_badge['label'] }}</span>
                                <span class="text-[10px] text-purple-600 dark:text-purple-400 font-semibold">Thẩm quyền: {{ $req->required_role }}</span>
                            </div>
                            <h4 class="text-sm font-bold text-gray-800 dark:text-white">{{ $req->title }}</h4>
                            <p class="text-xs text-gray-600 dark:text-gray-400">{{ $req->justification }}</p>
                            <div class="text-[11px] text-gray-500 flex flex-wrap gap-4 pt-1">
                                <span>Chứng từ: <strong>{{ $req->reference_no ?: 'N/A' }}</strong></span>
                                <span>Giá trị: <strong class="text-gray-800 dark:text-white">{{ number_format((float) $req->amount_local, 0, ',', '.') }} {{ $req->currency_code }}</strong></span>
                                <span>Người trình: {{ $req->requester?->name ?? 'System' }}</span>
                                @if ($req->decided_at)
                                    <span>Xử lý lúc: {{ $req->decided_at->format('d/m/Y H:i') }} ({{ $req->decision_notes }})</span>
                                @endif
                            </div>
                        </div>

                        @if ($req->status === 'PENDING')
                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 lg:w-96">
                                <input type="text" wire:model="decisionNotes.{{ $req->id }}" placeholder="Ghi chú phê duyệt..."
                                    class="flex-1 rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs dark:border-gray-700 dark:bg-gray-800 dark:text-white" />
                                <button type="button" wire:click="approveItem({{ $req->id }})"
                                    class="rounded-xl bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-emerald-700">
                                    Phê Duyệt
                                </button>
                                <button type="button" wire:click="rejectItem({{ $req->id }})"
                                    class="rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-100 dark:bg-rose-500/10 dark:text-rose-300 px-3.5 py-2 text-xs font-semibold">
                                    Từ Chối
                                </button>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="rounded-2xl border border-gray-200 bg-white p-8 text-center text-xs text-gray-500 dark:border-gray-800 dark:bg-white/3">
                        Không có yêu cầu phê duyệt nào phù hợp.
                    </div>
                @endforelse
            </div>
        </div>
    @endif

    <!-- TAB 4: SYSTEM AUDIT TRAIL -->
    @if ($activeTab === 'AUDIT_TRAIL')
        <div class="space-y-4">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/3">
                <input type="text" wire:model.live.debounce.300ms="searchKeyword" wire:keydown.enter.prevent="$set('searchKeyword', $event.target.value)" placeholder="Tìm log theo người dùng, hành động, mã chứng từ..."
                    class="w-full max-w-sm rounded-xl border border-gray-200 bg-white py-2 px-3 text-xs dark:border-gray-800 dark:bg-gray-900 dark:text-white" />

                <div class="flex items-center gap-2">
                    <select wire:model.live="filterAuditModule" class="rounded-xl border border-gray-200 bg-white py-2 px-3 text-xs dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                        <option value="ALL">Tất cả phân hệ</option>
                        <option value="RBAC">RBAC &amp; Users</option>
                        <option value="APPROVAL">Approvals</option>
                        <option value="ACCOUNTING">Accounting</option>
                        <option value="OPERATIONS">Operations</option>
                    </select>
                    <select wire:model.live="filterAuditSeverity" class="rounded-xl border border-gray-200 bg-white py-2 px-3 text-xs dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                        <option value="ALL">Mọi mức độ</option>
                        <option value="INFO">INFO</option>
                        <option value="WARNING">WARNING</option>
                        <option value="CRITICAL">CRITICAL</option>
                    </select>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
                <div class="overflow-x-auto">
                    <table class="w-full text-start text-xs">
                        <thead class="border-b border-gray-200 bg-gray-50/50 dark:border-gray-800 dark:bg-white/2">
                            <tr>
                                <th class="px-4 py-3 text-start font-semibold">Thời Gian</th>
                                <th class="px-4 py-3 text-start font-semibold">Người Thực Hiện</th>
                                <th class="px-4 py-3 text-start font-semibold">Phân Hệ / Hành Động</th>
                                <th class="px-4 py-3 text-start font-semibold">Nội Dung Kiểm Toán</th>
                                <th class="px-4 py-3 text-start font-semibold">Mức Độ</th>
                                <th class="px-4 py-3 text-end font-semibold">Chi Tiết JSON</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($this->auditLogs as $log)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-white/2">
                                    <td class="px-4 py-3 whitespace-nowrap text-gray-500">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                                    <td class="px-4 py-3 font-semibold text-gray-800 dark:text-white">
                                        {{ $log->actor_name }}
                                        <div class="text-[10px] text-gray-400">{{ $log->ip_address }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="rounded bg-gray-100 dark:bg-gray-800 px-1.5 py-0.5 text-[10px] font-bold text-gray-700 dark:text-gray-300">{{ $log->module }}</span>
                                        <div class="font-mono text-[10px] text-brand-600 dark:text-brand-400 mt-0.5">{{ $log->action }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-gray-800 dark:text-white">{{ $log->summary }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-bold {{ $log->severity_badge['class'] }}">
                                            {{ $log->severity_badge['label'] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-end">
                                        <button type="button" wire:click="openAuditDetail({{ $log->id }})"
                                            class="rounded-lg bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 px-2.5 py-1 text-[10px] font-semibold text-gray-700 dark:text-gray-300">
                                            Xem Diff
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Không có bản ghi kiểm toán nào.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($this->auditLogs->hasPages())
                    <div class="border-t border-gray-100 p-4 dark:border-gray-800">{{ $this->auditLogs->links() }}</div>
                @endif
            </div>
        </div>
    @endif

    <!-- MODAL 1: CREATE / EDIT USER & BRANCH SCOPE -->
    @if ($showUserModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                <div class="flex items-center justify-between pb-4 border-b border-gray-100 dark:border-gray-800">
                    <h3 class="text-sm font-bold text-gray-800 dark:text-white">
                        {{ $editingUserId ? 'Cập Nhật Vai Trò & Phạm Vi Chi Nhánh' : 'Thêm Mới Nhân Sự Doanh Nghiệp' }}
                    </h3>
                    <button type="button" wire:click="closeUserModal" class="text-gray-400 hover:text-gray-600">&times;</button>
                </div>

                <div class="mt-4 space-y-3">
                    @if (!$editingUserId)
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Họ Và Tên *</label>
                            <input type="text" wire:model="u_name" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                            @error('u_name') <span class="text-[10px] text-rose-500">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Email Đăng Nhập *</label>
                            <input type="email" wire:model="u_email" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                            @error('u_email') <span class="text-[10px] text-rose-500">{{ $message }}</span> @enderror
                        </div>
                    @else
                        <div class="rounded-xl bg-gray-50 p-3 text-xs dark:bg-white/5">
                            Tài khoản: <strong>{{ $u_name }}</strong> ({{ $u_email }})
                        </div>
                    @endif

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Vai Trò RBAC (Role)</label>
                        <select wire:model="u_role" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                            @foreach ($this->rolesList as $r)
                                <option value="{{ $r->name }}">{{ $r->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Phạm Vi Truy Cập Chi Nhánh (Multi-Branch)</label>
                        <div class="space-y-1.5 rounded-xl border border-gray-200 p-3 dark:border-gray-800">
                            @foreach ($this->branchesList as $br)
                                <label class="flex items-center gap-2 text-xs text-gray-700 dark:text-gray-300 cursor-pointer">
                                    <input type="checkbox" value="{{ $br->id }}" wire:model="u_branch_ids" class="rounded border-gray-300 text-brand-500" />
                                    <span><strong>{{ $br->code }}</strong> — {{ $br->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <label class="flex items-center gap-2 text-xs text-gray-700 dark:text-gray-300 cursor-pointer">
                        <input type="checkbox" wire:model="u_is_active" class="rounded border-gray-300 text-brand-500" />
                        <span>Cho phép tài khoản hoạt động (Active)</span>
                    </label>
                </div>

                <div class="mt-6 flex justify-end gap-2 border-t border-gray-100 pt-4 dark:border-gray-800">
                    <button type="button" wire:click="closeUserModal" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 dark:border-gray-800 dark:text-gray-300">Hủy</button>
                    <button type="button" wire:click="saveUser" class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-600">Lưu Thiết Lập</button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 2: CREATE APPROVAL REQUEST -->
    @if ($showApprovalModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                <div class="flex items-center justify-between pb-4 border-b border-gray-100 dark:border-gray-800">
                    <h3 class="text-sm font-bold text-gray-800 dark:text-white">Tạo Yêu Cầu Trình Phê Duyệt Mới</h3>
                    <button type="button" wire:click="closeApprovalModal" class="text-gray-400 hover:text-gray-600">&times;</button>
                </div>

                <div class="mt-4 space-y-3">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Loại Phê Duyệt</label>
                            <select wire:model="apr_type" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                                <option value="QUOTATION_DISCOUNT">Chiết Khấu Báo Giá</option>
                                <option value="AP_DISBURSEMENT">Giải Ngân Hóa Đơn AP</option>
                                <option value="JOB_REOPEN">Mở Lại Khóa Sổ Lô Hàng</option>
                                <option value="CREDIT_LIMIT_OVERRIDE">Vượt Hạn Mức Công Nợ</option>
                                <option value="JOURNAL_ADJUSTMENT">Điều Chỉnh Sổ Cái GL</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Cấp Thẩm Quyền</label>
                            <select wire:model="apr_required_role" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white">
                                @foreach ($this->rolesList as $r)
                                    <option value="{{ $r->name }}">{{ $r->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Số Chứng Từ Tham Chiếu</label>
                            <input type="text" wire:model="apr_reference" placeholder="vd: QT26-00025" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Giá Trị Liên Quan (VND)</label>
                            <input type="number" step="100000" min="0" wire:model="apr_amount" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Tiêu Đề Đề Xuất *</label>
                        <input type="text" wire:model="apr_title" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Giải Trình Nghiệp Vụ</label>
                        <textarea wire:model="apr_justification" rows="2" class="mt-1 w-full rounded-xl border border-gray-200 p-2 text-xs dark:border-gray-800 dark:bg-gray-800 dark:text-white"></textarea>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-2 border-t border-gray-100 pt-4 dark:border-gray-800">
                    <button type="button" wire:click="closeApprovalModal" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 dark:border-gray-800 dark:text-gray-300">Hủy</button>
                    <button type="button" wire:click="saveApprovalRequest" class="rounded-xl bg-amber-600 px-4 py-2 text-xs font-semibold text-white hover:bg-amber-700">Gửi Trình Duyệt</button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 3: AUDIT LOG JSON DIFF -->
    @if ($showAuditDetailModal && $this->selectedAudit)
        <div class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
            <div class="w-full max-w-2xl rounded-2xl bg-white p-6 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-gray-800">
                    <h3 class="text-sm font-bold text-gray-800 dark:text-white">Chi Tiết Dữ Liệu Kiểm Toán ({{ $this->selectedAudit->action }})</h3>
                    <button type="button" wire:click="closeAuditDetail" class="text-gray-400 hover:text-gray-600">&times;</button>
                </div>
                <div class="mt-4 space-y-3 text-xs">
                    <div><strong>Tóm tắt:</strong> {{ $this->selectedAudit->summary }}</div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-xl bg-gray-50 p-3 dark:bg-gray-800">
                            <div class="font-bold text-gray-500 mb-1">Giá Trị Cũ (Old Values)</div>
                            <pre class="text-[10px] overflow-x-auto">{{ json_encode($this->selectedAudit->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                        </div>
                        <div class="rounded-xl bg-emerald-50/50 p-3 dark:bg-emerald-950/20">
                            <div class="font-bold text-emerald-600 mb-1">Giá Trị Mới (New Values)</div>
                            <pre class="text-[10px] overflow-x-auto">{{ json_encode($this->selectedAudit->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 4: PRINTABLE ENTERPRISE AUDIT & GOVERNANCE REPORT -->
    @if ($showPrintAuditModal)
        <div class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/70 p-4 backdrop-blur-sm">
            <div class="w-full max-w-5xl rounded-2xl bg-white p-8 shadow-2xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800 max-h-[92vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-4 border-b border-gray-200 dark:border-gray-800">
                    <h3 class="text-sm font-bold text-gray-800 dark:text-white">Bản In Báo Cáo Kiểm Toán &amp; Quản Trị Phân Quyền Hệ Thống</h3>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="window.print()" class="rounded-xl bg-brand-500 px-4 py-2 text-xs font-semibold text-white">In Báo Cáo</button>
                        <button type="button" wire:click="closePrintAudit" class="rounded-xl border border-gray-200 px-4 py-2 text-xs font-semibold text-gray-600 dark:border-gray-800 dark:text-gray-300">Đóng</button>
                    </div>
                </div>

                <div class="mt-6 border border-gray-200 p-8 rounded-xl bg-white text-gray-900 space-y-6">
                    <div class="flex justify-between border-b-2 border-gray-800 pb-4">
                        <div>
                            <div class="text-base font-black uppercase">CARGO FMS LOGISTICS VIETNAM CO., LTD</div>
                            <div class="text-xs text-gray-600">Ban Kiểm Soát Nội Bộ &amp; Quản Trị Hệ Thống (Internal Audit &amp; Security)</div>
                        </div>
                        <div class="text-end text-xs">
                            <div class="font-bold">Ngày trích xuất: {{ now()->format('d/m/Y H:i') }}</div>
                            <div>Tổng nhân sự hoạt động: {{ $this->kpis['active_users'] }}</div>
                        </div>
                    </div>

                    <div class="text-center">
                        <h2 class="text-lg font-black uppercase">BÁO CÁO KIỂM TOÁN HỆ THỐNG &amp; PHÊ DUYỆT QUẢN TRỊ</h2>
                        <div class="text-xs font-semibold text-gray-600">OFFICIAL ENTERPRISE GOVERNANCE &amp; SYSTEM AUDIT REPORT</div>
                    </div>

                    <table class="w-full text-xs border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border p-2 text-start">Thời Gian</th>
                                <th class="border p-2 text-start">Người Thực Hiện</th>
                                <th class="border p-2 text-start">Phân Hệ / Hành Động</th>
                                <th class="border p-2 text-start">Nội Dung Ghi Nhận</th>
                                <th class="border p-2 text-center">Mức Độ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($this->auditLogs as $log)
                                <tr>
                                    <td class="border p-2">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="border p-2 font-bold">{{ $log->actor_name }}</td>
                                    <td class="border p-2">{{ $log->module }} / {{ $log->action }}</td>
                                    <td class="border p-2">{{ $log->summary }}</td>
                                    <td class="border p-2 text-center font-bold">{{ $log->severity }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="grid grid-cols-2 gap-4 pt-6 text-center text-xs">
                        <div><div class="font-bold">QUẢN TRỊ HỆ THỐNG (IT SECURITY)</div><div class="h-14"></div><div>(Ký, họ tên)</div></div>
                        <div><div class="font-bold">BAN KIỂM SOÁT / GIÁM ĐỐC</div><div class="h-14"></div><div>(Ký, đóng dấu)</div></div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
