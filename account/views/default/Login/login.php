<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<style>
    .login-main{
        background-color: rgb(90, 44, 28);
        background: url(<?php if(Base_ConfigModel::getConfig('login_slide')){?><?=Base_ConfigModel::getConfig('login_slide')?><?php } else { ?><?=$this->img('login-slide.png')?> <?php } ?>) no-repeat -1px;
        padding: 0px 0;
        background-repeat: no-repeat;
        background-size: cover;
        width: 100%;
        height: 336px;
    }
</style>
<div class="login-main" style="">
	<div class="login-container" style="">
		<div class="row" >
			<div class="col-sm-7"></div>
			<div class="col-sm-5">
				<!-- Errors container -->
				<div class="errors-container">
				</div>

				<!-- Add class "fade-in-effect" for login form effect -->
				<form method="post" role="form" id="login" class="login-form fade-in-effect">

					<div class="login-header">
						<a href="<?= Zero_Registry::get('url') ?>" class="logo">
							<img src="<?= Base_ConfigModel::getConfig('text_site_logo', $this->img('logo-white-bg@2x.png'))?>" class="hide" alt="" width="80" />
							<span><?=__('登录')?></span>
						</a>
						<p style="display: none;"><?= sprintf(__('登录到').'  %s', Base_ConfigModel::getConfig('account_site_name'))?></p>
                        
                        <?php if ($data['connect']['mobile_status']['config_value']):?>
                        <div class="text-right" style="display: none;">
                            <a href="<?=urlh('account.php', 'Connect_Mobile', 'login') . LoginModel::callbackStr()?>" class="mobile">
                                <i class="fa-mobile"></i>
                                <?=__('手机动态码登录')?>
                            </a>
                        </div>
                        <?php endif;?>
					</div>


					<div class="form-group">
						<label class="control-label" for="user_account"><?=__('账号')?></label>
						<input type="text" class="form-control" name="user_account" id="user_account" autocomplete="off" value="" />
					</div>

					<div class="form-group">
						<label class="control-label" for="user_password"><?=__('密码')?></label>
						<input type="password" class="form-control" name="user_password" id="user_password" autocomplete="off" value="" />
					</div>

					<div class="form-group">
						<button type="submit" class="btn btn-primary  btn-block text-left">
							<i class="fa-lock"></i>
                            <?=__('登录')?>
						</button>
					</div>

					<div class="login-footer text-right">
                        <a href="<?=urlh('account.php', 'Login', 'findpwd') . LoginModel::callbackStr()?>"><?=__('找回密码')?></a> | <a href="<?=url('Login', 'register') . LoginModel::callbackStr()?>"><?=__('立即注册')?></a>
						<div class="info-links">
						</div>

					</div>

                    <!-- External login -->
                    <div class="external-login-small" >
                        <?=__('其他账号登录')?>
                        
                        <!-- <?php if ($data['connect']['mobile_status']['config_value']):?>
                            <a href="<?=urlh('account.php', 'Connect_Mobile', 'login') . LoginModel::callbackStr()?>" class="mobile">
                                <i class="fa-mobile"></i>
                                
                            </a>
                        <?php endif;?> -->
                        
                        <?php if ($data['connect']['weixin_status']['config_value']):?>
                            <a href="<?=urlh('account.php', 'Connect_Weixin', 'login') . LoginModel::callbackStr()?>" class="wechat">
                                <i class="weixin"></i>
                                
                            </a>
                        <?php endif;?>
                        
                        <?php if ($data['connect']['qq_status']['config_value']):?>
                            <a href="<?=urlh('account.php', 'Connect_Qq', 'login') . LoginModel::callbackStr()?>" class="qq">
                                <i class="qq"></i>
                                
                            </a>
                        <?php endif;?>
                        <a href="<?=urlh('account.php', 'Connect_Instagram', 'login') . LoginModel::callbackStr()?>" class="instagram">
                            <i class="qq"></i>

                        </a>
                        
                      
                        
                    </div>

				</form>

			</div>
		</div>

	</div>
</div>
<?php $this->lazyJs('login') ?>

