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
                var html_con = '<div class="operating" data-id="' + row.activity_id + '"><a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a><input type="hidden" class="activity_id" value="' + row.activity_id + '" ></div>';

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
                            title: '选择红包',
                            content: "url:" + SYS.CONFIG.index_url + '?ctl=Store_ActivityBase&met=packageItem' ,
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
                        var redenvelopes_id = ids;

                        console.log(redenvelopes_id);

                        Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=&ctl=Store_ActivityRedenvelopes&met=addRedenvelopes&typ=json', {package_id:t['package_id'], redenvelopes_id: redenvelopes_id}, function (data)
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
                var redenvelopes_id=$(".activity_id").val();
                var $handle = this;
                $.dialog.confirm(__('删除的将不能恢复，请确认是否删除？'), function ()
                {
                    var send_data =  {}
                    send_data[$handle.$priKey] = row_ids;
                    send_data.package_id= t['package_id'];
                    send_data.redenvelopes_id= redenvelopes_id;
                    Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=&ctl=Store_ActivityRedenvelopes&met=removeRedenvelopes&typ=json', send_data, function (data)
                    {
                        if (data && data.status == 200)
                        {
                            if(data.msg != 'success')parent.Public.tips({content: data.msg});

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

        $handle_item.init($('#grid_full_buy_item'), $form, 'package_id','Store_ActivityPackage', '');

        $handle_item.$url = {

            lists:  $handle_item.ctl + '&met=listItem&typ=json&package_id='+t['package_id'],

        };

        var w = $('.form-section.col-sm-12').width();


        var package_id = t['package_id'];

        if ($grid.length > 0) {

            if (frameElement && frameElement.api) {
                //var curRow, curCol, curArrears;
                var api = frameElement.api;


                var t = Public.urlParam();


                var $col_item_model = [{
                  field: "activity_title",
            title: __("红包名称"),
            classes: "",
            align: "center",
            width: 200,
            visible: true

                }, {
            field: "activity_rule.voucher_image",
            title: __("红包图标"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
               formatter: function(val, row, index)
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
            }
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
});
</script>