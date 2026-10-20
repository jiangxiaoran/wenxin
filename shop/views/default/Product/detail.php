<?php
$item = $data['item_row'];
$store = $data['store_info'];
//var_dump($item);
?>
<link rel="stylesheet" type="text/css" href="<?=$this->css('detail')?>" />
<link rel="stylesheet" type="text/css" href="<?=$this->css('video-js.min')?>" />
<style>
    .cant-cart{
        background: #757575 !important;
        border: 1px solid #757575 !important;
    }
    .cant-buy{
        color: #757575 !important;
        background: #ffffff !important;
        border: 1px solid #757575 !important;
    }
    .best-sell li {
        border-bottom: 1px solid #eaeaea;
        padding: 10px 0;
        min-height: 74px;
    }
    .products-block-left a{
        display:block;
        width: 75px;
        height: 75px;
        overflow: hidden;
    }
    .goods-spec-item {
        position: relative;
        overflow: hidden;
    }
    .goods-spec-item p {
        position: absolute;
        bottom: -20px;
        color: #fff;
        background: rgba(0,0,0,.4);
        left: 0;
        right: 0;
        text-align: center;
        height: 20px;
        line-height: 20px;
    }
    .goods-spec-item:hover p {
        animation:up 500ms forwards;
    }
    @keyframes up {
        0% {
            bottom: -20px;
        }
        100% {
            bottom: 0px;
        }
    }
</style>

<style>
    .setepmain{display: flex;
        font-size: 11px;
        padding: 13px 0 0 10px;
    }
    .setepmain .left {
        color: #999;
        width: 130px;
    }
    .setepmain  .left .lebeitem {
        height: 34px;
        line-height: 34px;
    }
    .setepmain .item .lebeitem {
        height: 34px;
        font-size: 11px;
        width: 120px;
        line-height: 34px;
    }
    .setepmain   .item div:first-child {
        color: #FC4E48;
        font-size: 22px;
        line-height: 30px;
    }
    .setepmain .item div:first-child span {
        font-size: 14px;
    }
</style>
<script>
    var item_row = {
        // 商品ID
        item_id: "<?= $data['item_row']['item_id']?>",
        product_id: "<?= $data['item_row']['product_id']?>",
    };
</script>

