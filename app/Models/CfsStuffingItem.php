<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CfsStuffingItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'stuffing_plan_id',
        'inbound_receipt_id',
        'hbl_number',
        'packages_stuffed',
        'stuffed_cbm',
        'stuffed_weight_kg',
        'sequence_order',
        'notes',
    ];

    protected $casts = [
        'packages_stuffed' => 'integer',
        'stuffed_cbm' => 'decimal:3',
        'stuffed_weight_kg' => 'decimal:2',
        'sequence_order' => 'integer',
    ];

    public function stuffingPlan(): BelongsTo
    {
        return $this->belongsTo(CfsStuffingPlan::class, 'stuffing_plan_id');
    }

    public function inboundReceipt(): BelongsTo
    {
        return $this->belongsTo(CfsInboundReceipt::class, 'inbound_receipt_id');
    }
}
