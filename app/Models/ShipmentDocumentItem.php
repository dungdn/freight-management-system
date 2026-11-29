<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShipmentDocumentItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'shipment_document_id',
        'container_number',
        'seal_number',
        'package_type',
        'package_count',
        'description_of_goods',
        'marks_and_numbers',
        'gross_weight_kg',
        'measurement_cbm',
    ];

    protected $casts = [
        'package_count' => 'decimal:4',
        'gross_weight_kg' => 'decimal:4',
        'measurement_cbm' => 'decimal:4',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(ShipmentDocument::class, 'shipment_document_id');
    }
}
