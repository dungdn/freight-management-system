<?php

namespace App\Services\Accounting;

use App\Models\Currency;
use App\Models\FiscalPeriod;
use App\Models\GlAccount;
use App\Models\Invoice;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use App\Models\Payment;
use App\Services\Sequence\NumberingSequenceService;
use App\Support\Tenancy\TenantContext;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class GeneralLedgerService
{
    public function __construct(
        protected NumberingSequenceService $sequenceService
    ) {}

    /**
     * Seed Vietnamese VAS (Thông Tư 200/2014/TT-BTC) Chart of Accounts,
     * 12 monthly fiscal periods for the active year, and baseline posted journal entries.
     */
    public function seedChartOfAccountsAndPeriods(?int $companyId = null, ?int $branchId = null): void
    {
        $companyId = $companyId ?? (TenantContext::getCompanyId() ?: 1);
        $branchId = $branchId ?? (TenantContext::getBranchId() ?: 3);

        // 1. Seed Chart of Accounts if empty for this company
        if (GlAccount::withoutGlobalScopes()->where('company_id', $companyId)->count() === 0) {
            $accounts = [
                // ASSETS (Tài sản)
                ['code' => '111', 'name' => 'Tiền mặt', 'name_en' => 'Cash on Hand', 'type' => 'ASSET', 'normal' => 'DEBIT', 'level' => 1, 'postable' => false, 'parent' => null],
                ['code' => '1111', 'name' => 'Tiền Việt Nam (Quỹ VND)', 'name_en' => 'Cash on Hand - VND', 'type' => 'ASSET', 'normal' => 'DEBIT', 'level' => 2, 'postable' => true, 'parent' => '111'],
                ['code' => '1112', 'name' => 'Ngoại tệ (Quỹ USD/EUR)', 'name_en' => 'Cash on Hand - Foreign Currency', 'type' => 'ASSET', 'normal' => 'DEBIT', 'level' => 2, 'postable' => true, 'parent' => '111'],
                ['code' => '112', 'name' => 'Tiền gửi Ngân hàng', 'name_en' => 'Cash in Bank', 'type' => 'ASSET', 'normal' => 'DEBIT', 'level' => 1, 'postable' => false, 'parent' => null],
                ['code' => '1121', 'name' => 'Tiền gửi Ngân hàng VND', 'name_en' => 'Bank Deposit - VND', 'type' => 'ASSET', 'normal' => 'DEBIT', 'level' => 2, 'postable' => true, 'parent' => '112'],
                ['code' => '1122', 'name' => 'Tiền gửi Ngân hàng Ngoại tệ (USD)', 'name_en' => 'Bank Deposit - Foreign Currency', 'type' => 'ASSET', 'normal' => 'DEBIT', 'level' => 2, 'postable' => true, 'parent' => '112'],
                ['code' => '131', 'name' => 'Phải thu của khách hàng (AR)', 'name_en' => 'Accounts Receivable - Customers', 'type' => 'ASSET', 'normal' => 'DEBIT', 'level' => 1, 'postable' => true, 'parent' => null],
                ['code' => '133', 'name' => 'Thuế GTGT được khấu trừ', 'name_en' => 'Deductible Input VAT', 'type' => 'ASSET', 'normal' => 'DEBIT', 'level' => 1, 'postable' => false, 'parent' => null],
                ['code' => '1331', 'name' => 'Thuế GTGT được khấu trừ của hàng hóa, dịch vụ', 'name_en' => 'Input VAT - Goods & Services', 'type' => 'ASSET', 'normal' => 'DEBIT', 'level' => 2, 'postable' => true, 'parent' => '133'],
                ['code' => '1388', 'name' => 'Phải thu khác / Đại lý nước ngoài (Overseas Agents)', 'name_en' => 'Other Receivables / Overseas Agents', 'type' => 'ASSET', 'normal' => 'DEBIT', 'level' => 2, 'postable' => true, 'parent' => null],
                ['code' => '141', 'name' => 'Tạm ứng hiện trường (OPS Advance)', 'name_en' => 'Operational Advances', 'type' => 'ASSET', 'normal' => 'DEBIT', 'level' => 1, 'postable' => true, 'parent' => null],

                // LIABILITIES (Nợ phải trả)
                ['code' => '331', 'name' => 'Phải trả cho người bán / Hãng tàu (AP)', 'name_en' => 'Accounts Payable - Carriers & Vendors', 'type' => 'LIABILITY', 'normal' => 'CREDIT', 'level' => 1, 'postable' => true, 'parent' => null],
                ['code' => '333', 'name' => 'Thuế và các khoản phải nộp Nhà nước', 'name_en' => 'Taxes and Statutory Payables', 'type' => 'LIABILITY', 'normal' => 'CREDIT', 'level' => 1, 'postable' => false, 'parent' => null],
                ['code' => '33311', 'name' => 'Thuế GTGT đầu ra phải nộp', 'name_en' => 'Output VAT Payable', 'type' => 'LIABILITY', 'normal' => 'CREDIT', 'level' => 2, 'postable' => true, 'parent' => '333'],
                ['code' => '3388', 'name' => 'Phải trả, phải nộp khác / Cược vỏ Cont', 'name_en' => 'Other Payables / Container Deposits', 'type' => 'LIABILITY', 'normal' => 'CREDIT', 'level' => 2, 'postable' => true, 'parent' => null],

                // EQUITY (Vốn chủ sở hữu)
                ['code' => '411', 'name' => 'Vốn đầu tư của chủ sở hữu', 'name_en' => 'Owner Contributed Capital', 'type' => 'EQUITY', 'normal' => 'CREDIT', 'level' => 1, 'postable' => true, 'parent' => null],
                ['code' => '421', 'name' => 'Lợi nhuận sau thuế chưa phân phối', 'name_en' => 'Retained Earnings', 'type' => 'EQUITY', 'normal' => 'CREDIT', 'level' => 1, 'postable' => true, 'parent' => null],

                // REVENUE (Doanh thu)
                ['code' => '511', 'name' => 'Doanh thu bán hàng và cung cấp dịch vụ', 'name_en' => 'Operating Revenue', 'type' => 'REVENUE', 'normal' => 'CREDIT', 'level' => 1, 'postable' => false, 'parent' => null],
                ['code' => '5113', 'name' => 'Doanh thu cung cấp dịch vụ Logistics & Cước Vận Tải', 'name_en' => 'Freight & Logistics Service Revenue', 'type' => 'REVENUE', 'normal' => 'CREDIT', 'level' => 2, 'postable' => true, 'parent' => '511'],
                ['code' => '515', 'name' => 'Doanh thu hoạt động tài chính (Lãi chênh lệch tỷ giá)', 'name_en' => 'Financial Income (FX Gain)', 'type' => 'REVENUE', 'normal' => 'CREDIT', 'level' => 1, 'postable' => true, 'parent' => null],

                // EXPENSES (Chi phí)
                ['code' => '632', 'name' => 'Giá vốn hàng bán & Chi phí cước hãng tàu (COGS)', 'name_en' => 'Cost of Freight & Direct Logistics Services', 'type' => 'EXPENSE', 'normal' => 'DEBIT', 'level' => 1, 'postable' => true, 'parent' => null],
                ['code' => '635', 'name' => 'Chi phí tài chính (Lỗ chênh lệch tỷ giá)', 'name_en' => 'Financial Expenses (FX Loss)', 'type' => 'EXPENSE', 'normal' => 'DEBIT', 'level' => 1, 'postable' => true, 'parent' => null],
                ['code' => '642', 'name' => 'Chi phí quản lý doanh nghiệp (SG&A)', 'name_en' => 'General & Administrative Expenses', 'type' => 'EXPENSE', 'normal' => 'DEBIT', 'level' => 1, 'postable' => true, 'parent' => null],
                ['code' => '911', 'name' => 'Xác định kết quả kinh doanh', 'name_en' => 'Income Summary', 'type' => 'EQUITY', 'normal' => 'CREDIT', 'level' => 1, 'postable' => true, 'parent' => null],
            ];

            $codeToId = [];
            foreach ($accounts as $acc) {
                $created = GlAccount::withoutGlobalScopes()->create([
                    'company_id' => $companyId,
                    'account_code' => $acc['code'],
                    'account_name' => $acc['name'],
                    'account_name_en' => $acc['name_en'],
                    'account_type' => $acc['type'],
                    'normal_balance' => $acc['normal'],
                    'parent_id' => $acc['parent'] ? ($codeToId[$acc['parent']] ?? null) : null,
                    'level' => $acc['level'],
                    'is_postable' => $acc['postable'],
                    'is_active' => true,
                    'description' => "Tài khoản chuẩn VAS TT200 ({$acc['code']})",
                ]);
                $codeToId[$acc['code']] = $created->id;
            }
        }

        // 2. Seed 12 Monthly Fiscal Periods for current year (2026)
        $year = (int) now()->year;
        if (FiscalPeriod::withoutGlobalScopes()->where('company_id', $companyId)->where('fiscal_year', $year)->count() === 0) {
            for ($m = 1; $m <= 12; $m++) {
                $start = Carbon::create($year, $m, 1)->startOfDay();
                $end = $start->copy()->endOfMonth();
                $code = sprintf('%04d-%02d', $year, $m);
                $status = $m < (int) now()->month ? 'OPEN' : 'OPEN';

                FiscalPeriod::withoutGlobalScopes()->create([
                    'company_id' => $companyId,
                    'period_code' => $code,
                    'period_name' => "Kỳ kế toán Tháng {$m}/{$year}",
                    'fiscal_year' => $year,
                    'start_date' => $start,
                    'end_date' => $end,
                    'status' => $status,
                ]);
            }
        }

        // 3. Seed Baseline Opening & Operating Journal Entries if ledger is empty
        if (JournalEntry::withoutGlobalScopes()->where('company_id', $companyId)->count() === 0) {
            $acc1111 = $this->findAccountIdByCode($companyId, '1111');
            $acc1121 = $this->findAccountIdByCode($companyId, '1121');
            $acc131 = $this->findAccountIdByCode($companyId, '131');
            $acc331 = $this->findAccountIdByCode($companyId, '331');
            $acc33311 = $this->findAccountIdByCode($companyId, '33311');
            $acc411 = $this->findAccountIdByCode($companyId, '411');
            $acc5113 = $this->findAccountIdByCode($companyId, '5113');
            $acc632 = $this->findAccountIdByCode($companyId, '632');
            $acc642 = $this->findAccountIdByCode($companyId, '642');

            // Opening capital & cash injection
            $this->createJournalEntry([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'entry_date' => now()->startOfMonth()->toDateString(),
                'entry_type' => 'MANUAL',
                'reference_no' => 'OB-2026',
                'description' => 'Ghi nhận vốn điều lệ & số dư tiền gửi ngân hàng đầu kỳ',
                'currency_code' => 'VND',
            ], [
                ['gl_account_id' => $acc1121, 'description' => 'Số dư tiền gửi Vietcombank VND', 'debit_amount' => 2500000000, 'credit_amount' => 0],
                ['gl_account_id' => $acc1111, 'description' => 'Quỹ tiền mặt văn phòng HCM', 'debit_amount' => 150000000, 'credit_amount' => 0],
                ['gl_account_id' => $acc411, 'description' => 'Vốn góp chủ sở hữu Cargo FMS VN', 'debit_amount' => 0, 'credit_amount' => 2650000000],
            ], true);

            // Sample Ocean Export Revenue Journal
            $this->createJournalEntry([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'entry_date' => now()->subDays(2)->toDateString(),
                'entry_type' => 'AR_INVOICE',
                'reference_no' => 'INV26-SAMPLE01',
                'description' => 'Ghi nhận doanh thu cước biển FCL tuyến VNSGN-USLAX',
                'currency_code' => 'VND',
            ], [
                ['gl_account_id' => $acc131, 'description' => 'Phải thu khách hàng xuất khẩu FCL', 'debit_amount' => 129600000, 'credit_amount' => 0],
                ['gl_account_id' => $acc5113, 'description' => 'Doanh thu cước vận tải & phụ phí THC/BL', 'debit_amount' => 0, 'credit_amount' => 120000000],
                ['gl_account_id' => $acc33311, 'description' => 'Thuế GTGT đầu ra 8%', 'debit_amount' => 0, 'credit_amount' => 9600000],
            ], true);

            // Sample Carrier Freight Cost Journal
            $this->createJournalEntry([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'entry_date' => now()->subDay()->toDateString(),
                'entry_type' => 'AP_BILL',
                'reference_no' => 'BILL26-SAMPLE01',
                'description' => 'Ghi nhận giá vốn cước hãng tàu ONE Line & phí địa phương',
                'currency_code' => 'VND',
            ], [
                ['gl_account_id' => $acc632, 'description' => 'Chi phí cước biển Ocean Freight & THC', 'debit_amount' => 92000000, 'credit_amount' => 0],
                ['gl_account_id' => $acc331, 'description' => 'Phải trả hãng tàu Ocean Network Express', 'debit_amount' => 0, 'credit_amount' => 92000000],
            ], true);

            // Sample Office Admin Expense
            $this->createJournalEntry([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'entry_date' => now()->toDateString(),
                'entry_type' => 'BANK_PAYMENT',
                'reference_no' => 'UNC26-OFF01',
                'description' => 'Thanh toán chi phí thuê văn phòng & hệ thống phần mềm EDI',
                'currency_code' => 'VND',
            ], [
                ['gl_account_id' => $acc642, 'description' => 'Chi phí quản lý doanh nghiệp tháng hiện tại', 'debit_amount' => 18500000, 'credit_amount' => 0],
                ['gl_account_id' => $acc1121, 'description' => 'Chuyển khoản ngân hàng thanh toán', 'debit_amount' => 0, 'credit_amount' => 18500000],
            ], true);
        }
    }

    /**
     * Create a new double-entry journal entry with strict Debit = Credit balance validation.
     */
    public function createJournalEntry(array $header, array $lines, bool $autoPost = false): JournalEntry
    {
        $companyId = $header['company_id'] ?? (TenantContext::getCompanyId() ?: 1);
        $branchId = $header['branch_id'] ?? (TenantContext::getBranchId() ?: 3);

        if (count($lines) < 2) {
            throw new InvalidArgumentException('A double-entry journal entry requires at least 2 accounting lines.');
        }

        $totalDebit = 0.0;
        $totalCredit = 0.0;
        foreach ($lines as $line) {
            $d = round((float) ($line['debit_amount'] ?? 0), 2);
            $c = round((float) ($line['credit_amount'] ?? 0), 2);
            if ($d < 0 || $c < 0) {
                throw new InvalidArgumentException('Debit and Credit amounts cannot be negative.');
            }
            if ($d > 0 && $c > 0) {
                throw new InvalidArgumentException('A single journal line cannot have both Debit and Credit amounts.');
            }
            $totalDebit += $d;
            $totalCredit += $c;
        }

        $totalDebit = round($totalDebit, 2);
        $totalCredit = round($totalCredit, 2);

        if ($totalDebit <= 0) {
            throw new InvalidArgumentException('Total journal entry amount must be greater than zero.');
        }

        if (abs($totalDebit - $totalCredit) > 0.01) {
            throw new InvalidArgumentException(
                "Double-entry imbalance detected: Total Debit ({$totalDebit}) does not equal Total Credit ({$totalCredit})."
            );
        }

        $entryDate = Carbon::parse($header['entry_date'] ?? now());
        $periodCode = $entryDate->format('Y-m');
        $fiscalPeriod = FiscalPeriod::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('period_code', $periodCode)
            ->first();

        if ($fiscalPeriod && $fiscalPeriod->status !== 'OPEN') {
            throw new RuntimeException("Kỳ kế toán {$fiscalPeriod->period_code} đang ở trạng thái {$fiscalPeriod->status}, không thể hạch toán thêm bút toán.");
        }

        $vndCurrency = Currency::where('code', $header['currency_code'] ?? 'VND')->first();

        return DB::transaction(function () use ($header, $lines, $companyId, $branchId, $entryDate, $fiscalPeriod, $vndCurrency, $totalDebit, $totalCredit, $autoPost) {
            $entryNumber = $header['entry_number'] ?? $this->sequenceService->generate('JOURNAL_ENTRY', $branchId, $companyId);

            $entry = JournalEntry::create([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'fiscal_period_id' => $fiscalPeriod?->id,
                'entry_number' => $entryNumber,
                'entry_date' => $entryDate->toDateString(),
                'entry_type' => $header['entry_type'] ?? 'MANUAL',
                'source_type' => $header['source_type'] ?? null,
                'source_id' => $header['source_id'] ?? null,
                'reference_no' => $header['reference_no'] ?? null,
                'description' => $header['description'] ?? 'Bút toán kế toán tổng hợp',
                'currency_id' => $header['currency_id'] ?? $vndCurrency?->id,
                'currency_code' => $header['currency_code'] ?? 'VND',
                'exchange_rate' => $header['exchange_rate'] ?? 1.0,
                'total_debit' => $totalDebit,
                'total_credit' => $totalCredit,
                'status' => $autoPost ? 'POSTED' : 'DRAFT',
                'posted_at' => $autoPost ? now() : null,
                'posted_by' => $autoPost ? auth()->id() : null,
                'created_by' => $header['created_by'] ?? auth()->id(),
            ]);

            foreach ($lines as $line) {
                JournalEntryLine::create([
                    'journal_entry_id' => $entry->id,
                    'gl_account_id' => $line['gl_account_id'],
                    'business_partner_id' => $line['business_partner_id'] ?? null,
                    'shipment_id' => $line['shipment_id'] ?? null,
                    'description' => $line['description'] ?? $entry->description,
                    'debit_amount' => round((float) ($line['debit_amount'] ?? 0), 2),
                    'credit_amount' => round((float) ($line['credit_amount'] ?? 0), 2),
                    'currency_code' => $line['currency_code'] ?? $entry->currency_code,
                    'foreign_amount' => $line['foreign_amount'] ?? null,
                ]);
            }

            return $entry->load('lines.glAccount');
        });
    }

    /**
     * Post a DRAFT journal entry to the General Ledger.
     */
    public function postJournalEntry(JournalEntry $entry): JournalEntry
    {
        if ($entry->status !== 'DRAFT') {
            throw new RuntimeException("Chỉ có thể ghi sổ bút toán ở trạng thái DRAFT (hiện tại: {$entry->status}).");
        }

        if ($entry->fiscalPeriod && $entry->fiscalPeriod->status !== 'OPEN') {
            throw new RuntimeException("Kỳ kế toán {$entry->fiscalPeriod->period_code} đã khóa, không thể ghi sổ.");
        }

        if (abs((float) $entry->total_debit - (float) $entry->total_credit) > 0.01) {
            throw new RuntimeException('Bút toán không cân bằng Nợ/Có, không thể ghi sổ.');
        }

        $entry->update([
            'status' => 'POSTED',
            'posted_at' => now(),
            'posted_by' => auth()->id(),
        ]);

        return $entry->fresh('lines.glAccount');
    }

    /**
     * Reverse a POSTED journal entry by creating an exact mirror offsetting entry.
     */
    public function reverseJournalEntry(JournalEntry $entry, ?string $reason = null): JournalEntry
    {
        if ($entry->status !== 'POSTED') {
            throw new RuntimeException('Chỉ có thể đảo bút toán đã ghi sổ (POSTED).');
        }

        $entry->load('lines');
        $reversalLines = [];
        foreach ($entry->lines as $line) {
            $reversalLines[] = [
                'gl_account_id' => $line->gl_account_id,
                'business_partner_id' => $line->business_partner_id,
                'shipment_id' => $line->shipment_id,
                'description' => 'Đảo bút toán: ' . $line->description,
                'debit_amount' => (float) $line->credit_amount,
                'credit_amount' => (float) $line->debit_amount,
                'currency_code' => $line->currency_code,
            ];
        }

        $reversal = $this->createJournalEntry([
            'company_id' => $entry->company_id,
            'branch_id' => $entry->branch_id,
            'entry_date' => now()->toDateString(),
            'entry_type' => 'REVERSAL',
            'source_type' => 'JournalEntry',
            'source_id' => $entry->id,
            'reference_no' => 'REV-' . $entry->entry_number,
            'description' => "Bút toán đảo cho {$entry->entry_number}" . ($reason ? " - {$reason}" : ''),
            'currency_code' => $entry->currency_code,
            'exchange_rate' => $entry->exchange_rate,
        ], $reversalLines, true);

        $entry->update([
            'status' => 'REVERSED',
            'reversed_by_entry_id' => $reversal->id,
        ]);

        return $reversal;
    }

    /**
     * Automatically post an Invoice (AR Customer Invoice / Debit Note or AP Vendor Bill) to General Ledger.
     * Idempotent: returns existing entry if already posted.
     */
    public function autoPostFromInvoice(Invoice $invoice): JournalEntry
    {
        $existing = JournalEntry::withoutGlobalScopes()
            ->where('company_id', $invoice->company_id)
            ->where('source_type', 'Invoice')
            ->where('source_id', $invoice->id)
            ->first();

        if ($existing) {
            return $existing;
        }

        $rate = (float) ($invoice->exchange_rate ?: 1.0);
        $subtotalLocal = round((float) $invoice->subtotal_amount * $rate, 2);
        $taxLocal = round((float) $invoice->tax_amount * $rate, 2);
        $totalLocal = round($subtotalLocal + $taxLocal, 2);

        if ($totalLocal <= 0) {
            $totalLocal = round((float) $invoice->total_amount * $rate, 2);
            $subtotalLocal = $totalLocal;
            $taxLocal = 0;
        }

        $isPayable = in_array($invoice->invoice_type, ['VENDOR_BILL', 'CREDIT_NOTE']);

        if (!$isPayable) {
            // AR Customer Invoice / Debit Note: Dr 131 / Cr 5113 + Cr 33311
            $acc131 = $this->findAccountIdByCode($invoice->company_id, '131');
            $acc5113 = $this->findAccountIdByCode($invoice->company_id, '5113');
            $acc33311 = $this->findAccountIdByCode($invoice->company_id, '33311');

            $lines = [
                [
                    'gl_account_id' => $acc131,
                    'business_partner_id' => $invoice->business_partner_id,
                    'shipment_id' => $invoice->shipment_id,
                    'description' => "Phải thu hóa đơn {$invoice->invoice_number}",
                    'debit_amount' => $totalLocal,
                    'credit_amount' => 0,
                ],
                [
                    'gl_account_id' => $acc5113,
                    'business_partner_id' => $invoice->business_partner_id,
                    'shipment_id' => $invoice->shipment_id,
                    'description' => "Doanh thu dịch vụ theo hóa đơn {$invoice->invoice_number}",
                    'debit_amount' => 0,
                    'credit_amount' => $subtotalLocal,
                ],
            ];

            if ($taxLocal > 0 && $acc33311) {
                $lines[] = [
                    'gl_account_id' => $acc33311,
                    'business_partner_id' => $invoice->business_partner_id,
                    'shipment_id' => $invoice->shipment_id,
                    'description' => "Thuế GTGT đầu ra hóa đơn {$invoice->invoice_number}",
                    'debit_amount' => 0,
                    'credit_amount' => $taxLocal,
                ];
            }

            $entryType = 'AR_INVOICE';
            $desc = "Tự động hạch toán hóa đơn bán hàng {$invoice->invoice_number}";
        } else {
            // AP Vendor Bill: Dr 632 + Dr 1331 / Cr 331
            $acc632 = $this->findAccountIdByCode($invoice->company_id, '632');
            $acc1331 = $this->findAccountIdByCode($invoice->company_id, '1331');
            $acc331 = $this->findAccountIdByCode($invoice->company_id, '331');

            $lines = [
                [
                    'gl_account_id' => $acc632,
                    'business_partner_id' => $invoice->business_partner_id,
                    'shipment_id' => $invoice->shipment_id,
                    'description' => "Giá vốn dịch vụ theo chứng từ {$invoice->invoice_number}",
                    'debit_amount' => $subtotalLocal,
                    'credit_amount' => 0,
                ],
            ];

            if ($taxLocal > 0 && $acc1331) {
                $lines[] = [
                    'gl_account_id' => $acc1331,
                    'business_partner_id' => $invoice->business_partner_id,
                    'shipment_id' => $invoice->shipment_id,
                    'description' => "Thuế GTGT đầu vào khấu trừ {$invoice->invoice_number}",
                    'debit_amount' => $taxLocal,
                    'credit_amount' => 0,
                ];
            }

            $lines[] = [
                'gl_account_id' => $acc331,
                'business_partner_id' => $invoice->business_partner_id,
                'shipment_id' => $invoice->shipment_id,
                'description' => "Phải trả nhà cung cấp / hãng tàu {$invoice->invoice_number}",
                'debit_amount' => 0,
                'credit_amount' => $totalLocal,
            ];

            $entryType = 'AP_BILL';
            $desc = "Tự động hạch toán hóa đơn chi phí đầu vào {$invoice->invoice_number}";
        }

        return $this->createJournalEntry([
            'company_id' => $invoice->company_id,
            'branch_id' => $invoice->branch_id,
            'entry_date' => $invoice->issue_date?->toDateString() ?? now()->toDateString(),
            'entry_type' => $entryType,
            'source_type' => 'Invoice',
            'source_id' => $invoice->id,
            'reference_no' => $invoice->invoice_number,
            'description' => $desc,
            'currency_code' => 'VND',
            'exchange_rate' => $rate,
        ], $lines, true);
    }

    /**
     * Automatically post a Cash/Bank Receipt or Vendor Payment Voucher to General Ledger.
     */
    public function autoPostFromPayment(Payment $payment): JournalEntry
    {
        $existing = JournalEntry::withoutGlobalScopes()
            ->where('company_id', $payment->company_id)
            ->where('source_type', 'Payment')
            ->where('source_id', $payment->id)
            ->first();

        if ($existing) {
            return $existing;
        }

        $amountLocal = round((float) $payment->amount_local, 2);
        if ($amountLocal <= 0) {
            $amountLocal = round((float) $payment->amount * (float) ($payment->exchange_rate ?: 1), 2);
        }

        $cashOrBankCode = $payment->payment_method === 'CASH' ? '1111' : '1121';
        $accCashBank = $this->findAccountIdByCode($payment->company_id, $cashOrBankCode);

        if ($payment->payment_type === 'RECEIPT') {
            $acc131 = $this->findAccountIdByCode($payment->company_id, '131');
            $lines = [
                [
                    'gl_account_id' => $accCashBank,
                    'business_partner_id' => $payment->business_partner_id,
                    'description' => "Thu tiền khách hàng phiếu {$payment->voucher_number}",
                    'debit_amount' => $amountLocal,
                    'credit_amount' => 0,
                ],
                [
                    'gl_account_id' => $acc131,
                    'business_partner_id' => $payment->business_partner_id,
                    'description' => "Giảm công nợ phải thu phiếu {$payment->voucher_number}",
                    'debit_amount' => 0,
                    'credit_amount' => $amountLocal,
                ],
            ];
            $entryType = 'CASH_RECEIPT';
            $desc = "Tự động hạch toán phiếu thu tiền {$payment->voucher_number}";
        } else {
            $acc331 = $this->findAccountIdByCode($payment->company_id, '331');
            $lines = [
                [
                    'gl_account_id' => $acc331,
                    'business_partner_id' => $payment->business_partner_id,
                    'description' => "Thanh toán công nợ phải trả phiếu {$payment->voucher_number}",
                    'debit_amount' => $amountLocal,
                    'credit_amount' => 0,
                ],
                [
                    'gl_account_id' => $accCashBank,
                    'business_partner_id' => $payment->business_partner_id,
                    'description' => "Chi tiền / UNC thanh toán {$payment->voucher_number}",
                    'debit_amount' => 0,
                    'credit_amount' => $amountLocal,
                ],
            ];
            $entryType = 'BANK_PAYMENT';
            $desc = "Tự động hạch toán phiếu chi / UNC {$payment->voucher_number}";
        }

        return $this->createJournalEntry([
            'company_id' => $payment->company_id,
            'branch_id' => $payment->branch_id,
            'entry_date' => $payment->payment_date?->toDateString() ?? now()->toDateString(),
            'entry_type' => $entryType,
            'source_type' => 'Payment',
            'source_id' => $payment->id,
            'reference_no' => $payment->voucher_number,
            'description' => $desc,
            'currency_code' => 'VND',
            'exchange_rate' => $payment->exchange_rate ?: 1.0,
        ], $lines, true);
    }

    /**
     * Bulk synchronize any unposted Issued/Paid Invoices and Posted Payments into GL.
     */
    public function syncUnpostedOperationalDocuments(?int $companyId = null): int
    {
        $companyId = $companyId ?? (TenantContext::getCompanyId() ?: 1);
        $postedCount = 0;

        $postedInvoiceIds = JournalEntry::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('source_type', 'Invoice')
            ->pluck('source_id')
            ->filter()
            ->toArray();

        $invoices = Invoice::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->whereIn('status', ['APPROVED', 'ISSUED', 'PAID'])
            ->where('total_amount', '>', 0)
            ->whereNotIn('id', $postedInvoiceIds)
            ->get();

        foreach ($invoices as $invoice) {
            $this->autoPostFromInvoice($invoice);
            $postedCount++;
        }

        $postedPaymentIds = JournalEntry::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('source_type', 'Payment')
            ->pluck('source_id')
            ->filter()
            ->toArray();

        $payments = Payment::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('status', 'POSTED')
            ->where('amount', '>', 0)
            ->whereNotIn('id', $postedPaymentIds)
            ->get();

        foreach ($payments as $payment) {
            $this->autoPostFromPayment($payment);
            $postedCount++;
        }

        return $postedCount;
    }

    /**
     * Compute full double-entry Trial Balance (Bảng Cân Đối Số Phát Sinh).
     */
    public function getTrialBalance(?string $periodCode = null, ?int $companyId = null): array
    {
        $companyId = $companyId ?? (TenantContext::getCompanyId() ?: 1);

        $accounts = GlAccount::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('is_postable', true)
            ->orderBy('account_code')
            ->get();

        $period = $periodCode
            ? FiscalPeriod::withoutGlobalScopes()->where('company_id', $companyId)->where('period_code', $periodCode)->first()
            : null;

        $rows = [];
        $totals = [
            'period_debit' => 0.0,
            'period_credit' => 0.0,
            'closing_debit' => 0.0,
            'closing_credit' => 0.0,
        ];

        foreach ($accounts as $account) {
            $query = JournalEntryLine::query()
                ->join('journal_entries', 'journal_entry_lines.journal_entry_id', '=', 'journal_entries.id')
                ->where('journal_entries.company_id', $companyId)
                ->where('journal_entries.status', 'POSTED')
                ->where('journal_entry_lines.gl_account_id', $account->id);

            if ($period) {
                $query->whereBetween('journal_entries.entry_date', [
                    $period->start_date->toDateString(),
                    $period->end_date->toDateString(),
                ]);
            }

            $agg = $query->selectRaw('COALESCE(SUM(debit_amount), 0) as sum_debit, COALESCE(SUM(credit_amount), 0) as sum_credit')->first();

            $periodDebit = round((float) ($agg->sum_debit ?? 0), 2);
            $periodCredit = round((float) ($agg->sum_credit ?? 0), 2);

            $net = round($periodDebit - $periodCredit, 2);
            $closingDebit = $net > 0 ? $net : 0.0;
            $closingCredit = $net < 0 ? abs($net) : 0.0;

            if ($periodDebit > 0 || $periodCredit > 0) {
                $rows[] = [
                    'account_id' => $account->id,
                    'account_code' => $account->account_code,
                    'account_name' => $account->account_name,
                    'account_type' => $account->account_type,
                    'normal_balance' => $account->normal_balance,
                    'period_debit' => $periodDebit,
                    'period_credit' => $periodCredit,
                    'closing_debit' => $closingDebit,
                    'closing_credit' => $closingCredit,
                ];

                $totals['period_debit'] = round($totals['period_debit'] + $periodDebit, 2);
                $totals['period_credit'] = round($totals['period_credit'] + $periodCredit, 2);
                $totals['closing_debit'] = round($totals['closing_debit'] + $closingDebit, 2);
                $totals['closing_credit'] = round($totals['closing_credit'] + $closingCredit, 2);
            }
        }

        $isBalanced = abs($totals['period_debit'] - $totals['period_credit']) < 0.01
            && abs($totals['closing_debit'] - $totals['closing_credit']) < 0.01;

        return [
            'period_code' => $periodCode ?? 'ALL',
            'period_name' => $period?->period_name ?? 'Toàn bộ năm tài chính ' . now()->year,
            'rows' => $rows,
            'totals' => $totals,
            'is_balanced' => $isBalanced,
        ];
    }

    /**
     * Get detailed General Ledger lines with running balance for a specific GL Account.
     */
    public function getAccountLedger(int $glAccountId, ?string $periodCode = null): array
    {
        $account = GlAccount::withoutGlobalScopes()->findOrFail($glAccountId);

        $query = JournalEntryLine::query()
            ->with(['journalEntry', 'businessPartner'])
            ->join('journal_entries', 'journal_entry_lines.journal_entry_id', '=', 'journal_entries.id')
            ->where('journal_entries.status', 'POSTED')
            ->where('journal_entry_lines.gl_account_id', $account->id)
            ->orderBy('journal_entries.entry_date')
            ->orderBy('journal_entries.id')
            ->select('journal_entry_lines.*');

        if ($periodCode) {
            $period = FiscalPeriod::withoutGlobalScopes()
                ->where('company_id', $account->company_id)
                ->where('period_code', $periodCode)
                ->first();
            if ($period) {
                $query->whereBetween('journal_entries.entry_date', [
                    $period->start_date->toDateString(),
                    $period->end_date->toDateString(),
                ]);
            }
        }

        $lines = $query->get();
        $runningBalance = 0.0;
        $entries = [];

        foreach ($lines as $line) {
            if ($account->normal_balance === 'DEBIT') {
                $runningBalance += ((float) $line->debit_amount - (float) $line->credit_amount);
            } else {
                $runningBalance += ((float) $line->credit_amount - (float) $line->debit_amount);
            }

            $entries[] = [
                'entry_date' => $line->journalEntry->entry_date->format('d/m/Y'),
                'entry_number' => $line->journalEntry->entry_number,
                'reference_no' => $line->journalEntry->reference_no,
                'description' => $line->description,
                'partner_name' => $line->businessPartner?->legal_name,
                'debit_amount' => (float) $line->debit_amount,
                'credit_amount' => (float) $line->credit_amount,
                'running_balance' => round($runningBalance, 2),
            ];
        }

        return [
            'account' => $account,
            'entries' => $entries,
            'ending_balance' => round($runningBalance, 2),
        ];
    }

    /**
     * Open, Lock, or Close a Fiscal Period.
     */
    public function toggleFiscalPeriodStatus(FiscalPeriod $period, string $newStatus): FiscalPeriod
    {
        if (!in_array($newStatus, ['OPEN', 'LOCKED', 'CLOSED'])) {
            throw new InvalidArgumentException("Trạng thái kỳ kế toán không hợp lệ: {$newStatus}");
        }

        $period->update([
            'status' => $newStatus,
            'closed_at' => $newStatus === 'CLOSED' ? now() : null,
            'closed_by' => $newStatus === 'CLOSED' ? auth()->id() : null,
        ]);

        return $period->fresh();
    }

    /**
     * Compute 4 top-level Accounting & GL KPIs.
     */
    public function getAccountingKPIs(?int $companyId = null): array
    {
        $companyId = $companyId ?? (TenantContext::getCompanyId() ?: 1);

        $postedCount = JournalEntry::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('status', 'POSTED')
            ->count();

        $draftCount = JournalEntry::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('status', 'DRAFT')
            ->count();

        $trialBalance = $this->getTrialBalance(null, $companyId);
        $rowsByCode = collect($trialBalance['rows'])->keyBy('account_code');

        $cashAndBank = 0.0;
        foreach (['1111', '1112', '1121', '1122'] as $code) {
            if ($rowsByCode->has($code)) {
                $r = $rowsByCode->get($code);
                $cashAndBank += ($r['closing_debit'] - $r['closing_credit']);
            }
        }

        $totalRevenue = 0.0;
        if ($rowsByCode->has('5113')) {
            $r = $rowsByCode->get('5113');
            $totalRevenue += ($r['closing_credit'] - $r['closing_debit']);
        }
        if ($rowsByCode->has('515')) {
            $r = $rowsByCode->get('515');
            $totalRevenue += ($r['closing_credit'] - $r['closing_debit']);
        }

        $totalExpense = 0.0;
        foreach (['632', '635', '642'] as $code) {
            if ($rowsByCode->has($code)) {
                $r = $rowsByCode->get($code);
                $totalExpense += ($r['closing_debit'] - $r['closing_credit']);
            }
        }

        return [
            'posted_entries' => $postedCount,
            'draft_entries' => $draftCount,
            'cash_and_bank' => round($cashAndBank, 2),
            'total_revenue' => round($totalRevenue, 2),
            'total_expense' => round($totalExpense, 2),
            'net_profit' => round($totalRevenue - $totalExpense, 2),
            'is_balanced' => $trialBalance['is_balanced'],
            'total_debit' => $trialBalance['totals']['period_debit'],
            'total_credit' => $trialBalance['totals']['period_credit'],
        ];
    }

    /**
     * Resolve GL account ID by account code.
     */
    protected function findAccountIdByCode(int $companyId, string $code): int
    {
        $account = GlAccount::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('account_code', $code)
            ->first();

        if (!$account) {
            throw new RuntimeException("Không tìm thấy tài khoản kế toán mã {$code} trong hệ thống tài khoản công ty.");
        }

        return $account->id;
    }
}
