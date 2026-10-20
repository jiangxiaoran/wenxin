<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<link rel="stylesheet" href="<?=$this->css('plugins/citypicker/css/city-picker', true)?>">
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="input-text form-control" name="user_id" id="user_id"  placeholder="<?=__('用户id')?>" autocomplete="off" />
                
                <div class="form-section">
                    <input type="hidden"  id="user_is_ca" name="user_is_ca" value="1">
                </div>
                <div class="form-section col-sm-6">
                    <input type="text" class="input-text form-control" name="ca_district_info" id="ca_district_info" value=""  placeholder="<?=__('公司所在地')?>" autocomplete="off"  data-toggle="city-picker" data-rule="<?=__('所在地区')?>:required" required readonly style="width: 100%"   data-level="city" />
                    <input type="text" class="input-text form-control hide" name="ca_district_id" id="ca_district_id" value=""  />
                </div>
            </form>
        </div>
    </div>
</div>

<script src="<?=$this->js('plugins/citypicker/js/city-picker.data', true)?>"></script>
<script src="<?=$this->js('plugins/citypicker/js/city-picker', true)?>"></script>

<script src="<?=$this->js('controllers/distribution/user')?>"></script>

<script>
  $('#ca_district_info').on("cp:updated", function () {
    var code = $(this).data('citypicker').getCode();
    $('#ca_district_id').val(code);
  });
</script>