# Phiếu chức năng

Mỗi chức năng một file `<NN>-<ten-chuc-nang>.md`, ví dụ `01-quan-ly-banner.md`. Mọi vai làm việc trên cùng phiếu này, mỗi vai chỉ viết mục của mình.

```markdown
# <Tên chức năng>

Trạng thái: Nhận yêu cầu | Thiết kế | Đang code | Đang test | Xong
Đang chờ: <vai>

## 1. Yêu cầu (project-lead)

## 2. Tiêu chí đạt (project-lead)
- [ ] 1. ...

## 3. Thiết kế database (system-architect)
Bảng, cột, quan hệ, index. Không đổi database thì ghi "Không đổi".

## 4. Giao việc (system-architect)
### dev-backend
### dev-frontend

## 5. Đã làm (dev-backend, dev-frontend)
File đã sửa, lệnh cần chạy, link màn hình.

## 6. Kết quả test (qa)
| # | Tiêu chí | Dữ liệu nhập | Kết quả thực tế | Đạt? | Ảnh |
|---|---|---|---|---|---|

Kết luận: ĐẠT | KHÔNG ĐẠT | CHƯA TEST ĐƯỢC

## 7. Quyết định của chủ dự án (project-lead)
```
