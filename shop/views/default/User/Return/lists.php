<div class="uc-content">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('退款退货')?></span>
        </div>
        <!-- ./breadcrumb -->
    </div>
</div>

<div class="uc-content">
    <div class="container">
        <!-- row -->
        <div class="row">
            <!-- Left colunm -->
            <?php $this->userLeftWidgets(); ?>

            <div class="center_column col-xs-12 col-sm-9">


                    <div class="uc-box uc-main-box">
                        <div class="uc-content-box order-list-box">
                            <div class="box-hd">
                                <h1 class="title"><?=__('我的订单')?></h1>
                                <div class="more clearfix">
                                    <ul class="filter-list J_orderType">
                                        <li class="first <?php if(!@$_GET['state_type']){?>active<?php }?>"><a href="<?=url('User_Return', 'lists', '')?>" data-pjax="#page-container" ><?=__('退款退货')?></a></li>
                                    </ul>
                                    <!--<form class="search-form clearfix"  method="get">
                                        <label for="search" class="hide"><?php/*=__('站内搜索')*/?></label>
                                        <input class="search-text" type="search"  name="order_key" id='order_key' autocomplete="off" placeholder="<?php/*=__('输入商品名称、商品编号、订单号')*/?>">
                                        <a data-pjax="#page-container" id="search"  style="cursor: pointer"><input type="button" class="search-btn fa" value="&#xf002;"></a>
                                    </form>-->
                                </div>
                            </div>
                          <!--  --><?php
/*                            echo '<pre>';
                            print_r($data);
                            echo '</pre>';
                            */?>
                            <div class="box-bd">
                                <div id="J_orderList">
<!--                                    --><?php // echo "<pre>"; print_r($data['items']); ?>
                                    <ul class="order-list">
                                        <?php if($data['items']){?>
                                        <?php foreach($data['items'] as $val):?>
                                        <?php
                                        $css = 'uc-order-item';
                                        if($val['return_is_paid'] == 1 || $val['return_state_id'] == StateCode::RETURN_PROCESS_REFUSED && $val['return_state_id'] != StateCode::RETURN_PROCESS_CANCEL)
                                            $css .= '-finish';
                                        else
                                            $css .= '-pay';
                                        ?>
                                        <li class="uc-order-item <?=$css?>">
                                            <div class="order-detail">
                                                <div class="order-summary">
                                                    <div class="order-status"><?= @$val['return_state_name']?></div>
                                                </div>
                                                <table class="order-detail-table">
                                                    <thead>
                                                    <tr>
                                                        <th class="col-main">
                                                            <p class="caption-info"><?= $val['return_add_time']?><span class="sep">|</span><?php if(!(isset($val['self_support']) && $val['self_support'])):?><?= $val['store']['store_name']?><?php endif;?><span class="sep">|</span><?=__('退单号：')?> <?= $val['return_id']?><!--<span class="sep">|</span>--><?/*=$val['return_type_name']*/?>
                                                            </p>
                                                        </th>
                                                        <th class="col-sub">
                                                            <p class="caption-price"><?=__('申请金额：')?><span class="num"><?= format_money($val['submit_return_refund_amount'])?></span><?=__('元')?></p>
                                                            <p class="caption-price"><?=__('实际退款：')?><span class="num"><?= format_money($val['return_refund_amount'])?></span><?=__('元')?></p>
                                                        </th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td class="order-items">
                                                            <?php foreach($val['items'] as $item):?>
                                                            <ul class="goods-list">
                                                                <li>
                                                                    <div class="figure figure-thumb">
                                                                        <a href="<?=url('Product', 'detail', '', 'product_id='.$item['product_id'])?>" target="_blank">
                                                                            <img src="<?=img($item['order_item_image'], 80, 80)?>" width="80" height="80" alt="<?=$item['item_name']?>">
                                                                        </a>
                                                                    </div>
                                                                    <p class="name">
                                                                        <a data-pjax="#page-container" target="_blank" href="<?=url('Product', 'detail', '', 'product_id='.$item['product_id'])?>"><?=$item['item_name']?></a>
                                                                    </p>
                                                                    <p class="price"><span>退款金额：</span><?=$item['return_item_subtotal'] ?>元 × <?= $item['return_item_num']?></p>
                                                                </li>

                                                            </ul>
                                                            <?php endforeach;?>
                                                        </td>
                                                        <td class="order-actions order_btn">
                                                            <a class="btn btn-sm btn-line-gray" href="<?=url('User_Return', 'get', '', 'return_id='.$val['return_id'])?>" data-pjax="#page-container" ><?=__('退单详情')?></a>

                                                            <?php /*if($val['order_is_paid'] == StateCode::ORDER_PAID_STATE_NO && $val['order_state_id'] != StateCode::ORDER_STATE_CANCEL):*/?><!--

                                                                <a class="btn btn-sm btn-primary pay" data-order_id="<?/*= $val['order_id']*/?>" target="_blank" href="<?/*=url('User_Order', 'confirmPay', '', sprintf('order_id=%s', $val['order_id']))*/?>"><?/*=__('立即支付')*/?></a>

                                                            <?php /*endif;*/?>

                                                            <?php /*if($val['order_is_paid'] == StateCode::ORDER_PAID_STATE_NO && $val['order_state_id'] !=StateCode::ORDER_STATE_CANCEL) :*/?>

                                                                <a class="btn btn-sm btn-line-primary cancel" data-order_id="<?/*= $val['order_id']*/?>" target="_blank"><?/*=__('取消订单')*/?></a>

                                                            <?php /*endif;*/?>

                                                            <?php /*if($val['order_state_id'] == StateCode::ORDER_STATE_CANCEL):*/?>

                                                                <a class="btn btn-sm btn-line-primary remove" data-order_id="<?/*= $val['order_id']*/?>" target="_blank"><?/*=__('移除订单')*/?></a>

                                                            <?php /*endif;*/?>

                                                            <?php /*if($val['order_state_id'] == StateCode::ORDER_STATE_SHIPPED):*/?>

                                                                <a class="btn btn-sm btn-line-primary receive" data-order_id="<?/*= $val['order_id']*/?>" target="_blank"><?/*=__('确认收货')*/?></a>

                                                            <?php /*endif;*/?>

                                                            <?php /*if($val['order_state_id'] == StateCode::ORDER_STATE_FINISH):*/?>

                                                                <a class="btn btn-sm btn-line-primary comment" data-order_id="<?/*= $val['order_id']*/?>" target="_blank"><?/*=__('评价订单')*/?></a>

                                                            --><?php /*endif;*/?>
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </li>
                                            <?php endforeach;?>
                                        <?php }else{ ?>
                                            <div id="J_orderList"><p class="empty"><?=__('您还没有退货单。')?></p></div>

                                        <?php }?>

                                    </ul>
                                </div>
<!--                                <div id="J_orderListPages">-->
<!--                                    <div class="zss-pagenavi">-->
<!--                                        <span class="numbers first">-->
<!--                                            <span class="iconfont">-->
<!--                                                </span>-->
<!--                                        </span>-->
<!--                                        <span class="numbers current">1</span>-->
<!--                                        <span class="numbers last">-->
<!--                                            <span class="iconfont">-->
<!--                                            </span>-->
<!--                                        </span>-->
<!--                                    </div>-->
<!--                                </div>-->
                            </div>
                        </div>
                    </div>
                <!-- ./view-product-list-->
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
            <!-- ./ Center colunm -->
        </div>
        <!-- ./row-->
    </div>
</div>

