<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html;charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,Chrome=1" />
    <meta name="renderer" content="webkit|ie-stand|ie-comp">
    <meta name="renderer" content="webkit">
    <title><?= addslashes($this->getTitle()) ?></title>
    <meta name="keywords" content="<?= addslashes($this->getKeywords()) ?>" />
    <meta name="description" content="<?= addslashes($this->getDescription()) ?>" />

    <link rel="stylesheet" type="text/css" href="<?=$this->css('bootstrap', true)?>" />
    <link rel="stylesheet" type="text/css" href="<?=$this->css('default')?>" />
    <link rel="stylesheet" type="text/css" href="<?=$this->css('base')?>" />
    <link rel="stylesheet" type="text/css" href="<?=$this->css('iconfont')?>" />
    <?php if (method_exists($this, 'getPreLoadCss')):?>
        <?php foreach ($this->getPreLoadCss() as $url):?>
            <link rel="stylesheet" type="text/css" href="<?=$url?>" />
        <?php endforeach;?>
    <?php endif;?>

    <link rel="apple-touch-icon" href="<?=$this->img?>/ios/Icon-152.png" sizes="152x152">
    <link rel="apple-touch-icon" href="<?=$this->img?>/ios/Icon-120.png" sizes="120x120">
    <link rel="apple-touch-icon" href="<?=$this->img?>/ios/Icon-76.png" sizes="76x76">
    <link rel="apple-touch-icon" href="<?=$this->img?>/ios/Icon-60.png" sizes="60x60">
    <link rel="shortcut icon" href="<?=$this->img('favicon.ico')?>" type="image/x-icon" />

    <!--[if lt IE 9]>
    <script type="text/javascript" src="<?=$this->js('IE9', true)?>"></script>
    <![endif]-->

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="//cdn.bootcss.com/html5shiv/3.7.2/html5shiv.min.js"></script>
    <script src="//cdn.bootcss.com/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <script type="text/javascript">

        window.SYS = {};
        SYS.VER = '<?=VER?>';
        SYS.DEBUG = <?=intval(DEBUG)?>;
        SYS.CONFIG = {
            account_url: '<?=Zero_Registry::get('base_url')?>/account.php',
            base_url: '<?=Zero_Registry::get('base_url')?>',
            index_url: "<?=Zero_Registry::get('url')?>",
            index_page: '<?=Zero_Registry::get('index_page')?>',
            static_url: '<?=Zero_Registry::get('static_default_url')?>'
        };
    </script>
	<!-- 新增头部吸顶  -->
	
	<script>
	/*window.onload = function(){
		var newData = document.getElementById('header');
		var newDatas = document.getElementById('header_nav');
		if((document.documentElement.scrollTop)>(scrollTo(0,document.getElementsByClassName('content-page').offset().top))){
			newData.classList.add('headerFixed')
			newDatas.classList.add('navFixed')
		}
	}*/
	</script>
	<style>
	.headerFixed{
		position: fixed;
		top:0;
		left:0;
		right:0;
		z-index:999
	}
	.navFixed{
		position: fixed;
		top:35px;
		z-index:999
	}
	</style>
	<!-- 新增结束  -->
	
    <style>
        .nav-top-menu, .service{
            background-color: #fff;
        }
        .yangshi{ width:59px;height: 399px; float:left;left:20px; position: fixed;top:120px;z-index: 1000;}
       .form-mainx{ height: 59px;width: 508px;overflow: hidden;}
    </style>
</head>
<body class="<?=$this->name?>">
<!-- <div class="yangshi"><img src="/shop/static/src/default/images/temp.png"></div> -->

<?php if (isset($layout_data['site_banner'])):?>
    <?php
    $pm_json = $layout_data['site_banner']['pm_json'];
    if($pm_json['banner1']['picimg']):
        ?>
        <div id="hdb" class="site_banner" style="background-color:<?=$pm_json['banner1']['bgColor']?>;">
            <div class="site_wrap">
                <a class="site_img" href="<?=$pm_json['banner1']['url']?>"><img data-original="<?=$pm_json['banner1']['picimg']?>" alt="<?=$pm_json['banner1']['name']?>" />
                </a>
                <i class="close_btn iconfont icon-close"></i>
            </div>
        </div>
    <?php endif; ?>
