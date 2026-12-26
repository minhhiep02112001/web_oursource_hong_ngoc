@extends('admin.layout.block.model_form')
@section('input_content')
    <div class="row">
        <div class="col-md-8">
            @include('admin.layout.block.input', ['name' => 'title', 'label' => 'Tiêu đề', 'required' => true])
            <div class="row">
                <div class="col-xs-6">@include('admin.layout.block.input', ['name' => 'destination_id', 'label' => 'Điểm đến', 'type' => 'select', 'required' => true, 'options' => $destinations->pluck('title', 'id'), 'empty' => '-- Chọn --'])</div>
                <div class="col-xs-6">@include('admin.layout.block.input', ['name' => 'duration', 'label' => 'Thời lượng', 'placeholder' => '1 ngày'])</div>
            </div>
            @include('admin.layout.block.input', ['name' => 'description', 'label' => 'Mô tả ngắn', 'type' => 'textarea'])
            <div class="form-group">
                <label>Các chặng</label>
                <div id="tour_stops"></div>
                <button type="button" class="btn btn-default btn-sm" id="btnAddStop"><i class="fa fa-plus"></i> Thêm chặng</button>
            </div>
            <template id="stop_template">
                <div class="well well-sm tour-stop">
                    <div class="row">
                        <div class="col-sm-5 form-group"><label>Tên chặng <span class="text-danger">*</span></label><input data-name="title" class="form-control" placeholder="Buổi sáng"></div>
                        <div class="col-sm-2 form-group"><label>Từ</label><input data-name="time_start" type="time" class="form-control"></div>
                        <div class="col-sm-2 form-group"><label>Đến</label><input data-name="time_end" type="time" class="form-control"></div>
                        <div class="col-sm-3 form-group"><label>Quán gợi ý</label>
                            <select data-name="place_id" class="form-control">
                                <option value="">-- Không --</option>
                                @foreach ($places as $place)
                                    <option value="{{ $place->id }}">{{ $place->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group"><label>Mô tả</label><textarea data-name="description" class="form-control" rows="2"></textarea></div>
                    <button type="button" class="btn btn-xs btn-default stop-up"><i class="fa fa-arrow-up"></i> Lên</button>
                    <button type="button" class="btn btn-xs btn-danger stop-remove"><i class="fa fa-trash"></i> Bỏ chặng</button>
                </div>
            </template>
            @include('admin.layout.block.input', ['name' => 'content', 'label' => 'Nội dung chi tiết', 'type' => 'editor'])
        </div>
        <div class="col-md-4">
            @include('admin.layout.block.content_fields')
        </div>
    </div>
@endsection
