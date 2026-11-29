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
        Schema::create('container_trackings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('shipment_id')->constrained('shipments')->cascadeOnDelete()->restrictOnUpdate();
            $table->foreignId('cargo_item_id')->nullable()->constrained('shipment_cargo_items')->nullOnDelete()->restrictOnUpdate();
            $table->string('container_number', 30)->index();
            $table->string('seal_number', 30)->nullable();
            $table->foreignId('container_type_id')->nullable()->constrained('container_types')->nullOnDelete()->restrictOnUpdate();
            
            // Movement Stage / Status
            $table->string('status', 30)->default('ON_VESSEL')->comment(
                'ON_VESSEL, DISCHARGED, GATE_OUT_PORT, DELIVERED_FACTORY, UNSTUFFED, RETURNED_EMPTY, AT_DEPOT, DETENTION_EXPIRED'
            );

            // Terminal / Port / Depot Locations
            $table->string('discharge_port', 100)->nullable()->comment('Cảng dỡ hàng (e.g. Cát Lái, Tân Cảng Cái Mép, Hải Phòng)');
            $table->string('empty_return_depot', 100)->nullable()->comment('Bãi hạ vỏ rỗng chỉ định (e.g. Depot Tân Cảng Suối Tiên, Depot Sotrans)');
            
            // Critical Operational Timestamps
            $table->dateTime('vessel_ata')->nullable()->comment('Thời điểm tàu cập cảng thực tế');
            $table->dateTime('discharged_at')->nullable()->comment('Thời điểm dỡ container khỏi tàu xuống bãi cảng');
            $table->dateTime('gate_out_at')->nullable()->comment('Thời điểm kéo container ra khỏi cảng');
            $table->dateTime('unstuffed_at')->nullable()->comment('Thời điểm rút ruột container tại kho/nhà máy');
            $table->dateTime('empty_returned_at')->nullable()->comment('Thời điểm trả vỏ rỗng về bãi chỉ định');

            // Free Time & Demurrage / Detention Policies
            $table->unsignedSmallInteger('demurrage_free_days')->default(7)->comment('Số ngày miễn phí lưu bãi cảng (DEM)');
            $table->date('demurrage_last_free_day')->nullable()->comment('Hạn cuối miễn phí lưu bãi');
            $table->decimal('demurrage_daily_rate', 19, 4)->default(35.0)->comment('Phí phạt lưu bãi/ngày (USD)');
            $table->unsignedSmallInteger('demurrage_overdue_days')->default(0);
            $table->decimal('demurrage_charge_amount', 19, 4)->default(0);

            $table->unsignedSmallInteger('detention_free_days')->default(7)->comment('Số ngày miễn phí giữ vỏ/mượn vỏ (DET)');
            $table->date('detention_last_free_day')->nullable()->comment('Hạn cuối miễn phí giữ vỏ');
            $table->decimal('detention_daily_rate', 19, 4)->default(45.0)->comment('Phí phạt lưu vỏ/ngày (USD)');
            $table->unsignedSmallInteger('detention_overdue_days')->default(0);
            $table->decimal('detention_charge_amount', 19, 4)->default(0);

            // Empty Return EIR / Inspection
            $table->string('eir_number', 50)->nullable()->comment('Số phiếu hạ vỏ rỗng (Equipment Interchange Receipt)');
            $table->string('container_condition', 30)->default('SOUND')->comment('SOUND (Tốt), DAMAGED (Hư hỏng), DIRTY (Cần vệ sinh)');
            $table->decimal('damage_repair_cost', 19, 4)->default(0)->comment('Chi phí sửa chữa/vệ sinh vỏ phát sinh');
            $table->text('inspection_notes')->nullable();
            
            $table->timestamps();

            $table->unique(['shipment_id', 'container_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('container_trackings');
    }
};