<?php endif;?>

<!--<img src="https://www.xunyoutest.com/shop/static/src/default/images/base/banner.png" width="100%">-->
<div id="header" class="header">
    <div class="top-header">
        <div class="container">
            <?php foreach((array)$layout_data['nav'] as $nav):?>
                <?php if($nav['nav_position'] == 0):?>
                    <?php if($nav['nav_dropdown_menu']){?>
                        <div class="currency hidden-xs">
                            <div class="dropdown"   style="z-index:2000;">
                                <a class="current-open" data-hover="dropdown" <?php echo $nav['nav_target_blank']? 'target="_blank"':''?>  aria-haspopup="true" aria-expanded="false" href="<?php echo empty($nav['nav_url'])?'':$nav['nav_url']?>">
                                    <?php if($nav['nav_image']): ?><img src="<?= $nav['nav_image'] ?>" /><?php endif;?><span><?=$nav['nav_title']?></span>
                                </a>
                                <?= $nav['nav_dropdown_menu']?>
                            </div>
                        </div>
                    <?php }else{?>
                        <div class="nav-top-links">
                            <a class="first-item" <?php echo $nav['nav_target_blank']? 'target="_blank"':''?> <?php echo empty($nav['nav_url'])?'': 'href="' .$nav['nav_url'] . '"' ?> ><?php if($nav['nav_image']): ?><img alt="<?=$nav['nav_title']?>" src="<?= $nav['nav_image'] ?>" /><?php endif;?><span><?=$nav['nav_title']?></span></a>
                        </div>
                    <?php }?>
                <?php endif;?>
            <?php endforeach;?>
            <?php if( $layout_data['subsite_enable'] ) : ?>
                <div class="site-area">
                    <div class="dropdown">
                        <a class="last-item" data-hover="dropdown" aria-haspopup="true" aria-expanded="false" href="<?=url('Index', 'city')?>">
                            <i class="icon iconfont icon-dingwei" style="color: #e13c41"></i>
                            <span><?=$layout_data['subsite_name']?></span>
                        </a>
                        <ul class="dropdown-menu site-area-content-list" role="menu">
                            <?php foreach ($layout_data['subsites']['items'] as $key => $val ) :?>
                                <li class="item">
                                    <a class="<?php if( $layout_data['subsite_id'] == $val['subsite_id']  ) :?><?php endif;?>" href="<?php if( $val['subsite_domain']): ?>//<?=$val['subsite_domain']?><?php else :?> <?=Zero_Registry::get('base_url').'?subsite_id='.$val['subsite_id']?><?php endif;?>" data-id="<?=$val['subsite_id']?>" data-domain="<?=$val['subsite_domain']?>" ><?=$val['subsite_name']?></a>
                                </li>
                            <?php endforeach; ?>

                            <?php if( $layout_data['subsites']['page'] < $layout_data['subsites']['total'] ) :?>
                                <li class="item">
                                    <a class="" href="<?=url('Index', 'city')?>" ><?=__('更多')?></a>
                                </li>
                            <?php endif;?>
                        </ul>
                    </div>

                </div>
            <?php endif;?>

            <div class="language">
                <div class="dropdown">
                    <a class="current-open" data-hover="dropdown" aria-haspopup="true" aria-expanded="false">
                        <?=$layout_data['language_settings'][$layout_data['language_id']]['language_name']?>
                    </a>
                    <ul class="dropdown-menu" role="menu">
                        <?php foreach ($layout_data['language_settings'] as $language_setting):?>
                            <?php if ($language_setting['language_status']):?>
                                <li><a href="javascript:;" onclick="changeLanguage('<?=$language_setting['language_code']?>')"><img alt="<?=$language_setting['language_name']?>" src="<?=sprintf('%s/images/flags/%s.png', Zero_Registry::getInstance()->get('static_default_url'), $language_setting['language_code'])?>" style="width: 20px" /><?=$language_setting['language_name']?></a>
                                </li>
                            <?php endif;?>
                        <?php endforeach;?>
                    </ul>
                </div>
            </div>

            <div class="support-link">
                <div class="dropdown hidden-xs"  style="z-index:2000;">
                    <a class="current-open" data-hover="dropdown" aria-haspopup="true" aria-expanded="false" href="#"><span><?=__('客户服务')?></span></a>
                    <ul class="dropdown-menu mega_dropdown" role="menu">
                        
                        <?php foreach($layout_data['category'] as $category):?>
                            <?php   $usecat = array(1001,1004,1005);  ?>
                                <?php if(in_array($category['category_id'],$usecat)):?>
                                 <li>
                                    <a  data-pjax="#page-container" href="<?=url('Article', 'lists', 'cms', 'category_id='.$category['category_id'])?>"><?= @ $category['category_name']?>
                                   </a>
                                 </li>
                                <?php endif;?>
                        <?php endforeach;?>

                    </ul>
                </div>

                <div class="dropdown hidden-xs"  style="z-index:2000;">
                    <a class="" data-hover="dropdown" aria-haspopup="true" aria-expanded="false" href="#"><span><?=__('站点导航')?></span></a>
                    <ul class="dropdown-menu mega_dropdown" role="menu">
                        <li><a href="<?=url('User_Account', 'index', '', '', array(), 'default', 'e', Zero_Registry::get('base_url') . '/account.php')?>"><?=__('用户中心')?></a></li>
                        <li><a href="<?=url('Index', 'index', 'pay', '', array(), 'default', 'e', Zero_Registry::get('base_url') . '/account.php')?>"><?=__('支付中心')?></a></li>
                        <li><a href="<?=url('Index', 'index')?>"><?=__('商城首页')?></a></li>
                    </ul>
                </div>

                <?php if(Zero_Perm::getStoreId()):?>
                    <div class="dropdown hidden-xs"  style="z-index:2000;">
                        <a class="" href="<?=Zero_Registry::get('base_url') . '/administrator.php'?>"><span><?=__('商家中心')?></span></a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
