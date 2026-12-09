<?php if (!defined('ROOT_PATH')) exit('No Permission'); ?>
<style>
/* 弹窗表单：禁止横向滚动，内容适应对话框宽度 */
html, body {
    margin: 0;
    padding: 0;
    overflow-x: hidden;
    background: #fff;
}
.svc-form-page {
    box-sizing: border-box;
    width: 100%;
    max-width: 100%;
    padding: 12px 16px 8px;
    overflow-x: hidden;
}
.svc-form-page * {
    box-sizing: border-box;
}
.svc-form-page .form-row {
    display: flex;
    align-items: flex-start;
    margin-bottom: 12px;
    width: 100%;
}
.svc-form-page .form-row .lab {
    width: 96px;
    flex: none;
    padding-top: 8px;
    text-align: right;
    color: #333;
    font-size: 13px;
    line-height: 1.4;
    padding-right: 10px;
}
.svc-form-page .form-row .lab .req {
    color: #e43;
    margin-right: 2px;
}
.svc-form-page .form-row .ctl {
    flex: 1;
    min-width: 0;
}
.svc-form-page .form-control {
    width: 100%;
    max-width: 100%;
    height: 34px;
    padding: 4px 10px;
    font-size: 13px;
    border: 1px solid #d9d9d9;
    border-radius: 3px;
    background: #fff;
}
.svc-form-page textarea.form-control {
    height: auto;
    min-height: 64px;
    resize: vertical;
}
.svc-form-page .help {
    margin: 4px 0 0;
    color: #888;
    font-size: 12px;
    line-height: 1.4;
}
.svc-form-page .skill-box {
    max-height: 160px;
    overflow-y: auto;
    overflow-x: hidden;
    border: 1px solid #e5e5e5;
    border-radius: 3px;
    padding: 6px 8px;
    background: #fafafa;
}
.svc-form-page .skill-box label {
    display: block;
    font-weight: normal;
    margin: 0 0 6px;
    font-size: 13px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.svc-form-page .skill-box input {
    margin-right: 6px;
    vertical-align: middle;
}
.svc-form-page .img-one {
    display: inline-block;
    width: 72px;
    height: 72px;
    border: 1px dashed #ccc;
    border-radius: 4px;
    background: #fafafa;
    position: relative;
    overflow: hidden;
    cursor: pointer;
    vertical-align: top;
}
.svc-form-page .img-one img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.svc-form-page .img-one .ph {
    position: absolute;
    left: 0; right: 0; top: 0; bottom: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #999;
    font-size: 12px;
    text-align: center;
    padding: 4px;
    line-height: 1.3;
}
.svc-form-page .img-one input[type=file] {
    position: absolute;
    left: 0; top: 0;
    width: 100%; height: 100%;
    opacity: 0;
    cursor: pointer;
}
.svc-form-page .img-gallery {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.svc-form-page .img-gallery .g-item {
    width: 72px;
    height: 72px;
    border: 1px solid #e5e5e5;
    border-radius: 4px;
    position: relative;
    overflow: hidden;
    background: #fafafa;
}
.svc-form-page .img-gallery .g-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.svc-form-page .img-gallery .g-item .rm {
    position: absolute;
    right: 2px;
    top: 2px;
    width: 18px;
    height: 18px;
    line-height: 18px;
    text-align: center;
    background: rgba(0,0,0,.55);
    color: #fff;
    border-radius: 50%;
    font-size: 12px;
    cursor: pointer;
}
.svc-form-page .img-gallery .g-add {
    width: 72px;
    height: 72px;
    border: 1px dashed #ccc;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #999;
    font-size: 22px;
    cursor: pointer;
    position: relative;
    background: #fafafa;
}
.svc-form-page .img-gallery .g-add input[type=file] {
    position: absolute;
    left: 0; top: 0;
    width: 100%; height: 100%;
    opacity: 0;
    cursor: pointer;
}
</style>
<script>
window.SvcImgUpload = window.SvcImgUpload || {
    uploadUrl: function () {
        if (window.SYS && SYS.URL && SYS.URL.upload) return SYS.URL.upload;
        if (window.parent && parent.SYS && parent.SYS.URL && parent.SYS.URL.upload) return parent.SYS.URL.upload;
        return '/index.php?ctl=Media&met=uploadImage&typ=json';
    },
    tip: function (msg, err) {
        var tipFn = (parent && parent.Public && parent.Public.tips)
            ? parent.Public.tips
            : (window.Public && Public.tips ? Public.tips : null);
        if (tipFn) tipFn(err ? {type: 1, content: msg} : {content: msg});
        else alert(msg);
    },
    uploadFile: function (file, done) {
        if (!file) return;
        var fd = new FormData();
        fd.append('upfile', file);
        $.ajax({
            url: SvcImgUpload.uploadUrl(),
            type: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (res) {
                if (res && res.status == 200 && res.data && res.data.url) {
                    done && done(null, res.data.url);
                } else {
                    var msg = (res && res.msg) ? res.msg : '上传失败';
                    SvcImgUpload.tip(msg, true);
                    done && done(msg);
                }
            },
            error: function () {
                SvcImgUpload.tip('上传请求失败', true);
                done && done('network');
            }
        });
    },
    /** 单图：.img-one[data-input="#cover_image"] */
    bindOne: function (root) {
        $(root || document).find('.img-one').each(function () {
            var $box = $(this);
            if ($box.data('bound')) return;
            $box.data('bound', 1);
            var $file = $box.find('input[type=file]');
            var $img = $box.find('img');
            var $ph = $box.find('.ph');
            var inputSel = $box.data('input');
            var sync = function (url) {
                if (inputSel) $(inputSel).val(url || '');
                if (url) {
                    $img.attr('src', url).show();
                    $ph.hide();
                } else {
                    $img.attr('src', '').hide();
                    $ph.show();
                }
            };
            var cur = inputSel ? $(inputSel).val() : '';
            sync(cur);
            $file.on('change', function () {
                var f = this.files && this.files[0];
                if (!f) return;
                SvcImgUpload.uploadFile(f, function (err, url) {
                    if (!err) sync(url);
                    $file.val('');
                });
            });
        });
    },
    /** 多图：.img-gallery[data-input="#images_json"][data-max="6"] */
    bindGallery: function (root) {
        $(root || document).find('.img-gallery').each(function () {
            var $g = $(this);
            if ($g.data('bound')) return;
            $g.data('bound', 1);
            var inputSel = $g.data('input');
            var max = parseInt($g.data('max') || '6', 10) || 6;
            var list = [];
            try {
                var raw = inputSel ? ($(inputSel).val() || '[]') : '[]';
                list = JSON.parse(raw);
                if (!$.isArray(list)) list = [];
            } catch (e) { list = []; }

            var render = function () {
                if (inputSel) $(inputSel).val(JSON.stringify(list));
                var html = '';
                $.each(list, function (i, url) {
                    html += '<div class="g-item"><img src="' + url + '"><span class="rm" data-i="' + i + '">×</span></div>';
                });
                if (list.length < max) {
                    html += '<div class="g-add">+<input type="file" accept="image/*"></div>';
                }
                $g.html(html);
            };
            $g.on('click', '.rm', function () {
                var i = parseInt($(this).data('i'), 10);
                list.splice(i, 1);
                render();
            });
            $g.on('change', '.g-add input[type=file]', function () {
                var f = this.files && this.files[0];
                if (!f) return;
                SvcImgUpload.uploadFile(f, function (err, url) {
                    if (!err) {
                        list.push(url);
                        render();
                    }
                });
            });
            render();
        });
    },
    init: function (root) {
        this.bindOne(root);
        this.bindGallery(root);
    }
};
</script>

