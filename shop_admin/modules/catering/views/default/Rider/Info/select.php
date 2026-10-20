<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<style>
    .bootstrap-table .fixed-table-container .table thead th .both {
        background-position: 80% 50%;
    }
</style>
<div class="page-container">
    <div class="main-content">
        <div class="content-wrap">
            <div class="panel panel-default panel-intro pt-0">
                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab-all-content" >
                            <form class="form-inline title-form" style="display: flex;align-items: center">
                                <input type="text" class="form-control input-text" name="user_id" oninput="value=value.replace(/[^\d]/g,'')" placeholder="骑手ID" autocomplete="off"  >
                                <a class="btn btn-default btn-primary btn-defined" id="btn-search"><?=__('查询')?></a>
                                <a class="btn btn-default btn-defined" id="btn-refresh" ><?=__('刷新')?></a>
                            </form>
                        </div>

                        <div class="tab-pane active" style="display: block !important;">
                            <table id="table" class="text-nowrap"></table>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
<script>
    $(function() {
        var $grid = $("#table");
        var $form = $("#manage-form");
        var $handle = $.extend(handle, {
            initGridEvent:function(){
                var e = this.$grid,
                    t = this;
                //刷新
                $('#btn-refresh').click(function( e ){
                    e.preventDefault();
                    t.refreshGrid({});
                });
                //搜索
                $('#btn-search').click(function( e ){
                    e.preventDefault();
                    var form = $(this).parents('form');
                    var queryConditions = form.serializeJSON();
                    var param = {query:queryConditions};
                    t.refreshGrid(param);
                });
                return this;
            },
            initPopBtns:function (api) {
                var btn = [__("确定"), __("取消")];
                api.button({
                    id: "confirm", name: btn[0], focus: !0, callback: function ()
                    {
                        var userIds = $handle.getIdSelections();
                        if(userIds.length == 0){
                             parent.parent.Public.tips({type: 1,content: __("请选择骑手！")});
                             return false;
                        } else {
                            var userId = userIds[0];
                            $handle.postData(frameElement.api.data.order_id,userId,frameElement.api.data.method);
                        }
                    }
                }, {id: "cancel", name: btn[1]})
            },
            postData:function (orderId,userId,method) {
                $.ajax({
                    url:SYS.CONFIG.index_url + "?mdu=catering&ctl=Order_Base&met=" + method + "&typ=json",
                    data:{order_id:orderId,user_id:userId},
                    dataType: "json",
                    contentType: "application/json; charset=utf-8",
                    async:false,
                    success:function (resp) {
                        if (200 == resp.status)
                        {
                            parent.parent.Public.tips({content: __("审核成功！")});
                            callback && "function" == typeof callback && callback()
                        }
                        else
                        {
                            parent.parent.Public.tips({type: 1, content: __("操作失败！") + resp.msg})
                        }
                    }
                })
            }
        });
        var $col_model = [
            {
                checkbox: true,
                class:'',
                width:60,
            },
            {
                field: 'user_id',
                title: __('骑手id'),
                align: 'left',
                sortable:false,
                order:'asc',
                visible:true
            },{
                field: 'user_account',
                title: __('骑手名'),
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },
            {
                field: "rider_evaluation",
                title: __("骑手评分"),
                align: "center",
                sortable:true,
                order:'asc',
                visible:true
            },
            {
                field: "dist",
                title: __("骑手距离"),
                align: "center",
                sortable:true,
                order:'asc',
                visible:true,
                formatter:function (val,row,index) {
                    return val + 'm'
                }
            },
            {
                field: "rider_punctuality",
                title: __("骑手准时率"),
                align: "center",
                sortable:true,
                order:'asc',
                visible:true
            },
            {
                field: "order_nums",
                title: __("正在配送单量"),
                align: "center",
                sortable:true,
                order:'asc',
                visible:true
            }
        ];
        var orderId = frameElement.api.data.order_id;
        var callback = frameElement.api.data.callback;
        var $opt = {singleSelect:true};
        $handle.init($grid, $form, 'user_id', 'Rider_Info', 'catering');
        $handle.$url.lists = SYS.CONFIG.index_url + '?mdu=catering&ctl=Rider_Info&met=select&typ=json&order_id=' + orderId;
        $handle.initEvent().initDom().initGrid($col_model, $opt).initGridEvent();
        $handle.initPopBtns(frameElement.api);
    });
</script>