$keyword = trim(s('keywords', $layout_data['suggest_search_words']['default_search_words']));  //清理空格

$keyword = strip_tags($keyword);   //过滤html标签

$keyword = htmlspecialchars($keyword);   //将字符内容转化为html实体

$keyword = addslashes($keyword);  //防止SQL注入

$keyword_label = trim(s('keywords', $layout_data['suggest_search_words']['default_search_label'])); 
$keyword_label = strip_tags($keyword_label);   //过滤html标签
$keyword_label = htmlspecialchars($keyword_label);   //将字符内容转化为html实体
$keyword_label = addslashes($keyword_label);  //防止SQL注入




function s_url($keywords)
{
    $query_row = $_GET;

    unset($query_row['ctl']);
    unset($query_row['met']);
    unset($query_row['typ']);
    unset($query_row['_pjax']);

    if( $keywords ){
        $query_row['keywords'] = $keywords;
    }

    return url('Product', 'lists', null, '', $query_row);
}


?>


<!--  头部搜索  -->
<div class="header_nav clearfix">
    <div class="wrap">
        <div class="logo">
            <a href="<?=url()?>" data-pjax="#page-container"><img alt="<?=$this->title ?>" src="<?=$layout_data['site_logo']?>" /></a>
        </div>
        <div class="serarch_nav" style="width: auto">
            <div class="form-mainx">
            <form class="form-inline" action="<?=url('Product', 'lists')?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="ctl" value="Product">
                <input type="hidden" name="met" value="lists">
                <div class="serarch_nav_con">
                    <input type="text" class="input-serach" name="keywords" value="<?=$keyword?>" style="border-right: none" placeholder="<?= $keyword_label ?$keyword_label  :__('请输入要搜索的词') ?>">
                    <button type="submit" class="btn-search"></button>
                </div>

            </form>
            </div>
            <?php if( $layout_data['search_hot_words'] ) :?>
            <ul class="search_lists clearfix">
            <?php foreach ($layout_data['search_hot_words'] as $key => $search_hot_word) :?>
                <li class="search_item">
                    <a href="<?=s_url( $search_hot_word )?>"><?=$search_hot_word?></a></li>
                <?php if( ($key + 1) != count($layout_data['search_hot_words']) ) :?>
                <li class="search_item vertical-line">|</li>
                <?php endif;?>
            <?php endforeach;?>
            </ul>
            <?php endif;?>
        </div>
        <div class="site-topbar cart">
            <div class="topbar-cart " id="J_miniCartTrigger"><!-- topbar-cart-active 去掉背景颜色默认加上 -->
                <a rel="nofollow" class="cart-mini" id="J_miniCartBtn" href="<?=url('Cart', 'order')?>"><i class="fa fa-cart-plus"></i>购物车 &nbsp;<span class="cart-mini-num"> ( </span><span class="cart-mini-num J_cartNum">0</span><span class="cart-mini-num"> ) </span></a>
                <div class="cart-menu" id="J_miniCartMenu">
                    <div class="loading"><div class="loader"></div></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!--  导航分类  -->
