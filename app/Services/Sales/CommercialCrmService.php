<?php

namespace App\Services\Sales;

use App\Models\BusinessPartner;
use App\Models\Currency;
use App\Models\PartnerCreditProfile;
use App\Models\PartnerSalesAssignment;
use App\Models\Quotation;
use App\Models\SalesInquiry;
use App\Models\SalesOrder;
use App\Models\Shipment;
use App\Models\ShipmentCharge;
use App\Models\User;
use App\Services\Billing\ShipmentBillingService;
use App\Services\Sequence\NumberingSequenceService;
use App\Services\System\EnterpriseGovernanceService;
use App\Support\Tenancy\TenantContext;
use Carbon\Carbon;
use RuntimeException;

class CommercialCrmService
{
    public function __construct(
        protected NumberingSequenceService $sequenceService,
        protected SalesToShipmentService $salesToShipmentService,
        protected ShipmentBillingService $billingService,
        protected EnterpriseGovernanceService $governanceService
    ) {}

    /**
     * Seed realistic baseline inquiries, partner credit profiles, and sales assignments if empty.
     */
    public function seedBaselineCommercialData(?int $companyId = null, ?int $branchId = null): void
    {
        $companyId = $companyId ?? (TenantContext::getCompanyId() ?: 1);
        $branchId = $branchId ?? (TenantContext::getBranchId() ?: 3);

        $customers = BusinessPartner::withoutGlobalScopes()->where('company_id', $companyId)->take(3)->get();
        $salesUser = User::where('email', 'sales@cargofms.com')->first() ?? User::first();
        $vnd = Currency::where('code', 'VND')->first() ?? Currency::first();

        if ($customers->isEmpty()) {
            return;
        }

        if (SalesInquiry::withoutGlobalScopes()->where('company_id', $companyId)->count() === 0) {
            $this->createInquiry([
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'business_partner_id' => $customers[0]->id,
                'direction' => 'OUTBOUND',
                'transport_mode' => 'OCEAN',
                'owner_user_id' => $salesUser?->id,
                'requested_ship_date' => now()->addDays(7)->toDateString(),
                'cargo_summary' => '2x40HC Linh kiện điện tử xuất khẩu đi Los Angeles (USLAX)',
                'est_gross_weight_kg' => 28500,
                'est_volume_cbm' => 118.5,
                'notes' => 'Khách yêu cầu báo giá All-in bao gồm THC & trucking từ KCN VSIP.',
            ]);

            if (isset($customers[1])) {
                $this->createInquiry([
                    'company_id' => $companyId,
                    'branch_id' => $branchId,
                    'business_partner_id' => $customers[1]->id,
                    'direction' => 'OUTBOUND',
                    'transport_mode' => 'AIR',
                    'owner_user_id' => $salesUser?->id,
                    'requested_ship_date' => now()->addDays(3)->toDateString(),
                    'cargo_summary' => '18 kiện phụ tùng ô tô điện gấp đi Seoul Incheon (ICN)',
                    'est_gross_weight_kg' => 640,
                    'est_volume_cbm' => 4.2,
                    'notes' => 'Cần bay thẳng Vietnam Airlines chuyến tối thứ Năm.',
                ]);
            }
        }

        if (PartnerCreditProfile::withoutGlobalScopes()->where('company_id', $companyId)->count() === 0 && $vnd) {
            foreach ($customers as $idx => $cust) {
                $this->upsertCreditProfile([
                    'company_id' => $companyId,
                    'business_partner_id' => $cust->id,
                    'credit_limit' => $idx === 0 ? 1500000000 : 800000000,
                    'currency_id' => $vnd->id,
                    'credit_days' => $idx === 0 ? 30 : 15,
                    'effective_from' => now()->startOfYear()->toDateString(),
                    'effective_to' => now()->endOfYear()->toDateString(),
                    'is_active' => true,
                ]);
            }
        }

        if (PartnerSalesAssignment::withoutGlobalScopes()->where('company_id', $companyId)->count() === 0 && $salesUser) {
            foreach ($customers as $cust) {
                $this->assignSalesRep([
                    'company_id' => $companyId,
                    'business_partner_id' => $cust->id,
                    'sales_user_id' => $salesUser->id,
                    'assignment_type' => 'PRIMARY',
                    'effective_from' => now()->startOfYear()->toDateString(),
                ]);
            }
        }
    }

