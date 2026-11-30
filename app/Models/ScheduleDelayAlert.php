<?php

namespace App\Models;

use App\Models\Traits\BelongsToBranch;
use App\Models\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScheduleDelayAlert extends Model
{
    use HasFactory, BelongsToCompany, BelongsToBranch;

    protected $fillable = [
        'company_id',
        'branch_id',
        'carrier_schedule_id',
        'alert_reference',
        'original_etd',
        'revised_etd',
        'original_eta',
        'revised_eta',
        'delay_hours',
        'delay_days',
        'delay_reason',
        'impact_summary',
        'impacted_shipments_count',
        'impacted_bookings_count',
        'notified_customers_count',
        'status',
        'created_by',
    ];

    protected $casts = [
        'original_etd' => 'datetime',
        'revised_etd' => 'datetime',
        'original_eta' => 'datetime',
        'revised_eta' => 'datetime',
        'delay_hours' => 'integer',
        'delay_days' => 'integer',
        'impacted_shipments_count' => 'integer',
        'impacted_bookings_count' => 'integer',
        'notified_customers_count' => 'integer',
    ];

    public function carrierSchedule(): BelongsTo
    {
        return $this->belongsTo(CarrierSchedule::class, 'carrier_schedule_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'PENDING' => ['class' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 border border-amber-200 dark:border-amber-800', 'label' => 'Chờ Xử Lý (Pending)'],
            'NOTIFIED' => ['class' => 'bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300 border border-blue-200 dark:border-blue-800', 'label' => 'Đã Thông Báo (Notified)'],
            'RESOLVED' => ['class' => 'bg-green-50 text-green-700 dark:bg-green-950/40 dark:text-green-300 border border-green-200 dark:border-green-800', 'label' => 'Đã Đồng Bộ (Resolved)'],
            'DISMISSED' => ['class' => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300 border border-gray-300 dark:border-gray-700', 'label' => 'Bỏ Qua (Dismissed)'],
            default => ['class' => 'bg-gray-50 text-gray-700 dark:bg-gray-800 dark:text-gray-300', 'label' => $this->status],
        };
    }
}
