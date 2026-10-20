<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="withdraw_id" id="withdraw_id"  placeholder="<?=__('ID')?>" autocomplete="off" />

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="withdraw_bankflow"><?=__('提现状态')?></label>
                    <div class="col-8">
                        <input id="withdraw_state" name="withdraw_state" type="checkbox" value="1"  data-on-text="提现通过" data-off-text="申请中">
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="withdraw_bankflow"><?=__('打款后银行流水账号')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="withdraw_bankflow" id="withdraw_bankflow"  placeholder="<?=__('打款后银行流水账号')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <!--<div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="withdraw_user_id"><?/*=__('操作管理员')*/?></label>
                    <input type="text" class="form-control" name="withdraw_user_id" id="withdraw_user_id"  placeholder="<?/*=__('操作管理员')*/?>" autocomplete="off" />
                </div>-->
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="withdraw_opertime"><?=__('操作时间')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control datepicker" name="withdraw_opertime" id="withdraw_opertime"  placeholder="<?=__('操作时间')?>" autocomplete="off" />
                    </div>
                    
                </div>


            </form>
        </div>
    </div>
</div>

<script src="<?=$this->js('modules/pay/withdraw/consume_withdraw')?>"></script>