/**
 * Created by Y.fs on 2018/6/25.
 */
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
                $('#bank_id').val(rowData.bank_id);
                $('#bank_name').val(rowData.bank_name);
                $('#bank_remark').val(rowData.bank_remark);
                $('#bank_order').val(rowData.bank_order);
                $('#bank_enable').bootstrapSwitch('state', rowData.bank_enable);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#bank_id').val('');
            $('#bank_name').val('');
            $('#bank_remark').val('');
            $('#bank_order').val('');
            $('#bank_enable').bootstrapSwitch('state', 0);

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
        field: "bank_order",
        title: __("排序"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "bank_id",
        title: __("银行编号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "bank_name",
        title: __("银行名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "bank_remark",
        title: __("备注"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "bank_order",
        title: __("排序"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "bank_enable",
        title: __("是否启用"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1": __("启用"),
                "0": __("禁用")
            };
            return r[val];
        }
    }];

    $handle.init($grid, $form, 'bank_id', 'Base_Bank', 'pay');

    var $opt = {
       sortname:'bank_order'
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