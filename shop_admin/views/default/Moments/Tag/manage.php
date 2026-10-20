<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="tag_id" id="tag_id"  placeholder="<?=__('标签id')?>" autocomplete="off" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label form-label-required" for="tag_name"><?=__('标签名称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="tag_name" id="tag_name"  placeholder="<?=__('标签名称')?>" autocomplete="off" />
                    </div>
                    
                </div>
               
                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label form-label-required" for="tag_category"><?=__('标签分类：')?></label>
                    <div class="col-8">
                        <select name="tag_category" id="tag_category" class="form-control selectpicker">
                           <?php foreach ($data['items'] as $key => $row ) { ?>
                               <option value="<?=$row['tag_category_id']?>"><?=$row['tag_category_name']?></option>
                           <?php } ?>
                       </select>
                    </div>
                </div>
                
                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="tag_album"><?=__('标图片：')?></label>
                    <div class="col-8">
                        <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_tag_album" data-target="tag_album">
                        <input type="hidden" class="form-control" name="tag_album" id="tag_album" value="<?=$this->img('image.png', true)?>" />
                        <img  src="<?=$this->img('image.png', true)?>"  width="100" height="60"   data-toggle="tooltip" data-container="body" />
                    </a>
                    </div>
                    
                </div>

                
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="tag_content"><?=__('标签内容：')?></label>
                    <div class="col-8">
                       <textarea type="text" id="tag_content" class="form-control" placeholder="<?=__('导航下拉内容(HTML)')?>" name="tag_content" style="height: 100px;"></textarea>
                    </div>
                    
                </div>


            </form>
        </div>
    </div>
</div>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script src='<?=$this->js('bootstrap-select', true)?>'></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>
<script src="<?=$this->js('controllers/moments/tag')?>"></script>