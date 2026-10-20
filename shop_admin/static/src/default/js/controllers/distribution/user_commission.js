$(function() {
    var $grid = $("#grid");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initField: function(rowData) {
            if (rowData.id) {
                $('#user_id').val(rowData.user_id);
                $('#commission_amount').val(rowData.commission_amount);
                $('#commission_directseller_amount_0').val(rowData.commission_directseller_amount_0);
                $('#commission_directseller_amount_1').val(rowData.commission_directseller_amount_1);
                $('#commission_directseller_amount_2').val(rowData.commission_directseller_amount_2);
                $('#commission_buy_amount_0').val(rowData.commission_buy_amount_0);
                $('#commission_buy_amount_1').val(rowData.commission_buy_amount_1);
                $('#commission_buy_amount_2').val(rowData.commission_buy_amount_2);
                $('#commission_click_amount_0').val(rowData.commission_click_amount_0);
                $('#commission_click_amount_1').val(rowData.commission_click_amount_1);
                $('#commission_click_amount_2').val(rowData.commission_click_amount_2);
                $('#commission_reg_amount_0').val(rowData.commission_reg_amount_0);
                $('#commission_reg_amount_1').val(rowData.commission_reg_amount_1);
                $('#commission_reg_amount_2').val(rowData.commission_reg_amount_2);
                $('#commission_settled').val(rowData.commission_settled);
                $('#commission_directseller_settled').val(rowData.commission_directseller_settled);
                $('#commission_buy_settled').val(rowData.commission_buy_settled);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#user_id').val('');
            $('#commission_amount').val('');
            $('#commission_directseller_amount_0').val('');
            $('#commission_directseller_amount_1').val('');
            $('#commission_directseller_amount_2').val('');
            $('#commission_buy_amount_0').val('');
            $('#commission_buy_amount_1').val('');
            $('#commission_buy_amount_2').val('');
            $('#commission_click_amount_0').val('');
            $('#commission_click_amount_1').val('');
            $('#commission_click_amount_2').val('');
            $('#commission_reg_amount_0').val('');
            $('#commission_reg_amount_1').val('');
            $('#commission_reg_amount_2').val('');
            $('#commission_settled').val('');
            $('#commission_directseller_settled').val('');
            $('#commission_buy_settled').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "user_id",
        title: __("用户id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_nickname",
        title: __("用户昵称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "commission_amount",
        title: __("佣金总额"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "commission_buy_amount_0",
        title: __("推广消费佣金"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "commission_buy_amount_1",
        title: __("消费佣金"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "commission_buy_amount_2",
        title: __("消费佣金"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "commission_click_amount_0",,
        title: __("本店流量佣金"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "commission_click_amount_1",
        title: __("一级流量佣金"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "commission_click_amount_2",
        title: __("二级流量佣金"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "commission_reg_amount_0",
        title: __("本店注册佣金"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "commission_reg_amount_1",
        title: __("一级注册佣金"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "commission_reg_amount_2",
        title: __("二级注册佣金"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "commission_settled",
        title: __("已经结算佣金"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "commission_buy_settled",
        title: __("推广员已经结算"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'user_id', 'Distribution_UserCommission', '');

    var $opt = {
        autowidth: true,
        shrinkToFit: false,
        forceFit: false
    };

    var user_parent_id = $.getUrlParam('user_parent_id');
    if (user_parent_id != 0) {
        $handle.$url.lists = $handle.$url.lists + "&user_parent_id=" + user_parent_id;
    }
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