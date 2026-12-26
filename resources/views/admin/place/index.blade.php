@extends('admin.layout.block.list_page', ['title' => 'Quán ăn', 'module' => 'place'])

@section('filters')
    @include('admin.layout.block.filter', ['name' => 'title', 'label' => 'Tiêu đề', 'placeholder' => 'Nhập tên quán'])
    @include('admin.layout.block.filter', ['name' => 'address', 'label' => 'Địa chỉ', 'placeholder' => 'Nhập tên đường'])
    @include('admin.layout.block.filter', ['name' => 'destination_id', 'label' => 'Điểm đến', 'options' => $destinations->pluck('title', 'id')])
    @include('admin.layout.block.filter', ['name' => 'area_id', 'label' => 'Khu vực', 'options' => $areas->pluck('title', 'id')])
    @include('admin.layout.block.filter', ['name' => 'is_status', 'label' => 'Trạng thái', 'options' => [1 => 'Hiển thị', 0 => 'Ẩn']])
@endsection

@section('columns')
    <script>
        var columns = [
            COLUMN.text("thumbnail", "Ảnh", 100),
            COLUMN.text("title", "Tiêu đề", 220),
            COLUMN.text("address", "Địa chỉ", 180),
            COLUMN.text("area", "Khu vực", 110),
            COLUMN.text("destination", "Điểm đến", 110),
            COLUMN.text("price", "Giá", 90),
            COLUMN.text("position", "Thứ tự", 60),
            COLUMN.toggle("is_featured", "Trang chủ", "Nổi bật", "Không"),
            COLUMN.toggle("is_status", "Trạng thái", "Hiển thị", "Đang ẩn")
        ];

        // Chỉ cho chọn khu vực thuộc điểm đến đã chọn
        $(document).on('change', '#modal_form [name="destination_id"]', function () {
            let area = $('#modal_form [name="area_id"]'), id = this.value;
            area.find('option[data-destination]').each(function () {
                let match = $(this).data('destination') == id;
                $(this).prop('hidden', !match).prop('disabled', !match);
            });
            if (area.find('option:selected').prop('disabled')) area.val('');
        });
        $(function () { $('#modal_form [name="destination_id"]').trigger('change'); });

        // Ô lọc: khu vực cũng chỉ hiện theo điểm đến đang lọc
        var areaDestination = @json($areas->pluck('destination_id', 'id'));
        function limitFilterArea() {
            let id = $('#filter_destination_id').val(), area = $('#filter_area_id');
            area.find('option[value!=""]').each(function () {
                let match = !id || areaDestination[this.value] == id;
                $(this).prop('hidden', !match).prop('disabled', !match);
            });
            if (area.find('option:selected').prop('disabled')) area.val('');
        }
        $('#filter_destination_id').on('change', limitFilterArea);
        $('#form-filter-data').on('filter:clear', limitFilterArea);
    </script>
@endsection
