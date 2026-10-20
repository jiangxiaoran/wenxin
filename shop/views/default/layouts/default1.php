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


<!--  END 导航分类  -->

<div id="page-container">
    <?php include $this->getView(); ?>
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





<!--<script type="text/javascript" src="--><?//=$this->js('default')?><!--"></script>-->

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
/*if(Base_ConfigModel::getConfig("online_switch"))
{
*/?><!--
    <script>
        var uid = '<?php /*=$uid*/?>';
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

    </script>
--><?php
/*}
*/?>

</body>


<script src="<?= $this->js('bootstrap/bootstrap.min')?> " type="text/javascript"></script>
<script src="<?= $this->js('bootstrap/bootstrap-select.min')?> " type="text/javascript"></script>
</html>
