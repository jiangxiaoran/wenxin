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
                <input type="hidden" class="form-control" name="customer_level_id" id="customer_level_id"  placeholder="<?=__('客户等级Id')?>" autocomplete="off" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="customer_level_name"><?=__('客户等级名称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="customer_level_name" id="customer_level_name"  placeholder="<?=__('客户等级名称')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="customer_level_desc"><?=__('客户等级描述：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="customer_level_desc" id="customer_level_desc"  placeholder="<?=__('客户等级描述')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="customer_level_discountrate"><?=__('折扣：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="customer_level_discountrate" id="customer_level_discountrate"  placeholder="<?=__('折扣')?>" autocomplete="off" />
                    </div>
                    
                </div>

            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('modules/invoicing/customer_level')?>"></script>