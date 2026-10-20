<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="wk_id" id="wk_id"  placeholder="<?=__('触发关键字Id')?>" autocomplete="off" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="wk_parent_id"><?=__('关键字PID')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="wk_parent_id" id="wk_parent_id"  placeholder="<?=__('关键字PID')?>"  readonly />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="wk_name"><?=__('触发关键字')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="wk_name" id="wk_name"  placeholder="<?=__('触发关键字')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="wk_type_id"><?=__('触发类型')?></label>
                    <div class="col-8">
                        <select class="form-control select2" name="wk_type_id" id="wk_type_id" style="width:100%;">
                            <option value="1" selected >纯文本</option><option value="2"  >图文</option>
                        </select>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="wk_url"><?=__('链接')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="wk_url" id="wk_url"  placeholder="<?=__('链接')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="wk_desc"><?=__('关键词描述')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="wk_desc" id="wk_desc"  placeholder="<?=__('关键词描述')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="wk_title"><?=__('标题[图文有效]')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="wk_title" id="wk_title"  placeholder="<?=__('标题[图文有效]')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="wk_image"><?=__('封面[图文有效]')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="wk_image" id="wk_image"  placeholder="<?=__('封面[图文有效]')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="wk_enable"><?=__('状态')?></label>
                    <div class="col-8">
                        <input id="wk_enable" name="wk_enable" value="1"  type="checkbox" checked="checked" data-on-text="启用" data-off-text="禁用">
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="wk_remark"><?=__('备注')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="wk_remark" id="wk_remark"  placeholder="<?=__('备注')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="wk_sort"><?=__('排序')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="wk_sort" id="wk_sort"  placeholder="<?=__('排序,数字越小越靠前')?>" autocomplete="off" />
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('modules/mobile/wechat_keyword')?>"></script>