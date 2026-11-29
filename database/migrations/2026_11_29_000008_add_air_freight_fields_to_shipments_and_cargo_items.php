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
        Schema::table('shipments', function (Blueprint $table) {
            $table->string('flight_no', 50)->nullable()->after('voyage_no')->comment('Flight Number, e.g. VN416, KE684');
            $table->date('flight_date')->nullable()->after('flight_no');
            $table->foreignId('origin_airport_id')
                ->nullable()
                ->after('destination_location_id')
                ->constrained('airports')
                ->nullOnDelete()
                ->restrictOnUpdate();
            $table->foreignId('destination_airport_id')
                ->nullable()
                ->after('origin_airport_id')
                ->constrained('airports')
                ->nullOnDelete()
                ->restrictOnUpdate();
            $table->string('awb_prefix', 10)->nullable()->after('house_bl_no')->comment('3-digit IATA airline prefix, e.g. 738, 180');
            $table->decimal('chargeable_weight_kg', 19, 4)->nullable()->after('awb_prefix')->comment('IATA Chargeable weight = max(Gross Wt, Volumetric Wt)');
            $table->string('air_terminal', 120)->nullable()->after('chargeable_weight_kg')->comment('Air cargo terminal, e.g. TCS (SGN), SCSC (SGN), NCTS (HAN), ALSC (HAN)');
            $table->string('cargo_security_status', 50)->nullable()->default('SPX')->after('air_terminal')->comment('SPX (Passenger), SCO (Cargo Only), NSC (Non-secure)');
            $table->dateTime('awb_cutoff')->nullable()->after('cargo_security_status')->comment('Air Waybill documentation cut-off');
        });

        Schema::table('shipment_cargo_items', function (Blueprint $table) {
            $table->decimal('length_cm', 10, 2)->nullable()->after('package_count');
            $table->decimal('width_cm', 10, 2)->nullable()->after('length_cm');
            $table->decimal('height_cm', 10, 2)->nullable()->after('width_cm');
            $table->decimal('volumetric_weight_kg', 19, 4)->nullable()->after('height_cm')->comment('(L x W x H / 6000) * count');
            $table->decimal('chargeable_weight_kg', 19, 4)->nullable()->after('volumetric_weight_kg')->comment('max(gross_weight_kg, volumetric_weight_kg)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shipment_cargo_items', function (Blueprint $table) {
            $table->dropColumn([
                'length_cm',
                'width_cm',
                'height_cm',
                'volumetric_weight_kg',
                'chargeable_weight_kg',
            ]);
        });

        Schema::table('shipments', function (Blueprint $table) {
            $table->dropForeign(['origin_airport_id']);
            $table->dropForeign(['destination_airport_id']);
            $table->dropColumn([
                'flight_no',
                'flight_date',
                'origin_airport_id',
                'destination_airport_id',
                'awb_prefix',
                'chargeable_weight_kg',
                'air_terminal',
                'cargo_security_status',
                'awb_cutoff',
            ]);
        });
    }
};
