# AzinaNet — App Android (GĐ2)

App điện thoại làm đầu đo di động của AzinaNet: cầm đi từng khu vực/nhà để đo,
chẩn đoán tại máy, lưu lịch sử trên máy và đồng bộ về máy chủ khi có mạng.

- Package: `com.azinanet.app` · minSdk 29 · targetSdk 35 · Kotlin + Jetpack Compose
- Kiến trúc theo lệ registry của dự án: mỗi bộ đo là 1 class cài `CongDoLuong`,
  đăng ký tại `DanhSachBoDo`; chẩn đoán cũng theo registry `ChanDoanPhan` (4 lớp:
  thiết bị đầu cuối · Wi-Fi nhà · nhà mạng · DNS). Quy trình chỉ điều phối.
- Thứ tự chạy bộ đo theo chiều trong → ngoài: thiết bị → modem/Wi-Fi nhà →
  đường truyền nhà mạng → DNS cuối. Màn Đo có ô chọn tốc độ gói cước (nhớ theo
  từng Nhà), gửi kèm `goi_cuoc_mbps` để đối chiếu kết luận nhà mạng.
- **Offline-first**: đo xong lưu trên máy trước (Room, kèm UUID `ma_luot_do_may`
  chống gửi trùng); việc gửi do `DongBoWorker` (WorkManager) tự làm khi có mạng
  **và** tới được máy chủ (kiểm tra `ping-health` trước mỗi đợt, chưa tới được
  thì lùi lại theo backoff), cộng thêm thử gửi khi mở app và nút gửi tay.

## Build

Cần JDK 17+ và Android SDK (platform 35):

```
cd mobile
gradle :app:testDebugUnitTest   # kiểm thử đơn vị (JVM)
gradle :app:assembleDebug       # APK: app/build/outputs/apk/debug/app-debug.apk
```

Trên máy Mint: JDK portable ở `~/tools-portable/jdk-21*`, Gradle ở
`~/tools-portable/gradle-8.9`, SDK ở `~/Android/Sdk` (file `local.properties`
trỏ `sdk.dir`, không commit file này).

## Cài và cấu hình

1. Cài APK lên điện thoại (Android sẽ hỏi cho phép cài từ nguồn ngoài — chấp nhận).
2. Mở app, cấp quyền Vị trí khi được hỏi (Android bắt buộc quyền này mới đọc
   được tên Wi-Fi và quét mạng xung quanh).
3. Vào tab **Cài đặt**: địa chỉ máy chủ mặc định là đường Tailscale của máy chủ
   (`http://100.68.219.11:8764`) để đo ở nhà bạn bè vẫn gửi được; nhập **khóa API**
   (lấy ở file `~/azinanet-api-key.txt` trên máy chủ) rồi bấm **Kiểm tra kết nối**.
4. Về tab **Đo**: ghi tên Nhà + Khu vực, bấm **Đo và kiểm tra**, đứng yên tại chỗ
   khoảng 1–2 phút. Xem thẻ kết luận ở tab Kết quả; lượt đo tự gửi về máy chủ
   khi gửi được, không thì giữ trên máy và tự thử lại khi mở app lần sau.
