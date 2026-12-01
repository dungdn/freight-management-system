<?php

namespace App\Models;

use App\Models\Traits\BelongsToBranch;
use App\Models\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JournalEntry extends Model
{
    use HasFactory, BelongsToCompany, BelongsToBranch;

    protected $fillable = [
        'company_id',
        'branch_id',
        'fiscal_period_id',
        'entry_number',
        'entry_date',
        'entry_type',
        'source_type',
        'source_id',
        'reference_no',
        'description',
        'currency_id',
        'currency_code',
        'exchange_rate',
        'total_debit',
        'total_credit',
        'status',
        'posted_at',
        'posted_by',
        'reversed_by_entry_id',
        'created_by',
    ];

    protected $casts = [
        'entry_date' => 'date',
        'exchange_rate' => 'decimal:8',
        'total_debit' => 'decimal:2',
        'total_credit' => 'decimal:2',
        'posted_at' => 'datetime',
    ];

    public function fiscalPeriod(): BelongsTo
    {
        return $this->belongsTo(FiscalPeriod::class, 'fiscal_period_id');
    }

    public function lines(): HasMany
    {
        return $this->hasMany(JournalEntryLine::class, 'journal_entry_id');
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'currency_id');
    }

    public function postedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reversedByEntry(): BelongsTo
    {
        return $this->belongsTo(JournalEntry::class, 'reversed_by_entry_id');
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'DRAFT' => ['class' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 border border-amber-200 dark:border-amber-800', 'label' => 'Nháp (Draft)'],
            'POSTED' => ['class' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800', 'label' => 'Đã Ghi Sổ (Posted)'],
            'REVERSED' => ['class' => 'bg-rose-50 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300 border border-rose-200 dark:border-rose-800', 'label' => 'Đã Đảo Bút Toán (Reversed)'],
            default => ['class' => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300', 'label' => $this->status],
        };
    }

    public function getEntryTypeLabelAttribute(): string
    {
        return match ($this->entry_type) {
            'MANUAL' => 'Phiếu Kế Toán Tổng Hợp',
            'AR_INVOICE' => 'Ghi Nhận Doanh Thu (AR)',
            'AP_BILL' => 'Ghi Nhận Chi Phí (AP)',
            'CASH_RECEIPT' => 'Thu Tiền Khách Hàng',
            'BANK_PAYMENT' => 'Chi Tiền / UNC Nhà Cung Cấp',
            'FX_REVALUATION' => 'Đánh Giá Chênh Lệch Tỷ Giá',
            'REVERSAL' => 'Bút Toán Đảo (Reversal)',
            'CLOSING' => 'Kết Chuyển Cuối Kỳ',
            default => $this->entry_type,
        };
    }
}
