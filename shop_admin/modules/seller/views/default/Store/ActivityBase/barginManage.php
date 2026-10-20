
<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
         <div class='content-wrap'>
            <div class="view-full pt-5">
                <div class="row">
                    <div class="btn-group  pull-right" id="toolbar">
                        <button type="button" class="btn btn-default btn-single" id="btn-chooser-item"><i class="fa-plus-circle"></i><?=__('新增')?></button>
                        <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa-refresh"></i> <?=__('刷新')?></a>
                    </div>
                    <table id="grid_bargin_manage" class="text-nowrap"></table>
                </div>
            </div>

        </div>

    </div>
</div>

<!-- <script src="<?=$this->js('modules/seller/store_activity_bargin_manage')?>"></script> -->
<script type="text/javascript">

function init_grid_buy_item()
{
    var $grid = $("#grid_bargin_manage");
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

            initGridEvent: function() {
                var $handle = this;
                var $grid = this.$grid;
                $grid.on('click', '.operating .btn-delone', function(e) {
                    e.preventDefault();
                    var i = $(this).parent().data('id');
                    $handle.del(i + '',e);
                });

                $(document).on('click','#btn-chooser-item',function( e ){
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
                                        o = t.handle.getSelectionsData(),
                                        i = t.handle.getIdSelections();


                                    e(i,o);
                                }
                            },
                            cancel: function() {
                                return !0;
                            }
                        });
                    }

                    filterProductItem(function (ids, obj)
                    {

                        var item_id = [];

                        for(var i=0; i<ids.length; i++)
                        {
                            var item = obj[ids[i]];

                            item_id.push(ids[i]);

                            //var su = $grid.jqGrid('addRowData', ids[i], item);

                        }


                        Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBuyItem&met=addItem&typ=json', {activity_id:t['activity_id'],item_id: item_id}, function (data)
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

        $handle_item.init($('#grid_bargin_manage'), $form, 'item_id','Store_ActivityBuyItem', 'seller');

        var w = $('.form-group flex-row.col-sm-12').width();


        var activity_id = t['activity_id'];



        if ($grid.length > 0) {

            if (frameElement && frameElement.api) {
                //var curRow, curCol, curArrears;
                var api = frameElement.api;


                var t = Public.urlParam();
                //grid bill item


                var $col_item_model = [{
                    field: "item_id",
                    title: "商品编码",
                    classes: "",
                    align: "center",
                    visible: true,
                    editable: true

                }, {
                    field: "product_name",
                    title: "商品名称",
                    classes: "",
                    align: "center",
                    visible: true,
                    formatter:function( val,row,index ){
                        return '<div class="ellipsis">' + val + '</div>'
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
                    toolbar:'#toolbar',
                    toolbarAlign:'right',
                    pagination:false,
                    queryParams: {activity_id: t['activity_id'], action:t['action']},
                    colModel: $col_item_model,

                };

            }

            $handle_item.initDom().initEvent().initGrid($col_item_model, $opt).initGridEvent();

        }
    }
}
$(function() {

    setTimeout(init_grid_buy_item, 400);
});
</script>