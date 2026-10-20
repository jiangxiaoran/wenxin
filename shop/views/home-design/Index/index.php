<?php
$pm_rows = array();

foreach ($data['floor'] as $pm_row)
{
    if (1003 == $pm_row['module_id'] || 3001 == $pm_row['module_id'])
    {
        $pm_rows[$pm_row['module_id']] = $pm_row;
    }
    elseif(1001 == $pm_row['module_id'] || 1004 == $pm_row['module_id'] || 1005 == $pm_row['module_id'] || 1007 == $pm_row['module_id'] || 1008 == $pm_row['module_id']  || 1009 == $pm_row['module_id'])
    {
        $pm_rows[1001][] = $pm_row;
    }
    else
    {
        $pm_rows[1001][] = $pm_row;
    }
}
?>
<?php if (isset($pm_rows[3001]) && $pm_row = $pm_rows[3001]):?>
    <?php
    $pm_json = $pm_row['pm_json'];
    ?>
    <!-- Home slideder-->
    <!-- Slide -->
    <div class="full-width-homeslider-box">
        <div class="section-slide">
            <div class="owl-carousel" data-margin="0" data-items="1" data-nav="false" data-autoplay="true" data-loop="true">
                <?php foreach ($pm_json['items'] as $i=>$row):?>
                    <a href="<?=empty($row['url'])?'#':$row['url']?>"><img alt="<?=$row['name']?>" src="<?=img($row['picimg'], 1920, 453)?>"   height="453" /></a>
                <?php endforeach;?>
            </div>

            <div class="container">
                <div class="row">
                    <div class="section-slide-banner-box-1">
                        <ul class="section-slide-banner">
                            <li>
                                <a href="<?=$pm_json['banner1']['url']?>"><img alt="<?=$pm_json['banner1']['name']?>" data-original="<?=img($pm_json['banner1']['picimg'], 210, 210)?>" /></a>
                            </li>
                            <li>
                                <a href="<?=$pm_json['banner2']['url']?>"><img alt="<?=$pm_json['banner2']['name']?>" data-original="<?=img($pm_json['banner2']['picimg'], 210, 210)?>" /></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Slide -->
<?php endif; ?>


<?php if (isset($pm_rows[1003]) && $pm_row = $pm_rows[1003]):?>
    <?php
    $pm_json = $pm_row['pm_json'];
    ?>
    <div class="block-slide14 owl-carousel" data-dots="true" data-loop="true" data-nav="true" data-items="1" data-autoplay="true">
        <?php foreach ($pm_json['items'] as $i=>$row):?>
            <a href="<?=empty($row['url'])?'#':$row['url']?>"><img alt="<?=$row['name']?>" src="<?=img($row['picimg'], 1920, 700)?>" /></a>
        <?php endforeach;?>
    </div>
