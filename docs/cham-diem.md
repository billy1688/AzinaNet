# AzinaNet — Chuẩn chấm điểm ổn định

Điểm ổn định (0–100) của một lượt đo được cấu thành từ các **tiêu chí độc lập**: mỗi tiêu chí là 1 class cài interface `ChamDiemPhan` (`app/Services/AzinaNet/ChamDiem/`), khai báo trong registry `azinanet.cham_diem` ở `config/azinanet.php` kèm điểm tối đa của nó. Class điều phối `PhanTichOnDinh` chỉ lặp registry, cộng điểm và chuẩn hoá — **không chứa công thức của bất kỳ tiêu chí nào**.

## Cách tính tổng

- Chỉ các tiêu chí **áp dụng** (đủ dữ liệu) mới vào mẫu số: `điểm = tổng điểm đạt / tổng điểm tối đa của tiêu chí áp dụng × 100`, làm tròn 1 chữ số thập phân.
- Tiêu chí **thiếu dữ liệu** (ví dụ không có `dns_ms`) trả trạng thái "không áp dụng", bị loại khỏi mẫu số — không trừ điểm oan, và được ghi rõ trong chi tiết chấm (bảng `diem_thanh_phan` + trang chi tiết lượt đo).
- Một tiêu chí ném lỗi: ghi log `[CHAM-DIEM] ... loi cham`, lưu thành phần ghi nhận lỗi, các tiêu chí khác chấm tiếp bình thường.
- Thêm/bớt tiêu chí = thêm class mới + thêm/bớt 1 dòng trong registry, không sửa class điều phối.

## Bảng tiêu chí v1 (tổng tối đa 100 khi đủ dữ liệu)

| Tiêu chí (class) | Điểm tối đa | Cách trừ |
|---|---|---|
| Ping trung bình (`ChamDiemPing`) | 20 | ≤20ms không trừ; ≥200ms trừ hết; hệ số trừ = (ping−20)/180 |
| Dao động ping (`ChamDiemDoDaoDongPing`) | 15 | stddev ping của các mẫu; 0 không trừ; ≥50ms trừ hết |
| Jitter (`ChamDiemJitter`) | 15 | ≤5ms không trừ; ≥50ms trừ hết; hệ số trừ = (jitter−5)/45 |
| Mất gói (`ChamDiemMatGoi`) | 20 | 0% không trừ; ≥10% trừ hết; hệ số trừ = tỉ lệ/10 |
| Sóng Wi-Fi (`ChamDiemSong`) | 15 | sóng TB ≥ −50dBm đạt tối đa, ≤ −85dBm bằng 0, giữa nội suy; dao động sóng trừ thêm tối đa 0.3 hệ số |
| Rớt tốc độ (`ChamDiemTocDo`) | 10 | rớt tải xuống đầu→cuối phiên: 0% không trừ, ≥50% trừ hết; chỉ áp dụng khi có đủ 2 số đo |
| DNS (`ChamDiemDNS`) | 5 | ≤20ms không trừ; ≥200ms trừ hết; hệ số trừ = (dns−20)/180 |

Mỗi tiêu chí chấm ghi 1 dòng log `[CHAM-DIEM]` kèm điểm thành phần; dòng tổng điểm nằm gần cuối file log, trước dòng `RESULT:`.