<div class="category_nav clearfix">
    <div class="nav-menu">
        <div class="inner0">
            <div class="inner1">
                <div class="inner2 clearfix">
                    <?php foreach($layout_data['nav'] as $nav):?>
                        <?php if($nav['nav_position'] == 1):?>
                            <a href="<?=@$nav['nav_url']?>" <?php echo $nav['nav_target_blank']? 'target="_blank"':''?>><?=$nav['nav_title']?></a>
                        <?php endif;?>
                    <?php endforeach;?>
                    <?php $row = Store_BaseModel::getInstance()->getOne( Zero_Perm::getStoreId()); ?>
                    <?php if( Base_ConfigModel::ifSupplier() && $store_id = Zero_Perm::getStoreId()&&$row['store_state_id']==StateCode::STORE_STATE_YES&&$row['store_is_open']==1 ): ?>
                        <a href="<?=url('Index','index','supplier')?>" target="_blank" /><?=__('批发市场')?></a>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>

    <div class="category-con">
        <div class="category-inner-con">
            <div class="category-type" style="background-color: #333333;">
                <i class="iconfont icon-fenlei"></i>
                <div class="text"><a class="product_categorys" style="color: #fff;" href="javascript:void(0)"><?=__('商品分类')?></a></div>
            </div>

            <div class="category-tab-content" id="one" >
                <div class="nav-con">
                    <ul style="display: flex;flex-direction: column;justify-content: space-between;" class="normal-nav clearfix">
                        <?php $j = 0;?>
                        <?php foreach($layout_data['product_category'] as $index=>$category): ?>
                            <?php
                                if($j==7){
                                    break;
                                }
                            ?>
                            <li class="nav-item" style="height: auto; max-height: 70px; display: flex;flex-direction:column;justify-content: center;">
                                <p>
                                <a style="align-self: center;width: 100%" href="<?=url('Product', 'lists', '', 'category_id='.$category['category_id'])?>" ><i><img class="icon-menu" src="<?= img($category['category_image'], 16)?>" style="width:16px;"></i>
                                    <?php if($category['category_alias']):  ?>
                                         <?=$category['category_alias']?>
                                    <?php else: ?>
                                         <?=$category['category_name']?>
                                    <?php endif ;?>
                                    <i class="iconfont icon-arrow-right">
                                </i></a>
                                </p>
                                <p style="display: flex;margin-left: 45px;margin-top: -10px;">
                                <?php $i=0; ?>
                                <?php foreach($category['category_ids_recommend'] as $recommend):?>
                                        <?php
                                            if($i==2){
                                                break;
                                            }
                                        ?>
                                        <a style="font-size: 8px; color: #cccccc;padding-right: 10px;" href="<?=url('Product', 'lists', '', 'category_id='.$recommend['category_id'])?>" ><?=$recommend['category_name']?></a>
                                        <?php $i++; ?>
                                <?php endforeach;?>
                                </p>
                            </li>
                            <?php $j++;?>
                        <?php endforeach;?>
                    </ul>
                </div>
            </div>

            <div class="content-con">
                <?php foreach($layout_data['product_category'] as $index=>$category): ?>
                    <div class="pannel-con" style="display: none;">
                        <div class="pannel-0">
                            <div class="hot-word-con">
                                <div class="hot-word-line">
                                    <?php foreach($category['category_ids_recommend'] as $recommend):?>
                                        <div class="line-title">
                                            <div class="title-text"><a href="<?=url('Product', 'lists', '', 'category_id='.$recommend['category_id'])?>" ><?=$recommend['category_name']?></a></div>
                                            <i class="iconfont icon-arrow-right"></i>
                                        </div>
                                        <div class="line-con">
                                            <?php foreach($recommend['sub'] as $sub):?>
                                                <a href="<?=url('Product', 'lists', '', 'category_id='.$sub['category_id'])?>"  class="hot-word <?php if($sub['category_is_hot']):?>bright<?php endif;?>"><?=$sub['category_name']?></a>
                                            <?php endforeach;?>
                                            <div class="seprate clearfix"></div>
                                        </div>
                                    <?php endforeach;?>
                                </div>
                            </div>
                            
                            <div class="sub-cat-con">
                                <?php foreach($category['category_nav_adv'] as $adv): ?>
                                    <?php if($adv['img']): ?>
                                        <div class="cat-banner">
                                            <a href="<?=$adv['url']?>"><img src="<?=$adv['img']?>"></a>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach;?>
                            </div>
                        </div>
                    </div>
                <?php endforeach;?>
            </div>
        </div>
    </div>
