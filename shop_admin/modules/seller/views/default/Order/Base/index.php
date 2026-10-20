
<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>
<style>
        .dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
            background-color: #F4F6FF !important;
            color: #000;
        }
        .input-time {
            width: 175px !important;
        }
        .form-group-xy {
            margin-top:0;
            display: inline-block;
        }

        @media (min-width: 576px) {
            .form-group-xy {
                margin-top:10px;
                display: block !important;
            }
            .input-time {
                width: 175px !important;

            }
        }

        @media (min-width: 768px) {
            .form-group-xy {
                margin-top:10px;
                display: block !important;
            }
            .input-time {
                width: 175px !important;
            }
        }

        @media (min-width: 1024px) {
            .form-group-xy {
                margin-top :10px;
                display: inline-block !important;
            }
        }

        @media (min-width: 1399px) {
            .form-group-xy {
               margin-top:0;
               display: inline-block !important;
            }
        }
        .third-item{
           margin-top: 5px;
        }
         .third-item .item-i{
            font-size: 9px;
        }
</style>
<div class='page-container'>
     <div class='main-content'>
        <section class='content-header'>
            <div class='row'>
               <div class='col-sm-4'>
                  <ol class='breadcrumb'>
                      <li>
                          <a href='javascript:;'><?=__('订单')?></a>
                      </li>
                      <li>
                        <?php if( i('order_is_offline') ) { ?>
                            <strong>店内订单</strong>
                        <?php } else { ?>
                            <strong>在线订单</strong>
                        <?php } ?>
                      </li>
                  </ol>
              </div>
              <div class='col-sm-8'>
                    <div class='title-action pull-right'>
<!--                        <a class="btn" data-toggle="chat"><i class="fa-question"></i></a>-->
                    </div>
              </div>
            </div>
             
        </section>
        
        <div class="content-wrap">
            <div class="view-full">
                <div class="row form_bot">
                    <form class='form-inline title-form'>

                        <div class='row'>
                            <div class='col-sm-12'>
                                <div class='form-group'>
                                    <label class='form-label' name='订单编号' for='order_id'>订单编号:</label>
                                    <input type='input' class='form-control input-text' id="order_id" name='order_id' placeholder=''>
                                </div>

                                 <div class='form-group '>
                                    <label class='form-label' for='order_title'>订单标题:</label>
                                    <input type="text" id="order_title" name="order_title" id="order_title" class="form-control input-text" placeholder="订单标题"   autocomplete="off">
                                </div>

                                <div class='form-group '>
                                    <label class='form-label' for='payment_type_id'>支付方式:</label>
                                    <select class='selectpicker select-text' id="payment_type_id" name="payment_type_id">
                                        <option value='0' selected>全部</option>
                                        <option value='1032'>在线支付</option>
                                        <option value='1035'>线下支付</option>
                                        
                                    </select>
                                </div>
                                 

                                 

                            </div>
                        </div>

                        <div class='row form-inline' style='margin-top: 10px; '>
                            <div class='col-sm-12 '  >

                                <div class='form-group '>
                                    <label class='form-label' for='order_state_id'>订单状态:</label>
                                    <select class='selectpicker select-text' id="order_state_id" name="order_state_id">
                                        <option value='0' selected>全部状态</option>
                                        <option value='2010'>等待买家付款</option>
                                        <option value='2030'>等待卖家发货</option>
                                        <option value='2040'>等待买家确认收货</option>
                                        <option value='2060'>交易成功</option>
                                        <option value='2070'>交易关闭</option>
                                    </select>
                                </div>

                                <div class='form-group'>
                                    <label class='form-label' for='buyer_user_name'>用户名称:</label>
                                    <input type='email' class='form-control input-text' id="buyer_user_name" name='buyer_user_name' placeholder=''>
                                </div>

                               
                                <div class='form-group form-group-xy'>
                                    <label class='form-label'>时间筛选:</label>
                                    <input type='email' class='form-control input-time' id="start_datetime" name='start_datetime' placeholder='' style="margin-right: 0">
                                    <span class="wavy-line">~</span>
                                    <input type='email' class='form-control input-time' id="end_datetime" name='end_datetime' placeholder=''>
                                </div>
                               
                                <div class='form-group form-group-xy'>
                                    <a class="btn btn-default btn-primary btn-defined" data-id="btn-search"><?=__('查询')?></a>
                                    <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa-refresh"></i> <?=__('刷新')?></a>
                                    <a class="btn btn-default btn-primary btn-defined" id="btn-export"><?=__('导出')?></a>
                                    <a class="btn btn-default btn-primary btn-defined" id="btn-fahuo"><?=__('批量发货')?></a>
<!--                                    <a class='btn btn-default btn-defined' id='btn-charge-point' >--><?//=__('导出发货模板')?><!--</a>-->
                                    <!--<input id="file-upload" class="projectfile" type="file" name="filedata">-->
<!--                                    <a class='btn btn-default btn-defined' id='btn-btn-charge-point-push' >--><?//=__('导入物流数据')?><!--</a>-->
<!--                                -->
                                </div>
                            </div>
                        </div>

                    </form>
                </div>

                <div class="row">
                     <div class="btn-group  pull-right" id="toolbar">
                                
                        <?php
                        $show_out = true;
                        foreach ($data['sc_order_process'] as $order_process):?>
                            <?php if ($order_process == StateCode::ORDER_PROCESS_CHECK):?>
                                <a class="btn btn-default hide btn-single J_operate_btn" id="btn-order-review"><?=__('订单审核')?></a>
                            <?php elseif ($order_process == StateCode::ORDER_PROCESS_FINANCE_REVIEW):?>
                                <a class="btn btn-default hide btn-single J_operate_btn" id="btn-order-finance-review"><?=__('财务审核')?></a>
                            <?php elseif (($order_process == StateCode::ORDER_PROCESS_OUT || $order_process == StateCode::ORDER_PROCESS_SHIPPED) && $show_out):
                                $show_out = false;?>
                                <a class="btn btn-default hide btn-single J_operate_btn" id="btn-stock-out-review"><?=__('出库审核')?></a>
                            <?php elseif ($order_process == StateCode::ORDER_PROCESS_SHIPPED):?>
                                <a class="btn btn-default hide btn-single J_operate_btn" id="btn-delivery-review"><?=__('发货确认')?></a>
                            <?php endif;?>
                        <?php endforeach;?>


                    </div>
                  

                    <table id='table' class="text-nowrap"></table>
                </div>
            </div>
        </div>  

        
    </div>
    </div>

<script src='<?=$this->js('bootstrap-select', true)?>'></script>
 <script src="<?=$this->js('modules/seller/order_base')?>"></script>
<script>
    $('body').on('click','#btn-export',function () {
        var order_id      = $('#order_id').val();
        var order_title   = $('#order_title').val();
        var buyer_user_name = $('#buyer_user_name').val();
        var start_datetime   = $('#start_datetime').val();
        var end_datetime   = $('#end_datetime').val();
        var order_state_id = $('#order_state_id').val();
        window.open(SYS.CONFIG.index_url+'?mdu=seller&ctl=Order_Base&met=pushs&export=1&typ=e&order_id='+order_id+'&order_title='+order_title+'&start_datetime='+start_datetime+'&end_datetime='+end_datetime+'&buyer_user_name='+buyer_user_name+'&order_state_id='+order_state_id);
    });
</script>