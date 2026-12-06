<?php

namespace App\Livewire\Accounting;

use App\Models\FiscalPeriod;
use App\Models\GlAccount;
use App\Models\JournalEntry;
use App\Services\Accounting\GeneralLedgerService;
use App\Support\Tenancy\TenantContext;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

class GeneralLedgerManager extends Component
{
    use WithPagination;

    public string $activeTab = 'JOURNALS'; // JOURNALS, TRIAL_BALANCE, COA, PERIODS
    public string $searchKeyword = '';
    public string $filterStatus = 'ALL';
    public string $filterEntryType = 'ALL';
    public string $selectedPeriodCode = ''; // empty = ALL

    // Modals & Drawers
    public bool $showCreateJournalModal = false;
    public bool $showCreateAccountModal = false;
    public bool $showAccountLedgerModal = false;
    public bool $showPrintVoucherModal = false;
    public bool $showPrintTrialBalanceModal = false;

    public ?int $selectedEntryId = null;
    public ?int $selectedAccountId = null;

    // Manual Journal Entry Form
    public string $je_entry_date = '';
    public string $je_entry_type = 'MANUAL';
    public string $je_reference_no = '';
    public string $je_description = '';
    public bool $je_auto_post = true;
    public array $je_lines = [];

    // New GL Account Form
    public string $acc_code = '';
    public string $acc_name = '';
    public string $acc_name_en = '';
    public string $acc_type = 'EXPENSE';
    public string $acc_normal_balance = 'DEBIT';
    public bool $acc_is_postable = true;

    // Feedback
    public ?string $feedbackMessage = null;
    public string $feedbackType = 'success';

    public function mount(): void
    {
        app(GeneralLedgerService::class)->seedChartOfAccountsAndPeriods();

        $this->je_entry_date = now()->toDateString();
        $this->resetJournalFormLines();
    }

