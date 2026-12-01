# Cargo FMS — Hướng Dẫn Luồng Nghiệp Vụ Toàn Trình Theo Góc Nhìn Người Dùng (End-to-End User Workflow Guide)

> **Phiên bản tài liệu:** 1.0 (Đồng bộ đầy đủ Stages 1 – 23)  
> **Đối tượng sử dụng:** Ban Giám Đốc, Bộ phận Kinh doanh (Sales/Pricing), Điều hành Vận tải (Operations), Chứng từ (Docs), Kho bãi/Vận tải bộ (CFS/Logistics), Kế toán (Billing/Accounting), Quản trị Hệ thống (IT/Security) và Khách hàng (Shipper/Consignee).  
> **Phạm vi:** Hướng dẫn từng bước cách vận hành thực tế một lô hàng từ lúc nhận yêu cầu báo giá cho tới khi giao hàng, quyết toán P&L, ghi sổ cái kế toán (VAS TT200) và lập Báo cáo tài chính.

---

## 1. Các Vai Trò Người Dùng Trong Hệ Thống (User Personas & RBAC)

Hệ thống phân quyền theo mô hình **Spatie RBAC đa chi nhánh** (cấu hình tại `/system/users`), chia thành 5 vai trò nội bộ chính và 1 cổng tự phục vụ cho khách hàng:

| Vai trò (Role) | Trách nhiệm chính hằng ngày | Các màn hình làm việc trọng tâm |
| :--- | :--- | :--- |
| **Sales Executive** *(Kinh doanh / Pricing)* | Nhận yêu cầu giá, quản lý khách hàng, tra biểu cước, lập báo giá, chốt Sales Order, theo dõi hạn mức tín dụng. | `/master/partners`, `/sales/inquiries`, `/sales/tariffs`, `/sales/quotations`, `/sales/orders`, `/master/credit-profiles` |
| **Operations Manager / Staff** *(Điều hành / Hiện trường)* | Nhận bàn giao Job, tra lịch tàu, đặt booking hãng tàu, điều xe trucking, quản lý kho CFS, theo dõi container DEM/DET, đóng sổ vận hành. | `/operations/shipments`, `/operations/schedules`, `/operations/bookings`, `/operations/ocean-import`, `/operations/air-freight`, `/warehouse/cfs`, `/logistics/transport-orders`, `/operations/job-closing` |
| **Documentation Specialist** *(Chứng từ / Hải quan)* | Phát hành House B/L (HBL/HAWB), Master B/L (MBL/MAWB), khai E-Manifest Hải quan VNACCS/EDIFACT, gửi Giấy báo hàng đến (A/N) & Lệnh giao hàng (D/O / e-DO). | `/docs/hbl`, `/docs/mbl`, `/operations/customs-manifest`, `/docs/arrival-notices`, `/docs/delivery-orders` |
| **Accountant** *(Kế toán AR/AP & Kế toán Tổng hợp)* | Nhập & duyệt chi phí/doanh thu lô hàng, xuất hóa đơn VAT, phát hành Debit/Credit Note đại lý, đối soát hóa đơn hãng tàu (3-way match), lập phiếu thu/chi UNC, ghi sổ cái GL, lập BCTC & thuế GTGT, đối chiếu ngân hàng. | `/billing/charges`, `/billing/invoices`, `/billing/debit-notes`, `/billing/credit-notes`, `/accounting/payables`, `/accounting/payments`, `/accounting/general-ledger`, `/accounting/financial-statements` |
| **Super Admin / Ban Giám Đốc** *(Quản trị & Điều hành)* | Xem tổng quan KPI & BI Analytics, phê duyệt các yêu cầu vượt hạn mức (giảm giá báo giá, giải ngân AP lớn, mở khóa sổ job), quản trị người dùng, phân quyền RBAC & kiểm toán hệ thống. | `/dashboard`, `/analytics`, `/system/users`, `/system/branches`, `/system/sequences`, `/master/exchange-rates` |
| **Khách hàng** *(Shipper / Consignee)* | Tra cứu hành trình container/chuyến bay 24/7, tải chứng từ điện tử (B/L, A/N, D/O), xem công nợ (SOA) và gửi yêu cầu báo giá trực tuyến. | `/portal`, `/operations/tracking` |

---

## 2. Sơ Đồ Luồng Nghiệp Vụ Tổng Thể (End-to-End Lifecycle)

