var $data_detail ={},$data_stock={};$data_payment={fund:{}};

$(function () {
    var t = Public.urlParam();
    var warehouse_default_id = null;
    var warehouseCombo = null;
    {
        var $col_model = [{
            field: "item_name",
            title: __("商品名称"),
            classes: "",
            align: "center",
            visible: true,
            formatter: function (val, row, index) {
                var r = {
                    "0": __("无"),
                    "1101": __("加价购"),
                    "1102": __("店铺满赠"),
                    "1103": __("限时折扣"),
                    "1104": __("优惠套装"),
                    "1105": __("店铺优惠券"),
                    "1106": __("拼团"),
                    "1107": __("满减")
                };

                if (row.activity_type_id)
                {
                    return sprintf('%s <span class="label label_success">%s</span>', val, r[row.activity_type_id]);
                }
                else
                {
                    return val;
                }
            }
        }, {
            field: "unit_id",
            title: __("单位"),
            classes: "",
            align: "center",
            visible: true
        },{
            field: "unit_name",
            title: __("单位"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "order_item_unit_price",
            title: __("单价"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "order_item_quantity",
            title: __("数量"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "order_item_weight_total",
            title: __("重量小计"),
            classes: "",
            align: "center",
            visible: true
        },{
            field: "order_item_amount",
            title: __("金额小计"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "order_item_note",
            title: __("备注"),
            classes: "",
            align: "center",
            visible: true,
            formatter: function (val, row, index) {
            }
        }];
    }


    {
        var $col_model_stock =[];
    }
    {
        var $col_model_fund = [];
    }


    orderDetail = {
        loadOrderDetail:function (url,  data) {
            $('.grid-wrap-order-detail').html('<table id="grid_order_detail"></table>');
            var $grid = $('#grid_order_detail');

            data = $.extend({'typ':'json'}, data);

            Public.ajaxPost(url, data, function (res)
            {
                if (res && res.status == 200)
                {
                    $data_detail.delivery_row =  res.data.delivery;
                    $data_detail.order_base_row =  res.data;
                    $data_detail.state_log =  res.data.state_log_items;
                    $('#grid_order_detail').jqGrid({
                        data: res.data.items,
                        datatype: 'local',
                        autowidth: true,
                        shrinkToFit: true,
                        forceFit: true,
                        width: $('.J_grid_box').width(),
                        height: 200,
                        altRows: true,
                        gridview: true,
                        onselectrow: false,
                        multiselect: false, //多选
                        colModel: $col_model,
                        //pager: '#grid-pager',
                        viewrecords: false,

                        resizeStop: function (newwidth, index)
                        {

                        },
                        userData: { item_name: __("合计："), order_item_amount:111 },

                        footerrow: true,
                        userDataOnFooter: true,
                        gridComplete: function (data) {
                            var order_item_amount = $(this).getCol("order_item_amount", false, "sum");
                            var order_item_quantity = $(this).getCol("order_item_quantity", false, "sum");
                            $grid.footerData("set", {
                                "item_name": '合计',
                                "order_item_amount": order_item_amount,
                                "order_item_quantity": order_item_quantity
                            });

                        }
                    });


                }
                else
                {
                    parent.Public.tips({type: 1, content: res.msg});
                }
            });


        },

        loadStockDetail:function (url, data) {

            data = $.extend({'typ':'json'}, data);
            Public.ajaxPost(url, data, function (res)
            {
                if (res && res.status == 200)
                {
                    $data_stock.stock_base_row = res.data.order_detail;
                    $data_stock.delivery_row = res.data.order_detail.delivery;
                    $data_stock.stock_bill = res.data.stock_bill;
                    warehouse_default_id = res.data.warehouse_id;

                    if (null === warehouseCombo)
                    {
                        setTimeout(function ()
                        {
                            warehouseCombo = Business.categoryCombo($('#warehouse_id'), {
                                editable: false,
                                extraListHtml: '',
                                addOptions: {
                                    value: 0,
                                    text: __('选择仓库')
                                },
                                defaultSelected: warehouse_default_id,
                                trigger: true,
                                callback: {
                                    onFocus : null,
                                    onBlur: null,
                                    beforeChange: null,
                                    onChange: function (t)
                                    {
                                        if (warehouse_default_id !==  t.id)
                                        {
                                            warehouse_default_id = t.id;
                                            orderDetail.loadStockDetail($('a[href="#tab-stock"]').data('url'), {warehouse_id: t.id});

                                        }
                                    },
                                    onExpand: null,
                                    onCollapse: null,
                                    onEnter:null,
                                    onListClick:null
                                }
                            }, 'warehouse_id');


                            //warehouseCombo.selectByValue(warehouse_default_id+"");
                        }, 200)

                    }


                }
                else
                {
                    parent.Public.tips({type: 1, content: res.msg});
                }
            });

        },

        loadFundDetail:function (url, data) {

            data = $.extend({'typ':'json'}, data);

            Public.ajaxPost(url, data, function (res)
            {
                if (res && res.status == 200)
                {
                    $data_payment.fund = res.data;
                }
                else
                {
                    parent.Public.tips({type: 1, content: res.msg});
                }
            });
        },

        config: {
            urlParam:Public.urlParam()
        },
        init: function () {
            var t = this;
            t.runMethod();
        },
        runMethod: function () {
            var t = this;

            t.initEvent();
        },

        initEvent: function () {

            $('body').on('click', '#J_showDetail', function () {
                if ($('#J_OrderStateLog').hasClass('hide')){
                    $('#J_OrderStateLog').removeClass('hide').slideDown('slow');
                } else {
                    $('#J_OrderStateLog').slideUp('slow').addClass('hide');
                }
            });
            $('body').on('click', '#J_confirmEditFee',function () {

                $.dialog.confirm(__('确定修改邮费？'), function () {

                    Public.ajax({
                        url: SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=editFee&typ=json', // 请求的URL
                        dataType: 'json',
                        cache: false,
                        data: {fee_amount: $('#modal_fee').val(), order_id: orderDetail.config.urlParam['order_id']},
                        success: function (response) {
                            if (response.status == 200) {
                                $data_detail.order_base_row.order_shipping_fee += response.data.order_shipping_fee_diff;
                                $data_detail.order_base_row.order_payment_amount += response.data.order_shipping_fee_diff;
                                $('#modal_fee_amount').modal('hide');
                                parent.Public.tips({content: __('邮费修改成功！')});
                                orderDetail.loadOrderDetail($('a[href="#tab-detail"]').data('url'));
                            }else
                            {
                                parent.Public.tips({type: 1, content: __(response.msg)});
                            }
                        }
                    });
                });
            });
            //订单审核，财务审核等
            $('body').on('click', '#btn-review', function () {
                var order_state_id = $data_detail.order_base_row.order_state_id;
                var order_id = [];
                order_id[0]=orderDetail.config.urlParam['order_id'];

                if (order_state_id == StateCode.ORDER_STATE_WAIT_PAY){
                    $('a[data-toggle="tab"][href="#tab-fund"]').trigger('click');
                    return;
                }

                if (order_state_id == StateCode.ORDER_STATE_PICKING || order_state_id == StateCode.ORDER_STATE_WAIT_SHIPPING){
                    $('a[data-toggle="tab"][href="#tab-stock"]').trigger('click');
                    return;
                }
                var url = '';
                if (order_state_id == StateCode.ORDER_STATE_WAIT_REVIEW || order_state_id ==StateCode.ORDER_STATE_WAIT_PAY){
                    url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=review&typ=json';
                } else if(order_state_id == StateCode.ORDER_STATE_WAIT_FINANCE_REVIEW) {
                    url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=reviewFinance&typ=json';
                }
                Public.ajax({
                    url: url, // 请求的URL
                    dataType: 'json',
                    cache: false,
                    data: {'order_id': order_id,'order_state_id': order_state_id},
                    success: function (response) {
                        if (response.status == 200) {
                            $('#modal_fee_amount').modal('hide');
                            parent.Public.tips({content: __('审核成功！')});
                            orderDetail.loadOrderDetail($('a[href="#tab-detail"]').data('url'));
                            $('.nav-tabs a[href="#tab-stock"]').data('loaded', false);
                        }else
                        {
                            parent.Public.tips({type: 1, content: __(response.msg)});
                        }
                    }
                });

            });

            //出库
            $('body').on('click', '#J_outOfStock', function () {
                var items = [];
                var i = 0;
                var all_item_is_out = 1;

                $('.out_warehouse').each(function () {
                    items[i] = {};
                    items[i].item_id = $(this).data('item_id');
                    items[i].order_item_id = $(this).data('order_item_id');
                    items[i].bill_item_quantity = $(this).val();
                    items[i].order_item_unit_price = $(this).data('order_item_unit_price');
                    if (items[i].bill_item_quantity != $(this).attr('max')){
                        all_item_is_out = 0;
                    }
                    i++;
                });

                var data = {
                    'bill_type_id': StateCode.STOCK_OUT_ALL,
                    'warehouse_id': warehouse_default_id,
                    'stock_transport_type_id': StateCode.STOCK_OUT_SALE,
                    'items' :items,
                    'order_id' : orderDetail.config.urlParam['order_id'],
                    'all_item_is_out' : all_item_is_out,
                };
                Public.ajax({
                    url: SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=picking&typ=json', // 请求的URL
                    dataType: 'json',
                    cache: false,
                    data: data,
                    success: function (response) {
                        if (response.status == 200) {
                            parent.Public.tips({content: __('出库成功！')});
                            orderDetail.loadStockDetail($('a[href="#tab-stock"]').data('url'));
                        }else
                        {
                            parent.Public.tips({type: 1, content: __(response.msg)});
                        }
                    }
                });
            });


            //删除无效的物流信息
            $('body').on('click', '.J_deleteLogistics', function () {
                var data = {
                    'order_id' : orderDetail.config.urlParam['order_id'],
                    'order_logistics_id':$(this).data('order_logistics_id')
                };
                var url= SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=removeOrderLogistics&typ=json';// 请求的URL
                Public.ajaxPost(url, data, function (res)
                {
                    if (res && res.status == 200)
                    {
                        parent.Public.tips({content: __('删除成功！')});
                        orderDetail.loadStockDetail($('a[href="#tab-stock"]').data('url'));
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: res.msg});
                    }
                });
            });

            /*
            //更新库存信息
            $('body').on('change', 'select[name="warehouse"]', function () {

                $("select[name='warehouse'] option:selected").val();
                orderDetail.loadStockDetail($('a[href="#tab-stock"]').data('url'), {warehouse_id: 3});


                var items = [];
                $.each($data_stock.stock_base_row.items,function (e,t) {
                    items[e] = {};
                    items[e].item_id = t.item_id;
                });
                Public.ajax({
                    url: SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=searchWarehouseStock&typ=json', // 请求的URL
                    dataType: 'json',
                    cache: false,
                    data: {'items': items,'warehouse_id': $("select[name='warehouse'] option:selected").val(),},
                    success: function (response) {
                        if (response.status == 200) {
                            $.each($data_stock.stock_base_row.items,function (e,t) {
                                $data_stock.stock_base_row.items[e].warehouse_item_quantity = response.data[e].warehouse_item_quantity;
                            });
                            parent.Public.tips({content: __('库存加载成功！')});
                        }else
                        {
                            parent.Public.tips({type: 1, content: __(response.msg)});
                        }
                    }
                });


            });

             */



            $('body').on('click', '#J_editFeeAmount', function () {
                $('#modal_fee').val($('#fee').html());
                $('#modal_fee_amount').modal('show');
            });


            $('body').on('click', '.J_post', function () {
                var that = $(this);
                $.dialog({
                    title: __('发货确认'),
                    content: 'url:' + SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=logisticsManage&typ=e',
                    data: {
                        'oper':'add', rowData:{'stock_bill_id':that.parent('div').data('stock_bill_id'), 'order_id':that.parent('div').data('order_id')},
                        callback : function(data, oper, $handle, dialogWin){
                            $handle.$api.close();

                            orderDetail.loadStockDetail($('a[href="#tab-stock"]').data('url'));
                        }
                    },
                    width: 600,
                    height: 400,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });
            });

            $('body').on('click', '.J_editDelivery', function () {

                var that = $(this);

                var row_data = {
                    'stock_bill_id':that.parent('div').data('stock_bill_id'),
                    'order_id':that.parent('div').data('order_id'),
                    'order_logistics_id':that.parent('div').data('order_logistics_id'),
                    'logistics_explain':that.parent('div').data('logistics_explain'),
                    'logistics_number':that.parent('div').data('logistics_number'),
                    'logistics_time':that.parent('div').data('logistics_time'),
                    'logistics_name':that.parent('div').data('logistics_name'),
                    'logistics_id':that.parent('div').data('logistics_id')
                };

                $.dialog({
                    title: __('发货确认'),
                    content: 'url:' + SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=logisticsManage&typ=e',
                    data: {'oper':'edit', rowData:row_data,

                        callback : function(data, oper, $handle, dialogWin){
                            $handle.$api.close();

                            orderDetail.loadStockDetail($('a[href="#tab-stock"]').data('url'));
                        }
                    },
                    width: 600,
                    height: 400,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });

            });

            $('body').on('click', '#payment_btn', function () {
                var user_id = $(this).data('user_id');
                var url = SYS.CONFIG.index_url + '?mdu=pay&ctl=Consume_Trade&met=offlinePay&typ=e&user_id=' + user_id;
                var data = {
                    order_id:orderDetail.config.urlParam['order_id'],
                    payment:$data_payment.fund,
                    callback : function(data, oper, $handle, dialogWin){
                        $handle.$api.close();
                        orderDetail.loadFundDetail($('a[href="#tab-fund"]').data('url'));
                        $('.nav-tabs a[href="#tab-stock"]').data('loaded', false);
                        $('.nav-tabs a[href="#tab-detail"]').data('loaded', false);
                        //
                    }}

                $.dialog({
                    title: __('添加收款记录'),
                    content: 'url:' + url,
                    data: data,
                    width: $(window).width() * 0.90,
                    height: 450,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true,
                    ok11: function(){
                        var dialogCtn = this.content;
                        orderDetail.loadFundDetail($('a[href="#tab-fund"]').data('url'));
                        $('.nav-tabs a[href="#tab-stock"]').data('loaded', false);
                        $('.nav-tabs a[href="#tab-detail"]').data('loaded', false);
                    },
                    cancel11: function(){
                        return true;
                    }
                });
            });

            $('body').on("change", '#J_showGtZeroStock' ,function () {
                if ($(this).is(':checked')) {
                    $('.sell_out').parent('tr.item_list').addClass('hide');
                } else {
                    $('.sell_out').parent('tr.item_list').removeClass('hide');
                }
            });

            //打印订单
            $('body').on('click','#btn-print',function () {
                window.open(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=push&typ=e&export=0&order_id=' + orderDetail.config.urlParam['order_id']);
            });
            //订单EXCEL导出
            $('body').on('click','#btn-export',function () {
                window.open(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=push&typ=e&export=1&order_id=' + orderDetail.config.urlParam['order_id']);
            });

            //打印发货单/出库单
            $('body').on('click','.J_print',function () {
                if ($(this).parent('div').data('order_logistics_id') == undefined){
                    window.open(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=outStock&typ=e&export=0&stock_bill_id=' + $(this).parent('div').data('stock_bill_id'));
                } else {
                    window.open(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=outLogistics&typ=e&export=0&stock_bill_id=' + $(this).parent('div').data('stock_bill_id'));
                }
            });
            //发货单/出库单EXCEL导出
            $('body').on('click','.J_export',function () {
                if ($(this).parent('div').data('order_logistics_id') == undefined) {
                    window.open(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=outStock&typ=e&export=1&stock_bill_id=' + $(this).parent('div').data('stock_bill_id'));
                } else {
                    window.open(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=outLogistics&typ=e&export=1&stock_bill_id=' + $(this).parent('div').data('stock_bill_id'));
                }
            });


        }

    };

    $(function () {

        $data_stock = {
            delivery_row: {},
            stock_base_row: {items:[]},
            stock_bill: {},
            warehouse_rows: {}
        };


        $data_detail = {
            delivery_row: {},
            order_base_row: {},
            state_log:{}
        };

        var detailCallback = new Vue({
            el: '#tab-detail',
            data: $data_detail,
        });

        var vueCallback = new Vue({
            el: '#tab-stock',
            data: $data_stock
        });


        var fundCallback = new Vue({
            el: '#tab-fund',
            data: $data_payment,
            methods:{
            }
        });

        orderDetail.init();
        $('a[data-toggle="tab"]').on('show.bs.tab', function (e) {
            $(e.target).parent().addClass('active') // 激活的标签页
            $(e.relatedTarget).parent().removeClass('active') // 前一个激活的标签页

            if ($(e.target).attr('href') == "#tab-detail" && !$(e.target).data('loaded'))
            {
                orderDetail.loadOrderDetail($(e.target).data('url'));

                $(e.target).data('loaded', true);
            }


            if ($(e.target).attr('href') == "#tab-stock" && !$(e.target).data('loaded'))
            {
                orderDetail.loadStockDetail($(e.target).data('url'));

                $(e.target).data('loaded', true);
            }


            if ($(e.target).attr('href') == "#tab-fund" && !$(e.target).data('loaded'))
            {
                orderDetail.loadFundDetail($(e.target).data('url'));

                $(e.target).data('loaded', true);
                if (orderDetail.config.urlParam['tab'] == 'fund'){
                    $('#payment_btn').trigger('click');
                }
            }


            $($(e.target).attr('href')).addClass('active');
        })

        $('.nav-tabs li.active').find('a').trigger('show.bs.tab');

    })
});

