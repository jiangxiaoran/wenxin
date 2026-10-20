<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="page_id" id="page_id"  placeholder="<?=__('页面编号')?>" autocomplete="off" />
                <input type="hidden" class="form-control" name="page_type" id="page_type"  value="2" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="page_name"><?=__('页面名称')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="page_name" id="page_name"  placeholder="<?=__('页面名称')?>" autocomplete="off" />
                    </div>
                    
                </div>
               
<!--                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="page_name"><?=__('布局专题')?></label>
                    <div class="col-8">
                        <select name="page_filter" id="page_filter" class="form-control selectpicker">
                            <option value="0"><?=__('选择布局专题')?></option>
                            <option value="1001"><?=__('分类')?></option>
                            <option value="1002"><?=__('活动')?></option>
                            <option value="1003"><?=__('店铺')?></option>
                            <option value="1004"><?=__('品牌')?></option>
                        </select>
                    </div>
                    
                </div> -->

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="page_name"><?=__('专题ID')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="filter_id" id="filter_id" autocomplete="off" readonly/>
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-2 col-form-label" for="page_name"></label>

                    <div class="col-9">
                        <table id="table2"></table>
                    </div>
                    
                </div>
               
            </form>
        </div>
    </div>
</div>


<script src="<?=$this->js('bootstrap-table', true)?>"></script>
<script src="<?=$this->js('bootstrap-table-zh-CN.min', true)?>"></script>

<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>

