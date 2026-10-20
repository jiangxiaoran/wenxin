<?php if (!defined('ROOT_PATH')) exit('No Permission');
include_once TPL_DEFAULT_PATH . '/Page/index.php';
?>

<?php
$activity_state = i('activity_state');

function multi_url($key, $val)
{
    $query_row = $_GET;

    unset($query_row['ctl']);
    unset($query_row['met']);
    unset($query_row['typ']);
    unset($query_row['_pjax']);

    if ($val)
    {
        if (is_array($val))
        {
            foreach ($val as $item)
            {
                $query_row[$key][] = $item;
            }
        }
        else
        {
            $query_row[$key] = $val;
        }
    }
    else
    {
        unset($query_row[$key]);
    }

    return url('Point', 'index', null, '', $query_row);
}
?>

    <style>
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

    </style>
<div class="columns-container">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('红包')?></span>
        </div>
    </div>
</div>
    <div class="content">
        <div class="container">
            <div class="cat-filter-list-box clearfix hide">
                <ul class="type-list">
                    <style>
                        .type-list li a:hover div.icheckbox_square-red {
                            background-position: -24px 0
                        }
                    </style>
                    <li>
                        <a data-pjax="#page-container"  href="<?=multi_url('activity_state', i('activity_state')==1 ? 0 : 1)?>"><div class="icheckbox_square-red <?=(i('activity_state')==1 ? 'checked' : '')?>" style="position: relative;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>&nbsp;&nbsp;仅显示可兑换商品</a>
                    </li>
                </ul>
            </div>
            <div class="jmys-exchange-list">
                <div class="box_bd clearfix"><div class="J_ss_list_wrapper ss_list_wrapper">
                        <ul class="row product-list list" id="voucher-list">
                          <!--  <?php echo "<pre>";print_r($data); ?> -->
                            <?php foreach ($data['items'] as $redenvelopes): ?>
                                <?php if ($redenvelopes['activity_state']) : ?>
                                    <?php if($redenvelopes['activity_type_id']==StateCode::ACTIVITY_TYPE_RED_ENVELOPES): ?>
                                    <?php if( $redenvelopes['store_name']=="" ): ?>
                                        <li class="col-xs-12 col-sm-6 col-md-4 product-item">
                                            <div class="product-container">
                                                <div class="left-block figure-img" style="width: 45%; padding: 10px;">
                                                    <img class="img-responsive" src="<?=img($redenvelopes['activity_rule']['redenvelopes_image'], 120, 120)?>"/>
                                                </div>
                                                <div class="right-block"  style="width: 55%;margin-top: 0px;position: relative;" algin="center" >
                                                    <div class="info-orther point-voucher"  >
                                                        <dl class="value">
                                                            <dt  style="font-size: 30px;color: #D93600;height: 32px;margin-top: 15px;" >&yen;<em><?= $redenvelopes['activity_rule']['redenvelopes_price'] ?></em></dt>
                                                            <dd   style="color: #D93600;" class="time"><?=__('满')?> <?= $redenvelopes['activity_rule']['requirement']['buy']['subtotal'] ?> <?=__('元')?><?=__('可用')?></dd>
                                                        </dl>
                                                        <?php if($redenvelopes['if_gain']==3){ ?>
                                                            <div data-activity_id='<?= $redenvelopes['activity_id'] ?>' class="btn btn-primary btn-xs J_getVoucher" style="width: 132px;height: 40px;margin-top: 1px;background-color: #D93600; padding: 10px 10px;font-size: 15px; " >
                                                                <?= __('立即领取') ?>
                                                            </div>
                                                        <?php } ?>
                                                        <?php if ($redenvelopes['if_gain']==1) { ?>
                                                            <div data-activity_id='<?= $redenvelopes['activity_id'] ?>' class="btn btn-primary btn-xs J_getVoucher disabled" style="width: 132px;height: 40px;margin-top: 1px;background-color: #e13c41; padding: 10px 10px;font-size: 15px; ">
                                                                <?= __('已经领光啦') ?>
                                                            </div>
                                                        <?php } ?>
                                                        <?php if ($redenvelopes['if_gain']==2) { ?>
                                                            <div data-activity_id='<?= $redenvelopes['activity_id'] ?>' class="btn btn-primary btn-xs J_getVoucher disabled" style="width: 132px;height: 40px;margin-top: 1px;background-color: #e13c41; padding: 10px 10px;font-size: 15px; ">
                                                                <?= __('无法领取') ?>
                                                            </div>
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    <?php endif; ?>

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