```mermaid
flowchart TD
    S0["Bước 0: Thiết lập Master Data\n(Đối tác, Cảng, Mã phí, Tỷ giá, Biểu cước)"]
    S1["Bước 1: Sales & CRM\nInquiry (INQ26-) -> Auto-Rating -> Quotation (QT26-)"]
    S2["Bước 2: Chốt Đơn & Mở Job\nSales Order (SO26-) -> Shipment Job (SH26-)"]
    S3["Bước 3: Lịch Tàu & Đặt Chỗ\nSailing Schedule (SCH26-) -> Carrier Booking / CRO (BK26-)"]
    S4["Bước 4: Kho CFS & Vận Tải Bộ\nCFS Tally (TLY26-) -> Stuffing (STF26-) -> Transport Order (TO26-)"]
    S5["Bước 5: Chứng Từ & Hải Quan\nHBL (HBL26-) / MBL (MBL26-) -> VNACCS E-Manifest (MNF26-)"]
    S6["Bước 6: Hành Trình & Cảnh Báo\nCarrier Webhooks (DCSA/IATA) -> Delay Alerts -> Portal Tracking"]
    S7["Bước 7: Nhập Khẩu & Giao Hàng\nArrival Notice (AN26-) -> e-DO (DO26-) -> DEM/DET & EIR -> e-POD"]
    S8["Bước 8: Tính Cước, Hóa Đơn & Thanh Toán\nAR/AP Charges -> VAT Invoice (INV26-) / AP Bill / Debit-Credit -> Receipt/UNC"]
    S9["Bước 9: Khóa Sổ Job & Kế Toán Tổng Hợp\n2-Step Job Closing -> Auto-Post GL (JE26-) -> BCTC B01/B02-DN & VAT & Bank Recon"]
    S10["Bước 10: Phân Tích BI & Kiểm Toán\nExecutive Dashboard -> Analytics CSV -> Approval Queue & Audit Trail"]

    S0 --> S1
    S1 --> S2
    S2 --> S3
    S3 --> S4
    S4 --> S5
    S5 --> S6
    S6 --> S7
    S7 --> S8
    S8 --> S9
    S9 --> S10
```

---

## 3. Kịch Bản Thực Chiến 1: Luồng Xuất Khẩu Đường Biển FCL / LCL (10 Bước Chi Tiết)

Giả sử khách hàng **Samsung Electronics Vietnam** muốn xuất **2x40HC linh kiện điện tử từ TP.HCM (`VNSGN`) đi Los Angeles (`USLAX`)**. Dưới đây là toàn bộ thao tác thực tế từng bước trên Cargo FMS:

### Bước 0 — Chuẩn Bị Dữ Liệu Nền Tảng *(Admin / Pricing / Kế toán)*
Trước khi chạy đơn hàng đầu tiên trong kỳ, bộ phận quản trị kiểm tra nhanh:
1. **Đối tác (`/master/partners`):** Đảm bảo Khách hàng (`CUSTOMER`/`SHIPPER`), Hãng tàu (`CARRIER` như ONE, Maersk), Đại lý nước ngoài (`AGENT`) và Nhà xe (`VENDOR`) đã có trong danh bạ kèm Mã số thuế và liên hệ.
2. **Hạn mức tín dụng & Sales phụ trách (`/master/credit-profiles`, `/master/sales-assignments`):** Cấp hạn mức công nợ (ví dụ 1.5 tỷ VND, NET30) và gán Sales phụ trách chính.
3. **Danh mục Cảng, Mã phí & Tỷ giá (`/master/ports-airports`, `/master/charge-codes`, `/master/exchange-rates`):** Cập nhật tỷ giá thương mại USD/VND trong ngày (ví dụ nguồn `VCB` = `25,450 VND`).
4. **Biểu cước & Phụ phí (`/sales/tariffs`):** Thiết lập bảng giá cước Buying (giá vốn hãng tàu) và Selling (giá bán theo tuyến `VNSGN → USLAX`, size `20GP`/`40GP`/`40HC`) kèm quy tắc phụ phí bắt buộc (`THC`, `BAF`, `LSS`, `B/L Fee`).

---

### Bước 1 — Tiếp Nhận Yêu Cầu & Lập Báo Giá *(Sales Executive)*
1. **Ghi nhận Inquiry (`/sales/inquiries`):**
   - Sales bấm **"+ Tạo Inquiry Mới"**, chọn khách hàng, phương thức `OCEAN`, hướng `OUTBOUND`, ngày dự kiến xuất và mô tả `2x40HC đi USLAX`.
   - Hệ thống cấp mã tự động **`INQ26-xxxxx`**. *(Hoặc khách hàng tự gửi yêu cầu từ Cổng `/portal`)*.
2. **Tra cước tự động (`/sales/tariffs` → Tab Auto-Rating Simulator):**
   - Sales chọn tuyến `VNSGN → USLAX`, loại `40HC`, số lượng `2` container → Hệ thống tự động cộng Cước biển cơ bản + các phụ phí địa phương bắt buộc (`THC`, `BAF`, `LSS`) ra tổng giá tham chiếu và biên lợi nhuận dự kiến.
