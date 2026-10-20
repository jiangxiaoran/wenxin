<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<?php
$rand_key = rand();
?>
<style>

	@media screen and (max-width: 768px) {
		.signin-info ul {
			display: none
		}
	}

	.verify_code{
		cursor: pointer;background:url('<?=Zero_Registry::get('url')?>?ctl=VerifyCode&met=image&rand_key=<?=$rand_key?>') no-repeat center;background-size:cover;
	}
</style>
</head>
<body class="page-body login-page login-light">

<div class="login-container">

	<div class="row">
		<div class="col-sm-12">
			<!-- Errors container -->
			<div class="errors-container">


			</div>

			<!-- Add class "fade-in-effect" for login form effect -->
			<form method="post" role="form" id="register" class="login-form fade-in-effect">

                <div class="login-header">
                    <a href="<?= Zero_Registry::get('url') ?>" class="logo">
                        <img src="<?=$this->img('logo-white-bg2x.png')?>" alt="" width="80" />
                        <span><?=__('登录')?></span>
                    </a>
                    <p><?= sprintf(__('登录到%s!'), Base_ConfigModel::getConfig('site_name'))?></p>
                </div>
                
                <div class="form-group">
                    <label class="control-label" for="user_account"><?=__('账号')?></label>
                    <input type="text" class="form-control" name="user_account" id="user_account" autocomplete="off" />
                </div>

                <div class="form-group">
                    <label class="control-label" for="user_password"><?=__('密码')?></label>
                    <input type="password" class="form-control" name="user_password" id="user_password" autocomplete="off" />
                </div>

				<div class="form-group input-group">
					<input type="text" class="form-control no-right-border" name="verify_code" id="verify_code" placeholder="验证码"  autocomplete="off"  />
							<span class="input-group-addon verify_code">
								<p style="width:100px;"></p>
								<input type="hidden" name="rand_key" id="rand_key" value="<?=$rand_key?>">
							</span>

				</div>
				<!--div>
						<label>
							<input type="checkbox" class="cbr cbr-blue">
							Blue color
						</label>
				</div-->

				<div class="form-group">
					<button type="submit" class="btn btn-primary  btn-block text-left">
						<i class="fa-lock"></i>
						<?=__('注册')?>
					</button>
					<div class="info-links">
						<?=__('点击注册表示同意')?> <a href="<?=urlh('account.php', 'Login', 'findpwd') . LoginModel::callbackStr()?>"><?=__('用户协议')?></a>
					</div>
				</div>

				<div class="login-footer">
					<a href="<?=urlh('account.php', 'Login', 'findpwd') . LoginModel::callbackStr()?>"><?=__('忘记密码')?>?</a>

					<div class="info-links">
						<?=__('点击注册表示同意')?> <a href="<?=urlh('account.php', 'Login', 'findpwd')?>"><?=__('用户协议')?></a>
					</div>
				</div>

			</form>

			<!-- External login -->
			<div class="external-login">
				<a href="#" class="facebook">
					<i class="fa-facebook"></i>
					Facebook Login
				</a>

				<!--
					<a href="<?php ?>" class="twitter">
						<i class="fa-twitter"></i>
						Login with Twitter
					</a>

					<a href="<?php ?>" class="gplus">
						<i class="fa-google-plus"></i>
						Login with Google Plus
					</a>
					 -->
			</div>

		</div>

	</div>

</div>


<!-- Bottom Scripts -->
<script src="<?=$this->js('bootstrap.min', true)?>"></script>
<script src="<?=$this->js('', true)?>/TweenMax.min.js"></script>
<script src="<?=$this->js('')?>/qianyi-api.js"></script>
<script src="<?=$this->js('', true)?>/plugins/jquery.validate.js"></script>


<!-- JavaScripts initializations and stuff -->
<script src="<?=$this->js('')?>/qianyi-custom.js"></script>

<script src="<?=$this->js('')?>/login.js"></script>
