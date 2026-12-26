{{-- Các ô chung của nội dung có trang chi tiết --}}
@include('admin.layout.block.input', ['name' => 'thumbnail', 'label' => 'Ảnh đại diện', 'type' => 'image'])
<div class="row">
    <div class="col-xs-4">@include('admin.layout.block.input', ['name' => 'position', 'label' => 'Thứ tự', 'type' => 'number', 'value' => 0])</div>
    <div class="col-xs-4">@include('admin.layout.block.input', ['name' => 'is_status', 'label' => 'Trạng thái', 'type' => 'select', 'options' => [1 => 'Hiển thị', 0 => 'Ẩn']])</div>
    <div class="col-xs-4">@include('admin.layout.block.input', ['name' => 'is_featured', 'label' => 'Trang chủ', 'type' => 'select', 'options' => [0 => 'Không', 1 => 'Nổi bật']])</div>
</div>
@include('admin.layout.block.input', ['name' => 'slug', 'label' => 'Đường dẫn', 'note' => 'Bỏ trống sẽ tự tạo từ tiêu đề'])
@include('admin.layout.block.input', ['name' => 'meta_title', 'label' => 'Tiêu đề SEO', 'note' => 'Bỏ trống sẽ dùng tiêu đề'])
@include('admin.layout.block.input', ['name' => 'meta_description', 'label' => 'Mô tả SEO', 'type' => 'textarea', 'note' => 'Bỏ trống sẽ dùng mô tả ngắn'])
