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
                $('#waybill_tpl_id').val(rowData.waybill_tpl_id);
                $('#waybill_tpl_name').val(rowData.waybill_tpl_name);
                $('#user_id').val(rowData.user_id);
                $('#express_id').val(rowData.express_id);
                $('#waybill_tpl_width').val(rowData.waybill_tpl_width);
                $('#waybill_tpl_height').val(rowData.waybill_tpl_height);
                $('#waybill_tpl_top').val(rowData.waybill_tpl_top);
                $('#waybill_tpl_left').val(rowData.waybill_tpl_left);
                $('#waybill_tpl_image').val(rowData.waybill_tpl_image);
                $('#waybill_tpl_enable').val(rowData.waybill_tpl_enable);
                $('#waybill_tpl_buildin').val(rowData.waybill_tpl_buildin);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#waybill_tpl_id').val('');
            $('#waybill_tpl_name').val('');
            $('#user_id').val('');
            $('#express_id').val('');
            $('#waybill_tpl_width').val('');
            $('#waybill_tpl_height').val('');
            $('#waybill_tpl_top').val('');
            $('#waybill_tpl_left').val('');
            $('#waybill_tpl_image').val('');
            $('#waybill_tpl_enable').val('');
            $('#waybill_tpl_buildin').val('');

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
        field: "waybill_tpl_id",
        title: "",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "waybill_tpl_name",
        title: __("模板名称"),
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
        field: "express_id",
        title: __("物流公司id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "waybill_tpl_width",
        title: __("运单宽度，单位为毫米"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "waybill_tpl_height",
        title: __("运单高度，单位为毫米"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "waybill_tpl_top",
        title: __("运单模板上偏移量，单位为毫米"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "waybill_tpl_left",
        title: __("运单模板左偏移量，单位为毫米"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "waybill_tpl_image",
        title: __("模板图片-请上传扫描好的运单图片，图片尺寸必须与快递单实际尺寸相符"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "waybill_tpl_enable",
        title: __("是否启用"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "waybill_tpl_buildin",
        title: __("系统内置"),
        classes: "",
        align: "center",
        visible: true
    }];

    $handle.init($grid, $form, 'waybill_tpl_id', 'Store_WaybillTpl', 'seller');

    var $opt = {
        autowidth: true,
        shrinkToFit: false,
        forceFit: false,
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