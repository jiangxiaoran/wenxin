<?php
$item  = $data['item_row'];
$store = $data['store_info'];

?>
<style>
    .right-sidebar-con{
        display: none;
    }
    .right-sidebar-main{
        display: none;
    }
    .address-info{
        width: 300px;
        height: 38px;
        line-height: 37px;padding: 0 12px;
        position: relative;
        display: block;
        outline: 0;
        border: 1px solid #e4e4e4;
        background-color: #fff;
        color: #ccc;
        cursor: pointer;
    }
    .J_mi_goodsacpicce{
        font-size: 16px;
    }
</style>

<div class="goods-detail" id="product">
    <div class="goods-detail-info  clearfix J_goodsDetail">
        <div class="container">
            <div class="row"  style="margin-top:20px;">
                <div class="col-xs-12 col-sm-6 col-md-4  J_mi_goodsPic_block goods-detail-left-info pb-left-column">
                    <div class="product-image">
                        <div class="product-full">
                            <img id="product-zoom"
                                 src='<?=img(@$item['item_image_row'][0], 420)?>'
                                 data-zoom-image="<?=img(@$item['item_image_row'][0], 800)?>"/>
                        </div>
                        <div class="product-img-thumb" id="gallery_01">
                            <ul class="owl-carousel" data-items="4" data-nav="true" data-dots="false"
                                data-margin="21" data-loop="false">
                                <?php foreach ($item['item_image_row'] as $item_image):?>
                                    <li>
                                        <a href="#"
                                           data-image="<?=img($item_image, 420)?>"
                                           data-zoom-image="<?=img($item_image, 800)?>">
                                            <img id="product-zoom"
                                                 src="<?=img($item_image, 75)?>"/>
                                        </a>
                                    </li>
                                <?php  endforeach;?>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-6 col-md-8 goods-info-rightbox">
                    <div class="goods-info-leftborder"></div>
                    <div class="goods-info-box ">
                        <div class="goods-info-head">
                            <dl id="item_info_block">
                                <div class="row">
                                    <div class="col-md-9 col-sm-12  col-xs-12" style="margin-left: 50px;">
                                        <div class="row">
                                            <div class="col-xs-12" style="padding: 0">
                                                <dt id="goodsName" class="goods-name"><?= $item['product_item_name'] ?></dt>
                                                <dd class="goods-subtitle"><p><?= $item['product_tips'] ?></p></dd>
                                            </div>
                                        </div>

                                        <dd class="goods-info-head-price mt0 clearfix">
                                            <b class="J_mi_goodsPrice"><?=(isset($item['activity_item_row']['activity_points_num']) ? $item['activity_item_row']['activity_points_num'] : 0)?></b>
                                            <i>&nbsp;积分</i>
                                            <b class="J_mi_goodsacpicce">+ <?=(isset($item['activity_item_row']['activity_item_price']) ? $item['activity_item_row']['activity_item_price'] : 0)?>￥</b>

                                            <del><span class="J_mi_marketPrice"><?=(isset($item['item_market_price']) && floatval($item['item_market_price']) ? $item['item_market_price'] : $item['item_unit_price'])?>元</span></del>
                                        </dd>

                                        <dd class="goods-info-head-line">
                                            <ul class="clearfix">
                                                <li id="district_box" style="position: relative;">
                                                    <span class="label"><?=('收货地址')?>：</span>
                                                    <span class="cont">
                                                        <select class="address-info" autocomplete="off" />
                                                        <option value="0"><?=('请选择收货地址')?></option>
                                                        <?php foreach ($data['user_address_row'] as $k=>$address) :?>
                                                            <option value="<?= $address['ud_id'] ?>"><?= $address['ud_province'].$address['ud_city'].$address['ud_county'].$address['ud_address']?></option>
                                                        <?php endforeach;?>
                                                        </select>
                                                    </span>
                                                    <?php if (!$data['user_address_row']) :?>
                                                    <span class="label"><a href="<?= url('User_DeliveryAddress', 'lists');?>" target="_blank" >? <?=('去添加收获地址')?></a></span>
                                                    <?php endif;?>
                                                </li>
                                            </ul>
                                        </dd>

                                        <dd class="goods-info-head-line">
                                            <ul class="clearfix">
                                                <li>
                                                    <span class="label pull-left"><?=('兑换数量')?>：</span>
                                                        <span class="cont pull-left">

                                                <!-- Input spinner, just add class "spinner" to input-group and it will be activated -->
                                                <div class="input-group input-group-lg spinner col-sm-12" data-step="1" data-min="1" data-max="<?=$item['item_quantity']?>" style="width: 150px;">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-gray btn-single" id="sub" data-type="decrement">-</button>
                                                        </span>
                                                    <input type="text" class="form-control text-center no-left-border" value="1" id="cart_quantity" name="cart_quantity"  />
                                                    <span class="input-group-btn">
                                                            <button class="btn btn-gray btn-single" id="add" data-type="increment">+</button>
                                                    </span>
                                                </div>
                                                        </span>
                                                </li>
                                            </ul>
                                        </dd>
                                        <dd class="goods-info-head-cart">
                                            <a title="" data-toggle="tooltip" class="btn btn-primary goods-add-cart-btn point-buy" data-style="zoom-out" data-activity_id="<?= $item['activity_item_row']['activity_id'] ?>" data-activity_item_id="<?= $item['activity_item_row']['activity_item_id'] ?>" data-activity_type_id="<?= $item['activity_item_row']['activity_type_id'] ?>" data-original-title="">
                                                <i class="fa fa-cart-plus"> <?=('立即兑换')?></i>
                                            </a>
                                            <!--<a title="" data-toggle="tooltip" class="btn goods-add-cart-btn btn-success" data-style="zoom-in" data-item_id="9" data-original-title="">
                                                <i class="fa fa-cart-plus">我要兑换</i>
                                            </a>-->
                                        </dd>
                                        <dd class="goods-info-foot">
                                            <!--                                            <a class="ml10" href="--><?//=url('Product', 'lists', null, sprintf('category_id=%d', $item['category_id']))?><!--"><span class="fa fa-plus-square"></span> 查看更多--><?//=@$item['category_name']?><!--</a>-->
                                        </dd>
                                    </div>
                                    <div class="col-md-3  col-sm-12  col-xs-12 column left_column  hidden-xs hidden-sm">
                                        <div class="category row">
                                            <ul class="product-list">
                                                <?php if (@$data['browse_rows']):?>
                                                    <?php foreach($data['browse_rows'] as $browse_item):?>
                                                        <li class="item col-xs-6" style="padding:5px;">
                                                            <div class="product-container">
                                                                <div class="left-block">
                                                                    <a href="<?=url('Product', 'detail', '', 'item_id='.$browse_item['item_id'])?>">
                                                                        <img class="img-responsive" alt="<?=__('商品图片')?>" src="<?=img(@$browse_item['product_image'], 100, 100)?>" />
                                                                    </a>
                                                                </div>
                                                                <div class="right-block" style="padding: 0 2px">
                                                                    <h5 class="product-name"><a href="<?=url('Product', 'detail', '', 'item_id='.$browse_item['item_id'])?>"><?=@$browse_item['product_item_name'] ?></a></h5>
                                                                    <div class="content_price">
                                                                        <span class="price product-price">¥<?=@$browse_item['item_unit_price'] ?></span>
                                                                    </div>
                                                                    <div class="info-orther">
                                                                        <p><?=__('商品号')?>: #<?=$browse_item['item_id'] ?></p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </li>
                                                    <?php endforeach;?>
                                                <?php endif;?>
                                            </ul>
                                        </div>

                                    </div>
                                </div>
                            </dl>
                        </div>
                    </div>
                </div>

            </div>

            <div class="goods-detail-desc J_itemBox" id="goodsDesc" data-index="0">
                <div class="row">
                    <div class="shape-container">
                        <p class='detailBlock'>
                            <?=$item['product_detail']?>
                        </p>
                    </div>
                </div>
            </div>

        </div>




    </div>
</div>

<?php $this->lazyJs('point') ?>

