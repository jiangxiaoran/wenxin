<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-8">
                    <ol class="breadcrumb">
                        <li><a href="javascript:;"><?=__('设置')?></a></li>
                        <li><a href="javascript:;">物业集成</a></li>
                        <li><strong>API 密钥</strong></li>
                    </ol>
                </div>
            </div>
            <div class="explanation" id="explanation">
                <ul>
                    <li>物业调用 Open API 的鉴权凭证（HMAC）：请求头 <code>X-Client-Id</code> / <code>X-Key-Id</code> + 签名密钥。</li>
                    <li>关联原「渠道管理」中的外部渠道；列表<strong>不展示明文密钥</strong>，新建/轮换时仅弹窗展示一次，请立即交给物业方。</li>
                    <li>停用后该客户端鉴权失败；生产环境禁止使用开发种子密钥，务必轮换。</li>
                </ul>
            </div>
        </section>
        <div class="content-wrap">
            <div class="panel panel-default panel-intro">
                <div class="panel-body pt-5">
                    <div class="tab-content">
                        <div class="tab-pane active">
                            <form class="form-inline title-form" id="search-form">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label">渠道:</label>
                                            <select class="form-control" name="channel_id" id="filter_channel_id">
                                                <option value="">全部</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Client Id:</label>
                                            <input class="form-control input-text" name="client_id" placeholder="模糊匹配">
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">租户ID:</label>
                                            <input class="form-control input-text" name="property_tenant_id" placeholder="模糊匹配">
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">状态:</label>
                                            <select class="form-control" name="status">
                                                <option value="">全部</option>
                                                <option value="ACTIVE">启用</option>
                                                <option value="DISABLED">停用</option>
                                            </select>
                                        </div>
                                        <div class="btn-group form-group-xy">
                                            <a class="btn btn-default btn-primary btn-defined" id="btn-search"><?=__('查询')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-reset"><?=__('重置')?></a>
                                            <a class="btn btn-primary btn-defined" id="btn-add" href="javascript:;">
                                                <i class="fa fa-plus-circle" aria-hidden="true"></i> 新增客户端
                                            </a>
                                            <a class="btn btn-default btn-defined" id="btn-refresh" href="javascript:;">
                                                <i class="fa fa-refresh" aria-hidden="true"></i> <?=__('刷新')?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane active" style="display:block !important;">
                            <table id="table" class="text-nowrap"></table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
