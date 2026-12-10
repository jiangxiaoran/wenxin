<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 家乡后台通用列表页：由 HometownAdminSchema 元数据驱动（列、筛选、按钮）。
 * 使用：在实体页面里设置 $HX_ENTITY 后 include 本文件。
 */
$HX_ENTITY = isset($HX_ENTITY) ? preg_replace('/[^a-z_]/', '', $HX_ENTITY) : 'region';
?>
<style>
.hx-tips { margin: 8px 0 0; }
.hx-thumb { width: 48px; height: 36px; object-fit: cover; border-radius: 3px; background: #f3f3f3; }
.hx-swatch { display: inline-block; width: 14px; height: 14px; border-radius: 3px; vertical-align: middle; border: 1px solid #ddd; margin-right: 4px; }
.hx-tag { display: inline-block; padding: 1px 8px; border-radius: 3px; font-size: 12px; }
#search-form .form-group { margin-right: 10px; }
</style>
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-8">
                    <ol class="breadcrumb">
                        <li><a href="javascript:;">家乡</a></li>
                        <li><strong id="hx-title">加载中…</strong></li>
                    </ol>
                </div>
            </div>
            <div class="explanation" id="explanation"><ul id="hx-tips"></ul></div>
        </section>
        <div class="content-wrap">
            <div id="hx-summary" style="display:none;margin:0 0 10px;padding:10px 14px;background:#f3f8f2;border:1px solid #d6e8d2;color:#2b6e37;font-size:13px;line-height:1.7;"></div>
            <div class="panel panel-default panel-intro">
                <div class="panel-body pt-5">
                    <form class="form-inline title-form" id="search-form" onsubmit="return false;">
                        <div class="row"><div class="col-sm-12" id="hx-filters">
                            <div class="form-group">
                                <label class="form-label">关键词:</label>
                                <input class="form-control input-text" name="keyword" placeholder="关键词">
                            </div>
                        </div></div>
                        <div class="row" style="margin-top:6px;"><div class="col-sm-12">
                            <div class="btn-group form-group-xy">
                                <a class="btn btn-default btn-primary btn-defined" id="btn-search">查询</a>
                                <a class="btn btn-default btn-defined" id="btn-reset">重置</a>
                                <a class="btn btn-primary btn-defined" id="btn-add" href="javascript:;" style="display:none;"><i class="fa fa-plus-circle"></i> 新增</a>
                                <a class="btn btn-default btn-defined" id="btn-refresh" href="javascript:;"><i class="fa fa-refresh"></i> 刷新</a>
                            </div>
                        </div></div>
                    </form>
                    <table id="table" class="text-nowrap"></table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
(function () {
    var ENTITY = '<?= $HX_ENTITY ?>';
    var api = function (met, typ) {
        return SYS.CONFIG.index_url + '?ctl=Hometown_Manage&met=' + met + '&entity=' + ENTITY + '&typ=' + (typ || 'json');
    };
    var tip = function (msg, err) {
        var p = (parent && parent.Public && parent.Public.tips) ? parent.Public : Public;
        p.tips(err ? {type: 1, content: msg || '操作失败'} : {content: msg || '成功'});
    };
    var esc = function (s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
            return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c];
        });
    };
    var META = null;
    var $grid = $('#table');

    var fmt = function (col) {
        return function (v, row) {
            if (col.fmt === 'image') {
                return v ? '<img class="hx-thumb" src="' + esc(v) + '">' : '<span class="text-muted">-</span>';
            }
            if (col.fmt === 'switch') {
                return String(v) === '1' ? '<span class="label label-success">是</span>' : '<span class="label label-default">否</span>';
            }
            if (col.fmt === 'color') {
                return v ? '<span class="hx-swatch" style="background:' + esc(v) + '"></span>' + esc(v) : '-';
            }
            if (col.fmt === 'tag') {
                return '<span class="hx-tag" style="color:' + esc(row.text_color || '#333') + ';background:' + esc(row.bg_color || '#eee') + '">' + esc(v) + '</span>';
            }
            var text = (col.map && col.map[v] !== undefined) ? col.map[v] : v;
            if (col.fmt === 'status') {
                var ok = (v === 'ENABLED' || v === 'ONLINE' || v === 'PUBLISHED' || v === 'APPROVED' || v === 'VOTING' || v === '0');
                var warn = (v === 'PENDING' || v === 'DRAFT' || v === 'COUNTING' || v === 'NOMINATING' || v === 'FROZEN');
                var cls = ok ? 'label-success' : (warn ? 'label-warning' : 'label-default');
                if (v === 'REJECTED' || v === '1') cls = 'label-danger';
                return '<span class="label ' + cls + '">' + esc(text) + '</span>';
            }
            return (text === null || text === undefined || text === '') ? '<span class="text-muted">-</span>' : esc(text);
        };
    };

    var openEdit = function (row) {
        var id = row && row.id ? row.id : 0;
        $.dialog({
            title: id ? (META.edit_label || '编辑') + META.title : (META.add_label && META.add_label !== '新增' ? META.add_label : '新增' + META.title),
            content: 'url:' + api('edit', 'e') + (id ? '&id=' + id : ''),
            data: {meta: META, id: id, callback: function () { $grid.bootstrapTable('refresh'); }},
            width: META.dialog[0], height: META.dialog[1],
            max: false, min: false, cache: false, lock: true, padding: '0'
        });
    };

    var buildFilters = function () {
        var html = '';
        if (META.region_filter && META.regions.length) {
            html += '<div class="form-group"><label class="form-label">区域:</label><select class="form-control" name="region_id"><option value="">全部</option>';
            $.each(META.regions, function (_, r) { html += '<option value="' + r.id + '">' + esc(r.label) + '</option>'; });
            html += '</select></div>';
        }
        $.each(META.filters || [], function (_, f) {
            html += '<div class="form-group"><label class="form-label">' + esc(f.label) + ':</label><select class="form-control" name="' + esc(f.name) + '"><option value="">全部</option>';
            $.each(f.options || {}, function (k, v) { html += '<option value="' + esc(k) + '">' + esc(v) + '</option>'; });
            html += '</select></div>';
        });
        $('#hx-filters').append(html);
    };

    var init = function () {
        $('#hx-title').text(META.title);
        var tips = '';
        $.each(META.tips || [], function (_, t) { tips += '<li>' + esc(t) + '</li>'; });
        if (!META.is_platform) tips += '<li>你当前只能管理已授权区域的数据。</li>';
        if (tips) $('#hx-tips').html(tips); else $('#explanation').hide();
        buildFilters();
        if (!META.readonly && !META.no_add) $('#btn-add').show().html('<i class="fa fa-plus-circle"></i> ' + esc(META.add_label || '新增'));

        var cols = [];
        $.each(META.columns, function (_, c) {
            cols.push({field: c.field, title: c.title, align: c.align || 'center', width: c.width || undefined, formatter: fmt(c)});
        });
        var ACTIONS = META.actions || [];
        var actionOn = function (a, row) {
            var ok = true;
            $.each(a.when || {}, function (k, vals) { if ($.inArray(String(row[k]), vals) < 0) ok = false; });
            return ok;
        };
        if ((!META.readonly && !META.no_edit) || ENTITY === 'content' || ACTIONS.length) {
            cols.push({field: 'operate', title: '操作', align: 'center', width: ACTIONS.length ? 230 : 170, formatter: function (v, row) {
                var h = '<div class="operating" data-id="' + row.id + '">';
                if (!META.readonly && !META.no_edit) h += '<a href="javascript:;" class="btn-edit">' + esc(META.edit_label || '编辑') + '</a>';
                $.each(ACTIONS, function (_, a) {
                    if (actionOn(a, row)) h += '<a href="javascript:;" class="btn-act" data-key="' + esc(a.key) + '">' + esc(a.label) + '</a>';
                });
                if (ENTITY === 'content' && row.status === 'PENDING') {
                    h += '<a href="javascript:;" class="btn-pass">通过</a><a href="javascript:;" class="btn-reject">驳回</a>';
                }
                if (!META.readonly && META['delete'] !== 'none') h += '<a href="javascript:;" class="btn-del">删除</a>';
                return h + '</div>';
            }});
        }

        $grid.bootstrapTable({
            url: api('lists'), method: 'get', striped: true, pagination: true, sidePagination: 'server',
            pageNumber: 1, pageSize: 20, pageList: [10, 20, 50, 100], queryParamsType: '', uniqueId: 'id', columns: cols,
            queryParams: function (p) {
                var q = {};
                $.each($('#search-form').serializeArray(), function (_, kv) { q[kv.name] = kv.value; });
                q.page = p.pageNumber || 1; q.rows = p.pageSize || 20;
                return q;
            },
            responseHandler: function (res) {
                if (!res || res.status != 200) { tip(res && res.msg ? res.msg : '加载失败', true); return {total: 0, rows: []}; }
                if (res.data.summary) $('#hx-summary').text(res.data.summary).show(); else $('#hx-summary').hide();
                return {total: res.data.records || 0, rows: res.data.items || []};
            }
        });

        $('#btn-search').click(function () { $grid.bootstrapTable('refresh', {pageNumber: 1}); });
        $('#btn-reset').click(function () { $('#search-form')[0].reset(); $grid.bootstrapTable('refresh', {pageNumber: 1}); });
        $('#btn-refresh').click(function () { $grid.bootstrapTable('refresh'); });
        $('#btn-add').click(function () { openEdit(null); });

        $grid.on('click', '.btn-edit', function () {
            var id = $(this).closest('.operating').data('id');
            openEdit($grid.bootstrapTable('getRowByUniqueId', id) || {id: id});
        });
        $grid.on('click', '.btn-del', function () {
            var id = $(this).closest('.operating').data('id');
            $.dialog.confirm('确认删除该记录？删除操作会记录到操作日志。', function () {
                Public.ajaxPost(api('remove'), {id: id}, function (res) {
                    if (res && res.status == 200) { tip(res.msg); $grid.bootstrapTable('refresh'); }
                    else tip(res && res.msg, true);
                });
            });
        });
        $grid.on('click', '.btn-act', function () {
            var id = $(this).closest('.operating').data('id');
            var key = $(this).data('key');
            var a = null;
            $.each(ACTIONS, function (_, x) { if (x.key === key) a = x; });
            if (!a) return;
            var send = function (remark) {
                Public.ajaxPost(api('action'), {id: id, key: key, remark: remark || ''}, function (res) {
                    if (res && res.status == 200) { tip(res.msg); $grid.bootstrapTable('refresh'); } else tip(res && res.msg, true);
                });
            };
            if (a.prompt) {
                var remark = window.prompt(a.prompt, '');
                if (remark === null) return;
                if ($.trim(remark) === '') { tip('请填写原因', true); return; }
                send(remark);
            } else {
                $.dialog.confirm(a.confirm || ('确认' + a.label + '？'), function () { send(''); });
            }
        });
        $grid.on('click', '.btn-pass', function () {
            var id = $(this).closest('.operating').data('id');
            $.dialog.confirm('确认审核通过并发布？', function () {
                Public.ajaxPost(api('audit'), {id: id, pass: 1}, function (res) {
                    if (res && res.status == 200) { tip(res.msg); $grid.bootstrapTable('refresh'); } else tip(res && res.msg, true);
                });
            });
        });
        $grid.on('click', '.btn-reject', function () {
            var id = $(this).closest('.operating').data('id');
            var remark = window.prompt('请填写驳回意见（必填）', '');
            if (remark === null) return;
            Public.ajaxPost(api('audit'), {id: id, pass: 0, remark: remark}, function (res) {
                if (res && res.status == 200) { tip(res.msg); $grid.bootstrapTable('refresh'); } else tip(res && res.msg, true);
            });
        });
    };

    $(function () {
        Public.ajaxGet(api('meta'), {}, function (res) {
            if (!res || res.status != 200) { tip(res && res.msg ? res.msg : '加载失败', true); return; }
            META = res.data;
            init();
        });
    });
})();
</script>
