<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>
<div class='page-container'>
     <div class='main-content'>
        <div class='content-wrap'>
            <div class="view-full">
                <div id="manage-wrap">
                    <div class="manage-edit-box">
                        <div class="box-main ">
                            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                                <input type="hidden" class="form-control" name="bill_type_id" id="bill_type_id" value="<?=i('bill_type_id')?>"  />


                                    <div class="form-group flex-row col-lg-6 col-sm-6">
                                        <label class="col-3 col-form-label" for="stock_bill_id"><?=__('单据编号')?></label>
                                        
                                        <div class="col-9">
                                            <select name="" class="form-control selectpicker">
                                                <option><?=__('选择仓库')?></option>
                                            </select>
                                        </div>

                                    </div>

                                <div class="form-group flex-row col-lg-6 col-sm-6">
                                    <label class="col-3 col-form-label" for="stock_bill_id"><?=__('单据编号')?></label>
                                    
                                    <div class="col-9">
                                        <input type="text" class="form-control" name="stock_bill_id" id="stock_bill_id"  placeholder="<?=__('单据编号')?>" autocomplete="off" readonly />
                                    </div>
                                </div>
                                
                                <div class="form-group flex-row col-lg-6 col-sm-6">
                                    <label class="col-3 col-form-label" for="stock_bill_date"><?=__('单据日期')?></label>
                                    
                                    <div class="col-9">
                                        <input type="text" class="form-control datepicker" name="stock_bill_date" id="stock_bill_date"  placeholder="<?=__('单据日期')?>" autocomplete="off" readonly />
                                    </div>
                                </div>
                                <div class="form-group flex-row col-lg-6 col-sm-6">
                                    <label class="col-3 col-form-label" for="admin_id"><?=__('制单人')?></label>
                                    
                                    <div class="col-9">
                                        <input type="text" class="form-control" name="admin_id" id="admin_id"  placeholder="<?=__('制单人')?>" autocomplete="off" readonly />
                                    </div>
                                </div>

                                <div class="form-group col-lg-12 col-sm-12">
                                    <table id="grid_bill_item"></table>
                                </div>

                                <div class="form-group flex-row col-lg-6 col-sm-6">
                                    <label class="col-3 col-form-label" for="stock_bill_remark"><?=__('备注')?></label>
                                    <div class="col-9">
                                        <input type="text" class="form-control" name="stock_bill_remark" id="stock_bill_remark"  placeholder="<?=__('备注')?>" autocomplete="off" readonly />
                                    </div>

                                    
                                </div>

                                <div class="form-group flex-row col-lg-6 col-sm-6">
                                    <label class="col-3 col-form-label" for="employee_id"><?=__('经办人')?></label>
                                    
                                    <div class="col-9">
                                        <input type="text" class="form-control" name="employee_id" id="employee_id"  placeholder="<?=__('经办人')?>" autocomplete="off" readonly />
                                    </div>
                                </div>
                                
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>

    position = 'stock_bill_manage';
</script>
<script src='<?=$this->js('bootstrap-select', true)?>'></script>


<script src="<?=$this->js('modules/invoicing/stock_bill')?>"></script>
