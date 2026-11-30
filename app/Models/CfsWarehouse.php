<?php

namespace App\Models;

use App\Models\Traits\BelongsToBranch;
use App\Models\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CfsWarehouse extends Model
{
    use HasFactory, BelongsToCompany, BelongsToBranch;

    protected $fillable = [
        'company_id',
        'branch_id',
        'warehouse_code',
        'warehouse_name',
        'warehouse_type',
        'address',
        'customs_sub_department_code',
        'total_capacity_cbm',
        'total_area_sqm',
        'status',
        'created_by',
    ];

    protected $casts = [
        'total_capacity_cbm' => 'decimal:2',
        'total_area_sqm' => 'decimal:2',
    ];

    public function locations(): HasMany
    {
        return $this->hasMany(CfsWarehouseLocation::class, 'warehouse_id');
    }

    public function receipts(): HasMany
    {
        return $this->hasMany(CfsInboundReceipt::class, 'warehouse_id');
    }

    public function stuffingPlans(): HasMany
    {
        return $this->hasMany(CfsStuffingPlan::class, 'warehouse_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
