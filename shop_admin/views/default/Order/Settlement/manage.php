<?php if (!defined('ROOT_PATH')) {exit('No Permission');} ?>
<style>
    .form-section .wrapper div
    {
        padding-right: 0px;
    }
</style>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <div class="row">
            <div class="">
                <ul class="nav nav-tabs">
                    <li class="<?= s('tab', 'detail') == 'detail' ? 'active' : '' ?>"><a href="#tab-detail" data-toggle="tab" data-url="<?=url('Order_Base', 'getOrderDetail', 'seller', sprintf('order_id=%s', s('order_id')))?>"><?=__('账单详情')?></a></li>
                    <!-- <li class="<?= s('tab') == 'stock' ? 'active' : '' ?>"><a href="#tab-stock" data-toggle="tab" data-url="<?=url('Order_Base', 'getOrderStock', 'seller', sprintf('order_id=%s', s('order_id')))?>"><?=__('出库发货记录')?></a></li>
                    <li class="<?= s('tab') == 'fund' ? 'active' : '' ?>"><a href="#tab-fund" data-toggle="tab" data-url="<?=url('Consume_Record', 'orderRecord', 'pay', sprintf('order_id=%s', s('order_id')))?>"><?=__('收款记录')?></a></li> -->
                </ul>
                <div class="tab-content col-xs-12" style="padding: 0">
                    <div class="tab-pane" id="tab-detail">

                        <div class="btn-group  pull-right" style="position: absolute;top:-40px;right: 0px;">
                            <button type="button" class="btn btn-default" id="btn-print"><i class="fa fa-print"></i>&nbsp; <?=__('打印')?></button>
                            <button type="button" class="btn btn-default" id="btn-export"><i class="fa fa-file-excel-o"></i>&nbsp; <?=__('导出')?></button>
                            <!--<button type="button" class="btn btn-default" id="btn-undo"><i class="fa fa-undo"></i>&nbsp; <?/*=__('退回')*/?></button>-->

                            <a class="btn btn-default btn-single" id="btn-review" :data-order_state_id="order_base_row.order_state_id" v-if="order_base_row.order_state_id == StateCode.ORDER_STATE_WAIT_FINANCE_REVIEW && order_base_row.can_financereview">
                                <i class="fa fa-check-square"></i>&nbsp; <?=__('财务审核')?>
                            </a>

                            <a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a>
                        </div>
                        <div class="panel panel-default mb0">
                            <div class="panel-heading">
                                <div class="panel-title"><?=__('账单进度')?>
                                </div>
                            </div>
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
                                                <table id="grid_order_detail"></table>
                                            </div>
                                        </div>
                                    </div>



                                    <div class="form-group">
                                        <div class="col-sm-12">
                                            <div class="text-right col-sm-10 col-md-11">
                                                <div><?=__('活动优惠：')?></div>
                                                <div><?=__('SS优惠券抵扣：SS')?></div>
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
                                <div class="panel-title"><?=__('账单信息')?>
                                </div>
                            </div>
                            <div class="panel-body">

                                <?=__('客户名称')?> ：<span v-text="delivery_row.da_name"></span>&nbsp;&nbsp;
                                <?=__('收货人')?> ：<span v-text="delivery_row.da_name"></span>&nbsp;&nbsp;
                                <?=__('联系方式')?> ：<span v-text="delivery_row.da_mobile"></span>&nbsp;&nbsp;
                                <?=__('收货地址')?> : <span v-text="delivery_row.da_province"></span>/<span v-text="delivery_row.da_city"></span>/<span v-text="delivery_row.da_county"></span>&nbsp;&nbsp;<span v-text="delivery_row.da_address"></span>
                            </div>
                        </div>

                        <div class="panel panel-default mb0 collapsed">
                         
                        </div>
                    </div>
                    <div class="tab-pane" id="tab-stock">
                    </div>
                   
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modal_fee_amount">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span
                            class="sr-only">Close</span></button>
                <h4 class="modal-title"><?=__('修改邮费')?></h4>
            </div>
            <div class="modal-body">
                <form class="form-inline" role="form">
                    <div class="form-group">
                        <label class="form-label"><?=__('运费金额')?> :</label>
                        <input type="text" class="form-control" name="fee" id="modal_fee" placeholder="<?=__('运费金额')?>" >
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?=__('取消')?></button>
                <button type="button" class="btn btn-primary" id="J_confirmEditFee"><?=__('确定修改')?></button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript" src="<?= $this->js('vue.min', true) ?>"></script>
<script src="<?= $this->js('modules/seller/order/order_item_detail') ?>"></script>
