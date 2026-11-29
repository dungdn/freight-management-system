<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShipmentDocumentRevision extends Model
{
    use HasFactory;

    protected $fillable = [
        'shipment_document_id',
        'revision_number',
        'document_snapshot',
        'status',
        'change_summary',
        'created_by',
    ];

    protected $casts = [
        'revision_number' => 'integer',
        'document_snapshot' => 'array',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(ShipmentDocument::class, 'shipment_document_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
