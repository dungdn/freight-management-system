<?php

use Illuminate\Support\Facades\Route;

// Cargo FMS Dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('pages.dashboard.fms', ['title' => 'Freight Operations Overview']);
})->name('dashboard');

Route::get('/ecommerce', function () {
    return view('pages.dashboard.ecommerce', ['title' => 'E-commerce Dashboard']);
})->name('ecommerce');

// Cargo FMS Domain Routes helper
$fmsModule = function ($title, $description, array $tables = []) {
    return fn () => view('pages.common.placeholder', [
        'title' => $title,
        'description' => $description,
        'tables' => $tables,
    ]);
};

// 1. Operations
Route::get('/analytics', fn () => view('pages.analytics.index', ['title' => 'Operations & Executive BI Analytics']))->name('fms.analytics');

// Sales & CRM
Route::prefix('sales')->name('sales.')->group(function () use ($fmsModule) {
    Route::get('/inquiries', $fmsModule('Customer Inquiries', 'Capture and track shipper freight inquiries across Ocean, Air, and Haulage modes.', ['business_partners', 'numbering_sequences', 'locations']))->name('inquiries');
    Route::get('/quotations', fn () => view('pages.sales.quotations.index', ['title' => 'Freight Quotations']))->name('quotations');
    Route::get('/orders', $fmsModule('Sales Orders', 'Confirmed freight bookings and sales orders ready for operations turnover.', ['business_partners', 'service_types', 'payment_terms']))->name('orders');
    Route::get('/tariffs', fn () => view('pages.sales.tariffs.index', ['title' => 'Freight Rate Tariffs & Auto-Rating Matrix']))->name('tariffs');
});

// Freight Operations
Route::prefix('operations')->name('operations.')->group(function () use ($fmsModule) {
    Route::get('/shipments', fn () => view('pages.operations.shipments.index', ['title' => 'Freight Shipments (Jobs)']))->name('shipments');
    Route::get('/bookings', fn () => view('pages.operations.bookings.index', ['title' => 'Carrier Bookings (Đặt Chỗ Hãng Tàu)']))->name('bookings');
    Route::get('/ocean-export', $fmsModule('Ocean Export FCL', 'Full Container Load export management, container stuffing, and shipping instructions.', ['ports', 'container_types', 'service_types']))->name('ocean-export');
    Route::get('/ocean-import', fn () => view('pages.operations.ocean-import.index', ['title' => 'Ocean Import FCL & Container DEM/DET']))->name('ocean-import');
    Route::get('/air-freight', fn () => view('pages.operations.air-freight.index', ['title' => 'Air Freight Operations (Vận Tải Hàng Không)']))->name('air-freight');
    Route::get('/job-closing', fn () => view('pages.operations.job-closing.index', ['title' => 'Job Closing & Financial Reconciliation']))->name('job-closing');
    Route::get('/tracking', fn () => view('pages.operations.tracking.index', ['title' => 'Global Cargo Tracking & SOA Statement']))->name('tracking');
    Route::get('/customs-manifest', fn () => view('pages.operations.customs-manifest.index', ['title' => 'Vietnam Customs E-Manifest & EDIFACT']))->name('customs-manifest');
    Route::get('/carrier-integrations', fn () => view('pages.operations.carrier-integrations.index', ['title' => 'Carrier Integrations & Telemetry Webhooks']))->name('carrier-integrations');
    Route::get('/schedules', fn () => view('pages.operations.schedules.index', ['title' => 'Carrier Sailing Schedules & Voyage Tracking']))->name('schedules');
});

// Customer Portal
Route::get('/portal', fn () => view('pages.portal.index', ['title' => 'Customer Self-Service Portal']))->name('portal');

// Documentation
Route::prefix('docs')->name('docs.')->group(function () use ($fmsModule) {
    Route::get('/hbl', fn () => view('pages.docs.hbl.index', ['title' => 'House Bill of Lading (HBL / HAWB)']))->name('hbl');
    Route::get('/mbl', fn () => view('pages.docs.mbl.index', ['title' => 'Master Bill of Lading (MBL / MAWB) & Manifest']))->name('mbl');
    Route::get('/arrival-notices', fn () => view('pages.docs.arrival-notices.index', ['title' => 'Arrival Notices (A/N - Giấy Báo Hàng Đến)']))->name('arrival-notices');
    Route::get('/delivery-orders', fn () => view('pages.docs.delivery-orders.index', ['title' => 'Delivery Orders (D/O - Lệnh Giao Hàng)']))->name('delivery-orders');
});

