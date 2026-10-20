<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<style type="text/css">
    .show-product {
        cursor: pointer;
    }
</style>
<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content" style="padding-top: 10px;">

        <section class='content-header'>
            <div class='row'>
               <div class='col-sm-4'>
                 
                  <ol class='breadcrumb'>
                      <li>
                          <a href='javascript:;'>商品</a>
                      </li>
                      <li>
                          <strong>商品列表</strong>
                      </li>
                  </ol>
              </div>
              <div class='col-sm-8'>
                    <div class='title-action pull-right'>
                     
                    </div>
              </div>
            </div>
             
          </section>

        <div class='content-wrap'>
            <div class='panel panel-default panel-intro'>
                <div class='panel-body' style='padding-top:0 '>
                    <div class="row">
                        <div class="col-sm-12">
                            <form class="form-inline title-form" id="grid-search-form">

                                <div class="form-group">
                                    <input type="text" id="product_name" name="product_name" class="form-control" placeholder="输入商品名称"   autocomplete="off" >
                                </div>

                                <div class="form-group">
                                    <input type="text" id="product_id" name="product_id" class="form-control" placeholder="输入商品平台货号"   autocomplete="off" >
                                </div>

                                <div class="form-group">
                                    <button class="btn btn-primary" data-color="blue" data-style="slide-left" id="search"><i class="fa fa-search" aria-hidden="true"></i> 查询</button>
                                </div>

                            </form>
                            
                        </div>
                    </div>
                    <div class='row'>
                        <div class="col-sm-12">
                           <table id="table" class="text-nowrap"></table>
                        </div>
                    </div>
                </div>
            </div>
        </div>


       
    </div>
</div>
<script type="text/javascript">
    var product_state_id = <?=request_int('product_state_id', -1)?>;
    var product_verify_id = <?=request_int('product_verify_id', -1)?>;

    var shop_url = "<?=Zero_Registry::get('base_url')?>" + "/index.php";
</script>


<!-- <script src="<?=$this->js('modules/seller/product/product_base_list')?>"></script> -->

<script type="text/javascript">

$(function(){
         $.ajax({
            type: "POST",
            dataType: "json",
            url: SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=store&typ=json',
            success: function (result) {
                if(result.data.store_type=="1002")
                {
                    $(".bootstrap-table").hide();
                }else{
                     $(".bootstrap-table").show();
                }
        
            },
        
        });
})
window.spec_img_name = null; //存在的图片规格spec_id

$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        imageFormatter: function (val, row, index)
        {
            if (row.product_image)
            {
                val = '<img src="' + row.product_image + '" width="35">';

            }
            else
            {
                val = '&#160;';
            }
            return val;
        },
       
        initDom: function() {

            var defaultPage = Public.getDefaultPage();
            defaultPage.SYSTEM = defaultPage.SYSTEM || {};
            defaultPage.SYSTEM.categoryInfo = defaultPage.SYSTEM.categoryInfo || {};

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

            this.$searchForm = $('#grid-search-form');

          

            return this;
        },

        initGridEvent: function() {


            var $grid = this.$grid;
            var $handle = this;

          

            //预览
            $grid.on('click', '.operating .btn-viewone:not(.disabled)', function(e) {
                // e.preventDefault();

                var id = $(this).parent().data('id');
                // $handle.operate('detail', id);
              
                window.open( SYS.CONFIG.base_url + '?mdu=supplier&ctl=Product&met=detail&typ=e&product_id=' + id );
            });

            //预览
            $grid.on('click', '.show-product', function(e) {
                // e.preventDefault();

                var id = $(this).data('product_id');
                // $handle.operate('detail', id);
              
                window.open( SYS.CONFIG.base_url + '?mdu=supplier&ctl=Product&met=detail&typ=e&product_id=' + id );
            });


            $grid.on('click', '.show-product', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');
                $handle.operate('detail', id);
            });

            return this;
        }
    });

    var $col_model = [{
        field: "product_id",
        title: "产品SPU",
        classes: "",
        align: "center",
        visible: true
    },{
        field: "store_name",
        title: "供应商名称",
        classes: "",
        align: "center",
        visible: true,
    },  {
        field: "product_name",
        title: "产品名称",
        classes: "",
        align: "center",
        visible: true,
        width:350,
        formatter: function(val, row, index) {
            return "<a href='javascript:void(0)' class='show-product ellipsis' data-product_id='" + row.product_id + "' >" +val+ "</a>";
        }
    },{
        field: "product_image",
        title: "主图",
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.imageFormatter
    }, {
        field: "product_market_price",
        title: "市场价",
        classes: "",
        align: "center",
        visible: true,
    }, {
        field: "product_unit_price",
        title: "商品单价",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "product_is_distributed",
        title: "分销状态",
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1": '<span class="set-state label label-success">已分销</span>',
                "0": '<span class="set-state label label-default show-product" data-product_id="' + row.product_id + '">一键分销</span>'
            };
            return r[val];
        }
    }];

    $handle.init($grid, $form, 'product_id', 'Product_Base', 'seller');
    $handle.$url.lists += '&product_type=1002';
    var $opt = {
        sortName:'product_add_time',//指定默认排序的列
        sortOrder:"DESC",//指定默认排序方式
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

</script>