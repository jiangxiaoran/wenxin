<style>
    .ecard-table {
        width: 100%;
        margin: 30px 0 20px;
    }

    .ecard-table th, .ecard-table td {
        padding: 10px 20px;
        border-bottom: 1px solid #fff;
        line-height: 30px;
        text-align: left;
    }
    .ecard-table th {
        font-weight: 400;
        background-color: #eee;
    }

    .ecard-table .item-empty {
        text-align: left;
    }

    .ecard-table td {
        background-color: #fafafa;
    }

</style>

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
            <!-- ./left colunm -->

            <!-- Center colunm-->

            <div class="center_column col-xs-12 col-sm-9">

                <div class="uc-box uc-main-box">
                    <div class="uc-content-box coupon-box">
                        <div class="box-hd">
                            <h1 class="title"><?=__('充值卡')?></h1>
                            <div class="more clearfix">
                                <ul id="J_couponType" class="filter-list tab-switch">
                                    <a  href="<?=url('User_Resource', 'cardHistory', '')?>" data-pjax="#page-container" ><li <?php if(@$_GET['met'] == 'cardHistory'){ ?>  class="active" <?php }?> ><?=__('我的充值卡')?></li></a>
                                    <a href="<?=url('User_Resource', 'cardUse', '')?>" data-pjax="#page-container" ><li <?php if(@$_GET['met'] == 'cardUse'){ ?>  class="active" <?php }?>><?=__('充值卡充值')?></li></a>
                                </ul>
                            </div>
                        </div>

                        <div class="box-bd" style="margin-top: 25px;height:60px">
                            <div class="cash-overall clearfix">
                                <div class="balance"><span class="type" style=""><?=__('可用余额：')?><b><?=@$data['user_recharge_card']?></b><?=__('元')?></span><span class="type"><?=__('冻结余额：')?><b><?=@$data['user_recharge_card_frozen']?></b><?=__('元')?></span></div>

                            </div>
                            <div class="page-heading" style="margin-top:-40px"></div>
                        </div>

                        <table id="J_ecardTable" class="ecard-table">
                            <thead>
                            <tr>
                                <th><?=__('卡号')?></th>
                                <th><?=__('金额（元）')?></th>
                                <th><?=__('时间')?></th>
                                <th><?=__('备注')?></th>

                            </tr>
                            </thead>
                            <tbody>
                            <?php if(!empty($data['items'])){?>
                            <?php foreach($data['items'] as $item):?>
                                <tr>
                                    <td class="item-empty"><?= $item['card_code']?></td>
                                    <td class="item-empty"><?= $item['user_recharge_card'] ?></td>
                                    <td class="item-empty"><?= $item['card_history_time']?></td>
                                    <td class="item-empty"><?= $item['card_history_remark']?></td>
                                </tr>
                                <?php endforeach;?>
                                <?php }else{ ?>
                                <tr>
                                    <td class="item-empty" colspan="5"><?=__('暂无记录')?></td>
                                </tr>
                            <?php }?>
                            </tbody>
                        </table>
                </div>

                <div class="sortPagiBar">
                    <div class="bottom-pagination">
                        <nav>
                            <?php
                            $tmp = $_GET;
                            unset($tmp['page']);
                            echo Zero_Page::multipage($data['total'],  $data['page'],  $tmp);
                            ?>
                        </nav>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

