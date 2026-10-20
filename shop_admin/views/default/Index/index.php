<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<?php


//  将数据使用HTML再次展现 见图3
function tree2menu($tree, $prefix='menu_', $root=0)
{

    foreach ($tree as $k=>$leaf)
    {
        echo str_repeat("\t", $root);
        echo $leaf[$prefix . 'name'];


        echo str_repeat("\t", 4-$root) . str_replace(array("\r", "\n", "\t", "\r"), array('', ';', '', ''), strip_tags($leaf[$prefix . 'note']));
        echo  "\n";


        if (!empty($leaf['children']))
        {
            tree2menu($leaf['children'], $prefix, $root+1);
        }
    }
}

//tree2menu($data['menu_rows'], 'menu_', 0);
//die();
?>

<style type="text/css">

#tabManage {
    display: none;
}
#tabManage i {
    margin-top: 26px;
}
.fa-times-circle:before {
    content: "\f00d";

}
.sidebar-menu {
    z-index: 999;
}
.main-menu li {
    text-align: left;
}
/*.sidebar-menu.fixed .sidebar-menu-inner {
    overflow: hidden;
}*/
.main-menu>.has-sub.expanded.active {
   // border-left: 4px solid #19AA8D;
    background: #00246B;
}
.logo a .img1 {
    width: 110px;
    padding: 10px;
}
/*.main-menu>.has-sub.expanded.active>a:first-child {
    background: #36405c;

    position: relative;
     box-shadow: 0 0 black;
}
.main-menu>.has-sub.expanded.active>a:first-child>span {
    margin-left: -50px;
}
.main-menu>.has-sub.expanded.active>a:first-child>.icon {
    position: absolute;
    right: 0;
}
*/
.main-menu>.has-sub.expanded.active>ul>li.active>a {
    background: #2b63f6;
}
.main-menu>.has-sub.expanded.active>ul>li.active>ul>li.active>a {
    background: #00246B;
}
  .sidebar-menu,
  .l-tab-links
  {
	background:#00246B;
   }
   .sidebar-menu {
       text-align: center;
   }
   .sidebar-menu .main-menu a {
       color: #a7b1c2;
       border-bottom: none;
       padding-left: 15px;
       padding-right: 15px;
       font-weight: 600;
      /* margin-left: -30px;*/
   }
   .sidebar-menu .main-menu li.has-sub>a:before {
       font-size: 14px;
       color: #cccccc;
       margin-top: 3px;
   }

   .sidebar-menu .main-menu ul li a {
       color: #a7b1c2;
       font-weight: 600;
       padding: 10px 5px;
   }
   .l-tab-links-item-close {
       color: #fff;
   }
   .icon {
      width: 1em;
      height: 1em;
      vertical-align: -0.15em;
      font-size: 2rem;
      fill: currentColor;
      overflow: hidden;
      color: #fff;
      margin:0 10px;
        padding-top: .2rem;
    }
.sidebar-menu {
    width: 200px;
}
.sidebar-menu .main-menu  {
    padding: 0;
}
.sidebar-menu .main-menu {
    margin-top: 10px;
}
.sidebar-menu .logo-env {
    background: #00246B;
    padding: 0px 45px 0px 45px;
}

.sidebar-menu.collapsed .logo-env {
    padding:0;
}
.sidebar-menu.collapsed .logo-env .logo {
   height: 62px;
}
.sidebar-menu.collapsed .logo-env .logo-collapsed {
    height: 62px;
    line-height: 62px;
}
/* 内容部分的tab标题样式 l-tab-links ul */

.l-tab-links ul {
    margin-left: 0;

}
.l-tab-links li  {
    width: 140px;
    text-align: center;
    color: #3C8DBC;
    // height: 60px;
    // line-height: 60px;
    top:0;
	height: 30px;
	line-height: 30px;
	margin: 12px 0 0 20px;
	border-radius: 4px;
	
}
.l-tab-links li.l-selected {
	color: #fff;
    border: none;
    height: 30px;
    line-height: 30px;
}
.l-tab-links li.l-selected {

}
.l-tab-links li.l-selected a {
	background:#006AFB;
    color:#fff;
    font-size:13px;
	border-radius: 4px;
}
.l-tab-links li:hover{
    // background:#3AA5DE;
}
.l-tab-links li a {
	background:#E5F0FF;
    margin: 0;
    color: #000;
    font-size: 13px;
}

.l-tab-links {
    height:60px;
}
.l-tab-links-item-close {
    top: 8px;
    right:10px;
}

.l-selected .l-tab-links-item-close {
    background-position: 0 -12px;
    top: 8px;
}

.l-menu-inner {
    background: #F4F6FF !important;
}
.l-menu-item {
    overflow: hidden;
}
.l-menu-item-text {
    left: 20%;
}
.l-menu-item:hover {
    background:#ccc;
}


.l-tab-wrap {
    position: relative;
    display: flex;
    justify-content: space-between;
}

.top-bar .ul1 {
    top: 60px;
    width: 100px;
}
.l-tab-links {
    height: 62px;
}

.ul1 li:hover {
    background: #f5f5f5;
}
.ul1 li a {
    text-align: center;
    color: #5F6699;
    height: 40px;
    line-height: 40px;
    padding: 0;
    display: block
}
.l-tab-links {
  background:#fff;
    flex-grow: 1;
}
.logo a .img1 {
    width: 110px;
    padding: 10px;
}
.addhome a{
    /* width: 70px; */
    color: #fff;
    margin-right:13px;
    height: 60px;
    line-height: 60px;
}
.img_home {
    width:24px !important;
    margin :0 10px !important;
}
.img_home img {
    width: 100%;
}

/*.main-menu>.has-sub.expanded.active>a:first-child>span {
    margin-left: -80px
}*/

.sidebar-menu .main-menu ul li a {
    padding-left: 55px;
    text-align: left;
}
.sidebar-menu .main-menu ul li ul li a {
    padding-left: 70px;
}

.top-bar {
    background: #fff;
    /*background: transparent;*/
    flex-grow: 0;
    display: flex;
    justify-content: space-between;
    padding-right: 30px;
    z-index: 9999;
    position: absolute;
    top: 0;
    right: 0
}
.top-bar-item {
    padding: 0 10px 0 10px;
    position: relative;
}
.top-bar-item a {
    color: #000;
    height: 60px;
    line-height: 60px;
    display: block;
}

@media screen and (min-width: 768px){
    .sidebar-menu.collapsed .sidebar-menu-inner .main-menu a {
        /*margin-left: 0px;*/
    }
}

