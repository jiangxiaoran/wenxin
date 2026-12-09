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
                        <li><strong>服务列表</strong></li>
                    </ol>
                </div>
            </div>
            <div class="explanation" id="explanation">
                <ul>
                    <li>MVP 阶段仅支持<strong>固定价</strong>服务；价格以「元」录入，入库按分存储。</li>
                    <li>上架后用户端可见并可预约；现场调价默认关闭（M2 再开）。</li>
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
                                            <input class="form-control input-text" name="keyword" placeholder="名称 / 编码">
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">分类:</label>
                                            <select class="form-control" name="category_id" id="filter_category_id">
                                                <option value="">全部</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">状态:</label>
                                            <select class="form-control" name="status">
                                                <option value="">全部</option>
                                                <option value="ON_SALE">上架</option>
                                                <option value="OFF_SALE">下架</option>
                                                <option value="DRAFT">草稿</option>
                                                <option value="DISABLED">禁用</option>
                                            </select>
                                        </div>
                                        <div class="btn-group form-group-xy">
                                            <a class="btn btn-default btn-primary btn-defined" id="btn-search"><?=__('查询')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-reset"><?=__('重置')?></a>
                                            <a class="btn btn-primary btn-defined" id="btn-add" href="javascript:;">
                                                <i class="fa fa-plus-circle" aria-hidden="true"></i> 新增服务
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
    var STATUS_MAP = {
        ON_SALE: '<span class="label label-success">上架</span>',
        OFF_SALE: '<span class="label label-warning">下架</span>',
        DRAFT: '<span class="label label-default">草稿</span>',
        DISABLED: '<span class="label label-danger">禁用</span>'
    };

    Public.ajaxGet(ServiceAdmin.url('categoryOptions'), {}, function (res) {
        if (res && res.status == 200 && res.data && res.data.items) {
            var html = '<option value="">全部</option>';
            $.each(res.data.items, function (_, it) {
                html += '<option value="' + it.id + '">' + it.name + '</option>';
            });
            $('#filter_category_id').html(html);
        }
    });

    var openEdit = function (oper, row) {
        var rowId = row && row.id ? row.id : 0;
        ServiceAdmin.openDialog({
            title: oper === 'add' ? '新增服务商品' : '编辑服务商品',
            content: 'url:' + ServiceAdmin.url('itemEdit', 'e') + (rowId ? ('&id=' + rowId) : ''),
            data: {
                oper: oper,
                rowId: rowId,
                callback: function () { $grid.bootstrapTable('refresh'); }
            },
            width: 560,
            height: 620
        });
    };

    $('#btn-add').click(function (e) {
        e.preventDefault();
        openEdit('add', {});
    });

    ServiceAdmin.initTable($grid, {
        url: ServiceAdmin.url('itemList'),
        uniqueId: 'id',
        columns: [
            {field: 'id', title: 'ID', align: 'center', width: 60},
            {field: 'service_code', title: '编码', align: 'center', width: 140},
            {field: 'service_name', title: '服务名称', align: 'left'},
            {field: 'category_name', title: '分类', align: 'center', width: 100,
                formatter: function (v) { return v || '-'; }},
            {field: 'base_price_yuan', title: '价格(元)', align: 'right', width: 90,
                formatter: function (v) { return '¥' + (v || '0.00'); }},
            {field: 'pricing_type', title: '计价', align: 'center', width: 80},
            {field: 'status', title: '状态', align: 'center', width: 80,
                formatter: function (v) { return STATUS_MAP[v] || v; }},
            {field: 'updated_at', title: '更新时间', align: 'center', width: 150},
            {field: 'operate', title: '操作', align: 'center', width: 200,
                formatter: function (v, row) {
                    var html = '<div class="operating" data-id="' + row.id + '">';
                    html += '<a href="javascript:;" class="btn-edit">编辑</a>';
                    if (row.status !== 'ON_SALE') {
                        html += '<a href="javascript:;" class="btn-onsale">上架</a>';
                    }
                    if (row.status === 'ON_SALE') {
                        html += '<a href="javascript:;" class="btn-offsale">下架</a>';
                    }
                    html += '</div>';
                    return html;
                }}
        ]
    });

    $grid.on('click', '.btn-edit', function (e) {
        e.preventDefault();
        var id = $(this).closest('.operating').data('id');
        openEdit('edit', {id: id});
    });
    $grid.on('click', '.btn-onsale,.btn-offsale', function (e) {
        e.preventDefault();
        var id = $(this).closest('.operating').data('id');
        var st = $(this).hasClass('btn-onsale') ? 'ON_SALE' : 'OFF_SALE';
        $.dialog.confirm(st === 'ON_SALE' ? '确认上架该服务？' : '确认下架该服务？', function () {
            Public.ajaxPost(ServiceAdmin.url('itemSetStatus'), {id: id, status: st}, function (res) {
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
