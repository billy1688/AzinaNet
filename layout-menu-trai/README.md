# Layout menu trái — chuẩn giao diện backend của nhà (đi kèm core-starter)

Bộ khung giao diện backend dạng **menu dọc bên trái** (sidebar thu/mở
được, có chế độ mobile), copy nguyên trạng bản đã áp hoàn thiện cho
AzinaShield ngày 05/12/2026. Chỉ gồm phần layout khung — **không kèm
nghiệp vụ** của Shield hay azinalogi.

**Cách dùng:** đây là layout chuẩn backend của nhà. Từ 05/12/2026
nó là **layout mặc định đang chạy của core** (đã gắn vào core theo
mục «Cách gắn» bên dưới, nhãn chữ đi qua nhóm khóa `core.nav` trong
file ngôn ngữ, brand lấy từ `config('app.name')`). Thư mục này giữ
bản kit gốc để đối chiếu; dự án đúc từ core nhận sẵn layout này,
không phải gắn lại.

## Nguồn mẫu

- Mẫu gốc: layout backend của **azinalogi**, lấy từ cây mã nguồn
  dev-seat của azinalogi trên máy Mon:
  `~/workspace/goals/chuy-n-azinalogi-com-sang-laravel-cloud/hidden_files/dev-seat/src/`
  gồm `resources/views/layouts/app.blade.php`,
  `resources/views/layouts/navigation.blade.php`,
  `resources/css/admin.css`.
- Bản đã áp cho AzinaShield: `~/azinashield` trên lap-mon (cổng 8762) —
  4 file trong thư mục này chính là bản đó.

## Danh sách file

| File | Đặt vào | Vai trò |
|---|---|---|
| `app.blade.php` | `resources/views/layouts/app.blade.php` | Khung trang: vỏ `az-shell` + cột nội dung `az-main`, header có nút mở menu mobile; JS thu/mở sidebar nằm inline ở cuối file |
| `navigation.blade.php` | `resources/views/layouts/navigation.blade.php` | Thanh sidebar `az-sidebar`: logo/brand, danh sách mục menu, khối tài khoản ở chân sidebar |
| `admin.css` | `resources/css/admin.css` | Toàn bộ CSS của khung `az-*` (sidebar, trạng thái thu gọn `az-collapsed`, mobile `az-mobile-open`…) |
| `app.js` | `resources/js/app.js` | JS của core-starter, đã thêm `Dropdown` vào import của bootstrap để dropdown tài khoản ở chân sidebar chạy được |

## Cách gắn vào app Laravel đúc từ core-starter

1. Chép 4 file vào đúng đường dẫn ở cột «Đặt vào» (ghi đè layout gốc
   menu ngang của starter).
2. Thêm `resources/css/admin.css` vào mảng `input` trong
   `vite.config.js` (layout đã khai sẵn trong thẻ `@vite` cùng
   `resources/scss/bootstrap.scss` và `resources/js/app.js`).
3. Chạy `npm ci && npm run build`.
4. Điều kiện sẵn có trong starter (không phải thêm): route
   `dashboard`, `profile.edit`, `logout`, nhóm route
   `admin.users/roles/permissions` và các quyền `user.view`,
   `role.view`, `permission.view` (menu tự ẩn mục theo quyền), component
   `<x-confirm-delete />` của core.
5. Việc phải tự chỉnh theo dự án mới: chữ brand trong
   `navigation.blade.php` (đang là «AzinaShield») và các mục menu —
   thay bằng trang của dự án, giữ nguyên cấu trúc class `az-nav-item` /
   `az-nav-group` / `az-nav-children`.

## Điểm khác so với bản azinalogi gốc (đã lược khi áp cho Shield)

- Bỏ thanh nav khách hàng (`.az-customer-nav`) — app nội bộ chỉ có phía
  quản trị; các rule CSS tương ứng cũng đã bỏ khỏi `admin.css`.
- Bỏ modal xác nhận xoá tự chế và đoạn JS báo lỗi riêng của azinalogi —
  core-starter đã có sẵn `<x-confirm-delete />` + cơ chế
  `data-core-confirm-delete` trong `app.js`.
- Bỏ các phần nghiệp vụ riêng của azinalogi trong layout (favicon shop,
  partial ảnh, cảnh báo sửa cân…).
- `admin.css` có thêm rule `.az-min-width-0` (ở azinalogi rule này nằm
  trong `app.css`) để header của layout chạy đúng.
