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
        Schema::create('carrier_api_configs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete()->restrictOnUpdate();
            
            $table->string('carrier_code', 30)->index();
            $table->string('carrier_name', 100);
            $table->string('adapter_type', 30)->default('OCEAN_DCSA')->comment('OCEAN_DCSA, AIR_ONE_RECORD, GENERIC_WEBHOOK');
            $table->string('auth_secret', 100)->nullable();
            $table->string('webhook_url', 255)->nullable();
            $table->string('status', 20)->default('ACTIVE')->comment('ACTIVE, INACTIVE');
            
            $table->unsignedInteger('events_count')->default(0);
            $table->dateTime('last_event_at')->nullable();
            
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete()->restrictOnUpdate();
            $table->timestamps();
        });

        Schema::create('logistics_webhook_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete()->restrictOnUpdate();
            
            $table->foreignId('carrier_api_config_id')->nullable()->constrained('carrier_api_configs')->nullOnDelete()->restrictOnUpdate();
            $table->foreignId('shipment_id')->nullable()->constrained('shipments')->nullOnDelete()->restrictOnUpdate();
            
            $table->string('carrier_code', 30)->index();
            $table->string('transport_mode', 20)->default('OCEAN');
            $table->string('master_bl_no', 40)->nullable()->index();
            $table->string('container_number', 30)->nullable()->index();
            
            $table->string('event_code', 50)->index();
            $table->dateTime('event_time');
            $table->string('location_code', 20)->nullable();
            $table->string('location_name', 100)->nullable();
            $table->string('vessel_voyage', 100)->nullable();
            
            $table->longText('raw_payload')->nullable();
            $table->string('processing_status', 30)->default('PENDING')->comment('PENDING, PROCESSED, MATCH_FAILED, IGNORED');
            $table->text('processing_notes')->nullable();
            $table->dateTime('processed_at')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logistics_webhook_events');
        Schema::dropIfExists('carrier_api_configs');
    }
};
