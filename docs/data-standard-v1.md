# Core Data Standard v1

Áp dụng cho cách mọi dự án đúc từ starter lưu và quản lý dữ liệu. Chuẩn này chỉ quy định về dữ liệu; chuẩn giao diện nằm ở `docs/ui-standard-v1.md`, quy ước code nằm ở `AGENTS.md`.

## Một loại dữ liệu — một nguồn sự thật

- Mỗi loại dữ liệu (một loại bản ghi, một loại cài đặt, một loại ghi chú...) chỉ có **một nơi lưu duy nhất** và **một class kho duy nhất** làm cửa cho mọi lần đọc/ghi. Giao diện, engine và tiến trình nền đều đi qua class kho đó.
- Cấm hai nơi cùng giữ một dữ kiện. Dấu hiệu hay gặp: giao diện sửa ở một nơi (bảng trong cơ sở dữ liệu) còn một class khác lại đọc ở nơi khác (file) — hai bản lệch nhau mà không bên nào báo lỗi.
- Trong cùng một kho cũng không lưu trùng một trường ở hai dạng (ví dụ vừa là cột riêng vừa là khóa trong cột JSON). Khi kho dùng mô hình lai cột + JSON: trường chuẩn có cột riêng thì chỉ sống ở cột, trường còn lại mới vào JSON; lúc đọc hợp nhất phải khai rõ **dạng nào thắng** (cột thắng JSON) và mọi nơi đọc đều theo đúng luật đó.

## Bản đồ lưu trữ của app

- Trước khi code, app phải ghi rõ trong tài liệu của mình: loại dữ liệu nào vào **cơ sở dữ liệu**, loại nào giữ **dạng file**. Mặc định:
  - Vào cơ sở dữ liệu: mọi dữ liệu nghiệp vụ cần tra cứu, sửa trên web và liên kết với nhau (bản ghi, trạng thái, cài đặt, hàng đợi, cờ điều khiển).
  - Giữ dạng file: log, file thành phẩm (ảnh/clip/tài liệu sinh ra), hồ sơ phiên của tiến trình ngoài, khóa tiến trình và nhịp tim (heartbeat).
- Dữ liệu vận hành theo lịch trình (hàng đợi, tạm ngưng, trạng thái) thuộc về cơ sở dữ liệu để tiến trình khởi động lại không làm mất.
- Vị trí đặt file phải theo khuôn đã khai của nền tảng (thư mục cơ sở dữ liệu, thư mục lưu trữ riêng, thư mục công khai, thư mục log của khung) — không tự dựng một thư mục dữ liệu riêng ở gốc app.

## Nhiều tiến trình cùng ghi một kho

- Khi hai tiến trình cùng ghi vào một file SQLite (điển hình: web và tiến trình nền/worker), kết nối phải **bật chế độ WAL** và đặt **thời gian chờ khóa (busy timeout)** đủ dài ở mọi điểm kết nối chạm vào kho đó. Thiếu hai cài đặt này, lần ghi đồng thời sẽ lỗi «database is locked» ngẫu nhiên và rất khó truy vết.
- Kỷ luật khóa file của tiến trình (một việc chạy tại một thời điểm, khóa giữ trong lúc chạy) phải được tôn trọng ở cả hai phía, không phía nào ghi lách qua khóa.

## Phân loại dữ liệu

- Mọi loại dữ liệu của app phải được xếp vào một trong ba loại, mỗi loại một chính sách giữ/xóa riêng:
  - **Tri thức** (mẫu đã đúc kết, kinh nghiệm, chuẩn nội bộ): tài sản tích lũy của app — khi dọn dữ liệu chạy thử hay cài lại, tri thức phải được giữ.
  - **Dữ liệu vận hành thật**: bản ghi, trạng thái, thành phẩm thật — chỉ xóa theo quyết định riêng, có sao lưu trước.
  - **Dữ liệu kiểm thử**: sinh ra để kiểm chứng — không được để lẫn vào kho thật.
- Kiểm chứng và test phải chạy trên **bản sao tạm/fixture ở thư mục riêng**; với kho thật, kiểm chứng chỉ được đọc. Cấm ghi dòng thử, tài khoản thử hay bản ghi thử vào dữ liệu thật rồi dọn sau.

## Chủ sở hữu phía tiến trình

- Mỗi loại dữ liệu phải khai rõ **tiến trình nào được ghi**: loại do giao diện web ghi (kế hoạch, cấu hình, bản ghi quản trị), loại do tiến trình nền ghi (trạng thái chạy, sản phẩm đầu ra, trạng thái tài khoản do máy đo được). Tiến trình còn lại chỉ đọc.
- Việc tạo một loại bản ghi dùng chung giữa các tiến trình phải đi qua **đúng một class tạo duy nhất** ở phía được phép ghi, để khuôn bản ghi và luật chống trùng chỉ có một nơi giữ.
- Dữ liệu phái sinh do tiến trình nền sinh ra (ảnh thu nhỏ, chỉ mục...) thì phía web chỉ đọc, không tự sinh bản của mình.

