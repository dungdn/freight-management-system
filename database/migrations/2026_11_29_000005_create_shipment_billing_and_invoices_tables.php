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
        // 1. Invoices table first (so shipment_charges can optionally link to it)
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')
                ->constrained('companies')
                ->restrictOnDelete()
                ->restrictOnUpdate();
            $table->foreignId('branch_id')
                ->constrained('branches')
                ->restrictOnDelete()
                ->restrictOnUpdate();
            $table->string('invoice_number', 40);
            $table->string('invoice_type', 30)->default('CUSTOMER_INVOICE')->comment('CUSTOMER_INVOICE, VENDOR_BILL');
            $table->foreignId('shipment_id')
                ->nullable()
                ->constrained('shipments')
                ->nullOnDelete()
                ->restrictOnUpdate();
            $table->foreignId('business_partner_id')
                ->constrained('business_partners')
                ->restrictOnDelete()
                ->restrictOnUpdate();
            $table->foreignId('currency_id')
                ->constrained('currencies')
                ->restrictOnDelete()
                ->restrictOnUpdate();
            $table->decimal('exchange_rate', 19, 8)->default(1.00000000);
            $table->decimal('subtotal_amount', 19, 4)->default(0);
            $table->decimal('tax_amount', 19, 4)->default(0);
            $table->decimal('total_amount', 19, 4)->default(0);
            $table->decimal('paid_amount', 19, 4)->default(0);
            $table->string('status', 20)->default('DRAFT')->comment('DRAFT, APPROVED, ISSUED, PAID, CANCELLED');
            $table->string('payment_status', 20)->default('UNPAID')->comment('UNPAID, PARTIALLY_PAID, PAID');
            $table->date('issue_date')->nullable();
            $table->date('due_date')->nullable();
            $table->foreignId('payment_term_id')
                ->nullable()
                ->constrained('payment_terms')
                ->nullOnDelete()
                ->restrictOnUpdate();
            $table->text('remarks')->nullable();
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->restrictOnUpdate();
            $table->timestamps();

            $table->unique(['company_id', 'invoice_number'], 'uq_invoice_company_number');
            $table->index(['company_id', 'business_partner_id', 'status'], 'idx_invoice_partner_status');
        });

        // 2. Shipment charges table
        Schema::create('shipment_charges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')
                ->constrained('companies')
                ->restrictOnDelete()
                ->restrictOnUpdate();
            $table->foreignId('branch_id')
                ->constrained('branches')
                ->restrictOnDelete()
                ->restrictOnUpdate();
            $table->foreignId('shipment_id')
                ->constrained('shipments')
                ->cascadeOnDelete()
                ->restrictOnUpdate();
            $table->foreignId('charge_code_id')
                ->nullable()
                ->constrained('charge_codes')
                ->restrictOnDelete()
                ->restrictOnUpdate();
            $table->string('charge_type', 20)->default('RECEIVABLE')->comment('RECEIVABLE (AR/Sell), PAYABLE (AP/Cost)');
            $table->foreignId('bill_to_partner_id')
                ->constrained('business_partners')
                ->restrictOnDelete()
                ->restrictOnUpdate();
            $table->foreignId('currency_id')
                ->constrained('currencies')
                ->restrictOnDelete()
                ->restrictOnUpdate();
            $table->decimal('exchange_rate', 19, 8)->default(1.00000000);
            $table->string('unit', 20)->default('UNIT');
            $table->decimal('quantity', 19, 4)->default(1);
            $table->decimal('unit_price', 19, 4)->default(0);
            $table->decimal('amount', 19, 4)->default(0);
            $table->decimal('amount_local', 19, 4)->default(0)->comment('Normalized to functional base currency');
            $table->foreignId('tax_code_id')
                ->nullable()
                ->constrained('tax_codes')
                ->nullOnDelete()
                ->restrictOnUpdate();
            $table->decimal('tax_rate', 5, 2)->default(0);
            $table->decimal('tax_amount', 19, 4)->default(0);
            $table->decimal('total_amount', 19, 4)->default(0);
            $table->string('status', 20)->default('APPROVED')->comment('ESTIMATED, ACCRUED, APPROVED, INVOICED, CANCELLED');
            $table->foreignId('invoice_id')
                ->nullable()
                ->constrained('invoices')
                ->nullOnDelete()
                ->restrictOnUpdate();
            $table->string('description', 190);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->restrictOnUpdate();
            $table->timestamps();

            $table->index(['shipment_id', 'charge_type', 'status'], 'idx_shipment_charges_lookup');
        });

        // 3. Invoice lines table
        Schema::create('invoice_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')
                ->constrained('invoices')
                ->cascadeOnDelete()
                ->restrictOnUpdate();
            $table->foreignId('shipment_charge_id')
                ->nullable()
                ->constrained('shipment_charges')
                ->nullOnDelete()
                ->restrictOnUpdate();
            $table->foreignId('charge_code_id')
                ->nullable()
                ->constrained('charge_codes')
                ->nullOnDelete()
                ->restrictOnUpdate();
            $table->string('description', 190);
            $table->string('unit', 20)->default('UNIT');
            $table->decimal('quantity', 19, 4)->default(1);
            $table->decimal('unit_price', 19, 4)->default(0);
            $table->decimal('amount', 19, 4)->default(0);
            $table->decimal('tax_rate', 5, 2)->default(0);
            $table->decimal('tax_amount', 19, 4)->default(0);
            $table->decimal('total_amount', 19, 4)->default(0);
            $table->timestamps();

            $table->index('invoice_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_lines');
        Schema::dropIfExists('shipment_charges');
        Schema::dropIfExists('invoices');
    }
};
