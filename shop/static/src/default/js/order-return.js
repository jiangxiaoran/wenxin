$(function(){
    $('body').on('click','.J_return',function () {
        var _form_param = $('form.return-info').serializeObject();
        _form_param.order_id = $(this).data('order_id');
        _form_param.order_item_id = $(this).data('order_item_id');
        _form_param.refund_type = 2;

        if (validReturnData(_form_param)) {
            // 退货申请提交
            $.request({
                type:'post',
                url: SYS.URL.user.return_add_one,
                dataType:'json',
                async: false,
                data: _form_param,
                success:function(result){
                    if (result.status != 200) {
                        Public.showErrorModal(result.msg);
                        return false;
                    }
                    window.location.href = SYS.URL.user.return_lists.replace('json', 'e');
                }
            });
        }
    });
    
    
    function validReturnData(param) {
        var order_item_payment_amount = $('#returnAble').html();
        if (isNaN(parseFloat(param.return_refund_amount)) || parseFloat(param.return_refund_amount) > parseFloat(order_item_payment_amount) || parseFloat(param.return_refund_amount) <= 0) {
            Public.showErrorModal('退款金额不能为空，或不能超过可退金额');
            return false;
        }
        if (param.return_buyer_message.length == 0) {
            Public.showErrorModal('请填写退款说明');
            return false;
        }
        if (isNaN(param.return_item_num) || parseInt(param.return_item_num) <= 0 || parseInt(param.return_item_num) > parseInt(order_item_quantity)) {
            Public.showErrorModal('退货数据不能为空，或不能超过可退数量');
            return false;
        }
        return true;
    }
});