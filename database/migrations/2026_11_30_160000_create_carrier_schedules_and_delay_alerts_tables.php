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
        Schema::create('carrier_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('schedule_code', 40);
            $table->string('transport_mode', 20)->default('OCEAN')->comment('OCEAN, AIR');
            $table->foreignId('carrier_partner_id')->nullable()->constrained('business_partners')->nullOnDelete();
            $table->string('service_name', 120)->nullable()->comment('Route / Service Loop e.g. TPX, Intra-Asia Loop 1');
            $table->string('vessel_name', 120)->nullable()->comment('Vessel or Aircraft model e.g. ONE APUS, A350');
            $table->string('voyage_no', 60)->nullable()->comment('Voyage or Flight Number e.g. 2601E, VN814');
            $table->foreignId('origin_port_id')->nullable()->constrained('ports')->nullOnDelete();
            $table->foreignId('destination_port_id')->nullable()->constrained('ports')->nullOnDelete();
            $table->foreignId('origin_airport_id')->nullable()->constrained('airports')->nullOnDelete();
            $table->foreignId('destination_airport_id')->nullable()->constrained('airports')->nullOnDelete();
            $table->dateTime('etd')->comment('Estimated Time of Departure');
            $table->dateTime('eta')->comment('Estimated Time of Arrival');
            $table->integer('transit_days')->default(0);
            $table->dateTime('si_cutoff')->nullable()->comment('Shipping Instruction Cut-off');
            $table->dateTime('vgm_cutoff')->nullable()->comment('Verified Gross Mass Cut-off');
            $table->dateTime('cy_cutoff')->nullable()->comment('Container Yard Gate-in Cut-off');
            $table->dateTime('cfs_cutoff')->nullable()->comment('CFS Receiving Cut-off');
            $table->dateTime('actual_departure')->nullable()->comment('Actual Time of Departure (ATD)');
            $table->dateTime('actual_arrival')->nullable()->comment('Actual Time of Arrival (ATA)');
            $table->string('status', 30)->default('SCHEDULED')->comment('SCHEDULED, OPEN, SAILING, ARRIVED, DELAYED, CANCELLED');
            $table->boolean('is_delayed')->default(false);
            $table->integer('delay_days')->default(0);
            $table->string('delay_reason', 255)->nullable();
            $table->string('terminal_berth', 120)->nullable()->comment('Berth/Terminal assignment');
            $table->text('remarks')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['company_id', 'schedule_code'], 'uq_company_schedule_code');
            $table->index(['company_id', 'carrier_partner_id', 'status'], 'idx_carrier_schedules_search');
            $table->index(['company_id', 'vessel_name', 'voyage_no'], 'idx_carrier_vessel_voyage');
            $table->index(['etd', 'eta'], 'idx_carrier_schedules_dates');
        });

        Schema::create('schedule_delay_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('carrier_schedule_id')->constrained('carrier_schedules')->cascadeOnDelete();
            $table->string('alert_reference', 50);
            $table->dateTime('original_etd')->nullable();
            $table->dateTime('revised_etd')->nullable();
            $table->dateTime('original_eta')->nullable();
            $table->dateTime('revised_eta')->nullable();
            $table->integer('delay_hours')->default(0);
            $table->integer('delay_days')->default(0);
            $table->string('delay_reason', 255);
            $table->text('impact_summary')->nullable();
            $table->integer('impacted_shipments_count')->default(0);
            $table->integer('impacted_bookings_count')->default(0);
            $table->integer('notified_customers_count')->default(0);
            $table->string('status', 30)->default('PENDING')->comment('PENDING, NOTIFIED, RESOLVED, DISMISSED');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['company_id', 'alert_reference'], 'uq_company_alert_ref');
            $table->index(['carrier_schedule_id', 'status'], 'idx_delay_schedule_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedule_delay_alerts');
        Schema::dropIfExists('carrier_schedules');
    }
};
