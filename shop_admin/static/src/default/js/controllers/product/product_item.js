$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initDom: function() {

            if ($('#category_id').length > 0)
            {
                //商品类别
                var opts = {
                    url: SYS.CONFIG.index_url + '?ctl=Base_ProductCategory&met=tree&typ=json',
                    width : 300,
                    selectOnlyLeaf : false,
                    //inputWidth : (SYSTEM.enableStorage ? 145 : 208),
                    inputWidth :  300,
                    //defaultSelectValue : '-1',
                    //defaultSelectValue : rowData.categoryId || '',
                    showRoot : true
                }

                var categoryTree = Public.categoryTree($('#category_id'), opts, 'product_category');
            }

            return this;
        },

        initEvent: function() {
            return this;
        },

        initField: function(rowData) {
            console.log(rowData);
            if (rowData.id) {
                $('#item_id').val(rowData.item_id);
                $('#item_name').val(rowData.item_name);
                $('#product_id').val(rowData.product_id);
                $('#color_id').val(rowData.color_id);
                $('#item_is_default').val(rowData.item_is_default);
                $('#item_number').val(rowData.item_number);
                $('#item_barcode').val(rowData.item_barcode);
                $('#item_cost_price').val(rowData.item_cost_price);
                $('#item_unit_price').val(rowData.item_unit_price);
                $('#item_market_price').val(rowData.item_market_price);
                $('#item_quantity').val(rowData.item_quantity);
                $('#item_warn_quantity').val(rowData.item_warn_quantity);
                $('#item_spec').val(rowData.item_spec);
                $('#item_enable').val(rowData.item_enable);
                $('#item_is_change').bootstrapSwitch('state', rowData.item_is_change);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }

            return this;
        },

        resetForm: function(t) {
            $('#item_id').val('');
            $('#item_name').val('');
            $('#product_id').val('');
            $('#color_id').val('');
            $('#item_is_default').val('');
            $('#item_number').val('');
            $('#item_barcode').val('');
            $('#item_cost_price').val('');
            $('#item_unit_price').val('');
            $('#item_market_price').val('');
            $('#item_quantity').val('');
            $('#item_warn_quantity').val('');
            $('#item_spec').val('');
            $('#item_enable').val('');
            $('#item_is_change').bootstrapSwitch('state', 0);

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
        field: "item_id",
        title: __("商品编号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "product_name",
        title: __("商品名称"),
        classes: "",
        align: "left"
    }, {
        field: "product_item_name",
        title: __("商品名称"),
        classes: "",
        align: "left"
    }, {
        field: "item_name",
        title: __("商品名称"),
        classes: "",
        align: "left"
    }, {
        field: "product_id",
        title: __("产品SPU"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "color_id",
        title: __("颜色SKU"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "item_is_default",
        title: __("是否默认"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "item_number",
        title: __("SKU商家编码"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "item_barcode",
        title: __("条形码"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "item_cost_price",
        title: __("成本价"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "item_unit_price",
        title: __("商品价格"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "item_market_price",
        title: __("市场价"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "item_quantity",
        title: __("商品库存"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "product_image",
        title: __("商品图片"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "item_spec",
        title: __("商品规格序列化"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "item_enable",
        title: __("是否启用"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1001": __("销售中"),
                "1002": __("仓库中"),
                "1000": __("违规禁售")
            };
            return r[val];
        }
    }, {
        field: "item_is_change",
        title: __("被改动"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("未改动"),
                __("已改动分销使用")
            ];
            return r[val];
        }
    }];

    $handle.init($grid, $form, 'item_id', 'Product_Item', $.getUrlParam('mdu'));

    if ($.getUrlParam('product_id'))
    {
        $handle.$url.lists = $handle.$url.lists + "&product_id=" + $.getUrlParam('product_id')
    }

/*
    if ($.getUrlParam('mdu'))
    {
        $handle.$url.lists = $handle.$url.lists + "&mdu=" + $.getUrlParam('mdu')
    }*/


    var $opt = {
    };


    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        if (api.data.isFilter)
        {
            $opt = {
                multiselect: true
            };

            $('#search_box').show()
        }
        else
        {
            $('#search_box').hide()
        }
    }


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