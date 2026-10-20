<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="user_level_id" id="user_level_id"  placeholder="<?=__('')?>" autocomplete="off" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_level_name"><?=__('等级名称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="user_level_name" id="user_level_name"  placeholder="<?=__('等级名称')?>" required autocomplete="off" />
                    </div>
                    
                </div>
              
                <!--<div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_level_logo"><?php /*=__('LOGO：')*/?></label>
                    <div class="col-8">
                        <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_user_level_logo" data-target="user_level_logo">
                            <input type="hidden" name="user_level_logo" id="user_level_logo" value="<?php /*=$this->img('image.png', true)*/?>" />
                            <img  src="<?php /*=$this->img('image.png', true)*/?>"  width="64" height="64"   data-toggle="tooltip" data-container="body" />
                        </a>

                    </div>
                    
                </div>-->
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_level_rate"><?=__('折扣率：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="user_level_rate" id="user_level_rate"  placeholder="<?=__('折扣率')?>" required  autocomplete="off" />
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label"><?=__('展示状态')?></label>
                    <div class="col-8" style="line-height:36px;">
                        <label title="<?=__('开启')?>" for="show_status1">
                            <input class="cbr cbr-success" id="show_status1" name="show_status" value="1" type="radio">
                            <?=__('开启')?></label>
                        &nbsp;&nbsp;
                        <label title="<?=__('关闭')?>" for="show_status0">
                            <input class="cbr cbr-success" id="show_status0" name="show_status" value="0" type="radio">
                            <?=__('关闭')?></label>
                    </div>
                </div>

                <?php
                $base_user_level_rows = Base_UserLevelModel::getInstance()->find();
                ?>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="child_user_level_id"><?=__('推广下级会员等级')?></label>
                    <div class="col-8">
                        <select name="child_user_level_id" id="child_user_level_id" class="form-control">
                            <option>请选择</option>
                            <?php foreach ($base_user_level_rows as $key => $value) {?>
                                <option <?php if($data['child_user_level_id']==$value['user_level_id']){echo "selected";}?> value="<?=$value['user_level_id']?>"><?=$value['user_level_name']?></option>
                            <?php }?>
                        </select>
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="monthly_fee"><?=__('月付费金额：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="monthly_fee" id="monthly_fee"  placeholder="<?=__('月付费金额')?>" required  autocomplete="off" />
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="quarterly_fee"><?=__('季度付费金额：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="quarterly_fee" id="quarterly_fee"  placeholder="<?=__('季度付费金额')?>" required  autocomplete="off" />
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="half_year_fee"><?=__('半年付费金额：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="half_year_fee" id="half_year_fee"  placeholder="<?=__('半年付费金额')?>" required  autocomplete="off" />
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="annual_fee"><?=__('年付费金额：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="annual_fee" id="annual_fee"  placeholder="<?=__('年付费金额')?>" required  autocomplete="off" />
                    </div>
                </div>
  
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="price_increase_rate"><?=__('网易/本来生活商品价格上浮比例：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="price_increase_rate" id="price_increase_rate"  placeholder="<?=__('网易/本来生活商品价格上浮比例')?>" required  autocomplete="off" />
                    </div>
                </div>


            </form>
        </div>
    </div>
</div>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script src="<?=$this->js('modules/account/base/base_user_level')?>"></script>