<?php if (!defined('ROOT_PATH')) {exit('No Permission');} ?>

<style>
    .form-section .wrapper div
    {
        padding-right: 0px;
    }
</style>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <section class='content-header'>
            <div class='row'>
               <div class='col-sm-8'>
                 
                  <ol class='breadcrumb'>
                      <li>
                          <a href='javascript:;'><?=__('交易')?></a>
                      </li>
                      <?php if(i("kind_id")==1201){?>
                       <li>
                          <a href='javascript:;'><?=__('订单管理')?></a>
                      </li>
                      <?php }else{ ?>
                      <li>
                          <a href='javascript:;'><?=__('虚拟订单管理')?></a>
                      </li>
                      <?php } ?>
                    <?php if(i("kind_id")==1201){?>
                      <li>
                          <strong><?=__('订单详情')?></strong>
                      </li>
                      <?php }else{ ?>
                       <li>
                          <strong><?=__('虚拟订单详情')?></strong>
                      </li>
                      <?php } ?>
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
                    <div class="tab-content col-xs-12" style="padding: 0">
                    <div class="tab-pane active" id="tab-detail">

                        <div class="btn-group  pull-right">
                            <button type="button" class="btn btn-default" id="btn-print"><i class="fa fa-print"></i>&nbsp; <?=__('打印')?></button>
                            <button type="button" class="btn btn-default" id="btn-export"><i class="fa fa-file-excel-o"></i>&nbsp; <?=__('导出')?></button> 
                            <a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a>
                        </div>

                        <div class="panel panel-default mb0">
                            <div class="panel-body pt0">
                                <h4 class="order_state red" :data-state_id="order_base_row.order_state_id" v-text="order_base_row.order_state_name"></h4>
                                <?=__('订单号：')?><span v-text="order_base_row.order_id"></span><i></i>
                                &nbsp;&nbsp;<?=__('客户名称：')?><span v-text="order_base_row.buyer_user_name"></span><i></i>
                                &nbsp;&nbsp;<?=__('业务员：')?><span></span><i></i>

                                <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal config-form" action="<?=$this->registry('url')?>?mdu=seller&ctl=Store_Base&met=edit&typ=json"  data-validator-option="{stopOnError:false, timely:false}">

                                    <div class="form-group">
                                        <div class="col-sm-12 text-inline">
                                        </div>
                                    </div>

                                    <div class="form-group col-sm-12 J_grid_box">
                                        <div class="wrapper" style="">
                                            <div class="grid-wrap grid-wrap-order-detail" style="">
                                                <table id="table"></table>
                                            </div>
                                        </div>
                                    </div>



                                    <div class="form-group">
                                        <div class="col-sm-12">
                                            <div class="text-right col-sm-10 col-md-11">
                                                <div><?=__('活动优惠：')?></div>
                                                <div><?=__('优惠券抵扣：')?></div>
                                                <div v-if="order_base_row.order_is_paid == StateCode.ORDER_PAID_STATE_YES || order_base_row.order_state_id == StateCode.ORDER_STATE_SHIPPED">&nbsp;&nbsp;<?=__('运费：')?></div>
                                                <div v-else><i class="fa fa-edit" id="J_editFeeAmount"></i>&nbsp;&nbsp;<?=__('运费：')?></div>
                                                <div><?=__('应付金额：')?></div>
                                            </div>
                                            <div class="text-right col-md-1 col-sm-2">
                                                <div>-<span v-text="order_base_row.order_discount_amount">0</span><?=__('元')?></div>
                                                <div>-<span v-text="order_base_row.voucher_price">0</span><?=__('元')?></div>
                                                <div><span id="fee" v-text="order_base_row.order_shipping_fee">0</span><?=__('元')?></div>
                                                <div><span class="text-red" id="order_total_amount" v-text="order_base_row.order_payment_amount"></span><?=__('元')?></div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="panel panel-default mb0">
                            <div class="panel-heading">
                                <div class="panel-title"><?=__('收货信息')?>
                                </div>
                            </div>
                            <div class="panel-body">

                                <?=__('客户名称')?> ：<span v-text="delivery_row.da_name"></span>&nbsp;&nbsp;
                                <?=__('收货人')?> ：<span v-text="delivery_row.da_name"></span>&nbsp;&nbsp;
                                <?=__('联系方式')?> ：<span v-text="delivery_row.da_mobile"></span>&nbsp;&nbsp;
                                <?=__('收货地址')?> : <span v-text="delivery_row.da_province"></span>/<span v-text="delivery_row.da_city"></span>/<span v-text="delivery_row.da_county"></span>&nbsp;&nbsp;<span v-text="delivery_row.da_address"></span>
                            </div>
                        </div>
                       
                    </div>
                    
                </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script type="text/javascript" src="<?= $this->js('vue.min', true) ?>"></script>
<script src="<?=$this->js('controllers/order/order_detail')?>"></script>
