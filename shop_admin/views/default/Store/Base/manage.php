<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
    .ui-combo-wrap {
        width: 100% !important;
    }
    .input-txt {
        width: 96%;
    }
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main row">
            <form method="post" enctype="multipart/form-data" class="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="store_id" id="store_id" autocomplete="off" />
                <input type="hidden" class="form-control" name="user_id" id="user_id"  autocomplete="off" />

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label form-label-required" for="user_account"><?=__('店铺管理员账号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="user_account" id="user_account"  placeholder="<?=__('店铺管理员账号')?>" autocomplete="off" />
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label form-label-required" for="user_password"><?=__('店铺管理员密码：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="user_password" id="user_password"  placeholder="<?=__('店铺管理员密码')?>" autocomplete="off" />
                        <p  style="display: none;" class="help-block"><?=__('管理员信息， 如果不填写密码，则管理已经存在的用户为店铺管理员。')?></p>
                    </div>
                    
                </div>

              
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label form-label-required" for="store_name"><?=__('店铺名称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="store_name" id="store_name"  placeholder="<?=__('店铺名称')?>" autocomplete="off" />
                    </div>
                    
                </div>
               
                <div class="form-group flex-row" >
                    <label class="col-3 col-form-label" for="store_name"><?=__('店铺等级：')?></label>
                    <div class="col-8">
                        <select name="store_grade_id" id="store_grade_id" class="selectpicker form-control" style="width: 100%">
                           <?php foreach ($data['store_grade'] as $key => $row ) { ?>
                               <option value="<?=$row['store_grade_id']?>"><?=$row['store_grade_name']?></option>
                           <?php } ?>
                        </select>
                    </div>
                    
                </div>
             

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="store_category_id"><?=__('经营分类：')?></label>
                    <div class="col-8">
                        <select name="store_category_id" id="store_category_id" class="selectpicker form-control" style="width: 100%">
                           <?php foreach ($data['store_category'] as $key => $row ) { ?>
                               <option value="<?=$row['store_category_id']?>"><?=$row['store_category_name']?></option>
                           <?php } ?>
                        </select>

                    </div>  
                </div>

                <div class="form-group flex-row hide">
                    <label class="col-3 col-form-label" for="store_is_selfsupport"><?=__('是否自营：')?></label>
                    <div class="col-8">
                        <label class="col-form-label col-radio-label" title="<?=__('自营')?>" for="store_is_selfsupport_1">
                            <input class="cbr cbr-success form-control" id="store_is_selfsupport_1" name="store_is_selfsupport" value="1" type="radio"  checked><?=__('自营')?>
                        </label>
                        <label class="col-form-label col-radio-label" title="<?=__('非自营')?>" for="store_is_selfsupport_0">
                            <input class="cbr cbr-success form-control" id="store_is_selfsupport_0" name="store_is_selfsupport" value="0" type="radio" ><?=__('非自营')?>
                        </label>
                    </div>
                    
                </div>


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label form-label-required" for="user_level_ids">商品来源：</label>
                    <div class="col-8" style="height:36px;line-height: 36px;">
                        <label title="平台内部" >
                            <input  class="cbr cbr-success form-control" id="goods_source_id_0" name="goods_source_id" value="0" type="radio">平台内部
                        </label>
                        <label title="网易严选" style="margin-left:10px;">
                            <input  class="cbr cbr-success form-control" id="goods_source_id_1" name="goods_source_id" value="1" type="radio">网易严选
                        </label>
                        <label title="本来生活" style="margin-left:10px;">
                            <input  class="cbr cbr-success form-control" id="goods_source_id_2" name="goods_source_id" value="2" type="radio">本来生活
                        </label>
                    </div>
                </div>



                <?php if( i('store_id') ): ?>


                <?php endif; ?>


            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>
<script src="<?=$this->js('controllers/store/store_base')?>"></script>