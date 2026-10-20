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
                <input type="hidden" class="input-text form-control" name="store_category_id" id="store_category_id"  placeholder="<?=__('店铺分类id')?>" autocomplete="off" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label form-label-required" for="store_category_name"><?=__('店铺分类名称：')?></label>
                    <div class="col-8">
                         <input type="text" class="form-control" name="store_category_name" id="store_category_name"  placeholder="<?=__('店铺分类名称')?>" autocomplete="off" required />
                    </div>
                   
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label form-label-required" for="store_category_deposit"><?=__('保证金数额：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="store_category_deposit" id="store_category_deposit"  placeholder="<?=__('保证金数额(元)')?>" autocomplete="off" required />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="store_category_order"><?=__('排序：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="store_category_order" id="store_category_order"  placeholder="<?=__('排序,数字越小越靠前')?>" autocomplete="off" />
                    </div>
                    
                </div>

            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('controllers/base/base_store_category')?>"></script>