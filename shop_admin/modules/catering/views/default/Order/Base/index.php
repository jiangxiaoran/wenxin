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
                          <strong><?=__('订单管理')?></strong>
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
                                            <label class='form-label' name='<?=__('订单编号')?>' for='order_id'><?=__('订单编号')?>:</label>
                                            <input type='input' class='form-control input-text' name='order_id' placeholder='' autocomplete="off"  >
                                        </div>

                                        <div class='form-group'>
                                            <label class='form-label' for='store_name'><?=__('店铺名称')?>:</label>
                                            <input type='email' class='form-control input-text' name='store_name' placeholder='' autocomplete="off"  >
                                        </div>

                                        <div class='form-group '>
                                            <label class='form-label' for='order_status'><?=__('订单状态')?>:</label>
                                            <select class='selectpicker select-text' name="order_status" id="order_status">
                                                <option value='0' selected><?=__('全部状态')?></option>
                                                <option value='1'><?=__('待付款')?></option>
                                                <option value='2'><?=__('已付款')?></option>
                                                <option value='3'><?=__('已确认/待配送')?></option>
                                                <option value='4'><?=__('已配送/待收货')?></option>
                                                <option value='5'><?=__('已收货/已完成')?></option>
                                                <option value='6'><?=__('已取消')?></option>
                                            </select>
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
<script src='<?=$this->js('bootstrap-select', true)?>'></script>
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

                //转单
                $grid.on('click', '.operating .btn-order-transfer', function(e) {
                    e.preventDefault();
                    var id = $(this).parent().data('id');
                    t.transfer( id );
                });

                return this;
            },
            operFormatter:function (val, row, index) {
                var html_con = '<div class="operating" data-id="' + row.id + '"  data-order_id="'+row.order_id+'" ><a href="javascript:;" class="btn-order-detail" data-toggle="tooltip" title="' + __('详情') + '" data-original-title="' + __('查看订单详情') + '">' + __('详情') + '</a>';
                if(row.runner_state_id == 2 || row.runner_state_id == 3){
                    html_con += '<a href="javascript:;" class="btn-order-transfer" data-toggle="tooltip" title="' + __('转单') + '" data-original-title="' + __('转单') + '">' + __('转单') + '</a>';
                }
                html_con += '</div>';
                return html_con;
            },
            transfer:function (order_id) {
                var data = {
                    order_id:order_id,
                    method:'transfer',
                    callback:function () {
                        $handle.refreshGrid();
                    }

                }
                $.dialog({
                    title: "派单",
                    content: 'url:' + SYS.CONFIG.index_url + '?mdu=catering&ctl=Rider_Info&met=select&typ=e',
                    data: data,
                    width: 700,
                    height: 600,
                    max: false,
                    min: false,
                    cache: false,
                    lock: true
                });
            },
        });


        var $col_model = [
            {
                field: 'order_id',
                title: __('订单Id'),
                align: 'left',
                visible:true
            },{
                field: 'buyer_name',
                title: __('买家名称'),
                align: 'center',
                visible:true
            },{
                field: 'store_name',
                title: __('店铺名称'),
                align: 'center',
                visible:true
            },{
                field: 'order_payment_amount',
                title: __('订单金额'),
                align: 'center',
                visible:true
            },{
                field: 'order_status',
                title: __('订单状态'),
                align: 'center',
                visible:true,
                formatter: function(val, row, index) {
                    var r = {
                        '1': __('待付款'),
                        '2': __('已付款/待接单'),
                        '3': __('已确认/待配送'),
                        '4': __('已配送/待收货'),
                        '5': __('已收货/已完成'),
                        '6': __('已取消')
                    };
                    return r[val];
                }
            },{
                field: 'order_time',
                title: __('下单时间'),
                align: 'center',
                visible:true
            },{
                field: 'payment_time',
                title: __('付款时间'),
                align: 'center',
                visible:true
            },{
                field: 'rider_name',
                title: __('骑手'),
                align: 'center',
                visible:true
            },{
                field: 'runner_state_id',
                title: __('配送状态'),
                align: 'center',
                visible:true,
                formatter:function (val,row,index) {
                    var r = {
                        '1': __('待接单'),
                        '2': __('已接单/赶往商家'),
                        '3': __('已到店/等待取餐'),
                        '4': __('已取餐/配送中'),
                        '5': __('已送达')
                    };
                    return r[val];
                }
            },{
                field: 'operate',
                title: __('操作'),
                align: 'center',
                formatter:$handle.operFormatter,
                width: 100,
                sortable:false,
                order:'asc',
                visible:true
            }];


        $handle.init($grid, $form, 'order_id', 'Order_Base', 'catering');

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

