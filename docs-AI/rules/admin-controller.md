# Khung controller quản trị

Một chức năng = một file trong `app/Http/Controllers/Admin/`. File mẫu: `FoodController.php`; có quan hệ nhiều – nhiều: `PlaceController.php`; có dòng con: `TourController.php`.

## Thứ tự trong file

| Hàm | Việc |
|---|---|
| `index()` | Trả view danh sách kèm dữ liệu cho các ô chọn |
| `ajax_load_data()` | Trả dữ liệu cho bảng, dùng `$this->dataTable()` |
| `show()` | Trả JSON để đổ vào form sửa |
| `store()`, `update()` | Kiểm tra dữ liệu rồi lưu trong transaction |
| `destroy()` | Xoá; còn dữ liệu con thì báo `warning`, không xoá |
| `validateData()` (private) | Quy tắc kiểm tra dùng chung cho thêm và sửa |

`dataTable()` và `fillSlug()` nằm trong `app/Http/Controllers/Controller.php`.

## Bắt buộc
- Dòng trả về cho bảng được in dưới dạng HTML: chữ do người dùng nhập phải qua `e()`.
- `validate()` đặt **ngoài** `try` để form nhận mã 422 và hiện lỗi dưới từng ô.
- Nút đổi trạng thái chỉ gửi một ô, nên khi sửa dùng `sometimes|required`; chỉ cập nhật ảnh, quan hệ khi request có `title`.
- Không dùng `Model::insert()` và `array_filter($input)`: mất ngày giờ, không lưu được số `0` và ô trống.

## Route (trong nhóm `admin` của `routes/web.php`)

```php
Route::resource('example', Admin\ExampleController::class)->except(['create', 'edit']);
// trong nhóm con 'ajax'
Route::get('example', [Admin\ExampleController::class, 'ajax_load_data']);
```

## View
- `index.blade.php` kế thừa `admin.layout.block.list_page`: khai báo section `filters` và biến JS `columns`.
- `form.blade.php` kế thừa `admin.layout.block.model_form`: dùng `layout/block/input` cho từng ô, `content_fields` cho ảnh, trạng thái, SEO.
- Thêm mục vào `resources/views/admin/layout/sidebar.blade.php`.
