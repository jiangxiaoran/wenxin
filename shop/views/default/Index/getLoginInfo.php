<?php if (self::isLogin()):?>
    <div id="user-info-top" class="user-info pull-right">
        <div class="dropdown">
            <a class="current-open" data-hover="dropdown" aria-haspopup="true" aria-expanded="false" href="<?=url('User_Account', 'index') . LoginModel::callbackStr()?>"   data-pjax="#page-container"  ><span><?=self::$data['user']['user_nickname']?></span></a>
            <ul class="dropdown-menu mega_dropdown" role="menu">
                <li><a href="<?=url('User_Order', 'index') . LoginModel::callbackStr()?>"  data-pjax="#page-container" ><?=__('我的订单')?></a></li>
                <li><a href="<?=url('User_Favorites', 'item') . LoginModel::callbackStr()?>"  data-pjax="#page-container" ><?=__('我的收藏')?></a></li>
                <li><a href="<?=url('Login', 'logout') . LoginModel::callbackStr()?>"><?=__('退出')?></a></li>
            </ul>
        </div>
    </div>
<?php else: ?>
    <div class="support-link">
        <a href="<?=url('Login', 'login') . LoginModel::callbackStr()?>"><?=__('登录')?></a>
        <a href="<?=url('Login', 'register') . LoginModel::callbackStr()?>"><?=__('注册')?></a>
    </div>
<?php endif; ?>