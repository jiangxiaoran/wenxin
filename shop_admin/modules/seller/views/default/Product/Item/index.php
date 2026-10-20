
<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
         <div class='content-wrap'>
            <div class="view-full">
<!--                <div class='row form-inline'>-->
<!--                    <div class='col-sm-12'  >-->
<!---->
<!--                        <div class='form-group'>-->
<!--                            <label class='form-label' for='product_name'>商品名称:</label>-->
<!--                            <input type='email' class='form-control input-text' name='product_name' placeholder='输入商品名称'>-->
<!--                        </div>-->
<!---->
<!--                        <div class='form-group'>-->
<!--                            <label class='form-label' for='product_id'>平台货号:</label>-->
<!--                            <input type='email' class='form-control input-text' name='product_id' placeholder='输入商品平台货号'>-->
<!--                        </div>-->
<!---->
<!--                        <div class='form-group'>-->
<!--                            <label class='form-label' for='product_id'>商品分类:</label>-->
<!--                            <span ><span id="category_id"></span></span>-->
<!--                        </div>-->
<!---->
<!--                        -->
<!--                        <div class='btn-group'>-->
<!--                            <a class='btn btn-default btn-primary btn-defined' id='btn-search'>--><?//=__('查询')?><!--</a>-->
<!--                        </div>-->
<!--                      -->
<!--                    </div>-->
<!--                </div>-->

                <div class="row">
                    <table id="table" class="text-nowrap"></table>
                </div>
            </div>
            
        </div>

    </div>
</div>


<!-- 
 <script src="<?=$this->js('modules/seller/product/product_item')?>"> -->

<script type="text/javascript">
    $(function() {
    var isFilter = false;

    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;
        console.log( api );
        if (api.data.isFilter)
        {
            $opt = {
                multiselect: true
            };

            $('#search_box').show()

            isFilter = true;
        }
        else
        {
            $('#search_box').hide()


            isFilter = false;
        }
    }


    var $grid = $("#table");
    var $form = $("#manage-form");
    console.log( handle );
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

            //批发价格
            $grid.on('click', '.set-policy-wholesale:not(.disabled)', function (e)
            {
                e.stopPropagation();
                e.preventDefault();

                var id = $(this).data('id');

                //
                var data = {};
                data['item_id'] = id;

                $.dialog({
                    title: __('批发价格'),
                    content: 'url:' + SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_PricingPolicyWholesale&met=index&typ=e&item_id=' + id,
                    data: data,
                    width: $(window).width() * 0.95,
                    height: $(window).height() * 0.95,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });
            });


            //价格策略
            $grid.on('click', '.set-policy:not(.disabled)', function (e)
            {
                e.stopPropagation();
                e.preventDefault();

                var id = $(this).data('id');

                //
                var data = {};
                data['item_id'] = id;

                $.dialog({
                    title: __('价格策略'),
                    content: 'url:' + SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_PricingPolicyLevel&met=index&typ=e&item_id=' + id,
                    data: data,
                    width: $(window).width() * 0.95,
                    height: $(window).height() * 0.95,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });
            });

            return this;
        },

        initField: function(rowData) {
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
        field: "item_id",
        title: "商品编号",
        classes: "",
        align: "center",
        visible: true
    },{
        field: "product_image",
        title: "产品图片",
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            return  '<img src="'+ val +'" style="width:60px;height:60px"/>';
        }
    }, {
        field: "item_name",
        title: "副标题",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "product_id",
        title: "产品SPU",
        classes: "",
        align: "center",
        visible: !isFilter
    }, {
        field: "color_id",
        title: "颜色SKU",
        classes: "",
        align: "center",
        visible: isFilter
    }, {
        field: "item_is_default",
        title: "是否默认",
        classes: "",
        align: "center",
        visible: isFilter
    }, {
        field: "item_number",
        title: "SKU商家编码",
        classes: "",
        align: "center",
        visible: isFilter
    }, {
        field: "item_barcode",
        title: "条形码",
        classes: "",
        align: "center",
        visible: isFilter
    }, {
        field: "item_market_price",
        title: "市场价格",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "item_unit_price",
        title: "商品价格",
        classes: "",
        align: "center",
        visible: true,
        visible: !isFilter
    },{
        field: "item_quantity",
        title: "商品库存",
        classes: "",
        align: "center",
        visible: isFilter
    },{
        field: "item_enable",
        title: "是否启用",
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1001": "正常",
                "1002": "下架仓库中",
                "1000": "违规禁售"
            };
            return r[val];
        }
    }, {
        field: "pricing_policy_wholesale",
        title: " 批发价格",
        classes: "",
        align: "center",
        visible: isFilter,
        formatter: function(val, row, index) {
            //该项设置用于设定商品最低起购量及更多起购量时所对应的销售价格，最多不超过5个起购点，即形成5段阶梯价格。默认购买数量与商品单价为必填选项。
            //操作技巧：阶梯起定价应为购买数量与价格成反比，即购买数量越大价格越低。
            return  '<span class="set-policy-wholesale label label-warning"  data-id="' + row.id + '">设置</span>';
        }
    }, {
        field: "pricing_policy",
        title: "价格策略",
        classes: "",
        align: "center",
        visible: isFilter,
        formatter: function(val, row, index) {
            return  '<span class="set-policy label label-warning"  data-id="' + row.id + '">设置</span>';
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
</script>