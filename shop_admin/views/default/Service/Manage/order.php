<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<?php include __DIR__ . '/_grid_boot.php'; ?>
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-8">
                    <ol class="breadcrumb">
                        <li><a href="javascript:;">服务中心</a></li>
                        <li><a href="javascript:;">服务订单</a></li>
                        <li><strong>全部订单</strong></li>
                    </ol>
                </div>
            </div>
            <div class="explanation" id="explanation">
                <ul>
                    <li>按状态筛选订单；待支付单在开启 mock_pay 时可模拟支付（仅本机/测站）。</li>
                    <li>待派单请到「派单管理 → 待派订单」统一处理。</li>
                </ul>
            </div>
        </section>
        <div class="content-wrap">
            <div class="panel panel-default panel-intro">
                <div class="panel-heading" style="padding:8px 15px 0;">
                    <ul class="nav nav-tabs" id="status-tabs">
                        <li class="active" data-status=""><a href="javascript:;">全部</a></li>
                        <li data-status="PENDING_PAYMENT"><a href="javascript:;">待支付</a></li>
                        <li data-status="PENDING_DISPATCH"><a href="javascript:;">待派单</a></li>
                        <li data-status="IN_PROGRESS_GROUP"><a href="javascript:;">服务中</a></li>
                        <li data-status="COMPLETED"><a href="javascript:;">已完成</a></li>
                        <li data-status="CANCELLED"><a href="javascript:;">已取消</a></li>
                    </ul>
                </div>
                <div class="panel-body pt-5">
                    <div class="tab-content">
                        <div class="tab-pane active">
                            <form class="form-inline title-form" id="search-form">
                                <input type="hidden" name="order_status" id="order_status" value="">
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
    var mockPay = 0;

    Public.ajaxGet(ServiceAdmin.url('mockPayFlag'), {}, function (res) {
        if (res && res.status == 200 && res.data) mockPay = parseInt(res.data.mock_pay, 10) || 0;
    });

    $('#status-tabs').on('click', 'li', function (e) {
        e.preventDefault();
        $('#status-tabs li').removeClass('active');
        $(this).addClass('active');
        $('#order_status').val($(this).data('status') || '');
        $grid.bootstrapTable('refresh', {pageNumber: 1});
    });

    var openDetail = function (id) {
        ServiceAdmin.openDialog({
            title: '订单详情',
            content: 'url:' + ServiceAdmin.url('orderDetail', 'e') + '&id=' + id,
            width: 720,
            height: 560,
            button: [{name: '关闭', callback: true}]
        });
    };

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
            width: 520,
            height: 360
        });
    };

    ServiceAdmin.initTable($grid, {
        url: ServiceAdmin.url('orderList'),
        uniqueId: 'id',
        columns: [
            {field: 'id', title: 'ID', align: 'center', width: 60},
            {field: 'order_no', title: '订单号', align: 'center', width: 170},
            {field: 'service_name', title: '服务', align: 'left'},
            {field: 'contact_name', title: '联系人', align: 'center', width: 80},
            {field: 'contact_mobile', title: '手机', align: 'center', width: 110},
            {field: 'payable_yuan', title: '应付', align: 'right', width: 80,
                formatter: function (v) { return '¥' + (v || '0.00'); }},
            {field: 'order_status_label', title: '订单状态', align: 'center', width: 90},
            {field: 'pay_status', title: '支付', align: 'center', width: 80},
            {field: 'appointment_date', title: '预约日', align: 'center', width: 100},
            {field: 'created_at', title: '下单时间', align: 'center', width: 150},
            {field: 'operate', title: '操作', align: 'center', width: 180,
                formatter: function (v, row) {
                    var html = '<div class="operating" data-id="' + row.id + '">';
                    html += '<a href="javascript:;" class="btn-detail">详情</a>';
                    if (row.order_status === 'PENDING_DISPATCH') {
                        html += '<a href="javascript:;" class="btn-assign">派单</a>';
                    }
                    if (mockPay && row.order_status === 'PENDING_PAYMENT') {
                        html += '<a href="javascript:;" class="btn-mockpay">模拟支付</a>';
                    }
                    html += '</div>';
                    return html;
                }}
        ]
    });

    $grid.on('click', '.btn-detail', function (e) {
        e.preventDefault();
        openDetail($(this).closest('.operating').data('id'));
    });
    $grid.on('click', '.btn-assign', function (e) {
        e.preventDefault();
        var id = $(this).closest('.operating').data('id');
        openAssign($grid.bootstrapTable('getRowByUniqueId', id) || {id: id});
    });
    $grid.on('click', '.btn-mockpay', function (e) {
        e.preventDefault();
        var id = $(this).closest('.operating').data('id');
        $.dialog.confirm('仅本机/测站可用。确认模拟支付成功？', function () {
            Public.ajaxPost(ServiceAdmin.url('orderMarkPaid'), {order_id: id}, function (res) {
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
