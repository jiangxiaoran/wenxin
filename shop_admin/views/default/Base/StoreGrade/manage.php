<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="store_grade_id" id="store_grade_id"  placeholder="<?=__('店铺等级id')?>" autocomplete="off" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label form-label-required" for="store_grade_name"><?=__('等级名称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="store_grade_name" id="store_grade_name"  placeholder="<?=__('等级名称')?>" autocomplete="off" required />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label form-label-required" for="store_grade_fee"><?=__('收费标准(单位：元/年）：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="store_grade_fee" id="store_grade_fee"  placeholder="<?=__('收费标准（单位：元/年）')?>" autocomplete="off" required />
                    </div>
                    
                </div>
                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="store_grade_image"><?=__('等级LOGO：')?></label>
                    <div class="col-8">
                        <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_store_grade_image" data-target="store_grade_image">
                        <input type="hidden" class="form-control" name="store_grade_image" id="store_grade_image" value="<?=$this->img('image.png', true)?>" />
                        <img  src="<?=$this->img('image.png', true)?>"  width="64" height="64"   data-toggle="tooltip" data-container="body" />
                    </a>
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="store_grade_desc"><?=__('申请说明：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="store_grade_desc" id="store_grade_desc"  placeholder="<?=__('申请说明')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="store_grade_product_limit"><?=__('可发布商品数：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="store_grade_product_limit" id="store_grade_product_limit"  placeholder="<?=__('无限制')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row hide">
                    <label class="col-3 col-form-label" for="store_grade_album_limit"><?=__('可上传图片数：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="store_grade_album_limit" id="store_grade_album_limit"  placeholder="<?=__('可上传图片数')?>" autocomplete="off" />
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="store_grade_sort"><?=__('排序：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="store_grade_sort" id="store_grade_sort"  placeholder="<?=__('排序')?>" autocomplete="off" />
                    </div>
                    
                </div>

            </form>
        </div>
    </div>
</div>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script src="<?=$this->js('controllers/base/base_store_grade')?>"></script>