3. **Lập Báo giá chính thức (`/sales/quotations` hoặc bấm "Lập Báo Giá" ngay trên Inquiry):**
   - Tạo Báo giá **`QT26-xxxxx`** với các dòng cước đa tiền tệ (USD/VND), ngày hiệu lực, thuế suất VAT (0% cho cước quốc tế, 8%/10% cho phí nội địa).
   - Có thể tạo nhiều phiên bản điều chỉnh (**Revisions**) và gửi khách hàng.
4. **Trình duyệt nếu giảm giá vượt khung (`/system/users` → Tab Hàng Đợi Phê Duyệt):**
   - Nếu chiết khấu sâu hơn ngưỡng cho phép, Sales tạo yêu cầu phê duyệt **`APR26-xxxxx`** loại `QUOTATION_DISCOUNT` → Ban Giám Đốc bấm **Phê Duyệt** (ghi nhận log kiểm toán `CRITICAL`).

---

### Bước 2 — Chốt Đơn Hàng & Mở Lô Hàng Vận Hành *(Sales → Operations)*
1. **Chốt Sales Order (`/sales/quotations` → `/sales/orders`):**
   - Khi khách hàng đồng ý báo giá, Sales bấm **Accept Quotation** (hoặc **Quick Convert 1-Click**).
   - Hệ thống sinh **Sales Order (`SO26-xxxxx`)** khóa cứng giá và điều khoản đã chốt.
2. **Bàn giao sang Operations (`/sales/orders` → `/operations/shipments`):**
   - Bấm **"Tạo Lô Hàng (Convert)"** trên Sales Order (hoặc tạo trực tiếp tại `/operations/shipments`).
   - Hệ thống khởi tạo **Shipment Job (`SH26-xxxxxx`)**, tự động copy thông tin Shipper/Consignee/Route từ báo giá, gán trạng thái `ACTIVE` và ghi nhận mốc thời gian đầu tiên trên Timeline.

---

### Bước 3 — Tra Lịch Tàu & Đặt Chỗ Hãng Tàu *(Operations)*
1. **Kiểm tra Lịch tàu & Cut-off (`/operations/schedules`):**
   - OPS xem Tab **Ma Trận Lịch Trình** hoặc **Lịch Khởi Hành 14 Ngày (Calendar)** để chọn chuyến tàu phù hợp (ví dụ `ONE APUS / 2601E`, ETD, ETA, `SI Cut-off`, `VGM Cut-off`, `CY Cut-off`).
   - Có thể bấm **In Lịch Tàu** để gửi khách hàng bản *Official Carrier Sailing Schedule & Cut-Off Advice*.
2. **Đặt chỗ & Xác nhận Booking CRO (`/operations/bookings`):**
   - Tạo Booking **`BK26-xxxxx`** liên kết tới lô hàng `SH26-xxxxxx`, chỉ định hãng tàu, số lượng container (`2x40HC`), depot lấy vỏ rỗng và cảng hạ bãi hàng xuất (`TCIT` / `Cát Lái`).
   - Khi hãng tàu duyệt chỗ, OPS nhập số tham chiếu hãng tàu (Carrier Booking Ref) và bấm **Confirm Booking** → Hệ thống tự động cập nhật mốc `BOOKING_CONFIRMED` lên lô hàng và cho phép in **Shipping Order / CRO**.

---

### Bước 4 — Điều Xe Vận Tải Bộ & Đóng Hàng Kho CFS *(Logistics / Warehouse)*
- **Trường hợp hàng nguyên Container (FCL) — Điều xe Trucking (`/logistics/transport-orders`):**
  1. Tạo **Transport Order (`TO26-xxxxx`)** gắn với lô hàng `SH26-xxxxxx`, chọn nhà xe vận tải, tuyến kho khách hàng → cảng hạ bãi.
  2. Gán tài xế & biển số xe, bấm **Dispatch** (chuyển trạng thái `DISPATCHED`, in **Lệnh Điều Xe**).
  3. Khi xe kéo container hạ bãi cảng thành công, cập nhật **Complete POD** → Hệ thống cấp mã `e-POD` và ghi nhận mốc `POD_RECEIVED`.
- **Trường hợp hàng lẻ gom chung (LCL) — Kho CFS (`/warehouse/cfs`):**
  1. Khi hàng lẻ về kho CFS Cát Lái, thủ kho tạo **Phiếu Kiểm Đếm Nhập Kho (`TLY26-xxxxx`)**, nhập số kiện thực nhận, số khối CBM, trọng lượng, tình trạng hư hỏng/thiếu hụt và in **Phiếu Kiểm Đếm (Tally Sheet)**.
  2. Bấm **Assign Location** xếp hàng vào đúng kệ/ô kho (`Zone A`, `Zone B`, `Cool Zone`, `Hazmat`).
  3. Tạo **Kế Hoạch Đóng Ghép Container (`STF26-xxxxx`)**, chọn nhiều phiếu Tally LCL đóng chung vào 1 container xuất khẩu, bấm **Complete Stuffing** ghi số Seal chì và in **Biên Bản Đóng Ghép & Niêm Phong Container**.

