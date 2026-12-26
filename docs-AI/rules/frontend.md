# Quy tắc giao diện trang ngoài

## Cấu trúc
- Trang kế thừa `front_end._index`, dùng các section `title`, `description`, `css`, `content`, `scripts`.
- Trang chi tiết gọi `front_end.block.seo` để có tiêu đề và mô tả SEO.
- Khối dùng lại nằm trong `front_end/block/`: `food_card`, `place_card`, `destination_card`, `attraction_card`, `tour_card`, `page_hero`, `photos`, `pagination`.
- Bám theo màu, bo góc và khoảng cách của bản thiết kế gốc `docs-AI/design/home-goc.html`.

## Ghép dữ liệu
- Truy vấn trong `HomeController`, truyền ra view. Không truy vấn database trong Blade.
- Luôn dùng `->active()` (đang hiển thị, điểm đến cũng đang hiển thị) và `->ordered()` (theo thứ tự).
- Lấy sẵn quan hệ bằng `with()`, tránh truy vấn trong vòng lặp.
- In dữ liệu bằng `{{ }}`. Chỉ dùng `{!! !!}` cho nội dung từ trình soạn thảo quản trị.
- Link dùng `route()`, không viết cứng.

| Cần | Cách lấy |
|---|---|
| Ảnh | `imageUrl($path, $rong, $cao)` |
| Giá | `$item->price_text` |
| Link Google Maps | `$item->map_url` |
| Chữ trong Cấu hình chung | `site('ten_o')` |

## CSS
- Một file `public/assets/css/foodmap.css`, sửa trực tiếp, không cần Grunt. Trình duyệt tự nhận bản mới.
- Tiêu đề dùng font Gelasio. Không dùng riêng Georgia vì vẽ sai dấu tiếng Việt ("Huế").

## Hiển thị
- Kiểm tra ở 375, 768, 1440 px: không tràn ngang, không vỡ bố cục.
- Ảnh có `alt`. Mỗi trang một thẻ `h1`. Chưa có ảnh hoặc dữ liệu thì vẫn hiển thị gọn.
