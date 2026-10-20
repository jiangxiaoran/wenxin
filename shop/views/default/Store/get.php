<link rel="stylesheet" type="text/css" href="<?=$this->css('store')?>" />
<link rel="stylesheet" type="text/css" href="<?=$this->css('voucher')?>" />
<style>
    .fa-fw{ display:none;}
    .fa-star-o{display:none;}
    .favorite .fa-fw{ display:block !important;}
    .store-collect{display: flex;}
</style>
<?php
//todo筛选链接调整
function cal_url($assist_id, $assist_item_id)
{
    $query_row = $_GET;

    unset($query_row['ctl']);
    unset($query_row['met']);
    unset($query_row['typ']);
    unset($query_row['_pjax']);
    $query_row['assist'][$assist_id] = $assist_item_id;


    return url('Store', 'get', null, '', $query_row);
}

function cal_remove_url($assist_id)
{
    $query_row = $_GET;

    unset($query_row['ctl']);
    unset($query_row['met']);
    unset($query_row['typ']);
    unset($query_row['_pjax']);

    unset($query_row['assist'][$assist_id]);



    return url('Store', 'get', null, '', $query_row);
}

function srot_url($sidx, $sord)
{
    $query_row = $_GET;

    unset($query_row['ctl']);
    unset($query_row['met']);
    unset($query_row['typ']);
    unset($query_row['_pjax']);

    unset($query_row['product_unit_price']);
    unset($query_row['product_evaluation_num']);
    unset($query_row['product_add_time']);
    unset($query_row['product_sale_num']);
    unset($query_row['product_favorite_num']);


    $query_row['sidx'] = $sidx;
    $query_row['sord'] = $sord;

    return url('Store', 'get', null, '', $query_row);
}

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


    return url('Store', 'get', null, '', $query_row);
}

$store_id = $data['base']['store_id'];


function tree2html($tree, $root=false, $store_id)
{
    echo $root ? '<ul class="tree-menu">' : '<ul>';

    foreach ($tree as $k=>$leaf)
    {
        echo '<li class="">';
        if (!empty($leaf['sub']))
        {
            echo '<span></span>';
        }
        else
        {
            echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
        }

        $url = url("Store", 'get', null, sprintf('store_id=%d&store_category_ids=%d', $store_id, $leaf['store_product_cat_id']));
        //$url = url("Product", 'lists', null, sprintf('store_id=%d&store_category_ids=%d', $leaf['store_product_cat_id'], $store_id));

        echo sprintf('<a href="%s" >%s</a>', $url, $leaf['store_product_cat_name']);

        if (!empty($leaf['sub']))
        {
            tree2html($leaf['sub'], true, $store_id);
        }

        echo '</li>';
    }

    echo '</ul>';
}

?>
<style>
    .product-list li .left-block img {
        transition: all .5s;
        webkit-transform: scale(1, 1);
        -moz-transform: scale(1, 1);
        -o-transform: scale(1, 1);
        transform: scale(1, 1);
        margin: 0 auto;
        height: 245px;
    }
</style>

