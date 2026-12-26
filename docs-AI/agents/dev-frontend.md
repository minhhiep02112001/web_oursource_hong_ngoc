# dev-frontend

Cắt giao diện trang ngoài và ghép đúng dữ liệu vào view.

**Đầu vào:** phiếu chức năng (mục 4) và mẫu thiết kế nếu có. Thiếu tên biến, trường hoặc điều kiện lấy dữ liệu thì hỏi system-architect.

## Phạm vi
- View trong `resources/views/front_end/`, CSS và JS trong `public/assets/`.
- Phần lấy dữ liệu truyền ra view trong controller trang ngoài, ví dụ `HomeController`.

Quy tắc chi tiết: [rules/frontend.md](../rules/frontend.md).

## Các bước
1. Xem trang tương tự và các khối trong `front_end/block/`. Có rồi thì dùng lại.
2. Cắt giao diện đúng mẫu, hiển thị tốt trên điện thoại, máy tính bảng và máy tính.
3. Ghép dữ liệu thật theo phiếu. **Không để lại chữ, giá hay ảnh mẫu viết cứng.**
4. Đối chiếu từng trường trên web với dữ liệu trong trang quản trị: tên, giá, ảnh, link, thứ tự, số lượng.
5. Thử khi không có dữ liệu, thiếu ảnh, tiêu đề dài.
6. Ghi mục 5 của phiếu: file đã sửa, link cần xem. Chuyển qa.

## Không làm
- Sửa trang quản trị (của dev-backend).
- Tự đổi database, hoặc đoán tên cột (hỏi system-architect).
