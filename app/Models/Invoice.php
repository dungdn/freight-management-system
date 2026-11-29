<?php

namespace App\Models;

use App\Models\Traits\BelongsToBranch;
use App\Models\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use HasFactory, BelongsToCompany, BelongsToBranch;

    protected $fillable = [
        'company_id',
        'branch_id',
        'invoice_number',
        'invoice_type',
        'shipment_id',
        'business_partner_id',
        'currency_id',
        'exchange_rate',
        'subtotal_amount',
        'tax_amount',
        'total_amount',
        'paid_amount',
        'status',
        'payment_status',
        'issue_date',
        'due_date',
        'payment_term_id',
        'remarks',
        'created_by',
    ];

    protected $casts = [
        'exchange_rate' => 'decimal:8',
        'subtotal_amount' => 'decimal:4',
        'tax_amount' => 'decimal:4',
        'total_amount' => 'decimal:4',
        'paid_amount' => 'decimal:4',
        'issue_date' => 'date',
        'due_date' => 'date',
    ];

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class, 'shipment_id');
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(BusinessPartner::class, 'business_partner_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(BusinessPartner::class, 'business_partner_id');
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'currency_id');
    }

    public function paymentTerm(): BelongsTo
    {
        return $this->belongsTo(PaymentTerm::class, 'payment_term_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function lines(): HasMany
    {
        return $this->hasMany(InvoiceLine::class, 'invoice_id');
    }

    public function charges(): HasMany
    {
        return $this->hasMany(ShipmentCharge::class, 'invoice_id');
    }

    public function recalculateTotals(): self
    {
        $this->subtotal_amount = (string) $this->lines()->sum('amount');
        $this->tax_amount = (string) $this->lines()->sum('tax_amount');
        $this->total_amount = (string) ($this->subtotal_amount + $this->tax_amount);
        $this->save();

        return $this;
    }
}
