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
        Schema::create('transport_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')
                ->constrained('companies')
                ->restrictOnDelete()
                ->restrictOnUpdate();
            $table->foreignId('branch_id')
                ->nullable()
                ->constrained('branches')
                ->nullOnDelete()
                ->restrictOnUpdate();
            $table->string('order_number', 40);
            $table->foreignId('shipment_id')
                ->nullable()
                ->constrained('shipments')
                ->nullOnDelete()
                ->restrictOnUpdate();
            $table->foreignId('transporter_partner_id')
                ->nullable()
                ->constrained('business_partners')
                ->nullOnDelete()
                ->restrictOnUpdate();
            $table->string('status', 20)->default('PLANNED')->comment('PLANNED, DISPATCHED, IN_TRANSIT, DELIVERED, COMPLETED, CANCELLED');
            $table->string('transport_type', 30)->default('CONTAINER_DRAYAGE')->comment('CONTAINER_DRAYAGE, CFS_TRUCKING, CROSS_BORDER, AIRPORT_TRANSFER');

            // Vehicle & Driver Details
            $table->string('vehicle_plate', 30)->nullable();
            $table->string('trailer_plate', 30)->nullable();
            $table->string('driver_name', 100)->nullable();
            $table->string('driver_phone', 30)->nullable();
            $table->string('driver_license_no', 50)->nullable();

            // Cargo & Container specifics
            $table->string('container_number', 30)->nullable();
            $table->string('seal_number', 30)->nullable();
            $table->string('equipment_type', 20)->default('40HC');
            $table->decimal('cargo_weight_kg', 12, 2)->nullable();

            // Route & Timing
            $table->foreignId('pickup_location_id')
                ->nullable()
                ->constrained('locations')
                ->nullOnDelete()
                ->restrictOnUpdate();
            $table->string('pickup_address', 255)->nullable();
            $table->dateTime('pickup_time')->nullable();

            $table->foreignId('delivery_location_id')
                ->nullable()
                ->constrained('locations')
                ->nullOnDelete()
                ->restrictOnUpdate();
            $table->string('delivery_address', 255)->nullable();
            $table->dateTime('delivery_time')->nullable();

            $table->dateTime('actual_pickup_at')->nullable();
            $table->dateTime('actual_delivery_at')->nullable();

            // Proof of Delivery (POD)
            $table->string('pod_signed_by', 100)->nullable();
            $table->dateTime('pod_signed_at')->nullable();
            $table->string('pod_document_reference', 100)->nullable();
            $table->text('pod_remarks')->nullable();

            $table->text('special_instructions')->nullable();
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->restrictOnUpdate();
            $table->timestamps();

            $table->unique(['company_id', 'order_number'], 'uq_transport_order_company_number');
            $table->index(['company_id', 'status']);
            $table->index(['company_id', 'shipment_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transport_orders');
    }
};
