<div class="uc-content">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('品牌收藏')?></span>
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

            <?php
//                echo '<pre>';
//                print_r($data);

            ?>
            <!-- Center colunm-->
            <div class="center_column col-xs-12 col-sm-9">
                <!-- view-product-list-->
                <div id="view-product-list" class="view-product-list">
                    <h2 class="page-heading">
                        <span class="page-heading-title"><?= $_GET['action'] == 'item'?'商品收藏':'店铺收藏'?></span>
                    </h2>
                    <!-- PRODUCT LIST -->
                    <!-- ./PRODUCT LIST -->
                </div>
                <div class="category">
                    <div class="container">
                        <ul class="row product-list grid">
                            <?php if($_GET['action'] == 'item'):?>
                            <?php foreach($data['items'] as $item):?>
                                <li class="col-xs-6 col-sm-6 col-md-4">
                                    <div class="product-container">
                                        <div class="left-block">
                                            <a href="<?=url('Product', 'detail', '', 'item_id='.$item['item_id'])?>">
                                                <img class="img-responsive" alt="<?=__('商品图片')?>" src="<?=@$item['product_image'] ?>" />
                                            </a>
                                            <div class="quick-view">
                                                <a title="" class="heart favorite" href="#" data-item_id="<?=$item['item_id']?>" action="item"></a>
                                                <a title="Add to compare" class="compare" href="#"></a>
                                                <a title="Quick view" class="search fancybox.ajax" href="#"></a>
                                            </div>
                                            <div class="add-to-cart">
                                                <a title="<?=__('加入购物车')?>" href="#add"><?=__('加入购物车')?></a>
                                            </div>
                                        </div>
                                        <div class="right-block">
                                            <h5 class="product-name"><a href="<?=url('Product', 'detail', '', 'product_id='.$item['item_id'])?>"><?=@$item['product_item_name'] ?></a></h5>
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
                            <?php endif;?>

                            <?php if($_GET['action'] == 'store'):?>
                                <?php foreach($data['items'] as $item):?>
                                    <li class="col-xs-12 col-sm-3">
                                        <div class="product-container">
                                            <div class="left-block">
                                                <a href="<?=url('Store', 'lists', '', 'store_id='.$item['store_id'])?>">
                                                    <img class="img-responsive" alt="<?=__('店铺logo')?>" src="<?=@$item['store_logo'] ?>" />
                                                </a>
                                                <div class="quick-view">
                                                    <a title="" class="heart" href="#" is_fav="1" favorites_store_id="<?=$item['favorites_store_id']?>" store_id="<?= $item['store_id']?>" action="store" onclick="addfav(this)" style="background-color:#ff3366"></a>
                                                </div>
                                            </div>
                                            <div class="right-block">
                                                <h5 class="product-name"><a href="<?=url('Store', 'lists', '', 'store_id='.$item['store_id'])?>"><?=@$item['store_name'] ?></a></h5>
                                            </div>
                                        </div>
                                    </li>
                                <?php endforeach;?>
                            <?php endif;?>


                        </ul>
                    </div>
                </div>
                <script>

                    function addfav(obj)
                    {
                        var action = $(obj).attr('action');

                        if(action == 'item')
                        {
                            $id = $(obj).attr('item_id');
                        }

                        var is_fav = $(obj).attr('is_fav');

                        var met = is_fav == '1'?'remove':'add';

                        var fav = is_fav == '1'?'2':'1';
//
                        var background = is_fav == '1'?'#DDD':'#ff3366';

                        if(action == 'item')
                        {
                            $.post("index.php?ctl=User_Favorites&met=" + met + "&typ=json", {item_id:$id, action:action}, function(result){

                                $(obj).attr('is_fav',fav).css('background-color',background);

                            });
                        }

                        if(action == 'store')
                        {
                            var favorites_store_id = $(obj).attr('favorites_store_id');

                            var store_id = $(obj).attr('store_id');

                            if(met == 'remove')
                            {
                                $.post("index.php?ctl=User_Favorites&met=remove&typ=json", {favorites_store_id:favorites_store_id, action:action}, function(result){

                                    $(obj).attr('is_fav',fav).css('background-color',background);

                                });

                            }
                            if(met == 'add')
                            {
                                $.post("index.php?ctl=User_Favorites&met=add&typ=json", {store_id:store_id, action:action}, function(result){

                                    $(obj).attr('is_fav',fav).css('background-color',background);

                                });

                            }

                        }

                    }

                </script>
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
            <!-- ./ Center colunm -->
        </div>
        <!-- ./row-->
    </div>
</div>

