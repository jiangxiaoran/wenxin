<?php if($data['goods_type'] == ""):?>
<div class="owl-carousel owl-best-sell" data-loop="true" data-nav = "false" data-margin = "0" data-autoplayTimeout="1000" data-autoplay="true" data-autoplayHoverPause = "true" data-items="1">
    <ul class="products-block best-sell">
        <?php foreach ($data['items'] as $item):?>
        <li>
            <div class="products-block-left">
                <a href="<?=url('Product', 'detail', '', 'item_id='.$item['item_id'])?>">
                    <img src="<?=img($item['product_image'], 75)?>" alt="<?=$item['product_name']?>">
                </a>
            </div>
            <div class="products-block-right">
                <p class="product-name">
                    <a href="<?=url('Product', 'detail', '', 'item_id='.$item['item_id'])?>"><?=$item['product_name']?></a>
                </p>
                <p class="product-price"><?=$item['product_unit_price']?></p>
                
                <!--
                <p class="product-star">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star-half-o"></i>
                </p>
                -->
            </div>
        </li>
        <?php endforeach;?>
    </ul>
</div>
<?php endif; ?>

<?php if($data['goods_type'] == 1):?>
<ul class="goods-list">
    <?php foreach ($data['items'] as $item):?>
    <li>
        <a class="item" href="<?=url('Product', 'detail', '', 'item_id='.$item['item_id'])?>">
            <div class="g-img"><img src="<?=img($item['product_image'], 160)?>" alt="<?=$item['product_name']?>"></div>
            <div class="g-name"><?=$item['product_name']?></div>
            <div class="g-price">￥<?=$item['product_unit_price']?></div>
        </a>
    </li>
    <?php endforeach;?>
</ul>
<?php endif; ?>