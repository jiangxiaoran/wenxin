<?php if (!defined('ROOT_PATH')) exit('No Permission'); ?>
<style>
html, body { margin: 0; padding: 0; overflow-x: hidden; background: #fff; }
.hx-form { box-sizing: border-box; padding: 12px 16px 8px; font-size: 13px; }
.hx-form * { box-sizing: border-box; }
.hx-row { display: flex; align-items: flex-start; margin-bottom: 12px; }
.hx-row .lab { width: 120px; flex: none; padding: 8px 10px 0 0; text-align: right; color: #333; line-height: 1.4; }
.hx-row .lab .req { color: #e43; margin-right: 2px; }
.hx-row .ctl { flex: 1; min-width: 0; }
.hx-form .form-control { width: 100%; height: 34px; padding: 4px 10px; font-size: 13px; border: 1px solid #d9d9d9; border-radius: 3px; }
.hx-form textarea.form-control { height: auto; min-height: 70px; resize: vertical; }
.hx-form textarea.mono { font-family: Consolas, monospace; font-size: 12px; }
.hx-form textarea.rich { min-height: 160px; }
.hx-help { margin: 4px 0 0; color: #888; font-size: 12px; line-height: 1.4; }
.hx-img { display: inline-block; width: 88px; height: 66px; border: 1px dashed #ccc; border-radius: 4px; background: #fafafa center/cover no-repeat; position: relative; cursor: pointer; vertical-align: top; }
.hx-img span { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; color: #999; font-size: 12px; }
.hx-img input[type=file] { position: absolute; left: 0; top: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; }
.hx-img-url { display: inline-block; width: calc(100% - 100px); margin-left: 8px; vertical-align: top; }
.hx-tags label { font-weight: normal; margin: 0 14px 6px 0; display: inline-block; }
.hx-items { width: 100%; border-collapse: collapse; }
.hx-items th, .hx-items td { border: 1px solid #eee; padding: 4px; vertical-align: top; }
.hx-items th { background: #fafafa; font-weight: normal; color: #666; }
.hx-items input, .hx-items select, .hx-items textarea { width: 100%; border: 1px solid #e3e3e3; border-radius: 2px; padding: 3px 5px; font-size: 12px; }
.hx-items textarea { min-height: 32px; resize: vertical; }
.hx-items .ops a { display: inline-block; margin: 0 2px; color: #2EA353; cursor: pointer; }
</style>
<div class="hx-form"><form id="hx-form" onsubmit="return false;"><div id="hx-fields">加载中…</div></form></div>
<script>
$(function () {
    var api = frameElement && frameElement.api;
    var data = (api && api.data) || {};
    var META = data.meta;
    var ID = data.id || 0;
    var P = (parent && parent.Public) ? parent.Public : Public;
    var tip = function (m, e) { P.tips(e ? {type: 1, content: m || '失败'} : {content: m || '成功'}); };
    var url = function (met) { return SYS.CONFIG.index_url + '?ctl=Hometown_Manage&met=' + met + '&entity=' + META.entity + '&typ=json'; };
    var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]; }); };
    var uploadUrl = function () {
        if (window.SYS && SYS.URL && SYS.URL.upload) return SYS.URL.upload;
        if (parent && parent.SYS && parent.SYS.URL && parent.SYS.URL.upload) return parent.SYS.URL.upload;
        return '/index.php?ctl=Media&met=uploadImage&typ=json';
    };
    var upload = function (file, done) {
        var fd = new FormData(); fd.append('upfile', file);
        $.ajax({url: uploadUrl(), type: 'POST', data: fd, processData: false, contentType: false, dataType: 'json',
            success: function (res) { if (res && res.status == 200 && res.data && res.data.url) done(res.data.url); else tip((res && res.msg) || '上传失败', true); },
            error: function () { tip('上传请求失败', true); }});
    };

    // ---------------- 附件 ----------------
    var fileRow = function (a) {
        return '<li style="margin:4px 0" data-url="' + esc(a.url) + '" data-size="' + esc(a.size || 0) + '">' +
            '<input class="form-control f-name" style="display:inline-block;width:60%" value="' + esc(a.name) + '" placeholder="附件名称"> ' +
            '<a href="' + esc(a.url) + '" target="_blank">查看</a> <a href="javascript:;" class="f-del" style="color:#c00">移除</a></li>';
    };
    var uploadFileUrl = function () { return uploadUrl().replace('met=uploadImage', 'met=uploadFile'); };

    // ---------------- 子项编辑器 ----------------
    var itemTypes = {};
    var itemRow = function (it) {
        it = it || {item_type: 'NODE'};
        var opts = '';
        $.each(itemTypes, function (k, v) { opts += '<option value="' + k + '"' + (it.item_type === k ? ' selected' : '') + '>' + esc(v) + '</option>'; });
        return '<tr>' +
            '<td style="width:96px"><select class="i-type">' + opts + '</select></td>' +
            '<td style="width:96px"><input class="i-era" placeholder="年代标签" value="' + esc(it.era_label) + '"></td>' +
            '<td style="width:64px"><input class="i-year" type="number" placeholder="年份" value="' + esc(it.year_value || '') + '"></td>' +
            '<td><input class="i-title" placeholder="标题" value="' + esc(it.title) + '"><textarea class="i-text" placeholder="说明">' + esc(it.text) + '</textarea></td>' +
            '<td style="width:140px"><input class="i-image" placeholder="图片URL" value="' + esc(it.image) + '"><input class="i-ref" type="number" placeholder="关联内容ID" value="' + esc(it.ref_content_id || '') + '"></td>' +
            '<td class="ops" style="width:64px"><a class="i-up" title="上移">↑</a><a class="i-down" title="下移">↓</a><a class="i-del" title="删除">✕</a></td></tr>';
    };
    var collectItems = function ($t) {
        var list = [];
        $t.find('tbody tr').each(function () {
            var $r = $(this);
            list.push({item_type: $r.find('.i-type').val(), era_label: $r.find('.i-era').val(), year_value: $r.find('.i-year').val(),
                title: $r.find('.i-title').val(), text: $r.find('.i-text').val(), image: $r.find('.i-image').val(), ref_content_id: $r.find('.i-ref').val()});
        });
        return list;
    };

    // ---------------- 渲染字段 ----------------
    var render = function (row) {
        var html = '';
        $.each(META.fields, function (_, f) {
            if (f.create_only && ID) return;
            var v = row[f.name];
            if ((v === undefined || v === null) && !ID && f['default'] !== undefined) v = f['default'];
            if (v === undefined || v === null) v = '';
            var name = esc(f.name), ctl = '';
            switch (f.type) {
                case 'textarea': ctl = '<textarea class="form-control" name="' + name + '" maxlength="' + (f.max || 2000) + '">' + esc(v) + '</textarea>'; break;
                case 'rich': ctl = '<textarea class="form-control rich" name="' + name + '">' + esc(v) + '</textarea>'; break;
                case 'json':
                    if (v && typeof v !== 'string') v = JSON.stringify(v);
                    if (v) { try { v = JSON.stringify(JSON.parse(v), null, 2); } catch (e) {} }
                    ctl = '<textarea class="form-control mono" name="' + name + '" rows="4">' + esc(v) + '</textarea>'; break;
                case 'number': ctl = '<input type="number" class="form-control" name="' + name + '" value="' + esc(v) + '">'; break;
                case 'decimal': ctl = '<input type="text" class="form-control" name="' + name + '" value="' + esc(v) + '">'; break;
                case 'datetime': ctl = '<input type="text" class="form-control" name="' + name + '" placeholder="YYYY-MM-DD HH:MM:SS，留空=自动" value="' + esc(v) + '">'; break;
                case 'color': ctl = '<input type="text" class="form-control" name="' + name + '" placeholder="#RRGGBB" value="' + esc(v) + '" style="width:140px;display:inline-block"> <span class="hx-sw" style="display:inline-block;width:22px;height:22px;vertical-align:middle;border:1px solid #ddd;border-radius:3px;background:' + esc(v) + '"></span>'; break;
                case 'switch': ctl = '<label style="font-weight:normal;padding-top:7px"><input type="checkbox" data-switch="' + name + '"' + (String(v) === '1' ? ' checked' : '') + '> 是</label>'; break;
                case 'select': case 'region': case 'column':
                    ctl = '<select class="form-control" name="' + name + '">';
                    if (f.type !== 'select' || !f.required) ctl += '<option value="' + (f.type === 'select' ? '' : '0') + '">' + esc(f.empty || '请选择') + '</option>';
                    if (f.type === 'region') {
                        $.each(f.options || [], function (_, o) { ctl += '<option value="' + o.id + '"' + (String(v) === String(o.id) ? ' selected' : '') + '>' + esc(o.label) + '</option>'; });
                    } else {
                        $.each(f.options || {}, function (k, t) { ctl += '<option value="' + esc(k) + '"' + (String(v) === String(k) ? ' selected' : '') + '>' + esc(t) + '</option>'; });
                    }
                    ctl += '</select>'; break;
                case 'tags':
                    var sel = []; try { sel = typeof v === 'string' && v ? JSON.parse(v) : (v || []); } catch (e) { sel = []; }
                    sel = $.map(sel, function (x) { return String(x); });
                    ctl = '<div class="hx-tags" data-tags="' + name + '">';
                    $.each(f.options || {}, function (k, t) { ctl += '<label><input type="checkbox" value="' + esc(k) + '"' + ($.inArray(String(k), sel) > -1 ? ' checked' : '') + '> ' + esc(t) + '</label>'; });
                    ctl += (f.options && !$.isEmptyObject(f.options)) ? '' : '<span class="hx-help">暂无可选标签，请先在「标签字典」中维护</span>';
                    ctl += '</div>'; break;
                case 'image':
                    ctl = '<div class="hx-img" style="background-image:url(\'' + esc(v) + '\')"><span' + (v ? ' style="display:none"' : '') + '>上传</span><input type="file" accept="image/*"></div>' +
                        '<input type="text" class="form-control hx-img-url" name="' + name + '" placeholder="或粘贴图片地址" value="' + esc(v) + '">'; break;
                case 'files':
                    var fl = []; try { fl = typeof v === 'string' && v ? JSON.parse(v) : (v || []); } catch (e) { fl = []; }
                    ctl = '<div class="hx-files" data-files="' + name + '"><ul>';
                    $.each(fl, function (_, a) { ctl += fileRow(a); });
                    ctl += '</ul><label class="btn btn-default btn-xs">+ 上传附件<input type="file" style="display:none" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.gif"></label></div>'; break;
                case 'items':
                    itemTypes = f.item_types || {};
                    var rows = ''; $.each(row.items || [], function (_, it) { rows += itemRow(it); });
                    ctl = '<table class="hx-items" data-items="' + name + '"><thead><tr><th>类型</th><th>年代</th><th>年份</th><th>标题 / 说明</th><th>图片 / 关联</th><th></th></tr></thead><tbody>' + rows + '</tbody></table>' +
                        '<a class="btn btn-default btn-xs hx-item-add" style="margin-top:6px">+ 添加子项</a>'; break;
                default: ctl = '<input type="text" class="form-control" name="' + name + '" maxlength="' + (f.max || 500) + '" value="' + esc(v) + '">';
            }
            html += '<div class="hx-row"><div class="lab">' + (f.required ? '<span class="req">*</span>' : '') + esc(f.label) + '</div><div class="ctl">' + ctl +
                (f.help ? '<p class="hx-help">' + esc(f.help) + '</p>' : '') + '</div></div>';
        });
        if (row.audit_remark && row.status === 'REJECTED') {
            html = '<div class="alert alert-danger" style="padding:8px 12px">驳回意见：' + esc(row.audit_remark) + '</div>' + html;
        }
        $('#hx-fields').html(html);

        $('#hx-fields').on('change', '.hx-img input[type=file]', function () {
            var $box = $(this).closest('.hx-img'), f = this.files && this.files[0], self = this;
            if (!f) return;
            upload(f, function (u) { $box.css('background-image', 'url(' + u + ')').find('span').hide(); $box.next('.hx-img-url').val(u); self.value = ''; });
        });
        $('#hx-fields').on('change', '.hx-files input[type=file]', function () {
            var $ul = $(this).closest('.hx-files').find('ul'), f = this.files && this.files[0], self = this;
            if (!f) return;
            if (f.size > 20 * 1024 * 1024) { tip('附件不能超过 20MB', true); self.value = ''; return; }
            var fd = new FormData(); fd.append('upfile', f);
            $.ajax({url: uploadFileUrl(), type: 'POST', data: fd, processData: false, contentType: false, dataType: 'json',
                success: function (res) {
                    if (res && res.status == 200 && res.data && res.data.url) $ul.append(fileRow({name: f.name, url: res.data.url, size: f.size}));
                    else tip((res && res.msg) || '上传失败', true);
                    self.value = '';
                },
                error: function () { tip('上传请求失败', true); self.value = ''; }});
        });
        $('#hx-fields').on('click', '.f-del', function () { $(this).closest('li').remove(); });
        $('#hx-fields').on('input', '.hx-img-url', function () { $(this).prev('.hx-img').css('background-image', 'url(' + $(this).val() + ')'); });
        $('#hx-fields').on('click', '.hx-item-add', function () { $(this).prev('table').find('tbody').append(itemRow()); });
        $('#hx-fields').on('click', '.i-del', function () { $(this).closest('tr').remove(); });
        $('#hx-fields').on('click', '.i-up', function () { var $r = $(this).closest('tr'); $r.prev().before($r); });
        $('#hx-fields').on('click', '.i-down', function () { var $r = $(this).closest('tr'); $r.next().after($r); });
    };

    var payload = function () {
        var out = {id: ID};
        $.each($('#hx-form').serializeArray(), function (_, kv) { out[kv.name] = kv.value; });
        $('#hx-form [data-switch]').each(function () { out[$(this).data('switch')] = this.checked ? 1 : 0; });
        $('#hx-form [data-tags]').each(function () {
            out[$(this).data('tags')] = $(this).find('input:checked').map(function () { return this.value; }).get().join(',');
        });
        $('#hx-form [data-files]').each(function () {
            out[$(this).data('files')] = JSON.stringify($(this).find('li').map(function () {
                return {name: $(this).find('.f-name').val(), url: $(this).data('url'), size: $(this).data('size')};
            }).get());
        });
        $('#hx-form [data-items]').each(function () { out[$(this).data('items')] = JSON.stringify(collectItems($(this))); });
        return out;
    };

    if (!META) { $('#hx-fields').text('参数错误'); return; }
    if (ID) {
        P.ajaxGet(url('get'), {id: ID}, function (res) {
            if (res && res.status == 200) render(res.data); else { tip((res && res.msg) || '加载失败', true); }
        });
    } else {
        render({});
    }

    api && api.button({
        id: 'confirm', name: '保存', focus: true,
        callback: function () {
            P.ajaxPost(url('save'), payload(), function (res) {
                if (res && res.status == 200) {
                    tip(res.msg || '保存成功');
                    if (data.callback) data.callback(res.data);
                    api.close();
                } else {
                    tip((res && res.msg) || '保存失败', true);
                }
            });
            return false;
        }
    });
});
</script>
