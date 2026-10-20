<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
</style>
<?php
//    echo '<pre>';
//print_r($data);

?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" >
                <input type="hidden" name="action" value="<?=s('action')?>">
                <input type="hidden" name="old" value="<?=s('action')?>">
                <input type="hidden" name="category_type" value="<?=s('category_type')?>">
                
                <?php if(s('action') == 'edit') {?><input type="hidden" name="category_id"  value="<?=s('category_id')?>"><?php }?>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="category_alisa"><?=__('商品分类：')?></label>
                    <div class="col-8">
                        <select id="category_id" <?php if(s('action') == 'add') {?>name="category_id"<?php }?> class="form-control selectpicker" <?php if(s('action') == 'edit') {?>disabled="disabled"<?php }?>>
                           <?php foreach ($data as $key => $row ) { ?>
                               <option value="<?=$row['category_id']?>"><?=$row['category_name']?></option>
                           <?php } ?>
                       </select><?php if(s('action') == 'edit') {?>(<?=__('此项禁止修改')?>)<?php }?>
                    </div>
                    
                </div>

                <div class="form-group flex-row" >
                    <label class="col-3 col-form-label" for="category_alisa"><?=__('分类别名：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="category_alias" id="category_alias" placeholder="<?=__('分类别名')?>" autocomplete="off" />
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="temp_type"><?=__('模板选择：')?></label>
                    <div class="col-8">
                         <label title="<?=__('分类模板')?>" for="temp_type_1" class="col-form-label col-radio-label"><input class="cbr cbr-success form-control" id="temp_type_1" name="temp_type" value="1" type="radio"><?=__('分类模板')?></label>

                        <label title="<?=__('商品模板')?>" for="temp_type_2" class="col-form-label col-radio-label"><input class="cbr cbr-success form-control" id="temp_type_2" name="temp_type" value="2" type="radio"><?=__('商品模板')?></label>
                        <?php if(s('action') == 'edit') {?><p>(<?=__('此项禁止修改')?>)</p><?php }?>
                    </div>
                   
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="category_image"><?=__('分类图片：')?></label>
                    <div class="col-8">
                        <a href="javascript:void(0)"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_category_image" data-target="category_image">
                            <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle" style="top: -7px;right: -7px" onclick="deleteImg($(this))"></div>
                            <input type="hidden" class="form-control" name="category_image" id="category_image" value="<?=$this->img('image.png', true)?>" />
                            <img  src="<?=$this->img('image.png', true)?>"  width="64" height="64" id="category_img"  data-toggle="tooltip"ata-placeholder="<?=$this->img('image.png', true)?>"/>
                        </a>
                    </div>
                    
                </div>

                <div class="form-group flex-row" >
                    <label class="col-3 col-form-label" for="category_order"><?=__('排序：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="category_order" id="category_order" placeholder="<?=__('排序')?>" autocomplete="off" />
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label"><?=__('广告图片1：')?></label>

                    <div class="col-8">
                        <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_1" data-target="category_image_1">
                            <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle" style="top: -7px;right: -7px" onclick="deleteImg($(this))"></div>
                            <input type="hidden" class="form-control" name="category_nav_adv[0][img]" id="category_image_1" value="" />
                            <img src="<?=$this->img('image.png', true)?>"  data-placeholder="<?=$this->img('image.png', true)?>" width="190" height="150" />
                        </a>
                        <p class="help-block">190 * 150, <?=__('分类广告图片')?></p>

                        <input id="category_image_1_url" name="category_nav_adv[0][url]"
                               value=""
                               class="form-control" type="text"/>

                    </div>
                    
                </div>
               

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label"><?=__('广告图片2：')?></label>
                    <div class="col-8">
                         <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_2" data-target="category_image_2">
                             <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle" style="top: -7px;right: -7px" onclick="deleteImg($(this))"></div>
                            <input type="hidden" class="form-control" name="category_nav_adv[1][img]" id="category_image_2" value="" />
                            <img src="<?=$this->img('image.png', true)?>"  data-placeholder="<?=$this->img('image.png', true)?>" width="190" height="150" />
                        </a>
                        <p class="help-block">190 * 150, <?=__('分类广告图片')?></p>

                        <input id="category_image_2_url" name="category_nav_adv[1][url]"
                               value=""
                               class="form-control" type="text"/>

                    </div>
                    <div class="col-sm-10">
                       
                    </div>
                </div>
               

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label"><?=__('广告图片3：')?></label>
                    <div class="col-8">
                        <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_3" data-target="category_image_3">
                            <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle" style="top: -7px;right: -7px" style="top: -7px;right: -7px" onclick="deleteImg($(this))"></div>
                            <input type="hidden" class="form-control" name="category_nav_adv[2][img]" id="category_image_3" value="" />
                            <img src="<?=$this->img('image.png', true)?>"  data-placeholder="<?=$this->img('image.png', true)?>" width="190" height="150" />
                        </a>
                        <p class="help-block">190 * 150, <?=__('分类广告图片')?></p>

                        <input id="category_image_3_url" name="category_nav_adv[2][url]"
                               value=""
                               class="form-control" type="text"/>

                    </div>
                    <div class="col-sm-10">
                        
                    </div>
                </div>
               

            </form>


        </div>
    </div>
</div>

<script>
    function deleteImg(_this)
    {
        event.stopPropagation();
        _this.siblings("input").val('');
        _this.siblings("img").attr('src','');
    }
</script>

<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload')?>"></script>
<script src="<?=$this->js('controllers/base/base_product_category_nav')?>"></script>



