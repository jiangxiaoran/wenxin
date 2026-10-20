<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main row">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="input-text form-control" name="bill_type_id" id="bill_type_id" value="<?=i('bill_type_id')?>"  />

                <?php if (r('stock_transport_type_id') == StateCode::STOCK_IN_PURCHASE):?>
                    <div class="form-section col-lg-6 col-sm-6">
                        <span id="supplier_id"></span>
                    </div>
                <?php else:?>
                    <div class="form-section col-lg-6 col-sm-6">
                        <span id="warehouse_id"></span>
                    </div>
                <?php endif; ?>
                
                <div class="form-section col-lg-6 col-sm-6">
                    <label class="input-label" for="stock_bill_date"><?=__('单据日期')?></label>
                    <input type="text" class="input-text form-control datepicker"  data-format="Y-m-d"  data-timepicker="false"  value="<?= date('Y-m-d') ?>" name="stock_bill_date" id="stock_bill_date"  placeholder="<?=__('单据日期')?>" autocomplete="off" />
                </div>
                <div class="form-section col-lg-12 col-sm-12">
                    <div class="wrapper">
                        <div class="grid-wrap">
                            <table id="grid_bill_item"></table>
                            <div id="grid-pager"></div>
                        </div>
                    </div>
                </div>

                <div class="form-section col-lg-6 col-sm-6">
                    <label class="input-label" for="stock_bill_id"><?=__('单据编号')?></label>
                    <input type="text" class="input-text form-control" name="stock_bill_id" id="stock_bill_id"  placeholder="<?=__('单据编号')?>" autocomplete="off" />
                </div>
                <div class="form-section col-lg-6 col-sm-6">
                    <label class="input-label" for="stock_bill_remark"><?=__('备注')?></label>
                    <input type="text" class="input-text form-control" name="stock_bill_remark" id="stock_bill_remark"  placeholder="<?=__('备注')?>" autocomplete="off" />
                </div>

                <div class="form-section col-lg-6 col-sm-6">
                    <label class="input-label" for="employee_id"><?=__('经办人')?></label>
                    <input type="text" class="input-text form-control" name="employee_id" id="employee_id"  placeholder="<?=__('经办人')?>" autocomplete="off" />
                </div>
                
                <div class="form-section col-lg-6 col-sm-6">
                    <label class="input-label" for="admin_id"><?=__('制单人')?></label>
                    <input type="text" class="input-text form-control" name="admin_id" id="admin_id"  placeholder="<?=__('制单人')?>" autocomplete="off" />
                </div>

                <div class="form-section col-lg-6 col-sm-6">
                    <span id="stock_transport_type_id"></span>
                </div>

            </form>
        </div>
    </div>
</div>
<script>

    position = 'stock_bill_manage';
</script>

<script src="<?=$this->js('modules/invoicing/stock_bill')?>"></script>
