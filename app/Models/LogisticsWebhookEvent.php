<?php

namespace App\Models;

use App\Models\Traits\BelongsToBranch;
use App\Models\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogisticsWebhookEvent extends Model
{
    use HasFactory, BelongsToCompany, BelongsToBranch;

    protected $fillable = [
        'company_id',
        'branch_id',
        'carrier_api_config_id',
        'shipment_id',
        'carrier_code',
        'transport_mode',
        'master_bl_no',
        'container_number',
        'event_code',
        'event_time',
        'location_code',
        'location_name',
        'vessel_voyage',
        'raw_payload',
        'processing_status',
        'processing_notes',
        'processed_at',
    ];

    protected $casts = [
        'event_time' => 'datetime',
        'processed_at' => 'datetime',
    ];

    public function carrierConfig(): BelongsTo
    {
        return $this->belongsTo(CarrierApiConfig::class, 'carrier_api_config_id');
    }

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class, 'shipment_id');
    }
}
