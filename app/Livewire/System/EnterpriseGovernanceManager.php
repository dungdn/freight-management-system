<?php

namespace App\Livewire\System;

use App\Models\ApprovalRequest;
use App\Models\Branch;
use App\Models\SystemAuditLog;
use App\Models\User;
use App\Models\UserBranchAccess;
use App\Services\System\EnterpriseGovernanceService;
use App\Support\Tenancy\TenantContext;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;
use Throwable;

class EnterpriseGovernanceManager extends Component
{
    use WithPagination;

    public string $activeTab = 'USERS'; // USERS, RBAC_MATRIX, APPROVALS, AUDIT_TRAIL
    public string $searchKeyword = '';
    public string $filterApprovalStatus = 'ALL';
    public string $filterAuditModule = 'ALL';
    public string $filterAuditSeverity = 'ALL';

    // Modals
    public bool $showUserModal = false;
    public bool $showApprovalModal = false;
    public bool $showAuditDetailModal = false;
    public bool $showPrintAuditModal = false;

    public ?int $editingUserId = null;
    public ?int $selectedAuditId = null;

    // User Create / Edit Form
    public string $u_name = '';
    public string $u_email = '';
    public string $u_password = '';
    public string $u_role = 'Operations Manager';
    public array $u_branch_ids = [];
    public bool $u_is_active = true;

    // New Approval Request Form
    public string $apr_type = 'AP_DISBURSEMENT';
    public string $apr_reference = '';
    public string $apr_title = '';
    public string $apr_justification = '';
    public float $apr_amount = 0.0;
    public string $apr_required_role = 'Super Admin';

    // Approval Decision Notes
    public array $decisionNotes = [];

    // Feedback
    public ?string $feedbackMessage = null;
    public string $feedbackType = 'success';

