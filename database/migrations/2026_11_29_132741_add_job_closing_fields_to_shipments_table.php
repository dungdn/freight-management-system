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
            $table->dateTime('operational_closed_at')->nullable()->after('completed_at')->comment('Thời điểm đóng vận hành (không cho sửa cargo/routing/legs)');
            $table->foreignId('operational_closed_by')->nullable()->after('operational_closed_at')->constrained('users')->nullOnDelete()->restrictOnUpdate();
            $table->dateTime('financial_closed_at')->nullable()->after('operational_closed_by')->comment('Thời điểm khóa sổ tài chính (chốt PnL, khóa charges/invoices)');
            $table->foreignId('financial_closed_by')->nullable()->after('financial_closed_at')->constrained('users')->nullOnDelete()->restrictOnUpdate();
            $table->decimal('final_revenue_local', 19, 4)->default(0)->after('financial_closed_by');
            $table->decimal('final_cost_local', 19, 4)->default(0)->after('final_revenue_local');
            $table->decimal('final_gross_profit_local', 19, 4)->default(0)->after('final_cost_local');
            $table->decimal('final_profit_margin_percent', 8, 2)->default(0)->after('final_gross_profit_local');
            $table->text('closing_notes')->nullable()->after('final_profit_margin_percent');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropForeign(['operational_closed_by']);
            $table->dropForeign(['financial_closed_by']);
            $table->dropColumn([
                'operational_closed_at',
                'operational_closed_by',
                'financial_closed_at',
                'financial_closed_by',
                'final_revenue_local',
                'final_cost_local',
                'final_gross_profit_local',
                'final_profit_margin_percent',
                'closing_notes',
            ]);
        });
    }
};