.l-tab-links-left, .l-tab-links-right {
    top: 0;
    height: 62px;
    background: #fff;
    border: 1px solid #dedede;
    right: 245px;
}
.l-tab-links-left i, .l-tab-links-right i {
    border-style: solid;
    border-width: 5px;
    font-size: 0;
    margin: 25px 0 0;
    display: block;
    width: 0;
    height: 0;
    overflow: hidden;
}

</style>
<div class="settings-pane">

    <a href="#" data-toggle="settings-pane" data-animate="true">
        &times;
    </a>

    <div class="settings-pane-inner">

        <div class="row">

            <div class="col-md-4">

                <div class="user-info">

                    <div class="user-image">
                        <a href="<?=url('User_Account', 'index', '', '', array(), 'default', 'e', Zero_Registry::get('base_url') . '/account.php')?>">
                            <img src="<?=img(@$data['user_row']['user_avatar'], 128)?>" class="img-responsive img-circle" />
                        </a>
                    </div>

                    <div class="user-details">

                        <h3>
                            <a href="<?=url('User_Account', 'index', '', '', array(), 'default', 'e', Zero_Registry::get('base_url') . '/account.php')?>"><?=(isset($data['store']['store_name']) ? $data['store']['store_name'] : (isset($data['chain']['chain_name']) ? $data['chain']['chain_name'] : self::$data['user']['user_nickname']))?></a>

                            <!-- Available statuses: is-online, is-idle, is-busy and is-offline -->
                            <span class="user-status is-online"></span>

                            <a href="<?=url('Login', 'logout')?>"><i class="icon-logout"></i></a>
                        </h3>

                        <!--
                        <p class="user-title">Web Developer</p>

                        <div class="user-links">
                            <a href="extra-profile.html" class="btn btn-primary">Edit Profile</a>
                            <a href="extra-profile.html" class="btn btn-success">Upgrade</a>
                        </div>
                        -->
                    </div>

                </div>

            </div>

            <div class="col-md-8 link-blocks-env">
                <!--
                <div class="links-block left-sep">
                    <h4>
                        <span>Notifications</span>
                    </h4>

                    <ul class="list-unstyled">
                        <li>
                            <input type="checkbox" class="cbr cbr-primary" checked="checked" id="sp-chk1" />
                            <label for="sp-chk1">Messages</label>
                        </li>
                        <li>
                            <input type="checkbox" class="cbr cbr-primary" checked="checked" id="sp-chk2" />
                            <label for="sp-chk2">Events</label>
                        </li>
                        <li>
                            <input type="checkbox" class="cbr cbr-primary" checked="checked" id="sp-chk3" />
                            <label for="sp-chk3">Updates</label>
                        </li>
                        <li>
                            <input type="checkbox" class="cbr cbr-primary" checked="checked" id="sp-chk4" />
                            <label for="sp-chk4">Server Uptime</label>
                        </li>
                    </ul>
                </div>

                <div class="links-block left-sep">
                    <h4>
                        <a href="#">
                            <span>Help Desk</span>
                        </a>
                    </h4>

                    <ul class="list-unstyled">
                        <li>
                            <a href="#">
                                <i class="fa-angle-right"></i>
                                Support Center
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="fa-angle-right"></i>
                                Submit a Ticket
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="fa-angle-right"></i>
                                Domains Protocol
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="fa-angle-right"></i>
                                Terms of Service
                            </a>
                        </li>
                    </ul>
                </div>
                -->
            </div>

        </div>

    </div>

