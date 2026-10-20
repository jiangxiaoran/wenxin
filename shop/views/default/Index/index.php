<?php
    $pageWidget = new Page_Widget($data['page']['data']);
?>
<link rel="stylesheet" href="<?=$this->css('swiper-bundle')?>">
<link rel="stylesheet" href="<?=$this->css('module')?>">
<?=$pageWidget->renderBanner($data['page']['banner'])?>
<div class="content-page" style="background-color:#f7f7f7;margin-top:0px;">
    <div class="container">
        <?=$pageWidget->run()?>
    </div>
</div>
<?=$pageWidget->renderElevator((array)$data['page']['data'])?>
<?php $this->lazyJs('swiper-bundle') ?>
<?php $this->lazyJs('index') ?>
