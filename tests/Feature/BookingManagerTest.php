<?php

use App\Livewire\Operations\BookingManager;
use App\Models\Booking;
use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\Shipment;
use App\Services\Operations\FreightOperationsService;
use App\Support\Tenancy\TenantContext;
use Livewire\Livewire;

beforeEach(function () {
    $this->company = Company::first();
    $this->branch = $this->company->branches()->first();
    TenantContext::setContext($this->company->id, $this->branch->id);

    $this->carrier = BusinessPartner::where('company_id', $this->company->id)->first();
    $this->opsService = app(FreightOperationsService::class);

    $this->shipment = $this->opsService->createDirectShipment([
        'customer_id' => $this->carrier->id,
        'direction' => 'OUTBOUND',
        'transport_mode' => 'OCEAN',
        'vessel_name' => 'ONE HONOLULU',
        'voyage_no' => '2608E',
    ]);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('carrier bookings page renders successfully with livewire component', function () {
    $response = $this->get('/operations/bookings');

    $response->assertStatus(200);
    $response->assertSeeLivewire(BookingManager::class);
    $response->assertSee('Carrier Bookings');
    $response->assertSee('Đặt Chỗ Hãng Tàu');
});

test('operations service can create and confirm carrier booking with cutoffs and linked shipments', function () {
    $booking = $this->opsService->createStandaloneBooking([
        'carrier_partner_id' => $this->carrier->id,
        'vessel_name' => 'EVER GENIUS',
        'voyage_no' => '0555-012W',
        'equipment_summary' => '2x40HC',
        'cy_cutoff' => now()->addDays(3)->toDateTimeString(),
        'si_cutoff' => now()->addDays(2)->toDateTimeString(),
        'vgm_cutoff' => now()->addDays(3)->toDateTimeString(),
        'status' => 'REQUESTED',
    ], [$this->shipment->id]);

    expect($booking)->not->toBeNull()
        ->and($booking->booking_number)->toStartWith('BK26-')
        ->and($booking->status)->toBe('REQUESTED')
        ->and($booking->equipment_summary)->toBe('2x40HC')
        ->and($booking->shipments)->not->toBeEmpty();

    // Confirm Booking with carrier CRO
    $confirmed = $this->opsService->confirmBooking($booking, [
        'booking_reference' => 'CRO-ONE-998811',
    ]);

    expect($confirmed->status)->toBe('CONFIRMED')
        ->and($confirmed->booking_reference)->toBe('CRO-ONE-998811')
        ->and($confirmed->confirmed_at)->not->toBeNull();

    // Verify milestone logged on linked shipment
    $lastEvent = $this->shipment->events()->first();
    expect($lastEvent)->not->toBeNull()
        ->and($lastEvent->event_code)->toBe('BOOKING_CONFIRMED');
});

test('carrier booking livewire manager can create, confirm, and trigger print modal', function () {
    Livewire::test(BookingManager::class)
        ->set('carrier_partner_id', $this->carrier->id)
        ->set('vessel_name', 'COSCO SHIPPING PLANET')
        ->set('voyage_no', '024E')
        ->set('equipment_summary', '3x40HC, 1x20GP')
        ->set('selected_shipment_ids', [$this->shipment->id])
        ->call('storeBooking')
        ->assertHasNoErrors()
        ->assertSet('showCreateModal', false);

    $booking = Booking::where('vessel_name', 'COSCO SHIPPING PLANET')->latest('id')->first();
    expect($booking)->not->toBeNull()
        ->and($booking->booking_number)->toStartWith('BK26-')
        ->and($booking->equipment_summary)->toBe('3x40HC, 1x20GP');

    // Confirm via Livewire
    Livewire::test(BookingManager::class)
        ->call('openConfirm', $booking->id)
        ->assertSet('showConfirmModal', true)
        ->set('confirm_reference', 'COSCO-CRO-77321')
        ->call('confirmCarrierBooking')
        ->assertHasNoErrors()
        ->assertSet('showConfirmModal', false);

    expect($booking->fresh()->status)->toBe('CONFIRMED')
        ->and($booking->fresh()->booking_reference)->toBe('COSCO-CRO-77321');

    // Trigger Print Modal
    Livewire::test(BookingManager::class)
        ->call('printDocument', $booking->id)
        ->assertSet('showPrintModal', true)
        ->assertSet('selectedBookingId', $booking->id)
        ->assertSee('SHIPPING ORDER')
        ->assertSee('LỆNH CẤP CONTAINER RỖNG')
        ->assertSee('COSCO-CRO-77321')
        ->assertSee('COSCO SHIPPING PLANET');
});