</div>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->

    <!-- Add "fixed" class to make the sidebar fixed always to the browser viewport. -->
    <!-- Adding class "toggle-others" will keep only one menu item open at a time. -->
    <!-- Adding class "collapsed" collapse sidebar root elements and show only icons. -->
    <div class="sidebar-menu toggle-others fixed" id="sidebar-menu">

        <div class="sidebar-menu-inner">



            <!-- Sidebar User Info Bar - Added in 1.3 -->
            <?php if( $this->isPlantformRole ){ ?>

            <header class="logo-env <?=eq($this->isPlantformRole, false, 'hide')?>  ">

                <!-- logo -->
                <!-- <div class="logo">
                    <a href="dashboard-1.html" class="logo-expanded" data-toggle="sidebar">
                        <img src="<?= Base_ConfigModel::getConfig('text_site_logo', $this->img('logo@2x.png'))?>" width="180" alt="" />
                    </a>

                    <a href="dashboard-1.html" class="logo-collapsed" data-toggle="sidebar">
                        <img src="<?=Base_ConfigModel::getConfig('textmini_site_logo', $this->img('logo-collapsed@2x.png'))?>" width="40" alt="" />
                    </a>
                </div> -->
                <div class="logo">
                    <a href="dashboard-1.html" class="logo-expanded" data-toggle="sidebar" >
                        <img src="<?=Base_ConfigModel::getConfig('textmini_site_logo', $this->img('logo-collapsed@2x.png'))?>" width="155" height="61" alt="" class="img1" />
                   <!--  <a href="dashboard-1.html" class="logo-collapsed" data-toggle="sidebar">
                        <img src="<?=Base_ConfigModel::getConfig('textmini_site_logo', $this->img('logo-collapsed@2x.png'))?>" width="40" alt="" />
                    </a> -->
                    <a href="dashboard-1.html" class="logo-collapsed" data-toggle="sidebar">
                        <img src="<?=$this->img('')?>qietu/logo.png" width="40" alt="" />
                    </a>

                </div>

                <!-- This will toggle the mobile menu and will be visible only on mobile devices -->
                <div class="mobile-menu-toggle visible-xs">
                    <a href="#" data-toggle="user-info-menu">
                        <i class="fa-bell-o"></i>
                        <span class="badge badge-success">7</span>
                    </a>

                    <a href="#" data-toggle="mobile-menu">
                        <i class="fa-bars"></i>
                    </a>
                </div>

                <!-- This will open the popup with user profile settings, you can use for any purpose, just be creative -->
               <!--  <div class="settings-icon">
                    <a href="#" data-toggle="settings-pane" data-animate="true">
                        <i class="fa-gear"></i>
                    </a>
                </div>
 -->

            </header>
            <?php } else { ?>
            <section class="sidebar-user-info" >
                <div class="sidebar-user-info-inner">
                    <a  href="<?=url('User_Account', 'index', '', '', array(), 'default', 'e', Zero_Registry::get('base_url') . '/account.php')?>" target="_blank" class="user-profile notside"  data-toggle="sidebar">
                        <img src="<?=img(@$data['user_row']['user_avatar'], 60)?>" width="60" height="60" class="img-circle img-corona" alt="user-pic" />
                        <span>
                            <strong><?=(isset($data['store']['store_name']) ? $data['store']['store_name'] : (isset($data['chain']['chain_name']) ? $data['chain']['chain_name'] : self::$data['user']['user_account']))?></strong>
                            <!--CEO-->
                        </span>
                    </a>

                </div>
            </section>
            <?php } ?>


            <?php


            //  将数据使用HTML再次展现 见图3
            function tree2html($tree, $prefix='menu_', $root=false)
            {
                echo $root ? '<ul id="main-menu" class="main-menu">' : '<ul>';

                foreach ($tree as $k=>$leaf)
                {
                    echo '<li class="' . $leaf['menu_class'] . '">';
                    // echo '<li class="opened">';

                    if( $leaf['menu_url'] ){
                        echo sprintf('<a tabid="%s" tabtxt="%s" %s href="%s" >', $leaf[$prefix . 'id'], __($leaf[$prefix . 'name']), $leaf[$prefix . 'rel'] ?  'rel="' . $leaf[$prefix . 'rel'] . '"' : '',  $leaf['menu_url']);
                    } else {
                        echo sprintf('<a tabid="%s" tabtxt="%s" %s href="%s" >', $leaf[$prefix . 'id'], __($leaf[$prefix . 'name']), $leaf[$prefix . 'rel'] ?  'rel="' . $leaf[$prefix . 'rel'] . '"' : '',  sprintf('%s?mdu=%s&ctl=%s&met=%s&typ=e&menu_id=%s&%s', Zero_Registry::get('url'), $leaf['menu_url_mdu'], $leaf['menu_url_ctl'], $leaf['menu_url_met'], $leaf['menu_id'], $leaf['menu_url_parem']));
                    }


                    echo $leaf[$prefix . 'icon'] ? '<svg class="icon" aria-hidden="true"><use xlink:href="#' . $leaf[$prefix . 'icon'] . '"></use></svg>' : '';
                    echo '<span class="title">' . __($leaf[$prefix . 'name']) . '</span>';


                    echo $leaf[$prefix . 'bubble'] ? '<span class="label label-pink pull-right hidden-collapsed">' . $leaf[$prefix . 'bubble'] . '</span>' : '';


                    echo '</a>';

                    if (!empty($leaf['children']))
                    {
                        tree2html($leaf['children'], $prefix, false);
                    }

                    echo '</li>';
                }

                echo '</ul>';
            }

            tree2html($data['menu_rows'], 'menu_', true);
            ?>


        </div>

    </div>

    <div class="main-content">
        <?php if (false):?>
        <nav class="navbar user-info-navbar"  role="navigation"><!-- User Info, Notifications and Menu Bar -->

            <!-- Left links for user info navbar -->
            <ul class="user-info-menu left-links list-inline list-unstyled">

                <li class="hidden-sm hidden-xs"><!--hidden-sm hidden-xs -->
                    <a href="#" data-toggle="sidebar">
                        <i class="fa-bars"></i>
                    </a>
                </li>


                <li class="dropdown hover-line">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="fa-users"></i>
                    </a>

                    <ul class="dropdown-menu messages">
                        <li>

                            <ul class="dropdown-menu-list list-unstyled ps-scrollbar">

                                <li class="active"><!-- "active" class means message is unread -->
                                    <a href="#">
                                        <span class="line">
                                            <strong><?=__('老板/管理员')?></strong>
                                            <span class="light small">- <?=__('关注我的生意')?></span>
                                        </span>
                                    </a>
                                </li>

                                <li class="active">
                                    <a href="#">
                                        <span class="line">
                                            <strong><?=__('运营')?></strong>
                                            <span class="light small">- <?=__('订货商城店铺装修、营销活动、基础规范制定、根据运营计划汇总采购需求，统一进行商品采购')?></span>
                                        </span>
                                    </a>
                                </li>

                                <li>
                                    <a href="#">
                                        <span class="line">
                                            <?=__('订单及客服')?>
                                            <span class="light small">- <?=__('发货处理，提交采购需求单')?></span>
                                        </span>
                                    </a>
                                </li>

                                <li>
                                    <a href="#">
                                        <span class="line">
                                            <?=__('客户经理')?>
                                            <span class="light small">-<?=__('维护客户关系')?></span>
                                        </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <span class="line">
                                            <?=__('会计')?>
                                            <span class="light small">- <?=__('客户款项')?></span>
                                        </span>
                                    </a>
                                </li>
                            </ul>

                        </li>
                    </ul>
                </li>

                <li class="dropdown hover-line">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="fa-envelope-o"></i>
                        <span class="badge badge-green">15</span>
                    </a>

                    <ul class="dropdown-menu messages">
                        <li>

                            <ul class="dropdown-menu-list list-unstyled ps-scrollbar">

                                <li class="active"><!-- "active" class means message is unread -->
                                    <a href="#">
                                        <span class="line">
                                            <strong>Luc Chartier</strong>
                                            <span class="light small">- yesterday</span>
                                        </span>

                                        <span class="line desc small">
                                            This ain’t our first item, it is the best of the rest.
                                        </span>
                                    </a>
                                </li>

                                <li class="active">
                                    <a href="#">
                                        <span class="line">
                                            <strong>Salma Nyberg</strong>
                                            <span class="light small">- 2 days ago</span>
                                        </span>

                                        <span class="line desc small">
                                            Oh he decisively impression attachment friendship so if everything.
                                        </span>
                                    </a>
                                </li>

                                <li>
                                    <a href="#">
                                        <span class="line">
                                            Hayden Cartwright
                                            <span class="light small">- a week ago</span>
                                        </span>

                                        <span class="line desc small">
                                            Whose her enjoy chief new young. Felicity if ye required likewise so doubtful.
                                        </span>
                                    </a>
                                </li>

                                <li>
                                    <a href="#">
                                        <span class="line">
                                            Sandra Eberhardt
                                            <span class="light small">- 16 days ago</span>
                                        </span>

                                        <span class="line desc small">
                                            On so attention necessary at by provision otherwise existence direction.
                                        </span>
                                    </a>
                                </li>

                                <!-- Repeated -->

                                <li class="active"><!-- "active" class means message is unread -->
                                    <a href="#">
                                        <span class="line">
                                            <strong>Luc Chartier</strong>
                                            <span class="light small">- yesterday</span>
                                        </span>

                                        <span class="line desc small">
                                            This ain’t our first item, it is the best of the rest.
                                        </span>
                                    </a>
                                </li>

                                <li class="active">
                                    <a href="#">
                                        <span class="line">
                                            <strong>Salma Nyberg</strong>
                                            <span class="light small">- 2 days ago</span>
                                        </span>

                                        <span class="line desc small">
                                            Oh he decisively impression attachment friendship so if everything.
                                        </span>
                                    </a>
                                </li>

                                <li>
                                    <a href="#">
                                        <span class="line">
                                            Hayden Cartwright
                                            <span class="light small">- a week ago</span>
                                        </span>

                                        <span class="line desc small">
                                            Whose her enjoy chief new young. Felicity if ye required likewise so doubtful.
                                        </span>
                                    </a>
                                </li>

                                <li>
                                    <a href="#">
                                        <span class="line">
                                            Sandra Eberhardt
                                            <span class="light small">- 16 days ago</span>
                                        </span>

                                        <span class="line desc small">
                                            On so attention necessary at by provision otherwise existence direction.
                                        </span>
                                    </a>
                                </li>

                            </ul>

                        </li>

                        <li class="external">
                            <a href="mailbox-main.html">
                                <span>All Messages</span>
                                <i class="fa-link-ext"></i>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="dropdown hover-line">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="fa-bell-o"></i>
                        <span class="badge badge-purple">7</span>
                    </a>

                    <ul class="dropdown-menu notifications">
                        <li class="top">
                            <p class="small">
                                <a href="#" class="pull-right">Mark all Read</a>
                                You have <strong>3</strong> new notifications.
                            </p>
                        </li>

                        <li>
                            <ul class="dropdown-menu-list list-unstyled ps-scrollbar">
                                <li class="active notification-success">
                                    <a href="#">
                                        <i class="fa-user"></i>

                                        <span class="line">
                                            <strong>New user registered</strong>
                                        </span>

                                        <span class="line small time">
                                            30 seconds ago
                                        </span>
                                    </a>
                                </li>

                                <li class="active notification-secondary">
                                    <a href="#">
                                        <i class="fa-lock"></i>

                                        <span class="line">
                                            <strong>Privacy settings have been changed</strong>
                                        </span>

                                        <span class="line small time">
                                            3 hours ago
                                        </span>
                                    </a>
                                </li>

                                <li class="notification-primary">
                                    <a href="#">
                                        <i class="fa-thumbs-up"></i>

                                        <span class="line">
                                            <strong>Someone special liked this</strong>
                                        </span>

                                        <span class="line small time">
                                            2 minutes ago
                                        </span>
                                    </a>
                                </li>

                                <li class="notification-danger">
                                    <a href="#">
                                        <i class="fa-calendar"></i>

                                        <span class="line">
                                            John cancelled the event
                                        </span>

                                        <span class="line small time">
                                            9 hours ago
                                        </span>
                                    </a>
                                </li>

                                <li class="notification-info">
                                    <a href="#">
                                        <i class="fa-database"></i>

                                        <span class="line">
                                            The server is status is stable
                                        </span>

                                        <span class="line small time">
                                            yesterday at 10:30am
                                        </span>
                                    </a>
                                </li>

                                <li class="notification-warning">
                                    <a href="#">
                                        <i class="fa-envelope-o"></i>

                                        <span class="line">
                                            New comments waiting approval
                                        </span>

                                        <span class="line small time">
                                            last week
                                        </span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="external">
                            <a href="#">
                                <span>View all notifications</span>
                                <i class="fa-link-ext"></i>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Added in v1.2 -->
                <li class="dropdown hover-line language-switcher">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <img src="<?=$this->img('')?>flags/flag-uk.png" alt="flag-uk" />
                        English
                    </a>

                    <ul class="dropdown-menu languages">
                        <li>
                            <a href="#">
                                <img src="<?=$this->img('')?>flags/flag-al.png" alt="flag-al" />
                                Shqip
                            </a>
                        </li>
                        <li class="active">
                            <a href="#">
                                <img src="<?=$this->img('')?>flags/flag-uk.png" alt="flag-uk" />
                                English
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img src="<?=$this->img('')?>flags/flag-de.png" alt="flag-de" />
                                Deutsch
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img src="<?=$this->img('')?>flags/flag-fr.png" alt="flag-fr" />
                                Fran&ccedil;ais
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img src="<?=$this->img('')?>flags/flag-br.png" alt="flag-br" />
                                Portugu&ecirc;s
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img src="<?=$this->img('')?>flags/flag-es.png" alt="flag-es" />
                                Espa&ntilde;ol
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>


            <!-- Right links for user info navbar -->
            <ul class="user-info-menu right-links list-inline list-unstyled">
                <li class="search-form"><!-- You can add "always-visible" to show make the search input visible -->

                    <form name="userinfo_search_form" method="get" action="extra-search.html">
                        <input type="text" name="s" class="form-control search-field" placeholder="Type to search..." />

                        <button type="submit" class="btn btn-link">
                            <i class="linecons-search"></i>
                        </button>
                    </form>

                </li>

                <?php if (self::isLogin()):?>
                    <li class="dropdown user-profile">
                        <a href="#" data-toggle="dropdown">
                            <img src="<?=img(@$data['user_row']['user_avatar'], 160)?>" alt="user-image" class="img-circle img-inline userpic-32" width="28" />
                            <span>
                                <?=(isset($data['store']['store_name']) ? $data['store']['store_name'] : (isset($data['chain']['chain_name']) ? $data['chain']['chain_name'] : self::$data['user']['user_nickname']))?>
                                <i class="fa-angle-down"></i>
                            </span>
                        </a>

                        <ul class="dropdown-menu user-profile-menu list-unstyled">
                            <li>
                                <a href="#edit-profile">
                                    <i class="fa-edit"></i>
                                    New Post
                                </a>
                            </li>
                            <li>
                                <a href="#settings">
                                    <i class="fa-wrench"></i>
                                    Settings
                                </a>
                            </li>
                            <li>
                                <a href="<?=url('User', 'profile')?>">
                                    <i class="fa-user"></i>
                                    Profile
                                </a>
                            </li>
                            <li>
                                <a href="#help">
                                    <i class="fa-info"></i>
                                    Help
                                </a>
                            </li>
                            <li class="last">
                                <a href="<?=url('Login', 'logout')?>">
                                    <i class="fa-lock"></i>
                                    Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <a href="#" data-toggle="chat">
                            <i class="fa-comments-o"></i>
                        </a>
                    </li>
                <?php else: ?>
                    <a class=" btn-primary btn-sm" href="<?=url('Login', 'login') . LoginModel::callbackStr()?>"><?=__('我已注册，现在登录')?></a>  |  <a class="btn-info btn-sm"  href="<?=url('Login', 'register') . LoginModel::callbackStr()?>"><?=__('立即注册')?></a>&nbsp;&nbsp;
                <?php endif; ?>


            </ul>

        </nav>
        <?php endif;?>

        <div class="page-tab-navbar" id="page-tab-container"><!-- .main-content - nav - footer -->
            <div class="page-tab" id="page-tab">
            </div>
        </div>

        <div class="top-bar">
            <div class="top-bar-item" style="display:none">
                <a href="javascript:;" target="_blank" class="dropdown-toggle" data-toggle="dropdown">
                    <span><?=$data['language_settings'][$data['language_id']]['language_name']?></span></a>
                    <ul class="dropdown-menu ul1 pull-right">
                        <?php foreach ($data['language_settings'] as $language_setting):?>
                        <?php if ($language_setting['language_status']):?>
                        <li>
                            <a href="<?=Zero_Registry::get('base_url')?>/administrator.php?locale=<?=$language_setting['language_code']?>"><?=$language_setting['language_name']?></a>
                        </li>
                        <?php endif;?>
                    <?php endforeach;?>

                </ul>
            </div>

             <div class="top-bar-item">
                <a href="<?=Zero_Registry::get('base_url')?>" target="_blank">
                    <img class="img_home" src="<?=$this->img('')?>qietu/gohome.png"><span><?=__('商城首页')?></span></a>
            </div>
            <div class="top-bar-item">
                <a href="javascript:;" target="_blank" class="dropdown-toggle" data-toggle="dropdown">
                    <img class="img_home" src="<?=$this->img('')?>qietu/Lockscreen.png"><span><?=self::$data['user']['user_nickname']?></span></a>
                <ul class="dropdown-menu ul1 pull-right"><li><a href="<?=Zero_Registry::get('url')?>?ctl=Login&met=logout"><?=__('退出登录')?></a></li></ul>
            </div>
        </div>
    </div>

    <?php if (Base_ConfigModel::getConfig('chat_enable', true)):?>
    <div id="chat" class="fixed"><!-- start: Chat Section -->

        <div class="chat-inner">


            <h2 class="chat-header">
                <a  href="#" class="chat-close" data-toggle="chat">
                    <i class="fa-plus-circle rotate-45deg"></i>
                </a>

                <b id="chat_title">Chat</b>
                <span class="badge badge-success is-hidden">0</span>
            </h2>

            <script type="text/javascript">
                //  Here is just a sample how to open chat conversation box
                jQuery(document).ready(function($)
                {
                    var $chat_conversation = $(".chat-conversation");

                    $(".chat-group a").on('click', function(ev)
                    {
                        ev.preventDefault();

                        $chat_conversation.toggleClass('is-open');

                        $(".chat-conversation textarea").trigger('autosize.resize').focus();
                    });

                    $(".conversation-close").on('click', function(ev)
                    {
                        ev.preventDefault();
                        $chat_conversation.removeClass('is-open');
                    });
                });
            </script>


            <div class="chat-group">
                <strong>Favorites</strong>

                <a href="#"><span class="user-status is-online"></span> <em>Catherine J. Watkins</em></a>
                <a href="#"><span class="user-status is-online"></span> <em>Nicholas R. Walker</em></a>
                <a href="#"><span class="user-status is-busy"></span> <em>Susan J. Best</em></a>
                <a href="#"><span class="user-status is-idle"></span> <em>Fernando G. Olson</em></a>
                <a href="#"><span class="user-status is-offline"></span> <em>Brandon S. Young</em></a>
            </div>


            <div class="chat-group">
                <strong>Work</strong>

                <a href="#"><span class="user-status is-busy"></span> <em>Rodrigo E. Lozano</em></a>
                <a href="#"><span class="user-status is-offline"></span> <em>Robert J. Garcia</em></a>
                <a href="#"><span class="user-status is-offline"></span> <em>Daniel A. Pena</em></a>
            </div>


            <div class="chat-group">
                <strong>Other</strong>

                <a href="#"><span class="user-status is-online"></span> <em>Dennis E. Johnson</em></a>
                <a href="#"><span class="user-status is-online"></span> <em>Stuart A. Shire</em></a>
                <a href="#"><span class="user-status is-online"></span> <em>Janet I. Matas</em></a>
                <a href="#"><span class="user-status is-online"></span> <em>Mindy A. Smith</em></a>
                <a href="#"><span class="user-status is-busy"></span> <em>Herman S. Foltz</em></a>
                <a href="#"><span class="user-status is-busy"></span> <em>Gregory E. Robie</em></a>
                <a href="#"><span class="user-status is-busy"></span> <em>Nellie T. Foreman</em></a>
                <a href="#"><span class="user-status is-busy"></span> <em>William R. Miller</em></a>
                <a href="#"><span class="user-status is-idle"></span> <em>Vivian J. Hall</em></a>
                <a href="#"><span class="user-status is-offline"></span> <em>Melinda A. Anderson</em></a>
                <a href="#"><span class="user-status is-offline"></span> <em>Gary M. Mooneyham</em></a>
                <a href="#"><span class="user-status is-offline"></span> <em>Robert C. Medina</em></a>
                <a href="#"><span class="user-status is-offline"></span> <em>Dylan C. Bernal</em></a>
                <a href="#"><span class="user-status is-offline"></span> <em>Marc P. Sanborn</em></a>
                <a href="#"><span class="user-status is-offline"></span> <em>Kenneth M. Rochester</em></a>
                <a href="#"><span class="user-status is-offline"></span> <em>Rachael D. Carpenter</em></a>
            </div>

        </div>

        <!-- conversation template -->
        <div class="chat-conversation">

            <div class="conversation-header">
                <a href="#" class="conversation-close">
                    &times;
                </a>

                <span class="user-status is-online"></span>
                <span class="display-name">Arlind Nushi</span>
                <small>Online</small>
            </div>

            <ul class="conversation-body">
                <li>
                    <span class="user">Arlind Nushi</span>
                    <span class="time">09:00</span>
                    <p>Are you here?</p>
                </li>
                <li class="odd">
                    <span class="user">Brandon S. Young</span>
                    <span class="time">09:25</span>
                    <p>This message is pre-queued.</p>
                </li>
                <li>
                    <span class="user">Brandon S. Young</span>
                    <span class="time">09:26</span>
                    <p>Whohoo!</p>
                </li>
                <li class="odd">
                    <span class="user">Arlind Nushi</span>
                    <span class="time">09:27</span>
                    <p>Do you like it?</p>
                </li>
            </ul>

            <div class="chat-textarea">
                <textarea class="form-control autogrow" placeholder="Type your message"></textarea>
            </div>

        </div>

        <!-- end: Chat Section -->
    </div>
    <?php endif;?>