---

### Bước 5 — Phát Hành Vận Đơn & Khai Báo Hải Quan Điện Tử *(Documentation)*
1. **Phát hành House Bill of Lading (`/docs/hbl`):**
   - Tạo nháp **HBL (`HBL26-xxxxxx`)** từ lô hàng, rà soát thông tin Shipper, Consignee, Notify Party, số container/seal, mô tả hàng hóa.
   - Gửi khách hàng kiểm tra (hỗ trợ tạo Revision bất biến nếu khách sửa chi tiết).
   - Duyệt phát hành chính thức (**Issue HBL**), hỗ trợ **Telex Release / Surrendered**, và in **Vận đơn chuẩn BIMCO/FIATA**.
2. **Quản lý Master B/L & Manifest Gom Hàng (`/docs/mbl`):**
   - Tạo **MBL (`MBL26-xxxxxx`)**, liên kết các HBL con (nếu là lô Consol), xác nhận số MBL chính thức từ hãng tàu và in **Ocean Master B/L & Consolidation Manifest**.
3. **Khai báo Hải quan E-Manifest (`/operations/customs-manifest`):**
   - Tạo bản khai **`MNF26-xxxxx`** từ lô hàng, hệ thống tự chạy **Validation Checklist** kiểm tra đủ trường bắt buộc (tàu/chuyến, UN/LOCODE, số MBL, container, trọng lượng).
   - Xuất file **VNACCS XML** (Cổng thông tin Một cửa Quốc gia NSW) hoặc **UN/EDIFACT CUSCAR**.
   - Bấm **Submit to NSW** nhận mã tiếp nhận `NSW-VN-...`, ghi nhận Hải quan chấp thuận thông quan và in **Bản Khai Hàng Hóa Điện Tử E-Manifest**.

---

### Bước 6 — Theo Dõi Hành Trình, Tích Hợp Hãng Tàu & Xử Lý Trễ Chuyến *(Operations & Khách hàng)*
1. **Đồng bộ tự động từ Hãng tàu (`/operations/carrier-integrations`):**
   - Endpoint công khai `POST /api/webhooks/carrier/{carrierCode}` (Maersk, MSC, ONE, CMA CGM, Vietnam Airlines) tự động nhận bản tin chuẩn **DCSA Ocean** hoặc **IATA ONE Record**.
   - Hệ thống tự dò khớp lô hàng theo MBL/Container, tự viết sự kiện (`LOADED`, `DEPARTED`, `DISCHARGED`...) và tự cập nhật trạng thái lô hàng. OPS có thể test bằng công cụ **Event Simulator** tích hợp sẵn.
2. **Cảnh báo Trễ Lịch Tàu (`/operations/schedules` → Tab Delay Alerts):**
   - Khi hãng tàu báo dời lịch ETD/ETA, OPS bấm nút **Báo Cáo Trễ Chuyến** trên lịch tàu.
   - Hệ thống tự tính số giờ/ngày trễ, sinh cảnh báo **`DLY26-xxxxx`**, **tự động cập nhật ETA mới cho toàn bộ lô hàng đi trên chuyến tàu đó** và chèn sự kiện `VESSEL_DELAYED` vào timeline. Bấm **Gửi Thông Báo** để phát tin tới khách hàng.
3. **Tra cứu tập trung (`/operations/tracking` & API `/api/trace/{shipmentNumber}`):**
   - Nhập số Shipment, số Container hoặc số MBL để xem toàn bộ lịch sử sự kiện theo thời gian thực và in **Trace Status Slip**.

---

### Bước 7 — Tính Cước, Xuất Hóa Đơn & Đối Soát Chi Phí *(Billing / Accountant)*
1. **Nhập & Duyệt Bảng Cước AR/AP (`/billing/charges` hoặc trong Shipment Drawer):**
   - Nhập tất cả các dòng **Doanh thu (`RECEIVABLE` - AR)** thu từ khách hàng và **Chi phí (`PAYABLE` - AP)** trả cho hãng tàu, nhà xe, kho CFS.
   - Hệ thống tự quy đổi ngoại tệ sang VND theo tỷ giá, tính thuế GTGT và hiển thị ngay **Lợi nhuận gộp dự kiến (Gross Profit & Margin %)** của từng lô hàng.
   - Duyệt trạng thái dòng phí sang `APPROVED`.
