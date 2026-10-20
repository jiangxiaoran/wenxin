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
                <input type="hidden" class="form-control" name="bank_id" id="bank_id"  placeholder="<?=__('银行编号')?>" autocomplete="off" />
                   
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="bank_name"><?=__('银行名称')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="bank_name" id="bank_name"  placeholder="<?=__('银行名称')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="bank_remark"><?=__('备注')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="bank_remark" id="bank_remark"  placeholder="<?=__('备注')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="bank_order"><?=__('排序')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="bank_order" id="bank_order"  placeholder="<?=__('排序')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                     <label class="col-3 col-form-label" for="bank_enable"><?=__('状态')?></label>
                     <div class="col-8">
                        <input id="bank_enable" name="bank_enable" type="checkbox" value="1"  data-on-text="<?=__('启用')?>" data-off-text="<?=__('禁用')?>">
                    </div>
                    
                </div>

            </form>
        </div>
    </div>
</div>

<script src="<?=$this->js('modules/pay/base_bank')?>"></script>