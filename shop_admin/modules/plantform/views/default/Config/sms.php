<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/multiselect/css/multi-select', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/select2/select2-new', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/select2/select2-bootstrap', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">

<?php
foreach ($data as $key =>$item) {
	$$key = $item['config_value'];
}
?>
<div class="page-container">
	<div class="main-content">
    <section class="content-header">
                     <div class="row">
                        <div class="col-sm-4">
                          
                           <ol class="breadcrumb">
                               <li> <a href="javascript:;"><?= __('设置') ?></a> </li>
							  <li> <a href="javascript:;"><?= __('消息设置') ?></a> </li>
                               <li>
                                   <strong> <?= __('短信设置') ?></strong>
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
            <div class="col-sm-12">
                <div class="panel panel-default">
                   
                    <div class="panel-body">
                        <form method="post" id="service-setting-form" name="service-setting-form" class="form-horizontal config-form">
                            <input type="hidden" name="config_type[]" value="service"/>
                            <input type="hidden" value="<?=$data['service_app_url']['config_value']?>" name="service[service_app_url]" id="service_app_url" class="form-control">
                            <input type="hidden" value="<?=$data['service_app_id']['config_value']?>" name="service[service_app_id]" id="service_app_id" class="form-control">
                            <div class="form-group">
                                <div class="col-sm-2 col-lg-2"></div>
                                <label class="col-sm-2 control-label" for="service_user_id"><?= __('账号/平台id') ?></label>
                                <div class="col-sm-6 col-lg-4">
                                    <input type="text" value="<?=$data['service_user_id']['config_value']?>" name="service[service_user_id]" id="service_user_id" class="form-control">
                                    <p class="help-block"></p>
                                </div>
                            </div>
                           

                            <div class="form-group">
                                <div class="col-sm-0 col-lg-2"></div>
                                <label class="col-sm-4 col-lg-2 control-label" for="service_app_key"><?= __('短信KEY/平台KEY') ?></label>
                                <div class="col-sm-6 col-lg-4">
                                    <input type="text" value="<?=$data['service_app_key']['config_value']?>" name="service[service_app_key]" id="service_app_key" class="form-control">
                                    <p class="help-block"></p>
                                </div>
                            </div>
                           

                            <div class="form-group">
                                <div class="col-sm-2 col-lg-2"></div>
                                <label class="col-sm-2 control-label" for="sms_content"><?= __('测试内容') ?></label>
                                <div class="col-sm-6 col-lg-4">
                                    <input type="text" value="<?= __('您的验证码是：1234。请不要把验证码泄露给其他人。') ?>" name="service[sms_content]" id="sms_content" class="form-control">
                                </div>
                            </div>
                           

                            <div class="form-group">
                                <div class="col-sm-0 col-lg-2"></div>
                                <label class="col-sm-4 col-lg-2 control-label" for="sms_test"><?= __('测试接收手机号码') ?></label>
                                <div class="col-sm-6 col-lg-4 ">
                                    <div class="input-group">
                                        <input type="text" value="" name="service[sms_test]" id="sms_test" class="form-control">
                                        <span class="input-group-btn">
                                            <button class="btn btn-info" type="button"  id="send_test_sms"><?= __('发送') ?></button>
                                        </span>
                                    </div>
                                    
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-sm-4 col-lg-4"></div>
                                <div class="col-sm-6 col-lg-4">
                                    <a type="submit" class="btn btn-primary btn-single btn-block" id="submit-btn">
                                        <span><?= __('修改') ?></span>
                                    </a>
                                </div>

                                
                            </div>
                        </form>
                    </div>
                </div>
            </div>
		</div>
	</div>
</div>

<script type="text/javascript" src="<?=$this->js('plugins/tagsinput/bootstrap-tagsinput.min', true)?>" charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('plugins/multiselect/js/jquery.multi-select', true)?>" charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('plugins/select2/js/select2.full', true)?>" charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('modules/plantform/config')?>" charset="utf-8"></script>