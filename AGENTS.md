# Laravel Core Starter — quy ước tối thiểu

Đây là **khuôn đúc hệ thống Laravel mới**. Core chỉ chứa khung dùng chung (đăng nhập, phân quyền, khung giao diện, công cụ kiểm tra code); **không chứa nghiệp vụ** của bất kỳ hệ thống nào.

File này chỉ ghi phần **bất biến của core**. Tiêu chuẩn riêng của từng dự án nằm tại repo của dự án đó, không nằm ở đây và không lấy từ core này.

## Điểm bất biến: cấu trúc thư mục của một chức năng

Mọi chức năng (module nghiệp vụ) đều tổ chức theo đúng mẫu này, dùng thư mục chuẩn của Laravel — **không tạo cây thư mục module riêng** (không `app/Modules/`, không ServiceProvider riêng cho từng chức năng):

```text
app/Http/Controllers/<ChucNang>/   # Controller của chức năng
app/Models/                        # Model dùng chung
app/Http/Requests/<ChucNang>/      # Kiểm tra dữ liệu nhập (nếu có)
resources/views/<chucnang>/        # Giao diện (Blade)
routes/<chucnang>.php              # Route của chức năng
database/migrations/               # Migration dùng chung
database/seeders/                  # Seeder dùng chung
tests/Feature/<ChucNang>/          # Kiểm thử của chức năng
```

`routes/web.php` chỉ nạp route chức năng bằng một dòng `require` cho mỗi chức năng. Tên thư mục chức năng viết theo cùng một kiểu ở mọi nơi nó xuất hiện.

## Khung cố định của core

- Laravel 13 · Livewire 4 · Bootstrap 5; chỉ hỗ trợ nhánh PHP 8.4 (>=8.4.1, <8.5). Composer platform.php là 8.4.1; CI kiểm tra PHP 8.4.
- Đăng nhập/đăng ký/quên mật khẩu: Laravel Breeze. Phân quyền: spatie/laravel-permission (vai + quyền, khai báo trong seeder).
- Ngôn ngữ mặc định là tiếng Việt (`vi`): bộ `lang/vi` (auth, validation, pagination, passwords + vi.json) là một phần của core — dự án đúc từ core không tự dịch lại thông báo khung, chỉ bổ sung chuỗi nghiệp vụ riêng tại repo của mình.
- Mật khẩu giữ quy tắc mặc định của skeleton trong `AppServiceProvider` (ở production: tối thiểu 12 ký tự, gồm chữ hoa, chữ thường, chữ số, ký tự đặc biệt và kiểm tra `uncompromised`) — MỌI form đặt mật khẩu mới (đăng ký, đặt lại mật khẩu, đổi mật khẩu trong hồ sơ...) phải hiển thị dòng hướng dẫn yêu cầu này ngay dưới ô nhập mật khẩu.
- Email khi tạo/cập nhật tài khoản phải có đuôi tên miền (ví dụ .com, .vn); chỉ kiểm tra cấu trúc, không tra DNS. Đăng nhập chuẩn của core là bằng **email** (theo Breeze). Đăng nhập bằng username/ID là tuỳ biến riêng của từng dự án có dữ liệu cũ (ví dụ azinalogi), KHÔNG đưa vào core.
- Quy chuẩn giao diện là `docs/ui-standard-v1.md` (Core UI Standard v1) — một phần của core: giao diện Admin và Khách hàng của dự án đúc từ core tuân theo chuẩn này (màu nút theo ý nghĩa, header trang dùng chung, bảng, form, modal xác nhận xoá). Chuẩn chỉ quy định trình bày, không thay đổi nghiệp vụ.
- Kiểm tra code: Pint (định dạng), PHPStan level 7 (kiểu dữ liệu), Pest (test). Lệnh `composer test` chạy cả ba — phải xanh trước khi bàn giao.
- **Phần giao diện chỉ làm giao diện — không nhập dữ liệu:** khi dựng một chức năng, chỉ dựng khung hiển thị và đường thao tác; không tạo sẵn bản ghi nghiệp vụ mẫu trong seeder hay trong lúc cài đặt. Dữ liệu chỉ xuất hiện từ vận hành thật của hệ thống (người dùng thao tác, tiến trình nền đo/ghi).

