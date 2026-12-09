<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <ol class="breadcrumb">
                <li><a href="javascript:;">物业集成</a></li>
                <li><strong>会员关联</strong></li>
            </ol>
        </section>
        <div class="content-wrap">
            <div class="panel panel-default panel-intro">
                <div class="panel-body pt-5">
                    <form class="form-inline title-form">
                        <div class="form-group">
                            <label>状态:</label>
                            <select class="form-control" name="link_status" id="link_status">
                                <option value="">全部</option>
                                <option value="PENDING">待核验</option>
                                <option value="LINKED">已关联</option>
                                <option value="CONFLICT">冲突</option>
                                <option value="INACTIVE">停用</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>物业会员ID:</label>
                            <input class="form-control input-text" name="property_member_id">
                        </div>
                        <div class="form-group">
                            <label>手机脱敏:</label>
                            <input class="form-control input-text" name="mobile_mask" placeholder="138****">
                        </div>
                        <div class="btn-group form-group-xy">
                            <a class="btn btn-primary btn-defined" id="btn-search">查询</a>
                            <a class="btn btn-default btn-defined" id="btn-reset">重置</a>
                            <a class="btn btn-warning btn-defined" id="btn-pending" title="待核验=未绑上商城用户；冲突=身份不一致需人工处理">仅待核验/冲突</a>
                            <a class="btn btn-default btn-defined" id="btn-export">导出</a>
                        </div>
                        <p class="text-muted" style="margin-top:8px;">待核验：物业会员已同步但尚未绑定商城用户（需登录匹配或人工核验）。冲突：手机号/账号对不上或一对多，禁止自动转绑，需人工处理。</p>
                    </form>
                    <table id="table" class="text-nowrap"></table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
$(function () {
    var $grid = $("#table"), $form = $("#manage-form");
    var needVerifyOnly = false;
    var $handle = $.extend(handle, {
        operFormatter: function (val, row) {
            if (row.link_status === 'PENDING' || row.link_status === 'CONFLICT') {
                return '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-verify">人工核验</a></div>';
            }
            return '';
        },
        initDom: function () { return this; },
        initEvent: function () {
            var t = this;
            $('#btn-search').click(function (e) {
                e.preventDefault();
                needVerifyOnly = false;
                t.refreshGrid({query: $(this).parents('form').serializeJSON()});
            });
            $('#btn-reset').click(function (e) {
                e.preventDefault();
                needVerifyOnly = false;
                $(this).parents('form')[0].reset();
            });
            $('#btn-pending').click(function (e) {
                e.preventDefault();
                needVerifyOnly = true;
                $('#link_status').val('');
                t.refreshGrid({query: {need_verify: 1}});
            });
            $('#btn-export').click(function (e) {
                e.preventDefault();
                var q = $(this).parents('form').serializeJSON();
                if (needVerifyOnly) { q.need_verify = 1; delete q.link_status; }
                window.open(SYS.CONFIG.index_url + '?ctl=Property_Manage&met=memberLinkExport&typ=e&' + $.param(q));
            });
            return this;
        },
        initGridEvent: function () {
            var t = this;
            $grid.on('click', '.btn-verify', function (e) {
                e.preventDefault();
                var id = $(this).parent().data('id');
                $.dialog({
                    title: '人工核验关联',
                    content: 'url:' + SYS.CONFIG.index_url + '?ctl=Property_Manage&met=memberVerify&typ=e&id=' + id,
                    data: {rowId: id, rowData: t.getRowData(id), callback: t.callback.bind(t)},
                    width: 520, height: 320, lock: true
                });
            });
            return this;
        }
    });
    var cols = [
        {field: 'id', title: 'ID', align: 'center'},
        {field: 'property_tenant_id', title: '租户', align: 'center'},
        {field: 'property_member_id', title: '物业会员', align: 'center'},
        {field: 'mall_user_id', title: '商城用户', align: 'center'},
        {field: 'mobile_mask', title: '手机', align: 'center'},
        {field: 'display_name', title: '名称', align: 'center'},
        {field: 'link_status', title: '状态', align: 'center'},
        {field: 'conflict_note', title: '备注', align: 'center'},
        {field: 'linked_at', title: '关联时间', align: 'center'},
        {field: 'operate', title: '操作', align: 'center', formatter: $handle.operFormatter, width: 100}
    ];
    $handle.init($grid, $form, 'id', 'Property_Manage', '');
    $handle.initDom().initEvent().initGrid(cols, {
        url: SYS.CONFIG.index_url + '?ctl=Property_Manage&met=memberLinkList&typ=json',
        uniqueId: 'id', idField: 'id', sortName: 'id', sortOrder: 'desc',
        jsonReader: {root: 'data.items', records: 'data.records', total: 'data.total', repeatitems: false, id: 'id'}
    }).initGridEvent();
});
</script>
