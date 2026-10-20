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
                <input type="hidden" class="input-text form-control" name="contract_id" id="contract_id"  placeholder="<?=__('关联ID')?>" autocomplete="off" />
                <span id="contract_type_id"></span>
                <input type="hidden" class="input-text form-control" name="contract_state" id="contract_state" value="1"  placeholder="<?=__('')?>" autocomplete="off" />

            </form>
        </div>
    </div>
</div>
<script>
    var position = 'store';
</script>
<script src="<?=$this->js('controllers/store/store_contract')?>"></script>