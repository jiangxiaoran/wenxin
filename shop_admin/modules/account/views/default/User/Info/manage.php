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
                    <label class="col-3 col-form-label" for="user_password"><?=__('密码')?>：</label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="user_password" id="user_password"  placeholder="<?=__('密码')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_nickname"><?=__('用户昵称')?>：</label>
                   
                     <div class="col-8">
                         <input type="text" class="form-control" name="user_nickname" id="user_nickname"  placeholder=" <?=__('用户昵称')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_state"><?=__('状态')?>：</label>
                     <div class="col-8">
                        <label class="col-form-label col-radio-label" title="<?=__('锁定')?>" for="user_state_0"><input class="cbr cbr-success" id="user_state_0" name="user_state" value="0" type="radio"  ><?=__('锁定')?></label>
                        <label class="col-form-label col-radio-label" title="<?=__('未激活')?>" for="user_state_1"><input class="cbr cbr-success" id="user_state_1" name="user_state" value="1" type="radio"  ><?=__('未激活')?></label>
                        <label class="col-form-label col-radio-label" title="<?=__('已激活')?>" for="user_state_2"><input class="cbr cbr-success" id="user_state_2" name="user_state" value="2" type="radio"  checked><?=__('已激活')?></label>
                    </div>
                </div>

                <!--<div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="rights_group_id"><?/*=__('权限组')*/?></label>
                    <input type="text" class="form-control" name="rights_group_id" id="rights_group_id"  placeholder="<?/*=__('权限组(DOT)')*/?>" autocomplete="off" />
                </div>
                
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_type_id"><?/*=__('用户类别')*/?></label>
                    <input type="text" class="form-control" name="user_type_id" id="user_type_id"  placeholder="<?/*=__('用户类别')*/?>" autocomplete="off" />
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_level_id"><?/*=__('用户等级')*/?></label>
                    <input type="text" class="form-control" name="user_level_id" id="user_level_id"  placeholder="<?/*=__('用户等级')*/?>" autocomplete="off" />
                </div>-->
                
                <!--<div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_group"><?/*=__('用户组')*/?></label>
                    <input type="text" class="form-control" name="user_group" id="user_group"  placeholder="<?/*=__('用户组')*/?>" autocomplete="off" />
                </div>-->
               
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_avatar"><?=__('头像')?>：</label>
                     <div class="col-8">
                        <a href="#"  data-toggle="image" class="img-thumbnail picture_upload_replace" id="voucher_image_upload_replace_id" data-target="user_avatar">
                            <input type="hidden" class="form-control" name="user_avatar" id="user_avatar"
                                   value="" placeholder="<?=__('头像')?>" autocomplete="off"/>
                            <img  src=""  data-placeholder="" width="50" height="50" data-toggle="tooltip" /></a>
                    </div>

                </div>
                <!--<div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_avatar"><?/*=__('头像')*/?></label>
                    <input type="text" class="form-control" name="user_avatar" id="user_avatar"  placeholder="<?/*=__('头像')*/?>" autocomplete="off" />
                </div>-->
                <div class="form-group flex-row ">
                    <label class="col-3 col-form-label" for="user_gender"><?=__('性别：')?></label>
                     <div class="col-8">
                         <label class="col-form-label col-radio-label" title="<?=__('男')?>" for="user_gender_1"><input class="cbr cbr-success form-control" id="user_gender_1" name="user_gender" value="1" type="radio" checked ><?=__('男')?></label><label class="col-form-label col-radio-label" title="<?=__('女')?>" for="user_gender_2"><input class="cbr cbr-success form-control" id="user_gender_2" name="user_gender" value="2" type="radio"  ><?=__('女')?></label>
                    </div>
                   
                </div>
                <!--<div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_realname"><?/*=__('真实姓名')*/?></label>
                    <input type="text" class="form-control" name="user_realname" id="user_realname"  placeholder="<?/*=__('真实姓名')*/?>" autocomplete="off" />
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_birthday"><?/*=__('生日')*/?></label>
                    <input type="text" class="form-control" name="user_birthday" id="user_birthday"  placeholder="<?/*=__('生日(DATE)')*/?>" autocomplete="off" />
                </div>-->
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_mobile"><?=__('手机号码：')?></label>
                     <div class="col-8">
                         <input type="text" class="form-control" name="user_mobile" id="user_mobile"  placeholder="<?=__('手机号码(mobile)')?>" autocomplete="off" />
                    </div>
                   
                </div>

                <!-- <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_mobile"><?=__('用户等级：')?></label>
                     <div class="col-8">
                        <select name="user_level_id" class="form-control">
                            <option>请选择</option>
                            <?php foreach ($data['level'] as $key => $value) {?>
                                <option <?php if($data['user']['user_level_id']==$value['user_level_id']){echo "selected";}?> value="<?=$value['user_level_id']?>"><?=$value['user_level_name']?></option>
                            <?php }?>
                            
                           
                        </select>
                    </div>
                   
                </div> -->
                <!--<div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_tel"><?/*=__('电话')*/?></label>
                    <input type="text" class="form-control" name="user_tel" id="user_tel"  placeholder="<?/*=__('电话')*/?>" autocomplete="off" />
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_email"><?/*=__('用户邮箱')*/?></label>
                    <input type="text" class="form-control" name="user_email" id="user_email"  placeholder="<?/*=__('用户邮箱(email)')*/?>" autocomplete="off" />
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_qq"><?/*=__('QQ')*/?></label>
                    <input type="text" class="form-control" name="user_qq" id="user_qq"  placeholder="<?/*=__('QQ')*/?>" autocomplete="off" />
                </div>-->
                <!--<div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_ww"><?/*=__('阿里旺旺')*/?></label>
                    <input type="text" class="form-control" name="user_ww" id="user_ww"  placeholder="<?/*=__('阿里旺旺')*/?>" autocomplete="off" />
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_idcard"><?/*=__('身份证')*/?></label>
                    <input type="text" class="form-control" name="user_idcard" id="user_idcard"  placeholder="<?/*=__('身份证')*/?>" autocomplete="off" />
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_province_id"><?/*=__('省')*/?></label>
                    <input type="text" class="form-control" name="user_province_id" id="user_province_id"  placeholder="<?/*=__('省')*/?>" autocomplete="off" />
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_city_id"><?/*=__('城市')*/?></label>
                    <input type="text" class="form-control" name="user_city_id" id="user_city_id"  placeholder="<?/*=__('城市')*/?>" autocomplete="off" />
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_county_id"><?/*=__('县')*/?></label>
                    <input type="text" class="form-control" name="user_county_id" id="user_county_id"  placeholder="<?/*=__('县')*/?>" autocomplete="off" />
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_address"><?/*=__('详细地址')*/?></label>
                    <input type="text" class="form-control" name="user_address" id="user_address"  placeholder="<?/*=__('详细地址')*/?>" autocomplete="off" />
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_sign"><?/*=__('签名')*/?></label>
                    <input type="text" class="form-control" name="user_sign" id="user_sign"  placeholder="<?/*=__('签名')*/?>" autocomplete="off" />
                </div>-->
            </form>
        </div>
    </div>
</div>

<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script src="<?=$this->js('modules/seller/product/product_select_pic')?>"></script>
<script type="text/javascript" src="<?=$this->js('modules/account/user/info')?>" charset="utf-8"></script>

