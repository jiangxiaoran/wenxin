
<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
         <div class='content-wrap'>
            <div class="view-full pt-5">
                <form class="form-inline title-form mt-0 search-form">
                <div class='row form-inline'>
                    <div class='col-sm-12'  >

                        <div class='form-group'>
                            <label class='form-label' for='name'>省名称:</label>
                            <input type='text' class='form-control input-text' name='name' placeholder='省名称'>
                        </div>

                        <div class='btn-group'>
                            <a class='btn btn-default btn-primary btn-defined' id='btn-search'><?=__('查询')?></a>
                        </div>
                      
                    </div>
                </div>
                </form>
                <div class="row">
                    <table id="table" class="text-nowrap"></table>
                </div>
            </div>
            
        </div>

    </div>
</div>

<script type="text/javascript">
$(function() {
    var isFilter  = false;
    var type_id = 0;
    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        type_id = api.data.type_id;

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
    
    var $handle = $.extend(handle, {
        initDom: function() {

            return this;
        },

        initEvent: function() {
            var t = this;
            //搜索
            $('#btn-search').click(function(e){
                e.preventDefault();
                var form = $(this).parents('form');
                var queryConditions = form.serializeJSON();
                var param = {query:queryConditions};
                t.refreshGrid(param);
            });

            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#item_id').val(rowData.item_id);
                $('#item_name').val(rowData.item_name);
                this.initState();
            }

            return this;
        },

        resetForm: function(t) {
            $('#item_id').val('');
            $('#item_name').val('');

            this.initState();

            return this;
        }
    });


    var $col_model = [{
        checkbox: true,
        class:'',
        width:60,      
      }, {
        field: "brand_id",
        title: "ID",
        classes: "",
        align: "center",
        visible: true
    },{
        field: "brand_name",
        title: "品牌名称",
        classes: "",
        align: "center",
        visible: true
    },{
        field: "category_name",
        title: "分类名称",
        classes: "",
        align: "center",
        visible: true
    }];

    $handle.init($grid, $form, 'brand_id', 'Base_ProductType', '');

    var $opt = {
        url: SYS.CONFIG.index_url + '?ctl=Base_ProductType&met=getBrandList&typ=json&type_id='+type_id,
        uniqueId:'brand_id',
        idField:'brand_id',
        jsonReader: {
            root: "data.items",
            records: "data.records",
            total: "data.total",
            repeatitems: false,
            id: "id"
        }
    };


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

    return $handle;
});
</script>