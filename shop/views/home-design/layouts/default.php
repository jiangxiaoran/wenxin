<?php if (!defined('ROOT_PATH')) exit('No Permission');?><!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8"><meta http-equiv="Content-Type" content="text/html;charset=utf-8">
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
</head>
<body class="<?=$this->name?> option14">
<!-- HEADER -->
<div id="header" class="header style14">
    <div class="container">
        <div class="row">
            <div class="col-sm-12 col-md-5 col-lg-4">
                <div id="main-menu" class="main-menu menu-option14">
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
                                    <li class="active hide dropdown">
                                        <a class="dropdown-toggle" data-toggle="dropdown" href="#">Home</a>
                                        <ul class="dropdown-menu container-fluid">
                                            <li class="block-container">
                                                <ul class="block">
                                                    <li class="link_container"><a href="index.html">Home Style 1</a></li>
                                                    <li class="link_container"><a href="index2.html">Home Style 2</a></li>
                                                    <li class="link_container"><a href="index3.html">Home Style 3</a></li>
                                                    <li class="link_container"><a href="index4.html">Home Style 4</a></li>
                                                    <li class="link_container"><a href="index5.html">Home Style 5</a></li>
                                                    <li class="link_container"><a href="index6.html">Home Style 6</a></li>
                                                    <li class="link_container"><a href="index7.html">Home Style 7</a></li>
                                                    <li class="link_container"><a href="index8.html">Home Style 8</a></li>
                                                    <li class="link_container"><a href="index9.html">Home Style 9</a></li>
                                                    <li class="link_container"><a href="index10.html">Home Style 10</a></li>
                                                    <li class="link_container"><a href="index11.html">Home Style 11</a></li>
                                                    <li class="link_container"><a href="index12.html">Home Style 12</a></li>
                                                    <li class="link_container"><a href="index13.html">Home Style 13</a></li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="hide dropdown">
                                        <a href="category.html" class="dropdown-toggle" data-toggle="dropdown">Category</a>
                                        <ul class="dropdown-menu mega_dropdown" role="menu" style="width: 830px;">
                                            <li class="block-container col-sm-3">
                                                <ul class="block">
                                                    <li class="img_container">
                                                        <a href="#">
                                                            <img class="img-responsive" src="//shop.xunyoutest.com/demodata/assets/data/men.png" alt="sport">
                                                        </a>
                                                    </li>
                                                    <li class="link_container group_header">
                                                        <a href="#">MEN'S</a>
                                                    </li>
                                                    <li class="link_container"><a href="#">Skirts</a></li>
                                                    <li class="link_container"><a href="#">Jackets</a></li>
                                                    <li class="link_container"><a href="#">Tops</a></li>
                                                    <li class="link_container"><a href="#">Scarves</a></li>
                                                    <li class="link_container"><a href="#">Pants</a></li>
                                                </ul>
                                            </li>
                                             <li class="block-container col-sm-3">
                                                <ul class="block">
                                                    <li class="img_container">
                                                        <a href="#">
                                                            <img class="img-responsive" src="//shop.xunyoutest.com/demodata/assets/data/women.png" alt="sport">
                                                        </a>
                                                    </li>
                                                    <li class="link_container group_header">
                                                        <a href="#">WOMEN'S</a>
                                                    </li>
                                                    <li class="link_container"><a href="#">Skirts</a></li>
                                                    <li class="link_container"><a href="#">Jackets</a></li>
                                                    <li class="link_container"><a href="#">Tops</a></li>
                                                    <li class="link_container"><a href="#">Scarves</a></li>
                                                    <li class="link_container"><a href="#">Pants</a></li>
                                                </ul>
                                            </li>
                                             <li class="block-container col-sm-3">
                                                <ul class="block">
                                                    <li class="img_container">
                                                        <a href="#">
                                                            <img class="img-responsive" src="//shop.xunyoutest.com/demodata/assets/data/kid.png" alt="sport">
                                                        </a>
                                                    </li>
                                                    <li class="link_container group_header">
                                                        <a href="#">Kids</a>
                                                    </li>
                                                    <li class="link_container"><a href="#">Shoes</a></li>
                                                    <li class="link_container"><a href="#">Clothing</a></li>
                                                    <li class="link_container"><a href="#">Tops</a></li>
                                                    <li class="link_container"><a href="#">Scarves</a></li>
                                                    <li class="link_container"><a href="#">Accessories</a></li>
                                                </ul>
                                            </li>
                                             <li class="block-container col-sm-3">
                                                <ul class="block">
                                                    <li class="img_container">
                                                        <a href="#">
                                                            <img class="img-responsive" src="//shop.xunyoutest.com/demodata/assets/data/trending.png" alt="sport">
                                                        </a>
                                                    </li>
                                                    <li class="link_container group_header">
                                                        <a href="#">TRENDING</a>
                                                    </li>
                                                    <li class="link_container"><a href="#">Men's Clothing</a></li>
                                                    <li class="link_container"><a href="#">Kid's Clothing</a></li>
                                                    <li class="link_container"><a href="#">Women's Clothing</a></li>
                                                    <li class="link_container"><a href="#">Accessories</a></li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>
                                    <?php foreach($layout_data['nav'] as $nav):?>
                                        <?php if($nav['nav_position'] == 1):?>
                                            <?php if($nav['nav_dropdown_menu']){?>
                                                <li class="dropdown">
                                                    <a data-pjax="#page-container" class="dropdown-toggle"  data-toggle="dropdown" href="<?=@$nav['nav_url']?>" <?php echo $nav['nav_target_blank']? 'target="_blank"':''?> ><?=@ $nav['nav_title']?></a>
                                                    <?= $nav['nav_dropdown_menu']?>
                                                </li>
                                            <?php }else{?>
                                                <li>
                                                    <a href="<?=@$nav['nav_url']?>" data-pjax="#page-container" <?php echo $nav['nav_target_blank']? 'target="_blank"':''?> ><?=@ $nav['nav_title']?></a>
                                                </li>
                                            <?php }?>
                                        <?php endif;?>
                                    <?php endforeach;?>
                                </ul>
                            </div><!--/.nav-collapse -->
                        </div>
                    </nav>
                </div>
            </div>
            <div class="col-sm-12 col-md-2 col-lg-4 text-center">
                <a href="<?=url()?>" data-pjax="#page-container"><img alt="<?=$this->title ?>" src="<?=$layout_data['site_logo']?>" /></a>
            </div>
            <div class="col-sm-12 col-md-5 col-lg-4">
                <div class="top-header">

                    <div class="language  hidden-xs">
                        <div class="dropdown"  style="z-index:2000;">
                            <a class="" data-hover="dropdown" aria-haspopup="true" aria-expanded="false" href="#">
                                <i class="fa fa-wechat"></i>  <?=__('关注我们')?>
                            </a>
                            <ul class="dropdown-menu"><li><a href="./wap"><img src="<?=Base_ConfigModel::getConfig('mp_img_url')?>" alt="" /></a></li></ul>
                        </div>
                    </div>

                    <div class="language  hide">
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

                    <div class="support-link hide">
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
                        <div class="language  hidden-xs">
                            <div class="dropdown"  style="z-index:2000;">
                                <a class="" data-hover="dropdown" aria-haspopup="true" aria-expanded="false" href="#">
                                    <i class="fa fa-wechat"></i>  <?=__('关注我们')?>
                                </a>
                                <ul class="dropdown-menu"><li><a href="./wap"><img src="<?=Base_ConfigModel::getConfig('mp_img_url')?>" alt="" /></a></li></ul>
                            </div>
                        </div>
                    </div>

                    <div class="site-topbar mini-cart block-minicart14 shopping-cart-box">
                        <div class="topbar-cart" id="J_miniCartTrigger">
                            <a rel="nofollow" class="cart-link" id="J_miniCartBtn" href="<?=url('Cart', 'order')?>">购物车<span class="cart-mini-num count J_cartNum"></span></a>
                            <div class="cart-menu cart-block" id="J_miniCartMenu">
                                <div class="loading cart-block-content"><div class="loader"></div></div>
                            </div>
                        </div>
                    </div>
                    <div class="nav-top-links hide">
                        <a class="first-item" href="#">Account</a>
                    </div>
                    <div class="currency hide">
                        <div class="dropdown">
                              <a class="current-open" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" href="#">Currency</a>
                              <ul class="dropdown-menu" role="menu">
                                <li><a href="#">Dollar</a></li>
                                <li><a href="#">Euro</a></li>
                              </ul>
                        </div>
                    </div>
                    <div class="language hide">
                        <div class="dropdown">
                              <a class="current-open" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" href="#">English</a>
                              <ul class="dropdown-menu" role="menu">
                                <li><a href="#">English</a></li>
                                <li><a href="#">French</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="block-minicart14 hide">
                        <a href="#" class="cart-link">Cart <span class="count">2</span></a>
                        <div class="cart-block">
                            <div class="cart-block-content">
                                <h5 class="cart-title">2 Items in my cart</h5>
                                <div class="cart-block-list">
                                    <ul>
                                        <li class="product-info">
                                            <div class="p-left">
                                                <a href="#" class="remove_link"></a>
                                                <a href="#">
                                                <img class="img-responsive" src="//shop.xunyoutest.com/demodata/assets/data/product-100x122.jpg" alt="p10">
                                                </a>
                                            </div>
                                            <div class="p-right">
                                                <p class="p-name">Donec Ac Tempus</p>
                                                <p class="p-rice">61,19 €</p>
                                                <p>Qty: 1</p>
                                            </div>
                                        </li>
                                        <li class="product-info">
                                            <div class="p-left">
                                                <a href="#" class="remove_link"></a>
                                                <a href="#">
                                                <img class="img-responsive" src="//shop.xunyoutest.com/demodata/assets/data/product-s5-100x122.jpg" alt="p10">
                                                </a>
                                            </div>
                                            <div class="p-right">
                                                <p class="p-name">Donec Ac Tempus</p>
                                                <p class="p-rice">61,19 €</p>
                                                <p>Qty: 1</p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                                <div class="toal-cart">
                                    <span>Total</span>
                                    <span class="toal-price pull-right">122.38 €</span>
                                </div>
                                <div class="cart-buttons">
                                    <a href="order.html" class="btn-check-out">Checkout</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-search">
                        <span class="icon fa fa-search"></span>
                        <div class="form form-search-inner">
                            <input type="text" placeholder="Keyword here...">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="page-container">
    <?php include $this->getView(); ?>
