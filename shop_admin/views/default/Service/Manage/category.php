<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<?php include __DIR__ . '/_grid_boot.php'; ?>
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-8">
                    <ol class="breadcrumb">
                        <li><a href="javascript:;">服务中心</a></li>
                        <li><a href="javascript:;">服务商品管理</a></li>
                        <li><strong>服务分类</strong></li>
                    </ol>
                </div>
            </div>
            <div class="explanation" id="explanation">
                <ul>
                    <li>维护上门服务一级分类；上架服务商品前需先创建启用中的分类。</li>
                    <li>停用分类不影响历史订单；新建服务不可再选该分类。</li>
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
                                            <label class="form-label">关键词:</label>
                                            <input class="form-control input-text" name="keyword" placeholder="分类名称">
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">状态:</label>
                                            <select class="form-control" name="status">
                                                <option value="">全部</option>
                                                <option value="ENABLED">启用</option>
                                                <option value="DISABLED">停用</option>
                                            </select>
                                        </div>
                                        <div class="btn-group form-group-xy">
                                            <a class="btn btn-default btn-primary btn-defined" id="btn-search"><?=__('查询')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-reset"><?=__('重置')?></a>
                                            <a class="btn btn-primary btn-defined" id="btn-add" href="javascript:;">
                                                <i class="fa fa-plus-circle" aria-hidden="true"></i> 新增分类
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
    var $grid = $('#table');
    var openEdit = function (oper, row) {
        var rowId = row && row.id ? row.id : 0;
        ServiceAdmin.openDialog({
            title: oper === 'add' ? '新增服务分类' : '编辑服务分类',
            content: 'url:' + ServiceAdmin.url('categoryEdit', 'e') + (rowId ? ('&id=' + rowId) : ''),
            data: {
                oper: oper,
                rowId: rowId,
                rowData: row || {},
                callback: function () { $grid.bootstrapTable('refresh'); }
            },
            width: 480,
            height: 360
        });
    };

    $('#btn-add').click(function (e) {
        e.preventDefault();
        openEdit('add', {});
    });

    ServiceAdmin.initTable($grid, {
        url: ServiceAdmin.url('categoryList'),
        uniqueId: 'id',
        columns: [
            {field: 'id', title: 'ID', align: 'center', width: 70},
            {field: 'name', title: '分类名称', align: 'left'},
            {field: 'description', title: '说明', align: 'left',
                formatter: function (v) { return v ? v : '-'; }},
            {field: 'sort_order', title: '排序', align: 'center', width: 80},
            {field: 'status', title: '状态', align: 'center', width: 90,
                formatter: function (v) {
                    return v === 'ENABLED'
                        ? '<span class="label label-success">启用</span>'
                        : '<span class="label label-default">停用</span>';
                }},
            {field: 'updated_at', title: '更新时间', align: 'center', width: 160},
            {field: 'operate', title: '操作', align: 'center', width: 160,
                formatter: function (v, row) {
                    var html = '<div class="operating" data-id="' + row.id + '">';
                    html += '<a href="javascript:;" class="btn-edit">编辑</a>';
                    if (row.status === 'ENABLED') {
                        html += '<a href="javascript:;" class="btn-disable">停用</a>';
                    } else {
                        html += '<a href="javascript:;" class="btn-enable">启用</a>';
                    }
                    html += '</div>';
                    return html;
                }}
        ]
    });

    $grid.on('click', '.btn-edit', function (e) {
        e.preventDefault();
        var id = $(this).closest('.operating').data('id');
        var row = $grid.bootstrapTable('getRowByUniqueId', id);
        openEdit('edit', row || {id: id});
    });
    $grid.on('click', '.btn-disable,.btn-enable', function (e) {
        e.preventDefault();
        var id = $(this).closest('.operating').data('id');
        var st = $(this).hasClass('btn-enable') ? 'ENABLED' : 'DISABLED';
        var tip = st === 'ENABLED' ? '确认启用该分类？' : '确认停用该分类？';
        $.dialog.confirm(tip, function () {
            Public.ajaxPost(ServiceAdmin.url('categorySetStatus'), {id: id, status: st}, function (res) {
                if (res && res.status == 200) {
                    ServiceAdmin.tipOk(res.msg);
                    $grid.bootstrapTable('refresh');
                } else {
                    ServiceAdmin.tipErr(res && res.msg);
                }
            });
        });
    });
});
</script>
