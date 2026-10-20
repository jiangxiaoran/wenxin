$(function() {
    var $grid = $("#table");
    var $form = $("#grid-search-form");
    var t = Public.urlParam();
    var plus_id=[];
    var $handle = $.extend(handle, {
        initDom: function() {

            return this;
        },
        initEvent: function() {
        var t = this;

        $('#search').on('click', function(e) {
            e.preventDefault();
            var form = $(this).parents('form');
            var queryConditions = form.serializeJSON();
            var param = {query:queryConditions};
            t.refreshGrid(param);
        });
        return this;

     },
        initGridEvent:function(){

            $grid.on('click', '.btn-check', function(e) {
                var id = $(this).data('item_id');
                plus_id.push(id);
                $("#plus_id").val(plus_id);
            });



        },
        initField: function(rowData) {
            console.log(2)
            if (rowData.id) {
                this.initState();
            }

            return this;
        },
        resetForm: function(t) {
            console.log(3)
            this.initState();
            return this;
        }
    });


    var $col_model = [{
        field: "item_id",
        classes: "",
        align: "center",
        visible: true,
        formatter:function( val,row,index ){
            return '<input type="checkbox" data-item_id="'+val+'" class="btn-check"  >';
        }
    }, {
        field: "item_name",
        title: "产品名称",
        classes: "",
        align: "center",
        visible: true,
        formatter:function( val,row,index ){
            return '<div class="ellipsis">' + val + '</div>'
        }
    }, {
        field: "product_image",
        title: "产品图片",
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            return  '<img src="'+ val +'" style="width:35px;height:35px"/>';
        }
    },{
        field: "item_unit_price",
        title: "商品价格",
        classes: "",
        align: "center",
        visible: true,
    },{
        field: "item_quantity",
        title: "商品库存",
        classes: "",
        align: "center",
        visible: true
    }];

    $handle.init($grid, $form, 'item_id', 'Product_Item', $.getUrlParam('mdu'));
    $handle.$url.lists  = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=productItems&typ=json';
    $handle.$url.add  = SYS.CONFIG.index_url + '?mdu=&ctl=Plus_Product&met=productAdd&typ=json';

    var $opt = {
        pageSize:10,
        queryParams: function(params) {
            var serachParam = $('#search-form').serializeJSON();
            return $.extend({},{
                rows:params.pageSize,
                page:params.pageNumber,
                sidx:params.sortName,
                sord:params.sortOrder,
            } ,serachParam);
        },
    };

    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
    }

    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        if (api.data.isFilter)
        {
            $opt.multiselect = true;

            $('#search_box').show()
        }
        else
        {
            $('#search_box').hide()
        }
        $handle.initPopBtns(api, {
            fields: {},
        });

        $handle.initField(api.data.rowData || {}).initState();
    }

    return $handle;
});