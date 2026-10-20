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
                        <div class="col-sm-6 col-lg-4">
                          
                           <ol class="breadcrumb">
                               <li>
                                   <a href="index.html"><?= __('设置') ?></a>
                               </li>
							   <li>
							   <a href="javascript:;"><?= __('消息设置') ?></a>
							   </li>
                               <li>
                                   <strong> <?= __('邮件设置') ?></strong>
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
						<form method="post" id="email-setting-form" name="email-setting-form" class="form-horizontal config-form">
							<input type="hidden" name="config_type[]" value="email"/>

                            <div class="form-group">
                            	<div class="col-sm-2 col-lg-2"></div>
                                <label class="col-sm-2 control-label" for="email_addr"><?= __('发信邮箱') ?></label>
                                <div class="col-sm-6 col-lg-4">
                                    <input type="text" value="<?=$data['email_addr']['config_value']?>" name="email[email_addr]" id="email_addr" class="form-control">
                                    <p class="help-block"><?= __('使用SMTP协议发送的邮件地址，如 shop@163.com') ?></p>
                                </div>
                            </div>
                           
                            <div class="form-group">
                            	<div class="col-sm-2 col-lg-2"></div>
                                <label class="col-sm-2 control-label" for="email_fromname"><?= __('发信人') ?></label>
                                <div class="col-sm-6 col-lg-4">
                                    <input type="text" value="<?=@$data['email_fromname']['config_value']?>" name="email[email_fromname]" id="email_fromname" class="form-control">
                                    <p class="help-block"></p>
                                </div>
                            </div>
                            
							<div class="form-group">
								<div class="col-sm-2 col-lg-2"></div>
								<label class="col-sm-2 control-label" for="email_host"><?= __('SMTP 服务器') ?></label>
								
								<div class="col-sm-6 col-lg-4">
									<input type="text" value="<?=$data['email_host']['config_value']?>" name="email[email_host]" id="email_host" class="form-control">
									<p class="help-block"><?= __('设置 SMTP 服务器的地址，如 smtp.163.com') ?></p>
								</div>
							</div>
							
							<div class="form-group">
								<div class="col-sm-2 col-lg-2"></div>
								<label class="col-sm-2 control-label" for="email_port"><?= __('SMTP 端口号') ?></label>
								<div class="col-sm-6 col-lg-4">
									<input type="text" value="<?=$data['email_port']['config_value']?>" name="email[email_port]" id="email_port" class="form-control">
									<p class="help-block"><?= __('设置 SMTP 服务器的端口，默认为 25') ?></p>
								</div>
							</div>
							
							<div class="form-group">
								<div class="col-sm-0 col-lg-2"></div>
								<label class="col-sm-4 col-lg-2 control-label" for="email_id"><?= __('SMTP 身份验证用户名') ?></label>
								<div class="col-sm-6 col-lg-4">
									<input type="text" value="<?=$data['email_id']['config_value']?>" name="email[email_id]" id="email_id" class="form-control">
									<p class="help-block"><?= __('如 shop') ?></p>
								</div>
							</div>
							
							<div class="form-group">
								<div class="col-sm-0 col-lg-2"></div>
								<label class="col-sm-4  col-lg-2 control-label" for="email_pass"><?= __('SMTP 身份验证密码') ?></label>
								<div class="col-sm-6 col-lg-4">
									<input type="text" value="<?=$data['email_pass']['config_value']?>" name="email[email_pass]" id="email_pass" class="form-control">

									<p class="help-block"><?= __('shop@163.com邮件的密码，如 123456') ?></p>
								</div>
							</div>
							

                            <div class="form-group">
                            	<div class="col-sm-2 col-lg-2"></div>
                                <label class="col-sm-2 control-label" for="email_secure"><?= __('是否加密') ?></label>
                                <div class="col-sm-6 col-lg-4">
                                    <label title="<?= __('不加密') ?>" for="email_secure_0"><input class="cbr cbr-success" id="email_secure_0" name="email[email_secure]" value="" type="radio" <?=('' == @$data['email_secure']['config_value'] ? 'checked' : '')?>  ><?= __('不加密') ?></label>
                                    <label title="<?= __('ssl') ?>" for="email_secure_1"><input class="cbr cbr-success" id="email_secure_1" name="email[email_secure]" value="ssl" type="radio" <?=('ssl' == @$data['email_secure']['config_value'] ? 'checked' : '')?> >ssl</label>
                                    <label title="<?= __('tls') ?>" for="email_secure_2"><input class="cbr cbr-success" id="email_secure_2" name="email[email_secure]" value="tls" type="radio" <?=('tls' == @$data['email_secure']['config_value'] ? 'checked' : '')?> >tls</label>
                                </div>
                            </div>
                            

                            <div class="form-group">
                            	<div class="col-sm-2 col-lg-2"></div>
                                <label class="col-sm-2 control-label" for="email_debug"><?= __('调试级别') ?></label>
                                <div class="col-sm-6 col-lg-4">
                                    <label title="<?= __('关闭') ?>" for="email_debug_0"><input class="cbr cbr-success" id="email_debug_0" name="email[email_debug]" value="0" type="radio" <?=(0 == @$data['email_debug']['config_value'] ? 'checked' : '')?>  ><?= __('关闭') ?></label>
                                    <label title="<?= __('一般') ?>" for="email_debug_1"><input class="cbr cbr-success" id="email_debug_1" name="email[email_debug]" value="1" type="radio" <?=(1 == @$data['email_debug']['config_value'] ? 'checked' : '')?> ><?= __('一般') ?></label>
                                    <label title="<?= __('较高') ?>" for="email_debug_2"><input class="cbr cbr-success" id="email_debug_2" name="email[email_debug]" value="2" type="radio" <?=(2 == @$data['email_debug']['config_value'] ? 'checked' : '')?> ><?= __('较高') ?></label>
                                </div>
                            </div>
                            
                            
							<div class="form-group">
								<div class="col-sm-0 col-lg-2"></div>
								<label class="col-sm-4 col-lg-2 control-label" for="email_test"><?= __('测试接收的邮件地址') ?></label>
								<div class="col-sm-6 col-lg-4 ">
                                    <div class="input-group">
                                        <input type="text" value="" name="email[email_test]" id="email_test" class="form-control no-right-border form-focus-info">
                                		<span class="input-group-btn">
											<button class="btn btn-info" type="button"  id="send_test_email"><?= __('测试') ?></button>
                                		</span>
                                    </div>
                                    
                                </div>
							</div>
                            
							

							<div class="form-group">
								<div class="col-sm-4 col-lg-4"></div>
								<div class="col-sm-6 col-lg-4">
									<a type="submit" class="btn btn-primary btn-single btn-block" id="submit-btn"><span><?= __('修改') ?></span></a>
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