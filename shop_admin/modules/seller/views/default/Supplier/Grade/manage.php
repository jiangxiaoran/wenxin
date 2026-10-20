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
                <input type="hidden" class="form-control" name="distributor_level_id" id="distributor_level_id"  placeholder="<?=__('等级ID')?>" autocomplete="off" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="distributor_level_name"><?=__('等级名称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="distributor_level_name" id="distributor_level_name"  placeholder="<?=__('等级名称')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="distributor_level_discount_rate"><?=__('等级折扣：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="distributor_level_discount_rate" id="distributor_level_discount_rate"  placeholder="<?=__('等级折扣,请填写百分比符号%前面的数字')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="distributor_level_order"><?=__('等级排序：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="distributor_level_order" id="distributor_level_order"  placeholder="<?=__('等级排序')?>" autocomplete="off" />
                    </div>
                    
                </div>

            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('modules/seller/supplier/supplier_grade')?>"></script>