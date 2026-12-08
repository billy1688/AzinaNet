# AGENTS.md — <TÊN APP> (BẢN MẪU — bộ chuẩn nhà)

> Đây là file mẫu thuộc **Bộ chuẩn nhà** (đúc từ AzinaStudio · AzinaShield · AzinaReach, chốt lập bộ mẫu 05/12/2026).
> Khi đúc app mới: chép file này vào gốc dự án, thay `<...>` bằng nội dung của app, xoá đoạn trích này.
> Chuẩn tổng quát đầy đủ: `CHUAN-XAY-UNG-DUNG.md` của nhà. File này chỉ giữ phần lệ cứng + cổng trước khi code của riêng app.

## App là gì
- <Một câu: app làm gì, phục vụ ai>
- Nền: Laravel, đúc từ `billy1688/laravel-core-starter` ngay từ đầu — không dựng từ trống rồi chuyển nhà.
- Máy chạy: <máy + cổng>. Đăng nhập: <ai được vào; mặc định chỉ admin, không mở đăng ký tự do>.

## Lệ cứng (mọi app, không ngoại lệ)
1. **Lên kế hoạch phân class trước, thảo luận chốt xong mới code.** Mỗi class một trách nhiệm, một file trùng tên class; logic dùng ≥2 nơi ở một class dùng chung; thêm tính năng/hãng/dịch vụ = thêm class theo interface chung.
2. **Không tự chế thêm.** Chỉ làm đúng phạm vi đã chốt; điểm chưa rõ/chưa chốt → dừng điểm đó và hỏi người chốt. Tên hiển thị phải có trong `dinh-danh-chuan.md`; chưa có → hỏi trước.
3. **Học kinh nghiệm repo/package sẵn có TRƯỚC khi làm** — rà hệ mẫu cùng loại, ghi báo cáo bài học, áp vào kế hoạch rồi mới trình. Rà theo danh mục tính năng của hệ mẫu (log · thông báo · cài đặt · sao lưu · sức khỏe · phân quyền…) để không sót phần — không đợi người chốt hỏi mới biết thiếu.
4. **Không code chết phần nghiệp vụ biến đổi được** (hướng dẫn/quy tắc/luồng chạy/cài đặt): lưu ở backend (database + trang quản trị), có phiên bản; bản soạn ≠ bản hiệu lực — kích hoạt là hành động riêng, qua duyệt, ghi danh tính.
5. **Hàng rào an toàn khóa ở tầng code**, không giao cho cấu hình/prompt: <liệt kê các hàng rào của app này — vd: không thực thi khi chưa có trạng thái ĐÃ DUYỆT; hành động không-thể-đảo-ngược phải qua cổng người>.
6. **Mọi thao tác phải đăng nhập.** Chưa đăng nhập chỉ thấy trang đăng nhập — không lộ dữ liệu/trạng thái nào.
7. **Log đủ 4 lớp:** (a) log kết quả nghiệp vụ · (b) log hệ thống của app · (c) log thao tác append-only qua MỘT class dùng chung (ai · làm gì · lúc nào · đối tượng nào) · (d) log theo từng đối tượng nghiệp vụ chính (trang hồ sơ riêng, có so sánh giữa hai lượt/kỳ).
8. **App phải tự biết sức khỏe của mình:** trang sức khỏe + đầu đo tối thiểu (dịch vụ sống · chứng chỉ · đĩa/bộ nhớ · cơ sở dữ liệu · nhật ký lỗi · việc kẹt · bản sao lưu gần nhất · nhịp lịch còn chạy) + sao lưu database của chính app.
9. **Sửa là bỏ hẳn cái cũ**, không redirect giữ link cũ.
10. **Tính năng live dùng Livewire/vanilla, không thêm jQuery.** Giao diện backend theo chuẩn menu trái của nhà (bản copy layout chuẩn, không tự chế layout khác).
11. **Mỗi module đúng 4 quyền cơ bản:** xem · tạo · sửa · xóa.
12. **Kiểm chứng bằng đọc lại nguồn gốc** sau mọi lần ghi/đẩy/đăng; lấy log trước khi suy đoán khi gặp lỗi; nghiệm thu đi hết mặt bằng liền kề, không chỉ điểm vừa sửa; soi code làm gốc, không soi theo giao diện.
13. **Chỉ đẩy CODE lên GitHub** — tuyệt đối không đẩy `data/` và `config/`. **Mọi cây code của dự án đều phải đẩy đủ** (web · worker/tiến trình nền · công cụ phụ): mỗi đợt đẩy phải kiểm kê mọi cây liên quan trước, không bỏ sót cây nằm ngoài nguồn đẩy quen thuộc (bài học mất worker khi ổ cứng chết, 07/12/2026).

## Cổng trước khi code — danh mục phải xác định rõ
**Mục nào còn MỞ thì không viết code phần chạm tới nó.** Cập nhật bảng ngay khi có quyết định mới.

### A. Nghiệp vụ (người chốt quyết)
| # | Mục | Trạng thái |
|---|-----|------------|
| A1 | Đối tượng/dữ liệu gốc của app là gì | MỞ |
| A2 | Phạm vi giai đoạn 1 (làm gì / không làm gì) | MỞ |
| A3 | Tên app + tên hiển thị các khái niệm chính | MỞ — nháp ở dinh-danh-chuan.md |
| A4 | Ai dùng, ai duyệt (cổng người ở những điểm nào) | MỞ |
| A5 | Nhịp vận hành mặc định (lịch/tần suất) | MỞ |
| A6 | Tiêu chí đạt để qua giai đoạn sau | MỞ |

### B. Kỹ thuật (người làm đề xuất, người chốt gật)
| # | Mục | Trạng thái |
|---|-----|------------|
| B1 | Máy chạy + cổng | MỞ |
| B2 | Repo GitHub (người chốt tạo repo; đẩy tài liệu trước, code khi giao diện hoàn chỉnh, trước khi sử dụng) | MỞ |
| B3 | Database + driver hàng đợi | MỞ — mặc định theo starter |
| B4 | Package/SDK dùng thẳng thay vì tự viết (đã qua vòng học repo) | MỞ |
| B5 | Nguồn AI (qua Mon trong chat / API của nhà / tích hợp sau) + cổng để ngỏ | MỞ |
| B6 | Kênh thông báo | MỞ |

### C. Đã chốt của app này
- <Liệt kê dần khi các mục A/B được chốt>
