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
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="container">
                <input type="hidden" class="form-control" name="customer_id" id="customer_id"  placeholder="<?=__('客户Id')?>" autocomplete="off" />


                <div class="table-type">
                    <?=__('登录信息')?>
                </div>
                <div class="row">
                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="user_account"><?=__('用户名')?></label>
                        <div class="col-8">
                            <input type="text" class="form-control" name="user_account" id="user_account"  placeholder="<?=__('用户名')?>" autocomplete="off" />
                        </div>
                        
                    </div>
                    <div class="form-group flex-row user_base">
                        <label class="col-3 col-form-label" for="user_password"><?=__('密码')?></label>
                        <div class="col-8">
                            <input type="text" class="form-control" name="user_password" id="user_password"  placeholder="<?=__('密码')?>" autocomplete="off" />
                        </div>
                        
                    </div>
                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="user_nickname"> <?=__('用户昵称')?></label>
                        <div class="col-8">
                            <input type="text" class="form-control" name="user_nickname" id="user_nickname"  placeholder=" <?=__('用户昵称')?>" autocomplete="off" />
                        </div>
                        
                    </div>
                </div>
                
                <div class="table-type">
                    <?=__('公司信息')?>
                </div>

                <div class="row">
                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="customer_number"><?=__('客户编号')?></label>
                        <div class="col-8">
                            <input type="text" class="form-control" name="customer_number" id="customer_number"  placeholder="<?=__('客户编号')?>" autocomplete="off" />
                        </div>
                        
                    </div>
                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="customer_name"><?=__('客户名称')?></label>
                        <div class="col-8">
                            <input type="text" class="form-control" name="customer_name" id="customer_name"  placeholder="<?=__('客户名称')?>" autocomplete="off" />
                        </div>
                        
                    </div>
                </div>

                <div class="row">
                    <div class="form-group flex-row hide">
                        <label class="col-3 col-form-label" for="customer_type_id"><?=__('客户类别')?></label>
                        <div class="col-8">
                            <input type="text" class="form-control" name="customer_type_id" id="customer_type_id"  placeholder="<?=__('客户类别')?>" autocomplete="off" />
                        </div>
                        
                    </div>
                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="customer_level_id"><?=__('客户等级')?></label>
                        <div class="col-8">
                            <select name="customer_level_id" id="customer_level_id" class="form-control selectpicker">
                        </select>
                        </div>
                        
                    </div>
                </div>

                <div class="row">
                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="customer_tax_rate"><?=__('税率:')?></label>
                        <div class="col-8">
                            <input type="text" class="form-control" name="customer_tax_rate" id="customer_tax_rate"  placeholder="<?=__('税率')?>" autocomplete="off" />
                        </div>
                        
                    </div>
                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="customer_remark"><?=__('备注消息:')?></label>
                        <div class="col-8">
                            <input type="text" class="form-control" name="customer_remark" id="customer_remark"  placeholder="<?=__('备注消息')?>" autocomplete="off" />
                        </div>
                        
                    </div>
                </div>

                <div class="row">
                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="seller_id"><?=__('所属业务员：')?></label>
                        <div class="col-8">
                            <input type="text" class="form-control" name="seller_id" id="seller_id"  placeholder="<?=__('employee')?>" autocomplete="off" />
                        </div>
                        
                    </div>
                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="customer_bank"><?=__('开户银行：')?></label>
                        <div class="col-8">
                            <input type="text" class="form-control" name="customer_bank" id="customer_bank"  placeholder="<?=__('开户银行')?>" autocomplete="off" />
                        </div>
                        
                    </div>
                </div>

                <div class="row">
                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="customer_card"><?=__('银行账号')?></label>
                        <div class="col-8"></div>
                        <input type="text" class="form-control" name="customer_card" id="customer_card"  placeholder="<?=__('银行账号')?>" autocomplete="off" />
                    </div>
                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="customer_account_name"><?=__('开户名称：')?></label>
                        <div class="col-8">
                            <input type="text" class="form-control" name="customer_account_name" id="customer_account_name"  placeholder="<?=__('开户名称')?>" autocomplete="off" />
                        </div>
                        
                    </div>
                </div>

                <div class="row">
                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="customer_taxnum"><?=__('纳税人识别号：')?></label>
                        <div class="col-8">
                            <input type="text" class="form-control" name="customer_taxnum" id="customer_taxnum"  placeholder="<?=__('纳税人识别号')?>" autocomplete="off" />
                        </div>
                        
                    </div>
                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="customer_invoice"><?=__('发票抬头：')?></label>
                        <div class="col-8">
                            <input type="text" class="form-control" name="customer_invoice" id="customer_invoice"  placeholder="<?=__('发票抬头')?>" autocomplete="off" />
                        </div>
                        
                    </div>
                </div>
                <input type="hidden" class="form-control" name="customer_contacter_id" id="customer_contacter_id"  placeholder="<?=__('联系人Id')?>" autocomplete="off" />
                <div class="table-type">
                    <?=__('个人信息')?>
                </div>
                <div class="row">
                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="customer_contacter_name"><?=__('联系人：')?></label>
                        <div class="col-8">
                            <input type="text" class="form-control" name="customer_contacter_name" id="customer_contacter_name"  placeholder="<?=__('联系人')?>" autocomplete="off" />
                        </div>
                        
                    </div>
                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="customer_contacter_im"><?=__('联系Im、MSN/QQ：')?></label>
                        <div class="col-8">
                            <input type="text" class="form-control" name="customer_contacter_im" id="customer_contacter_im"  placeholder="<?=__('联系Im、MSN/QQ')?>" autocomplete="off" />
                        </div>
                        
                    </div>
                </div>


                <div class="row">
                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="customer_contacter_mobile"><?=__('联系人手机：')?></label>
                        <div class="col-8">
                            <input type="text" class="form-control" name="customer_contacter_mobile" id="customer_contacter_mobile"  placeholder="<?=__('联系人手机')?>" autocomplete="off" />
                        </div>
                        
                    </div>
                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="customer_contacter_telephone"><?=__('联系人座机：')?></label>
                        <div class="col-8">
                            <input type="text" class="form-control" name="customer_contacter_telephone" id="customer_contacter_telephone"  placeholder="<?=__('联系人座机')?>" autocomplete="off" />
                        </div>
                        
                    </div>
                </div>

                <div class="row">
                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="customer_contacter_district_ids"><?=__('联系人区域')?></label>
                        <div class="col-8"></div>
                        <input type="text" class="form-control" name="customer_contacter_district_ids" id="customer_contacter_district_ids"  placeholder="<?=__('联系人区域(DOT)')?>" autocomplete="off" />
                    </div>
                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="customer_contacter_address"><?=__('联系地址：')?></label>
                        <div class="col-8">
                            <input type="text" class="form-control" name="customer_contacter_address" id="customer_contacter_address"  placeholder="<?=__('联系地址')?>" autocomplete="off" />
                        </div>
                        
                    </div>
                </div>
                
                <div class="row">
                    <div class="form-section col-lg-12">
                        <label class="col-3 col-form-label" for="customer_contacter_code"><?=__('邮政编码：')?></label>
                        <div class="col-8">
                            <input type="text" class="form-control" name="customer_contacter_code" id="customer_contacter_code"  placeholder="<?=__('contacter_code')?>" autocomplete="off" />
                        </div>
                        
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="<?=$this->js('modules/invoicing/customer_base')?>"></script>