</div>
<!--  END 导航分类  -->

<div id="page-container">
    <?php include $this->getView(); ?>
</div>

<!-- 右侧边栏 _start -->
<div class="right-sidebar-con">
    <div class="right-sidebar-main">
        <div class="right-sidebar-panel">
            <div id="quick-links" class="quick-links">
                <ul>
                    <li class="quick-area quick-login sidebar-user-trigger">
                        <!-- 用户 -->
                        <a href="javascript:void(0);" class="quick-links-a">
                            <i class="setting"></i>
                        </a>
                        <div class="sidebar-user quick-sidebar">
                            <i class="arrow-right"></i>
                            <div class="sidebar-user-info">
                                <!-- 没有登录的情况 _start -->
                                <div class="SS-USER-NOT-LOGIN" style="">
                                    <div class="user-pic">
                                        <div class="user-pic-mask"></div>
                                        <img src="<?=$this->img('user_no_avatar.png')?>"/>
                                    </div>
                                    <br/>
                                    <p>
                                        <?=__('你好！请')?>
                                        <a href="<?=url('Login', 'login') . LoginModel::callbackStr()?>" class="quick-login-a color ajax-login"><?=__('登录')?></a>
                                        |
                                        <a href="<?=url('Login', 'register') . LoginModel::callbackStr()?>" class="color"><?=__('注册')?></a>
                                    </p>
                                </div>
                                <!-- 没有登录的情况 _end -->
                                <!-- 有登录的情况 _start -->
                                <div class="SS-USER-ALREADY-LOGIN" style="display: none;">
                                    <div class="user-have-login">
                                        <div class="user-pic">
                                            <div class="user-pic-mask"></div>
                                            <img src="" class="SS-USER-PIC"/>
                                        </div>
                                        <div class="user-info">
                                            <p>
                                                <?=__('用&nbsp;&nbsp;&nbsp;户')?>：
                                                <span class="SS-USER-NAME"></span>
                                            </p>
                                            <p class="SS-USER-RANK" style="">
                                                <?=__('等&nbsp;&nbsp;&nbsp;级')?>：
                                                <img class="SS-USER-RANK-IMG" src="">
                                                <span class="SS-USER-RANK-NAME hide"></span>
                                            </p>
                                        </div>
                                    </div>
                                    <p class="m-t-10">
                                        <span class="prev-login hide">
                                            <?=__('上次登录时间')?>：
                                            <span class="SS-USER-LAST-LOGIN"></span>
                                        </span>
                                        <a href="<?=url('User_Account', 'index')?>" class="btn account-btn" target="_blank"><?=__('个人中心')?></a>
                                        <a href="<?=url('User_Order', 'index')?>" class="btn order-btn" target="_blank"><?=__('订单中心')?></a>
                                    </p>
                                </div>
                                <!-- 有登录的情况 _end -->
                            </div>
                        </div>
                    </li>
                    <li class="sidebar-tabs" id="J_RightCartTrigger">
                        <!-- 购物车 -->
                        <div class="cart-list quick-links-a sidebar-cartbox-trigger">
                            <i class="cart"></i>
                            <div class="span"><?=__('购物车')?></div>
                            <span class="ECS_CARTINFO">
                                <span class="cart_num SS-CART-COUNT">0</span>
                                <div class="sidebar-cart-box">
                                    <h3 class="sidebar-panel-header">
                                        <a href="javascript:void(0);" class="title">
                                            <i class="cart-icon"></i>
                                            <em class="title"><?=__('购物车')?></em>
                                        </a>
                                        <span class="close-panel"></span>
                                    </h3>
                                </div>
                            </span>
                        </div>
                    </li>
                    <li class="sidebar-tabs">
                        <a href="javascript:void(0);" class="mpbtn_history quick-links-a sidebar-historybox-trigger">
                            <i class="history"></i>
                        </a>
                        <div class="popup">
                            <font id="mpbtn_histroy"><?=__('我看过的')?></font>
                            <i class="arrow-right"></i>
                        </div>
                    </li>
                    <!-- 如果当前页面有对比功能 则显示对比按钮 _start-->
                    <li class="sidebar-tabs hide">
                        <a href="javascript:void(0);" class="mpbtn-contrast quick-links-a sidebar-comparebox-trigger">
                            <i class="contrast"></i>
                        </a>
                        <div class="popup">
                            <?=__('对比商品')?>
                            <i class="arrow-right"></i>
                        </div>
                    </li>
                    <!-- 如果当前页面有对比功能 则显示对比按钮 _end-->
                    <!--<li>
                        <a href="<?/*= url('User_Favorites', 'item')*/?>" target="_blank" class="mpbtn_stores quick-links-a">
                            <i class="stores"></i>
                        </a>
                        <div class="popup">
                            我收藏的店铺
                            <i class="arrow-right"></i>
                        </div>
                    </li>-->
                    <li id="collectGoods">
                        <a href="<?= url('User_Favorites', 'item')?>" target="_blank"
                           class="mpbtn_collect quick-links-a">
                            <i class="collect"></i>
                        </a>
                        <div class="popup">
                            <?=__('我的收藏')?>
                            <i class="arrow-right"></i>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="quick-toggle">
                <ul>
                    <li class="quick-area">
