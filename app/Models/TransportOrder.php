<?php

namespace App\Models;

use App\Models\Traits\BelongsToBranch;
use App\Models\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransportOrder extends Model
{
    use HasFactory, BelongsToCompany, BelongsToBranch;

    protected $fillable = [
        'company_id',
        'branch_id',
        'order_number',
        'shipment_id',
        'transporter_partner_id',
        'status',
        'transport_type',
        'vehicle_plate',
        'trailer_plate',
        'driver_name',
        'driver_phone',
        'driver_license_no',
        'container_number',
        'seal_number',
        'equipment_type',
        'cargo_weight_kg',
        'pickup_location_id',
        'pickup_address',
        'pickup_time',
        'delivery_location_id',
        'delivery_address',
        'delivery_time',
        'actual_pickup_at',
        'actual_delivery_at',
        'pod_signed_by',
        'pod_signed_at',
        'pod_document_reference',
        'pod_remarks',
        'special_instructions',
        'created_by',
    ];

    protected $casts = [
        'pickup_time' => 'datetime',
        'delivery_time' => 'datetime',
        'actual_pickup_at' => 'datetime',
        'actual_delivery_at' => 'datetime',
        'pod_signed_at' => 'datetime',
        'cargo_weight_kg' => 'decimal:2',
    ];

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class, 'shipment_id');
    }

    public function transporter(): BelongsTo
    {
        return $this->belongsTo(BusinessPartner::class, 'transporter_partner_id');
    }

    public function pickupLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'pickup_location_id');
    }

    public function deliveryLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'delivery_location_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
