# Implementation Roadmap

## Stage 0 — Domain confirmation
[x] Confirm customer type, initial service, terminology, shipment lifecycle, booking/document practices, billing policy, and reports.
**Exit:** domain decisions and MVP scope reviewed.

## Stage 1 — Foundation [COMPLETED & VERIFIED]
- [x] Laravel 12, MySQL, Pest test suite, Tailwind CSS v4, Alpine.js, Livewire 3
- [x] Authentication, users, roles, permissions, multi-branch data scopes (`TenantContext`, `BelongsToCompany`, `BelongsToBranch`)
- [x] Organization/company/branch/department structure
- [x] Partner master/roles/contacts/credit profiles/sales assignments (`/master/partners`)
- [x] Reference data: Ports, Airports, Currencies, Exchange Rates, Payment Terms, Tax Codes
- [x] Atomic sequential numbering service (`NumberingSequenceService`)
- [x] Reusable UI components & TailAdmin Blade integration
**Exit:** foundation feature tests and authorization/data-scope tests pass.

## Stage 2 — Sales to Shipment [COMPLETED & VERIFIED]
- [x] Inquiry, customer assignment, sales pipeline (`sales_inquiries`)
- [x] Quotation revisions/approval/send/accept with multi-currency lines (`quotations`, `quotation_revisions`, `quotation_lines`)
- [x] Sales Order handoff (`sales_orders`)
- [x] Direct & idempotent shipment creation (`SalesToShipmentService`)
- [x] Livewire 3 UI at `/sales/quotations` with 4 KPI cards and 3-stage stepper conversion
**Exit:** accepted quotation produces one shipment with complete source traceability.

## Stage 3 — Core Ocean Export FCL & Freight Operations [COMPLETED & VERIFIED]
- [x] Shipment detail, parties, cargo items, routing legs (`shipments`, `shipment_parties`, `shipment_cargo_items`, `shipment_legs`)
- [x] Carrier Bookings: Space request, confirmation, allocations, cutoffs, equipment allocation (`bookings`, `booking_shipment_links`)
- [x] Livewire 3 UI at `/operations/bookings` with 4 KPI cards, CRO confirmation, and printable Shipping Order / CRO
- [x] Operations Workbench at `/operations/shipments` with 4 KPI cards and milestone advancement drawer
- [x] Events & milestones engine (`ShipmentEvent`, `FreightOperationsService`)
**Exit:** export job traceable from carrier booking through departure and operational milestones.

## Stage 4 — Core Ocean Import FCL & Documentation [COMPLETED & VERIFIED]
- [x] House Bill of Lading (HBL / HAWB) issuance, revisions, BIMCO/FIATA layout, Telex release, surrendered originals (`/docs/hbl`)
- [x] Master Bill of Lading (MBL / MAWB) & Consolidation Cargo Manifest, carrier SI confirmation, Telex surrender, printable MBL and Manifest layout (`/docs/mbl`)
- [x] Arrival Notice (A/N - Giấy Báo Hàng Đến) with ETA, CFS pickup, local charges notice, and 1-click D/O conversion (`/docs/arrival-notices`)
- [x] Delivery Order (D/O) issuance, electronic e-DO release PIN, and official Port/ICD printable layout (`/docs/delivery-orders`)
- [x] Document issuance domain service (`DocumentIssuanceService`)
**Exit:** import and export international transportation documentation workflows complete with traceable document, manifest, and event history.

## Stage 5 — Charges & Profit [COMPLETED & VERIFIED]
- [x] Master Charge catalogue (`charge_codes`, `charge_categories`)
- [x] Receivable (AR) & Payable (AP) charge lines with multi-currency exchange conversion (`shipment_charges`)
- [x] Dynamic shipment profitability & profit margin calculation (`grossProfitLocal`, `profitMarginPercent`)
- [x] Domain service for charges and P&L (`ShipmentBillingService`)
**Exit:** shipment-level profitability reconciles with source charge records.

## Stage 6 — AR/AP Core & Customer Invoicing [COMPLETED & VERIFIED]
- [x] Customer VAT Invoices generated from unbilled shipment charges (`invoices`, `invoice_lines`)
- [x] Payment receipts recording, settlement tracking, and invoice status updates
- [x] Printable Vietnamese VAT Tax Invoice layout (Mẫu hóa đơn GTGT vận tải)
- [x] Livewire 3 UI at `/billing/invoices` and `/accounting/invoices`
**Exit:** balances reconcile to invoice/open-item allocation model.

