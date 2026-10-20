<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>
<style>
    .dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
        background-color: #F4F6FF !important;
        color: #000;
    }

</style>
<div class='page-container'>
    <div class='main-content'>
        <section class='content-header'>
            <div class='row'>
                <div class='col-sm-8'>

                    <ol class='breadcrumb'>
                        <li>
                            <a href='javascript:;'><?=__('交易')?></a>
                        </li>
                        <li>
                            <strong><?=__('退单管理')?></strong>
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
                        <div class='tab-pane active' id="order-content" >
                            <form class='form-inline title-form' style="margin-top: 10px">
                                <input type="hidden" name="act_order_state_id"  value=""  id="act_order_state_id">
                                <div class='row'>
                                    <div class='col-sm-12'>
                                        <div class='form-group'>
                                            <label class='form-label' name='<?=__('退单编号')?>' for='order_id'><?=__('退单编号')?>:</label>
                                            <input type='input' class='form-control input-text' name='order_id' placeholder='' autocomplete="off"  >
                                        </div>


                                        <div class='form-group'>
                                            <label class='form-label' name='<?=__('订单编号')?>' for='order_id'><?=__('订单编号')?>:</label>
                                            <input type='input' class='form-control input-text' name='order_id' placeholder='' autocomplete="off"  >
                                        </div>

                                        <div class='form-group'>
                                            <label class='form-label' for='store_name'><?=__('店铺名称')?>:</label>
                                            <input type='email' class='form-control input-text' name='store_name' placeholder='' autocomplete="off"  >
                                        </div>

                                        <div class='btn-group'>
                                            <a class='btn btn-default btn-primary btn-defined' id='btn-search'><?=__('查询')?></a>

                                        </div>

                                    </div>
                                </div>

                            </form>
                        </div>

                        <div class='tab-pane active' style='display: block !important;'>
                            <table id='table' class="text-nowrap"></table>
                        </div>

                    </div>

                </div>


            </div>
        </div>

    </div>
</div>


<script>
    $(function() {
        var $grid = $('#table');
        var $form = $('#manage-form');

        var $query = Public.urlParam();

        var $handle = $.extend(handle, {
            initGridEvent: function() {
                var e = this.$grid,
                    t = this;

                //查看详情
                $grid.on('click', '.operating .btn-return-detail', function(e) {
                    e.preventDefault();
                    var obj = $(this);
                    var id = obj.parent().data('id');
                    var title = __('退单详情');
                    var url = SYS.CONFIG.index_url + '?mdu=catering&ctl=Order_Return&met=detail&return_id=' + id;
                    parent.tab.addTabItem({
                        tabid: 'Catering_Order_Return-detail',
                        text : title,
                        url  : url
                    });
                });

                return this;
            },
        });

        var $col_model = [
            {
                field: 'return_id',
                title: __('退单Id'),
                align: 'left',
                visible:true
            },
            {
                field: 'order_id',
                title: __('订单Id'),
                align: 'left',
                visible:true
            },{
                field: 'store_name',
                title: __('店铺名称'),
                align: 'center',
                visible:true
            },{
                field: 'return_refund_amount',
                title: __('退单金额'),
                align: 'center',
                visible:true
            },{
                field: 'return_state_id',
                title: __('退单状态'),
                align: 'center',
                visible:true,
                formatter: function(val, row, index) {
                    console.log(val);
                    var r = {
                        '1': __('等待商家确定'),
                        '2': __('商家已确定'),
                        '3': __('已完成退款'),
                        '4': __('退款完成'),
                        '5': __('商家拒绝'),
                        '6': __('用户取消')
                    };
                    return r[val];
                }
            },{
                field: 'return_add_time',
                title: __('退单时间'),
                align: 'center',
                visible:true
            },{
                field: 'operate',
                title: __('操作'),
                align: 'center',
                formatter:function( val, row, index ){
                    var html_con = '<div class="operating" data-id="' + row.id + '"  data-order_id="'+row.order_id+'" ><a href="javascript:;"" class="btn-return-detail" data-toggle="tooltip" title="' + __('详情') + '" data-original-title="' + __('查看退单详情') + '">' + __('详情') + '</a></div>';
                    return html_con;
                },
                width: 100,
                sortable:false,
                order:'asc',
                visible:true
            }];

        $handle.init($grid, $form, 'return_id', 'Order_Return', 'catering');

        var $opt = {
            pageSize:10,
        };

        if ($grid.length > 0) {
            $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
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

