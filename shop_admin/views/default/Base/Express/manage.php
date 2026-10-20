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
                <input type="hidden" class="form-control" name="express_id" id="express_id"   />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="express_name"><?=__('快递公司：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="express_name" id="express_name"  placeholder="<?=__('快递公司')?>" autocomplete="off" required />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="express_pinyin"><?=__('快递公司代码：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="express_pinyin" id="express_pinyin"  placeholder="<?=__('快递公司代码')?>" autocomplete="off" required />
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="express_code"><?=__('严选快递公司代码：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="express_code" id="express_code"  placeholder="<?=__('严选快递公司代码')?>" autocomplete="off" required />
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="express_benlai"><?=__('本来生活快递公司代码：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="express_benlai" id="express_benlai"  placeholder="<?=__('本来生活快递公司代码')?>" autocomplete="off" required />
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="express_order"><?=__('排序：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="express_order" id="express_order"  placeholder="<?=__('排序,数字越小越靠前')?>" autocomplete="off" />
                    </div>
                    
                </div>
            
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="express_enable"><?=__('是否启用：')?></label>
                    <div class="col-8">
                        <label class="col-form-label col-radio-label" title="<?=__('启用')?>" for="express_enable_1">
                            <input class="cbr cbr-success form-control" id="express_enable_1" name="express_enable" value="1" type="radio"  ><?=__('启用')?>
                        </label>
                        <label class="col-form-label col-radio-label" title="<?=__('禁用')?>" for="express_enable_0">
                            <input class="cbr cbr-success form-control" id="express_enable_0" name="express_enable" value="0" type="radio" checked ><?=__('禁用')?>
                        </label>
                    </div>
                    
                </div>

            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('/controllers/base/base_express')?>"></script>