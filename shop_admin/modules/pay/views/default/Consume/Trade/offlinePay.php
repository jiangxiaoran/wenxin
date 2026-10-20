<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main row">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="input-text form-control" name="order_id" id="order_id" value="<?=s('order_id')?>"  placeholder="<?=__('交易订单id')?>" autocomplete="off" />

                <div class="panel panel-default"><?=__('使用资金账户付款')?>
                    <div class="panel-body">
                        <div class="form-section col-xs-6">
                            <label class="input-label" for="pm_money"><?=__('预付款支付')?></label>
                            <input type="text" class="input-text form-control" name="pm_money" id="pm_money"  placeholder="<?=$data['user_money']?>" value="<?=$data['user_money']?>" autocomplete="off"  data-rule="range[~<?=$data['user_money']?>]" />
                        </div>

                        <div class="form-section col-xs-6">
                            <label class="input-label" for="pm_recharge_card"><?=__('充值卡支付')?></label>
                            <input type="text" class="input-text form-control" name="pm_recharge_card" id="pm_recharge_card"  placeholder="<?=$data['user_recharge_card']?>"  value="<?=$data['user_recharge_card']?>"  autocomplete="off" data-rule=" range[~<?=$data['user_recharge_card']?>]" />
                        </div>
                    </div>
                </div>


                <div class="panel panel-default"><?=__('客户已线下付款')?>
                    <div class="panel-body">
                        <div class="form-section col-xs-6">
                            <label class="input-label" for="deposit_total_fee"><?=__('付款金额')?></label>
                            <input type="text" class="input-text form-control" name="deposit_total_fee" id="deposit_total_fee"  placeholder="<?=__('付款金额')?>"   autocomplete="off"    />
                        </div>

                        <div class="form-section col-xs-6">
                            <label class="input-label" for="deposit_notify_time"><?=__('付款日期')?></label>
                            <input type="text" class="input-text form-control datepicker" data-format="Y-m-d H:i:s"  data-timepicker="true"   name="deposit_notify_time" id="deposit_notify_time"  value="<?=get_datetime()?>" placeholder="<?=__('付款日期')?>" autocomplete="off" />
                        </div>


                        <div class="form-section col-xs-6">
                            <label class="input-label" for="deposit_trade_no"><?=__('支付凭证号')?></label>
                            <input type="text" class="input-text form-control" name="deposit_trade_no" id="deposit_trade_no"  placeholder="<?=__('支付凭证号')?>" autocomplete="off" />
                        </div>
                        
                        <div class="form-section col-xs-6 J_payment_channel_id">
                            <span id="payment_channel_id"></span>
                        </div>

                        

                        <div class="form-section col-xs-12">
                            <label class="input-label" for="trade_remark"><?=__('备注')?></label>
                            <input type="text" class="input-text form-control" name="trade_remark" id="trade_remark"  placeholder="<?=__('备注')?>" autocomplete="off" />
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="<?=$this->js('modules/pay/consume_trade_offline')?>"></script>