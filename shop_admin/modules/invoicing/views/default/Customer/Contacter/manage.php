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
                <input type="hidden" class="form-control" name="customer_contacter_id" id="customer_contacter_id"  placeholder="<?=__('联系人Id')?>" autocomplete="off" />
                
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="customer_contacter_name"><?=__('联系人')?></label>
                    <div class="col-8">
                    <input type="text" class="form-control" name="customer_contacter_name" id="customer_contacter_name"  placeholder="<?=__('联系人')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="customer_contacter_im"><?=__('联系Im、MSN/QQ')?></label>
                    <div class="col-8">
                    <input type="text" class="form-control" name="customer_contacter_im" id="customer_contacter_im"  placeholder="<?=__('联系Im、MSN/QQ')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="customer_contacter_mobile"><?=__('联系人手机')?></label>
                    <div class="col-8">
                    <input type="text" class="form-control" name="customer_contacter_mobile" id="customer_contacter_mobile"  placeholder="<?=__('联系人手机')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="customer_contacter_telephone"><?=__('联系人座机')?></label>
                    <div class="col-8">
                    <input type="text" class="form-control" name="customer_contacter_telephone" id="customer_contacter_telephone"  placeholder="<?=__('联系人座机')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="customer_contacter_district_ids"><?=__('联系人区域')?></label>
                    <div class="col-8">
                    <input type="text" class="form-control" name="customer_contacter_district_ids" id="customer_contacter_district_ids"  placeholder="<?=__('联系人区域(DOT)')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="customer_contacter_address"><?=__('联系地址')?></label>
                    <div class="col-8">
                    <input type="text" class="form-control" name="customer_contacter_address" id="customer_contacter_address"  placeholder="<?=__('联系地址')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <input id="customer_contacter_first" type="checkbox" checked="checked" data-on-text="<?=__('首要')?>" data-off-text="<?=__('非首要')?>">
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="customer_contacter_code"><?=__('contacter_code')?></label>
                    <div class="col-8">
                    <input type="text" class="form-control" name="customer_contacter_code" id="customer_contacter_code"  placeholder="<?=__('contacter_code')?>" autocomplete="off" />
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('modules/invoicing/customer_contacter')?>"></script>