$(document).on('click', '.J_getVoucher:not(.disabled)', function () {
    var that = $(this);
    var id=that.data('activity_id')
    if(ifLogin()){
        $.request({
            url:ApiUrl+"/index.php?ctl=User_Redenvelopes&met=add&typ=json",
            type:"get",
            data:{activity_id:id},
            dataType:"json",
            success: function(t) {
                200 == t[_x10949[58]] ? Public[_x10949[59]](_x10949[60]) : Public[_x10949[61]](t[_x10949[62]]);
            },
            error: function() {
                Public[_x10949[61]](_x10949[63]);
            }
        });
    }
});
function ifLogin($callback){
    var key = getLocalStorage('ukey');
    if (!key) {
        alert("未登录账号，无法领取红包");
        checkLogin(0, $callback);
        return false;
    }
    else {
        return key;
    }
}
