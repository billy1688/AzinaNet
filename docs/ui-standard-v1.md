# Core UI Standard v1

Áp dụng cho giao diện dùng chung của starter. Bootstrap 5.3.8 là framework CSS duy nhất; entry tại `resources/scss/bootstrap.scss` và `resources/css/admin.css` (khung menu trái). Alpine chỉ phục vụ tương tác nhẹ. Layout backend mặc định của khuôn là menu trái chuẩn của nhà (bộ kit `layout-menu-trai/`); không đưa logo hoặc quy định nghiệp vụ của một dự án khác vào khuôn.

## Nút và màu

| Hành động | Class |
|---|---|
| Tạo mới, lưu, xác nhận | `btn btn-primary` |
| Hoàn tất khi dự án cần | `btn btn-success` |
| Chỉnh sửa | `btn btn-az-orange` (tên class được giữ tương thích) |
| Quay lại, hủy, lọc | `btn btn-outline-secondary` |
| Xóa | `btn btn-outline-danger btn-sm` |

Màu cam có tương phản chữ phù hợp. Dùng nhãn hoặc icon có accessible label; không truyền tải ý nghĩa chỉ bằng màu.

## Layout và component

- Tiêu đề khoảng 20px, nút hành động nằm cùng header, căn phải và được xuống dòng trên mobile. Header có nền đặc, sticky và thấp hơn modal/backdrop.
- Form chính trên trang create/edit đặt nút lưu/hủy ở header. Khi nút nằm ngoài form, dùng `form="id"`; không bỏ validation, CSRF hoặc method.
- Form dùng `form-label`, `form-control`, `form-select`, `form-check-input`; lỗi hiển thị gần trường hoặc trong tổng hợp lỗi. Luôn có hướng dẫn dưới ô đặt mật khẩu mới.
- Bảng dùng `table table-hover align-middle` trong `table-responsive`; giữ đường ngang mảnh. Phân trang dùng Bootstrap 5.
- Navbar/collapse/dropdown dùng Bootstrap. Component modal dùng `data-bs-toggle`, `data-bs-target`, `data-bs-dismiss`; form xóa danh sách dùng `data-core-confirm-delete`, không dùng `window.confirm()`.
- Modal lỗi validation được mở lại để người dùng thấy lỗi; Escape, focus, backdrop và scroll lock do Bootstrap xử lý.
- Nội dung hiển thị phải dùng bộ dịch. Điều kiện hiển thị menu/nút phải phản ánh quyền backend.

## QA

Kiểm tra danh sách, tạo/sửa, hồ sơ, đăng nhập, validation, phân trang, menu và modal ở desktop/mobile. Kiểm tra bàn phím, focus, chữ dài, không tràn chiều ngang ngoài bảng. Quy định tài khoản và nghiệp vụ nằm trong tài liệu chức năng, không nằm trong chuẩn UI.
