<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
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
                <input type="hidden" class="form-control" name="help_id" id="help_id"  placeholder="<?=__('ID')?>" autocomplete="off" />

                <div class="form-group flex-row">
                    <label class="col-2 col-form-label" for="help_title"><?=__('标题：')?></label>
                    <div class="col-9">
                        <input type="text" class="form-control" name="help_title" id="help_title"  placeholder="<?=__('标题')?>" autocomplete="off" />
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-2 col-form-label" for="category_id"><?=__('所属分类：')?></label>
                    <div class="col-9">
                        <select name="category_id" id="category_id" class="form-control selectpicker">
                            <?php foreach ($data['category'] as $key => $row ) { ?>
                                <option value="<?=$row['category_id']?>"><?=$row['category_name']?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>

                <div class="form-group flex-row ">
                    <label class="col-2 col-form-label" for="help_type"><?=__('帮助类型：')?></label>
                    <div class="col-9">
                        
                        <label class="col-form-label col-radio-label" title="<?=__('用户帮助')?>" for="help_type_1">
                            <input class="cbr cbr-success form-control" id="help_type_1" name="help_type" value="1" type="radio" checked ><?=__('用户帮助')?>
                        </label>
                        
                        <label class="col-form-label col-radio-label" title="<?=__('商家帮助')?>" for="help_type_2">
                            <input class="cbr cbr-success form-control" id="help_type_2" name="help_type" value="2" type="radio"  ><?=__('商家帮助')?>
                        </label>

                        <label class="col-form-label col-radio-label" title="<?=__('骑手帮助')?>" for="help_type_3">
                            <input class="cbr cbr-success form-control" id="help_type_3" name="help_type" value="3" type="radio"  ><?=__('骑手帮助')?>
                        </label>
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-2 col-form-label" for="help_sort"><?=__('排序：')?></label>
                    <div class="col-9">
                        <input type="text" class="form-control" name="help_sort" id="help_sort"  placeholder="<?=__('排序,数字越小越靠前')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-2 col-form-label" for="help_status"><?=__('是否启用：')?></label>

                    <div class="col-9">

                        <label class="col-form-label col-radio-label" title="<?=__('启用')?>" for="help_status_1"><input class="cbr cbr-success form-control" id="help_status_1" name="help_status" value="1" type="radio" checked ><?=__('启用')?></label><label class="col-form-label col-radio-label" title="<?=__('关闭')?>" for="help_status_2"><input class="cbr cbr-success form-control" id="help_status_2" name="help_status" value="0" type="radio"  ><?=__('关闭')?></label>

                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-2 col-form-label" for="help_content"><?=__('帮助内容：')?></label>
                    <div class="col-10">
                        <textarea class="ckeditor" name="help_content" id="help_content" rows="10"></textarea>
                    </div>
                    
                </div>
                
            </form>
        </div>
    </div>
</div>

<script src="<?=$this->js('bootstrap-select', true)?>"></script>

<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>

<script src="<?=$this->js('modules/catering/help')?>"></script>

<script type="text/javascript" src="<?=$this->js('ckeditor/ckeditor', true)?>"></script>
<script type="text/javascript" src="<?=$this->js('ckeditor/config', true)?>"></script>

<script>
    $('a[type=submit]').click(function(){
        //需要手动更新CKEDITOR字段
        console.log( CKEDITOR.instances );

        console.log( 11111 );

        for ( instance in CKEDITOR.instances )

            console.log( CKEDITOR.instances );
            CKEDITOR.instances[instance].updateElement();
        return true;
    });
</script>
