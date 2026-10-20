
<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
         <div class='content-wrap'>
            <div class="view-full pt-5">
                <div class="row" id="search_box">
                    <div class="col-sm-12">
                        <form id="grid-search-form">
                            <span id="user"></span>
                            <div class="form-group">
                                    <input type="text" id="product_name" name="product_name" class="form-control" style="width: 150px;float:left;margin-right:20px "placeholder="输入商品名称"   autocomplete="off" >
                                </div>
                            <span ><span id="category_id"></span></span>
                            <a class="btn btn-default btn-single" data-color="blue" data-style="slide-left" id="search"><i class="fa fa-search" aria-hidden="true"></i> 查询</a>
                        </form>
                    </div>
                </div>

                <div class="row">
                    <table id="table" class="text-nowrap"></table>
                </div>
            </div>
            
        </div>

    </div>
</div>

<script type="text/javascript">
$(function() {
    var $grid = $("#table");
    var $form = $("#grid-search-form");
    var t = Public.urlParam();
    var $handle = $.extend(handle, {
        initDom: function() {
            var defaultPage = Public.getDefaultPage();
           defaultPage.SYSTEM = defaultPage.SYSTEM || {};
           defaultPage.SYSTEM.categoryInfo = defaultPage.SYSTEM.categoryInfo || {};
            if ($('#category_id').length > 0)
            {
                //商品类别
                var optss = {
                    url: SYS.CONFIG.index_url + '?ctl=Base_ProductCategory&met=tree&typ=json',
                    width : 300,
                    selectOnlyLeaf : false,
                    inputWidth :  300,
                    showRoot : true
                }
				this.$searchForm = $('#grid-search-form');
                var categoryTree = Public.categoryTree($('#category_id'), optss, 'product_category');
            }
            return this;
        },
		initGridEvent: function() {
		    var $grid = this.$grid;
		    var $handle = this;
		},	
        initField: function(rowData) {
            if (rowData.id) {
                this.initState();
            }

            return this;
        },
        resetForm: function(t) {
            this.initState();
            return this;
        }
    });


    var $col_model = [{
        checkbox: true,
        width:60,      
      }, {
        field: "product_name",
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
        field: "product_unit_price",
        title: "商品价格",
        classes: "",
        align: "center",
        visible: true,
    },{
        field: "product_quantity",
        title: "商品库存",
        classes: "",
        align: "center",
        visible: true
    }];

    $handle.init($grid, $form, 'product_id', 'Plantform_ProductBase', '');

    if ($.getUrlParam('product_id'))
    {
        $handle.$url.lists = $handle.$url.lists + "&product_id=" + $.getUrlParam('product_id')
    }

    var $opt = {
        pageSize:10,
            queryParams: function(params) {
            var serachParam = $('#grid-search-form').serializeJSON();
            return $.extend({},{
                rows:params.pageSize,
                page:params.pageNumber,
                sidx:params.sortName,
                sord:params.sortOrder,
                'category_id' : $('#category_id').val()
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
</script>