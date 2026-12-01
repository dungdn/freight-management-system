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
        // 1. Corporate Bank Accounts linked to GL Cash/Bank Accounts
        Schema::create('bank_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('account_code', 30);
            $table->string('bank_name', 150);
            $table->string('account_number', 60);
            $table->string('account_holder', 190);
            $table->string('currency_code', 10)->default('VND');
            $table->foreignId('gl_account_id')->nullable()->constrained('gl_accounts')->nullOnDelete();
            $table->decimal('opening_balance', 19, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->string('notes', 255)->nullable();
            $table->timestamps();

            $table->unique(['company_id', 'account_code'], 'uq_company_bank_account_code');
        });

        // 2. Bank Statement Lines for Reconciliation against GL / Payments
        Schema::create('bank_statement_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('bank_account_id')->constrained('bank_accounts')->cascadeOnDelete();
            $table->date('statement_date');
            $table->string('transaction_ref', 80);
            $table->string('description', 255);
            $table->decimal('debit_amount', 19, 2)->default(0)->comment('Withdrawal / Money Out on Bank Statement');
            $table->decimal('credit_amount', 19, 2)->default(0)->comment('Deposit / Money In on Bank Statement');
            $table->decimal('running_balance', 19, 2)->default(0);
            $table->foreignId('matched_journal_entry_id')->nullable()->constrained('journal_entries')->nullOnDelete();
            $table->foreignId('matched_payment_id')->nullable()->constrained('payments')->nullOnDelete();
            $table->string('reconciliation_status', 20)->default('UNMATCHED')->comment('UNMATCHED, MATCHED, IGNORED');
            $table->dateTime('reconciled_at')->nullable();
            $table->foreignId('reconciled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['bank_account_id', 'reconciliation_status'], 'idx_bsl_account_status');
            $table->index(['company_id', 'statement_date'], 'idx_bsl_company_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_statement_lines');
        Schema::dropIfExists('bank_accounts');
    }
};
