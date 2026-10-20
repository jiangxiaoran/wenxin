
<div class="uc-content">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('我的积分')?></span>
        </div>
        <!-- ./breadcrumb -->
    </div>
</div>


<div class="uc-content">
    <div class="container">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('个人中心')?></span>
        </div>
        <!-- ./breadcrumb -->
        <!-- row -->
        <div class="row">
            <!-- Left colunm -->
            <?php $this->userLeftWidgets(); ?>
            <?php
//                echo '<pre>';
//            print_r($data);

            ?>
            <div class="center_column col-xs-12 col-sm-9">
                <div class="uc-box uc-main-box">
                    <div class="uc-content-box">
                        <div class="box-hd">
                            <h1 class="title"><?=('账户余额')?></h1>
                            <div class="more" style=""></div>
                        </div>

                        <div class="box-bd" style="margin-top: 25px">
                            <div class="cash-overall clearfix">
                                <div class="balance"><span class="type"><?=__('可用余额：')?><b><?=@$data['user_money']?>.00</b><?=__('元')?></span><span class="type"><?=__('冻结余额：')?><b><?=@$data['user_money_frozen']?>.00</b><?=__('元')?></span></div>
                                <div class="mobile"><?=__('已绑定安全手机：')?><span class="num"><?=@ substr($data['user_mobile'],0,3).'****'.substr($data['user_mobile'],7,4)?></span> <a href="#" target="_blank" data-stat-id="" onclick="_msq.push(['trackEvent', '#', '#', '']);">[修改]</a></div>
                            </div>
                            <div id="cashList">
                                <table class="cash-change-list">
                                    <tbody><tr>
                                        <td style="text-align:center; color: #b0b0b0;"><?=__('没有记录可以显示')?></td>
                                    </tr>
                                    </tbody></table>
                            </div>
                        </div>


                    <!-- ./PRODUCT LIST -->
            </div>
                <!-- ./view-product-list-->
        </div>
    </div>
</div>

