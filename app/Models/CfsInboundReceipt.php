<?php

namespace App\Models;

use App\Models\Traits\BelongsToBranch;
use App\Models\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CfsInboundReceipt extends Model
{
    use HasFactory, BelongsToCompany, BelongsToBranch;

    protected $fillable = [
        'company_id',
        'branch_id',
        'warehouse_id',
        'shipment_id',
        'customer_id',
        'tally_number',
        'receipt_date',
        'receipt_type',
        'hbl_number',
        'mbl_number',
        'shipper_name',
        'consignee_name',
        'commodity_description',
        'package_type',
        'declared_pieces',
        'received_pieces',
        'damaged_pieces',
        'shortage_pieces',
        'gross_weight_kg',
        'volume_cbm',
        'warehouse_location_id',
        'location_code_snapshot',
        'free_storage_days',
        'storage_last_free_day',
        'daily_storage_rate_per_cbm',
        'handling_in_fee',
        'total_storage_fee',
        'released_at',
        'status',
        'tally_clerk_name',
        'driver_name',
        'truck_plate',
        'condition_remarks',
        'received_by',
    ];

    protected $casts = [
        'receipt_date' => 'datetime',
        'released_at' => 'datetime',
        'storage_last_free_day' => 'date',
        'gross_weight_kg' => 'decimal:2',
        'volume_cbm' => 'decimal:3',
        'daily_storage_rate_per_cbm' => 'decimal:2',
        'handling_in_fee' => 'decimal:2',
        'total_storage_fee' => 'decimal:2',
        'declared_pieces' => 'integer',
        'received_pieces' => 'integer',
        'damaged_pieces' => 'integer',
        'shortage_pieces' => 'integer',
        'free_storage_days' => 'integer',
    ];

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(CfsWarehouse::class, 'warehouse_id');
    }

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class, 'shipment_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(BusinessPartner::class, 'customer_id');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(CfsWarehouseLocation::class, 'warehouse_location_id');
    }

    public function stuffingItems(): HasMany
    {
        return $this->hasMany(CfsStuffingItem::class, 'inbound_receipt_id');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}
