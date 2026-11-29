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
        Schema::create('shipment_document_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_document_id')
                ->constrained('shipment_documents')
                ->cascadeOnDelete()
                ->restrictOnUpdate();
            $table->unsignedSmallInteger('revision_number')->default(1);
            $table->json('document_snapshot')->comment('Full document header and lines snapshot');
            $table->string('status', 20)->default('ISSUED');
            $table->text('change_summary')->nullable();
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->restrictOnUpdate();
            $table->timestamps();

            $table->unique(['shipment_document_id', 'revision_number'], 'uq_doc_revision');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipment_document_revisions');
    }
};
