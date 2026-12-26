@extends('admin._index')
@section('content')
    <section class="content-header"><h1>Cấu hình chung</h1></section>
    <section class="content">
        <form id="form_setting">
        <p class="text-muted">Bỏ trống một ô thì website dùng nội dung mặc định.</p>
        <div class="row">
            <div class="col-md-6">
                <div class="box box-default">
                    <div class="box-header with-border"><h3 class="box-title">Thương hiệu</h3></div>
                    <div class="box-body">
                        <div class="form-group">
                            <label>Tên website</label>
                            <input name="config_website[brand]" class="form-control" value="{{ site('brand') }}">
                        </div>
                        <div class="form-group">
                            <label>Dòng nhỏ dưới tên</label>
                            <input name="config_website[slogan]" class="form-control" value="{{ site('slogan') }}">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input name="config_website[email]" class="form-control" value="{{ site('email') }}">
                        </div>
                        <div class="form-group">
                            <label>Điện thoại</label>
                            <input name="config_website[phone]" class="form-control" value="{{ site('phone') }}">
                        </div>
                        <div class="form-group">
                            <label>Địa chỉ</label>
                            <input name="config_website[address]" class="form-control" value="{{ site('address') }}">
                        </div>
                        <div class="form-group">
                            <label>Giới thiệu chân trang</label>
                            <textarea name="config_website[footer_text]" class="form-control" rows="3">{{ site('footer_text') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Dòng bản quyền</label>
                            <input name="config_website[copyright]" class="form-control" value="{{ site('copyright') }}">
                        </div>
                        <div class="form-group">
                            <label>Tiêu đề SEO trang chủ</label>
                            <input name="config_website[meta_title]" class="form-control" value="{{ site('meta_title') }}">
                        </div>
                        <div class="form-group">
                            <label>Mô tả SEO trang chủ</label>
                            <textarea name="config_website[meta_description]" class="form-control" rows="3">{{ site('meta_description') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box box-default">
                    <div class="box-header with-border"><h3 class="box-title">Trang chủ</h3></div>
                    <div class="box-body">
                        <div class="form-group">
                            <label>Dòng nhỏ trên tiêu đề</label>
                            <input name="config_website[hero_eyebrow]" class="form-control" value="{{ site('hero_eyebrow') }}">
                        </div>
                        <div class="form-group">
                            <label>Phần đầu tiêu đề</label>
                            <input name="config_website[hero_title]" class="form-control" value="{{ site('hero_title') }}">
                        </div>
                        <div class="form-group">
                            <label>Phần giữa tiêu đề (chữ xanh)</label>
                            <input name="config_website[hero_title_em]" class="form-control" value="{{ site('hero_title_em') }}">
                        </div>
                        <div class="form-group">
                            <label>Phần cuối tiêu đề (chữ trắng)</label>
                            <input name="config_website[hero_title_end]" class="form-control" value="{{ site('hero_title_end') }}">
                        </div>
                        <div class="form-group">
                            <label>Đoạn giới thiệu</label>
                            <textarea name="config_website[hero_text]" class="form-control" rows="3">{{ site('hero_text') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Ảnh lớn</label>
                            <div class="parent-upload" data-field="config_website[hero_image]">
                                <input type="file" class="document_upload" name="files" accept="image/*">
                                <input type="hidden" name="config_website[hero_image]" value="{{ site('hero_image') }}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Nhãn trên ảnh</label>
                            <input name="config_website[hero_tag]" class="form-control" value="{{ site('hero_tag') }}">
                        </div>
                        <div class="form-group">
                            <label>Dòng nhỏ của nhãn</label>
                            <input name="config_website[hero_tag_note]" class="form-control" value="{{ site('hero_tag_note') }}">
                        </div>
                        <div class="form-group">
                            <label>Giới thiệu mục Món ngon</label>
                            <textarea name="config_website[food_text]" class="form-control" rows="3">{{ site('food_text') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Giới thiệu mục Bản đồ</label>
                            <textarea name="config_website[map_text]" class="form-control" rows="3">{{ site('map_text') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Giới thiệu mục Food tour</label>
                            <textarea name="config_website[tour_text]" class="form-control" rows="3">{{ site('tour_text') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Tiêu đề mục Đối tác</label>
                            <input name="config_website[partner_title]" class="form-control" value="{{ site('partner_title') }}">
                        </div>
                        <div class="form-group">
                            <label>Giới thiệu mục Đối tác</label>
                            <textarea name="config_website[partner_text]" class="form-control" rows="3">{{ site('partner_text') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="box box-default">
                    <div class="box-header with-border"><h3 class="box-title">Đặc sản Huế và Giới thiệu dự án</h3></div>
                    <div class="box-body">
                        <div class="form-group">
                            <label>Giới thiệu trang Đặc sản Huế</label>
                            <textarea name="config_website[specialty_text]" class="form-control" rows="3">{{ site('specialty_text') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>FOOD MAP HUẾ là gì?</label>
                            <textarea name="config_website[about_intro]" class="form-control" rows="5">{{ site('about_intro') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Mục tiêu của dự án</label>
                            <textarea name="config_website[about_goal]" class="form-control" rows="5">{{ site('about_goal') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Dành cho thực khách</label>
                            <textarea name="config_website[about_visitor]" class="form-control" rows="5">{{ site('about_visitor') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Dành cho quán ăn</label>
                            <textarea name="config_website[about_partner]" class="form-control" rows="5">{{ site('about_partner') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-success">Lưu cấu hình</button>
        </form>
    </section>
@endsection
@section('scripts')
    <script>
        $(function () {
            let form = $('#form_setting');
            FileUpload.init(form);
            form.on('submit', function (e) {
                e.preventDefault();
                if (FileUpload.isBusy()) return Notification_Static.warning('Ảnh đang tải lên, vui lòng đợi rồi lưu lại');
                $.post("{{ route('admin.setting') }}", form.serialize())
                    .done((r) => { form.find('.form-control-feedback').remove(); form.find('.form-group').removeClass('has-error'); Notification_Static.success(r.message); })
                    .fail((x, t, err) => AJAX_CRUD_MODAL.showErrors(form, x, err));
            });
        });
    </script>
@endsection
