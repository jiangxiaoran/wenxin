<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <ol class="breadcrumb">
                <li><a href="javascript:;">物业集成</a></li>
                <li><strong>缴费事件</strong></li>
            </ol>
        </section>
        <div class="content-wrap">
            <div class="panel panel-default panel-intro">
                <div class="panel-body pt-5">
                    <form class="form-inline title-form">
                        <div class="form-group">
                            <label>event_id:</label>
                            <input class="form-control input-text" name="event_id">
                        </div>
                        <div class="form-group">
                            <label>订单号:</label>
                            <input class="form-control input-text" name="property_order_id">
                        </div>
                        <div class="form-group">
                            <label>会员:</label>
                            <input class="form-control input-text" name="property_member_id">
                        </div>
                        <div class="form-group">
                            <label>事件状态:</label>
                            <select class="form-control" name="event_status">
                                <option value="">全部</option>
                                <option value="SUCCEEDED">SUCCEEDED</option>
                                <option value="FAILED">FAILED</option>
                                <option value="PROCESSING">PROCESSING</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>奖励状态:</label>
                            <select class="form-control" name="reward_status">
                                <option value="">全部</option>
                                <option value="GRANTED">GRANTED</option>
                                <option value="NOT_GRANTED">NOT_GRANTED</option>
                                <option value="PENDING">PENDING</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label><input type="checkbox" name="only_abnormal" value="1"> 仅异常</label>
                        </div>
                        <div class="btn-group form-group-xy">
                            <a class="btn btn-primary btn-defined" id="btn-search">查询</a>
                            <a class="btn btn-default btn-defined" id="btn-reset">重置</a>
                            <a class="btn btn-default btn-defined" id="btn-export">导出</a>
                        </div>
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
    var $handle = $.extend(handle, {
        operFormatter: function () { return ''; },
        initDom: function () { return this; },
        initEvent: function () {
            var t = this;
            $('#btn-search').click(function (e) {
                e.preventDefault();
                var q = $(this).parents('form').serializeJSON();
                if (!$('input[name=only_abnormal]').is(':checked')) { delete q.only_abnormal; }
                else { q.only_abnormal = 1; }
                t.refreshGrid({query: q});
            });
            $('#btn-reset').click(function (e) {
                e.preventDefault();
                $(this).parents('form')[0].reset();
            });
            $('#btn-export').click(function (e) {
                e.preventDefault();
                var q = $(this).parents('form').serializeJSON();
                if (!$('input[name=only_abnormal]').is(':checked')) { delete q.only_abnormal; }
                else { q.only_abnormal = 1; }
                window.open(SYS.CONFIG.index_url + '?ctl=Property_Manage&met=paymentEventExport&typ=e&' + $.param(q));
            });
            return this;
        },
        initGridEvent: function () { return this; }
    });
    var cols = [
        {field: 'id', title: 'ID', align: 'center'},
        {field: 'event_id', title: '事件ID', align: 'center'},
        {field: 'property_order_id', title: '缴费单号', align: 'center'},
        {field: 'property_member_id', title: '物业会员', align: 'center'},
        {field: 'mall_user_id', title: '商城用户', align: 'center'},
        {field: 'amount', title: '金额', align: 'center'},
        {field: 'event_status', title: '事件状态', align: 'center'},
        {field: 'reward_status', title: '奖励状态', align: 'center'},
        {field: 'points_granted', title: '积分', align: 'center'},
        {field: 'rule_version', title: '规则版本', align: 'center'},
        {field: 'reason', title: '原因', align: 'center'},
        {field: 'points_history_id', title: '流水ID', align: 'center'},
        {field: 'processed_at', title: '处理时间', align: 'center'}
    ];
    $handle.init($grid, $form, 'id', 'Property_Manage', '');
    $handle.initDom().initEvent().initGrid(cols, {
        url: SYS.CONFIG.index_url + '?ctl=Property_Manage&met=paymentEventList&typ=json',
        uniqueId: 'id', idField: 'id', sortName: 'id', sortOrder: 'desc',
        jsonReader: {root: 'data.items', records: 'data.records', total: 'data.total', repeatitems: false, id: 'id'}
    }).initGridEvent();
});
</script>
