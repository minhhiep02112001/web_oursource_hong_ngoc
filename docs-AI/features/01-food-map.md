# Food Map: website du lịch và món ngon

Trạng thái: Đã code, đã chạy migration trên máy chủ dự án. Đang chờ: chủ dự án duyệt.

## 1. Yêu cầu (project-lead)
Website quảng bá du lịch và món ngon của các nơi. Trang ngoài bám sát bản vẽ `docs-AI/design/home-goc.html`, bổ sung trang chi tiết. Có quản trị tương ứng, giữ theme AdminLTE.

## 2. Tiêu chí đạt (project-lead)
- [x] Nội dung trang chủ lấy từ quản trị.
- [x] Có danh sách và chi tiết cho món ăn, quán ăn, điểm đến, food tour; chi tiết điểm tham quan; bản đồ; form hợp tác.
- [x] Nhập sai hoặc trống thì báo lỗi tại ô, không lưu.
- [x] Ẩn bản ghi hoặc ẩn điểm đến thì trang ngoài không còn hiện.
- [x] Không tràn ngang ở 375, 768, 1440 px.

## 3. Thiết kế database (system-architect)

| Bảng | Nội dung | Quan hệ |
|---|---|---|
| `st_destinations` | Điểm đến | Gốc của mọi nội dung |
| `st_areas` | Khu vực ăn uống | thuộc điểm đến |
| `st_attractions` | Điểm tham quan | thuộc điểm đến |
| `st_food_categories` | Loại món | |
| `st_foods` | Món ăn | thuộc điểm đến, loại món |
| `st_places` | Quán ăn | thuộc điểm đến, khu vực (có thể trống) |
| `st_food_place` | Quán nào bán món nào | món – quán |
| `st_tours`, `st_tour_stops` | Food tour và các chặng | tour thuộc điểm đến; chặng có thể gắn quán |
| `st_partner_requests` | Quán đăng ký hợp tác | |
| `st_users`, `st_settings`, `st_log_action` | Tài khoản, cấu hình, nhật ký | |

Điểm đến và loại món đang có dữ liệu con thì không xoá được. Xoá tour thì xoá luôn chặng. Xoá khu vực hoặc quán thì phần liên quan chỉ mất liên kết.

## 5. Đã làm
Route trong `routes/web.php`. Chạy lần đầu: `php artisan migrate --seed`, `php artisan storage:link`.

## 6. Kết quả test (qa)
Chạy trên trình duyệt Chrome với MySQL tạm: 4 bộ test nhập liệu quản trị và 12 trang ngoài ở 3 cỡ màn hình, đều đạt.

Kết luận: ĐẠT trên máy thử. Chưa chạy trên MySQL của chủ dự án.
