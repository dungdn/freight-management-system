<?php

use App\Livewire\Logistics\TransportOrderManager;
use App\Models\BusinessPartner;
use App\Models\Company;
use App\Models\Shipment;
use App\Models\TransportOrder;
use App\Services\Operations\FreightOperationsService;
use App\Support\Tenancy\TenantContext;
use Livewire\Livewire;

beforeEach(function () {
    $this->company = Company::first();
    $this->branch = $this->company->branches()->first();
    TenantContext::setContext($this->company->id, $this->branch->id);

    $this->transporter = BusinessPartner::where('company_id', $this->company->id)->first();
    $this->opsService = app(FreightOperationsService::class);

    $this->shipment = $this->opsService->createDirectShipment([
        'customer_id' => $this->transporter->id,
        'direction' => 'INBOUND',
        'transport_mode' => 'OCEAN',
        'vessel_name' => 'ONE HONOLULU',
        'voyage_no' => '2608E',
    ]);
});

afterEach(function () {
    TenantContext::clearContext();
});

test('transport orders page renders successfully with livewire component', function () {
    $response = $this->get('/logistics/transport-orders');

    $response->assertStatus(200);
    $response->assertSeeLivewire(TransportOrderManager::class);
    $response->assertSee('Transport Orders');
    $response->assertSee('Lệnh Điều Xe');
});

test('operations service can create, dispatch, and complete proof of delivery for transport order', function () {
    $order = $this->opsService->createTransportOrder([
        'shipment_id' => $this->shipment->id,
        'transporter_partner_id' => $this->transporter->id,
        'container_number' => 'TCNU8839201',
        'seal_number' => 'VN99234',
        'equipment_type' => '40HC',
        'cargo_weight_kg' => 22500,
        'pickup_address' => 'CAT LAI PORT TERMINAL 01',
        'delivery_address' => 'SAMSUNG ELECTRONICS FACTORY, THAI NGUYEN',
        'status' => 'PLANNED',
    ]);

    expect($order)->not->toBeNull()
        ->and($order->order_number)->toStartWith('TO26-')
        ->and($order->status)->toBe('PLANNED')
        ->and($order->container_number)->toBe('TCNU8839201');

    // Dispatch Order
    $dispatched = $this->opsService->dispatchTransportOrder($order, [
        'vehicle_plate' => '51D-882.91',
        'trailer_plate' => '51R-129.40',
        'driver_name' => 'Nguyen Van Binh',
        'driver_phone' => '0912 345 678',
    ]);

    expect($dispatched->status)->toBe('DISPATCHED')
        ->and($dispatched->driver_name)->toBe('Nguyen Van Binh');

    // Verify milestone recorded
    $lastEvent = $this->shipment->events()->first();
    expect($lastEvent)->not->toBeNull()
        ->and($lastEvent->event_code)->toBe('CARGO_DISPATCHED');

    // Complete Proof of Delivery
    $delivered = $this->opsService->completeProofOfDelivery($dispatched, [
        'pod_signed_by' => 'Tran Van An (Warehouse Lead)',
        'pod_remarks' => 'Clean delivery, seal intact',
    ]);

    expect($delivered->status)->toBe('DELIVERED')
        ->and($delivered->pod_signed_by)->toBe('Tran Van An (Warehouse Lead)')
        ->and($delivered->pod_signed_at)->not->toBeNull();

    // Verify milestone on shipment
    $podEvent = $this->shipment->events()->first();
    expect($podEvent)->not->toBeNull()
        ->and($podEvent->event_code)->toBe('POD_RECEIVED');
});

test('transport order livewire manager can create, dispatch, record pod, and view print layout', function () {
    Livewire::test(TransportOrderManager::class)
        ->set('shipment_id', $this->shipment->id)
        ->set('transporter_partner_id', $this->transporter->id)
        ->set('container_number', 'TCNU1234567')
        ->set('seal_number', 'SL88221')
        ->set('equipment_type', '40HC')
        ->set('cargo_weight_kg', 18000)
        ->set('pickup_address', 'CAT LAI PORT')
        ->set('delivery_address', 'VINFAST HAI PHONG COMPLEX')
        ->call('storeTransportOrder')
        ->assertHasNoErrors()
        ->assertSet('showCreateModal', false);

    $order = TransportOrder::where('container_number', 'TCNU1234567')->latest('id')->first();
    expect($order)->not->toBeNull()
        ->and($order->order_number)->toStartWith('TO26-');

    // Dispatch via Livewire
    Livewire::test(TransportOrderManager::class)
        ->call('openDispatch', $order->id)
        ->assertSet('showDispatchModal', true)
        ->set('dispatch_vehicle_plate', '29C-772.18')
        ->set('dispatch_driver_name', 'Pham Van Dung')
        ->call('dispatchOrder')
        ->assertHasNoErrors()
        ->assertSet('showDispatchModal', false);

    expect($order->fresh()->status)->toBe('DISPATCHED')
        ->and($order->fresh()->vehicle_plate)->toBe('29C-772.18');

    // Record POD via Livewire
    Livewire::test(TransportOrderManager::class)
        ->call('openPod', $order->id)
        ->assertSet('showPodModal', true)
        ->set('pod_signed_by', 'Nguyen Thi Mai (Receiving Dept)')
        ->call('recordPod')
        ->assertHasNoErrors()
        ->assertSet('showPodModal', false);

    expect($order->fresh()->status)->toBe('DELIVERED')
        ->and($order->fresh()->pod_signed_by)->toBe('Nguyen Thi Mai (Receiving Dept)');

    // Trigger Print Modal
    Livewire::test(TransportOrderManager::class)
        ->call('printDocument', $order->id)
        ->assertSet('showPrintModal', true)
        ->assertSet('selectedOrderId', $order->id)
        ->assertSee('LỆNH ĐIỀU XE')
        ->assertSee('TRANSPORT ORDER')
        ->assertSee('PROOF OF DELIVERY')
        ->assertSee('29C-772.18')
        ->assertSee('TCNU1234567');
});