    public function mount(): void
    {
        $companyId = TenantContext::getCompanyId() ?: 1;
        setPermissionsTeamId($companyId);
        app(EnterpriseGovernanceService::class)->seedGovernanceBaseline($companyId);
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function updatedSearchKeyword(): void
    {
        $this->resetPage();
    }

    public function openCreateUserModal(): void
    {
        $this->editingUserId = null;
        $this->u_name = '';
        $this->u_email = '';
        $this->u_password = '';
        $this->u_role = 'Operations Manager';
        $this->u_branch_ids = Branch::where('company_id', TenantContext::getCompanyId() ?: 1)->pluck('id')->take(1)->map(fn ($id) => (string) $id)->toArray();
        $this->u_is_active = true;
        $this->showUserModal = true;
    }

    public function openEditUserModal(int $userId): void
    {
        $companyId = TenantContext::getCompanyId() ?: 1;
        setPermissionsTeamId($companyId);

        $user = User::findOrFail($userId);
        $this->editingUserId = $user->id;
        $this->u_name = $user->name;
        $this->u_email = $user->email;
        $this->u_password = '';
        $this->u_role = $user->getRoleNames()->first() ?? 'Operations Manager';
        $this->u_branch_ids = UserBranchAccess::where('user_id', $user->id)
            ->where('company_id', $companyId)
            ->where('is_active', true)
            ->pluck('branch_id')
            ->map(fn ($id) => (string) $id)
            ->toArray();
        $this->u_is_active = (bool) $user->is_active;
        $this->showUserModal = true;
    }

    public function closeUserModal(): void
    {
        $this->showUserModal = false;
    }

    public function saveUser(): void
    {
        $service = app(EnterpriseGovernanceService::class);
        $branchIds = array_map('intval', $this->u_branch_ids);

        if ($this->editingUserId) {
            $this->validate([
                'u_role' => 'required|string',
            ]);

            $user = User::findOrFail($this->editingUserId);
            $service->updateUserRoleAndBranches($user, $this->u_role, $branchIds, $this->u_is_active);
            $this->feedbackMessage = "Đã cập nhật vai trò ({$this->u_role}) và phạm vi chi nhánh cho nhân sự {$user->name}.";
        } else {
            $this->validate([
                'u_name' => 'required|string|max:120',
                'u_email' => 'required|email|unique:users,email',
                'u_role' => 'required|string',
            ]);

            $user = $service->createUserWithAccess([
                'name' => $this->u_name,
                'email' => $this->u_email,
                'password' => $this->u_password ?: 'CargoFms@2026',
                'role_name' => $this->u_role,
                'branch_ids' => $branchIds,
                'is_active' => $this->u_is_active,
            ]);
            $this->feedbackMessage = "Đã tạo thành công tài khoản nhân sự {$user->name} ({$user->email}) với vai trò {$this->u_role}.";
        }

        $this->feedbackType = 'success';
        $this->showUserModal = false;
    }

    public function togglePermission(int $roleId, string $permissionName): void
    {
        try {
            $granted = app(EnterpriseGovernanceService::class)->toggleRolePermission($roleId, $permissionName);
            $this->feedbackMessage = $granted
                ? "Đã cấp quyền [{$permissionName}] và ghi nhận vào Nhật ký Kiểm toán."
                : "Đã thu hồi quyền [{$permissionName}] và ghi nhận vào Nhật ký Kiểm toán.";
            $this->feedbackType = 'success';
        } catch (Throwable $e) {
            $this->feedbackMessage = 'Lỗi cập nhật phân quyền: ' . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function openApprovalModal(): void
    {
        $this->apr_type = 'AP_DISBURSEMENT';
        $this->apr_reference = '';
        $this->apr_title = '';
        $this->apr_justification = '';
        $this->apr_amount = 0.0;
        $this->apr_required_role = 'Super Admin';
        $this->showApprovalModal = true;
    }

    public function closeApprovalModal(): void
    {
        $this->showApprovalModal = false;
    }

    public function saveApprovalRequest(): void
    {
        $this->validate([
            'apr_type' => 'required|string',
            'apr_title' => 'required|string|max:190',
            'apr_amount' => 'required|numeric|min:0',
        ]);

        $req = app(EnterpriseGovernanceService::class)->createApprovalRequest([
            'request_type' => $this->apr_type,
            'reference_no' => $this->apr_reference ?: null,
            'title' => $this->apr_title,
            'justification' => $this->apr_justification,
            'amount_local' => $this->apr_amount,
            'required_role' => $this->apr_required_role,
        ]);

        $this->showApprovalModal = false;
        $this->feedbackMessage = "Đã gửi yêu cầu phê duyệt {$req->request_number} vào hàng đợi quản trị.";
        $this->feedbackType = 'success';
    }

    public function approveItem(int $requestId): void
    {
        try {
            $req = ApprovalRequest::findOrFail($requestId);
            $notes = $this->decisionNotes[$requestId] ?? null;
            app(EnterpriseGovernanceService::class)->approveRequest($req, $notes);
            $this->feedbackMessage = "Đã PHÊ DUYỆT yêu cầu {$req->request_number} và ghi nhật ký kiểm toán (CRITICAL).";
            $this->feedbackType = 'success';
        } catch (Throwable $e) {
            $this->feedbackMessage = 'Lỗi phê duyệt: ' . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function rejectItem(int $requestId): void
    {
        try {
            $req = ApprovalRequest::findOrFail($requestId);
            $notes = $this->decisionNotes[$requestId] ?? null;
            app(EnterpriseGovernanceService::class)->rejectRequest($req, $notes);
            $this->feedbackMessage = "Đã TỪ CHỐI yêu cầu {$req->request_number} và ghi nhật ký kiểm toán.";
            $this->feedbackType = 'warning';
        } catch (Throwable $e) {
            $this->feedbackMessage = 'Lỗi từ chối: ' . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function openAuditDetail(int $auditId): void
    {
        $this->selectedAuditId = $auditId;
        $this->showAuditDetailModal = true;
    }

    public function closeAuditDetail(): void
    {
        $this->showAuditDetailModal = false;
    }

    public function openPrintAudit(): void
    {
        $this->showPrintAuditModal = true;
    }

    public function closePrintAudit(): void
    {
        $this->showPrintAuditModal = false;
    }

    #[Computed]
    public function kpis(): array
    {
        return app(EnterpriseGovernanceService::class)->getGovernanceKPIs();
    }

    #[Computed]
    public function usersList()
    {
        $companyId = TenantContext::getCompanyId() ?: 1;
        setPermissionsTeamId($companyId);

        $query = User::query()
            ->with(['roles', 'branchAccess.branch'])
            ->orderBy('id');

        if (!empty($this->searchKeyword)) {
            $kw = '%' . trim($this->searchKeyword) . '%';
            $query->where(function ($q) use ($kw) {
                $q->where('name', 'like', $kw)->orWhere('email', 'like', $kw);
            });
        }

        return $query->get();
    }

    #[Computed]
    public function rolesList()
    {
        $companyId = TenantContext::getCompanyId() ?: 1;
        setPermissionsTeamId($companyId);

        return Role::with('permissions')
            ->where('company_id', $companyId)
            ->orderBy('id')
            ->get();
    }

    #[Computed]
    public function permissionCatalog(): array
    {
        return EnterpriseGovernanceService::PERMISSION_CATALOG;
    }

    #[Computed]
    public function branchesList()
    {
        $companyId = TenantContext::getCompanyId() ?: 1;

        return Branch::where('company_id', $companyId)->orderBy('id')->get();
    }

    #[Computed]
    public function approvalRequests()
    {
        $query = ApprovalRequest::query()
            ->with(['requester', 'decider'])
            ->orderByDesc('id');

        if ($this->filterApprovalStatus !== 'ALL') {
            $query->where('status', $this->filterApprovalStatus);
        }

        return $query->get();
    }

    #[Computed]
    public function auditLogs()
    {
        $query = SystemAuditLog::query()->orderByDesc('id');

        if ($this->filterAuditModule !== 'ALL') {
            $query->where('module', $this->filterAuditModule);
        }

        if ($this->filterAuditSeverity !== 'ALL') {
            $query->where('severity', $this->filterAuditSeverity);
        }

        if (!empty($this->searchKeyword)) {
            $kw = '%' . trim($this->searchKeyword) . '%';
            $query->where(function ($q) use ($kw) {
                $q->where('summary', 'like', $kw)
                  ->orWhere('action', 'like', $kw)
                  ->orWhere('entity_reference', 'like', $kw)
                  ->orWhere('actor_name', 'like', $kw);
            });
        }

        return $query->paginate(12);
    }

    #[Computed]
    public function selectedAudit(): ?SystemAuditLog
    {
        return $this->selectedAuditId ? SystemAuditLog::find($this->selectedAuditId) : null;
    }

    public function render()
    {
        return view('livewire.system.enterprise-governance-manager');
    }
}
