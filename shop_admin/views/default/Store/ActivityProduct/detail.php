<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
    .item {
        padding: 10px 5px;
    }
</style>

<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <div class="item">
                <span>商品名称：</span>
                <span><?=$data['product_name']?></span>
            </div>
            <div class="item">
                <span>商品图片：</span>
                <span>
                    <img src="<?=$data['product_image']?>" style="width: 80px">
                </span>
            </div>
            <div class="item">
                <span>所属店铺：</span>
                <span><?=$data['store_name']?></span>
            </div>
            <div class="item">
                <span>所属活动：</span>
                <span><?=$data['activity_title']?></span>
            </div>
            <div class="item">
                <span>商品分类：</span>
                <span><?=$data['category_name']?></span>
            </div>
            <div class="item">
                <span>活动状态：</span>
                <span><?=$data['activity_state_name']?></span>
            </div>
             <div class="item">
                <span>审核状态：</span>
                <span>
                    <?php if( $data['activity_product_verify'] == 1 ):?>
                        审核通过
                    <?php elseif ( $data['activity_product_verify'] == 2 ) :?>
                        审核不通过
                    <?php else:?>
                        等待审核
                    <?php endif;?>
                </span>
            </div>
            <div class="item">
                <span>商品价格及库存：</span>
                <div>
                    <table class="table table-bordered">
                        <tr>
                            <th class="text-center">商品规格</th>
                            <th class="text-center">零售价</th>
                            <th class="text-center">拼团价</th>
                            <th class="text-center">库存</th>
                        </tr>
                        <?php foreach ($data['items'] as $key => $item) :?>
                        <tr>
                            <td class="text-center"><?=$item['item_name'] ? implode(",", $item['item_name']) : '无规格';?></td>
                            <td class="text-center"><?=$item['item_unit_price']?></td>
                            <td class="text-center"><?=$item['activity_item_price']?></td>
                            <td class="text-center"><?=$item['item_quantity']?></td>
                        </tr>
                        <?php endforeach;?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
