$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        operFormatter:function( val,row,index ){
            console.log(row);
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" title="' + __('修改') + '"></a></div>';
            return html_con;

        },
        initField: function(rowData) {
            if (rowData.id) {
                $('#consume_record_id').val(rowData.consume_record_id);
                $('#order_id').val(rowData.order_id);
                // $('#user_id').val(rowData.user_nickname);
                $('#user_nickname').val(rowData.user_nickname);
                $('#record_money').val(rowData.record_money);
                $('#record_date').val(rowData.record_date);
                $('#record_year').val(rowData.record_year);
                $('#record_month').val(rowData.record_month);
                $('#record_day').val(rowData.record_day);
                $('#record_title').val(rowData.record_title);
                $('#record_desc').val(rowData.record_desc);
                $('#record_enable').val(rowData.record_enable);
                $('#record_time').val(rowData.record_time);
                $("input[name='trade_type_id'][value='" + rowData.trade_type_id + "']").click();
                $("input[name='payment_type_id'][value='" + rowData.payment_type_id + "']").click();
                $('#record_enable').val(rowData.record_enable);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#consume_record_id').val('');
            $('#order_id').val('');
            // $('#user_id').val('');
            $('#user_nickname').val('');
            $('#record_money').val('');
            $('#record_date').val('');
            $('#record_year').val('');
            $('#record_month').val('');
            $('#record_day').val('');
            $('#record_title').val('');
            $('#record_desc').val('');
            $('#record_enable').val('');
            $('#record_time').val('');
            $("input[name='trade_type_id'][value='0']").click();
            $("input[name='payment_type_id'][value='0']").click();
            $('#record_enable').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "consume_record_id",
        title: __("支付流水号"),
        classes: "",
        align: "left",
        width:200,
        visible: true
    }, {
        field: "order_id",
        title: __("订单编号"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "user_nickname",
        title: __("用户账号"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "record_money",
        title: __("金额"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "record_title",
        title: __("标题"),
        classes: "",
        align: "center",
        width:200,
        visible: true,
        formatter:function(val,row,index){
            return '<div class="ellipsis">' + val + '</div>'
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
                "1206": __("佣金"),
                "1207": __("退货付款"),
                "1208": __("退货收款"),
                "1209": __("转账收款"),
                "1210": __("佣金付款"),
                "1211": __("分红"),
                "1212": __("购买SP"),
                "1213": __("销售SP")
            };
            return r[val];
        }
    }, {
        field: "record_enable",
        title: __("收付款状态"),
        classes: "",
        align: "center",
        width:200,
        visible: true,
        formatter:function(val,row,index){
            var r = {
                "1": __("付款"),
               "2" : __("收款")
            };
            return r[val];
        }
    }, {
        field: "record_time",
        title: __("支付时间"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }];




	if(isPlantformRole != "2"){
        // 如果不是管理的，屏蔽


        var $col_model = [{
        field: "consume_record_id",
        title: __("支付流水号"),
        classes: "",
        align: "left",
        width:200,
        visible: true
    }, {
        field: "order_id",
        title: __("订单编号"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "record_money",
        title: __("金额"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "record_title",
        title: __("标题"),
        classes: "",
        align: "center",
        width:200,
        visible: true,
        formatter:function(val,row,index){
            return '<div class="ellipsis">' + val + '</div>'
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
                "1206": __("佣金"),
                "1207": __("退货付款"),
                "1208": __("退货收款"),
                "1209": __("转账收款"),
                "1210": __("佣金付款"),
                "1211": __("分红"),
                "1212": __("购买SP"),
                "1213": __("销售SP")
            };
            return r[val];
        }
    }, {
            field: "record_enable",
            title: __("收付款状态"),
            classes: "",
            align: "center",
            width:200,
            visible: true,
            formatter:function(val,row,index){
                var r = {
                    "1": __("付款"),
                    "2" : __("收款")
                };
                return r[val];
            }
    }, {
        field: "record_time",
        title: __("支付时间"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }];


    }


    $handle.init($grid, $form, 'consume_record_id', 'Consume_Record', 'pay');

    var $opt = {
        autowidth: true,
        shrinkToFit: false,
        forceFit: false,
        sortName:$handle.$priKey,//指定默认排序的列
        sortOrder:"desc"//指定默认排序方式
    };
    var trade_type_id = $.getUrlParam('trade_type_id');
    if (trade_type_id != 0) {
        $handle.$url.lists = $handle.$url.lists + "&trade_type_id=" + trade_type_id;
    }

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
});