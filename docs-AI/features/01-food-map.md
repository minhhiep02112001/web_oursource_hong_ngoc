# FOOD MAP HUẾ

Trạng thái: Đã code, đã test, đã chạy trên máy chủ dự án. Đang chờ: chủ dự án duyệt.

## 1. Yêu cầu của chủ dự án
Tiêu đề: "Khám phá ẩm thực Huế theo cách của bạn!". Nền tảng tìm kiếm và khám phá địa điểm ăn uống **tại Huế**: tìm quán, khám phá món đặc sản, xem giá và địa chỉ, đọc đánh giá, tìm đường.

| Menu | Đường dẫn |
|---|---|
| Trang chủ: giới thiệu và tìm kiếm | `/` |
| Bản đồ ẩm thực: địa chỉ, vị trí quán | `/ban-do` |
| Khám phá món ngon | `/mon-ngon` |
| Lịch trình Food Tour | `/food-tour` |
| Đặc sản Huế: sản phẩm địa phương | `/dac-san-hue` (món thuộc loại `dac-san`) |
| Giới thiệu dự án | `/gioi-thieu` (chữ sửa ở Cấu hình chung) |
| Hợp tác quảng bá | `/hop-tac` |

"Tìm quán ăn quanh bạn" (`/quan-an`): tên, ảnh, địa chỉ, giá tham khảo, giờ hoạt động, đánh giá, chỉ đường.

## 2. Tiêu chí đạt
- [x] Mỗi món có ít nhất một cơ sở bán và có đánh giá của các cơ sở đó.
- [x] Đánh giá chỉ gồm tên và nội dung, gửi xong hiện ngay, quản trị ẩn hoặc xoá. Hiện 5 cái mới nhất, bấm "Xem thêm" tải tiếp.
- [x] Trang mỗi quán hiện 10–20 món: món quán có bán, sau đó là món Huế nên thử.
- [x] "Tìm quán quanh bạn" xếp theo khoảng cách. Cần HTTPS hoặc localhost.
- [x] Nhập sai hoặc trống thì báo lỗi tại ô, không lưu.
- [x] Ẩn bản ghi hoặc ẩn điểm đến thì trang ngoài không còn hiện.
- [x] Không tràn ngang ở 375, 768, 1200, 1440 px.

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
| `st_reviews` | Đánh giá của khách (tên, nội dung) | thuộc quán, xoá quán thì xoá luôn |
| `st_tours`, `st_tour_stops` | Food tour và các chặng | tour thuộc điểm đến; chặng có thể gắn quán |
| `st_partner_requests` | Quán đăng ký hợp tác | |
| `st_users`, `st_settings`, `st_log_action` | Tài khoản, cấu hình, nhật ký | |

Điểm đến và loại món đang có dữ liệu con thì không xoá được. Xoá tour thì xoá luôn chặng. Xoá khu vực hoặc quán thì phần liên quan chỉ mất liên kết.

## 5. Đã làm
Route trong `routes/web.php`. Chạy lần đầu: `php artisan migrate --seed`, `php artisan storage:link`.

- `FoodMapSeeder`: nội dung Huế, chạy lại không tạo trùng. Nguồn ảnh ở `database/seeders/photos.json`.
- `SampleReviewSeeder`, `PartnerRequestSeeder`: dữ liệu giả để xem thử, chạy riêng, không dùng cho bản chính thức.
- `HoChiMinhSeeder`: ngoài phạm vi Huế, không nằm trong lệnh nạp chung.

## 6. Kết quả test (qa)
Chạy trên Chrome với MySQL tạm: 6 bộ test nhập liệu và 14 trang ngoài ở 4 cỡ màn hình, đều đạt.