<!--                        <a class="quick-links-a" href="javascript:void(0);">-->
<!--                            <i class="customer-service"></i>-->
<!--                        </a>-->
<!--                        <div class="sidebar-service quick-sidebar">-->
<!--                            <i class="arrow-right"></i>-->
<!---->
<!--                            <div class="customer-service">-->
<!--                                <a target="_blank" href="http://wpa.qq.com/msgrd?v=3&uin=--><?//=Base_ConfigModel::getConfig('site_qq')?><!--&site=qq&menu=yes">-->
<!--                                    <span class="icon-qq"></span>-->
<!--                                    QQ-->
<!--                                </a>-->
<!--                            </div>-->
<!---->
<!--                            <div class="customer-service">-->
<!--                                <a target="_blank" href="http://amos1.taobao.com/msg.ww?v=2&uid=--><?//=Base_ConfigModel::getConfig('site_ww')?><!--&s=2">-->
<!--                                    <span class="icon-ww"></span>-->
<!--                                    旺旺-->
<!--                                </a>-->
<!--                            </div>-->
<!---->
<!--                            --><?php //if(Base_ConfigModel::ifIm()):?>
<!--                                --><?php
//                                $user_id = Base_ConfigModel::getConfig('site_im', '10001');
//                                $plantform_user_row = User_InfoModel::getInstance()->getUserOne($user_id);
//                                ?>
<!--                                --><?php //if($plantform_user_row):?>
<!--                                    <div class="customer-service">-->
<!--                                        <a href="javascript:void(0);" class="service-online-bak im-collect J_imChat" data-user_id="--><?//=Zero_Model::getPlantformUid($plantform_user_row['user_id'])?><!--"   data-user_avatar="--><?//=$plantform_user_row['user_avatar']?><!--"   data-user_nickname="--><?//=$plantform_user_row['user_nickname']?><!--">-->
<!--                                            <span class="icon-online"></span>-->
<!--                                            在线客服-->
<!--                                        </a>-->
<!--                                    </div>-->
<!--                                --><?php //endif;?>
<!--                            --><?php //endif;?>
<!---->
<!--                        </div>-->
                    </li>

                    <li class="quick-area">
                        <a class="quick-links-a" href="javascript:void(0);">
                            <i class="qr-code"></i>
                        </a>
                        <div class="sidebar-code quick-sidebar">
                            <i class="arrow-right"></i>
                            <img src="<?=Base_ConfigModel::qrcodeUrl(Zero_Registry::get('wap_url'))?>" alt=""/>
                        </div>
                    </li>
                    <li class="returnTop">
                        <a href="javascript:void(0);" class="return_top quick-links-a">
                            <i class="top"></i>
                        </a>
                        <div class="popup">
                            <?=__('返回顶部')?>
                            <i class="arrow-right"></i>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        <div class="">
            <!--红包 start-->
            <!--红包 end-->
            <!--购物车 start-->

            <div class="right-sidebar-panels sidebar-cartbox">
                <div class="sidebar-cart-box">
                    <h3 class="sidebar-panel-header">
                        <a href="javascript:void(0);" class="title" target="_blank">
                            <i class="cart-icon"></i>
                            <em class="title"><?=__('购物车')?></em>
                        </a>
                        <span class="close-panel"></span>
                    </h3>
                    <div class="sidebar-cartbox-goods-list">

                        <div class="cart-panel-main">
                            <div id="RightCartBox" class="cart-panel-content">



                            </div>
                        </div>
                        <div id="RightCartBoxFooter" class="cart-panel-footer">

                        </div>


                    </div>
                </div>
            </div>
            <!--购物车 end-->
            <!--浏览历史 start-->
            <!---->
            <div class="right-sidebar-panels sidebar-historybox">
                <h3 class="sidebar-panel-header">
                    <a href="javascript:;" class="title">
                        <i></i>
                        <em class="title"><?=__('我的足迹')?></em>
                    </a>
                    <span class="close-panel"></span>
                </h3>

                <div class="sidebar-panel-main">
                    <div class="sidebar-panel-content sidebar-historybox-goods-list" id="J_historyBoxHtml">
                    </div>
                </div>
            </div>
            <!---->
            <!--浏览历史 end-->
            <!--对比列表 start-->

            <!--对比列表 start-->
            <div class="right-sidebar-panels sidebar-comparebox">
                <h3 class="sidebar-panel-header">
                    <a href="javascript:void(0);" class="title">
                        <i class="compare-icon"></i>
                        <em class="title"><?=__('宝贝对比')?></em>
                    </a>
                    <span class="close-panel"></span>
                </h3>
                <div>
                    <div class="sidebar-panel-main sidebar-comparebox-goods-list">

                        <div class="sidebar-panel-content compare-panel-content">

                            <!-- 没有对比商品的展示形式 _start -->
                            <div class="tip-box">
                                <i class="tip-icon"></i>
                                <div class="tip-text">
                                    <?=__('您的对比宝贝什么都没有哦')?>
                                    <br/>
                                    <a class="color" href="./"><?=__('再去看看吧')?></a>
                                </div>
                            </div>
                            <!-- 没有对比商品的展示形式 _end-->

                        </div>
                    </div>


                </div>
            </div>
            <!--对比列表 end-->

            <!--对比列表 end-->
        </div>
    </div>
