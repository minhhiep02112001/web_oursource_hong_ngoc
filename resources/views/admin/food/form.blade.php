@extends('admin.layout.block.model_form')
@section('input_content')
    <div class="row">
        <div class="col-md-8">
            @include('admin.layout.block.input', ['name' => 'title', 'label' => 'Tiêu đề', 'required' => true])
            <div class="row">
                <div class="col-xs-6">@include('admin.layout.block.input', ['name' => 'destination_id', 'label' => 'Điểm đến', 'type' => 'select', 'required' => true, 'options' => $destinations->pluck('title', 'id'), 'empty' => '-- Chọn --'])</div>
                <div class="col-xs-6">@include('admin.layout.block.input', ['name' => 'category_id', 'label' => 'Loại món', 'type' => 'select', 'required' => true, 'options' => $categories->pluck('title', 'id'), 'empty' => '-- Chọn --'])</div>
            </div>
            <div class="row">
                <div class="col-xs-6">@include('admin.layout.block.input', ['name' => 'price_min', 'label' => 'Giá từ (đồng)', 'type' => 'number'])</div>
                <div class="col-xs-6">@include('admin.layout.block.input', ['name' => 'price_max', 'label' => 'Giá đến (đồng)', 'type' => 'number'])</div>
            </div>
            <div class="row">
                <div class="col-xs-6">@include('admin.layout.block.input', ['name' => 'tag', 'label' => 'Nhãn trên ảnh', 'note' => 'Bỏ trống sẽ dùng tên loại món'])</div>
                <div class="col-xs-6">@include('admin.layout.block.input', ['name' => 'highlight', 'label' => 'Dòng nổi bật', 'placeholder' => '🍜 Món đặc trưng'])</div>
            </div>
            @include('admin.layout.block.input', ['name' => 'description', 'label' => 'Mô tả ngắn', 'type' => 'textarea'])
            @include('admin.layout.block.input', ['name' => 'content', 'label' => 'Nội dung chi tiết', 'type' => 'editor'])
        </div>
        <div class="col-md-4">
            @include('admin.layout.block.content_fields')
            @include('admin.layout.block.input', ['name' => 'images[]', 'label' => 'Ảnh khác', 'type' => 'images'])
        </div>
    </div>
@endsection
