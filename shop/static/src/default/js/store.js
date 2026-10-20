$(function() {
    var store_id = $('#store_category').data('store_id');
    //收藏店铺
    $(document).on('click', "#store_notcollect", function() {
        //添加收藏
        var f_result = favoriteStore(store_id);
        if (f_result) {
            $("#store_notcollect").hide();
            $("#store_collected").show();
            var t;
            var favornum = (t = parseInt($("#store_favornum_hide").val())) > 0?t+1:1;
            $('#store_favornum').html(favornum);
            $('#store_favornum_hide').val(favornum);
        }
    });
    //取消店铺收藏
    $(document).on('click', "#store_collected", function() {
        //取消收藏
        var f_result = dropFavoriteStore(store_id);
        if (f_result) {
            $("#store_collected").hide();
            $("#store_notcollect").show();
            var t;
            var favornum = (t = parseInt($("#store_favornum_hide").val())) > 1?t-1:0;
            $('#store_favornum').html(favornum);
            $('#store_favornum_hide').val(favornum);
        }
    });
    $(document).on('click', '.J_getVoucher:not(.disabled)', function () {
        var that = $(this);
        //get_voucher(that.data('activity_id'));
    });
    $(document).ready(function() {
        getStoreVoucher();
    });
    //加载店铺促销活动
    function getStoreVoucher(){
        $.request({
            type: 'post',
            url: SYS.URL.point.voucher,
            data: {store_id: store_id},
            dataType: 'json',
            success: function(result) {
                result.data.store_id = store_id;
                console.info(result.data);
                renderStoreVoucher(result.data);
            }
        });
    };

    function renderStoreVoucher(data) {
        if (data.records)
        {
            var app6 = new Vue({
                el: '#J_voucherList',
                data: data
            });

            $('#J_voucherList').removeClass('hide');
        }
    };

    /*$(document).on('click', "#store_navbar ul li", function() {
        if ($(this).hasClass('activity_list_btn')){
            $('#goodsList').addClass('hide');
            $('#activityList').removeClass('hide');
            getStoreActivity();
        } else {
            $('#goodsList').removeClass('hide');
            $('#activityList').addClass('hide');
        }
    });
    //加载店铺促销活动
    function getStoreActivity(){
        $.request({
            type: 'post',
            url: SYS.URL.store.activity,
            data: {store_id: store_id},
            dataType: 'json',
            success: function(result) {
                result.data.store_id = store_id;
                renderStoreActivity(result.data);
            }
        });
    };
    function renderStoreActivity(data) {
        var app6 = new Vue({
            el: '#activityList',
            data: data
        })
    };*/
});
/*if (data.analytics.store_favorite_num) {
    $("#store_notcollect").hide();
    $("#store_collected").show();
}else{
    $("#store_notcollect").show();
    $("#store_collected").hide();
}*/
if ($('#store_category').length > 0)
{
    /*
    $.send(sprintf("%s?ctl=%s&met=%s&typ=json", SYS.CONFIG.index_url, 'Store', 'productCategory'), {store_id:('#store_category').data('store_id')}, function(result){

    });
    */

    $('#store_category').load(sprintf("%s?ctl=%s&met=%s&typ=e&store_id=%d&_pjax=1", SYS.CONFIG.index_url, 'Store', 'productCategory', $('#store_category').data('store_id')))
}


if ($('#store_product_popular').length > 0)
{
    $('#store_product_popular').load(sprintf("%s?ctl=%s&met=%s&typ=e&store_id=%d&sidx=product_sale_num&sord=DESC&_pjax=1", SYS.CONFIG.index_url, 'Store', 'productPopular', $('#store_product_popular').data('store_id')), function ()
    {
        window.$.common.initEvent($('#store_product_popular'));
    });

}

