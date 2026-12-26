@extends('admin.layout.block.list_page', ['title' => 'Điểm tham quan', 'module' => 'attraction'])

@section('filters')
    @include('admin.layout.block.filter', ['name' => 'title', 'label' => 'Tiêu đề', 'placeholder' => 'Nhập tên điểm tham quan'])
    @include('admin.layout.block.filter', ['name' => 'destination_id', 'label' => 'Điểm đến', 'options' => $destinations->pluck('title', 'id')])
    @include('admin.layout.block.filter', ['name' => 'is_status', 'label' => 'Trạng thái', 'options' => [1 => 'Hiển thị', 0 => 'Ẩn']])
@endsection

@section('columns')
    <script>
        var columns = [
            COLUMN.text("thumbnail", "Ảnh", 100),
            COLUMN.text("title", "Tiêu đề", 220),
            COLUMN.text("destination", "Điểm đến", 110),
            COLUMN.text("position", "Thứ tự", 60),
            COLUMN.toggle("is_featured", "Trang chủ", "Nổi bật", "Không"),
            COLUMN.toggle("is_status", "Trạng thái", "Hiển thị", "Đang ẩn")
        ];
    </script>
@endsection
