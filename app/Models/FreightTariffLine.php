<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FreightTariffLine extends Model
{
    use HasFactory;

    protected $fillable = [
        'freight_tariff_id',
        'charge_code_id',
        'charge_name',
        'charge_type',
        'rate_basis',
        'unit_price',
        'currency_code',
        'min_amount',
        'is_mandatory',
        'notes',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'min_amount' => 'decimal:2',
        'is_mandatory' => 'boolean',
    ];

    public function tariff(): BelongsTo
    {
        return $this->belongsTo(FreightTariff::class, 'freight_tariff_id');
    }

    public function chargeCode(): BelongsTo
    {
        return $this->belongsTo(ChargeCode::class, 'charge_code_id');
    }
}
