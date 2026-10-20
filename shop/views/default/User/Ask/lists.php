<div class="uc-content">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('商品咨询')?></span>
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
                            <h1 class="title"><?=__('商品咨询')?></h1>
                            <div class="more clearfix">
                                <ul class="filter-list J_addrType">
                                    <li class="first"><?=__('我的提问')?>（<?=$data['records']?>）</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="box-bd">
                            <div class="zss-goods-list-wrap">
                                <div class="zss-goods-list clearfix question-content">
                                    <?php if ($data['items']):?>
                                        <?php foreach ($data['items'] as $item):?>
                                            <div class="zss-goods-item col-xs-12 col-sm-12  col-md-12">
                                                <div class="product_info col-xs-6 col-sm-6 col-md-4">
                                                    <div class="figure figure-img">
                                                        <a href="<?=url('Product', 'detail', '', 'product_id=' . $item['product_row']['product_id'])?>" target="_blank">
                                                            <img alt="<?= $item['product_row']['product_name'] ?>" src="<?= img(@$item['product_row']['product_image'],200)?>"/>
                                                        </a>
                                                    </div>
                                                    <h3 class="title"><a href="<?=url('Product', 'detail', '', 'product_id=' . $item['product_row']['product_id'])?>"><?=$item['product_row']['product_name']?></a></h3>
                                                    <p class="price"><?= intval(@$item['product_row']['product_unit_price'])?>元</p>
                                                    <div class="actions">

                                                    </div>
                                                </div>
                                                <div class="goods-detail-question-block col-xs-6 col-sm-6 col-md-8">
                                                    <div class="row box">
                                                        <ul class="question-content" style="display: block">
                                                            <li>
                                                                <div class="left-hand col-xs-2">
                                                                    <div class="hand-block J_questionLike" data-id='<?= $item['ask_id']?>'>
                                                                        <i class="fa fa-thumbs-up"></i><span class="hand-number"><?= $item['ask_helpful']?></span>
                                                                    </div>
                                                                </div>
                                                                <div class="mid-detail  col-xs-7 ">
                                                                    <h3 class="question-title"><a><?= $item['ask_question']?></a></h3>
                                                                    <div class="answer-content figcaption">
                                                                        <p>
                                                                            <?= $item['ask_answer']?>
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                                <div class="right-date  col-xs-3">
                                                                    <div class="question-title-date"><?= $item['ask_time']?></div>
                                                                    <?php if (!empty($item['ask_answer'])): ?>
                                                                    <div class="answer-content-date"><?= $item['ask_answer_time']?></div>
                                                                    <?php endif;?>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach;?>
                                    <?php else:?>
                                        <div class="text-center center_column col-xs-12 col-sm-9">
                                            <header class=" no-box">
                                                <i class="fa fa-warning"></i>
                                                <h3><?=__('暂无您商品咨询')?></h3>
                                                <p><?=__('可以去看看哪些想要买的')?></p>
                                                <a href="<?=url()?>" class="btn"><?=__('随便逛逛')?></a>
                                            </header>
                                        </div>
                                    <?php endif;?>
                                </div>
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




