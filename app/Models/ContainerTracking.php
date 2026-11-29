<?php

namespace App\Models;

use App\Models\Traits\BelongsToBranch;
use App\Models\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContainerTracking extends Model
{
    use HasFactory, BelongsToCompany, BelongsToBranch;

    protected $fillable = [
        'company_id',
        'branch_id',
        'shipment_id',
        'cargo_item_id',
        'container_number',
        'seal_number',
        'container_type_id',
        'status',
        'discharge_port',
        'empty_return_depot',
        'vessel_ata',
        'discharged_at',
        'gate_out_at',
        'unstuffed_at',
        'empty_returned_at',
        'demurrage_free_days',
        'demurrage_last_free_day',
        'demurrage_daily_rate',
        'demurrage_overdue_days',
        'demurrage_charge_amount',
        'detention_free_days',
        'detention_last_free_day',
        'detention_daily_rate',
        'detention_overdue_days',
        'detention_charge_amount',
        'eir_number',
        'container_condition',
        'damage_repair_cost',
        'inspection_notes',
    ];

    protected $casts = [
        'vessel_ata' => 'datetime',
        'discharged_at' => 'datetime',
        'gate_out_at' => 'datetime',
        'unstuffed_at' => 'datetime',
        'empty_returned_at' => 'datetime',
        'demurrage_last_free_day' => 'date',
        'detention_last_free_day' => 'date',
        'demurrage_daily_rate' => 'decimal:4',
        'demurrage_charge_amount' => 'decimal:4',
        'detention_daily_rate' => 'decimal:4',
        'detention_charge_amount' => 'decimal:4',
        'damage_repair_cost' => 'decimal:4',
    ];

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    public function cargoItem(): BelongsTo
    {
        return $this->belongsTo(ShipmentCargoItem::class, 'cargo_item_id');
    }

    public function containerType(): BelongsTo
    {
        return $this->belongsTo(ContainerType::class);
    }

    /**
     * Recalculate DEM/DET days and amounts.
     */
    public function recalculateDemDet(): void
    {
        $now = now();

        // 1. Demurrage Calculation:
        // Free days start from discharged_at (or vessel_ata) until gate_out_at (or now if still in port)
        if ($this->discharged_at || $this->vessel_ata) {
            $demStart = $this->discharged_at ?? $this->vessel_ata;
            $this->demurrage_last_free_day = $demStart->copy()->addDays($this->demurrage_free_days)->toDateString();

            $demEnd = $this->gate_out_at ?? $now;
            $overdueDemDays = max(0, $demStart->diffInDays($demEnd) - $this->demurrage_free_days);

            $this->demurrage_overdue_days = $overdueDemDays;
            $this->demurrage_charge_amount = $overdueDemDays * (float) $this->demurrage_daily_rate;
        }

        // 2. Detention Calculation:
        // Free days start from gate_out_at until empty_returned_at (or now if not returned)
        if ($this->gate_out_at) {
            $detStart = $this->gate_out_at;
            $this->detention_last_free_day = $detStart->copy()->addDays($this->detention_free_days)->toDateString();

            $detEnd = $this->empty_returned_at ?? $now;
            $overdueDetDays = max(0, $detStart->diffInDays($detEnd) - $this->detention_free_days);

            $this->detention_overdue_days = $overdueDetDays;
            $this->detention_charge_amount = $overdueDetDays * (float) $this->detention_daily_rate;
        }

        $this->save();
    }
}
