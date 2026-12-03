# Cargo FMS — Tài Liệu Demo Thực Tế Toàn Bộ Vòng Đời Lô Hàng (Live Browser Walkthrough)

> **Ngày chạy demo thực tế:** 03/12/2026  
> **Môi trường:** `http://127.0.0.1:8000` (Google Chrome `1440×900`, dữ liệu thật MySQL)  
> **Chuỗi chứng từ vừa tạo trực tiếp trong phiên demo:**  
> `INQ26-00019` → `QT26-00295` → `SO26-00221` → `SH26-002039` → `GL Sync (402 chứng từ)` → `Trial Balance Cân Bằng 100%` → `Customer Portal`

---

## Tổng Quan Kịch Bản Demo Thực Chiến

Trong phiên chạy thực tế trên trình duyệt, chúng ta đã thực hiện trọn vẹn luồng nghiệp vụ xuất khẩu đường biển cho khách hàng **Samsung Electronics Vietnam Co., Ltd.** với lô hàng **`2x40HC Electronics Export VNSGN → USLAX (Live Demo)`**, đi qua toàn bộ 13 màn hình nghiệp vụ cốt lõi:

| Bước | Phân hệ | Đường dẫn | Kết quả xác minh thực tế |
| :-: | :--- | :--- | :--- |
| 1 | Executive Dashboard | `/dashboard` | KPIs sống từ DB, pipeline vận hành & bảng lô hàng gần nhất |
| 2 | Customer Inquiry | `/sales/inquiries` | Tạo mới `INQ26-00019` và bấm 1-click **Lập Báo Giá** |
| 3 | Freight Quotations | `/sales/quotations` | Báo giá `QT26-00295` (`1,850.00 USD`) chuyển trạng thái `Draft` → `Accepted` |
| 4 | Sales Order → Job | `/sales/quotations` | 1-click sinh `SO26-00221` và tự động mở Shipment `SH26-002039` |
| 5 | Shipment Workbench | `/operations/shipments` | Lô hàng `SH26-002039` lên đầu bảng + mở Drawer theo dõi 6 mốc hành trình |
| 6 | Sailing Schedules | `/operations/schedules` | 43 lịch tàu/bay (`ONE APUS / 2601E`), hạn Cut-off CY/SI & cảnh báo trễ |
| 7 | Carrier Bookings | `/operations/bookings` | 76 Booking CRO (`BK26-00146`, `BK26-00145`) & theo dõi hạn hạ bãi |
| 8 | House B/L (HBL) | `/docs/hbl` | Bản in chuẩn **BIMCO/FIATA** (`HBL26-000212`, `TELEX RELEASE / SURRENDERED`) |
| 9 | Customs E-Manifest | `/operations/customs-manifest` | 42 hồ sơ VNACCS/EDIFACT (`MNF26-00044`, mã `NSW-VN-2026-361500 ĐÃ DUYỆT`) |
| 10 | Customer Invoices | `/billing/invoices` | 180 hóa đơn VAT AR (`INV26-000181`, `INV26-000180`) |
| 11 | Job Closing & P&L | `/operations/job-closing` | Lô hàng `SH26-002039` xuất hiện sẵn sàng đóng sổ 2 bước |
| 12 | General Ledger (GL) | `/accounting/general-ledger` | Đồng bộ tự động **402 chứng từ** → 436 bút toán `JE26-`, **S06-DN cân bằng 100%** |
| 13 | Financial Statements | `/accounting/financial-statements` | BCTC `B02-DN` (LNST `244.574.064 VND`) & `B01-DN` (`3.297.568.730 VND` cân đối) |
| 14 | Customer Portal | `/portal` | Lô hàng `SH26-002039` hiển thị tức thì cho khách hàng *Samsung Vietnam* |

---

## Chi Tiết Từng Bước Kèm Hình Ảnh Thực Tế

### Bước 1 — Màn Hình Tổng Quan Điều Hành (`/dashboard`)
Ban Giám Đốc và Quản lý vận hành theo dõi toàn cảnh hoạt động: tổng số lô hàng đang chạy, sản lượng vận chuyển, doanh thu, biên lợi nhuận gộp và thanh tiến độ các mốc vận hành.

![Bước 1: Executive Dashboard](demo_screenshots/demo_01_dashboard.png)

---

### Bước 2 — Tiếp Nhận Yêu Cầu Báo Giá (`/sales/inquiries`)
Bộ phận Sales tạo yêu cầu báo giá trực tiếp cho **Samsung Electronics Vietnam Co., Ltd.** (`OCEAN / OUTBOUND`, `"2x40HC Electronics Export VNSGN -> USLAX (Live Demo)"`, ETD `10/12/2026`). Hệ thống cấp số tự động **`INQ26-00019`** và cho phép bấm **"Lập Báo Giá (Quote)"** để đẩy thẳng sang màn hình Báo giá.

![Bước 2: Tạo mới Customer Inquiry INQ26-00019](demo_screenshots/demo_02_inquiry_created.png)

---

