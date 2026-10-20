<link rel="stylesheet" type="text/css" href="<?=$this->css('voucher')?>" />
<div>
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>

            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><a class="home" href="<?=url('Point', 'index')?>" data-pjax="#page-container" title="<?= __('积分商城') ?>"><?=__('积分商城')?></a></span>

            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('优惠券列表')?></span>
        </div>
        <!-- ./breadcrumb -->
    </div>
</div>



<div class="content"><!--content-->
    <div class="container">

        <!-- Center colunm-->
        <div class="center_column" id="center_column">
            <?php if ($data['items']):?>
                <!-- view-product-list-->
                <div id="view-product-list" class="view-product-list">
                    <!--
                    <ul class="display-product-option">
                        <li class="view-as-grid selected">
                            <span>grid</span>
                        </li>
                        <li class="view-as-list">
                            <span>list</span>
                        </li>
                    </ul>-->
                    <!-- PRODUCT LIST -->
                    <ul class="row product-list list" id="voucher-list" style="display: flex;flex-wrap: wrap;" >
                        <?php foreach ($data['items'] as $voucher): ?>
                            <?php if ($voucher['activity_state']) : ?>
                                <li class="col-xs-12 col-sm-6 col-md-4 product-item" style="margin-bottom: 40px;" >
                                    <div class="product-container">
                                        <div class="left-block figure-img" style="width: 45%; padding: 10px;">
                                            <a class="store" style="text-align: center;margin-top: 0px;" href="<?= url('Store', 'get', null , null,array('store_id'=> $voucher['store_id']))?>"><?=$voucher['store_name']?></a>
                                            <p class="store-classify"  style="text-align: center;margin: 3px 0;">&nbsp;<?=$voucher['activity_name']?></p>
                                            <img class="img-responsive" src="<?=img($voucher['activity_rule']['voucher_image'], 120, 100)?>"/>
                                        </div>
                                        <div class="right-block"  style="width: 55%;margin-top: 0px;position: relative;">
                                            <div class="info-orther point-voucher">
                                                <dl class="value">
                                                    <dt>&yen;<em><?= $voucher['activity_rule']['voucher_price'] ?></em></dt>
                                                    <dd class="time"><?=__('购物')?><?=__('满')?> <?= $voucher['activity_rule']['requirement']['buy']['subtotal'] ?> <?=__('元')?><?=__('可用')?></dd>
                                                    <dd class="time"><?=__('有效期至')?> <?= date('Y-m-d H:i:s', strtotime($voucher['activity_endtime'])) ?></dd>
                                                </dl>
                                                <div class="point">
                                                    <p class="required"><?=__('需')?> <em><?= $voucher['activity_type'] == StateCode::GET_VOUCHER_BY_POINT ? $voucher['activity_rule']['requirement']['points']['needed'] : 0 ?></em> <?=__('积分')?></p>
                                                    <p><em><?= isset($voucher['activity_rule']['voucher_quantity_use']) ? $voucher['activity_rule']['voucher_quantity_use'] : 0?></em> <?=__('人')?><?=__('已兑换')?></p>
                                                </div>
                                                <?php if($voucher['if_gain']==1){ ?>
                                                    <div data-activity_id='<?= $voucher['activity_id'] ?>' class="btn btn-primary btn-xs J_getVoucher" style="position: absolute; right: 10px;bottom:10px;">
                                                    <?=  __('立即领取')?>
                                                </div>
                                               <?php } ?>
                                               <?php if($voucher['if_gain']==2){ ?>
                                                    <div data-activity_id='<?= $voucher['activity_id'] ?>' class="btn btn-primary btn-xs J_getVoucher disabled" style="position: absolute; right: 10px;bottom:10px;">
                                                    <?=  __('已经领取')?>
                                                </div>
                                               <?php } ?>
                                               <?php if($voucher['if_gain']==3){ ?>
                                                    <div data-activity_id='<?= $voucher['activity_id'] ?>' class="btn btn-primary btn-xs J_getVoucher disabled" style="position: absolute; right: 10px;bottom:10px;">
                                                    <?=  __('发放完毕')?>
                                                </div>
                                               <?php } ?>
                                                
    
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                    <!-- ./PRODUCT LIST -->
                </div>
                <!-- ./view-product-list-->
                <div class="sortPagiBar">
                    <div class="bottom-pagination">
                        <nav>
                            <?php
                            $tmp = $_GET;
                            unset($tmp['page']);
                            echo Zero_Page::multipage($data['total'], $data['page'], $tmp);
                            ?>
                        </nav>
                    </div>
                </div>
            <?php else:?>
                <?=__('对不起，暂时没有可兑换的优惠券！')?>
            <?php endif;?>
        </div>
        <!-- ./ Center colunm -->
</div>

<!--<div class="container">
    <div class="filter-box">
        <div class="title">
            <h3><i class="voucher"></i>优惠券</h3>
        </div>
        <?php /*if ($data['items']) :*/?>
        <ul id="voucher-list">
            <?php /*foreach ($data['items'] as $voucher) :*/?>
                <?php /*if ($voucher['activity_state']) : */?>
                <li class="col-xs-4 col-sm-12 col-md-4">
                    <div class="ncp-voucher">
                        <div class="cut"></div>
                        <div class="info">
                            <a class="store" href="<?/*= url('Store', 'get', null , null,array('store_id'=> $voucher['store_id']))*/?>"><?/*=$voucher['store_name']*/?></a>
                            <p class="store-classify"><?/*=$voucher['activity_name']*/?></p>
                            <div class="pic"><img src="<?/*= $voucher['activity_rule']['voucher_image'] */?>" alt="<?/*= $voucher['activity_name'] */?>"/>
                            </div>
                        </div>
                        <dl class="value">
                            <dt>&yen;<em><?/*= $voucher['activity_rule']['voucher_price'] */?></em></dt>
                            <dd>购物满<?/*= $voucher['activity_rule']['requirement']['buy']['subtotal'] */?>元可用</dd>
                            <dd class="time">有效期至<?/*= $voucher['activity_endtime'] */?></dd>
                        </dl>
                        <div class="point">
                            <?php /*if ($voucher['activity_type'] ==  StateCode::GET_VOUCHER_BY_POINT)*/?>
                            <p class="required">需<em><?/*= $voucher['activity_rule']['requirement']['points']['needed'] */?></em>积分</p>
                            <p><em><?/*= intval($voucher['activity_rule']['voucher_quantity_use']) */?></em>人已兑换</p>
                        </div>
                        <div data-activity_id='<?/*= $voucher['activity_id'] */?>' class="btn btn-primary J_getVoucher">
                            立即兑换
                        </div>
                    </div>
                </li>
                <?php /*endif;*/?>
            <?php /*endforeach;*/?>
        </ul>
            <div class="sortPagiBar">
                <div class="bottom-pagination">
                    <nav>
                        <?php
/*                        $tmp = $_GET;
                        unset($tmp['page']);
                        echo Zero_Page::multipage($data['total'], $data['page'], $tmp);
                        */?>
                    </nav>
                </div>
            </div>
        <?php /*else: */?>
            对不起，暂时没有可兑换的优惠券！
        <?php /*endif; */?>
    </div>
</div>-->
<?php $this->lazyJs('list_voucher') ?>


