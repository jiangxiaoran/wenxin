<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-4">

                    <ol class="breadcrumb">
                        <li>
                            <a href="javascript:;"><?=__('外卖')?></a>
                        </li>
                        <li>
                            <strong><?=__('骑手管理')?></strong>
                        </li>
                        <li>
                            <strong><?=__('骑手订单')?></strong>
                        </li>
                    </ol>
                </div>
                <div class="col-sm-8">
                    <div class="title-action pull-right">

                    </div>
                </div>
            </div>

        </section>

        <div class="content-wrap">
            <div class="panel panel-default panel-intro pt-0">
                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab-all-content" >
                            <form class="form-inline title-form">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label" for="order_id"><?=__('订单编号')?>:</label>
                                            <input type="text" class="form-control input-text" name="order_id" placeholder="" autocomplete="off"  >
                                        </div>

                                        <div class="btn-group form-group-xy">
                                            <a class="btn btn-default btn-primary btn-defined" id="btn-search"><?=__('查询')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-refresh" ><?=__('刷新')?></a>
                                        </div>
                                    </div>
                                </div>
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
            imageFormatter:function(val, row, index) {
                if(val){
                    return '<img src="' + val + '"  style="width:35px;" />';
                }else{
                    return '';
                }
            },
            initEvent: function() {
                var t = this;
                return this;
            },
            initGridEvent:function(){
                var e = this.$grid,
                    t = this;
                //查看详情
                $grid.on('click', '.operating .btn-order-detail', function(e) {
                    e.preventDefault();
                    var obj = $(this);
                    var id = obj.parent().data('id');
                    var title = __('订单详情');
                    var url = SYS.CONFIG.index_url + '?mdu=catering&ctl=Order_Base&met=detail&order_id=' + id;
                    parent.tab.addTabItem({
                        tabid: 'Catering_Order_Base-detail',
                        text : title,
                        url  : url
                    });
                });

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
            }
        });

        var $col_model = [
            {
                field: 'order_id',
                title: __('订单编号'),
                align: 'left',
                sortable:false,
                order:'asc',
                visible:true
            },{
                field: 'store_name',
                title: __('商家'),
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },{
                field: 'buyer_name',
                title: __('买家'),
                align: 'center',
                visible:true
            },
            {
                field: "user_account",
                title: __("骑手"),
                align: "center",
                sortable:false,
                order:'asc',
                visible:true
            },
            {
                field: "rider_type",
                title: __("状态"),
                align: "center",
                sortable:false,
                order:'asc',
                visible:true,
                formatter:function( val, row, index ){
                    var r = {
                        "0" : "等待接单",
                        "1" : "已接单",
                        "2" : "已到店",
                        "3" : "已取货",
                        "4" : "已完成",
                        "5" : "已取消"
                    }
                    return r[val];
                }
            },
            {
                field: "rider_add_time",
                title: __("添加时间"),
                align: "center",
                sortable:false,
                order:'asc',
                visible:true
            },
            {
                field: 'operate',
                title: __('操作'),
                align: 'center',
                formatter:function( val, row, index ){
                    var html_con = '<div class="operating" data-id="' + row.order_id + '"  data-order_id="'+row.order_id+'" ><a href="javascript:;"" class="btn-order-detail" data-toggle="tooltip" title="' + __('订单详情') + '" data-original-title="' + __('查看订单详情') + '">' + __('订单详情') + '</a></div>';
                    return html_con;
                },
                width: 100,
                sortable:false,
                order:'asc',
                visible:true
            }
        ];
        $handle.init($grid, $form, 'order_id', 'Rider_Order', 'catering');
        var $opt = {};
        $handle.initEvent().initDom().initGrid($col_model, $opt).initGridEvent();

    });
</script>
