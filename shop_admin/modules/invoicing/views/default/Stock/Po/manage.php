<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main ">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="input-text form-control" name="bill_type_id" id="bill_type_id" value="<?= StateCode::STOCK_IN_PURCHASE?>"  />
                <?php if(i('po_checked') == 1){?>
                    <div class="form-section col-lg-6 col-sm-6">
                        <span id="warehouse_id"></span>
                    </div>
                <?php }?>
                <input type="hidden" class="input-text form-control" name="po_checked" id="po_checked" />

                <div class="form-section col-lg-6 col-sm-6">
                    <span id="supplier_id"></span>
                </div>
                <div class="form-section col-lg-6 col-sm-6">
                    <label class="input-label" for="po_date"><?=__('单据日期')?></label>
                    <input type="text" class="input-text form-control datepicker" name="po_date" id="po_date"  placeholder="<?=__('单据日期')?>" <?php if(r('editable') ==1 ) echo 'readonly';?> autocomplete="off" />
                </div>
                <div class="form-section col-lg-12 col-sm-12">
                    <div class="wrapper">
                        <div class="grid-wrap">
                            <table id="grid_po"></table>
                            <div id="grid-pager"></div>
                        </div>
                    </div>
                </div>

                <div class="form-section col-lg-6 col-sm-6">
                    <label class="input-label" for="po_other_money"><?=__('其他金额')?></label>
                    <input type="text" class="input-text form-control" name="po_other_money" id="po_other_money"  placeholder="<?=__('其他金额')?>" <?php if(r('editable') ==1 || r('editable')==3 ) echo 'readonly';?> autocomplete="off" />
                </div>
                <div class="form-section col-lg-6 col-sm-6">
                    <label class="input-label" for="po_amount"><?=__('应付金额')?></label>
                    <input type="text" class="input-text form-control" name="po_amount" id="po_amount"  placeholder="<?=__('应付金额')?>" <?php if(r('editable') ==1 || r('editable')==3 ) echo 'readonly';?> autocomplete="off" />
                </div>
                <div class="form-section col-lg-6 col-sm-6">
                    <label class="input-label" for="po_id"><?=__('单据编号')?></label>
                    <input type="text" class="input-text form-control" name="po_id" id="po_id"  placeholder="<?=__('单据编号')?>" <?php if(r('editable') ==1 ) echo 'readonly';?> autocomplete="off" />
                </div>
                <div class="form-section col-lg-6 col-sm-6">
                    <label class="input-label" for="po_remark"><?=__('备注')?></label>
                    <input type="text" class="input-text form-control" name="po_remark" id="po_remark"  placeholder="<?=__('备注')?>" <?php if(r('editable') ==1 ) echo 'readonly';?> autocomplete="off" />
                </div>

                <div class="form-section col-lg-6 col-sm-6">
                    <label class="input-label" for="employee_id"><?=__('经办人')?></label>
                    <input type="text" class="input-text form-control" name="employee_id" id="employee_id"  placeholder="<?=__('经办人')?>" <?php if(r('editable') ==1 || r('editable')==3) echo 'readonly';?> autocomplete="off" />
                </div>

                <div class="form-section col-lg-6 col-sm-6">
                    <label class="input-label" for="admin_id"><?=__('制单人')?></label>
                    <input type="text" class="input-text form-control" name="admin_id" id="admin_id"  placeholder="<?=__('制单人')?>" <?php if(r('editable') ==1 || r('editable')==3) echo 'readonly';?> autocomplete="off" />
                </div>

                <div class="form-section col-lg-6 col-sm-6">
                    <span id="stock_transport_type_id"></span>
                </div>

            </form>
        </div>
    </div>
</div>
<script>
    position = 'manage';
</script>

<script src="<?=$this->js('modules/invoicing/stock_po')?>"></script>
