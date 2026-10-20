<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
    background-color: white;
}
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form"  data-validator-option="{stopOnError:false, timely:false}"  >
                <input type="hidden" class="form-control" name="activity_id" id="activity_id" value="<?=i('activity_id')?>"  placeholder="<?=__('活动编号')?>" autocomplete="off" />
                    
                <?php if(@i('activity_type_id')):?>
                    <input type="hidden" name="activity_type_id" value="<?=i('activity_type_id')?>">
                <?php endif;?>

                 <input type="hidden" name="action" value="edit">

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_title" title="<?=__('活动名称')?>" data-toggle="tooltip"  ><?=__('活动名称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="activity_title" id="activity_title"  placeholder="<?=__('活动名称')?>" autocomplete="off" required  data-rule="<?=__('礼包名称')?>:required" autocomplete="off" />
                    </div>
                 
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_starttime" title="<?=__('开始时间发布之后不能修改')?>" data-toggle="tooltip" ><?=__('活动开始时间：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control " name="activity_starttime" id="start_datetime" <?php if(i('activity_id')){ echo 'disabled';}?> placeholder="<?=__('活动开始时间')?>" data-rule="<?=__('活动开始时间')?>:required" required autocomplete="off" />
                    </div>
                   
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_endtime" title="<?=__('结束时间发布之后不能修改')?>" data-toggle="tooltip" ><?=__('活动结束时间：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="activity_endtime" id="end_datetime"  placeholder="<?=__('活动结束时间')?>" <?php if(i('activity_id')){ echo 'disabled';}?> data-rule="<?=__('活动结束时间')?>:required" required autocomplete="off" />
                    
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_type_introduce" title="<?=__('活动规则')?>" data-toggle="tooltip"  ><?=__('活动规则：')?></label>
                    <div class="col-8">
                        <textarea  required name="activity_type_introduce" cols="60" rows="5" id="activity_type_introduce"></textarea>
                    </div>

                </div>


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="share_img"><?=__('分享图片：')?></label>
                    <div class="col-8">
                        <a href="#"  data-toggle="image" class="img-thumbnail picture_upload_replace" id="voucher_image_upload_replace_id" data-target="share_img">
                            <input type="hidden" class="form-control" name="share_img" id="share_img" value="<?=$this->img('image.png', true)?>" />
                            <img  src="<?=$this->img('image.png', true)?>"  width="64" height="64"   data-toggle="tooltip" data-container="body" />
                        </a>
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="share_title" title="<?=__('分享标题')?>" data-toggle="tooltip"  ><?=__('分享标题：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="share_title" id="share_title"  placeholder="<?=__('分享标题')?>" autocomplete="off" required  autocomplete="off" />
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="share_desc" title="<?=__('分享描述')?>" data-toggle="tooltip"  ><?=__('分享描述：')?></label>
                    <div class="col-8">
                        <textarea  required name="share_desc" cols="60" rows="5" id="share_desc"></textarea>
                    </div>

                </div>


            </form>
        </div>
    </div>
</div>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script src="<?=$this->js('controllers/store/store_activity_info')?>"></script>
<script>
$("#start_datetime").datetimepicker();
$("#end_datetime").datetimepicker();
</script>