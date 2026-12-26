var win = $(window),
    body = $("body"),
    doc = $(document),
    meta_csrf_token = $('meta[id="csrf_token"]'),
    csrf_cookie_name = "csrf_cookie_name",
    csrf_token_name = meta_csrf_token.attr("name"),
    csrf_token_hash = meta_csrf_token.attr("content"),
    method_modal = "",
    class_name = "post",
    slug_disable = false,
    option_TinyMCE = {
        height: "500",
        selector: "textarea.tinymce",
        entity_encoding: "raw",
        setup: function (ed) {
            ed.on("DblClick", function (e) {
                if (e.target.nodeName == "IMG") {
                    tinyMCE.activeEditor.execCommand("mceImage");
                }
            });

            ed.addButton("post_block_top", {
                type: "button",
                text: "Post Block Top",
                onclick: function () {
                    ed.insertContent('[postblock id="top"]');
                },
            });

            ed.addButton("post_block_bottom", {
                type: "button",
                text: "Post Block Bottom",
                onclick: function () {
                    ed.insertContent('[postblock id="bottom"]');
                },
            });

            ed.add;
        },
        plugins: [
            "advlist autolink autosave link image lists charmap print preview hr anchor pagebreak spellchecker template",
            "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
            "table contextmenu directionality emoticons template textcolor paste textcolor colorpicker textpattern   link image",
        ],

        toolbar1:
            "newdocument | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | styleselect formatselect fontselect fontsizeselect",
        toolbar2:
            "searchreplace | bullist numlist | outdent indent blockquote | undo redo | link unlink image media code | forecolor backcolor",
        toolbar3:
            "table | removeformat | charmap emoticons | spellchecker | template restoredraft insertfile | post_block_top post_block_bottom",
        templates: [
            {
                title: "Textbox",
                description: "Tạo Textbox",
                url:
                    window.APP_URL +
                    "public/admin/plugins/tinymce/templates/text-box.html",
            },
        ],
        rel_list: [
            { title: "Do Follow", value: "dofollow" },
            {
                title: "No Follow",
                value: "nofollow",
            },
        ], // paste_as_text: true,
        menubar: false,
        element_format: "html",
        extended_valid_elements:
            "iframe[src|width|height|name|align], embed[width|height|name|flashvars|src|bgcolor|align|play|loop|quality|allowscriptaccess|type|pluginspage]",
        toolbar_items_size: "small",
        relative_urls: false,
        remove_script_host: true,
        convert_urls: true,
        verify_html: false,
        style_formats: [
            { title: "Bold text", inline: "b" },
            {
                title: "Red text",
                inline: "span",
                styles: { color: "#ff0000" },
            },
            { title: "Red header", block: "h1", styles: { color: "#ff0000" } },
            {
                title: "Example 1",
                inline: "span",
                classes: "example1",
            },
            { title: "Example 2", inline: "span", classes: "example2" },
            { title: "Table styles" },
            {
                title: "Table row 1",
                selector: "tr",
                classes: "tablerow1",
            },
        ],
        // external_plugins: {
        //     moxiemanager:
        //         window.APP_URL + "/theme_admin/plugins/moxiemanager/plugin.js",
        // },
    },
    datatables_columns = [];

var colors = ["#f44336", "#fbc02d", "#4caf50"];
var button_success = "btn m-btn--pill m-btn--air btn-outline-success";
var button_danger = "btn m-btn--pill m-btn--air btn-outline-danger";
var button_warning = "btn m-btn--pill m-btn--air btn-outline-warning";
var success = "form-group has-success";
var warning = "form-group has-warning";
var danger = "form-group has-danger";

