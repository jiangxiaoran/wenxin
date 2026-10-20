<?php
$activity_rows = $data['activity_info'];
$item_rows = $data['activity_item_rows'];
?>

<?php foreach ($activity_rows as $activity_row): ?>
    <?php if ($activity_row['activity_type_id'] != StateCode::ACTIVITY_TYPE_VOUCHER): ?>
        <div class="">
            <div>
                <h3 style="color: red"><?= $activity_row['activity_name'] ?></h3>
                活动时间：
                <time><?= $activity_row['activity_starttime'] ?>
                    至 <?= $activity_row['activity_endtime'] ?></time>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <ul>
                        <!-- 活动商品 -->
                        <?php if ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_BARGAIN || $activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_GIFT
                            || $activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_REDUCTION
                        ): ?>
                            活动商品：
                            <li class="row">
                                <?php foreach ($activity_row['activity_rule']['requirement']['buy']['item'] as $item_id): ?>
                                    <div class="zss-goods-item col-sm-4">
                                        <div class="products-block-left">
                                            <a href="<?= url('Product', 'detail', array(), array('item_id' => $item_rows[$item_id]['item_id'])) ?>">
                                                <img src="<?= img($item_rows[$item_id]['product_image'], 200) ?>" title="<?= $item_rows[$item_id]['product_item_name'] ?>" alt="<?= $item_rows[$item_id]['product_item_name'] ?>">
                                            </a>
                                        </div>
                                        <h3 class="title">
                                            <a href="<?= url('Product', 'detail', array(), array('item_id' => $item_rows[$item_id]['item_id'])) ?>"><?= $item_rows[$item_id]['product_item_name'] ?></a>
                                        </h3>
                                        <p class="price"><?= $item_rows[$item_id]['item_unit_price'] ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </li>
                        <?php elseif ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_GROUPBOOKING): ?>
                            活动商品：
                            <li class="row">
                                <?php $item_id = $activity_row['activity_rule']['item_id']; ?>
                                <div class="zss-goods-item col-sm-4">
                                    <div class="products-block-left">
                                        <a href="<?= url('Product', 'detail', array(), array('item_id' => $item_rows[$item_id]['item_id'])) ?>">
                                            <img src="<?= img($item_rows[$item_id]['product_image'], 200) ?>" title="<?= $item_rows[$item_id]['product_item_name'] ?>" alt="<?= $item_rows[$item_id]['product_item_name'] ?>">
                                        </a>
                                    </div>
                                    <h3 class="title">
                                        <a href="<?= url('Product', 'detail', array(), array('item_id' => $item_rows[$item_id]['item_id'])) ?>"><?= $item_rows[$item_id]['product_item_name'] ?></a>
                                    </h3>
                                    <p class="price"><?= $item_rows[$item_id]['item_unit_price'] ?></p>
                                </div>

                            </li>
                        <?php endif; ?>
                    </ul>

                    <ul>
                        活动规则：
                        <li>
                            <?php if ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_BARGAIN
                                || $activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_REDUCTION
                                || $activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_GIFT
                            ): ?>
                                <?php foreach ($activity_row['activity_rule']['rule'] as $rule): ?>
                                    <div>
                                        <?php if ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_BARGAIN): ?>
                                            <span>购买同一加价购活动商品消费满<em>¥<?= $rule['total'] ?></em>可换购最多<?= $rule['max_num'] ?>
                                                件（0为不限）以下优惠商品:</span>
                                        <?php elseif ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_REDUCTION): ?>
                                            <span>购买活动商品消费满<em>¥<?= $rule['total'] ?></em>，可立减¥<?= $rule['max_num'] ?>
                                                。</span>
                                        <?php elseif ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_GIFT): ?>
                                            <span>购买活动商品消费满<em>¥<?= $rule['total'] ?></em>，可最多赠送以下活动商品<?= $rule['max_num'] ?>
                                                件。</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="row">
                                        <!--@todo -->
                                        <?php if ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_BARGAIN || $activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_REDUCTION): ?>
                                            <?php foreach ($rule['item'] as $item_id => $price): ?>
                                                <div class="zss-goods-item col-sm-4">
                                                    <div class="products-block-left">
                                                        <a href="<?= url('Product', 'detail', array(), array('item_id' => $item_rows[$item_id]['item_id'])) ?>">
                                                            <img
                                                                src="<?= img($item_rows[$item_id]['product_image'], 200) ?>"
                                                                title="<?= $item_rows[$item_id]['product_item_name'] ?>"
                                                                alt="<?= $item_rows[$item_id]['product_item_name'] ?>">
                                                        </a>
                                                    </div>
                                                    <h3 class="title">
                                                        <a href="<?= url('Product', 'detail', array(), array('item_id' => $item_rows[$item_id]['item_id'])) ?>"><?= $item_rows[$item_id]['product_item_name'] ?></a>
                                                    </h3>
                                                    <p class="older-price">
                                                        原价：<?= $item_rows[$item_id]['item_unit_price'] ?></p>
                                                    <p class="price">折扣价格：<?= intval($price) ?></p>
                                                </div>

                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <?php foreach ($rule['item'] as $item_id): ?>
                                                <div class="zss-goods-item col-sm-4">
                                                    <div class="products-block-left">
                                                        <a href="<?= url('Product', 'detail', array(), array('item_id' => $item_rows[$item_id]['item_id'])) ?>">
                                                            <img
                                                                src="<?= img($item_rows[$item_id]['product_image'], 200) ?>"
                                                                title="<?= $item_rows[$item_id]['product_item_name'] ?>"
                                                                alt="<?= $item_rows[$item_id]['product_item_name'] ?>">
                                                        </a>
                                                    </div>
                                                    <h3 class="title">
                                                        <a href="<?= url('Product', 'detail', array(), array('item_id' => $item_rows[$item_id]['item_id'])) ?>"><?= $item_rows[$item_id]['product_item_name'] ?></a>
                                                    </h3>
                                                    <p class="older-price">
                                                        原价：<?= $item_rows[$item_id]['item_unit_price'] ?></p>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>

                            <?php elseif($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_REDUCTION): ?>
                                <div>
                                    <span>活动商品限时打折。</span>
                                </div>
                                <?php foreach ($activity_row['activity_rule']['discount'] as $discount): ?>
                                    <div class="zss-goods-item col-sm-4">
                                        <div class="products-block-left">
                                            <a href="<?= url('Product', 'detail', array(), array('item_id' => $discount['item_id'])) ?>">
                                                <img
                                                    src="<?= img($item_rows[$discount['item_id']]['product_image'], 200) ?>"
                                                    title="<?= $item_rows[$discount['item_id']]['product_item_name'] ?>"
                                                    alt="<?= $item_rows[$discount['item_id']]['product_item_name'] ?>">
                                            </a>
                                        </div>
                                        <h3 class="title">
                                            <a href="<?= url('Product', 'detail', array(), array('item_id' => $discount['item_id'])) ?>"><?= $item_rows[$discount['item_id']]['product_item_name'] ?></a>
                                        </h3>
                                        <p class="older-price">
                                            原价：<?= $item_rows[$discount['item_id']]['item_unit_price'] ?></p>
                                        <p class="price">折扣价格：<?= $discount['price'] ?></p>
                                    </div>
                                <?php endforeach; ?>
                            <?php elseif ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_GROUPBOOKING):?>
                                <div>
                                    <?php if ($activity_row['activity_rule']['group_buy_limit'] > 0) :?>
                                        <p>每人限购 <?= $activity_row['activity_rule']['group_buy_limit'] ?>活动商品</p>
                                    <?php endif; ?>
                                    <p><?= $activity_row['activity_rule']['group_quantity'] ?>人成团，可省<?= $activity_row['activity_rule']['item_unit_price'] - $activity_row['activity_rule']['group_sale_price'] ?>元</p>
                                    <p>还差<?= $activity_row['activity_rule']['group_buy_limit'] ?>人成团</p>
                                    <span><?= $activity_row['activity_rule']['activity_intro']?></span>
                                </div>
                            <?php endif; ?>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php endforeach; ?>