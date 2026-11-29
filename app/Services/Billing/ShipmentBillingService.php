<?php

namespace App\Services\Billing;

use App\Models\BusinessPartner;
use App\Models\ChargeCode;
use App\Models\Invoice;
use App\Models\InvoiceLine;
use App\Models\Payment;
use App\Models\PaymentAllocation;
use App\Models\Shipment;
use App\Models\ShipmentCharge;
use App\Services\Operations\FreightOperationsService;
use App\Services\Sequence\NumberingSequenceService;
use App\Support\Tenancy\TenantContext;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class ShipmentBillingService
{
    public function __construct(
        protected NumberingSequenceService $sequenceService,
        protected FreightOperationsService $operationsService
    ) {}

    /**
     * Add a revenue (RECEIVABLE) or cost (PAYABLE) charge to a shipment.
     */
    public function addCharge(int|Shipment $shipment, array $data): ShipmentCharge
    {
        $sh = $shipment instanceof Shipment ? $shipment : Shipment::findOrFail($shipment);

        $companyId = $sh->company_id;
        $branchId = $sh->branch_id;

        $chargeType = strtoupper($data['charge_type'] ?? 'RECEIVABLE');
        $billToPartnerId = $data['bill_to_partner_id'] ?? ($chargeType === 'RECEIVABLE' ? $sh->customer_id : $sh->carrier_partner_id);

        if (!$billToPartnerId) {
            throw new InvalidArgumentException("A valid business partner (bill-to) is required for {$chargeType} charge.");
        }

        return DB::transaction(function () use ($sh, $companyId, $branchId, $chargeType, $billToPartnerId, $data) {
            $currencyId = $data['currency_id'] ?? 1; // Default USD
            $exchangeRate = (float) ($data['exchange_rate'] ?? 1.0);
            $qty = (float) ($data['quantity'] ?? 1);
            $price = (float) ($data['unit_price'] ?? 0);
            $amount = $qty * $price;
            $amountLocal = $amount * $exchangeRate;
            $taxRate = (float) ($data['tax_rate'] ?? 0);
            $taxAmount = $amount * ($taxRate / 100);
            $totalAmount = $amount + $taxAmount;

            return ShipmentCharge::create([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'shipment_id' => $sh->id,
                'charge_code_id' => $data['charge_code_id'] ?? null,
                'charge_type' => $chargeType,
                'bill_to_partner_id' => $billToPartnerId,
                'currency_id' => $currencyId,
                'exchange_rate' => $exchangeRate,
                'unit' => $data['unit'] ?? 'UNIT',
                'quantity' => $qty,
                'unit_price' => $price,
                'amount' => $amount,
                'amount_local' => $amountLocal,
                'tax_code_id' => $data['tax_code_id'] ?? null,
                'tax_rate' => $taxRate,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'status' => $data['status'] ?? 'APPROVED',
                'description' => $data['description'] ?? 'Freight Charge',
                'notes' => $data['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);
        });
    }

    /**
     * Automatically populate charges from the shipment's originating Quotation.
     */
    public function autoImportChargesFromQuotation(int|Shipment $shipment): int
    {
        $sh = $shipment instanceof Shipment ? $shipment : Shipment::findOrFail($shipment);
        $sh->load(['quotation.latestRevision.lines', 'salesOrder.quotationRevision.lines']);

        $quoteRev = $sh->salesOrder?->quotationRevision ?? $sh->quotation?->latestRevision;
        if (!$quoteRev || $quoteRev->lines->isEmpty()) {
            return 0;
        }

        $imported = 0;
        $currencyId = $quoteRev->currency_id;
        $exchangeRate = (float) ($quoteRev->exchange_rate ?: 1.0);

        DB::transaction(function () use ($sh, $quoteRev, $currencyId, $exchangeRate, &$imported) {
            foreach ($quoteRev->lines as $line) {
                // 1. Add Receivable (Customer Revenue)
                $this->addCharge($sh, [
                    'charge_code_id' => $line->charge_code_id,
                    'charge_type' => 'RECEIVABLE',
                    'bill_to_partner_id' => $sh->customer_id,
                    'currency_id' => $currencyId,
                    'exchange_rate' => $exchangeRate,
                    'unit' => $line->unit,
                    'quantity' => $line->quantity,
                    'unit_price' => $line->unit_price,
                    'description' => $line->description,
                    'status' => 'APPROVED',
                ]);
                $imported++;

                // 2. Add Payable (Carrier/Vendor Cost) if cost exists
                if ((float) $line->cost_unit_price > 0 && $sh->carrier_partner_id) {
                    $this->addCharge($sh, [
                        'charge_code_id' => $line->charge_code_id,
                        'charge_type' => 'PAYABLE',
                        'bill_to_partner_id' => $sh->carrier_partner_id,
                        'currency_id' => $currencyId,
                        'exchange_rate' => $exchangeRate,
                        'unit' => $line->unit,
                        'quantity' => $line->quantity,
                        'unit_price' => $line->cost_unit_price,
                        'description' => "Cost: {$line->description}",
                        'status' => 'APPROVED',
                    ]);
                    $imported++;
                }
            }
        });

        return $imported;
    }

    /**
     * Generate a Customer Invoice or Vendor Bill from approved charges.
     */
    public function generateInvoiceFromCharges(
        int|Shipment $shipment,
        int $partnerId,
        array $chargeIds = [],
        array $meta = []
    ): Invoice {
        $sh = $shipment instanceof Shipment ? $shipment : Shipment::findOrFail($shipment);

        $query = ShipmentCharge::where('shipment_id', $sh->id)
            ->where('bill_to_partner_id', $partnerId)
            ->where('status', 'APPROVED')
            ->whereNull('invoice_id');

        if (!empty($chargeIds)) {
            $query->whereIn('id', $chargeIds);
        }

        $charges = $query->get();
        if ($charges->isEmpty()) {
            throw new RuntimeException("No unbilled approved charges found for partner #{$partnerId}.");
        }

        return DB::transaction(function () use ($sh, $partnerId, $charges, $meta) {
            $companyId = $sh->company_id;
            $branchId = $sh->branch_id;

            // Generate Invoice Number (e.g. INV26-000001)
            $invNumber = $this->sequenceService->generate('INVOICE', $branchId, $companyId);

            $primaryCurrencyId = $charges->first()->currency_id;
            $exchangeRate = (float) $charges->first()->exchange_rate;

            $invoiceType = $meta['invoice_type'] ?? ($charges->first()->charge_type === 'RECEIVABLE' ? 'CUSTOMER_INVOICE' : 'VENDOR_BILL');

            $invoice = Invoice::create([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'invoice_number' => $invNumber,
                'invoice_type' => $invoiceType,
                'shipment_id' => $sh->id,
                'business_partner_id' => $partnerId,
                'currency_id' => $primaryCurrencyId,
                'exchange_rate' => $exchangeRate,
                'subtotal_amount' => 0,
                'tax_amount' => 0,
                'total_amount' => 0,
                'paid_amount' => 0,
                'status' => 'APPROVED',
                'payment_status' => 'UNPAID',
                'issue_date' => $meta['issue_date'] ?? now()->toDateString(),
                'due_date' => $meta['due_date'] ?? now()->addDays(30)->toDateString(),
                'payment_term_id' => $meta['payment_term_id'] ?? null,
                'remarks' => $meta['remarks'] ?? "Freight Invoice for Job {$sh->shipment_number}",
                'created_by' => auth()->id(),
            ]);

            // Add invoice lines and link charges
            foreach ($charges as $charge) {
                InvoiceLine::create([
                    'invoice_id' => $invoice->id,
                    'shipment_charge_id' => $charge->id,
                    'charge_code_id' => $charge->charge_code_id,
                    'description' => $charge->description,
                    'unit' => $charge->unit,
                    'quantity' => $charge->quantity,
                    'unit_price' => $charge->unit_price,
                    'amount' => $charge->amount,
                    'tax_rate' => $charge->tax_rate,
                    'tax_amount' => $charge->tax_amount,
                    'total_amount' => $charge->total_amount,
                ]);

                $charge->update([
                    'status' => 'INVOICED',
                    'invoice_id' => $invoice->id,
                ]);
            }

            // Recalculate totals
            $invoice->recalculateTotals();

            // Record milestone event on shipment
            $this->operationsService->recordMilestoneEvent(
                $sh,
                'INVOICE_ISSUED',
                "Invoice #{$invoice->invoice_number} generated for partner #{$partnerId} (Total: {$invoice->total_amount})"
            );

            return $invoice->load(['lines', 'partner', 'currency']);
        });
    }

    /**
     * Compute comprehensive Shipment Profit & Loss (P&L) and missing cost warnings.
     */
    public function calculateShipmentPnL(int|Shipment $shipment): array
    {
        $sh = $shipment instanceof Shipment ? $shipment : Shipment::findOrFail($shipment);

        $revenue = $sh->totalRevenueLocal();
        $cost = $sh->totalCostLocal();
        $profit = $revenue - $cost;
        $margin = $revenue > 0 ? ($profit / $revenue) * 100 : 0.0;

        $unbilledRevenue = (float) $sh->receivableCharges()
            ->where('status', 'APPROVED')
            ->whereNull('invoice_id')
            ->sum('amount_local');

        $invoicedRevenue = (float) $sh->receivableCharges()
            ->where('status', 'INVOICED')
            ->sum('amount_local');

        // Check for missing cost warnings
        $warnings = [];
        $receivableCodes = $sh->receivableCharges()->pluck('charge_code_id')->filter()->unique();
        $payableCodes = $sh->payableCharges()->pluck('charge_code_id')->filter()->unique();

        foreach ($receivableCodes as $codeId) {
            $code = ChargeCode::find($codeId);
            if ($code && in_array($code->code, ['OFR', 'AFR', 'THC']) && !$payableCodes->contains($codeId)) {
                $warnings[] = "Missing carrier/vendor cost entry for {$code->code} ({$code->name}).";
            }
        }

        return [
            'shipment_id' => $sh->id,
            'shipment_number' => $sh->shipment_number,
            'total_revenue_local' => round($revenue, 2),
            'total_cost_local' => round($cost, 2),
            'gross_profit_local' => round($profit, 2),
            'profit_margin_percent' => round($margin, 2),
            'unbilled_revenue_local' => round($unbilledRevenue, 2),
            'invoiced_revenue_local' => round($invoicedRevenue, 2),
            'charges_count' => $sh->charges()->count(),
            'missing_cost_warnings' => $warnings,
        ];
    }

    /**
     * Record a settlement payment against an invoice.
     */
    public function recordPayment(int|Invoice $invoice, float $amount, ?string $reference = null): Invoice
    {
        $inv = $invoice instanceof Invoice ? $invoice : Invoice::findOrFail($invoice);

        return DB::transaction(function () use ($inv, $amount, $reference) {
            $newPaid = (float) $inv->paid_amount + $amount;
            $total = (float) $inv->total_amount;

            $paymentStatus = 'PARTIALLY_PAID';
            $invStatus = $inv->status;

            if ($newPaid >= $total) {
                $paymentStatus = 'PAID';
                $invStatus = 'PAID';
            }

            $inv->update([
                'paid_amount' => $newPaid,
                'payment_status' => $paymentStatus,
                'status' => $invStatus,
                'remarks' => trim(($inv->remarks ?? '') . "\nPayment received: {$amount} (Ref: " . ($reference ?? 'CASH/BANK') . ")"),
            ]);

            return $inv;
        });
    }

    /**
     * Generate an official Debit Note (DN) for an overseas agent or client.
     */
    public function generateDebitNote(int|Shipment $shipment, int $partnerId, array $chargeIds = [], array $meta = []): Invoice
    {
        $meta['invoice_type'] = 'DEBIT_NOTE';
        $meta['sequence_type'] = 'DEBIT_NOTE';
        $meta['remarks'] = $meta['remarks'] ?? "Debit Note for Job {$shipment->shipment_number}";

        return $this->generateNoteFromCharges($shipment, $partnerId, $chargeIds, $meta);
    }

    /**
     * Generate an official Credit Note (CN) for an overseas agent or client.
     */
    public function generateCreditNote(int|Shipment $shipment, int $partnerId, array $chargeIds = [], array $meta = []): Invoice
    {
        $meta['invoice_type'] = 'CREDIT_NOTE';
        $meta['sequence_type'] = 'CREDIT_NOTE';
        $meta['remarks'] = $meta['remarks'] ?? "Credit Note for Job {$shipment->shipment_number}";

        return $this->generateNoteFromCharges($shipment, $partnerId, $chargeIds, $meta);
    }

    /**
     * Internal generator for Debit / Credit notes from shipment charges.
     */
    protected function generateNoteFromCharges(int|Shipment $shipment, int $partnerId, array $chargeIds, array $meta): Invoice
    {
        $sh = $shipment instanceof Shipment ? $shipment : Shipment::findOrFail($shipment);

        $query = ShipmentCharge::where('shipment_id', $sh->id)
            ->where('bill_to_partner_id', $partnerId)
            ->where('status', 'APPROVED')
            ->whereNull('invoice_id');

        if (!empty($chargeIds)) {
            $query->whereIn('id', $chargeIds);
        }

        $charges = $query->get();
        if ($charges->isEmpty()) {
            throw new RuntimeException("No unbilled approved charges found for partner #{$partnerId}.");
        }

        return DB::transaction(function () use ($sh, $partnerId, $charges, $meta) {
            $companyId = $sh->company_id;
            $branchId = $sh->branch_id;
            $seqType = $meta['sequence_type'] ?? 'DEBIT_NOTE';

            $noteNumber = $meta['note_number'] ?? $this->sequenceService->generate($seqType, $branchId, $companyId);
            $invoiceType = $meta['invoice_type'] ?? 'DEBIT_NOTE';

            $primaryCurrencyId = $charges->first()->currency_id;
            $exchangeRate = (float) $charges->first()->exchange_rate;

            $invoice = Invoice::create([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'invoice_number' => $noteNumber,
                'invoice_type' => $invoiceType,
                'shipment_id' => $sh->id,
                'business_partner_id' => $partnerId,
                'currency_id' => $primaryCurrencyId,
                'exchange_rate' => $exchangeRate,
                'subtotal_amount' => 0,
                'tax_amount' => 0,
                'total_amount' => 0,
                'paid_amount' => 0,
                'status' => 'APPROVED',
                'payment_status' => 'UNPAID',
                'issue_date' => $meta['issue_date'] ?? now()->toDateString(),
                'due_date' => $meta['due_date'] ?? now()->addDays(30)->toDateString(),
                'payment_term_id' => $meta['payment_term_id'] ?? null,
                'remarks' => $meta['remarks'] ?? "{$invoiceType} for Job {$sh->shipment_number}",
                'created_by' => auth()->id(),
            ]);

            foreach ($charges as $charge) {
                InvoiceLine::create([
                    'invoice_id' => $invoice->id,
                    'shipment_charge_id' => $charge->id,
                    'charge_code_id' => $charge->charge_code_id,
                    'description' => $charge->description,
                    'unit' => $charge->unit,
                    'quantity' => $charge->quantity,
                    'unit_price' => $charge->unit_price,
                    'amount' => $charge->amount,
                    'tax_rate' => $charge->tax_rate,
                    'tax_amount' => $charge->tax_amount,
                    'total_amount' => $charge->total_amount,
                ]);

                $charge->update([
                    'status' => 'INVOICED',
                    'invoice_id' => $invoice->id,
                ]);
            }

            $invoice->recalculateTotals();

            $eventCode = $invoiceType === 'CREDIT_NOTE' ? 'CREDIT_NOTE_ISSUED' : 'DEBIT_NOTE_ISSUED';
            $this->operationsService->recordMilestoneEvent(
                $sh,
                $eventCode,
                "{$invoiceType} #{$invoice->invoice_number} issued to partner #{$partnerId} (Total: {$invoice->total_amount})"
            );

            return $invoice->load(['lines', 'partner', 'currency']);
        });
    }

    /**
     * Create an Agent Debit Note or Credit Note with custom lines (e.g. 50% Profit Split).
     */
    public function createAgentNote(array $data, array $lines = []): Invoice
    {
        $companyId = $data['company_id'] ?? TenantContext::getCompanyId();
        $branchId = $data['branch_id'] ?? TenantContext::getBranchId();

        if (!$companyId || !$branchId) {
            throw new InvalidArgumentException('Company and Branch context required.');
        }

        $noteType = strtoupper($data['note_type'] ?? 'DEBIT_NOTE');
        if (!in_array($noteType, ['DEBIT_NOTE', 'CREDIT_NOTE'])) {
            $noteType = 'DEBIT_NOTE';
        }

        $partnerId = $data['business_partner_id'];
        $shipmentId = $data['shipment_id'] ?? null;

        return DB::transaction(function () use ($companyId, $branchId, $noteType, $partnerId, $shipmentId, $data, $lines) {
            $noteNumber = !empty($data['note_number'])
                ? trim($data['note_number'])
                : $this->sequenceService->generate($noteType, $branchId, $companyId);

            $invoice = Invoice::create([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'invoice_number' => $noteNumber,
                'invoice_type' => $noteType,
                'shipment_id' => $shipmentId,
                'business_partner_id' => $partnerId,
                'currency_id' => $data['currency_id'] ?? 1, // Default USD or primary
                'exchange_rate' => (float) ($data['exchange_rate'] ?? 1.0),
                'subtotal_amount' => 0,
                'tax_amount' => 0,
                'total_amount' => 0,
                'paid_amount' => 0,
                'status' => 'APPROVED',
                'payment_status' => 'UNPAID',
                'issue_date' => $data['issue_date'] ?? now()->toDateString(),
                'due_date' => $data['due_date'] ?? now()->addDays(30)->toDateString(),
                'payment_term_id' => $data['payment_term_id'] ?? null,
                'remarks' => $data['remarks'] ?? "{$noteType} #{$noteNumber}",
                'created_by' => auth()->id(),
            ]);

            if (!empty($lines)) {
                foreach ($lines as $line) {
                    $qty = (float) ($line['quantity'] ?? 1);
                    $price = (float) ($line['unit_price'] ?? 0);
                    $amount = $qty * $price;
                    $taxRate = (float) ($line['tax_rate'] ?? 0);
                    $taxAmount = $amount * ($taxRate / 100);

                    InvoiceLine::create([
                        'invoice_id' => $invoice->id,
                        'charge_code_id' => $line['charge_code_id'] ?? null,
                        'description' => $line['description'] ?? 'Agent Charge / Adjustment',
                        'unit' => $line['unit'] ?? 'SET',
                        'quantity' => $qty,
                        'unit_price' => $price,
                        'amount' => $amount,
                        'tax_rate' => $taxRate,
                        'tax_amount' => $taxAmount,
                        'total_amount' => $amount + $taxAmount,
                    ]);
                }
            } else {
                // Default placeholder line: 50% Profit Share
                InvoiceLine::create([
                    'invoice_id' => $invoice->id,
                    'description' => '50% OVERSEAS AGENT PROFIT SHARE (PROFIT SPLIT)',
                    'unit' => 'SET',
                    'quantity' => 1,
                    'unit_price' => 350.0,
                    'amount' => 350.0,
                    'tax_rate' => 0,
                    'tax_amount' => 0,
                    'total_amount' => 350.0,
                ]);
            }

            $invoice->recalculateTotals();

            if ($shipmentId) {
                $sh = Shipment::find($shipmentId);
                if ($sh) {
                    $eventCode = $noteType === 'CREDIT_NOTE' ? 'CREDIT_NOTE_ISSUED' : 'DEBIT_NOTE_ISSUED';
                    $this->operationsService->recordMilestoneEvent(
                        $sh,
                        $eventCode,
                        "{$noteType} #{$invoice->invoice_number} created (Total: {$invoice->total_amount})"
                    );
                }
            }

            return $invoice->load(['lines', 'partner', 'currency', 'shipment']);
        });
    }

    /**
     * Generate a Vendor Bill (Carrier / Trucker / Port payable invoice) from shipment cost charges.
     */
    public function generateVendorBill(int|Shipment $shipment, int $vendorId, array $chargeIds = [], array $meta = []): Invoice
    {
        $sh = $shipment instanceof Shipment ? $shipment : Shipment::findOrFail($shipment);

        $query = ShipmentCharge::where('shipment_id', $sh->id)
            ->where('bill_to_partner_id', $vendorId)
            ->where('charge_type', 'PAYABLE')
            ->where('status', 'APPROVED')
            ->whereNull('invoice_id');

        if (!empty($chargeIds)) {
            $query->whereIn('id', $chargeIds);
        }

        $charges = $query->get();
        if ($charges->isEmpty()) {
            throw new RuntimeException("No unbilled approved payable charges found for vendor #{$vendorId}.");
        }

        return DB::transaction(function () use ($sh, $vendorId, $charges, $meta) {
            $companyId = $sh->company_id;
            $branchId = $sh->branch_id;

            $billNumber = $meta['bill_number'] ?? $this->sequenceService->generate('VENDOR_BILL', $branchId, $companyId);
            $primaryCurrencyId = $charges->first()->currency_id;
            $exchangeRate = (float) $charges->first()->exchange_rate;

            $invoice = Invoice::create([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'invoice_number' => $billNumber,
                'invoice_type' => 'VENDOR_BILL',
                'shipment_id' => $sh->id,
                'business_partner_id' => $vendorId,
                'currency_id' => $primaryCurrencyId,
                'exchange_rate' => $exchangeRate,
                'subtotal_amount' => 0,
                'tax_amount' => 0,
                'total_amount' => 0,
                'paid_amount' => 0,
                'status' => 'APPROVED',
                'payment_status' => 'UNPAID',
                'issue_date' => $meta['issue_date'] ?? now()->toDateString(),
                'due_date' => $meta['due_date'] ?? now()->addDays(30)->toDateString(),
                'payment_term_id' => $meta['payment_term_id'] ?? null,
                'remarks' => $meta['remarks'] ?? "Carrier/Vendor Bill for Job {$sh->shipment_number}",
                'created_by' => auth()->id(),
            ]);

            foreach ($charges as $charge) {
                InvoiceLine::create([
                    'invoice_id' => $invoice->id,
                    'shipment_charge_id' => $charge->id,
                    'charge_code_id' => $charge->charge_code_id,
                    'description' => $charge->description,
                    'unit' => $charge->unit,
                    'quantity' => $charge->quantity,
                    'unit_price' => $charge->unit_price,
                    'amount' => $charge->amount,
                    'tax_rate' => $charge->tax_rate,
                    'tax_amount' => $charge->tax_amount,
                    'total_amount' => $charge->total_amount,
                ]);

                $charge->update([
                    'status' => 'INVOICED',
                    'invoice_id' => $invoice->id,
                ]);
            }

            $invoice->recalculateTotals();

            $this->operationsService->recordMilestoneEvent(
                $sh,
                'VENDOR_BILL_RECEIVED',
                "Vendor Bill #{$invoice->invoice_number} received from vendor #{$vendorId} (Total: {$invoice->total_amount})"
            );

            return $invoice->load(['lines', 'partner', 'currency', 'shipment']);
        });
    }

    /**
     * Create a Direct Vendor Bill (e.g. Carrier Detention, Demurrage, Port/CFS costs or direct ocean/air freight invoice).
     */
    public function createDirectVendorBill(array $data, array $lines = []): Invoice
    {
        $companyId = $data['company_id'] ?? TenantContext::getCompanyId();
        $branchId = $data['branch_id'] ?? TenantContext::getBranchId();

        if (!$companyId || !$branchId) {
            throw new InvalidArgumentException('Company and Branch context required.');
        }

        $vendorId = $data['business_partner_id'];
        $shipmentId = $data['shipment_id'] ?? null;

        return DB::transaction(function () use ($companyId, $branchId, $vendorId, $shipmentId, $data, $lines) {
            $billNumber = !empty($data['bill_number'])
                ? trim($data['bill_number'])
                : $this->sequenceService->generate('VENDOR_BILL', $branchId, $companyId);

            $invoice = Invoice::create([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'invoice_number' => $billNumber,
                'invoice_type' => 'VENDOR_BILL',
                'shipment_id' => $shipmentId,
                'business_partner_id' => $vendorId,
                'currency_id' => $data['currency_id'] ?? 1, // Default USD or local
                'exchange_rate' => (float) ($data['exchange_rate'] ?? 1.0),
                'subtotal_amount' => 0,
                'tax_amount' => 0,
                'total_amount' => 0,
                'paid_amount' => 0,
                'status' => 'APPROVED',
                'payment_status' => 'UNPAID',
                'issue_date' => $data['issue_date'] ?? now()->toDateString(),
                'due_date' => $data['due_date'] ?? now()->addDays(30)->toDateString(),
                'payment_term_id' => $data['payment_term_id'] ?? null,
                'remarks' => $data['remarks'] ?? "Vendor Bill #{$billNumber}",
                'created_by' => auth()->id(),
            ]);

            if (!empty($lines)) {
                foreach ($lines as $line) {
                    $qty = (float) ($line['quantity'] ?? 1);
                    $price = (float) ($line['unit_price'] ?? 0);
                    $amount = $qty * $price;
                    $taxRate = (float) ($line['tax_rate'] ?? 0);
                    $taxAmount = $amount * ($taxRate / 100);

                    InvoiceLine::create([
                        'invoice_id' => $invoice->id,
                        'charge_code_id' => $line['charge_code_id'] ?? null,
                        'description' => $line['description'] ?? 'Carrier / Vendor Freight Cost',
                        'unit' => $line['unit'] ?? 'CONTAINER',
                        'quantity' => $qty,
                        'unit_price' => $price,
                        'amount' => $amount,
                        'tax_rate' => $taxRate,
                        'tax_amount' => $taxAmount,
                        'total_amount' => $amount + $taxAmount,
                    ]);
                }
            } else {
                InvoiceLine::create([
                    'invoice_id' => $invoice->id,
                    'description' => 'OCEAN / AIR CARRIER FREIGHT & SURCHARGES',
                    'unit' => 'SHIPMENT',
                    'quantity' => 1,
                    'unit_price' => 1200.0,
                    'amount' => 1200.0,
                    'tax_rate' => 0,
                    'tax_amount' => 0,
                    'total_amount' => 1200.0,
                ]);
            }

            $invoice->recalculateTotals();

            if ($shipmentId) {
                $sh = Shipment::find($shipmentId);
                if ($sh) {
                    $this->operationsService->recordMilestoneEvent(
                        $sh,
                        'VENDOR_BILL_RECEIVED',
                        "Direct Vendor Bill #{$invoice->invoice_number} received from vendor #{$vendorId} (Total: {$invoice->total_amount})"
                    );
                }
            }

            return $invoice->load(['lines', 'partner', 'currency', 'shipment']);
        });
    }

    /**
     * Approve vendor disbursement for finance settlement.
     */
    public function approveVendorDisbursement(int|Invoice $vendorBill): Invoice
    {
        $bill = $vendorBill instanceof Invoice ? $vendorBill : Invoice::findOrFail($vendorBill);

        if ($bill->invoice_type !== 'VENDOR_BILL') {
            throw new InvalidArgumentException("Invoice #{$bill->invoice_number} is not a VENDOR_BILL.");
        }

        $bill->update([
            'status' => 'APPROVED',
            'remarks' => trim(($bill->remarks ?? '') . "\n[APPROVED FOR DISBURSEMENT: " . now()->toDateTimeString() . " by " . (auth()->user()?->name ?? 'SYSTEM') . "]"),
        ]);

        return $bill;
    }

    /**
     * Create a formal payment voucher (Thu / Chi) and allocate against invoices.
     */
    public function createPaymentVoucher(array $data, array $allocations = []): Payment
    {
        $companyId = $data['company_id'] ?? TenantContext::getCompanyId();
        $branchId = $data['branch_id'] ?? TenantContext::getBranchId();

        if (!$companyId || !$branchId) {
            throw new InvalidArgumentException('Company and Branch context required.');
        }

        $paymentType = strtoupper($data['payment_type'] ?? 'RECEIPT');
        if (!in_array($paymentType, ['RECEIPT', 'PAYMENT'])) {
            $paymentType = 'RECEIPT';
        }

        $partnerId = $data['business_partner_id'];
        $currencyId = $data['currency_id'] ?? 1;
        $exchangeRate = (float) ($data['exchange_rate'] ?? 1.0);
        $totalAmount = (float) ($data['amount'] ?? 0);
        $totalAmountLocal = $totalAmount * $exchangeRate;

        return DB::transaction(function () use (
            $companyId,
            $branchId,
            $paymentType,
            $partnerId,
            $currencyId,
            $exchangeRate,
            $totalAmount,
            $totalAmountLocal,
            $data,
            $allocations
        ) {
            $seqType = $paymentType === 'RECEIPT' ? 'RECEIPT' : 'PAYMENT';
            $voucherNumber = !empty($data['voucher_number'])
                ? trim($data['voucher_number'])
                : $this->sequenceService->generate($seqType, $branchId, $companyId);

            $payment = Payment::create([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'voucher_number' => $voucherNumber,
                'payment_type' => $paymentType,
                'payment_method' => $data['payment_method'] ?? 'BANK_TRANSFER',
                'business_partner_id' => $partnerId,
                'currency_id' => $currencyId,
                'exchange_rate' => $exchangeRate,
                'amount' => $totalAmount,
                'amount_local' => $totalAmountLocal,
                'unallocated_amount' => $totalAmount,
                'payment_date' => $data['payment_date'] ?? now()->toDateString(),
                'bank_account_name' => $data['bank_account_name'] ?? null,
                'bank_account_number' => $data['bank_account_number'] ?? null,
                'bank_name' => $data['bank_name'] ?? null,
                'reference_number' => $data['reference_number'] ?? null,
                'status' => 'POSTED',
                'notes' => $data['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);

            $allocatedTotal = 0;

            foreach ($allocations as $alloc) {
                $invoiceId = $alloc['invoice_id'];
                $allocatedAmt = (float) ($alloc['allocated_amount'] ?? 0);

                if ($allocatedAmt <= 0) {
                    continue;
                }

                $invoice = Invoice::findOrFail($invoiceId);
                $invRate = (float) ($invoice->exchange_rate ?: 1.0);
                $allocLocal = $allocatedAmt * $exchangeRate;

                // FX difference (gain/loss): difference between booked exchange rate vs actual payment exchange rate
                $gainLoss = ($allocatedAmt * $exchangeRate) - ($allocatedAmt * $invRate);

                PaymentAllocation::create([
                    'payment_id' => $payment->id,
                    'invoice_id' => $invoice->id,
                    'allocated_amount' => $allocatedAmt,
                    'allocated_amount_local' => $allocLocal,
                    'exchange_rate' => $exchangeRate,
                    'exchange_gain_loss' => $gainLoss,
                    'notes' => $alloc['notes'] ?? "Applied from {$voucherNumber}",
                ]);

                // Update invoice paid_amount and status
                $newPaid = (float) $invoice->paid_amount + $allocatedAmt;
                $invTotal = (float) $invoice->total_amount;
                $newPaymentStatus = $newPaid >= $invTotal ? 'PAID' : 'PARTIALLY_PAID';
                $newStatus = $newPaid >= $invTotal ? 'PAID' : $invoice->status;

                $invoice->update([
                    'paid_amount' => $newPaid,
                    'payment_status' => $newPaymentStatus,
                    'status' => $newStatus,
                    'remarks' => trim(($invoice->remarks ?? '') . "\nVoucher {$voucherNumber}: {$allocatedAmt} (Ref: " . ($payment->reference_number ?? 'N/A') . ")"),
                ]);

                $allocatedTotal += $allocatedAmt;
            }

            $unallocated = max(0, $totalAmount - $allocatedTotal);
            $payment->update([
                'unallocated_amount' => $unallocated,
            ]);

            return $payment->load(['partner', 'currency', 'allocations.invoice']);
        });
    }
}
