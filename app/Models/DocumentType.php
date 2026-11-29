<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocumentType extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'category',
        'numbering_sequence_type',
        'is_transport_document',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_transport_document' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function shipmentDocuments(): HasMany
    {
        return $this->hasMany(ShipmentDocument::class);
    }
}