<div class="store-index">
<!--        --><?php //echo "<pre>"; print_r($data); ?>

    <?php if (isset($data['base']['store_slide']) && $data['base']['store_slide']): ?>

        <div class="home-slider">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">

                        <div class="homeslider">
                            <div class="content-slide">
                                <ul id="contenhomeslider">

                                    <?php foreach (@$data['base']['store_slide'] as $i=>$row):?>
                                        <?php if($row['img']!=""): ?>
                                            <li data-background="#ffcc33" class="<?=neq($i, 0, 'hide')?>"><a href="<?=empty($row['url'])?'#':$row['url']?>"><img alt="Funky roots" src="<?=img($row['img'], 1190, 400)?>" width="1190"  class="img-responsive"  /></a></li>
                                        <?php endif; ?>
                                    <?php endforeach;?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif;?>

    <div class="content pd20">
        <div class="container  hide"  id="J_voucherList">

            <!-- Center colunm-->
            <div class="center_column"   v-if="items.length>0">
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
                    <ul class="row product-list list" id="voucher-list">
                        <li class="col-xs-12 col-sm-4 col-md-4 product-item"  v-for="voucher in items" :data-store_id="store_id" style="margin-bottom: 10px;">
                            <div class="product-container">
                                <div class="left-block figure-img" style="width: 45%; padding: 10px;">
                                    <p class="store-classify" style="text-align: center;margin: 10px 0;" v-text="voucher.activity_name"></p>
                                    <img style="max-height:200px" class="img-responsive" :src="voucher.activity_rule.voucher_image"/>
                                </div>
                                <div class="right-block" style="width: 55%;margin-top: 0px;position: relative;">
                                    <div class="info-orther point-voucher">
                                        <dl class="value">
                                            <dt>&yen;<em v-text="voucher.activity_rule.voucher_price"></em></dt>
                                            <dd class="time">购物满 {{voucher.activity_rule.requirement.buy.subtotal}}元可用</dd>
                                            <dd class="time">有效期至 {{voucher.activity_endtime}}</dd>
                                        </dl>

                                        <div class="point">
                                            <p class="required"><em v-if="voucher.activity_type==<?=StateCode::GET_VOUCHER_BY_POINT?>" v-text="'需 ' + voucher.activity_rule.requirement.points.needed + ' 积分'"></em></p>
                                            <p><em v-text="'' + (voucher.activity_rule.voucher_quantity_use ? voucher.activity_rule.voucher_quantity_use : 0 )+ ' 人已兑换'"></em></p>
                                        </div>

                                        <div :data-activity_id='voucher.activity_id' v-if="voucher.if_gain==1" v-text="voucher.if_gain==1 ? '立即领取':''" class="btn btn-primary btn-xs J_getVoucher" style="right: 10px;bottom:10px;"></div>
                                        <div :data-activity_id='voucher.activity_id' v-if="voucher.if_gain==2" v-text="voucher.if_gain==2 ? '已经领取':''"  class="btn btn-primary btn-xs J_getVoucher disabled" style=" right: 10px;bottom:10px;"></div>
                                        <div :data-activity_id='voucher.activity_id' v-if="voucher.if_gain==3" v-text="voucher.if_gain==3 ? '发放完毕':''" class="btn btn-primary btn-xs J_getVoucher disabled" style=" right: 10px;bottom:10px;"><div>
                                    
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                    <!-- ./PRODUCT LIST -->
                </div>
                <!-- ./view-product-list-->
            </div>
        </div>
        <!-- ./ Center colunm -->
    </div>
</div>
<div class="store-coupon-list hide"  id="J_voucherList1">
    <div class="coupon-list row" v-if="items.length>0">
        <ul class="col-md-12">
            <li class="inline" v-for="voucher in items" :data-store_id="store_id">
                <div class="swiper-slide">
                    <a href="javascropt:void(0)" rel="525">
                        <div class="coupon-detail">
                            <div class="left-box">
                                <div class="con">
                                    <div class="top">
                                        <p class="price" v-text="voucher.activity_rule.voucher_price"></p>
                                        <div class="right">
                                            <p>RMB</p>

                                            <span>优惠券</span>

                                        </div>
                                    </div>
                                    <div class="bottom">
                                        <p class="detail" v-if="voucher.activity_type==<?=StateCode::GET_VOUCHER_FREE?>">满<span v-text="voucher.activity_rule.requirement.buy.subtotal"></span>即可使用</p>
                                        <p class="detail" v-if="voucher.activity_type==<?=StateCode::GET_VOUCHER_BY_POINT?>">满<span v-text="voucher.activity_rule.requirement.buy.subtotal"></span>即可使用</p>
                                        <p class="detail" v-if="voucher.activity_type==<?=StateCode::GET_VOUCHER_BY_POINT?>" v-text="'领取需要' + voucher.activity_rule.requirement.points.needed + '积分'"></p>
                                    </div>

                                </div>
                            </div>
                            <div class="right-box">
                                <div class="con">
                                    <p class="J_getVoucher" :data-endtime="voucher.activity_endtime" :data-starttime="voucher.activity_starttime" :data-activity_id="voucher.activity_id" :data-store_id="voucher.store_id">抢先领取</p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </li>
        </ul>
    </div>
