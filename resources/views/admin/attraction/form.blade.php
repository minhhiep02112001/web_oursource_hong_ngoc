@extends('admin.layout.block.model_form')
@section('input_content')
    <div class="row">
        <div class="col-md-8">
            @include('admin.layout.block.input', ['name' => 'title', 'label' => 'Tiêu đề', 'required' => true])
            @include('admin.layout.block.input', ['name' => 'destination_id', 'label' => 'Điểm đến', 'type' => 'select', 'required' => true, 'options' => $destinations->pluck('title', 'id'), 'empty' => '-- Chọn --'])
            @include('admin.layout.block.input', ['name' => 'description', 'label' => 'Mô tả ngắn', 'type' => 'textarea'])
            @include('admin.layout.block.input', ['name' => 'content', 'label' => 'Nội dung chi tiết', 'type' => 'editor'])
        </div>
        <div class="col-md-4">
            @include('admin.layout.block.input', ['name' => 'address', 'label' => 'Địa chỉ'])
            <div class="row">
                <div class="col-xs-6">@include('admin.layout.block.input', ['name' => 'open_hours', 'label' => 'Giờ mở cửa', 'placeholder' => '07:00 – 17:30'])</div>
                <div class="col-xs-6">@include('admin.layout.block.input', ['name' => 'ticket_price', 'label' => 'Giá vé'])</div>
            </div>
            <div class="row">
                <div class="col-xs-6">@include('admin.layout.block.input', ['name' => 'lat', 'label' => 'Vĩ độ', 'type' => 'number', 'step' => 'any', 'placeholder' => '16.4698'])</div>
                <div class="col-xs-6">@include('admin.layout.block.input', ['name' => 'lng', 'label' => 'Kinh độ', 'type' => 'number', 'step' => 'any', 'placeholder' => '107.5786'])</div>
            </div>
            <p class="text-muted"><small>Lấy toạ độ: mở Google Maps, bấm chuột phải vào vị trí, chọn dòng số đầu tiên.</small></p>
            @include('admin.layout.block.content_fields')
        </div>
    </div>
@endsection
