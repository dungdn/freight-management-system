<?php

namespace App\Models;

use App\Models\Traits\BelongsToBranch;
use App\Models\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ShipmentDocument extends Model
{
    use HasFactory, BelongsToCompany, BelongsToBranch;

    protected $fillable = [
        'company_id',
        'branch_id',
        'shipment_id',
        'document_type_id',
        'document_number',
        'status',
        'release_type',
        'shipper_name',
        'shipper_address',
        'consignee_name',
        'consignee_address',
        'notify_party_name',
        'notify_party_address',
        'vessel_name',
        'voyage_no',
        'port_of_loading',
        'port_of_discharge',
        'place_of_receipt',
        'place_of_delivery',
        'freight_term',
        'freight_payable_at',
        'number_of_original_bl',
        'issue_place',
        'issue_date',
        'shipped_on_board_date',
        'remarks',
        'clauses',
        'created_by',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'shipped_on_board_date' => 'date',
        'number_of_original_bl' => 'integer',
    ];

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class, 'shipment_id');
    }

    public function documentType(): BelongsTo
    {
        return $this->belongsTo(DocumentType::class, 'document_type_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShipmentDocumentItem::class, 'shipment_document_id');
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(ShipmentDocumentRevision::class, 'shipment_document_id')->orderBy('revision_number', 'asc');
    }

    public function latestRevision(): HasOne
    {
        return $this->hasOne(ShipmentDocumentRevision::class, 'shipment_document_id')->latestOfMany('revision_number');
    }
}
