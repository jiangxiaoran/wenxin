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
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form"  class="container">
                <input type="hidden" class="input-text form-control" name="supplier_id" id="supplier_id"  placeholder="<?=__('供应商Id')?>" autocomplete="off" />

                <div class="table-type">
                    <?=__('公司信息')?>
                </div>
            
                <div class="row">
                    <div class="form-section col-lg-6 col-sm-6 ">
                        <label class="input-label" for="supplier_number"><?=__('供应商编号')?></label>
                        <input type="text" class="input-text form-control" name="supplier_number" id="supplier_number"  placeholder="<?=__('供应商编号')?>" autocomplete="off" />
                    </div>
                    <div class="form-section  col-lg-6  col-sm-6 ">
                        <label class="input-label" for="supplier_name"><?=__('供应商名称')?></label>
                        <input type="text" class="input-text form-control" name="supplier_name" id="supplier_name"  placeholder="<?=__('供应商名称')?>" autocomplete="off" />
                    </div>
                </div>

                <div class="row">
                    <div class="form-section col-lg-6  col-sm-6 ">
                        <label class="input-label" for="supplier_type_id"><?=__('供应商类别')?></label>
                        <input type="text" class="input-text form-control" name="supplier_type_id" id="supplier_type_id"  placeholder="<?=__('供应商类别')?>" autocomplete="off" />
                    </div>
                    <div class="form-section col-lg-6  col-sm-6 ">
                        <label class="input-label" for="supplier_tax_rate"><?=__('增值税税率')?></label>
                        <input type="text" class="input-text form-control" name="supplier_tax_rate" id="supplier_tax_rate"  placeholder="<?=__('增值税税率')?>" autocomplete="off" />
                    </div>
                </div>

                <div class="row">
                    <div class="form-section col-lg-6  col-sm-6 ">
                        <label class="input-label" for="supplier_remark"><?=__('备注消息')?></label>
                        <input type="text" class="input-text form-control" name="supplier_remark" id="supplier_remark"  placeholder="<?=__('备注消息')?>" autocomplete="off" />
                    </div>
                    <div class="form-section col-lg-6 col-sm-6 ">
                        <label class="input-label" for="supplier_bank"><?=__('开户银行')?></label>
                        <input type="text" class="input-text form-control" name="supplier_bank" id="supplier_bank"  placeholder="<?=__('开户银行')?>" autocomplete="off" />
                    </div>
                </div>

                <div class="row">
                    <div class="form-section col-lg-6 col-sm-6 ">
                        <label class="input-label" for="supplier_card"><?=__('银行账号')?></label>
                        <input type="text" class="input-text form-control" name="supplier_card" id="supplier_card"  placeholder="<?=__('银行账号')?>" autocomplete="off" />
                    </div>
                    <div class="form-section col-lg-6 col-sm-6 ">
                        <label class="input-label" for="supplier_account_name"><?=__('开户名称')?></label>
                        <input type="text" class="input-text form-control" name="supplier_account_name" id="supplier_account_name"  placeholder="<?=__('开户名称')?>" autocomplete="off" />
                    </div>
                </div>

                <div class="row">
                    <div class="form-section col-lg-6 col-sm-6 ">
                        <label class="input-label" for="supplier_taxnum"><?=__('纳税人识别号')?></label>
                        <input type="text" class="input-text form-control" name="supplier_taxnum" id="supplier_taxnum"  placeholder="<?=__('纳税人识别号')?>" autocomplete="off" />
                    </div>
                    <div class="form-section col-lg-6 col-sm-6 ">
                        <label class="input-label" for="supplier_invoice"><?=__('发票抬头')?></label>
                        <input type="text" class="input-text form-control" name="supplier_invoice" id="supplier_invoice"  placeholder="<?=__('发票抬头')?>" autocomplete="off" />
                    </div>
                </div>

                <div class="row">
                    <div class="form-section ">
                        <label class="input-label" for="store_id"><?=__('店铺编号')?></label>
                        <input type="text" class="input-text form-control" name="store_id" id="store_id"  placeholder="<?=__('店铺编号')?>" autocomplete="off" />
                    </div>
                    <input type="hidden" class="input-text form-control" name="supplier_contacter_id" id="supplier_contacter_id"  placeholder="<?=__('联系人Id')?>" autocomplete="off" />
                </div>

                <div class="table-type">
                    <?=__('个人信息')?>
                </div>
              
                <div class="row">
                    <div class="form-section col-lg-6 col-sm-6 ">
                        <label class="input-label" for="supplier_contacter_name"><?=__('联系人')?></label>
                        <input type="text" class="input-text form-control" name="supplier_contacter_name" id="supplier_contacter_name"  placeholder="<?=__('联系人')?>" autocomplete="off" />
                    </div>

                    <div class="form-section col-lg-6 col-sm-6 ">
                        <label class="input-label" for="supplier_contacter_im"><?=__('联系Im、MSN/QQ')?></label>
                        <input type="text" class="input-text form-control" name="supplier_contacter_im" id="supplier_contacter_im"  placeholder="<?=__('联系Im、MSN/QQ')?>" autocomplete="off" />
                    </div>
                </div>

                <div class="row">
                    <div class="form-section col-lg-6 col-sm-6 ">
                        <label class="input-label" for="supplier_contacter_mobile"><?=__('联系人手机')?></label>
                        <input type="text" class="input-text form-control" name="supplier_contacter_mobile" id="supplier_contacter_mobile"  placeholder="<?=__('联系人手机')?>" autocomplete="off" />
                    </div>
                    <div class="form-section col-lg-6 col-sm-6 ">
                        <label class="input-label" for="supplier_contacter_telephone"><?=__('联系人座机')?></label>
                        <input type="text" class="input-text form-control" name="supplier_contacter_telephone" id="supplier_contacter_telephone"  placeholder="<?=__('联系人座机')?>" autocomplete="off" />
                    </div>
                </div>

                <div class="row">
                    <div class="form-section col-lg-6 col-sm-6 ">
                        <label class="input-label" for="supplier_contacter_district_ids"><?=__('联系人区域')?></label>
                        <input type="text" class="input-text form-control" name="supplier_contacter_district_ids" id="supplier_contacter_district_ids"  placeholder="<?=__('联系人区域(DOT)')?>" autocomplete="off" />
                    </div>
                    <div class="form-section col-lg-6 col-sm-6 ">
                        <label class="input-label" for="supplier_contacter_address"><?=__('联系地址')?></label>
                        <input type="text" class="input-text form-control" name="supplier_contacter_address" id="supplier_contacter_address"  placeholder="<?=__('联系地址')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="row">                
                    <div class="form-section ">
                        <label class="input-label" for="supplier_contacter_code"><?=__('contacter_code')?></label>
                        <input type="text" class="input-text form-control" name="supplier_contacter_code" id="supplier_contacter_code"  placeholder="<?=__('contacter_code')?>" autocomplete="off" />
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('modules/invoicing/supplier_base')?>"></script>