2. **Xuất Hóa Đơn VAT Khách Hàng (`/billing/invoices` hoặc `/accounting/invoices`):**
   - Chọn các dòng AR đã duyệt của khách hàng → bấm **Generate Invoice** tạo hóa đơn **`INV26-xxxxxx`**.
   - In **Hóa Đơn Giá Trị Gia Tăng Vận Tải (Vietnamese VAT Tax Invoice)**.
3. **Đối soát Đại Lý Nước Ngoài (`/billing/debit-notes`, `/billing/credit-notes`):**
   - Nếu là lô hàng hợp tác chia lợi nhuận (Profit Share 50/50) với đại lý nước ngoài, kế toán phát hành **Debit Note (`DN26-xxxxx`)** hoặc **Credit Note (`CN26-xxxxx`)** đa tiền tệ kèm hướng dẫn chuyển khoản quốc tế.
4. **Kiểm Soát Hóa Đơn Hãng Tàu / Nhà Cung Cấp (`/accounting/payables`):**
   - Tạo **Vendor Bill (`BILL26-xxxxx`)** đối chiếu 3 chiều (**3-Way Matching**) với các dòng AP đã duyệt trên lô hàng.
   - Nếu hóa đơn vượt ngưỡng chi, trình duyệt qua hàng đợi **`APR26-xxxxx`** tại `/system/users`, sau đó duyệt giải ngân và in **Đề Nghị Thanh Toán / Payment Request Voucher**.

---

### Bước 8 — Thu Chi Quỹ, Ngân Hàng & Đóng Sổ Lô Hàng 2 Bước *(Accountant & Operations)*
1. **Ghi Nhận Phiếu Thu & Ủy Nhiệm Chi (`/accounting/payments`):**
   - **Thu tiền khách hàng:** Lập **Phiếu Thu / Báo Có Ngân Hàng (`RC26-xxxxx`)**, phân bổ vào một hoặc nhiều hóa đơn `INV26-xxxxxx`. Hệ thống tự động tính **Lãi / Lỗ Chênh Lệch Tỷ Giá (FX Gain/Loss)** nếu tỷ giá lúc thu khác lúc xuất hóa đơn và tự chuyển trạng thái hóa đơn sang `PAID`.
   - **Chi trả nhà cung cấp:** Lập **Phiếu Chi / Ủy Nhiệm Chi (`PAY26-xxxxx`)** phân bổ vào `BILL26-xxxxx` và in **Phiếu Thu / Chi / UNC**.
2. **Đóng Sổ Lô Hàng 2 Bước (`/operations/job-closing`):**
   - **Bước 1 — Đóng Sổ Vận Hành (Operational Close):** Sau khi hàng đã giao xong, OPS khóa toàn bộ thông tin legs/cargo/containers, chuyển lô hàng sang `COMPLETED`.
   - **Bước 2 — Đóng Sổ Tài Chính (Financial Close):** Kế toán chạy kiểm tra tự động các dòng phí chưa xuất hóa đơn (Unbilled Audit). Khi đã đủ doanh thu & chi phí, bấm **Financial Close** khóa vĩnh viễn P&L lô hàng (`CLOSED`) và in **Bản Quyết Toán Lô Hàng (Job Closing P&L Statement)**. *(Nếu cần mở lại, phải có lý do giải trình và phê duyệt).*

---

### Bước 9 — Kế Toán Tổng Hợp (GL), Báo Cáo Tài Chính, Thuế & Ngân Hàng *(Chief Accountant)*
1. **Đồng Bộ Sổ Cái Tự Động (`/accounting/general-ledger`):**
   - Kế toán bấm 1 nút **"Đồng Bộ AR/AP Vào Sổ Cái"** → Hệ thống tự động định khoản kép theo chuẩn **VAS Thông Tư 200** với mã bút toán **`JE26-xxxxx`**:
     - Hóa đơn bán hàng (AR): `Nợ TK 131` / `Có TK 5113` + `Có TK 33311`
     - Hóa đơn hãng tàu (AP): `Nợ TK 632` + `Nợ TK 1331` / `Có TK 331`
     - Phiếu thu / Chi ngân hàng: `Nợ/Có TK 1111, 1121` ↔ `TK 131, 331`
   - Lập thêm bút toán điều chỉnh thủ công (chi phí văn phòng `Nợ 642 / Có 1121`, đánh giá tỷ giá, kết chuyển), hoặc **Đảo Bút Toán (Reversal)** nếu phát hiện sai sót.
   - Xem **Bảng Cân Đối Số Phát Sinh (Mẫu S06-DN)**, click từng tài khoản xem **Sổ Chi Tiết Tài Khoản**, và **Khóa Sổ Kỳ Kế Toán (`LOCKED`/`CLOSED`)** khi hết tháng.
