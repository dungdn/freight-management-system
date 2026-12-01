<?php

use App\Livewire\Accounting\FinancialStatementsManager;
use App\Models\BankAccount;
use App\Models\BankStatementLine;
use App\Models\Company;
use App\Services\Accounting\FinancialStatementsService;
use App\Support\Tenancy\TenantContext;
use Livewire\Livewire;

beforeEach(function () {
    $this->company = Company::first();
    $this->branch = $this->company->branches()->first();
    TenantContext::setContext($this->company->id, $this->branch->id);

    $this->fsService = app(FinancialStatementsService::class);
    $this->fsService->seedBaselineBankAccountsAndStatements($this->company->id, $this->branch->id);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('financial statements page renders successfully with livewire component', function () {
    $response = $this->get('/accounting/financial-statements');

    $response->assertStatus(200);
    $response->assertSeeLivewire(FinancialStatementsManager::class);
    $response->assertSee('Lợi Nhuận Gộp (B02-DN)', false);
    $response->assertSee('Tổng Tài Sản (B01-DN)', false);
    $response->assertSee('Vị Thế Thuế GTGT', false);
    $response->assertSee('Tỷ Lệ Đối Soát Ngân Hàng', false);
});

test('income statement (B02-DN) accurately computes revenue, cogs, gross profit, and net profit', function () {
    $pnl = $this->fsService->getIncomeStatement();

    expect($pnl['freight_revenue'])->toBeGreaterThan(0)
        ->and($pnl['cogs'])->toBeGreaterThan(0)
        ->and($pnl['gross_profit'])->toBe(round($pnl['freight_revenue'] - $pnl['cogs'], 2))
        ->and($pnl['operating_profit'])->toBe(round(
            $pnl['gross_profit'] + $pnl['financial_income'] - $pnl['financial_expense'] - $pnl['admin_expense'],
            2
        ))
        ->and(count($pnl['lines']))->toBe(9);
});

test('balance sheet (B01-DN) satisfies accounting equation Assets === Liabilities + Equity', function () {
    $bs = $this->fsService->getBalanceSheet();

    expect($bs['is_balanced'])->toBeTrue()
        ->and($bs['total_assets'])->toBeGreaterThan(0)
        ->and($bs['total_assets'])->toBe($bs['total_liabilities_and_equity'])
        ->and(count($bs['assets']))->toBe(4)
        ->and(count($bs['liabilities']))->toBe(2)
        ->and(count($bs['equity']))->toBe(2);
});

test('vat tax report compiles input/output registers and generates UTF-8 CSV export', function () {
    $vat = $this->fsService->getVatTaxReport();

    expect($vat)->toHaveKeys([
        'output_invoices',
        'input_invoices',
        'effective_output_vat',
        'effective_input_vat',
        'net_vat_payable',
    ]);
    expect($vat['net_vat_payable'])->toBe(round($vat['effective_output_vat'] - $vat['effective_input_vat'], 2));

    $csv = $this->fsService->buildVatReportCsv();
    expect($csv)->toContain('Số Hóa Đơn')
        ->and($csv)->toContain('Thuế GTGT (VND)');
});

test('bank reconciliation seeds accounts, adds statement line, auto-matches GL entries, and supports manual unmatch', function () {
    $vcb = BankAccount::where('company_id', $this->company->id)
        ->where('account_code', 'VCB-VND-01')
        ->first();

    expect($vcb)->not->toBeNull();

    // Reset baseline lines to UNMATCHED first to test autoMatch deterministically
    BankStatementLine::where('bank_account_id', $vcb->id)->update([
        'reconciliation_status' => 'UNMATCHED',
        'matched_journal_entry_id' => null,
    ]);

    $matchedCount = $this->fsService->autoMatchBankStatements($vcb->id);
    expect($matchedCount)->toBeGreaterThanOrEqual(2);

    $summary = $this->fsService->getBankReconciliationSummary($vcb->id);
    expect($summary['matched_count'])->toBeGreaterThanOrEqual(2)
        ->and($summary['book_balance'])->toBeGreaterThan(0)
        ->and($summary['statement_balance'])->toBeGreaterThan(0);

    // Add a new statement line & manually match/unmatch
    $newLine = $this->fsService->addBankStatementLine([
        'company_id' => $this->company->id,
        'bank_account_id' => $vcb->id,
        'statement_date' => now()->toDateString(),
        'transaction_ref' => 'FT-TEST-' . rand(1000, 9999),
        'description' => 'Test bank deposit transaction',
        'credit_amount' => 15000000,
        'debit_amount' => 0,
    ]);

    expect($newLine->reconciliation_status)->toBe('UNMATCHED');

    $this->fsService->manualMatchStatementLine($newLine, null);
    $newLine->refresh();
    expect($newLine->reconciliation_status)->toBe('MATCHED');

    $this->fsService->unmatchStatementLine($newLine);
    $newLine->refresh();
    expect($newLine->reconciliation_status)->toBe('UNMATCHED');
});

test('financial statements livewire component switches all 4 tabs, adds statement line, and opens print modal', function () {
    $ref = 'FT-LW-' . rand(10000, 99999);

    $component = Livewire::test(FinancialStatementsManager::class)
        ->assertSet('activeTab', 'PNL')
        ->call('setTab', 'BALANCE_SHEET')
        ->assertSet('activeTab', 'BALANCE_SHEET')
        ->call('setTab', 'VAT')
        ->assertSet('activeTab', 'VAT')
        ->call('setTab', 'BANK_RECON')
        ->assertSet('activeTab', 'BANK_RECON')
        ->call('openAddStatementModal')
        ->assertSet('showAddStatementModal', true)
        ->set('stmt_ref', $ref)
        ->set('stmt_description', 'Khách hàng chuyển khoản thanh toán cước FCL')
        ->set('stmt_direction', 'CREDIT')
        ->set('stmt_amount', 25000000)
        ->call('saveStatementLine')
        ->assertSet('showAddStatementModal', false)
        ->assertHasNoErrors();

    expect(BankStatementLine::where('transaction_ref', $ref)->exists())->toBeTrue();

    $component->call('openPrintStatements')
        ->assertSet('showPrintStatementsModal', true)
        ->assertSee('OFFICIAL STATUTORY FINANCIAL STATEMENTS', false);
});
