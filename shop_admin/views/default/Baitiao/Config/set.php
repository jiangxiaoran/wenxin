<?php if (!defined('ROOT_PATH')){exit('No Permission');} ?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-switch', true)?>">
<script type="text/javascript" src="<?= $this->js('plugins/formwizard/jquery.bootstrap.wizard', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('plugins/jquery-validate/jquery.validate', true) ?>"></script>
<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">
<style>
    .box-main{
        padding: 0px !important;
    }

     .fileinput{ width: 450px; position:relative; }
    .btn-upload{ display:block;
        position:absolute;
        top:0px;
        right: 0px;
        height: 30px;
        background: #5264B3 !important;
        border-radius: 5px;
        display: inline-block;
        padding: 6px 12px;
        font-size: 14px;
        font-weight: 400;
        line-height: 1.42857143;
        text-align: center;
        white-space: nowrap;
        vertical-align: middle;
        touch-action: manipulation;
        cursor: pointer;
        color:#ffffff;
        }
    a.btn-upload:hover{
        color:#ffffff !important;
    }
    .item-sm{
      display:block;width: 456px

    }
    .col-item-1{
    padding-left: 0px !important;
    text-align: left !important;
    }
    .tip{
        float: right;
        font-size: 12px;
        padding-top: 5px;
    }
</style>






<?php  

// 配置信息
$baitaoInfo =$data["baitao"] ;


 ?>


<div class="page-container">
    <!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-8">

                    <ol class="breadcrumb">
                        <li>
                            <a href="javascript:;"><?=__('白条')?></a>
                        </li>
                        <li>
                            <strong><?=__('白条设置')?></strong>
                        </li>
                    </ol>
                </div>

                <div class="col-sm-8">
                    <div class="title-action pull-right">
                    </div>
                </div>
            </div>
        </section>



        <div class="row">
            

            <div class="col-md-6">
                <div class="panel" id="process">
                    <div class="panel-heading">
                        <h3 class="panel-title"><?=__('白条设置')?></h3>
                        <p class="panel-options"><?=__('')?></p>
                    </div>
                    <div class="panel-body">
                        <div id="manage-wrap">
                            <div class="manage-edit-box">
                                <div class="box-main">
                                    <form method="post" enctype="multipart/form-data" id="baitiao-setting-form" name="manage-form" class="form-horizontal setting-form" >
                                        


                                        <div class="form-group">
                                            <label class="col-sm-3  control-label" for="fenxiaotype"  title="<?=__('开启：白条入口开启。关闭：会员禁止使用白条')?>" data-toggle="tooltip"><?=__('状态')?></label>
                                            <div class="col-sm-9 switch">
                                                <div  class="item-sm" style="display:block;width: 456px;">
                                                    <label class="col-sm-2 control-label col-item-1" for="status1" >
                                                        <input id="status1" name="status" <?php  if($baitaoInfo["status"] ==0){ ?>checked <?php } ?> type="radio" value="0" >
                                                        <?=__('关闭')?>
                                                    </label>
                                                    <label class="col-sm-2  control-label  col-item-1" for="status2">
                                                        <input id="status2" name="status" <?php  if($baitaoInfo["status"] ==1){ ?>checked <?php } ?> type="radio" value="1">
                                                        <?=__('开启')?>
                                                    </label>
                                                </div>
                                                <span class="tip">开启：白条入口开启。关闭：会员禁止使用白条</span>
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>


                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="priodtotal"  title="<?=__('使用白条支付可选的还款分期')?>" data-toggle="tooltip"><?=__('分期时间')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="priodtotal" id="priodtotal" value="<?=$baitaoInfo["priodtotal"]?>"  placeholder="<?=__('分期时间')?>" autocomplete="off" />
                                            </div>
                                            <span class="tip">请输入整数，多个分期以逗号隔开，单位是天,请使用英文输入法</span>
                                        </div>

                                        <div class="form-group-separator"></div>

                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="agreeprofile"  title="<?=__('协议文件doc，提供会员申请白条下载')?>" data-toggle="tooltip"><?=__('协议文件')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control  fileinput " name="agreeprofile" id="agreeprofile"
                                                       value="<?=$baitaoInfo["agreeprofile"]?>"    placeholder="<?=__('协议文件doc格式，提供会员申请白条下载')?>" autocomplete="off" />

                                                <a  class="btn-upload  file_upload_add"  id="agreeprofiletn"  href="javascript:void(0);">上传文件</a>
                                            </div>
                                        </div>

                                        <div class="form-group-separator"></div>


                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="agreetexts"  title="<?=__('申请白条协议，手机端使用')?>" data-toggle="tooltip"><?=__('白条协议')?></label>
                                            <div class="col-sm-9">
                                                <div class="">
                                                    <textarea class="ckeditor form-control" name="agreetexts" id="agreetexts" rows="4"><?=$baitaoInfo["agreetexts"]?></textarea>
                                                </div>
                                            </div>
                                            <span class="tip">申请白条协议，手机端使用</span>
                                        </div>

                                        <div class="form-group-separator"></div>


                                        <div class="form-group">
                                            <label class="col-sm-3 control-label"></label>

                                            <div class="col-sm-4">
                                                <a href="javascript:;" type="submit" class="btn btn-primary" id="submit-btn"><?=__('确定')?></a>
                                            </div>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
     

    </div>
   


    
