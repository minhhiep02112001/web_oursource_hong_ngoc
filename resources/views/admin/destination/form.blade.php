@extends('admin.layout.block.model_form')
@section('input_content')
    <div class="row">
        <div class="col-md-8">
            @include('admin.layout.block.input', ['name' => 'title', 'label' => 'Tiêu đề', 'required' => true])
            @include('admin.layout.block.input', ['name' => 'description', 'label' => 'Mô tả ngắn', 'type' => 'textarea'])
            @include('admin.layout.block.input', ['name' => 'content', 'label' => 'Nội dung chi tiết', 'type' => 'editor'])
        </div>
        <div class="col-md-4">
            @include('admin.layout.block.content_fields')
        </div>
    </div>
@endsection
