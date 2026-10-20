<div class="uc-content">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('订单详情')?></span>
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
            <!-- ./left colunm -->

            <!-- Center colunm-->
            <div class="center_column col-xs-12 col-sm-9">

                <div class="uc-content-box order-view-box">
                    <div class="box-hd">
                        <h1 class="title"><?=__('退单详情')?></h1>
                        <div class="more clearfix">
                            <h2 class="subtitle"><?=__('退单号：')?><?=$data['return_id'] ?><span class="tag tag-subsidy"></span>
                            </h2>
                            <div class="actions">
                                <div class="order_btn">

                                   <!-- <?php /*if($data['order_is_paid'] != StateCode::ORDER_PAID_STATE_YES && $data['order_state_id'] != StateCode::ORDER_STATE_CANCEL):*/?>
                                        <a  href="<?php /*url('User_Order', 'confirmPay', '', sprintf('order_id=%s', $data['order_id']))*/?>" class="pay btn btn-sm btn-primary pay"  data-order_id="<?/*= $data['order_id']*/?>"><?/*=__('去支付')*/?></a>
                                    --><?php /*endif;*/?>
                                  
                                    <?php if($data['return_is_paid'] == 1 && $data['return_state_id'] == StateCode::RETURN_PROCESS_RECEIPT_CONFIRMATION ) :?>
                                        <a  href="#" class="btn btn-sm btn-primary" id="J_confirmRefund" data-return_id="<?= $data['return_id']?>" ><?=__('确认收款')?></a>
                                    <?php endif;?>

                                    <?php if($data['return_state_id'] == StateCode::RETURN_PROCESS_CHECK && $data['return_is_paid'] == 0 && !$data['return_parent_id'] ):?>
                                        <a  href="#" class="btn btn-sm btn-primary" id="J_removeReturn" data-return_id="<?= $data['return_id']?>" ><?=__('取消退单')?></a>
                                    <?php endif;?>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="box-bd">
                        <div class="uc-order-item uc-order-item-finish">
                            <div class="order-summary">
                                <div class="order-status"><?= $data['return_state_name']?></div>
                                <div class="page-content page-order">
                                    <?php
                                    $width = 100/6;
                                    ?>
                                    <ul class="step">
                                        <?php if ($data['return_state_id'] == StateCode::RETURN_PROCESS_REFUSED):?>
                                            <li style="width:100%"class="current-step"><span><?=__('商家拒绝退货')?></span></li>
                                        <?php elseif ($data['return_state_id'] == StateCode::RETURN_PROCESS_CANCEL):?>
                                            <li style="width:100%"class="current-step"><span><?=__('已取消')?></span></li>
                                        <?php else:?>
                                            <li style="width:16.6%" <?php if($data['return_state_id'] >= StateCode::RETURN_PROCESS_CHECK ){?>class="current-step"<?php }?>><span><?=__('提交')?></span></li>
                                            <li style="width:16.6%" <?php if($data['return_state_id'] >= StateCode::RETURN_PROCESS_RECEIVED){?>class="current-step"<?php }?>><span><?=__('审核通过')?></span></li>
                                            <li style="width:16.6%" <?php if($data['return_state_id'] >= StateCode::RETURN_PROCESS_REFUND){?>class="current-step"<?php }?>><span><?=__('确认收货')?></span></li>
                                            <li style="width:16.6%" <?php if($data['return_state_id'] >= StateCode::RETURN_PROCESS_RECEIPT_CONFIRMATION ){?>class="current-step"<?php }?>><span><?=__('卖家退款')?></span></li>
                                            <li style="width:16.6%" <?php if($data['return_state_id'] >= StateCode::RETURN_PROCESS_FINISH ){?>class="current-step"<?php }?>><span><?=__('确认退款')?></span></li>
                                            <li style="width:16.6%" <?php if($data['return_state_id'] >= StateCode::RETURN_PROCESS_FINISH ){?>class="current-step"<?php }?>><span><?=__('完成')?></span></li>
                                        <?php endif;?>
                                    </ul>

                                </div>
                            </div>
                            <div id="" class="order-detail-info">
                                <table class="order-items-table" style="margin-top:20px">
                                    <tbody>
                                    <?php foreach($data['items'] as $item):?>
                                        <tr>
                                            <td class="col col-thumb">
                                                <div class="figure figure-thumb">
                                                    <a target="_blank" href="<?=url('Product', 'detail', '', 'item_id='.$item['item_id'])?>" >
                                                        <img src="<?= img($item['order_item_image'], 80, 80)?>" width="80" height="80" alt="">
                                                    </a>
                                                </div>
                                            </td>
                                            <td class="col col-name">
                                                <p class="name">
                                                    <a target="_blank" href="<?=url('Product', 'detail', '', 'item_id='.$item['item_id'])?>" ><?=$item['item_name']?></a>
                                                    <?= !empty($item['show_typename']) ? '<em class="label">' . $item["show_typename"] . '</em>' : '' ?>
                                                </p>
                                            </td>
                                            <td class="col col-price">
                                                <p class="price"><?=$item['order_item_unit_price']?>元 × <?=$item['order_item_quantity']?></p>
                                            </td>
                                            <td class="col col-actions">

                                            </td>
                                        </tr>
                                    <?php endforeach;?>
                                    </tbody>
                                </table>
                            </div>

                            <div id="editAddr" class="order-detail-info">

                                <h3><?=__('退款信息')?></h3>
                                <table class="info-table">
                                    <tbody><tr>
                                        <th><?=__('退款编号：')?></th>
                                        <td><?=$data['return_id']?></td>
                                    </tr>
                                    <tr>
                                        <th><?=__('申请时间：')?></th>
                                        <td><?=$data['return_add_time']?></td>
                                    </tr>
                                    <tr>
                                        <th><?=__('退款原因：')?></th>
                                        <td><?=$data['return_reason_name']?></td>
                                    </tr>
                                    <tr>
                                        <th><?=__('退款总额：')?></th>
                                        <td><?=$data['return_refund_amount']?></td>
                                    </tr>
                                    <tr>
                                        <th><?=__('备&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;注：')?></th>
                                        <td><?=$data['return_buyer_message']?></td>
                                    </tr>
                                    </tbody></table>
                                <div class="actions">
                                </div>

                            </div>


                            <div id="editTime" class="order-detail-info">
                                <h3><?=__('商家退款处理')?></h3>
                                <table class="info-table">
                                    <tbody>
                                    <tr>
                                        <th><?=__('审核状态：')?></th>
                                        <td><?=@$data['return_state_name']?></td>
                                    </tr>
                                    <tr class="<?= in_array($data['return_state_id'], array(StateCode::RETURN_PROCESS_SUBMIT, StateCode::RETURN_PROCESS_CHECK)) ? "hide" : ""?>">
                                        <th><?=__('是否退货：')?></th>
                                        <td><?=@$data['return_flag'] ? __("退货") : __("不退货") ?></td>
                                    </tr>
                                    <tr class="<?= in_array($data['return_state_id'], array(StateCode::RETURN_PROCESS_SUBMIT, StateCode::RETURN_PROCESS_CHECK)) ? "hide" : ""?>">
                                        <th><?=__('商家备注：')?></th>
                                        <td><?=@$data['return_store_message']?></td>
                                    </tr>

                                    </tbody>
                                </table>
                                <div class="actions">
                                </div>
                            </div>

                            <div id="editTime" class="order-detail-info <?= @$data['plantform_return_state_id'] == StateCode::PLANTFORM_RETURN_STATE_WAITING ? "hide" : "" ?>">
                                <h3><?=__('商家退款处理')?></h3>
                                <table class="info-table">
                                    <tbody><tr>
                                        <th><?=__('平台确认：')?></th>
                                        <td><?=@$data['plantform_return_state_name']?></td>
                                    </tr>
                                    <tr>
                                        <th><?=__('平台备注：')?></th>
                                        <td><?=@$data['return_platform_message']?></td>
                                    </tr>

                                    </tbody>
                                </table>
                                <div class="actions">
                                </div>
                            </div>

                            <div class="order-detail-total">
                                <table class="total-table">


                                    <tbody>
                                    <tr>
                                        <th><?=__('申请金额：')?></th>
                                        <td><span class="num"><?= $data['submit_return_refund_amount']?></span>元</td>
                                    </tr>
<!--                                    <tr>-->
<!--                                        <th class="total">--><?//=__('实际金额：')?><!--</th>-->
<!--                                        <td class="total"><span class="num">--><?//= $data['return_refund_amount']?><!--</span>元</td>-->
<!--                                    </tr>-->


                                    </tbody></table>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
            <!-- ./ Center colunm -->
        </div>
        <!-- ./row-->
    </div>
</div>

<?php $this->lazyJs('return-detail') ?>


