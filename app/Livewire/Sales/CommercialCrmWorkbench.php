<?php

namespace App\Livewire\Sales;

use App\Models\BusinessPartner;
use App\Models\ChargeCode;
use App\Models\Currency;
use App\Models\Location;
use App\Models\PartnerCreditProfile;
use App\Models\PartnerSalesAssignment;
use App\Models\SalesInquiry;
use App\Models\SalesOrder;
use App\Models\Shipment;
use App\Models\ShipmentCharge;
use App\Models\User;
use App\Services\Sales\CommercialCrmService;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

class CommercialCrmWorkbench extends Component
{
    use WithPagination;

    public string $activeTab = 'INQUIRIES'; // INQUIRIES, SALES_ORDERS, CREDIT_PROFILES, SALES_ASSIGNMENTS, CHARGES
    public string $searchKeyword = '';
    public string $filterChargeType = 'ALL';

    // Modals
    public bool $showInquiryModal = false;
    public bool $showCreditModal = false;
    public bool $showAssignmentModal = false;
    public bool $showChargeModal = false;

    // Inquiry form
    public ?int $inq_partner_id = null;
    public string $inq_mode = 'OCEAN';
    public string $inq_direction = 'OUTBOUND';
    public ?int $inq_origin_location_id = null;
    public ?int $inq_destination_location_id = null;
    public string $inq_ship_date = '';
    public string $inq_cargo_summary = '';
    public float $inq_weight_kg = 1000.0;
    public float $inq_volume_cbm = 10.0;
    public string $inq_notes = '';

    // Credit Profile form
    public ?int $cr_partner_id = null;
    public float $cr_limit = 500000000.0;
    public int $cr_days = 30;
    public ?int $cr_currency_id = null;

    // Sales Assignment form
    public ?int $as_partner_id = null;
    public ?int $as_sales_user_id = null;
    public string $as_type = 'PRIMARY';

    // Charge form
    public ?int $ch_shipment_id = null;
    public string $ch_type = 'RECEIVABLE';
    public ?int $ch_partner_id = null;
    public ?int $ch_code_id = null;
    public string $ch_description = '';
    public float $ch_quantity = 1.0;
    public float $ch_unit_price = 100.0;
    public ?int $ch_currency_id = null;
    public float $ch_exchange_rate = 25400.0;
    public float $ch_tax_rate = 0.0;

    // Feedback
    public ?string $feedbackMessage = null;
    public string $feedbackType = 'success';

    public function mount(string $initialTab = 'INQUIRIES'): void
    {
        app(CommercialCrmService::class)->seedBaselineCommercialData();

        $valid = ['INQUIRIES', 'SALES_ORDERS', 'CREDIT_PROFILES', 'SALES_ASSIGNMENTS', 'CHARGES'];
        $this->activeTab = in_array(strtoupper($initialTab), $valid) ? strtoupper($initialTab) : 'INQUIRIES';

        $firstPartner = BusinessPartner::orderBy('id')->first();
        $firstUser = User::orderBy('id')->first();
        $vnd = Currency::where('code', 'VND')->first() ?? Currency::first();
        $usd = Currency::where('code', 'USD')->first() ?? $vnd;
        $firstShipment = Shipment::orderByDesc('id')->first();
        $firstChargeCode = ChargeCode::orderBy('id')->first();
        $locations = Location::orderBy('id')->get();

        $this->inq_partner_id = $firstPartner?->id;
        $this->inq_origin_location_id = $locations->first()?->id;
        $this->inq_destination_location_id = $locations->skip(1)->first()?->id ?? $locations->first()?->id;
        $this->inq_ship_date = now()->addDays(7)->toDateString();
        $this->cr_partner_id = $firstPartner?->id;
        $this->cr_currency_id = $vnd?->id;
        $this->as_partner_id = $firstPartner?->id;
        $this->as_sales_user_id = $firstUser?->id;
        $this->ch_shipment_id = $firstShipment?->id;
        $this->ch_partner_id = $firstPartner?->id;
        $this->ch_code_id = $firstChargeCode?->id;
        $this->ch_currency_id = $usd?->id;
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->searchKeyword = '';
        $this->resetPage();
    }

