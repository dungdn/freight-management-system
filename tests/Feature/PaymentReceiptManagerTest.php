<?php

use App\Livewire\Accounting\PaymentReceiptManager;
use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\Currency;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Shipment;
use App\Services\Billing\ShipmentBillingService;
use App\Services\Operations\FreightOperationsService;
use App\Support\Tenancy\TenantContext;
use Livewire\Livewire;

beforeEach(function () {
    $this->company = Company::first();
    $this->branch = $this->company->branches()->first();
    TenantContext::setContext($this->company->id, $this->branch->id);

    $this->customer = BusinessPartner::where('company_id', $this->company->id)->first();
    $this->usd = Currency::where('code', 'USD')->first();

    $this->opsService = app(FreightOperationsService::class);
    $this->billingService = app(ShipmentBillingService::class);

    $this->shipment = $this->opsService->createDirectShipment([
        'customer_id' => $this->customer->id,
        'direction' => 'OUTBOUND',
        'transport_mode' => 'OCEAN',
        'vessel_name' => 'EVER GENIUS',
        'voyage_no' => '0931W',
    ]);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('receipts and bank payments page renders successfully with livewire component', function () {
    $response = $this->get('/accounting/payments');

    $response->assertStatus(200);
    $response->assertSeeLivewire(PaymentReceiptManager::class);
    $response->assertSee('Receipts & Bank Payments');
    $response->assertSee('Lập Phiếu Thu');
    $response->assertSee('Lập Phiếu Chi');
});

test('shipment billing service creates customer receipt voucher with invoice allocation', function () {
    // 1. Create customer invoice
    $charge = $this->billingService->addCharge($this->shipment, [
        'charge_type' => 'RECEIVABLE',
        'bill_to_partner_id' => $this->customer->id,
        'currency_id' => $this->usd->id,
        'unit' => 'SET',
        'quantity' => 1,
        'unit_price' => 1500.0,
        'description' => 'FREIGHT CHARGES INVOICE',
    ]);

    $invoice = $this->billingService->generateInvoiceFromCharges($this->shipment, $this->customer->id, [$charge->id]);

    expect((float) $invoice->total_amount)->toBe(1500.0)
        ->and($invoice->payment_status)->toBe('UNPAID');

    // 2. Create customer receipt voucher allocating $1000 (partial payment)
    $payment = $this->billingService->createPaymentVoucher([
        'payment_type' => 'RECEIPT',
        'business_partner_id' => $this->customer->id,
        'payment_method' => 'BANK_TRANSFER',
        'currency_id' => $this->usd->id,
        'exchange_rate' => 25400.0,
        'amount' => 1000.0,
        'payment_date' => now()->toDateString(),
        'reference_number' => 'VCB-IN-123456',
        'bank_name' => 'Vietcombank',
    ], [
        [
            'invoice_id' => $invoice->id,
            'allocated_amount' => 1000.0,
        ],
    ]);

    expect($payment)->not->toBeNull()
        ->and($payment->voucher_number)->toStartWith('RC26-')
        ->and($payment->payment_type)->toBe('RECEIPT')
        ->and((float) $payment->amount)->toBe(1000.0)
        ->and((float) $payment->unallocated_amount)->toBe(0.0)
        ->and($payment->allocations)->toHaveCount(1);

    // Verify invoice status updated to PARTIALLY_PAID
    $invRefreshed = $invoice->fresh();
    expect($invRefreshed->payment_status)->toBe('PARTIALLY_PAID')
        ->and((float) $invRefreshed->paid_amount)->toBe(1000.0);
});

test('shipment billing service creates vendor payment voucher and full settlement', function () {
    // 1. Create vendor bill
    $bill = $this->billingService->createDirectVendorBill([
        'business_partner_id' => $this->customer->id,
        'currency_id' => $this->usd->id,
        'issue_date' => now()->toDateString(),
        'due_date' => now()->addDays(10)->toDateString(),
    ], [
        [
            'description' => 'HAULAGE DRAYAGE FEE',
            'unit' => 'TRIP',
            'quantity' => 1,
            'unit_price' => 450.0,
            'tax_rate' => 0,
        ],
    ]);

    expect((float) $bill->total_amount)->toBe(450.0);

    // 2. Create disbursement payment voucher for full 450.0
    $payment = $this->billingService->createPaymentVoucher([
        'payment_type' => 'PAYMENT',
        'business_partner_id' => $this->customer->id,
        'payment_method' => 'BANK_TRANSFER',
        'currency_id' => $this->usd->id,
        'amount' => 450.0,
        'payment_date' => now()->toDateString(),
        'reference_number' => 'UNC-BIDV-7890',
    ], [
        [
            'invoice_id' => $bill->id,
            'allocated_amount' => 450.0,
        ],
    ]);

    expect($payment->voucher_number)->toStartWith('PAY26-')
        ->and($payment->payment_type)->toBe('PAYMENT')
        ->and((float) $payment->amount)->toBe(450.0);

    $billRefreshed = $bill->fresh();
    expect($billRefreshed->payment_status)->toBe('PAID')
        ->and($billRefreshed->status)->toBe('PAID')
        ->and((float) $billRefreshed->paid_amount)->toBe(450.0);
});

test('payment receipt manager can create voucher via livewire', function () {
    Livewire::test(PaymentReceiptManager::class)
        ->call('openCreate', 'RECEIPT')
        ->set('business_partner_id', $this->customer->id)
        ->set('payment_method', 'BANK_TRANSFER')
        ->set('currency_id', $this->usd->id)
        ->set('amount', '800.00')
        ->set('payment_date', now()->format('Y-m-d'))
        ->set('reference_number', 'TEST-REF-999')
        ->call('savePayment')
        ->assertHasNoErrors()
        ->assertSet('showCreateModal', false)
        ->assertSet('feedbackType', 'success');

    $this->assertDatabaseHas('payments', [
        'payment_type' => 'RECEIPT',
        'business_partner_id' => $this->customer->id,
        'amount' => 800.0,
        'reference_number' => 'TEST-REF-999',
    ]);
});

test('payment receipt manager can open detail drawer and trigger print preview', function () {
    $payment = $this->billingService->createPaymentVoucher([
        'payment_type' => 'RECEIPT',
        'business_partner_id' => $this->customer->id,
        'currency_id' => $this->usd->id,
        'amount' => 600.0,
        'payment_date' => now()->toDateString(),
    ]);

    Livewire::test(PaymentReceiptManager::class)
        ->call('openDetailDrawer', $payment->id)
        ->assertSet('showDetailDrawer', true)
        ->assertSet('detailPaymentId', $payment->id)
        ->call('openPrintModal', $payment->id)
        ->assertSet('showPrintModal', true);
});
