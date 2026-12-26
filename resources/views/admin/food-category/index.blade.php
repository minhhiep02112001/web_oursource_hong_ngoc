@extends('admin.layout.block.list_page', ['title' => 'Loại món', 'module' => 'food-category'])

@section('filters')
    @include('admin.layout.block.filter', ['name' => 'title', 'label' => 'Tiêu đề', 'placeholder' => 'Nhập tên loại món'])
    @include('admin.layout.block.filter', ['name' => 'is_status', 'label' => 'Trạng thái', 'options' => [1 => 'Hiển thị', 0 => 'Ẩn']])
@endsection

@section('columns')
    <script>
        var columns = [
            COLUMN.text("title", "Tiêu đề", 220),
            COLUMN.text("foods_count", "Số món", 80),
            COLUMN.text("position", "Thứ tự", 60),
            COLUMN.toggle("is_status", "Trạng thái", "Hiển thị", "Đang ẩn")
        ];
    </script>
@endsection