$(function () {
    var statusBadge = function (st) {
        if (st === 'ACTIVE') return '<span class="label label-success">启用</span>';
        if (st === 'DISABLED') return '<span class="label label-danger">停用</span>';
        return st || '';
    };

    var showSecretOnce = function (plain, title) {
        if (!plain) return;
        var html = '<div style="padding:12px 4px;word-break:break-all;">'
            + '<p style="color:#c00;margin:0 0 8px;">请立即复制，关闭后无法再次查看明文。</p>'
            + '<textarea id="secret_once_box" class="form-control" rows="3" readonly style="font-family:monospace;">'
            + $('<div/>').text(plain).html()
            + '</textarea></div>';
        $.dialog({
            title: title || '密钥明文（仅一次）',
            content: html,
            width: 520,
            height: 240,
            lock: true,
            ok: function () {
                try {
                    var el = document.getElementById('secret_once_box');
                    if (el) { el.select(); document.execCommand('copy'); }
                } catch (e) {}
                return true;
            },
            okVal: '复制并关闭',
            cancel: true,
            cancelVal: '关闭'
        });
    };

    Public.ajaxGet(SYS.CONFIG.index_url + '?ctl=Property_Manage&met=channelOptions&typ=json', {}, function (res) {
        if (res && res.status == 200 && res.data && res.data.items) {
            var html = '<option value="">全部</option>';
            $.each(res.data.items, function (_, it) {
                html += '<option value="' + it.channel_id + '">' + it.channel_id + ' - ' + it.channel_code + ' (' + it.channel_name + ')</option>';
            });
            $('#filter_channel_id').html(html);
        }
    });

    var openEdit = function (oper, row) {
        var that = $handle;
        var rowId = row && row.id ? row.id : 0;
        $.dialog({
            title: oper === 'add' ? '新增 API 客户端' : '编辑 API 客户端',
            content: 'url:' + SYS.CONFIG.index_url + '?ctl=Property_Manage&met=apiClientEdit&typ=e'
                + (rowId ? ('&id=' + rowId) : ''),
            data: {
                oper: oper,
                rowId: rowId,
                rowData: row || {},
                callback: function (data) {
                    try { $grid.bootstrapTable('refresh'); } catch (e) {}
                    if (data && data.secret_plain) {
                        showSecretOnce(data.secret_plain, '请保存密钥明文');
                    }
                    if (that.callback) {
                        try { that.callback(data, oper, rowId); } catch (e2) {}
                    }
                }
            },
            width: 640,
            height: 560,
            max: false,
            min: false,
            cache: false,
            lock: true
        });
    };

    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        operFormatter: function (val, row) {
            var html = '<div class="operating" data-id="' + row.id + '">';
            html += '<a href="javascript:;" class="btn-editone" title="编辑">编辑</a>';
            html += '<a href="javascript:;" class="btn-rotate" title="轮换密钥">轮换密钥</a>';
            if (row.status === 'DISABLED') {
                html += '<a href="javascript:;" class="btn-enable" title="启用">启用</a>';
            } else {
                html += '<a href="javascript:;" class="btn-disable" title="停用">停用</a>';
            }
            html += '</div>';
            return html;
        },
        initDom: function () { return this; },
        initEvent: function () {
            var t = this;
            $('#btn-search').click(function (e) {
                e.preventDefault();
                t.refreshGrid({query: $('#search-form').serializeJSON()});
            });
            $('#btn-reset').click(function (e) {
                e.preventDefault();
                $('#search-form')[0].reset();
            });
            $('#btn-refresh').click(function (e) {
                e.preventDefault();
                t.refreshGrid({});
            });
            $('#btn-add').click(function (e) {
                e.preventDefault();
                openEdit('add', {});
            });
            return this;
        },
        initGridEvent: function () {
            var t = this;
            $grid.on('click', '.operating .btn-editone', function (e) {
                e.preventDefault();
                var id = $(this).parent().data('id');
                var row = null;
                try { row = t.getRowData ? t.getRowData(id) : null; } catch (err) {}
                if (!row && $grid.bootstrapTable) {
                    var rows = $grid.bootstrapTable('getData') || [];
                    for (var i = 0; i < rows.length; i++) {
                        if (String(rows[i].id) === String(id)) { row = rows[i]; break; }
                    }
                }
                openEdit('edit', row || {id: id});
            });
            $grid.on('click', '.operating .btn-disable', function (e) {
                e.preventDefault();
                var id = $(this).parent().data('id');
                $.dialog.confirm('停用后物业侧调用将鉴权失败，确认？', function () {
                    Public.ajaxPost(
                        SYS.CONFIG.index_url + '?ctl=Property_Manage&met=apiClientSetStatus&typ=json',
                        {id: id, status: 'DISABLED'},
                        function (data) {
                            if (data && data.status == 200) {
                                parent.Public.tips({content: data.msg || '已停用'});
                                t.refreshGrid({});
                            } else {
                                parent.Public.tips({type: 1, content: (data && data.msg) ? data.msg : '失败'});
                            }
                        }
                    );
                });
            });
            $grid.on('click', '.operating .btn-enable', function (e) {
                e.preventDefault();
                var id = $(this).parent().data('id');
                Public.ajaxPost(
                    SYS.CONFIG.index_url + '?ctl=Property_Manage&met=apiClientSetStatus&typ=json',
                    {id: id, status: 'ACTIVE'},
                    function (data) {
                        if (data && data.status == 200) {
                            parent.Public.tips({content: data.msg || '已启用'});
                            t.refreshGrid({});
                        } else {
                            parent.Public.tips({type: 1, content: (data && data.msg) ? data.msg : '失败'});
                        }
                    }
                );
            });
            $grid.on('click', '.operating .btn-rotate', function (e) {
                e.preventDefault();
                var id = $(this).parent().data('id');
                $.dialog.confirm('确认轮换密钥？旧密钥立即失效，需同步给物业方。', function () {
                    Public.ajaxPost(
                        SYS.CONFIG.index_url + '?ctl=Property_Manage&met=apiClientRotateSecret&typ=json',
                        {id: id},
                        function (data) {
                            if (data && data.status == 200) {
                                parent.Public.tips({content: data.msg || '已轮换'});
                                t.refreshGrid({});
                                if (data.data && data.data.secret_plain) {
                                    showSecretOnce(data.data.secret_plain, '新密钥明文（仅一次）');
                                }
                            } else {
                                parent.Public.tips({type: 1, content: (data && data.msg) ? data.msg : '失败'});
                            }
                        }
                    );
                });
            });
            return this;
        }
    });

    var cols = [
        {field: 'id', title: 'ID', align: 'center', width: 60},
        {field: 'client_id', title: 'Client Id', align: 'center'},
        {field: 'key_id', title: 'Key Id', align: 'center'},
        {
            field: 'channel_id', title: '渠道', align: 'center',
            formatter: function (v, row) {
                var name = row.channel_code || '';
                return v + (name ? (' / ' + name) : '');
            }
        },
        {field: 'property_tenant_id', title: '租户ID', align: 'center'},
        {field: 'secret_mask', title: '密钥(脱敏)', align: 'center'},
        {
            field: 'status', title: '状态', align: 'center',
            formatter: function (v) { return statusBadge(v); }
        },
        {
            field: 'allowed_ips', title: 'IP白名单', align: 'center',
            formatter: function (v) { return v ? v : '不限'; }
        },
        {field: 'updated_at', title: '更新时间', align: 'center'},
        {field: 'operate', title: '操作', align: 'center', formatter: $handle.operFormatter, width: 200}
    ];
    $handle.init($grid, $form, 'id', 'Property_Manage', '');
    $handle.initDom().initEvent().initGrid(cols, {
        url: SYS.CONFIG.index_url + '?ctl=Property_Manage&met=apiClientList&typ=json',
        uniqueId: 'id', idField: 'id', sortName: 'id', sortOrder: 'desc',
        jsonReader: {root: 'data.items', records: 'data.records', total: 'data.total', repeatitems: false, id: 'id'}
    }).initGridEvent();
});
</script>
