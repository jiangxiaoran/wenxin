<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
</style>
<link rel="stylesheet" href="<?=$this->css('plugins/citypicker/css/city-picker', true)?>">
<div class="page-container">
    <div class="main-content">

        <div class="panel panel-default">
            <div class="panel-body">
                <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal config-form" action="<?=$this->registry('url')?>?ctl=User_DeliveryAddress&met=save&typ=json"  data-validator-option="{stopOnError:false, timely:false}">
                    <input type="hidden" class="form-control" name="user_id" id="user_id" value="<?= @i('user_id')?>"  placeholder="<?=__('客户Id')?>" autocomplete="off" />
                    <div class="form-group flex-row">
                        <label class="col-sm-2 control-label" for="ud_name"><?=__('客户名字')?></label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="ud_name" id="ud_name" value=""  placeholder="<?=__('请输入客户名字')?>" autocomplete="off" data-rule="<?=__('客户名字')?>:required" required />
                        </div>
                    </div>
                    <div class="form-group flex-row-separator"></div>
                    <div class="form-group flex-row">
                        <label class="col-sm-2 control-label" for="ud_mobile"><?=__('手机号')?></label>
                        <div class="col-sm-10">
                            <input type="number" class="form-control" name="ud_mobile" id="ud_mobile" value=""  placeholder="<?=__('请输入手机号')?>" autocomplete="off" data-rule="<?=__('手机号')?>:required" required />
                        </div>
                    </div>
                    <div class="form-group flex-row-separator"></div>
                    <div class="form-group flex-row">
                        <label class="col-sm-2 control-label" for="district_info"><?=__('收货地址')?></label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="district_info" id="district_info" value=""  placeholder="<?=__('请输入收货地址')?>" autocomplete="off"  data-toggle="city-picker" data-rule="<?=__('收货地址')?>:required" required readonly  />
                        </div>
                    </div>
                    <div class="form-group flex-row-separator"></div>
                    <div class="form-group flex-row">
                        <label class="col-sm-2 control-label" for="ud_address"><?=__('详细地址')?></label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="ud_address" id="ud_address" value=""  placeholder="<?=__('请输入公司详细地址')?>" autocomplete="off" data-rule="<?=__('详细地址')?>:required" required />
                        </div>
                    </div>
                    <div class="form-group flex-row-separator"></div>
                    <div class="form-group flex-row">
                        <label class="col-sm-2 control-label" for="ud_postalcode"><?=__('邮政编码')?></label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="ud_postalcode" id="ud_postalcode" value=""  placeholder="<?=__('请输入邮政编码')?>" autocomplete="off" data-rule="<?=__('邮政编码')?>:required" required />
                        </div>
                    </div>
                </form>
                <div class="form-group flex-row">
                    <a type="submit" class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone" id="submit-btn">
                        <i class="fa-pencil"></i>
                        <span><?=__('保存')?></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="<?=$this->js('plugins/citypicker/js/city-picker.data', true)?>"></script>
<script src="<?=$this->js('plugins/citypicker/js/city-picker', true)?>"></script>
<script src="<?=$this->js('modules/invoicing/customer_address')?>"></script>