// Logistics & Haulage
Route::prefix('logistics')->name('logistics.')->group(function () use ($fmsModule) {
    Route::get('/transport-orders', fn () => view('pages.logistics.transport-orders.index', ['title' => 'Transport Orders (Lệnh Điều Xe & POD)']))->name('transport-orders');
    Route::get('/dispatch', $fmsModule('Dispatch & Trucking', 'Container drayage dispatch, driver coordination, and gate-in/gate-out tracking.', ['business_partners', 'container_types']))->name('dispatch');
    Route::get('/pod', $fmsModule('Proof of Delivery (POD)', 'Capture signed delivery receipts, e-POD images, and recipient confirmation.', ['business_partners', 'locations']))->name('pod');
});

// Warehouse & CFS Operations
Route::prefix('warehouse')->name('warehouse.')->group(function () {
    Route::get('/cfs', fn () => view('pages.warehouse.cfs.index', ['title' => 'CFS Warehouse & Container Stuffing Management']))->name('cfs');
});

// 2. Finance & Billing
Route::prefix('billing')->name('billing.')->group(function () use ($fmsModule) {
    Route::get('/invoices', fn () => view('pages.billing.invoices.index', ['title' => 'Customer Invoices & Billing (AR)']))->name('invoices');
    Route::get('/charges', $fmsModule('Shipment Charges & Costing', 'Manage buy/sell charge lines, currency conversions, and gross profit reconciliation.', ['charge_codes', 'charge_categories', 'currencies', 'exchange_rates']))->name('charges');
    Route::get('/debit-notes', fn () => view('pages.billing.debit-notes.index', ['title' => 'Debit Notes (Giấy Báo Nợ Đại Lý / Khách Hàng)']))->name('debit-notes');
    Route::get('/credit-notes', fn () => view('pages.billing.credit-notes.index', ['title' => 'Credit Notes (Giấy Báo Có Đại Lý / Giảm Trừ)']))->name('credit-notes');
});

Route::prefix('accounting')->name('accounting.')->group(function () use ($fmsModule) {
    Route::get('/invoices', fn () => view('pages.billing.invoices.index', ['title' => 'Customer Invoices (AR)']))->name('invoices');
    Route::get('/payables', fn () => view('pages.accounting.payables.index', ['title' => 'Carrier & Vendor Payables Matching (AP)']))->name('payables');
    Route::get('/payments', fn () => view('pages.accounting.payments.index', ['title' => 'Receipts & Bank Payments (Thu Chi Quỹ & Ngân Hàng)']))->name('payments');
    Route::get('/general-ledger', fn () => view('pages.accounting.general-ledger.index', ['title' => 'General Ledger & Chart of Accounts (Sổ Cái & Kế Toán Tổng Hợp)']))->name('general-ledger');
    Route::get('/financial-statements', fn () => view('pages.accounting.financial-statements.index', ['title' => 'Financial Statements, VAT Tax & Bank Reconciliation']))->name('financial-statements');
});

// 3. Master Data & System
Route::prefix('master')->name('master.')->group(function () use ($fmsModule) {
    Route::get('/partners', function () {
        return view('pages.master.partners.index', ['title' => 'Business Partners Directory']);
    })->name('partners');
    Route::get('/credit-profiles', $fmsModule('Partner Credit Profiles', 'Credit limits, payment terms, currency restrictions, and risk status.', ['partner_credit_profiles', 'payment_terms', 'currencies']))->name('credit-profiles');
    Route::get('/sales-assignments', $fmsModule('Partner Sales Assignments', 'Assign account executives and commission splits per business partner.', ['partner_sales_assignments', 'users']))->name('sales-assignments');
    Route::get('/ports-airports', $fmsModule('Ports & Airports Directory', 'UN/LOCODE seaports, IATA/ICAO airports, country codes, and customs locations.', ['ports', 'airports', 'countries', 'locations']))->name('ports-airports');
    Route::get('/charge-codes', $fmsModule('Charge Codes & Tariffs', 'Master catalog of freight charges (O/F, THC, D/O, CFS, CIC) with default accounting codes.', ['charge_codes', 'charge_categories', 'currencies']))->name('charge-codes');
    Route::get('/exchange-rates', $fmsModule('Exchange Rates & FX', 'Daily commercial and operational FX rates against VND base currency.', ['exchange_rates', 'currencies']))->name('exchange-rates');
});