</div>

<?php if (Base_ConfigModel::getConfig('chat_enable', false)):?>
<div class="footer-sticked-chat"><!-- Start: Footer Sticked Chat -->

    <script type="text/javascript">
        function toggleSampleChatWindow()
        {
            var $chat_win = jQuery("#sample-chat-window");

            $chat_win.toggleClass('open');

            if($chat_win.hasClass('open'))
            {
                var $messages = $chat_win.find('.ps-scrollbar');

                if($.isFunction($.fn.perfectScrollbar))
                {
                    $messages.perfectScrollbar('destroy');

                    setTimeout(function(){
                        $messages.perfectScrollbar();
                        $chat_win.find('.form-control').focus();
                    }, 300);
                }
            }

            jQuery("#sample-chat-window form").on('submit', function(ev)
            {
                ev.preventDefault();
            });
        }

        jQuery(document).ready(function($)
        {
            $(".footer-sticked-chat .chat-user, .other-conversations-list a").on('click', function(ev)
            {
                ev.preventDefault();
                toggleSampleChatWindow();
            });

            $(".mobile-chat-toggle").on('click', function(ev)
            {
                ev.preventDefault();

                $(".footer-sticked-chat").toggleClass('mobile-is-visible');
            });
        });
    </script>

    <ul class="chat-conversations list-unstyled">

        <!-- Extra Chat Conversations collected not to exceed window width -->
        <li class="browse-more">
            <a href="#" class="chat-user">
                <i class="linecons-comment"></i>
                <span>3</span>
            </a>

            <!-- These conversations are hidden in screen -->
            <ul class="other-conversations-list">
                <li>
                    <!-- Minimal User Info Link -->
                    <a href="#" >
                        Catherine J. Watkins
                        <span>&times;</span>
                    </a>
                </li>
                <li>
                    <!-- Minimal User Info Link -->
                    <a href="#" >
                        Nicholas R. Walker
                        <span>&times;</span>
                    </a>
                </li>
                <li>
                    <!-- Minimal User Info Link -->
                    <a href="#" >
                        Susan J. Best
                        <span>&times;</span>
                    </a>
                </li>
            </ul>
        </li>

        <li id="sample-chat-window">
            <!-- User Info Link -->
            <a href="#"  class="chat-user">
                <span class="user-status is-online"></span>
                Art Ramadani
            </a>

            <span class="badge badge-purple">4</span>

            <!-- Conversation Window -->
            <div class="conversation-window">
                <!-- User Info Link in header (used to close the chat bar) -->
                <a href="#"  class="chat-user">
                    <span class="close">&times;</span>

                    <span class="user-status is-online"></span>
                    Art Ramadani
                </a>

                <ul class="conversation-messages ps-scrollbar ps-scroll-down">

                    <!-- Will indicate time -->
                    <li class="time">Thursday 04, December '14</li>

                    <li>
                        <div class="user-info">
                            <a href="#">
                                <img src="<?=img(@$data['user_row']['user_avatar'], 160)?>" width="30" height="30" alt="user-image" />
                            </a>
                        </div>
                        <div class="message-entry">
                            <p>Hello John, how are you?</p>
                        </div>
                    </li>

                    <li class="me"><!-- adding class="me" will indicate that "you" are sending a message -->
                        <div class="message-entry">
                            <p>Hi Art, I am fine :) How about you?</p>
                        </div>
                        <div class="user-info">
                            <a href="#">
                                <img src="<?=$this->img('user-4.png')?>" width="30" height="30" alt="user-image" />
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="user-info">
                            <a href="#">
                                <img src="<?=img(@$data['user_row']['user_avatar'], 160)?>" width="30" height="30" alt="user-image" />
                            </a>
                        </div>
                        <div class="message-entry">
                            <p>Warmth his law design say are person. Pronounce suspected in belonging conveying ye repulsive.</p>
                        </div>
                    </li>

                    <li class="me"><!-- adding class="me" will indicate that "you" are sending a message -->
                        <div class="message-entry">
                            <p>Comfort reached gay perhaps chamber his six detract besides add. Moonlight newspaper.</p>
                            <p>Timed voice share led his widen noisy young.</p>
                            <p>His six detract besides add moonlight newspaper.</p>
                        </div>
                        <div class="user-info">
                            <a href="#">
                                <img src="<?=$this->img('user-4.png')?>" width="30" height="30" alt="user-image" />
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="user-info">
                            <a href="#">
                                <img src="<?=img(@$data['user_row']['user_avatar'], 160)?>" width="30" height="30" alt="user-image" />
                            </a>
                        </div>
                        <div class="message-entry">
                            <p>Hello John, how are you?</p>
                        </div>
                    </li>

                    <li class="me"><!-- adding class="me" will indicate that "you" are sending a message -->
                        <div class="message-entry">
                            <p>Hi Art, I am fine :) How about you?</p>
                        </div>
                        <div class="user-info">
                            <a href="#">
                                <img src="<?=$this->img('user-4.png')?>" width="30" height="30" alt="user-image" />
                            </a>
                        </div>
                    </li>

                    <li>
                        <div class="user-info">
                            <a href="#">
                                <img src="<?=img(@$data['user_row']['user_avatar'], 160)?>" width="30" height="30" alt="user-image" />
                            </a>
                        </div>
                        <div class="message-entry">
                            <p>Hello John, how are you?</p>
                        </div>
                    </li>

                    <!-- Will indicate time -->
                    <li class="time">Today 17:12</li>

                    <li class="me"><!-- adding class="me" will indicate that "you" are sending a message -->
                        <div class="message-entry">
                            <p>Hi Art, I am fine :) How about you?</p>

                        </div>
                        <div class="user-info">
                            <a href="#">
                                <img src="<?=$this->img('user-4.png')?>" width="30" height="30" alt="user-image" />
                            </a>
                        </div>
                    </li>

                </ul>

                <form method="post" class="chat-form">
                    <input type="text" class="form-control"  placeholder="Enter your message..." />
                </form>
            </div>
        </li>

        <li>
            <!-- User Info Link -->
            <a href="#"  class="chat-user">
                <span class="user-status is-idle"></span>
                Ylli Pylla
            </a>
        </li>

        <li>
            <!-- User Info Link -->
            <a href="#"  class="chat-user">
                <span class="user-status is-busy"></span>
                Arlind Nushi
            </a>
        </li>

    </ul>

    <a href="#" class="mobile-chat-toggle">
        <i class="linecons-comment"></i>
        <span class="num">6</span>
        <span class="badge badge-purple">4</span>
    </a>

    <!-- End: Footer Sticked Chat -->
