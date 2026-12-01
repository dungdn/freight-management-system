<?php

use App\Livewire\Accounting\GeneralLedgerManager;
use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\Currency;
use App\Models\FiscalPeriod;
use App\Models\GlAccount;
use App\Models\Invoice;
use App\Models\JournalEntry;
use App\Models\Payment;
use App\Services\Accounting\GeneralLedgerService;
use App\Support\Tenancy\TenantContext;
use Livewire\Livewire;

beforeEach(function () {
    $this->company = Company::first();
    $this->branch = $this->company->branches()->first();
    TenantContext::setContext($this->company->id, $this->branch->id);

    $this->glService = app(GeneralLedgerService::class);
    $this->glService->seedChartOfAccountsAndPeriods($this->company->id, $this->branch->id);

    // Ensure current period is OPEN before each test
    FiscalPeriod::where('company_id', $this->company->id)
        ->where('period_code', now()->format('Y-m'))
        ->update(['status' => 'OPEN']);
});

afterEach(function () {
    // Restore OPEN status on current period
    FiscalPeriod::where('company_id', $this->company->id)
        ->where('period_code', now()->format('Y-m'))
        ->update(['status' => 'OPEN']);
    TenantContext::clearContext();
});

test('general ledger page renders successfully with livewire component', function () {
    $response = $this->get('/accounting/general-ledger');

    $response->assertStatus(200);
    $response->assertSeeLivewire(GeneralLedgerManager::class);
    $response->assertSee('General Ledger');
    $response->assertSee('Bút Toán Đã Ghi Sổ', false);
    $response->assertSee('Số Dư Quỹ & Ngân Hàng', false);
    $response->assertSee('Kiểm Tra Cân Đối Nợ / Có', false);
});

test('general ledger service seeds VAS TT200 chart of accounts, fiscal periods, and baseline entries', function () {
    $accounts = GlAccount::where('company_id', $this->company->id)->get();
    expect($accounts->count())->toBeGreaterThanOrEqual(20);
    expect($accounts->pluck('account_code')->toArray())->toContain('1111', '1121', '131', '331', '33311', '5113', '632', '642', '911');

    $periods = FiscalPeriod::where('company_id', $this->company->id)
        ->where('fiscal_year', (int) now()->year)
        ->get();
    expect($periods->count())->toBe(12);

    $entries = JournalEntry::where('company_id', $this->company->id)->get();
    expect($entries->count())->toBeGreaterThanOrEqual(4);
    expect($entries->first()->entry_number)->toStartWith('JE26-');
});

test('general ledger service enforces strict double-entry balance validation', function () {
    $acc642 = GlAccount::where('company_id', $this->company->id)->where('account_code', '642')->first();
    $acc1121 = GlAccount::where('company_id', $this->company->id)->where('account_code', '1121')->first();

    expect(fn () => $this->glService->createJournalEntry([
        'company_id' => $this->company->id,
        'branch_id' => $this->branch->id,
        'entry_date' => now()->toDateString(),
        'description' => 'Unbalanced test entry',
    ], [
        ['gl_account_id' => $acc642->id, 'debit_amount' => 5000000, 'credit_amount' => 0],
        ['gl_account_id' => $acc1121->id, 'debit_amount' => 0, 'credit_amount' => 4500000],
    ], true))->toThrow(InvalidArgumentException::class);
});

