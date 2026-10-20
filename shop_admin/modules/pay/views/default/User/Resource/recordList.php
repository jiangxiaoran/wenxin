
<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
         <div class='content-wrap'>
            <div class="view-full pt-5">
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
            field: "consume_record_id",
            title: __("记录ID"),
            classes: "",
            align: "center",
            width: 200,
            visible: true

                },{
            field: "record_time",
            title: __("变更时间"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
           
                },{
            field: "record_money",
            title: __("变更金额"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, {
            field: "record_desc",
            title: __("变更说明"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }];
   

    $handle.init($grid, $form, '', 'Store_ActivityPackage', '');
    $handle.$url.lists =  $handle.ctl + '&met=listUserResource&typ=json';

    if ($.getUrlParam('product_id'))
    {
        $handle.$url.lists = $handle.$url.lists; 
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