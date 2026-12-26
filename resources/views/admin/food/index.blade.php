@extends('admin.layout.block.list_page', ['title' => 'Món ăn', 'module' => 'food'])

@section('filters')
    @include('admin.layout.block.filter', ['name' => 'title', 'label' => 'Tiêu đề', 'placeholder' => 'Nhập tên món'])
    @include('admin.layout.block.filter', ['name' => 'destination_id', 'label' => 'Điểm đến', 'options' => $destinations->pluck('title', 'id')])
    @include('admin.layout.block.filter', ['name' => 'category_id', 'label' => 'Loại món', 'options' => $categories->pluck('title', 'id')])
    @include('admin.layout.block.filter', ['name' => 'is_featured', 'label' => 'Trang chủ', 'options' => [1 => 'Nổi bật', 0 => 'Không']])
    @include('admin.layout.block.filter', ['name' => 'is_status', 'label' => 'Trạng thái', 'options' => [1 => 'Hiển thị', 0 => 'Ẩn']])
@endsection

@section('columns')
    <script>
        var columns = [
            COLUMN.text("thumbnail", "Ảnh", 100),
            COLUMN.text("title", "Tiêu đề", 220),
            COLUMN.text("category", "Loại món", 110),
            COLUMN.text("destination", "Điểm đến", 110),
            COLUMN.text("price", "Giá", 90),
            COLUMN.text("position", "Thứ tự", 60),
            COLUMN.toggle("is_featured", "Trang chủ", "Nổi bật", "Không"),
            COLUMN.toggle("is_status", "Trạng thái", "Hiển thị", "Đang ẩn")
        ];
    </script>
@endsection