<div class="p-detail">
    <div class="column-wrap clearfix">
        <div class="wrap">
            <div class="column fl clearfix">
                <div class="item first"><a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a></div>

                <?php if ($data['cat']):?>
                    <?php foreach ($data['cat'] as $cat_row):?>
                        <div class="item sep">&gt;</div>
                        <div class="item"><a class="home" href="<?=url('Product', 'lists', null, '', array('category_id'=>$cat_row['category_id']))?>" data-pjax="#page-container" title="<?=$cat_row['category_name']?>"><?=$cat_row['category_name']?></a></div>
                    <?php endforeach;?>
                <?php else:?>
                    <div class="item sep">&gt;</div>
                    <div class="item"><a href=""><?=__('全部商品')?></a></div>
                <?php endif;?>

                <div class="item sep">&gt;</div>
                <div class="item ellipsis"><a href="#"><?=mb_strimwidth($item['product_name'], 0, 60, '...', 'utf8')?></a></div>
            </div>
            <?php if(Base_ConfigModel::ifIm()):?>
            <div class="contact fr clearfix">
                <div class="Edropdown fr">
                    <div class="item">
                        <div class="name">联系卖家<i class="iconfont icon-arrow" style="font-size:16px;"></i></div>
                    </div>

                    <div class="contact-layer ">
                        <div class="content">
                            <div class="kefuBox">
                                <?php foreach ($data['kefu'] as $row):?>
                                <a type="button" class="dropdown-toggle im-collect J_imChat" style="margin-left: 10px;margin-bottom: 10px;display: inline-block" href="javascript:void(0)" data-user_id="<?=$row['user_id']?>"   data-user_avatar="<?=$row['user_avatar']?>"   data-user_nickname="<?=$row['user_account']?>" ><i class="fa fa-comment fa-fw"></i><?=$row['user_account']?></a>
                                <?php endforeach;?>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <?php endif;?>
            <div class="contact fr clearfix">
                <?php if($store['store_is_selfsupport'] == 1):?>
                    <div class="name">
                        <span class="u-zy">自营</span>
                    </div>
                <?php endif;?>
                <div class="Edropdown fr">
                    <div class="item">
                        <div class="name"><a href="<?=url('Store', 'get', null, sprintf('store_id=%d', $store['store_id']))?>" target="_blank" title="<?=$store['store_name']?>"><?=$store['store_name']?><i class="iconfont icon-arrow" style="font-size:16px;"></i></a></div>
                    </div>

                    <div class="contact-layer ">

                        <div class="content">
                            <div class="qrcode">
                                <img class="img-responsive center-block" alt="店铺LOGO" src="<?= $store['store_logo']?>" width="100" />
                            </div>
                            <div class="btns">
                                <a href="<?=url('Store', 'get', null, sprintf('store_id=%d', $store['store_id']))?>" target="_blank" title="<?=$store['store_name']?>" class="btn-def"><i class="iconfont icon-zhuye1"></i>&nbsp;&nbsp;<span>进店逛逛</span></a>
                                <span class="separator">|</span>
                                <?php

                                if($data['store_is_favorite']) {
                                    ?>
                                    <a href="javascript:void(0)" data-store_id="<?=$store['store_id']?>" class="store-collect  btn-def  favorite" style="margin-right:0px;" title="已关注"><i class="fa fa-heart fa-fw"></i>&nbsp;&nbsp;<span style="color: #666;">已关注</span></a>
                                    <?php
                                }
                                else
                                {
                                    ?>
                                    <a href="javascript:void(0)" data-store_id="<?=$store['store_id']?>" class="store-collect btn-def" style="margin-right:0px;" title="点击关注"><i class="iconfont icon-follow"></i>&nbsp;&nbsp;<span>关注店铺</span></a>
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="wrap">
        <div class="pro-info clearfix">
            <div class="pro-preview" style="position: relative;">
                <div class="show">
                    <img src='<?=img(@$item['item_image_row'][0], 420)?>' data-zoom-image="<?=img(@$item['item_image_row'][0], 800)?>"/>
                    <div class="mask"></div>
                    <?php if( $item['item_id'] == 270 ) {?>
                        <div class="3D-model" style="position: absolute;top: 0;bottom: 0;left: 0;right: 0">
                            <a class="3D-model-contain" href="http://elux.xuanke3d.com/apps/elux/?name=EOB5410BOX" style="display: block;width: 40px;height: 40px;padding: 20px;background-color: #fff;border-radius: 50%;margin: 180px auto;opacity: .9">
                                <img src="<?=$this->img('3Dmodel.png')?>" style="width:100%;height: 100%;margin-top: -5px">
                                <p>3D展示</p>
                            </a>
                        </div>
                    <?php } ?>
                </div>

                <?php if( $item['product_video'] ) {?>
                    <a href="javascript:;" class="video-icon"></a>
                <?php } ?>


                <div class="smallshow">
                    <p class="prev prevnone"></p>
                    <div class="middle_box">
                        <ul class="middle">
                            <?php foreach ($item['item_image_row'] as $k=>$item_image):?>
                                <li>
                                    <img src="<?=img($item_image, 800)?>"/>
                                </li>
                            <?php  endforeach;?>
                        </ul>
                    </div>
                    <p class="next <?php if($k<=4):?>nextnone<?php endif; ?>"></p>
                </div>

                <div class="bigshow">
                    <div class="bigitem">
                        <img src='<?=img(@$item['item_image_row'][0], 800)?>' data-zoom-image="<?=img(@$item['item_image_row'][0], 800)?>"/>
                    </div>
                </div>

                <div class="product-collect">
                    <i class="<?php if( $data['is_favorite']) :?> collected <?php else :?> collect <?php endif;?>" data-favorites_item_id="<?=$data['favorites_item_id']?>"></i>
                    <?php if($item['analytics_row']['product_favorite_num']): ?>
                        <span style="line-height: 25px">收藏人气(<em class="collect_num"><?=$item['analytics_row']['product_favorite_num']?></em>)</span>

                    <?php else: ?>
                        <span style="line-height: 25px">收藏人气(<em class="collect_num">0</em>)</span>

                    <?php endif; ?>
                </div>

                <div class="mt10 hidden-xs hidden-sm">
                    <dd class="goods-info-foot">
                        <!--                        <a href="javascript:void(0)" class="share_btn">-->
                        <!--                            <span class="fa fa-share-alt-square"></span> 分享-->
                        <!--                        </a>-->
                        <!--                        <a class="ml10 hide" href="#"><span class="fa fa-plus-square"></span></a>-->
                        <!--                        <div class="bshare-custom icon-medium" style="clear:both;padding-top: 10px;background-color: red;height: 500px;">-->
                        <!--                            <div class="bsPromo bsPromo2"></div>-->
                        <!--                            <div class="bsPromo bsPromo2"></div>-->
                        <!--                            <a title="分享到微信" class="bshare-weixin" href="javascript:void(0);">分享到微信</a>-->
                        <!--                            <a title="分享到QQ空间" class="bshare-qzone">分享到QQ空间</a>-->
                        <!--                            <a title="分享到新浪微博" class="bshare-sinaminiblog">分享到新浪微博</a>-->
                        <!--                            <a title="分享到人人网" class="bshare-renren">分享到人人网</a>-->
                        <!--                            <a title="分享到豆瓣" class="bshare-douban" href="javascript:void(0);">分享到豆瓣</a>-->
                        <!--                            <a title="分享到朋友网" class="bshare-qqxiaoyou" href="javascript:void(0);">分享到朋友网</a>-->
                        <!--                            <a title="分享到淘江湖" class="bshare-taojianghu" href="javascript:void(0);">分享到淘江湖</a>-->
                        <!--                            <a title="分享到电子邮件" class="bshare-email" href="javascript:void(0);">分享到电子邮件</a>-->
                        <!--                        </div>-->
                    </dd>
                </div>

            </div>

            <?php if( $item['product_video'] ) {?>
                <div class="pro-video">
                    <video class="video-js vjs-big-play-centered" width="430" height="430" controls preload="auto"  data-setup="{}" >
                        <source src="<?=$item['product_video']?>" type="video/mp4">
                        <source src="<?=$item['product_video']?>" type="video/webm">
                        <source src="<?=$item['product_video']?>" type="video/ogg">
                    </video>
                </div>
            <?php } ?>


            <div class="pro-detail">
                <div class="pro-name"><?= $item['product_item_name'] ?></div>
                <div class="tips"><?= $item['product_tips'] ?></div>
                <div class="protimes" id="actpretime" pretime="<?=$item['activity_pretime_start'] ? $item['activity_pretime_start'] :0;?>" ></div>

                <?php if($item['activity_type_id']):?>

                    <div class="pro-activity">
                        <div class="pro-activity-name">
                            <?php if (isset($item['activity_type_id']) && $item['activity_type_id']): ?>
                                <?php
                                switch ($item['activity_type_id'])
                                {
                                    case StateCode::ACTIVITY_TYPE_GIFT:$class = 'gift';break;
                                    case StateCode::ACTIVITY_TYPE_BARGAIN:$class = 'bargain';break;
                                    case StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT:$class = 'limited_discount';break;
                                    case StateCode::ACTIVITY_TYPE_REDUCTION:$class = 'reduction';break;
                                    case StateCode::ACTIVITY_TYPE_GROUPBOOKING:$class = 'group';break;
                                    default:$class = 'other';break;
                                }
                                ?>
                                <strong><?=$item['activity_type_name']?></strong>
                            <?php endif; ?>
                        </div>
                        <div class="pro-activity-time">
                            <!--                        <p class="one"></p>-->
                            <p class="time"  data-id="<?=$item['activity_item_row']['item_id'];?>" data-end="<?=$item['activity_item_row']['activity_item_endtime'];?>" data-start="<?=$item['activity_item_row']['activity_item_starttime']?>" >
                                <span class="day">0</span><strong> 天</strong>
                                <span class="hour">00</span><strong> 时</strong>
                                <span class="mini">00</span><strong> 分</strong>
                                <span class="sec">00</span><strong> 秒</strong>
                            </p>

                            <p class="buy_cart"></p>

                            <!--                        </div>-->
                        </div>
                    </div>
                <?php endif; ?>


                <div class="pro-price-wrap">
                    <?php  if($item["stepsalepricelist"]): ?>
                    <div class="setepmain">
                        <div class="left">
                            <div class="lebeitem">价格</div>
                            <div class="lebeitem">起订量</div>
                        </div>
                        <?php  foreach ($item["stepsalepricelist"] as $k=>$v): ?>
                        <div class="item">
                            <div class="lebeitem"><span>¥</span><?=$v["product_sales_price"];?></div>
                            <div  class="lebeitem" ><?=$v["labels"];?></div>
                        </div>
                        <?php endforeach; ?>


                    </div>
                    <?php endif; ?>

                    <?php  if(!$item["stepsalepricelist"]): ?>
                    <div class="price-info">
                        <span class="dt">价格</span>

                        <span class="price"><em>￥</em>
                            <?php if( isset($item['activity_type_id']) && $item['activity_type_id'] && ($item['activity_type_id'] == StateCode::ACTIVITY_TYPE_GROUPBOOKING || $item['activity_type_id'] == StateCode::ACTIVITY_TYPE_CUTPRICE)) : ?>
                                <?=$item['item_unit_price']?>
                            <?php else: ?>
                                <?=(isset($item['item_sale_price'] ) ? $item['item_sale_price'] : $item['item_unit_price'])?>
                            <?php endif;?>

                            <?php
                            if($item['product_unit_points'])
                            {
                                echo " + ".$item['product_unit_points']."<font size='12'>积分</font>";
                            }
                            ?>

                        </span>
                    </div>
                    <div class="market">
                        <span class="dt">市场价</span>
                        <span><del>￥<?=(isset($item['item_market_price']) && floatval($item['item_market_price']) ? $item['item_market_price'] : $item['item_unit_price'])?></del></span>
                    </div>

                    <?php endif; ?>




                    <?php  if($item['product_tags']):?>
                        <div class="market">
                            <span class="dt">商品标签</span>
                            <?php foreach ($item['product_tags'] as  $tags):   ?>
                                <span style="color: red;" ><?=$tags?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php  endif ;?>
                    <?php if($item['activity_type_id']):?>
                        <div class="activity">
                            <span class="dt">促销</span>
                            <?php if (isset($item['activity_type_id']) && $item['activity_type_id']): ?>
                                <?php
                                switch ($item['activity_type_id'])
                                {
                                    case StateCode::ACTIVITY_TYPE_GIFT:$class = 'gift';break;
                                    case StateCode::ACTIVITY_TYPE_BARGAIN:$class = 'bargain';break;
                                    case StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT:$class = 'limited_discount';break;
                                    case StateCode::ACTIVITY_TYPE_REDUCTION:$class = 'reduction';break;
                                    case StateCode::ACTIVITY_TYPE_GROUPBOOKING:$class = 'group';break;
                                    default:$class = 'other';break;
                                }
                                ?>
                                <div class="activity-con">
                                    <span class="activity-name <?= $class ?>"><?=$item['activity_type_name']?></span>
                                    <span class="activity-expire">截止时间<?=$item['activity_item_row']['activity_item_endtime']?></span>
                                    <?php if($item['activity_type_id'] == 1102 || $item['activity_type_id'] == 1107): ?>
                                        <span class="activity-look">查看 <i class="iconfont icon-jiantou-down"></i></span>
                                    <?php endif;?>

                                    <div class="activity-rule hidden">
                                        <ul class="activity-rule-con">
                                            <?php
                                            $activity_rule = $item['activity_item_row']['activity_rule']['rule'];
                                            $activity_item_rows = $item['activity_item_row']['activity_rule']['item_rows'];
                                            ?>
                                            <?php foreach($activity_rule as $ak=>$av): ?>
                                                <?php if($item['activity_type_id'] == 1102): ?>
                                                    <li class="item clearfix" data-index="0">
                                                        <p><i class="iconfont icon-dian2"></i> 满<em><?=$av['total'] ?></em>元，送任意1件赠品（赠完即止）</p>
                                                        <ul class="gflist">
                                                            <?php foreach($av['item'] as $activity_items): ?>
                                                                <li class="">
                                                                    <a class="gf-item" target="_blank" href="<?=url('Product', 'detail', '', 'item_id='.$activity_item_rows[$activity_items]['item_id'])?>" alt="<?=$activity_item_rows[$activity_items]['product_name']?>" title="<?=$activity_item_rows[$activity_items]['product_name']?>">
                                                                        <img class="gf-pic" src="<?=$activity_item_rows[$activity_items]['product_image']?>" alt="<?=$activity_item_rows[$activity_items]['product_name']?>" title="<?=$activity_item_rows[$activity_items]['product_name']?>" />
                                                                    </a>
                                                                </li>
                                                                </li>
                                                            <?php endforeach; ?>
                                                        </ul>
                                                    </li>
                                                <?php endif; ?>

                                                <?php if($item['activity_type_id'] == 1107): ?>
                                                    <li class="item clearfix" data-index="0">
                                                        <p><i class="iconfont icon-dian2"></i> 满<em><?=$av['total'] ?></em>元，减<?=$av['max_num']?> 元</p>
                                                    </li>
                                                <?php endif; ?>

                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <?php
                if(@$data['item_row']['province'] && @$data['item_row']['city'])
                {
                    ?>


                    <div class="pro-deliver">
                        <span class="dt">发货地</span>
                        <span id="district_box" style="position: relative;display:inline-block;">
                        <span class="cont" style="display:inline-block;" id="product_freight_info">&nbsp;&nbsp;<?=@$data['item_row']['province']?> <?=@$data['item_row']['city']?> <?=@$data['item_row']['area']?></span>
                    </span>
                    </div>

                    <?php
                }
                ?>

                <div class="pro-deliver">
                    <span class="dt">配送至</span>
                    <span id="district_box" style="position: relative;display:inline-block;">
                        <span class="cont" style="display:inline-block;">
							<input type="text" style="min-width:200px;height:35px;line-height:35px;" data-toggle="city-picker" data-level="city"  name="district_info" id="district_info"  autocomplete="off" value="<?=@$data['product_freight_info']['district_info']?>"   data-item_id="<?=$item['item_id']?>" />
						</span>
                        <!--                        --><?php //echo "<pre>";print_r($data); ?>
                        <span class="cont" style="display:inline-block;line-height:35px;margin-left:15px;" id="product_freight_info">&nbsp;&nbsp;<?=@$data['product_freight_info']['content']?></span>
                    </span>
                </div>
                <div class="under-line"></div>

                <script>
                    //价格json
                    var sys_item = {
                        "mktprice": "13.00",
                        "price": "6.80",
                        "item_id": "<?=$item['item_id']?>"
                    };
                    sys_item['sys_attrprice'] = <?=encode_json($item['product_uniqid'])?>;

                </script>
                <div class="pro-spec clearfix goods-info-box">
                    <?php if ($item['product_spec']):?>
                        <?php foreach ($item['product_spec'] as $index => $product_spec): ?>
                            <div class="spec-item clearfix attributes"  data-spec-id="<?= $product_spec['id'] ?>">
                                <span class="dt"><?= $product_spec['name'] ?></span>
                                <ul class="spec-list clearfix">

                                    <?php foreach ($product_spec['item'] as $spec_item_row): ?>
                                        <li class="item <?=eq(isset($item['product_spec_image_row'][$spec_item_row['id']]), true, 'colorli')?> <?= ($item['item_spec'][$index]['item']['id'] == $spec_item_row['id'] ? 'selected current' : '') ?>" data-spec-item-id="<?= $spec_item_row['id'] ?>">
                                            <a href="javascript:void(0);" class="goodsStyle goods-spec-item">
                                                <?php if (isset($item['product_spec_image_row'][$spec_item_row['id']])):?>
                                                    <img class="square"  alt="<?= $spec_item_row['name'] ?>" src="<?=img($item['product_spec_image_row'][$spec_item_row['id']], 48)?>">
                                                    <p><?= $spec_item_row['name'] ?></p>
                                                <?php else:?>
                                                    <?= $spec_item_row['name'] ?>
                                                <?php endif;?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>&nbsp;
                                </ul>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="pro-num">
                    <span class="dt">数量</span>
                    <span class="input-group spinner edit_amount" data-step="1" data-min="1" data-max="<?=$item['item_quantity']?>">
                        <input type="text" class="form-control amount-text" value="1" id="cart_quantity" name="cart_quantity"  />
                        <?php if(isset($item['activity_item_row']) && $item['activity_type_id'] == 1123 && $item['activity_item_row']['activity_rule']['group_buy_limit']>0) {?>
                            <input type="hidden" id="group_buy_limit" value="<?= $item['activity_item_row']['activity_rule']['group_buy_limit']?>">
                        <?php } ?>
                           <input type="hidden" id="have_buy_num" value="<?= $data['already_buy_num']?>">
                           <?php if($item['product_buy_limit']) { ?>
                               <input type="hidden" id="product_buy_limit" value="<?= $item['product_buy_limit']?>">
                           <?php } ?>
                           
						<span class="amount-btn">
							<span class="btn-increase" data-type="increment"><i class="iconfont icon-jiantou-up"></i></span>
							<span class="btn-decrease" data-type="decrement"><i class="iconfont icon-jiantou-down"></i></span>
						</span>
					</span>
                </div>

                <div class="pro-action">
                    <div class="buy-btn action-btn"   >
                        <a data-target="_blank"   title="<?=($item['product_state_id']==StateCode::PRODUCT_STATE_NORMAL && $item['product_verify_id']==StateCode::PRODUCT_VERIFY_PASSED && $item['item_enable']==StateCode::PRODUCT_STATE_NORMAL ? '' : '商品已经下架')?>" data-toggle="tooltip" class=" goods-add-cart-btn item-buy-now <?=($item['product_state_id']==StateCode::PRODUCT_STATE_NORMAL && $item['product_verify_id']==StateCode::PRODUCT_VERIFY_PASSED && $item['item_enable']==StateCode::PRODUCT_STATE_NORMAL && $data['product_freight_info']['if_store'] ? 'btn-buy' : 'btn-default disable cant-buy')?>" data-style="" data-item_id="<?=$item['item_id']?>">

                            <?php  if($item['buynow'] == 1002):  ?>
                                <?=$item['buynowname']?>
                            <?php  else: ?>
                                立即购买
                            <?php endif;?>
                        </a>
                    </div>
                    <div class="cart-btn action-btn">
                        <?php if (StateCode::PRODUCT_KIND_ENTITY == $item['kind_id']): ?>
                            <a  title="<?=($item['product_state_id']==StateCode::PRODUCT_STATE_NORMAL && $item['product_verify_id']==StateCode::PRODUCT_VERIFY_PASSED && $item['item_enable']==StateCode::PRODUCT_STATE_NORMAL ? '' : '商品已经下架')?>" data-toggle="tooltip" class="<?=($item['product_state_id']==StateCode::PRODUCT_STATE_NORMAL && $item['product_verify_id']==StateCode::PRODUCT_VERIFY_PASSED && $item['item_enable']==StateCode::PRODUCT_STATE_NORMAL &&  $data['product_freight_info']['if_store'] ? 'btn-cart' : 'btn-default disable cant-cart')?> goods-add-cart-btn item-add-cart" data-style="" data-item_id="<?=$item['item_id']?>">
                                <i class="iconfont icon-gouwuchekong"></i> 加入购物车
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="wrap clearfix" style="margin-bottom:60px;">
        <div class="aside">
            <div class="shop">
                <div class="mt pro-fixed">
                    <h3><a href="<?=url('Store', 'get', null, sprintf('store_id=%d', $store['store_id']))?>" target="_blank" title="<?=$store['store_name']?>"><?=$store['store_name']?></a></h3>
                </div>
                <div class="mc">
                    <div class="shop-score">
                        <a class="score-infor clearfix">
                            <div class="score-sum" style="margin-top: 4px;" >
                                <img src="<?=$store['store_logo']?>" alt="">
                                <!--                                <span class="number up">--><?//=$store['store_evaluation_rate']?><!--</span>-->
                            </div>
                            <div class="score-parts">
                                <div class="score-part">
                                    <span class="score-desc">商品评价</span>
                                    <span class="score-detail"><em title="<?=$store['store_desccredit']?>分" class="number"><?=$store['store_desccredit']?></em></span>
                                    <span class="score-trend"><i class="iconfont icon-arrow-up"></i></span>
                                </div>
                                <div class="score-part">
                                    <span class="score-desc">服务态度</span>
                                    <span class="score-detail"><em title="<?=$store['store_servicecredit']?>分" class="number"><?=$store['store_servicecredit']?></em></span>
                                    <span class="score-trend"><i class="iconfont icon-arrow-up"></i></span>
                                </div>
                                <div class="score-part">
                                    <span class="score-desc">物流速度</span>
                                    <span class="score-detail"><em title="<?=$store['store_deliverycredit']?>分" class="number"><?=$store['store_deliverycredit']?></em></span>
                                    <span class="score-trend"><i class="iconfont icon-arrow-up"></i></span>
                                </div>
                            </div>
                        </a>

                        <div class="btns">
                            <a href="<?=url('Store', 'get', null, sprintf('store_id=%d', $store['store_id']))?>" target="_blank" title="<?=$store['store_name']?>" target="_blank" class="btn-def">
                                <i class="iconfont icon-zhuye1"></i>&nbsp;
                                <span>进店逛逛</span>
                            </a>

                            <style type="text/css">
                                .btn-def  .fa-fw{display:none ;}
                                .btn-def .fa-star-o{display:none ;}
                                .favorite .fa-fw{ display:inline-block !important; }
                                .favorite .icon-follow{ display:none !important; }


                            </style>

                            <?php if($data['store_is_favorite']):?>
                                <a href="javascript:void(0)" data-store_id="<?=$store['store_id']?>" class="btn-def follow-shop  store-collect favorite"  title="已关注">
                                    <i class="fa fa-heart fa-fw"></i><span>已关注</span>
                                </a>
                            <?php else: ?>

                                <a href="javascript:void(0)" data-store_id="<?=$store['store_id']?>" class="btn-def follow-shop  store-collect">
                                    <i class="iconfont icon-follow"></i> <i class="fa fa-heart fa-fw" style="display:none;"></i>
                                    <span>关注店铺</span>
                                </a>

                            <?php endif; ?>









                        </div>
                    </div>
                </div>
            </div>

            <div class="shop-goods-list">
                <div class="mt">
                    <h3>热卖商品</h3>
                </div>
                <div class="goods-list-wrap" id="store_product_popular"  data-store_id="<?=$store['store_id']?>"></div>
            </div>
        </div>
        <div class="goods-info">
            <div class="tab-main pro-fixed" id="tab-main">
                <ul>
                    <li class="item current">商品详情</li>
                    <li class="item" data-type="comment">商品评价（<?= @$data['product_analytics']['product_evaluation_num']?$data['product_analytics']['product_evaluation_num']:0 ?>）</li>
                    <li class="item" data-type="consultation">商品咨询</li>
                    <li class="item" data-type="store-description">商家介绍</li>
                    <li class="buy-phone has-sub">
                        手机购买<i class="iconfont icon-qrcode"></i><i class="iconfont icon-arrow"></i>
                        <div class="down-con">
                            <img src="<?=Product_ItemModel::qrcode($item['item_id'])?>" width="140" height="140">
                        </div>
                    </li>
                </ul>
            </div>
            <div class="tab-con">
                <div class="tab-item detail">
                    <?=$item['product_detail']?>
                </div>

                <!--- S-商品评价 --->
                <div class="tab-item hidden">
                    <div class="comment" id="goodsCommentList"></div>
                    <div class="comment-footer" id="commentPages"></div>
                </div>
                <!--- E-商品评价 --->

                <!--- S-商品咨询 --->
                <div class="tab-item hidden">
                    <div class="consultation">
                        <div class="question-input clearfix">
                            <input type="text" placeholder="输入你的提问" class='input-block J_inputQuestion' data-can-search='true' data-pageSize ='6'/>
                            <div class="question-btn btn-xs J_btnQuestion" >提问</div>
                        </div>
                        <div class="consultation-list" id="J_goodsQuestionBlock"></div>
                    </div>
                </div>
                <!--- E-商品咨询 --->

                <!--- S-商家详情-->
                <div class="tab-item detail hidden">
                    <div class="store-description">
                        <div class="" id="">

                            <?=($store['store_description'])?>

                        </div>
                    </div>
                </div>
                <!--- E-商家详情 --->

            </div>
        </div>
    </div>
    <div class="pro-fixed-div hidden"></div>
</div>
<?php $this->lazyJs('index1') ?>
<script type='text/template' id='suc-tmpl'>
    <div class="comment-item">
        <div class="user-column">
            <div class="user-info">
                <img src="{{=it.user_avatar}}" width="25" alt="{{=it.user_name}}"> {{=it.user_name.substring(0,1)}}***{{=it.user_name.substring(3,100)}}
            </div>
            <div class="user-level"><span style="color: rgb(136, 136, 136);"></span></div>
        </div>
        <div class="comment-column">
            <div class="comment-star star{{=it.comment_scores}}"></div>
            <p class="comment-con">{{=it.comment_content}}</p>
            {{?it.comment_images.length> 0}}
            <div class="pic-list">
                {{~it.comment_images:img:imindex}}
                <a class="J-thumb-img" href="{{=img}}" target="_blank" data-fancybox="group-{{=it.index}}"><img src="{{=image_thumb(img, 48, 48)}}" alt="晒单图片" /></a>
                {{~}}
            </div>
            {{?}}
            <div class="comment-message clearfix">
                <div class="order-info">
                    <span>{{=it.item_name}}</span>
                    <span></span>
                    <span>{{=it.comment_time}}</span>
                </div>
                <div class="comment-op">
                    <a href="javascript:void(0);" data-commentid="{{=it.comment_id}}" class="J_hasHelp {{=it.helpful}}"><i class="iconfont icon-dianzan1"></i> <i class="comment_helpful">{{=it.comment_helpful}}</i></a>
                    <a href="javascript:void(0);" class="answer-input"><i class="iconfont icon-liuyan"></i></a>
                </div>
            </div>
            <div class="comment-answer-input hidden clearfix">
                <a href="javascript:void(0);" class="answer-btn J_commentAnswerBtn" data-commentid="{{=it.comment_id}}">回复</a>
                <input type="text" placeholder="回复楼主" class="J_commentAnswerInput">
            </div>

            {{?it.comment_reply.length> 0}}
            {{~it.comment_reply:reply:reindex}}
            <div class="reply-con">

                {{?it.comment_reply[reindex].comment_reply_isadmin== 1}}
                <div class="reply shop">
                    <p>{{=it.store_name}} 回复：</p>
                    <p>{{=reply.comment_reply_content}}</p>
                </div>
                {{??}}
                <div class="reply">
                    <p>{{=reply.user_name}} 回复：</p>
                    <p>{{=reply.comment_reply_content}}</p>
                </div>
                {{?}}
                <div class="reply-time"> {{=reply.comment_reply_time}}</div>
            </div>
            {{~}}
            {{?}}

        </div>
    </div>
</script>

<script id='question-tmpl' type='text/template'>
    {{~it:faq:index}}
    <div class="consultation-item" data-id='{{=faq.ask_id}}'>
        <div class="ask">
            <i class="icon-ask">问</i>
            <div class="item-con"><p>{{=faq.ask_question}} <em class="hand-block J_questionLike {{? faq.helpful}}current{{?}}" data-id={{=faq.ask_id}}><i class="iconfont icon-dianzan1"></i> <b class="hand-number">{{=faq.ask_helpful}}</b></em></p><span>{{=faq.user_nickname}} &nbsp;&nbsp; {{=faq.ask_time }}</span></div>
        </div>

        <div class="answer">
            <i class="icon-answer">答</i>
            <div class="item-con">
                <ul class="answer-list">
                    <li class="">
                        <p>{{=faq.ask_answer}}</p>
                        <span class="item-info">{{=faq.ask_answer_time}}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    {{~}}
</script>
<!--商品提问-->

<?php $this->lazyJs('zoomImg') ?>
<?php $this->lazyJs('detail') ?>
<?php $this->lazyJs('plugins/video/video.min',true) ?>
<script type="text/javascript">
    // window.onload = loadScript(SiteUrl + "/index.php?ctl=Index&met=goodsViews");//
</script>
<!-- <script type="text/javascript" charset="utf-8" src="//static.bshare.cn/b/buttonLite.js#style=-1&amp;uuid=&amp;pophcol=2&amp;lang=zh"></script>
<script type="text/javascript" charset="utf-8" src="//static.bshare.cn/b/bshareC0.js"></script> -->