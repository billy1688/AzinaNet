# Ngôn ngữ của core

Mặc định `APP_LOCALE=vi`; đổi sang `en` trong `.env` để dùng tiếng Anh. `APP_FALLBACK_LOCALE=vi` là ngôn ngữ dự phòng. Sau khi đổi cấu hình, chạy `php artisan config:clear` (hoặc tạo lại config cache trong quy trình deploy). Core chưa lưu lựa chọn ngôn ngữ theo tài khoản và chưa có nút chuyển ngôn ngữ.

## Cấu trúc

- `lang/vi/core.php`, `lang/en/core.php`: khóa ổn định cho menu, quản trị, thông báo và lỗi, ví dụ `core.users.title`.
- `lang/vi.json`, `lang/en.json`: các câu nguồn Breeze, thông báo email và component dùng chung.
- `lang/{locale}/auth.php`, `validation.php`, `pagination.php`, `passwords.php`: thông báo framework.

Dùng `__('core.users.title')` trong Blade/controller. Nội dung biến dùng placeholder, ví dụ `__('core.users.edit', ['name' => $user->name])`; không nối chuỗi để tạo câu dịch. Blade dùng `{{ }}` để escape dữ liệu. Không dịch mã permission, tên route, khóa database hoặc dữ liệu người dùng nhập.

## Thêm ngôn ngữ mới

1. Sao chép `lang/en/` sang `lang/zh_CN/` và `lang/en.json` sang `lang/zh_CN.json`.
2. Dịch giá trị, giữ nguyên khóa và placeholder như `:name`, `:seconds`, `:count`.
3. Đặt `APP_LOCALE=zh_CN`, chọn ngôn ngữ dự phòng và cập nhật cache cấu hình.
4. Mở các màn hình, kiểm tra validation, phân trang và email. Mở rộng dataset locale trong test nếu ngôn ngữ mới trở thành phần của core.

Mọi chữ hiển thị hoặc thông báo mới phải đi qua bộ dịch. Nội dung của module dự án đặt trong file riêng ở từng locale. `LocalizationTest` kiểm tra khóa/placeholder của hai bộ chuẩn, render các màn hình ở cả hai locale và chặn tiếng Việt lọt vào giao diện tiếng Anh.
