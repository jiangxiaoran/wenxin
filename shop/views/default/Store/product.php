<div>
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            
            <?php if ($data['cat']):?>
                <?php foreach ($data['cat'] as $cat_row):?>
                    <span class="navigation-pipe">&nbsp;</span>
                    <span class="navigation_page"><a class="home" href="<?=url('Product', 'lists', null, '', array('category_id'=>$cat_row['category_id']))?>" data-pjax="#page-container" title="<?=$cat_row['category_name']?>"><?=$cat_row['category_name']?></a></span>
                <?php endforeach;?>
            <?php else:?>
                <span class="navigation-pipe">&nbsp;</span>
                <span class="navigation_page"><?=__('全部商品')?></span>
            <?php endif;?>
        </div>
        <!-- ./breadcrumb -->
    </div>
</div>
<?php

function cal_url($assist_id, $assist_item_id)
{
    $query_row = $_GET;
    
    unset($query_row['ctl']);
    unset($query_row['met']);
    unset($query_row['typ']);
    unset($query_row['_pjax']);
    $query_row['assist'][$assist_id] = $assist_item_id;
    
    
    return url('Product', 'lists', null, '', $query_row);
}

function cal_remove_url($assist_id)
{
    $query_row = $_GET;
    
    unset($query_row['ctl']);
    unset($query_row['met']);
    unset($query_row['typ']);
    unset($query_row['_pjax']);
    
    unset($query_row['assist'][$assist_id]);
    
    
    
    return url('Product', 'lists', null, '', $query_row);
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
    
    return url('Product', 'lists', null, '', $query_row);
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

    
    return url('Product', 'lists', null, '', $query_row);
}

