<?php

namespace App\Services\Accounting;

use App\Models\BankAccount;
use App\Models\BankStatementLine;
use App\Models\FiscalPeriod;
use App\Models\GlAccount;
use App\Models\Invoice;
use App\Models\JournalEntryLine;
use App\Support\Tenancy\TenantContext;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class FinancialStatementsService
{
    public function __construct(
        protected GeneralLedgerService $glService
    ) {}

    /**
     * Seed baseline corporate bank accounts and realistic bank statement lines if none exist.
     */
    public function seedBaselineBankAccountsAndStatements(?int $companyId = null, ?int $branchId = null): void
    {
        $companyId = $companyId ?? (TenantContext::getCompanyId() ?: 1);
        $branchId = $branchId ?? (TenantContext::getBranchId() ?: 3);

        // Ensure GL Chart of Accounts and baseline entries exist first
        $this->glService->seedChartOfAccountsAndPeriods($companyId, $branchId);

        if (BankAccount::withoutGlobalScopes()->where('company_id', $companyId)->count() > 0) {
            return;
        }

        $acc1121 = GlAccount::withoutGlobalScopes()->where('company_id', $companyId)->where('account_code', '1121')->first();
        $acc1122 = GlAccount::withoutGlobalScopes()->where('company_id', $companyId)->where('account_code', '1122')->first();

        $vcb = BankAccount::withoutGlobalScopes()->create([
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'account_code' => 'VCB-VND-01',
            'bank_name' => 'Ngân Hàng TMCP Ngoại Thương Việt Nam (Vietcombank - CN TP.HCM)',
            'account_number' => '0071000988668',
            'account_holder' => 'CONG TY TNHH CARGO FMS LOGISTICS VIET NAM',
            'currency_code' => 'VND',
            'gl_account_id' => $acc1121?->id,
            'opening_balance' => 0,
            'is_active' => true,
            'notes' => 'Tài khoản thanh toán chính bằng VND',
        ]);

        BankAccount::withoutGlobalScopes()->create([
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'account_code' => 'ACB-USD-01',
            'bank_name' => 'Ngân Hàng TMCP Á Châu (ACB - CN Sài Gòn)',
            'account_number' => '198868689999',
            'account_holder' => 'CONG TY TNHH CARGO FMS LOGISTICS VIET NAM',
            'currency_code' => 'USD',
            'gl_account_id' => $acc1122?->id,
            'opening_balance' => 0,
            'is_active' => true,
            'notes' => 'Tài khoản ngoại tệ USD thanh toán hãng tàu & đại lý quốc tế',
        ]);

        // Seed realistic bank statement transactions on Vietcombank VND
        BankStatementLine::withoutGlobalScopes()->create([
            'company_id' => $companyId,
            'bank_account_id' => $vcb->id,
            'statement_date' => now()->startOfMonth()->toDateString(),
            'transaction_ref' => 'FT26001-CAP-INJ',
            'description' => 'Góp vốn điều lệ đầu kỳ vào tài khoản Vietcombank VND',
            'debit_amount' => 0,
            'credit_amount' => 2500000000,
            'running_balance' => 2500000000,
            'reconciliation_status' => 'UNMATCHED',
        ]);

        BankStatementLine::withoutGlobalScopes()->create([
            'company_id' => $companyId,
            'bank_account_id' => $vcb->id,
            'statement_date' => now()->toDateString(),
            'transaction_ref' => 'FT26002-OFF-EDI',
            'description' => 'UNC thanh toán chi phí thuê văn phòng & phần mềm EDI',
            'debit_amount' => 18500000,
            'credit_amount' => 0,
            'running_balance' => 2481500000,
            'reconciliation_status' => 'UNMATCHED',
        ]);

        BankStatementLine::withoutGlobalScopes()->create([
            'company_id' => $companyId,
            'bank_account_id' => $vcb->id,
            'statement_date' => now()->toDateString(),
            'transaction_ref' => 'FT26003-BANK-FEE',
            'description' => 'Phí quản lý tài khoản doanh nghiệp & phí chuyển tiền IBFT tháng hiện tại',
            'debit_amount' => 330000,
            'credit_amount' => 0,
            'running_balance' => 2481170000,
            'reconciliation_status' => 'UNMATCHED',
        ]);
    }

    /**
     * Generate Statutory Income Statement (Báo Cáo Kết Quả Hoạt Động Kinh Doanh — Mẫu B02-DN / TT200).
     */
    public function getIncomeStatement(?string $periodCode = null, ?int $companyId = null): array
    {
        $companyId = $companyId ?? (TenantContext::getCompanyId() ?: 1);
        $tb = $this->glService->getTrialBalance($periodCode, $companyId);
        $byCode = collect($tb['rows'])->keyBy('account_code');

        $netCredit = function (string $code) use ($byCode): float {
            if (!$byCode->has($code)) {
                return 0.0;
            }
            $r = $byCode->get($code);

            return round($r['closing_credit'] - $r['closing_debit'], 2);
        };

        $netDebit = function (string $code) use ($byCode): float {
            if (!$byCode->has($code)) {
                return 0.0;
            }
            $r = $byCode->get($code);

            return round($r['closing_debit'] - $r['closing_credit'], 2);
        };

        $freightRevenue = $netCredit('5113');
        $cogs = $netDebit('632');
        $grossProfit = round($freightRevenue - $cogs, 2);

        $financialIncome = $netCredit('515');
        $financialExpense = $netDebit('635');
        $adminExpense = $netDebit('642');

        $operatingProfit = round($grossProfit + $financialIncome - $financialExpense - $adminExpense, 2);
        $citTax = $operatingProfit > 0 ? round($operatingProfit * 0.20, 2) : 0.0;
        $netProfitAfterTax = round($operatingProfit - $citTax, 2);

        $grossMarginPct = $freightRevenue > 0 ? round(($grossProfit / $freightRevenue) * 100, 2) : 0.0;
        $netMarginPct = $freightRevenue > 0 ? round(($netProfitAfterTax / $freightRevenue) * 100, 2) : 0.0;

        $lines = [
            ['code' => '01', 'title' => 'Doanh thu cung cấp dịch vụ Logistics & Cước Vận Tải (TK 5113)', 'title_en' => 'Freight & Logistics Operating Revenue', 'amount' => $freightRevenue, 'highlight' => false],
            ['code' => '11', 'title' => 'Giá vốn hàng bán & Chi phí cước hãng tàu (TK 632)', 'title_en' => 'Cost of Freight & Carrier Services (COGS)', 'amount' => $cogs, 'highlight' => false],
            ['code' => '20', 'title' => 'Lợi nhuận gộp về bán hàng và cung cấp dịch vụ (20 = 01 - 11)', 'title_en' => 'Gross Profit', 'amount' => $grossProfit, 'highlight' => true],
            ['code' => '21', 'title' => 'Doanh thu hoạt động tài chính / Lãi tỷ giá (TK 515)', 'title_en' => 'Financial Income (FX Gain)', 'amount' => $financialIncome, 'highlight' => false],
            ['code' => '22', 'title' => 'Chi phí tài chính / Lỗ tỷ giá (TK 635)', 'title_en' => 'Financial Expenses (FX Loss)', 'amount' => $financialExpense, 'highlight' => false],
            ['code' => '26', 'title' => 'Chi phí quản lý doanh nghiệp (TK 642)', 'title_en' => 'General & Administrative Expenses (SG&A)', 'amount' => $adminExpense, 'highlight' => false],
            ['code' => '30', 'title' => 'Lợi nhuận thuần từ hoạt động kinh doanh (30 = 20 + 21 - 22 - 26)', 'title_en' => 'Operating Profit Before Tax (EBT)', 'amount' => $operatingProfit, 'highlight' => true],
            ['code' => '51', 'title' => 'Chi phí thuế TNDN hiện hành ước tính (20%)', 'title_en' => 'Estimated Corporate Income Tax (20%)', 'amount' => $citTax, 'highlight' => false],
            ['code' => '60', 'title' => 'Lợi nhuận sau thuế thu nhập doanh nghiệp (60 = 30 - 51)', 'title_en' => 'Net Profit After Tax', 'amount' => $netProfitAfterTax, 'highlight' => true],
        ];

        return [
            'period_code' => $tb['period_code'],
            'period_name' => $tb['period_name'],
            'freight_revenue' => $freightRevenue,
            'cogs' => $cogs,
            'gross_profit' => $grossProfit,
            'financial_income' => $financialIncome,
            'financial_expense' => $financialExpense,
            'admin_expense' => $adminExpense,
            'operating_profit' => $operatingProfit,
            'cit_tax' => $citTax,
            'net_profit_after_tax' => $netProfitAfterTax,
            'gross_margin_pct' => $grossMarginPct,
            'net_margin_pct' => $netMarginPct,
            'lines' => $lines,
        ];
    }

    /**
     * Generate Statutory Balance Sheet (Bảng Cân Đối Kế Toán — Mẫu B01-DN / TT200).
     * Automatically includes Current Period Unclosed Earnings so Assets === Liabilities + Equity.
     */
    public function getBalanceSheet(?string $periodCode = null, ?int $companyId = null): array
    {
        $companyId = $companyId ?? (TenantContext::getCompanyId() ?: 1);
        $tb = $this->glService->getTrialBalance($periodCode, $companyId);
        $byCode = collect($tb['rows'])->keyBy('account_code');

        $netDebit = function (array $codes) use ($byCode): float {
            $sum = 0.0;
            foreach ($codes as $code) {
                if ($byCode->has($code)) {
                    $r = $byCode->get($code);
                    $sum += ($r['closing_debit'] - $r['closing_credit']);
                }
            }

            return round($sum, 2);
        };

        $netCredit = function (array $codes) use ($byCode): float {
            $sum = 0.0;
            foreach ($codes as $code) {
                if ($byCode->has($code)) {
                    $r = $byCode->get($code);
                    $sum += ($r['closing_credit'] - $r['closing_debit']);
                }
            }

            return round($sum, 2);
        };

        // ASSETS (TÀI SẢN)
        $cashOnHand = $netDebit(['1111', '1112']);
        $cashInBank = $netDebit(['1121', '1122']);
        $totalCash = round($cashOnHand + $cashInBank, 2);
        $receivables = $netDebit(['131', '1388', '141']);
        $inputVat = $netDebit(['1331']);
        $totalAssets = round($totalCash + $receivables + $inputVat, 2);

        // LIABILITIES (NỢ PHẢI TRẢ)
        $payables = $netCredit(['331', '3388']);
        $outputVatAndTax = $netCredit(['33311']);
        $totalLiabilities = round($payables + $outputVatAndTax, 2);

        // EQUITY (VỐN CHỦ SỞ HỮU)
        $ownerCapital = $netCredit(['411']);
        $retainedPrior = $netCredit(['421', '911']);
        // Current period undistributed profit from Revenue (511/515) - Expenses (632/635/642)
        $currentPeriodEarnings = round(
            $netCredit(['5113', '515']) - $netDebit(['632', '635', '642']),
            2
        );
        $totalRetainedEarnings = round($retainedPrior + $currentPeriodEarnings, 2);
        $totalEquity = round($ownerCapital + $totalRetainedEarnings, 2);

        $totalLiabilitiesAndEquity = round($totalLiabilities + $totalEquity, 2);
        $isBalanced = abs($totalAssets - $totalLiabilitiesAndEquity) < 0.01;

        return [
            'period_code' => $tb['period_code'],
            'period_name' => $tb['period_name'],
            'assets' => [
                ['code' => '111', 'title' => 'Tiền mặt tại quỹ (TK 1111 / 1112)', 'amount' => $cashOnHand],
                ['code' => '112', 'title' => 'Tiền gửi ngân hàng VND & Ngoại tệ (TK 1121 / 1122)', 'amount' => $cashInBank],
                ['code' => '131', 'title' => 'Phải thu khách hàng, đại lý & tạm ứng (TK 131 / 1388 / 141)', 'amount' => $receivables],
                ['code' => '152', 'title' => 'Thuế GTGT được khấu trừ (TK 1331)', 'amount' => $inputVat],
            ],
            'liabilities' => [
                ['code' => '311', 'title' => 'Phải trả người bán / Hãng tàu & Cược vỏ (TK 331 / 3388)', 'amount' => $payables],
                ['code' => '313', 'title' => 'Thuế GTGT đầu ra và các khoản phải nộp Nhà nước (TK 33311)', 'amount' => $outputVatAndTax],
            ],
            'equity' => [
                ['code' => '411', 'title' => 'Vốn góp của chủ sở hữu (TK 411)', 'amount' => $ownerCapital],
                ['code' => '421', 'title' => 'Lợi nhuận chưa phân phối (Lũy kế & Kỳ hiện tại)', 'amount' => $totalRetainedEarnings],
            ],
            'total_assets' => $totalAssets,
            'total_liabilities' => $totalLiabilities,
            'total_equity' => $totalEquity,
            'total_liabilities_and_equity' => $totalLiabilitiesAndEquity,
            'is_balanced' => $isBalanced,
        ];
    }

    /**
     * Generate Vietnam VAT Tax Declaration Report (Bảng Kê Hóa Đơn GTGT Bán Ra / Mua Vào).
     */
    public function getVatTaxReport(?string $periodCode = null, ?int $companyId = null): array
    {
        $companyId = $companyId ?? (TenantContext::getCompanyId() ?: 1);

        $period = $periodCode
            ? FiscalPeriod::withoutGlobalScopes()->where('company_id', $companyId)->where('period_code', $periodCode)->first()
            : null;

        $query = Invoice::withoutGlobalScopes()
            ->with(['partner', 'currency'])
            ->where('company_id', $companyId)
            ->whereIn('status', ['APPROVED', 'ISSUED', 'PAID'])
            ->orderByDesc('issue_date');

        if ($period) {
            $query->whereBetween('issue_date', [
                $period->start_date->toDateString(),
                $period->end_date->toDateString(),
            ]);
        }

        $allInvoices = $query->get();

        $outputInvoices = [];
        $inputInvoices = [];
        $totalOutputNet = 0.0;
        $totalOutputVat = 0.0;
        $totalInputNet = 0.0;
        $totalInputVat = 0.0;

        foreach ($allInvoices as $inv) {
            $rate = (float) ($inv->exchange_rate ?: 1.0);
            $netLocal = round((float) $inv->subtotal_amount * $rate, 2);
            $vatLocal = round((float) $inv->tax_amount * $rate, 2);
            $grossLocal = round((float) $inv->total_amount * $rate, 2);
            $vatPct = $netLocal > 0 ? round(($vatLocal / $netLocal) * 100, 1) : 0.0;

            $row = [
                'invoice_id' => $inv->id,
                'invoice_number' => $inv->invoice_number,
                'issue_date' => $inv->issue_date?->format('d/m/Y') ?? $inv->created_at->format('d/m/Y'),
                'partner_name' => $inv->partner?->legal_name ?? 'N/A',
                'tax_code' => $inv->partner?->tax_code ?? 'Chưa cập nhật MST',
                'currency_code' => $inv->currency?->code ?? 'VND',
                'net_amount_local' => $netLocal,
                'vat_rate_pct' => $vatPct,
                'vat_amount_local' => $vatLocal,
                'total_amount_local' => $grossLocal,
                'invoice_type' => $inv->invoice_type,
            ];

            if (in_array($inv->invoice_type, ['VENDOR_BILL', 'CREDIT_NOTE'])) {
                $inputInvoices[] = $row;
                $totalInputNet += $netLocal;
                $totalInputVat += $vatLocal;
            } else {
                $outputInvoices[] = $row;
                $totalOutputNet += $netLocal;
                $totalOutputVat += $vatLocal;
            }
        }

        // Compare against GL 33311 & 1331 balances
        $tb = $this->glService->getTrialBalance($periodCode, $companyId);
        $byCode = collect($tb['rows'])->keyBy('account_code');
        $glOutputVat = $byCode->has('33311') ? round($byCode->get('33311')['closing_credit'] - $byCode->get('33311')['closing_debit'], 2) : 0.0;
        $glInputVat = $byCode->has('1331') ? round($byCode->get('1331')['closing_debit'] - $byCode->get('1331')['closing_credit'], 2) : 0.0;

        // Effective VAT position uses max of invoice register or GL ledger so baseline GL demo entries also reflect accurately
        $effectiveOutputVat = $totalOutputVat > 0 ? round($totalOutputVat, 2) : $glOutputVat;
        $effectiveInputVat = $totalInputVat > 0 ? round($totalInputVat, 2) : $glInputVat;
        $netVatPayable = round($effectiveOutputVat - $effectiveInputVat, 2);

        return [
            'period_code' => $periodCode ?? 'ALL',
            'period_name' => $period?->period_name ?? 'Toàn bộ năm tài chính ' . now()->year,
            'output_invoices' => $outputInvoices,
            'input_invoices' => $inputInvoices,
            'total_output_net' => round($totalOutputNet, 2),
            'total_output_vat' => round($totalOutputVat, 2),
            'total_input_net' => round($totalInputNet, 2),
            'total_input_vat' => round($totalInputVat, 2),
            'gl_output_vat' => $glOutputVat,
            'gl_input_vat' => $glInputVat,
            'effective_output_vat' => $effectiveOutputVat,
            'effective_input_vat' => $effectiveInputVat,
            'net_vat_payable' => $netVatPayable,
        ];
    }

    /**
     * Build UTF-8 CSV content for Vietnam VAT Tax Declaration (HTKK import-friendly).
     */
    public function buildVatReportCsv(?string $periodCode = null, ?int $companyId = null): string
    {
        $report = $this->getVatTaxReport($periodCode, $companyId);
        $lines = [];
        $lines[] = ['Loại Bảng Kê', 'Số Hóa Đơn', 'Ngày Phát Hành', 'Đối Tác', 'Mã Số Thuế', 'Doanh Số Chưa Thuế (VND)', 'Thuế Suất (%)', 'Thuế GTGT (VND)', 'Tổng Thanh Toán (VND)'];

        foreach ($report['output_invoices'] as $r) {
            $lines[] = ['Bán Ra (Output)', $r['invoice_number'], $r['issue_date'], $r['partner_name'], $r['tax_code'], $r['net_amount_local'], $r['vat_rate_pct'], $r['vat_amount_local'], $r['total_amount_local']];
        }

        foreach ($report['input_invoices'] as $r) {
            $lines[] = ['Mua Vào (Input)', $r['invoice_number'], $r['issue_date'], $r['partner_name'], $r['tax_code'], $r['net_amount_local'], $r['vat_rate_pct'], $r['vat_amount_local'], $r['total_amount_local']];
        }

        $handle = fopen('php://temp', 'r+');
        fwrite($handle, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel Vietnamese support
        foreach ($lines as $row) {
            fputcsv($handle, $row);
        }
        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return $csv;
    }

    /**
     * Add a new Bank Statement transaction line.
     */
    public function addBankStatementLine(array $data): BankStatementLine
    {
        $bankAccount = BankAccount::withoutGlobalScopes()->findOrFail($data['bank_account_id']);
        $companyId = $data['company_id'] ?? $bankAccount->company_id;

        $lastLine = BankStatementLine::withoutGlobalScopes()
            ->where('bank_account_id', $bankAccount->id)
            ->orderByDesc('statement_date')
            ->orderByDesc('id')
            ->first();

        $prevBalance = $lastLine ? (float) $lastLine->running_balance : (float) $bankAccount->opening_balance;
        $debit = round((float) ($data['debit_amount'] ?? 0), 2);
        $credit = round((float) ($data['credit_amount'] ?? 0), 2);
        $newBalance = round($prevBalance + $credit - $debit, 2);

        return BankStatementLine::create([
            'company_id' => $companyId,
            'bank_account_id' => $bankAccount->id,
            'statement_date' => Carbon::parse($data['statement_date'] ?? now())->toDateString(),
            'transaction_ref' => $data['transaction_ref'] ?? ('FT-' . now()->format('ymdHis')),
            'description' => $data['description'],
            'debit_amount' => $debit,
            'credit_amount' => $credit,
            'running_balance' => $newBalance,
            'reconciliation_status' => 'UNMATCHED',
        ]);
    }

    /**
     * Automatically match UNMATCHED bank statement lines against posted GL Journal Entry lines
     * on the bank account's linked GL Account (e.g. 1121 / 1122).
     * Note: Bank Statement Credit (money in) matches GL Debit (1121 increase);
     *       Bank Statement Debit (money out) matches GL Credit (1121 decrease).
     */
    public function autoMatchBankStatements(int $bankAccountId): int
    {
        $bankAccount = BankAccount::withoutGlobalScopes()->findOrFail($bankAccountId);
        if (!$bankAccount->gl_account_id) {
            return 0;
        }

        $unmatchedLines = BankStatementLine::withoutGlobalScopes()
            ->where('bank_account_id', $bankAccount->id)
            ->where('reconciliation_status', 'UNMATCHED')
            ->get();

        $alreadyMatchedEntryIds = BankStatementLine::withoutGlobalScopes()
            ->where('bank_account_id', $bankAccount->id)
            ->where('reconciliation_status', 'MATCHED')
            ->whereNotNull('matched_journal_entry_id')
            ->pluck('matched_journal_entry_id')
            ->toArray();

        $matchedCount = 0;

        foreach ($unmatchedLines as $stmtLine) {
            $isDeposit = (float) $stmtLine->credit_amount > 0;
            $targetAmount = $isDeposit ? (float) $stmtLine->credit_amount : (float) $stmtLine->debit_amount;

            if ($targetAmount <= 0) {
                continue;
            }

            $glQuery = JournalEntryLine::query()
                ->join('journal_entries', 'journal_entry_lines.journal_entry_id', '=', 'journal_entries.id')
                ->where('journal_entries.company_id', $bankAccount->company_id)
                ->where('journal_entries.status', 'POSTED')
                ->where('journal_entry_lines.gl_account_id', $bankAccount->gl_account_id)
                ->whereNotIn('journal_entries.id', $alreadyMatchedEntryIds);

            if ($isDeposit) {
                $glQuery->where('journal_entry_lines.debit_amount', $targetAmount);
            } else {
                $glQuery->where('journal_entry_lines.credit_amount', $targetAmount);
            }

            $candidate = $glQuery->select('journal_entry_lines.journal_entry_id')->first();

            if ($candidate) {
                $stmtLine->update([
                    'matched_journal_entry_id' => $candidate->journal_entry_id,
                    'reconciliation_status' => 'MATCHED',
                    'reconciled_at' => now(),
                    'reconciled_by' => auth()->id(),
                ]);
                $alreadyMatchedEntryIds[] = $candidate->journal_entry_id;
                $matchedCount++;
            }
        }

        return $matchedCount;
    }

    /**
     * Manually reconcile / match a statement line.
     */
    public function manualMatchStatementLine(BankStatementLine $line, ?int $journalEntryId = null): BankStatementLine
    {
        $line->update([
            'matched_journal_entry_id' => $journalEntryId,
            'reconciliation_status' => 'MATCHED',
            'reconciled_at' => now(),
            'reconciled_by' => auth()->id(),
        ]);

        return $line->fresh();
    }

    /**
     * Reset a reconciled statement line back to UNMATCHED.
     */
    public function unmatchStatementLine(BankStatementLine $line): BankStatementLine
    {
        $line->update([
            'matched_journal_entry_id' => null,
            'matched_payment_id' => null,
            'reconciliation_status' => 'UNMATCHED',
            'reconciled_at' => null,
            'reconciled_by' => null,
        ]);

        return $line->fresh();
    }

    /**
     * Compute Bank Reconciliation Summary comparing Book Balance (GL) vs Statement Balance.
     */
    public function getBankReconciliationSummary(int $bankAccountId): array
    {
        $bankAccount = BankAccount::withoutGlobalScopes()->with('glAccount')->findOrFail($bankAccountId);

        $bookBalance = 0.0;
        if ($bankAccount->gl_account_id) {
            $ledger = $this->glService->getAccountLedger($bankAccount->gl_account_id);
            $bookBalance = $ledger['ending_balance'];
        }

        $lines = BankStatementLine::withoutGlobalScopes()
            ->where('bank_account_id', $bankAccount->id)
            ->orderBy('statement_date')
            ->orderBy('id')
            ->get();

        $statementBalance = (float) $bankAccount->opening_balance;
        $matchedCount = 0;
        $unmatchedCount = 0;

        foreach ($lines as $l) {
            $statementBalance += ((float) $l->credit_amount - (float) $l->debit_amount);
            if ($l->reconciliation_status === 'MATCHED') {
                $matchedCount++;
            } elseif ($l->reconciliation_status === 'UNMATCHED') {
                $unmatchedCount++;
            }
        }

        $totalLines = $lines->count();
        $matchRatePct = $totalLines > 0 ? round(($matchedCount / $totalLines) * 100, 1) : 100.0;
        $difference = round($bookBalance - $statementBalance, 2);

        return [
            'bank_account' => $bankAccount,
            'book_balance' => round($bookBalance, 2),
            'statement_balance' => round($statementBalance, 2),
            'difference' => $difference,
            'total_lines' => $totalLines,
            'matched_count' => $matchedCount,
            'unmatched_count' => $unmatchedCount,
            'match_rate_pct' => $matchRatePct,
        ];
    }
}
