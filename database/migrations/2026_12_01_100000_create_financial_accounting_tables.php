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
        // 1. Chart of Accounts (Hệ thống tài khoản kế toán - VAS TT200 / TT133)
        Schema::create('gl_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('account_code', 20);
            $table->string('account_name', 190);
            $table->string('account_name_en', 190)->nullable();
            $table->string('account_type', 20)->comment('ASSET, LIABILITY, EQUITY, REVENUE, EXPENSE');
            $table->string('normal_balance', 10)->default('DEBIT')->comment('DEBIT, CREDIT');
            $table->foreignId('parent_id')->nullable()->constrained('gl_accounts')->nullOnDelete();
            $table->unsignedTinyInteger('level')->default(1);
            $table->boolean('is_postable')->default(true);
            $table->boolean('is_active')->default(true);
            $table->string('description', 255)->nullable();
            $table->timestamps();

            $table->unique(['company_id', 'account_code'], 'uq_gl_company_account_code');
            $table->index(['company_id', 'account_type', 'is_active'], 'idx_gl_account_type');
        });

        // 2. Fiscal Periods (Kỳ kế toán & Khóa sổ tài chính)
        Schema::create('fiscal_periods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('period_code', 20)->comment('e.g. 2026-01 .. 2026-12');
            $table->string('period_name', 100);
            $table->unsignedSmallInteger('fiscal_year');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status', 20)->default('OPEN')->comment('OPEN, LOCKED, CLOSED');
            $table->dateTime('closed_at')->nullable();
            $table->foreignId('closed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['company_id', 'period_code'], 'uq_company_fiscal_period');
            $table->index(['company_id', 'fiscal_year', 'status'], 'idx_fiscal_year_status');
        });

        // 3. General Ledger Journal Entries Header (Sổ Nhật Ký Chung / Phiếu Kế Toán)
        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('fiscal_period_id')->nullable()->constrained('fiscal_periods')->nullOnDelete();
            $table->string('entry_number', 40);
            $table->date('entry_date');
            $table->string('entry_type', 30)->default('MANUAL')->comment('MANUAL, AR_INVOICE, AP_BILL, CASH_RECEIPT, BANK_PAYMENT, FX_REVALUATION, REVERSAL, CLOSING');
            $table->string('source_type', 60)->nullable()->comment('Source model class or type e.g. Invoice, Payment');
            $table->unsignedBigInteger('source_id')->nullable();
            $table->string('reference_no', 100)->nullable();
            $table->string('description', 255);
            $table->foreignId('currency_id')->nullable()->constrained('currencies')->nullOnDelete();
            $table->string('currency_code', 10)->default('VND');
            $table->decimal('exchange_rate', 19, 8)->default(1.00000000);
            $table->decimal('total_debit', 19, 2)->default(0);
            $table->decimal('total_credit', 19, 2)->default(0);
            $table->string('status', 20)->default('DRAFT')->comment('DRAFT, POSTED, REVERSED');
            $table->dateTime('posted_at')->nullable();
            $table->foreignId('posted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('reversed_by_entry_id')->nullable()->constrained('journal_entries')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['company_id', 'entry_number'], 'uq_company_journal_entry_number');
            $table->index(['company_id', 'entry_date', 'status'], 'idx_je_date_status');
            $table->index(['company_id', 'source_type', 'source_id'], 'idx_je_source_lookup');
        });

        // 4. General Ledger Journal Entry Lines (Chi tiết hạch toán Nợ / Có)
        Schema::create('journal_entry_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('journal_entry_id')->constrained('journal_entries')->cascadeOnDelete();
            $table->foreignId('gl_account_id')->constrained('gl_accounts')->restrictOnDelete();
            $table->foreignId('business_partner_id')->nullable()->constrained('business_partners')->nullOnDelete();
            $table->foreignId('shipment_id')->nullable()->constrained('shipments')->nullOnDelete();
            $table->string('description', 255)->nullable();
            $table->decimal('debit_amount', 19, 2)->default(0);
            $table->decimal('credit_amount', 19, 2)->default(0);
            $table->string('currency_code', 10)->default('VND');
            $table->decimal('foreign_amount', 19, 2)->nullable();
            $table->timestamps();

            $table->index(['gl_account_id', 'journal_entry_id'], 'idx_jel_account_entry');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('journal_entry_lines');
        Schema::dropIfExists('journal_entries');
        Schema::dropIfExists('fiscal_periods');
        Schema::dropIfExists('gl_accounts');
    }
};
