$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initDom: function() {
            return this;
        },

      

        initField: function(rowData) {
            if (rowData.id) {
                $('#consume_trade_id').val(rowData.consume_trade_id);
                $('#trade_title').val(rowData.trade_title);
                $('#order_id').val(rowData.order_id);
                $('#buyer_id').val(rowData.buyer_id);
                $('#store_id').val(rowData.store_id);
                $('#seller_id').val(rowData.seller_id);
                $('#trade_is_paid').val(rowData.trade_is_paid);
                $('#order_state_id').val(rowData.order_state_id);
                $("input[name='trade_type_id'][value='" + rowData.trade_type_id + "']").click();
                $('#payment_channel_id').val(rowData.payment_channel_id);
                $('#app_id').val(rowData.app_id);
                $('#server_id').val(rowData.server_id);
                $("input[name='trade_mode_id'][value='" + rowData.trade_mode_id + "']").click();
                $('#order_payment_amount').val(rowData.order_payment_amount);
                $('#trade_payment_amount').val(rowData.trade_payment_amount);
                $('#trade_payment_money').val(rowData.trade_payment_money);
                $('#trade_payment_recharge_card').val(rowData.trade_payment_recharge_card);
                $('#trade_payment_points').val(rowData.trade_payment_points);
                $('#trade_payment_credit').val(rowData.trade_payment_credit);
                $('#trade_payment_redpack').val(rowData.trade_payment_redpack);
                $('#trade_discount').val(rowData.trade_discount);
                $('#trade_amount').val(rowData.trade_amount);
                $('#trade_date').val(rowData.trade_date);
                $('#trade_year').val(rowData.trade_year);
                $('#trade_month').val(rowData.trade_month);
                $('#trade_day').val(rowData.trade_day);
                $('#trade_desc').val(rowData.trade_desc);
                $('#trade_remark').val(rowData.trade_remark);
                $('#trade_create_time').val(rowData.trade_create_time);
                $('#trade_pay_time').val(rowData.trade_pay_time);
                $('#trade_finish_time').val(rowData.trade_finish_time);
                $('#trade_delete').val(rowData.trade_delete);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }
            return this;
        },

        resetForm: function(t) {
            $('#consume_trade_id').val('');
            $('#trade_title').val('');
            $('#order_id').val('');
            $('#buyer_id').val('');
            $('#store_id').val('');
            $('#seller_id').val('');
            $('#trade_is_paid').val('');
            $('#order_state_id').val('');
            $("input[name='trade_type_id'][value='']").click();
            $('#payment_channel_id').val('');
            $('#app_id').val('');
            $('#server_id').val('');
            $("input[name='trade_mode_id'][value='1']").click();
            $('#order_payment_amount').val('');
            $('#trade_payment_amount').val('');
            $('#trade_payment_money').val('');
            $('#trade_payment_recharge_card').val('');
            $('#trade_payment_points').val('');
            $('#trade_payment_credit').val('');
            $('#trade_payment_redpack').val('');
            $('#trade_discount').val('');
            $('#trade_amount').val('');
            $('#trade_date').val('');
            $('#trade_year').val('');
            $('#trade_month').val('');
            $('#trade_day').val('');
            $('#trade_desc').val('');
            $('#trade_remark').val('');
            $('#trade_create_time').val('');
            $('#trade_pay_time').val('');
            $('#trade_finish_time').val('');
            $('#trade_delete').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "consume_trade_id",
        title: __("交易订单id"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "trade_title",
        title: __("标题"),
        classes: "",
        align: "center",
        width:200,
        visible: true,
        formatter:function(val,row,index){
            return '<div class="ellipsis">' + val + '</div>'
        }    
    }, {
        field: "order_id",
        title: __("商户订单id"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "buyer_nickname",
        title: __("买家姓名"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    },{
        field: "trade_is_paid",
        title: __("支付状态"),
        classes: "",
        align: "center",
        width:200,
        visible: true,
        formatter:function(val, row, index) {
            var r = {
                "3010": '<span class="badge badge-danger">未付款</span>',
                "3011": '<span class="badge badge-warning">待付款审核</span>',
                "3012": '<span class="badge badge-info">部分付款</span>',
                "3013": '<span class="badge badge-success">已付款</span>'
            };

            return r[val];
        }
    }, {
        field: "order_state_id",
        title: __("订单状态"),
        classes: "",
        align: "center",
        width:200,
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "2010": __("待付款"),
                "2011": __("待订单审核"),
                "2013": __("待财务审核"),
                "2020": __("待配货/待出库审核"),
                "2030": __("待发货"),
                "2040": __("已发货/待收货确认"),
                "2060": __("已完成/已签收"),
                "2070": __("已取消/已作废")
            };
            return r[val];
        }
    }, {
        field: "trade_type_id",
        title: __("交易类型"),
        classes: "",
        align: "center",
        width:200,
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1201": __("购物"),
                "1202": __("转账"),
                "1203": __("充值"),
                "1204": __("提现"),
                "1205": __("销售"),
                "1206": __("佣金")
            };
            return r[val];
        }
    }, {
        field: "trade_mode_id",
        title: __("交易模式"),
        classes: "",
        align: "center",
        width:200,
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1": __("担保交易"),
                "2": __("直接交易")
            };
            return r[val];
        }
    }, {
        field: "trade_payment_amount",
        title: __("实付金额"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "trade_payment_money",
        title: __("余额支付"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "trade_payment_recharge_card",
        title: __("充值卡余额支付"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "trade_payment_points",
        title: __("积分支付"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "trade_payment_credit",
        title: __("信用支付"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "trade_payment_redpack",
        title: __("红包支付"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "trade_discount",
        title: __("折扣优惠"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "trade_date",
        title: __("年-月-日"),
        classes: "",
        align: "center"
    },{
        field: "trade_remark",
        title:__("备注"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "trade_create_time",
        title: __("创建时间"),
        classes: "",
        align: "center"
    }];

    $handle.init($grid, $form, 'consume_trade_id', 'Consume_Trade', 'pay');


    var $opt = {
        sortName:$handle.$priKey,//指定默认排序的列
        sortOrder:"desc"//指定默认排序方式
    };

    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
    }

    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        $handle.initPopBtns(api, {
            fields: {},
        });

        $handle.initField(api.data.rowData || {}).initState();
    }
    if ($("#buyer_id").length > 0) {
        //two AJAX获取数据方式(每次请求)
        $("#buyer_id").select2({
            ajax: {
                type:'GET',
                url: SYS.CONFIG.index_url + '?mdu=account&ctl=User_Info&met=lists&typ=json&isDelete=2&type_number=date_format',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        user_nickname: params.term, // search term 请求参数 ， 请求框中输入的参数
                        page: params.page
                    };
                },
                processResults: function (data, params) {
                    params.page = params.page || 1;
                    var rows = data.data.items;

                    for (var i in rows) {
                        var row = rows[i];
                        row.id = row.id;
                        row.text = row['user_nickname'];
                    }
                    return {
                        results: rows,
                        pagination: {
                            more: (params.page * 30) < data.total
                        }
                    };
                },
                cache: true
            },
            theme: "bootstrap",
            placeholder : __('买家用户昵称'), //默认文字提示
            language: "zh-CN",
            tags: false,//允许手动添加
            allowClear: true,//允许清空
            escapeMarkup: function (markup) { return markup; }, // 自定义格式化防止xss注入
            minimumInputLength: 1,//最少输入多少个字符后开始查询
            formatResult: function formatRepo(repo){return repo.user_nickname;}, // 函数用来渲染结果
            formatSelection: function formatRepoSelection(repo){return repo.user_nickname;} // 函数用于呈现当前的选择
        });
    }
});