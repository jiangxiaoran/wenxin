<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<style>

	@media screen and (max-width: 768px) {
		.signin-info ul {
			display: none
		}
	}
</style>
	</head>
	<body class="page-body login-page login-light" style="background:url(http://www.zi-han.net/theme/hplus/img/login-background.jpg) no-repeat center fixed;background-size:cover;">

	<div class="login-container">

		<div class="row">

			<div class="col-sm-7">
				<div class="signin-info">
					<div class="logopanel m-b">
						<h1>[ H+ ]</h1>
					</div>
					<div class="m-b"></div>
					<h4>欢迎使用 <strong>H+ 后台主题UI框架</strong></h4>
					<ul class="m-b">
						<li><i class="fa fa-arrow-circle-o-right m-r-xs"></i> 优势一</li>
						<li><i class="fa fa-arrow-circle-o-right m-r-xs"></i> 优势二</li>
						<li><i class="fa fa-arrow-circle-o-right m-r-xs"></i> 优势三</li>
						<li><i class="fa fa-arrow-circle-o-right m-r-xs"></i> 优势四</li>
						<li><i class="fa fa-arrow-circle-o-right m-r-xs"></i> 优势五</li>
					</ul>
					<strong>还没有账号？ <a href="<?=url('Login', 'register') . LoginModel::callbackStr()?>">立即注册&raquo;</a></strong>
				</div>
			</div>

			<div class="col-sm-5">
				<!-- Errors container -->
				<div class="errors-container">


				</div>

				<!-- Add class "fade-in-effect" for login form effect -->
				<form method="post" role="form" id="login" class="login-form fade-in-effect" style="background:rgba(255,255,255,.2);border: 1px solid rgba(255,255,255,.3)">

					<div class="login-header">
						<a href="<?= Zero_Registry::get('url') ?>" class="logo">
							<img src="<?=$this->img('logo-white-bg2x.png')?>" alt="" width="80" />
							<span>登录</span>
						</a>
						<p><?= __(sprintf('登录到%s!', '打发'))?></p>
					</div>


					<div class="form-group">
						<label class="control-label" for="user_account">账号</label>
						<input type="text" class="form-control" name="user_account" id="user_account" autocomplete="off" />
					</div>

					<div class="form-group">
						<label class="control-label" for="user_password">密码</label>
						<input type="password" class="form-control" name="user_password" id="user_password" autocomplete="off" />
					</div>

					<div class="form-group">
						<button type="submit" class="btn btn-primary  btn-block text-left">
							<i class="fa-lock"></i>
							登录
						</button>
					</div>

					<div class="login-footer">
						<a href="<?=urlh('account.php', 'Login', 'findpwd') . LoginModel::callbackStr()?>">忘记密码?</a>
						<div class="info-links">
						</div>

					</div>

				</form>

				<!-- External login -->
				<div class="external-login">
						<a href="<?=urlh('account.php', 'Connect_Weixin', 'login') . LoginModel::callbackStr()?>" class="weixin">
						<i class="fa-winxin"></i>
						微信登录
					</a>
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
<script src="<?=$this->js('')?>qianyi-api.js"></script>
<script src="<?=$this->js('', true)?>/plugins/jquery.validate.js"></script>


<!-- JavaScripts initializations and stuff -->
<script src="<?=$this->js('')?>qianyi-custom.js"></script>

<script src="<?=$this->js('')?>login.js"></script>
