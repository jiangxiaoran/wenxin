<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<?php include __DIR__ . '/_grid_boot.php'; ?>
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-8">
                    <ol class="breadcrumb">
                        <li><a href="javascript:;">服务中心</a></li>
                        <li><a href="javascript:;">技师管理</a></li>
                        <li><strong>技师列表</strong></li>
                    </ol>
                </div>
            </div>
            <div class="explanation" id="explanation">
                <ul>
                    <li>技师必须绑定商城会员 <code>user_id</code>；MVP 可后台直接审核通过并绑定可接服务技能。</li>
                    <li>仅「审核通过」且未暂停的技师会出现在人工派单候选列表。</li>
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
                                            <input class="form-control input-text" name="keyword" placeholder="姓名 / 手机 / user_id">
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">审核:</label>
                                            <select class="form-control" name="audit_status">
                                                <option value="">全部</option>
                                                <option value="APPROVED">已通过</option>
                                                <option value="PENDING">待审核</option>
                                                <option value="REJECTED">已拒绝</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">工作状态:</label>
                                            <select class="form-control" name="work_status">
                                                <option value="">全部</option>
                                                <option value="ONLINE">在线</option>
                                                <option value="OFFLINE">离线</option>
                                                <option value="SUSPENDED">暂停</option>
                                            </select>
                                        </div>
                                        <div class="btn-group form-group-xy">
                                            <a class="btn btn-default btn-primary btn-defined" id="btn-search"><?=__('查询')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-reset"><?=__('重置')?></a>
                                            <a class="btn btn-primary btn-defined" id="btn-add" href="javascript:;">
                                                <i class="fa fa-plus-circle" aria-hidden="true"></i> 录入技师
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
            title: oper === 'add' ? '录入技师' : '编辑技师',
            content: 'url:' + ServiceAdmin.url('technicianEdit', 'e') + (rowId ? ('&id=' + rowId) : ''),
            data: {
                oper: oper,
                rowId: rowId,
                callback: function () { $grid.bootstrapTable('refresh'); }
            },
            width: 560,
            height: 520
        });
    };

    $('#btn-add').click(function (e) {
        e.preventDefault();
        openEdit('add', {});
    });

    ServiceAdmin.initTable($grid, {
        url: ServiceAdmin.url('technicianList'),
        uniqueId: 'id',
        columns: [
            {field: 'id', title: 'ID', align: 'center', width: 60},
            {field: 'real_name', title: '姓名', align: 'center', width: 100},
            {field: 'mobile', title: '手机', align: 'center', width: 120},
            {field: 'user_id', title: '会员ID', align: 'center', width: 90},
            {field: 'skill_names', title: '可接服务', align: 'left',
                formatter: function (v) { return v || '-'; }},
            {field: 'audit_status', title: '审核', align: 'center', width: 90,
                formatter: function (v) {
                    if (v === 'APPROVED') return '<span class="label label-success">已通过</span>';
                    if (v === 'PENDING') return '<span class="label label-warning">待审核</span>';
                    if (v === 'REJECTED') return '<span class="label label-danger">已拒绝</span>';
                    return v || '';
                }},
            {field: 'work_status', title: '工作状态', align: 'center', width: 90,
                formatter: function (v) {
                    if (v === 'ONLINE') return '<span class="label label-success">在线</span>';
                    if (v === 'OFFLINE') return '<span class="label label-default">离线</span>';
                    if (v === 'SUSPENDED') return '<span class="label label-warning">暂停</span>';
                    return v || '';
                }},
            {field: 'updated_at', title: '更新时间', align: 'center', width: 150},
            {field: 'operate', title: '操作', align: 'center', width: 100,
                formatter: function (v, row) {
                    return '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-edit">编辑</a></div>';
                }}
        ]
    });

    $grid.on('click', '.btn-edit', function (e) {
        e.preventDefault();
        var id = $(this).closest('.operating').data('id');
        openEdit('edit', {id: id});
    });
});
</script>