## Stage 7 — Logistics & Haulage (Inland Drayage & POD) [COMPLETED & VERIFIED]
- [x] Transport Orders to trucking vendors (`transport_orders`, `/logistics/transport-orders`)
- [x] Driver & vehicle assignment, container drayage dispatch
- [x] Electronic Proof of Delivery (e-POD) receipt capture and milestone logging (`POD_RECEIVED`)
- [x] Official printable Domestic Transport Order & Dispatch Slip (Lệnh Điều Xe & POD)

## Stage 8 — Air Freight Operations [COMPLETED & VERIFIED]
- [x] MAWB / HAWB airline consignments (`/operations/air-freight`)
- [x] IATA Chargeable weight calculation rules (Gross vs Volumetric weight: `L x W x H / 6000` & 0.5 kg rounding)
- [x] Airport handling, security screening (SPX), and terminal dispatch at SGN/HAN/ICN/LAX terminals
- [x] Printable IATA Air Cargo Manifest & Flight Dispatch Slip (Bản Kê Hàng Không & Phiếu Xuất Kho Sân Bay)

## Stage 9 — Full Financial Accounting & Overseas Agent Ledgers [COMPLETED & VERIFIED]
- [x] Debit Notes (`/billing/debit-notes`) & Credit Notes (`/billing/credit-notes`) for overseas agent billing and 50% profit splits
- [x] Printable International Debit/Credit Note with Beneficiary Banking Remittance details (SWIFT, Intermediary bank)
- [x] Carrier & Vendor Payables matching (`/accounting/payables`) with 3-way matching against shipment charges, direct carrier bills, disbursement approval, and printable Payment Request & Cost Matching Voucher (Phiếu Đề Nghị Thanh Toán & Đối Chiếu Công Nợ)
- [x] Receipts & Bank Payments (`/accounting/payments`) with multi-currency cash/bank receipt vouchers, vendor disbursement UNCs, invoice allocations, and FX exchange gain/loss tracking

## Stage 10 — Container Demurrage, Detention & Port Operations [COMPLETED & VERIFIED]
- [x] Inbound container lifecycle tracking (`/operations/ocean-import`): Discharged, Gate-out, Unstuffed, Empty Returned
- [x] Demurrage (DEM - port storage) & Detention (DET - equipment retention) automated calculations with daily penalties
- [x] Equipment Interchange Receipt (EIR) inspection, container damage & cleaning fee assessment
- [x] Official printable Equipment Interchange Receipt & Empty Return Inspection Voucher (Biên Bản Bàn Giao & Giám Định Vỏ EIR)
- [x] Container domain service (`ContainerTrackingService`) & milestone logging (`CONTAINER_DISCHARGED`, `CONTAINER_GATE_OUT`, `CONTAINER_RETURNED`)

## Stage 11 — Job Closing & Advanced Financial Reconciliation [COMPLETED & VERIFIED]
- [x] 2-Step closing pipeline: Operational Closing (locks cargo and routing legs) and Financial Closing (audits unbilled charges, snapshots final revenue/cost/gross profit, locks PnL)
- [x] Unbilled charges audit check with manager warning override option
- [x] Reopen shipment workflow with required justification audit trail
- [x] Official printable Job Closing Profitability Statement (Bản Quyết Toán Lãi Lỗ Lô Hàng)
- [x] Livewire 3 UI at `/operations/job-closing` with 4 KPI cards and audit inspection drawer

## Stage 12 — Global Cargo Tracking, Trace API & Customer Statement of Account (SOA) [COMPLETED & VERIFIED]
- [x] Multi-criteria cargo search engine (Container number, Master B/L, House B/L, Booking ref, Vessel/Voyage, Flight No, Shipment No)
- [x] Chronological trace timeline combining operational shipment milestones, voyage routing, and container DEM/DET status
- [x] Public & internal REST Trace API (`GET /api/trace/{shipmentNumber}`) returning structured JSON tracking payload
- [x] Customer Statement of Account (SOA) report aggregating all customer invoices and debit notes with total billed, total paid, and overdue outstanding balances
- [x] Official printable Cargo Tracking & Trace Status Slip (Phiếu Tra Cứu Tiến Độ Lô Hàng)
- [x] Official printable Customer Statement of Account / SOA Report (Bảng Kê Đối Chiếu Công Nợ Khách Hàng)
- [x] Livewire 3 UI at `/operations/tracking` with tabs for Global Trace and Customer SOA

