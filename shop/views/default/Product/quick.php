<?php
$item = $data['item_row'];
$store = $data['store_info'];
//print_r($data);
?>
    <div class="goods-detail" id="product">
        <div class="goods-detail-info  clearfix J_goodsDetail">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12 col-sm-6 col-md-4  J_mi_goodsPic_block goods-detail-left-info pb-left-column">
                        <!-- product-imge-->
                        <div class="product-image">
                            <div class="product-full">
                                <img id="product-zoom"
                                     src='<?=img($item['item_image_row'][0], 420)?>'
                                     data-zoom-image="<?=img($item['item_image_row'][0], 800)?>"/>
                            </div>
                            <div class="product-img-thumb" id="gallery_01">
                                <ul class="owl-carousel" data-items="3" data-nav="true" data-dots="false"
                                    data-margin="21" data-loop="false">
                                    <?php foreach ($item['item_image_row'] as $item_image):?>
                                        <li>
                                            <a href="#"
                                               data-image="<?=img($item_image, 420)?>"
                                               data-zoom-image="<?=img($item_image, 800)?>">
                                                <img id="product-zoom"
                                                     src="<?=img($item_image, 100)?>"/>
                                            </a>
                                        </li>
                                    <?php  endforeach;?>
                                </ul>
                            </div>
                        </div>
                        <!-- product-imge-->

                    </div>

                    <div class="col-xs-12 col-sm-6 col-md-8 goods-info-rightbox">
                        <div class="goods-info-leftborder"></div>
                        <dl class="goods-info-box ">
                            <dt class="goods-info-head">
                            <dl id="item_info_block">
                                <div class="row">
                                    <div class="col-sm-9 col-xs-6">
                                        <dt id="goodsName" class="goods-name"><?= $item['product_item_name'] ?></dt>
                                        <dd class="goods-subtitle"><p><?= $item['product_tips'] ?></p></dd>
                
                                        <?php if($item['activity_type_id']):?>
                                            <dd class="goods-info-head-tip">
                                                <ul>
                                                    <!--<li class="gift"><i>赠品</i></li>-->
                                                    <?php if (isset($item['activity_type_id']) && $item['activity_type_id']):?>


                                                        <li class="<?php if ($item['activity_type_id'] == StateCode::ACTIVITY_TYPE_GIFT):?>
                                                        gift
                                                    <?php elseif ($item['activity_type_id'] == StateCode::ACTIVITY_TYPE_BARGAIN):?>
                                                        bargain
                                                    <?php elseif ($item['activity_type_id'] == StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT):?>
                                                        limited_discount
                                                    <?php elseif ($item['activity_type_id'] == StateCode::ACTIVITY_TYPE_REDUCTION):?>
                                                        reduction
                                                    <?php else:?>
                                                        other
                                                    <?php endif; ?>"><a href="<?=url('Store', 'activityInfo', null, '', array('activity_id'=>$item['activity_id']));?>" data-type="ajax" class="fancybox  fancybox.ajax"><i  data-toggle="tooltip" title="<?=$item['activity_item_row']['activity_title']?>"><?=$item['activity_type_name']?></i></a></li>
                                                    <?php endif; ?>
                                                </ul>
                                            </dd>
                                        <?php endif; ?>


                                        <dd class="goods-info-head-price mt0 clearfix">
                                            <b class="J_mi_goodsPrice"><?=(isset($item['item_sale_price']) ? $item['item_sale_price'] : $item['item_unit_price'])?></b>
                                            <i>&nbsp;<?=__('元')?></i>
                                            <del><span class="J_mi_marketPrice"><?=(isset($item['item_market_price']) && floatval($item['item_market_price']) ? $item['item_market_price'] : $item['item_unit_price'])?>元</span></del>
                                        </dd>
                                    </div>
                                    <div class="col-sm-3 col-xs-6">
                                        <img class=""  src="<?=Product_ItemModel::qrcode($item['item_id'])?>" width="150" height="150">
                                    </div>
                                </div>

                                <dd class="goods-info-head-line">
                                    <ul class="clearfix">
                                        <li style="position: relative;">
                                            <span class="label"><?=__('运费')?>：</span>
                                            <span class="cont">
                                                <input type="text" style="width: 200px;" data-toggle="city-picker" data-level="city" name="district_info" id="district_info"  autocomplete="off" value="<?=@$data['product_freight_info']['district_info']?>"    data-item_id="<?=$item['item_id']?>" />
                                                </span>
                                            <span class="cont">&nbsp;&nbsp;<?=@$data['product_freight_info']['content']?></span>
                                        </li>

                                    </ul>
                                </dd>
                                <!--
                                
                                <dd class="goods-info-head-box clearfix" style="position: relative;">
                                    <ul class="clearfix">
                                            <li>
                                                <span class="label">颜色：</span>

                                                <span class="">发放大法</span>
                                            </li>
                                        <li>
                                            <span class="label">颜色：</span>
                                        </li>
                                        <li>
                                            <span class="label">评分：</span>
                                            <span class="product-star">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star-half-o"></i></span>
                                        </li>
                                        
                                    </ul>
                                </dd>
                                
                                <dd class="goods-info-address J_addressWrap address-wrap clearfix">
                                    <div class="user-default-address clearfix"
                                         id="J_userDefaultAddress">
                                        <div class="product-status active" id="J_productStatus"><span
                                                    class="init">正在加载...</span> <span
                                                    class="sale">有货</span> <span
                                                    class="over">该地区暂时无货</span> <span class="no">该地区暂不支持配送</span>
                                            <span class="pre">预购</span> <span class="time"></span></div>
                                        <div class="address-info" style="margin-left: 48px;"><span
                                                    class="item">上海</span><span
                                                    class="item">上海市</span><span class="item">松江区</span>
                                        </div>
                                        <i class="fa switch-choose-regions"
                                           id="J_switchChooseRegions"> </i></div>
                                </dd>-->

                                <script>
                                    //价格json
                                    var sys_item = {
                                        "mktprice": "13.00",
                                        "price": "6.80",
                                        "item_id": "<?=$item['item_id']?>"
                                    };
                                    sys_item['sys_attrprice'] = <?=encode_json($item['product_uniqid'])?>;

                                </script>

                                <!--
                                <dd class="goods-info-head-colors clearfix">
                                    <span class="style-name">颜色：金色</span>
                                    <div class="clearfix">
                                        <div class="colorli"><a href="//item.mi.com/1171900019.html" class="current"
                                                                title="金色" data-stat-id="fcf99824e7c8c76e"
                                                                onclick="_msq.push(['trackEvent', 'bdd6b6885ab0174a-fcf99824e7c8c76e', '//item.mi.com/1171900019.html', 'pcpid', '']);">
                                                <img class="square"
                                                     src="//i1.mifile.cn/a1/pms_1495177293.09577974!38x38.jpg"> </a>
                                        </div>
                                        <div class="colorli"><a href="//item.mi.com/1171900020.html" class="" title="锖色"
                                                                data-stat-id="4f01435d13554f2b"
                                                                onclick="_msq.push(['trackEvent', 'bdd6b6885ab0174a-4f01435d13554f2b', '//item.mi.com/1171900020.html', 'pcpid', '']);">
                                                <img class="square"
                                                     src="//i1.mifile.cn/a1/pms_1495177307.88195095!38x38.jpg"> </a>
                                        </div>
                                    </div>
                                </dd>
                                -->
                                <?php if ($item['product_spec']):?>
                                    <?php foreach ($item['product_spec'] as $index => $product_spec): ?>
                                        <dd class="goods-info-head-size clearfix attributes"  data-spec-id="<?= $product_spec['id'] ?>">
                                            <span class="label"><?= $product_spec['name'] ?>：</span>
                                            <ul class="clearfix">
                                                <?php foreach ($product_spec['item'] as $spec_item_row): ?>

                                                    <li class="<?= ($item['item_spec'][$index]['item']['id'] == $spec_item_row['id'] ? 'selected current' : '') ?>" data-spec-item-id="<?= $spec_item_row['id'] ?>" data-target="_blank">
                                                        <a href="javascript:void(0);" class="item goodsStyle " ><?= $spec_item_row['name'] ?> </a>
                                                    </li>
                                                <?php endforeach; ?>&nbsp;
                                            </ul>
                                        </dd>
                                    <?php endforeach; ?>
                                <?php endif; ?>

                                <!--
                                <dd class="goods-info-head-box clearfix" style="position: relative;">
                                    <ul class="clearfix">
                                        <li>
                                            <span class="label">颜色：</span>

                                            <span class="cont">发放大法</span>
                                        </li>
                                        <li>
                                            <span class="label">颜色：</span>
                                            <span class="cont">发放大法</span>
                                        </li>
                                        <li>
                                            <span class="label">评分：</span>
                                            <span class="cont product-star">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star-half-o"></i></span>
                                        </li>

                                    </ul>
                                </dd>
                                -->
                                <dd class="goods-info-head-line">
                                    <ul class="clearfix">
                                        <li>
                                            <span class="label pull-left"><?=__('数量')?>：</span>
                                            <span class="cont pull-left">
                                                
                                                <!-- Input spinner, just add class "spinner" to input-group and it will be activated -->
                                                <div class="input-group input-group-lg spinner col-sm-12" data-step="1" data-min="1" data-max="999" style="width: 150px;">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-gray btn-single" data-type="decrement">-</button>
                                                        </span>
                                                    <input type="text" class="form-control text-center no-left-border" value="1" id="cart_quantity" name="cart_quantity"  />
                                                    <span class="input-group-btn">
                                                            <button class="btn btn-gray btn-single" data-type="increment">+</button>
                                                        </span>
                                                </div>
                                            
                                            </span>

                                        </li>

                                    </ul>
                                </dd>


                                <dd class="goods-info-head-cart">
                                    <a  title="<?=($item['product_state_id']==StateCode::PRODUCT_STATE_NORMAL && $item['item_enable']==StateCode::PRODUCT_STATE_NORMAL ? '' : __('商品已经下架'))?>" data-toggle="tooltip" class="btn  <?=($item['product_state_id']==StateCode::PRODUCT_STATE_NORMAL && $item['item_enable']==StateCode::PRODUCT_STATE_NORMAL &&  $data['product_freight_info']['if_store'] ? 'btn-primary' : 'btn-default disable')?> goods-add-cart-btn item-add-cart" data-style="zoom-out" data-item_id="<?=$item['item_id']?>">
                                        <i class="fa fa-cart-plus"></i><?=__('加入购物车')?>
                                    </a>

                                    <a   title="<?=($item['product_state_id']==StateCode::PRODUCT_STATE_NORMAL && $item['item_enable']==StateCode::PRODUCT_STATE_NORMAL ? '' : __('商品已经下架'))?>" data-toggle="tooltip" class="btn goods-add-cart-btn item-buy-now <?=($item['product_state_id']==StateCode::PRODUCT_STATE_NORMAL && $item['item_enable']==StateCode::PRODUCT_STATE_NORMAL && $data['product_freight_info']['if_store'] ? 'btn-success' : 'btn-default disable')?>" data-style="zoom-in" data-item_id="<?=$item['item_id']?>">
                                        <i class="fa fa-cart-plus"></i><?=__('立即购买')?>
                                    </a>
                                    <!--
                                    <a data-isfavorite="false" class=" btn btn-gray  goods-collect-btn item-collect" data-style="zoom-out" data-item_id="<?=$item['item_id']?>">
                                        <i class="fa fa-heart"></i>喜欢
                                    </a>-->
                                </dd>

                                <!-- ajax 加载 -->
                                <!--
                                <dd class="goods-info-head-userfaq">
                                    <ul>
                                        <li class="J_scrollHref" data-href="#goodsComment"
                                            data-index="2"><i class="fa fa-commenting"></i> 评价<b>0</b></li>
                                        <li class="J_scrollHref mid" data-href="#goodsFaq"
                                            data-index="3"><i class="fa fa-question-circle"></i> 提问<b>0</b></li>
                                        <li class="J_scrollHref " data-href="#goodsComment"
                                            data-index="2"><i class="fa fa-thumbs-up"></i> 满意度<b>--</b></li>
                                    </ul>
                                </dd>
                                 -->
                            </dl>
                            </dt>
                            <dd class="goods-info-foot">
                                <a href="<?=url('Product', 'lists', null, sprintf('category_id=%d', $item['category_id']))?>">
                                    <span class="fa fa-plus-square"></span>
                                    <?=__('查看更多')?><?=$item['category_name']?></a>
                            </dd>
                        </dl>
                    </div>

                    <!--
                    <div id="track" class="col-xs-12 col-sm-12 col-md-2 goods-brower-box">
                        <h4 class="track-title text-center"><span>看了又看</span></h4>

                        <div class="category">
                            <ul class="product-list">
                                //ajax 加载
                                <?php if (@$data['browse_rows']):?>
                                    <?php foreach($data['browse_rows'] as $item):?>
                                        <li class="item" style="padding-top: 30px;">
                                            <div class="product-container">
                                                <div class="left-block">
                                                    <a href="<?=url('Product', 'detail', '', 'item_id='.$item['item_id'])?>">
                                                        <img class="img-responsive" alt="<?=__('商品图片')?>" src="<?=@$item['product_image'] ?>" />
                                                    </a>
                                                    <div class="quick-view">
                                                        <a title="Add to my wishlist" class="heart item" data-item_id="<?=$item['item_id']?>" href="#"></a>
                                                        <a title="Quick view" class="search fancybox.ajax" href="<?=url('Product', 'quick', '', 'item_id='.$item['item_id'])?>" data-type="ajax" data-src="<?=url('Product', 'quick', '', sprintf('item_id=%d&_pjax=1', $item['item_id']))?>"></a>
                                                    </div>
                                                    <div class="add-to-cart">
                                                        <a title="<?=__('加入购物车')?>" href="#add" data-item_id="<?=$item['item_id']?>"><?=__('加入购物车')?></a>
                                                    </div>
                                                </div>
                                                <div class="right-block">
                                                    <h5 class="product-name"><a href="<?=url('Product', 'detail', '', 'item_id='.$item['item_id'])?>"><?=@$item['product_item_name'] ?></a></h5>
                                                    <div class="content_price">
                                                        <span class="price product-price">¥<?=@$item['item_unit_price'] ?></span>
                                                    </div>
                                                    <div class="info-orther">
                                                        <p><?=__('商品号')?>: #<?=$item['item_id'] ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    <?php endforeach;?>
                                <?php else:?>
                                    <div class="text-center center_column col-xs-12 col-sm-9">
                                        <header class=" no-box">
                                            <i class="fa fa-warning"></i>
                                            <h3>暂无您的浏览记录</h3>
                                            <p>可以去看看哪些想要买的</p>
                                            <a href="<?=url()?>" class="btn">随便逛逛</a>
                                        </header>
                                    </div>
                                <?php endif;?>
                            </ul>
                        </div>
                    </div>
                    -->
                </div>

            </div>
        </div>

    </div>
    <!--<div class="full-screen-border"></div>-->

<?php $this->lazyJs('detail') ?>