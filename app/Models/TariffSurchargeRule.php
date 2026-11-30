<?php

namespace App\Models;

use App\Models\Traits\BelongsToBranch;
use App\Models\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TariffSurchargeRule extends Model
{
    use HasFactory, BelongsToCompany, BelongsToBranch;

    protected $fillable = [
        'company_id',
        'branch_id',
        'surcharge_code',
        'surcharge_name',
        'transport_mode',
        'applicable_carrier_id',
        'applicable_location_id',
        'rate_basis',
        'unit_price',
        'currency_code',
        'is_active',
        'effective_from',
        'effective_to',
        'notes',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'is_active' => 'boolean',
        'effective_from' => 'date',
        'effective_to' => 'date',
    ];

    public function carrier(): BelongsTo
    {
        return $this->belongsTo(BusinessPartner::class, 'applicable_carrier_id');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'applicable_location_id');
    }
}
