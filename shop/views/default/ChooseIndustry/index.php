<?php if (!defined('ROOT_PATH')) exit('No Permission');?><!DOCTYPE html>
<html lang="zh-CN" <?=(($this->ctl=='Index' && $this->met=='index') ? sprintf(' manifest="%s/static/%s/shop.manifest"', Zero_Registry::get('app_url'), DIST) : '')?>>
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
        SYS.CONFIG = {
            account_url: '<?=Zero_Registry::get('base_url')?>/account.php',
            base_url: '<?=Zero_Registry::get('base_url')?>',
            index_url: "<?=Zero_Registry::get('url')?>",
            index_page: '<?=Zero_Registry::get('index_page')?>',
            static_url: '<?=Zero_Registry::get('static_default_url')?>'
        };
    </script>
</head>
<body class="<?=$this->name?>">
<!-- end header -->
<div id="page-container">
    <div class="industry-bg"></div>
    <div class="c-wrap">
        <div class="head-wrap">
            <h1 class="title"><?=__('请您选择行业')?></h1>
        </div>
        <div class="industry-type container">
            <ul class="row">
                <li data-type="13" class="type-item type-item-13" id="tongyong"><em></em><span><?=__('通用')?></span></li>
                <li data-type="1" class="type-item type-item-1" id="shipin"><em></em><span><?=__('食品')?></span></li>
                <li data-type="2" class="type-item type-item-2" id="jiushuiyinliao"><em></em><span><?=__('酒水饮料')?></span></li>
                <li data-type="3" class="type-item type-item-3" id="gehuhuazhuang"><em></em><span><?=__('个护化妆')?></span></li>
                <li data-type="4" class="type-item type-item-4" id="shengxiannongmao"><em></em><span><?=__('生鲜农贸')?></span></li>
                <li data-type="5" class="type-item type-item-5" id="fushixiemao"><em></em><span><?=__('服饰鞋帽')?></span></li>
                <li data-type="6" class="type-item type-item-6" id="canyinliansuo"><em></em><span><?=__('餐饮连锁')?></span></li>
                <li data-type="7" class="type-item type-item-7" id="yiyao"><em></em><span><?=__('医药')?></span></li>
                <li data-type="8" class="type-item type-item-8" id="muyingyongpin"><em></em><span><?=__('母婴用品')?></span></li>
                <li data-type="9" class="type-item type-item-9" id="zhongbiaozhubao"><em></em><span><?=__('钟表珠宝')?></span></li>
                <li data-type="10" class="type-item type-item-10" id="qicheyongpin"><em></em><span><?=__('汽车用品')?></span></li>
                <li data-type="11" class="type-item type-item-11" id="dianzijidian"><em></em><span><?=__('电子机电')?></span></li>
                <li data-type="12" class="type-item type-item-12" id="shoujishuma"><em></em><span><?=__('手机数码')?></span></li>
                <li data-type="14" class="type-item type-item-14" id="qidaigengduo"><em></em><span><?=__('期待更多')?></span></li>
            </ul>
        </div>
    </div>
    <?php $this->lazyJs('chooseindustry') ?>
</div>

<a href="#" class="scroll_top hide" title="Scroll to Top" style="display: inline;">Scroll</a>
<!-- Script-->
<script type="text/javascript" src="<?=$this->js('common', true)?>"></script>
<script type="text/javascript" src="<?=$this->js('config')?>"></script>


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