<div class="uc-content">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('我的足迹')?></span>
        </div>
        <!-- ./breadcrumb -->
    </div>
</div>

<div class="uc-content">
    <div class="container">
        <!-- row -->
        <div class="row">
            <!-- Left colunm -->
            <?php $this->userLeftWidgets(); ?>
            <!-- ./left colunm -->

            <!-- Center colunm-->
            <div class="center_column col-xs-12 col-sm-9">
                <!-- view-product-list-->
                <div class="uc-box uc-main-box">
                    <div class="uc-content-box">
                        <div class="box-hd">
                            <h1 class="title"><?= __('我的足迹')?></h1>
                        </div>

                        <div class="category">
                            <ul class="row product-list grid" style="margin: 0 -5px 0;height: auto;" >
                                <?php if ($data['items']):?>
                                    <?php foreach($data['items'] as $item):?>
                                        <li class="col-xs-6 col-sm-6 col-md-4" style="position: relative;float: left;width: 229px;height: 253px;background: #fff;margin: 0 5px 10px;" >
                                            <div class="product-container" style="width: 157px;display: block;width: 100%;height: 100%" >
                                                <div class="left-block" style="width: 170px;height: 151px;margin: 19px 13px 18px;" >
                                                    <a href="<?=url('Product', 'detail', '', 'item_id='.$item['item_id'])?>">
<!--                                                        <img class="img-responsive" alt="--><?//=__('商品图片')?><!--" src="--><?//=@img($item['product_image'], 258, 320) ?><!--" />-->
                                                        <img src="<?php echo $item['product_image']; ?>" alt="<?=__('商品图片')?>" style="height: 170px;width:170px" class="img-responsive" >
                                                   
                                                    </a>
                                                    <div class="quick-view">
                                                        <a title="Add to my wishlist" class="heart item" data-item_id="<?=$item['item_id']?>" href="#"></a>
                                                        <a title="Add to compare" class="compare" href="#"></a>
                                                        <a title="Quick view" class="search fancybox.ajax" href="<?=url('Product', 'quick', '', 'item_id='.$item['item_id'])?>" data-type="ajax" data-src="<?=url('Product', 'quick', '', sprintf('item_id=%d&_pjax=1', $item['item_id']))?>"></a>
                                                    </div>
                                                    <!-- <div class="add-to-cart">
                                                        <a title="<?=__('加入购物车')?>" data-item_id="<?=$item['item_id']?>" href="#add"><?=__('加入购物车')?></a>
                                                    </div> -->
                                                </div>
                                                <div class="right-block" style="clear: both;padding: 0 16px 0;/* height: 17px; */line-height: 24px;" >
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
                                            <h3><?=__('暂无您的浏览记录')?></h3>
                                            <p><?=__('可以去看看哪些想要买的')?></p>
                                            <a href="<?=url()?>" class="btn"><?=__('随便逛逛')?></a>
                                        </header>
                                    </div>
                                <?php endif;?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ./ Center colunm -->
        </div>
    </div>
</div>

