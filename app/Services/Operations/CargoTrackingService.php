<?php

namespace App\Services\Operations;

use App\Models\BusinessPartner;
use App\Models\ContainerTracking;
use App\Models\Invoice;
use App\Models\Shipment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class CargoTrackingService
{
    /**
     * Universal search across Container No, Master B/L No, House B/L No, Booking No, or Job No.
     */
    public function search(string $keyword): Collection
    {
        $term = trim($keyword);
        if (empty($term)) {
            return collect();
        }

        $query = Shipment::query()
            ->with([
                'customer',
                'carrier',
                'events' => fn($q) => $q->orderBy('actual_at', 'desc'),
                'cargoItems',
                'legs',
                'invoices.lines',
            ])
            ->where(function (Builder $q) use ($term) {
                $q->where('shipment_number', 'like', "%{$term}%")
                    ->orWhere('master_bl_no', 'like', "%{$term}%")
                    ->orWhere('house_bl_no', 'like', "%{$term}%")
                    ->orWhere('vessel_name', 'like', "%{$term}%")
                    ->orWhere('flight_no', 'like', "%{$term}%")
                    ->orWhereHas('cargoItems', fn($iq) => $iq->where('container_number', 'like', "%{$term}%")->orWhere('seal_number', 'like', "%{$term}%"))
                    ->orWhereHas('bookings', fn($bq) => $bq->where('booking_number', 'like', "%{$term}%")->orWhere('booking_reference', 'like', "%{$term}%"));
            });

        return $query->limit(20)->get();
    }

    /**
     * Get detailed shipment tracking timeline payload for external/internal API.
     */
    public function getTraceTimeline(int|Shipment $shipment): array
    {
        $sh = $shipment instanceof Shipment ? $shipment : Shipment::findOrFail($shipment);
        $sh->load(['customer', 'carrier', 'events', 'cargoItems', 'legs']);

        $containers = ContainerTracking::where('shipment_id', $sh->id)->get();

        return [
            'shipment_number' => $sh->shipment_number,
            'direction' => $sh->direction,
            'transport_mode' => $sh->transport_mode,
            'status' => $sh->status,
            'operational_status' => $sh->operational_status,
            'carrier' => $sh->carrier?->display_name ?? $sh->carrier?->legal_name,
            'customer' => $sh->customer?->display_name ?? $sh->customer?->legal_name,
            'vessel_voyage' => $sh->vessel_name ? "{$sh->vessel_name} / {$sh->voyage_no}" : ($sh->flight_no ?? 'N/A'),
            'routing' => [
                'origin' => $sh->origin_code ?: 'N/A',
                'destination' => $sh->destination_code ?: 'N/A',
                'etd' => $sh->etd?->toIso8601String(),
                'eta' => $sh->eta?->toIso8601String(),
                'actual_departure' => $sh->actual_departure?->toIso8601String(),
                'actual_arrival' => $sh->actual_arrival?->toIso8601String(),
            ],
            'containers' => $containers->map(fn($c) => [
                'container_number' => $c->container_number,
                'seal_number' => $c->seal_number,
                'status' => $c->status,
                'demurrage_free_days' => $c->demurrage_free_days,
                'detention_free_days' => $c->detention_free_days,
                'dem_last_free_day' => $c->demurrage_last_free_day?->toDateString(),
                'det_last_free_day' => $c->detention_last_free_day?->toDateString(),
                'demurrage_overdue_days' => $c->demurrage_overdue_days,
                'detention_overdue_days' => $c->detention_overdue_days,
                'return_depot' => $c->empty_return_depot,
                'eir_number' => $c->eir_number,
            ]),
            'timeline' => $sh->events->sortByDesc('actual_at')->values()->map(fn($ev) => [
                'event_code' => $ev->event_code,
                'occurred_at' => $ev->actual_at?->toIso8601String() ?? $ev->created_at->toIso8601String(),
                'notes' => $ev->notes,
                'source' => $ev->event_source,
            ]),
        ];
    }

    /**
     * Generate Customer Statement of Account (SOA).
     */
    public function generateCustomerStatement(int|BusinessPartner $customer): array
    {
        $cust = $customer instanceof BusinessPartner ? $customer : BusinessPartner::findOrFail($customer);

        $invoices = Invoice::with(['currency', 'shipment'])
            ->where('business_partner_id', $cust->id)
            ->whereIn('invoice_type', ['CUSTOMER_INVOICE', 'DEBIT_NOTE'])
            ->orderBy('issue_date', 'asc')
            ->get();

        $totalBilledUSD = 0;
        $totalPaidUSD = 0;
        $outstandingUSD = 0;

        $items = $invoices->map(function ($inv) use (&$totalBilledUSD, &$totalPaidUSD, &$outstandingUSD) {
            $total = (float) $inv->total_amount;
            $paid = (float) $inv->paid_amount;
            $balance = max(0, $total - $paid);

            $totalBilledUSD += $total;
            $totalPaidUSD += $paid;
            $outstandingUSD += $balance;

            return [
                'id' => $inv->id,
                'invoice_number' => $inv->invoice_number,
                'invoice_type' => $inv->invoice_type,
                'shipment_number' => $inv->shipment?->shipment_number ?? 'Direct',
                'issue_date' => $inv->issue_date?->format('d/m/Y') ?? 'N/A',
                'due_date' => $inv->due_date?->format('d/m/Y') ?? 'N/A',
                'is_overdue' => $inv->due_date && $inv->due_date->isPast() && $balance > 0,
                'currency' => $inv->currency?->code ?? 'USD',
                'total_amount' => $total,
                'paid_amount' => $paid,
                'balance_due' => $balance,
                'payment_status' => $inv->payment_status,
            ];
        });

        return [
            'customer' => [
                'id' => $cust->id,
                'partner_code' => $cust->partner_code,
                'legal_name' => $cust->legal_name,
                'display_name' => $cust->display_name,
                'tax_code' => $cust->tax_code,
                'address' => $cust->address ?? 'Ho Chi Minh City, Vietnam',
            ],
            'summary' => [
                'total_invoices' => $invoices->count(),
                'total_billed_usd' => $totalBilledUSD,
                'total_paid_usd' => $totalPaidUSD,
                'total_outstanding_usd' => $outstandingUSD,
                'generated_at' => now()->format('d/m/Y H:i'),
            ],
            'invoices' => $items,
        ];
    }
}