2. **Báo Cáo Tài Chính, Thuế GTGT & Đối Chiếu Ngân Hàng (`/accounting/financial-statements`):**
   - **Tab Kết Quả Kinh Doanh (Mẫu B02-DN):** Xem doanh thu, giá vốn, lợi nhuận gộp, lãi/lỗ tỷ giá, chi phí QLDN, ước tính thuế TNDN 20% và lợi nhuận sau thuế.
   - **Tab Bảng Cân Đối Kế Toán (Mẫu B01-DN):** Kiểm chứng cân đối tự động `Tổng Tài Sản === Tổng Nguồn Vốn` và in trọn bộ **BCTC B01-DN & B02-DN**.
   - **Tab Bảng Kê Thuế GTGT:** Kiểm tra bảng kê hóa đơn Bán ra / Mua vào, vị thế thuế GTGT phải nộp hoặc khấu trừ, bấm **"Xuất Bảng Kê VAT (CSV)"** để mở bằng Excel/HTKK.
   - **Tab Đối Chiếu Sổ Phụ Ngân Hàng:** Nhập sao kê ngân hàng (`VCB-VND-01`, `ACB-USD-01`), bấm **"Tự Động Đối Soát (Auto-Match GL)"** để khớp sao kê với Sổ Cái `TK 1121/1122`, rà soát các dòng chênh lệch (như phí ngân hàng chưa hạch toán).

---

### Bước 10 — Quản Trị Điều Hành, Phân Tích BI & Kiểm Toán *(Ban Giám Đốc / Admin)*
1. **Dashboard Điều Hành (`/dashboard`):** Theo dõi tức thời số lượng lô hàng đang chạy, sản lượng TEU/trọng lượng, doanh thu, biên lợi nhuận và pipeline các mốc vận hành.
2. **Phân Tích BI Chuyên Sâu (`/analytics`):**
   - Lọc theo kỳ, chi nhánh và phương thức vận tải để xem: Top khách hàng sinh lời nhất, Chi phí theo từng hãng tàu, Sản lượng theo tuyến thương mại (Trade Lanes), Tuổi nợ AR/AP (30-60-90+ ngày) và Danh sách ngoại lệ (tàu trễ ETA, container phát sinh phạt DEM/DET, job chờ đóng sổ).
   - Bấm **In Báo Cáo Quản Trị** hoặc **Xuất Excel CSV**.
3. **Kiểm Toán Hệ Thống (`/system/users` → Tab Audit Trail):** Rà soát toàn bộ thao tác nhạy cảm (`WARNING`/`CRITICAL`), xem chi tiết dữ liệu trước/sau (JSON Diff) và in **Báo Cáo Kiểm Toán Hệ Thống**.

---

## 4. Kịch Bản Thực Chiến 2: Luồng Nhập Khẩu Đường Biển (Ocean Import Đặc Thù)

Với hàng nhập khẩu (ví dụ hàng từ Thượng Hải `CNSHA` về cảng Cát Lái `VNSGN`), ngoài các bước tạo Shipment, chứng từ và kế toán tương tự, người dùng thực hiện chuỗi nghiệp vụ nhập khẩu chuyên biệt sau:

1. **Gửi Giấy Báo Hàng Đến — Arrival Notice (`/docs/arrival-notices`):**
   - Trước khi tàu cập cảng, bộ phận Docs tạo **A/N (`AN26-xxxxx`)** ghi rõ tàu/chuyến, ETA, cảng dỡ, kho CFS và bảng kê phí địa phương hàng nhập (D/O, THC, CIC, Cleaning Fee...).
   - Bấm **Dispatch A/N** gửi khách hàng và in mẫu **Giấy Báo Hàng Đến**.
2. **Phát Hành Lệnh Giao Hàng — Delivery Order & e-DO (`/docs/delivery-orders`):**
   - Sau khi khách hàng thanh toán local charges và nộp B/L gốc (hoặc đã có Telex Release), bấm **1-Click Convert A/N → D/O** (hoặc tạo mới **`DO26-xxxxx`**).
   - Bấm **Issue & Release e-DO** → Hệ thống cấp mã **e-DO Release PIN** để nhà xe xuất trình lấy container tại cảng, kèm bản in **Lệnh Giao Hàng Chính Thức**.
3. **Quản Lý Container, Tính Phạt DEM/DET & Trả Vỏ Rỗng (`/operations/ocean-import`):**
   - Khởi tạo danh sách container nhập từ lô hàng, ghi nhận ngày tàu dỡ hàng thực tế (**Discharge ATA**) và số ngày miễn lưu bãi/lưu vỏ (Free Days).
   - Ghi nhận **Gate-Out** (lấy hàng ra khỏi cảng) → Hệ thống tự tính tiền phạt **Demurrage (DEM)** nếu quá hạn lưu bãi.
   - Ghi nhận **Empty Return** (trả vỏ rỗng về depot) → Hệ thống tự tính tiền phạt **Detention (DET)** nếu quá hạn giữ vỏ, kiểm tra tình trạng hư hỏng vỏ và in **Phiếu Giao Nhận Thiết Bị Container (EIR)**.
