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
                    <label class="col-3 col-form-label" for="subsite_id"><?=__('选择分站：')?></label>
                    <div class="col-8">
                         
                         <select class="selectpicker orm-control" id="subsite_id" name="subsite_id" style="width: 200px">
                        <?php foreach ($data['data']['items'] as $key => $row ) { ?>
                            <option value="<?=$row['subsite_id']?>" <?php if( $row['subsite_id'] == i('subsite_id')){?> checked <?php } ?>><?=$row['subsite_name']?></option>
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
    subsite_id = <?=i('subsite_id',0)?>;
    $(document).on('change', "#subsite_id", function () {
       subsite_id = $(this).children('option:selected').val();
    });
</script>