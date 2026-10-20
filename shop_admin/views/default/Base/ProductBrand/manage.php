<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
<style type="text/css">
    .ui-tree-wrap {
        width: 100% !important;
    }
    #text_brand_category_id {
        width: 96% !important;
    }
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="input-text form-control" name="brand_id" id="brand_id"  placeholder="<?=__('品牌编号')?>" autocomplete="off" />

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label " for="brand_name"><?=__('品牌名称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="brand_name" id="brand_name"  placeholder="<?=__('品牌名称')?>" autocomplete="off" required />
                   </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label " for="brand_desc"><?=__('品牌描述：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="brand_desc" id="brand_desc"  placeholder="<?=__('品牌名称')?>" autocomplete="off" required />
                   </div>
                </div>

               
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label form-label-required" for="brand_show_type"><?=__('展示方式：')?></label>
                    <div class="col-8">
                        
                        <label class="col-form-label col-radio-label" title="<?=__('图片')?>" for="brand_show_type_1">
                            <input class="cbr cbr-success form-control" id="brand_show_type_1" name="brand_show_type" value="1" type="radio" checked ><?=__('图片')?>
                        </label>
                        <label class="col-form-label col-radio-label" title="<?=__('文字')?>" for="brand_show_type_2">
                            <input class="cbr cbr-success form-control" id="brand_show_type_2" name="brand_show_type" value="2" type="radio"  ><?=__('文字')?>
                        </label>
                    </div>
                    
                </div>


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label " for="brand_image"><?=__('品牌图片：')?></label>
                    <div class="col-8">
                        <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_category_image" data-target="category_image">
                            <input type="hidden" name="brand_image" id="brand_image"  value="<?=$this->img('image.png', true)?>" />
                            <img  src="<?=$this->img('image.png', true)?>"  width="64" height="64"   data-toggle="tooltip" data-container="body" />
                        </a>
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="category_id"><?=__('所属分类：')?></label>
                    <div class="col-8">

                       <select name="category_id" id="category_id" class="form-control selectpicker">
                           <?php foreach ($data as $key => $row ) { ?>
                               <option value="<?=$row['category_id']?>"><?=$row['category_name']?></option>
                           <?php } ?>
                       </select>
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="brand_recommend"><?=__('是否推荐：')?></label>
                    <div class="col-8">

                        <label class="col-form-label col-radio-label" title="<?=__('是')?>" for="brand_recommend_1">
                            <input class="cbr cbr-success form-control" id="brand_recommend_1" name="brand_recommend" value="1" type="radio"  ><?=__('推荐')?>
                        </label>
                        <label class="col-form-label col-radio-label" title="<?=__('否')?>" for="brand_recommend_0">
                            <input class="cbr cbr-success form-control" id="brand_recommend_0" name="brand_recommend" value="0" type="radio" checked ><?=__('不推荐')?>
                        </label>
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="brand_enable"><?=__('是否启用：')?></label>
                    <div class="col-8">

                        <label class="col-form-label col-radio-label" title="<?=__('是')?>" for="brand_enable_1">
                            <input class="cbr cbr-success form-control" id="brand_enable_1" name="brand_enable" value="1" type="radio"  ><?=__('是')?>
                        </label>
                        <label class="col-form-label col-radio-label" title="<?=__('否')?>" for="brand_enable_0">
                            <input class="cbr cbr-success form-control" id="brand_enable_0" name="brand_enable" value="0" type="radio" checked ><?=__('否')?>
                        </label>
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="brand_apply"><?=__('状态：')?></label>
                    <div class="col-8">

                        <label class="col-form-label col-radio-label" title="<?=__('是')?>" for="brand_apply_1">
                            <input class="cbr cbr-success form-control" id="brand_apply_1" name="brand_apply" value="1" type="radio"  ><?=__('正常')?>
                        </label>
                        <label class="col-form-label col-radio-label" title="<?=__('否')?>" for="brand_apply_0">
                            <input class="cbr cbr-success form-control" id="brand_apply_0" name="brand_apply" value="0" type="radio" checked ><?=__('申请中')?>
                        </label>
                    </div>

                </div>
               
              <!--   <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="brand_sort"><?=__('品牌排序：')?></label>
                    <div class="col-8">
                         <input type="text" class="form-control" name="brand_sort" id="brand_sort"  placeholder="<?=__('排序,数字越小越靠前')?>" autocomplete="off" />
                    </div>
                   
                </div> -->

            </form>
        </div>
    </div>
</div>

<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script src="<?=$this->js('controllers/base/product/brand_list')?>"></script>
