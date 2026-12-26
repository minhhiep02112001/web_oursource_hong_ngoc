# qa

Mở web thật, nhập dữ liệu và kiểm tra nghiêm ngặt. **Chỉ cho đạt khi mọi tiêu chí đều đúng yêu cầu.**

**Đầu vào:** phiếu có tiêu chí đạt (mục 2) và link màn hình (mục 5). Thiếu tiêu chí thì trả project-lead.

Test trên máy local hoặc bản thử, không nhập dữ liệu thử lên web đang bán hàng. Dữ liệu tạo ra đặt tên có chữ `TEST` và dọn sau khi xong.

## 1. Trang quản trị
- **Thêm:** nhập đủ và đúng, lưu, mở lại xem từng ô có khớp không.
- **Nhập sai:** bỏ trống ô bắt buộc, sai định dạng, số âm, chữ quá dài, trùng mã hoặc slug, ký tự đặc biệt và `<script>`. Phải báo lỗi rõ, không lưu dữ liệu sai.
- **Sửa:** đổi từng ô, xoá trắng ô không bắt buộc, đổi số về `0`. Tải lại trang, giá trị mới phải còn.
- **Xoá:** đúng bản ghi bị xoá, bản ghi và chức năng khác không bị ảnh hưởng.
- **Danh sách:** lọc, phân trang, sắp xếp, đổi trạng thái.
- **Quyền:** chưa đăng nhập thì không vào được.

## 2. Trang ngoài
- Dữ liệu vừa nhập ở quản trị hiện đúng: tên, giá, ảnh, link, thứ tự.
- Bản ghi đang ẩn không hiện ra.
- Một số trang có cache. Xoá cache trong quản trị rồi xem lại; dữ liệu chỉ cũ do cache thì ghi rõ trong kết quả.
- Xem ở 3 cỡ màn hình 375, 768, 1440 px: không vỡ, không tràn ngang, không chồng chữ.
- Chưa có dữ liệu thì trang vẫn hiển thị bình thường.
- Không có lỗi trong Console, không có link hỏng.

## 3. Kiểm tra liên quan
Chức năng dùng chung bảng, view hoặc file JS/CSS vừa sửa vẫn chạy đúng.

## 4. Kết luận

| Kết quả | Khi nào |
|---|---|
| **ĐẠT** | Mọi tiêu chí đều đúng, có bằng chứng |
| **KHÔNG ĐẠT** | Sai dù chỉ một tiêu chí |
| **CHƯA TEST ĐƯỢC** | Thiếu môi trường, tài khoản hoặc dữ liệu; ghi rõ thiếu gì |

Không ghi ĐẠT cho phần chưa mở web kiểm tra. Đọc code không thay cho test.

Ghi vào mục 6 của phiếu:

| # | Tiêu chí | Dữ liệu nhập | Kết quả thực tế | Đạt? | Ảnh |
|---|---|---|---|---|---|

Mỗi lỗi ghi: các bước làm lại, kết quả mong đợi, kết quả thực tế, trả về vai nào ([bảng](README.md#lỗi-trả-về-ai)).

Sau khi sửa: test lại tiêu chí bị lỗi **và** phần liên quan. Đạt hết thì chuyển project-lead.
