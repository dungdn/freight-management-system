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
        // 1. Payments / Receipts Vouchers (Sổ Quỹ Thu - Chi)
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete()->restrictOnUpdate();
            $table->string('voucher_number', 40)->index();
            $table->string('payment_type', 20)->default('RECEIPT')->comment('RECEIPT (Customer money in), PAYMENT (Vendor disbursement out)');
            $table->string('payment_method', 30)->default('BANK_TRANSFER')->comment('BANK_TRANSFER, CASH, CHEQUE, LETTER_OF_CREDIT');
            $table->foreignId('business_partner_id')->constrained('business_partners')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('currency_id')->constrained('currencies')->restrictOnDelete()->restrictOnUpdate();
            $table->decimal('exchange_rate', 19, 8)->default(1.00000000);
            $table->decimal('amount', 19, 4)->default(0);
            $table->decimal('amount_local', 19, 4)->default(0);
            $table->decimal('unallocated_amount', 19, 4)->default(0);
            $table->date('payment_date');
            $table->string('bank_account_name', 100)->nullable();
            $table->string('bank_account_number', 50)->nullable();
            $table->string('bank_name', 150)->nullable();
            $table->string('reference_number', 100)->nullable()->comment('UNC number, bank transaction ID, or cash receipt voucher');
            $table->string('status', 20)->default('POSTED')->comment('DRAFT, POSTED, CANCELLED, REVERSED');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete()->restrictOnUpdate();
            $table->timestamps();

            $table->unique(['company_id', 'voucher_number']);
        });

        // 2. Payment Allocations (Phân bổ tiền thanh toán vào hóa đơn / debit note / vendor bill)
        Schema::create('payment_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained('payments')->cascadeOnDelete()->restrictOnUpdate();
            $table->foreignId('invoice_id')->constrained('invoices')->restrictOnDelete()->restrictOnUpdate();
            $table->decimal('allocated_amount', 19, 4)->default(0);
            $table->decimal('allocated_amount_local', 19, 4)->default(0);
            $table->decimal('exchange_rate', 19, 8)->default(1.00000000);
            $table->decimal('exchange_gain_loss', 19, 4)->default(0)->comment('Chênh lệch tỷ giá hối đoái lãi/lỗ');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_allocations');
        Schema::dropIfExists('payments');
    }
};
