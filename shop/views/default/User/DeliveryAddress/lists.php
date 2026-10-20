<style>

    .address-item-new .fa-plus {
        display: block;
        width: 30px;
        height: 30px;
        margin: 63px auto 8px;
        font-size: 30px;
        line-height: 30px;
        background-color: #e0e0e0;
        border-radius: 17px;
        text-align: center;
        -webkit-transition: all .4s ease;
        transition: all .4s ease;
        color: #fff;
        padding-left:3px
    }


</style>
<div class="uc-content">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('收货地址')?></span>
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
                        <h1 class="title"><?=__('收货地址')?></h1>
                    </div>
                    <div class="box-bd">
                        <div class="user-address-list row J_addressList clearfix address">
                            <div class="address-item address-item-new col-xs-6 col-sm-6 col-md-4" data-type="" id="J_newAddress">
                                <a  class="fancybox  fancybox.ajax" data-type="ajax" data-src="<?=url('User_DeliveryAddress', 'manage', null, '')?>"  href="<?=url('User_DeliveryAddress', 'manage', null, '')?>" title="添加收货地址" ><i class="fa fa-plus icon-plus"></i>
                                    <?=__(' 添加新地址')?></a>
                            </div>

                            <?php if(!empty($data['items'])):?>
                            <?php foreach($data['items'] as $item):?>
                                <div class="address-item J_addressItem col-xs-6 col-sm-6 col-md-4">
                                    <input type="hidden" name="ud_id" value="<?=$item['ud_id']?>" class="ud_id">
                                    <dl>
                                        <dt class="uname"><?=$item['ud_name']?></dt>
                                        <dd class="utel"><?=$item['ud_mobile']?></dd>
                                        <dw class="uaddress"><?=$item['district_info']?><br><?=$item['ud_address']?><br>(<?=$item['ud_postalcode']?>)</dw>
                                    </dl>
                                    <span class="pull-left" style="color: #ff6700"><?= @$item['ud_is_default'] ? __("默认地址") : ""?></span>
                                    <div class="actions">
                                        <a class="modify J_addressModify fancybox   fancybox.ajax" data-type="ajax" data-src="<?=url('User_DeliveryAddress', 'manage', null, 'ud_id='.$item['ud_id'])?>" href="<?=url('User_DeliveryAddress', 'manage', null, 'ud_id='.$item['ud_id'])?>"><?=__('修改')?></a>
                                        <a class="modify J_addressDel remove" data-ud_id="<?=$item['ud_id']?>"><?=__('删除')?></a>
                                    </div>
                                </div>
                            <?php endforeach;?>
                            <?php endif;?>
                        </div>

                    </div>
                </div>
            </div>
        </div>
                <!-- ./view-product-list-->
                <div class="sortPagiBar">
                    <div class="bottom-pagination">
                        <nav>

                        </nav>
                    </div>
                </div>
            </div>
            <!-- ./ Center colunm -->
        </div>
        <!-- ./row-->
    </div>
</div>

<?php $this->lazyJs('plugins/autosize', true) ?>
<?php $this->lazyJs('plugins/citypicker/city-picker.data.min', true) ?>
<?php $this->lazyJs('plugins/citypicker/city-picker.min', true) ?>

<?php $this->lazyJs('usercenter') ?>
