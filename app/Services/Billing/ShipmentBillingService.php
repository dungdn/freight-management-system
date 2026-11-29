<?php

namespace App\Services\Billing;

use App\Models\BusinessPartner;
use App\Models\ChargeCode;
use App\Models\Invoice;
use App\Models\InvoiceLine;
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
}
