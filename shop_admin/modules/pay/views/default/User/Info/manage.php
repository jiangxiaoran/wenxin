<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
               
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_id"><?=__('会员编号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="user_id" id="user_id"  placeholder="<?=__('会员编号')?>" autocomplete="off" <?php if( s('user_id')){?> readonly <?php } ?> value="<?=s('user_id')?>"/>
                    </div>
                    
                </div>

                <div class="form-group flex-row hide">
                    <label class="col-3 col-form-label" for="kind_id"><?=__('类型：')?></label>
                    <div class="col-8">
                        <label title="<?=__('增加')?>" class="col-form-label col-radio-label" for="kind_id_1"><input class="cbr cbr-success form-control" id="ekind_id_1" name="kind_id" value="1" type="radio" checked ><?=__('增加')?></label><label class="col-form-label col-radio-label" title="<?=__('减少')?>" for="kind_id_2"><input class="cbr cbr-success form-control" id="kind_id_2" name="kind_id" value="2" type="radio"  ><?=__('减少')?></label>
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_money"><?=__('余额：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="user_money" id="user_money"  placeholder="<?=__('余额')?>" autocomplete="off" />
                        <p class="help-block"><?=__('正数表示增加余额，负数表示减少余额')?></p>
                    </div>
                    
                </div>
                
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="remark"><?=__('操作说明：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="remark" id="remark"  placeholder="<?=__('操作说明')?>" autocomplete="off" />
                    </div>
                    
                </div>

            </form>
        </div>
    </div>
</div>
<script type="text/javascript">
    var money_recharge_enable = <?=Base_ConfigModel::getConfig('money_recharge_enable');?>
</script>

<script src="<?=$this->js('modules/pay/user_resource')?>"></script>