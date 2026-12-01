<?php

namespace App\Models;

use App\Models\Traits\BelongsToBranch;
use App\Models\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApprovalRequest extends Model
{
    use HasFactory, BelongsToCompany, BelongsToBranch;

    protected $fillable = [
        'company_id',
        'branch_id',
        'request_number',
        'request_type',
        'subject_type',
        'subject_id',
        'reference_no',
        'title',
        'justification',
        'amount_local',
        'currency_code',
        'required_role',
        'status',
        'requested_by',
        'decided_by',
        'decided_at',
        'decision_notes',
    ];

    protected $casts = [
        'amount_local' => 'decimal:2',
        'decided_at' => 'datetime',
    ];

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function decider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'PENDING' => ['class' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 border border-amber-200 dark:border-amber-800', 'label' => 'Chờ Phê Duyệt (Pending)'],
            'APPROVED' => ['class' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800', 'label' => 'Đã Phê Duyệt (Approved)'],
            'REJECTED' => ['class' => 'bg-rose-50 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300 border border-rose-200 dark:border-rose-800', 'label' => 'Từ Chối (Rejected)'],
            'CANCELLED' => ['class' => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300', 'label' => 'Đã Hủy (Cancelled)'],
            default => ['class' => 'bg-gray-50 text-gray-700', 'label' => $this->status],
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->request_type) {
            'QUOTATION_DISCOUNT' => 'Duyệt Chiết Khấu Báo Giá',
            'AP_DISBURSEMENT' => 'Duyệt Chi Trả Hãng Tàu (AP)',
            'JOB_REOPEN' => 'Duyệt Mở Lại Khóa Sổ Lô Hàng',
            'CREDIT_LIMIT_OVERRIDE' => 'Duyệt Vượt Hạn Mức Công Nợ',
            'JOURNAL_ADJUSTMENT' => 'Duyệt Bút Toán Điều Chỉnh GL',
            default => $this->request_type,
        };
    }
}
