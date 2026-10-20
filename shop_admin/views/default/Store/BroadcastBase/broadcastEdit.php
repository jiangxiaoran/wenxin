<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
       
    }
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">

            <input type="hidden" class="form-control" name="broadcast_id" id="broadcast_id"  autocomplete="off" />
            <input type="hidden" name="broadcast_id" value= >

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="broadcast_title"><?=__('直播标题')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="broadcast_title" id="broadcast_title"  placeholder="<?=__('直播标题')?>" autocomplete="off" />
                    </div>
                </div>
                  <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="broadcast_image"><?=__('直播图标：')?></label>
                    <div class="col-8">
                        <div class="inline">
                            <a href="#"  data-toggle="image" class="img-thumbnail picture_upload_replace" id="broadcast_image_upload_replace_id" data-target="broadcast_image">
                                <input type="hidden" class="form-control" name="broadcast_image" id="broadcast_image"
                                       value="" placeholder="直播图标" autocomplete="off"/>
                                <img src=""  data-placeholder="" width="120" height="120" data-toggle="tooltip" /></a>
                            <p class="help-block">120 * 120</p>
                        </div>
                        <div class="btn btn-default btn-primary J_choosePic"><?=__('从图片空间选择')?></div>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="broadcast_start_time" title="<?=__('开始时间发布之后不能修改')?>" data-toggle="tooltip"><?=__('直播开始时间')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="broadcast_start_time" id="broadcast_start_time" data-format="Y-m-d"  placeholder="<?=__('直播开始时间')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="broadcast_end_time" title="<?=__('开始时间发布之后不能修改')?>" data-toggle="tooltip"><?=__('直播结束时间')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="broadcast_end_time" id="broadcast_end_time" data-format="Y-m-d"   placeholder="<?=__('活动结束时间')?>" autocomplete="off"   />
                    </div>
                </div>
                 <div class="form-group flex-row">
                 <input type="hidden" id="anchor_id" value="" name="">
                    <label class="col-3 col-form-label" for=""><?=__('选择主播')?></label>
                    <div class="col-8">
                         <select id="select" name="anchor_id" style="width: 180px; padding: 2px 0;"  >
                            <option >请选择主播</option>
                        </select>
                    </div>
                </div>
             <input type="hidden" class="form-control" name="admin_name" id="admin_name" autocomplete="off" value="admin" />
             
                        <input type="hidden" class="form-control" name="admin_pwd" id="admin_pwd"   autocomplete="off"  value="admin123456" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for=""><?=__('直播简介')?></label>
                    <div class="col-8">
                        <textarea class="form-control" name="broadcast_desc" id="broadcast_desc"  placeholder="<?=__('直播简介')?>" autocomplete="off"  ></textarea>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for=""><?=__('虚拟在线人数')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="online" id="online"  placeholder="<?=__('虚拟在线人数')?>" autocomplete="off"  >
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for=""><?=__('直播状态')?></label>
                    <div class="col-8">
                        <input type="hidden" id="status" value="" name="">
                        <select name="status" id="select2" style="width: 180px; padding: 2px 0;"  >
                            <option value="0">关闭直播</option>
                            <option value="1">开启直播</option>
                        </select>
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for=""><?=__('录播地址')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" id="play_url" name="play_url"  placeholder="<?=__('请输入录播地址')?>" autocomplete="off" />
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
<script>
    $("#broadcast_start_time").datetimepicker();
    $("#broadcast_end_time").datetimepicker();
</script>
<script src="<?=$this->js('controllers/store/store_broadcast_base')?>"></script> 
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script type="text/javascript">
    $(function(){
        var anchor_id=$("#anchor_id").val();
        var status=$("#status").val();
        $("#select2 ").get(0).selectedIndex=status;
        $.ajax({
            type:"GET",
            url:SYS.CONFIG.index_url+"?mdu=&ctl=Store_BroadcastAnchor&met=lists&typ=json",
            dataType:"json",
            success:function(data){
                for(var i=0;i<data.data.items.length;i++){
                       var newOption = document.createElement("option");
                    if(data.data.items[i].anchor_id==anchor_id)
                    {
                     newOption.selected="selected";
                    } 
               newOption.text=data.data.items[i].anchor_name;
               newOption.value=data.data.items[i].anchor_id;

           document.getElementById("select").add(newOption);
            }
                }
               
        })
    })

</script>