<?php endif; ?>

    <div class="content-page" style="background-color: #fff;margin-top:0px;">
        <div class="container">
            <?php
            $floor_num = @count($pm_rows[1001]);
            $floor_index = 0;
            ?>
            <?php if ($floor_num > 0) : ?>
                <?php foreach ($pm_rows[1001] as $floor_id=>$pm_row):?>
                    <?php
                    $module_id = $pm_row['module_id'];
                    $pm_id = $pm_row['pm_id'];
                    $pm_json = $pm_row['pm_json'];
                    
                    if (in_array($module_id, array(1001,1002,1004,1005,1006,1007,1008,1009)))
                    {
                        $floor_index++;
                        $floor_id_str = $floor_index . 'F';
                    }
                    ?>
                    <?php if (1001 == $module_id):?>
                        <!-- featured category fashion -->
                        <div class="category-featured floor-list floor">
                            <nav class="navbar nav-menu  <?=(isset($pm_json['setting']['showFloorName']) && $pm_json['setting']['showFloorName'] ? 'show-brand' : '')?>   <?=(isset($pm_json['setting']['className']) && $pm_json['setting']['className'] ? $pm_json['setting']['className'] : 'nav-menu-default')?>">
                                <div class="container">
                                    <!-- Brand and toggle get grouped for better mobile display -->
                                    <div class="navbar-brand"><a href="<?=$pm_json['floor']['url']?>"><img alt="<?=$pm_json['floor']['picimg']?>" data-original="<?=img($pm_json['floor']['picimg'], 30)?>" /><i class="J_floorId hide"><?=$floor_id_str?></i><i class="J_floorName"><?=$pm_json['floor']['name']?></i></a></div>
                                    <span class="toggle-menu"></span>
                                    <!-- Collect the nav links, forms, and other content for toggling -->
                                    <div class="collapse navbar-collapse">
                                        <ul class="nav navbar-nav">
                                            <?php foreach ($pm_json['tabs'] as $index=>$tab_row):?>
                                                <li class="<?=eq($index, 0, 'active')?>"><a data-toggle="tab" href="<?=sprintf('#tab-%d-%d', $pm_id, $index)?>"><?=$tab_row['name']?></a></li>
                                            <?php endforeach;?>
                                        </ul>
                                    </div><!-- /.navbar-collapse -->
                                </div><!-- /.container-fluid -->
                                <div id="elevator-<?=$floor_id?>" class="floor-elevator">
                                    <a href="<?=$floor_id==0 ? '#' : '#elevator-' . ($floor_id-1)?>" class="btn-elevator up <?=$floor_id==0 ? 'disabled' : ''?> fa fa-angle-up"></a>
                                    <a href="<?=$floor_id==$floor_num-1 ? '#' : '#elevator-' . ($floor_id+1)?>" class="btn-elevator down <?=$floor_id==$floor_num-1 ? 'disabled' : ''?> fa fa-angle-down"></a>
                                </div>
                            </nav>
                            <div class="category-banner">
                                <div class="col-sm-6 banner">
                                    <a href="<?=$pm_json['banner1']['url']?>"><img alt="<?=@$pm_json['banner1']['name']?>" class="img-responsive" data-original="<?=img($pm_json['banner1']['picimg'], 585, 65)?>" /></a>
                                </div>
                                <div class="col-sm-6 banner">
                                    <a href="<?=$pm_json['banner2']['url']?>"><img alt="<?=@$pm_json['banner2']['name']?>" class="img-responsive" data-original="<?=img($pm_json['banner2']['picimg'], 585, 65)?>" /></a>
                                </div>
                            </div>
                            <div class="product-featured clearfix">
                                <div class="banner-featured">
                                    <div class="featured-text"><span><?=@$pm_json['banner3']['name']?></span></div>
                                    <div class="banner-img">
                                        <a href="<?=$pm_json['banner3']['url']?>"><img alt="<?=@$pm_json['banner3']['name']?>" data-original="<?=img($pm_json['banner3']['picimg'], 234, 350)?>" /></a>
                                    </div>
                                </div>
                                <div class="product-featured-content">
                                    <div class="product-featured-list">
                                        <div class="tab-container">
                                            
                                            <?php foreach ($pm_json['tabs'] as $index=>$tab_row):?>
                                                <!-- tab product -->
                                                <div class="tab-panel <?=eq($index, 0, 'active')?>" id="<?=sprintf('tab-%d-%d', $pm_id, $index)?>">
                                                    <ul class="product-list owl-carousel" data-dots="false" data-loop="true" data-nav = "true" data-margin = "0" data-autoplayTimeout="1000" data-autoplayHoverPause = "true" data-responsive='{"0":{"items":1},"600":{"items":3},"1000":{"items":4}}'>
                                                        
                                                        <?php foreach ($tab_row['items'] as $item):?>
                                                            <?php
                                                            $url = url('Product', 'quick', null, '', array('item_id'=>@$item['item_id']));
                                                            $detail = url('Product', 'detail', null, '', array('item_id'=>@$item['item_id']));
                                                            ?>
                                                            <li>
                                                                <div class="left-block">
                                                                    <a href="<?=$detail?>">
                                                                        <img class="img-responsive" alt="product" data-original="<?=img($item['picimg'], 268, 320)?>" /></a>
                                                                    <div class="quick-view">
                                                                        <a title="Add to my wishlist" class="heart" href="#"  data-style="zoom-out" data-item_id="<?=@$item['item_id']?>" action="item"></a>
                                                                        <a title="Add to compare" class="compare" href="#"  data-item_id="<?=@$item['item_id']?>"></a>
                                                                        <a title="Quick view" class="search fancybox.ajax"  data-style="contract" data-size="xs" href="<?=$url?>"  data-type="ajax" data-item_id="<?=@$item['item_id']?>" ></a>
                                                                    </div>
                                                                    <div class="add-to-cart">
                                                                        <a class="ajax_add_to_cart_button" data-rel="nofollow"  data-item_id="<?=@$item['item_id']?>" data-id-product="56" data-minimal_quantity="1" href="#add"><?=__('加入购物车')?></a>
                                                                    </div>
                                                                    <!---->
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
                                                                    <h5 class="product-name text-center"><a href="<?=$detail?>"><?=$item['name']?></a></h5>
                                                                    <div class="text-center">
                                                                        <span class="price product-price"><?=format_money(isset($item['item_sale_price']) ? $item['item_sale_price'] : $item['item_unit_price'])?></span>
                                                                        <?php if (isset($item['item_market_price']) && floatval($item['item_market_price'])):?>
                                                                            <span class="price old-price"><?=format_money(isset($item['item_market_price']) && floatval($item['item_market_price']) ? $item['item_market_price'] : $item['item_unit_price'])?></span>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                    <div class="product-star hide">
                                                                        <i class="fa fa-star"></i>
                                                                        <i class="fa fa-star"></i>
                                                                        <i class="fa fa-star"></i>
                                                                        <i class="fa fa-star"></i>
                                                                        <i class="fa fa-star-half-o"></i>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        <?php endforeach;?>
                                                    </ul>
                                                </div>
                                                <!-- tab product -->
                                            <?php endforeach;?>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end featured category fashion -->
                    <?php elseif (1002 == $module_id):?>
                        <!-- featured category electronic -->
                        <div class="option2 category-featured floor-list floor  <?=(isset($pm_json['setting']['className']) && $pm_json['setting']['className'] ? $pm_json['setting']['className'] : '')?>">
                            <nav class="navbar nav-menu <?=(isset($pm_json['setting']['showFloorName']) && $pm_json['setting']['showFloorName'] ? 'show-brand' : '')?>">

                                <div class="container">
                                    <!-- Brand and toggle get grouped for better mobile display -->
                                    <div class="navbar-brand"><a href="<?=$pm_json['floor']['link']?>"><img alt="<?=$pm_json['floor']['picimg']?>" data-original="<?=img($pm_json['floor']['picimg'], 30)?>" /><i class="J_floorId hide"><?=$floor_id_str?></i><i class="J_floorName"><?=$pm_json['floor']['name']?></i></a></div>
                                    <span class="toggle-menu"></span>
                                    <!-- Collect the nav links, forms, and other content for toggling -->
                                    <div class="collapse navbar-collapse">
                                        <ul class="nav navbar-nav">
                                            <?php foreach ($pm_json['tabs'] as $index=>$tab_row):?>
                                                <li class="<?=eq($index, 0, 'active')?>"><a data-toggle="tab" href="<?=sprintf('#tab-%d-%d', $pm_id, $index)?>"><?=$tab_row['name']?></a></li>
                                            <?php endforeach;?>
                                        </ul>
                                    </div><!-- /.navbar-collapse -->
                                </div><!-- /.container-fluid -->

                                <div id="elevator-<?=$floor_id?>" class="floor-elevator">
                                    <a href="<?=$floor_id==0 ? '#' : '#elevator-' . ($floor_id-1)?>" class="btn-elevator up <?=$floor_id==0 ? 'disabled' : ''?> fa fa-angle-up"></a>
                                    <a href="<?=$floor_id==$floor_num-1 ? '#' : '#elevator-' . ($floor_id+1)?>" class="btn-elevator down <?=$floor_id==$floor_num-1 ? 'disabled' : ''?> fa fa-angle-down"></a>
                                </div>
                            </nav>
                            <div class="product-featured clearfix">
                                <div class="row">
                                    <div class="col-sm-2 sub-category-wapper">
                                        <ul class="sub-category-list">
                                            <?php foreach ($pm_json['links'] as $links):?>
                                                <li><a href="<?=$links['link']?>"><?=$links['name']?></a></li>
                                            <?php endforeach;?>
                                        </ul>
                                    </div>
                                    <div class="col-sm-10 col-right-tab">
                                        <div class="product-featured-tab-content">
                                            <div class="tab-container">
                                                
                                                <?php foreach ($pm_json['tabs'] as $index=>$tab_row):?>
                                                    <!-- tab product -->

                                                    <div class="tab-panel <?=eq($index, 0, 'active')?>" id="<?=sprintf('tab-%d-%d', $pm_id, $index)?>">
                                                        <div class="box-left">
                                                            <div class="banner-img">
                                                                <a href="<?=$pm_json['banner']['link']?>"><img data-original="<?=$pm_json['banner']['picimg']?>" alt="Banner <?=$pm_json['banner']['name']?>"></a>
                                                            </div>
                                                        </div>
                                                        <div class="box-right">
                                                            <ul class="product-list row">
                                                                <?php foreach ($tab_row['items'] as $item):?>
                                                                    <?php
                                                                    $url = url('Product', 'quick', null, '', array('item_id'=>$item['item_id']));
                                                                    $detail = url('Product', 'detail', null, '', array('item_id'=>$item['item_id']));
                                                                    ?>
                                                                    <li class="col-sm-4">
                                                                        <div class="right-block" style="min-height:60px;padding-top:10px;">
                                                                            <h5 class="product-name"><a href="<?=$detail?>"><?=$item['name']?></a></h5>
                                                                            <div class="content_price">
                                                                                <span class="price product-price"><?=format_money(isset($item['item_sale_price']) ? $item['item_sale_price'] : $item['item_unit_price'])?></span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="left-block">
                                                                            <a href="<?=$detail?>">
                                                                                <img class="img-responsive" alt="product" data-original="<?=img($item['picimg'], 268, 320)?>" /></a>
                                                                            <div class="quick-view">
                                                                                <a title="Add to my wishlist" class="heart" href="#"  data-style="zoom-out" data-item_id="<?=@$item['item_id']?>" action="item"></a>
                                                                                <a title="Add to compare" class="compare" href="#"  data-item_id="<?=@$item['item_id']?>"></a>
                                                                                <a title="Quick view" class="search fancybox.ajax"  data-style="contract" data-size="xs" href="<?=$url?>"  data-type="ajax" data-item_id="<?=@$item['item_id']?>" ></a>
                                                                            </div>
                                                                            <div class="add-to-cart">
                                                                                <a class="ajax_add_to_cart_button" data-rel="nofollow"  data-item_id="<?=@$item['item_id']?>" data-id-product="56" data-minimal_quantity="1" href="#add"><?=__('加入购物车')?></a>
                                                                            </div>
                                                                        </div>
                                                                        
                                                                        <?php if (isset($item['product_tags']) && $item['product_tags'] && in_array(StateCode::PRODUCT_TAG_NEW, $item['product_tags'])):?>
                                                                            <div class="group-price hide">
                                                                                <span class="product-new">NEW</span>
                                                                                <!--<span class="product-sale">Sale</span>-->
                                                                            </div>
                                                                        <?php endif;?>

                                                                        <div class="flags hide">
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
                                                                    </li>
                                                                <?php endforeach;?>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <!-- tab product -->
                                                <?php endforeach;?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end featured category electronic-->
                    <?php elseif (1004 == $module_id):?>
                        <!-- featured category electronic -->
                        <div class="option2 category-featured floor-list floor  <?=(isset($pm_json['setting']['className']) && $pm_json['setting']['className'] ? $pm_json['setting']['className'] : '')?>">
                            <nav class="navbar nav-menu  <?=(isset($pm_json['setting']['showFloorName']) && $pm_json['setting']['showFloorName'] ? 'show-brand' : '')?>">

                                <div class="container">
                                    <!-- Brand and toggle get grouped for better mobile display -->
                                    <div class="navbar-brand"><a href="<?=$pm_json['floor']['link']?>"><img alt="<?=$pm_json['floor']['picimg']?>" data-original="<?=img($pm_json['floor']['picimg'], 30)?>" /><i class="J_floorId hide"><?=$floor_id_str?></i><i class="J_floorName"><?=$pm_json['floor']['name']?></i></a></div>
                                    <span class="toggle-menu"></span>
                                    <!-- Collect the nav links, forms, and other content for toggling -->
                                    <div class="collapse navbar-collapse">
                                        <ul class="nav navbar-nav">
                                            <?php foreach ($pm_json['tabs'] as $index=>$tab_row):?>
                                                <li class="<?=eq($index, 0, 'active')?>"><a data-toggle="tab" href="<?=sprintf('#tab-%d-%d', $pm_id, $index)?>"><?=$tab_row['name']?></a></li>
                                            <?php endforeach;?>
                                        </ul>
                                    </div><!-- /.navbar-collapse -->
                                </div><!-- /.container-fluid -->

                                <div id="elevator-<?=$floor_id?>" class="floor-elevator">
                                    <a href="<?=$floor_id==0 ? '#' : '#elevator-' . ($floor_id-1)?>" class="btn-elevator up <?=$floor_id==0 ? 'disabled' : ''?> fa fa-angle-up"></a>
                                    <a href="<?=$floor_id==$floor_num-1 ? '#' : '#elevator-' . ($floor_id+1)?>" class="btn-elevator down <?=$floor_id==$floor_num-1 ? 'disabled' : ''?> fa fa-angle-down"></a>
                                </div>
                            </nav>
                            <div class="product-featured clearfix">
                                <div class="row">
                                    <div class="col-sm-2 sub-category-wapper">
                                        <ul class="sub-category-list">
                                            <?php foreach ($pm_json['links'] as $links):?>
                                                <li><a href="<?=$links['link']?>"><?=$links['name']?></a></li>
                                            <?php endforeach;?>
                                        </ul>
                                    </div>
                                    <div class="col-sm-10 col-right-tab">
                                        <div class="product-featured-tab-content">
                                            <div class="tab-container">
                                                
                                                <?php foreach ($pm_json['tabs'] as $index=>$tab_row):?>
                                                    <!-- tab product -->

                                                    <div class="tab-panel <?=eq($index, 0, 'active')?>" id="<?=sprintf('tab-%d-%d', $pm_id, $index)?>">
                                                        <div class="box-left">
                                                            <div class="banner-img">
                                                                <a href="<?=$pm_json['banner']['link']?>"><img data-original="<?=$pm_json['banner']['picimg']?>" alt="Banner <?=$pm_json['banner']['name']?>"></a>
                                                            </div>
                                                        </div>
                                                        <div class="box-right">
                                                            <ul class="product-list row">
                                                                <?php foreach ($tab_row['items'] as $item):?>
                                                                    <?php
                                                                    $url = url('Product', 'quick', null, '', array('item_id'=>$item['item_id']));
                                                                    $detail = url('Product', 'detail', null, '', array('item_id'=>$item['item_id']));
                                                                    ?>
                                                                    <li class="col-sm-4">
                                                                        <div class="right-block" style="min-height:60px;padding-top:10px;">
                                                                            <h5 class="product-name"><a href="<?=$detail?>"><?=$item['name']?></a></h5>
                                                                            <div class="content_price">
                                                                                <span class="price product-price"><?=format_money(isset($item['item_sale_price']) ? $item['item_sale_price'] : $item['item_unit_price'])?></span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="left-block">
                                                                            <a href="<?=$detail?>">
                                                                                <img class="img-responsive" alt="product" data-original="<?=img($item['picimg'], 268, 326)?>" /></a>
                                                                            <div class="quick-view">
                                                                                <a title="Add to my wishlist" class="heart" href="#"  data-style="zoom-out" data-item_id="<?=@$item['item_id']?>" action="item"></a>
                                                                                <a title="Add to compare" class="compare" href="#"  data-item_id="<?=@$item['item_id']?>"></a>
                                                                                <a title="Quick view" class="search fancybox.ajax"  data-style="contract" data-size="xs" href="<?=$url?>"  data-type="ajax" data-item_id="<?=@$item['item_id']?>" ></a>
                                                                            </div>
                                                                            <div class="add-to-cart">
                                                                                <a class="ajax_add_to_cart_button" data-rel="nofollow"  data-item_id="<?=@$item['item_id']?>" data-id-product="56" data-minimal_quantity="1" href="#add"><?=__('加入购物车')?></a>
                                                                            </div>
                                                                        </div>
                                                                        
                                                                        <?php if (isset($item['product_tags']) && $item['product_tags'] && in_array(StateCode::PRODUCT_TAG_NEW, $item['product_tags'])):?>
                                                                            <div class="group-price hide">
                                                                                <span class="product-new">NEW</span>
                                                                                <!--<span class="product-sale">Sale</span>-->
                                                                            </div>
                                                                        <?php endif;?>

                                                                        <div class="flags hide">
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
                                                                    </li>
                                                                <?php endforeach;?>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <!-- tab product -->
                                                <?php endforeach;?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end featured category electronic-->
                    <?php elseif (1005 == $module_id):?>
                        <!-- box product special-products -->
                        <div class="box-products special-products floor-list floor <?=$pm_json['setting']['className']?>" style="background-color: #fff;padding: 20px 0px;">
                            <div class="container">
                                <div class="box-product-head" style="position: relative">
                                    <span class="box-title"><i class="J_floorId hide"><?=$floor_id_str?></i><i class="J_floorName"><?=$pm_json['floor']['name']?></i></span>
                                    <ul class="box-tabs nav-tab"  style="padding-right: 10px;">
                                        <?php foreach ($pm_json['tabs'] as $index=>$tab_row):?>
                                            <li class="<?=eq($index, 0, 'active')?>"><a data-toggle="tab" href="<?=sprintf('#tab-%d-%d', $pm_id, $index)?>"><?=$tab_row['name']?></a></li>
                                        <?php endforeach;?>
                                    </ul>

                                    <div id="elevator-<?=$floor_id?>" class="floor-elevator hide" style="opacity:0">
                                        <a href="<?=$floor_id==0 ? '#' : '#elevator-' . ($floor_id-1)?>" class="btn-elevator up <?=$floor_id==0 ? 'disabled' : ''?> fa fa-angle-up"></a>
                                        <a href="<?=$floor_id==$floor_num-1 ? '#' : '#elevator-' . ($floor_id+1)?>" class="btn-elevator down <?=$floor_id==$floor_num-1 ? 'disabled' : ''?> fa fa-angle-down"></a>
                                    </div>
                                </div>
                                <div class="box-product-content">
                                    <div class="box-product-adv">
                                        <ul class="owl-carousel nav-center" data-items="1" data-dots="false" data-autoplay="true" data-loop="true" data-nav="true">
                                            <?php foreach ($pm_json['banners']['items'] as $index=>$banner):?>
                                                <li><a href="<?=$banner['link']?>"><img data-original="<?=img($banner['picimg'], 227, 348)?>" alt="adv"></a></li>
                                            <?php endforeach;?>
                                        </ul>
                                    </div>
                                    <div class="box-product-list">
                                        <div class="tab-container">
                                            <?php foreach ($pm_json['tabs'] as $index=>$tab_row):?>
                                                <div class="tab-panel <?=eq($index, 0, 'active')?>" id="<?=sprintf('tab-%d-%d', $pm_id, $index)?>">
                                                    <ul class="product-list owl-carousel nav-center" data-dots="false" data-loop="true" data-nav = "true" data-margin = "10" data-responsive='{"0":{"items":1},"600":{"items":3},"1000":{"items":4}}'>
                                                        
                                                        <?php foreach ($tab_row['items'] as $item):?>
                                                            <?php
                                                            $url = url('Product', 'quick', null, '', array('item_id'=>$item['item_id']));
                                                            $detail = url('Product', 'detail', null, '', array('item_id'=>$item['item_id']));
                                                            ?>
                                                            <li>
                                                                <div class="left-block">
                                                                    <a href="<?=$detail?>">
                                                                        <img class="img-responsive" alt="product" data-original="<?=img($item['picimg'], 268, 320)?>" /></a>
                                                                    <div class="quick-view">
                                                                        <a title="Add to my wishlist" class="heart" href="#"  data-style="zoom-out" data-item_id="<?=@$item['item_id']?>" action="item"></a>
                                                                        <a title="Add to compare" class="compare" href="#"  data-item_id="<?=@$item['item_id']?>"></a>
                                                                        <a title="Quick view" class="search fancybox.ajax"  data-style="contract" data-size="xs" href="<?=$url?>"  data-type="ajax" data-item_id="<?=@$item['item_id']?>" ></a>
                                                                    </div>
                                                                    <div class="add-to-cart">
                                                                        <a class="ajax_add_to_cart_button" data-rel="nofollow"  data-item_id="<?=@$item['item_id']?>" data-id-product="56" data-minimal_quantity="1" href="#add"><?=__('加入购物车')?></a>
                                                                    </div>
                                                                    <!---->
                                                                </div>

                                                                <div class="right-block">
                                                                    <h5 class="product-name text-center"><a href="<?=$detail?>"><?=$item['name']?></a></h5>
                                                                    <div class="content_price">
                                                                        <span class="price product-price"><?=format_money(isset($item['item_sale_price']) ? $item['item_sale_price'] : $item['item_unit_price'])?></span>
                                                                        <?php if (isset($item['item_market_price']) && floatval($item['item_market_price'])):?>
                                                                            <span class="price old-price"><?=format_money(isset($item['item_market_price']) && floatval($item['item_market_price']) ? $item['item_market_price'] : $item['item_unit_price'])?></span>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                </div>
                                                                <?php if (isset($item['product_tags']) && $item['product_tags'] && in_array(StateCode::PRODUCT_TAG_NEW, $item['product_tags'])):?>
                                                                    <div class="price-percent-reduction2">NEW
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
                                                            </li>
                                                        <?php endforeach;?>
                                                    </ul>
                                                </div>
                                            <?php endforeach;?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ./box product SPECIAL PRODUCTS -->
                    <?php elseif (1006 == $module_id):?>

                        <div class="block-tab-category14 floor-list floor">
                            <div class="head">
                                <span class="bar"><i class="fa fa-bars"></i></span>
                                <ul class="box-tabs nav-tab">
                                    <?php foreach ($pm_json['tabs'] as $index=>$tab_row):?>
                                        <li class="<?=eq($index, 0, 'active')?>"><a data-toggle="tab" href="<?=sprintf('#tab-%d-%d', $pm_id, $index)?>"><?=$tab_row['name']?></a></li>
                                    <?php endforeach;?>
                                </ul>
                                <a class="link-all" href="<?=$pm_json['floor']['url']?>"><i class="J_floorId hide"><?=$floor_id_str?></i><i class="J_floorName"><?=$pm_json['floor']['name']?></i></a>

                                <div id="elevator-<?=$floor_id?>" class="floor-elevator hide" style="opacity:0">
                                    <a href="<?=$floor_id==0 ? '#' : '#elevator-' . ($floor_id-1)?>" class="btn-elevator up <?=$floor_id==0 ? 'disabled' : ''?> fa fa-angle-up"></a>
                                    <a href="<?=$floor_id==$floor_num-1 ? '#' : '#elevator-' . ($floor_id+1)?>" class="btn-elevator down <?=$floor_id==$floor_num-1 ? 'disabled' : ''?> fa fa-angle-down"></a>
                                </div>
                            </div>
                            <div class="tab-container">
                                <?php foreach ($pm_json['tabs'] as $index=>$tab_row):?>
                                    <div class="tab-panel <?=eq($index, 0, 'active')?>" id="<?=sprintf('tab-%d-%d', $pm_id, $index)?>">
                                        <div class="row">
                                            <?php foreach ($tab_row['items'] as $item):?>
                                                <?php
                                                $url = url('Product', 'quick', null, '', array('item_id'=>@$item['item_id']));
                                                $detail = url('Product', 'detail', null, '', array('item_id'=>@$item['item_id']));
                                                ?>
                                                <div class="col-sm-4 col-md-3">
                                                    <div class="product-style4">
                                                        <div class="product-thumb">
                                                            <a href="<?=$detail?>">
                                                                <img class="primary_image" data-original="<?=img($item['picimg'], 300, 366)?>" alt="">
                                                                <img class="secondary_image" data-original="<?=img($item['picimg'], 300, 366)?>" alt="">
                                                            </a>
                                                            <div class="group-button-control quick-view">
                                                                <a title="Add to my wishlist" class="heart wishlist" href="#"  data-style="zoom-out" data-item_id="<?=@$item['item_id']?>" action="item"></a>
                                                                <a title="Add to compare" class="compare hide" href="#"  data-item_id="<?=@$item['item_id']?>"></a>
                                                                <a title="Quick view" class="quickview search fancybox.ajax"  data-style="contract" data-size="xs" href="<?=$url?>"  data-type="ajax" data-item_id="<?=@$item['item_id']?>" ></a>
                                                            </div>

                                                            <div class="add-to-cart">
                                                                <a class="btn-add-to-cart ajax_add_to_cart_button" data-rel="nofollow"  data-item_id="<?=@$item['item_id']?>" data-id-product="56" data-minimal_quantity="1" href="#add"><?=__('加入购物车')?></a>
                                                            </div>
                                                        </div>
                                                        <div class="product-info">
                                                            <h4 class="product-name" style="width:100%;height:15px;text-overflow: ellipsis;overflow: hidden;"><a href="<?=$detail?>"><?=$item['name']?></a></h4>
                                                            <span class="price">
                                                    <ins><?=format_money(isset($item['item_sale_price']) ? $item['item_sale_price'] : $item['item_unit_price'])?></ins>
                                                                <?php if (isset($item['item_market_price']) && floatval($item['item_market_price'])):?>
                                                                    <del><?=format_money(isset($item['item_market_price']) && floatval($item['item_market_price']) ? $item['item_market_price'] : $item['item_unit_price'])?></del>
                                                                <?php endif; ?>
                                                </span>
                                                        </div>
                                                        
                                                        
                                                        <?php if (isset($item['product_tags']) && $item['product_tags'] && in_array(StateCode::PRODUCT_TAG_NEW, $item['product_tags'])):?>
                                                            <span class="status sale">New</span>
                                                        <?php endif;?>
                                                        
                                                        <?php if (isset($item['activity_type_name']) && $item['activity_type_name']):?>
                                                            <?php if ($item['activity_type_id'] == StateCode::ACTIVITY_TYPE_GIFT):?>
                                                                <span class="status sale flag-gift"><?=$item['activity_type_name']?></span>
                                                            <?php elseif ($item['activity_type_id'] == StateCode::ACTIVITY_TYPE_BARGAIN):?>
                                                                <span class="status sale flag-bargain"><?=$item['activity_type_name']?></span>
                                                            <?php elseif ($item['activity_type_id'] == StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT):?>
                                                                <span class="status sale flag-saleoff"><?=$item['activity_type_name']?></span>
                                                            <?php elseif ($item['activity_type_id'] == StateCode::ACTIVITY_TYPE_REDUCTION):?>
                                                                <span class="status sale flag-reduction"><?=$item['activity_type_name']?></span>
                                                            <?php endif; ?>
                                                        <?php endif; ?>

                                                    </div>
                                                </div>
                                            <?php endforeach;?>
                                        </div>
                                    </div>
                                <?php endforeach;?>
                            </div>
                        </div>
                    <?php elseif (1007 == $module_id):?>
                        <div class="wrap floor-zoom2">
                            <div class="wrap floor fn-clear">
                                <div class="floor-list  m frame1 <?=$pm_json['setting']['className']?>">
                                    <div class="mt fn-clear">
                                        <div class="title"><span style='background: url("<?=$pm_json['floor']['picimg']?>");'></span><i class="J_floorId hide"><?=$floor_id_str?></i><i class="J_floorName"><?=$pm_json['floor']['name']?></i></div>
                                        <div class="tit_nav">
                                            <?php foreach ($pm_json['nav_links'] as $links):?>
                                                <?php if($links['link'] || $links['name']):?>
                                                    <a href="<?=$links['link']?>"><?=$links['name']?></a>
                                                <?php endif;?>
                                            <?php endforeach;?>
                                        </div>
                                    </div>
                                    <div class="mc fn-clear">
                                        <div class="block block1" style="width:210px;height:360px;">
                                            <div class="block2" style="width:210px;height:110px;overflow: hidden;">
                                                <ul class="fn-clear">
                                                    <?php foreach ($pm_json['links'] as $links):?>
                                                        <?php if($links['link'] || $links['name']):?>
                                                            <li><a href="<?=$links['url']?>"><?=$links['name']?></a></li>
                                                        <?php endif;?>
                                                    <?php endforeach;?>
                                                </ul>
                                            </div>
                                            <div class="block3" style="width:210px;height:249px;overflow: hidden;">
                                                <a href="<?=$pm_json['banner1']['url']?>"><img
                                                            width="210" height="249" title="<?=$pm_json['banner1']['name']?>"
                                                            data-original="<?=$pm_json['banner1']['picimg']?>"
                                                            alt="<?=$pm_json['banner1']['name']?>"/></a>
                                            </div>
                                        </div>
                                        <div class="block block4" style="width:326px;height:360px;overflow: hidden;">
                                            <div class="blueberry">
                                                <ul class="slides">
                                                    <?php foreach ($pm_json['img_items1'] as $links):?>
                                                        <li><a href="<?=$links['url']?>"><img width="326" height="360" title="" data-original="<?=$links['picimg']?>" alt=""/></a></li>
                                                    <?php endforeach;?>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="block block5" style="width:220px;height:360px;">
                                            <div class="block6" style="width:220px;height:179px;overflow: hidden;"><a
                                                        href="<?=$pm_json['banner2']['url']?>"><img
                                                            width="220" height="179" title="<?=$pm_json['banner2']['name']?>"
                                                            data-original="<?=$pm_json['banner2']['picimg']?>"
                                                            alt="<?=$pm_json['banner2']['name']?>"/></a></div>
                                            <div class="block7" style="width:220px;height:180px;overflow: hidden;"><a
                                                        href="<?=$pm_json['banner3']['url']?>"><img
                                                            width="220" height="180" title="<?=$pm_json['banner3']['name']?>"
                                                            data-original="<?=$pm_json['banner3']['picimg']?>"
                                                            alt="<?=$pm_json['banner3']['name']?>"/></a></div>
                                        </div>
                                        <div class="block block8" style="width:220px;height:360px;">
                                            <div class="blueberry">
                                                <ul class="slides">
                                                    <?php foreach ($pm_json['img_items2'] as $links):?>
                                                        <li><a href="<?=$links['url']?>"><img width="220" height="360" title="" data-original="<?=$links['picimg']?>" alt=""/></a></li>
                                                    <?php endforeach;?>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="block block9" style="width:218px;height:360px;">
                                            <div class="block10" style="width:220px;height:179px;overflow: hidden;"><a
                                                        href="<?=$pm_json['banner4']['url']?>"><img
                                                            width="220" height="179" title="<?=$pm_json['banner4']['name']?>"
                                                            data-original="<?=$pm_json['banner4']['picimg']?>"
                                                            alt="<?=$pm_json['banner4']['name']?>"/></a></div>
                                            <div class="block11" style="width:220px;height:180px;overflow: hidden;"><a
                                                        href="<?=$pm_json['banner5']['url']?>"><img
                                                            width="220" height="180" title="<?=$pm_json['banner5']['name']?>"
                                                            data-original="<?=$pm_json['banner5']['picimg']?>"
                                                            alt="<?=$pm_json['banner5']['name']?>"/></a></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php elseif (1008 == $module_id):?>
                    <?php elseif (1009 == $module_id):?>

                        <div class="wrap floor-zoom2">
                            <div class="wrap floor fn-clear">
                                <div class="floor-list  m frame3 <?=$pm_json['setting']['className']?>">
                                    <div class="mt fn-clear">
                                        <div class="title"><span style='background: url("<?=$pm_json['floor']['picimg']?>");'></span><i class="J_floorId hide"><?=$floor_id_str?></i><i class="J_floorName"><?=$pm_json['floor']['name']?></i></div>
                                        <div class="tit_nav">
                                            <?php foreach ($pm_json['nav_links'] as $links):?>
                                                <?php if($links['link'] || $links['name']):?>
                                                    <a href="<?=$links['link']?>"><?=$links['name']?></a>
                                                <?php endif;?>
                                            <?php endforeach;?>
                                        </div>
                                    </div>
                                    <div class="mc fn-clear">
                                        <div class="block block18" style="width:280px;height:483px;">
                                            <div class="blueberry">
                                                <ul class="slides">
                                                    <?php foreach ($pm_json['img_items1'] as $links):?>
                                                        <li><a href="<?=$links['url']?>"><img width="280" height="483" title="" data-original="<?=$links['picimg']?>" alt=""/></a></li>
                                                    <?php endforeach;?>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="block block19" style="width:654px;height:483px;">
                                            <div class="block20" style="width:326px;height:241px;overflow: hidden;">
                                                <a href="<?=$pm_json['banner1']['url']?>"><img
                                                            width="326" height="241" title="<?=$pm_json['banner1']['name']?>"
                                                            data-original="<?=$pm_json['banner1']['picimg']?>"
                                                            alt="<?=$pm_json['banner1']['name']?>"/></a>
                                            </div>
                                            <div class="block21" style="width:326px;height:241px;overflow: hidden;">
                                                <a href="<?=$pm_json['banner2']['url']?>"><img
                                                            width="326" height="241" title="<?=$pm_json['banner2']['name']?>"
                                                            data-original="<?=$pm_json['banner2']['picimg']?>"
                                                            alt="<?=$pm_json['banner2']['name']?>"/></a>
                                            </div>
                                            <div class="block22" style="width:326px;height:241px;overflow: hidden;">
                                                <a href="<?=$pm_json['banner3']['url']?>"><img
                                                            width="326" height="241" title="<?=$pm_json['banner3']['name']?>"
                                                            data-original="<?=$pm_json['banner3']['picimg']?>"
                                                            alt="<?=$pm_json['banner3']['name']?>"/></a>
                                            </div>
                                            <div class="block23" style="width:326px;height:241px;overflow: hidden;">
                                                <a href="<?=$pm_json['banner4']['url']?>"><img
                                                            width="326" height="241" title="<?=$pm_json['banner4']['name']?>"
                                                            data-original="<?=$pm_json['banner4']['picimg']?>"
                                                            alt="<?=$pm_json['banner4']['name']?>"/></a>
                                            </div>
                                        </div>
                                        <div class="block block24" style="width:262px;height:483px;">
                                            <div class="block25" style="width:262px;height:120px;overflow: hidden;">
                                                <a href="<?=$pm_json['banner5']['url']?>"><img
                                                            width="262" height="120" title="<?=$pm_json['banner5']['name']?>"
                                                            data-original="<?=$pm_json['banner5']['picimg']?>"
                                                            alt="<?=$pm_json['banner5']['name']?>"/></a>
                                            </div>
                                            <div class="block26" style="width:262px;height:120px;overflow: hidden;">
                                                <a href="<?=$pm_json['banner6']['url']?>"><img
                                                            width="262" height="120" title="<?=$pm_json['banner6']['name']?>"
                                                            data-original="<?=$pm_json['banner6']['picimg']?>"
                                                            alt="<?=$pm_json['banner6']['name']?>"/></a>
                                            </div>
                                            <div class="block27" style="width:262px;height:120px;overflow: hidden;">
                                                <a href="<?=$pm_json['banner7']['url']?>"><img
                                                            width="262" height="120" title="<?=$pm_json['banner7']['name']?>"
                                                            data-original="<?=$pm_json['banner7']['picimg']?>"
                                                            alt="<?=$pm_json['banner7']['name']?>"/></a>
                                            </div>
                                            <div class="block28" style="width:262px;height:120px;overflow: hidden;">
                                                <a href="<?=$pm_json['banner8']['url']?>"><img
                                                            width="262" height="120" title="<?=$pm_json['banner8']['name']?>"
                                                            data-original="<?=$pm_json['banner8']['picimg']?>"
                                                            alt="<?=$pm_json['banner8']['name']?>"/></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php elseif (1102 == $module_id):?>
                        <!-- Baner bottom -->
                        <div class="row banner-bottom">
                            <div class="col-sm-6">
                                <div class="banner-boder-zoom">

                                    <a href="<?=$pm_json['banner1']['url']?>"><img alt="<?=@$pm_json['banner1']['name']?>" class="img-responsive" data-original="<?=img($pm_json['banner1']['picimg'], 570, 120)?>" /></a>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="banner-boder-zoom">
                                    <a href="<?=$pm_json['banner2']['url']?>"><img alt="<?=@$pm_json['banner2']['name']?>" class="img-responsive" data-original="<?=img($pm_json['banner2']['picimg'], 570, 120)?>" /></a>
                                </div>
                            </div>
                        </div>
                        <!-- end banner bottom -->
                    <?php elseif (1103 == $module_id):?>
                        <div class="block-group-banner-top">
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="item banner-img">
                                        <a href="<?=$pm_json['banner1']['url']?>"><img alt="<?=@$pm_json['banner1']['name']?>" class="img-responsive" data-original="<?=img($pm_json['banner1']['picimg'], 370, 200)?>" /></a>
                                    </div>
                                    <div class="item banner-img">
                                        <a href="<?=$pm_json['banner2']['url']?>"><img alt="<?=@$pm_json['banner2']['name']?>" class="img-responsive" data-original="<?=img($pm_json['banner2']['picimg'], 370, 370)?>" /></a>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="item banner-img">
                                        <a href="<?=$pm_json['banner3']['url']?>"><img alt="<?=@$pm_json['banner3']['name']?>" class="img-responsive" data-original="<?=img($pm_json['banner3']['picimg'], 370, 600)?>" /></a>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="item banner-img">
                                        <a href="<?=$pm_json['banner4']['url']?>"><img alt="<?=@$pm_json['banner4']['name']?>" class="img-responsive" data-original="<?=img($pm_json['banner4']['picimg'], 370, 370)?>" /></a>
                                    </div>
                                    <div class="item banner-img">
                                        <a href="<?=$pm_json['banner5']['url']?>"><img alt="<?=@$pm_json['banner5']['name']?>" class="img-responsive" data-original="<?=img($pm_json['banner5']['picimg'], 370, 200)?>" /></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif;?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>



        <div class="container">
            <div class="block-group-banner-top">
                <div class="row">
                    <div class="col-sm-4">
                        <div class="item banner-img">
                            <a href="#"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/b1.jpg" alt=""></a>
                        </div>
                        <div class="item banner-img">
                            <a href="#"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/b2.jpg" alt=""></a>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="item banner-img">
                            <a href="#"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/b3.jpg" alt=""></a>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="item banner-img">
                            <a href="#"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/b4.jpg" alt=""></a>
                        </div>
                        <div class="item banner-img">
                            <a href="#"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/b5.jpg" alt=""></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="block-tab-category14">
                <div class="head">
                    <span class="bar"><i class="fa fa-bars"></i></span>
                    <ul class="box-tabs nav-tab">
                        <li class="active"><a data-toggle="tab" href="#tab-1">All</a></li>
                        <li><a data-toggle="tab" href="#tab-2">Interior</a></li>
                        <li><a data-toggle="tab" href="#tab-1">Exterior</a></li>
                        <li><a data-toggle="tab" href="#tab-2">Light</a></li>
                        <li><a data-toggle="tab" href="#tab-1">Room</a></li>
                    </ul>
                    <a class="link-all" href="#">View all</a>
                </div>
                <div class="tab-container">
                    <div id="tab-1" class="tab-panel active">
                        <div class="row">
                            <div class="col-sm-4 col-md-3">
                                <div class="product-style4">
                                    <div class="product-thumb">
                                        <a href="#">
                                            <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p1.jpg" alt="">
                                            <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p12.jpg" alt="">
                                        </a>
                                        <div class="group-button-control">
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                        <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                    </div>
                                    <div class="product-info">
                                        <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$92.95</del>
                                </span>
                                    </div>
                                    <span class="status sale">Sale</span>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-3">
                                <div class="product-style4">
                                    <div class="product-thumb">
                                        <a href="#">
                                            <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p2.jpg" alt="">
                                            <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p11.jpg" alt="">
                                        </a>
                                        <div class="group-button-control">
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                        <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                    </div>
                                    <div class="product-info">
                                        <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$92.95</del>
                                </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-3">
                                <div class="product-style4">
                                    <div class="product-thumb">
                                        <a href="#">
                                            <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p3.jpg" alt="">
                                            <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p10.jpg" alt="">
                                        </a>
                                        <div class="group-button-control">
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                        <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                    </div>
                                    <div class="product-info">
                                        <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$92.95</del>
                                </span>
                                    </div>
                                    <span class="status new">New</span>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-3">
                                <div class="product-style4">
                                    <div class="product-thumb">
                                        <a href="#">
                                            <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p4.jpg" alt="">
                                            <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p9.jpg" alt="">
                                        </a>
                                        <div class="group-button-control">
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                        <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                    </div>
                                    <div class="product-info">
                                        <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$92.95</del>
                                </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-3">
                                <div class="product-style4">
                                    <div class="product-thumb">
                                        <a href="#">
                                            <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p5.jpg" alt="">
                                            <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p5.jpg" alt="">
                                        </a>
                                        <div class="group-button-control">
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                        <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                    </div>
                                    <div class="product-info">
                                        <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$92.95</del>
                                </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-3">
                                <div class="product-style4">
                                    <div class="product-thumb">
                                        <a href="#">
                                            <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p6.jpg" alt="">
                                            <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p7.jpg" alt="">
                                        </a>
                                        <div class="group-button-control">
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                        <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                    </div>
                                    <div class="product-info">
                                        <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$92.95</del>
                                </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-3">
                                <div class="product-style4">
                                    <div class="product-thumb">
                                        <a href="#">
                                            <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p7.jpg" alt="">
                                            <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p6.jpg" alt="">
                                        </a>
                                        <div class="group-button-control">
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                        <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                    </div>
                                    <div class="product-info">
                                        <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$92.95</del>
                                </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-3">
                                <div class="product-style4">
                                    <div class="product-thumb">
                                        <a href="#">
                                            <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p8.jpg" alt="">
                                            <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p5.jpg" alt="">
                                        </a>
                                        <div class="group-button-control">
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                        <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                    </div>
                                    <div class="product-info">
                                        <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$92.95</del>
                                </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-3">
                                <div class="product-style4">
                                    <div class="product-thumb">
                                        <a href="#">
                                            <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p9.jpg" alt="">
                                            <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p4.jpg" alt="">
                                        </a>
                                        <div class="group-button-control">
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                        <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                    </div>
                                    <div class="product-info">
                                        <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$92.95</del>
                                </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-3">
                                <div class="product-style4">
                                    <div class="product-thumb">
                                        <a href="#">
                                            <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p10.jpg" alt="">
                                            <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p4.jpg" alt="">
                                        </a>
                                        <div class="group-button-control">
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                        <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                    </div>
                                    <div class="product-info">
                                        <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$92.95</del>
                                </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-3">
                                <div class="product-style4">
                                    <div class="product-thumb">
                                        <a href="#">
                                            <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p11.jpg" alt="">
                                            <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p3.jpg" alt="">
                                        </a>
                                        <div class="group-button-control">
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                        <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                    </div>
                                    <div class="product-info">
                                        <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$92.95</del>
                                </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-3">
                                <div class="product-style4">
                                    <div class="product-thumb">
                                        <a href="#">
                                            <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p12.jpg" alt="">
                                            <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p2.jpg" alt="">
                                        </a>
                                        <div class="group-button-control">
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                        <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                    </div>
                                    <div class="product-info">
                                        <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$92.95</del>
                                </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="tab-2" class="tab-panel">
                        <div class="row">
                            <div class="col-sm-4 col-md-3">
                                <div class="product-style4">
                                    <div class="product-thumb">
                                        <a href="#">
                                            <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p5.jpg" alt="">
                                            <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p5.jpg" alt="">
                                        </a>
                                        <div class="group-button-control">
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                        <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                    </div>
                                    <div class="product-info">
                                        <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$92.95</del>
                                </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-3">
                                <div class="product-style4">
                                    <div class="product-thumb">
                                        <a href="#">
                                            <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p6.jpg" alt="">
                                            <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p7.jpg" alt="">
                                        </a>
                                        <div class="group-button-control">
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                        <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                    </div>
                                    <div class="product-info">
                                        <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$92.95</del>
                                </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-3">
                                <div class="product-style4">
                                    <div class="product-thumb">
                                        <a href="#">
                                            <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p7.jpg" alt="">
                                            <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p6.jpg" alt="">
                                        </a>
                                        <div class="group-button-control">
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                        <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                    </div>
                                    <div class="product-info">
                                        <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$92.95</del>
                                </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-3">
                                <div class="product-style4">
                                    <div class="product-thumb">
                                        <a href="#">
                                            <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p8.jpg" alt="">
                                            <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p5.jpg" alt="">
                                        </a>
                                        <div class="group-button-control">
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                        <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                    </div>
                                    <div class="product-info">
                                        <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$92.95</del>
                                </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-3">
                                <div class="product-style4">
                                    <div class="product-thumb">
                                        <a href="#">
                                            <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p9.jpg" alt="">
                                            <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p4.jpg" alt="">
                                        </a>
                                        <div class="group-button-control">
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                        <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                    </div>
                                    <div class="product-info">
                                        <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$92.95</del>
                                </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-3">
                                <div class="product-style4">
                                    <div class="product-thumb">
                                        <a href="#">
                                            <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p10.jpg" alt="">
                                            <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p4.jpg" alt="">
                                        </a>
                                        <div class="group-button-control">
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                        <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                    </div>
                                    <div class="product-info">
                                        <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$92.95</del>
                                </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-3">
                                <div class="product-style4">
                                    <div class="product-thumb">
                                        <a href="#">
                                            <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p11.jpg" alt="">
                                            <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p3.jpg" alt="">
                                        </a>
                                        <div class="group-button-control">
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                        <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                    </div>
                                    <div class="product-info">
                                        <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$92.95</del>
                                </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-3">
                                <div class="product-style4">
                                    <div class="product-thumb">
                                        <a href="#">
                                            <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p12.jpg" alt="">
                                            <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p2.jpg" alt="">
                                        </a>
                                        <div class="group-button-control">
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                        <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                    </div>
                                    <div class="product-info">
                                        <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$92.95</del>
                                </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="section-block-deal">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12 col-md-7 col-lg-8"></div>
                    <div class="col-sm-12 col-md-5 col-lg-4">
                        <div class="block-deal">
                            <h3 class="title">deal of the week</h3>
                            <span class="countdown-lastest" data-y="2218" data-m="1" data-d="1" data-h="00" data-i="00" data-s="00"></span>
                            <h4 class="product-name">Tomas Kral at Maison & Objet</h4>
                            <div class="desc">Donec bibendum dolor at ante. Proin neque dui, pre tium quis fringilla ut, sodales sed.</div>
                            <span class="price">
                        <ins>$58.99</ins>
                        <del>$98.00</del>
                    </span>
                            <a href="#" class="btn-add-to-cart">Add to cart</a>
                            <a href="#" class="wishlist">wishlist</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="block-top-brands2">
                <h2 class="title">Top Brands</h2>
                <div class="list-brands owl-carousel" data-dots="false" data-nav="true" data-loop="false" data-margin="25" data-responsive='{"0":{"items":2},"480":{"items":3},"600":{"items":5},"1000":{"items":7}}'>
                    <a class="tab-nav active" href="#brand1"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/brand1.jpg" alt=""></a>
                    <a class="tab-nav" href="#brand2"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/brand2.jpg" alt=""></a>
                    <a class="tab-nav" href="#brand1"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/brand3.jpg" alt=""></a>
                    <a class="tab-nav" href="#brand2"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/brand4.jpg" alt=""></a>
                    <a class="tab-nav" href="#brand1"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/brand5.jpg" alt=""></a>
                    <a class="tab-nav" href="#brand2"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/brand6.jpg" alt=""></a>
                    <a class="tab-nav" href="#brand1"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/brand3.jpg" alt=""></a>
                    <a class="tab-nav" href="#brand1"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/brand5.jpg" alt=""></a>
                    <a class="tab-nav" href="#brand2"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/brand6.jpg" alt=""></a>
                    <a class="tab-nav" href="#brand1"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/brand3.jpg" alt=""></a>
                </div>
                <div class="tab-container brand-products">
                    <div id="brand1" class="tab-panel active">
                        <ul class="list-bran-product owl-carousel" data-dots="false" data-nav="true" data-loop="true" data-margin="30" data-responsive='{"0":{"items":1},"480":{"items":2},"600":{"items":3},"1000":{"items":4}}'>
                            <li class="product-style4">
                                <div class="product-thumb">
                                    <a href="#">
                                        <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p1.jpg" alt="">
                                        <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p12.jpg" alt="">
                                    </a>
                                    <div class="group-button-control">
                                        <a class="wishlist" href="#">Wishlist</a>
                                        <a class="compare" href="#">Compare</a>
                                        <a class="quickview" href="#">Quickview</a>
                                    </div>
                                    <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                </div>
                                <div class="product-info">
                                    <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                    <span class="price">
                                <ins>$86.95</ins>
                                <del>$92.95</del>
                            </span>
                                </div>
                                <span class="status sale">Sale</span>
                            </li>
                            <li class="product-style4">
                                <div class="product-thumb">
                                    <a href="#">
                                        <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p2.jpg" alt="">
                                        <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p11.jpg" alt="">
                                    </a>
                                    <div class="group-button-control">
                                        <a class="wishlist" href="#">Wishlist</a>
                                        <a class="compare" href="#">Compare</a>
                                        <a class="quickview" href="#">Quickview</a>
                                    </div>
                                    <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                </div>
                                <div class="product-info">
                                    <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                    <span class="price">
                                <ins>$86.95</ins>
                                <del>$92.95</del>
                            </span>
                                </div>
                                <span class="status sale">Sale</span>
                            </li>
                            <li class="product-style4">
                                <div class="product-thumb">
                                    <a href="#">
                                        <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p3.jpg" alt="">
                                        <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p10.jpg" alt="">
                                    </a>
                                    <div class="group-button-control">
                                        <a class="wishlist" href="#">Wishlist</a>
                                        <a class="compare" href="#">Compare</a>
                                        <a class="quickview" href="#">Quickview</a>
                                    </div>
                                    <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                </div>
                                <div class="product-info">
                                    <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                    <span class="price">
                                <ins>$86.95</ins>
                                <del>$92.95</del>
                            </span>
                                </div>
                            </li>
                            <li class="product-style4">
                                <div class="product-thumb">
                                    <a href="#">
                                        <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p4.jpg" alt="">
                                        <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p9.jpg" alt="">
                                    </a>
                                    <div class="group-button-control">
                                        <a class="wishlist" href="#">Wishlist</a>
                                        <a class="compare" href="#">Compare</a>
                                        <a class="quickview" href="#">Quickview</a>
                                    </div>
                                    <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                </div>
                                <div class="product-info">
                                    <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                    <span class="price">
                                <ins>$86.95</ins>
                                <del>$92.95</del>
                            </span>
                                </div>
                            </li>
                            <li class="product-style4">
                                <div class="product-thumb">
                                    <a href="#">
                                        <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p5.jpg" alt="">
                                        <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p8.jpg" alt="">
                                    </a>
                                    <div class="group-button-control">
                                        <a class="wishlist" href="#">Wishlist</a>
                                        <a class="compare" href="#">Compare</a>
                                        <a class="quickview" href="#">Quickview</a>
                                    </div>
                                    <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                </div>
                                <div class="product-info">
                                    <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                    <span class="price">
                                <ins>$86.95</ins>
                                <del>$92.95</del>
                            </span>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div id="brand2" class="tab-panel">
                        <ul class="list-bran-product owl-carousel" data-dots="false" data-nav="true" data-loop="true" data-margin="30" data-responsive='{"0":{"items":1},"480":{"items":2},"600":{"items":3},"1000":{"items":4}}'>
                            <li class="product-style4">
                                <div class="product-thumb">
                                    <a href="#">
                                        <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p3.jpg" alt="">
                                        <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p10.jpg" alt="">
                                    </a>
                                    <div class="group-button-control">
                                        <a class="wishlist" href="#">Wishlist</a>
                                        <a class="compare" href="#">Compare</a>
                                        <a class="quickview" href="#">Quickview</a>
                                    </div>
                                    <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                </div>
                                <div class="product-info">
                                    <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                    <span class="price">
                                <ins>$86.95</ins>
                                <del>$92.95</del>
                            </span>
                                </div>
                            </li>
                            <li class="product-style4">
                                <div class="product-thumb">
                                    <a href="#">
                                        <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p4.jpg" alt="">
                                        <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p9.jpg" alt="">
                                    </a>
                                    <div class="group-button-control">
                                        <a class="wishlist" href="#">Wishlist</a>
                                        <a class="compare" href="#">Compare</a>
                                        <a class="quickview" href="#">Quickview</a>
                                    </div>
                                    <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                </div>
                                <div class="product-info">
                                    <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                    <span class="price">
                                <ins>$86.95</ins>
                                <del>$92.95</del>
                            </span>
                                </div>
                            </li>
                            <li class="product-style4">
                                <div class="product-thumb">
                                    <a href="#">
                                        <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p5.jpg" alt="">
                                        <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p8.jpg" alt="">
                                    </a>
                                    <div class="group-button-control">
                                        <a class="wishlist" href="#">Wishlist</a>
                                        <a class="compare" href="#">Compare</a>
                                        <a class="quickview" href="#">Quickview</a>
                                    </div>
                                    <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                </div>
                                <div class="product-info">
                                    <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                    <span class="price">
                                <ins>$86.95</ins>
                                <del>$92.95</del>
                            </span>
                                </div>
                            </li>
                            <li class="product-style4">
                                <div class="product-thumb">
                                    <a href="#">
                                        <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p1.jpg" alt="">
                                        <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p12.jpg" alt="">
                                    </a>
                                    <div class="group-button-control">
                                        <a class="wishlist" href="#">Wishlist</a>
                                        <a class="compare" href="#">Compare</a>
                                        <a class="quickview" href="#">Quickview</a>
                                    </div>
                                    <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                </div>
                                <div class="product-info">
                                    <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                    <span class="price">
                                <ins>$86.95</ins>
                                <del>$92.95</del>
                            </span>
                                </div>
                                <span class="status sale">Sale</span>
                            </li>
                            <li class="product-style4">
                                <div class="product-thumb">
                                    <a href="#">
                                        <img class="primary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p2.jpg" alt="">
                                        <img class="secondary_image" data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p11.jpg" alt="">
                                    </a>
                                    <div class="group-button-control">
                                        <a class="wishlist" href="#">Wishlist</a>
                                        <a class="compare" href="#">Compare</a>
                                        <a class="quickview" href="#">Quickview</a>
                                    </div>
                                    <a href="#" class="btn-add-to-cart">Add to Cart</a>
                                </div>
                                <div class="product-info">
                                    <h4 class="product-name"><a href="#">Smart Classic Chair</a></h4>
                                    <span class="price">
                                <ins>$86.95</ins>
                                <del>$92.95</del>
                            </span>
                                </div>
                                <span class="status sale">Sale</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="block-newsletter">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="subscribe-form">
                            <div class="block-title">
                                Newsletter
                            </div>
                            <div class="form-subscribe-header">
                                <label for="article-list">Subscribe to our article-lists and dont miss our exclusive offers and promotions.</label>
                            </div>
                            <div class="input-box">
                                <input type="text" name="email" id="article-list" title="Sign up for our article-list" class="input-text required-entry validate-email" placeholder="Your email adress ...">
                                <div class="actions">
                                    <button type="submit" title="subscrible" class="button">
                                        <span>subscrible</span></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-12 col-md-4">
                    <div class="block-static">
                        <h3 class="title"><span>best seller</span></h3>
                        <div class="block-static-products owl-carousel" data-dots="false" data-nav="true" data-loop="true" data-items="1">
                            <ul class="list">
                                <li>
                                    <div class="product-thumb">
                                        <a href="#"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p13.jpg" alt=""></a>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name"><a href="#">Smart Classic Chair</a></h3>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$100.95</del>
                                </span>
                                        <div class="group-button-control">
                                            <a class="btn-add-to-cart" href="#">Add to cart</a>
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="product-thumb">
                                        <a href="#"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p14.jpg" alt=""></a>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name"><a href="#">Smart Classic Chair</a></h3>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$100.95</del>
                                </span>
                                        <div class="group-button-control">
                                            <a class="btn-add-to-cart" href="#">Add to cart</a>
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="product-thumb">
                                        <a href="#"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p14.jpg" alt=""></a>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name"><a href="#">Smart Classic Chair</a></h3>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$100.95</del>
                                </span>
                                        <div class="group-button-control">
                                            <a class="btn-add-to-cart" href="#">Add to cart</a>
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                            <ul class="list">
                                <li>
                                    <div class="product-thumb">
                                        <a href="#"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p13.jpg" alt=""></a>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name"><a href="#">Smart Classic Chair</a></h3>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$100.95</del>
                                </span>
                                        <div class="group-button-control">
                                            <a class="btn-add-to-cart" href="#">Add to cart</a>
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="product-thumb">
                                        <a href="#"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p14.jpg" alt=""></a>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name"><a href="#">Smart Classic Chair</a></h3>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$100.95</del>
                                </span>
                                        <div class="group-button-control">
                                            <a class="btn-add-to-cart" href="#">Add to cart</a>
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="product-thumb">
                                        <a href="#"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p14.jpg" alt=""></a>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name"><a href="#">Smart Classic Chair</a></h3>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$100.95</del>
                                </span>
                                        <div class="group-button-control">
                                            <a class="btn-add-to-cart" href="#">Add to cart</a>
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="block-static">
                        <h3 class="title"><span>New Arrival</span></h3>
                        <div class="block-static-products owl-carousel" data-dots="false" data-nav="true" data-loop="true" data-items="1">
                            <ul class="list">
                                <li>
                                    <div class="product-thumb">
                                        <a href="#"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p14.jpg" alt=""></a>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name"><a href="#">Smart Classic Chair</a></h3>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$100.95</del>
                                </span>
                                        <div class="group-button-control">
                                            <a class="btn-add-to-cart" href="#">Add to cart</a>
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="product-thumb">
                                        <a href="#"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p15.jpg" alt=""></a>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name"><a href="#">Smart Classic Chair</a></h3>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$100.95</del>
                                </span>
                                        <div class="group-button-control">
                                            <a class="btn-add-to-cart" href="#">Add to cart</a>
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="product-thumb">
                                        <a href="#"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p16.jpg" alt=""></a>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name"><a href="#">Smart Classic Chair</a></h3>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$100.95</del>
                                </span>
                                        <div class="group-button-control">
                                            <a class="btn-add-to-cart" href="#">Add to cart</a>
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                            <ul class="list">
                                <li>
                                    <div class="product-thumb">
                                        <a href="#"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p14.jpg" alt=""></a>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name"><a href="#">Smart Classic Chair</a></h3>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$100.95</del>
                                </span>
                                        <div class="group-button-control">
                                            <a class="btn-add-to-cart" href="#">Add to cart</a>
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="product-thumb">
                                        <a href="#"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p15.jpg" alt=""></a>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name"><a href="#">Smart Classic Chair</a></h3>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$100.95</del>
                                </span>
                                        <div class="group-button-control">
                                            <a class="btn-add-to-cart" href="#">Add to cart</a>
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="product-thumb">
                                        <a href="#"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p16.jpg" alt=""></a>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name"><a href="#">Smart Classic Chair</a></h3>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$100.95</del>
                                </span>
                                        <div class="group-button-control">
                                            <a class="btn-add-to-cart" href="#">Add to cart</a>
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="block-static">
                        <h3 class="title"><span>On sale</span></h3>
                        <div class="block-static-products owl-carousel" data-dots="false" data-nav="true" data-loop="true" data-items="1">
                            <ul class="list">
                                <li>
                                    <div class="product-thumb">
                                        <a href="#"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p17.jpg" alt=""></a>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name"><a href="#">Smart Classic Chair</a></h3>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$100.95</del>
                                </span>
                                        <div class="group-button-control">
                                            <a class="btn-add-to-cart" href="#">Add to cart</a>
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="product-thumb">
                                        <a href="#"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p18.jpg" alt=""></a>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name"><a href="#">Smart Classic Chair</a></h3>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$100.95</del>
                                </span>
                                        <div class="group-button-control">
                                            <a class="btn-add-to-cart" href="#">Add to cart</a>
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="product-thumb">
                                        <a href="#"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p19.jpg" alt=""></a>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name"><a href="#">Smart Classic Chair</a></h3>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$100.95</del>
                                </span>
                                        <div class="group-button-control">
                                            <a class="btn-add-to-cart" href="#">Add to cart</a>
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                            <ul class="list">
                                <li>
                                    <div class="product-thumb">
                                        <a href="#"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p13.jpg" alt=""></a>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name"><a href="#">Smart Classic Chair</a></h3>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$100.95</del>
                                </span>
                                        <div class="group-button-control">
                                            <a class="btn-add-to-cart" href="#">Add to cart</a>
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="product-thumb">
                                        <a href="#"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p14.jpg" alt=""></a>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name"><a href="#">Smart Classic Chair</a></h3>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$100.95</del>
                                </span>
                                        <div class="group-button-control">
                                            <a class="btn-add-to-cart" href="#">Add to cart</a>
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="product-thumb">
                                        <a href="#"><img data-original="//shop.xunyoutest.com/demodata/assets/data/option14/p14.jpg" alt=""></a>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-name"><a href="#">Smart Classic Chair</a></h3>
                                        <span class="price">
                                    <ins>$86.95</ins>
                                    <del>$100.95</del>
                                </span>
                                        <div class="group-button-control">
                                            <a class="btn-add-to-cart" href="#">Add to cart</a>
                                            <a class="wishlist" href="#">Wishlist</a>
                                            <a class="compare" href="#">Compare</a>
                                            <a class="quickview" href="#">Quickview</a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>



    <!-- servives -->
    <div class="container mb20">
        <div class="service ">
            <?php foreach ($data['contract'] as $contract_row):?>
                <div class="col-xs-6 col-sm-3 service-item">
                    <div class="icon">
                        <img alt="services" data-original="<?=$contract_row['contract_type_icon']?>" />
                    </div>
                    <div class="info">
                        <a href="<?=$contract_row['contract_type_url']?>"><h3><?=$contract_row['contract_type_name']?></h3></a>
                        <span style="height:25px;line-height: 25px;"><?=$contract_row['contract_type_text']?></span>
                    </div>
                </div>
            <?php endforeach;?>
        </div>
    </div>
    <!-- end services -->

    <!-- 左侧楼层定位 _start-->
    <div class="elevator">
        <div class="elevator-floor">
        </div>
    </div>
<?php if (s('_pjax')):?>
    <script>
        if ($('body').hasClass('home'))
        {
            var width = $(window).width();

            $('#nav-top-menu').find('.vertical-menu-content').removeAttr('style');
            if (width > 1024)
            {
                $('#nav-top-menu').find('.vertical-menu-content').show();
                $('.home #header').find('.vertical-menu-content').show();
            }
            else
            {
                $('#nav-top-menu').find('.vertical-menu-content').hide();
            }

            $('#nav-top-menu').find('.vertical-menu-content').removeAttr('style');

            initFloor()
        }
    </script>
<?php endif;?>