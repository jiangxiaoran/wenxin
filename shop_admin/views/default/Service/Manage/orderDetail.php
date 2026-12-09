<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<div class="page" style="padding:12px 16px;">
    <table class="table table-bordered table-condensed" id="detail-table">
        <tbody>
        <tr><th width="120">加载中…</th><td></td></tr>
        </tbody>
    </table>
</div>
<script>
$(function () {
    var getFn = (parent && parent.Public && parent.Public.ajaxGet) ? parent.Public.ajaxGet.bind(parent.Public) : Public.ajaxGet;
    var tipFn = (parent && parent.Public && parent.Public.tips) ? parent.Public.tips : (Public.tips || function () {});
    var id = ($.getUrlParam && $.getUrlParam('id')) || '';

    var row = function (k, v) {
        return '<tr><th width="130">' + k + '</th><td>' + (v == null || v === '' ? '-' : v) + '</td></tr>';
    };

    getFn(SYS.CONFIG.index_url + '?ctl=Service_Manage&met=orderGet&typ=json', {id: id}, function (res) {
        if (!(res && res.status == 200 && res.data)) {
            tipFn({type: 1, content: (res && res.msg) || '加载失败'});
            return;
        }
        var d = res.data;
        var html = '';
        html += row('订单号', d.order_no);
        html += row('服务', d.service_name);
        html += row('用户ID', d.user_id);
        html += row('联系人', d.contact_name + ' / ' + d.contact_mobile);
        html += row('预约', (d.appointment_date || '-') + ' ' + (d.appointment_time_slot || ''));
        html += row('应付/已付', '¥' + (d.payable_yuan || '0.00') + ' / ¥' + (d.paid_yuan || '0.00'));
        html += row('订单状态', d.order_status_label + ' (' + d.order_status + ')');
        html += row('支付状态', d.pay_status);
        html += row('履约状态', d.fulfillment_status);
        if (d.technician) {
            html += row('技师', '#' + d.technician.id + ' ' + d.technician.real_name + ' / ' + (d.technician.mobile || ''));
        } else {
            html += row('技师', '未派单');
        }
        html += row('下单时间', d.created_at);
        html += row('支付时间', d.paid_at);
        html += row('完成时间', d.completed_at);
        if (d.payments && d.payments.length) {
            var pays = [];
            $.each(d.payments, function (_, p) {
                pays.push(p.payment_no + ' / ' + p.payment_type + ' / ' + p.status + ' / ¥' + (Number(p.amount) / 100).toFixed(2));
            });
            html += row('支付单', pays.join('<br>'));
        }
        $('#detail-table tbody').html(html);
    });
});
</script>
