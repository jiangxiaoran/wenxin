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
                $('#customer_contacter_id').val(rowData.customer_contacter_id);
                $('#customer_id').val(rowData.customer_id);
                $('#customer_contacter_name').val(rowData.customer_contacter_name);
                $('#customer_contacter_im').val(rowData.customer_contacter_im);
                $('#customer_contacter_mobile').val(rowData.customer_contacter_mobile);
                $('#customer_contacter_telephone').val(rowData.customer_contacter_telephone);
                $('#customer_contacter_district_ids').val(rowData.customer_contacter_district_ids);
                $('#customer_contacter_address').val(rowData.customer_contacter_address);
                $('#customer_contacter_first').bootstrapSwitch('state', rowData.customer_contacter_first);
                $('#customer_contacter_code').val(rowData.customer_contacter_code);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }

            return this;
        },

        resetForm: function(t) {
            $('#customer_contacter_id').val('');
            $('#customer_id').val('');
            $('#customer_contacter_name').val('');
            $('#customer_contacter_im').val('');
            $('#customer_contacter_mobile').val('');
            $('#customer_contacter_telephone').val('');
            $('#customer_contacter_district_ids').val('');
            $('#customer_contacter_address').val('');
            $('#customer_contacter_first').bootstrapSwitch('state', 1);
            $('#customer_contacter_code').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "customer_contacter_name",
        title: __("联系人"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "customer_contacter_im",
        title: __("联系Im、MSN/QQ"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "customer_contacter_mobile",
        title: __("联系人手机"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "customer_contacter_telephone",
        title: __("联系人座机"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "customer_contacter_district_ids",
        title: __("联系人区域"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "customer_contacter_address",
        title: __("联系地址"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "customer_contacter_first",
        title: __("首要联系人"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("非首要"),
                __("首要")
            ];
            return r[val];
        }
    }, {
        field: "customer_contacter_code",
        title: "contacter_code",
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

    $handle.init($grid, $form, 'customer_contacter_id', 'Customer_Contacter', 'invoicing');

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