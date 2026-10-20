<div class="uc-content">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('商品评价')?></span>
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

                <div class="uc-box uc-main-box">
                    <div class="uc-content-box">
                        <div class="box-hd">
                            <h1 class="title"><?=__('商品评价')?></h1>
                            <div class="more clearfix">
                                <ul class="filter-list J_addrType">
                                    <li class="first <?=eq(@intval($_GET['order_item_evaluation_status']), '0')?>"><a
                                                href="<?=url('User_Order', 'comment', '', 'order_item_evaluation_status=0')?>"><?=__('待评价商品')?>（<?=$data['no']?>）</a>
                                    </li>
                                    <li class="<?=eq(@intval($_GET['order_item_evaluation_status']), '1')?>"><a href="<?=url('User_Order', 'comment', '', 'order_item_evaluation_status=1')?>"><?=__('已评价商品')?>（<?=$data['yes']?>）</a></li>
                                    <li class="<?=eq(@intval($_GET['order_item_evaluation_status']), '2')?>"><a href="<?=url('User_Order', 'comment', '', 'order_item_evaluation_status=2')?>"><?=__('评价失效商品')?></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="box-bd">
                            <div class="zss-goods-list-wrap">
                                <ul class="zss-goods-list clearfix">
                                    <?php if ($data['items']):?>
                                        <?php foreach ($data['items'] as $item):?>
                                            <li class="zss-goods-item col-xs-6 col-sm-6  col-md-4">
                                                <div class="figure figure-img"><a href="<?=url('Product', 'detail', '', 'item_id=' . $item['item_id'])?>" target="_blank"><img
                                                                src="<?=$item['order_item_image']?>!200x200.jpg"/></a></div>
                                                <h3 class="title"><a href="<?=url('Product', 'detail', '', 'item_id=' . $item['item_id'])?>"><?=$item['item_name']?></a></h3>
                                                <p class="price"><?=$item['item_unit_price']?>元</p>
                                                <p class="rank"><?=intval(@$data['analytics'][$item['product_id']]['product_evaluation_num'])?><?=__('人评价')?></p>
                                                <div class="actions">
                                                    <?php if (i('order_item_evaluation_status', 0) == StateCode::ORDER_ITEM_EVALUATION_NO):?>
                                                    <a class="btn btn-primary btn-sm J_btnComment" data-pid="<?=$item['product_id']?>"  data-sid="<?=$item['item_id']?>" data-oid="<?=$item['order_id']?>"
                                                       href="<?=url('User_Comment', 'manage', '', sprintf('item_id=%s&order_id=%s&product_id=%s', $item['item_id'], $item['order_id'],$item['product_id']))?>"><?=__('去评价')?></a>
                                                    <?php elseif(i('order_item_evaluation_status', 0) == StateCode::ORDER_ITEM_EVALUATION_YES):?>
                                                        <a class="btn btn-primary btn-sm J_btnComment" data-pid="<?=$item['product_id']?>"  data-sid="<?=$item['item_id']?>" data-oid="<?=$item['order_id']?>"
                                                           href="<?=url('User_Comment', 'get', '', sprintf('item_id=%s&order_id=%s&product_id=%s', $item['item_id'], $item['order_id'],$item['product_id']))?>"><?=__('查看评价详情')?></a>
                                                    <?php else:?>
                                                        <a class="btn btn-primary btn-sm  btn-disabled " data-pid="<?=$item['product_id']?>"  data-sid="<?=$item['item_id']?>" data-oid="<?=$item['order_id']?>"><?=__('暂不能评价')?></a>
                                                    <?php endif;?>
                                                </div>
                                            </li>
                                        <?php endforeach;?>
                                    <?php else:?>
                                        <div class="text-center center_column col-xs-12 col-sm-9">
                                            <header class=" no-box">
                                                <i class="fa fa-warning"></i>
                                                <h3><?=__('暂无您的评价商品')?></h3>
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
            </div>
            <!-- ./ Center colunm -->
        </div>
        <!-- ./row-->
    </div>
</div>