</div>
</div>
<script src="<?=$this->js('bootstrap-switch', true)?>"></script>

<script type="text/javascript" src="<?=$this->js('ckeditor/ckeditor', true)?>"></script>
<script type="text/javascript" src="<?=$this->js('ckeditor/config', true)?>"></script>
<script>

    $('a[type=submit]').click(function(){
        //需要手动更新CKEDITOR字段
        for ( instance in CKEDITOR.instances )
            CKEDITOR.instances[instance].updateElement();
        return true;
    });
</script>

<script type="text/javascript">

// 保存设置信息
$(function ()
{
    if ($('#baitiao-setting-form').length > 0)
    {
        $('#baitiao-setting-form').validate({
            ignore: ':hidden',
            
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Baitiao_Config&met=yinlianset&typ=json', $('#baitiao-setting-form').serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }
                        });
                    },
                    function ()
                    {
                    });
            },
        });$('#baitiao-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });

    }


});












// 上传文件的功能





var upload_opt = {
    runtimes: 'gears,html5,html4,silverlight,flash',
    url: "./index.php?ctl=Media&met=uploadDocFileClient&typ=json",
    //url: SYS.URL.upload,
    flash_swf_url: SYS.CONFIG.static_url  + '/../common/js/plugins/plupload/Moxie.swf',
    silverlight_xap_url: SYS.CONFIG.static_url + '/../common/js/plugins/plupload/Moxie.xap',
    file_data_name: 'upfile',
    filters: {
        max_file_size: '100MB',
        mime_types: [
            {title: "files", extensions: "doc,docx"}
        ]
    },
    multi_selection: true,
}



// 上传证书私钥文件
    $(".file_upload_add").each(function ()
    {
        var browse_button_id = $(this).attr('id');
        var browse_button_target_id = $(this).data('target');

            var uploader = new plupload.Uploader(
                $.extend(upload_opt, {

                    browse_button: browse_button_id,
                    init: {
                        FilesAdded: function (up, files)
                        {
                          
                            uploader.start();
                        },
                        BeforeUpload:function(up,file){
                            //重点在这里，上传的时候自定义参数信息
                                                            //var params = {} ;
                               // uploader.setOption("multipart_params", params);
                        },
                        UploadProgress: function (up, file)
                        { //上传中，显示进度条
                            
                        },
                        FileUploaded: function (up, file, info)
                        {
                            var res = eval("(" + info.response + ")");
                            var data = res.data ;
                             if(data.state == "SUCCESS"){
                              
                               var url_path = data.url_path ;
                               var url = data.url ;
                               $("#agreeprofile").val(url_path);

                             }else{
                                 alert("上传失败");
                             }
                           

                        },
                        Error: function (up, err)
                        {

                            console.log("上传失败1");
                            console.log(err);
                            console.log("上传失败2");
                            console.log(up);
                            alert("上传失败");
                           
                        }
                    }
                }));

            uploader.init();

            $(this).data('hasInit', true);




    
    });







</script>