test('general ledger service creates draft, posts, and reverses journal entries accurately', function () {
    $acc642 = GlAccount::where('company_id', $this->company->id)->where('account_code', '642')->first();
    $acc1111 = GlAccount::where('company_id', $this->company->id)->where('account_code', '1111')->first();

    $draft = $this->glService->createJournalEntry([
        'company_id' => $this->company->id,
        'branch_id' => $this->branch->id,
        'entry_date' => now()->toDateString(),
        'reference_no' => 'TEST-DRAFT-01',
        'description' => 'Chi mua văn phòng phẩm bộ phận hiện trường',
    ], [
        ['gl_account_id' => $acc642->id, 'debit_amount' => 2500000, 'credit_amount' => 0],
        ['gl_account_id' => $acc1111->id, 'debit_amount' => 0, 'credit_amount' => 2500000],
    ], false);

    expect($draft->status)->toBe('DRAFT')
        ->and($draft->entry_number)->toStartWith('JE26-')
        ->and((float) $draft->total_debit)->toBe(2500000.0)
        ->and((float) $draft->total_credit)->toBe(2500000.0);

    // Post draft
    $posted = $this->glService->postJournalEntry($draft);
    expect($posted->status)->toBe('POSTED')
        ->and($posted->posted_at)->not->toBeNull();

    // Reverse posted entry
    $reversal = $this->glService->reverseJournalEntry($posted, 'Nhập sai chi phí');
    $posted->refresh();

    expect($posted->status)->toBe('REVERSED')
        ->and($posted->reversed_by_entry_id)->toBe($reversal->id)
        ->and($reversal->entry_type)->toBe('REVERSAL')
        ->and($reversal->status)->toBe('POSTED')
        ->and((float) $reversal->total_debit)->toBe(2500000.0);
});

test('general ledger service auto-posts AR invoice, AP vendor bill, and payment voucher idempotently', function () {
    $partner = BusinessPartner::where('company_id', $this->company->id)->first();
    $vnd = Currency::where('code', 'VND')->first();

    // 1. AR Customer Invoice
    $arInvoice = Invoice::create([
        'company_id' => $this->company->id,
        'branch_id' => $this->branch->id,
        'invoice_number' => 'INV26-GLTEST-' . rand(1000, 9999),
        'invoice_type' => 'CUSTOMER_INVOICE',
        'business_partner_id' => $partner->id,
        'currency_id' => $vnd->id,
        'exchange_rate' => 1,
        'subtotal_amount' => 50000000,
        'tax_amount' => 4000000,
        'total_amount' => 54000000,
        'status' => 'ISSUED',
        'issue_date' => now()->toDateString(),
    ]);

    $jeAr = $this->glService->autoPostFromInvoice($arInvoice);
    expect($jeAr->entry_type)->toBe('AR_INVOICE')
        ->and($jeAr->status)->toBe('POSTED')
        ->and((float) $jeAr->total_debit)->toBe(54000000.0)
        ->and((float) $jeAr->total_credit)->toBe(54000000.0)
        ->and($jeAr->lines->count())->toBe(3);

    // Idempotency check
    $jeArSecond = $this->glService->autoPostFromInvoice($arInvoice);
    expect($jeArSecond->id)->toBe($jeAr->id);

    // 2. AP Vendor Bill
    $apBill = Invoice::create([
        'company_id' => $this->company->id,
        'branch_id' => $this->branch->id,
        'invoice_number' => 'BILL26-GLTEST-' . rand(1000, 9999),
        'invoice_type' => 'VENDOR_BILL',
        'business_partner_id' => $partner->id,
        'currency_id' => $vnd->id,
        'exchange_rate' => 1,
        'subtotal_amount' => 30000000,
        'tax_amount' => 3000000,
        'total_amount' => 33000000,
        'status' => 'ISSUED',
        'issue_date' => now()->toDateString(),
    ]);

    $jeAp = $this->glService->autoPostFromInvoice($apBill);
    expect($jeAp->entry_type)->toBe('AP_BILL')
        ->and((float) $jeAp->total_debit)->toBe(33000000.0)
        ->and((float) $jeAp->total_credit)->toBe(33000000.0);

    // 3. Payment Receipt
    $receipt = Payment::create([
        'company_id' => $this->company->id,
        'branch_id' => $this->branch->id,
        'voucher_number' => 'RC26-GLTEST-' . rand(1000, 9999),
        'payment_type' => 'RECEIPT',
        'payment_method' => 'BANK_TRANSFER',
        'business_partner_id' => $partner->id,
        'currency_id' => $vnd->id,
        'exchange_rate' => 1,
        'amount' => 54000000,
        'amount_local' => 54000000,
        'unallocated_amount' => 0,
        'payment_date' => now()->toDateString(),
        'status' => 'POSTED',
    ]);

    $jeReceipt = $this->glService->autoPostFromPayment($receipt);
    expect($jeReceipt->entry_type)->toBe('CASH_RECEIPT')
        ->and((float) $jeReceipt->total_debit)->toBe(54000000.0)
        ->and((float) $jeReceipt->total_credit)->toBe(54000000.0);
});