## Ba quy tắc không phá

1. Không commit file `.env` và mọi bí mật (khoá, mật khẩu) — chỉ commit `.env.example`.
2. Mọi thay đổi cấu trúc database đều bằng migration; không sửa tay database rồi bỏ qua.
3. Muốn đổi chính cấu trúc thư mục chức năng ở trên: sửa file này trước, áp dụng cho mọi chức năng sau đó — không tự ý làm khác ở một chức năng riêng lẻ.

## Giao diện dùng chung

- Bootstrap 5.3.8 là framework CSS duy nhất; không thêm Tailwind hoặc utility framework thứ hai.
- Entry CSS: `resources/scss/bootstrap.scss` (style dùng chung đặt tại đây) và `resources/css/admin.css` (khung layout menu trái `az-*` của backend, là layout mặc định của core từ 05/12/2026).
- Layout, form, bảng, menu, modal và phân trang đều dùng Bootstrap. Alpine chỉ phục vụ tương tác nhẹ.
- Modal dùng `data-bs-toggle`, `data-bs-target`, `data-bs-dismiss`; form xóa danh sách dùng `data-core-confirm-delete`.

## Quyền và khởi tạo tài khoản

- Route quản trị phải kiểm tra quyền ở server. Gán vai và thay đổi phân quyền chỉ cho admin; không lấy việc ẩn nút làm cơ chế bảo vệ.
- Không cho thay đổi vai admin hoặc mã quyền nền tảng qua giao diện. Không để hệ thống mất admin cuối cùng; mọi đường thay đổi tài khoản/vai của user phải đi qua transaction và AdminAccountGuard.
- Seeder chỉ tạo vai/quyền; không chứa tài khoản hoặc mật khẩu mẫu. Tạo admin qua `app:create-admin`, nhập mật khẩu ẩn, không ghi đè tài khoản đã tồn tại.
- Bộ `vi` và `en` phải đủ khóa/placeholder tương ứng. Chuỗi core mới dùng khóa ổn định trong `core.php`; giữ các câu nguồn Breeze ở JSON. Không viết trực tiếp chữ hiển thị trong Blade/controller. Xem `docs/localization.md`.

## Cài đặt và dependency

- Setup dùng `app:ensure-key`, không xoay APP_KEY đã tồn tại. Đổi khóa là thao tác quản trị riêng, không tự thực hiện khi cài lại.
- Giữ composer.lock/package-lock.json trong Git; dùng composer install và npm ci. Không dùng constraint `*` cho dependency trực tiếp.




## Quy ước riêng của AzinaNet (Billy chốt 08/12/2026)

- **Luồng đo/phân tích là danh sách đăng ký các class độc lập theo interface chung** — cấm code chết danh sách bước trong class quy trình. Phân tích: interface `PhanTichPhan` + registry `azinanet.phan_tich` trong `config/azinanet.php`; điều phối là `PhanTichGoiY`, quy trình nhận là `QuyTrinhNhanLuotDo`.
- **Chấm điểm là registry các class tiêu chí theo interface `ChamDiemPhan`** — cấm code chết công thức tổng trong class điều phối `PhanTichOnDinh`. Trọng số/điểm tối đa của từng tiêu chí nằm ở registry `azinanet.cham_diem`; công thức ở `docs/cham-diem.md`.
- **Log theo `docs/chuan-log.md`**: một lượt đo đúng một file log, chỉ `GhiLogLuotDo` được chạm vào file log lượt đo.
- Tên hiển thị theo `docs/dinh-danh-chuan.md`; chưa có trong bảng thì hỏi Billy trước khi dùng.
