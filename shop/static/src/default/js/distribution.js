/**
 * Created by tech1001 on 2017/8/23.
 */
;(function (factory) {
    if (typeof define === "function" && define.amd) {
        // AMD模式
        define(["jquery"], factory);
    } else {
        // 全局模式
        factory(jQuery);
    }
}(function ($) {

    Distribution = {
        init: function () {
           this.clickEvent();
        },
        config:{
            
        },
        clickEvent:function(){
            var that = this;
            //申请分销商
            $(document).on('click','.apply-to',function(){
                var store_id = $(this).data('store_id');
                that.applyDistritor( store_id );
            });

            //一键上架分销商品
            $(document).on('click','.upload-to',function(){
                var product_id = $(this).data('product_id');
                that.uploadDisProduct( product_id )
            })
            
        },
        applyDistritor:function( store_id ){
            var that = this;
            //支付方式选择
            $.request({
                type: "POST",
                url: SYS.URL.distribution.applyDistritor,
                dataType: "json",
                data: {
                    store_id: store_id,
                },
                timeout: 1e4,
                error: function () {
                    Public.showErrorModal("网络超时，请刷新重试！")
                },
                success: function (res) {
                    res && 200 === res.status ?  Public.showInfoModal('操作成功，等待供应商审核',function(){
                        location.reload()
                    }): Public.showInfoModal(res.msg)
                }
            });
        },
        uploadDisProduct:function( product_id ){
            var that = this;
            //支付方式选择
            $.request({
                type: "POST",
                url: SYS.URL.distribution.uploadDisProduct,
                dataType: "json",
                data: {
                    product_id: product_id,
                },
                timeout: 1e4,
                error: function () {
                    Public.showErrorModal("网络超时，请刷新重试！")
                },
                success: function (res) {
                    res && 200 === res.status ? (
                        Public.tipMsg('操作成功',
                            function(){
                                location.reload()
                            }
                        )
                    ) : Public.showInfoModal(res.msg)
                }
            });
        },
    };

    $(function () {
        Distribution.init();

    });
}));


