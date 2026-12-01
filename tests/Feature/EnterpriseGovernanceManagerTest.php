<?php

use App\Livewire\System\EnterpriseGovernanceManager;
use App\Models\ApprovalRequest;
use App\Models\Branch;
use App\Models\Company;
use App\Models\SystemAuditLog;
use App\Models\User;
use App\Models\UserBranchAccess;
use App\Services\System\EnterpriseGovernanceService;
use App\Support\Tenancy\TenantContext;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->company = Company::first();
    $this->branch = $this->company->branches()->first();
    TenantContext::setContext($this->company->id, $this->branch->id);
    setPermissionsTeamId($this->company->id);

    $this->govService = app(EnterpriseGovernanceService::class);
    $this->govService->seedGovernanceBaseline($this->company->id, $this->branch->id);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('system users and governance page renders successfully with livewire component', function () {
    $response = $this->get('/system/users');

    $response->assertStatus(200);
    $response->assertSeeLivewire(EnterpriseGovernanceManager::class);
    $response->assertSee('Nhân Sự Đang Hoạt Động', false);
    $response->assertSee('Yêu Cầu Chờ Phê Duyệt', false);
    $response->assertSee('Nhật Ký Kiểm Toán Hệ Thống', false);
});

test('governance baseline seeds 18 granular permissions, 5 company roles, approval workflows, and audit logs', function () {
    expect(Permission::count())->toBeGreaterThanOrEqual(18);
    expect(Role::where('company_id', $this->company->id)->count())->toBeGreaterThanOrEqual(5);

    $superAdmin = Role::where('company_id', $this->company->id)->where('name', 'Super Admin')->first();
    expect($superAdmin)->not->toBeNull()
        ->and($superAdmin->hasPermissionTo('finance.gl.post'))->toBeTrue()
        ->and($superAdmin->hasPermissionTo('system.rbac.manage'))->toBeTrue();

    $approvals = ApprovalRequest::where('company_id', $this->company->id)->get();
    expect($approvals->count())->toBeGreaterThanOrEqual(3)
        ->and($approvals->first()->request_number)->toStartWith('APR26-');

    $audits = SystemAuditLog::where('company_id', $this->company->id)->get();
    expect($audits->count())->toBeGreaterThanOrEqual(1);
});

test('governance service creates user with multi-branch access, updates role, and writes audit logs', function () {
    $branches = Branch::where('company_id', $this->company->id)->pluck('id')->toArray();
    $email = 'gov.tester.' . rand(10000, 99999) . '@cargofms.com';

    $user = $this->govService->createUserWithAccess([
        'company_id' => $this->company->id,
        'name' => 'Le Minh Governance',
        'email' => $email,
        'role_name' => 'Sales Executive',
        'branch_ids' => [$branches[0]],
        'is_active' => true,
    ]);

    setPermissionsTeamId($this->company->id);
    expect($user->hasRole('Sales Executive'))->toBeTrue();
    expect(UserBranchAccess::where('user_id', $user->id)->where('is_active', true)->count())->toBe(1);

    // Update role & expand branch scope
    $this->govService->updateUserRoleAndBranches($user, 'Operations Manager', $branches, true, $this->company->id);
    $user->refresh();

    expect($user->hasRole('Operations Manager'))->toBeTrue();
    expect(UserBranchAccess::where('user_id', $user->id)->where('is_active', true)->count())->toBe(count($branches));

    $audit = SystemAuditLog::where('entity_reference', $email)->where('action', 'USER_ACCESS_UPDATED')->first();
    expect($audit)->not->toBeNull()
        ->and($audit->severity)->toBe('WARNING');
});

