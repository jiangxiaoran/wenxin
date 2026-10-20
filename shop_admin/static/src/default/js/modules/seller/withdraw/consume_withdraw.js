$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initDom: function() {
            return this;
        },



        /*//确订通过审核
        review: function(row_id) {
            $.dialog.confirm(__('确定通过提现审核？'), function() {
                Public.ajaxPost(
                    SYS.CONFIG.index_url + '?mdu=pay&ctl=Consume_Withdraw&met=enable&typ=json',
                    {
                        withdraw_id: row_id,
                        comment_enable: 1,
                        enable_name:'withdraw_state',
                        enable_id:'withdraw_id',
                    },
                    function(data) {
                        if (data && data.status == 200) {
                            parent.Public.tips({

                                content: __('提现成功！')
                            });
                        } else {
                            parent.Public.tips({
                                type: 1,
                                content: __('提现失败！') + data.msg
                            });
                        }
                    });
            });
        },*/
       
        initField: function(rowData) {
            if (rowData.id) {
                $('#withdraw_id').val(rowData.withdraw_id).attr("readonly", "readonly");
                $('#user_id').val(rowData.user_id);
                $('#store_id').val(rowData.store_id);
                $('#order_id').val(rowData.order_id);
                $('#withdraw_amount').val(rowData.withdraw_amount);
                $('#withdraw_state').bootstrapSwitch('state', rowData.withdraw_state);
                $('#withdraw_desc').val(rowData.withdraw_desc);
                $('#withdraw_bank').val(rowData.withdraw_bank);
                $('#withdraw_account_no').val(rowData.withdraw_account_no);
                $('#withdraw_account_name').val(rowData.withdraw_account_name);
                $('#withdraw_fee').val(rowData.withdraw_fee);
                $('#withdraw_time').val(rowData.withdraw_time);
                $('#withdraw_bankflow').val(rowData.withdraw_bankflow);
                // $('#withdraw_user_id').val(rowData.withdraw_user_id);
                $('#withdraw_opertime').val(rowData.withdraw_opertime);
                $('#withdraw_mobile').val(rowData.withdraw_mobile);


                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#withdraw_id').val('').attr("readonly", "readonly");
            $('#user_id').val('').attr("type", "hidden").parent().addClass('hide');
            $('#store_id').val('').attr("type", "hidden").parent().addClass('hide');
            $('#order_id').val('').attr("type", "hidden").parent().addClass('hide');
            $('#withdraw_amount').val('');
            $('#withdraw_state').val('').attr("type", "hidden").parent().addClass('hide');
            $('#withdraw_desc').val('');
            $('#withdraw_bank').val('');
            $('#withdraw_account_no').val('');
            $('#withdraw_account_name').val('');
            $('#withdraw_fee').val('');
            $('#withdraw_time').val('').attr("type", "hidden").parent().addClass('hide');
            $('#withdraw_bankflow').val('').attr("type", "hidden").parent().addClass('hide');
            $('#withdraw_user_id').val('').attr("type", "hidden").parent().addClass('hide');
            $('#withdraw_opertime').val('').attr("type", "hidden").parent().addClass('hide');
            $('#withdraw_mobile').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [ {
        field: "withdraw_id",
        title: "ID",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_id",
        title: __("会员支付ID"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_id",
        title:__("所属店铺"),
        classes: "",
        align: "center",
        visible: true
    }/*, {
        field: "order_id",
        title: __("所属订单"),
        classes: "",
        align: "center",
        visible: true
    }*/, {
        field: "withdraw_amount",
        title: __("提现额度"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "withdraw_statelabel",
        title: __("是否成功"),
        classes: "",
        align: "center",
        visible: true,
    }/*, {
        field: "withdraw_desc",
        title: __("描述"),
        classes: "",
        align: "center",
        visible: true
    }*/, {
        field: "withdraw_bank",
        title: __("银行"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "withdraw_account_no",
        title: __("银行账户"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "withdraw_account_name",
        title: __("开户名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "withdraw_fee",
        title: __("提现手续费"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "withdraw_time",
        title: __("创建时间"),
        classes: "",
        align: "center",
        visible: true
    }/*, {
        field: "withdraw_bankflow",
        title: __("打款后银行流水账号"),
        classes: "",
        align: "center",
        visible: true
    }*/, {
        field: "withdraw_user_id",
        title: __("操作管理员"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "withdraw_opertime",
        title: __("操作时间"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "withdraw_mobile",
        title: __("联系手机"),
        classes: "",
        align: "center",
        visible: true
    }, {
            field: "withdraw_desc",
            title: __("备注"),
            classes: "",
            align: "center",
            visible: true
    }
    ];

    $handle.init($grid, $form, 'withdraw_id', 'Consume_Withdraw', 'pay');
    $handle.$url.manage =  sprintf('%s?mdu=%s&ctl=%s&met=%s&typ=%s', 'administrator.php', 'seller', 'Store_Withdraw', 'manage', 'e');
    //$handle.$url.manage =  sprintf('%s?mdu=%s&ctl=%s&met=%s&typ=%s', 'account.php', 'seller', 'Index', 'addWithdraw', 'json');

    var $opt = {
        toolbar:'#toolbar',
        toolbarAlign:'right',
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