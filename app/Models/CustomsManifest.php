<?php

namespace App\Models;

use App\Models\Traits\BelongsToBranch;
use App\Models\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomsManifest extends Model
{
    use HasFactory, BelongsToCompany, BelongsToBranch;

    protected $fillable = [
        'company_id',
        'branch_id',
        'shipment_id',
        'manifest_ref_no',
        'declaration_type',
        'customs_sub_department_code',
        'carrier_code',
        'vessel_name',
        'voyage_no',
        'call_sign',
        'imo_number',
        'flight_no',
        'departure_date',
        'arrival_date',
        'port_of_loading',
        'port_of_discharge',
        'total_packages',
        'total_gross_weight_kg',
        'total_volume_cbm',
        'total_containers',
        'status',
        'submission_xml',
        'nsw_declaration_id',
        'submitted_at',
        'cleared_at',
        'customs_feedback',
        'created_by',
    ];

    protected $casts = [
        'departure_date' => 'date',
        'arrival_date' => 'date',
        'submitted_at' => 'datetime',
        'cleared_at' => 'datetime',
        'total_gross_weight_kg' => 'decimal:4',
        'total_volume_cbm' => 'decimal:4',
    ];

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class, 'shipment_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
