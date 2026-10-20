<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
        color: #9fff9e;

    }
    .form-control1{
        display: inline;
        width: 40%;
        color: #495057;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid #ebedf2;
        border-radius: 4px;
        padding: 6px 12px;
    }
    .form-control2{
        display: inline;
        width: 40%;
        color: #495057;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid #ebedf2;
        border-radius: 4px;
        padding: 13px 13px;
    }
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main row">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" data-validator-option="{stopOnError:false, timely:false}">
                <input type="hidden" class="form-control" name="activity_id" id="activity_id"  placeholder="<?=__('活动编号')?>" autocomplete="off" />
                <?php if(@i('activity_type_id')):?>
                    <input type="hidden" name="activity_type_id" value="<?=i('activity_type_id')?>" />
                <?php endif;?>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_title" title="<?=__('活动标题')?>" data-toggle="tooltip" ><?=__('活动标题')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="activity_title" id="activity_title"  placeholder="<?=__('活动标题')?>" data-rule="<?=__('活动标题')?>:required" required autocomplete="off" />
                    </div>

                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_starttime" title="<?=__('活动开始日期')?>" data-toggle="tooltip" ><?=__('活动开始日期：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control " name="activity_starttime" id="start_datetime" <?php if(i('activity_id')){ echo 'disabled';}?> placeholder="<?=__('活动开始日期')?>" data-rule="<?=__('活动开始日期')?>:required" required autocomplete="off" />
                    </div>

                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_endtime" title="<?=__('活动结束日期')?>" data-toggle="tooltip" ><?=__('活动结束日期：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="activity_endtime" id="end_datetime"  placeholder="<?=__('活动结束日期')?>" <?php if(i('activity_id')){ echo 'disabled';}?> data-rule="<?=__('活动结束日期')?>:required" required autocomplete="off" />

                    </div>

                </div>
                <div style="height: 10px;"></div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_remark" title="<?=__('活动场次')?>" data-toggle="tooltip" ><?=__('活动场次')?></label>
                    <div class="col-8" >
                        <input type="radio" name="activity_remark" id="activity_remark" value="00:00:00" ><a href="javascript:void(0);" class="form-control2" >0点场次</a>&nbsp;&nbsp;&nbsp;
                        <input type="radio" name="activity_remark" id="activity_remark" value="02:00:00" ><a href="javascript:void(0);" class="form-control2" >2点场次</a>&nbsp;&nbsp;&nbsp;
                        <input type="radio" name="activity_remark" id="activity_remark" value="04:00:00" ><a href="javascript:void(0);" class="form-control2" >4点场次</a>&nbsp;&nbsp;&nbsp;
                        <input type="radio"  checked="checked" name="activity_remark" id="activity_remark" value="06:00:00" ><a href="javascript:void(0);" class="form-control2" >6点场次</a>&nbsp;&nbsp;&nbsp;
                      <br> <br> <br>
                        <input type="radio" name="activity_remark" id="activity_remark" value="08:00:00" ><a href="javascript:void(0);" class="form-control2" >8点场次</a>&nbsp;&nbsp;&nbsp;
                        <input type="radio" name="activity_remark" id="activity_remark" value="10:00:00" ><a href="javascript:void(0);" class="form-control2" >10点场次</a>&nbsp;&nbsp;&nbsp;
                        <input type="radio" name="activity_remark" id="activity_remark" value="12:00:00" > <a href="javascript:void(0);" class="form-control2" >12点场次</a>&nbsp;&nbsp;&nbsp;
                        <input type="radio" name="activity_remark" id="activity_remark" value="14:00:00" ><a href="javascript:void(0);" class="form-control2" >14点场次</a>&nbsp;&nbsp;&nbsp;
                        <br> <br> <br>
                        <input type="radio" name="activity_remark" id="activity_remark" value="16:00:00" ><a href="javascript:void(0);" class="form-control2" >16点场次</a>&nbsp;&nbsp;&nbsp;
                        <input type="radio" name="activity_remark" id="activity_remark" value="18:00:00" ><a href="javascript:void(0);" class="form-control2" >18点场次</a>&nbsp;&nbsp;&nbsp;
                        <input type="radio" name="activity_remark" id="activity_remark" value="20:00:00" ><a href="javascript:void(0);" class="form-control2" >20点场次</a>&nbsp;&nbsp;&nbsp;
                        <input type="radio" name="activity_remark" id="activity_remark" value="22:00:00" ><a href="javascript:void(0);" class="form-control2" >22点场次</a>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>
<script>
    $("#start_datetime").datetimepicker(
        {
            weekStart: 1,
            todayBtn:  1,
            autoclose: 1,
            todayHighlight: 1,
            startView: 2,
            forceParse: 0,
            showMeridian: 1,
            format: "Y-m-d "
        });
    $("#end_datetime").datetimepicker(
        {
            weekStart: 1,
            todayBtn:  1,
            autoclose: 1,
            todayHighlight: 1,
            startView: 2,
            forceParse: 0,
            showMeridian: 1,
            format: "Y-m-d "
        });
</script>
<script src="<?=$this->js('modules/seller/store_activity_flashsale_item')?>"></script>
<script src="<?=$this->js('modules/seller/store_activity_base')?>"></script>