# Chuẩn kiến trúc — <TÊN APP> (BẢN MẪU — bộ chuẩn nhà)

> File mẫu thuộc **Bộ chuẩn nhà**. Chuẩn tổng quát: `CHUAN-XAY-UNG-DUNG.md`. File này ghi phần kiến trúc áp cho app cụ thể + các quyết định riêng.

## Kiến trúc gốc
**Lục giác (Ports & Adapters) + lõi Use Case của Clean Architecture.** Lõi (thực thể + use case) là người điều hành; adapter cắm vào qua cổng (port/interface); phụ thuộc chỉ hướng vào trong. MVC chỉ là tổ chức của vỏ web — lõi nằm ngoài MVC, thư mục `core/` riêng.

## Cây thư mục đích (theo starter)
```
core/          # lõi: entities · usecases · ports
web/           # vỏ web (MVC): models · controllers · views
adapters/      # cài đặt các cổng: hãng ngoài · kho dữ liệu · công cụ
infrastructure/# hạ tầng thuần: log · khóa · tiện ích hệ thống
tests/
```
Mỗi class một file trùng tên. Điểm nối dây là nơi duy nhất biết adapter cụ thể nào đang dùng.

## Các khối bắt buộc có từ giai đoạn 1
1. **Lõi nghiệp vụ** — thực thể + use case của app: <liệt kê khi phân class>
2. **Backend cấu hình** — hướng dẫn/quy tắc/luồng/cài đặt lưu DB có phiên bản: mô hình bảng phiên bản (bất biến) + con trỏ hiệu lực; kích hoạt là use case riêng qua cổng duyệt, ghi danh tính, xóa cache chủ động khi kích hoạt.
3. **Log 4 lớp** — kết quả nghiệp vụ · hệ thống · thao tác (một class dùng chung, append-only) · hồ sơ log theo từng đối tượng chính (+ so sánh hai lượt).
4. **Sức khỏe của app** — dùng package health sẵn có của hệ Laravel khi hợp (chỉ viết phần package không có): 1 registry, mỗi check 1 class có key ổn định + nhịp riêng, scheduler tick đều; trang Sức khỏe + huy hiệu ở menu.
5. **Thông báo** — sự cố đi qua kênh đã chốt ở cổng B6; hàng đợi thông báo nằm trong app.
6. **Sao lưu** — database của chính app có lịch sao lưu + đầu đo «bản sao lưu gần nhất» trong trang Sức khỏe.
7. **Phân quyền** — mỗi module 4 quyền (xem/tạo/sửa/xóa) theo khung của starter.

## Hàng rào khóa ở tầng code
<Liệt kê các bất biến của app — những điều không cấu hình/prompt nào tắt được. Nguyên tắc: chặn hành động nguy hiểm ở code, không ở prompt hay cấu hình.>

## Bài học repo đã áp
<Ghi sau vòng học repo của app: mẫu chính theo ai · phần bê về · phần không bê và vì sao · rủi ro số 1 của loại app này và adapter nào là cửa duy nhất chạm vào nó.>

## Quyết định riêng của app (lệch chuẩn nhà phải ghi lý do)
<Để trống khi chưa có. Mỗi dòng: quyết định · ngày · lý do.>
