<?php if (!defined('ROOT_PATH')) exit('No Permission');?><!DOCTYPE html>
<html lang="zh-CN" dropEffect="none" class="no-js">
<head>
	<meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />

    <!-- 移动设备 viewport -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0,maximum-scale=1.0,user-scalable=no,minimal-ui">
	<meta name="description" content="<?=Base_ConfigModel::getConfig('account_site_name')?>" />

    <!-- 360浏览器默认使用Webkit内核 -->
	<meta name="renderer" content="webkit" />
    <meta name="renderer" content="webkit|ie-stand|ie-comp">

    <!-- 禁止百度SiteAPP转码 -->
    <meta http-equiv="Cache-Control" content="no-siteapp">

    <!-- Chrome浏览器添加桌面快捷方式（安卓） -->
    <link rel="icon" type="image/png" href="<?=$this->img('favicon.png')?>">
    <link rel="shortcut icon" href="<?=$this->img('favicon.ico')?>" type="image/x-icon" />

    <meta name="mobile-web-app-capable" content="yes">
    <!-- Safari浏览器添加到主屏幕（IOS） -->
    <link rel="icon" sizes="192x192" href="<?=$this->img('apple-touch-icon.png')?>">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="<?=Base_ConfigModel::getConfig('account_site_name')?>">

    <!-- Win8标题栏及ICON图标 -->
    <link rel="apple-touch-icon-precomposed" href="<?=$this->img('apple-touch-icon.png')?>">
    <meta name="msapplication-TileImage" content="<?=$this->img('app-icon72x72@2x.png')?>">
    <meta name="msapplication-TileColor" content="#62a8ea">


	<title><?=Base_ConfigModel::getConfig('account_site_name')?></title>

    <link href="<?=$this->font('fontawesome/css/font-awesome.min', 'true')?>" rel="stylesheet">

    <link rel="stylesheet" href="<?=$this->css('bootstrap.min', true)?>">
    <link rel="stylesheet" href="<?=$this->css('qianyi-core.min', true)?>">
    <link rel="stylesheet" href="<?=$this->css('qianyi-forms.min', true)?>">
    <link rel="stylesheet" href="<?=$this->css('qianyi-components.min', true)?>">
    <link rel="stylesheet" href="<?=$this->css('qianyi-skins.min', true)?>">
	<link rel="stylesheet" href="<?=$this->css('default.min')?>">
    <?php if (method_exists($this, 'getPreLoadCss')):?>
        <?php foreach ($this->getPreLoadCss() as $url):?>
            <link rel="stylesheet" type="text/css" href="<?=$url?>" />
        <?php endforeach;?>
    <?php endif;?>

	<!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
	<!--[if lt IE 9]>
	<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
	<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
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
            static_url: '<?=Zero_Registry::get('static_url')?>'
        };
    </script>

    <style>

       

    </style>
    <style>
        .widget {
            position: relative;
            margin-bottom: 24px;
            background-color: #fff
        }

        .widget .cover {
            width: 100%
        }

        [class*=blocks-]>li>.widget {
            margin-bottom: 0
        }

        .widget-shadow {
            -webkit-box-shadow: 0 1px 1px rgba(0,0,0,.05);
            box-shadow: 0 1px 1px rgba(0,0,0,.05)
        }

        .widget {
            border-radius: 3px
        }

        .widget .widget-header {
            border-radius: 3px 3px 0 0
        }

        .widget .widget-header:last-child {
            border-radius: inherit
        }

        .widget .widget-body:last-child {
            border-radius: 0 0 3px 3px
        }

        .widget .widget-body:last-child .widget-body-footer {
            border-radius: 0 0 3px 3px
        }

        .widget .widget-footer {
            border-radius: 0 0 3px 3px
        }

        .widget .widget-footer:first-child {
            border-radiu: inherit
        }

        .widget-body {
            position: relative;
            padding: 30px 25px
        }

        .widget-body-footer {
            margin-top: 30px
        }

        .widget-body-footer:after,.widget-body-footer:before {
            display: table;
            content: " "
        }

        .widget-body-footer:after {
            clear: both
        }

        .widget-body-footer:after,.widget-body-footer:before {
            display: table;
            content: " "
        }

        .widget-body-footer:after {
            clear: both
        }

        .widget-content ul {
            padding: 0;
            margin: 0
        }

        .widget-content li {
            list-style: none
        }

        .widget-title {
            margin-top: 0;
            color: #37474f;
            text-transform: capitalize
        }

        div.widget-title {
            font-size: 22px
        }

        .overlay-panel .widget-title {
            color: #fff
        }

        .widget>.widget-title {
            padding: 12px 20px
        }

        .widget-metas {
            font-size: 12px;
            color: #a3afb7
        }

        .widget-metas.type-link>a {
            position: relative;
            display: inline-block;
            padding: 3px 5px;
            color: #a3afb7
        }

        .widget-metas.type-link>a:first-child {
            padding-left: 0
        }

        .widget-metas.type-link>a:hover {
            color: #ccd5db
        }

        .widget-metas.type-link>a+a:before {
            position: absolute;
            top: 10px;
            left: -2px;
            width: 3px;
            height: 3px;
            content: "";
            background-color: #a3afb7;
            border-radius: 50%
        }

        .overlay-background .widget-time {
            color: #fff;
            opacity: .8
        }

        .widget-category {
            font-size: 16px
        }

        .widget-actions {
            margin-top: 10px;
            text-align: right
        }

        .widget-actions a {
            display: inline-block;
            margin-right: 10px;
            color: #a3afb7;
            vertical-align: middle
        }

        .widget-actions a .icon,.widget-actions a.icon {
            text-decoration: none
        }

        .widget-actions a .icon+span,.widget-actions a.icon+span {
            margin-left: 2px
        }

        .widget-actions a.active,.widget-actions a:focus,.widget-actions a:hover {
            color: #ccd5db;
            text-decoration: none
        }

        .widget-actions a:last-child {
            margin-right: 0
        }

        .widget-actions-sidebar {
            position: absolute;
            top: 20px;
            left: 20px;
            width: 60px
        }

        .widget-actions-sidebar a {
            display: inline-block;
            width: 100%;
            height: 60px;
            margin-right: 0;
            text-align: center;
            border-right: 1px solid #e4eaec
        }

        .widget-actions-sidebar a:before {
            display: inline-block;
            height: 100%;
            vertical-align: middle;
            content: ""
        }

        .widget-actions-sidebar a+a {
            border-top: 1px solid #e4eaec
        }

        .widget-actions-sidebar+.widget-content {
            margin-left: 80px
        }

        .widget-watermark {
            position: absolute;
            right: 0;
            bottom: 0;
            line-height: 1;
            opacity: .1
        }

        .widget-watermark.darker {
            color: #000
        }

        .widget-watermark.lighter {
            color: #fff
        }

        .widget-divider:after {
            display: block;
            width: 20px;
            height: 2px;
            margin: 15px auto;
            content: "";
            background-color: #fff
        }

        .widget-left {
            position: absolute;
            top: 0;
            left: 0;
            width: 40%;
            height: 100%
        }

        .widget-left+.widget-body {
            width: 60%;
            margin-left: 40%
        }

        @media (max-width: 767px) {
            .widget-left {
                position:relative;
                width: 100%;
                height: 320px
            }

            .widget-left+.widget-body {
                width: 100%;
                margin-left: 0
            }
        }

    </style>

</head>
<body class="page-body boxed-container  skin-ss user-info-navbar-skin-ss horizontal-menu-skin-ss" ><!-- boxed-container-->
   
<script type="text/javascript" src="<?=$this->js('../../../../../shop/static/src/default/js/config')?>"></script>
<script src="<?=$this->js('libs.min', true)?>"></script>


<?php foreach ($this->getLazyLoadJs() as $url):?>
    <script type="text/javascript" src="<?=$url?>"></script>
<?php endforeach;?>
<?php foreach ($this->getLazyLoadJsString() as $str):?>
    <script type="text/javascript">
        <?=$str?>
    </script>
<?php endforeach;?>



 <?php include $this->getView(); ?>
</body>
</html>