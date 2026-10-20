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
                $('#expense_id').val(rowData.expense_id);
                $('#user_id').val(rowData.user_id);
                $('#store_id').val(rowData.store_id);
                $('#expense_value').val(rowData.expense_value);
                $('#expense_name').val(rowData.expense_name);
                $('#expense_status').bootstrapSwitch('state', rowData.expense_status);
                $('#expense_time').val(rowData.expense_time);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#expense_id').val('');
            $('#user_id').val('');
            $('#store_id').val('');
            $('#expense_value').val('');
            $('#expense_name').val('');
            $('#expense_status').bootstrapSwitch('state', 0);
            $('#expense_time').val('');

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
    }, {
        field: "expense_id",
        title: __("费用编号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_id",
        title: __("所属用户"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_id",
        title: __("所属店铺"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "expense_value",
        title: __("费用"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "expense_name",
        title: __("描述"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "expense_status",
        title: __("状态"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("未结算"),
                __("已结算")
            ];
            return r[val];
        }
    }, {
        field: "expense_time",
        title: __("创建时间"),
        classes: "",
        align: "center",
        visible: true
    }];

    $handle.init($grid, $form, 'expense_id', 'Store_Expense', '');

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