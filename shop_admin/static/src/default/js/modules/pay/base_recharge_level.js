$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initDom: function() {
            return this;
        },

        initEvent: function() {
            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#recharge_level_id').val(rowData.recharge_level_id);
                $('#recharge_level_name').val(rowData.recharge_level_name);
                $('#recharge_level_value').val(rowData.recharge_level_value);
                $('#recharge_level_gift').val(rowData.recharge_level_gift);
                $('#recharge_level_validity').val(rowData.recharge_level_validity);
                $('#recharge_level_rate').val(rowData.recharge_level_rate);
                $('#recharge_level_time').val(rowData.recharge_level_time);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#recharge_level_id').val('');
            $('#recharge_level_name').val('');
            $('#recharge_level_value').val('');
            $('#recharge_level_gift').val('');
            $('#recharge_level_validity').val('');
            $('#recharge_level_rate').val('');
            $('#recharge_level_time').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "recharge_level_id",
        title: __("编号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "recharge_level_value",
        title: __("充值额度"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "recharge_level_gift",
        title: __("收益总额"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "recharge_level_validity",
        title: __("释放时间"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "recharge_level_rate",
        title: __("赠送积分比例"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "recharge_level_time",
        title: __("修改时间"),
        classes: "",
        align: "center"
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'recharge_level_id', 'Base_RechargeLevel', 'pay');

    var $opt = {};

    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
    }

    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        $handle.initPopBtns(api, {
            fields: {}
        });

        $handle.initField(api.data.rowData || {}).initState();
    }
});