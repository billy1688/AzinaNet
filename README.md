# AzinaNet

Khuôn tạo dự án Laravel mới, chỉ chứa nền tảng dùng chung: tài khoản, phân quyền, giao diện và công cụ kiểm tra. Không chứa nghiệp vụ của Azinalogi, HTVH hay dự án khác.

## Nền tảng

- Laravel 13, Livewire 4, Blade, Bootstrap 5.3.8, Vite 8. Bootstrap là framework CSS duy nhất.
- Chốt nhánh PHP 8.4: từ 8.4.1 đến dưới 8.5. Composer giải quyết dependency theo PHP 8.4.1; CI kiểm tra PHP 8.4. Các dependency được giới hạn major; cài bằng lockfile để dùng đúng phiên bản đã kiểm thử.
- Tài khoản dùng email: đăng nhập, đăng ký công khai, quên mật khẩu, hồ sơ cá nhân. Email mới phải có phần mở rộng tên miền (ví dụ `.com`, `.vn`); kiểm tra định dạng, không tra DNS.
- Spatie Permission: quyền `user.*`, `role.*`, `permission.*`; vai mẫu `admin`, `manager`, `staff`.
- Hai bộ ngôn ngữ `vi` và `en`; xem [docs/localization.md](docs/localization.md).
- Pint, PHPStan level 7, Pest; GitHub Actions và Dependabot.

## Khởi tạo dự án mới

1. Tạo repo qua **Use this template**, clone về máy và cấu hình `.env` cho dự án.
2. Chạy `composer setup` trên bản cài mới: cài thư viện, tạo `.env` nếu chưa có, chỉ sinh khóa khi chưa có, migrate và build giao diện bằng `npm ci`. Lệnh `app:ensure-key` giữ nguyên khóa đã có trong cấu hình, biến môi trường hoặc `.env`, kể cả khi chạy lại setup. Setup vẫn thực hiện migration; quy trình deploy cần quản lý migration và cache riêng.
3. Chạy `php artisan db:seed`. Seeder chỉ tạo vai/quyền, không tạo tài khoản hoặc mật khẩu mẫu, kể cả local.
4. Chạy `php artisan app:create-admin`. Nhập tên, email chưa tồn tại, mật khẩu và xác nhận qua lời nhắc ẩn. Mật khẩu tối thiểu 12 ký tự, có hoa/thường/số/ký tự đặc biệt; production kiểm tra mật khẩu đã lộ. Lệnh không nhận mật khẩu qua tham số, không ghi đè hoặc tự nâng quyền tài khoản có sẵn.
5. Chạy `composer dev`, đăng nhập bằng tài khoản vừa tạo.

Với Docker, xem [docs/DOCKER.md](docs/DOCKER.md). Tổ chức chức năng theo [AGENTS.md](AGENTS.md) và [docs/MODULES.md](docs/MODULES.md). Chuẩn dữ liệu dùng chung ở [docs/data-standard-v1.md](docs/data-standard-v1.md).

### Layout menu trái chuẩn backend

Thư mục `layout-menu-trai/` chứa bộ layout backend chuẩn của nhà (sidebar trái, nguồn mẫu azinalogi, đã áp sống cho AzinaShield/AzinaReach) kèm README hướng dẫn cách gắn. Từ 05/12/2026, layout này là **layout mặc định đang chạy của core** (đã gắn vào `resources/views/layouts/` + `resources/css/admin.css`); thư mục kit giữ bản gốc để đối chiếu và gắn lại khi cần.

### Bộ tài liệu chuẩn của dự án (bắt buộc khi đúc dự án mới)

Thư mục `tai-lieu-chuan-mau/` chứa bộ mẫu 5 file tài liệu chuẩn cấp dự án (AGENTS · README · chuan-kien-truc · dinh-danh-chuan · nhat-ky-thay-doi) thuộc Bộ chuẩn nhà. Khi đúc dự án mới: chép bộ mẫu vào `docs/` của dự án, thay các chỗ `<...>` bằng nội dung của dự án và hoàn thành bảng «Cổng trước khi code» trong AGENTS của dự án trước khi viết code. AGENTS.md ở gốc core chỉ giữ quy ước của khuôn; chuẩn riêng của dự án sống trong bộ tài liệu của dự án, không đưa ngược vào core.

