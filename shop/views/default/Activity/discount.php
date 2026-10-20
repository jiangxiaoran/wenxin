<style>
.product-list li .left-block {
    position: relative;
    overflow: hidden;
    height: 268px;
}

</style>

<div class="columns-container">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('疯狂限时折扣')?></span>
        </div>
        <!-- ./breadcrumb -->
    </div>
</div>

<div class="container">
    <div class="filter-box">
        <?php
        $category_id = i('category_id', 0);
        if ($data['category']):?>
            <div class="filter-list-wrap">
                <dl class="filter-list clearfix">
                    <dt><?=__('分类')?>：</dt>
                    <dd><a class="<?= $category_id ? '' : 'active' ?>" data-pjax="#page-container"  href="<?=url('Activity', 'discount', null, '', array('category_id' => 0))?>"><?=__('所有分类')?></a></dd>
                    <?php foreach ($data['category'] as $category_row):?>
                        <dd><a class="<?= $category_id==$category_row['category_id']? '' : 'active' ?>" data-pjax="#page-container"  href="<?=url('Activity', 'discount', null, '', array('category_id' => $category_row['category_id']))?>"><?=$category_row['category_name']?></a></dd>
                    <?php endforeach; ?>
                </dl>
            </div>
        <?php endif; ?>
    </div>
</div>
<div class="container J_category category-index">
    <?php if ($data['items'] && count($data['items'])>0):?>
    <ul class="row product-list grid">
        <?php foreach ((array)$data['items'] as $item):?>
            <li class="col-xs-6 col-sm-4 col-md-3 product-item">
                <div class="product-container">
                    <div class="left-block figure-img">
                        <a  class="item_link" data-pjax="#page-container"  href="<?= url('Product', 'detail', '',
                            'item_id=' . $item['item_id']) ?>">
                            <img class="img-responsive" data-original="<?=img($item['product_image'], 268, 268)?>"/>
                        </a>
                        <div class="quick-view">
                            <a title="" class="heart item <?=eq(@$item['is_favorite'], 1, 'favorite')?>" data-style="zoom-out" href="#" data-item_id="<?=$item['item_id']?>" action="item"></a>
                            <a title="Add to compare" class="compare" href="#" data-item_id="<?=$item['item_id']?>"></a>
                            <a title="Quick view" class="search fancybox.ajax" href="<?=url('Product', 'quick', '', 'item_id='.$item['item_id'])?>"   data-item_id="<?=$item['item_id']?>" data-type="ajax"></a>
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
                    <div class="right-block">
                        <h5 class="product-name text-center"><a data-pjax="#page-container"  href="<?= url('Product', 'detail', '',
                                'item_id=' . $item['item_id']) ?>"><?= @$item['product_name'] ?></a>
                        </h5>
                        <div class="product-star hide">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="iconfont fa fastar-half-o"></i>
                        </div>
                        <div class="text-center">
                            <span class="price product-price">¥<?= @$item['item_sale_price'] ?></span>
                            <?php if(floatval(@$item['item_unit_price'])): ?><span class="price old-price">¥<?= @$item['item_unit_price'] ?></span><?php endif; ?>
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
        <?php endforeach;?>
    </ul>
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
    </div>
    <?php else:?>
        <?=__('对不起，目前暂没有限时折扣商品')?>
    <?php endif;?>


</div>


<script type="text/javascript">

    setTimeout(function () {


        $(".J_box-hd").on("click",function(){
            $(this).toggleClass("current");
            var $bd = $(this).siblings(".J_box-bd");
            var $icon = $(this).find("i.iconfont");

            if($bd.is(":visible")){
                $bd.hide();
                $icon.removeClass('fa-angle-down');
                $icon.addClass('fa-angle-up');
            } else {
                $bd.fadeIn();
                $icon.removeClass('fa-angle-up');
                $icon.addClass('fa-angle-down');
            }
        });


        function filterThumbList(a)
        {
            var i, o, s = a;
            return 0 === s.length ? s : s.length > 1 ? (s.each(function ()
            {
                filterThumbList($(this))
            }),
                s) : (s.addClass("filter-list-row-" + Math.ceil(s.find("dd").length / 6)),
                i = s.closest(".filter-list-wrap"),
                o = $('<a class="more J_filterToggle" href="javascript: void(0);">更多<i class="fa fa fa-chevron-down"></i></a>').appendTo(i),
                void o.on("click", function ()
                {
                    i.toggleClass("filter-list-wrap-toggled")
                }))
        }


        var $filter_list = $(".filter-list");

        filterThumbList($filter_list.filter(function ()
        {
            return $(this).find("> dd").length > 6
        }));

    }, 1000);
</script>
