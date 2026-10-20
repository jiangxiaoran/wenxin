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
                $('#policy_id').val(rowData.policy_id);
                $('#item_id').val(rowData.item_id);
                $('#store_id').val(rowData.store_id);
                $('#customer_id').val(rowData.customer_id);
                $('#policy_price').val(rowData.policy_price);
                $('#policy_discountrate').val(rowData.policy_discountrate);
                $('#policy_quantity_min').val(rowData.policy_quantity_min);
                $('#policy_quantity_max').val(rowData.policy_quantity_max);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#policy_id').val('');
            $('#item_id').val('');
            $('#store_id').val('');
            $('#customer_id').val('');
            $('#policy_price').val('');
            $('#policy_discountrate').val('');
            $('#policy_quantity_min').val('');
            $('#policy_quantity_max').val('');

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
        field: "策略编号",
        title: __("策略编号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "item_id",
        title: __("商品"),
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
        field: "customer_id",
        title: __("客户"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "policy_price",
        title: __("策略价格"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "policy_discountrate",
        title: __("真实折扣率"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "policy_quantity_min",
        title: __("起订量"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "policy_quantity_max",
        title: __("限订量"),
        classes: "",
        align: "center",
        visible: true
    }];

    $handle.init($grid, $form, 'policy_id', 'Product_PricingPolicy', 'seller');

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