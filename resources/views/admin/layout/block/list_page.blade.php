{{--
    Khung chung cho trang danh sách.
    Trang con đặt $title, $module và các section: filters, scripts (khai báo columns), form (tuỳ chọn).
--}}
@extends('admin._index')
@section('content')
    <section class="content-header">
        <h1>{{ $title }} <small>Danh sách</small></h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin.dashboard') }}"><i class="fa fa-dashboard"></i> Tổng quan</a></li>
            <li class="active">{{ $title }}</li>
        </ol>
    </section>

    <style>
        .list-actions { display: flex; justify-content: flex-end; gap: 6px; margin-bottom: 10px; }
        .list-filter { display: flex; flex-wrap: wrap; gap: 10px 12px; align-items: flex-end; }
        .list-filter .form-group { flex: 1 1 150px; max-width: 280px; margin: 0; }
        .list-filter label { font-size: 12px; font-weight: 600; color: #666; margin-bottom: 4px; }
        .list-filter-buttons { display: flex; gap: 6px; }
        @media (max-width: 600px) { .list-filter .form-group { flex-basis: calc(50% - 6px); } }
    </style>
    <section class="content">
        <div class="list-actions">
            @if ($canAdd ?? true)
                <button type="button" data-action="{{ route("admin.$module.store") }}" data-method="POST"
                    class="btn btn-success btn-sm btnAddForm"><i class="fa fa-plus"></i> Thêm mới</button>
            @endif
            <button type="button" class="btn btn-info btn-sm btnReload"><i class="fa fa-refresh"></i> Tải lại</button>
        </div>
        <div class="box">
            <div class="box-header">
                <form action="" id="form-filter-data" class="list-filter">
                    @yield('filters')
                    <div class="list-filter-buttons">
                        <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-search"></i> Lọc</button>
                        <button type="button" class="btn btn-default btn-sm btnClearFilter" disabled><i class="fa fa-times"></i> Xoá lọc</button>
                    </div>
                </form>
            </div>
            <div class="box-body">
                <table id="datatable" class="table table-bordered table-striped" style="width:100%"></table>
            </div>
        </div>
    </section>

    @include("admin.$module.form")
@endsection

@section('scripts')
    <script>
        var url_ajax_list = window.APP_URL + "/admin/ajax/{{ $module }}";
        var url_ajax_edit = window.APP_URL + "/admin/{{ $module }}";

        // Cột dùng lại ở nhiều danh sách
        var COLUMN = {
            text: (data, title, width) => ({ data, title, width, orderable: false }),
            // Bấm vào nhãn để đổi qua lại 0 và 1
            toggle: (field, title, on, off) => ({
                data: field, title, width: 80, orderable: false,
                render: (t, type, row) => `<span style="cursor:pointer" data-field="${field}" data-url="${url_ajax_edit}/${row.id}" data-value="${row[field] == 1 ? 0 : 1}" class="label ${row[field] == 1 ? 'bg-green' : 'bg-red'} btnUpdateField">${row[field] == 1 ? on : off}</span>`
            }),
            actions: () => ({
                data: null, title: "Thao tác", width: 90,
                render: (t, type, row) => `<button data-action="${url_ajax_edit}/${row.id}" data-id="${row.id}" class="btn btn-xs btn-warning btnEdit">Sửa</button>
                    <button data-action="${url_ajax_edit}/${row.id}" data-method="DELETE" class="btn btn-xs btn-danger btnDelete">Xóa</button>`
            }),
        };

        // Trang con có thể gán để đổ thêm dữ liệu riêng vào form
        var onFillForm = function (form, data) {};
        var onResetForm = function (form) {};

        function fillForm(form, data) {
            $.each(data, function (key, value) {
                let upload = form.find('.parent-upload').filter((i, el) => [key, key + '[]'].includes($(el).data('field')));
                if (upload.length) {
                    $.each([].concat(value || []), function (i, path) {
                        $('<input type="hidden">').attr('name', upload.data('field')).val(path).appendTo(upload);
                    });
                    return;
                }
                form.find('[name="' + key + '"], [name="' + key + '[]"]').val(value).trigger('change');
            });
            form.find('textarea.tinymce').each(function () {
                let editor = tinymce.get(this.id);
                if (editor) editor.setContent(data[this.name] || '');
            });
            onFillForm(form, data);
        }
    </script>
    @yield('columns')
    <script>
        $(document).ready(function () {
            datatables_columns = [{ data: null, width: 24, orderable: false }, COLUMN.text("id", "ID", 40)].concat(columns, [COLUMN.actions()]);

            // Chèn ảnh trong trình soạn thảo: bấm nút cạnh ô Source để tải ảnh từ máy lên
            option_TinyMCE.convert_urls = false;
            option_TinyMCE.file_picker_types = 'image';
            option_TinyMCE.file_picker_callback = function (callback) {
                $('<input type="file" accept="image/*">').on('change', function () {
                    if (!this.files.length) return;
                    let body = new FormData();
                    body.append('files', this.files[0]);
                    $.ajax({ url: window.SERVICE_UPLOAD_FILE, type: 'POST', dataType: 'json', data: body, processData: false, contentType: false })
                        .done((r) => callback('/' + r.path))
                        .fail((x) => Notification_Static.errors(x.responseJSON ? x.responseJSON.message : 'Không tải được ảnh'));
                }).trigger('click');
            };

            let modal = $('#modal_form');
            DatatablesServerSide.init();
            AJAX_CRUD_MODAL.init();
            if (modal.find('textarea.tinymce').length) AJAX_CRUD_MODAL.tinymce();

            // Mở form nào cũng bắt đầu từ đầu trang
            modal.on('shown.bs.modal', (e) => { if (e.target === modal[0]) modal.find('.modal-body').scrollTop(0); });
            // Cuộn form thì đóng menu đang mở của trình soạn thảo, tránh menu nằm lơ lửng
            modal.find('.modal-body').on('scroll', () => { if (window.tinymce && tinymce.ui && tinymce.ui.FloatPanel) tinymce.ui.FloatPanel.hideAll(); });

            modal.on('hidden.bs.modal', function () {
                modal.find('select').trigger('change');
                onResetForm(modal);
            });

            $(document).on('click', '.btnEdit', function () {
                let url = $(this).data('action');
                AJAX_CRUD_MODAL.edit(function () {
                    $.getJSON(url).done(function (response) {
                        modal.find('form').attr('data-method', 'PUT').attr('data-action', url);
                        fillForm(modal, response.data_info);
                        modal.modal('show');
                    }).fail((x) => Notification_Static.errors(x.responseJSON ? x.responseJSON.message : 'Không tải được dữ liệu'));
                });
            });
        });
    </script>
@endsection