</div>
<?php endif;?>


<script src='<?=$this->js('S_font/iconfont')?>'></script>
<script src='<?=$this->js('myindex')?>'></script>


<script type="text/javascript">
    <!--

    var dataReflush ;// index.jsp页面刷新数据方法
    var tab;
    (function($){

        // init tab height
        if(is('sdevicescreen') || is('devicescreen'))
        {
            $('.main-content').height($('html').height() - $('#sidebar-menu').height() - 10);
            $('#page-tab-container').height($('.main-content').height()- $('.navbar').height() - $('.main-footer').height());
        }
        else
        {
            $('.main-content').height($('html').height());
            $('#page-tab-container').height($('.main-content').height() - $('.navbar').height() - $('.main-footer').height());
        }


        $('#page-tab').ligerTab({
            height: '100%',
            changeHeightOnResize : true,
            onBeforeAddTabItem : function(tabid){
                setCurrentNav(tabid);
            },
            onAfterAddTabItem : function(tabid){

            },
            onAfterSelectTabItem : function(tabid){
                setCurrentNav(tabid);
            },
            onBeforeRemoveTabItem : function(tabid){
                // if(confirm('要关闭吗')){
                // return true;
                // } else{

                // return false;
                // }
                //  try{
                //      var THISPAGE = $('iframe#sales-sales')[0].contentWindow.THISPAGE || {};
                //      var
                //  }catch(e){
                //  }
            },
            onAfterLeaveTabItem: function(tabid){
                switch(tabid){
                    case 'setting-vendorList' :
                        getSupplier();
                        break ;

                    case 'setting-customerList' :
                        getCustomer();
                        break ;

                    case 'setting-storageList' :
                        getStorage();
                        break ;

                    case 'setting-goodsList' :
                        getGoods();
                        break ;

                    case 'setting-settlementaccount' :
                        getAccounts();
                        break ;
                    case 'setting-settlementCL' :
                        getPayments();
                        break ;
                    case 'onlineStore-onlineStoreList' :
                        // getStores();
                        break ;
                    case 'onlineStore-logisticsList' :
                        // getLogistics();
                        break ;
                    case 'setting-staffList' :
                        getStaff();
                        break ;
                }

            },
            onAfterSelectTabItem: function(tabid){
                switch(tabid){
                    case 'index' :
                        dataReflush && dataReflush();
                        break ;
                }

            }
        });

        function setCurrentNav(tabid){
            if(!tabid){return ;}
            var pre = tabid.match((/([a-zA-Z]+)[-]?/))[1];
            $('#nav > li').removeClass('current');
            $('#nav > li.item-' + pre).addClass('current');
        };


        // 增加页签
        tab = $("#page-tab").ligerGetTabManager();
        $('#sidebar-menu').on('click', 'a:not([data-toggle]):not(.notside)', function(e){
            e.preventDefault();
            var right = $(this).data('right');

            /*
             if (right && !Business.verifyRight(right)) {
             return false;
             }
             */

            var tabid = $(this).attr('tabid') || $(this).attr('href').replace('.','_'), url = $(this).attr('href'), showClose = $(this).attr('showClose'), text = $(this).attr('tabTxt') || $(this).text().replace('>',''),parentOpen = $(this).attr('parentOpen');
            var pageTab =  $(this).attr('rel');

            if (pageTab ==  'pageTab')
            {
                if(parentOpen){
                    parent.tab.addTabItem({tabid: tabid, text: text, url: url, showClose: showClose});
                } else {
                    tab.addTabItem({tabid: tabid, text: text, url: url, showClose: showClose});
                }
            } else if( pageTab == 'location' ){
                window.open( url );
            }

            return false;
        });


        <?php
        $user_row = Zero_Perm::getUserRow();
        if ($user_row['user_is_admin']):
        ?>
        tab.addTabItem({tabid: 'dashboard', text: __('仪表盘'), url: SYS.CONFIG.index_url + '?ctl=Index&met=dashboard&typ=e', showClose: false});

        <?php elseif ($user_row['store_ids']):?>

        tab.addTabItem({tabid: 'dashboard', text: __('仪表盘'), url: SYS.CONFIG.index_url + '?mdu=seller&ctl=Index&met=dashboard&typ=e', showClose: false});

        <?php elseif ($user_row['chain_ids']):?>
        tab.addTabItem({tabid: 'dashboard', text: __('仪表盘'), url: SYS.CONFIG.index_url + '?mdu=chain&ctl=Index&met=dashboard&typ=e', showClose: false});

        <?php elseif (Zero_Perm::getSubsiteId()):?>
        tab.addTabItem({tabid: 'dashboard', text: __('仪表盘'), url: SYS.CONFIG.index_url + '?mdu=subsite&ctl=Index&met=dashboard&typ=e', showClose: false});

        <?php elseif ($user_row['admin_channel_id']):?>
        tab.addTabItem({tabid: 'dashboard', text: __('仪表盘'), url: SYS.CONFIG.index_url + '?ctl=Index&met=dashboardChannel&typ=e', showClose: false});

        <?php endif;?>
        // tab.addTabItem({tabid: 'AAA', text: '高兴的啊发达', url: 'c.html', showClose: true});
        // tab.addTabItem({tabid: 'A1', text: '高兴的啊发达', url: 'c.html', showClose: true});
        // tab.addTabItem({tabid: 'A2', text: '高兴的啊发达', url: 'u.html', showClose: true});
        // tab.addTabItem({tabid: 'A3', text: '高兴的啊发达', url: 'c.html', showClose: true});
    })(jQuery);
    // -->
