
$(function(){
    var $messages = $('#sys_notice');

    if($.isFunction($.fn.perfectScrollbar))
    {
        $messages.perfectScrollbar('destroy');
        $messages.perfectScrollbar();
    }

    $.chart = {
        init:function () {
            this.loadOrder(7);
            this.loadOrderMoney(7);
            this.loadCustomer(7);
            this.initEvent();
        },
        initEvent:function () {
            var that = this;
            $(document).on('click','.orderTimeLine',function () {
                that.loadOrder($(this).data('days'));
            });
            $(document).on('click','.paymentTimeLine',function () {
                that.loadOrderMoney($(this).data('days'));
            });
            $(document).on('click','.customerTimeLine',function () {
                that.loadCustomer($(this).data('days'));
            });
        },


        loadOrder: function(days)
        {
            var that = this;
            Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=chain&ctl=Order_Base&met=getOrderNumTimeline&typ=json', {'days':days}, function (resp)
            {
                if (200 == resp.status)
                {
                    that.renderOrderDate(resp.data, days)
                }
                else
                {
                    parent.parent.Public.tips({type: 1, content: n + __("failure") + resp.msg})
                }
            })
        },
        renderOrderDate: function (data,days) {
            $("#order-time-line").dxChart({
                dataSource: data,
                commonSeriesSettings: {
                    argumentField: "time"
                },
                series: [
                    { valueField: "num", name: __("订单趋势图"), color: "#2c40ea" },
                ],
                argumentAxis:{
                    grid:{
                        visible: true
                    }
                },
                tooltip: {
                    enabled: true
                },
                title: __("最近") + days + __("天的订单趋势图"),
                legend: {
                    verticalAlignment: "bottom",
                    horizontalAlignment: "center"
                },
                commonPaneSettings: {
                    border: {
                        visible: true,
                        right: false
                    }
                }
            });
        },
        loadOrderMoney: function(days)
        {
            var that = this;
            Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=chain&ctl=Order_Base&met=getPaymentDate&typ=json', {'days':days}, function (resp)
            {
                if (200 == resp.status)
                {
                    that.renderOrderMoneyDate(resp.data, days)
                }
                else
                {
                    parent.parent.Public.tips({type: 1, content: n + __("failure") + resp.msg})
                }
            })
        },
        renderOrderMoneyDate: function (data,days) {
            $("#order-money-time-line").dxChart({
                dataSource: data,
                commonSeriesSettings: {
                    argumentField: "time"
                },
                series: [
                    { valueField: "num", name: __("订单成交金额趋势图"), color: "#eabe62" },
                ],
                argumentAxis:{
                    grid:{
                        visible: true
                    }
                },
                tooltip: {
                    enabled: true
                },
                title: __("最近") + days + __("天的订单成交金额趋势图"),
                legend: {
                    verticalAlignment: "bottom",
                    horizontalAlignment: "center"
                },
                commonPaneSettings: {
                    border: {
                        visible: true,
                        right: false
                    }
                }
            });
        },
        loadCustomer: function(days)
        {
            var that = this;
            Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=chain&ctl=Order_Base&met=getCustomerDate&typ=json', {'days':days}, function (resp)
            {
                if (200 == resp.status)
                {
                    that.renderCustomerDate(resp.data, days)
                }
                else
                {
                    parent.parent.Public.tips({type: 1, content: n + __("failure") + resp.msg})
                }
            })
        },
        renderCustomerDate: function (data,days) {
            $("#customer-time-line").dxChart({
                dataSource: data,
                commonSeriesSettings: {
                    argumentField: "time"
                },
                series: [
                    { valueField: "num", name: __("提交订单的客户数"), color: "#ea2053" },
                ],
                argumentAxis:{
                    grid:{
                        visible: true
                    }
                },
                tooltip: {
                    enabled: true
                },
                title: __("最近") + days + __("天的消费的客户数量"),
                legend: {
                    verticalAlignment: "bottom",
                    horizontalAlignment: "center"
                },
                commonPaneSettings: {
                    border: {
                        visible: true,
                        right: false
                    }
                }
            });
        }
    };
    $.chart.init();
});


$('#dashboard a').click(function(e){

    e.preventDefault();

    var aurl = $(this).attr('href');
    var text = $(this).find('span').html();


    var target = $(this).attr('target');

    if (target == '_blank')
    {
        return true;
    }
    else
    {
        parent.tab.addTabItem({
            text: text,
            url : aurl
        });
    }

    return false;
});