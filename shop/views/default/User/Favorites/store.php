<div class="uc-content">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('店铺收藏')?></span>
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
                <div class="uc-box uc-main-box">
                    <div class="uc-content-box">
                        <div class="box-hd">
                            <h1 class="title"><?= __('店铺收藏')?></h1>
                        </div>

                <link rel="stylesheet" type="text/css" href="<?=$this->css('mi')?>" />

                <script type="text/javascript" src="<?=$this->js('jquery-3.1.1.min', true)?>"></script>

                <div class="category">
                    <ul class="row product-list grid">

                        <?php if(!empty($data['items'])){?>
                            <?php foreach($data['items'] as $item):?>
                                <li class="col-xs-12 col-sm-3">
                                    <div class="product-container">
                                        <div class="left-block">
                                            <a href="<?= url('Store', 'get', '', 'store_id=' . $item['store_id']) ?>">
                                                <img class="img-responsive" alt="<?= __('店铺logo') ?>" src="<?= @$item['store_logo'] ?>"/>
                                            </a>
                                            <div class="quick-view">
                                                <a title="" class="heart favorite store" href="#"  data-store_id="<?=$item['store_id']?>"  data-favorites_store_id="<?=$item['favorites_store_id']?>" ></a>
                                            </div>
                                        </div>
                                        <div class="right-block">
                                            <h5 class="product-name"><a href="<?=url('Store', 'get', '', 'store_id='.$item['store_id'])?>"><?=@$item['store_name'] ?></a></h5>
                                        </div>
                                    </div>
                                </li>
                            <?php endforeach;?>
                        <?php }else{ ?>
                            <div class="text-center center_column col-xs-12 col-sm-9">
                                <header class=" no-box">
                                    <i class="fa fa-warning"></i>
                                    <h3><?=__('您还没有关注任何店铺')?></h3>
                                    <p><?=__('可以去看看哪些店铺值得收藏')?></p>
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
            <!-- ./ Center colunm -->
        </div>
        <!-- ./row-->
    </div>
</div>

