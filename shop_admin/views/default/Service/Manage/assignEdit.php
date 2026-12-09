<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<?php include __DIR__ . '/_form_boot.php'; ?>
<div class="svc-form-page">
    <form id="manage-form">
        <input type="hidden" name="order_id" id="order_id" value="">
        <div class="form-row">
            <div class="lab">订单号</div>
            <div class="ctl"><div id="order_no_txt" style="padding-top:8px;font-size:13px;">-</div></div>
        </div>
        <div class="form-row">
            <div class="lab">服务</div>
            <div class="ctl"><div id="service_name_txt" style="padding-top:8px;font-size:13px;">-</div></div>
        </div>
        <div class="form-row">
            <div class="lab"><span class="req">*</span>指定技师</div>
            <div class="ctl">
                <select class="form-control" name="technician_id" id="technician_id">
                    <option value="">请选择技师</option>
                </select>
            </div>
        </div>
    </form>
</div>
<script>
$(function () {
    var api = frameElement && frameElement.api;
    var tipFn = (parent && parent.Public && parent.Public.tips) ? parent.Public.tips : (Public.tips || function () {});
    var postFn = (parent && parent.Public && parent.Public.ajaxPost) ? parent.Public.ajaxPost.bind(parent.Public) : Public.ajaxPost;
    var getFn = (parent && parent.Public && parent.Public.ajaxGet) ? parent.Public.ajaxGet.bind(parent.Public) : Public.ajaxGet;
    var orderId = (api && api.data && api.data.orderId) ? api.data.orderId : (($.getUrlParam && $.getUrlParam('order_id')) || '');

    $('#order_id').val(orderId);
    if (api && api.data) {
        $('#order_no_txt').text(api.data.orderNo || '-');
        $('#service_name_txt').text(api.data.serviceName || '-');
    }

    getFn(SYS.CONFIG.index_url + '?ctl=Service_Manage&met=technicianOptions&typ=json', {}, function (res) {
        var html = '<option value="">请选择技师</option>';
        if (res && res.status == 200 && res.data && res.data.items) {
            $.each(res.data.items, function (_, it) {
                html += '<option value="' + it.id + '">#' + it.id + ' '
                    + $('<div/>').text(it.real_name || '').html()
                    + (it.mobile ? (' / ' + it.mobile) : '')
                    + ' [' + (it.work_status || '') + ']</option>';
            });
        }
        $('#technician_id').html(html);
    });

    api && api.button({
        id: 'confirm',
        name: '确认派单',
        focus: true,
        callback: function () {
            if (!$('#technician_id').val()) {
                tipFn({type: 1, content: '请选择技师'});
                return false;
            }
            postFn(SYS.CONFIG.index_url + '?ctl=Service_Manage&met=orderAssign&typ=json', {
                order_id: $('#order_id').val(),
                technician_id: $('#technician_id').val()
            }, function (res) {
                if (res && res.status == 200) {
                    tipFn({content: res.msg || '派单成功'});
                    if (api.data && api.data.callback) api.data.callback(res.data);
                    api.close();
                } else {
                    tipFn({type: 1, content: (res && res.msg) || '派单失败'});
                }
            });
            return false;
        }
    });
});
</script>
