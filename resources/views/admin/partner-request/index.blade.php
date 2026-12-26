@extends('admin.layout.block.list_page', ['title' => 'Đăng ký hợp tác', 'module' => 'partner-request', 'canAdd' => false])

@section('filters')
    @include('admin.layout.block.filter', ['name' => 'shop_name', 'label' => 'Tên quán', 'placeholder' => 'Nhập tên quán'])
    @include('admin.layout.block.filter', ['name' => 'contact_name', 'label' => 'Người liên hệ', 'placeholder' => 'Nhập tên'])
    @include('admin.layout.block.filter', ['name' => 'phone', 'label' => 'Điện thoại', 'placeholder' => 'Nhập số'])
    @include('admin.layout.block.filter', ['name' => 'address', 'label' => 'Địa chỉ', 'placeholder' => 'Nhập nơi'])
    @include('admin.layout.block.filter', ['name' => 'is_status', 'label' => 'Trạng thái', 'options' => \App\Models\PartnerRequest::STATUS])
@endsection

@section('columns')
    <script>
        var columns = [
            COLUMN.text("shop_name", "Tên quán", 180),
            COLUMN.text("contact_name", "Người liên hệ", 140),
            COLUMN.text("phone", "Điện thoại", 110),
            COLUMN.text("address", "Địa chỉ", 180),
            COLUMN.text("status_text", "Trạng thái", 90),
            COLUMN.text("created_at", "Ngày gửi", 120)
        ];

        onFillForm = function (form, data) {
            form.find('[data-show]').each(function () { $(this).text(data[$(this).data('show')] || ''); });
        };
    </script>
@endsection
