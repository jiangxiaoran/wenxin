<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">

            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal">
                <input type="hidden" class="form-control" name="store_id" id="store_id" value="<?= @$data['store_id'] ?>"  placeholder="<?=__('产品SPU-定为SPU编号')?>" autocomplete="off" />


                <select class="select2" id="store_state_id" name="store_state_id">
                    <option value="0"><?=__('选择开通状态')?></option>
                    <option value="3210"><?=__('待完善资料')?></option>
                    <option value="3220"><?=__('等待审核')?></option>
                    <option value="3230"><?=__('资料审核没有通过')?></option>
                    <option value="3240"><?=__('资料审核通过')?></option>
                </select>
                <p>如审核没通过请填写原因:</p>
                <p><textarea name="store_check_results" id="store_check_results" cols="55" rows="8"></textarea><p>

            </form>
        </div>
    </div>
</div>

<script src="<?=$this->js('controllers/store/store_base')?>"></script>
<script>
    store_state_id = 0;
    store_check_results = "";
    $(document).on('change', "#store_state_id", function () {
       store_state_id = $(this).children('option:selected').val();
    });
    $("#store_check_results").blur(function(){
        store_check_results = $("#store_check_results").val();
    });
</script>