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
        Schema::create('cfs_warehouses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete()->restrictOnUpdate();
            
            $table->string('warehouse_code', 30)->index();
            $table->string('warehouse_name', 120);
            $table->string('warehouse_type', 30)->default('CFS')->comment('CFS, BONDED, GENERAL');
            $table->string('address', 255)->nullable();
            $table->string('customs_sub_department_code', 20)->nullable()->comment('Mã chi cục Hải quan quản lý');
            $table->decimal('total_capacity_cbm', 12, 2)->default(5000.0);
            $table->decimal('total_area_sqm', 12, 2)->default(2500.0);
            $table->string('status', 20)->default('ACTIVE')->comment('ACTIVE, INACTIVE');
            
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete()->restrictOnUpdate();
            $table->timestamps();
        });

        Schema::create('cfs_warehouse_locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warehouse_id')->constrained('cfs_warehouses')->cascadeOnDelete()->restrictOnUpdate();
            
            $table->string('zone_code', 20)->index()->comment('ZONE_A, ZONE_B, COOL_ZONE, HAZMAT');
            $table->string('rack_number', 20)->nullable()->comment('Kệ R01..R20');
            $table->string('bin_number', 20)->nullable()->comment('Ô B01..B10');
            $table->string('location_code', 40)->index()->comment('A-R01-B01');
            $table->decimal('max_cbm', 10, 2)->default(25.0);
            $table->decimal('current_cbm', 10, 2)->default(0.0);
            $table->boolean('is_occupied')->default(false);
            $table->string('status', 20)->default('AVAILABLE')->comment('AVAILABLE, FULL, MAINTENANCE');
            
            $table->timestamps();
        });

        Schema::create('cfs_inbound_receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('warehouse_id')->constrained('cfs_warehouses')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('shipment_id')->nullable()->constrained('shipments')->nullOnDelete()->restrictOnUpdate();
            $table->foreignId('customer_id')->nullable()->constrained('business_partners')->nullOnDelete()->restrictOnUpdate();
            
            $table->string('tally_number', 40)->unique()->index();
            $table->dateTime('receipt_date');
            $table->string('receipt_type', 30)->default('INBOUND_LCL_EXPORT')->comment('INBOUND_LCL_EXPORT, STRIPPED_LCL_IMPORT, BONDED_STORAGE');
            
            $table->string('hbl_number', 50)->nullable()->index();
            $table->string('mbl_number', 50)->nullable()->index();
            $table->string('shipper_name', 150)->nullable();
            $table->string('consignee_name', 150)->nullable();
            $table->text('commodity_description')->nullable();
            $table->string('package_type', 30)->default('CARTON');
            
            // Physical quantities & Tally verification
            $table->unsignedInteger('declared_pieces')->default(0);
            $table->unsignedInteger('received_pieces')->default(0);
            $table->unsignedInteger('damaged_pieces')->default(0);
            $table->unsignedInteger('shortage_pieces')->default(0);
            $table->decimal('gross_weight_kg', 12, 2)->default(0);
            $table->decimal('volume_cbm', 12, 3)->default(0);
            
            // Storage placement
            $table->foreignId('warehouse_location_id')->nullable()->constrained('cfs_warehouse_locations')->nullOnDelete()->restrictOnUpdate();
            $table->string('location_code_snapshot', 40)->nullable();
            
            // Billing & storage fee calculation
            $table->unsignedSmallInteger('free_storage_days')->default(5);
            $table->date('storage_last_free_day')->nullable();
            $table->decimal('daily_storage_rate_per_cbm', 12, 2)->default(25000.0)->comment('Đơn giá lưu kho VND/CBM/ngày');
            $table->decimal('handling_in_fee', 14, 2)->default(0);
            $table->decimal('total_storage_fee', 14, 2)->default(0);
            $table->dateTime('released_at')->nullable();
            
            // Status & Tally details
            $table->string('status', 30)->default('RECEIVED')->comment('RECEIVED, STORED, STUFFED, RELEASED, CANCELLED');
            $table->string('tally_clerk_name', 100)->nullable();
            $table->string('driver_name', 100)->nullable();
            $table->string('truck_plate', 30)->nullable();
            $table->text('condition_remarks')->nullable()->comment('Ghi chú tình trạng rách vỡ, móp méo, ướt nước');
            
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete()->restrictOnUpdate();
            $table->timestamps();
        });

        Schema::create('cfs_stuffing_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('warehouse_id')->constrained('cfs_warehouses')->restrictOnDelete()->restrictOnUpdate();
            
            $table->string('stuffing_number', 40)->unique()->index();
            $table->string('plan_type', 30)->default('CONSOLIDATION_STUFFING')->comment('CONSOLIDATION_STUFFING, DECONSOLIDATION_STRIPPING');
            
            $table->string('container_number', 30)->index();
            $table->string('seal_number', 30)->nullable();
            $table->string('container_type', 20)->default('40HC');
            $table->string('master_bl_no', 50)->nullable()->index();
            $table->string('vessel_voyage', 100)->nullable();
            $table->string('destination_port', 100)->nullable();
            
            $table->dateTime('scheduled_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            
            $table->decimal('total_cbm', 12, 3)->default(0);
            $table->decimal('total_gross_weight_kg', 12, 2)->default(0);
            $table->unsignedInteger('total_packages')->default(0);
            
            $table->string('status', 30)->default('PLANNED')->comment('PLANNED, IN_PROGRESS, COMPLETED, CANCELLED');
            $table->string('supervisor_name', 100)->nullable();
            $table->text('stuffing_notes')->nullable();
            
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete()->restrictOnUpdate();
            $table->timestamps();
        });

        Schema::create('cfs_stuffing_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stuffing_plan_id')->constrained('cfs_stuffing_plans')->cascadeOnDelete()->restrictOnUpdate();
            $table->foreignId('inbound_receipt_id')->constrained('cfs_inbound_receipts')->restrictOnDelete()->restrictOnUpdate();
            
            $table->string('hbl_number', 50)->nullable()->index();
            $table->unsignedInteger('packages_stuffed')->default(0);
            $table->decimal('stuffed_cbm', 10, 3)->default(0);
            $table->decimal('stuffed_weight_kg', 10, 2)->default(0);
            $table->unsignedSmallInteger('sequence_order')->default(1);
            $table->string('notes', 255)->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cfs_stuffing_items');
        Schema::dropIfExists('cfs_stuffing_plans');
        Schema::dropIfExists('cfs_inbound_receipts');
        Schema::dropIfExists('cfs_warehouse_locations');
        Schema::dropIfExists('cfs_warehouses');
    }
};
