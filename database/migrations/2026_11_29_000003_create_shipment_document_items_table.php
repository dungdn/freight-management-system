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
        Schema::create('shipment_document_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_document_id')
                ->constrained('shipment_documents')
                ->cascadeOnDelete()
                ->restrictOnUpdate();
            $table->string('container_number', 30)->nullable();
            $table->string('seal_number', 30)->nullable();
            $table->string('package_type', 40)->nullable()->comment('Cartons, Pallets, Packages');
            $table->decimal('package_count', 19, 4)->default(1);
            $table->text('description_of_goods')->nullable();
            $table->text('marks_and_numbers')->nullable();
            $table->decimal('gross_weight_kg', 19, 4)->default(0);
            $table->decimal('measurement_cbm', 19, 4)->default(0);
            $table->timestamps();

            $table->index('shipment_document_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipment_document_items');
    }
};