</div>
<!-- 右侧边栏 _end -->

<div>
    <div class="container">
    </div>
</div>


<footer class="footer" id="footer2">
    <!-- <div class="footer_bar">
        <a></a>
        <a></a>
        <a></a>
        <a></a>
    </div> -->
    <div class="footer_menu clearfix">
        <div class="wrap clearfix">
            <div class="fl">
                <?php $j = 0;?>
                <?php foreach($layout_data['category'] as $category):?>
                    <dl>
                        <dt><?= @$category['category_name']?></dt>
                        <dd>
                            <?php $i = 0;?>
                            <?php foreach($layout_data['article'] as $article):?>
                                <?php if($article['category_id'] == $category['category_id']):?>
                                    <li><a href="<?=url('Article', 'get', 'cms', 'article_id='.$article['article_id'])?>"><?= @ $article['article_title']?></a></li>
                                    <?php
                                    $i++;
                                    if($i>4)break;
                                    ?>
                                <?php endif;?>
                            <?php endforeach;?>
                        </dd>
                    </dl>
                    <?php
                    $j++;
                    if($j>3)break;
                    ?>
                <?php endforeach;?>
            </div>
            <div class="fr" style="display: none;">
                <div class="footer_logo"><img src="<?=$this->img('index')?>/footlogo.png"></div>
                <div class="shop_code">
                    <div class="footer_wx fr"><img src="<?=$this->img('index')?>/footwx.png"></div>
                    <div class="footer_wap fr"><img src="<?=$this->img('index')?>/footwap.png"></div>
                </div>
            </div>
        </div>

        <div class="copyright">
            <p><?=$layout_data['statistics_code']?><?=$layout_data['copyright']?>  <span class="hidden-xs hidden-sm" id="online_box" style="display:none;">
            </span>  <br/>  <a href="<?=$layout_data['icpnumberurl']?>" target="_blank"><?=$layout_data['icp_number']?></a></p>
            <!--<p><a href="http://webscan.360.cn/index/checkwebsite/url/www.xunyoutest.com"><img border="0" src="http://webscan.360.cn/status/pai/hash/9c7d033758c4f753bc19ee404a1adb4c"/></a></p>-->
        </div>
    </div>
