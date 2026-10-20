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
                <input type="hidden" class="form-control" name="chain_user_id" id="chain_user_id"  placeholder="<?=__('门店用户id')?>" autocomplete="off" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_id"><?=__('会员ID')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="user_id" id="user_id"  placeholder="<?=__('会员ID')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="chain_id"><?=__('所属门店')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="chain_id" id="chain_id"  placeholder="<?=__('所属门店')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="store_id"><?=__('店铺ID')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="store_id" id="store_id"  placeholder="<?=__('店铺ID')?>" autocomplete="off" />
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('modules/chain/chain_user')?>"></script>