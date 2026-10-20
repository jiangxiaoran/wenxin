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
                $('#extension_id').val(rowData.extension_id);
                $('#extension_code').val(rowData.extension_code);
                $('#extension_name').val(rowData.extension_name);
                $('#extension_price').val(rowData.extension_price);
                $('#extension_type_id').val(rowData.extension_type_id);
                $('#extension_title').val(rowData.extension_title);
                $('#extension_desc').val(rowData.extension_desc);
                $('#extension_icon').val(rowData.extension_icon);
                $('#extension_image').val(rowData.extension_image);
                $('#user_id').val(rowData.user_id);
                $('#extension_enable').bootstrapSwitch('state', rowData.extension_enable);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }
            else
            {
                $('#extension_enable').bootstrapSwitch('state', 0);
            }

            return this;
        },

        resetForm: function(t) {
            $('#extension_id').val('');
            $('#extension_code').val('');
            $('#extension_name').val('');
            $('#extension_price').val('');
            $('#extension_type_id').val('');
            $('#extension_title').val('');
            $('#extension_desc').val('');
            $('#extension_icon').val('');
            $('#extension_image').val('');
            $('#user_id').val('');
            $('#extension_enable').bootstrapSwitch('state', 0);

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
        field: "extension_id",
        title: __("扩展Id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "extension_code",
        title: __("扩展代码"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "extension_name",
        title: __("扩展名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "extension_price",
        title: __("扩展单价"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "extension_type_id",
        title: __("扩展类型"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "extension_title",
        title: __("扩展标题"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "extension_desc",
        title: __("扩展描述"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "extension_icon",
        title: __("扩展图标"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "extension_image",
        title: __("扩展截图"),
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
        field: "extension_enable",
        title: __("是否启用"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.statusFormatter
    }];

    $handle.init($grid, $form, 'extension_id', 'Extension_Base', 'service');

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