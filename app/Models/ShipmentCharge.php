<?php

namespace App\Models;

use App\Models\Traits\BelongsToBranch;
use App\Models\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShipmentCharge extends Model
{
    use HasFactory, BelongsToCompany, BelongsToBranch;

    protected $fillable = [
        'company_id',
        'branch_id',
        'shipment_id',
        'charge_code_id',
        'charge_type',
        'bill_to_partner_id',
        'currency_id',
        'exchange_rate',
        'unit',
        'quantity',
        'unit_price',
        'amount',
        'amount_local',
        'tax_code_id',
        'tax_rate',
        'tax_amount',
        'total_amount',
        'status',
        'invoice_id',
        'description',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'exchange_rate' => 'decimal:8',
        'quantity' => 'decimal:4',
        'unit_price' => 'decimal:4',
        'amount' => 'decimal:4',
        'amount_local' => 'decimal:4',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:4',
        'total_amount' => 'decimal:4',
    ];

    public static function boot(): void
    {
        parent::boot();

        static::saving(function ($charge) {
            $qty = (float) ($charge->quantity ?: 1);
            $price = (float) ($charge->unit_price ?: 0);
            $rate = (float) ($charge->exchange_rate ?: 1);
            $taxRate = (float) ($charge->tax_rate ?: 0);

            $charge->amount = $qty * $price;
            $charge->amount_local = $charge->amount * $rate;
            $charge->tax_amount = $charge->amount * ($taxRate / 100);
            $charge->total_amount = $charge->amount + $charge->tax_amount;
        });
    }

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class, 'shipment_id');
    }

    public function chargeCode(): BelongsTo
    {
        return $this->belongsTo(ChargeCode::class, 'charge_code_id');
    }

    public function billToPartner(): BelongsTo
    {
        return $this->belongsTo(BusinessPartner::class, 'bill_to_partner_id');
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'currency_id');
    }

    public function taxCode(): BelongsTo
    {
        return $this->belongsTo(TaxCode::class, 'tax_code_id');
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