Route::prefix('system')->name('system.')->group(function () use ($fmsModule) {
    Route::get('/branches', $fmsModule('Company & Branches', 'Multi-company, multi-branch organizational hierarchy (CARGO_VN, SGN, HAN, DAD).', ['companies', 'branches', 'departments']))->name('branches');
    Route::get('/sequences', $fmsModule('Document Numbering Sequences', 'Automated document numbering sequences with branch scope and year reset (SH26-, HBL26-, INV26-).', ['numbering_sequences', 'branches']))->name('sequences');
    Route::get('/users', $fmsModule('Users & Multi-Branch Access', 'User credentials, branch permissions, and role-based access control (RBAC).', ['users', 'user_company_access', 'user_branch_access']))->name('users');
});

// Standard TailAdmin Pages (Preserved)
Route::get('/calendar', function () {
    return view('pages.calendar', ['title' => 'Calendar']);
})->name('calendar');

Route::get('/profile', function () {
    return view('pages.profile', ['title' => 'Profile']);
})->name('profile');

Route::get('/form-elements', function () {
    return view('pages.forms.form-elements', ['title' => 'Form Elements']);
})->name('form-elements');

Route::get('/basic-tables', function () {
    return view('pages.tables.basic-tables', ['title' => 'Basic Tables']);
})->name('basic-tables');

Route::get('/blank', function () {
    return view('pages.pages.blank', ['title' => 'Blank']);
})->name('blank');

Route::get('/error-404', function () {
    return view('pages.errors.error-404', ['title' => 'Error 404']);
})->name('error-404');

Route::get('/line-chart', function () {
    return view('pages.chart.line-chart', ['title' => 'Line Chart']);
})->name('line-chart');

Route::get('/bar-chart', function () {
    return view('pages.chart.bar-chart', ['title' => 'Bar Chart']);
})->name('bar-chart');

Route::get('/signin', function () {
    return view('pages.auth.signin', ['title' => 'Sign In']);
})->name('signin');

Route::get('/signup', function () {
    return view('pages.auth.signup', ['title' => 'Sign Up']);
})->name('signup');

Route::post('/logout', function () {
    return redirect()->route('signin');
})->name('logout');

Route::get('/alerts', function () {
    return view('pages.ui-elements.alerts', ['title' => 'Alerts']);
})->name('alerts');

Route::get('/avatars', function () {
    return view('pages.ui-elements.avatars', ['title' => 'Avatars']);
})->name('avatars');

Route::get('/badge', function () {
    return view('pages.ui-elements.badge', ['title' => 'Badges']);
})->name('badge');

Route::get('/buttons', function () {
    return view('pages.ui-elements.buttons', ['title' => 'Buttons']);
})->name('buttons');

Route::get('/images', function () {
    return view('pages.ui-elements.images', ['title' => 'Images']);
})->name('images');

Route::get('/videos', function () {
    return view('pages.ui-elements.videos', ['title' => 'Videos']);
})->name('videos');

Route::redirect('/badges', '/badge');

// Trace API Endpoint for external/client integrations
Route::get('/api/trace/{shipmentNumber}', function (string $shipmentNumber, App\Services\Operations\CargoTrackingService $trackingService) {
    $shipment = App\Models\Shipment::where('shipment_number', $shipmentNumber)
        ->orWhere('master_bl_no', $shipmentNumber)
        ->orWhere('house_bl_no', $shipmentNumber)
        ->first();

    if (!$shipment) {
        return response()->json(['success' => false, 'message' => 'Shipment not found'], 404);
    }

    return response()->json([
        'success' => true,
        'data' => $trackingService->getTraceTimeline($shipment),
    ]);
})->name('api.trace');

// Real-Time Carrier Telemetry Webhook Ingestion API
Route::post('/api/webhooks/carrier/{carrierCode}', [\App\Http\Controllers\Api\CarrierWebhookController::class, 'handle'])
    ->name('api.carrier.webhook');
