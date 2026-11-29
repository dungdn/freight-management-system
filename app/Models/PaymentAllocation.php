<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentAllocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_id',
        'invoice_id',
        'allocated_amount',
        'allocated_amount_local',
        'exchange_rate',
        'exchange_gain_loss',
        'notes',
    ];

    protected $casts = [
        'allocated_amount' => 'decimal:4',
        'allocated_amount_local' => 'decimal:4',
        'exchange_rate' => 'decimal:8',
        'exchange_gain_loss' => 'decimal:4',
    ];

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
}
