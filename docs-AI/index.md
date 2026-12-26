# docs-AI: tài liệu dự án web_hong_ngoc

FOOD MAP HUẾ: nền tảng tìm quán ăn và khám phá ẩm thực Huế (chỉ Huế). Yêu cầu gốc: [features/01-food-map.md](features/01-food-map.md). Laravel 9 (PHP 8), Blade, MySQL. Trang quản trị dùng AdminLTE, jQuery, DataTables. **Không** dùng Vue hay React.

## Đọc theo thứ tự
1. File này.
2. [agents/README.md](agents/README.md): 5 vai, luồng làm việc, lỗi trả về ai.
3. File của vai đang đóng.
4. Rule liên quan:

| Việc | Rule |
|---|---|
| Thiết kế bảng, cột, quan hệ | [rules/database.md](rules/database.md) |
| Code trang quản trị | [rules/admin-controller.md](rules/admin-controller.md) |
| Cắt giao diện, ghép dữ liệu | [rules/frontend.md](rules/frontend.md) |

5. Phiếu của chức năng đang làm trong [features/](features/README.md).

## Bản đồ code

| Phần | Vị trí |
|---|---|
| Route | `routes/web.php` (web và admin), `routes/api.php` |
| Controller quản trị | `app/Http/Controllers/Admin/` |
| Controller trang ngoài | `app/Http/Controllers/HomeController.php` |
| Model | `app/Models/` |
| Nội dung mặc định của website | `config/foodmap.php`, sửa trong quản trị: Cấu hình chung |
| Bản thiết kế gốc | `docs-AI/design/home-goc.html` |
| Hàm dùng chung | `app/Helpers/Function.php`, `app/Helpers/Images.php` |
| Giao diện quản trị | `resources/views/admin/` |
| Giao diện trang ngoài | `resources/views/front_end/` |
| CSS, JS trang ngoài | `public/assets/` |
| CSS, JS quản trị | `public/theme_admin/` |

Code của web bán hàng cũ đã xoá hết, không khôi phục vào dự án.

## Nguyên tắc chung
- Đọc code cùng loại trước khi viết, làm theo cách đang có.
- Chỉ sửa trong phạm vi yêu cầu. Không thêm thư viện hay đổi cấu trúc khi chủ dự án chưa đồng ý.
- Không đoán tên bảng, cột, route hay dữ liệu. Thiếu thông tin thì hỏi đúng vai.
- Không ghi mật khẩu, token hay nội dung `.env` vào tài liệu.