    public function createInquiry(array $data): SalesInquiry
    {
        $companyId = $data['company_id'] ?? (TenantContext::getCompanyId() ?: 1);
        $branchId = $data['branch_id'] ?? (TenantContext::getBranchId() ?: 3);
        $inquiryNumber = $data['inquiry_number'] ?? $this->sequenceService->generate('INQUIRY', $branchId, $companyId);

        $inquiry = SalesInquiry::create([
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'inquiry_number' => $inquiryNumber,
            'business_partner_id' => $data['business_partner_id'],
            'service_type_id' => $data['service_type_id'] ?? null,
            'direction' => strtoupper($data['direction'] ?? 'OUTBOUND'),
            'transport_mode' => strtoupper($data['transport_mode'] ?? 'OCEAN'),
            'origin_location_id' => $data['origin_location_id'] ?? null,
            'destination_location_id' => $data['destination_location_id'] ?? null,
            'status' => $data['status'] ?? 'OPEN',
            'owner_user_id' => $data['owner_user_id'] ?? auth()->id(),
            'requested_ship_date' => !empty($data['requested_ship_date']) ? Carbon::parse($data['requested_ship_date'])->toDateString() : now()->addDays(5)->toDateString(),
            'cargo_summary' => $data['cargo_summary'] ?? null,
            'est_gross_weight_kg' => (float) ($data['est_gross_weight_kg'] ?? 0),
            'est_volume_cbm' => (float) ($data['est_volume_cbm'] ?? 0),
            'notes' => $data['notes'] ?? null,
        ]);

        $this->governanceService->recordAuditLog(
            module: 'SALES',
            action: 'INQUIRY_CREATED',
            summary: "Tạo yêu cầu báo giá {$inquiry->inquiry_number} ({$inquiry->transport_mode} - {$inquiry->direction})",
            entityType: 'SalesInquiry',
            entityId: $inquiry->id,
            entityReference: $inquiry->inquiry_number,
            companyId: $companyId,
            branchId: $branchId
        );

        return $inquiry;
    }

    public function updateInquiryStatus(SalesInquiry $inquiry, string $status): SalesInquiry
    {
        $inquiry->update(['status' => strtoupper($status)]);

        return $inquiry->fresh();
    }

    /**
     * Convert a Customer Inquiry into a formal Draft Quotation (QT26-xxxxx).
     */
    public function convertInquiryToQuotation(SalesInquiry $inquiry): Quotation
    {
        if ($inquiry->status === 'QUOTED' || $inquiry->status === 'WON') {
            $existing = Quotation::where('inquiry_id', $inquiry->id)->first();
            if ($existing) {
                return $existing;
            }
        }

        $usdId = Currency::where('code', 'USD')->value('id') ?? Currency::first()?->id;

        $quotation = $this->salesToShipmentService->createQuotation([
            'company_id' => $inquiry->company_id,
            'branch_id' => $inquiry->branch_id,
            'inquiry_id' => $inquiry->id,
            'business_partner_id' => $inquiry->business_partner_id,
            'service_type_id' => $inquiry->service_type_id,
            'direction' => $inquiry->direction,
            'transport_mode' => $inquiry->transport_mode,
            'origin_location_id' => $inquiry->origin_location_id,
            'destination_location_id' => $inquiry->destination_location_id,
            'currency_id' => $usdId,
            'valid_until' => now()->addDays(14)->toDateString(),
            'remarks' => "Chuyển đổi từ Inquiry {$inquiry->inquiry_number}: {$inquiry->cargo_summary}",
        ], [
            [
                'description' => "Cước vận tải chính ({$inquiry->transport_mode}) - {$inquiry->cargo_summary}",
                'unit' => $inquiry->transport_mode === 'AIR' ? 'KG' : 'CONTAINER',
                'quantity' => $inquiry->transport_mode === 'AIR' ? max(1, (float) $inquiry->est_gross_weight_kg) : 1,
                'unit_price' => $inquiry->transport_mode === 'AIR' ? 3.5 : 1850,
                'currency_id' => $usdId,
                'tax_rate' => 0,
            ],
        ]);

        $inquiry->update(['status' => 'QUOTED']);

        $this->governanceService->recordAuditLog(
            module: 'SALES',
            action: 'INQUIRY_CONVERTED_TO_QUOTE',
            summary: "Chuyển đổi Inquiry {$inquiry->inquiry_number} sang Báo giá {$quotation->quotation_number}",
            entityType: 'Quotation',
            entityId: $quotation->id,
            entityReference: $quotation->quotation_number,
            companyId: $inquiry->company_id,
            branchId: $inquiry->branch_id
        );

        return $quotation;
    }

    /**
     * Convert a confirmed Sales Order to an active Shipment Job (1-click Operations turnover).
     */
    public function convertSalesOrderToShipment(SalesOrder $order): Shipment
    {
        if ($order->shipment) {
            return $order->shipment;
        }

        return $this->salesToShipmentService->convertToShipment($order);
    }

