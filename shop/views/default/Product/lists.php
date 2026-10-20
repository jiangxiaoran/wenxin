<style>
.image_list .image_item{
	height: 50px;
    width: auto;
    margin: auto;
    display: block;
}
.shop_name {
    display: block;
    margin-bottom: 6px;
    font-size: 12px;
    color: #999;
    padding: 0 3px;
    line-height: 20px;
}
</style>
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

function cal_url($assist_id, $assist_item_id,$brand_id = 0 )
{
    $query_row = $_GET;
    
    unset($query_row['ctl']);
    unset($query_row['met']);
    unset($query_row['typ']);
    unset($query_row['_pjax']);

    if( $assist_id ){
    	$query_row['assist'][$assist_id] = $assist_item_id;
    }
    
    
    if( $brand_id ){
    	$query_row['brand_id'] = $brand_id;
    }
    
    return url('Product', 'lists', null, '', $query_row);
}


function cal_remove_url($assist_id = 0 ,$brand_id = 0 )
{
    $query_row = $_GET;
    
    unset($query_row['ctl']);
    unset($query_row['met']);
    unset($query_row['typ']);
    unset($query_row['_pjax']);
    
    if( $assist_id ){
    	unset($query_row['assist'][$assist_id]);
    }
    
    
    if( $brand_id ){
    	unset($query_row['brand_id']);
    }
    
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
	<div class="wrap clearfix">
		<div class="filter_con">
			<?php if ((isset($_GET['assist']) && $_GET['assist'] ) || (isset($_GET['brand_id']) && $_GET['brand_id'] ) ): ?>
				<div class="filter_con_sel">
					<dl class="filter_list selected_list clearfix">
						<dt><?=__('已选')?>：</dt>
						<dd>
							<?php foreach ($_GET['assist'] as $assist_id=>$assist_item_id):?>
							<a  data-pjax="#page-container"  href="<?=cal_remove_url($assist_id)?>"><?=$data['assist'][$assist_id]['assist_name']?>：<?=$data['assist'][$assist_id]['item'][$assist_item_id]['assist_item_name']?><i class="iconfont icon-close"></i></a>
								<?php unset($data['assist'][$assist_id]); ?>
							<?php endforeach; ?>

							<?php if( $data['brand'][$_GET['brand_id']] ): ?>
							<a  data-pjax="#page-container"  href="<?=cal_remove_url(0,$_GET['brand_id'])?>"><?=__('品牌')?>：<?=$data['brand'][$_GET['brand_id']]['brand_name']?><i class="iconfont icon-close"></i></a>
								<?php unset($data['brand']); ?>

							<?php endif; ?>
						</dd>
					</dl>
				</div>
			<?php endif; ?>
		
			<?php if ($data['cat_child']):?>
				<div class="filter_con_wrap">
					<dl class="filter_list clearfix">
						<dt><?=__('分类')?>：</dt>						
						<dd><?php foreach ($data['cat_child'] as $category_row):?><a  data-pjax="#page-container"  href="<?=url('Product', 'lists', null, '', array('category_id'=>$category_row['category_id']))?>"><?=$category_row['category_name']?></a><?php endforeach; ?></dd>						
					</dl>
				</div>
			<?php endif; ?>

			<?php if ($data['brand']):?>
				<div class="filter_con_wrap">
					<dl class="filter_list clearfix">
						<dt><?=__('品牌')?>：</dt>						
						<dd class="image_list">
							<?php foreach ($data['brand'] as $brand_key=>$brand_item):?>
                                <?php if (isset($_GET['brand_id']) && $_GET['brand_id']==$brand_item['brand_id']):?>
                                    <a class="active">
                                        <img class="image_item" src="<?=$brand_item['brand_image']?>"  title="<?=$brand_item['brand_name']?>"/>
                                    </a>
                                <?php else: ?>
                                    <a  data-pjax="#page-container" href="<?=cal_url(0, 0,$brand_item['brand_id'])?>">
                                        <img class="image_item" src="<?=$brand_item['brand_image']?>"  title="<?=$brand_item['brand_name']?>"/>
                                    </a>
                                <?php endif; ?>
						    <?php endforeach; ?>
							<div class="sel_more hidden"><?=__('更多')?><i class="iconfont icon-jiantou-down"></i></div>

						</dd>						
					</dl>
				</div>
			<?php endif; ?>
			
			<?php $i = 1; ?>
			<?php foreach ($data['assist'] as $assist_id=>$assist):?>
				<div class="filter_con_wrap" <?php if($i>3):?> style="display:none;" <?php endif; ?> >
					<dl class="filter_list clearfix">
						<dt><?=$assist['assist_name']?>：</dt>
						<dd>							
						<?php foreach ($assist['item'] as $assist_item_id=>$assist_item):?>
							<?php if (isset($_GET['assist'][$assist_id]) && $_GET['assist'][$assist_id]==$assist_item_id):?><dd class="active"><?=$assist_item['assist_item_name']?></dd><?php else: ?><a  data-pjax="#page-container" href="<?=cal_url($assist_id, $assist_item_id)?>"><?=$assist_item['assist_item_name']?></a><?php endif; ?>
						<?php endforeach; ?>
						<div class="sel_more hidden"><?=__('更多')?><i class="iconfont icon-jiantou-down"></i></div>
						</dd>
					</dl>
				</div>
				<?php $i++; ?>
			<?php endforeach; ?>
			
			<?php if($i>3): ?>
			<div class="more_filter">
				<span class="sm_wrap"><em id='sm_txt'><?=__('查看更多选项')?></em>&nbsp;&nbsp;<i class="iconfont icon-jiantou-down"></i></span>
			</div>
			<?php endif; ?>
		</div>
	</div>

	<div class="lists wrap clearfix">
		<div class="left_rec">
			<h4><?=__('热卖商品')?></h4>
			<ul>
				<?php foreach ($data['hot_goods']['items'] as $item): ?>
				<li>
					<div class="p-img">
						<a  class="item_link" data-pjax="#page-container"  href="<?= url('Product', 'detail', '','item_id=' . $item['item_id']) ?>">
							<img class="img-responsive" data-original="<?=img($item['product_image'], 268, 268)?>"/>
						</a>
					</div>
					<div class="p-price">
						<strong><em>¥</em><i><?=@$item['product_unit_price'] ?></i></strong>
					</div>
					<div class="p-name">
						<a data-pjax="#page-container"  href="<?= url('Product', 'detail', '','item_id=' . $item['item_id']) ?>"><?= @$item['product_name'] ?></a>
					</div>
				</li>
				<?php endforeach; ?>
			</ul>
		</div>
	
		<div class="right_goods">
			<div class="orderby clearfix">
				<ul>
					<li class="<?=(s('sidx')=='product_sale_num' ? 'active' : '')?> <?=(s('sidx')=='' ? 'active' : '')?>"><a data-pjax="#page-container"  href="<?=srot_url('product_sale_num', 'DESC')?>" rel="nofollow" ><?=__('热销')?><b></b></a></li>
					<li class="<?=(s('sidx')=='product_unit_price' ? 'active' : '')?>"><a data-pjax="#page-container"  href="<?=srot_url('product_unit_price', (s('sidx')=='product_unit_price' && s('sord') != 'DESC' ? 'DESC' : 'ASC'))?>" rel="nofollow"><?=__('价格')?>&nbsp;<?php if(s(sord) == 'ASC'): ?><i class="iconfont icon-jiantou-up"></i><?php else:?><i class="iconfont icon-jiantou-down"></i><?php endif?></a></li>
					<li class="<?=(s('sidx')=='product_favorite_num' ? 'active' : '')?>"><a data-pjax="#page-container"  href="<?=srot_url('product_favorite_num', 'DESC')?>" rel="nofollow"><?=__('人气')?><b></b></a></li>
					<li class="<?=(s('sidx')=='product_add_time' ? 'active' : '')?>"><a data-pjax="#page-container"  href="<?=srot_url('product_add_time', 'DESC')?>" rel="nofollow"><?=__('上新')?><b></b></a></li>
					</li>
					<li><a data-pjax="#page-container"  href="<?=multi_url('activity_type_ids', r('activity_type_ids') ? '' : StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT)?>"><label><input type="checkbox" <?=(r('activity_type_ids') ? 'checked' : '')?> />&nbsp;&nbsp;<?=__('仅显示特惠商品')?></label></a>
					</li>
					<li><a data-pjax="#page-container"  href="<?=multi_url('product_stock_status', s('product_stock_status') ? '' : '1')?>"><label><input type="checkbox" <?=(s('product_stock_status') ? 'checked' : '')?> />&nbsp;&nbsp;<?=__('仅显示有货商品')?></label></a>
					</li>
				</ul>
			</div>
			
			<div class="center_column clearfix" id="center_column">
				<?php if ($data['items']):?>
				<!-- view-product-list-->
				<div id="view-product-list" class="view-product-list clearfix">
					<ul class="goods_list">
						<?php foreach ($data['items'] as $item): ?>
<!--                        --><?php //echo $item['item_quantity']; ?>
                        <?php if( s("product_stock_status")==1 && $item['item_quantity']!=0 ): ?>
						<li class="goods_item">
							<div class="goods_wrap">
								<div class="p-img">

									<a  class="item_link"  href="<?= url('Product', 'detail', '',
											'item_id=' . $item['item_id']) ?>">
										<img class="img-responsive" data-original="<?=img($item['product_image'], 268, 268)?>"/>
									</a>
								</div>
								<div class="p-name">
									<a data-pjax="#page-container"  href="<?= url('Product', 'detail', '','item_id=' . $item['item_id']) ?>"><?= @$item['product_name'] ?></a>
								</div>
                                <div class="store-item">
                                    <a title="<?=@$item['store_name'] ?>" target="_blank" href="<?= url('Store', 'get', '','store_id=' . $item['store_id']) ?>" class="shop_name"><?=@$item['store_name'] ?></a>
                                </div>

								<div class="p-price">
									<span class="now_price"><i>¥</i><span><?=@$item['product_unit_price'] ?></span></span>
									<span class="cart add-to-cart"><a title="<?=__('加入购物车')?>" href="#add" data-item_id="<?=$item['item_id']?>"><?=__('加入购物车')?></a></span>
								</div>
								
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
						</li>
                        <?php elseif(s("product_stock_status")!=1): ?>
                                <li class="goods_item">
                                    <div class="goods_wrap">
                                        <div class="p-img">

                                            <a  class="item_link"  href="<?= url('Product', 'detail', '',
                                                'item_id=' . $item['item_id']) ?>">
                                                <img class="img-responsive" data-original="<?=img($item['product_image'], 268, 268)?>"/>
                                            </a>
                                        </div>
                                        <div class="p-name">
                                            <a data-pjax="#page-container"  href="<?= url('Product', 'detail', '','item_id=' . $item['item_id']) ?>"><?= @$item['product_name'] ?></a>
                                        </div>

                                        <div class="store-item">
                                            <a title="<?=@$item['store_name'] ?>" target="_blank" href="<?= url('Store', 'get', '','store_id=' . $item['store_id']) ?>" class="shop_name"><?=@$item['store_name'] ?></a>
                                        </div>
                                        <div class="p-price">
                                            <span class="now_price"><i>¥</i><span><?=@$item['product_unit_price'] ?></span></span>
                                            <span class="cart add-to-cart"><a title="<?=__('加入购物车')?>" href="#add" data-item_id="<?=$item['item_id']?>"><?=__('加入购物车')?></a></span>
                                        </div>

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
                                </li>
                        <?php endif; ?>
						<?php endforeach; ?>
					</ul>
				</div>
				
				<div class="sortPagiBar">
					<div class="bottom-pagination">
						<nav>
							<?php
							$tmp = $_GET;
							$item=$_POST;
							if($item['keywords'])
                            {
                                $tmp['keywords']=$item['keywords'];
                            }
//echo "<pre>";print_r($tmp);die;
							unset($tmp['page']);
							echo Zero_Page::multipage($data['total'], $data['page'], $tmp);
							?>
						</nav>
					</div>
				</div>
				<?php else:?>
					<div class="no_content"><p><?=__('对不起，对应商品分类或筛选组合下没有商品!')?></p></div>
				<?php endif;?>
			</div>
		</div>
	</div>
	
<script>  
    <?php
    $keyword = s('keyword', s('keywords'));
    ?>
    window.SEARCH_WORDS = "<?=($keyword ? $keyword : '') ?>";
</script>
<?php $this->lazyJs('jquery-ui.min', true) ?>
<?php $this->lazyJs('list') ?>