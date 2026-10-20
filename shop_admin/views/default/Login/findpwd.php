<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<style>

	@media screen and (max-width: 768px) {
		.signin-info ul {
			display: none
		}
	}
</style>
</head>
<body class="page-body login-page login-light">

<div class="login-container">

	<div class="row">

		<div class="col-sm-7">
			<div class="signin-info">
				<div class="logopanel m-b">
					<h1>[ H+ ]</h1>
				</div>
				<div class="m-b"></div>
				<h4><?=__('欢迎使用')?> <strong>H+ <?=__('后台主题UI框架')?></strong></h4>
				<ul class="m-b">
					<li><i class="fa fa-arrow-circle-o-right m-r-xs"></i> <?=__('优势一')?></li>
					<li><i class="fa fa-arrow-circle-o-right m-r-xs"></i> <?=__('优势二')?></li>
					<li><i class="fa fa-arrow-circle-o-right m-r-xs"></i> <?=__('优势三')?></li>
					<li><i class="fa fa-arrow-circle-o-right m-r-xs"></i> <?=__('优势四')?></li>
					<li><i class="fa fa-arrow-circle-o-right m-r-xs"></i> <?=__('优势五')?></li>
				</ul>
				<strong><?=__('还没有账号？')?> <a href="<?=url('Login', 'register') . LoginModel::callbackStr()?>"><?=__('立即注册')?>&raquo;</a></strong>
			</div>
		</div>

		<div class="col-sm-5">
			<!-- Errors container -->
			<div class="errors-container">


			</div>

			<!-- Add class "fade-in-effect" for login form effect -->
			<form method="post" role="form" id="login" class="login-form fade-in-effect">

				<div class="login-header">
					<a href="<?= Zero_Registry::get('url') ?>" class="logo">
						<img src="<?=$this->img('logo-white-bg2x.png')?>" alt="" width="80" />
						<span><?=__('登录')?></span>
					</a>
					<p><?= __(sprintf('登录到%s!', '打发'))?></p>
				</div>


				<div class="form-group">
					<label class="control-label" for="user_account"><?=__('账号')?></label>
					<input type="text" class="form-control" name="user_account" id="user_account" autocomplete="off" />
				</div>

				<div class="form-group">
					<label class="control-label" for="user_password"><?=__('密码')?></label>
					<input type="password" class="form-control" name="user_password" id="user_password" autocomplete="off" />
				</div>

				<div class="form-group">
					<button type="submit" class="btn btn-primary  btn-block text-left">
						<i class="fa-lock"></i>
						<?=__('登录')?>
					</button>
				</div>

				<div class="login-footer">
					<a href="<?=urlh('account.php', 'Login', 'findpwd') . LoginModel::callbackStr()?>"><?=__('忘记密码')?>?</a>

					<div class="info-links">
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

