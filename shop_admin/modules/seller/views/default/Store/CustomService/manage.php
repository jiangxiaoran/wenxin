<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="id" id="store_product_cat_id"/>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_account"><?=__('用户名：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="user_account" id="user_account"  placeholder="<?=__('用户名')?>" autocomplete="off" />
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('modules/seller/store/store_custom_service')?>"></script>
