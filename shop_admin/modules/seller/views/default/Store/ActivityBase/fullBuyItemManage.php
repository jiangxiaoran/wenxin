<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
         <div class='content-wrap'>
            <div class="view-full pt-5">

                <div class="row form-inline">
                    <div class="col-sm-12">
                        <div class="btn-group  pull-right" id="toolbar">
                            <button type="button" class="btn btn-default" id="btn-chooser-item"><?=__('新增')?></button>
                            <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa-refresh"></i> <?=__('刷新')?></a>
<!--                            <a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a>-->
                        </div>
                    </div>
                </div>


                <div class="row">
                    <table id="grid_full_buy_item" class="text-nowrap"></table>
                </div>
            </div>
            
        </div>

    </div>
</div>


<!-- <script src="<?=$this->js('modules/seller/store_activity_full_buy_item')?>"></script> -->

<script type="text/javascript">
    
function init_grid_buy_item()
{
    var $grid = $("#grid_full_buy_item");
    var $form = $("#manage-form");
    var t = Public.urlParam();
    var defaultPage = Public.getDefaultPage();

    if ($grid.length > 0)
    {
        var $handle_item = $.extend(handle, {
            operFormatter : function (val, row, index)
            {
                var html_con = '<div class="operating" data-id="' + row.item_id + '"><a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a></div>';

                return html_con;
            },

            initEvent: function() {

                $('#btn-chooser-item').on('click', function (e)
                {
                    e.preventDefault();

                    function filterProductItem(e, t, i) {
                        $.dialog({
                            width: 775,
                            height: 500,
                            title: '选择商品',
                            content: "url:" + SYS.CONFIG.index_url + '?ctl=Store_ActivityBase&met=productItem&mdu=' + i,
                            data: {
                                selectList: t,
                                isFilter: !0,
                                isDelete: 2
                            },
                            ok: function() {
                                if (e && 'function' == typeof e) {
                                    var t = this.content,
                                        i = t.handle.getIdSelections();
                                    e(i);
                                }
                            },
                            cancel: function() {
                                return !0;
                            }
                        });
                    }

                    filterProductItem(function (ids, obj)
                    {
                        var item_id = ids;

                        Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBuyItem&met=addItem&typ=json', {activity_id:t['activity_id'], item_id: item_id}, function (data)
                        {
                            if (data && data.status == 200)
                            {
                                if(data.msg != 'success')parent.Public.tips({content: data.msg});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: __('添加失败！') + data.msg});
                            }

                            $('#btn-refresh').click();

                            window.parent.frames[1].$('#btn-refresh').click();


                        });

                    }, [], 'seller')

                });

                $('#btn-refresh').click(function( e ){
                    e.preventDefault();
                    $handle_item.refreshGrid({});
                })

                return this;
            },

            del: function (row_ids)
            {
                var $handle = this;
                $.dialog.confirm(__('删除的将不能恢复，请确认是否删除？'), function ()
                {
                    var send_data =  {}
                    send_data[$handle.$priKey] = row_ids;
                    send_data.activity_id= t['activity_id'];

                    Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBuyItem&met=removeItem&typ=json', send_data, function (data)
                    {
                        if (data && data.status == 200)
                        {
                            var id_arr = data.data[$handle.$priKey] || [];

                            if (row_ids.split(',').length === id_arr.length)
                            {
                                parent.Public.tips({content: sprintf(__('成功删除 %d 个！'), id_arr.length)});
                            }
                            else
                            {
                                parent.Public.tips({type: 2, content: data.data.msg});
                            }

                            for (var i = 0, len = id_arr.length; i < len; i++)
                            {
                                $handle.$grid.jqGrid('setSelection', id_arr[i]);
                                $handle.$grid.jqGrid('delRowData', id_arr[i]);
                            }

                            $('#btn-refresh').click();

                            window.parent.frames[1].$('#btn-refresh').click();
                        }
                        else
                        {
                            parent.Public.tips({type: 1, content: __('删除失败！') + data.msg});
                        }
                    });
                });
            },



        });

        $handle_item.init($('#grid_full_buy_item'), $form, 'item_id','Store_ActivityBuyItem', 'seller');

        $handle_item.$url = {

            lists:  $handle_item.ctl + '&met=listItem&typ=json',

        };

        var w = $('.form-section.col-sm-12').width();


        var activity_id = t['activity_id'];

        if ($grid.length > 0) {

            if (frameElement && frameElement.api) {
                //var curRow, curCol, curArrears;
                var api = frameElement.api;


                var t = Public.urlParam();


                var $col_item_model = [{
                    field: "item_id",
                    title: "商品编码",
                    classes: "",
                    align: "center",
                    visible: true,
                    editable: true

                }, {
                    field: "product_item_name",
                    title: "商品名称",
                    classes: "",
                    align: "center",
                    visible: true,
                    formatter:function( val,row,index ){
                        return '<div class="ellipsis">' + val + '</div>';
                    }
                }, {
                    field: "item_unit_price",
                    title: "价格",
                    cellEdit: false,
                    classes: "",
                    align: "center",
                    visible: true
                }, {
                    field: "product_image",
                    title: "商品图片",
                    cellEdit: false,
                    classes: "",
                    align: "center",
                    visible: true,
                    formatter: $handle_item.imageFormatter

                },{
                    field: "operate",
                    title: "操作",
                    align: "center",
                    visible: true,
                    formatter: $handle_item.operFormatter
                }];

                $opt = {
                    queryParams: function(params) { 
                        return {
                            rows:params.pageSize,
                            page:params.pageNumber,
                            sidx:params.sortName,
                            sord:params.sortOrder,
                            activity_id:t['activity_id']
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
    setTimeout(init_grid_buy_item, 400);

    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        $handle.initPopBtns(api, {
            fields: {},
        });
    }
});
</script>