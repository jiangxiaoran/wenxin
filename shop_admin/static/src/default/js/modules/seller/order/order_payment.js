$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var t = Public.urlParam();
    var $handle = $.extend(handle, {
        initDom: function() {
            return this;
        },

        initEvent: function() {
            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#order_payment_id').val(rowData.order_payment_id);
                $('#order_id').val(t['order_id']);
                $('#payment_need_amount').val(rowData.payment_need_amount);
                $('#order_point_sub').val(rowData.order_point_sub);
                $('#order_point_fee').val(rowData.order_point_fee);
                $('#gift_card_id').val(rowData.gift_card_id);
                $('#gift_card_number').val(rowData.gift_card_number);
                $('#gift_card_price').val(rowData.gift_card_price);
                $('#payment_cash').val(rowData.payment_cash);
                $('#order_point_add').val(rowData.order_point_add);
                $('#payment_type_id').val(rowData.payment_type_id);
                $('#payment_id').val(rowData.payment_id);
                $('#payment_name').val(rowData.payment_name);
                $('#payment_ip').val(rowData.payment_ip);
                $('#payment_start_time').val(rowData.payment_start_time);
                $('#payment_end_time').val(rowData.payment_end_time);
                $('#payment_status').val(rowData.payment_status);
                $('#trade_id').val(rowData.trade_id);
                $('#payment_offline').val(rowData.payment_offline);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
                $('#order_id').val(t['order_id']);
            }

            return this;
        },

        resetForm: function(t) {
            $('#order_payment_id').val('');
            $('#order_id').val('');
            $('#payment_need_amount').val('');
            $('#order_point_sub').val('');
            $('#order_point_fee').val('');
            $('#gift_card_id').val('');
            $('#gift_card_number').val('');
            $('#gift_card_price').val('');
            $('#payment_cash').val('');
            $('#order_point_add').val('');
            $('#payment_type_id').val('');
            $('#payment_id').val('');
            $('#payment_name').val('');
            $('#payment_ip').val('');
            $('#payment_start_time').val('');
            $('#payment_end_time').val('');
            $('#payment_status').val('');
            $('#trade_id').val('');
            $('#payment_offline').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        formatter: $handle.operFormatter
    },{
        field: "order_id",
        title: __("订单Id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "payment_need_amount",
        title: __("需要支付=订单需要支付总额"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "order_point_sub",
        title: __("使用积分"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "order_point_fee",
        title: __("积分费用"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "gift_card_id",
        title: __("礼品卡id：输入编号使用"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "gift_card_number",
        title: __("礼品卡编码"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "gift_card_price",
        title: __("礼品卡面额"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "payment_cash",
        title: __("账户余额支付cash"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "payment_name",
        title: __("支付渠道名称"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "payment_end_time",
        title: __("支付完成时间"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "payment_status",
        title: __("支付状态"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "trade_id",
        title: __("支付交易号-支付中心回写"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "payment_offline",
        title: __("线下支付金额"),
        classes: "",
        align: "center",
        visible: true
    }];

    $handle.init($grid, $form, 'order_payment_id', 'Order_Payment', 'seller');

    $handle.$url.lists =  $handle.ctl + '&met=lists&order_id='+ t['order_id']+'&typ=json';
    var $opt = {};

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