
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
                                    <input type="text" id="redenvelopes_name" name="redenvelopes_name" class="form-control" style="width: 150px;float:left;margin-right:20px "placeholder="输入红包名称"   autocomplete="off" >
                                </div>
                            <!-- <input type="text" id="product_name" name="product_name" class="ui-input form-control ui-input-ph" style="width: 150px;" placeholder="输入商品名称"   autocomplete="off" > -->
                        <!--     <span ><span id="category_id"></span></span> -->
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
    //         if ($('#category_id').length > 0)
    //         {
    //             //商品类别
    //             var optss = {
    //                 url: SYS.CONFIG.index_url + '?ctl=Base_ProductCategory&met=tree&typ=json',
    //                 width : 300,
    //                 selectOnlyLeaf : false,
    //                 //inputWidth : (SYSTEM.enableStorage ? 145 : 208),
    //                 inputWidth :  300,
    //                 //defaultSelectValue : '-1',
    //                 //defaultSelectValue : rowData.categoryId || '',
    //                 showRoot : true
    //             }
				// this.$searchForm = $('#grid-search-form');
    //             var categoryTree = Public.categoryTree($('#category_id'), optss, 'product_category');
    //         }
			
			$('#search').click(function( e ){
			    e.preventDefault();
			    var form = $(this).parents('form');
			    var queryConditions = form.serializeJSON();
			    var param = {query:queryConditions};
			    console.log( param );
			    // handle.refreshGrid(param);
			    //t.$grid.bootstrapTable('refresh', {query:queryConditions});
			
			    // handle.refreshGrid(queryConditions);
			});

            return this;
        },
          imageFormatter: function (val, row, index)
        {
           

            if (row.activity_rule.redenvelopes_image)
            {
                val = '<img src="' + row.activity_rule.redenvelopes_image + '" width="35">';

            }
            else
            {
                val = '&#160;';
            }
            return val;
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
      },{
                  field: "activity_title",
            title: __("红包名称"),
            classes: "",
            align: "center",
            width: 200,
            visible: true

                }, {
            field: "user_id",
            title: __("红包类型"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
            formatter: function(val, row, index) {
                
                if(val=="10001")
                {
                    return "平台红包";
                }else{
                    return "店铺红包";

                }
            }

                },{
            field: "activity_rule.voucher_image",
            title: __("红包图标"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
            formatter: $handle.imageFormatter
                },{
            field: "activity_rule.redenvelopes_price",
            title: __("红包面额"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, {
            field: "activity_endtime",
            title: __("有效期至"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, {
            field: "activity_state",
            title: __("状态"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
            formatter: function(val, row, index) {
                var r = [
                    __("未开启"),
                    __("正常"),
                    __("已结束"),
                    __("管理员关闭")
                ];
                return r[val];
            }
        }];
   

    $handle.init($grid, $form, 'activity_id', 'Store_ActivityRedenvelopes', '');

    if ($.getUrlParam('product_id'))
    {
        $handle.$url.lists = $handle.$url.lists + "&activity_type_id=1132"; 
    }

    var $opt = {
        pageSize:10,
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