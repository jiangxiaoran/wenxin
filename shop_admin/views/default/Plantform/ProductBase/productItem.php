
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
                            <div class="form-section col-lg-6 col-sm-5">
                                    <input type="text" id="product_name" name="product_name" class="form-control" style="width: 150px;float:left;margin-right:20px "placeholder="输入商品名称"   autocomplete="off" >
                            </div>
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
            return this;
        },
		initGridEvent: function() {
		    $grid = this.$grid;
            $handle = this;

            return this;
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
    var $col_model = [
        {
            checkbox: true,
            width:60,
        }, {
            field: "product_id",
            title: "商品库编号",
            classes: "",
            align: "center",
            visible: true,
        }, {
            field: "product_name",
            title: "产品名称",
            classes: "",
            align: "center",
            visible: true,
        }, {
            field: "product_image",
            title: "产品图片",
            classes: "",
            align: "center",
            visible: true,
            formatter: function(val, row, index) {
                return  '<img src="'+ val +'" style="width:35px;height:35px"/>';
            }
        }];

    $handle.init($grid, $form, 'product_id', 'Plantform_ProductBase', '');

    var $opt = {
        pageSize:10,
        queryParams:{
            'product_state_id' : '1001'
        }
    };

    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
    }

    //manage
    if (frameElement && frameElement.api) {
        var api = frameElement.api;
		if (api.data.isFilter)
        {
            $opt.multiselect = true;
            $('#search_box').show()
        } else {
            $('#search_box').hide()
        }
        $handle.initPopBtns(api, {
            fields: {},
        });
        $handle.initField(api.data.rowData || {}).initState();
    }
    $handle.product_type='1005';
    $("#product_type").change(function(){
        $handle.product_type=$(this).val();
    });

    return $handle;
});
</script>