## Dữ liệu vận hành không ghi cứng trong code

- Mốc giờ, ngưỡng, địa chỉ, danh sách và mọi con số vận hành thay đổi theo thực tế **không được viết cứng** trong code hay file ngôn ngữ. Chúng thuộc về dữ liệu: bảng cài đặt, trường ghi chú hoặc bản ghi tương ứng; code chỉ đọc và dùng.
- Ngược lại, dữ kiện là định nghĩa cố định của hệ thống (loại trạng thái, định dạng mã, bảng ánh xạ năng lực) nằm ở code, một nơi khai báo duy nhất.

## Mất kho thì hiện rỗng

- Không đọc được kho (thiếu file, thiếu bảng, mất kết nối) thì bề mặt hiển thị trạng thái rỗng/danh sách rỗng. **Cấm** để sẵn một bộ dữ liệu dự phòng viết cứng trong code để «chữa cháy» — nó che mất sự cố thật và biến thành nguồn sự thật thứ hai.

## Mã định danh

- Mỗi loại đối tượng có **một nơi cấp mã duy nhất**; định dạng mã ổn định và không đổi nghĩa theo thời gian (ví dụ mã lượt chạy theo ngày giờ, mã sản phẩm theo ngày + số thứ tự).
- Các bảng và file liên kết với nhau **bằng mã**, không liên kết bằng tên hiển thị hay vị trí dòng. Mã đã cấp không tái dùng cho đối tượng khác; đối tượng bị xóa vẫn giữ mã cũ trong các bản ghi liên quan để tra cứu được về sau.
- Mã của đối tượng đầu ra chỉ được cấp **khi việc đã hoàn tất thành công**, tại đúng một điểm hoàn tất — không cấp giữa chừng rồi đổi lại, vì mỗi lần cấp dở sẽ đốt một số trong dãy. Việc thất bại thì chưa có mã đầu ra; bề mặt hiển thị dùng mã của lượt chạy thay thế.
- Dãy mã có lỗ hổng do lịch sử (số đã đốt, đối tượng đã xóa) thì **giữ nguyên, không đánh số lại** — đánh số lại làm mọi liên kết và tra cứu cũ sai theo.
- Mã đời trước của một đối tượng (khi app đổi hệ mã) giữ ở **một cột tra cứu riêng, chỉ đọc**: hệ thống không còn ghi mã cũ cho bản ghi mới, nhưng tra cứu bằng mã cũ vẫn phải ra đúng đối tượng.

## Mã hiển thị không phải khóa chính

- Mã mà người dùng nhìn thấy (mã mục, mã đơn, mã phiếu...) có thể **trùng nhau** — điển hình khi mã được sinh theo giây và hai bản ghi ra đời trong cùng một giây. Vì vậy khóa chính của kho phải là thứ kho tự đảm bảo duy nhất: số thứ tự chèn tăng dần hoặc mã do kho tự cấp; mã hiển thị chỉ là một trường dữ liệu thường.
- Thứ tự xử lý (hàng đợi, danh sách chờ) khóa theo số thứ tự chèn, không khóa theo mã hiển thị.

## Đổi cấu trúc không phải đổi dữ liệu

- Migration đổi tên cột, thêm cột hay đổi kiểu chỉ đổi **cấu trúc**: giá trị dữ liệu cũ được mang sang **nguyên trạng**, kể cả khi giá trị đó chưa đúng khuôn mới. Muốn biến đổi giá trị (bổ sung phần thiếu, chuẩn hóa lại) phải là một quyết định riêng với bước chuyển đổi dữ liệu riêng, có đối chiếu trước/sau.
- Luật ghi mới (ngừng ghi một trường, đổi khuôn bản ghi) chỉ áp cho **lần ghi từ nay về sau**; không tự ý sửa ngược dữ liệu lịch sử đã lưu. Đọc phải vẫn đúng với cả dữ liệu cũ lẫn mới.

## Số liệu phái sinh và bản sao

