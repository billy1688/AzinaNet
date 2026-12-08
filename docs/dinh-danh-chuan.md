# AzinaNet — Định danh chuẩn giao diện

Nguồn chuẩn duy nhất cho mọi chữ hiển thị của AzinaNet. Một khái niệm một tên chuẩn.
Từ/khái niệm chưa có trong bảng này thì không tự đặt — hỏi Billy, anh thống nhất xong mới thêm vào bảng rồi mới dùng.
Các chuỗi hiển thị sống ở `lang/vi/azinanet.php` (bản Anh tương ứng ở `lang/en/azinanet.php`).

| Khái niệm | Tên chuẩn |
|---|---|
| App | AzinaNet |
| Trang chủ module | Tổng quan mạng nhà |
| Xếp hạng theo khu | Xếp hạng khu vực theo độ ổn định |
| Một phiên đo tại 1 khu | Lượt đo |
| Danh sách các lượt | Lịch sử lượt đo |
| Chi tiết 1 lượt | Chi tiết lượt đo |
| Mẫu theo thời gian trong 1 lượt | Mẫu đo theo thời gian |
| Mạng Wi-Fi quét được quanh điểm đo | Mạng hàng xóm quét được |
| Điểm 0–100 của 1 lượt | Điểm ổn định |
| Bảng cấu thành điểm | Chi tiết chấm điểm |
| Gợi ý sinh từ phân tích | Gợi ý |
| Mức gợi ý thấp nhất | Thông tin |
| Mức gợi ý giữa | Cảnh báo |
| Mức gợi ý cao nhất | Nghiêm trọng |
| Thiết bị quét được trong LAN | Thiết bị trong mạng LAN |
| File log của 1 lượt | Log của lượt |
| Lượt chưa có file log | Chưa có log |
| Tiêu chí không đủ dữ liệu để chấm | Không áp dụng |
| Khu vực đo (người đo tự nhập) | Khu vực |
| Form máy chủ tự đo trên web | Đo ngay trên máy chủ |
| Trạng thái lượt đang chạy đo | Đang đo |
| Trạng thái lượt đo xong | Hoàn thành |
| Trạng thái lượt đo bị lỗi | Lỗi |
| Lượt do máy chủ tự đo | Đo trên web |
| Lượt do điện thoại gửi về | Điện thoại |
| Nguồn của lượt đo | Nguồn đo |
| DNS ứng viên để đối chiếu (1.1.1.1) | DNS ứng viên |
| Kết luận của bộ máy chẩn đoán | Kết luận chẩn đoán |
| Lớp nguyên nhân của kết luận | Nguyên nhân |
| Nguyên nhân do chính thiết bị đang đo | Thiết bị đầu cuối |
| Nguyên nhân do Wi-Fi/bộ phát trong nhà | Wi-Fi trong nhà |
| Nguyên nhân do đường truyền nhà mạng | Đường truyền nhà mạng |
| Nguyên nhân do DNS/dịch vụ | DNS / dịch vụ |
| Chưa đủ bằng chứng để kết luận | Chưa rõ nguyên nhân |
| Quận/thành phố nơi đo | Khu vực hành chính |
| Nhà cung cấp đường truyền Internet | Nhà mạng |
| Tốc độ thiết bị thương lượng với bộ phát | Tốc độ liên kết |
| Khối/nút tải app Android trên web | Tải app Android về điện thoại |
| Máy chủ chưa có file app để tải | Chưa có bản app |
| Một hồ sơ nhà gắn với 1 modem | Nhà |
| Địa chỉ của nhà (đường · phường · quận · thành phố) | Địa chỉ |
| Tốc độ gói cước nhà đăng ký với nhà mạng | Gói cước |

Tiêu chí chấm điểm (tên chuẩn): Ping trung bình · Dao động ping · Jitter · Mất gói · Sóng Wi-Fi · Rớt tốc độ trong phiên · DNS.

## Nguyên tắc thiết kế đã chốt (Billy, 08/12/2026)

- **Luồng đo/phân tích/chấm điểm là danh sách đăng ký (registry) các class độc lập theo interface chung** — mỗi class phụ trách đo/phân tích/chấm đúng 1 phần, luồng có thể thêm bớt class, không code chết danh sách bước trong class quy trình/điều phối. Phía máy chủ: `PhanTichPhan` + registry `azinanet.phan_tich`, `ChamDiemPhan` + registry `azinanet.cham_diem` trong `config/azinanet.php`. GĐ2 app điện thoại theo cùng nguyên tắc với interface `CongDoLuong` + registry tương ứng. Đo trên web ở máy chủ đã cài interface này: các bộ đo ở `app/Services/AzinaNet/DoLuong/` (`BoDoPing` · `BoDoWifi` · `BoDoDNS` · `BoDoTocDo` · `BoQuetThietBiLAN`), registry `azinanet.bo_do`, lệnh hệ thống chỉ qua class dùng chung `ChayLenhHeThong`.
- **Chẩn đoán cũng theo registry**: bộ máy chẩn đoán 4 lớp (thiết bị đầu cuối · Wi-Fi trong nhà · nhà mạng · DNS/dịch vụ) gồm các class cài interface `ChanDoanPhan`, registry `azinanet.chan_doan` trong `config/azinanet.php`, class điều phối `QuyTrinhChanDoan` chọn kết luận có độ tin cậy cao nhất làm kết luận chính; câu chữ kết luận/hành động nằm ở khóa `chan_doan` trong file lang. Bộ đo đường truyền `BoDoTraceroute` (tracepath) và endpoint đo tốc độ LAN tự host (`/api/v1/speedtest/*`) phục vụ chẩn đoán vòng trong nhà ở GĐ2.
- **Hồ sơ nhà/modem là nguồn chuẩn của nhà mạng + gói cước + địa chỉ**: mỗi modem có 1 hồ sơ nhà (`Nha`, khóa phía app là `ma_nha_may`), lượt đo gắn `nha_id` và chỉ tham chiếu — trường nhà mạng/gói cước/khu vực hành chính của lượt lấy từ hồ sơ nhà khi payload lượt không có. Tổng hợp đường truyền theo khu vực dùng phường/quận của hồ sơ nhà làm khóa.
- **Log cũng theo module**: một class dùng chung duy nhất chạm file log (`GhiLogLuotDo`), chuẩn ở `docs/chuan-log.md`.
- **Chấm điểm minh bạch**: công thức và trọng số ở `docs/cham-diem.md`, chi tiết từng tiêu chí hiện trên trang chi tiết lượt đo.
- Giao diện chỉ làm giao diện — không seed dữ liệu nghiệp vụ mẫu; tên khu do người đo tự nhập khi đo.
