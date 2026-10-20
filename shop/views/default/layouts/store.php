<?php if (!defined('ROOT_PATH')) exit('No Permission');?><!DOCTYPE html>
<html lang="zh-CN">
<!--
<html lang="zh-CN" <?=(($this->ctl=='Index' && $this->met=='index') ? sprintf(' manifest="%s/static/%s/shop.manifest"', Zero_Registry::get('app_url'), DIST) : '')?>>
-->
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
    <link rel="stylesheet" type="text/css" href="<?=$this->css('option2')?>" />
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
<?php
$keyword = trim(s('keywords', $layout_data['suggest_search_words']['default_search_words']));  //清理空格

$keyword = strip_tags($keyword);   //过滤html标签

$keyword = htmlspecialchars($keyword);   //将字符内容转化为html实体

$keyword = addslashes($keyword);  //防止SQL注入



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
    <style>
        .nav-top-menu, .service{
            background-color: #fff;
        }
        .nav-top-menu, .store-header{
            background-color: #fff;
        }
    </style>
</head>
<body class="<?=$this->name?>">
<!-- TOP BANNER -->
<!--<div id="top-banner" class="top-banner">
    <div class="bg-overlay"></div>
    <div class="container">
        <h1>Special Offer!</h1>
        <h2>Additional 40% OFF For Men & Women Clothings</h2>
        <span>This offer is for online only 7PM to middnight ends in 30th July 2015</span>
        <span class="btn-close"></span>
    </div>