## Stage 13 — Executive BI & Freight Operations Analytics [COMPLETED & VERIFIED]
- [x] Executive Analytics Domain Service (`FreightAnalyticsService`): Multi-period KPIs (This Month, Last Month, This Quarter, YTD), TEU volume & air cargo weight throughput, revenue, costs, gross profit, and margin %
- [x] Multi-dimensional breakdown analysis: Top customer profitability, carrier cost & performance, and trade lane volume throughput (POL → POD)
- [x] AR and AP Aging Analysis (Current, 1-30, 31-60, 61-90, >90 days overdue buckets) with risk exposure tracking
- [x] Operational exceptions and delay monitoring: Overdue ETA arrivals without ATA, container DEM/DET penalty alerts, and pending job financial closings
- [x] Official printable Executive Management & Operational BI Report (Báo Cáo Quản Trị & Hiệu Quả Kinh Doanh Vận Tải) with executive signature blocks
- [x] One-click CSV / Excel export stream for customer profitability and financial reporting
- [x] Interactive Livewire 3 Dashboard at `/analytics` with multi-period filters, branch scoping, and transport mode selectors

## Stage 14 — Customer Self-Service Portal & Vietnam Customs VNACCS/EDIFACT E-Manifest Exchange [COMPLETED & VERIFIED]
- [x] Customs E-Manifest domain service (`CustomsManifestService`) supporting VNACCS Ocean, VNACCS Air, and standard EDIFACT CUSCAR formats
- [x] Pre-transmission validation checklist ensuring mandatory customs fields (conveyance, Master B/L, UN/LOCODEs, containers, weights)
- [x] Official Vietnam National Single Window (NSW) XML generation & one-click file download
- [x] Official UN/EDIFACT CUSCAR (Customs Cargo Report) EDI format generation & one-click file download
- [x] National Single Window (NSW) submission gateway integration & customs approval workflow
- [x] Official printable Vietnam Customs Cargo E-Manifest Declaration (Bản Khai Hàng Hóa Điện Tử E-Manifest Hải Quan)
- [x] Livewire 3 Customs E-Manifest Workbench at `/operations/customs-manifest` with 4 KPI cards and detail inspect drawer
- [x] 24/7 Customer Self-Service Portal at `/portal` for shippers and consignees: live shipment trace, digital documents locker (House B/L, D/O, A/N), account balance, and online booking inquiry submission

## Stage 15 — Carrier API Direct Integrations & Real-Time Logistics Event Webhooks [COMPLETED & VERIFIED]
- [x] Carrier Integration Domain Service (`CarrierIntegrationService`) supporting major global shipping lines (Maersk, MSC, ONE, CMA CGM) and airlines (Vietnam Airlines)
- [x] Digital Container Shipping Association (DCSA) Ocean standard telemetry normalization: vessel, voyage, UN/LOCODE, facility, BBR/MBL document references, and equipment movement codes (`LOADED`, `DEPARTED`, `DISCHARGED`, `GATE_OUT`, `EMPTY_RETURNED`)
- [x] IATA ONE Record Air cargo standard telemetry normalization: Air Waybill, flight number, airport station, and status codes (`DEP`, `ARR`, `RCF`, `DLV`)
- [x] Automated shipment lookup & auto-linking engine (`findMatchingShipment`) by Master B/L, Air Waybill, or Container Number
- [x] Milestone progression engine: Automatically writes chronological `ShipmentEvent` records, advances `Shipment::operational_status`, and synchronizes container DEM/DET calculations (`demurrage_last_free_day`, `discharged_at`, `gate_out_at`, `empty_returned_at`)
- [x] Public ingestion Webhook endpoint at `POST /api/webhooks/carrier/{carrierCode}` returning 202 Accepted with CSRF exemption in `bootstrap/app.php`
- [x] Livewire 3 Carrier Integration Manager at `/operations/carrier-integrations` with 4 KPI cards, live telemetry event stream table, filterable by carrier and status, raw JSON inspection modal
- [x] Built-in Carrier Event Simulator sandbox for firing synthetic DCSA and IATA telemetry pings against any active freight job
- [x] Official printable Carrier Integration & Telemetry Reconciliation Log (Bản Kê & Nhật Ký Đồng Bộ Dữ Liệu Hãng Vận Chuyển)

