$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initDom: function() {
            return this;
        },

        //修改、新增
        dealDetail: function(oper, row_id) {
            var url = this.$url.manage;

            if (oper == 'detail'){
                var title = sprintf(__('商品 [%s] 预览'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData: $("#table").data('gridData')[row_id],
                    callback: this.callback
                };

                url = shop_url + '?ctl=Product&met=detail&typ=e&item_id=' + row_id;
            }

            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: $(window).width() * 0.85,
                height: $(window).height() * 0.85,
                max: true,
                min: false,
                cache: false,
                lock: true
            });
        },
        initEvent: function() {
            var $grid = this.$grid;
            var $handle = this;
            // 进行实名认证
            // $grid.on('click', '.label-default:not(.disabled)', function (e)
            // {
            //     e.preventDefault();
            //     //
            //     var item_id = $(this).data('item_id');

            //     $handle.operate('edit', item_id, e);
            // });
            $grid.on('click', '.show-product', function(e) {
                e.preventDefault();
                var id = $(this).data('item_id');
                handle.dealDetail('detail', id);
            });

             $('a[id="btn-search"]').click(function( e ){
                e.preventDefault();
                var form = $(this).parents('form');
                var queryConditions = form.serializeJSON();
                var param = {query:queryConditions};
                console.log( param );
                $handle.refreshGrid(param);
                //t.$grid.bootstrapTable('refresh', {query:queryConditions});

                // handle.refreshGrid(queryConditions);
            });
                //刷新
            $('a[id="btn-refresh"]').click(function( e ){
                e.preventDefault();
                $handle.refreshGrid({});
            });

            return this;
        },

        //操作项格式化，适用于有“修改、删除”操作的表格
        operFormatter: function(val, row, index) {
            var html_con = '<div class="operating" data-id="' + row.item_id + '" data-item_id="' + row.item_id + '"><a href="javascript:;" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a></div>';

            return html_con;
        },

        initField: function(rowData) {
            if (rowData.item_id) {
               
                if (typeof rowData.chain_item_id !== 'undefined') {
                    $('#chain_item_id').val(rowData.prices.chain_item_id).attr("readonly", "readonly");
                    $('#chain_id').val(rowData.prices.chain_id).attr("readonly", "readonly");
                    $('#chain_item_quantity').val(rowData.prices.chain_item_quantity);
                    $('#chain_item_unit_price').val(rowData.prices.chain_item_unit_price);
                } else {
                    $('#chain_item_id').val(rowData.prices.chain_item_id);
                    $('#chain_id').val(rowData.prices.chain_id).attr("readonly", "readonly");
                    $('#chain_item_quantity').val(rowData.prices.chain_item_quantity);
                    $('#chain_item_unit_price').val(rowData.prices.chain_item_unit_price);
                }
                $('#item_spec_name').val(rowData.item_spec_name).attr("readonly", "readonly");
                $('#product_name').val(rowData.product_item_name).attr("readonly", "readonly");
                $('#item_unit_price').val(rowData.item_unit_price).attr("readonly", "readonly");
                $('#store_id').val(rowData.store_id).attr("readonly", "readonly");
                $('#item_id').val(rowData.item_id).attr("readonly", "readonly");
                $('#product_item_name').val(rowData.product_item_name).attr("readonly", "readonly");
                $('#product_image').attr('src', rowData.product_image).attr("readonly", "readonly");
                $('[name="product_image"]').val(rowData.product_image).attr("readonly", "readonly");
                $('#product_id').val(rowData.product_id).attr("readonly", "readonly");


                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#chain_item_id').val('');
            $('#chain_id').val('');
            $('#store_id').val('');
            $('#item_id').val('');
            $('#product_id').val('');
            $('#chain_item_quantity').val('');
            $('#chain_item_unit_price').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "chain_id",
        title: __("门店id"),
        classes: "",
        align: "center",
        formatter: function(val, row, index) {
            return row.chains.chain_id;
        }
    }/*, {
        field: "store_id",
        title: __("商店id"),
        classes: "",
        align: "center",
          formatter: function(val, row, index) {
            return row.chains.store_id;
        }
    }*/, {
        field: "item_id",
        title: __("商品SKU"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "product_image",
        title: __("商品图片"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.imageFormatter
    }, {
        field: "product_item_name",
        title: __("商品名称"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            return "<a style='text-align:center;display: block;margin: 10px 0 10px 20px;white-space: normal;word-break: break-all;overflow:hidden;padding-left:14px;width: 313px;' class='show-product' data-item_id='" + row.item_id + "' href='javascript:void(0)' >" +val+ "</a>";
        }
    }, {
        field: "product_id",
        title: __("商品SPU"),
        classes: "",
        align: "center",
        visible: true,
    }, {
        field: "item_spec_name",
        title: __("商品规格"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "product_unit_price",
        title: __("店铺售价"),
        classes: "",
        align: "center",
            formatter: function(val, row, index) {
            return row.item_unit_price;
        }
    }, {
        field: "chain_item_quantity",
        title: __("门店商品库存"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            
          

            var html = "" ;
            var str = __('未设置');
            html =  '<span data-item_id="' + row.item_id +'" class=" set-state12 label label-default">' + str + '</span>';
            if(row.prices.chain_item_quantity){
                html = row.prices.chain_item_quantity;
            }
            if(row.chain_item_quantity){
                html = row.chain_item_quantity ;
            }
            return html ;
            



        }
    }, {
        field: "chain_item_unit_price",
        title: __("门店售价"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
          
          
            var html = "" ;
            var str = __('未设置');
            html =  '<span data-item_id="' + row.item_id +'" class=" set-state12 label label-default">' + str + '</span>';
            if(row.prices.chain_item_unit_price){
                html = row.prices.chain_item_unit_price;
            }
            if(row.chain_item_unit_price){
                html = row.chain_item_unit_price ;
            }
            return html ;
           
        }
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'item_id', 'Chain_Item', 'chain');

    $handle.$url.lists =  $handle.ctl + '&met=listsItems&typ=json';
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