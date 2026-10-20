$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        imageFormatter: function (val, row, index)
        {
            if (row.product_image)
            {
                val = '<img src="' + row.product_image + '">';
            }
            else
            {
                val = '&#160;';
            }
            return val;
        },

        initDom: function() {

            $source = $("#activity_id").combo({
                data: [{
                    id: "0",
                    name: __("选择活动类型")
                },{
                    id: "1",
                    name: __("拼团")
                },{
                    id: "2",
                    name: __("砍价")
                },{
                    id: "3",
                    name: __("限时折扣")
                },{
                    id: "4",
                    name: __("满减")
                },{
                    id: "5",
                    name: __("满赠")
                },{
                    id: "6",
                    name: __("加价购")
                }],
                value: "id",
                text: "name",
                width: 130
            }).getCombo();


            //商品类别
            var opts = {
                url: SYS.CONFIG.index_url + '?ctl=Base_ProductCategory&met=tree&typ=json',
                width : 150,
                selectOnlyLeaf : false,
                //inputWidth : (SYSTEM.enableStorage ? 145 : 208),
                inputWidth :  150,
                //defaultSelectValue : '-1',
                //defaultSelectValue : rowData.categoryId || '',
                showRoot : true
            }

            var categoryTree = Public.categoryTree($('#category_id'), opts, 'product_category');
            return this;
        },
        refreshGrid:function( $opt ){
            var t = this;
            var e = $.extend({},{pageNumber:1,pageSize:t.getOptions('pageSize')},$opt);
            return this.$grid.bootstrapTable('refresh',e),this;
        },
        initEvent: function() {
            var t = this;
            //搜索
            $('a[id="search_box"]').click(function( e ){
                e.preventDefault();
                var form = $(this).parents('form');
                var queryConditions = form.serializeJSON();
                console.log(queryConditions);
                var param = {query:queryConditions};
                console.log( param );
                t.refreshGrid(param);
                // t.$grid.bootstrapTable('refresh', {query:queryConditions});
                //
                // handle.refreshGrid(queryConditions);
                //
                // url.$lists = SYS.CONFIG.index_url + '?ctl=Product_Base&met=lists&typ=json'
            });

            var $grid = this.$grid;
            var $handle = this;

            return this;
        },

        initField: function(rowData) {
            return this;
        },

        resetForm: function(t) {
            return this;
        },

    });
    $handle.$url.$lists = SYS.CONFIG.index_url + '?ctl=Product_Base&met=lists&typ=json&normal=1';
    var $col_model = [{
          checkbox: true,
          class:'',
          width:60,
      }, {
        field: "product_id",
        title: __("产品SPU"),
        classes: "",
        align: "center",
        visible: true,
        visible: false,
        width: 100
    }, {
        field: "product_name",
        title: __("产品名称"),
        classes: "",
        align: "center",
        visible: true,
        width: 200
    }, {
        field: "product_image",
        title: __("商品主图"),
        classes: "",
        align: "center",
        visible: true,
        visible: false,
        width: 70
    },{
        field: "product_tips",
        title: __("商品卖点"),
        classes: "",
        align: "center",
        visible: true,
        visible: false,
        width: 100
    }, {
        field: "store_id",
        title: __("店铺编号"),
        classes: "",
        align: "center",
        visible: true,
        visible: false,
        width: 100
    }, {
        field: "store_name",
        title: __("店铺名称"),
        classes: "",
        align: "center",
        visible: true,
        visible: false,
        width: 100
    }, {
        field: "product_market_price",
        title: __("市场价"),
        classes: "",
        align: "center",
        visible: true,
        visible: false,
        width: 100
    }, {
        field: "product_unit_price",
        title: __("商品单价"),
        classes: "",
        align: "center",
        visible: true,
        width: 100
    }, {
        field: "product_cost_price",
        title: __("成本价"),
        classes: "",
        align: "center",
        visible: true,
        visible: false,
        width: 100
    }, {
        field: "transport_type_id",
        title: __("选择售卖区域"),
        classes: "",
        align: "center",
        visible: true,
        visible: false,
        width: 140
    }, {
        field: "product_verify_id",
        title: __("商品审核"),
        classes: "",
        align: "center",
        visible: true,
        width: 120,
        formatter: function(val, row, index) {
            var r = {
                "3001": __("审核通过"),
                "3002": __("审核中"),
                "3000": __("审核未通过")
            };
            return r[val];
        }
    }, {
        field: "product_state_id",
        title: __("商品状态"),
        classes: "",
        align: "center",
        visible: true,
        width: 120,
        formatter: function(val, row, index) {
            var r = {
                "1001": __("销售中"),
                "1002": __("仓库中"),
                "1000": __("违规禁售")
            };
            return r[val];
        }
    }];

    $handle.init($grid, $form, 'product_id', 'Product_Base', $.getUrlParam('mdu') ? $.getUrlParam('mdu') : "");
    $handle.$url.$lists += "&normal=1";
    console.log( $handle.$url )
    var $opt = {
        onCheck:function( row, $element ){
            console.log( row );
            console.log( $element );
        }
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

        if (api.data.selectList)
        {
            selectList = api.data.selectList;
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