test('trial balance reconciles debit and credit totals and account ledger computes running balance', function () {
    $tb = $this->glService->getTrialBalance();

    expect($tb['is_balanced'])->toBeTrue()
        ->and($tb['totals']['period_debit'])->toBeGreaterThan(0)
        ->and($tb['totals']['period_debit'])->toBe($tb['totals']['period_credit'])
        ->and($tb['totals']['closing_debit'])->toBe($tb['totals']['closing_credit']);

    $acc1121 = GlAccount::where('company_id', $this->company->id)->where('account_code', '1121')->first();
    $ledger = $this->glService->getAccountLedger($acc1121->id);

    expect($ledger['account']->account_code)->toBe('1121')
        ->and(count($ledger['entries']))->toBeGreaterThanOrEqual(1);
});

test('fiscal period lock blocks posting and livewire component handles tabs, manual JE, and print modals', function () {
    $currentPeriod = FiscalPeriod::where('company_id', $this->company->id)
        ->where('period_code', now()->format('Y-m'))
        ->first();

    $acc642 = GlAccount::where('company_id', $this->company->id)->where('account_code', '642')->first();
    $acc1121 = GlAccount::where('company_id', $this->company->id)->where('account_code', '1121')->first();

    // Lock period -> should throw RuntimeException when attempting to post
    $this->glService->toggleFiscalPeriodStatus($currentPeriod, 'LOCKED');
    expect(fn () => $this->glService->createJournalEntry([
        'company_id' => $this->company->id,
        'branch_id' => $this->branch->id,
        'entry_date' => now()->toDateString(),
        'description' => 'Should be blocked by lock',
    ], [
        ['gl_account_id' => $acc642->id, 'debit_amount' => 1000000, 'credit_amount' => 0],
        ['gl_account_id' => $acc1121->id, 'debit_amount' => 0, 'credit_amount' => 1000000],
    ], true))->toThrow(RuntimeException::class);

    // Reopen period
    $this->glService->toggleFiscalPeriodStatus($currentPeriod, 'OPEN');

    // Test Livewire component flows
    $component = Livewire::test(GeneralLedgerManager::class)
        ->assertSet('activeTab', 'JOURNALS')
        ->call('setTab', 'TRIAL_BALANCE')
        ->assertSet('activeTab', 'TRIAL_BALANCE')
        ->call('setTab', 'COA')
        ->assertSet('activeTab', 'COA')
        ->call('setTab', 'PERIODS')
        ->assertSet('activeTab', 'PERIODS')
        ->call('setTab', 'JOURNALS')
        ->call('openCreateJournalModal')
        ->assertSet('showCreateJournalModal', true)
        ->set('je_description', 'Hạch toán chi phí vận hành thử nghiệm Livewire')
        ->set('je_reference_no', 'LW-JE-999')
        ->set('je_lines', [
            ['gl_account_id' => $acc642->id, 'description' => 'Chi phí quản lý', 'debit_amount' => 3500000, 'credit_amount' => 0],
            ['gl_account_id' => $acc1121->id, 'description' => 'Chi qua ngân hàng', 'debit_amount' => 0, 'credit_amount' => 3500000],
        ])
        ->call('saveJournalEntry')
        ->assertSet('showCreateJournalModal', false)
        ->assertHasNoErrors();

    $created = JournalEntry::where('reference_no', 'LW-JE-999')->first();
    expect($created)->not->toBeNull()
        ->and($created->status)->toBe('POSTED');

    // Open Printable Voucher & Trial Balance Modals
    $component->call('openPrintVoucher', $created->id)
        ->assertSet('showPrintVoucherModal', true)
        ->assertSee('OFFICIAL GENERAL JOURNAL VOUCHER', false)
        ->call('closePrintVoucher')
        ->call('openPrintTrialBalance')
        ->assertSet('showPrintTrialBalanceModal', true)
        ->assertSee('OFFICIAL GENERAL LEDGER TRIAL BALANCE', false);
});
