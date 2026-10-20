<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="nav_id" id="nav_id"  placeholder="<?=__('导航ID')?>" autocomplete="off" />
                <input type="hidden" class="form-control" name="nav_for" id="nav_for"  value="<?=i('nav_for')?>" />

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="nav_title"><?=__('导航标题：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="nav_title" id="nav_title"  placeholder="<?=__('导航标题')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="nav_url"><?=__('导航链接：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="nav_url" id="nav_url"  placeholder="<?=__('导航链接(HTML)')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="nav_position"><?=__('展示位置：')?></label>
                    <div class="col-8">
                        <label title="<?=__('头部')?>" for="nav_position_0" class="col-form-label col-radio-label"><input class="cbr cbr-success form-control" id="nav_position_0" name="nav_position" value="0" type="radio" checked ><?=__('头部显示')?></label>
                        <label title="<?=__('中部')?>" for="nav_position_1" class="col-form-label col-radio-label"><input class="cbr cbr-success form-control" id="nav_position_1" name="nav_position" value="1" type="radio"  ><?=__('中部显示')?></label>
                       
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="nav_target_blank"><?=__('新窗口打开：')?></label>
                    <div class="col-8">
            
                        <label title="<?=__('启用')?>" for="nav_target_blank_1" class="col-form-label col-radio-label"><input class="cbr cbr-success form-control" id="nav_target_blank_1" name="nav_target_blank" value="1" type="radio" checked><?=__('启用')?></label>
                        <label title="<?=__('停用')?>" for="nav_target_blank_0" class="col-form-label col-radio-label"><input class="cbr cbr-success form-control" id="nav_target_blank_0" name="nav_target_blank" value="0" type="radio" ><?=__('停用')?></label>

                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="nav_dropdown_menu"><?=__('导航下拉内容：')?></label>
                    <div class="col-8">
                        <textarea type="text" class="form-control autosize" name="nav_dropdown_menu" id="nav_dropdown_menu"  placeholder="<?=__('导航下拉内容(HTML)')?>" autocomplete="off" style="height: 100px;"></textarea>
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="nav_order"><?=__('排序：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="nav_order" id="nav_order"  placeholder="<?=__('排序,数字越小越靠前')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="nav_enable"><?=__('是否启用：')?></label>
                    <div class="col-8">

                        <label title="<?=__('启用')?>" for="nav_enable_1" class="col-form-label"><input class="cbr cbr-success form-control" id="nav_enable_1" name="nav_enable" value="1" type="radio" checked ><?=__('启用')?></label>&nbsp;&nbsp;&nbsp;&nbsp;
                        <label title="<?=__('停用')?>" for="nav_enable_0" class="col-form-label"><input class="cbr cbr-success form-control" id="nav_enable_0" name="nav_enable" value="0" type="radio"  ><?=__('停用')?></label>


                    </div>
                    
                </div>
            </form>
        </div>
    </div>
</div>

<script src="<?=$this->js('controllers/base/base_site_nav')?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload')?>"></script>
<script>
    $(function(){
        $('#nav_image_src').attr('src',$('#nav_image').val());
    })
</script>