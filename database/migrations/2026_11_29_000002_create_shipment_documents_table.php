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
        Schema::create('shipment_documents', function (Blueprint $table) {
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
            $table->foreignId('document_type_id')
                ->constrained('document_types')
                ->restrictOnDelete()
                ->restrictOnUpdate();
            $table->string('document_number', 40);
            $table->string('status', 20)->default('DRAFT')->comment('DRAFT, UNDER_REVIEW, APPROVED, ISSUED, RELEASED, SURRENDERED, VOID');
            $table->string('release_type', 30)->default('ORIGINAL')->comment('ORIGINAL, TELEX_RELEASE, SEA_WAYBILL, EXPRESS');

            // Parties Snapshot
            $table->string('shipper_name', 190)->nullable();
            $table->text('shipper_address')->nullable();
            $table->string('consignee_name', 190)->nullable();
            $table->text('consignee_address')->nullable();
            $table->string('notify_party_name', 190)->nullable();
            $table->text('notify_party_address')->nullable();

            // Transport & Vessel Routing Details
            $table->string('vessel_name', 100)->nullable();
            $table->string('voyage_no', 50)->nullable();
            $table->string('port_of_loading', 120)->nullable();
            $table->string('port_of_discharge', 120)->nullable();
            $table->string('place_of_receipt', 120)->nullable();
            $table->string('place_of_delivery', 120)->nullable();

            // Terms & Commercials
            $table->string('freight_term', 20)->default('PREPAID')->comment('PREPAID, COLLECT');
            $table->string('freight_payable_at', 120)->nullable();
            $table->unsignedSmallInteger('number_of_original_bl')->default(3);
            $table->string('issue_place', 120)->nullable();
            $table->date('issue_date')->nullable();
            $table->date('shipped_on_board_date')->nullable();

            // Remarks & Carrier clauses
            $table->text('remarks')->nullable();
            $table->text('clauses')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->restrictOnUpdate();
            $table->timestamps();

            $table->unique(['company_id', 'document_number'], 'uq_shipment_doc_company_number');
            $table->index(['company_id', 'shipment_id', 'document_type_id'], 'idx_shipment_docs_lookup');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipment_documents');
    }
};
