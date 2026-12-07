# AzinaNet — Chuẩn log (áp chuẩn log nhà chốt 06/12/2026 ở AzinaStudio)

## Nguyên tắc module

- **Một class dùng chung duy nhất chạm vào file log lượt đo: `GhiLogLuotDo`** (`app/Services/AzinaNet/`), với các phương thức `ghiBuoc(tag, noiDung)`, `ghiKetQua(...)`, `ghiNhanLoi(...)`, `doc(id)`.
- Mọi class phân tích / quy trình **không tự mở file log**, chỉ báo bước qua `GhiLogLuotDo`. Thêm/bớt class đo/phân tích thì phần log tự theo qua interface chung, không sửa class log.

## Format

- **Một lượt đo đúng một file log**: `storage/logs/azinanet/<id-luot-do>.log`, sinh khi server nhận xong 1 lượt (gồm bước nhận, chấm điểm, từng phân tích, gợi ý đã sinh).
- Thẻ luồng chỉ ở dòng bước, mỗi phần một thẻ: `[NHAN]` `[CHAM-DIEM]` `[PHAN-TICH]` `[GOI-Y]` `[LAN]`.
- Dòng phán quyết để **cuối file** và phán quyết lên đầu dòng: `RESULT: SUCCESS — ...` hoặc `RESULT: FAIL — <lý do>`.
  - FAIL khi nhận dữ liệu lỗi validation: chưa có lượt đo nên ghi vào `storage/logs/azinanet/nhan-loi.log` theo cùng format.
  - FAIL khi quy trình nhận chết giữa chừng: file log của lượt vẫn ghi tới bước chết + `RESULT: FAIL`.
- Dòng nào không cho biết thêm điều mới thì **không ghi** (cấm log trùng/lặp/rác).
- Ngôn ngữ trong log giữ nguyên văn kỹ thuật (số đo, tên phần), không dịch vòng vo.

## Ví dụ một file log đạt chuẩn

```text
[NHAN] ten_khu=Phong khach ssid=VangTrang mau_do=30 mang_hang_xom=6 thiet_bi_lan=4
[LAN] cap_nhat 4 thiet_bi
[CHAM-DIEM] ping: 20/20
[CHAM-DIEM] mat_goi: 18/20 — mat_goi=4.0%
[CHAM-DIEM] dns: khong ap dung
[CHAM-DIEM] tong: 91.2/100
[GOI-Y] kenh_nghen: Có 2 mạng hàng xóm đang dùng cùng kênh 5 với sóng mạnh...
RESULT: SUCCESS — diem_on_dinh=91.2 goi_y=1
```

## Áp cho GĐ2 (app điện thoại)

App điện thoại dùng đúng cùng chuẩn: **một phiên đo = một file log**, cùng bộ thẻ và cùng format dòng `RESULT:` — để log hai phía ghép lại đọc như một luồng.