</div>-->
<!-- HEADER -->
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
            <div class="language hide">
                <div class="dropdown">
                    <a class="current-open" data-hover="dropdown" aria-haspopup="true" aria-expanded="false" href="#">
                        <img alt="email" src="<?=sprintf('%s/images/flags/%s.png', Zero_Registry::getInstance()->get('static_default_url'), $layout_data['language_settings'][$layout_data['language_id']]['language_code'])?>"><?=$layout_data['language_settings'][$layout_data['language_id']]['language_name']?>

                    </a>
                    <ul class="dropdown-menu" role="menu">
                        <?php foreach ($layout_data['language_settings'] as $language_setting):?>
                        <?php if ($language_setting['language_status']):?>
                        <li><a href="#"><img alt="<?=$language_setting['language_name']?>" src="<?=sprintf('%s/images/flags/%s.png', Zero_Registry::getInstance()->get('static_default_url'), $language_setting['language_code'])?>"/><?=$language_setting['language_name']?></a>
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
                        <li><a  data-pjax="#page-container" href="<?=url('Article', 'lists', 'cms', 'category_id=1001')?>"><?=__('帮助中心')?></a></li>
                        <li><a  data-pjax="#page-container" href="<?=url('Article', 'lists', 'cms', 'category_id=1004')?>"><?=__('售后服务')?></a></li>
                        <li><a  data-pjax="#page-container" href="<?=url('Article', 'lists', 'cms', 'category_id=1005')?>"><?=__('客户中心')?></a></li>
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
                <!--<div class="language hidden-xs">
                    <div class="dropdown"  style="z-index:2000;">
                        <a class="" data-hover="dropdown" aria-haspopup="true" aria-expanded="false" href="#">
                            <i class="fa fa-wechat"></i>  <?=__('关注我们')?>
                        </a>
                        <ul class="dropdown-menu"><li><a href="./wap"><img src="<?=Base_ConfigModel::getConfig('mp_img_url')?>" alt="" /></a></li></ul>
                    </div>
                </div>-->
            </div>
        </div>
    </div>
    <!--/.top-header -->
    <!-- MAIN HEADER -->
    <?php if (!Base_ConfigModel::ifSaas()):?>
    <div class="container main-header">
        <div class="row">
            <div class="col-xs-12 col-sm-3 logo">
                <a href="<?=url()?>"><img alt="<?= @$layout_data['site_name']?>" src="<?=$layout_data['site_logo']?>" /></a>
            </div>
            <div class="col-xs-7 col-sm-7 header-search-box">
                <form class="form-inline" action="<?=url('Product', 'lists')?>" method="get">
                    <input type="hidden" name="ctl" value="Product">
                    <input type="hidden" name="met" value="lists">
                    <div class="form-group form-category hide">
                        <select class="select-category select2" name="category_id">
                            <?php foreach ($layout_data['product_search_category'] as $item):?>
                            <option value="<?=$item['category_id']?>" <?php if ($item['category_id'] == i('category_id')){ echo 'selected'; } ?> ><?=$item['category_name']?></option>
                            <?php endforeach;?>
                        </select>
                    </div>
                    <div class="form-group input-serach">
                        <input type="text" name="keywords" value="<?=s('keywords', $layout_data['suggest_search_words']['default_search_words'])?>" placeholder="<?=__('请输入要搜索的词')?>">
                    </div>
                    <button type="submit" class="pull-right btn-search"></button>
                </form>
                <div class="search-hot-list-box hidden-xs">
                    <ul class="search-hot-list">
                        <?php foreach ($layout_data['search_hot_words'] as $search_hot_word):?>
                            <li><a data-pjax="#page-container" href="<?=s_url( $search_hot_word )?>" rel="nofollow"><?=$search_hot_word?></a></li>
                        <?php endforeach;?>
                    </ul>
                </div>
            </div>
            
            <div class="site-topbar col-xs-12 col-sm-2  shopping-cart-box">
                <div class="topbar-cart " id="J_miniCartTrigger"><!-- topbar-cart-active 去掉背景颜色，默认加上 -->
                    <a rel="nofollow" class="cart-mini" id="J_miniCartBtn" href="<?=url('Cart', 'order')?>"><i class="fa fa-cart-plus"></i><?=__('购物车')?> &nbsp;<span class="cart-mini-num"> ( </span><span class="cart-mini-num J_cartNum">0</span><span class="cart-mini-num"> ) </span></a>
                    <div class="cart-menu" id="J_miniCartMenu">
                        <div class="loading"><div class="loader"></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END MANIN HEADER -->
    <div id="nav-top-menu" class="nav-top-menu">
        <div class="container">
            <div class="row">
                <div class="col-sm-3" id="box-vertical-megamenus">
                    <div class="box-vertical-megamenus black-opacity">
                        <h4 class="title">
                            <span class="title-menu"><a href="<?= url('Product', 'category', '', '', array('recursive'=>1))?>"><?=__('全部分类')?></a></span>
                            <span class="btn-open-mobile pull-right home-page"><i class="fa fa-bars"></i></span>
                        </h4>
                        <div class="vertical-menu-content is-home">
                            <ul class="vertical-menu-list">
                                <?php foreach($layout_data['product_category'] as $index=>$category): ?>
                                <li class="<?=($index >= 11 ? 'cat-link-orther' : '')?>">
                                    <a class="<?=($category['category_ids_recommend'] || $category['item_ids_recommend'] ? 'parent' : '')?>" href="<?=url('Product', 'lists', null, sprintf('category_id=%d', $category['category_id']))?>">
                                        <img class="icon-menu"  src="<?= img($category['category_image'],16)?>" /><?=($category['category_alias'] ? $category['category_alias'] : $category['category_name'])?>
                                    </a>

                                    <?php if($category['temp_type'] == 2 && $category['item_ids_recommend']):?>
                                    <div class="vertical-dropdown-menu">
                                        <div class="vertical-groups col-sm-12">
                                            <div class="mega-group col-sm-12">
                                                <h4 class="mega-group-header"><span><?=$category['category_name']?></span></h4>
                                                <div class="row mega-products">
                                                    <?php foreach($category['item_ids_recommend'] as $item):?>
                                                        <div class="col-sm-2 mega-product" >
                                                            <div class="product-avatar">
                                                                <a href="<?=url('Product', 'detail', '', 'item_id='.$item['item_id'])?>"><img src="<?=img($item['product_image'], 233, 233)?>" alt="<?=$item['item_name']?>"></a>
                                                            </div>
                                                            <div class="product-name">
                                                                <a href="<?=url('Product', 'detail', '', 'item_id='.$item['item_id'])?>"><?=$item['item_name']?></a>
                                                            </div>
                                                            <div class="product-price">
                                                                <div class="new-price"><?=$item['item_unit_price']?></div>
                                                            </div>
                                                        </div>
                                                    <?php endforeach;?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endif;?>
                                    <?php if($category['temp_type'] == 1 && $category['category_ids_recommend']):?>
                                    <div class="vertical-dropdown-menu">
                                        <div class="vertical-groups col-sm-12">
                                            <?php foreach($category['category_ids_recommend'] as $recommend):?>
                                                <div class="mega-group col-sm-2">
                                                    <h4 class="mega-group-header"><span><?=$recommend['category_name']?></span></h4>
                                                    <ul class="group-link-default">
                                                        <?php foreach($recommend['sub'] as $sub):?>
                                                            <li><a href="<?=url('Product', 'lists', '', 'category_id='.$sub['category_id'])?>" target="_blank"><?=$sub['category_name']?></a></li>
                                                        <?php endforeach;?>
                                                    </ul>
                                                </div>
                                            <?php endforeach; ?>
                                            <?php if ($category['category_nav_adv']):?>
                                            <div class="mega-custom-html col-sm-12">
                                                <a href="#"><img alt="Banner" src="<?=$this->img('')?>../../../../../assets/data/banner-megamenu.jpg" /></a>
                                            </div>
                                            <?php endif;?>
                                        </div>
                                    </div>
                                    <?php endif;?>
                                </li>
                                <?php endforeach;?>
                            </ul>
                            <?php if (isset($layout_data['product_category']) && count($layout_data['product_category'])>11):?>
                            <div class="all-category"><span class="open-cate"><?=__('所有分类')?></span></div>
                            <?php endif;?>
                        </div>
                    </div>
                </div>
                <div id="main-menu" class="col-sm-9 main-menu">
                    <nav class="navbar navbar-default">
                        <div class="container-fluid">
                            <div class="navbar-header">
                                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <a class="navbar-brand" href="#">MENU</a>
                            </div>
                            <div id="navbar" class="navbar-collapse collapse">
                                <ul class="nav navbar-nav">
                                    <?php foreach($layout_data['nav'] as $nav):?>
                                    <?php if($nav['nav_position'] == 1):?>
                                        <?php if($nav['nav_dropdown_menu']){?>
                                        <li class="dropdown">
                                            <a data-pjax="#page-container" class="dropdown-toggle"  data-toggle="dropdown" href="<?=@$nav['nav_url']?>" <?php echo $nav['nav_target_blank']? 'target="_blank"':''?> ><?=@ $nav['nav_title']?></a>
                                            <?= $nav['nav_dropdown_menu']?>
                                        </li>
                                        <?php }else{?>
                                        <li><a href="<?=@$nav['nav_url']?>" <?php echo $nav['nav_target_blank']? 'target="_blank"':''?> ><?=@ $nav['nav_title']?></a></li>
                                        <?php }?>
                                    <?php endif;?>
                                    <?php endforeach;?>
                                </ul>
                            </div><!--/.nav-collapse -->
                        </div>
                    </nav>
                </div>
            </div>
            <!-- userinfo on top-->
            <div id="form-search-opntop">
            </div>
            <!-- userinfo on top-->
            <div id="user-info-opntop">
            </div>
            <!-- CART ICON ON MMENU -->
            <div id="shopping-cart-box-ontop">
                <a href="<?=url('Cart', 'order') . LoginModel::callbackStr()?>" class="quick-login-a color ajax-login"><i class="fa fa-shopping-cart"></i></a>
                <div class="shopping-cart-box-ontop-content"></div>
            </div>
        </div>
    </div>
    <?php endif;?>
