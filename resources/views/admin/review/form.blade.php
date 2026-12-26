@extends('admin.layout.block.model_form')
@section('input_content')
    <table class="table table-bordered">
        <tr><th width="160">Quán ăn</th><td data-show="place_title"></td></tr>
        <tr><th width="160">Người đánh giá</th><td data-show="name"></td></tr>
        <tr><th width="160">Số sao</th><td data-show="rating"></td></tr>
        <tr><th width="160">Nội dung</th><td data-show="content" style="white-space:pre-line;overflow-wrap:anywhere"></td></tr>
    </table>
    @include('admin.layout.block.input', ['name' => 'is_status', 'label' => 'Trạng thái', 'type' => 'select', 'options' => \App\Models\Review::STATUS])
@endsection
