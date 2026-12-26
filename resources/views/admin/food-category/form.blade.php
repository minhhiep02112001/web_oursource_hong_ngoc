@extends('admin.layout.block.model_form')
@section('input_content')
    @include('admin.layout.block.input', ['name' => 'title', 'label' => 'Tiêu đề', 'required' => true])
    @include('admin.layout.block.input', ['name' => 'slug', 'label' => 'Đường dẫn', 'note' => 'Bỏ trống sẽ tự tạo từ tiêu đề'])
    @include('admin.layout.block.input', ['name' => 'position', 'label' => 'Thứ tự', 'type' => 'number', 'value' => '0'])
    @include('admin.layout.block.input', ['name' => 'is_status', 'label' => 'Trạng thái', 'type' => 'select', 'options' => [1 => 'Hiển thị', 0 => 'Ẩn']])
@endsection
