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
                $('#chain_id').val(rowData.chain_id);
                $('#store_id').val(rowData.store_id);
                $('#chain_name').val(rowData.chain_name);
                $('#chain_mobile').val(rowData.chain_mobile);
                $('#chain_telephone').val(rowData.chain_telephone);
                $('#chain_contacter').val(rowData.chain_contacter);
                $('#chain_lng').val(rowData.chain_lng);
                $('#chain_lat').val(rowData.chain_lat);
                $('#chain_district_info').val(rowData.chain_district_info);
                $('#chain_district_id').val(rowData.chain_district_id);
                $('#chain_address').val(rowData.chain_address);
                $('#chain_opening_hours').val(rowData.chain_opening_hours);
                $('#chain_close_hours').val(rowData.chain_close_hours);
                $('#chain_traffic_line').val(rowData.chain_traffic_line);
                $('#chain_img').val(rowData.chain_img);
                $('#chain_time').val(rowData.chain_time);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#chain_id').val('');
            $('#store_id').val('');
            $('#chain_name').val('');
            $('#chain_mobile').val('');
            $('#chain_telephone').val('');
            $('#chain_contacter').val('');
            $('#chain_lng').val('');
            $('#chain_lat').val('');
            $('#chain_district_info').val('');
            $('#chain_district_id').val('');
            $('#chain_address').val('');
            $('#chain_opening_hours').val('');
            $('#chain_close_hours').val('');
            $('#chain_traffic_line').val('');
            $('#chain_img').val('');
            $('#chain_time').val('');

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
        field: "chain_id",
        title: __("门店Id"),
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
        field: "chain_name",
        title: __("门店名称"),
        classes: "",
        align: "center",
        visible: true,
    }, {
        field: "chain_mobile",
        title: __("手机号码"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "chain_telephone",
        title: __("联系电话"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "chain_contacter",
        title: __("联系人"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "chain_lng",
        title: __("经度"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "chain_lat",
        title: __("纬度"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "chain_district_info",
        title: __("地区"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "chain_district_id",
        title: __("地区编号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "chain_address",
        title: __("实体店铺详细地址"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "chain_opening_hours",
        title: __("营业时间"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "chain_close_hours",
        title: __("关闭时间时间"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "chain_traffic_line",
        title: __("交通路线"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "chain_img",
        title: __("门店图片"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "chain_time",
        title: __("添加时间"),
        classes: "",
        align: "center",
        visible: true
    }];

    $handle.init($grid, $form, 'chain_id', 'Chain_Base', 'chain');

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