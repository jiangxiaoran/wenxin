<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">

            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal">
                <input type="hidden" class="form-control" name="store_id" id="store_id" value="<?= @$data['store_id'] ?>"  placeholder="" autocomplete="off" />


                <select class="select2" id="store_state_id" name="store_state_id">
                    <option value="0"><?=__('选择审核状态')?></option>
<!--                    <option value="3210">--><?//=__('待完善资料')?><!--</option>-->
                    <option value="3220"><?=__('等待审核')?></option>
                    <option value="3230"><?=__('审核不通过')?></option>
                    <option value="3240"><?=__('审核通过')?></option>
                </select>

            </form>
        </div>
    </div>
</div>

<script src="<?=$this->js('controllers/store/micro_base')?>"></script>
<script>
    store_state_id = 0;
    $(document).on('change', "#store_state_id", function () {
       store_state_id = $(this).children('option:selected').val();
    });
</script>