### Bước 3 — Quản Lý Báo Giá Vận Tải (`/sales/quotations`)
Yêu cầu `INQ26-00019` tự động chuyển thành Báo giá **`QT26-00295`** với giá trị `1,850.00 USD` ở trạng thái nháp (`Draft`), sẵn sàng gửi khách hàng và chốt đơn.

![Bước 3: Báo giá QT26-00295 được sinh từ Inquiry](demo_screenshots/demo_03_quotations.png)

---

### Bước 4 — Chốt Báo Giá → Sales Order → Lô Hàng 1-Click (`/sales/quotations`)
Sau khi bấm **Accept & Create Sales Order** và **Convert to Job**, hệ thống tự động tạo chuỗi liên kết khép kín:
- **Quotation:** `QT26-00295` (`Accepted`)
- **Sales Order:** `SO26-00221`
- **Shipment Job:** `SH26-002039`

![Bước 4: Chuyển đổi QT26-00295 thành SO26-00221 và SH26-002039](demo_screenshots/demo_04_quotation_converted.png)

---

### Bước 5 — Bàn Làm Việc Điều Hành Lô Hàng (`/operations/shipments`)
Chuyển sang phân hệ Operations, lô hàng **`SH26-002039`** hiển thị ngay đầu danh sách. Mở ngăn kéo điều hành (Operations Drawer) để cập nhật chặng vận tải (Legs), chi tiết kiện hàng/container (Cargo) và đẩy tiến độ 6 mốc hành trình.

![Bước 5: Shipment Workbench và Milestone Drawer của SH26-002039](demo_screenshots/demo_05_shipment_workbench.png)

---

### Bước 6 — Lịch Tàu Biển, Chuyến Bay & Cảnh Báo Trễ (`/operations/schedules`)
Điều hành kiểm tra lịch tàu tuyến `VNSGN → USLAX` (`SCH26-00001` — tàu `ONE APUS`, chuyến `2601E`, `CY Cut-off`, `SI Cut-off`) cũng như các chuyến tàu đang có cảnh báo trễ (`Trễ 1 ngày` / `Trễ 3 ngày`) để chủ động thông báo khách hàng.

![Bước 6: Ma trận Lịch tàu & Cut-off](demo_screenshots/demo_06_carrier_schedules.png)

---

### Bước 7 — Đặt Chỗ Hãng Tàu & Xác Nhận CRO (`/operations/bookings`)
Quản lý toàn bộ 76 Booking hãng tàu (`BK26-00146`, `BK26-00145`, `BK26-00144`), theo dõi hạn nộp SI/VGM/CY, depot cấp vỏ rỗng và phát hành phiếu xác nhận chỗ (CRO).

![Bước 7: Quản lý Carrier Bookings / CRO](demo_screenshots/demo_07_carrier_bookings.png)

---

### Bước 8 — Phát Hành House Bill of Lading & Bản In Chuẩn BIMCO/FIATA (`/docs/hbl`)
Bộ phận Chứng từ phát hành House B/L và xem trước bản in chuẩn quốc tế **BIMCO/FIATA** (ví dụ `HBL26-000212`, tàu `EVER GENIUS 0555-012W`, container `ONEU1234567`, dấu đóng `TELEX RELEASE / SURRENDERED`).

![Bước 8: Bản in House B/L chuẩn BIMCO/FIATA](demo_screenshots/demo_08_hbl_documentation.png)

---

### Bước 9 — Khai Báo Hải Quan Điện Tử VNACCS / EDIFACT (`/operations/customs-manifest`)
Kiểm soát 42 bộ hồ sơ E-Manifest (`MNF26-00045`, `MNF26-00044` với mã tiếp nhận Hải quan Một cửa Quốc gia `NSW-VN-2026-361500 ĐÃ DUYỆT`), cho phép tải file `VNACCS XML` và `EDIFACT CUSCAR`.

![Bước 9: Khai báo Hải quan E-Manifest VNACCS/EDIFACT](demo_screenshots/demo_09_customs_emanifest.png)

---

### Bước 10 — Xuất Hóa Đơn GTGT Khách Hàng (`/billing/invoices`)
Bộ phận Kế toán tổng hợp các dòng phí doanh thu (AR) đã duyệt để phát hành Hóa đơn GTGT (`INV26-000181`, `INV26-000180`), ghi nhận thanh toán và in mẫu Hóa đơn GTGT vận tải.

![Bước 10: Quản lý Hóa đơn khách hàng AR](demo_screenshots/demo_10_customer_invoices.png)

---

### Bước 11 — Đóng Sổ Lô Hàng 2 Bước & Quyết Toán P&L (`/operations/job-closing`)
Lô hàng mới tạo **`SH26-002039`** hiện diện sẵn sàng trong quy trình khóa sổ 2 bước: **Operational Close** (khóa vận hành) và **Financial Close** (kiểm soát cước chưa xuất hóa đơn, khóa lợi nhuận gộp & in Bản Quyết Toán Lô Hàng).

![Bước 11: Màn hình Job Closing & Quyết toán P&L](demo_screenshots/demo_11_job_closing.png)

---

