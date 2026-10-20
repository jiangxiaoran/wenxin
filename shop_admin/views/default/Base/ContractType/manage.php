<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="contract_type_id" id="contract_type_id"  placeholder="<?=__('消费者保障id')?>"  autocomplete="off" />
                   
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="contract_type_name"><?=__('保障名称')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="contract_type_name" id="contract_type_name"  placeholder="<?=__('消费者保障名称')?>"  autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="contract_type_text"><?=__('保障描述')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="contract_type_text" id="contract_type_text"  placeholder="<?=__('消费者保障描述')?>"  autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="contract_type_deposit"><?=__('保证金')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="contract_type_deposit" id="contract_type_deposit"  placeholder="<?=__('保证金')?>"  autocomplete="off" />
                    </div>
                </div>


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="contract_type_url"><?=__('链接地址')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="contract_type_url" id="contract_type_url"  placeholder="<?=__('说明文章链接地址')?>"  autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="contract_type_order"><?=__('排序')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="contract_type_order" id="contract_type_order"  placeholder="<?=__('排序,数字越小越靠前')?>"  autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                     <label class="col-3 col-form-label" for="contract_type_enable"><?=__('状态')?></label>
                    
                    <div class="col-8">
                        <input id="contract_type_enable" name="contract_type_enable" type="checkbox" value="1" checked="checked" data-on-text="开启" data-off-text="关闭">
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-sm-2 control-label" for="contract_type_icon"><?=__('保障图标')?></label>
                    <div class="col-8">
                        <div class="col-sm-10">
                            <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="contract_type_icon_id" data-target="contract_type_icon">
                                <input type="hidden" class="form-control" name="contract_type_icon" id="contract_type_icon"
                                       value="" placeholder="卡片logo" autocomplete="off"/>
                                <img src=""  id="contract_type_icon_src" data-placeholder="" width="100" height="100" /></a>
                        </div>
                    </div>
                </div>


            </form>
        </div>
    </div>
</div>

<script src="<?=$this->js('controllers/base/base_contract_type')?>"></script>

<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script>
    $(function(){

        $('#contract_type_icon_src').attr('src',$('#contract_type_icon').val());

    })
</script>