</div>

<!-- Footer -->
<footer class="footer5">
     <div class="container">
         <div class="footer-top hide">
            <div class="left">
                <div class="footer-logo"><a href="#"><img src="//shop.xunyoutest.com/demodata/assets/data/option14/logo.png" alt=""></a></div>
                <ul class="address-list">
                    <li class="feature-icon first">
                        <p class="no-margin"><span class="tit-name">Address:</span><span class="tit-contain">Example Street 68, Mahattan, New York, USA.</span></p>
                    </li>
                    <li class="feature-icon">
                        <p><span class="tit-name">Phone:</span><span class="tit-contain">+84 912. 345. 678</span></p>
                    </li>
                    <li class="feature-icon">
                        <p><span class="tit-name">Email:</span><span class="tit-contain">support@alothemes.com</span></p>
                    </li>
                </ul>
                <div class="social-link">
                    <a href="#" title="Facebook"><i class="fa fa-facebook"></i></a>
                    <a href="#" title="Twitter"><i class="fa fa-twitter"></i></a>
                    <a href="#" title="Dribbble"><i class="fa fa-dribbble"></i></a>
                    <a href="#" title="Vimeo"><i class="fa fa-vimeo-square"></i></a>
                    <a href="#" title="Pinterest"><i class="fa fa-pinterest-p"></i>
                    </a>
                </div>
            </div>

            <div class="right">
                 <div class="row">
                     <div class="col-sm-4">
                         <div class="widget-container">
                             <h3 class="widget-title">Customer service</h3>
                             <div class="widget-body">
                                <ul>
                                    <li><a href="#">Advanced Search</a></li>
                                    <li><a href="#">Orders and Returns</a></li>
                                    <li><a href="#">Contact Us</a></li>
                                    <li><a href="#">RSS</a></li>
                                    <li><a href="#">Help & FAQs</a></li>
                                    <li><a href="#">Consultant</a></li>
                                    <li><a href="#">Store Locations</a></li>
                                 </ul>
                             </div>
                         </div>
                     </div>
                     <div class="col-sm-4">
                         <div class="widget-container">
                            <h3 class="widget-title">popular tags</h3>
                             <div class="tagcloud">
                                <a href="#">Natural</a>
                                <a href="#">Fashion</a>
                                <a href="#">Life style</a>
                                <a href="#">Movie</a>
                                <a href="#">Music</a>
                                <a href="#">Love</a>
                                <a href="#">Travel</a>
                                <a href="#">Food</a>
                                <a href="#">Story love</a>
                            </div>
                         </div>
                     </div>
                     <div class="col-sm-4">
                         <div class="widget-container recent_post">
                            <h3 class="widget-title">Recent blogspost</h3>
                            <ul>
                                <li>
                                    <p><a href="#">Ice-cream trucks only play music when out of ice-cream. Well played dad.</a></p>
                                    <span class="time">3 minutes ago</span>
                                </li>
                                <li>
                                    <p><a href="#">We are in the process of pushing out all of the new CC apps! We will tweet again once they are live #CreativeCloud</a></p>
                                    <span class="time">6 hours ago </span>
                                </li>
                            </ul>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
         <div class="footer-bottom">
             <div class="footer-link hide">
              <a href="#">Online Shopping</a>
              <a href="#">Promotions</a>
              <a href="#">My Orders </a>
              <a href="#">Help</a>
              <a href="#">Site Map</a>
              <a href="#">Customer Service</a>
              <a href="#">Most Populars</a>
              <a href="#">Best Sellers</a>
              <a href="#">New Arrivals</a>
              <a href="#">Special Products</a>
              <a href="#">Manufacturers</a>
              <a href="#">Our Stores</a>
              <a href="#">Warantee</a>
              <a href="#">Checkout</a>
              <a href="#">Discount</a>
              <a href="#">Terms & Conditions</a>
              <a href="#">Policy</a>
              <a href="#">Shipping</a>
              <a href="#">Payments</a>
              <a href="#">Returns</a>
              <a href="#">Refunds</a>
              <a href="#">Warrantee</a>
              <a href="#">FAQ</a>
              <a href="#">Contact</a>
              <a href="#">Special Products</a>
              <a href="#">Manufacturers</a>
              <a href="#">Our Stores</a>
              <a href="#">Warantee</a>
              <a href="#">Checkout</a>
              <a href="#">Discount</a>
              <a href="#">Terms & Conditions</a>
              <a href="#">Policy</a>
              <a href="#">Shipping</a>
            </div>
             <div>
                 <div class="col-md-12 col-sm-12">
                     <div class="row">
                         <?php foreach($layout_data['category'] as $category):?>
                             <div class="col-md-2 col-sm-2 col-xs-4">
                                 <div class="introduce-title"><?= @$category['category_name']?></div>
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

                 <div class="col-sm-12">
                     <ul class="footer-menu-list">
                         <?php foreach($layout_data['nav'] as $nav):?>
                             <?php if($nav['nav_position'] == 2):?>
                                 <li><a href="<?php echo empty($nav['nav_url'])?'#':$nav['nav_url']?>" ><?=@$nav['nav_title'] ?></a></li>
                             <?php endif;?>
                         <?php endforeach; ?>
                     </ul>
                 </div>
                 <p class="text-center"><?=$layout_data['copyright']?>  <br/>  <a href="http://www.miitbeian.gov.cn" target="_blank"><?=$layout_data['icp_number']?></a></p>
             </div><br>
             <img class="hide" src="//shop.xunyoutest.com/demodata/assets/data/option14/payment.png" alt="">
         </div>
     </div>
</footer>


<a href="#" class="scroll_top" title="Scroll to Top" style="display: inline;">Scroll</a>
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



<?php if (Base_ConfigModel::ifIm()):?>
    <script>
        $.getScript(SYS.CONFIG.base_url + '/account/static/src/default/js/modules/sns/im.js', function(){}, true);
    </script>
<?php endif;?>
</body>
</html>