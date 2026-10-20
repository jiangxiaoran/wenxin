<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="tag_category_id" id="tag_category_id"  placeholder="<?=__('标签分类id')?>" autocomplete="off" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label form-label-required" for="tag_category_name"><?=__('分类名称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="tag_category_name" id="tag_category_name"  placeholder="<?=__('标签分类名称')?>" autocomplete="off" />
                    </div>
                    
                </div>
               
                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="tag_category_album"><?=__('分类相册：')?></label>
                    <div class="col-8">
                        <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_tag_category_album" data-target="tag_category_album">
                        <input type="hidden" class="form-control" name="tag_category_album" id="tag_category_album" value="<?=$this->img('image.png', true)?>" />
                        <img  src="<?=$this->img('image.png', true)?>"  width="100" height="60"   data-toggle="tooltip" data-container="body" />
                    </a>
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="tag_category_order"><?=__('排序：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="tag_category_order" id="tag_category_order"  placeholder="<?=__('排序')?>" autocomplete="off" />
                    </div>
                    
                </div>

            </form>
        </div>
    </div>
</div>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script src="<?=$this->js('controllers/moments/tag_category')?>"></script>