4. **Kéo Hàng Về Kho Khách & Thu e-POD (`/logistics/transport-orders`):** Điều xe giao hàng và chốt e-POD hoàn tất giao nhận.

---

## 5. Kịch Bản Thực Chiến 3: Luồng Vận Tải Hàng Không (Air Freight Đặc Thù)

Với lô hàng vận chuyển đường hàng không (Air Export / Import):
1. **Tính giá theo nấc cân nặng (`/sales/tariffs`):** Sử dụng biểu cước Air với các nấc `Minimum`, `Normal`, `+45kg`, `+100kg`, `+300kg`, `+500kg` tự động cộng phụ phí nhiên liệu (`FSC`), an ninh (`SSC`) và phí vận đơn (`AWB`).
2. **Tạo lô hàng Air & Tính trọng lượng tính cước IATA (`/operations/air-freight`):**
   - Nhập kích thước kiện hàng (`Dài × Rộng × Cao cm` và số kiện) + Trọng lượng thực tế (`Gross Weight`).
   - Hệ thống tự động tính **Trọng lượng thể tích IATA** theo công thức `(L × W × H / 6000) × Số kiện`, so sánh với Gross Weight để chốt **Chargeable Weight (CW)**.
   - Tiến hành các mốc vận hành hàng không: `AIR_BOOKING_PLACED` → `CARGO_SCREENED` → `TENDERED_TO_AIRLINE` → `FLIGHT_DEPARTED` → `FLIGHT_ARRIVED` → `CARGO_RETRIEVED`.
   - In **IATA Air Cargo Manifest & Flight Slip**, đồng bộ trạng thái chuyến bay tự động qua chuẩn **IATA ONE Record** (`/operations/carrier-integrations`).

---

## 6. Kịch Bản Thực Chiến 4: Trải Nghiệm Khách Hàng Cuối (`/portal`)

Khách hàng (Shipper / Consignee) có thể tự thao tác 24/7 mà không cần gọi điện hay gửi email hỏi nhân viên CS:
1. **Tra cứu lô hàng trực tiếp:** Xem tiến độ tất cả lô hàng đang vận chuyển, ngày ETD/ETA và từng mốc sự kiện mới nhất.
2. **Tủ Chứng Từ Điện Tử (Digital Documents Locker):** Tải và xem trực tiếp House B/L, Arrival Notice và Delivery Order đã phát hành.
3. **Xem Công Nợ (SOA):** Kiểm tra tổng dư nợ hóa đơn chưa thanh toán, hóa đơn đến hạn và in **Sao Kê Công Nợ Khách Hàng (Statement of Account)** (cũng có tại `/operations/tracking`).
4. **Đặt Yêu Cầu Báo Giá Trực Tuyến:** Gửi yêu cầu booking/inquiry mới đẩy thẳng về màn hình làm việc của bộ phận Sales.

---

## 7. Bảng Tổng Hợp Toàn Bộ Mã Số Tự Động & Bản In Chính Thức

Hệ thống bảo đảm cấp số chứng từ liên tục, chống trùng lặp (Row-level Locking) và hỗ trợ bản in chuẩn pháp lý/nghiệp vụ cho toàn bộ 21 loại chứng từ:

