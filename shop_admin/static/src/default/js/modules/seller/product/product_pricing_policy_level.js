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
                $('#policy_level_id').val(rowData.policy_level_id);
                $('#item_id').val(rowData.item_id);
                $('#store_id').val(rowData.store_id);
                $('#customer_level_id').val(rowData.customer_level_id);
                $('#policy_level_price').val(rowData.policy_level_price);
                $('#policy_level_discountrate').val(rowData.policy_level_discountrate);
                $('#policy_level_quantity_min').val(rowData.policy_level_quantity_min);
                $('#policy_level_quantity_max').val(rowData.policy_level_quantity_max);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#policy_level_id').val('');
            $('#item_id').val('');
            $('#store_id').val('');
            $('#customer_level_id').val('');
            $('#policy_level_price').val('');
            $('#policy_level_discountrate').val('');
            $('#policy_level_quantity_min').val('');
            $('#policy_level_quantity_max').val('');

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
        field: "policy_level_id",
        title: __("策略编号"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "customer_level_name",
        title: __("客户等级"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "customer_level_discountrate",
        title: __("默认折扣"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.percentFormatter
    }, {
        field: "policy_level_discountrate",
        title: __("折扣(%)"),
        classes: "",
        align: "center",
        visible: true,
        editable: true
    },{
        field: "policy_level_quantity_min",
        title: __("起订量"),
        classes: "",
        align: "center",
        visible: true,
        editable: true
    }, {
        field: "policy_level_quantity_max",
        title: __("限订量"),
        classes: "",
        align: "center",
        visible: true,
        editable: true
    }];

    $handle.init($grid, $form, 'customer_level_id', 'Product_PricingPolicyLevel', 'seller');

    var t = Public.urlParam();
    var $opt = {
        postData: {item_id:t['item_id']},
        cellEdit: true,
        cellsubmit : 'remote',
        cellurl : SYS.CONFIG.index_url+'?mdu=seller&ctl=Product_PricingPolicyLevel&met=editDiscountRate&typ=json&item_id=' + t['item_id'],
        beforeEditCell:function(rowid,cellname,v,iRow,iCol){
            //{customer_level_id: $grid.data('gridList')[iRow], item_id: t['item_id']}
        }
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