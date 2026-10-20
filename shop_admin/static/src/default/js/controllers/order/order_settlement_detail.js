$(function () {
    var t = Public.urlParam();
    var $order_col_model = [{
        field: "order_id",
        title: __("订单Id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "order_payment_amount",
        title: __("订单金额"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "order_redpacket_price",
        title: __("红包金额"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "order_shipping_fee",
        title: __("运费"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "order_commission_fee",
        title: __("平台佣金"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "order_time",
        title: __("下单日期"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "order_finished_time",
        title: __("成交日期"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_id",
        title: __("卖家店铺编号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_name",
        title: __("卖家店铺名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "buyer_user_id",
        title: __("买家id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "buyer_user_name",
        title: __("买家姓名"),
        classes: "",
        align: "center",
        visible: true
    }];

    var $return_col_model = [{
        field: "return_id",
        title: __("退单Id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "return_refund_amount",
        title: __("退单金额"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "return_commision_fee",
        title: __("退还平台佣金"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "return_add_time",
        title: __("下单日期"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "return_finish_time",
        title: __("成交日期"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_id",
        title: __("卖家店铺编号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_name",
        title: __("卖家店铺名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "buyer_user_id",
        title: __("买家id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "buyer_user_nickname",
        title: __("买家姓名"),
        classes: "",
        align: "center",
        visible: true
    }];

    settlementDetail = {
        loadDetail:function () {
            Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Order_Settlement&met=getSettle&typ=json', {os_id:settlementDetail.config.urlParam['os_id']}, function (res)
            {
                if (res && res.status == 200)
                {   
                    $detail = res.data;
                    new Vue({
                        el: '#tab-detail',
                        data: $detail,
                    });
                    
                    $("#start_datetime").datetimepicker();
                    $("#end_datetime").datetimepicker();

                    settlementDetail.loadTable($order_col_model,{url:SYS.CONFIG.index_url + "?ctl=Order_Settlement&met=getOrder&typ=json"});
                }
                else
                {
                    parent.Public.tips({type: 1, content: res.msg});
                }
            });


        },

        loadTable:function (colModel, options ) {
            var Default = {
                columns:colModel,
                sidePagination: 'server',
                method: 'get', //请求方法
                classes:'table table-hover',
                pageNumber:1,
                pageSize: 10,
                pageList: [10, 20, 50, 'All'],
                pagination: true,
                clickToSelect: false, //是否启用点击选中
                singleSelect: false, //是否启用单选
                locale: 'zh-CN',
                escape: true, //是否对内容进行转义
                totalField: 'records',
                dataField: 'items',
                uniqueId:'order_id',
                idField:'order_id',
                queryParamsType:'',
                queryParams: function(params) {
                    var  start_datetime = $("#start_datetime").val();
                    var  end_datetime = $("#end_datetime").val();
                    return {
                        os_id:settlementDetail.config.urlParam['os_id'],
                        start_datetime:start_datetime,
                        end_datetime:end_datetime,
                        typ:'json',
                        rows:params.pageSize,
                        page:params.pageNumber,
                        sidx:params.sortName,
                        sord:params.sortOrder
                    } 
                },
                responseHandler:function( res ){
                    return res.data;
                }
            };

            var options = $.extend(Default, options)
            $('#table').bootstrapTable('destroy');
            $('#table').bootstrapTable(options);
        },
        config: {
            urlParam:Public.urlParam()
        },
        query:{

        },
        init: function () {
            var t = this;
            t.runMethod();
        },
        initField:function(){
            
        },
        runMethod: function () {
            var t = this;
            t.loadDetail();
            t.initEvent();
            t.initField();
        },

        initEvent: function () {
          
            var t = this;
            //订单审核，财务审核等
            $('body').on('click', '#btn-review', function () {
                var os_state = $(this).data('os_state');
                var os_id =settlementDetail.config.urlParam['os_id'];
                $.dialog.confirm(__('确定审核此结算单吗？'),function(){
                    Public.ajax({
                        url: SYS.CONFIG.index_url + '?ctl=Order_Settlement&met=review&typ=json', // 审核
                        dataType: 'json',
                        cache: false,
                        data: {'os_id': os_id,'os_state': os_state},
                        success: function (response) {
                            if (response.status == 200) {
                                // $('#btn-review').remove();
                                $detail.os_state = 3;
                                parent.Public.tips({content: __('审核成功！')});
                            }else
                            {
                                parent.Public.tips({type: 1, content: __(response.msg)});
                            }
                        }
                    });
                })
            });


            //订单审核，财务审核等
            $('body').on('click', '#btn-finish', function () {
                var os_state = $(this).data('os_state');
                var os_id =settlementDetail.config.urlParam['os_id'];
                $.dialog.confirm(__('确定已完成结算单的付款吗？'),function(){
                    Public.ajax({
                        url: SYS.CONFIG.index_url + '?ctl=Order_Settlement&met=finish&typ=json', // 完成
                        dataType: 'json',
                        cache: false,
                        data: {'os_id': os_id,'os_state': os_state},
                        success: function (response) {
                            if (response.status == 200) {
                                // $('#btn-review').remove();
                                $detail.os_state = 4;
                                parent.Public.tips({content: __('操作成功！')});
                            }else
                            {
                                parent.Public.tips({type: 1, content: __(response.msg)});
                            }
                        }
                    });
                })
            });



             //打印订单
            $('body').on('click','#search',function () {
               if( $('#start_datetime').val() ){
                    t.query.start_datetime = $('#start_datetime').val();
                }

                if( $('#start_datetime').val() ){
                    t.query.start_datetime = $('#start_datetime').val();
                }
              
                $('.nav-tabs > li.active > a').trigger('click');
            });

           
            //打印订单
            $('body').on('click','#btn-print',function () {
                window.open(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=push&typ=e&export=0&order_id=' + orderDetail.config.urlParam['order_id']);
            });

            //订单EXCEL导出
            $('body').on('click','#btn-export',function () {
                window.open(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=push&typ=e&export=1&order_id=' + orderDetail.config.urlParam['order_id']);
            });

        }

    };

    $(function () {
        $detail = {};

        settlementDetail.init();

        $(document).on('click','#tab-order',function(){
            var url = $(this).data('url');
            settlementDetail.loadTable($order_col_model,{
                url:url,
            });
        })

        $(document).on('click','#tab-return',function(){

            var url = $(this).data('url');
            settlementDetail.loadTable($return_col_model,{
                url:url,
            });
        })
    })
});
