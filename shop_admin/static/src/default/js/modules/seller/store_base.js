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
                $('#store_id').val(rowData.store_id);
                $('#user_id').val(rowData.user_id);
                $('#store_name').val(rowData.store_name);
                $('#store_grade_id').val(rowData.store_grade_id);
                $('#store_logo').val(rowData.store_logo);
                $('#store_domain').val(rowData.store_domain);
                $('#store_latitude').val(rowData.store_latitude);
                $('#store_longitude').val(rowData.store_longitude);
                $('#store_is_selfsupport').bootstrapSwitch('state', rowData.store_is_selfsupport);
                $('#store_type').val(rowData.store_type);
                $('#store_is_open').val(rowData.store_is_open);
                $('#shop_parent_id').val(rowData.shop_parent_id);
                $('#store_category_id').val(rowData.store_category_id);
                $('#store_time').val(rowData.store_time);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }else{

                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#store_id').val('');
            $('#user_id').val('');
            $('#store_name').val('');
            $('#store_grade_id').val('');
            $('#store_logo').val('');
            $('#store_domain').val('');
            $('#store_latitude').val('');
            $('#store_longitude').val('');
            $('#store_is_selfsupport').bootstrapSwitch('state', 0);
            $('#store_type').val('');
            $('#store_is_open').val('');
            $('#shop_parent_id').val('');
            $('#store_category_id').val('');
            $('#store_time').val('');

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
        field: "store_id",
        title: __("店铺编号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_id",
        title: __("用户id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_name",
        title: __("店铺名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_grade_id",
        title: __("店铺等级"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_logo",
        title: __("店铺logo"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_domain",
        title: __("二级域名"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_latitude",
        title: __("纬度"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_longitude",
        title: __("经度"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_is_selfsupport",
        title: __("是否自营"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1": __("自营"),
                "0": __("非自营")
            };
            return r[val];
        }
    }, {
        field: "store_type",
        title: __("店铺类型"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_is_open",
        title: __("店铺状态"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "shop_parent_id",
        title: __("上级店铺编号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_category_id",
        title: __("店铺分类id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_time",
        title: __("加入时间"),
        classes: "",
        align: "center",
        visible: true
    }];

    $handle.init($grid, $form, 'store_id', 'Store_Base', 'seller');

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