@extends('admin.layout.block.model_form')
@section('input_content')
    <table class="table table-bordered">
        <tr><th width="160">Tên quán</th><td data-show="shop_name" style="white-space:pre-line"></td></tr>
        <tr><th width="160">Người liên hệ</th><td data-show="contact_name" style="white-space:pre-line"></td></tr>
        <tr><th width="160">Điện thoại</th><td data-show="phone" style="white-space:pre-line"></td></tr>
        <tr><th width="160">Email</th><td data-show="email" style="white-space:pre-line"></td></tr>
        <tr><th width="160">Địa chỉ</th><td data-show="address" style="white-space:pre-line"></td></tr>
        <tr><th width="160">Lời nhắn</th><td data-show="message" style="white-space:pre-line"></td></tr>
    </table>
    @include('admin.layout.block.input', ['name' => 'is_status', 'label' => 'Trạng thái', 'type' => 'select', 'options' => \App\Models\PartnerRequest::STATUS])
    @include('admin.layout.block.input', ['name' => 'note', 'label' => 'Ghi chú nội bộ', 'type' => 'textarea'])
@endsection
