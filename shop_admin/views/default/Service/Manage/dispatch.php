<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<?php include __DIR__ . '/_grid_boot.php'; ?>
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-8">
                    <ol class="breadcrumb">
                        <li><a href="javascript:;">服务中心</a></li>
                        <li><a href="javascript:;">派单管理</a></li>
                        <li><strong>待派订单</strong></li>
                    </ol>
                </div>
            </div>
            <div class="explanation" id="explanation">
                <ul>
                    <li>MVP 仅支持<strong>人工派单</strong>：支付成功后的订单进入待派单，由运营指定技师。</li>
                    <li>派单后订单进入已接单，技师可在技师工作台履约。</li>
                </ul>
            </div>
        </section>
        <div class="content-wrap">
            <div class="panel panel-default panel-intro">
                <div class="panel-body pt-5">
                    <div class="tab-content">
                        <div class="tab-pane active">
                            <form class="form-inline title-form" id="search-form">
                                <input type="hidden" name="order_status" value="PENDING_DISPATCH">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label">关键词:</label>
                                            <input class="form-control input-text" name="keyword" placeholder="订单号 / 联系人 / 手机">
                                        </div>
                                        <div class="btn-group form-group-xy">
                                            <a class="btn btn-default btn-primary btn-defined" id="btn-search"><?=__('查询')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-reset"><?=__('重置')?></a>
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

    var openAssign = function (row) {
        ServiceAdmin.openDialog({
            title: '人工派单 - ' + (row.order_no || ''),
            content: 'url:' + ServiceAdmin.url('assignEdit', 'e') + '&order_id=' + row.id,
            data: {
                orderId: row.id,
                orderNo: row.order_no,
                serviceName: row.service_name,
                callback: function () { $grid.bootstrapTable('refresh'); }
            },
            width: 480,
            height: 320
        });
    };

    ServiceAdmin.initTable($grid, {
        url: ServiceAdmin.url('orderList'),
        uniqueId: 'id',
        columns: [
            {field: 'id', title: 'ID', align: 'center', width: 60},
            {field: 'order_no', title: '订单号', align: 'center', width: 170},
            {field: 'service_name', title: '服务', align: 'left'},
            {field: 'contact_name', title: '联系人', align: 'center', width: 90},
            {field: 'contact_mobile', title: '手机', align: 'center', width: 110},
            {field: 'appointment_date', title: '预约日', align: 'center', width: 110},
            {field: 'appointment_time_slot', title: '时段', align: 'center', width: 110},
            {field: 'payable_yuan', title: '应付(元)', align: 'right', width: 90,
                formatter: function (v) { return '¥' + (v || '0.00'); }},
            {field: 'created_at', title: '下单时间', align: 'center', width: 150},
            {field: 'operate', title: '操作', align: 'center', width: 100,
                formatter: function (v, row) {
                    return '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-assign">派单</a></div>';
                }}
        ]
    });

    $grid.on('click', '.btn-assign', function (e) {
        e.preventDefault();
        var id = $(this).closest('.operating').data('id');
        var row = $grid.bootstrapTable('getRowByUniqueId', id) || {id: id};
        openAssign(row);
    });
});
</script>