</div>

<!-- 分类及全部宝贝 -->
<div class="" style="background-color: #fff;margin-top: 30px;">
    <div class="container">
        <div class="row ">
            <!-- Left colunm -->
            <div class="column col-xs-12 col-sm-3" id="left_column">
                <!-- block category -->
                <div class="block left-module">
                    <p class="title_block"><?=__('店内分类')?></p>
                    <div class="block_content">
                        <!-- layered -->
                        <div class="layered layered-category" id="store_category" data-store_id="<?=$data['base']['store_id']?>">
                            <div class="layered-content">

                            </div>
                        </div>
                        <!-- ./layered -->
                    </div>
                </div>
                <!-- ./block category  -->
                <!-- block best sellers -->
                <div class="block left-module">
                    <p class="title_block"><?=__('店铺热销')?></p>
                    <div class="block_content" id="store_product_popular"  data-store_id="<?=$data['base']['store_id']?>">
                    </div>
                </div>
                <!-- ./block best sellers  -->

            </div>
            <!-- ./left colunm -->


            <div class="col-md-9">
                <div class="row goodsList" id="goodsList">
                    <div class="cat-filter-list-box clearfix">
                        <ul class="cat-filter-list">
                            <!--
                <li class="first <?=(in_array(StateCode::PRODUCT_TAG_REC, r('product_tags')) ? 'active' : '')?>"><a data-pjax="#page-container"  href="<?=srot_url('product_tags[]', StateCode::PRODUCT_TAG_REC)?>" rel="nofollow">推荐</a></li>
                <li class=" <?=(in_array(StateCode::PRODUCT_TAG_NEW, r('product_tags')) ? 'active' : '')?>"><a data-pjax="#page-container"  href="<?=srot_url('product_tags[]', StateCode::PRODUCT_TAG_NEW)?>" rel="nofollow">新品</a></li>
                <li class="<?=(s('sidx')=='product_evaluation_num' ? 'active' : '')?>"><a data-pjax="#page-container"  href="<?=srot_url('product_evaluation_num', 'DESC')?>" rel="nofollow">评论最多</a></li>
                 -->

                            <li class="first <?=(s('sidx')=='product_sale_num' ? 'active' : '')?>"><a data-pjax="#page-view-product-list"  href="<?=srot_url('product_sale_num', 'DESC')?>" rel="nofollow">销量</a></li>
                            <li class="up <?=(s('sidx')=='product_unit_price' ? 'active' : '')?>"><a data-pjax="#page-view-product-list"  href="<?=srot_url('product_unit_price', (s('sidx')=='product_unit_price' && s('sord') != 'DESC' ? 'DESC' : 'ASC'))?>" rel="nofollow">价格 <i
                                            class="iconfont fa <?=(s('sidx')=='product_unit_price' && s('sord') != 'DESC' ? 'fa-long-arrow-up' : 'fa-long-arrow-down')?>"></i></a></li>

                            <li class="<?=(s('sidx')=='product_favorite_num' ? 'active' : '')?>"><a data-pjax="#page-view-product-list"   href="<?=srot_url('product_favorite_num', 'DESC')?>" rel="nofollow">收藏最多</a></li>
                            <li class="<?=(s('sidx')=='product_add_time' ? 'active' : '')?>"><a data-pjax="#page-view-product-list"   href="<?=srot_url('product_add_time', 'DESC')?>" rel="nofollow">新品</a></li>
                        </ul>
                        <ul class="type-list">
                            <!--
                <li><a data-pjax="#page-container"  href="<?=srot_url('product_add_time', 'DESC')?>"><input type="checkbox"
                                                                      class="icheck">&nbsp;&nbsp;查看评价</a></li>
                                                                    -->
                            <style>
                                .type-list li a:hover div.icheckbox_square-red {
                                    background-position: -24px 0
                                }
                            </style>
                            <li><a data-pjax="#page-view-product-list"  href="<?=multi_url('activity_type_ids', r('activity_type_ids') ? '' : StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT)?>"><div class="icheckbox_square-red <?=(r('activity_type_ids') ? 'checked' : '')?>" style="position: relative;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>&nbsp;&nbsp;仅显示特惠商品</a>
                            </li>
                            <li><a data-pjax="#page-view-product-list"   href="<?=multi_url('product_stock_status', s('product_stock_status') ? '' : '1')?>"><div class="icheckbox_square-red <?=(s('product_stock_status') ? 'checked' : '')?>" style="position: relative;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div> &nbsp;&nbsp;仅显示有货商品</a>
                            </li>
                        </ul>
                    </div>

                    <!-- Center colunm-->
                    <div class="center_column" id="center_column">
