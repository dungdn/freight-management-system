<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Enterprise Approval Workflows Queue
        Schema::create('approval_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('request_number', 40);
            $table->string('request_type', 40)->comment('QUOTATION_DISCOUNT, AP_DISBURSEMENT, JOB_REOPEN, CREDIT_LIMIT_OVERRIDE, JOURNAL_ADJUSTMENT');
            $table->string('subject_type', 60)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('reference_no', 100)->nullable();
            $table->string('title', 190);
            $table->text('justification')->nullable();
            $table->decimal('amount_local', 19, 2)->default(0);
            $table->string('currency_code', 10)->default('VND');
            $table->string('required_role', 80)->default('Super Admin');
            $table->string('status', 20)->default('PENDING')->comment('PENDING, APPROVED, REJECTED, CANCELLED');
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('decided_at')->nullable();
            $table->text('decision_notes')->nullable();
            $table->timestamps();

            $table->unique(['company_id', 'request_number'], 'uq_company_approval_number');
            $table->index(['company_id', 'status', 'request_type'], 'idx_approval_status_type');
        });

        // 2. Enterprise System Activity & Audit Trail
        Schema::create('system_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor_name', 120)->default('System');
            $table->string('module', 40)->comment('RBAC, APPROVAL, SALES, OPERATIONS, ACCOUNTING, SYSTEM');
            $table->string('action', 60);
            $table->string('entity_type', 60)->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->string('entity_reference', 100)->nullable();
            $table->string('summary', 255);
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('severity', 20)->default('INFO')->comment('INFO, WARNING, CRITICAL');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index(['company_id', 'module', 'severity'], 'idx_audit_module_severity');
            $table->index(['company_id', 'created_at'], 'idx_audit_created');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_audit_logs');
        Schema::dropIfExists('approval_requests');
    }
};
