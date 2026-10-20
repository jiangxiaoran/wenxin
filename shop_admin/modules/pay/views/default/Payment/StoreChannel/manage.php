<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                
                <input type="hidden" class="form-control" name="store_id" id="store_id"  value="0"/>

                <input type="hidden" class="form-control" name="payment_channel_id" id="payment_channel_id"  placeholder="<?=__('ID')?>" autocomplete="off" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="payment_channel_code"><?=__('代码名称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="payment_channel_code" id="payment_channel_code"  placeholder="<?=__('代码名称')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="payment_channel_name"><?=__('账户名称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="payment_channel_name" id="payment_channel_name"  placeholder="<?=__('账户名称')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="payment_channel_config"><?=__('支付接口配置信息：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="payment_channel_config" id="payment_channel_config"  placeholder="<?=__('支付接口配置信息(JSON)')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="payment_channel_allow"><?=__('类型：')?></label>
                    <div class="col-8">
                        <select class="form-control selectpicker" name="payment_channel_allow" id="payment_channel_allow" style="width:100%;">
                            <option value="both" selected ><?=__('全终端使用')?></option>
                            <option value="wap"  ><?=__('移动端')?></option>
                            <option value="pc"  ><?=__('PC端')?></option>
                        </select>
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="payment_channel_wechat"><?=__('微信中是否可以使用：')?></label>
                    <div class="col-8">
                        <select class="form-control selectpicker" name="payment_channel_wechat" id="payment_channel_wechat" style="width:100%;">
                            <option value="1" selected ><?=__('启用')?></option>
                            <option value="0"  ><?=__('禁用')?></option>
                        </select>
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="payment_channel_enable"><?=__('是否启用：')?></label>
                    <div class="col-8">
                         <label class="col-form-label col-radio-label" title="<?=__('启用')?>" for="payment_channel_enable_1">
                            <input class="cbr cbr-success form-control" id="payment_channel_enable_1" name="payment_channel_enable" value="1" type="radio" checked ><?=__('启用')?></label>
                        <label class="col-form-label col-radio-label" title="<?=__('禁用')?>" for="payment_channel_enable_0"><input class="cbr cbr-success form-control" id="payment_channel_enable_0" name="payment_channel_enable" value="0" type="radio"  ><?=__('禁用')?></label>
                    </div>
                   
                </div>
                <div class="form-group flex-row hide">
                    <label class="col-3 col-form-label" for="payment_type_id"><?=__('支付方式：')?></label>
                    <div class="col-8">
                        <select class="form-control selectpicker" name="payment_type_id" id="payment_type_id" style="width:100%;">
                            <option value="1302"  ><?=__('在线支付【站内支付余额充值卡白条】')?></option><option value="1305"  ><?=__('线下支付')?></option>
                        </select>
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="payment_channel_order"><?=__('排序：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="payment_channel_order" id="payment_channel_order"  placeholder="<?=__('数字越小排序越靠前')?>" autocomplete="off" />
                    </div>
                    
                </div>
            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script type="text/javascript" src="<?=$this->js('controllers/store/store_payment_channel')?>" charset="utf-8"></script>