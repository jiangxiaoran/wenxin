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
                            <h3>欢迎来到<?= Base_ConfigModel::getConfig('site_name')?></h3>
                            <br>
                            <ul>
                                <li>
                                    <p>若您还没有填写入驻申请资料</p>
                                    <p>请点击“我要入驻”进行入驻资料填写</p>
                                </li>
                                <li>
                                    <p>若您的店铺资料已经填写</p>
                                    <p>请点击“店铺详情”进行详细的资料填写</p>
                                </li>
                            </ul>
                            <br>
                            <div class="btn btn-default"><a href="<?= url('Join','step','supplier')?>">我要入驻</a></div>
                            <div class="btn btn-default"><a href="<?= urlh('administrator.php')?>">店铺详情</a></div>
                        <?php else: ?>
                            <p>请前往登录后在进行申请<a href="<?=urlh('account.php', 'Login', 'index')?>">登录</a></p>
                        <?php endif;?>
                    </div>

                </div>
                <!-- ./block filter  -->

            </div>
        </div>
    </div>
    <div class="container mt10">
        <ul class="nav nav-tabs">
            <li class="active"><a href="#direction" role="tab" data-toggle="tab">招商方向</a></li>
            <li><a href="#standard" role="tab" data-toggle="tab">入驻标准</a></li>
            <li><a href="#condition" role="tab" data-toggle="tab">入驻资质</a></li>
            <li><a href="#cooperation" role="tab" data-toggle="tab">合作细则</a></li>
            <li><a href="#expenses" role="tab" data-toggle="tab">资费标准</a></li>
        </ul>
        <div class="tab-content pd20" style="background-color: #fff;border:1px solid #ddd;border-top:0; ">
            <div role="tabpanel" class="tab-pane active" id="direction">
                <?= Base_ConfigModel::getConfig('joinin_investment_direction'); ?>
            </div>
            <div role="tabpanel" class="tab-pane" id="standard">
                <?= Base_ConfigModel::getConfig('joinin_standard'); ?>
            </div>
            <div role="tabpanel" class="tab-pane" id="condition">
                <?= Base_ConfigModel::getConfig('joinin_condition'); ?>
            </div>
            <div role="tabpanel" class="tab-pane" id="cooperation">
                <?= Base_ConfigModel::getConfig('joinin_cooperation_details'); ?>
            </div>
            <div role="tabpanel" class="tab-pane" id="expenses">
                <?= Base_ConfigModel::getConfig('joinin_expenses_details'); ?>
            </div>
        </div>
    </div>
</div>
