<?php

namespace App\Services\System;

use App\Models\ApprovalRequest;
use App\Models\Branch;
use App\Models\SystemAuditLog;
use App\Models\User;
use App\Models\UserBranchAccess;
use App\Models\UserCompanyAccess;
use App\Services\Sequence\NumberingSequenceService;
use App\Support\Tenancy\TenantContext;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class EnterpriseGovernanceService
{
    public const PERMISSION_CATALOG = [
        'Sales & Commercial' => [
            'sales.quotations.manage' => 'Tạo & quản lý báo giá vận tải',
            'sales.quotations.approve' => 'Phê duyệt báo giá vượt chiết khấu',
            'sales.tariffs.manage' => 'Quản trị biểu cước & phụ phí',
        ],
        'Freight Operations' => [
            'ops.shipments.manage' => 'Điều hành lô hàng (Ocean / Air / Road)',
            'ops.bookings.confirm' => 'Xác nhận đặt chỗ hãng tàu (CRO)',
            'ops.schedules.manage' => 'Quản trị lịch tàu & cảnh báo trễ',
            'ops.job.reopen' => 'Mở lại khóa sổ lô hàng (Job Reopen)',
        ],
        'Documentation & WMS' => [
            'docs.bl.issue' => 'Phát hành vận đơn HBL / MBL & Telex',
            'docs.do.release' => 'Phát hành D/O & mã giải phóng e-DO',
            'docs.customs.transmit' => 'Truyền E-Manifest Hải quan VNACCS',
            'wms.cfs.manage' => 'Quản trị kho CFS & đóng ghép Cont',
        ],
        'Finance & Accounting' => [
            'finance.invoices.issue' => 'Phát hành hóa đơn VAT & Debit/Credit Note',
            'finance.payables.approve' => 'Duyệt chi trả hóa đơn hãng tàu (AP)',
            'finance.gl.post' => 'Ghi sổ cái & đảo bút toán (GL)',
            'finance.periods.close' => 'Khóa sổ kỳ kế toán tài chính',
            'finance.statements.view' => 'Xem BCTC (B01/B02-DN) & Thuế GTGT',
        ],
        'Enterprise Governance' => [
            'system.rbac.manage' => 'Quản trị người dùng, vai trò & phân quyền',
            'system.audit.view' => 'Truy xuất nhật ký kiểm toán hệ thống',
        ],
    ];

    public function __construct(
        protected NumberingSequenceService $sequenceService
    ) {}

    /**
     * Seed granular Spatie RBAC permissions, map defaults to roles,
     * and seed baseline approval workflows & audit logs.
     */
    public function seedGovernanceBaseline(?int $companyId = null, ?int $branchId = null): void
    {
        $companyId = $companyId ?? (TenantContext::getCompanyId() ?: 1);
        $branchId = $branchId ?? (TenantContext::getBranchId() ?: 3);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        setPermissionsTeamId($companyId);

        // 1. Ensure all permissions exist
        $allPermNames = [];
        foreach (self::PERMISSION_CATALOG as $group => $perms) {
            foreach ($perms as $permName => $label) {
                $allPermNames[] = $permName;
                Permission::firstOrCreate([
                    'name' => $permName,
                    'guard_name' => 'web',
                ]);
            }
        }

        // 2. Ensure standard roles exist for this company & assign default permissions if empty
        $roleMatrix = [
            'Super Admin' => $allPermNames,
            'Operations Manager' => [
                'ops.shipments.manage', 'ops.bookings.confirm', 'ops.schedules.manage', 'ops.job.reopen',
                'docs.bl.issue', 'docs.do.release', 'docs.customs.transmit', 'wms.cfs.manage', 'system.audit.view',
            ],
            'Sales Executive' => [
                'sales.quotations.manage', 'sales.tariffs.manage', 'ops.schedules.manage',
            ],
            'Documentation Specialist' => [
                'docs.bl.issue', 'docs.do.release', 'docs.customs.transmit', 'ops.shipments.manage',
            ],
            'Accountant' => [
                'finance.invoices.issue', 'finance.payables.approve', 'finance.gl.post',
                'finance.periods.close', 'finance.statements.view', 'system.audit.view',
            ],
        ];

        foreach ($roleMatrix as $roleName => $defaultPerms) {
            $role = Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
                'company_id' => $companyId,
            ]);

            if ($role->permissions()->count() === 0) {
                $role->syncPermissions($defaultPerms);
            }
        }

        // 3. Seed baseline Approval Requests if none exist
        if (ApprovalRequest::withoutGlobalScopes()->where('company_id', $companyId)->count() === 0) {
            $admin = User::where('email', 'admin@cargofms.com')->first() ?? User::first();
            $sales = User::where('email', 'sales@cargofms.com')->first() ?? $admin;

            $this->createApprovalRequest([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'request_type' => 'QUOTATION_DISCOUNT',
                'subject_type' => 'Quotation',
                'reference_no' => 'QT26-00018',
                'title' => 'Đề xuất phê duyệt giá ưu đãi tuyến VNSGN-USLAX (-12% so với biểu cước)',
                'justification' => 'Khách hàng cam kết sản lượng 25x40HC/tháng trong Q1/2027, cần áp dụng giá cước cạnh tranh.',
                'amount_local' => 185000000,
                'currency_code' => 'VND',
                'required_role' => 'Super Admin',
                'requested_by' => $sales?->id,
            ]);

            $this->createApprovalRequest([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'request_type' => 'AP_DISBURSEMENT',
                'subject_type' => 'Invoice',
                'reference_no' => 'BILL26-00042',
                'title' => 'Phê duyệt giải ngân Ủy Nhiệm Chi thanh toán cước hãng tàu ONE Line',
                'justification' => 'Hóa đơn cước biển đã khớp 3 chiều (3-way match) với chi phí lô hàng SH26-000012, đến hạn giải phóng B/L.',
                'amount_local' => 248000000,
                'currency_code' => 'VND',
                'required_role' => 'Accountant',
                'requested_by' => $admin?->id,
            ]);

            $approvedReq = $this->createApprovalRequest([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'request_type' => 'JOB_REOPEN',
                'subject_type' => 'Shipment',
                'reference_no' => 'SH26-000005',
                'title' => 'Yêu cầu mở lại khóa sổ tài chính lô hàng để bổ sung phụ phí DEM phát sinh',
                'justification' => 'Hãng tàu xuất bổ sung hóa đơn phạt lưu bãi 2 ngày tại cảng Cát Lái sau khi đã đóng sổ job.',
                'amount_local' => 14200000,
                'currency_code' => 'VND',
                'required_role' => 'Operations Manager',
                'requested_by' => $sales?->id,
            ]);
            $this->approveRequest($approvedReq, 'Đã xác minh chứng từ cảng, chấp thuận mở lại để hạch toán bổ sung.');
        }

        // 4. Ensure baseline audit log exists
        if (SystemAuditLog::withoutGlobalScopes()->where('company_id', $companyId)->count() === 0) {
            $this->recordAuditLog(
                module: 'RBAC',
                action: 'GOVERNANCE_INITIALIZED',
                summary: 'Khởi tạo ma trận phân quyền RBAC chuẩn doanh nghiệp (5 vai trò, 18 quyền nghiệp vụ) & hệ thống kiểm toán.',
                severity: 'INFO',
                companyId: $companyId,
                branchId: $branchId
            );
        }
    }

    /**
     * Create a new enterprise user with Company Access, Multi-Branch Scope, and Spatie Role.
     */
    public function createUserWithAccess(array $data): User
    {
        $companyId = $data['company_id'] ?? (TenantContext::getCompanyId() ?: 1);
        $branchIds = $data['branch_ids'] ?? [];
        $roleName = $data['role_name'] ?? 'Operations Manager';

        setPermissionsTeamId($companyId);

        return DB::transaction(function () use ($data, $companyId, $branchIds, $roleName) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password'] ?? 'CargoFms@2026'),
                'is_active' => $data['is_active'] ?? true,
            ]);

            UserCompanyAccess::updateOrCreate(
                ['user_id' => $user->id, 'company_id' => $companyId],
                ['is_default' => true, 'is_active' => true]
            );

            if (empty($branchIds)) {
                $defaultBranch = Branch::where('company_id', $companyId)->first();
                if ($defaultBranch) {
                    $branchIds = [$defaultBranch->id];
                }
            }

            foreach ($branchIds as $bId) {
                UserBranchAccess::updateOrCreate(
                    ['user_id' => $user->id, 'branch_id' => $bId],
                    ['company_id' => $companyId, 'is_active' => true]
                );
            }

            $role = Role::where('name', $roleName)->where('company_id', $companyId)->first();
            if ($role) {
                $user->syncRoles([$role]);
            }

            $this->recordAuditLog(
                module: 'RBAC',
                action: 'USER_CREATED',
                summary: "Tạo mới tài khoản nhân sự {$user->name} ({$user->email}) với vai trò {$roleName}.",
                entityType: 'User',
                entityId: $user->id,
                entityReference: $user->email,
                newValues: ['role' => $roleName, 'branches' => $branchIds, 'is_active' => $user->is_active],
                severity: 'INFO',
                companyId: $companyId
            );

            return $user->fresh();
        });
    }

    /**
     * Update an existing user's Role, Multi-Branch Scope, and Active status.
     */
    public function updateUserRoleAndBranches(User $user, string $roleName, array $branchIds, bool $isActive, ?int $companyId = null): User
    {
        $companyId = $companyId ?? (TenantContext::getCompanyId() ?: 1);
        setPermissionsTeamId($companyId);

        $oldRoles = $user->getRoleNames()->toArray();
        $oldBranches = UserBranchAccess::where('user_id', $user->id)->where('company_id', $companyId)->where('is_active', true)->pluck('branch_id')->toArray();

        return DB::transaction(function () use ($user, $roleName, $branchIds, $isActive, $companyId, $oldRoles, $oldBranches) {
            $user->update(['is_active' => $isActive]);

            $role = Role::where('name', $roleName)->where('company_id', $companyId)->first();
            if ($role) {
                $user->syncRoles([$role]);
            }

            // Deactivate removed branches and activate selected ones
            UserBranchAccess::where('user_id', $user->id)
                ->where('company_id', $companyId)
                ->update(['is_active' => false]);

            foreach ($branchIds as $bId) {
                UserBranchAccess::updateOrCreate(
                    ['user_id' => $user->id, 'branch_id' => $bId],
                    ['company_id' => $companyId, 'is_active' => true]
                );
            }

            $this->recordAuditLog(
                module: 'RBAC',
                action: 'USER_ACCESS_UPDATED',
                summary: "Cập nhật vai trò ({$roleName}) & phạm vi chi nhánh cho nhân sự {$user->name} ({$user->email}).",
                entityType: 'User',
                entityId: $user->id,
                entityReference: $user->email,
                oldValues: ['roles' => $oldRoles, 'branches' => $oldBranches],
                newValues: ['roles' => [$roleName], 'branches' => $branchIds, 'is_active' => $isActive],
                severity: 'WARNING',
                companyId: $companyId
            );

            return $user->fresh();
        });
    }

    /**
     * Toggle a single permission on a Spatie Role (grant or revoke) and audit the mutation.
     */
    public function toggleRolePermission(int $roleId, string $permissionName, ?int $companyId = null): bool
    {
        $companyId = $companyId ?? (TenantContext::getCompanyId() ?: 1);
        setPermissionsTeamId($companyId);

        $role = Role::findOrFail($roleId);
        $permission = Permission::firstOrCreate(['name' => $permissionName, 'guard_name' => 'web']);

        $granted = false;
        if ($role->hasPermissionTo($permission)) {
            $role->revokePermissionTo($permission);
            $actionDesc = 'thu hồi';
        } else {
            $role->givePermissionTo($permission);
            $granted = true;
            $actionDesc = 'cấp mới';
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $this->recordAuditLog(
            module: 'RBAC',
            action: 'PERMISSION_TOGGLED',
            summary: "Đã {$actionDesc} quyền [{$permissionName}] cho vai trò [{$role->name}].",
            entityType: 'Role',
            entityId: $role->id,
            entityReference: $role->name,
            oldValues: ['permission' => $permissionName, 'had_access' => !$granted],
            newValues: ['permission' => $permissionName, 'has_access' => $granted],
            severity: 'WARNING',
            companyId: $companyId
        );

        return $granted;
    }

    /**
     * Submit a new Approval Workflow Request with atomic APR26-xxxxx numbering.
     */
    public function createApprovalRequest(array $data): ApprovalRequest
    {
        $companyId = $data['company_id'] ?? (TenantContext::getCompanyId() ?: 1);
        $branchId = $data['branch_id'] ?? (TenantContext::getBranchId() ?: 3);
        $reqNumber = $data['request_number'] ?? $this->sequenceService->generate('APPROVAL_REQUEST', $branchId, $companyId);

        $request = ApprovalRequest::create([
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'request_number' => $reqNumber,
            'request_type' => $data['request_type'],
            'subject_type' => $data['subject_type'] ?? null,
            'subject_id' => $data['subject_id'] ?? null,
            'reference_no' => $data['reference_no'] ?? null,
            'title' => $data['title'],
            'justification' => $data['justification'] ?? null,
            'amount_local' => round((float) ($data['amount_local'] ?? 0), 2),
            'currency_code' => $data['currency_code'] ?? 'VND',
            'required_role' => $data['required_role'] ?? 'Super Admin',
            'status' => 'PENDING',
            'requested_by' => $data['requested_by'] ?? auth()->id(),
        ]);

        $this->recordAuditLog(
            module: 'APPROVAL',
            action: 'APPROVAL_CREATED',
            summary: "Khởi tạo yêu cầu phê duyệt {$request->request_number}: {$request->title}",
            entityType: 'ApprovalRequest',
            entityId: $request->id,
            entityReference: $request->request_number,
            newValues: ['type' => $request->request_type, 'amount_local' => $request->amount_local, 'required_role' => $request->required_role],
            severity: 'INFO',
            companyId: $companyId,
            branchId: $branchId
        );

        return $request;
    }

    /**
     * Approve a pending ApprovalRequest.
     */
    public function approveRequest(ApprovalRequest $request, ?string $notes = null): ApprovalRequest
    {
        if ($request->status !== 'PENDING') {
            throw new RuntimeException("Yêu cầu {$request->request_number} không ở trạng thái chờ phê duyệt.");
        }

        $request->update([
            'status' => 'APPROVED',
            'decided_by' => auth()->id(),
            'decided_at' => now(),
            'decision_notes' => $notes ?: 'Đã phê duyệt theo thẩm quyền quản trị.',
        ]);

        $this->recordAuditLog(
            module: 'APPROVAL',
            action: 'APPROVAL_APPROVED',
            summary: "Đã PHÊ DUYỆT yêu cầu {$request->request_number} ({$request->reference_no}) - Giá trị: " . number_format((float) $request->amount_local, 0, ',', '.') . ' VND.',
            entityType: 'ApprovalRequest',
            entityId: $request->id,
            entityReference: $request->request_number,
            oldValues: ['status' => 'PENDING'],
            newValues: ['status' => 'APPROVED', 'notes' => $request->decision_notes],
            severity: 'CRITICAL',
            companyId: $request->company_id,
            branchId: $request->branch_id
        );

        return $request->fresh();
    }

    /**
     * Reject a pending ApprovalRequest.
     */
    public function rejectRequest(ApprovalRequest $request, ?string $notes = null): ApprovalRequest
    {
        if ($request->status !== 'PENDING') {
            throw new RuntimeException("Yêu cầu {$request->request_number} không ở trạng thái chờ phê duyệt.");
        }

        $request->update([
            'status' => 'REJECTED',
            'decided_by' => auth()->id(),
            'decided_at' => now(),
            'decision_notes' => $notes ?: 'Từ chối phê duyệt do chưa đủ cơ sở chứng từ.',
        ]);

        $this->recordAuditLog(
            module: 'APPROVAL',
            action: 'APPROVAL_REJECTED',
            summary: "Đã TỪ CHỐI yêu cầu {$request->request_number} ({$request->reference_no}). Lý do: {$request->decision_notes}",
            entityType: 'ApprovalRequest',
            entityId: $request->id,
            entityReference: $request->request_number,
            oldValues: ['status' => 'PENDING'],
            newValues: ['status' => 'REJECTED', 'notes' => $request->decision_notes],
            severity: 'WARNING',
            companyId: $request->company_id,
            branchId: $request->branch_id
        );

        return $request->fresh();
    }

    /**
     * Write an immutable audit trail entry.
     */
    public function recordAuditLog(
        string $module,
        string $action,
        string $summary,
        ?string $entityType = null,
        ?int $entityId = null,
        ?string $entityReference = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        string $severity = 'INFO',
        ?int $companyId = null,
        ?int $branchId = null
    ): SystemAuditLog {
        $companyId = $companyId ?? (TenantContext::getCompanyId() ?: 1);
        $branchId = $branchId ?? (TenantContext::getBranchId() ?: 3);
        $user = auth()->user();

        return SystemAuditLog::create([
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'actor_user_id' => $user?->id,
            'actor_name' => $user?->name ?? 'System Administrator',
            'module' => $module,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'entity_reference' => $entityReference,
            'summary' => $summary,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'severity' => $severity,
            'ip_address' => request()?->ip() ?? '127.0.0.1',
        ]);
    }

    /**
     * Compute 4 top-level Governance KPIs.
     */
    public function getGovernanceKPIs(?int $companyId = null): array
    {
        $companyId = $companyId ?? (TenantContext::getCompanyId() ?: 1);

        $activeUsers = User::where('is_active', true)->count();
        $totalUsers = User::count();
        $rolesCount = Role::where('company_id', $companyId)->count();
        $permissionsCount = Permission::count();
        $pendingApprovals = ApprovalRequest::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('status', 'PENDING')
            ->count();
        $auditCount = SystemAuditLog::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->count();
        $criticalAuditCount = SystemAuditLog::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->whereIn('severity', ['WARNING', 'CRITICAL'])
            ->count();

        return [
            'active_users' => $activeUsers,
            'total_users' => $totalUsers,
            'roles_count' => $rolesCount,
            'permissions_count' => $permissionsCount,
            'pending_approvals' => $pendingApprovals,
            'audit_count' => $auditCount,
            'critical_audit_count' => $criticalAuditCount,
        ];
    }
}
