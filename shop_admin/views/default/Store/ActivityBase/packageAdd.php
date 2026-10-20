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
                    <label class="col-3 col-form-label" for="activity_title" title="<?=__('礼包名称')?>" data-toggle="tooltip"  ><?=__('活动名称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="activity_title" id="activity_title"  placeholder="<?=__('礼包名称')?>" autocomplete="off"  data-rule="<?=__('礼包名称')?>:required" autocomplete="off" />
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
                    <label class="col-3 col-form-label" for="is_start" title="<?=__('是否开启')?>" data-toggle="tooltip" ><?=__('是否开启：')?></label>
                    <div class="col-8">
                        <label title="固定价格" for="cut_down_type1" class="col-form-label col-radio-label"><input class="cbr cbr-success form-control" id="cut_down_type1" name="is_start" value="1" type="radio"  >是</label>
                        <label title="价格范围" for="cut_down_type2" class="col-form-label col-radio-label"><input class="cbr cbr-success form-control" id="cut_down_type2" name="is_start" value="0" type="radio" checked >否</label>
                    </div>
                    
                </div>


            </form>
        </div>
    </div>
</div>

<script src="<?=$this->js('controllers/store/store_activity_package')?>"></script>
<script>
    var date = new Date();
    $("#start_datetime").datetimepicker({
        minDate:date,
        onShow:function( ct ){

            if($('#end_datetime').val()){

                this.setOptions({
                    maxDate: (new Date(Date.parse($('#end_datetime').val().replace(/-/g, "/"))))
                })

            }else{
                this.setOptions({
                    minDate:(new Date())
                })
            }

        }
    });
    $("#end_datetime").datetimepicker({
        onShow:function( ct ){
            this.setOptions({
                minDate:$('#start_datetime').val()?(new Date(Date.parse($('#start_datetime').val().replace(/-/g, "/")))):(new Date())
            })
        }
    });
</script>
