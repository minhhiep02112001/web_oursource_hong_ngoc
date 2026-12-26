{{-- Popup đứng cố định trong màn hình: tiêu đề và nút luôn hiện, chỉ phần nội dung cuộn --}}
<style>
    #modal_form { overflow: hidden; }
    #modal_form .modal-dialog { margin-top: 20px; margin-bottom: 20px; }
    #modal_form .modal-content { display: flex; flex-direction: column; max-height: calc(100vh - 40px); }
    #modal_form .modal-head { flex: none; }
    #modal_form .modal-body { flex: 1 1 auto; min-height: 0; overflow-y: auto; overscroll-behavior: contain; }
    /* Thông báo hiện dưới thanh tiêu đề để không che nút Submit */
    body.modal-open .ui-pnotify { top: 100px !important; }
    /* Thanh cuộn mảnh, nhạt */
    #modal_form .modal-body::-webkit-scrollbar { width: 6px; }
    #modal_form .modal-body::-webkit-scrollbar-track { background: transparent; }
    #modal_form .modal-body::-webkit-scrollbar-thumb { background: #d5dae0; border-radius: 6px; }
    #modal_form .modal-body::-webkit-scrollbar-thumb:hover { background: #b3bbc4; }
    @supports not selector(::-webkit-scrollbar) { #modal_form .modal-body { scrollbar-width: thin; scrollbar-color: #d5dae0 transparent; } }
</style>
<div class="modal fade" id="modal_form" role="dialog" aria-labelledby="formModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-head" style="width: 100%; padding: 15px; border-bottom: 1px solid #e5e5e5; position:relative;display: flex;justify-content:space-between; align-items: center;">
                <h3 class="modal-title" id="formModalLabel">Thông tin</h3>
                <div style="display: inline-block;">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary btnSave">Submit</button>
                </div>
            </div>
            <div class="modal-body">
                <form method="post" enctype="multipart/form-data">
                    @yield('input_content')
                </form>
            </div>
        </div>
    </div>
</div>
