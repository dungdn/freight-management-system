<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceLine extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'shipment_charge_id',
        'charge_code_id',
        'description',
        'unit',
        'quantity',
        'unit_price',
        'amount',
        'tax_rate',
        'tax_amount',
        'total_amount',
    ];

    protected $casts = [
        'quantity' => 'decimal:4',
        'unit_price' => 'decimal:4',
        'amount' => 'decimal:4',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:4',
        'total_amount' => 'decimal:4',
    ];

    public static function boot(): void
    {
        parent::boot();

        static::saving(function ($line) {
            $qty = (float) ($line->quantity ?: 1);
            $price = (float) ($line->unit_price ?: 0);
            $taxRate = (float) ($line->tax_rate ?: 0);

            $line->amount = $qty * $price;
            $line->tax_amount = $line->amount * ($taxRate / 100);
            $line->total_amount = $line->amount + $line->tax_amount;
        });
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }

    public function charge(): BelongsTo
    {
        return $this->belongsTo(ShipmentCharge::class, 'shipment_charge_id');
    }

    public function chargeCode(): BelongsTo
    {
        return $this->belongsTo(ChargeCode::class, 'charge_code_id');
    }
}
