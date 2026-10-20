<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<style type="text/css">
    .flex {
        display: flex;
        align-items: center;
    }
    .wavy-line {
        color: #ccc;
        margin: 0 5px;
    }
    .calendar {
        width: 24px;
        height: 24px;
        position: absolute;
        right: 5px;
        top: 6px;
        background-image: url(<?=$this->img('calendar.png')?>);
        background-repeat: no-repeat;
        background-size: 100%;
        opacity: .7;
    }
    .relative {
        position: relative;
    }
    .red {
        color: red;
        margin-right: 5px;
    }
    .form-wraper {
        color: #333;
        padding: 20px 30px;
        width: 900px;
    }
    .form-group {
        display: flex;
        margin:20px 0;
    }
    .form-group .control-label {
        width: 120px;
        text-align: right;
        color: #333;
    }
    .form-group .form-input {
        margin-left: 20px;
    }
    .form-group .form-control {
        border:1px solid #ccc;
    } 

    .form-group .form-input input {
        width: 200px;
    }

    .form-group .form-input textarea {
        width: 500px;
        height: 100px;
    }

    .form-group .form-input .help {
        margin-top: 5px; 
    }
    .form-group .btn-group {
        margin: 0 auto;
    }
</style>
<link rel="stylesheet" type="text/css" href="<?=$this->css('plugins/validator/jquery.validator',true)?>" />

<script type="text/javascript" src="<?=$this->js('plugins/validator/jquery.validator',true)?>"></script>
<script type="text/javascript" src="<?=$this->js('plugins/validator/local/zh_CN',true)?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script type="text/javascript">
 var activity_type_id = "<?=$_REQUEST['activity_type_id']?>" ;
</script>

<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-8">

                    <ol class="breadcrumb">
                        <li>
                            营销
                        </li>
                        <li>
                            <strong>
                                <?php
                                $activity = array(
                                    "1101"=>__("加价购"),
                                    "1103"=>__("限时折扣"),
                                    "1107"=>__("满减"),
                                    "1102"=>__("满即送"),
                                    "1109"=>__("积分兑换"),
                                    "1105"=>__("店铺代金券"),
                                    "1123"=>__("拼团"),
                                    "1124"=>__("砍价"),
                                    '1122'=>__("限时秒杀"),
                                    '1132'=>__("红包"),
                                    '1133'=>__("新人红包"),
                                    '1142'=>__("预售"),
                                    );
                                ?>
                                <?=@$activity[$_REQUEST['activity_type_id']]?>
                            </strong>
                        </li>
                        
                    </ol>
                </div>
                
            </div>
        </section>

        <div class="content-wrap">
            <div class="form-wraper">
                <form id="form" class="form-horizontal" role="form">
                    <input type="hidden" name="activity_type_id" value="<?=i('activity_type_id')?>">
                    <input type="hidden" id="activity_data_id" name="activity_data_id" value="<?=$data['activity_data_id']?>">

                    <h3>基础配置</h3>
                    <div class="form-group">
                        <label  class="control-label"><i class="red">*</i>活动标题</label>
                        <div class="form-input">
                           <input type="input" class="form-control" id="activity_title" name="activity_title" placeholder="请输入名字" value="<?=$data['activity_title']?>">
                          
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="activity_time" class="control-label"><i class="red">*</i>活动时间</label>
                        <div class="form-input flex">
                            
                            <span class="relative">
                                <input type='input' class='form-control' readonly id="activity_starttime" name='activity_starttime' value="<?=$data['activity_starttime']?>"  >
                                <i class="calendar"></i>
                            </span>
                            <span class="wavy-line">——</span>
                            <span class="relative">
                                <input type='input' class='form-control'  readonly id="activity_endtime" name='activity_endtime' value="<?=$data['activity_endtime']?>"  >
                                <i class="calendar"></i>
                            </span>
                            
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="activity_desc" class="control-label"><i class="red">*</i>活动规则</label>
                        <div class="form-input">
                            <textarea id="activity_desc" name="activity_desc" class="form-control"><?=$data['activity_desc']?></textarea>
                        </div>
                    </div>
                    
                    <h3>分享配置</h3>
                    <div class="form-group">
                        <label for="firstname" class="control-label"><i class="red">*</i>分享图片</label>
                        <div class="form-input">
                           <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="share_image" data-target="activity_share_image">
                                <input type="hidden" name="activity_share_image" id="activity_share_image"   value="<?=$data['activity_share_image']?>"/>
                                <img  src="<?= $data['activity_share_image'] ? $data['activity_share_image'] : $this->img('image.png', true)?>"  width="80" height="80"   data-toggle="tooltip" data-container="body" />
                            </a>
                           <div class="help">建议上传80*80px大小图片</div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="activity_share_title" class="control-label"><i class="red">*</i>分享标题</label>
                        <div class="form-input">
                           <input type="text" id="activity_share_title" name="activity_share_title" class="form-control"  placeholder="请输入分享标题" value="<?=$data['activity_share_title']?>">

                        </div>
                    </div>

                    <div class="form-group">
                        <label for="activity_share_desc" class="control-label"><i class="red">*</i>分享描述</label>
                        <div class="form-input">
