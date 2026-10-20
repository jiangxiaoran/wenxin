<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
<div id="manage-wrap page-container">
    <div class="manage-edit-box main-content">
        <div class="box-main wrapper">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="assist_id" id="assist_id"  placeholder="<?=('辅助属性id')?>" autocomplete="off" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="assist_name"><?=('属性名称：')?></label>
                    <div class="col-8">
                    	<input type="text" class="form-control" name="assist_name" id="assist_name"  placeholder="<?=('辅助属性名称')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="assist_format"><?=('显示类型：')?></label>
                    <div class="col-8">
                    	<select class="form-control selectpicker" name="assist_format" id="assist_format">
	                        <option value="select"><?=('下拉框')?></option><option value="checkbox" selected ><?=('多选框')?></option><option value="radio"  ><?=('单选框')?></option><option value="text"><?=('文本框')?></option>
	                    </select>
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="assist_order"><?=('属性排序：')?></label>
                    <div class="col-8">
                    	<input type="text" class="form-control" name="assist_order" id="assist_order"  placeholder="<?=__('排序,数字越小越靠前')?>" autocomplete="off" />
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="assist_order"><?=('属性值：')?></label>
                    <div class="col-8">
                        <textarea class="form-control" id="assist_item" name="assist_item" rows="5"></textarea>
                        <p class="help-block"><?=('多个属性用","分隔')?></p>
                    </div>
                    
                </div>

            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>
<script src="<?=$this->js('controllers/base/product/assist_item_list')?>"></script>

