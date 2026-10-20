;(function (factory) {
    if (typeof define === "function" && define.amd) {
        // AMD模式
        define(["jquery"], factory);
    } else {
        // 全局模式
        factory(jQuery);
    }
}(function ($) {

    pickUp = {
        config: function () {
            var t = this;
            t.url = {
                getOrderByPickUpCode: SYS.CONFIG.index_url + '?mdu=chain&ctl=Chain_Order&met=getOrderByPickUpCode&typ=json',
                doPickUp: SYS.CONFIG.index_url + '?mdu=chain&ctl=Chain_Order&met=doPickUp&typ=json',
            };
            t.orderData = {
                order_info: {},
                delivery_row: {},
                items: {},
            }
        },
        init: function () {
            var t = this;
            t.config(),t.runMethod();
        },
        runMethod: function () {
            var t = this;
            t.clickEvent();
        },
        clickEvent: function () {
            var t = this;
            $(document).on('click', '#J_search', function() {
                var params = $("#pickUpForm").serializeJSON();;
                var url = t.url.getOrderByPickUpCode;
                t.submitForm(url, params);
            });

            $(document).on('click', '#J_pickUp', function() {
                var params = $("#pickUpForm").serializeJSON();;
                var url = t.url.doPickUp;
                t.pickUpOrder(url, params);
            })
            // $(document).bind('keyup', '#chain_code', function(event) {
            //     if (event.keyCode == "13") {
            //         var params = $("#pickUpForm").serializeJSON();;
            //         var url = t.url.doPickUp;
            //         t.pickUpOrder(url, params);
            //     }
            //
            // })
        },
        checkFormData: function(params)
        {
            if (params.chain_code == "")
            {
                parent.Public.tips({type: 1, content: __('请输入自提码')});
                return false;
            }
            return true;
        },
        // 自提
        pickUpOrder: function (url, params)
        {
            if (params.chain_code == "")
            {
                parent.Public.tips({type: 1, content: __('请输入自提码')});
                return false;
            }

            if (params.order_id == "")
            {
                parent.Public.tips({type: 1, content: __('请输入自提码查询订单号')});
                return false;
            }


            /******

            var title = __(params.order_id + '-订单详情');
            url =  SYS.CONFIG.index_url + '?mdu=chain&ctl=Chain_Order&met=detail&tab=stock&order_id=' + params.order_id;


            parent.tab.addTabItem({
                tabid: 'Order_Base-detail',
                text:title,
                url: url
            });

            return;
            *****/
             if($(".order_state").val()!=2060)
             {
   //修正为数组，统一使用reviewShipping
            params.order_id = [params.order_id];

            $.dialog.confirm(__('确定提货！'), function() {
                Public.ajaxPost(url, params, function (result)
                {
                    if (result.status == 200)
                    {
                        parent.Public.tips({content: __('提货成功！')});
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: result.msg || __('操作无法成功，请稍后重试！')});
                    }
                });
            });
             }
         
        },
        submitForm: function(url, params)
        {
            var t = this;
            if (t.checkFormData(params)) {
                Public.ajaxPost(url, params, function (result)
                {
                    if (result.status == 200)
                    {
                        t.renderOrderData(result.data);
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: result.msg || __('操作无法成功，请稍后重试！')});
                    }
                });
            }
        },
        renderOrderData: function (data) {
            var t = this;
            t.orderData.order_info = data;
            t.orderData.delivery_row = data.delivery;
            t.orderData.items = data.items;
            if (t.orderData.order_info.order_id) {
                $('[name="order_id"]').val(t.orderData.order_info.order_id);
                $('#orderData').removeClass('hide');
                $('#J_pickUp').removeClass('hide');

            }
               // 状态为2040时,隐藏
            //alert(t.orderData.order_info.order_state_id);
           // console.log('状态为');
          //  console.log(t.orderData.order_info.order_state_id);
            

            if(t.orderData.order_info.order_state_id=='2040'){
                $('#J_pickUp').addClass('hide');
            };
            var fundCallback = new Vue({
                el: '#orderData',
                data: t.orderData,
            });
        },

    },
        $(function () {
            pickUp.init()
        })
}));