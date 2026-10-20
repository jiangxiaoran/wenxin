$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initField: function(rowData) {
            if (rowData.id) {
                $('#uo_id').val(rowData.uo_id);
                $('#user_id').val(rowData.user_id);
                $('#order_id').val(rowData.order_id);
                $('#uo_buy_commission').val(rowData.uo_buy_commission);
                $('#uo_directseller_commission').val(rowData.uo_directseller_commission);
                $('#uo_level').val(rowData.uo_level);
                $('#uo_time').val(rowData.uo_time);
                $('#uo_active').bootstrapSwitch('state', rowData.uo_active);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#uo_id').val('');
            $('#user_id').val('');
            $('#order_id').val('');
            $('#uo_buy_commission').val('');
            $('#uo_directseller_commission').val('');
            $('#uo_level').val('');
            $('#uo_time').val('');
            $('#uo_active').bootstrapSwitch('state', 0);

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "uo_id",
        title: "ID",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_id",
        title: __("收益用户ID"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_nickname",
        title: __("收益用户昵称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "buyer_user_id",
        title: __("订单用户ID"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "buyer_user_nickname",
        title: __("订单用户昵称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "order_id",
        title: __("订单编号"),
        classes: "",
        align: "center",
        visible: true,
    },{
        field: "uo_level",
        title: __("分佣等级"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "uo_time",
        title: __("时间"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.datetimeFormatter
    }, {
        field: "uo_active",
        title: __("是否有效"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("未生效"),
                __("有效")
            ];
            return r[val];
        }
    }];

    $handle.init($grid, $form, 'uo_id', 'Distribution_UserOrder', '');

    var user_id = $.getUrlParam('user_id');
    if (user_id != 0) {
        $handle.$url.lists = $handle.$url.lists + "&user_id=" + user_id;
    }
    var $opt = {
        sortName:'uo_time',//指定默认排序的列
        sortOrder:"DESC",//指定默认排序方式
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