</div>
<!-- end header -->


<?php

$store_id = $layout_data['store_row']['store_id'];
function tree2menu($tree, $root=false, $store_id)
{
    foreach ($tree as $k=>$leaf)
    {
        if (empty($leaf['sub']))
        {
            $url = url("Store", 'get', null, sprintf('store_id=%d&store_category_ids=%d', $store_id, $leaf['store_product_cat_id']));
            echo sprintf('<li class="link_container"><a href="%s" data-pjax="#page-container" >%s</a></li>', $url, $leaf['store_product_cat_name']);
        }
        else
        {
            tree2menu($leaf['sub'], true, $store_id);
        }
    }
}

?>
<div id="page-container">
    <!--店铺信息-->
    <?php if (!Base_ConfigModel::ifSaas()):?>
    <div class="store-header" style="background-color: #fff;">
        <div class="container">
            
            <div class="header-right">
                <li>
                    <li>
                        <div class="dropdown">
                            <button type="button" class="btn dropdown-toggle" id="storeInfoDropdownMenu" data-hover="dropdown" data-toggle="dropdown">
                                <?=@$layout_data['store_row']['store_name']?>
                                <span class="caret"></span>
                            </button>
                            <div class="dropdown-menu row" role="menu" aria-labelledby="storeInfoDropdownMenu"  style="width:200px;padding: 10px;">
                                <div role="presentation" class="col-sm-12">
                                    <img class="img-responsive center-block" alt="店铺LOGO" src="<?= $layout_data['store_row']['store_logo']?>">
                                </div>

                                <table class="table col-sm-12 mt5">
                                    <tr>
                                        <td><?=__('描述')?></td>
                                        <td><?=__('服务')?></td>
                                        <td><?=__('发货')?></td>
                                    </tr>
                                    <tr>
                                        <td><?= @$layout_data['store_row']['store_desccredit'] ?></td>
                                        <td><?= @$layout_data['store_row']['store_servicecredit'] ?></td>
                                        <td><?= @$layout_data['store_row']['store_deliverycredit'] ?></td>
                                    </tr>
                                </table>


                                <div class="col-sm-12 store-mini-info">