    public function updatedSearchKeyword(): void
    {
        $this->resetPage();
    }

    public function saveInquiry(): void
    {
        $this->validate([
            'inq_partner_id' => 'required|exists:business_partners,id',
            'inq_cargo_summary' => 'required|string|max:255',
        ]);

        $inq = app(CommercialCrmService::class)->createInquiry([
            'business_partner_id' => $this->inq_partner_id,
            'transport_mode' => $this->inq_mode,
            'direction' => $this->inq_direction,
            'origin_location_id' => $this->inq_origin_location_id,
            'destination_location_id' => $this->inq_destination_location_id,
            'requested_ship_date' => $this->inq_ship_date,
            'cargo_summary' => $this->inq_cargo_summary,
            'est_gross_weight_kg' => $this->inq_weight_kg,
            'est_volume_cbm' => $this->inq_volume_cbm,
            'notes' => $this->inq_notes,
        ]);

        $this->showInquiryModal = false;
        $this->inq_cargo_summary = '';
        $this->inq_notes = '';
        $this->feedbackMessage = "Đã khởi tạo yêu cầu báo giá {$inq->inquiry_number} thành công!";
        $this->feedbackType = 'success';
    }

    public function convertInquiry(int $inquiryId): void
    {
        try {
            $inquiry = SalesInquiry::findOrFail($inquiryId);
            $quote = app(CommercialCrmService::class)->convertInquiryToQuotation($inquiry);
            $this->feedbackMessage = "Đã chuyển đổi Inquiry {$inquiry->inquiry_number} thành Báo giá nháp {$quote->quotation_number}!";
            $this->feedbackType = 'success';
        } catch (Throwable $e) {
            $this->feedbackMessage = 'Lỗi chuyển đổi Inquiry: ' . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function convertOrderToShipment(int $orderId): void
    {
        try {
            $order = SalesOrder::findOrFail($orderId);
            $shipment = app(CommercialCrmService::class)->convertSalesOrderToShipment($order);
            $this->feedbackMessage = "Đã bàn giao đơn hàng {$order->sales_order_number} sang Operations với mã lô hàng {$shipment->shipment_number}!";
            $this->feedbackType = 'success';
        } catch (Throwable $e) {
            $this->feedbackMessage = 'Lỗi bàn giao Sales Order: ' . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function saveCreditProfile(): void
    {
        $this->validate([
            'cr_partner_id' => 'required|exists:business_partners,id',
            'cr_limit' => 'required|numeric|min:0',
            'cr_days' => 'required|integer|min:0',
        ]);

        $profile = app(CommercialCrmService::class)->upsertCreditProfile([
            'business_partner_id' => $this->cr_partner_id,
            'credit_limit' => $this->cr_limit,
            'credit_days' => $this->cr_days,
            'currency_id' => $this->cr_currency_id,
            'is_active' => true,
        ]);

        $this->showCreditModal = false;
        $this->feedbackMessage = "Đã cập nhật hạn mức tín dụng cho {$profile->partner?->legal_name}.";
        $this->feedbackType = 'success';
    }

    public function toggleCreditStatus(int $profileId): void
    {
        $profile = PartnerCreditProfile::findOrFail($profileId);
        app(CommercialCrmService::class)->toggleCreditProfileActive($profile);
        $this->feedbackMessage = 'Đã cập nhật trạng thái hạn mức tín dụng khách hàng.';
        $this->feedbackType = 'success';
    }

    public function saveSalesAssignment(): void
    {
        $this->validate([
            'as_partner_id' => 'required|exists:business_partners,id',
            'as_sales_user_id' => 'required|exists:users,id',
        ]);

        $as = app(CommercialCrmService::class)->assignSalesRep([
            'business_partner_id' => $this->as_partner_id,
            'sales_user_id' => $this->as_sales_user_id,
            'assignment_type' => $this->as_type,
        ]);

        $this->showAssignmentModal = false;
        $this->feedbackMessage = "Đã phân công {$as->salesUser?->name} phụ trách khách hàng {$as->partner?->legal_name}.";
        $this->feedbackType = 'success';
    }

    public function saveShipmentCharge(): void
    {
        $this->validate([
            'ch_shipment_id' => 'required|exists:shipments,id',
            'ch_partner_id' => 'required|exists:business_partners,id',
            'ch_description' => 'required|string|max:190',
            'ch_quantity' => 'required|numeric|gt:0',
            'ch_unit_price' => 'required|numeric|gt:0',
        ]);

        try {
            $charge = app(CommercialCrmService::class)->addShipmentCharge([
                'shipment_id' => $this->ch_shipment_id,
                'charge_type' => $this->ch_type,
                'bill_to_partner_id' => $this->ch_partner_id,
                'charge_code_id' => $this->ch_code_id,
                'description' => $this->ch_description,
                'quantity' => $this->ch_quantity,
                'unit_price' => $this->ch_unit_price,
                'currency_id' => $this->ch_currency_id,
                'exchange_rate' => $this->ch_exchange_rate,
                'tax_rate' => $this->ch_tax_rate,
            ]);

            $this->showChargeModal = false;
            $this->ch_description = '';
            $this->feedbackMessage = "Đã ghi nhận dòng phí {$charge->charge_type} thành công.";
            $this->feedbackType = 'success';
        } catch (Throwable $e) {
            $this->feedbackMessage = 'Lỗi thêm dòng phí: ' . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    public function approveShipmentCharge(int $chargeId): void
    {
        try {
            $charge = ShipmentCharge::findOrFail($chargeId);
            app(CommercialCrmService::class)->approveCharge($charge);
            $this->feedbackMessage = 'Đã duyệt dòng phí sẵn sàng xuất hóa đơn.';
            $this->feedbackType = 'success';
        } catch (Throwable $e) {
            $this->feedbackMessage = 'Lỗi duyệt phí: ' . $e->getMessage();
            $this->feedbackType = 'error';
        }
    }

    #[Computed]
    public function kpis(): array
    {
        return app(CommercialCrmService::class)->getCommercialKPIs();
    }

    #[Computed]
    public function inquiriesList()
    {
        $q = SalesInquiry::with(['customer', 'ownerUser', 'originLocation', 'destinationLocation'])->orderByDesc('id');
        if (!empty($this->searchKeyword)) {
            $kw = '%' . trim($this->searchKeyword) . '%';
            $q->where(fn ($sub) => $sub->where('inquiry_number', 'like', $kw)->orWhere('cargo_summary', 'like', $kw));
        }

        return $q->get();
    }

    #[Computed]
    public function locationsList()
    {
        return Location::where('is_active', true)->orderBy('name')->get();
    }

    #[Computed]
    public function salesOrdersList()
    {
        return SalesOrder::with(['customer', 'quotation', 'currency', 'shipment'])
            ->orderByDesc('id')
            ->get();
    }

    #[Computed]
    public function creditProfilesList()
    {
        return PartnerCreditProfile::with(['partner', 'currency', 'approver'])
            ->orderByDesc('credit_limit')
            ->get();
    }

    #[Computed]
    public function salesAssignmentsList()
    {
        return PartnerSalesAssignment::with(['partner', 'salesUser'])
            ->orderByDesc('id')
            ->get();
    }

    #[Computed]
    public function shipmentChargesList()
    {
        $q = ShipmentCharge::with(['shipment', 'billToPartner', 'chargeCode', 'currency'])
            ->orderByDesc('id');

        if ($this->filterChargeType !== 'ALL') {
            $q->where('charge_type', $this->filterChargeType);
        }

        if (!empty($this->searchKeyword)) {
            $kw = '%' . trim($this->searchKeyword) . '%';
            $q->where('description', 'like', $kw);
        }

        return $q->paginate(12);
    }

    #[Computed]
    public function partnersList()
    {
        return BusinessPartner::orderBy('legal_name')->get();
    }

    #[Computed]
    public function usersList()
    {
        return User::orderBy('name')->get();
    }

    #[Computed]
    public function currenciesList()
    {
        return Currency::orderBy('code')->get();
    }

    #[Computed]
    public function shipmentsList()
    {
        return Shipment::orderByDesc('id')->take(30)->get();
    }

    #[Computed]
    public function chargeCodesList()
    {
        return ChargeCode::where('is_active', true)->orderBy('code')->get();
    }

    public function render()
    {
        return view('livewire.sales.commercial-crm-workbench');
    }
}
