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
                <input type="hidden" class="input-text form-control" name="help_id" id="help_id"  placeholder="<?=__('ID')?>" autocomplete="off" />


                <div class="form-group flex-row">
                    <label class="col-2 col-form-label" for="help_title"><?=__('标题：')?></label>
                    <div class="col-9">
                        <input type="text" class="form-control" name="help_title" id="help_title"  placeholder="<?=__('标题')?>" autocomplete="off" required />
                    </div>
                    
                </div>


                <div class="form-group flex-row">
                    <label class="col-2 col-form-label" for="help_sort"><?=__('排序：')?></label>
                    <div class="col-9">
                        <input type="text" class="form-control" name="help_sort" id="help_sort"  placeholder="<?=__('排序,数字越小越靠前')?>" autocomplete="off" required />
                    </div>
                    
                </div>
               

                <div class="form-group flex-row">
                    <label class="col-2 col-form-label" for="help_info"><?=__('文章内容：')?></label>
                    <div class="col-9">
                        <textarea class="ckeditor" name="help_info" id="help_info" rows="10"></textarea>
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-2 col-form-label" for="help_info"><?=__('页面类型：')?></label>
                    <div class="col-9">
                        <select name="page_show">
                            <option value="1"><?=__('店铺')?></option>
                            <option value="2"><?=__('会员')?></option>
                            <option value="3"><?=__('供应商')?></option>
                        </select>
                    </div>

                </div>


                <div class="form-group flex-row">
                    <label class="col-2 col-form-label" for="help_url"><?=__('链接：')?></label>
                    <div class="col-9">
                        
                        <input type="text" class="form-control" name="help_url" id="help_url"  placeholder="<?=__('默认为本页面构造的网址')?>" autocomplete="off" />
                    </div>
                </div>
               
               
            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('controllers/store/store_help')?>"></script>

<script type="text/javascript" src="<?=$this->js('ckeditor/ckeditor', true)?>"></script>
<script type="text/javascript" src="<?=$this->js('ckeditor/config', true)?>"></script>

<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>

<script>

    $('a[type=submit]').click(function(){
        //需要手动更新CKEDITOR字段
        for ( instance in CKEDITOR.instances )
            CKEDITOR.instances[instance].updateElement();
        return true;
    });
</script>