<textarea id="activity_share_desc" name="activity_share_desc" class="form-control"><?=$data['activity_share_desc']?></textarea>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="btn-group">
                            <button type="submit" class="btn btn-default btn-primary" style="margin-right: 20px">确定</button>
                            
                            <a class="btn btn-default" id="btn-back">取消</a>
                           
        
                        </div>
                    </div>

                </form>



            </div>
        </div>

    </div>
</div>

<script type="text/javascript">
    $(function(){
        App = {
            init(){
                this.initDom();
                this.validator();
                this.initEvent();
            },
            initDom(){
                var date = new Date();
                $("#activity_starttime").datetimepicker({
                    minDate:date,
                    onShow:function( ct ){

                        if($('#activity_endtime').val()){
                              
                            this.setOptions({
                               maxDate: (new Date(Date.parse($('#activity_endtime').val().replace(/-/g, "/"))))
                            })

                        }else{
                           this.setOptions({
                              minDate:(new Date())
                            })
                        }

                    }
                });
                $("#activity_endtime").datetimepicker({
                    onShow:function( ct ){
                       this.setOptions({
                          minDate:$('#activity_starttime').val()?(new Date(Date.parse($('#activity_starttime').val().replace(/-/g, "/")))):(new Date())
                        })
                    }
                });
            },
            initEvent(){
                var _this = this;
                $('#btn-back').click(function(){
                    _this.backHandle();
                })
            },
            validator(){
                var _this = this;
                $('#form').validator({
                    theme: 'yellow_right',
                    rules: {
                        textVerify: function ( element, params, field ) {
                            var reg = /[0-9]/,
                                codeVal = element.value;

                            if ( reg.test(codeVal) ) {
                                return '不支持输入数字';
                            }
                        }
                    },
                    timely: true,
                    fields: {
                        'activity_title':      'required;',
                        'activity_desc':   'required;',
                        'activity_starttime':       'required;',
                        'activity_endtime':       'required;',
                        'activity_share_image':'required;',
                        'activity_share_title':          'required;',
                        'activity_share_desc':          'required;'
                    },
                    valid: function(form){
                        var activity_data_id = $('#activity_data_id').val();
                        var url = SYS.CONFIG.index_url+'?&ctl=Store_ActivityData&typ=json&met=';
                        url += activity_data_id > 0 ? 'edit' : 'add';
                        Public.ajax({
                            type: 'post',
                            url:url,
                            data:$('form').serializeArray(),
                            dataType: 'json',
                            success: function (result)
                            {
                                if( result.status == 200 ){
                                    _this.backHandle();
                                } else {
                                    return parent.Public.tips({type: 1, content : __(result.msg)});
                                }
                            }
                        });
                    }
                })
            },
            backHandle(){
                window.location.href = SYS.CONFIG.index_url + '?mdu=&ctl=Store_ActivityData&met=index&typ=e&menu_id=607&activity_type_id=' + activity_type_id;
            }
        }

        App.init();
    })
</script>

