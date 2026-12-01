<?php

namespace App\Livewire\Accounting;

use App\Models\BankAccount;
use App\Models\BankStatementLine;
use App\Models\FiscalPeriod;
use App\Services\Accounting\FinancialStatementsService;
use App\Support\Tenancy\TenantContext;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class FinancialStatementsManager extends Component
{
    public string $activeTab = 'PNL'; // PNL, BALANCE_SHEET, VAT, BANK_RECON
    public string $selectedPeriodCode = '';
    public ?int $selectedBankAccountId = null;

    // Modals
    public bool $showAddStatementModal = false;
    public bool $showPrintStatementsModal = false;

    // Add Statement Line Form
    public string $stmt_date = '';
    public string $stmt_ref = '';
    public string $stmt_description = '';
    public string $stmt_direction = 'CREDIT'; // CREDIT (money in) or DEBIT (money out)
    public float $stmt_amount = 0.0;

    // Feedback
    public ?string $feedbackMessage = null;
    public string $feedbackType = 'success';

    public function mount(): void
    {
        app(FinancialStatementsService::class)->seedBaselineBankAccountsAndStatements();

        $firstBank = BankAccount::where('is_active', true)->orderBy('id')->first();
        $this->selectedBankAccountId = $firstBank?->id;
        $this->stmt_date = now()->toDateString();
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function openAddStatementModal(): void
    {
        $this->stmt_date = now()->toDateString();
        $this->stmt_ref = 'FT-' . now()->format('ymdHis');
        $this->stmt_description = '';
        $this->stmt_direction = 'CREDIT';
        $this->stmt_amount = 0.0;
        $this->showAddStatementModal = true;
    }

    public function closeAddStatementModal(): void
    {
        $this->showAddStatementModal = false;
    }

    public function saveStatementLine(): void
    {
        $this->validate([
            'selectedBankAccountId' => 'required|exists:bank_accounts,id',
            'stmt_date' => 'required|date',
            'stmt_ref' => 'required|string|max:80',
            'stmt_description' => 'required|string|max:255',
            'stmt_amount' => 'required|numeric|gt:0',
        ]);

        try {
            $service = app(FinancialStatementsService::class);
            $service->addBankStatementLine([
                'company_id' => TenantContext::getCompanyId() ?: 1,
                'bank_account_id' => $this->selectedBankAccountId,
                'statement_date' => $this->stmt_date,
                'transaction_ref' => $this->stmt_ref,
                'description' => $this->stmt_description,
                'credit_amount' => $this->stmt_direction === 'CREDIT' ? $this->stmt_amount : 0,
                'debit_amount' => $this->stmt_direction === 'DEBIT' ? $this->stmt_amount : 0,
            ]);

            $this->showAddStatementModal = false;
            $this->feedbackMessage = "Đã thêm giao dịch sao kê ngân hàng {$this->stmt_ref} thành công.";
            $this->feedbackType = 'success';
        } catch (Throwable $e) {
            $this->feedbackMessage = 'Lỗi thêm dòng sao kê: ' . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function runAutoMatch(): void
    {
        if (!$this->selectedBankAccountId) {
            return;
        }

        $matched = app(FinancialStatementsService::class)->autoMatchBankStatements($this->selectedBankAccountId);
        $this->feedbackMessage = $matched > 0
            ? "Đã tự động đối soát khớp thành công {$matched} giao dịch sổ phụ ngân hàng với Sổ Cái (GL)."
            : 'Không tìm thấy thêm giao dịch sổ phụ ngân hàng nào khớp tự động với Sổ Cái hiện tại.';
        $this->feedbackType = 'success';
    }

    public function manualMatch(int $lineId): void
    {
        $line = BankStatementLine::findOrFail($lineId);
        app(FinancialStatementsService::class)->manualMatchStatementLine($line, null);
        $this->feedbackMessage = "Đã xác nhận đối soát thủ công giao dịch {$line->transaction_ref}.";
        $this->feedbackType = 'success';
    }

    public function unmatchLine(int $lineId): void
    {
        $line = BankStatementLine::findOrFail($lineId);
        app(FinancialStatementsService::class)->unmatchStatementLine($line);
        $this->feedbackMessage = "Đã hủy trạng thái khớp đối soát của giao dịch {$line->transaction_ref}.";
        $this->feedbackType = 'success';
    }

    public function exportVatCsv(): StreamedResponse
    {
        $csv = app(FinancialStatementsService::class)->buildVatReportCsv($this->selectedPeriodCode ?: null);
        $filename = 'Bang_Ke_Thue_GTGT_' . ($this->selectedPeriodCode ?: now()->year) . '.csv';

        return response()->streamDownload(function () use ($csv) {
            echo $csv;
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function openPrintStatements(): void
    {
        $this->showPrintStatementsModal = true;
    }

    public function closePrintStatements(): void
    {
        $this->showPrintStatementsModal = false;
    }

    #[Computed]
    public function incomeStatement(): array
    {
        return app(FinancialStatementsService::class)->getIncomeStatement($this->selectedPeriodCode ?: null);
    }

    #[Computed]
    public function balanceSheet(): array
    {
        return app(FinancialStatementsService::class)->getBalanceSheet($this->selectedPeriodCode ?: null);
    }

    #[Computed]
    public function vatReport(): array
    {
        return app(FinancialStatementsService::class)->getVatTaxReport($this->selectedPeriodCode ?: null);
    }

    #[Computed]
    public function bankAccounts()
    {
        return BankAccount::with('glAccount')->where('is_active', true)->orderBy('id')->get();
    }

    #[Computed]
    public function bankReconciliation(): ?array
    {
        if (!$this->selectedBankAccountId) {
            return null;
        }

        return app(FinancialStatementsService::class)->getBankReconciliationSummary($this->selectedBankAccountId);
    }

    #[Computed]
    public function statementLines()
    {
        if (!$this->selectedBankAccountId) {
            return collect();
        }

        return BankStatementLine::with(['matchedJournalEntry'])
            ->where('bank_account_id', $this->selectedBankAccountId)
            ->orderByDesc('statement_date')
            ->orderByDesc('id')
            ->get();
    }

    #[Computed]
    public function fiscalPeriods()
    {
        return FiscalPeriod::orderBy('period_code')->get();
    }

    public function render()
    {
        return view('livewire.accounting.financial-statements-manager');
    }
}