</script>


<script>
    window.zIndex = 1976;
    var CONFIG = {
        DEFAULT_PAGE: true
    };
    // 系统参数控制
    var SYSTEM = {
        version: 1,
        skin: "blue",
        language:"",
        site:"",
        curDate: "1459653678131",  // 系统当前日期
        DBID: "88887780", // 账套ID
        serviceType: "15", // 账套类型，13：表示收费服务，12：表示免费服务
        realName: "体验用户", // 真实姓名
        userName: "Demo", // 用户名
        companyName: "杭州吉尚木业有限公司",    // 公司名称
        companyAddr: "",    // 公司地址
        phone: "",    // 公司电话
        fax: "",    // 公司传真
        postcode: "",    // 公司邮编
        startDate: "2013-11-18", // 启用日期
        currency: "RMB",    // 本位币
        qtyPlaces: "4",    // 数量小数位
        pricePlaces: "4",    // 单价小数位
        amountPlaces: "2", // 金额小数位
        valMethods:    "movingAverage",    // 存货计价方法
        invEntryCount: "",// 试用版单据分录数
        rights: {},// 权限列表
        billRequiredCheck: 1, // 是否启用单据审核功能  1：是、0：否
        requiredCheckStore: 0, // 是否检查负库存  1：是、0：否
        hasOnlineStore: 0,    // 是否启用网店
        enableStorage: 0,    // 是否启用仓储
        genvChBill: 0,    // 生成凭证后是否允许修改单据
        requiredMoney: 1, // 是否启用资金功能  1：是、0：否
        taxRequiredCheck: 1,
        taxRequiredInput: 0,
        isAdmin:true, // 是否管理员
        siExpired:false,// 是否过期
        siType:2, // 服务版本，1表示基础版，2表示标准版
        siVersion:4, // 1表示试用、2表示免费（百度版）、3表示收费，4表示体验版
        Mobile:"",// 当前用户手机号码
        isMobile:true,// 是否验证手机
        isshortUser:false,// 是否联邦用户
        shortName:"",// shortName
        isOpen:false,// 是否弹出手机验证
        enableAssistingProp:1, // 是否开启辅助属性功能  1：是、0：否
        ISSERNUM: 1, // 是否启用序列号 1：是、0：否 （与enableAssistingProp对立，只能启用其一）
        ISWARRANTY: 1, // 是否启用保质期  1：是、0：否
        CheckOutDate: "2016-03-29"
    };
    // 区分服务支持
    SYSTEM.servicePro = SYSTEM.siType === 2 ? 'forbscm3' : 'forscm3';
    SYSTEM.categoryInfo = {};
    SYSTEM.category = {};
    var cacheList = {};    // 缓存列表查询

    // 全局基础数据
    $(function(){
        /*
         * 判断IE6，提示使用高级版本
         */
        if(Public.isIE6) {
            var Oldbrowser = {
                init: function(){
                    this.addDom();
                },
                addDom: function() {
                    var html = $('<div id="browser">您使用的浏览器版本过低，影响网页性能，建议您换用<a href="http:// www.google.cn/chrome/intl/zh-CN/landing_chrome.html" target="_blank">谷歌</a>、<a href="http:// download.microsoft.com/download/4/C/A/4CA9248C-C09D-43D3-B627-76B0F6EBCD5E/IE9-Windows7-x86-chs.exe" target="_blank">IE9</a>、或<a href=http:// firefox.com.cn/" target="_blank">火狐浏览器</a>，以便更好的使用！<a id="bClose" title="关闭">x</a></div>').insertBefore('#container').slideDown(500);
                    this._colse();
                },
                _colse: function() {
                    $('#bClose').click(function(){
                        $('#browser').remove();
                    });
                }
            };
            Oldbrowser.init();
        };

        // getPageConfig();
        /*
        getGoods();
        getStorage();
        getCustomer();
        getSupplier();
        getAddr();
        getUnit();
        getUnitGroup();
        getAccounts();
        getAssistingPropType();
        getAssistingProp();
        getAssistingPropGroup();
        getStaff();
        getBatch();
        syncOnlineStoreInfo();
        */
    });

    // 缓存用户配置
    function getPageConfig(){
        // return;
        Public.ajaxGet('/basedata/userSetting.do?action=list', {}, function(data){
            if(data.status === 200) {
                SYSTEM.pageConfigInfo = {};
                for (var i = 0; i < data.data.rows.length; i++) {
                    var conf = data.data.rows[i];
                    SYSTEM.pageConfigInfo[''+conf.key] = conf['value'] || {};
                    for(var gridId in conf.grids){
                        var g = conf.grids[gridId];
                        if(typeof g != 'function' && g.isReg){
                            var colModel = g.colModel;
                            var tmpArr = [];
                            for (var i = 0; i < colModel.length; i++) {
                                var col = colModel[i];
                                tmpArr.push({
                                    name: col['name']// 列名,唯一标识
                                    ,label: col['label']// 列名
                                    ,hidden: col['hidden']// 显示与隐藏
                                    ,width: col['width']// 宽度
                                })
                            };
                            g.colModel = tmpArr;
                        }
                    }
                };
            } else if (data.status === 250){
                SYSTEM.pageConfigInfo = {};
            } else {
                Public.tips({type: 1, content : data.msg});
            }
        });
    };

    // 缓存用户等级
    SYSTEM.customerLevelList = [];

    // 仓库类型
    SYSTEM.warehouseTypeList = [];

    SYSTEM.stock_bill = [];

    SYSTEM.articleCategoryList = [];

    SYSTEM.storeCategoryList = [];

    SYSTEM.storeGradeList = [];

    SYSTEM.productCategoryList = [];

    SYSTEM.buyItemList = [];

    SYSTEM.rightsGroupList = <?=encode_json(conversion_type(array_values($data['rights_group_rows'])))?>;

    SYSTEM.employeeRightsGroupList = <?=encode_json(conversion_type(array_values($data['employee_rights_group_rows'])))?>;


    // 缓存辅助属性分类
    function getAssistingPropType(){
        if(SYSTEM.isAdmin || SYSTEM.rights.FZSX_QUERY) {
            Public.ajaxGet('/basedata/assistType.do?action=list', {}, function(data){
                if(data.status === 200) {
                    SYSTEM.assistPropTypeInfo = data.data.items;
                } else if (data.status === 250){
                    SYSTEM.assistPropTypeInfo = [];
                } else {
                    Public.tips({type: 1, content : data.msg});
                }
            });
        } else {
            SYSTEM.assistPropTypeInfo = [];
        }
    }
    // 缓存辅助属性
    function getAssistingProp(){
        if(SYSTEM.isAdmin || SYSTEM.rights.FZSX_QUERY) {
            Public.ajaxGet('/basedata/assist.do?action=list&isDelete=2', {}, function(data){
                if(data.status === 200) {
                    SYSTEM.assistPropInfo = data.data.items;
                } else if (data.status === 250){
                    SYSTEM.assistPropInfo = [];
                } else {
                    Public.tips({type: 1, content : data.msg});
                }
            });
        } else {
            SYSTEM.assistPropInfo = [];
        }
    }
