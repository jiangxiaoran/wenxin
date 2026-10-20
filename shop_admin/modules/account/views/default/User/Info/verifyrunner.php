<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="user_id" id="user_id"  placeholder="用户id" autocomplete="off" />
                <input type="<?=i('is_admin') ? "hidden" : "hidden"?>" class="input-text form-control" name="is_admin" id="is_admin" value="<?=i('is_admin')?>"  placeholder="<?=__('是否管理员')?>" autocomplete="off" />
                
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_account"><?=__('用户名：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="user_account" id="user_account"  placeholder="<?=__('用户名')?>" autocomplete="off" />
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_state"><?=__('审核状态')?>：</label>
                     <div class="col-8">
                         <select name="runner_state" id="" class="col-form-labe form-control">
                             <option value="1001"><?=__('请选择')?></option>
                             <option value="1001"><?=__('未通过')?></option>
                             <option value="1002"><?=__('已通过')?></option>
                             <option value="1003"><?=__('已关闭')?></option>
                         </select>
<!--                        <label class="col-form-label col-radio-label" title="--><?//=__('锁定')?><!--" for="user_state_0"><input class="cbr cbr-success" id="user_state_0" name="user_state" value="0" type="radio"  >--><?//=__('锁定')?><!--</label>-->
<!--                        <label class="col-form-label col-radio-label" title="--><?//=__('未激活')?><!--" for="user_state_1"><input class="cbr cbr-success" id="user_state_1" name="user_state" value="1" type="radio"  >--><?//=__('未激活')?><!--</label>-->
<!--                        <label class="col-form-label col-radio-label" title="--><?//=__('已激活')?><!--" for="user_state_2"><input class="cbr cbr-success" id="user_state_2" name="user_state" value="2" type="radio"  checked>--><?//=__('已激活')?><!--</label>-->
                    </div>
                </div>
<!--                    <div class="ui_buttons" style="">-->
<!--                        <input type="button" value="确定" class="ui_state_highlight">-->
<!--                        <input type="button" value="取消">-->
<!--                    </div>-->
            </form>
        </div>
    </div>
</div>

<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script src="<?=$this->js('modules/seller/product/product_select_pic')?>"></script>

<script type="text/javascript" src="<?=$this->js('modules/account/user/horseman')?>" charset="utf-8"></script>

