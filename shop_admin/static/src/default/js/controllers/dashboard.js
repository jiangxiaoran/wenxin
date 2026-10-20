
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
            this.loadCustomer(7);
            this.loadReturn(7);
            this.initEvent();
        },
        initEvent:function () {
            var that = this;
            $(document).on('click','.orderTimeLine',function () {
                $('.orderTimeLine').removeClass('current');
                $(this).addClass('current');
                var kind = $('#orders').find('[data-for="kind"].current').data('kind')
                if(kind=='order'){
                    that.loadOrder($(this).data('days'));
                }
                if(kind=='buy'){
                    that.loadOrderMoney($(this).data('days'));
                }
                
            });
            $(document).on('click','.returnTimeLine',function () {
                that.loadReturn($(this).data('days'));
            });
            $(document).on('click','.paymentTimeLine',function () {
                that.loadOrderMoney($(this).data('days'));
            });
            $(document).on('click','.customerTimeLine',function () {
                that.loadCustomer($(this).data('days'));
            });
            $(document).on('click','.kind',function () {
                $('.kind').removeClass('current');
                $(this).addClass('current');
                var kind = $(this).data('kind');
                var days = $('#orders').find('[data-for="date"].current').data('days')
                if(kind=='order'){
                    that.loadOrder(days);
                }
                if(kind=='buy'){
                    that.loadOrderMoney(days);
                }
            });

            $(document).on('click','.product',function () {
                $('.product').removeClass('current');
                $(this).addClass('current');
                that.product($(this).data('date'));
            });

            $(document).on('click','.category',function () {
                $('.category').removeClass('current');
                $(this).addClass('current');
                that.category($(this).data('date'));
            });
        },


        loadReturn: function(days)
        {
            var that = this;
            Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Return&met=getReturnNumTimeline&typ=json', {'days':days}, function (resp)
            {
                if (200 == resp.status)
                {
                    that.renderReturnDate(resp.data, days)
                }
                else
                {
                    parent.parent.Public.tips({type: 1, content: n + __("failure") + resp.msg})
                }
            })
        },
        renderReturnDate: function (data,days) {
            $("#return-time-line").dxChart({
                dataSource: data,
                commonSeriesSettings: {
                    argumentField: "time"
                },
                series: [
                    { valueField: "num", name: "退单趋势图", color: "#40bbea" },
                ],
                argumentAxis:{
                    grid:{
                        visible: true
                    }
                },
                tooltip: {
                    enabled: true
                },
                title: __("最近") + days + __("天的退单趋势图"),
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

        loadOrder: function(days)
        {
            var that = this;
            Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=getOrderNumTimeline&typ=json', {'days':days}, function (resp)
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
                    { valueField: "num", name: "订单趋势图", color: "#2c40ea" },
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
            Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=getPaymentDate&typ=json', {'days':days}, function (resp)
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
            $("#order-time-line").dxChart({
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
            Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=getCustomerDate&typ=json', {'days':days}, function (resp)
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
        },
        product: function(date)
        {
            var that = this;
            Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=getProductRank&typ=json', {'date':date}, function (resp)
            {
                if (200 == resp.status)
                {
                    var data = resp.data;
                    var html = '<dt class="row"><span class="col-xs-3">排名</span><span class="col-xs-3">商品</span><span class="col-xs-3">销量</span></dt>';
                    for( var i = 0; i < data.length;i++ ){
                      var rank = i+1;
                      html += '<dd class="row"><span class="col-xs-3">'+rank+'</span><span class="col-xs-3">'+data[i].item_name+'</span><span class="col-xs-3">'+data[i].order_item_nums+'</span></dd>';
                    }
                    
                    $('#product_group').html(html);
                }
                else
                {
                    parent.parent.Public.tips({type: 1, content: n + __("failure") + resp.msg})
                }
            })
        },
        category: function(date)
        {
            var that = this;
            Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=getProductRank&typ=json', {'date':date}, function (resp)
            {
                if (200 == resp.status)
                {
                    
                    var data = resp.data;
                    var html = '<dt class="row"><span class="col-xs-3">排名</span><span class="col-xs-3">分类</span><span class="col-xs-3">销量</span></dt>';
                    for( var i = 0; i < data.length;i++ ){
                      var rank = i+1;
                      html += '<dd class="row"><span class="col-xs-3">'+rank+'</span><span class="col-xs-3">'+data[i].category_name+'</span><span class="col-xs-3">'+data[i].order_item_nums+'</span></dd>';
                    }
                    
                    $('#category_group').html(html);
                }
                else
                {
                    parent.parent.Public.tips({type: 1, content: n + __("failure") + resp.msg})
                }
            })
        },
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
            text:text,
            //url: SYS.config.index_url + '/' +aurl
            url: aurl
        });
    }

    return false;
});