<script type="text/javascript">
$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");

    var $handle = $.extend(handle, {

        $queryConditions : {
            'page_type' : 2
        },
        $w : $(window).width(),
        $h : $(window).height() * 0.8,

        //操作项格式化，适用于有“修改、删除”操作的表格
        operFormatter : function (val, row, index)
        {
            var cls = '';

            if(row.page_buildin == 1){

                cls = 'disabled';
            }
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href = "javascript:;" class="btn-editone" title="' + __('修改') + '"  data-w="800" >修改</a><a href = "javascript:;" class="btn-delone '+ cls +'" title="' + __('删除') + '">' + __('删除') + '</a><a href = "javascript:;" class="btn-setone" title="设置"  data-w="700" >设置</a></div>';
            return html_con;
        },

        initDom: function() {
            return this;
        },

        initEvent: function() {

            // 进入订单详情
           $grid.on("click", '.operating .btn-setone', function (e) {
                e.preventDefault();
                var obj = $(this);
                var id = obj.parent().data('id');
                var title = __(id + '-专题设置');
                var url = SYS.CONFIG.index_url + '?&ctl=Page_Base&met=operate&page_id=' + id;

                parent.tab.addTabItem({
                    tabid: 'Page_Base-operate',
                    text : title,
                    url  : url
                });
                return true;
            });

            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#page_id').val(rowData.page_id);
                $('#page_name').val(rowData.page_name);
                $('#page_code').val(rowData.page_code);
                $('#store_id').val(rowData.store_id);
                $('#page_tpl').val(rowData.page_tpl);
                $('#user_id').val(rowData.user_id);
                $('#subsite_id').val(rowData.subsite_id);
                $('#page_buildin').bootstrapSwitch('state', rowData.page_buildin);
                $('#page_filter').val(rowData.page_filter);
                $('#filter_id').val(rowData.filter_id.join(','));

                $('#page_filter').selectpicker('val',rowData.page_filter);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }

            return this;
        },

        resetForm: function(t) {
            $('#page_id').val('');
            $('#page_name').val('');
            $('#page_code').val('');
            $('#store_id').val('');
            $('#page_tpl').val('');
            $('#user_id').val('');
            $('#subsite_id').val('');
            $('#page_buildin').bootstrapSwitch('state', 0);
            $('#page_filter').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "page_id",
        title: __("页面编号"),
        classes: "",
        align: "left",
        visible: true
    }, {
        field: "page_name",
        title: __("页面名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "page_buildin",
        title: __("是否内置"),
        classes: "",
        align: "center",
        visible: true,
        "formatter": function (val, row, index) {
            var r = [
                __("否"),
                __("是")
            ];
            return r[val];
        }
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        width:200,
        visible: true,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'page_id', 'Page_Base', '');

    var $opt = {};

    if ($grid.length > 0) {
        $handle.initDom().initGrid($col_model, $opt).initGridEvent();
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

<script type="text/javascript">
    $(function(){
        $table = $('#table2');
        var rowData = frameElement.api.data.rowData;
        console.log( rowData );
        initChange();
 
        function initChange(){
            $('#page_filter').on('changed.bs.select', function(e) {
    
                if( e.target.value > 0 ){
                    switch( Number(e.target.value) ){
                        case 1001:
                            var $col_model = [{
                                    checkbox: true,
                                    class:'',
                                    width:60,   
                                },
                                {
                                    field: "category_id",
                                    title: __("分类ID"),
                                    classes: "",
                                    align: "center",
                                    visible: true
                                }, {
                                    field: "category_name",
                                    title: __("分类名称"),
                                    classes: "",
                                    align: "center",
                                    visible: true
                                }];
                            var opt = {url : SYS.CONFIG.index_url + '?ctl=Base_ProductCategory&met=lists&typ=json'};
                            break;
                        case 1002:
                            var $col_model = [{
                                checkbox: true,
                                class:'',
                                width:60,      
                            },
                            {
                                field: "activity_id",
                                title: __("活动ID"),
                                classes: "",
                                align: "center",
                                visible: true
                            }, {
                                field: "activity_name",
                                title: __("活动名称"),
                                classes: "",
                                align: "center",
                                visible: true
                            }];
                            var opt = {url : SYS.CONFIG.index_url + '?ctl=Store_ActivityBase&met=lists&typ=json'};
                            break;
                        case 1003:
                            var $col_model = [{
                                    checkbox: true,
                                    class:'',
                                    width:60,  
                                  
                                },
                                {
                                    field: "store_id",
                                    title: __("店铺ID"),
                                    classes: "",
                                    align: "center",
                                    visible: true
                                }, {
                                    field: "store_name",
                                    title: __("店铺名称"),
                                    classes: "",
                                    align: "center",
                                    visible: true
                                }];
                            var opt = {url : SYS.CONFIG.index_url + '?ctl=Store_Base&met=lists&typ=json'};
                            break;
                        case 1004:
                            var $col_model = [{
                                checkbox: true,
                                class:'',
                                width:60,      
                            },
                            {
                                field: "brand_id",
                                title: __("品牌ID"),
                                classes: "",
                                align: "center",
                                visible: true
                            }, {
                                field: "brand_name",
                                title: __("品牌名称"),
                                classes: "",
                                align: "center",
                                visible: true
                            }];
                            var opt = {url : SYS.CONFIG.index_url + '?ctl=Base_ProductBrand&met=lists&typ=json'};
                            break;
                    }

                    console.log( e.target.value == 1003 );
                    $table.bootstrapTable('destroy');
                    initGrid($col_model, opt);
                }
            })
        }


        $('#page_filter').trigger('change');



        function initGrid( columns,option ){
            var Default = {
                url: '',
                columns:columns,
                classes:'table table-bordered table-hover table-condensed',
                sidePagination: 'server',
                method: 'get', //请求方法
                toolbar: undefined, //工具栏
                search: true, //是否启用快速搜索
                cache: false,
                pageNumber:1,
                pageSize: 10,
                pageList: [10, 20, 50, 'All'],
                pagination: true,
                clickToSelect: false, //是否启用点击选中
                singleSelect: false, //是否启用单选
                locale: 'zh-CN',
                escape: true, //是否对内容进行转义
                totalField: 'records',
                dataField: 'items',
                uniqueId:'id',
                idField:'id',
                showPaginationSwitch:false,
                showRefresh:false,
                showToggle:false,
                showFullscreen:false,
                showColumns:false,
                showToolbar:false,
                search:false,
                queryParamsType:'',
                queryParams: function(params) { 
                    return {
                        rows:params.pageSize,
                        page:params.pageNumber,
                        sidx:params.sortName,
                        sord:params.sortOrder
                    } 
                },
                responseHandler:function( res ){
                    return res.data;
                },
                onCheck:function( row,$element ){
                    var selections = $.map($table.bootstrapTable('getSelections'), function (row) {
                        return row.id
                    })
                    $('#filter_id').val(selections.join(','));
                },
                onUncheck:function( row,$element ){
                    var selections = $.map($table.bootstrapTable('getSelections'), function (row) {
                        return row.id
                    })
                    $('#filter_id').val(selections.join(','));
                },
                onCheckAll:function( row,$element ){
                    var selections = $.map($table.bootstrapTable('getSelections'), function (row) {
                        return row.id
                    })
                    $('#filter_id').val(selections.join(','));
                },
                onUncheckAll:function( row,$element ){
                    var selections = $.map($table.bootstrapTable('getSelections'), function (row) {
                        return row.id
                    })
                    $('#filter_id').val(selections.join(','));
                },
            };


            var option = $.extend(Default, option)

            $('#table2').bootstrapTable(option);
        }
    })
</script>