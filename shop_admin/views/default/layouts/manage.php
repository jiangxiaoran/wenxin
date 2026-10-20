<?php if (!defined('ROOT_PATH')) exit('No Permission');?><!DOCTYPE html>
<html lang="zh-CN" dropEffect="none" class="no-js">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <meta name="renderer" content="webkit" />

    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1" />
    <meta name="description" content="Qianyi Boostrap Admin Panel" />
    <meta name="author" content="" />

    <title><?=($this->isPlantformRole ? '平台' : '商家')?><?=__('管理中心')?> - <?=Base_ConfigModel::getConfig('site_name')?></title>

    <!--<link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Arimo:400,700,400italic">-->

    <link rel="stylesheet" href="<?=$this->font('zerocons/css/zerocons', true)?>">
    <link rel="stylesheet" href="<?=$this->font('fontawesome/css/font-awesome.min', true)?>">
    <link rel="stylesheet" href="<?=$this->css('bootstrap.min', true)?>">
    <link rel="stylesheet" href="<?=$this->css('qianyi-core.min', true)?>">
    <link rel="stylesheet" href="<?=$this->css('qianyi-forms.min', true)?>">
    <link rel="stylesheet" href="<?=$this->css('qianyi-components.min', true)?>">
    <link rel="stylesheet" href="<?=$this->css('qianyi-skins.min', true)?>">
    
    <link rel="stylesheet" href="<?=$this->css('default.min')?>">
    <link rel='stylesheet' href='<?=$this->css('bootstrap-table', true)?>'>
    <link rel="stylesheet" href="<?=$this->css('index')?>">

     
    <link rel="shortcut icon" href="<?=$this->img('favicon.ico')?>" type="image/x-icon" />
    <script type="text/javascript">
        window.SYS = {};
        SYS.VER = '<?=VER?>';
        SYS.DEBUG = <?=intval(DEBUG)?>;
        SYS.CONFIG = {
            account_url: '<?=Zero_Registry::get('base_url')?>/account.php',
            admin_url: '<?=Zero_Registry::get('base_url')?>/administrator.php',
            base_url: '<?=Zero_Registry::get('base_url')?>',
            index_url: "<?=Zero_Registry::get('url')?>",
            index_page: '<?=Zero_Registry::get('index_page')?>',
            static_url: '<?=Zero_Registry::get('static_url')?>'
        };

        var SYSTEM = SYSTEM || {};
        SYSTEM.skin = 'green';
    </script>


    <script type="text/javascript" src="<?=$this->js('../../../../../shop/static/src/default/js/config')?>"></script>
    <script src="<?=$this->js('libs.min', true)?>?self=false"></script>
    
    <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

    <style type="text/css">
        body {
            background-color: #fff;
            min-width: 200px;
        }
    </style>
</head>
<body class="page-body skin-default user-info-navbar-skin-default"> <!-- watermelon facebook  green-->
<?php include $this->getView(); ?>

<div class="page-loading-overlay">
    <div class="loader-2"></div>
</div>


</body>
</html>