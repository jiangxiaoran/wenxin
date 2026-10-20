<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/multiselect/css/multi-select', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/select2/select2-new', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/select2/select2-bootstrap', true)?>">
<?php
foreach ($data as $key =>$item) {
	$$key = $item['config_value'];
}
?>
<div class="page-container">
	<div class="main-content">
		<div class="page-title">
			<div class="title-env">
				<p class="description"><?= __('店铺搜索设置-热搜词与默认词设设置') ?></p>
			</div>
		</div>

		<div class="row">
			<div class="col-sm-6">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="panel-title"><?=__('邮件账号设置')?></div>
					</div>
					<div class="panel-body">
						<form method="post" id="email-setting-form" name="email-setting-form" class="form-horizontal">
							<input type="hidden" name="config_type[]" value="email"/>
							
							<div class="form-group">
								<label class="col-sm-2 control-label" for="email_host"><?=__('SMTP 服务器')?></label>
								
								<div class="col-sm-10">
									<input type="text" value="<?=$data['email_host']['config_value']?>" name="email[email_host]" id="email_host" class="form-control">
									<p class="help-block"><?=__('设置 SMTP 服务器的地址，如 smtp.163.com')?></p>
								</div>
							</div>
							<div class="form-group-separator"></div>

							<div class="form-group">
								<label class="col-sm-2 control-label" for="email_port"><?=__('SMTP 端口')?></label>
								<div class="col-sm-10">
									<input type="text" value="<?=$data['email_port']['config_value']?>" name="email[email_port]" id="email_port" class="form-control">
									<p class="help-block"><?=__('设置 SMTP 服务器的端口，默认为 25')?></p>
								</div>
							</div>
							<div class="form-group-separator"></div>

							<div class="form-group">
								<label class="col-sm-2 control-label" for="email_addr"><?=__('发信人邮件地址')?></label>
								<div class="col-sm-10">
									<input type="text" value="<?=$data['email_addr']['config_value']?>" name="email[email_addr]" id="email_addr" class="form-control">
									<p class="help-block"><?=__('使用SMTP协议发送的邮件地址，如 shop-suite@163.com')?></p>
								</div>
							</div>
							<div class="form-group-separator"></div>

							<div class="form-group">
								<label class="col-sm-2 control-label" for="email_id"><?=__('SMTP 身份验证用户名')?></label>
								<div class="col-sm-10">
									<input type="text" value="<?=$data['email_id']['config_value']?>" name="email[email_id]" id="email_id" class="form-control">
									<p class="help-block"><?=__('如 shop-suite')?></p>
								</div>
							</div>
							<div class="form-group-separator"></div>

							<div class="form-group">
								<label class="col-sm-2 control-label" for="email_pass"><?=__('SMTP 身份验证密码')?></label>
								<div class="col-sm-10">
									<input type="text" value="<?=$data['email_pass']['config_value']?>" name="email[email_pass]" id="email_pass" class="form-control">

									<p class="help-block"><?=__('shop-suite@163.com邮件的密码，如 123456')?></p>
								</div>
							</div>
							<div class="form-group-separator"></div>

							<div class="form-group">
								<label class="col-sm-2 control-label" for="email_test"><?=__('测试接收的邮件地址')?></label>
								<div class="col-sm-10">
									<input type="text" value="" name="email[email_test]" id="email_test" class="form-control">
									<input type="button" value="<?=__('测试')?>" name="send_test_email" class="input-btn" id="send_test_email">
								</div>
							</div>
							<div class="form-group-separator"></div>

							<div class="form-group">
								<a type="submit"
								   class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
								   id="submit-btn">
									<i class="fa-pencil"></i>
									<span><?=__('修改')?></span>
								</a>
							</div>
						</form>
					</div>
				</div>
			</div>

			<div class="col-sm-6">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="panel-title"><?=__('短信账号设置')?></div>
					</div>
					<div class="panel-body">
						<form method="post" id="sms-setting-form" name="sms-setting-form" class="form-horizontal">
							<input type="hidden" name="config_type[]" value="sms"/>

							<div class="form-group">
								<label class="col-sm-2 control-label" for="sms_account"><?=__('账号')?></label>

								<div class="col-sm-10">
									<input type="text" value="<?=$data['sms_account']['config_value']?>" name="sms[sms_account]" id="sms_account" class="form-control">
									<p class="help-block"></p>
								</div>
							</div>
							<div class="form-group-separator"></div>

							<div class="form-group">
								<label class="col-sm-2 control-label" for="sms_passwd"><?=__('SMTP 端口')?></label>
								<div class="col-sm-10">
									<input type="text" value="<?=$data['sms_passwd']['config_value']?>" name="sms[sms_passwd]" id="sms_passwd" class="form-control">
									<p class="help-block"></p>
								</div>
							</div>
							<div class="form-group-separator"></div>

							<div class="form-group">
								<a type="submit"
								   class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
								   id="submit-btn">
									<i class="fa-pencil"></i>
									<span><?=__('修改')?></span>
								</a>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>