<!--                                    --><?php //if ($layout_data['info']['store_tel']):?>
<!--                                        <a target="_blank" href="tel:--><?//= $layout_data['info']['store_tel'] ?><!--">-->
<!--                                            <span class="icon-online"></span> Mobile-->
<!--                                        </a>-->
<!--                                    --><?php //endif;?>
                    
<!--                                    --><?php //if ($layout_data['info']['store_qq']):?>
<!--                                        <a target="_blank" href="http://wpa.qq.com/msgrd?v=3&uin=--><?//= $layout_data['info']['store_qq'] ?><!--&site=qq&menu=yes">-->
<!--                                            <span class="icon-qq"></span> QQ-->
<!--                                        </a>-->
<!--                                    --><?php //endif;?>
<!--                    -->
<!--                                    --><?php //if ($layout_data['info']['store_ww']):?>
<!--                                        <a target="_blank" href="http://amos1.taobao.com/msg.ww?v=2&uid=--><?//= $layout_data['info']['store_ww'] ?><!--&s=2">-->
<!--                                            <span class="icon-ww"></span> 旺旺-->
<!--                                        </a>-->
<!--                                    --><?php //endif;?>
                                </div>
                            </div>
                        </div>

                    </li>

                    <li>
                    <?php if(Base_ConfigModel::ifIm()):?>
                    <li><a class="im-collect J_imChat" href="javascript:void(0)" data-store_id="<?=$layout_data['store_row']['store_id']?>"  data-user_id="<?=Zero_Model::getPlantformUid($layout_data['user_info']['user_id'])?>"   data-user_avatar="<?=$layout_data['user_info']['user_avatar']?>"   data-user_nickname="<?=$layout_data['user_info']['user_nickname']?>" ><i class="fa fa-comment fa-fw"></i><?=__('联系卖家')?></a></li>
                    <?php endif;?>
                
                    <?php if($layout_data['analytics']['store_collect']):?>
                        <li><a href="javascript:void(0);" data-store_id="<?=@$layout_data['store_row']['store_id']?>" class="store-collect favorite"><i class="fa fa-heart fa-fw"></i><?=__('已关注')?></a></li>
                    <?php else:?>
                        <li><a href="javascript:void(0);" data-store_id="<?=@$layout_data['store_row']['store_id']?>" class="store-collect"><i class="fa fa-heart fa-fw"></i><?=__('关注店铺')?></a></li>
                    <?php endif;?>

                    <!--
                    <li><span class="num">粉丝
                       <em id="store_favorite_num"><?=@intval($layout_data['analytics']['store_favorite_num'])?></em>
                   </span></li>
                    -->
                </ul>
            </div>
        </div>
    </div>
    <?php endif;?>
    <!-- banner-->
    <div class="header container <?=(isset($layout_data['info']['store_banner']) && $layout_data['info']['store_banner'] ? '' : 'hide') ?>">
        <img class="store_header" width="100%" src="<?=(isset($layout_data['info']['store_banner']) && $layout_data['info']['store_banner'] ? $layout_data['info']['store_banner'] : $this->img('store/header.jpg')) ?>" alt="">
    </div>
    <!-- 店铺导航 -->
    <div class="nav-top-menu">
        <div class="container">
            <div class="row store-menu-row">
                <div class="col-sm-12 main-menu store-main-menu">
                    <nav class="navbar navbar-default">
                        <div class="container-fluid">
                            <div class="navbar-header">
                                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#store_navbar" aria-expanded="false" aria-controls="navbar">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <a class="navbar-brand" href="#">MENU</a>
                            </div>
                            <div id="store_navbar" class="navbar-collapse collapse">
                                <ul class="nav navbar-nav">
                                    <li class="store_index l1 active1"><a style="color:#fff" href="<?=url('Store', 'get', null, '', array('store_id'=>$layout_data['store_row']['store_id']))?>" data-pjax="#store-page-container" target="_blank"><?=__('店铺首页')?></a></li>
                                    
                                    <?php foreach ($layout_data['product_category_rows'] as $product_category_row):?>
                                        <li class="dropdown">
                                            <?php if($product_category_row['sub']):?>
                                                <a  href="<?=url("Store", 'get', null, sprintf('store_id=%d&store_category_ids=%s', $store_id, $product_category_row['store_product_cat_id']))?>"   class="dropdown-toggle"><?=$product_category_row['store_product_cat_name']?></a>
                                                <ul class="dropdown-menu container-fluid">
                                                    <li class="block-container">
                                                        <ul class="block">
                                                            <?php
                                                            tree2menu($product_category_row['sub'], false, $store_id);
                                                            ?>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            <?php else:?>
                                                <a  href="<?=url("Store", 'get', null, sprintf('store_id=%d&store_category_ids=%s', $store_id, $product_category_row['store_product_cat_id']))?>"  data-pjax="#store-page-container" ><?=$product_category_row['store_product_cat_name']?></a>
                                            <?php endif;?>
                                        </li>
                                    <?php endforeach;?>
                                    
                                    <?php foreach(@$layout_data['store_nav'] as $nav):?>
                                        <?php if($nav['nav_position'] == 1):?>
                                            <?php if($nav['nav_dropdown_menu']){?>
                                                <li class="dropdown">
                                                    <a data-pjax="#store-page-container" class="dropdown-toggle" href="<?=@$nav['nav_url']?>" <?php echo $nav['nav_target_blank']? 'target="_blank"':''?> ><?=@ $nav['nav_title']?></a>
                                                    <?= $nav['nav_dropdown_menu']?>
                                                </li>
                                            <?php }else{?>
                                                <li><a href="<?=@$nav['nav_url']?>" data-pjax="#store-page-container" <?php echo $nav['nav_target_blank']? 'target="_blank"':''?> ><?=@ $nav['nav_title']?></a></li>
                                            <?php }?>
                                        <?php endif;?>
                                    <?php endforeach;?>
                                    <li class="activity_list_btn l1"><a href="<?=url("Store", 'activity', null, sprintf('store_id=%d', $store_id))?>" data-pjax="#store-page-container" target="_blank"><?=__('店铺活动')?></a></li>
                                </ul>
                            </div><!--/.nav-collapse -->
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- 店铺导航 -->
    <div id="store-page-container">
        <?php include $this->getView(); ?>
    </div>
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
                    <li>
                        <a href="<?=url('User_Favorites', 'store')?>" target="_blank"
                           class="mpbtn_stores quick-links-a">
                            <i class="stores"></i>
                        </a>
                        <div class="popup">
                            <?=__('我收藏的店铺')?>
                            <i class="arrow-right"></i>
                        </div>
                    </li>
                    <li id="collectGoods">
                        <a href="<?=url('User_Favorites', 'item')?>" target="_blank"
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
<!--    -->
<!--                            --><?php //if(Base_ConfigModel::ifIm()):?>
<!--                                --><?php
//                                $user_id = Base_ConfigModel::getConfig('site_im', '10001');
//                                $plantform_user_row = User_InfoModel::getInstance()->getUserOne($user_id);
//                                ?>
<!--                                --><?php //if($plantform_user_row):?>
<!--                                <div class="customer-service">-->
<!--                                    <a href="javascript:void(0);" class="service-online-bak im-collect J_imChat" data-user_id="--><?//=Zero_Model::getPlantformUid($plantform_user_row['user_id'])?><!--"   data-user_avatar="--><?//=$plantform_user_row['user_avatar']?><!--"   data-user_nickname="--><?//=$plantform_user_row['user_nickname']?><!--">-->
<!--                                        <span class="icon-online"></span>-->
<!--                                        在线客服-->
<!--                                    </a>-->
<!--                                </div>-->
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
                    <div class="sidebar-panel-content sidebar-historybox-goods-list">
                        <!---->
                        <!---->
                        <!-- 没有浏览历史的展示形式 _start -->
                        <div class="tip-box">
                            <i class="tip-icon"></i>
                            <div class="tip-text">
                                <?=__('您还没有在商城留下任何足迹哦')?>
                                <br/>
                                <a class="color" href="./"><?=__('赶快去看看吧')?></a>
                            </div>
                        </div>
                        <!-- 没有浏览历史的展示形式 _end-->
                        <!---->
                        <!---->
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


