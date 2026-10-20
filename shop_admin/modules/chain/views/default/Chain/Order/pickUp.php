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
                <input type="hidden" class="form-control" name="order_id" id="order_id"  placeholder="<?=__('订单ID')?>" autocomplete="off" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="chain_code"><?=__('提货码')?></label>
                    
                    <div class="col-8">
                        <input type="text" class="form-control" name="chain_code" id="chain_code"  placeholder="<?=__('请输入提货码')?>" autocomplete="off" />
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    chain_code = '';
    $('[name="chain_code"]').bind('input propertychange', function() {
        //进行相关操作
        window.chain_code = $(this).val()
    });

</script>
<script src="<?=$this->js('modules/chain/chain_order')?>"></script>
