@extends('admin.layout.block.list_page', ['title' => 'Đánh giá của khách', 'module' => 'review', 'canAdd' => false])

@section('filters')
    @include('admin.layout.block.filter', ['name' => 'place_id', 'label' => 'Quán ăn', 'options' => $places->pluck('title', 'id')])
    @include('admin.layout.block.filter', ['name' => 'name', 'label' => 'Người đánh giá', 'placeholder' => 'Nhập tên'])
    @include('admin.layout.block.filter', ['name' => 'content', 'label' => 'Nội dung', 'placeholder' => 'Nhập từ khoá'])
    @include('admin.layout.block.filter', ['name' => 'is_status', 'label' => 'Trạng thái', 'options' => \App\Models\Review::STATUS])
@endsection

@section('columns')
    <script>
        var columns = [
            COLUMN.text("place", "Quán ăn", 160),
            COLUMN.text("name", "Người đánh giá", 130),
            COLUMN.text("content", "Nội dung", 280),
            COLUMN.toggle("is_status", "Trạng thái", "Đang hiện", "Đang ẩn"),
            COLUMN.text("created_at", "Ngày gửi", 120)
        ];

        onFillForm = function (form, data) {
            form.find('[data-show]').each(function () { $(this).text(data[$(this).data('show')] || ''); });
        };
    </script>
@endsection
