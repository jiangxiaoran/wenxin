;(function (factory) {
    if (typeof define === "function" && define.amd) {
        // AMD模式
        define(["jquery"], factory);
    } else {
        // 全局模式
        factory(jQuery);
    }
}(function ($) {

    /*Point = {
        init: function () {
            this.Loading();
            this.clickEvent();
        },
        config:{
            page:1,
            rows:3
        },

        clickEvent:function () {
            $(document).on('click', '.J_getVoucher:not(.disabled)', function () {
                var that = $(this);
                get_voucher(that.data('activity_id'));
            });
        },
        Loading:function () {
            var that = this;
            $.ajax({
                url:  SYS.URL.point.voucher,
                data: {page: that.config.page, rows: that.config.rows},
                dataType: 'json',
                success : function(result){

                    var app6 = new Vue({
                        el: '#voucher-list',
                        data: result.data
                    })
                }
            });
        }
    },*/
        /*$(function () {
            if (typeof Vue == 'undefined'){
                $.getScript(SYS.CONFIG.static_url + '/../common/js/vue.min.js', function(){}, true);
            }
            Point.init()
        })*/

    // point_detail

    $('.point-buy').on('click', function(){

        var params = {};

        params.ud_id  = $('.address-info').val();
        params.buynum = $("#cart_quantity").val();
        params.activity_id = $(this).data('activity_id');
        params.activity_item_id = $(this).data('activity_item_id');
        params.activity_type_id = $(this).data('activity_type_id');

        if (params.ud_id == 0)
        {
            Public.showErrorModal('请选择添加收货地址!');
            return false;
        }

        if( params.buynum*1 < 1 ){
             Public.showErrorModal('请填写兑换数量!');
            return false;
        }

        Public.tipMsg('确认兑换？', function(){
            $.ajax({
                type: "POST",
                url: SYS.URL.user.add_point_shopping_order,
                data:params,
                dataType:'json',
                async: false,
                error: function(data) {
                    setTimeout(function(){
                        Public.showErrorModal(data.msg);
                    }, 500);
                },
                success: function(data) {

                    if (data.status == 200)
                    {
                        setTimeout(function(){
                            Public.showErrorModal(data.msg);
                        }, 500);
                        location.href=SYS.CONFIG.index_url + "?ctl=User_Order&met=index1&action="
                    }
                    else
                    {
                        setTimeout(function(){
                            Public.showErrorModal(data.msg);
                        }, 500);
                    }
                }
            });
        });
    })
}));