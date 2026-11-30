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
        Schema::create('freight_tariffs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete()->restrictOnUpdate();
            
            $table->string('tariff_code', 30)->unique()->index();
            $table->string('tariff_name', 150);
            $table->string('rate_type', 20)->default('SELLING')->comment('BUYING (Hãng tàu/Vendors), SELLING (Khách hàng)');
            $table->string('transport_mode', 20)->default('OCEAN')->comment('OCEAN, AIR, ROAD');
            
            $table->foreignId('carrier_partner_id')->nullable()->constrained('business_partners')->nullOnDelete()->restrictOnUpdate();
            $table->foreignId('customer_partner_id')->nullable()->constrained('business_partners')->nullOnDelete()->restrictOnUpdate();
            
            $table->foreignId('origin_location_id')->nullable()->constrained('locations')->nullOnDelete()->restrictOnUpdate();
            $table->foreignId('destination_location_id')->nullable()->constrained('locations')->nullOnDelete()->restrictOnUpdate();
            $table->string('origin_port_code', 20)->index()->nullable()->comment('UN/LOCODE e.g. VNSGN, VNHPH');
            $table->string('destination_port_code', 20)->index()->nullable()->comment('UN/LOCODE e.g. USLAX, DEHAM, SIN');
            
            $table->foreignId('currency_id')->nullable()->constrained('currencies')->nullOnDelete()->restrictOnUpdate();
            $table->string('currency_code', 10)->default('USD');
            
            $table->unsignedSmallInteger('transit_time_days')->default(0);
            $table->string('routing_details', 255)->nullable();
            
            $table->date('valid_from');
            $table->date('valid_to');
            $table->string('status', 20)->default('ACTIVE')->comment('DRAFT, ACTIVE, EXPIRED, SUSPENDED');
            $table->text('notes')->nullable();
            
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete()->restrictOnUpdate();
            $table->timestamps();
        });

        Schema::create('freight_tariff_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('freight_tariff_id')->constrained('freight_tariffs')->cascadeOnDelete()->restrictOnUpdate();
            $table->foreignId('charge_code_id')->nullable()->constrained('charge_codes')->nullOnDelete()->restrictOnUpdate();
            
            $table->string('charge_name', 120);
            $table->string('charge_type', 30)->default('FREIGHT')->comment('FREIGHT, SURCHARGE, LOCAL_CHARGE');
            $table->string('rate_basis', 30)->default('PER_40HC')->comment('PER_20GP, PER_40GP, PER_40HC, PER_CBM, PER_KG_NORMAL, PER_KG_45PLUS, PER_KG_100PLUS, PER_KG_300PLUS, PER_KG_500PLUS, PER_TRIP');
            
            $table->decimal('unit_price', 14, 2)->default(0);
            $table->string('currency_code', 10)->default('USD');
            $table->decimal('min_amount', 14, 2)->default(0);
            $table->boolean('is_mandatory')->default(true);
            $table->string('notes', 255)->nullable();
            
            $table->timestamps();
        });

        Schema::create('tariff_surcharge_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete()->restrictOnUpdate();
            
            $table->string('surcharge_code', 30)->index();
            $table->string('surcharge_name', 120);
            $table->string('transport_mode', 20)->default('OCEAN');
            
            $table->foreignId('applicable_carrier_id')->nullable()->constrained('business_partners')->nullOnDelete()->restrictOnUpdate();
            $table->foreignId('applicable_location_id')->nullable()->constrained('locations')->nullOnDelete()->restrictOnUpdate();
            
            $table->string('rate_basis', 30)->default('PER_CONTAINER')->comment('PER_CONTAINER, PER_CBM, PER_KG, PER_SHIPMENT');
            $table->decimal('unit_price', 14, 2)->default(0);
            $table->string('currency_code', 10)->default('USD');
            $table->boolean('is_active')->default(true);
            
            $table->date('effective_from')->nullable();
            $table->date('effective_to')->nullable();
            $table->string('notes', 255)->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tariff_surcharge_rules');
        Schema::dropIfExists('freight_tariff_lines');
        Schema::dropIfExists('freight_tariffs');
    }
};