/*
    $(function () {
        $(".fancybox.iframe").fancybox({
            iframe : {
                css : {
                    width : '1024px'
                }
            }
        });
    })*/

    var topbar =
        `<div class="top-bar">
            <div class="top-bar-item">
                <a href="<?=Zero_Registry::get('base_url')?>" target="_blank">
                    <img class="img_home" src="<?=$this->img('')?>qietu/gohome.png"><span>商城首页</span></a>
            </div>
            <div class="top-bar-item">
                <a href="javascript:;" target="_blank" class="dropdown-toggle" data-toggle="dropdown">
                    <img class="img_home" src="<?=$this->img('')?>qietu/Lockscreen.png"><span><?=self::$data['user']['user_nickname']?></span></a>
                <ul class="dropdown-menu ul1 pull-right"><li><a href="<?=Zero_Registry::get('url')?>?ctl=Login&met=logout">退出登录</a></li></ul>
            </div>
        </div>`;
    $('.l-tab-wrap').append( topbar );

</script>




<style type="text/css">
#divid {
position:fixed;
z-index:99999999999;
left:50%;
top:50%;
transform:translate(-50%,-50%);
}
#imgid {
width:500px;

}
</style>

<div style="display:none;" id="divid" >
<img  src="" id="imgid" />
</div>

<script>

 // 放大图片的功能
function showBifPic(src){
    $("#imgid").attr("src",src) ;
    $("#divid").css("display","block") ;

}


$("#imgid").click(function(){
      $("#divid").css("display","none");
 });


</script>