<?php
//    echo '<pre>';
//    print_r($layout_data);

?>


<!-- Footer -->
<footer id="footer2">
    <div class="footer-top hide">
        <div class="container">
            <div class="row">
                <div class="col-sm-3">
                    <div class="footer-logo">
                        <a href="#"><img src="<?=$layout_data['site_logo']?>" alt="Logo"></a>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="footer-menu">
                        <ul>
                            <li><a href="#">About Us</a></li>
                            <li><a href="#">Affiliates</a></li>
                            <li><a href="#">Careers</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Terms of Use</a></li>
                            <li><a href="#">Contact Us</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="footer-social">
                        <ul>
                            <li><a class="facebook" href="#"><i class="fa fa-facebook"></i></a></li>
                            <li><a class="pinterest" href="#"><i class="fa fa-pinterest-p"></i></a></li>
                            <li><a class="vk" href="#"><i class="fa fa-vk"></i></a></li>
                            <li><a class="twitter" href="#"><i class="fa fa-twitter"></i></a></li>
                            <li><a class="google-plus" href="#"><i class="fa fa-google-plus"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- footer paralax-->
    <div class="footer-paralax">
        <div class="footer-row footer-center hide">
            <div class="container">
                <h3>Sign up below for early updates</h3>
                <p>You a Client , large or small, and want to participate in this adventure, please send us an email to support@kuteshop.com</p>                 <form class="form-inline form-subscribe">
                    <div class="form-group">
                        <input type="text" class="form-control" placeholder="Enter Your E-mail Address">
                        <button type="submit" class="btn btn-default"><i class="fa fa-paper-plane-o"></i></button>
                    </div>

                </form>
            </div>
        </div>
        <div class="footer-row">
            <div class="container">
                <div class="row">
                    <div class="col-sm-3 col-xs-6">
                        <div class="widget-container">
                            <h3 class="widget-title"><?=__('Infomation')?></h3>
                            <div class="widget-body">
                                <ul>
                                    <li><a class="name" href="javascript:void(0);"><?=$layout_data['site_company_name']?></a></li>
                                    <li><a class="location" href="javascript:void(0);"><?=$layout_data['site_address']?></a></li>
                                    <li><a class="phone" href="tel:<?=$layout_data['site_tel']?>"><?=__('全国服务热线')?> : <?=$layout_data['site_tel']?></a></li>
                                    <li><a class="email" href="mailto:<?=$layout_data['site_email']?>"><?=$layout_data['site_email']?></a></li>
                                    <li><a class="mobile hide" href="tel:<?=$layout_data['site_tel']?>">Hotline: <?=$layout_data['site_tel']?></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
    
                    <?php $j = 0;?>
                    <?php foreach($layout_data['category'] as $category):?>
                        <div class="col-sm-3 col-xs-6">
                            <div class="widget-container">
                            <h3 class="widget-title"><i class="fa fa-question-circle"></i> &nbsp;<?= @$category['category_name']?></h3>
                                <div class="widget-body">
                                    <ul>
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
                                    </ul>
                                </div>
                            </div>
                        </div>
    
                        <?php
                        $j++;
                        if($j>2)break;
                        ?>
                    <?php endforeach;?>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="footer-bottom-wapper">
                    <div class="row">
                        <div class="col-sm-12">
                            <ul class="footer-menu-list">
                                <?php foreach($layout_data['nav'] as $nav):?>
                                    <?php if($nav['nav_position'] == 2):?>
                                        <li><a href="<?php echo empty($nav['nav_url'])?'#':$nav['nav_url']?>" ><?=@$nav['nav_title'] ?></a></li>
                                    <?php endif;?>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <p class="text-center" style="line-height: 25px;"><?=$layout_data['statistics_code']?><?=$layout_data['copyright']?>  <br/>  <a href="http://www.miitbeian.gov.cn" target="_blank"><?=$layout_data['icp_number']?></a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ./footer paralax-->