?>
<div class="container">
    <div class="filter-box">
        <?php if (isset($_GET['assist']) && $_GET['assist']): ?>
            <div class="filter-selected-list-wrap">
                <dl class="selected-list clearfix">
                    <dt>已选：</dt>
                    <?php foreach ($_GET['assist'] as $assist_id=>$assist_item_id):?>
                    <dd><a  data-pjax="#page-container"  href="<?=cal_remove_url($assist_id)?>"><?=$data['assist'][$assist_id]['assist_name']?>：<?=$data['assist'][$assist_id]['item'][$assist_item_id]['assist_item_name']?><i class="iconfont fa fa-close"></i></a></dd>
                        <?php unset($data['assist'][$assist_id]); ?>
                    <?php endforeach; ?>
                </dl>
            </div>
        <?php endif; ?>
    
        <?php if ($data['cat_child']):?>
            <div class="filter-list-wrap">
                <dl class="filter-list clearfix">
                    <dt>分类：</dt>
                    <?php foreach ($data['cat_child'] as $category_row):?>
                        <dd><a  data-pjax="#page-container"  href="<?=url('Product', 'lists', null, '', array('category_id'=>$category_row['category_id']))?>"><?=$category_row['category_name']?></a></dd>
                    <?php endforeach; ?>
                </dl>
            </div>
        <?php endif; ?>
        
        <?php foreach ($data['assist'] as $assist_id=>$assist):?>
            <div class="filter-list-wrap">
                <dl class="filter-list clearfix">
                    <dt><?=$assist['assist_name']?>：</dt>
                    <dd <?php if (!isset($_GET['assist'][$assist_id])):?>class="active"<?php endif; ?>><?=__('全部')?></dd>
                    <?php foreach ($assist['item'] as $assist_item_id=>$assist_item):?>
                        <?php if (isset($_GET['assist'][$assist_id]) && $_GET['assist'][$assist_id]==$assist_item_id):?><dd class="active"><?=$assist_item['assist_item_name']?></dd><?php else: ?><dd><a  data-pjax="#page-container" href="<?=cal_url($assist_id, $assist_item_id)?>"><?=$assist_item['assist_item_name']?></a></dd><?php endif; ?>
                    <?php endforeach; ?>
                </dl>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="content"><!--content-->
    <div class="container">
        <div class="cat-filter-list-box clearfix">
            <ul class="cat-filter-list">
                <!--
                <li class="first <?=(in_array(StateCode::PRODUCT_TAG_REC, r('product_tags')) ? 'active' : '')?>"><a data-pjax="#page-container"  href="<?=srot_url('product_tags[]', StateCode::PRODUCT_TAG_REC)?>" rel="nofollow">推荐</a></li>
                <li class=" <?=(in_array(StateCode::PRODUCT_TAG_NEW, r('product_tags')) ? 'active' : '')?>"><a data-pjax="#page-container"  href="<?=srot_url('product_tags[]', StateCode::PRODUCT_TAG_NEW)?>" rel="nofollow">新品</a></li>
                <li class="<?=(s('sidx')=='product_evaluation_num' ? 'active' : '')?>"><a data-pjax="#page-container"  href="<?=srot_url('product_evaluation_num', 'DESC')?>" rel="nofollow">评论最多</a></li>
                 -->
                
                <li class="first <?=(s('sidx')=='product_sale_num' ? 'active' : '')?>"><a data-pjax="#page-container"  href="<?=srot_url('product_sale_num', 'DESC')?>" rel="nofollow">销量</a></li>
                <li class="up <?=(s('sidx')=='product_unit_price' ? 'active' : '')?>"><a data-pjax="#page-container"  href="<?=srot_url('product_unit_price', (s('sidx')=='product_unit_price' && s('sord') != 'ASC' ? 'ASC' : 'DESC'))?>" rel="nofollow">价格 <i
                                class="iconfont fa <?=(s('sidx')=='product_unit_price' && s('sord') != 'DESC' ? 'fa-long-arrow-down' : 'fa-long-arrow-up')?>"></i></a></li>
                
                <li class="<?=(s('sidx')=='product_favorite_num' ? 'active' : '')?>"><a data-pjax="#page-container"  href="<?=srot_url('product_favorite_num', 'DESC')?>" rel="nofollow">收藏最多</a></li>
                <li class="<?=(s('sidx')=='product_add_time' ? 'active' : '')?>"><a data-pjax="#page-container"  href="<?=srot_url('product_add_time', 'DESC')?>" rel="nofollow">新品</a></li>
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
                <li><a data-pjax="#page-container"  href="<?=multi_url('activity_type_ids', r('activity_type_ids') ? '' : StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT)?>"><div class="icheckbox_square-red <?=(r('activity_type_ids') ? 'checked' : '')?>" style="position: relative;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>&nbsp;&nbsp;仅显示特惠商品</a>
                </li>
                <li><a data-pjax="#page-container"  href="<?=multi_url('product_stock_status', s('product_stock_status') ? '' : '1')?>"><div class="icheckbox_square-red <?=(s('product_stock_status') ? 'checked' : '')?>" style="position: relative;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div> &nbsp;&nbsp;仅显示有货商品</a>
                </li>
            </ul>
        </div>

        <!-- Center colunm-->
        <div class="center_column" id="center_column">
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
                        <li class="col-xs-6 col-sm-4 col-md-3">
                            <div class="product-container">
                                <div class="left-block figure-img">
                                    <a  class="item_link" data-pjax="#page-container"  href="<?= url('Product', 'detail', '',
                                        'item_id=' . $item['item_id']) ?>">
                                        <img class="img-responsive" alt="<?= __('商品图片') ?>"
                                             data-original="<?= img(@$item['product_image'], 800) ?>"/>
                                    </a>
                                    <div class="quick-view">
                                        <a title="" class="heart item <?=eq($item['is_favorite'], 1, 'favorite')?>" data-style="zoom-out" href="#" data-item_id="<?=$item['item_id']?>" action="item"></a>
                                        <a title="Add to compare" class="compare" href="#" data-item_id="<?=$item['item_id']?>"></a>
                                        <a title="Quick view" class="search fancybox.ajax" href="<?=url('Product', 'quick', '', 'item_id='.$item['item_id'])?>"   data-item_id="<?=$item['item_id']?>" data-type="ajax"></a>
                                    </div>
                                    <div class="add-to-cart">
                                        <a title="<?=__('加入购物车')?>" href="#add" data-item_id="<?=$item['item_id']?>"><?=__('加入购物车')?></a>
                                    </div>
                                </div>
                                <div class="right-block">
                                    <h5 class="product-name"><a data-pjax="#page-container"  href="<?= url('Product', 'detail', '',
                                            'item_id=' . $item['item_id']) ?>"><?= @$item['product_name'] ?></a>
                                    </h5>
                                    <div class="product-star hide">
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="iconfont fa fastar-half-o"></i>
                                    </div>
                                    <div class="content_price">
                                        <span class="price product-price">¥<?= @$item['product_unit_price'] ?></span>
                                        <?php if(floatval(@$item['product_market_price'])): ?><span class="price old-price">¥<?= @$item['product_market_price'] ?></span><?php endif; ?>
                                    </div>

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

<?php $this->lazyJs('jquery-ui.min', true) ?>
<?php $this->lazyJs('list') ?>