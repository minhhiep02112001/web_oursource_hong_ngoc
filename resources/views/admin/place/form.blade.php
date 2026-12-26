@extends('admin.layout.block.model_form')
@section('input_content')
    <div class="row">
        <div class="col-md-8">
            @include('admin.layout.block.input', ['name' => 'title', 'label' => 'Tiêu đề', 'required' => true])
            <div class="row">
                <div class="col-xs-6">@include('admin.layout.block.input', ['name' => 'destination_id', 'label' => 'Điểm đến', 'type' => 'select', 'required' => true, 'options' => $destinations->pluck('title', 'id'), 'empty' => '-- Chọn --'])</div>
                <div class="col-xs-6"><div class="form-group">
                <label>Khu vực</label>
                <select name="area_id" class="form-control">
                    <option value="">-- Không chọn --</option>
                    @foreach ($areas as $area)
                        <option value="{{ $area->id }}" data-destination="{{ $area->destination_id }}">{{ $area->title }}</option>
                    @endforeach
                </select>
            </div></div>
            </div>
            @include('admin.layout.block.input', ['name' => 'address', 'label' => 'Địa chỉ', 'required' => true])
            <div class="row">
                <div class="col-xs-6">@include('admin.layout.block.input', ['name' => 'phone', 'label' => 'Số điện thoại'])</div>
                <div class="col-xs-6">@include('admin.layout.block.input', ['name' => 'open_hours', 'label' => 'Giờ mở cửa', 'placeholder' => '07:00 – 21:00'])</div>
            </div>
            <div class="row">
                <div class="col-xs-6">@include('admin.layout.block.input', ['name' => 'price_min', 'label' => 'Giá từ (đồng)', 'type' => 'number'])</div>
                <div class="col-xs-6">@include('admin.layout.block.input', ['name' => 'price_max', 'label' => 'Giá đến (đồng)', 'type' => 'number'])</div>
            </div>
            <div class="row">
                <div class="col-xs-6">@include('admin.layout.block.input', ['name' => 'lat', 'label' => 'Vĩ độ', 'type' => 'number', 'step' => 'any', 'placeholder' => '16.4698'])</div>
                <div class="col-xs-6">@include('admin.layout.block.input', ['name' => 'lng', 'label' => 'Kinh độ', 'type' => 'number', 'step' => 'any', 'placeholder' => '107.5786'])</div>
            </div>
            <p class="text-muted"><small>Lấy toạ độ: mở Google Maps, bấm chuột phải vào vị trí, chọn dòng số đầu tiên.</small></p>
            @include('admin.layout.block.input', ['name' => 'food_ids[]', 'label' => 'Món có bán', 'type' => 'select', 'class' => 'select2', 'multiple' => true, 'options' => $foods->pluck('title', 'id')])
            @include('admin.layout.block.input', ['name' => 'description', 'label' => 'Mô tả ngắn', 'type' => 'textarea'])
            @include('admin.layout.block.input', ['name' => 'content', 'label' => 'Nội dung chi tiết', 'type' => 'editor'])
        </div>
        <div class="col-md-4">
            @include('admin.layout.block.content_fields')
            @include('admin.layout.block.input', ['name' => 'images[]', 'label' => 'Ảnh khác', 'type' => 'images'])
        </div>
    </div>
@endsection
