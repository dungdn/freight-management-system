<?php

namespace App\Models;

use App\Models\Traits\BelongsToBranch;
use App\Models\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CfsStuffingPlan extends Model
{
    use HasFactory, BelongsToCompany, BelongsToBranch;

    protected $fillable = [
        'company_id',
        'branch_id',
        'warehouse_id',
        'stuffing_number',
        'plan_type',
        'container_number',
        'seal_number',
        'container_type',
        'master_bl_no',
        'vessel_voyage',
        'destination_port',
        'scheduled_at',
        'completed_at',
        'total_cbm',
        'total_gross_weight_kg',
        'total_packages',
        'status',
        'supervisor_name',
        'stuffing_notes',
        'created_by',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'completed_at' => 'datetime',
        'total_cbm' => 'decimal:3',
        'total_gross_weight_kg' => 'decimal:2',
        'total_packages' => 'integer',
    ];

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(CfsWarehouse::class, 'warehouse_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(CfsStuffingItem::class, 'stuffing_plan_id')->orderBy('sequence_order');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
