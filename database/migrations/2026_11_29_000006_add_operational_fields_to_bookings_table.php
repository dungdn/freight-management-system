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
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('vessel_name', 100)->nullable()->after('booking_reference');
            $table->string('voyage_no', 50)->nullable()->after('vessel_name');
            $table->foreignId('pol_location_id')
                ->nullable()
                ->after('voyage_no')
                ->constrained('locations')
                ->nullOnDelete()
                ->restrictOnUpdate();
            $table->foreignId('pod_location_id')
                ->nullable()
                ->after('pol_location_id')
                ->constrained('locations')
                ->nullOnDelete()
                ->restrictOnUpdate();
            $table->dateTime('etd')->nullable()->after('pod_location_id');
            $table->dateTime('eta')->nullable()->after('etd');
            $table->dateTime('si_cutoff')->nullable()->after('eta')->comment('Shipping Instructions Cut-off');
            $table->dateTime('vgm_cutoff')->nullable()->after('si_cutoff')->comment('Verified Gross Mass Cut-off');
            $table->dateTime('cy_cutoff')->nullable()->after('vgm_cutoff')->comment('Container Yard / Gate-in Cut-off');
            $table->string('equipment_summary', 120)->nullable()->after('cy_cutoff')->comment('e.g. 2x40HC, 1x20GP');
            $table->string('empty_pickup_depot', 190)->nullable()->after('equipment_summary')->comment('Depot to release empty container');
            $table->string('full_return_terminal', 190)->nullable()->after('empty_pickup_depot')->comment('Terminal to gate-in full container');
            $table->text('remarks')->nullable()->after('full_return_terminal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['pol_location_id']);
            $table->dropForeign(['pod_location_id']);
            $table->dropColumn([
                'vessel_name',
                'voyage_no',
                'pol_location_id',
                'pod_location_id',
                'etd',
                'eta',
                'si_cutoff',
                'vgm_cutoff',
                'cy_cutoff',
                'equipment_summary',
                'empty_pickup_depot',
                'full_return_terminal',
                'remarks',
            ]);
        });
    }
};
