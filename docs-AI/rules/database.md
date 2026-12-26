# Quy tắc database

- Mọi thay đổi cấu trúc đi qua **migration mới**. Không sửa migration đã chạy, không sửa tay trong MySQL.
- Bảng nghiệp vụ hiện dùng tiền tố `st_` (`st_foods`, `st_places`). Bảng mới theo tiền tố này; tên bảng và cột viết `snake_case`.
- Khai báo `$table` và `$fillable` trong model.

| Dữ liệu | Cách làm |
|---|---|
| Khoá chính | `id` tự tăng |
| Khoá ngoại | `<bang>_id`, cùng kiểu với `id` bảng cha, có index |
| Trạng thái hiển thị | `is_status`: 0 ẩn, 1 hiển thị. Riêng đăng ký hợp tác xem `PartnerRequest::STATUS` |
| Tiền | Kiểu số nguyên hoặc `decimal`, không dùng `float` hay chuỗi |
| Đường dẫn SEO | `slug`, có index, unique nếu yêu cầu không trùng |
| Thời gian | `created_at`, `updated_at` |
| Nhiều – nhiều | Bảng trung gian, unique theo cặp khoá |
| JSON | Chỉ cho dữ liệu không cần lọc hay sắp xếp |

- Đánh index cho cột hay lọc, sắp xếp hoặc nối bảng; không đánh tràn lan.
- Không lưu cùng một thông tin ở hai nơi, trừ khi cần giữ giá trị tại thời điểm đó (ví dụ giá lúc đặt).
- Thêm cột vào bảng đang có dữ liệu thì phải `nullable` hoặc có giá trị mặc định.
- Migration có `down()`. Sao lưu trước khi xoá cột hoặc đổi kiểu.
