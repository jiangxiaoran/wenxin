$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initDom: function() {
            return this;
        },

        initEvent: function() {


            $(document).on("click", ".set-confirm", function () {
                var deposit_id = $(this).data("id");
                var order_id = $(this).data("order_id");
                console.info(order_id)
                $.dialog.confirm(__('确认收款？'), function () {
                    var params = {deposit_id: deposit_id};
                    var url = sprintf('%s?mdu=%s&ctl=%s&met=%s&typ=json', SYS.CONFIG.index_url, "pay", "Consume_Deposit", "confirm");

                    Public.ajaxPost(url, params, function (data) {
                        if (data.status == 200) {
                            parent.Public.tips({content: __("修改成功")});
                            //涉及到操作，全部重绘

                            var gridData = $handle.$grid.data('gridData');
                            if (!gridData) {
                                gridData = {};
                                $handle.$grid.data("gridData", gridData);
                            }

                            var rowData = gridData[order_id];
                            console.info(gridData)
                            console.info(rowData)
                            console.info(order_id)
                            rowData.deposit_review = 1;
                            $handle.$grid.jqGrid("setRowData", order_id, rowData);
                        } else {
                            parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                        }
                    });
                })

            });

            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#order_id').val(rowData.order_id);
                $('#deposit_trade_no').val(rowData.deposit_trade_no);
                $('#payment_channel_id').val(rowData.payment_channel_id);
                $('#app_id').val(rowData.app_id);
                $('#server_id').val(rowData.server_id);
                $('#deposit_app_id_channel').val(rowData.deposit_app_id_channel);
                $('#deposit_subject').val(rowData.deposit_subject);
                $("input[name='deposit_payment_type'][value='" + rowData.deposit_payment_type + "']").click();
                $('#deposit_trade_status').val(rowData.deposit_trade_status);
                $('#deposit_seller_id').val(rowData.deposit_seller_id);
                $('#deposit_seller_email').val(rowData.deposit_seller_email);
                $('#deposit_buyer_id').val(rowData.deposit_buyer_id);
                $('#deposit_buyer_email').val(rowData.deposit_buyer_email);
                $('#deposit_total_fee').val(rowData.deposit_total_fee);
                $('#deposit_quantity').val(rowData.deposit_quantity);
                $('#deposit_price').val(rowData.deposit_price);
                $('#deposit_body').val(rowData.deposit_body);
                $('#deposit_gmt_create').val(rowData.deposit_gmt_create);
                $('#deposit_gmt_payment').val(rowData.deposit_gmt_payment);
                $('#deposit_gmt_close').val(rowData.deposit_gmt_close);
                $('#deposit_is_total_fee_adjust').val(rowData.deposit_is_total_fee_adjust);
                $('#deposit_use_coupon').val(rowData.deposit_use_coupon);
                $('#deposit_discount').val(rowData.deposit_discount);
                $('#deposit_notify_time').val(rowData.deposit_notify_time);
                $('#deposit_notify_type').val(rowData.deposit_notify_type);
                $('#deposit_notify_id').val(rowData.deposit_notify_id);
                $('#deposit_sign_type').val(rowData.deposit_sign_type);
                $('#deposit_sign').val(rowData.deposit_sign);
                $('#deposit_extra_param').val(rowData.deposit_extra_param);
                $('#deposit_service').val(rowData.deposit_service);
                $('#deposit_state').val(rowData.deposit_state);
                $('#deposit_async').val(rowData.deposit_async);
                $('#deposit_review').bootstrapSwitch('state', rowData.deposit_review);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#order_id').val('');
            $('#deposit_trade_no').val('');
            $('#payment_channel_id').val('');
            $('#app_id').val('');
            $('#server_id').val('');
            $('#deposit_app_id_channel').val('');
            $('#deposit_subject').val('');
            $("input[name='deposit_payment_type'][value='0']").click();
            $('#deposit_trade_status').val('');
            $('#deposit_seller_id').val('');
            $('#deposit_seller_email').val('');
            $('#deposit_buyer_id').val('');
            $('#deposit_buyer_email').val('');
            $('#deposit_total_fee').val('');
            $('#deposit_quantity').val('');
            $('#deposit_price').val('');
            $('#deposit_body').val('');
            $('#deposit_gmt_create').val('');
            $('#deposit_gmt_payment').val('');
            $('#deposit_gmt_close').val('');
            $('#deposit_is_total_fee_adjust').val('');
            $('#deposit_use_coupon').val('');
            $('#deposit_discount').val('');
            $('#deposit_notify_time').val('');
            $('#deposit_notify_type').val('');
            $('#deposit_notify_id').val('');
            $('#deposit_sign_type').val('');
            $('#deposit_sign').val('');
            $('#deposit_extra_param').val('');
            $('#deposit_service').val('');
            $('#deposit_state').val('');
            $('#deposit_async').val('');
            $('#deposit_review').bootstrapSwitch('state', 0);

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "order_id",
        title: __("订单编号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "deposit_trade_no",
        title: __("交易号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "payment_channel_id",
        title: __("支付渠道编号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "payment_channel_name",
        title: __("支付渠道名称"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "deposit_payment_type",
        title: __("支付方式"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1301": __("货到付款"),
                "1302": __("在线支付"),
                "1303": __("白条支付"),
                "1304": __("现金支付"),
                "1305": __("线下支付"),
                "": null
            };
            return r[val];
        }
    },  {
        field: "deposit_seller_id",
        title: __("卖家户号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "deposit_buyer_id",
        title: __("买家支付用户号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "deposit_total_fee",
        title: __("交易金额"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "deposit_review",
        title: __("收款确认"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                '<span class="set-confirm label label-success" data-order_id="' + row.order_id + '"  data-id="' + row.id + '">' + __('未确认') + '</span>',
                '<span class="label label-default">' + __('已确认') + '</span>'
            ];
            return r[val];
        }
    }, {
        field: "deposit_state",
        title: __("支付状态"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "0": __("默认"),
                "1": __("完成"),
                "9": __("异常订单")
            };
            return r[val];
        }
    }];

    $handle.init($grid, $form, 'order_id', 'Consume_Deposit', 'pay');

    var $opt = {
        autowidth: false,
        shrinkToFit: false,
        forceFit: false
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
});