<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>
<style>
    .dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
        background-color: #F4F6FF !important;
        color: #000;
    }

    .third-item{
        margin-top: 5px;
    }
    .third-item .item-i{
        font-size: 9px;
    }

</style>
<div class='page-container'>
    <div class='main-content'>
        <section class='content-header'>
            <div class='row'>
                <div class='col-sm-8'>

                    <ol class='breadcrumb'>
                        <li>
                            <a href='javascript:;'><?=__('营销')?></a>
                        </li>
                        <li>
                            <strong><?=__('购买历史')?></strong>
                        </li>
                    </ol>
                </div>
                <div class='col-sm-4'>
                    <div class='title-action pull-right'>

                    </div>
                </div>
               
            </div>

        </section>


        <div class='content-wrap'>
            <div class='panel panel-default panel-intro'>

                <div class='panel-body pt-0'>
                    <div class='tab-content'>
                        <div class='tab-pane active'>
                            <form class='form-inline title-form'>

                                <div class='row'>
                                    <div class='col-sm-12'>

                                   

                                    </div>
                                </div>


                            </form>
                        </div>


                        <div class='tab-pane active' style='display: block !important;'>
                            <table id='grid_full_buy_item' class="text-nowrap"></table>
                        </div>
                    </div>

                </div>


            </div>
        </div>

    </div>
</div>

<script src='<?=$this->js('bootstrap-select', true)?>'></script>
<script type="text/javascript">
function init_grid_buy_item()
{
    var $grid = $("#grid_full_buy_item");
    var $form = $("#manage-form");
    var t = Public.urlParam();
    var defaultPage = Public.getDefaultPage();

    if ($grid.length > 0)
    {
        console.log(t);
        var $handle_item = $.extend(handle, {
            operFormatter : function (val, row, index)
            {
                var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="btn-set" data-toggle="tooltip" title="设置" data-original-title="设置">设置</a><input type="hidden" class="activity_id" value="' + row.id + '" ></div>';

                return html_con;
            },
            operate: function(oper, row_id,e) {
                var url = SYS.CONFIG.index_url + '?ctl=Plus_Base&met=manage&typ=e';

                if(oper == 'set'){
                    var title = sprintf(__('产品设置'), row_id);
                    var data = {
                        oper: oper,
                        rowId: row_id,
                        rowData:  this.getRowData(row_id),
                        callback: this.callbackAccess
                    };
                    var met = 'setPriceManage&id=' + row_id;
                    url = SYS.CONFIG.index_url + '?ctl=Plus_Base&met=' + met + '&typ=e';

                }
                
                var w = this.$w;
                var h = this.$h;
                data.dialogData = this.$dialogData;

                if ($(e.target).data('title'))
                {
                  title = $(e.target).data('title');
                }

                if ($(e.target).data('w'))
                {
                  w = $(e.target).data('w');
                }

                if ($(e.target).data('h'))
                {
                  h = $(e.target).data('h');
                }

                $.dialog({
                    title: title,
                    content: 'url:' + url,
                    data: data,
                    width: w,
                    height: h,
                    max: false,
                    min: false,
                    cache: false,
                    lock: true
                });
            },

            initEvent: function() {

                $('#btn-refresh').click(function( e ){
                    e.preventDefault();
                    $handle_item.refreshGrid({});
                })
                return this;
            },
            initGridEvent:function(){
             

                // 设置: 对产品做一些设置操作
                $grid.on('click', '.operating .btn-set', function(e) {
                    e.preventDefault();

                    var id = $(this).parent().data('id');
                    handle.operate('set', id, e);
                });

             
                return this;
            },
           



        });

        $handle_item.init($('#grid_full_buy_item'), $form, 'id','Plus_Product', '');

        $handle_item.$url = {

            lists:  $handle_item.ctl + '&met=plusHistoryList&typ=json',

        };

        var w = $('.form-section.col-sm-12').width();


        var id = t['id'];

        if ($grid.length > 0) {

            if (frameElement && frameElement.api) {
                //var curRow, curCol, curArrears;
                var api = frameElement.api;


                var t = Public.urlParam();


                var $col_item_model = [{
                field: "card_name",
                title: __("商品名称"),
                classes: "",
                align: "center",
                width: 200,
                visible: true
            },{
                field: "pay_time",
                title: __("支付时间"),
                classes: "",
                align: "center",
                width: 200,
                visible: true
            }];

                $opt = {
                    queryParams: function(params) { 
                        return {
                            rows:params.pageSize,
                            page:params.pageNumber,
                            sidx:params.sortName,
                            sord:params.sortOrder,
                            id:t['id']
                        } 
                    },
                    colModel: $col_item_model,
                    toolbar:'#toolbar',
                    toolbarAlign:'right'
                };

            }

            $handle_item.initDom().initEvent().initGrid($col_item_model, $opt).initGridEvent();

        }
    }
}
$(function() {

    init_grid_buy_item();
});
</script>