## Stage 16 — Advanced Warehouse Management (WMS / CFS Operations & Bonded Storage) [COMPLETED & VERIFIED]
- [x] CFS Warehouse & Storage Domain Service (`CfsWarehouseService`) with default terminal warehouse (`CFS_CATLAI`), 8+ standard rack/bin location grid across Zone A, Zone B, Cool Zone, and Hazmat
- [x] Inbound cargo receiving & physical tally sheet engine with atomic sequential numbering (`TLY26-xxxxx`), verifying declared vs received pieces, damaged/shortage counts, volume CBM, and weight
- [x] Dynamic warehouse bin capacity & rack allocation engine (`assignLocation`) updating location occupancy and inventory statuses (`RECEIVED`, `STORED`)
- [x] Automated storage fee calculation engine (`calculateStorageFee`): free storage days policy, chargeable overdue days, daily rates per CBM, and handling in/out charges
- [x] Container stuffing consolidation engine (`createStuffingPlan`, `STF26-xxxxx`): packing multiple LCL consignments into FCL export containers, updating total packages, volume CBM, and container stuffing sequencing
- [x] Official printable CFS Inbound Cargo Tally Sheet & Receiving Inspection Report (Phiếu Kiểm Đếm & Biên Bản Giao Nhận Hàng Kho CFS)
- [x] Official printable Container Stuffing Plan & Sealing Inspection Report (Biên Bản Đóng Ghép Hàng & Niêm Phong Container CFS)
- [x] Interactive Livewire 3 CFS Manager at `/warehouse/cfs` with 4 KPI cards, Inbound Tally tab, Stuffing Plans tab, and interactive Rack & Bin Layout visualizer

## Stage 17 — Advanced Rate Management & Multi-Modal Tariff Matrix [COMPLETED & VERIFIED]
- [x] Multi-modal tariff domain engine (`FreightTariffService`) supporting Ocean Freight (FCL/LCL), Air Freight, and Inland Trucking
- [x] Tariff database architecture (`freight_tariffs` and `freight_tariff_lines`): buying (carrier/vendor contracts) and selling (customer quotation benchmarks), port-to-port and airport-to-airport trade lanes, validity windows, transit times, and frequency
- [x] Dynamic rate tiers & break tables: FCL container sizes (`20GP`, `40GP`, `40HC`, `45HC`, `20RF`, `40RF`), Air chargeable weight breaks (Minimum, Normal, +45kg, +100kg, +300kg, +500kg), Trucking per-trip/per-ton/per-cbm
- [x] Mandatory and contingency surcharges matrix (`tariff_surcharge_rules`): THC, BAF, LSS, CIC, Fuel Surcharge (FSC), Security Surcharge (SSC), AWB/BL documentation fees, with calculation types (`FIXED`, `PER_CONTAINER`, `PER_KG`, `PERCENTAGE`)
- [x] Automated rating simulator (`calculateAutoRating`): Instant calculation of base freight, applicable surcharges, total freight amount, and currency conversion
- [x] Expiration alert monitoring (`checkExpiringTariffs`): Proactive alerts for tariffs expiring within 14 days
- [x] Official printable Freight Tariff Notice & Rate Card (Bảng Biểu Cước Vận Chuyển Quốc Tế & Phụ Phí Vận Tải)
- [x] Interactive Livewire 3 Tariff Manager at `/sales/tariffs` with 4 KPI cards, Tariff Catalog tab, Auto-Rating Simulator tab, and Surcharges Matrix tab