</footer>


<!-- Footer -->
<footer class="footer5 hide">
    <div class="container">
        <!-- introduce-box -->
        <div id="introduce-box" class="row">
            <!--
            <div class="col-md-3">
                <div id="address-box">
                    <a href="#"><img src="<?=$this->img('')?>../../../../../assets/data/introduce-logo.png" alt="" /></a>
                    <div id="address-list">
                        <div class="tit-name">Address:</div>
                        <div class="tit-contain">Example Street 68, Mahattan, New York, USA.</div>
                        <div class="tit-name">Phone:</div>
                        <div class="tit-contain">+00 123 456 789</div>
                        <div class="tit-name">Email:</div>
                        <div class="tit-contain">support@business.com</div>
                    </div>
                </div>
            </div>-->
            <div class="col-md-12 col-sm-12">
                <div class="row">
                    <?php foreach($layout_data['category'] as $category):?>
                    <div class="col-md-2 col-sm-2 col-xs-4">
                        <div class="introduce-title"><i class="fa fa-question-circle"></i> &nbsp;<?= @$category['category_name']?></div>
                        <ul id="introduce-company"  class="introduce-list">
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
                        </ul>
                    </div>
                    <?php endforeach;?>
                </div>
            </div>
            <!--
            <div class="col-md-3">
                <div id="contact-box">
                    <div class="introduce-title">Newsletter</div>
                    <div class="input-group" id="mail-box">
                        <input type="text" placeholder="Your Email Address"/>
                          <span class="input-group-btn">
                            <button class="btn btn-default" type="button">OK</button>
                          </span>
                    </div>
                    <div class="introduce-title">Let's Socialize</div>
                    <div class="social-link">
                        <a href="#"><i class="fa fa-facebook"></i></a>
                        <a href="#"><i class="fa fa-pinterest-p"></i></a>
                        <a href="#"><i class="fa fa-vk"></i></a>
                        <a href="#"><i class="fa fa-twitter"></i></a>
                        <a href="#"><i class="fa fa-google-plus"></i></a>
                    </div>
                </div>

            </div>
        </div>--><!-- /#introduce-box -->


        <div>
            &nbsp;
        </div>
        <div id="footer-menu-box">
            <div class="col-sm-12">
                <ul class="footer-menu-list">
                    <?php foreach($layout_data['nav'] as $nav):?>
                        <?php if($nav['nav_position'] == 2):?>
                    <li><a href="<?php echo empty($nav['nav_url'])?'#':$nav['nav_url']?>" ><?=@$nav['nav_title'] ?></a></li>
                        <?php endif;?>
                    <?php endforeach; ?>
                </ul>
            </div>
            <p class="text-center" style="line-height: 25px;"><?=$layout_data['copyright']?>  <br/>  <a href="http://www.miitbeian.gov.cn" target="_blank"><?=$layout_data['icp_number']?></a></p>
        </div><!-- /#footer-menu-box -->
    </div>
</footer>

<a href="#" class="scroll_top hide" title="Scroll to Top" style="display: inline;">Scroll</a>
<!-- Script-->
<script type="text/javascript" src="<?=$this->js('common', true)?>"></script>
<script type="text/javascript" src="<?=$this->js('config')?>"></script>
<script type="text/javascript" src="<?=$this->js('pageViews')?>"></script>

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



<?php if (Base_ConfigModel::ifIm()):?>
<script>
    $.getScript(SYS.CONFIG.base_url + '/account/static/src/default/js/modules/sns/im.js', function(){}, true);
</script>

<?php endif;?>

<script>
    $('.navbar-nav .l1').on('click',function() {
        $(this).addClass('active1').siblings().removeClass('active1')
    })
</script>
</body>
</html>