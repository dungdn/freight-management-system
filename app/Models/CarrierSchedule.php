<?php

namespace App\Models;

use App\Models\Traits\BelongsToBranch;
use App\Models\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CarrierSchedule extends Model
{
    use HasFactory, BelongsToCompany, BelongsToBranch;

    protected $fillable = [
        'company_id',
        'branch_id',
        'schedule_code',
        'transport_mode',
        'carrier_partner_id',
        'service_name',
        'vessel_name',
        'voyage_no',
        'origin_port_id',
        'destination_port_id',
        'origin_airport_id',
        'destination_airport_id',
        'etd',
        'eta',
        'transit_days',
        'si_cutoff',
        'vgm_cutoff',
        'cy_cutoff',
        'cfs_cutoff',
        'actual_departure',
        'actual_arrival',
        'status',
        'is_delayed',
        'delay_days',
        'delay_reason',
        'terminal_berth',
        'remarks',
        'created_by',
    ];

    protected $casts = [
        'etd' => 'datetime',
        'eta' => 'datetime',
        'si_cutoff' => 'datetime',
        'vgm_cutoff' => 'datetime',
        'cy_cutoff' => 'datetime',
        'cfs_cutoff' => 'datetime',
        'actual_departure' => 'datetime',
        'actual_arrival' => 'datetime',
        'is_delayed' => 'boolean',
        'transit_days' => 'integer',
        'delay_days' => 'integer',
    ];

    public function carrier(): BelongsTo
    {
        return $this->belongsTo(BusinessPartner::class, 'carrier_partner_id');
    }

    public function originPort(): BelongsTo
    {
        return $this->belongsTo(Port::class, 'origin_port_id');
    }

    public function destinationPort(): BelongsTo
    {
        return $this->belongsTo(Port::class, 'destination_port_id');
    }

    public function originAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'origin_airport_id');
    }

    public function destinationAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'destination_airport_id');
    }

    public function delayAlerts(): HasMany
    {
        return $this->hasMany(ScheduleDelayAlert::class, 'carrier_schedule_id')->orderByDesc('id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getOriginDisplayAttribute(): string
    {
        if ($this->transport_mode === 'AIR') {
            return $this->originAirport ? "{$this->originAirport->iata_code} - {$this->originAirport->name}" : 'N/A';
        }

        return $this->originPort ? "{$this->originPort->unlocode} - {$this->originPort->name}" : 'N/A';
    }

    public function getDestinationDisplayAttribute(): string
    {
        if ($this->transport_mode === 'AIR') {
            return $this->destinationAirport ? "{$this->destinationAirport->iata_code} - {$this->destinationAirport->name}" : 'N/A';
        }

        return $this->destinationPort ? "{$this->destinationPort->unlocode} - {$this->destinationPort->name}" : 'N/A';
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'SCHEDULED' => ['class' => 'bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300 border border-blue-200 dark:border-blue-800', 'label' => 'Đã Lên Lịch (Scheduled)'],
            'OPEN' => ['class' => 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-800', 'label' => 'Đang Nhận Hàng (Open CY)'],
            'SAILING' => ['class' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 border border-amber-200 dark:border-amber-800', 'label' => 'Đang Hành Trình (Sailing)'],
            'ARRIVED' => ['class' => 'bg-green-50 text-green-700 dark:bg-green-950/40 dark:text-green-300 border border-green-200 dark:border-green-800', 'label' => 'Đã Đến Cảng (Arrived)'],
            'DELAYED' => ['class' => 'bg-rose-50 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300 border border-rose-200 dark:border-rose-800', 'label' => 'Trễ Lịch (Delayed)'],
            'CANCELLED' => ['class' => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300 border border-gray-300 dark:border-gray-700', 'label' => 'Hủy Chuyến (Cancelled)'],
            default => ['class' => 'bg-gray-50 text-gray-700 dark:bg-gray-800 dark:text-gray-300', 'label' => $this->status],
        };
    }
}
