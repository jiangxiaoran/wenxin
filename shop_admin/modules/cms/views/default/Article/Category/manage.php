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
                <input type="hidden" class="form-control" name="category_id" id="category_id"  placeholder="<?=__('分类id')?>" autocomplete="off" />
                <input type="hidden" class="form-control" name="category_parent_id" id="category_parent_id"  placeholder="<?=__('父级分类id')?>" autocomplete="off" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="category_name"><?=__('分类名称')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="category_name" id="category_name" required  placeholder="<?=__('分类名称')?>" autocomplete="off" />
                    </div>
                </div>
               
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="category_keywords"><?=__('分类关键词')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="category_keywords" id="category_keywords"  required placeholder="<?=__('分类关键词')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="category_desc"><?=__('分类描述')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="category_desc" id="category_desc" required  placeholder="<?=__('分类描述')?>" autocomplete="off" />
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="category_order"><?=__('分类排序')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="category_order" id="category_order" required  placeholder="<?=__('分类排序')?>" autocomplete="off" />
                        <p class="help-block">按分类排序升序排列，最小值为0，最大值为255</p>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('modules/cms/article_category')?>"></script>