<?php if (!defined('ROOT_PATH')) exit('No Permission');?><!DOCTYPE html>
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

    <?php if (method_exists($this, 'getPreLoadCss')):?>
        <?php foreach ($this->getPreLoadCss() as $url):?>
            <link rel="stylesheet" type="text/css" href="<?=$url?>" />
        <?php endforeach;?>
    <?php endif;?>

    <link rel="apple-touch-icon" href="<?=$this->img?>/ios/Icon-152.png" sizes="152x152">
    <link rel="apple-touch-icon" href="<?=$this->img?>/ios/Icon-120.png" sizes="120x120">
    <link rel="apple-touch-icon" href="<?=$this->img?>/ios/Icon-76.png" sizes="76x76">
    <link rel="apple-touch-icon" href="<?=$this->img?>/ios/Icon-60.png" sizes="60x60">
    <link rel="shortcut icon"    href="<?=$this->img('favicon.ico')?>" type="image/x-icon" />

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

    <script src="<?=Zero_Registry::get('base_url')?>/shop/static/src/default/font/font_pikhyszxm3/iconfont.js"></script>
</head>
<body class="<?=$this->name?>">

<div id="header" class="header">
    <div class="top-header">
        <div class="container">

            <?php foreach((array)$layout_data['nav'] as $nav):?>
                <?php if($nav['nav_position'] == 0):?>
                    <?php if($nav['nav_dropdown_menu']){?>
                        <div class="currency">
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

            <div class="support-link">
                <div class="dropdown"  style="z-index:2000;">
                    <a class="current-open" data-hover="dropdown" aria-haspopup="true" aria-expanded="false" href="#"><span><?=__('客户服务')?></span></a>
                    <ul class="dropdown-menu mega_dropdown" role="menu">
                        <li><a  data-pjax="#page-container" href="<?=url('Article', 'lists', 'cms', 'category_id=1001')?>"><?=__('帮助中心')?></a></li>
                        <li><a  data-pjax="#page-container" href="<?=url('Article', 'lists', 'cms', 'category_id=1004')?>"><?=__('售后服务')?></a></li>
                        <li><a  data-pjax="#page-container" href="<?=url('Article', 'lists', 'cms', 'category_id=1005')?>"><?=__('客户中心')?></a></li>
                    </ul>
                </div>

                <div class="dropdown"  style="z-index:2000;">
                    <a class="" data-hover="dropdown" aria-haspopup="true" aria-expanded="false" href="#"><span><?=__('站点导航')?></span></a>
                    <ul class="dropdown-menu mega_dropdown" role="menu">
                        <li><a href="<?=url('User_Account', 'index', '', '', array(), 'default', 'e', Zero_Registry::get('base_url') . '/account.php')?>"><?=__('用户中心')?></a></li>
                        <li><a href="<?=url('Index', 'index', 'pay', '', array(), 'default', 'e', Zero_Registry::get('base_url') . '/account.php')?>"><?=__('支付中心')?></a></li>
                        <li><a href="<?=url('Index', 'index')?>"><?=__('商城首页')?></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>


<!-- 头部区域 -->
<div class="HeaderContent">
    <div class="wrap clearfix">
        <div class="logoContent alignleft">
            <h1>
                <a href="javascript:;">迅有乐购</a>
            </h1>
        </div>
        <!-- 支付流程图 -->
        <div class="orderPayment alignright" id="orderPayment_list">
            <ul class="clearfix ">
                <li class="clearfix <?php if( $this->met == 'order2' || $this->met == 'checkout2' || $this->met == 'confirmPay2' ) : ?> current <?php endif;?>">
                    <h6></h6>
                    <div>
                        <svg class="icon" aria-hidden="true">
                            <use xlink:href="#icon-daohanggouwuche"></use>
                        </svg>
                    </div>
                    <span>
                    </span>
                    <p>查看购物车</p>
                </li>
                <li class="clearfix <?php if( $this->met == 'checkout2' || $this->met == 'confirmPay2') : ?> current <?php endif;?>">
                    <span>
                    </span>
                    <div>
                        <svg class="icon" aria-hidden="true">
                            <use xlink:href="#icon-querendingdan"></use>
                        </svg>
                    </div>
                    <span>
                    </span>
                    <p>确认订单</p>
                </li>
                <li class="clearfix <?php if( $this->met == 'confirmPay2') : ?> current <?php endif;?>">
                    <span>
                    </span>
                    <div>
                        <svg class="icon" aria-hidden="true">
                            <use xlink:href="#icon-zhifutijiao"></use>
                        </svg>
                    </div>
                    <span>
                    </span>
                    <p>支付提交</p>
                </li>
                <li class="clearfix">
                    <span>
                    </span>
                    <div>
                        <svg class="icon" aria-hidden="true">
                            <use xlink:href="#icon-shangchengxitongtubiaozitihuayuanwenjian69"></use>
                        </svg>
                    </div>
                    <p class="lastP">订单完成</p>
                </li>
            </ul>
        </div>
    </div>
</div>

<!-- end header -->
<div id="page-container">
    <?php include $this->getView(); ?>
</div>





<div>
    <div class="container">
    </div>
</div>

<!-- Footer -->
<footer class="footer5">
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