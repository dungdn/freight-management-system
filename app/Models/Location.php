<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'location_code',
        'name',
        'country_code',
        'state_province',
        'city',
        'postal_code',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_code', 'code');
    }

    public function getLocationNameAttribute(): string
    {
        return $this->name;
    }

    public function getLocationCodeAttribute(): ?string
    {
        return $this->code ?? $this->location_code ?? 'N/A';
    }
}
