@extends('admin.layout.block.list_page', ['title' => 'Food tour', 'module' => 'tour'])

@section('filters')
    @include('admin.layout.block.filter', ['name' => 'title', 'label' => 'Tiêu đề', 'placeholder' => 'Nhập tên tour'])
    @include('admin.layout.block.filter', ['name' => 'destination_id', 'label' => 'Điểm đến', 'options' => $destinations->pluck('title', 'id')])
    @include('admin.layout.block.filter', ['name' => 'is_featured', 'label' => 'Trang chủ', 'options' => [1 => 'Nổi bật', 0 => 'Không']])
    @include('admin.layout.block.filter', ['name' => 'is_status', 'label' => 'Trạng thái', 'options' => [1 => 'Hiển thị', 0 => 'Ẩn']])
@endsection

@section('columns')
    <script>
        var columns = [
            COLUMN.text("thumbnail", "Ảnh", 100),
            COLUMN.text("title", "Tiêu đề", 220),
            COLUMN.text("destination", "Điểm đến", 110),
            COLUMN.text("stops_count", "Số chặng", 80),
            COLUMN.text("position", "Thứ tự", 60),
            COLUMN.toggle("is_featured", "Trang chủ", "Nổi bật", "Không"),
            COLUMN.toggle("is_status", "Trạng thái", "Hiển thị", "Đang ẩn")
        ];

        // Tên ô phải đánh lại số theo thứ tự hiện tại
        function renumberStops() {
            $('#tour_stops .tour-stop').each(function (i) {
                $(this).find('[data-name]').each(function () {
                    $(this).attr('name', 'stops[' + i + '][' + $(this).data('name') + ']');
                });
            });
        }

        function addStop(stop) {
            let item = $($('#stop_template').html());
            $.each(stop || {}, (key, value) => item.find('[data-name="' + key + '"]').val(value));
            $('#tour_stops').append(item);
            renumberStops();
        }

        $(document).on('click', '#btnAddStop', () => addStop());
        $(document).on('click', '.stop-remove', function () { $(this).closest('.tour-stop').remove(); renumberStops(); });
        $(document).on('click', '.stop-up', function () { let item = $(this).closest('.tour-stop'); item.prev().before(item); renumberStops(); });

        onFillForm = function (form, data) { $('#tour_stops').empty(); (data.stops || []).forEach(addStop); };
        onResetForm = function () { $('#tour_stops').empty(); };
    </script>
@endsection
