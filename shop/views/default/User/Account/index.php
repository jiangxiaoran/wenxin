<div class="uc-content">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('个人信息')?></span>
        </div>
        <!-- ./breadcrumb -->
    </div>
</div>

<div class="uc-content">
    <div class="container">
        <!-- row -->
        <div class="row">
            <!-- Left colunm -->
            <?php $this->userLeftWidgets(); ?>
            <!-- ./left colunm -->

            <!-- Center colunm-->
            <div class="center_column col-xs-12 col-sm-9">
                <div class="protal-content-update hide">
                    <div class="protal-username">
                        Hi, 水塘~
                    </div>
                    <p class="msg">我们做了一个小升级：你的用户名可以直接修改啦，去换个酷炫的名字吧。<a href="<?=url('User_Account', 'index', '', '', array(), 'default', 'e', Zero_Registry::get('base_url') . '/account.php')?>"
                                                                       target="_blank"> 立即前往></a></p>
                </div>
                <div class="uc-box uc-main-box">
                    <div class="uc-content-box portal-content-box">
                        <div class="box-bd">
                            <div class="portal-main clearfix">
                                <div class="user-card">
                                    <h2 class="username"><?=$data['user_account']['user_account']?></h2>

                                    <p class="tip">
                                        <?php
                                            $h = date('H');
                                            echo $h>12?'下午好~':'上午好~';
                                        ?>
                                    </p>
                                    <a class="link" href="<?=url('User_Account', 'index', '', '', array(), 'default', 'e', Zero_Registry::get('base_url') . '/account.php')?>" ><?=__('修改个人信息')?> </a>
                                    <img class="avatar" src="<?=img(@$data['user_account']['user_avatar'], 150)?>" width="150"
                                         height="150" alt="<?=$data['user_account']['user_account']?>"/>
                                </div>
                                <div class="user-actions">
                                    <ul class="action-list">

                                        <li><?=__('绑定手机：')?><span class="tel"><?= substr($data['user_account']['user_mobile'],0,3).'******'.substr($data['user_account']['user_mobile'],9,2)?></span></li>

                                        <li><?=__('绑定邮箱：')?><span class="tel"><?=substr($data['user_account']['user_email'],0,2).'******'.substr($data['user_account']['user_email'],-6,6)?></span></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="portal-sub">
                                <ul class="info-list clearfix row">
                                    <li class="col-sm-6">
                                        <h3><?=__('待支付的订单：')?><span class="num"><?=$data['pay']?></span></h3>
                                        <a href="<?=url('User_Order', 'index', '', 'state_type='.StateCode::ORDER_STATE_WAIT_PAY)?>" data-pjax="#page-container"><?=__('查看待支付订单')?> <i class="fa fa-angle-right"></i></a>
                                        <img src="<?=$this->img('user/portal-icon-1.png')?>" alt=""/>
                                    </li>
                                    <li class="col-sm-6">
                                        <h3><?=__('待收货的订单：')?><span class="num"><?=$data['confirm']?></span></h3>
                                        <a href="<?=url('User_Order', 'index', '', 'state_type='.StateCode::ORDER_STATE_SHIPPED)?>" data-pjax="#page-container"><?=__('查看待收货订单')?> <i class="fa fa-angle-right"></i></a>
                                        <img src="<?=$this->img('user/portal-icon-2.png')?>" alt=""/>
                                    </li>
                                    <li class="col-sm-6">
                                        <h3><?=__('待评价商品数：')?><span class="num"><?=$data['comment']?></span></h3>
                                        <a href="<?=url('User_Order', 'comment', '', 'state_type='.StateCode::ORDER_STATE_FINISH)?>" data-pjax="#page-container"><?=__('查看待评价商品')?> <i
                                                    class="fa fa-angle-right"></i></a>
                                        <img src="<?=$this->img('user/portal-icon-3.png')?>" alt=""/>
                                    </li>
                                    <li class="col-sm-6">
                                        <h3><?=__('喜欢的商品：')?><span class="num"><?=$data['favorites_item']?></span></h3>
                                        <a href="<?=url('User_Favorites', 'item','')?>" data-pjax="#page-container"><?=__('查看喜欢的商品')?> <i class="fa fa-angle-right"></i></a>
                                        <img src="<?=$this->img('user/portal-icon-4.png')?>" alt=""/>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ./ Center colunm -->
        </div>
        <!-- ./row-->
    </div>
</div>




