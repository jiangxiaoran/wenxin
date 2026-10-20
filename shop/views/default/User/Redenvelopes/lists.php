
<div class="uc-content">
    <div class="container">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('个人中心')?></span>
        </div>
        <!-- ./breadcrumb -->
        <!-- row -->
        <div class="row">
            <!-- Left colunm -->
            <?php $this->userLeftWidgets(); ?>
            <!-- ./left colunm -->
            <!-- Center colunm-->
            <div class="center_column col-xs-12 col-sm-9" >
                <!-- view-product-list-->

                <div class="uc-box uc-main-box">
                    <!--                    <div class="uc-content-box coupon-box">-->
                    <div class="uc-content-box">
                        <div class="box-hd">
                            <h1 class="title"><?=__('红包')?></h1>
                            <div class="more clearfix">
                                <ul id="J_couponType" class="filter-list tab-switch">
                                    <a  href="<?=url('User_Redenvelopes', 'lists', '', 'redenvelopes_state_id='.StateCode::VOUCHER_STATE_UNUSED)?>" data-pjax="#page-container" ><li  <?php if(@$_GET['redenvelopes_state_id'] == StateCode::VOUCHER_STATE_UNUSED){ ?>  class="first active" <?php } else{ ?> class="first"  <?php } ?> ><?=__('未使用红包')?></li></a>
                                    <a  href="<?=url('User_Redenvelopes', 'lists', '', 'redenvelopes_state_id='.StateCode::VOUCHER_STATE_USED)?>" data-pjax="#page-container" ><li <?php if(@$_GET['redenvelopes_state_id'] == StateCode::VOUCHER_STATE_USED){ ?>  class="active" <?php }?>><?=__('已失效红包')?></li></a>
                                    <a  href="<?=url('User_Redenvelopes', 'lists', '', 'redenvelopes_state_id='.StateCode::VOUCHER_STATE_TIMEOUT)?>" data-pjax="#page-container" ><li <?php if(@$_GET['redenvelopes_state_id'] == StateCode::VOUCHER_STATE_TIMEOUT){ ?>  class="active" <?php }?>><?=__('已使用红包')?></li></a>
                                </ul>
                            </div>
                        </div>
                        <div class="box-bd">
                            <div id="J_couponContainer" class="tab-container">
                                <div class="tab-content">
                                    <ul class="coupon-list clearfix">
                                        <?php if(!empty($data['items'])){?>
<!--                                            --><?php //echo "<pre>";print_r($data['items']); ?>
                                            <?php foreach($data['items'] as $item):?>
                                                <?php
                                                $css= '';
                                                if($item['redenvelopes_state_id'] != StateCode::VOUCHER_STATE_UNUSED)$css= '-used';
                                                ?>

                                                <li class="coupon-card coupon-card<?=$css?> coupon-card">
                                                    <div class="coupon-item">
                                                        <div class="coupon-header"></div>
                                                        <div class="coupon-content">
                                                            <div class="item-value">
                                                                <span class="value"><?=$item['redenvelopes_price']?></span><?=__('元')?>
                                                            </div>
                                                            <div class="item-desc">
                                                                <?= @$item['store_name'] ?>
                                                            </div>
                                                        </div>
                                                        <div class="item-description">
                                                            <p><?=__('适用范围：')?><?= '满'.$item['redenvelopes_subtotal'].'元使用' ?></p>
                                                        </div>
                                                        <div class="coupon-footer">
                                                            <div class="coupon-date">
                                                                <?php if($item['redenvelopes_state_id'] == StateCode::VOUCHER_STATE_TIMEOUT ){ echo '已使用' ;}?>
                                                                <?php if($item['redenvelopes_state_id'] == StateCode::VOUCHER_STATE_USED ){ echo '已失效' ;}?>
                                                                <?php if($item['redenvelopes_state_id'] == StateCode::VOUCHER_STATE_UNUSED ){ echo $item['redenvelopes_end_date'].'前有效' ;}?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            <?php endforeach;?>
                                        <?php } else {?>
                                            <li class="empty">
                                                <p>
                                                    <?=__('未找到相应红包。')?>
                                                </p>
                                            </li>
                                        <?php }?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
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