    protected function resetJournalFormLines(): void
    {
        $postable = GlAccount::where('is_postable', true)->orderBy('account_code')->get();
        $debitAcc = $postable->firstWhere('account_code', '642')?->id ?? $postable->first()?->id;
        $creditAcc = $postable->firstWhere('account_code', '1121')?->id ?? $postable->last()?->id;

        $this->je_lines = [
            ['gl_account_id' => $debitAcc, 'description' => '', 'debit_amount' => 0, 'credit_amount' => 0],
            ['gl_account_id' => $creditAcc, 'description' => '', 'debit_amount' => 0, 'credit_amount' => 0],
        ];
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function updatedSearchKeyword(): void
    {
        $this->resetPage();
    }

    public function openCreateJournalModal(): void
    {
        $this->je_entry_date = now()->toDateString();
        $this->je_reference_no = '';
        $this->je_description = '';
        $this->je_auto_post = true;
        $this->resetJournalFormLines();
        $this->showCreateJournalModal = true;
    }

    public function closeCreateJournalModal(): void
    {
        $this->showCreateJournalModal = false;
    }

    public function addJournalLine(): void
    {
        $firstAcc = GlAccount::where('is_postable', true)->orderBy('account_code')->first()?->id;
        $this->je_lines[] = [
            'gl_account_id' => $firstAcc,
            'description' => '',
            'debit_amount' => 0,
            'credit_amount' => 0,
        ];
    }

    public function removeJournalLine(int $index): void
    {
        if (count($this->je_lines) > 2) {
            unset($this->je_lines[$index]);
            $this->je_lines = array_values($this->je_lines);
        }
    }

    public function saveJournalEntry(): void
    {
        $this->validate([
            'je_entry_date' => 'required|date',
            'je_description' => 'required|string|max:255',
            'je_lines' => 'required|array|min:2',
            'je_lines.*.gl_account_id' => 'required|exists:gl_accounts,id',
        ]);

        try {
            $service = app(GeneralLedgerService::class);
            $entry = $service->createJournalEntry([
                'company_id' => TenantContext::getCompanyId() ?: 1,
                'branch_id' => TenantContext::getBranchId() ?: 3,
                'entry_date' => $this->je_entry_date,
                'entry_type' => $this->je_entry_type,
                'reference_no' => $this->je_reference_no ?: null,
                'description' => $this->je_description,
                'currency_code' => 'VND',
            ], $this->je_lines, $this->je_auto_post);

            $this->showCreateJournalModal = false;
            $this->feedbackMessage = "Đã hạch toán thành công phiếu kế toán {$entry->entry_number} (Tổng Nợ/Có: " . number_format((float) $entry->total_debit, 0, ',', '.') . " VND).";
            $this->feedbackType = 'success';
        } catch (Throwable $e) {
            $this->feedbackMessage = 'Lỗi hạch toán: ' . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function postDraftEntry(int $entryId): void
    {
        try {
            $entry = JournalEntry::findOrFail($entryId);
            app(GeneralLedgerService::class)->postJournalEntry($entry);
            $this->feedbackMessage = "Đã ghi sổ cái chính thức bút toán {$entry->entry_number}.";
            $this->feedbackType = 'success';
        } catch (Throwable $e) {
            $this->feedbackMessage = 'Không thể ghi sổ: ' . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function reverseEntry(int $entryId): void
    {
        try {
            $entry = JournalEntry::findOrFail($entryId);
            $reversal = app(GeneralLedgerService::class)->reverseJournalEntry($entry, 'Điều chỉnh kế toán tổng hợp');
            $this->feedbackMessage = "Đã tạo bút toán đảo {$reversal->entry_number} cho chứng từ {$entry->entry_number}.";
            $this->feedbackType = 'success';
        } catch (Throwable $e) {
            $this->feedbackMessage = 'Không thể đảo bút toán: ' . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function syncOperationalDocuments(): void
    {
        try {
            $count = app(GeneralLedgerService::class)->syncUnpostedOperationalDocuments();
            $this->feedbackMessage = $count > 0
                ? "Đã tự động đồng bộ và ghi sổ cái thành công {$count} chứng từ (Hóa đơn AR/AP & Phiếu thu/chi)."
                : 'Toàn bộ chứng từ Hóa đơn và Phiếu thu/chi đã được ghi sổ đầy đủ, không có chứng từ tồn đọng.';
            $this->feedbackType = 'success';
        } catch (Throwable $e) {
            $this->feedbackMessage = 'Lỗi đồng bộ chứng từ: ' . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function openCreateAccountModal(): void
    {
        $this->acc_code = '';
        $this->acc_name = '';
        $this->acc_name_en = '';
        $this->acc_type = 'EXPENSE';
        $this->acc_normal_balance = 'DEBIT';
        $this->acc_is_postable = true;
        $this->showCreateAccountModal = true;
    }

    public function closeCreateAccountModal(): void
    {
        $this->showCreateAccountModal = false;
    }

    public function saveAccount(): void
    {
        $this->validate([
            'acc_code' => 'required|string|max:20',
            'acc_name' => 'required|string|max:190',
            'acc_type' => 'required|in:ASSET,LIABILITY,EQUITY,REVENUE,EXPENSE',
            'acc_normal_balance' => 'required|in:DEBIT,CREDIT',
        ]);

        $companyId = TenantContext::getCompanyId() ?: 1;
        GlAccount::create([
            'company_id' => $companyId,
            'account_code' => trim($this->acc_code),
            'account_name' => trim($this->acc_name),
            'account_name_en' => trim($this->acc_name_en) ?: null,
            'account_type' => $this->acc_type,
            'normal_balance' => $this->acc_normal_balance,
            'level' => strlen(trim($this->acc_code)) > 3 ? 2 : 1,
            'is_postable' => $this->acc_is_postable,
            'is_active' => true,
        ]);

        $this->showCreateAccountModal = false;
        $this->feedbackMessage = "Đã bổ sung tài khoản {$this->acc_code} - {$this->acc_name} vào Hệ thống Tài khoản.";
        $this->feedbackType = 'success';
    }

    public function updatePeriodStatus(int $periodId, string $status): void
    {
        try {
            $period = FiscalPeriod::findOrFail($periodId);
            app(GeneralLedgerService::class)->toggleFiscalPeriodStatus($period, $status);
            $this->feedbackMessage = "Đã chuyển kỳ kế toán {$period->period_code} sang trạng thái {$status}.";
            $this->feedbackType = 'success';
        } catch (Throwable $e) {
            $this->feedbackMessage = 'Lỗi cập nhật kỳ kế toán: ' . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function openAccountLedger(int $accountId): void
    {
        $this->selectedAccountId = $accountId;
        $this->showAccountLedgerModal = true;
    }

    public function closeAccountLedger(): void
    {
        $this->showAccountLedgerModal = false;
    }

    public function openPrintVoucher(int $entryId): void
    {
        $this->selectedEntryId = $entryId;
        $this->showPrintVoucherModal = true;
    }

    public function closePrintVoucher(): void
    {
        $this->showPrintVoucherModal = false;
    }

    public function openPrintTrialBalance(): void
    {
        $this->showPrintTrialBalanceModal = true;
    }

    public function closePrintTrialBalance(): void
    {
        $this->showPrintTrialBalanceModal = false;
    }

    #[Computed]
    public function kpis(): array
    {
        return app(GeneralLedgerService::class)->getAccountingKPIs();
    }

    #[Computed]
    public function journalEntries()
    {
        $query = JournalEntry::query()
            ->with(['lines.glAccount', 'fiscalPeriod'])
            ->orderByDesc('entry_date')
            ->orderByDesc('id');

        if ($this->filterStatus !== 'ALL') {
            $query->where('status', $this->filterStatus);
        }

        if ($this->filterEntryType !== 'ALL') {
            $query->where('entry_type', $this->filterEntryType);
        }

        if (!empty($this->searchKeyword)) {
            $kw = '%' . trim($this->searchKeyword) . '%';
            $query->where(function ($q) use ($kw) {
                $q->where('entry_number', 'like', $kw)
                  ->orWhere('reference_no', 'like', $kw)
                  ->orWhere('description', 'like', $kw);
            });
        }

        return $query->paginate(10);
    }

    #[Computed]
    public function trialBalance(): array
    {
        return app(GeneralLedgerService::class)->getTrialBalance($this->selectedPeriodCode ?: null);
    }

    #[Computed]
    public function chartOfAccounts()
    {
        return GlAccount::orderBy('account_code')->get();
    }

    #[Computed]
    public function postableAccounts()
    {
        return GlAccount::where('is_postable', true)->where('is_active', true)->orderBy('account_code')->get();
    }

    #[Computed]
    public function fiscalPeriods()
    {
        return FiscalPeriod::orderBy('period_code')->get();
    }

    #[Computed]
    public function selectedEntry(): ?JournalEntry
    {
        if (!$this->selectedEntryId) {
            return null;
        }

        return JournalEntry::with(['lines.glAccount', 'lines.businessPartner', 'fiscalPeriod', 'creator'])->find($this->selectedEntryId);
    }

    #[Computed]
    public function selectedAccountLedger(): ?array
    {
        if (!$this->selectedAccountId) {
            return null;
        }

        return app(GeneralLedgerService::class)->getAccountLedger($this->selectedAccountId, $this->selectedPeriodCode ?: null);
    }

    #[Computed]
    public function draftLineTotals(): array
    {
        $debit = 0.0;
        $credit = 0.0;
        foreach ($this->je_lines as $l) {
            $debit += (float) ($l['debit_amount'] ?? 0);
            $credit += (float) ($l['credit_amount'] ?? 0);
        }

        return [
            'debit' => round($debit, 2),
            'credit' => round($credit, 2),
            'diff' => round($debit - $credit, 2),
            'balanced' => $debit > 0 && abs($debit - $credit) < 0.01,
        ];
    }

    public function render()
    {
        return view('livewire.accounting.general-ledger-manager');
    }
}
