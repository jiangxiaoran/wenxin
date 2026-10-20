<div class="uc-content">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('商品收藏')?></span>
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
                        <h1 class="title"><?=__('商品收藏')?></h1>
                    </div>

                    <div class="category">
                    <ul class="row product-list grid">
                        <?php if(!empty($data['items'])){?>
                        <?php foreach($data['items'] as $item):?>
                                <li class="col-xs-6 col-sm-6 col-md-4">
                                    <div class="product-container">
                                        <div class="left-block">
                                            <a href="<?=url('Product', 'detail', '', 'item_id='.$item['item_id'])?>">
                                                <img class="img-responsive" alt="<?=__('商品图片')?>" src="<?=@img($item['product_image'], 258, 320) ?>" />
                                            </a>
                                            <div class="quick-view">
                                                <a title="Add to my wishlist" class="heart item ladda-button favorite" data-item_id="<?=$item['item_id']?>" href="#"></a>
                                                <a title="Add to compare" class="compare" href="#"></a>
                                                <a title="Quick view" class="search fancybox.ajax" href="<?=url('Product', 'quick', '', 'item_id='.$item['item_id'])?>" data-type="ajax" data-src="<?=url('Product', 'quick', '', sprintf('item_id=%d&_pjax=1', $item['item_id']))?>"></a>
                                            </div>
                                            <div class="add-to-cart">
                                                <a title="<?=__('加入购物车')?>" href="#add"  data-item_id="<?=$item['item_id']?>" ><?=__('加入购物车')?></a>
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
                        <?php }else{ ?>
                            <div class="text-center center_column col-xs-12 col-sm-9">
                                <header class=" no-box">
                                    <i class="fa fa-warning"></i>
                                    <h3><?=__('您还没有关注任何商品')?></h3>
                                    <p><?=__('可以去看看哪些商品值得收藏')?></p>
                                    <a href="<?=url('Index', 'index')?>" class="btn"><?=__('随便逛逛')?></a>
                                </header>
                            </div>
                        <?php }?>


                    </ul>
                </div>
                <!-- ./view-product-list-->

                    <div class="sortPagiBar">
                        <div class="bottom-pagination">
                            <nav>
                                <?php
                                $tmp = $_GET;
                                unset($tmp['page']);
                                echo Zero_Page::multipage($data['total'],  $data['page'],  $tmp);
                                ?>
                            </nav>
                        </div>
                    </div>
                        </div>
                    </div>

            </div>
            <!-- ./ Center colunm -->
        </div>
        <!-- ./row-->
    </div>
</div>