| # | Loại chứng từ | Tiền tố (Prefix) | Màn hình tạo | Bản in chính thức đi kèm |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Customer Inquiry | `INQ26-xxxxx` | `/sales/inquiries` | — |
| 2 | Freight Tariff | `TRF26-xxxxx` | `/sales/tariffs` | Bảng Biểu Cước & Phụ Phí Vận Tải |
| 3 | Freight Quotation | `QT26-xxxxx` | `/sales/quotations` | Bảng Báo Giá Vận Chuyển Quốc Tế |
| 4 | Sales Order | `SO26-xxxxx` | `/sales/orders` | — |
| 5 | Shipment Job | `SH26-xxxxxx` | `/operations/shipments` | Air Cargo Manifest / Trace Status Slip / Job P&L |
| 6 | Carrier Schedule | `SCH26-xxxxx` | `/operations/schedules` | Thông Báo Lịch Tàu & Cut-Off Advice |
| 7 | Schedule Delay Alert | `DLY26-xxxxx` | `/operations/schedules` | Cảnh Báo Dời Lịch Tàu |
| 8 | Carrier Booking (CRO) | `BK26-xxxxx` | `/operations/bookings` | Shipping Order / Booking Confirmation (CRO) |
| 9 | CFS Inbound Tally | `TLY26-xxxxx` | `/warehouse/cfs` | Phiếu Kiểm Đếm & Biên Bản Giao Nhận Kho CFS |
| 10 | CFS Stuffing Plan | `STF26-xxxxx` | `/warehouse/cfs` | Biên Bản Đóng Ghép & Niêm Phong Container |
| 11 | Transport Order | `TO26-xxxxx` | `/logistics/transport-orders` | Lệnh Điều Xe & Phiếu Giao Hàng (e-POD) |
| 12 | House B/L (HBL/HAWB) | `HBL26-xxxxxx` | `/docs/hbl` | Vận Đơn Đường Biển / Hàng Không chuẩn BIMCO/FIATA |
| 13 | Master B/L (MBL/MAWB) | `MBL26-xxxxxx` | `/docs/mbl` | Master B/L & Consolidation Cargo Manifest |
| 14 | Customs E-Manifest | `MNF26-xxxxx` | `/operations/customs-manifest` | Bản Khai E-Manifest Hải Quan + File XML/EDIFACT |
| 15 | Arrival Notice (A/N) | `AN26-xxxxx` | `/docs/arrival-notices` | Giấy Báo Hàng Đến (Arrival Notice) |
| 16 | Delivery Order (D/O) | `DO26-xxxxx` | `/docs/delivery-orders` | Lệnh Giao Hàng (Official D/O / e-DO PIN) |
| 17 | Customer VAT Invoice | `INV26-xxxxxx` | `/billing/invoices` | Hóa Đơn GTGT Vận Tải (Vietnamese VAT Tax Invoice) |
| 18 | Agent Debit / Credit Note | `DN26-` / `CN26-` | `/billing/debit-notes` | International Debit / Credit Note (Bank Remittance) |
| 19 | Vendor / Carrier Bill | `BILL26-xxxxx` | `/accounting/payables` | Phiếu Đề Nghị Thanh Toán & Đối Chiếu 3 Chiều |
| 20 | Receipt / Payment UNC | `RC26-` / `PAY26-` | `/accounting/payments` | Phiếu Thu / Phiếu Chi / Ủy Nhiệm Chi (UNC) |
| 21 | General Journal & Approval | `JE26-` / `APR26-` | `/accounting/general-ledger` & `/system/users` | Phiếu Kế Toán (01-PKT), S06-DN, BCTC B01/B02-DN, Audit Report |

---

## 8. Checklist Vận Hành Chuẩn Theo Tần Suất

- **Hằng ngày (Daily):**
  - **Kế toán FX:** Cập nhật tỷ giá USD/EUR/VND đầu ngày tại `/master/exchange-rates`.
  - **Sales:** Xử lý Inquiries mới (`/sales/inquiries`), lập và theo dõi báo giá (`/sales/quotations`).
  - **OPS:** Kiểm tra hạn Cut-off SI/VGM/CY và cảnh báo trễ tàu (`/operations/schedules`), kiểm tra container sắp hết Free Days DEM/DET (`/operations/ocean-import`), theo dõi webhook hãng tàu (`/operations/carrier-integrations`).
  - **Admin / Quản lý:** Duyệt các yêu cầu đang chờ tại Hàng đợi Phê duyệt (`/system/users`).
- **Hằng tuần (Weekly):**
  - **Billing / Kế toán:** Xuất hóa đơn cho toàn bộ cước AR đã duyệt (`/billing/invoices`), đối soát hóa đơn hãng tàu AP (`/accounting/payables`), nhắc nợ khách hàng qua SOA (`/operations/tracking`).
  - **OPS & Kế toán:** Đóng sổ 2 bước các lô hàng đã hoàn tất giao nhận (`/operations/job-closing`).
- **Cuối tháng / Cuối kỳ (Monthly / Period-End):**
  - **Kế toán Tổng hợp:** Chạy **Đồng bộ AR/AP vào Sổ Cái** (`/accounting/general-ledger`), hạch toán chi phí quản lý (`642`), chạy **Đối chiếu Sổ phụ Ngân hàng Auto-Match** (`/accounting/financial-statements`).
  - **Kế toán Thuế:** Kiểm tra & xuất CSV **Bảng Kê Thuế GTGT Mua Vào / Bán Ra** (`/accounting/financial-statements`).
  - **Kế toán Trưởng:** Kiểm tra cân đối **Bảng Cân Đối Số Phát Sinh (S06-DN)** & **BCTC (B01-DN / B02-DN)**, sau đó chuyển kỳ kế toán sang `CLOSED` để khóa sổ.
  - **Ban Giám Đốc:** Xem báo cáo **Executive BI Analytics** (`/analytics`) và **Báo cáo Kiểm toán Hệ thống** (`/system/users`).
