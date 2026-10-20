
$(function(){
    $('body').on('click','#J_removeReturn',function () {
        var that = $(this);
        var return_id = that.data('return_id'),
            url = SYS.URL.user.return_cancel,
            data = {return_id: return_id};
        $.request({
            type: 'post',
            url: url,
            data: data,
            dataType: 'json',
            async: false,
            success: function (res) {
                if (res && res.status == 200) {
                   window.location.href = SYS.URL.user.return_lists.replace('json', 'e');
                } else {
                    Public.showErrorModal(res.msg);
                }
            }
        });
    });
    $('body').on('click','#J_confirmRefund',function () {
        
        var that = $(this);
        var return_id = that.data('return_id'),
            url = SYS.URL.user.return_confirm_refund.replace('json', 'e'),
            data = {return_id:return_id};
        console.info(data)
        $.request({
            type: 'post',
            url: url,
            data: data,
            dataType: 'json',
            async: false,
            success: function (res) {
                if (res && res.status == 200) {
                    window.location.href = SYS.URL.user.return_lists.replace('json', 'e');
                } else {
                    Public.showErrorModal(res.msg);
                }
            }
        });
    });
});

