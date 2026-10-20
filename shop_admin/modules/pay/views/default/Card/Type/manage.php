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
                <input type="hidden" class="form-control" name="card_type_id" id="card_type_id"  placeholder="<?=__('类型编号')?>" autocomplete="off" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="card_type_name"><?=__('充值卡名称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="card_type_name" id="card_type_name"   required  placeholder="<?=__('充值卡名称')?>" autocomplete="off" />
                    </div>

                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="card_type_card"><?=__('充值卡额度：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="card_type_card" id="card_type_card" required  placeholder="<?=__('充值卡额度')?>" autocomplete="off" />
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="card_type_desc"><?=__('类型描述：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="card_type_desc" id="card_type_desc" required  placeholder="<?=__('类型描述')?>" autocomplete="off" />
                    </div>

                </div>

			          	<div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="card_type_starttime"><?=__('有效开始时间：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control  datepicker" name="card_type_starttime" required id="card_type_starttime" data-format="Y-m-d H:i:s" data-timepicker="true" placeholder="<?=__('有效开始时间')?>" autocomplete="off">
                    </div>

                </div>

				        <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="card_type_endtime"><?=__('有效结束时间：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control  datepicker" name="card_type_endtime" required id="card_type_endtime" data-format="Y-m-d H:i:s" data-timepicker="true" placeholder="<?=__('有效结束时间')?>" autocomplete="off">
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="card_type_image"><?=__('卡片logo')?>：</label>
                    <div class="col-8">
                        <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="card_type_image_id" data-target="card_type_image">
                            <input type="hidden" class="form-control" name="card_type_image" id="card_type_image"
                                   value="" placeholder="卡片logo" autocomplete="off"/>
                            <img src=""  id="card_type_image_src" data-placeholder="" width="100" height="100" /></a>
                    </div>

                </div>

            </form>
        </div>
    </div>
</div>

<script src="<?=$this->js('modules/pay/card_type')?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>
<script>
    $(function(){
        $('#card_type_image_src').attr('src',$('#card_type_image').val());
    })
</script>