## Stage 18 — Carrier Sailing Schedules, Vessel & Voyage Tracking & Delay Alerts [COMPLETED & VERIFIED]
- [x] Carrier schedule domain engine (`CarrierScheduleService`) supporting Ocean (vessel/voyage) and Air (flight number) transport modes
- [x] Schedule architecture (`carrier_schedules` and `schedule_delay_alerts`) with atomic sequence allocation (`SCH26-xxxxx` and `DLY26-xxxxx`)
- [x] Multi-port route tracking: POL &rarr; POD, AOD &rarr; AOA, transit duration, terminal berth assignments, and operational remarks
- [x] Critical logistics milestones cut-off management: Shipping Instruction (SI Cut-off), Verified Gross Mass (VGM Cut-off), Container Yard gate-in (CY Cut-off), and CFS receiving cut-off
- [x] Proactive delay detection engine: Automatically compares original vs revised ETD/ETA, calculates delay hours and days, and generates operational delay alerts
- [x] Automatic shipment synchronization: Updates `Shipment::eta` and logs chronological milestone event (`VESSEL_DELAYED`) for all active shipments booked on the delayed voyage
- [x] Official printable Carrier Sailing Schedule Notice & Cut-Off Advice (Bản Thông Báo Lịch Tàu Vận Chuyển Quốc Tế & Cập Nhật Lịch Trình)
- [x] Interactive Livewire 3 Schedule Manager at `/operations/schedules` with 4 KPI cards, Schedules Grid tab, 14-Day Departure Timeline calendar view, and Delay Alerts & Impact Tracking tab

## Stage 19 — Financial Accounting, Chart of Accounts & General Ledger (GL) [COMPLETED & VERIFIED]
- [x] General Ledger domain engine (`GeneralLedgerService`) with Vietnamese VAS Circular 200/2014/TT-BTC Chart of Accounts (`1111`, `1121`, `131`, `1331`, `331`, `33311`, `411`, `5113`, `515`, `632`, `635`, `642`, `911`)
- [x] Financial accounting database architecture (`gl_accounts`, `fiscal_periods`, `journal_entries`, `journal_entry_lines`) with atomic sequential numbering (`JE26-xxxxx`)
- [x] Strict double-entry validation engine ensuring `Total Debit === Total Credit` on every manual or automated journal entry, plus Draft &rarr; Posted &rarr; Reversed lifecycle
- [x] Automated idempotent posting bridges (`autoPostFromInvoice`, `autoPostFromPayment`, `syncUnpostedOperationalDocuments`) linking AR Customer Invoices, AP Vendor Bills, and Cash/Bank Vouchers into GL
- [x] Double-entry Trial Balance (`getTrialBalance`) and chronological Account Ledger with running balances (`getAccountLedger`)
- [x] Fiscal period close/lock controls (`OPEN`, `LOCKED`, `CLOSED`) preventing retroactive entries in locked periods
- [x] Official printable General Journal Voucher (Phiếu Kế Toán Tổng Hợp — Mẫu 01-PKT/TT200) & Trial Balance Report (Bảng Cân Đối Số Phát Sinh — Mẫu S06-DN)
- [x] Interactive Livewire 3 General Ledger Workbench at `/accounting/general-ledger` with 4 KPI cards, General Journal, Trial Balance, Chart of Accounts, and Fiscal Periods tabs

## Stage 20 — Statutory Financial Statements (P&L, Balance Sheet), VAT Tax Reports & Bank Reconciliation [COMPLETED & VERIFIED]
- [x] Financial Statements & Reconciliation domain engine (`FinancialStatementsService`) built atop the General Ledger
- [x] Statutory Income Statement (Báo Cáo Kết Quả Hoạt Động Kinh Doanh — Mẫu B02-DN / TT200): Revenue, COGS, Gross Profit, FX Financial Income/Expense, SG&A, Operating Profit, 20% Estimated CIT, Net Profit, and margin metrics
- [x] Statutory Balance Sheet (Bảng Cân Đối Kế Toán — Mẫu B01-DN / TT200): Assets, Liabilities, and Equity with current-period undistributed earnings ensuring `Total Assets === Total Liabilities + Equity`
- [x] Vietnam VAT Tax Declaration Reports (`getVatTaxReport`): Input & Output VAT invoice registers reconciled with GL `33311`/`1331`, net VAT payable/deductible position, and one-click UTF-8 BOM CSV export for HTKK/Excel
- [x] Corporate Bank Reconciliation workbench (`bank_accounts`, `bank_statement_lines`): Automated matching (`autoMatchBankStatements`) against posted GL `1121`/`1122` entries, manual reconciliation/unmatch controls, and Book vs Bank variance tracking
- [x] Official printable Statutory Financial Statements package (Mẫu B01-DN & B02-DN / TT200) with legal headers and 3 executive signature blocks
- [x] Interactive Livewire 3 Financial Statements Workbench at `/accounting/financial-statements` with 4 KPI cards, P&L B02-DN, Balance Sheet B01-DN, VAT Reports, and Bank Reconciliation tabs

