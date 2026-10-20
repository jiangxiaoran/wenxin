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
                <input type="hidden" class="form-control" name="filter_id" id="filter_id"  placeholder="<?=__('敏感词id')?>" autocomplete="off" />
                  
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="filter_find"><?=__('查找敏感词：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="filter_find" id="filter_find"  placeholder="<?=__('查找敏感词')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="filter_replace"><?=__('替换内容：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="filter_replace" id="filter_replace"  placeholder="<?=__('替换内容')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="filter_enable"><?=__('是否启用：')?></label>
                    <div class="col-8">
                        <label class="col-form-label col-radio-label" title="<?=__('未启用')?>" for="filter_enable_0"><input class="cbr cbr-success form-control" id="filter_enable_0" name="filter_enable" value="0" type="radio"  ><?=__('未启用')?></label>
                        <label class="col-form-label col-radio-label" title="<?=__('已启用')?>" for="filter_enable_1"><input class="cbr cbr-success form-control" id="filter_enable_1" name="filter_enable" value="1" type="radio" checked ><?=__('已启用')?></label>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('/controllers/base/base_filter_keyword')?>"></script>