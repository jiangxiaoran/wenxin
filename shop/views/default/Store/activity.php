<link rel="stylesheet" type="text/css" href="<?= $this->css('store') ?>"/>
<style>
    .titles {
        background: #f36;
        color: #fff;
    }

    .header-right {
        float: right;
    }

    .header-right li {
        display: inline-block;
        margin-left: 10px;
        height: 30px;
        line-height: 30px;

    }

    .store-header {
        height: 30px;
        background: #eee;

    }

    .added {
        color: #f36;
    }

    /* 20140626 modify */
    .zss-goods-item {
        border-bottom: 0;
    }
    .content {
        padding: 0px 0 0px;
        background: white;
    }

    .page-heading{margin-bottom:15px;}
    .product-list.list li .product-container{
        border:1px solid #eaeaea;
        background-color: white;
        margin-top: 18px;
        width: 280px;
        height: 126px;
    }
    .filter_con_wrap {
        width: 100%;
        height: auto;
        border-bottom: 1px dashed #ddd;
        padding: 8px 0px;
        border-top:1px dashed #ddd;
    }
    .product-list.list li .product-container {
        border: 1px solid #eaeaea;
        background-color: white;
        margin-top: 18px;
        margin-bottom: 18px;
        width: 280px;
        height: 126px;
</style>
<?php
$activity_rows = $data['activity_rows'];
$item_rows = $data['activity_item_rows'];
?>

<div class="home-slider">
    <div class="container">
        <div class="jmys-exchange-list">
            <div class="box_bd clearfix"><div class="J_ss_list_wrapper ss_list_wrapper">
                    <ul class="row product-list list" id="voucher-list">
<!--                        --><?php //echo "<pre>";print_r($activity_rows); ?>
                        <?php foreach ($activity_rows as $redenvelopes): ?>
                            <?php if ($redenvelopes['activity_state']) : ?>
                                <?php if($redenvelopes['activity_type_id']==StateCode::ACTIVITY_TYPE_RED_ENVELOPES): ?>
                                        <li class="col-xs-12 col-sm-6 col-md-4 product-item">
                                            <div class="product-container">
                                                <div class="left-block figure-img" style="width: 45%; padding: 10px;">
                                                    <img class="img-responsive"  src="<?=img($redenvelopes['activity_rule']['redenvelopes_image'], 120, 120)?>"/>
                                                </div>
                                                <div class="right-block"  style="width: 55%;margin-top: 0px;position: relative;" algin="center" >
                                                    <div class="info-orther point-voucher"  >
                                                        <dl class="value">
                                                            <dt  style="font-size: 30px;color: #D93600;height: 32px;margin-top: 15px;" >&yen;<em><?= $redenvelopes['activity_rule']['redenvelopes_price'] ?></em></dt>
                                                            <dd   style="color: #D93600;" class="time"><?=__('满')?> <?= $redenvelopes['activity_rule']['requirement']['buy']['subtotal'] ?> <?=__('元')?><?=__('可用')?></dd>
                                                        </dl>
                                                        <?php if($redenvelopes['if_gain']==2){ ?>
                                                            <div data-activity_id='<?= $redenvelopes['activity_id'] ?>' class="btn btn-primary btn-xs J_getVoucher disabled" style="width: 132px;height: 40px;margin-top: 1px;background-color: #e13c41; padding: 10px 10px;font-size: 15px; ">
                                                                <?= __('无法领取') ?>
                                                            </div>
                                                        <?php } ?>
                                                        <?php if($redenvelopes['activity_starttime']<date("Y-m-d H:i:s") && $redenvelopes['if_gain']==3 ){ ?>
                                                            <div data-activity_id='<?= $redenvelopes['activity_id'] ?>' class="btn btn-primary btn-xs J_getVoucher" style="width: 132px;height: 40px;margin-top: 1px;background-color: #D93600; padding: 10px 10px;font-size: 15px; " >
                                                                <?= __('立即领取') ?>
                                                            </div>
                                                        <?php } ?>
                                                        <?php if ($redenvelopes['if_gain']==1) { ?>
                                                            <div data-activity_id='<?= $redenvelopes['activity_id'] ?>' class="btn btn-primary btn-xs J_getVoucher disabled" style="width: 132px;height: 40px;margin-top: 1px;background-color: #e13c41; padding: 10px 10px;font-size: 15px; ">
                                                                <?= __('已经领光啦') ?>
                                                            </div>
                                                        <?php } ?>

                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                    <ul class="J_ss_list ss_list clearfix">
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->lazyJs('list_redvelopes') ?>