### Triển khai trên Laravel Cloud

Chọn runtime PHP 8.4 và gắn cơ sở dữ liệu MySQL hoặc PostgreSQL bền vững cho môi trường trước khi tạo tài khoản. Không dùng file SQLite trong thư mục bản deploy để lưu dữ liệu cần giữ: lần deploy tiếp theo có thể thay toàn bộ file ứng dụng, làm mất database, tài khoản và phiên đăng nhập. Chạy migration, seed vai/quyền và tạo admin trên database đã gắn; không dùng `composer setup` làm deploy command. Nếu một môi trường QA đã dùng SQLite tạm và mất dữ liệu sau deploy, cần cấu hình lại database rồi chạy migration/seed và tạo lại admin. Seeder không tạo tài khoản mẫu.


## Quyền và giới hạn nền tảng

- Mỗi route quản trị kiểm tra đúng quyền xem/tạo/sửa/xóa ở server. Menu và nút chỉ là lớp hiển thị.
- `manager` mới có quyền xem ba danh sách; `staff` mới chưa có quyền quản trị.
- Gán vai trò và thay đổi vai/quyền chỉ dành cho `admin`. Người có `user.edit` có thể sửa tài khoản thường nhưng không thể đổi vai trò hoặc sửa tài khoản admin.
- Vai `admin` và các mã quyền nền tảng trong `CorePermissions::ALL` không được đổi tên hoặc xóa trên giao diện.
- Admin không tự xóa ở trang quản trị. Đường xóa hồ sơ vẫn có, nhưng không cho xóa hoặc gỡ vai trò của admin cuối cùng. Các thay đổi tài khoản/vai trò khóa cùng bản ghi vai admin trong transaction trước khi đếm thành viên.
- Chạy lại seeder bổ sung quyền nền tảng cho admin, giữ quyền tùy chỉnh của manager/staff. Muốn thay đổi vai mẫu, làm trong seeder của dự án.
- Trang hồ sơ có nút **Lưu thông tin** ở header cho tên/email; đổi mật khẩu là form riêng với nút Lưu riêng.
- Đăng ký công khai vẫn bật; xác minh email chưa bắt buộc. Khóa tài khoản, lựa chọn ngôn ngữ theo người dùng, S3 và chính sách lưu/xóa dữ liệu là các phần tùy chọn của dự án, không được xem là đã triển khai trong core.

Nếu nâng cấp một hệ thống đã dùng seeder cũ, lệnh mới **không tự xóa hoặc đổi mật khẩu tài khoản cũ**. Chủ hệ thống cần rà tài khoản mẫu đã tồn tại và xử lý theo dữ liệu thực tế.

## Tính năng tùy chọn theo dự án

Các mục dưới đây **chưa được triển khai hoàn chỉnh trong core** và không phải các tùy chọn có thể bật ngay bằng một biến cấu hình. Chỉ bổ sung khi dự án có nhu cầu, kèm kiểm thử phù hợp.

| Tính năng | Hiện trạng trong core | Phần cần bổ sung khi sử dụng |
| --- | --- | --- |
| Chuyển ngôn ngữ theo người dùng | Đã tách catalog Việt/Anh; locale được cấu hình cho ứng dụng. | Nút chuyển ngôn ngữ, kiểm tra locale hợp lệ, lưu lựa chọn vào session hoặc hồ sơ và middleware áp dụng locale. |
| Khóa/mở tài khoản | Chưa có trạng thái khóa và cơ chế chặn tài khoản bị khóa. | Trạng thái tài khoản, quyền khóa/mở, kiểm tra khi đăng nhập và xử lý phiên đang hoạt động; bảo vệ admin cuối cùng. |
| Bắt buộc xác minh email | Chưa bắt buộc xác minh email để sử dụng ứng dụng. | Hoàn thiện model/middleware và luồng gửi lại thư; cấu hình dịch vụ gửi mail, kiểm thử quyền truy cập trước/sau xác minh. |
| Lưu file trên S3 | Chưa tích hợp và kiểm thử luồng upload S3 cho dự án. | Driver cần thiết, bucket/credentials, quyền truy cập, URL file và quy tắc upload/xóa; cấu hình theo môi trường. |
| Chính sách lưu/xóa dữ liệu | Chưa có chính sách nghiệp vụ dùng chung. | Xác định lưu trữ, xóa mềm/xóa vĩnh viễn, thời hạn giữ dữ liệu, quyền thực hiện và cách xử lý dữ liệu liên quan. |

