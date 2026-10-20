
function init_grid_buy_item()
{
    var $grid = $("#grid_point_shopping_item");
    var $form = $("#manage-form");
    var t = Public.urlParam();
    var defaultPage = Public.getDefaultPage();


    if ($grid.length > 0)
    {
        var $handle_item = $.extend(handle, {
            operFormatter : function (val, row, index)
            {
                var html_con = '<div class="operating" data-id="' + row.item_id + '"><a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>';

                return html_con;
            },

            initEvent: function() {

                $('#btn-chooser-item').on('click', function (e)
                {
                    e.preventDefault();

                    filterProductItem(function (ids, obj)
                    {

                        var item_id = [];

                        for(var i=0; i<ids.length; i++)
                        {
                            var item = obj[ids[i]];

                            item_id.push(ids[i]);
                            console.log(ids[i]);

                            var su = $grid.jqGrid('addRowData', ids[i], item);

                            if (su)
                            {
                                $(this).parents('td').removeAttr('class');
                                $(this).parents('tr').removeClass('selected-row ui-state-hover');
                                $grid.jqGrid('resetSelection');
                                $handle._self.newId--;
                            }

                        }


                        Public.ajaxPost($handle.$url.add, {activity_id:t['activity_id'], item_id: item_id, action:'point_shopping'}, function (data)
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
            },

            del: function (row_ids)
            {
                var $handle = this;
                $.dialog.confirm(__('删除的将不能恢复，请确认是否删除？'), function ()
                {
                    var send_data =  {}
                    send_data[$handle.$priKey] = row_ids;
                    send_data.activity_id= t['activity_id'];
                    send_data.action = 'point_shopping';

                    Public.ajaxPost($handle.$url.remove, send_data, function (data)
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

        $handle_item.init($('#grid_point_shopping_item'), $form, 'item_id','Store_ActivityBuyItem', 'seller');

        var w = $('.form-section.col-sm-12').width();


        var activity_id = t['activity_id'];

        if ($grid.length > 0) {

            if (frameElement && frameElement.api) {
                //var curRow, curCol, curArrears;
                var api = frameElement.api;


                var t = Public.urlParam();


                var $col_item_model = [{
                    field: "operate",
                    title: __("操作"),
                    align: "center",
                    visible: true,
                    formatter: $handle_item.operFormatter
                }, {
                    field: "item_id",
                    title: __("商品编码"),
                    classes: "",
                    align: "center",
                    visible: true,
                    editable: true

                }, {
                    field: "product_name",
                    title: __("商品名称"),
                    classes: "",
                    align: "center",
                    visible: true
                }, {
                    field: "item_unit_price",
                    title: __("商品价格"),
                    classes: "",
                    align: "center",
                    visible: true
                }, {
                    field: "activity_points_num",
                    title: __("需要积分数"),
                    cellEdit: true,
                    classes: "",
                    align: "center",
                    visible: true,
                    editable: true
                }, {
                    field: "activity_level_limits",
                    title: __("会员等级限制"),
                    cellEdit: true,
                    classes: "",
                    align: "center",
                    visible: true,
                    editable: true
                },{
                    field: "activity_points_product_num",
                    title: __("活动商品剩余数量"),
                    cellEdit: true,
                    classes: "",
                    align: "center",
                    visible: true,
                    editable: true
                }, {
                    field: "product_image",
                    title: __("商品图片"),
                    cellEdit: true,
                    classes: "",
                    align: "center",
                    visible: true,
                    formatter: $handle_item.imageOperFatter

                },];

                $opt = {

                    postData: {activity_id: t['activity_id']},
                    colModel: $col_item_model,
                    cellEdit: true,
                    cellsubmit : 'remote',
                    cellurl : SYS.CONFIG.index_url+'?mdu=seller&ctl=Store_ActivityBuyItem&met=editPointShoppingCell&typ=json&activity_id='+t['activity_id'],

                };

            }

            $handle_item.initDom().initGrid($col_item_model, $opt).initGridEvent();

        }
    }
}
$(function() {

    setTimeout(init_grid_buy_item, 400);
});
