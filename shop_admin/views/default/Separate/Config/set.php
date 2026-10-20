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
    }
</style>






<?php  

// 银联分账的配置信息
$yinlinaInfo =$data["yinlinaInfo"] ;


 ?>


<div class="page-container">
    <!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-8">

                    <ol class="breadcrumb">
                        <li>
                            <a href="javascript:;"><?=__('银联')?></a>
                        </li>
                        <li>
                            <strong><?=__('分账设置')?></strong>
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
                        <h3 class="panel-title"><?=__('银联商务分账设置')?></h3>
                        <p class="panel-options"><?=__('已下信息请先联系银联商务获取相关信息，并且填写在下面')?></p>
                    </div>
                    <div class="panel-body">
                        <div id="manage-wrap">
                            <div class="manage-edit-box">
                                <div class="box-main">
                                    <form method="post" enctype="multipart/form-data" id="yinlians-setting-form" name="manage-form" class="form-horizontal setting-form" >
                                        

                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="accountopen_enable0"  title="<?=__('关闭分账')?>" data-toggle="tooltip"><?=__('关闭分账')?></label>
                                            <div class="col-sm-9 switch">
                                                <input id="accountopen_enable0" name="accounttype" <?php  if($yinlinaInfo["accounttype"] ==0){ ?>checked <?php } ?> type="radio" value="0" data-on-text="<?=__('开启')?>" data-off-text="<?=__('关闭')?>">
                                                <span class="tip">关闭以后，商城不执行分账功能</span>
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>
                                        
                                        <!------
                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="accountopen_enable1"  title="<?=__('开启异步分账')?>" data-toggle="tooltip"><?=__('开启异步分账')?></label>
                                            <div class="col-sm-9 switch">
                                                <input id="accountopen_enable1" name="accounttype" type="radio" <?php  if($yinlinaInfo["accounttype"] ==1){ ?> checked <?php } ?> value="1" data-on-text="<?=__('开启异步分账')?>" data-off-text="<?=__('开启异步分账')?>">
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>
                                        ----------->

                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="accountopen_enable2"  title="<?=__('开启资管分账')?>" data-toggle="tooltip"><?=__('开启资管分账')?></label>
                                            <div class="col-sm-9 switch">
                                                <input id="accountopen_enable2" name="accounttype" <?php  if($yinlinaInfo["accounttype"] ==2){ ?>checked <?php } ?> type="radio" value="2" data-on-text="<?=__('开启资管分账')?>" data-off-text="<?=__('开启资管分账')?>">
                                                <span class="tip">开启，商城资金走银联商务资管分账功能</span>
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>

                                        
                                         <div class="form-group">
                                            <label class="col-sm-3  control-label" for="offonsettle"  title="<?=__('定时任务分账开关')?>" data-toggle="tooltip"><?=__('银商清算状态')?></label>
                                            <div class="col-sm-9 switch">
                                                 <div  class="item-sm" style="display:block;width: 456px;">
                                                 <label class="col-sm-2 control-label col-item-1" for="offonsettle1" >
                                                       <input id="offonsettle1" name="offonsettle" <?php  if($yinlinaInfo["offonsettle"] ==1){ ?>checked <?php } ?> type="radio" value="1" >
                                                       <?=__('关闭')?>
                                                 </label>
                                                  <label class="col-sm-2  control-label  col-item-1" for="offonsettle2">
                                                     <input id="offonsettle2" name="offonsettle" <?php  if($yinlinaInfo["offonsettle"] ==2){ ?>checked <?php } ?> type="radio" value="2">
                                                     <?=__('开启')?>
                                                 </label>
                                                 </div>
                                                <span class="tip">开启：银联商务结算接口开启。关闭：银联商务接口关闭</span>
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>


                                        <div class="form-group">
                                            <label class="col-sm-3  control-label" for="fenxiaotype"  title="<?=__('提现：分销佣金需要提现申请。自动：分销商城自动处理')?>" data-toggle="tooltip"><?=__('分销结算方式')?></label>
                                            <div class="col-sm-9 switch">
                                                <div  class="item-sm" style="display:block;width: 456px;">
                                                    <label class="col-sm-2 control-label col-item-1" for="fenxiaotype1" >
                                                        <input id="fenxiaotype1" name="fenxiaotype" <?php  if($yinlinaInfo["fenxiaotype"] ==1){ ?>checked <?php } ?> type="radio" value="1" >
                                                        <?=__('提现')?>
                                                    </label>
                                                    <label class="col-sm-2  control-label  col-item-1" for="fenxiaotype2">
                                                        <input id="fenxiaotype2" name="fenxiaotype" <?php  if($yinlinaInfo["fenxiaotype"] ==2){ ?>checked <?php } ?> type="radio" value="2">
                                                        <?=__('自动')?>
                                                    </label>
                                                </div>
                                                <span class="tip">提现：分销佣金需要提现申请。自动：分销商城自动处理</span>
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>

                                        <div class="form-group">
                                            <label class="col-sm-3  control-label" for="fenxiaosettle"  title="<?=__('开启银商分账前提下，提现到银商账户，等到代付处理，否则到分销佣金到商城账户余额')?>" data-toggle="tooltip"><?=__('分销提现')?></label>
                                            <div class="col-sm-9 switch">
                                                <div  class="item-sm" style="display:block;width: 456px;">
                                                    <label class="col-sm-2 control-label col-item-1" for="fenxiaosettle1" >
                                                        <input id="fenxiaosettle1" name="fenxiaosettle" <?php  if($yinlinaInfo["fenxiaosettle"] ==1){ ?>checked <?php } ?> type="radio" value="1" >
                                                        <?=__('商城账户余额')?>
                                                    </label>
                                                    <label class="col-sm-2  control-label  col-item-1" for="fenxiaosettle2">
                                                        <input id="fenxiaosettle2" name="fenxiaosettle" <?php  if($yinlinaInfo["fenxiaosettle"] ==2){ ?>checked <?php } ?> type="radio" value="2">
                                                        <?=__('银商账户')?>
                                                    </label>
                                                </div>
                                                <span class="tip">开启银商分账前提下，提现到银商账户，等到代付处理</span>
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>


                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="setminprice"  title="<?=__('提现申请最低金额')?>" data-toggle="tooltip"><?=__('提现门槛')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="setminprice" id="setminprice" value="<?=$yinlinaInfo["setminprice"]?>"  placeholder="<?=__('申请提现最低金额')?>" autocomplete="off" />
                                            </div>
                                        </div>




                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="groupId"  title="<?=__('集团号')?>" data-toggle="tooltip"><?=__('集团号')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="groupId" id="groupId" value="<?=$yinlinaInfo["groupid"]?>"  placeholder="<?=__('银商进行分配')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>


                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="companycode"  title="<?=__('平台维护的商户号，用于代付账号')?>" data-toggle="tooltip"><?=__('平台商户号')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="companycode" id="companycode" value="<?=$yinlinaInfo["companycode"]?>"  placeholder="<?=__('请输入平台维护的商户号')?>" autocomplete="off" />
                                            </div>
                                        </div>

                                         <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="platbankname"  title="<?=__('平台分账开户银行')?>" data-toggle="tooltip"><?=__('开户银行')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="platbankname" id="platbankname" value="<?=$yinlinaInfo["platbankname"]?>"  placeholder="<?=__('平台分账开户银行,资管系统预先维护')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>
                                         <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="platusername"  title="<?=__('平台分账收款人姓名')?>" data-toggle="tooltip"><?=__('收款人姓名')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="platusername" id="platusername" value="<?=$yinlinaInfo["platusername"]?>"  placeholder="<?=__('平台分账收款人姓名,资管系统预先维护')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>
                                         <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="platbankaccount"  title="<?=__('平台分账开户账号')?>" data-toggle="tooltip"><?=__('开户账号')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="platbankaccount" id="platbankaccount" value="<?=$yinlinaInfo["platbankaccount"]?>"  placeholder="<?=__('平台分账开户账号,资管系统预先维护')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>
                                         <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="platbankcode"  title="<?=__('平台分账开户行行号')?>" data-toggle="tooltip"><?=__('开户行行号')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="platbankcode" id="platbankcode" value="<?=$yinlinaInfo["platbankcode"]?>"  placeholder="<?=__('平台分账开户行行号,资管系统预先维护')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>


                                        <!------------------
                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="channelId"  title="<?=__('渠道号')?>" data-toggle="tooltip"><?=__('渠道号')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="channelId" id="channelId"
                                                 value="<?=$yinlinaInfo["channelId"]?>"  placeholder="<?=__('银商进行分配')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>

                                         <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="transCode"  title="<?=__('交易码')?>" data-toggle="tooltip"><?=__('交易码')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="transCode" id="transCode" 
                                                value="<?=$yinlinaInfo["transCode"]?>"  placeholder="<?=__('银商进行分配')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>

                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="verNo"  title="<?=__('版本号')?>" data-toggle="tooltip"><?=__('版本号')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="verNo" id="verNo" 
                                                 value="<?=$yinlinaInfo["verNo"]?>"   placeholder="<?=__('银商进行分配')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>
                                        ---------------------->


                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="strServer"  title="<?=__('服务器ip')?>" data-toggle="tooltip"><?=__('服务器ip')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="strServer" id="strServer" 
                                                 value="<?=$yinlinaInfo["strServer"]?>"   placeholder="<?=__('服务器ip')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>

                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="strServerPort"  title="<?=__('端口号')?>" data-toggle="tooltip"><?=__('端口号')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="strServerPort" id="strServerPort" 
                                                 value="<?=$yinlinaInfo["strServerPort"]?>"   placeholder="<?=__('端口号')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>

                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="strServerUsername"  title="<?=__('用户名')?>" data-toggle="tooltip"><?=__('用户名')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="strServerUsername" id="strServerUsername" 
                                                 value="<?=$yinlinaInfo["strServerUsername"]?>"   placeholder="<?=__('用户名')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>

                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="strServerPassword"  title="<?=__('密码')?>" data-toggle="tooltip"><?=__('密码')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="strServerPassword" id="strServerPassword" 
                                                 value="<?=$yinlinaInfo["strServerPassword"]?>"   placeholder="<?=__('密码')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>
                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="serhome"  title="<?=__('远程HOME')?>" data-toggle="tooltip"><?=__('远程服务器的家目录')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="serhome" id="serhome" 
                                                 value="<?=$yinlinaInfo["serhome"]?>"   placeholder="<?=__('远程服务器的家目录')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>
                                        
                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="sftpfx"  title="<?=__('私钥正式文件，从银联处获取')?>" data-toggle="tooltip"><?=__('sftp私钥证书')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control  fileinput " name="sftpfx" id="sftpfx" 
                                                 value="<?=$yinlinaInfo["sftpfx"]?>"    placeholder="<?=__('私钥正式文件，从银联处获取')?>" autocomplete="off" />

                                                 <a  class="btn-upload  file_upload_add"  id="sftpfxbtn"  href="javascript:void(0);">上传文件</a>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group-separator"></div>
                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="sftpfxpwd"  title="<?=__('证书密码')?>" data-toggle="tooltip"><?=__('证书密码')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="sftpfxpwd" id="sftpfxpwd" 
                                                 value="<?=$yinlinaInfo["sftpfxpwd"]?>"   placeholder="<?=__('证书密码')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>
                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="sftppubcer"  title="<?=__('公钥证书')?>" data-toggle="tooltip"><?=__('公钥证书')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control  fileinput" name="sftppubcer" id="sftppubcer" 
                                                 value="<?=$yinlinaInfo["sftppubcer"]?>"   placeholder="<?=__('公钥证书')?>" autocomplete="off" />
                                                  <a  class="btn-upload  filecer_upload_add"  id="sftpcerbtn"  href="javascript:void(0);">上传文件</a>
                                            </div>
                                        </div>
                                       
                                        <div class="form-group-separator hide"></div>

                                        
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

