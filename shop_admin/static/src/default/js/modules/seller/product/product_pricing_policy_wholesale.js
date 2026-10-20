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
                $('#policy_wholesale_id').val(rowData.policy_wholesale_id);
                $('#item_id').val(rowData.item_id);
                $('#store_id').val(rowData.store_id);
                $('#item_quantity').val(rowData.item_quantity);
                $('#policy_wholesale_price').val(rowData.policy_wholesale_price);
                $('#policy_wholesale_discountrate').val(rowData.policy_wholesale_discountrate);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#policy_wholesale_id').val('');
            $('#item_id').val('');
            $('#store_id').val('');
            $('#item_quantity').val('');
            $('#policy_wholesale_price').val('');
            $('#policy_wholesale_discountrate').val('');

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
        field: "policy_wholesale_id",
        title: __("策略编号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "item_id",
        title: __("商品SKU"),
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
        field: "item_quantity",
        title: __("最大数量"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "item_unit_price",
        title: __("商品原价"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "policy_wholesale_price",
        title: __("阶梯价格"),
        classes: "",
        align: "center",
        visible: true
    }];

    $handle.init($grid, $form, 'policy_wholesale_id', 'Product_PricingPolicyWholesale', 'seller');

    var t = Public.urlParam();
    var $opt = {
        postData: {item_id:t['item_id']},
        cellEdit: true,
        cellsubmit : 'remote',
        cellurl : SYS.CONFIG.index_url+'?mdu=seller&ctl=Product_PricingPolicyWholesale&met=edit&typ=json&item_id=' + t['item_id'],
        beforeEditCell:function(rowid,cellname,v,iRow,iCol){
            //policy_wholesale_id = rowid;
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

    $('.btn-default').on('click', function(){
        $.ajax({
            type:'post',
            url: SYS.CONFIG.index_url+'?mdu=seller&ctl=Product_PricingPolicyWholesale&met=editDiscountRate&typ=json',
            data:{item_id:t['item_id']},
            dataType:'json',
            success:function(result) {

            }
        })
    })


});