</footer>

<a href="#" class="scroll_top hide" title="Scroll to Top" style="display: inline;">Scroll</a>
<!-- Script-->
<script type="text/javascript" src="<?=$this->js('common', true)?>"></script>
<script type="text/javascript" src="<?=$this->js('config')?>"></script>

<?php if (Base_ConfigModel::ifSideCart()):?>
    <script type="text/javascript" src="<?=$this->js('cart-side')?>"></script>
<?php endif;?>

<?php foreach ($this->getLazyLoadJs() as $url):?>
    <script type="text/javascript" src="<?=$url?>"></script>
<?php endforeach;?>
<?php foreach ($this->getLazyLoadJsString() as $str):?>
    <script type="text/javascript">
        <?=$str?>
    </script>
<?php endforeach;?>
<script type="text/javascript" src="<?=$this->js('default')?>"></script>

<script type="text/javascript">
    $(".nav-con .nav-item").hover(function(){
        var index = $(this).index();
        $(this).addClass("active").siblings().removeClass("active");
        $(".content-con").find(".pannel-con").eq(index).css("display","block").siblings().hide();
    });

    $('.category-inner-con').mouseleave(function(even)
    {
        $('.nav-con .nav-item').removeClass('active');
        $(".content-con .pannel-con").css("display","none");
    });

    $(".site_banner .close_btn").click(function(){
        $(".site_banner").css("display","none");
    });
    // $(".category-con .category-type").mousemove(function(e) {
    //     document.getElementById('one').className = 'category-tab-content';
    // })
    // $(".category-con .nav-con .normal-nav").mousemove(function(e) {
    //     document.getElementById('one').className = 'category-tab-content';
    // })
    // $(".category-con .category-type").mouseout(function(e) {
    //     document.getElementById('one').className = 'category-tab-content hide';
    // })
    // $(".nav-menu .inner1 .inner2").mouseout(function(e) {
    //     document.getElementById('one').className = 'category-tab-content hide';
    // })
</script>

<?php if (Base_ConfigModel::ifIm()):?>

    <?php
    if (s('typ') != 'json' && !s('redirect') && Base_ConfigModel::isMobile())
    {
        if(s('ctl') == 'Login' )
        {

        }
        else
        {
            header('location:' . Zero_Registry::get('base_url').'/wap');
            die();
        }
    }
    ?>
    <script>
        $.getScript(SYS.CONFIG.base_url + '/account/static/src/default/js/modules/sns/im.js?<?=rand()?>', function(){}, true);
    </script>
<?php endif;?>
<script src="<?=$this->js('translate')?>"></script>
<!--<script src="//cdn.bootcss.com/socket.io/1.3.7/socket.io.js"></script>-->
<?php
if (Zero_Perm::checkUserPerm(true))
{
    $uid = Zero_Perm::getUserId();
} else {
    session_start();
    $uid = session_id();
}
?>
<?php
if(Base_ConfigModel::getConfig("online_switch"))
{
?>
    <!--<script>
        var uid = '<?=$uid?>';
        $(document).ready(function () {
            // 连接服务端
            socket = io("//shop.xunyoutest.com");
            // 连接后登录
            socket.on('connect', function () {
                socket.emit('login', uid);
            });
            // 后端推送来在线数据时
            socket.on('update_online_count', function (online_stat) {
                $('#online_box').html(online_stat);
            });
        })

    </script>-->
<?php
}
?>

</body>
</html>