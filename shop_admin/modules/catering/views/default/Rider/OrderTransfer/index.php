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
            }
        });
        var $col_model = [
        {
            field: 'order_id',
            title: __('订单Id'),
            align: 'left',
            visible:true
        },{
            field: 'rider_name',
            title: __('原骑手名称'),
            align: 'center',
            visible:true
        },{
              field: 'to_rider_name',
              title: __('现骑手名称'),
              align: 'center',
              visible:true
        },{
            field: 'transfer_reason',
            title: __('转单原因'),
            align: 'center',
            visible:true
        },{
            field: 'transfer_time',
            title: __('添加时间'),
            align: 'center',
            visible:true
        }];
        $handle.init($grid, $form, 'id', 'Rider_OrderTransfer', 'catering');
        var $opt = {};
        $handle.initEvent().initDom().initGrid($col_model, $opt).initGridEvent();

    });
</script>