<script type="text/javascript">

// 保存分账信息设置信息
$(function ()
{
    if ($('#yinlians-setting-form').length > 0)
    {
        $('#yinlians-setting-form').validate({
            ignore: ':hidden',
            
            submitHandler: function (form)
            {
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Separate_Config&met=yinlianset&typ=json', $('#yinlians-setting-form').serialize(), function (data)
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
        });$('#yinlians-setting-form').on("click", "a#submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });

    }


});












// 上传文件的功能





var upload_opt = {
    runtimes: 'gears,html5,html4,silverlight,flash',
    url: "/index.php?ctl=Media&met=uploadFileClient&typ=json",
    //url: SYS.URL.upload,
    flash_swf_url: SYS.CONFIG.static_url  + '/../common/js/plugins/plupload/Moxie.swf',
    silverlight_xap_url: SYS.CONFIG.static_url + '/../common/js/plugins/plupload/Moxie.xap',
    file_data_name: 'upfile',
    filters: {
        max_file_size: '25mb',
        mime_types: [
            {title: "files", extensions: "cer,pfx"}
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
                               $("#sftpfx").val(url_path);

                             }else{
                                 alert("上传失败");
                             }
                           

                        },
                        Error: function (up, err)
                        {
                            
                            alert("上传失败");
                           
                        }
                    }
                }));

            uploader.init();

            $(this).data('hasInit', true);




    
    });


// 上传证书公钥文件信息

$(".filecer_upload_add").each(function ()
    {
        var browse_button_id = $(this).attr('id');
        var browse_button_target_id = $(this).data('target');

            var uploader2 = new plupload.Uploader(
                $.extend(upload_opt, {

                    browse_button: browse_button_id,
                    init: {
                        FilesAdded: function (up, files)
                        {
                          
                            uploader2.start();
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
                               $("#sftppubcer").val(url_path);

                             }else{
                                 alert("上传失败");
                             }
                           

                        },
                        Error: function (up, err)
                        {
                            
                            alert("上传失败");
                           
                        }
                    }
                }));

            uploader2.init();

            $(this).data('hasInit', true);




    
    });









</script>
