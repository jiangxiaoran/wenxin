<style>
    .join_in_top {
        min-height:350px;
        background-color: rgb(241, 165, 149);
        background-image: url("https://shop.xunyoutest.com/image.php/shop/data/upload/media/plantform/image/20171126/1511703909354208.jpg");
        z-index: 900;
        display: block;
        background-position:center;
        background-size:cover;
    }
    .uc-box{
        margin: 25px;
        padding: 25px;
        background-color: rgba(0,0,0,0.2);
        height: 300px;
        color: #fff;
    }

    .uc-nav-box p
    {
      margin: 15px 0;
    }

</style>

<div class="page-main content">
    <div class="container join_in_top">
        <div class="row">
            <div class="column col-xs-12 col-sm-4" id="left_column">
                <!-- block filter -->
                <div class="uc-box uc-sub-box">
                    <div class="uc-nav-box">
                        <?php if (Zero_Perm::checkLogin(true)):?>
                            <h3><?=__('欢迎来到')?><a href="<?= url('Index','index')?>" style="color:#fff;" target="_blank"><?= Base_ConfigModel::getConfig('site_name')?></a></h3>
                            <br>
                            <ul>
                                <li>
                                    <p><?=__('若您还没有填写入驻申请资料')?></p>
                                    <p><?=__('请点击“我要入驻”进行入驻资料填写')?></p>
                                </li>
                                <li>
                                    <p><?=__('若您的店铺资料已经填写')?></p>
                                    <p><?=__('请点击“店铺详情”进行详细的资料填写')?></p>
                                </li>
                            </ul>
                            <br>
        
                            <?php if( Base_ConfigModel::ifSupplier() ): ?>
                            <div class="btn btn-default"><a href="<?= url('Join','select')?>"><?=__('我要入驻')?></a></div>
                            <?php else: ?>
                            <div class="btn btn-default"><a href="<?= url('Join','step')?>"><?=__('我要入驻')?></a></div>
                            <?php endif;?>

                            <div class="btn btn-default"><a href="<?= urlh('administrator.php')?>"><?=__('店铺详情')?></a></div>
                        <?php else: ?>
                            <p><?=__('请前往登录后在进行申请')?><a href="<?=urlh('account.php', 'Login', 'index')?>"><?=__('登录')?></a></p>
                        <?php endif;?>
                    </div>

                </div>
                <!-- ./block filter  -->

            </div>
            <!--                        <div class="swiper-container">-->
            <!--                            <div class="swiper-item">-->
            <!--                                <img src="" alt="">-->
            <!---->
            <!--                            </div>-->
            <!--                        </div>-->
            <div class="column col-xs-12 col-sm-7 swiper-container" id="swiper-container right_column" style="margin-top:25px;width: 750px;height: 300px;">
                <img alt="<?=$data['joinin_slide'][0]?>" src="<?=$data['joinin_slide'][0]?>" width="750" height="300"/>

            </div>
        </div>
    </div>
   
    <div class="container mt10">
        <ul class="nav nav-tabs">
            <?php foreach ($data['help_rows']['items'] as $key => $row) { ?>
                <li class="<?php if( $key == 0 ) {?>active<?php } ?>"><a href="#tab_<?=$key?>" role="tab" data-toggle="tab"><?=$row['help_title']?></a></li>
            <?php } ?>
            
        </ul>
        <div class="tab-content pd20" style="background-color: #fff;border:1px solid #ddd;border-top:0; ">

            <?php foreach ($data['help_rows']['items'] as $key => $row) { ?>
                <div role="tabpanel" class="tab-pane <?php if( $key == 0 ) {?>active<?php } ?>" id="tab_<?=$key?>">
                    <?=$row['help_info']?>
                </div>
            <?php } ?>

        </div>
    </div>
</div>
