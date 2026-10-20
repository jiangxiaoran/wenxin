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

            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal">
                <input type="hidden" class="form-control" name="store_id" id="store_id" value="<?= @$data['store_id'] ?>"  placeholder="产品SPU-定为SPU编号" autocomplete="off" />

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_id"><?=__('选择管理员：')?></label>
                    <div class="col-8">
                        
                        <select class="selectpicker orm-control" id="user_id" name="user_id" style="width: 200px">
                            <option value="0" >请选择管理员</option>
                        <?php foreach ($data as $key => $row ) { ?>
                            <option value="<?=$row['user_id']?>" <?php if( $row['subsite_id'] == i('subsite_id')){?> selected="selected" <?php } ?>><?=$row['user_account']?></option>
                        <?php } ?>
                        </select>

                    </div>
                   
                </div>

            </form>
        </div>
    </div>
</div>

<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>

<script src="<?=$this->js('controllers/store/store_base')?>"></script>
<script>
    user_id = <?=i('user_id',0)?>;
    $(document).on('change', "#user_id", function () {
       user_id = $(this).children('option:selected').val();
    });
</script>