<?php

namespace App\Models;

use App\Models\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BankStatementLine extends Model
{
    use HasFactory, BelongsToCompany;

    protected $fillable = [
        'company_id',
        'bank_account_id',
        'statement_date',
        'transaction_ref',
        'description',
        'debit_amount',
        'credit_amount',
        'running_balance',
        'matched_journal_entry_id',
        'matched_payment_id',
        'reconciliation_status',
        'reconciled_at',
        'reconciled_by',
    ];

    protected $casts = [
        'statement_date' => 'date',
        'debit_amount' => 'decimal:2',
        'credit_amount' => 'decimal:2',
        'running_balance' => 'decimal:2',
        'reconciled_at' => 'datetime',
    ];

    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class, 'bank_account_id');
    }

    public function matchedJournalEntry(): BelongsTo
    {
        return $this->belongsTo(JournalEntry::class, 'matched_journal_entry_id');
    }

    public function matchedPayment(): BelongsTo
    {
        return $this->belongsTo(Payment::class, 'matched_payment_id');
    }

    public function reconciledByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reconciled_by');
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->reconciliation_status) {
            'MATCHED' => ['class' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800', 'label' => 'Đã Đối Soát (Matched)'],
            'UNMATCHED' => ['class' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 border border-amber-200 dark:border-amber-800', 'label' => 'Chưa Khớp (Unmatched)'],
            'IGNORED' => ['class' => 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400 border border-gray-300 dark:border-gray-700', 'label' => 'Bỏ Qua (Ignored)'],
            default => ['class' => 'bg-gray-50 text-gray-700', 'label' => $this->reconciliation_status],
        };
    }
}