### Bước 12 — Kế Toán Tổng Hợp & Tự Động Ghi Sổ Cái VAS TT200 (`/accounting/general-ledger`)
Bấm nút **"Đồng Bộ AR/AP Vào Sổ Cái"**, hệ thống lập tức hạch toán tự động **402 chứng từ** (Hóa đơn AR/AP & Phiếu thu/chi) thành bút toán kép `JE26-` (tổng cộng **436 bút toán** đã ghi sổ, trạng thái **Cân Bằng Chuẩn VAS TT200**).

![Bước 12: Sổ Nhật Ký Chung sau khi đồng bộ tự động 402 chứng từ](demo_screenshots/demo_12_general_ledger.png)

---

### Bước 13 — Bảng Cân Đối Số Phát Sinh Tài Khoản Mẫu S06-DN (`/accounting/general-ledger`)
Chuyển sang Tab **Bảng Cân Đối Số Phát Sinh (Trial Balance)** kiểm chứng đối chiếu số học tuyệt đối:
- **Tổng Phát Sinh Nợ:** `4.379.066.630 VND` === **Tổng Phát Sinh Có:** `4.379.066.630 VND`
- **Tổng Số Dư Cuối Nợ:** `3.670.474.950 VND` === **Tổng Số Dư Cuối Có:** `3.670.474.950 VND` (**CÂN BẰNG 100%**)

![Bước 13: Bảng Cân Đối Số Phát Sinh Mẫu S06-DN](demo_screenshots/demo_13_trial_balance.png)

---

### Bước 14 — Báo Cáo Tài Chính Chuẩn Thông Tư 200: B02-DN & B01-DN (`/accounting/financial-statements`)
Số liệu từ Sổ Cái tự động lên thẳng Báo cáo Kết quả Kinh doanh (`B02-DN`) và Bảng Cân Đối Kế Toán (`B01-DN`):
- **Doanh thu Logistics (`TK 5113`):** `602.276.380 VND`
- **Giá vốn hãng tàu (`TK 632`):** `272.058.800 VND` → **Lợi nhuận gộp:** `330.217.580 VND` (`54.83%`)
- **Lợi nhuận sau thuế TNDN (sau 20% CIT):** **`244.574.064 VND`** (`40.61%` Net Margin)
- **Tổng Tài Sản (`B01-DN`):** **`3.297.568.730 VND`** (**Cân Đối 100%**)

![Bước 14: Báo Cáo Tài Chính B02-DN & B01-DN](demo_screenshots/demo_14_financial_statements.png)

---

### Bước 15 — Cổng Tự Phục Vụ Khách Hàng 24/7 (`/portal`)
Khách hàng **Samsung Vietnam** mở Cổng tự phục vụ sẽ nhìn thấy ngay lập tức lô hàng **`SH26-002039`** vừa tạo ở Bước 4, kèm tủ chứng từ điện tử (HBL, A/N, D/O), sao kê công nợ và form đặt yêu cầu mới.

![Bước 15: Customer Self-Service Portal hiển thị lô hàng SH26-002039](demo_screenshots/demo_15_customer_portal.png)

---

## Các Điểm Nhỏ Phát Hiện Qua Demo Thực Tế (UX Polish Checklist)

Phiên chạy thực tế trên trình duyệt đã xác nhận **0 lỗi 500 / 0 lỗi crash**, đồng thời 5 điểm tinh chỉnh hiển thị & trải nghiệm phát hiện trong quá trình demo đã được **xử lý dứt điểm 100%** (xác minh bằng 169 Pest tests / 1,142 assertions & `npm run build` sạch):
- [x] **1. Nút CTA sidebar trái:** Đã bổ sung `"sidebar.widget.newShipment": "New Shipment"` trong `lang/en.json`.
- [x] **2. Tiêu đề trang bị double-escape (`&amp;`):** Đã khai báo props `$pageTitle` và `$category` trực tiếp trên constructor của `App\View\Components\common\PageBreadcrumb` để không bị escape 2 lần (`Customer Invoices & Billing (AR)`).
- [x] **3. Chuẩn hóa quy đổi tiền tệ VND cho KPI:** Đã quy đổi thống nhất về đồng tiền hạch toán `VND (₫)` theo tỷ giá chứng từ trên `/dashboard`, `/billing/invoices` và `/operations/job-closing` (không cộng gộp nguyên tệ VND và USD).
- [x] **4. Sửa trường dữ liệu thiếu & dấu ngoặc rỗng `()` trên Bookings & Portal:** Đã dùng đúng cột `display_name`/`legal_name`, `code`/`name`, `partner_code`, ẩn dấu ngoặc khi trống và thay nhãn dự phòng rõ nghĩa (`Chưa chỉ định hãng tàu`, `Chưa cập nhật cảng`, `Chưa gán tàu`).
- [x] **5. Bổ sung chọn Cảng đi (`POL`) / Cảng đến (`POD`) trong Modal Inquiry:** Đã thêm 2 dropdown chọn `POL`/`POD` ở Modal tạo Inquiry nhanh, hiển thị tuyến trên danh sách và truyền thẳng `inquiry_id`, `origin_location_id`, `destination_location_id` sang Quotation khi Convert 1-click.
