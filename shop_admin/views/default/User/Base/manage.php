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

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_account"><?=__('用户名：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="user_account" id="user_account"  placeholder="<?=__('用户名')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_password"><?=__('密码：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="user_password" id="user_password"  placeholder="<?=__('密码')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_nickname"><?=__('用户昵称：')?></label>
                   
                     <div class="col-8">
                         <input type="text" class="form-control" name="user_nickname" id="user_nickname"  placeholder=" <?=__('用户昵称')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_state"><?=__('状态：')?></label>
                     <div class="col-8">
                        <label class="col-form-label col-radio-label" title="<?=__('锁定')?>" for="user_state_0"><input class="cbr cbr-success" id="user_state_0" name="user_state" value="0" type="radio"  ><?=__('锁定')?></label>
                        <label class="col-form-label col-radio-label" title="<?=__('未激活')?>" for="user_state_1"><input class="cbr cbr-success" id="user_state_1" name="user_state" value="1" type="radio"  ><?=__('未激活')?></label>
                        <label title="<?=__('已激活')?>" for="user_state_2" class="col-form-label col-radio-label"><input class="cbr cbr-success" id="user_state_2" name="user_state" value="2" type="radio"  checked><?=__('已激活')?></label>
                    </div>
                </div>

                <input type="hidden" class="form-control" name="is_admin" id="is_admin" value="1"  placeholder="<?=__('是否管理员')?>" autocomplete="off" />

               
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_avatar"><?=__('头像：')?></label>
                     <div class="col-8">
                        <a href="#"  data-toggle="image" class="img-thumbnail picture_upload_replace" id="voucher_image_upload_replace_id" data-target="user_avatar">
                            <input type="hidden" class="form-control" name="user_avatar" id="user_avatar"
                                   value="" placeholder="<?=__('头像')?>" autocomplete="off"/>
                            <img  src=""  data-placeholder="" width="50" height="50" data-toggle="tooltip" /></a>
                    </div>

                </div>
 
                <div class="form-group flex-row ">
                    <label class="col-3 col-form-label" for="user_gender"><?=__('性别：')?></label>
                     <div class="col-8">
                         <label class="col-form-label col-radio-label" title="<?=__('男')?>" for="user_gender_1"><input class="cbr cbr-success form-control" id="user_gender_1" name="user_gender" value="1" type="radio" checked ><?=__('男')?></label><label class="col-form-label col-radio-label" title="女" for="user_gender_2"><input class="cbr cbr-success form-control" id="user_gender_2" name="user_gender" value="2" type="radio"  ><?=__('女')?></label>
                    </div>
                   
                </div>
 
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_mobile"><?=__('手机号码：')?></label>
                     <div class="col-8">
                         <input type="text" class="form-control" name="user_mobile" id="user_mobile"  placeholder="<?=__('手机号码(mobile)')?>" autocomplete="off" />
                    </div>
                   
                </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script src="<?=$this->js('modules/seller/product/product_select_pic')?>"></script>
<script type="text/javascript" src="<?=$this->js('modules/account/user/info')?>" charset="utf-8"></script>

