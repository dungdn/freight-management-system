<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CfsWarehouseLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'warehouse_id',
        'zone_code',
        'rack_number',
        'bin_number',
        'location_code',
        'max_cbm',
        'current_cbm',
        'is_occupied',
        'status',
    ];

    protected $casts = [
        'max_cbm' => 'decimal:2',
        'current_cbm' => 'decimal:2',
        'is_occupied' => 'boolean',
    ];

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(CfsWarehouse::class, 'warehouse_id');
    }

    public function receipts(): HasMany
    {
        return $this->hasMany(CfsInboundReceipt::class, 'warehouse_location_id');
    }
}
