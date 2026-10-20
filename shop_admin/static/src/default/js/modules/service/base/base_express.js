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
                $('#express_id').val(rowData.express_id);
                $('#express_name').val(rowData.express_name);
                $('#express_pinyin').val(rowData.express_pinyin);
                $('#express_site').val(rowData.express_site);
                $('#express_is_fav').val(rowData.express_is_fav);
                $('#express_order').val(rowData.express_order);
                $('#express_state').bootstrapSwitch('state', rowData.express_state);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#express_id').val('');
            $('#express_name').val('');
            $('#express_pinyin').val('');
            $('#express_site').val('');
            $('#express_is_fav').val('');
            $('#express_order').val('');
            $('#express_state').bootstrapSwitch('state', 0);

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
        field: "express_id",
        title: __("快递公司Id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "express_name",
        title: __("快递公司"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "express_pinyin",
        title: __("快递公司"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "express_site",
        title: __("官网"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "express_is_fav",
        title: __("是否常用"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "express_order",
        title: __("排序"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "express_state",
        title: __("状态"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("禁用"),
                __("启用")
            ];
            return r[val];
        }
    }];

    $handle.init($grid, $form, 'express_id', 'Base_Express', 'service');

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