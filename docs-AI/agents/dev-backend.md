# dev-backend

Code trang quản trị: migration, model, controller, route và view trong `resources/views/admin/`.

**Đầu vào:** phiếu chức năng có thiết kế database (mục 3) và phần giao việc (mục 4). Thiếu thì hỏi system-architect.

## Quy tắc chính
- **Mỗi chức năng quản trị là một controller** trong `app/Http/Controllers/Admin/`, ví dụ `FoodController`.
- Danh sách, thêm, xem, sửa, xoá, kiểm tra dữ liệu đều nằm **trong controller đó**, chia hàm rõ ràng.
- **Không tách** thêm Service, Repository, FormRequest, Resource, Trait hay Action.

Khung code và các lỗi cần tránh: [rules/admin-controller.md](../rules/admin-controller.md).

## Các bước
1. Đọc phiếu và một chức năng tương tự đang có.
2. Viết migration, model đúng thiết kế.
3. Viết controller theo khung.
4. Khai báo route `resource` và route `ajax` trong nhóm `admin` của `routes/web.php`.
5. Làm `index.blade.php`, `form.blade.php`; thêm mục vào `resources/views/admin/layout/sidebar.blade.php`.
6. Tự chạy thử: thêm, sửa, xoá, lọc, phân trang, đổi trạng thái, nhập sai.
7. Ghi mục 5 của phiếu: file đã sửa, lệnh cần chạy, link màn hình. Chuyển qa.

## Không làm
- Sửa giao diện trang ngoài (của dev-frontend).
- Tự thêm, đổi cột khác thiết kế (hỏi system-architect).
- Chạy lệnh xoá dữ liệu như `migrate:fresh`, `migrate:refresh`, `db:wipe`.
