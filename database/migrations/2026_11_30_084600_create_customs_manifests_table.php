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
        Schema::create('customs_manifests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('shipment_id')->constrained('shipments')->cascadeOnDelete()->restrictOnUpdate();
            
            $table->string('manifest_ref_no', 40)->unique();
            $table->string('declaration_type', 30)->default('VNACCS_OCEAN')->comment('VNACCS_OCEAN, VNACCS_AIR, EDIFACT_CUSCAR');
            $table->string('customs_sub_department_code', 20)->default('02CI')->comment('Mã Chi cục Hải quan (e.g. 02CI - Cát Lái, 01B1 - Nội Bài)');
            $table->string('carrier_code', 30)->nullable();
            
            // Conveyance info
            $table->string('vessel_name', 100)->nullable();
            $table->string('voyage_no', 50)->nullable();
            $table->string('call_sign', 30)->nullable();
            $table->string('imo_number', 30)->nullable();
            $table->string('flight_no', 30)->nullable();
            
            $table->date('departure_date')->nullable();
            $table->date('arrival_date')->nullable();
            
            $table->string('port_of_loading', 20)->nullable();
            $table->string('port_of_discharge', 20)->nullable();
            
            // Summary Totals
            $table->unsignedInteger('total_packages')->default(0);
            $table->decimal('total_gross_weight_kg', 14, 4)->default(0);
            $table->decimal('total_volume_cbm', 14, 4)->default(0);
            $table->unsignedSmallInteger('total_containers')->default(0);
            
            // Status & Transmission
            $table->string('status', 30)->default('DRAFT')->comment('DRAFT, VALIDATED, SUBMITTED, ACCEPTED, REJECTED');
            $table->longText('submission_xml')->nullable();
            $table->string('nsw_declaration_id', 60)->nullable()->comment('Số tiếp nhận hồ sơ Một Cửa Quốc Gia (NSW)');
            $table->dateTime('submitted_at')->nullable();
            $table->dateTime('cleared_at')->nullable();
            $table->text('customs_feedback')->nullable();
            
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete()->restrictOnUpdate();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customs_manifests');
    }
};
