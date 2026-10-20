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
                <input type="hidden" class="input-text form-control" name="tag_id" id="tag_id"  placeholder="<?=__('标签ID')?>" autocomplete="off" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="tag_name"><?=__('分类名称')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="tag_name" id="tag_name"  placeholder="<?=__('标签名称')?>" autocomplete="off" />
                    </div>
                    
                </div>
            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('modules/cms/article_tag')?>"></script>