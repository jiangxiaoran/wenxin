<?php if (!defined('ROOT_PATH')) exit('No Permission');?><!DOCTYPE html>

    
    <link rel="stylesheet" type="text/css" href="<?=$this->css('bootstrap', true)?>" />
    <link rel="stylesheet" type="text/css" href="<?=$this->css('default')?>" />
	<link rel="stylesheet" type="text/css" href="<?=$this->css('base')?>" />
	<link rel="stylesheet" type="text/css" href="<?=$this->css('iconfont')?>" />
    <?php if (method_exists($this, 'getPreLoadCss')):?>
        <?php foreach ($this->getPreLoadCss() as $url):?>
            <link rel="stylesheet" type="text/css" href="<?=$url?>" />
        <?php endforeach;?>
    <?php endif;?>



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

 
<div id="page-container">
<?php include $this->getView(); ?>
</div>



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