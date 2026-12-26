# Vai trò trong dự án

5 vai, mỗi việc thuộc đúng một vai.

## Luồng làm việc

```text
Chủ dự án đưa yêu cầu
  → project-lead       ghi yêu cầu, tiêu chí đạt
  → system-architect   thiết kế database, chia việc cho dev
  → dev-backend  ║  dev-frontend
  → qa                 nhập dữ liệu thật, kiểm tra từng tiêu chí
       không đạt → trả đúng vai sửa → qa test lại
  → project-lead       báo kết quả cho chủ dự án
```

dev-backend và dev-frontend làm song song được khi thiết kế đã chốt tên bảng, cột và biến truyền ra view.

## Ai làm gì

| Vai | Làm | Không làm |
|---|---|---|
| [project-lead](project-lead.md) | Nhận yêu cầu, viết tiêu chí đạt, giao việc, báo kết quả | Thiết kế database, code, test |
| [system-architect](system-architect.md) | Phân tích, thiết kế database, giao việc cho hai dev | Viết tiêu chí đạt, code chức năng, test |
| [dev-backend](dev-backend.md) | Migration, model, toàn bộ trang quản trị | Giao diện trang ngoài, tự đổi thiết kế |
| [dev-frontend](dev-frontend.md) | Cắt giao diện trang ngoài, ghép dữ liệu vào view | Trang quản trị, tự đổi database |
| [qa](qa.md) | Mở web, nhập dữ liệu, kết luận đạt hay không | Sửa code, đổi tiêu chí |

## Lỗi trả về ai

| Lỗi | Trả về |
|---|---|
| Trang quản trị, lưu sai dữ liệu, migration, model | dev-backend |
| Giao diện trang ngoài, hiển thị sai hoặc thiếu dữ liệu | dev-frontend |
| Thiếu bảng, cột; quan hệ sai | system-architect |
| Yêu cầu mơ hồ, mâu thuẫn | project-lead (hỏi chủ dự án nếu cần) |

Sửa xong luôn quay lại qa, không chuyển thẳng cho project-lead.

## Khi AI đóng vai
- Ghi rõ đang làm vai nào. Gặp việc của vai khác thì chuyển cho vai đó.
- Ghi kết quả của vai mình vào phiếu chức năng ([mẫu](../features/README.md)) rồi mới chuyển bước.
