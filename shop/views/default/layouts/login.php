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
<body class="<?=$this->name?>">
<!-- end header -->
<div id="page-container">
    <?php include $this->getView(); ?>
</div>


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
</body>
</html>