Các tính năng này được phát triển trong repo dự án tạo từ mẫu. Chỉ đưa trở lại core khi đã thống nhất là nhu cầu dùng chung.

## Kiểm tra

```bash
composer test
npm ci
npm run build
php artisan view:cache
```

Pint, PHPStan và Pest phải đạt trước bàn giao. Bộ test bao phủ quyền server, chống tự nâng quyền, bảo vệ admin cuối cùng, tạo admin, catalog dịch, các trang core và modal validation. QA trình duyệt bổ sung việc hiển thị desktop/mobile, menu, dropdown, focus, lưu form từ header và xác nhận xóa.




## AzinaNet (dự án đúc từ Laravel Core Starter @ 8faf148fe58b100d6ea8c6e5be52ceed95e38296)

App đo và tối ưu mạng nhà: app Android (GĐ2) là đầu đo di động cầm đi từng khu vực trong nhà; máy chủ này (Laravel, cổng 8764) là nơi lưu dữ liệu, chấm điểm ổn định, phân tích và gợi ý.

- CSS: chỉ Bootstrap 5.3 (theo core). Chủ đề: **xanh dương mạng (network blue)** — màu chính `#0057b8` khai báo ở `resources/scss/bootstrap.scss`, tối giản theo `docs/ui-standard-v1.md`.
- Kiến trúc module hoá theo registry: phân tích theo interface `PhanTichPhan` (registry `azinanet.phan_tich`), chấm điểm theo interface `ChamDiemPhan` (registry `azinanet.cham_diem`) — xem `docs/dinh-danh-chuan.md`, `docs/cham-diem.md`, `docs/chuan-log.md`.
- API cho điện thoại: `GET /api/v1/ping-health` (không cần khoá), `POST /api/v1/luot-do` (header `X-Api-Key`, khoá ở biến `AZINANET_API_KEY` trong `.env`).
- Giao diện chỉ làm giao diện: không seed dữ liệu nghiệp vụ mẫu; tên khu do người đo tự nhập.
- Đo ngay trên web: máy chủ Mint tự đo tại vị trí của nó — form "Đo ngay trên máy chủ" ở trang Tổng quan (tên khu + thời lượng 30/60 giây). Lượt chạy nền bằng lệnh `php artisan azinanet:do-web {luotDoId} {thoiLuong}`, trạng thái Đang đo → Hoàn thành/Lỗi hiện ở trang chi tiết lượt. Bộ đo theo registry `azinanet.bo_do` (interface `CongDoLuong`, mỗi class đo một phần: ping, Wi-Fi, DNS, tốc độ qua Cloudflare, quét LAN), lỗi một phần thì bỏ qua phần đó. Gateway/card mạng lấy từ `azinanet.do_web` (env `AZINANET_GATEWAY`, `AZINANET_INTERFACE`).

### App Android (GĐ2) — đầu đo di động

App Kotlin native ở thư mục `mobile/` (package `com.azinanet.app`): cầm điện thoại đi từng khu vực/nhà để đo — đo xong lưu trên máy trước (offline-first), tự đồng bộ về máy chủ này khi tới được (WorkManager + kiểm tra `ping-health` trước mỗi đợt gửi). Thứ tự đo trong → ngoài: thiết bị đầu cuối → modem/Wi-Fi nhà → đường truyền nhà mạng → DNS; chẩn đoán tại máy theo 4 lớp nguyên nhân, có ô chọn gói cước để đối chiếu kết luận nhà mạng. Chi tiết kiến trúc, cách build APK, cách cài và cấu hình máy chủ/khoá API: xem `mobile/README.md`.
