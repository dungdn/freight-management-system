<?php

namespace App\Models;

use App\Models\Traits\BelongsToBranch;
use App\Models\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CarrierApiConfig extends Model
{
    use HasFactory, BelongsToCompany, BelongsToBranch;

    protected $fillable = [
        'company_id',
        'branch_id',
        'carrier_code',
        'carrier_name',
        'adapter_type',
        'auth_secret',
        'webhook_url',
        'status',
        'events_count',
        'last_event_at',
        'created_by',
    ];

    protected $casts = [
        'last_event_at' => 'datetime',
    ];

    public function events(): HasMany
    {
        return $this->hasMany(LogisticsWebhookEvent::class, 'carrier_api_config_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getIsActiveAttribute(): bool
    {
        return $this->status === 'ACTIVE';
    }

    public function getProtocolAttribute(): string
    {
        return match ($this->adapter_type) {
            'OCEAN_DCSA' => 'DCSA',
            'AIR_ONE_RECORD' => 'IATA_ONE_RECORD',
            default => 'WEBHOOK',
        };
    }

    public function getTransportModeAttribute(): string
    {
        return $this->adapter_type === 'AIR_ONE_RECORD' ? 'AIR' : 'OCEAN';
    }
}
