<?php

use App\Livewire\Operations\JobClosingManager;
use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\Currency;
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
        'vessel_name' => 'EVER RADIANT',
        'voyage_no' => '0719W',
    ]);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('job closing page renders successfully with livewire component', function () {
    $response = $this->get('/operations/job-closing');

    $response->assertStatus(200);
    $response->assertSeeLivewire(JobClosingManager::class);
    $response->assertSee('Job Closing & Financial Reconciliation');
    $response->assertSee('Đóng Vận Hành');
});

test('freight operations service enforces 2-step closing pipeline', function () {
    // 1. Trying to financial close without operational close must throw exception
    expect(fn() => $this->opsService->closeFinancially($this->shipment))
        ->toThrow(\RuntimeException::class, 'must be operationally closed before financial closing');

    // 2. Step 1: Operational close
    $opsClosed = $this->opsService->closeOperationally($this->shipment, 'Finished delivery and POD signed');
    expect($opsClosed->isOperationallyClosed())->toBeTrue()
        ->and($opsClosed->status)->toBe('COMPLETED')
        ->and($opsClosed->operational_status)->toBe('DELIVERED')
        ->and($opsClosed->operational_closed_at)->not->toBeNull();

    // 3. Step 2: Financial close
    $finClosed = $this->opsService->closeFinancially($opsClosed, 'Audited and margin locked');
    expect($finClosed->isFinanciallyClosed())->toBeTrue()
        ->and($finClosed->financial_closed_at)->not->toBeNull()
        ->and($finClosed->closed_at)->not->toBeNull();

    // 4. Reopen shipment
    $reopened = $this->opsService->reopenShipment($finClosed, 'Additional late demurrage invoice received');
    expect($reopened->isOperationallyClosed())->toBeFalse()
        ->and($reopened->isFinanciallyClosed())->toBeFalse()
        ->and($reopened->status)->toBe('ACTIVE')
        ->and($reopened->closing_notes)->toContain('Additional late demurrage invoice received');
});

test('financial closing detects unbilled charges and blocks without override', function () {
    // Add an unbilled receivable charge
    $this->billingService->addCharge($this->shipment, [
        'charge_type' => 'RECEIVABLE',
        'bill_to_partner_id' => $this->customer->id,
        'currency_id' => $this->usd->id,
        'unit' => 'SET',
        'quantity' => 1,
        'unit_price' => 2000.0,
        'description' => 'UNBILLED OCEAN FREIGHT',
    ]);

    // Operational close
    $this->opsService->closeOperationally($this->shipment);

    // Financial close without override must fail
    expect(fn() => $this->opsService->closeFinancially($this->shipment, 'Attempt', false))
        ->toThrow(\RuntimeException::class, 'Invoicing required before financial closing');

    // Financial close with manager override succeeds
    $closed = $this->opsService->closeFinancially($this->shipment, 'Approved by director override', true);
    expect($closed->isFinanciallyClosed())->toBeTrue()
        ->and((float) $closed->final_revenue_local)->toBeGreaterThan(0);
});

test('job closing livewire component can execute operational and financial closing', function () {
    Livewire::test(JobClosingManager::class)
        ->call('openOpsCloseModal', $this->shipment->id)
        ->assertSet('showOpsCloseModal', true)
        ->set('closing_notes', 'All containers returned')
        ->call('executeOperationalClose')
        ->assertHasNoErrors()
        ->assertSet('showOpsCloseModal', false)
        ->assertSet('feedbackType', 'success');

    expect($this->shipment->fresh()->isOperationallyClosed())->toBeTrue();

    // Financial close via Livewire
    Livewire::test(JobClosingManager::class)
        ->call('openFinCloseModal', $this->shipment->id)
        ->assertSet('showFinCloseModal', true)
        ->set('closing_notes', 'Final audit complete')
        ->call('executeFinancialClose')
        ->assertHasNoErrors()
        ->assertSet('showFinCloseModal', false)
        ->assertSet('feedbackType', 'success');

    expect($this->shipment->fresh()->isFinanciallyClosed())->toBeTrue();
});

test('job closing livewire component can trigger printable closing statement modal', function () {
    Livewire::test(JobClosingManager::class)
        ->call('openPrintModal', $this->shipment->id)
        ->assertSet('showPrintModal', true)
        ->assertSet('selectedShipmentId', $this->shipment->id);
});