- Mỗi số liệu phải khai rõ thuộc loại nào: **lưu thẳng** (kho giữ giá trị, mọi nơi đọc từ kho) hay **suy ra** (không lưu, tính từ nguồn gốc mỗi lần cần — ví dụ số dư suy từ dòng kết quả trong log của lượt kiểm tra gần nhất). Cấm vừa lưu vừa suy: bản lưu sẽ cũ dần và lệch khỏi nguồn suy mà không ai biết. Đã chuyển một số liệu sang dạng suy ra thì phải **xóa bản lưu cũ** của nó.
- Hàm suy ra phải là **một hàm dùng chung duy nhất**; mọi bề mặt cần số đó đều gọi cùng một hàm, không chép công thức ra từng nơi.
- Chỉ mục và bộ nhớ đệm (cache) là dữ liệu phái sinh: phải **dựng lại được từ nguồn gốc** khi vắng hoặc hỏng, và chỉ được đồng bộ tại **đúng một điểm ghi** (cuối cửa ghi duy nhất của bản ghi gốc).
- Bản sao của một dữ kiện ở bảng khác (chép sang để hiển thị khỏi nối bảng) chỉ được phép khi khai rõ **bảng gốc là nguồn sự thật** và việc đồng bộ đi qua đúng một hàm, trong cùng một giao tác với lần sửa ở bảng gốc.
- Dữ liệu tiến độ tạm của một việc đang chạy (kết quả từng phần, trạng thái trung gian) không được ghi vào bản ghi đã kết thúc — bản ghi cuối chỉ chứa kết quả cuối và các trường hồ sơ.

## Xóa bản ghi phải dọn file

- Xóa một bản ghi phải **dọn luôn file đính kèm thuộc riêng về nó** (ảnh, file tải lên, file phái sinh của riêng bản ghi đó) trong cùng đợt xóa. File còn bản ghi khác dùng chung thì **giữ lại** — phép dọn phải kiểm tra còn ai dùng trước khi xóa file.
- Bộ nhớ đệm sinh từ bản ghi đã xóa hoặc đã đổi cơ chế đặt tên trở thành file mồ côi: phải có đợt dọn riêng, ghi rõ số file và dung lượng đã dọn.

## Chọn kho và chuyển kho

- Chọn cách lưu theo quy mô thật: một người vận hành, ghi ít và không đồng thời → SQLite đủ; nhiều người hoặc nhiều dịch vụ cùng ghi → MySQL/PostgreSQL. Không chọn kho «cho chắc» vượt nhu cầu thật.
- Chuyển kho (đổi nơi lưu của một loại dữ liệu) phải đi qua migration hoặc công cụ chuyển riêng, và chỉ coi là xong khi đã **đối chiếu số dòng và dữ liệu mẫu ở cả hai bên**. Đổi cấu trúc cơ sở dữ liệu luôn bằng migration, không sửa tay rồi bỏ qua.

## Log và file đính kèm

- Log và file đính kèm của một đối tượng lưu ở **một nơi riêng theo đối tượng**, đặt tên theo mã định danh của đối tượng (một lượt chạy đúng một file log mang mã của lượt đó).
- File gốc giữ nguyên; file phái sinh (bản xem trước, bản đã xử lý) đặt tên phân biệt được với bản gốc, không ghi đè bản gốc.

## Sao lưu và đẩy code

- Sao lưu **dữ liệu** tách riêng với sao lưu **code**. GitHub chỉ đẩy code: tuyệt đối không đẩy thư mục dữ liệu, file cơ sở dữ liệu vận hành, hồ sơ phiên và file cấu hình chứa bí mật.
- Mỗi đợt đẩy hoặc sao lưu phải **kiểm kê mọi cây liên quan** (web, tiến trình nền/worker, công cụ phụ) trước khi đẩy — cây nào nằm ngoài nguồn đẩy quen thuộc là cây dễ bị bỏ sót nhất.

## Ví dụ xuyên suốt

App cần lưu «ghi chú của sản phẩm»:

- **Cách sai:** trang sản phẩm sửa ghi chú trong một bảng của cơ sở dữ liệu, trong khi phần suy ra mục đích sinh lại đọc ghi chú từ một file JSON hợp bởi một bộ mặc định viết cứng trong code. Hai nguồn cùng tồn tại: sửa trên web không đổi kết quả suy ra, và không ai phát hiện cho tới khi kết quả sai.
- **Cách đúng theo chuẩn này:** ghi chú sản phẩm có đúng một nơi lưu (bảng trong cơ sở dữ liệu) và một class kho duy nhất; cả trang web lẫn phần suy ra đều đọc qua class kho đó. Khi cần chuyển từ file sang bảng: viết migration/công cụ chuyển, chạy, đối chiếu số ghi chú hai bên khớp nhau rồi mới xóa đường đọc file cũ.
- Cùng dữ kiện này khi bảng đổi tên cột: toàn bộ ghi chú cũ được mang sang nguyên văn, kể cả dòng ghi chú chưa đúng khuôn mới — việc chuẩn hóa nội dung ghi chú (nếu cần) là quyết định riêng, không lén làm trong migration.