var text_danger = "form-control text-danger";
var text_success = "form-control text-success";
var text_warning = "form-control text-warning";
var SEO = {
    meta_title: function () {
        let _this = $('input[name="meta_title"]');
        if (_this.length > 0) {
            _this.closest("div").removeClass();
            let c_title = _this.val().length;
            let l_title = $("span.count-title");
            $(l_title).html(c_title);
            if (c_title >= 40 && c_title <= 80) {
                _this.closest("div").addClass(success);
            } else if (c_title >= 25 && c_title < 40) {
                _this.closest("div").addClass(warning);
            } else {
                _this.closest("div").addClass(danger);
            }
            let seo_title = _this.val();
            $(".gg-title").html(seo_title);
        }
    },
    meta_description: function () {
        let _this = $('textarea[name="meta_description"]');
        if (_this.length > 0) {
            _this.closest("div").removeClass();
            let c_desc = _this.val().length;
            let l_desc = $("span.count-desc");
            $(l_desc).html(c_desc);
            if (c_desc >= 120 && c_desc <= 150) {
                _this.closest("div").addClass(success);
            } else if (c_desc >= 90 && c_desc < 120) {
                _this.closest("div").addClass(warning);
            } else {
                _this.closest("div").addClass(danger);
            }
            let seo_desc = _this.val();
            $(".gg-desc").html(seo_desc);
        }
    },
    meta_keyword: function () {
        let _this = $('input[name="meta_keyword"]');
        if (_this.length > 0) {
            _this.closest("div").removeClass();
            let c_key = _this.val().length;
            let l_key = $("span.count-key");
            $(l_key).html(c_key);
            if (c_key >= 10) {
                _this.closest("div").addClass(success);
            } else if (c_key >= 6 && c_key < 10) {
                _this.closest("div").addClass(warning);
            } else {
                _this.closest("div").addClass(danger);
            }
            let seo_key = _this.val();
            $(".gg-result").val(seo_key);
        }
    },
    generate_slug: function (title, ele) {
        let slug;
        if (slug_disable) {
            return;
        }
        slug = title.toLowerCase();
        slug = slug.replace(/\//gim, "-");
        slug = slug.replace(/á|à|ả|ạ|ã|ă|ắ|ằ|ẳ|ẵ|ặ|â|ấ|ầ|ẩ|ẫ|ậ/gi, "a");
        slug = slug.replace(/é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ/gi, "e");
        slug = slug.replace(/i|í|ì|ỉ|ĩ|ị/gi, "i");
        slug = slug.replace(/ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ/gi, "o");
        slug = slug.replace(/ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự/gi, "u");
        slug = slug.replace(/ý|ỳ|ỷ|ỹ|ỵ/gi, "y");

        slug = slug.replace(/đ/gi, "d");
        slug = slug.replace(
            /\`|\~|\!|\@|\#|\||\$|\%|\^|\&|\*|\(|\)|\+|\=|\,|\.|\/|\?|\>|\<|\'|\"|\:|\;|_/gi,
            ""
        );
        // slug = slug.replace(/[^a-zA-Z0-9 ]/g, "");
        slug = slug.replace(/ /gi, "-");
        slug = slug.replace(/\-\-\-\-\-/gi, "-");
        slug = slug.replace(/\-\-\-\-/gi, "-");
        slug = slug.replace(/\-\-\-/gi, "-");
        slug = slug.replace(/\-\-/gi, "-");
        slug = "@" + slug + "@";
        slug = slug.replace(/\@\-|\-\@|\@/gi, "");
        slug = slug.replace(/\s/g, "-");
        ele.val(slug);
    },
    init_slug: function () {
        let elementTitle = $('input[name="title"]');
        let elementSlug = $('input[name="slug"]');
        elementTitle.on("paste", function () {
            setTimeout(function () {
                SEO.generate_slug(elementTitle.val(), elementSlug);
            }, 500);
        });
        elementTitle.on("keyup", function () {
            SEO.generate_slug(elementTitle.val(), elementSlug);
        });
    },
    init: function () {
        SEO.init_slug();

        let cgg = $(".gg_1").text().split("").join("</span><span>");
        $(".gg_1").html(cgg);
        SEO.meta_title();
        SEO.meta_description();
        SEO.meta_keyword();
        $('input[name="meta_title"]').keyup(function () {
            SEO.meta_title($(this));
        });
        $('input[name="slug"]').keyup(function () {
            $(".gg-url").html(window.APP_URL + "/" + $(this).val());
        });
        $('input[name="meta_keyword"]').keyup(function () {
            SEO.meta_keyword($(this));
        });
        $('textarea[name="meta_description"]').keyup(function () {
            SEO.meta_description($(this));
        });
        $(".gg-url").html(window.APP_URL + $('input[name$="slug"]').val());
    },
};

function generate_slug_from_title(title) {
    let slug;
    slug = title.toLowerCase();
    slug = slug.replace(/\//gim, "-");
    slug = slug.replace(/á|à|ả|ạ|ã|ă|ắ|ằ|ẳ|ẵ|ặ|â|ấ|ầ|ẩ|ẫ|ậ/gi, "a");
    slug = slug.replace(/é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ/gi, "e");
    slug = slug.replace(/i|í|ì|ỉ|ĩ|ị/gi, "i");
    slug = slug.replace(/ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ/gi, "o");
    slug = slug.replace(/ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự/gi, "u");
    slug = slug.replace(/ý|ỳ|ỷ|ỹ|ỵ/gi, "y");
    slug = slug.replace(/đ/gi, "d");
    // slug = slug.replace(/[^a-zA-Z0-9 ]/g, "");
    slug = slug.replace(/ /gi, "-");
    slug = slug.replace(/\-\-\-\-\-/gi, "-");
    slug = slug.replace(/\-\-\-\-/gi, "-");
    slug = slug.replace(/\-\-\-/gi, "-");
    slug = slug.replace(/\-\-/gi, "-");
    slug = "@" + slug + "@";
    slug = slug.replace(/\@\-|\-\@|\@/gi, "");
    slug = slug.replace(/\s/g, "-");
    return slug;
}

// This notice is used as a tooltip.
var make_tooltip = function () {
    tooltip = new PNotify({
        title: "Tooltip",
        text: "I'm not in a stack. I'm positioned like a tooltip with JavaScript.",
        hide: false,
        buttons: {
            closer: false,
            sticker: false,
        },
        history: {
            history: false,
        },
        animate_speed: 100,
        opacity: 0.9,
        icon: "ui-icon ui-icon-comment", // Setting stack to false causes PNotify to ignore this notice when positioning.
        stack: false,
        auto_display: false,
    });
    // Remove the notice if the user mouses over it.
    tooltip.get();
    // tooltip.get().mouseout(function(){
    //     tooltip.remove();
    // });
};
// I put it in a function so I could show the source easily.
make_tooltip();
// Hàm thông báo:
var Notification_Static = {
    success: function (message) {
        PNotify.prototype.options.styling = "bootstrap3";
        new PNotify({
            title: "Thành công",
            type: "success",
            icon: "glyphicon glyphicon-ok",
            text: message,
            destroy: true,
            mouseReset: true,
            remove: true,
            timer: 200,
            hideDuration: 200,
            placement: {
                from: "top",
                align: "right",
            },
        });
    },
    warning: function (message) {
        PNotify.prototype.options.styling = "bootstrap3";
        new PNotify({
            title: "Cảnh báo",
            type: "warning",
            icon: "glyphicon glyphicon-warning-sign",
            text: message,
            timer: 200,
            remove: true,
            hideDuration: 200,
            placement: {
                from: "top",
                align: "right",
            },
            onClosed: true,
            icon_type: "class",
        });
        return;
    },

    errors: function (message, status = "") {
        PNotify.prototype.options.styling = "bootstrap3";
        new PNotify({
            title: "Lỗi " + status,
            type: "error",
            remove: true,
            icon: "glyphicon glyphicon-remove-sign",
            text: message,
            placement: {
                from: "top",
                align: "right",
            },
            timer: 200,
            hideDuration: 200,
        });
        return;
    },
};

/*Function CRUD Modal*/
var AJAX_CRUD_MODAL = {
    open: function () {
        let modal_form = $("#modal_form");
        modal_form.on("shown.bs.modal", function (e) {
            // body.addClass('fixed');
            SEO.init();
            if ($(this).find("input").length > 0) {
                FileUpload.init(this);
            }
            let diaLogScroll = modal_form,
                diaLogScrollHeight = diaLogScroll
                    .find(".modal-header")
                    .height(),
                diaLogScrollFooter = diaLogScroll.find(".modal-footer");
            diaLogScroll
                .find(".modal-footer")
                .addClass("modal-footer-top-button");
            diaLogScroll.scroll(function () {
                if (diaLogScroll.scrollTop() <= diaLogScrollHeight + 35) {
                    diaLogScrollFooter.addClass("modal-footer-top-button");
                } else {
                    diaLogScrollFooter.removeClass("modal-footer-top-button");
                }
            });
        });
    },
    close: function () {
        $("#modal_form").on("hidden.bs.modal", function (e) {
            body.removeClass("fixed");
            window.onbeforeunload = null;
            $(this).find("form").trigger("reset");
            $(this).find(".parent-upload input[type=hidden]").remove();

            $(this)
                .find(".select2_suggest")
                .each(function (index, element) {
                    $(element).select2("destroy");
                });

            $(this)
                .find("input[type=hidden]")
                .each(function (index, element) {
                    if (!$(element).hasClass(".not_reload")) $(element).val("");
                });
            FileUpload.destroy(this);
            $(this)
                .find("input.not_reload")
                .each(function (index, e) {
                    console.log(index, e);
                    $(e).val($(e).attr("data-value"));
                });

            $(this).find(".select2_suggest").empty().trigger("change");
            $(this).find("div.form-control-feedback").remove();
            $(this).find(".form-group").removeClass("has-error");
            $(this).find('[name="username"]').attr("disabled", false);
            $(this).find(".form-group").removeClass("has-danger");

            $(this).find('ul[role="tablist"] li a').removeClass("active show");
            $(this)
                .find('ul[role="tablist"] li:first-child a')
                .trigger("click")
                .addClass("active show");

            for (var j = 0; j < tinyMCE.editors.length; j++) {
                tinymce.get(tinyMCE.editors[j].id).setContent("");
            }
        });
    },
    disable_close: function () {
        $("#modal_form").modal({
            backdrop: "static",
            keyboard: false,
            show: false,
        });
    },
    add: function () {
        slug_disable = false;
        // if (class_name == 'post' || class_name == 'page') {
        //     tinymce.get('content').setContent('');
        // }
        // if (class_name == 'story') {
        //     tinymce.get('description').setContent('');
        // }
        $("#modal_form").modal("show");
        return false;
    },
    edit: function (func) {
        slug_disable = true;

        return func();
    },
    viewRevision: function (func) {
        return func();
    },
    save: function () {
        let modal_form = $("#modal_form");
        if (FileUpload.isBusy()) {
            Notification_Static.warning("Ảnh đang tải lên, vui lòng đợi rồi lưu lại");
            return false;
        }
        let url = modal_form.find("form").attr("data-action");
        let method = modal_form.find("form").attr("data-method");
        modal_form.find(".btnSave").attr("disabled", true);

        if (tinyMCE.editors.length > 0) {
            for (let j = 0; j < tinyMCE.editors.length; j++) {
                let idInput = tinyMCE.editors[j].id;
                let content = tinymce.get(idInput).getContent();
                $('[name="' + idInput + '"]').val(content);
            }

            AJAX_CRUD_MODAL.getCountWordTinymce();
        }
        $.ajax({
            url: url,
            type: method,
            data: modal_form.find("form").serialize(),
            dataType: "JSON",
            beforeSend: function () {},
            success: function (data) {
                $(".form-control-feedback").remove();
                $(".form-group").removeClass("has-danger");
                if (data.status == "success") {
                    Notification_Static.success(data.message);
                } else if (data.status == "warning") {
                    Notification_Static.warning(data.message);
                }
                modal_form.modal("hide");
                modal_form.find(".btnSave").attr("disabled", false);
                DatatablesServerSide.initReload();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.log(jqXHR);
                console.log(textStatus);
                console.log(errorThrown);
                AJAX_CRUD_MODAL.showErrors(modal_form, jqXHR, errorThrown);
                modal_form.find(".btnSave").attr("disabled", false);
            },
        });
        return false;
    },
    // Hiện lỗi nhập liệu (422) ngay dưới từng ô; lỗi khác thì hiện thông báo của máy chủ
    showErrors: function (form, jqXHR, errorThrown) {
        let response = jqXHR.responseJSON || {};
        form.find(".form-control-feedback").remove();
        form.find(".form-group").removeClass("has-error");
        if (jqXHR.status !== 422 || !response.errors) {
            Notification_Static.errors(response.message || jqXHR.status + ": " + errorThrown);
            return;
        }
        let messages = [];
        $.each(response.errors, function (key, list) {
            // stops.0.title => stops[0][title]
            let name = key.split(".").map((part, i) => (i ? "[" + part + "]" : part)).join("");
            let input = form.find('[name="' + name + '"]').first();
            messages.push(list[0]);
            let group = input.closest(".form-group").addClass("has-error");
            $('<div class="form-control-feedback help-block" style="position:static;width:auto;height:auto;text-align:left;line-height:1.4"></div>').text(list[0]).appendTo(group);
        });
        Notification_Static.errors($("<div>").text(messages[0]).html());
    },
    saveDraft: function () {
        let modal_form = $("#modal_form");
        let url;

        modal_form.find(".btnSave").attr("disabled", true);
        modal_form.find(".btnSaveDraft").attr("disabled", true);
        let id = modal_form.find('input[name="id"]').val();
        if (modal_form.find('input[name="id"]').val() == 0) {
            url = url_ajax_add_post_private;
        } else {
            url = url_ajax_add_draft;
        }

        if (tinyMCE.editors.length > 0) {
            for (let j = 0; j < tinyMCE.editors.length; j++) {
                let idInput = tinyMCE.editors[j].id;
                let content = tinymce.get(idInput).getContent();
                $('[name="' + idInput + '"]').val(content);
            }

            AJAX_CRUD_MODAL.getCountWordTinymce();
        }
        $.ajax({
            url: url,
            type: "POST",
            data: modal_form.find("form").serialize(),
            dataType: "JSON",
            beforeSend: function () {
                $(".form-control-feedback").remove();
                $(".form-group").removeClass("has-danger");
            },
            success: function (data) {
                toastr[data.type](data.message);
                if (data.type === "warning") {
                    $.each(data.validation, function (i, val) {
                        let input = $('[name^="' + i + '"]');
                        if (input.parent().hasClass("input-group")) {
                            input.closest(".input-group").after(val);
                        } else {
                            input.after(val);
                        }
                        input.addClass("form-control-danger");
                        input.closest(".form-group").addClass("has-danger");
                    });
                } else {
                    modal_form.find('input[name="id"]').val(data.post_id);
                }
                modal_form.find(".btnSave").attr("disabled", false);
                modal_form.find(".btnSaveDraft").attr("disabled", false);
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.log(jqXHR);
                console.log(textStatus);
                console.log(errorThrown);
                Notification_Static.errors(jqXHR.status + ": " + errorThrown);
                modal_form.find(".btnSave").attr("disabled", false);
                modal_form.find(".btnSaveDraft").attr("disabled", false);
            },
        });
        return false;
    },
    delete: function () {
        return false;
    },
    tinymce: function () {
        tinymce.init(option_TinyMCE);
    },
    getCountWordTinymce: function () {
        if ($('[name="total_word"]').length > 0) {
            let wordcount = tinyMCE.activeEditor.plugins.wordcount;
            $('[name="total_word"]').val(wordcount.getCount());
        }
    },
    summernote: function () {
        $(".summernote").summernote({ height: 150 });
    },
    init: function () {
        AJAX_CRUD_MODAL.disable_close();
        AJAX_CRUD_MODAL.open();
        AJAX_CRUD_MODAL.close();

        // doc.on('click', '.btnReload', function (e) {
        //     e.preventDefault();
        //     AJAX_DATATABLES.reload();
        // });

        doc.on("click", ".btnAddForm", function (e) {
            e.preventDefault();
            let method = $(this).data("method");
            let action = $(this).data("action");
            $("#modal_form")
                .find("form")
                .attr("data-method", method)
                .attr("data-action", action);
            AJAX_CRUD_MODAL.add();
        });
        doc.on("click", ".btnDeleteAll", function (ev) {
            ev.preventDefault();
            let listChecked = table.getSelectedRecords();
            if (listChecked.length == 0) {
                toastr.warning("Vui lòng chọn bản ghi bạn muốn xóa !");
                return false;
            }

            swal({
                title: "Bạn có chắc chắn xóa những bản ghi này ?",
                text: "Bạn không thể khôi phục những bản ghi này sau khi xóa!",
                type: "warning",
                showCancelButton: !0,
                confirmButtonText: "Đúng, Xóa ngay !",
                cancelButtonText: "Không, Hủy nó !",
                reverseButtons: !0,
            }).then(function (e) {
                let ids = [];
                $.each(listChecked, function (i, v) {
                    ids.push($(v).find('input[type="checkbox"]').val());
                });
                if (ids) {
                    if (e.value) {
                        $.each(ids, function (index) {
                            $.ajax({
                                url: url_ajax_delete,
                                type: "POST",
                                data: { id: ids[index] },
                                dataType: "JSON",
                                success: function (data) {
                                    if (data.type) {
                                        toastr[data.type](data.message);
                                    }
                                    if (data.type === "success") {
                                        e.value
                                            ? swal(
                                                  "Xóa thành công!",
                                                  "Những bản ghi bạn chọn đã được xóa.",
                                                  "success"
                                              )
                                            : "cancel" === e.dismiss &&
                                              swal(
                                                  "Hủy bỏ thành công !",
                                                  "Bản ghi của bạn đã được an toàn :)",
                                                  "warning"
                                              );
                                    }
                                    AJAX_DATATABLES.reload();
                                },
                                error: function (
                                    jqXHR,
                                    textStatus,
                                    errorThrown
                                ) {
                                    Notification_Static.errors(
                                        jqXHR.status + ": " + errorThrown
                                    );
                                    console.log(errorThrown);
                                    console.log(textStatus);
                                    console.log(jqXHR);
                                },
                            });
                        });
                    } else {
                        Notification_Static.warning(
                            "Bản ghi của bạn đã được an toàn !!!"
                        );
                    }
                }
            });
        });

        doc.on("change", ".updateSort", function (ev) {
            ev.preventDefault();
            let id = $(this).closest("tr").find('input[type="checkbox"]').val();
            let field = $(this).attr("name");
            let value = $(this).val();
            $.ajax({
                url: url_ajax_update_field,
                type: "POST",
                data: { id: id, field: field, value: value },
                dataType: "JSON",
                success: function (data) {
                    if (data.type) {
                        toastr[data.type](data.message);
                    }
                    AJAX_DATATABLES.reload();
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.log(errorThrown);
                    console.log(textStatus);
                    console.log(jqXHR);
                },
            });
        });

        doc.on("click", ".btnSave", function (e) {
            e.preventDefault();
            AJAX_CRUD_MODAL.save();
        });
        doc.on("click", ".btnSaveDraft", function (e) {
            e.preventDefault();
            AJAX_CRUD_MODAL.saveDraft();
        });
        $(".number").keyup(function () {
            var number = $(this)
                .val()
                .replace(/[^0-9]/g, "");
            $(this).val(number);
        });
    },
};
/*Function CRUD Modal*/
/*Đây là các Function để dùng chung*/
var FUNC = {
    getParam: function (param) {
        let url_string = window.location.href;
        let url = new URL(url_string);
        let c = url.searchParams.get(param);
        return c;
    },
    imgError: (image) => {
        image.onerror = "";
        image.src = window.APP_URL + "public/admin/images/default.jpg";
        return true;
    },
    getImageThumb: (thumbnail) => {
        let src = media_url + thumbnail;
        return src;
    },

    showGallery: function (element, data) {
        if (data !== null && data.length > 0) {
            $.each(JSON.parse(data), function (i, v) {
                $(element).append(FUNC.itemGallery(i + 1, v));
            });
        }
    },
    itemGallery: function (count, urlImageResponse) {
        return (html =
            "<div class='item_gallery item_" +
            count +
            "' data-count='" +
            count +
            "'>" +
            "<img src='" +
            media_url +
            "/" +
            urlImageResponse +
            "' id='item_" +
            count +
            "' height='120' class='img-thumbnail'>" +
            "<input type='hidden' name='album[]' value='" +
            urlImageResponse +
            "' >" +
            "<span class='fa fa-times removeInput' onclick='this.parentNode.remove()'></span>" +
            "</div>");
    },
    getCookie: function (name) {
        var value = "; " + document.cookie;
        var parts = value.split("; " + name + "=");
        if (parts.length == 2) return parts.pop().split(";").shift();
    },
    getYoutubeKey: function (url) {
        var rx =
            /^.*(?:(?:youtu\.be\/|v\/|vi\/|u\/\w\/|embed\/)|(?:(?:watch)?\?v(?:i)?=|\&v(?:i)?=))([^#\&\?]*).*/;
        if (url) var arr = url.match(rx);
        if (arr) return arr[1];
    },
    ajaxShowRequest: function (formData, jqForm, options) {
        jqForm
            .find('[type="submit"]')
            .append(
                '<i class="fa fa-spinner fa-spin ml-2" style="fonts-size:24px;color: #ffffff;"></i>'
            );
        if (tinyMCE.editors.length > 0) {
            for (let j = 0; j < tinyMCE.editors.length; j++) {
                let idInput = tinyMCE.editors[j].id;
                let content = tinymce.get(idInput).getContent();
                $('[name="' + idInput + '"]').val(content);
            }
        }
        //let queryString = $.param(formData);
        return true;
    },
    ajaxShowResponse: function (response, statusText, xhr, $form) {
        if (response.csrf_form) {
            $form
                .find('input[name="' + response.csrf_form.csrf_name + '"]')
                .val(response.csrf_form.csrf_value);
            $('meta[name="csrf_form_token"]').attr(
                "content",
                response.csrf_form.csrf_value
            );
        }
        $form.find(".fa-spin").remove();
        if (typeof response.type !== "undefined") {
            toastr[response.type](response.message);
            if (response.type === "warning") {
                $form.find(".form-group").removeClass("has-danger");
                $form.find(".form-control-feedback").html("");
                $.each(response.validation, function (key, val) {
                    $form
                        .find('[name="' + key + '"]')
                        .after(val)
                        .parent()
                        .addClass("has-danger");
                });
            } else {
                $form.find(".form-group").removeClass("has-danger");
                $form.find(".form-control-feedback").html("");
                //$form.reset();
                setTimeout(function () {
                    location.reload();
                }, 1500);
                // setTimeout(function () {
                //     if(response.url_redirect) location.href = response.url_redirect;
                // },2000);
            }
        }
    },
    ajaxShowError: function () {
        toastr["error"]("The action you have requested is not allowed.");
    },
    clearCacheDb: function () {
        $.ajax({
            type: "GET",
            url: base_admin_url + "setting/ajax_clear_cache_db",
            dataType: "json",
            success: function (response) {
                if (typeof response.type !== "undefined") {
                    toastr[response.type](response.message);
                }
            },
        });
        return false;
    },
    clearCacheFile: function () {
        $.ajax({
            type: "GET",
            url: base_admin_url + "setting/delete_cache_file",
            dataType: "json",
            success: function (response) {
                if (typeof response.type !== "undefined") {
                    toastr[response.type](response.message);
                }
            },
        });
        return false;
    },
    clearCacheImage: function () {
        $.ajax({
            type: "GET",
            url: base_admin_url + "setting/ajax_clear_cache_image",
            dataType: "json",
            success: function (response) {
                if (typeof response.type !== "undefined") {
                    toastr[response.type](response.message);
                }
            },
        });
        return false;
    },
};
/*Đây là các Event Function để dùng chung*/
var UI = {
    activeMenu: function () {
        $('ul>li a[href="' + window.location.href + '"]')
            .parent()
            .addClass("m-menu__item--active")
            .closest(".m-menu__item--submenu")
            .addClass("m-menu__item--open m-menu__item--expanded");
    },
    ajaxFormSettingSubmit: function () {
        $('form[method="post"]').ajaxForm({
            url: url_ajax_setting_update,
            beforeSubmit: FUNC.ajaxShowRequest, // pre-submit callback
            success: FUNC.ajaxShowResponse, // post-submit callback
            type: "POST", // 'get' or 'post', override for form's 'method' attribute
            dataType: "JSON", // 'xml', 'script', or 'json' (expected server response type)
            clearForm: false, // clear all form fields after successful submit
            resetForm: true, // reset the form after successful submit
        });
    },
    ajaxFormSubmit: function () {
        $('form[method="post"]').ajaxForm({
            //target:        '#output1',   // target element(s) to be updated with server response
            beforeSubmit: FUNC.ajaxShowRequest, // pre-submit callback
            success: FUNC.ajaxShowResponse, // post-submit callback
            type: "POST", // 'get' or 'post', override for form's 'method' attribute
            dataType: "JSON", // 'xml', 'script', or 'json' (expected server response type)
            clearForm: false, // clear all form fields after successful submit
            resetForm: true, // reset the form after successful submit
            // $.ajax options can be used here too, for example:
        });
    },

    bootstrapSwitch: function () {
        $("[data-switch=true]").bootstrapSwitch();
    },
    init: function () {
        UI.activeMenu();
        // UI.bootstrapSwitch();
    },
};
jQuery(function ($) {
    UI.init();
});

var FileUpload = (function () {
    // Register FilePond plugins
    FilePond.registerPlugin(FilePondPluginImagePreview);

    var ponds = [];

    var _componentFileUpload = function (dom) {
        if (!$ || !FilePond) {
            return;
        }

        // Initialize FilePond for each input with class 'document_upload'
        $(dom)
            .find(".document_upload")
            .each(function () {
                const inputElement = this;
                let self = $(this);

                let parentUpload = $(inputElement).closest(".parent-upload");
                let isMultiUpload = $(inputElement).attr("multiple")
                    ? true
                    : false;
                let fieldName = parentUpload.attr("data-field");
                let files = [];
                if (!isMultiUpload) {
                    let _file = $(parentUpload)
                        .find(`input[name="${fieldName}"]`)
                        .val();
                    if (_file && _file != "") files.push(filesConfig(_file));
                } else {
                    $(parentUpload)
                        .find(`input[name="${fieldName}"]`)
                        .each(function () {
                            let _file = $(this).val();
                            files.push(filesConfig(_file));
                        });
                }

                const pond = FilePond.create(inputElement, {
                    files: files,
                    allowMultiple: inputElement.hasAttribute("multiple"),
                    maxParallelUploads: 10,
                    checkValidity: true,
                    forceRevert: true,
                    server: {
                        url: "",
                        timeout: 60000,
                        checkValidity: true,
                        forceRevert: true,
                        process: {
                            url: window.SERVICE_UPLOAD_FILE,
                            method: "POST",
                            headers: {
                                Accept: "application/json",
                                "X-CSRF-TOKEN": $(
                                    'meta[name="csrf_token"]'
                                ).attr("content"),
                            },
                            withCredentials: false,
                            onload: (response) => {
                                response = JSON.parse(response);
                                if (response.error) {
                                    alert(response.message);
                                    return;
                                }
                                parentUpload.append(
                                    `<input type="hidden" name="${fieldName}" value="${response.path}">`
                                );
                                return response.path;
                            },
                            onerror: (response) => {
                                let message = "Không tải được ảnh";
                                try { message = JSON.parse(response).message || message; } catch (e) {}
                                Notification_Static.errors(message);
                            }, //,
                        },
                        revert: null,
                        restore: null,
                        // Ảnh đã lưu có thể là đường dẫn trong máy chủ hoặc link ngoài
                        load: (source, load, error, progress, abort) => {
                            let controller = new AbortController();
                            let url = /^https?:/i.test(source) ? source : window.MEDIA_URL + "/" + source;
                            fetch(url, { signal: controller.signal })
                                .then((r) => (r.ok ? r.blob() : Promise.reject(r.status)))
                                .then(load)
                                .catch((e) => error(String(e)));
                            return { abort: () => { controller.abort(); abort(); } };
                        },
                        fetch: null,
                    },
                    onremovefile: (error, file) => {
                        files = self.filepond("getFiles");
                        // xoa input file cu
                        parentUpload
                            .find(`input[name="${fieldName}"]`)
                            .remove();
                        $.each(files, function (idx, item) {
                            parentUpload.append(
                                `<input type="hidden" name="${fieldName}" value="${item.serverId}">`
                            );
                        });
                    },
                });
                ponds.push(pond);
            });
        console.log("FilePond instances đã được khởi tạo.");
    };
    var filesConfig = function (url) {
        return {
            source: decodeURIComponent(url),
            options: {
                type: "local",
            },
        };
    };
    var _destroyFilePond = function (dom) {
        // Destroy all FilePond instances
        ponds.forEach((pond) => {
            pond.destroy();
        });
        ponds = [];
        console.log("FilePond instances đã được phá hủy.");
    };

    return {
        init: function (parentDom) {
            _componentFileUpload(parentDom);
        },
        destroy: function (parentDom) {
            _destroyFilePond(parentDom);
        },
        // Còn ảnh đang chờ hoặc đang tải lên máy chủ
        isBusy: function () {
            // Ảnh tải xong thì có serverId; ảnh lỗi thì không chặn vì đã có thông báo riêng
            let failed = [FilePond.FileStatus.LOAD_ERROR, FilePond.FileStatus.PROCESSING_ERROR];
            return ponds.some((pond) => pond.getFiles().some((file) => file.origin === FilePond.FileOrigin.INPUT && !file.serverId && !failed.includes(file.status)));
        },
    };
})();

$(document).ready(function () {
    $(document).ready(function () {
        $(".select2").select2({
            width: "100%",
        });
    });
    // if (user_id != 1) {
    //     let jsonData = JSON.parse(permission_all);
    //     $('.m-menu__subnav .m-menu__item .m-menu__link').addClass('d-none-menu');
    //     $('.m-menu__item--submenu').addClass('d-none');
    //     $.each(jsonData, function(key, val) {
    //         let menuElementMain = $('.m-menu__subnav .m-menu__item .m-menu__link[data-type="' + key + '"]');
    //         menuElementMain.removeClass('d-none-menu');
    //         menuElementMain.parent().parent().parent().parent().removeClass('d-none');
    //     });
    // }
});