## Stage 21 — Enterprise Security, RBAC Permissions Matrix, Approval Workflows & System Audit Trail [COMPLETED & VERIFIED]
- [x] Enterprise Governance domain engine (`EnterpriseGovernanceService`) integrating Spatie Permission Teams (`company_id`), multi-branch access (`user_branch_access`), approval workflows (`approval_requests`), and immutable audit logging (`system_audit_logs`)
- [x] Granular RBAC Permissions Matrix: 18 operational/commercial/financial permissions across 5 domains mapped interactively to 5 company roles (`Super Admin`, `Operations Manager`, `Sales Executive`, `Documentation Specialist`, `Accountant`) with live toggle and cache invalidation
- [x] Multi-branch user administration: Create/edit enterprise user accounts, assign company & multi-branch access scopes, activate/suspend accounts
- [x] Centralized Approval Workflows Queue (`APR26-xxxxx`): Submit, approve, or reject high-value quotation discounts, AP vendor disbursements, credit limit overrides, and financial job reopen requests with decision notes
- [x] Immutable System Audit Trail: Captures actor, IP address, module, action, severity (`INFO`, `WARNING`, `CRITICAL`), and JSON `old_values`/`new_values` diff viewer
- [x] Official printable Enterprise Governance & System Audit Report (Báo Cáo Kiểm Toán Hệ Thống & Phê Duyệt Quản Trị)
- [x] Interactive Livewire 3 Governance Console at `/system/users` with 4 KPI cards and 4 tabs (Users & Branch Scope, RBAC Matrix, Approval Workflows, System Audit Trail)

## Stage 22 — Master Data & Reference Configuration Workbenches [COMPLETED & VERIFIED]
- [x] Master Data domain service (`MasterDataService`) with full CRUD & audit logging across Ports, Airports, Charge Codes, Exchange Rates, Branches, and Numbering Sequences
- [x] Unified 5-tab Livewire 3 `MasterDataWorkbench` replacing all 5 reference placeholder routes: `/master/ports-airports`, `/master/charge-codes`, `/master/exchange-rates`, `/system/branches`, and `/system/sequences`
- [x] Global Seaports (UN/LOCODE) & Airports (IATA/ICAO) directory with search, creation modal, and active status toggling
- [x] Master Charge Codes catalog (`O/F`, `THC`, `D/O`, `CFS`, `CIC`) with category, default billing unit, and VAT taxability
- [x] Commercial & Accounting FX Exchange Rates desk (`USD`/`EUR` &rarr; `VND`) with effective timestamp and bank source (`VCB`/`SBV`)
- [x] Company Profile, Multi-Branch & Department management, plus live Atomic Numbering Sequence configuration with next-number preview

## Stage 23 — Commercial CRM Completion & Zero-Placeholder Platform Milestone [COMPLETED & VERIFIED]
- [x] Commercial CRM domain engine (`CommercialCrmService`) managing Inquiries (`INQ26-`), 1-click Inquiry &rarr; Quotation conversion, Sales Order &rarr; Shipment turnover, Partner Credit Profiles, Sales Rep Assignments, and Centralized AR/AP Charges Matrix
- [x] Unified 5-tab Livewire 3 `CommercialCrmWorkbench` replacing the final 5 commercial/billing placeholder routes: `/sales/inquiries`, `/sales/orders`, `/master/credit-profiles`, `/master/sales-assignments`, and `/billing/charges`
- [x] Wired remaining operational shortcut routes (`/operations/ocean-export`, `/logistics/dispatch`, `/logistics/pod`) directly to live operational Livewire workbenches and removed `$fmsModule` placeholder helper completely
- [x] Achieved **100% live platform coverage (Zero Placeholder Routes)** plus **Post-Demo UI/Data Polish (5 UX items resolved)** verified by 169 passing Pest Feature tests and 1,142 assertions

## Executive Dashboard [COMPLETED & VERIFIED]
- [x] Live real-time database queries on `/dashboard` (Shipments count, TEU, gross weight, invoice total, profit margin)
- [x] Live operational milestone pipeline tracking
- [x] Live recent shipments table with gross profit calculations