    public function upsertCreditProfile(array $data): PartnerCreditProfile
    {
        $companyId = $data['company_id'] ?? (TenantContext::getCompanyId() ?: 1);
        $vndId = Currency::where('code', 'VND')->value('id') ?? Currency::first()?->id;

        $profile = PartnerCreditProfile::updateOrCreate(
            [
                'company_id' => $companyId,
                'business_partner_id' => $data['business_partner_id'],
            ],
            [
                'credit_limit' => (float) ($data['credit_limit'] ?? 0),
                'currency_id' => $data['currency_id'] ?? $vndId,
                'credit_days' => max(0, (int) ($data['credit_days'] ?? 30)),
                'effective_from' => $data['effective_from'] ?? now()->toDateString(),
                'effective_to' => $data['effective_to'] ?? now()->addYear()->toDateString(),
                'is_active' => (bool) ($data['is_active'] ?? true),
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]
        );

        $this->governanceService->recordAuditLog(
            module: 'SALES',
            action: 'CREDIT_PROFILE_UPDATED',
            summary: "Cập nhật hạn mức công nợ đối tác #{$profile->business_partner_id}: " . number_format((float) $profile->credit_limit, 0, ',', '.') . " ({$profile->credit_days} ngày)",
            entityType: 'PartnerCreditProfile',
            entityId: $profile->id,
            severity: 'WARNING',
            companyId: $companyId
        );

        return $profile->fresh(['partner', 'currency']);
    }

    public function toggleCreditProfileActive(PartnerCreditProfile $profile): PartnerCreditProfile
    {
        $profile->update(['is_active' => !$profile->is_active]);

        return $profile->fresh();
    }

    public function assignSalesRep(array $data): PartnerSalesAssignment
    {
        $companyId = $data['company_id'] ?? (TenantContext::getCompanyId() ?: 1);

        $assignment = PartnerSalesAssignment::create([
            'company_id' => $companyId,
            'business_partner_id' => $data['business_partner_id'],
            'sales_user_id' => $data['sales_user_id'],
            'assignment_type' => strtoupper($data['assignment_type'] ?? 'PRIMARY'),
            'effective_from' => $data['effective_from'] ?? now()->toDateString(),
            'effective_to' => $data['effective_to'] ?? null,
            'created_by' => auth()->id(),
        ]);

        $this->governanceService->recordAuditLog(
            module: 'SALES',
            action: 'SALES_REP_ASSIGNED',
            summary: "Phân công nhân viên kinh doanh #{$assignment->sales_user_id} phụ trách đối tác #{$assignment->business_partner_id} ({$assignment->assignment_type})",
            entityType: 'PartnerSalesAssignment',
            entityId: $assignment->id,
            companyId: $companyId
        );

        return $assignment->fresh(['partner', 'salesUser']);
    }

    public function addShipmentCharge(array $data): ShipmentCharge
    {
        $shipment = Shipment::findOrFail($data['shipment_id']);
        $charge = $this->billingService->addCharge($shipment, $data);

        $this->governanceService->recordAuditLog(
            module: 'ACCOUNTING',
            action: 'SHIPMENT_CHARGE_ADDED',
            summary: "Thêm dòng phí {$charge->charge_type} ({$charge->description}) cho lô hàng {$shipment->shipment_number}",
            entityType: 'ShipmentCharge',
            entityId: $charge->id,
            entityReference: $shipment->shipment_number,
            companyId: $shipment->company_id,
            branchId: $shipment->branch_id
        );

        return $charge;
    }

    public function approveCharge(ShipmentCharge $charge): ShipmentCharge
    {
        if ($charge->status === 'INVOICED') {
            throw new RuntimeException('Dòng phí đã được xuất hóa đơn.');
        }

        $charge->update(['status' => 'APPROVED']);

        return $charge->fresh();
    }

    public function getCommercialKPIs(?int $companyId = null): array
    {
        $companyId = $companyId ?? (TenantContext::getCompanyId() ?: 1);

        $openInquiries = SalesInquiry::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->whereIn('status', ['OPEN', 'QUALIFIED'])
            ->count();

        $totalInquiries = SalesInquiry::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->count();

        $salesOrdersCount = SalesOrder::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->count();

        $totalCreditLimit = (float) PartnerCreditProfile::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('is_active', true)
            ->sum('credit_limit');

        $totalArLocal = (float) ShipmentCharge::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('charge_type', 'RECEIVABLE')
            ->where('status', '!=', 'CANCELLED')
            ->sum('amount_local');

        $totalApLocal = (float) ShipmentCharge::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('charge_type', 'PAYABLE')
            ->where('status', '!=', 'CANCELLED')
            ->sum('amount_local');

        return [
            'open_inquiries' => $openInquiries,
            'total_inquiries' => $totalInquiries,
            'sales_orders_count' => $salesOrdersCount,
            'total_credit_limit' => round($totalCreditLimit, 2),
            'total_ar_local' => round($totalArLocal, 2),
            'total_ap_local' => round($totalApLocal, 2),
            'net_margin_local' => round($totalArLocal - $totalApLocal, 2),
        ];
    }
}
