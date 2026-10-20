<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<div class="page-container">
    <div class="main-content">
        <div class="content-wrap">
            <div class="panel panel-default panel-intro pt-0">
                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab-all-content" >
                            <form class="form-inline title-form">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label" for="user_id"><?=__('用户ID')?>:</label>
                                            <input type="text" class="form-control input-text" name="user_id" oninput="value=value.replace(/[^\d]/g,'')" placeholder="" autocomplete="off"  >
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
                title: __('用户id'),
                align: 'left',
                sortable:false,
                order:'asc',
                visible:true
            },{
                field: 'user_account',
                title: __('用户名'),
                align: 'center',
                sortable:false,
                order:'asc',
                visible:true
            },
            {
                field: "rider_evaluation",
                title: __("骑手评分"),
                align: "center",
                sortable:false,
                order:'asc',
                visible:true
            },
            {
                field: "rider_dist",
                title: __("骑手距离"),
                align: "center",
                sortable:false,
                order:'asc',
                visible:true
            },
            {
                field: "rider_punctuality",
                title: __("骑手准时率"),
                align: "center",
                sortable:false,
                order:'asc',
                visible:true
            }
        ];
        $handle.init($grid, $form, 'user_id', 'Rider_Info', 'catering');
        var $opt = {};
        $handle.initEvent().initDom().initGrid($col_model, $opt).initGridEvent();

    });
</script>