test('governance service toggles role permission and audits mutation', function () {
    $salesRole = Role::where('company_id', $this->company->id)->where('name', 'Sales Executive')->first();
    expect($salesRole)->not->toBeNull();

    $hadBefore = $salesRole->hasPermissionTo('sales.quotations.approve');

    $afterFirstToggle = $this->govService->toggleRolePermission($salesRole->id, 'sales.quotations.approve', $this->company->id);
    expect($afterFirstToggle)->toBe(!$hadBefore);

    // Toggle back to restore baseline state
    $afterSecondToggle = $this->govService->toggleRolePermission($salesRole->id, 'sales.quotations.approve', $this->company->id);
    expect($afterSecondToggle)->toBe($hadBefore);

    $log = SystemAuditLog::where('action', 'PERMISSION_TOGGLED')
        ->where('entity_reference', 'Sales Executive')
        ->latest('id')
        ->first();
    expect($log)->not->toBeNull()
        ->and($log->severity)->toBe('WARNING');
});

test('governance service handles approval workflow creation, approval, and rejection with critical audit logs', function () {
    $req1 = $this->govService->createApprovalRequest([
        'company_id' => $this->company->id,
        'branch_id' => $this->branch->id,
        'request_type' => 'CREDIT_LIMIT_OVERRIDE',
        'reference_no' => 'CR-TEST-01',
        'title' => 'Tăng tạm hạn mức tín dụng khách hàng Samsung',
        'amount_local' => 500000000,
        'required_role' => 'Super Admin',
    ]);

    expect($req1->status)->toBe('PENDING')
        ->and($req1->request_number)->toStartWith('APR26-');

    $this->govService->approveRequest($req1, 'Approved for Q4 peak season');
    $req1->refresh();
    expect($req1->status)->toBe('APPROVED')
        ->and($req1->decided_at)->not->toBeNull();

    $req2 = $this->govService->createApprovalRequest([
        'company_id' => $this->company->id,
        'branch_id' => $this->branch->id,
        'request_type' => 'AP_DISBURSEMENT',
        'reference_no' => 'BILL-TEST-02',
        'title' => 'Thanh toán phụ phí cảng chưa có chứng từ gốc',
        'amount_local' => 25000000,
        'required_role' => 'Accountant',
    ]);

    $this->govService->rejectRequest($req2, 'Thiếu hóa đơn VAT gốc từ cảng');
    $req2->refresh();
    expect($req2->status)->toBe('REJECTED');

    expect(SystemAuditLog::where('entity_reference', $req1->request_number)->where('action', 'APPROVAL_APPROVED')->exists())->toBeTrue();
    expect(SystemAuditLog::where('entity_reference', $req2->request_number)->where('action', 'APPROVAL_REJECTED')->exists())->toBeTrue();
});

test('enterprise governance livewire component switches all 4 tabs, submits approval, and opens print report', function () {
    $ref = 'LW-APR-' . rand(1000, 9999);

    $component = Livewire::test(EnterpriseGovernanceManager::class)
        ->assertSet('activeTab', 'USERS')
        ->call('setTab', 'RBAC_MATRIX')
        ->assertSet('activeTab', 'RBAC_MATRIX')
        ->call('setTab', 'APPROVALS')
        ->assertSet('activeTab', 'APPROVALS')
        ->call('openApprovalModal')
        ->assertSet('showApprovalModal', true)
        ->set('apr_type', 'QUOTATION_DISCOUNT')
        ->set('apr_reference', $ref)
        ->set('apr_title', 'Đề xuất duyệt giảm giá báo giá thử nghiệm Livewire')
        ->set('apr_amount', 75000000)
        ->call('saveApprovalRequest')
        ->assertSet('showApprovalModal', false)
        ->assertHasNoErrors();

    $created = ApprovalRequest::where('reference_no', $ref)->first();
    expect($created)->not->toBeNull()
        ->and($created->status)->toBe('PENDING');

    $component->call('approveItem', $created->id);
    $created->refresh();
    expect($created->status)->toBe('APPROVED');

    $component->call('setTab', 'AUDIT_TRAIL')
        ->assertSet('activeTab', 'AUDIT_TRAIL')
        ->call('openPrintAudit')
        ->assertSet('showPrintAuditModal', true)
        ->assertSee('OFFICIAL ENTERPRISE GOVERNANCE', false);
});
