<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
       
    }
    .ui_main{
    width: 700px !important;
    height: 550px !important;
    }
    /*table.ui_border, table.ui_dialog{
            width: 560px;
    height: 520px;
    }
    .ui_dialog tbody tr:nth-child(1){
         height:0;
    }*/
      .input-radio {
              margin: 1em 0;
              display:inline-block;
        }
        .input-radio input[type="radio"] {
            opacity: 0;
        }
        .input-radio input[type="radio"] + label{
            position: relative;
              cursor: pointer;
        }
        .input-radio input[type="radio"] + label::before{
            content: '';
            position: absolute;
            left: -24px;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            border: 1px solid #999;
        }
        .input-radio input[type="radio"] + label::after{
            content: '';
            position: absolute;
            left: -21px;
            top: 3px;
            border-radius: 50%;
            width: 12px;
            height: 12px;
        }
        .input-radio input[type="radio"]:checked + label::before{
            border: 1px solid #24B7E5;
            box-shadow: 0 0 6px #24B7E5;
            transition: all .3s;
        }
        .input-radio input[type="radio"]:checked + label::after{
            background:#24B7E5;
              transition: all .5s;
        } 
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                   <input type="hidden" name="anchor_id" id="anchor_id" value="" >
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="anchor_name"><?=__('主播名称')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="anchor_name" id="anchor_name"  placeholder="<?=__('主播名称')?>" autocomplete="off" />
                    </div>
                </div>
                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="anchor_image"><?=__('主播头像')?></label>
                    <div class="col-8">
                        <div class="inline">
                            <a href="#"  data-toggle="image" class="img-thumbnail picture_upload_replace" id="broadcast_image_upload_replace_id" data-target="anchor_image">
                                <input type="hidden" class="form-control" name="anchor_image" id="anchor_image"
                                       value="" placeholder="主播头像" autocomplete="off"/>
                                <img src=""  data-placeholder="" width="120" height="120" data-toggle="tooltip" /></a>
                            <p class="help-block">120 * 120</p>
                        </div>
                        <div class="btn btn-default btn-primary J_choosePic"><?=__('从图片空间选择')?></div>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="anchor_age"><?=__('主播年龄')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="anchor_age" id="anchor_age"  placeholder="<?=__('主播年龄')?>" autocomplete="off" />
                    </div>
                </div>
                    <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="anchor_sex"><?=__('主播性别')?></label>
                    <div class="col-8">
              &nbsp;&nbsp;
                       <div class="input-radio">
                      <!-- 选中状态添加 checked 属性 -->
                       <input id="apple" type="radio" name="anchor_sex"  value="女" checked />
                       <label for="apple">女</label>
                      </div>
                      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                      <div class="input-radio">
                      <input id="banana" type="radio" name="anchor_sex" value="男" />
                      <label for="banana">男</label>
                        </div>
                    </div>
                </div>              
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for=""><?=__('主播介绍')?></label>
                    <div class="col-8">
                        <textarea class="form-control" name="anchor_desc" id="anchor_desc"  placeholder="<?=__('主播介绍')?>" autocomplete="off"  ></textarea>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
<!-- <script>
    $("#start_datetime").datetimepicker();
    $("#end_datetime").datetimepicker();
</script> -->
<script src="<?=$this->js('controllers/store/store_broadcast_anchor')?>"></script> 
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>