<!--                        --><?php //echo "<pre>";print_r($data['items']); ?>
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
                                <ul class="row product-list grid">
                                    <?php foreach ($data['items'] as $item): ?>
                                        <!--                                        --><?php //echo "<pre>";print_r($data['items']); ?>
                                    <?php if( s("product_stock_status")==1 && $item['item_quantity']!=0  && $item['product_verify_id']=='3001' ): ?>
                                        <li class="col-xs-6 col-sm-4 col-md-3 product-item">
                                            <div class="product-container">
                                                <div class="left-block figure-img">
                                                    <a  class="item_link"   href="<?= url('Product', 'detail', '',
                                                        'item_id=' . $item['item_id']) ?>">
                                                        <img class="img-responsive"
                                                             data-original="<?=img($item['product_image'], 268, 320)?>"/>
                                                    </a>
                                                    <div class="quick-view">
                                                        <a title="" class="heart item <?=eq(@$item['is_favorite'], 1, 'favorite')?>" data-style="zoom-out" href="#" data-item_id="<?=$item['item_id']?>" action="item"></a>
                                                        <?php if($data['user_row']['is_retailer']==1 || $data['user_row']['store_ids']) {?>
                                                            <a title="Add to compare" class="compare" href="#" data-item_id="<?=$item['item_id']?>"></a>
                                                            <a title="Quick view" class="search fancybox.ajax" href="<?=url('Product', 'quick', '', 'item_id='.$item['item_id'])?>"   data-item_id="<?=$item['item_id']?>" data-type="ajax"></a>
                                                        <?php } ?>
                                                    </div>
                                                    <div class="add-to-cart">
                                                            <a title="<?=__('加入购物车')?>" href="#add" data-item_id="<?=$item['item_id']?>"><?=__('加入购物车')?></a>
                                                    </div>
                                                    <?php if (isset($item['product_tags']) && $item['product_tags'] && in_array(StateCode::PRODUCT_TAG_NEW, $item['product_tags'])):?>
                                                        <div class="group-price">
                                                            <span class="product-new">NEW</span>
                                                            <!--<span class="product-sale">Sale</span>-->
                                                        </div>
                                                    <?php endif;?>

                                                    <div class="flags">
                                                        <?php if (isset($item['activity_type_name']) && $item['activity_type_name']):?>
                                                            <?php if ($item['activity_type_id'] == StateCode::ACTIVITY_TYPE_GIFT):?>
                                                                <div class="flag flag-gift"><?=$item['activity_type_name']?></div>
                                                            <?php elseif ($item['activity_type_id'] == StateCode::ACTIVITY_TYPE_BARGAIN):?>
                                                                <div class="flag flag-bargain"><?=$item['activity_type_name']?></div>
                                                            <?php elseif ($item['activity_type_id'] == StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT):?>
                                                                <div class="flag flag-saleoff"><?=$item['activity_type_name']?></div>
                                                            <?php elseif ($item['activity_type_id'] == StateCode::ACTIVITY_TYPE_REDUCTION):?>
                                                                <div class="flag flag-reduction"><?=$item['activity_type_name']?></div>
                                                            <?php endif; ?>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="right-block" style="height: 4rem;" >
                                                <h5 class="product-name text-center"><a data-pjax="#page-container"  href="<?= url('Product', 'detail', '',
                                                                'item_id=' . $item['item_id']) ?>"><?= @$item['product_name'] ?></a>
                                                        </h5>
                                                    <!-- <p><a data-pjax="#page-container"  href="<?= url('Product', 'detail', '',
                                                            'item_id=' . $item['item_id']) ?>"><?= @$item['product_name'] ?></ a>
                                                    </p> -->
                                                    <div class="product-star hide">
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="iconfont fa fastar-half-o"></i>
                                                    </div>
                                                  
                                                        <div class="text-center">
                                                            <span class="price product-price">¥<?= @$item['product_unit_price'] ?></span>
                                                            <?php if(floatval(@$item['product_market_price'])): ?><span class="price old-price">¥<?= @$item['product_market_price'] ?></span><?php endif; ?>
                                                        </div>
                                                    


                                                    <?php if ('SKU' == $data['show_type']): ?>
                                                        <div class="goods-item-thumbs">
                                                            <div class="thumbs">
                                                                <ul class="thumb-list clearfix text-center">
                                                                    <?php foreach($item['item_color'] as $color):?>
                                                                        <li class="<?=eq($color['item_id'], $item['item_id'])?>" data-config='<?=encode_json($color)?>'><img data-original="<?=img($color['color_image'], 34)?>" width="34" height="34"
                                                                                                                                                                             title="<?= @$item['product_name'] ?>" alt="<?= @$item['product_name'] ?>"/></li>
                                                                    <?php endforeach; ?>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>

                                                    <div class="info-orther">
                                                        <p><?= __('商品号') ?>: #<?= $item['product_id'] ?></p>
                                                        <p class="availability"><?= __('有货') ?>: <span><?= __('有货') ?></span></p>
                                                        <div class="product-desc">
                                                            <?= @$item['product_tips'] ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    <?php elseif(s("product_stock_status")!=1 && $item['product_verify_id']=='3001'): ?>
                                    <li class="col-xs-6 col-sm-4 col-md-3 product-item">
                                        <div class="product-container">
                                            <div class="left-block figure-img">
                                                <a  class="item_link"   href="<?= url('Product', 'detail', '',
                                                    'item_id=' . $item['item_id']) ?>">
                                                    <img class="img-responsive"
                                                         data-original="<?=img($item['product_image'], 268, 320)?>"/>
                                                </a>
                                                <div class="quick-view">
                                                    <a title="" class="heart item <?=eq(@$item['is_favorite'], 1, 'favorite')?>" data-style="zoom-out" href="#" data-item_id="<?=$item['item_id']?>" action="item"></a>
                                                    <?php if($data['user_row']['is_retailer']==1 || $data['user_row']['store_ids']) {?>
                                                        <a title="Add to compare" class="compare" href="#" data-item_id="<?=$item['item_id']?>"></a>
                                                        <a title="Quick view" class="search fancybox.ajax" href="<?=url('Product', 'quick', '', 'item_id='.$item['item_id'])?>"   data-item_id="<?=$item['item_id']?>" data-type="ajax"></a>
                                                    <?php } ?>
                                                </div>
                                                <?php if($data['user_row']['is_retailer']==1 || $data['user_row']['store_ids']) {?>
                                                    <!-- <div class="add-to-cart">
                                                            <a title="<?=__('加入购物车')?>" href="#add" data-item_id="<?=$item['item_id']?>"><?=__('加入购物车')?></a>
                                                        </div> -->
                                                <?php } ?>
                                                <?php if (isset($item['product_tags']) && $item['product_tags'] && in_array(StateCode::PRODUCT_TAG_NEW, $item['product_tags'])):?>
                                                    <div class="group-price">
                                                        <span class="product-new">NEW</span>
                                                        <!--<span class="product-sale">Sale</span>-->
                                                    </div>
                                                <?php endif;?>

                                                <div class="flags">
                                                    <?php if (isset($item['activity_type_name']) && $item['activity_type_name']):?>
                                                        <?php if ($item['activity_type_id'] == StateCode::ACTIVITY_TYPE_GIFT):?>
                                                            <div class="flag flag-gift"><?=$item['activity_type_name']?></div>
                                                        <?php elseif ($item['activity_type_id'] == StateCode::ACTIVITY_TYPE_BARGAIN):?>
                                                            <div class="flag flag-bargain"><?=$item['activity_type_name']?></div>
                                                        <?php elseif ($item['activity_type_id'] == StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT):?>
                                                            <div class="flag flag-saleoff"><?=$item['activity_type_name']?></div>
                                                        <?php elseif ($item['activity_type_id'] == StateCode::ACTIVITY_TYPE_REDUCTION):?>
                                                            <div class="flag flag-reduction"><?=$item['activity_type_name']?></div>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="right-block" style="height: 4rem;" >
                                            <h5 class="product-name text-center"><a data-pjax="#page-container"  href="<?= url('Product', 'detail', '',
                                                                'item_id=' . $item['item_id']) ?>"><?= @$item['product_name'] ?></a>
                                                        </h5>
                                                <!-- <p><a data-pjax="#page-container"  href="<?= url('Product', 'detail', '',
                                                        'item_id=' . $item['item_id']) ?>"><?= @$item['product_name'] ?></ a>
                                                </p> -->
                                                <div class="product-star hide">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="iconfont fa fastar-half-o"></i>
                                                </div>
                                              
                                                    <div class="text-center">
                                                        <span class="price product-price">¥<?= @$item['product_unit_price'] ?></span>
                                                        <?php if(floatval(@$item['product_market_price'])): ?><span class="price old-price">¥<?= @$item['product_market_price'] ?></span><?php endif; ?>
                                                    </div>
                                               


                                                <?php if ('SKU' == $data['show_type']): ?>
                                                    <div class="goods-item-thumbs">
                                                        <div class="thumbs">
                                                            <ul class="thumb-list clearfix text-center">
                                                                <?php foreach($item['item_color'] as $color):?>
                                                                    <li class="<?=eq($color['item_id'], $item['item_id'])?>" data-config='<?=encode_json($color)?>'><img data-original="<?=img($color['color_image'], 34)?>" width="34" height="34"
                                                                                                                                                                         title="<?= @$item['product_name'] ?>" alt="<?= @$item['product_name'] ?>"/></li>
                                                                <?php endforeach; ?>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>

                                                <div class="info-orther">
                                                    <p><?= __('商品号') ?>: #<?= $item['product_id'] ?></p>
                                                    <p class="availability"><?= __('有货') ?>: <span><?= __('有货') ?></span></p>
                                                    <div class="product-desc">
                                                        <?= @$item['product_tips'] ?>
                                                    </div>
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

                                <!--
                                <div class="show-product-item">
                                    <select name="">
                                        <option value="">Show 18</option>
                                        <option value="">Show 20</option>
                                        <option value="">Show 50</option>
                                        <option value="">Show 100</option>
                                    </select>
                                </div>
                                <div class="sort-product">
                                    <select>
                                        <option value="">Product Name</option>
                                        <option value="">Price</option>
                                    </select>
                                    <div class="sort-product-icon">
                                        <i class="iconfont fa fasort-alpha-asc"></i>
                                    </div>
                                </div>-->
                            </div>
                        <?php else:?>
                            对不起，对应商品分类或筛选组合下没有商品
                        <?php endif;?>
                    </div>
                    <!-- ./ Center colunm -->
                </div>

            </div>
        </div>
    </div>
</div>
</div>

<script type="text/javascript" src="<?=$this->js('vue.min', true)?>"></script>
<?php $this->lazyJs('store') ?>
<?php $this->lazyJs('jquery-ui.min', true) ?>
<?php $this->lazyJs('list') ?>
