<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-8">
                    <ol class="breadcrumb">
                        <li><a href="javascript:;"><?=__('设置')?></a></li>
                        <li><a href="javascript:;">物业集成</a></li>
                        <li><strong>小区映射</strong></li>
                    </ol>
                </div>
            </div>
            <div class="explanation" id="explanation">
                <ul>
                    <li>本页支持<strong>手动新增/编辑/停用</strong>物业小区与商城小区的映射；不依赖物业侧小区同步接口。</li>
                    <li>唯一键：渠道 + <strong>物业租户</strong> + 物业小区ID。租户在「API密钥」登记（接入主体 ID），不是渠道号、也不是小区号。</li>
                    <li>停用为软停用；商城小区ID 供「积分规则」下拉选用（规则页禁止手填任意 ID）。</li>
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
                                            <label class="form-label">租户ID:</label>
                                            <input class="form-control input-text" name="property_tenant_id" placeholder="模糊匹配">
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">物业小区:</label>
                                            <input class="form-control input-text" name="property_community_id" placeholder="ID 模糊匹配">
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">小区名称:</label>
                                            <input class="form-control input-text" name="community_name" placeholder="模糊匹配">
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">商城小区ID:</label>
                                            <input class="form-control input-text" name="mall_community_id" type="number" min="1" style="width:100px;">
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">映射状态:</label>
                                            <select class="form-control" name="mapping_status">
                                                <option value="">全部</option>
                                                <option value="PENDING_MAPPING">待映射</option>
                                                <option value="MAPPED">已映射</option>
                                                <option value="INACTIVE">停用</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">物业状态:</label>
                                            <select class="form-control" name="property_status">
                                                <option value="">全部</option>
                                                <option value="ACTIVE">ACTIVE</option>
                                                <option value="INACTIVE">INACTIVE</option>
                                            </select>
                                        </div>
                                        <div class="btn-group form-group-xy">
                                            <a class="btn btn-default btn-primary btn-defined" id="btn-search"><?=__('查询')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-reset"><?=__('重置')?></a>
                                            <a class="btn btn-primary btn-defined" id="btn-add" href="javascript:;">
                                                <i class="fa fa-plus-circle" aria-hidden="true"></i> 新增映射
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
    var STATUS_LABEL = {
        PENDING_MAPPING: '待映射',
        MAPPED: '已映射',
        INACTIVE: '停用'
    };
    var statusBadge = function (st) {
        var label = STATUS_LABEL[st] || st || '';
        var cls = 'label-default';
        if (st === 'MAPPED') cls = 'label-success';
        else if (st === 'PENDING_MAPPING') cls = 'label-warning';
        else if (st === 'INACTIVE') cls = 'label-danger';
        return '<span class="label ' + cls + '">' + label + '</span>';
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

    var openMapDialog = function (oper, row) {
        var that = $handle;
        var rowId = row && row.id ? row.id : 0;
        var title = oper === 'add' ? '新增小区映射' : '编辑小区映射';
        $.dialog({
            title: title,
            content: 'url:' + SYS.CONFIG.index_url + '?ctl=Property_Manage&met=mapEdit&typ=e'
                + (rowId ? ('&id=' + rowId) : ''),
            data: {
                oper: oper,
                rowId: rowId,
                rowData: row || {},
                callback: that.callback ? that.callback.bind(that) : function () {
                    try { $grid.bootstrapTable('refresh'); } catch (e) {}
                }
            },
            width: 640,
            height: 520,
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
            if (row.mapping_status === 'INACTIVE' || row.property_status === 'INACTIVE') {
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
                openMapDialog('add', {});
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
                openMapDialog('edit', row || {id: id});
            });
            $grid.on('click', '.operating .btn-disable', function (e) {
                e.preventDefault();
                var id = $(this).parent().data('id');
                $.dialog.confirm('确认停用该小区映射？停用后缴费将无法发奖，历史事件保留。', function () {
                    Public.ajaxPost(
                        SYS.CONFIG.index_url + '?ctl=Property_Manage&met=communityMapSetStatus&typ=json',
                        {id: id, action: 'disable'},
                        function (data) {
                            if (data && data.status == 200) {
                                parent.Public.tips({content: data.msg || '已停用'});
                                t.refreshGrid({});
                            } else {
                                parent.Public.tips({type: 1, content: (data && data.msg) ? data.msg : '操作失败'});
                            }
                        }
                    );
                });
            });
            $grid.on('click', '.operating .btn-enable', function (e) {
                e.preventDefault();
                var id = $(this).parent().data('id');
                $.dialog.confirm('确认重新启用该小区映射？', function () {
                    Public.ajaxPost(
                        SYS.CONFIG.index_url + '?ctl=Property_Manage&met=communityMapSetStatus&typ=json',
                        {id: id, action: 'enable'},
                        function (data) {
                            if (data && data.status == 200) {
                                parent.Public.tips({content: data.msg || '已启用'});
                                t.refreshGrid({});
                            } else {
                                parent.Public.tips({type: 1, content: (data && data.msg) ? data.msg : '操作失败'});
                            }
                        }
                    );
                });
            });
            return this;
        }
    });

    var cols = [
        {field: 'id', title: 'ID', align: 'center', width: 70},
        {field: 'channel_id', title: '渠道', align: 'center', width: 70},
        {field: 'property_tenant_id', title: '租户ID', align: 'center'},
        {field: 'property_community_id', title: '物业小区ID', align: 'center'},
        {field: 'community_name', title: '小区名称', align: 'center'},
        {field: 'mall_community_id', title: '商城小区ID', align: 'center'},
        {
            field: 'mapping_status', title: '映射状态', align: 'center',
            formatter: function (v) { return statusBadge(v); }
        },
        {field: 'property_status', title: '物业状态', align: 'center'},
        {field: 'updated_at', title: '更新时间', align: 'center'},
        {field: 'operate', title: '操作', align: 'center', formatter: $handle.operFormatter, width: 140}
    ];
    $handle.init($grid, $form, 'id', 'Property_Manage', '');
    $handle.initDom().initEvent().initGrid(cols, {
        url: SYS.CONFIG.index_url + '?ctl=Property_Manage&met=communityMapList&typ=json',
        uniqueId: 'id', idField: 'id', sortName: 'id', sortOrder: 'desc',
        jsonReader: {root: 'data.items', records: 'data.records', total: 'data.total', repeatitems: false, id: 'id'}
    }).initGridEvent();
});
</script>
