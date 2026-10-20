<link rel="stylesheet" type="text/css" href="<?= $this->css('checkout') ?>"/>
<!-- .site-mini-header END -->
<style>
.f {
    display:flex;
    flex-wrap:wrap;
}
.f .left{
    width:30%;
    height:60px;
    margin-right: 10px;
}
.f_ {
    height: 175px;
    overflow: scroll;
}
.f li {
    border: 1px solid #eaeaea;
    margin: 0 5px 5px 0;
    display:flex;
    padding: 5px;
    width: 48%;
    box-sizing: border-box;
}
.f .left img{
    width: 100%;
    height: 100%;
}
.f .right {
    flex:1;
}
.f .price{
    color: #D93600;

}
.f .fulluse {
    color: #D93600;

}
.f .get {
    background-color: #D93600;
    color: #fff;
    width: 50%;
    text-align:center;
    padding: 3px;
}
/* .coupon-box {
    top: 100px;
} */
.div {
            position: absolute;
            left: 0px;
            top: 0px;
            opacity: 0.15;
            z-index: 9998;
            background-color: rgb(0, 0, 0);
            width: 1903px;
            height: 2778px;
        }

        .card {
            width: 500px;
            position: fixed;
            z-index: 10000;
            display: block;
            overflow: hidden;
            top: 250px;
            left: 727.5px;
             height: 250px;
            background: #fff;
        }
        .card ul {
            padding: 10px;
    margin-bottom: 10px;
        }
    li.s{
        float: left;
        width: 292px;
        margin-left: -2px;
        text-align: center;
        line-height: 1;
        font-size: 18px;
        color: #757575;
        cursor: pointer;
    }
    p.coupon-empty{
        padding-top: 80px;
        color: #b0b0b0;
        text-align: center;
    }
</style>


<script type="text/javascript">
    var checkoutConfig = {
        addressMatch: 'common',
        addressMatchVarName: new Function('return ' + 'data'),
        hasPresales: false,
        hasBigTv: false,
        hasAir: false,
        hasScales: false,
        hasWater: false,
        hasWater2: false,
        hasMobile: false,
        hasEboiler: false,
        hasEvent: false,
        hasGiftcard: false,
        store: [],
        totalPrice: <?= $data['orderSelMoneyAmount'] ?>,
        needPayAmount: 0,
        totalFreight: 10,//
        totalVoucherPrice: 0.00,//优惠券
        totalRedenvelopesPrice: 0.00,//红包
        activityDiscountMoney: 0.00,
        showCouponBox: 0,
        showCaptcha: '0',
        invoice: [
            {"type": "electron", "value": 2, "desc": "\u7535\u5b50\u53d1\u7968", "checked": true},
            {"type": "personal", "value": 1, "desc": "\u7eb8\u8d28\u53d1\u7968", "checked": false}
        ],
        quickOrder: '0',
        hasBigPro: false,//是否买满包邮
        onlinePayTips: '<?=('支持微信支付、支付宝、银联、财付通等')?>',
        subsidyPrice: 0,
        cart_id: '<?= s('cart_id', '""')?>',
        ifcart:<?= s('cart_id') ? 0 : 1;?>
    };
    <?php foreach ($data['items'] as $key=>$store):?>
    window.checkoutConfig.store[<?= $store['store_id']?>] = {};
    window.checkoutConfig.store[<?= $store['store_id']?>].id = <?= $store['store_id']?>,
        window.checkoutConfig.store[<?= $store['store_id']?>].postFree = <?=($store['postFree'] ? 1 : 0 )?>,
        window.checkoutConfig.store[<?= $store['store_id']?>].freight = <?= $store['freight'] ? $store['freight'] : 0?>,
        window.checkoutConfig.store[<?= $store['store_id']?>].voucherPrice = 0.00,//优惠券
        window.checkoutConfig.store[<?= $store['store_id']?>].voucherPostFree = false,
        window.checkoutConfig.store[<?= $store['store_id']?>].voucherId = -1,
        window.checkoutConfig.store[<?= $store['store_id']?>].voucherType = "",
        window.checkoutConfig.store[<?= $store['store_id']?>].voucherTitle = "",
        window.checkoutConfig.store[<?= $store['store_id']?>].redenvelopesPrice = 0.00,//红包
        window.checkoutConfig.store[<?= $store['store_id']?>].redenvelopesPostFree = false,
        window.checkoutConfig.store[<?= $store['store_id']?>].redenvelopesId = -1,
        window.checkoutConfig.store[<?= $store['store_id']?>].redenvelopesType = "",
        window.checkoutConfig.store[<?= $store['store_id']?>].redenvelopesTitle = "",
        window.checkoutConfig.store[<?= $store['store_id']?>].activityDiscountMoney = 0.00,
        window.checkoutConfig.store[<?= $store['store_id']?>].order_money_select_items = <?= $store['order_money_select_items']?>,
        window.checkoutConfig.store[<?= $store['store_id']?>].userId = <?= $store['user_id']?>,
        window.checkoutConfig.store[<?= $store['store_id']?>].bcPrice = <?= $store['postFreeBalance'] + $store['order_money_select_items'] ?>,//postFreeBalance还差多少免邮费
        window.checkoutConfig.store[<?= $store['store_id']?>].hasBigPro = false,//是否有满免邮费
        window.checkoutConfig.store[<?= $store['store_id']?>].showCouponBox = 0,
        window.checkoutConfig.store[<?= $store['store_id']?>].showCaptcha = 0,
        window.checkoutConfig.store[<?= $store['store_id']?>].quickOrder = 0;
    <?php endforeach;?>


</script>
<div class="page-main content">
    <div class="container">
        <div class="checkout-box">
            <div class="section section-address clearfix">
                <div class="section-header clearfix">
                    <h3 class="title"><?=__('收货地址')?></h3>

                    <!--<div class="tip" style="color: #f00">普通商品1月26日-28日暂停发货，大家电1月26-31日暂停发货  <a href="https://cdn.cnbj0.fds.api.mi-img.com/b2c-data-mishop/da09f7ec70a6.html?2=&needValidHost=false&from=singlemessage&isappinstalled=1" target="_blank" > 了解详情&gt;</a></div>-->

                    <div class="more">
                    </div>
                    <div class="mitv-tips" id="J_mitvTips">
                        <?=__('大型商品下单后，收货地址将无法修改。')?><span><?=__('快递公司会电话联系您确认送货时间，收货时需核对身份证信息。')?></span></div>
                </div>

                <div class="section-body clearfix user-address-list address" id="J_addressLists">
                    <!-- addresslist begin -->
                    <?php if(!empty($data['address_row'])):?>
                    <?php foreach($data['address_row'] as $item):?>
<!--                        --><?php //echo "<pre>";print_r($item);die; ?>
                        <div class="address-item J_addressItem col-xs-6 col-sm-6 col-md-4 <?= $key>=3?'hide':'' ?>" data-ud_id='<?= $item['ud_id'] ?>'
                                data-consignee='<?= $item['ud_name'] ?>'
                                data-tel='<?= substr_replace($item['ud_mobile'], "***", 3, 4) ?>'
                                data-province_id='<?= $item['ud_province_id'] ?>'
                                data-province_name='<?= $item['ud_province'] ?>'
                                data-city_id='<?= $item['ud_city_id'] ?>'
                                data-city_name='<?= $item['ud_city'] ?>'
                                data-county_id='<?= $item['ud_county_id'] ?>'
                                data-county_name='<?= $item['ud_county'] ?>'
                                data-im='<?= $item['ud_im'] ?>'
                                data-is_default='<?= $item['ud_is_default'] ?>'
                                data-area='0'
                                data-area_name=''
                                data-address='<?= $item['ud_address'] ?>'
                                data-tag_name='<?= $item['ud_tag_name'] ?>'
                                data-postalcode='<?= $item['ud_postalcode'] ?>'
                                data-telephone='<?= $item['ud_telephone'] ?>'
                                data-editable='Y'
                                data-neededit='N'>
                            <input type="hidden" name="ud_id" value="<?=$item['ud_id']?>" class="ud_id">
                            <dl>
                                <dt class="uname"><?=$item['ud_name']?></dt>
                                <dd class="utel"><?=$item['ud_mobile']?></dd>
                                <dw class="uaddress"><?=$item['district_info']?><br><?=$item['ud_address']?><br></dw>
                            </dl>
                            <span class="pull-left" style="color: #ff6700"><?= @$item['ud_is_default'] ? __("默认地址") : ""?></span>
                            <div class="actions">
                                <a class="modify J_addressModify fancybox   fancybox.ajax" data-type="ajax" data-src="<?=url('User_DeliveryAddress', 'manage', null, 'ud_id='.$item['ud_id'])?>" href="<?=url('User_DeliveryAddress', 'manage', null, 'ud_id='.$item['ud_id'])?>"><?=__('修改')?></a>
                                <a class="modify J_addressDel remove" data-ud_id="<?=$item['ud_id']?>"><?=__('删除')?></a>
                            </div>
              </div>
                    <?php endforeach;?>
                    <?php endif;?>
                    <!-- addresslist end -->
                    <div class="address-item address-item-new address-item-in-checkout" id="J_newAddress">
                        <a class="fancybox fancybox.ajax" data-type="ajax"
                           data-src="<?= url('User_DeliveryAddress', 'manage', null, '') ?>" href="<?= url('User_DeliveryAddress', 'manage', null, '') ?>"  title="<?=__('添加收货地址')?>">
                            <i class="fa fa-plus icon-plus"></i><?= __(' 添加新地址') ?>
                        </a>
                    </div>

                    <div class="address-show-more" id="J_showMoreAddress">
                        <span class="text"><?=__('收起更多收货地址')?><i class="fa fa-angle-down"></i></span>
                        <span class="text hide"><?=__('显示更多收货地址')?><i class="fa fa-angle-up"></i></span>
                    </div>
                </div>
            </div>


            <div class="section section-options section-payment clearfix">
                <div class="section-header">
                    <h3 class="title"><?=__('支付方式')?></h3>
                </div>
                <div class="section-body clearfix">
                    <ul class="J_optionList options options-list clearfix">
                        <li data-type="pay" class="J_option selected" data-value="1302">
                            <?=__('在线支付')?>
                        </li>
                       
                    </ul>
                </div>
            </div>

            <div class="section hide section-options section-shipment clearfix">
                <div class="section-header">
                    <h3 class="title"><?=__('配送方式')?></h3>
                </div>
                <div class="section-body clearfix">
                    <ul class="clearfix J_optionList options ">
                        <li data-type="shipment" class="J_option selected" data-amount="0" data-value="10">
                            <?=__('快递配送')?>（<?=__('运费')?> 0 <?=__('元')?>）
                        </li>
                    </ul>

                    <div class="service-self-tip" id="J_serviceSelfTip"></div>
                </div>
            </div>

            <div class="section section-options section-time clearfix hide">
                <div class="section-header">
                    <h3 class="title"><?=__('配送时间')?></h3>
                </div>
                <div class="section-body clearfix">
                    <ul class="J_optionList options options-list clearfix">
                        <!-- besttime start -->
                        <li data-type="time" class="J_option selected" data-value="1">
                            <?=__('不限送货时间')?>：<span><?=__('周一至周日')?></span></li>
                        <li data-type="time" class="J_option " data-value="2">
                            <?=__('工作日送货')?>：<span><?=__('周一至周五')?></span></li>
                        <li data-type="time" class="J_option " data-value="3">
                            <?=__('双休日、假日送货')?>：<span><?=__('周六至周日')?></span></li>
                        <!-- besttime end -->
                    </ul>
                </div>
            </div>

            <div class="section section-options section-invoice clearfix">
                <div class="section-header">
                    <h3 class="title"><?=__('发票')?></h3>
                </div>
                <p style="margin-top: 8px;"><input type="radio" name="piao" value="1" checked onclick="$('#piao').addClass('hide');">不开发票 &nbsp;&nbsp;<input type="radio" name="piao"  value="2" onclick="$('#piao').removeClass('hide');">开发票</p>
                <p>&nbsp;</p>
                <div class="section-body clearfix manage-edit-box hide" id="piao">
                    <ul class="J_optionList options options-list  clearfix">
                        <li data-type="invoice" data-invoice-type="not_invoice" class="hide J_option">
                            <?=__('不开发票')?>
                        </li>
                        <li data-type="invoice" data-invoice-type="electron" class="hide J_option">
                            <?=__('电子发票')?>（<?=__('非纸质')?>）
                        </li>
                        <li data-type="invoice" data-invoice-type="personal" class="hide J_option">
                            <?=__('普通发票')?>（<?=__('纸质')?>）
                        </li>
                    </ul>
                    <!--<dw class="uaddress"><?=$item['district_info']?><br><?=$item['ud_address']?><br>(<?=$item['ud_postalcode']?>)</dw>
                    
                    <span class="pull-left" style="color: #ff6700"><?= @$item['ud_is_default'] ? __("默认地址") : ""?></span>
                    <div class="actions">
                        <a class="modify J_addressModify fancybox   fancybox.ajax" data-type="ajax" data-src="<?=url('User_DeliveryAddress', 'manage', null, 'ud_id='.$item['ud_id'])?>" href="<?=url('User_DeliveryAddress', 'manage', null, 'ud_id='.$item['ud_id'])?>"><?=__('修改')?></a>
                        <a class="modify J_addressDel remove" data-ud_id="<?=$item['ud_id']?>"><?=__('删除')?></a>
                    </div>-->

                    <ul class="J_optionList options options-list clearfix">
                        <li data-type="invoice-mode" data-invoice-mode="personal" class="J_option">
                            <?=__('个人')?>
                        </li>
                        <li data-type="invoice-mode" data-invoice-mode="company" class="J_option">
                            <?=__('单位')?>
                        </li>
                    </ul>

                    <div class="paper-invoice-company box-main" id="J_invoiceInfoBox">
                        <div class="form-section" id="J_invoiceTitle">
                            <label class="input-label" for="invoice_title"><?=__('请输入发票抬头')?></label>
                            <input class="input-text form-control" type="text" id="invoice_title"
                                   name="invoice_title" value=""/>
                        </div>
                        <div class="form-section" id="J_invoiceCompanyCode">
                            <label class="input-label" for="invoice_company_code"><?=__('请填写购买方纳税人识别号或统一社会信用代码')?></label>
                            <input class="input-text form-control" type="text" id="invoice_company_code"
                                   name="invoice_company_code" value=""/>
                            
                        </div>
                        
                        <!-- <div class="form-section" id="J_invoiceCompanyAddress">
                            <label class="input-label" for="invoice_company_address"><?=__('地址')?></label>
                            <input class="input-text form-control" type="text" id="invoice_company_address"
                                   name="invoice_company_address" value=""/>
                            
                        </div>
                        
                        <div class="form-section" id="J_invoiceCompanyPhone">
                            <label class="input-label" for="invoice_company_phone"><?=__('电话')?></label>
                            <input class="input-text form-control" type="text" id="invoice_company_phone"
                                   name="invoice_company_phone" value=""/>
                            
                        </div>
                        
                         <div class="form-section" id="J_invoiceCompanyBank">
                            <label class="input-label" for="invoice_company_bank"><?=__('开户银行')?></label>
                            <input class="input-text form-control" type="text" id="invoice_company_bank"
                                   name="invoice_company_bank" value=""/>
                            
                        </div>
                        
                        <div class="form-section" id="J_invoiceCompanyBankAccount">
                            <label class="input-label" for="invoice_company_bank_account"><?=__('开户银行账号')?></label>
                            <input class="input-text form-control" type="text" id="invoice_company_bank_account"
                                   name="invoice_company_bank_account" value=""/>
                            
                        </div> -->
                        
                        
                        <div class="form-section" id="J_invoiceBeizhu">
                            <label class="input-label" for="invoice_beizhu"><?=__('备注')?></label>
                            <input class="input-text form-control" type="text" id="invoice_beizhu"
                                   name="invoice_beizhu" value=""/>
                           <a href="#J_modalInvoiceFaq" data-toggle="modal"> <i class="icon-qa">?</i></a>
                        </div>
                        

                        <p><?=__('发票内容：购买商品明细')?></p>
                    </div>

                    <div class="more">
                        <dl>
                            <dt><?=__('发票须知')?>：</dt>
                            <dd class="active"><?=__('1.纸质发票暂不支持填写税号；付款后纳税人识别号不可修改，请确认信息后付款。')?></dd>
                            <dd><?=__('2.电子发票可在订单完成后，在订单详情中下载和查看。')?></dd>
                            <dd><?=__('3.发票金额为实际支付金额，不包含优惠券、礼品卡等。')?></dd>
                            <dd>
                                <a href="#J_modalInvoiceFaq" data-toggle="modal"><?=__('查看更多发票常见问题')?> &gt;</a>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>

            <!-- 商品 start -->
            <!-- 购物车 start -->
            <?php $print_once = true;
            if (!empty($data['items'])): ?>

                <!-- 店铺 start -->
                <?php foreach ($data['items'] as $store_key => $store): ?>
                    <div id="store_id<?= $store['store_id'] ?>" class="store store<?= $store['store_id'] ?>" data-store_id="<?= $store['store_id'] ?>">
                        <div class="section section-goods">
                            <div class="section-header clearfix">
                                <?php if ($print_once): ?>
                                    <h3 class="title"><?=__('订单详情')?></h3>
                                    <div class="more">
                                        <a href="<?= url('Cart', 'order') ?>"><?=__('返回购物车')?>
                                            <i class="fa fa-chevron-right icon5"></i></a>
                                    </div>
                                <?php endif;
                                $print_once = false ?>
                            </div>


                            <div class="section-body">
                                <ul class="goods-list" id="J_goodsList">
                                    <?=__('店铺')?>：<strong><?= $store['store_name'] ?></strong>
                                    <!-- 店铺商品 -->
                                    <?php foreach ($store['items'] as $item): ?>
                                        <?php if ($item['cart_select'] && $item['is_on_sale']): ?>
                                            <li class="clearfix">
                                                <div class="col col-img">
                                                    <img src="<?= $item['product_image'] ?>" width="30" height="30">
                                                </div>
                                                <div class="col col-name">
                                                    <a href="<?= $item['product_url'] ?>"
                                                       target="_blank"><?= $item['item_name']; ?></a>
                                                    <?= !empty($item['show_typename']) ? '<em class="label">' . $item["show_typename"] . '</em>' : '' ?>
                                                </div>
                                                <div class="col col-price" style="width: 18%">
                                                    (<?= $item['item_sale_price'] ?><?=__('元')?> + <?= $item['item_unit_points'] ?><?=__('积分')?>) x <?= $item['cart_quantity'] ?>
                                                    <del class="pre-info-price text-center">
                                                        <?php if (isset($item['discount_sale_money'])) :?>
                                                            <small><?= $item['discount_sale_money'] + $item['item_sale_price'] ?><?=__('元')?></small>
                                                        <?php endif; ?>
                                                    </del>
                                                </div>
                                                <div class="col col-status">
                                                    <?= $item['show_oos'] ? __('缺货') : __('有货') ?>
                                                </div>
                                                <div class="col col-total">
                                                    <?= $item['subtotal'] ?><?=__('元')?>
                                                </div>
                                            </li>

                                            <!-- pulse -->
                                            <?php
                                            $pulse = array();
                                            $pulse_gift_cart = empty($item['pulse_gift_cart']) ? array() : $item['pulse_gift_cart'];
                                            $pulse_bargains_cart = empty($item['pulse_bargains_cart']) ? array() : $item['pulse_bargains_cart'];
                                            @$pulse = array_merge($pulse_gift_cart, $pulse_bargains_cart);
                                            ?>
                                            <!-- 活动满减 礼品 单品加价购 -->
                                            <!-- @todo -->
                                            <?php if (!empty($pulse)): ?>
                                                <?php foreach ($pulse as $gift): ?>
                                                    <?php if (!empty($gift)):?>
                                                        <li class="clearfix gift">
                                                            <div class="col col-img">
                                                                <img src="<?= $gift['product_image'] ?>" width="30"
                                                                     height="30">
                                                            </div>
                                                            <div class="col col-name">
                                                                <a href="<?= @$gift['product_url'] ?>"
                                                                   target="_blank"><?= $gift['product_item_name']; ?></a>
                                                                <?= !empty($gift['actName']) ? '<em class="label">' . $gift["actName"] . '</em>' : '' ?>
                                                            </div>
                                                            <div class="col col-price">
                                                                <?= $gift['item_sale_price'] ?><?=__('元')?> x <?= $gift['num'] ?>
                                                            </div>
                                                            <div class="col col-status">
                                                                <?php //echo $gift['item_enable']?'有货':'缺货' ?> &nbsp;
                                                            </div>
                                                            <div class="col col-total">
                                                                <?= $gift['subtotal'] ?><?=__('元')?>
                                                            </div>
                                                        </li>
                                                    <?php endif;?>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                            <!-- 活动商品 end -->

                                            <!-- 商品满减 start -->
                                            <?php if (!empty($item['pulse_reduction'])): ?>
                                                <?php foreach ($item['pulse_reduction'] as $gift): ?>
                                                    <li class="clearfix gift">
                                                        <div class="col col-img">
                                                            <div style="width: 30px;height: 30px;">
                                                                <span class="icon-activity icon-activity-reduction"><?=__('满减')?></span>
                                                            </div>
                                                        </div>
                                                        <div class="col col-name">
                                                            <span></span>
                                                            <?= !empty($gift['actName']) ? '<em class="label">' . $gift["actName"] . '</em>' : '' ?>
                                                        </div>
                                                        <div class="col col-price">
                                                            -<?= $gift['reduceMoneySingle'] ?><?=__('元')?> x <?= $gift['times'] ?>
                                                        </div>
                                                        <div class="col col-status">
                                                            <?php //echo $gift['item_enable']?'有货':'缺货' ?> &nbsp;
                                                        </div>
                                                        <div class="col col-total">
                                                            -<?= $gift['reduceMoney'] ?><?=__('元')?>
                                                        </div>
                                                    </li>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                            <!-- 商品满减 end -->

                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                    <!-- 店铺商品 end-->



                                    <!-- 店铺礼品 start -->
                                    <?php if ($store['activitys']['gift'] && count($store['activitys']['gift']) > 0 ):?>
                                        <?php foreach ($store['activitys']['gift'] as $key=>$gift) : ?>
                                            <li class="clearfix gift">
                                                <div class="col col-img">
                                                    <img src="<?= $gift['product_image'] ?>" width="30"
                                                         height="30">
                                                </div>
                                                <div class="col col-name">
                                                    <a href="<?= @$gift['product_url'] ?>"
                                                       target="_blank"><?= $gift['product_item_name']; ?></a>
                                                    <?= !empty($gift['actName']) ? '<em class="label">' . $gift["actName"] . '</em>' : '' ?>
                                                </div>
                                                <div class="col col-price">
                                                    <?= $gift['item_sale_price'] ?><?=__('元')?> x <?= $gift['num'] ?>
                                                </div>
                                                <div class="col col-status">
                                                    <?php //echo $gift['item_enable']?'有货':'缺货' ?> &nbsp;
                                                </div>
                                                <div class="tags">
                                                    <span class="tag tag-red"><?=__('赠品')?></span>
                                                </div>
                                                <div class="col col-total">
                                                    <?= $gift['subtotal'] ?><?=__('元')?>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                    <!-- 店铺礼品 end -->

                                    <!-- 店铺满减 start -->
                                    <?php if ($store['activitys']['reduction'] && count($store['activitys']['reduction']) > 0 ):?>
                                        <?php foreach ($store['activitys']['reduction'] as $key=>$gift) : ?>
                                            <li class="clearfix gift">
                                                <div class="col col-img">
                                                    <div style="width: 30px;height: 30px;">
                                                        <span class="icon-activity icon-activity-reduction"><?=__('满减')?></span>
                                                    </div>
                                                </div>
                                                <div class="col col-name">
                                                    <span></span>
                                                    <?= !empty($gift['actName']) ? '<em class="label">' . $gift["actName"] . '</em>' : '' ?>
                                                </div>
                                                <div class="col col-price">
                                                    -<?= $gift['reduceMoneySingle'] ?><?=__('元')?> x <?= $gift['times'] ?>
                                                </div>
                                                <div class="col col-status">
                                                    <?php //echo $gift['item_enable']?'有货':'缺货' ?> &nbsp;
                                                </div>
                                                <div class="col col-total">
                                                    -<?= $gift['reduceMoney'] ?><?=__('元')?>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                    <!-- 店铺满减 end -->

                                    <!-- 店铺优惠券活动 start -->
                                    <?php if ($store['activitys']['coupons'] && count($store['activitys']['coupons']) > 0 ):?>
                                        <?php foreach ($store['activitys']['coupons'] as $key=>$gift) : ?>
                                            <li class="clearfix gift">
                                                <div class="col col-img">
                                                    <div style="width: 30px;height: 30px;">
                                                        <span class="icon-activity icon-activity-coupons"><?=__('返券')?></span>
                                                    </div>
                                                </div>
                                                <div class="col col-name">
                                                    <span></span>
                                                    <em class="label"><?= $gift['actName']?>&nbsp;&nbsp;<?= $gift['coupon_type_name']?></em>
                                                </div>
                                                <div class="col col-price">
                                                    <?= $gift['coupon_num'] ?>
                                                </div>
                                                <div class="col col-status">
                                                    <?php //echo $gift['item_enable']?'有货':'缺货' ?> &nbsp;
                                                </div>
                                                <div class="col col-total">
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                    <!-- 店铺优惠券活动 end -->

                                    <!-- 店铺邮费优惠 start -->
                                    <?php if ($store['activitys']['postFree'] && $store['activitys']['postFree']['actName'] ):?>
                                        <?php foreach ($store['activitys']['postFree'] as $key=>$gift) : ?>
                                            <li class="clearfix gift">
                                                <div class="col col-img">
                                                    <div style="width: 30px;height: 30px;">
                                                        <span class="icon-activity icon-activity-postfree"><?=__('免邮')?></span>
                                                    </div>
                                                </div>
                                                <div class="col col-name">
                                                    <span></span>
                                                    <?=__('免邮费')?>：<em class="label"><?= $gift['actName'] ?></em>
                                                </div>
                                                <div class="col col-price">
                                                </div>
                                                <div class="col col-status">
                                                </div>
                                                <div class="col col-total">
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                    <!-- 店铺邮费优惠 end -->


                                </ul>
                            </div>
                        </div>

                        <div class="section section-count clearfix">
                            <!-- 红包 -->
                            <div class="count-actions">
                            <div class="coupon-trigger J_useRedenvelops bttn" id="J_useRedenvelops">
                                <i class="fa fa-plus icon-plus ss"></i><?=__('使用红包')?>
                            </div>
                                <div class="coupon-result hide J_redenvelopesResult" id="J_redenvelopesResult">
                                    <i class="fa fa-selected"></i>
                                    <?=__('正在使用')?>：<span class="coupon-title J_redenvelopesTitle" id="J_redenvelopesTitle"></span>
                                    <a href="javascript:void(0)" class="J_changeRedenvelopes" id="J_changeRedenvelopes">［<?=__('修改')?>］</a>
                                </div>
                                <div class="coupon-box J_RedenvelopsBox" id ="J_RedenvelopsBox" >
                                    <ul class="clearfix tab-switch J_tabSwitch">
                                        <li class="s"><?=__('选择红包')?></li>
                                    </ul>
                                    <div class="tab-container">
                                        <div class="tab-content list-content">
                                            <div class="form-section">
                                                <?php if (empty($data['redenvelopes_items'])): ?>
                                                    <p class="coupon-empty"><?=__('您暂时没有可用的红包')?></p>
                                                    <a  style="margin-left: 220px;margin-top: 80px;" href="javascript:void(0);"
                                                       class="btn btn-gray J_couponCancel1"><?=__('退出')?></a>
                                                <?php else: ?>

                                                <div class="f_">
                                                <ul class="f">
                                              <?php foreach ($data['redenvelopes_items'] as $key=> $redenvelopes):  ?>
                                                <?php  if ($redenvelopes['store_id'] == $store['store_id'] || $redenvelopes['store_id']=="10001" ): ?>
                                                <li>
                                                    <div class="left">
                                                    <img class="img-responsive" src="<?=img($redenvelopes['redenvelopes_image'], 120, 120)?>"/>
                                                    </div>
                                                    <div class="right">
                                                        <div class="price" >&yen;<em><?= $redenvelopes['redenvelopes_price'] ?></em>
                                                        </div>
                                                        <div class="fulluse"><?=__('购物满')?> <?= $redenvelopes['redenvelopes_subtotal'] ?> <?=__('元')?><?=__('可用')?>
                                                        </div>
                                                        <?php if(true){ ?>
                                                           <a href="javascript:void(0);"  class="btn btn-primary J_useSelectedRedenvelopes" style="background-color:#D93600; "  data-id="<?= $redenvelopes['user_redenvelopes_id']?>"><?=__('立即使用')?></a>
                                                      <?php } ?>
                                                    </div>
                                                </li>
                                                  <?php endif; ?>
                                             <?php endforeach ?>
                                                    <a  style="margin-left: 220px;margin-top: 80px;" href="javascript:void(0);"
                                                        class="btn btn-gray J_couponCancel1"><?=__('退出')?></a>
                                            </ul>
                                                </div>

                                            </div>
                                            <div class="coupon-confirm">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- 店铺红包  end -->
                            <div class="count-actions">
                                <!-- 优惠券 -->
                             <!--    <div class="coupon-trigger J_useCoupon" id="J_useCoupon">
                                    <i class="fa fa-plus icon-plus "></i><?=__('使用优惠券')?>
                                </div> -->
                                <div class="coupon-result hide J_couponResult" id="J_couponResult">
                                    <i class="fa fa-selected"></i>
                                    <?=__('正在使用')?>：<span class="coupon-title J_couponTitle" id="J_couponTitle"></span>
                                    <a href="javascript:void(0)" class="J_changeConpon" id="J_changeConpon">［<?=__('修改')?>］</a>
                                </div>
                                <div class="coupon-box hide J_couponBox" id="J_couponBox">
                                    <ul class="clearfix tab-switch J_tabSwitch">
                                        <li><?=__('选择优惠券')?></li>
                                        <!-- 暂时不使用优惠码 -->
                                        <li><?=__('输入优惠券码')?></li>
                                    </ul>
                                    <div class="tab-container">
                                        <div class="tab-content list-content">

                                            <!-- 店铺优惠券 -->
                                            <div class="form-section">
                                                <?php if (empty($data['voucher_items'])): ?>
                                                    <p class="coupon-empty"><?=__('您暂时没有可用的优惠券')?></p>
                                                    <a  style="margin-left: 220px;margin-top: 80px;"  href="javascript:void(0);"
                                                       class="btn btn-gray J_couponCancel"><?=__('退出')?></a>
                                                <?php else: ?>
                                                <ul class="coupon-list list-content clearfix J_couponList"
                                                    id="J_couponList">
                                                    <?php foreach ($data['voucher_items'] as $key => $item): ?>

                                                        <?php if ($item['store_id'] == $store['store_id']): ?>
                                                            <li class="coupon-card"
                                                                data-id="<?= $item['user_voucher_id'] ?>"
                                                                data-voucher_subtotal="<?= $item['voucher_subtotal'] ?>"
                                                                data-voucher_price="<?= $item['voucher_price'] ?>"
                                                                data-choose="1">
                                                                <?= __('适用范围：') ?><?= __('满') . $item['voucher_subtotal'] . __('元减')
                                                                . $item['voucher_price'] ?><?= __('元') . $item['voucher_end_date'] . __('前有效') ?>
                                                            </li>
                                                            <?php unset($data['voucher_items'][$key]); ?>
                                                        <?php endif; ?>
                                                    <?php endforeach; ?>
                                                </ul>

                                            </div>
                                            <div class="coupon-confirm">
                                                <a href="javascript:void(0);"
                                                   class="btn btn-primary J_useSelectedCoupon"
                                                   id="J_useSelectedCoupon"><?=__('立即使用')?></a>
                                                <a href="javascript:void(0);"
                                                   class="btn btn-gray J_couponCancel"><?=__('不使用优惠券')?></a>
                                                <?php endif; ?>
                                            </div>
                                            <!-- 店铺优惠券 end -->
                                        </div>

                                        <div class="tab-content code-content hide">
                                            <div class="form-section">
                                                <label class="input-label" for="coupon_code"><?=__('请输入优惠券码')?></label>
                                                <input class="input-text coupon_code" type="text" id="coupon_code"
                                                       name="coupon_code"/>
                                            </div>
                                            <div class="coupon-confirm">
                                                <a href="javascript:void(0);"
                                                   class="btn btn-primary J_useCouponCode"
                                                   id="J_useCouponCode"><?=__('立即使用')?></a>
                                                <a href="javascript:void(0);"
                                                   class="btn btn-gray J_couponCancel"><?=__('不使用优惠券')?></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- 购物卡 -->
                                <!--                                    <div class="ecard-trigger" id="J_useEcard" data-type="normal"><i-->
                                <!--                                            class="fa fa-plus icon-plus"></i>使用礼品卡-->
                                <!--                                    </div>-->
                                <div class="ecard-result hide" id="J_ecardResult">
                                    <i class="fa fa-selected"></i> <?=__('已使用礼品卡')?> <span id="J_ecardVal"></span>
                                    <a href="javascript:void(0);" id="J_ecardModify">［<?=__('修改')?>］</a>
                                </div>
                                <!-- 现金券 -->
                                <div class="ecard-trigger hide" id="J_useRecycle" data-type="recycle">
                                    <i class="fa fa-plus icon-plus"></i><?=__('使用现金券')?>
                                </div>
                                <div class="ecard-result hide" id="J_recycleResult">
                                    <i class="fa fa-selected"></i> <?=__('已使用现金券')?> <span id="J_recycleVal"></span>
                                    <a href="javascript:void(0);" id="J_recycleModify">［<?=__('修改')?>］</a>
                                </div>

                                <div class="ecard-box hide" id="J_ecardBox">
                                    <ul class="clearfix tab-switch J_tabSwitch">
                                        <li><?=__('已绑定的礼品卡')?></li>
                                        <li><?=__('输入礼品卡以绑定')?></li>
                                    </ul>
                                    <div class="tab-container">
                                        <!-- 选卡 -->
                                        <div class="tab-content ecard-list">
                                            <div class="empty hide" id="J_ecardEmpty">
                                                <p><?=__('没有发现可用的礼品卡')?>！</p>
                                                <a href="javascript:void(0);"
                                                   class="btn btn-gray J_ecardCancel"><?=__('取消')?></a>
                                            </div>
                                            <div class="hide">
                                                <div id="J_ecardList">
                                                </div>
                                                <div class="ecard-info" id="J_ecardInfo"></div>
                                                <div class="btns">
                                                    <a href="javascript:void(0);" class="btn btn-primary"
                                                       id="J_useSelEcard"><?=__('确认以上选择')?></a>
                                                    <a href="javascript:void(0);"
                                                       class="btn btn-gray J_ecardCancel"><?=__('取消')?>
                                                        <?=__('不使用礼品卡')?></a>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- 绑卡 -->
                                        <div class="tab-content ecard-input hide">
                                            <div class="form-section">
                                                <span class="input-title"><?=__('密码')?>：</span>
                                                <!-- <label class="input-label" for="ecard_password">请输入礼品卡密码</label> -->
                                                <input class="input-text input-card" type="text" id="ecard_password"
                                                       name="ecard_password" placeholder="<?=__('请输入礼品卡密码')?>"/>
                                            </div>
                                            <div class="form-section clearfix">
                                                <span class="input-title"><?=__('验证码')?>：</span>
                                                <!-- <label class="input-label" for="ecard_captcha">请输入验证码</label> -->
                                                <input class="input-text input-captcha" type="text"
                                                       id="ecard_captcha"
                                                       placeholder="<?=__('请输入验证码')?>" name="ecard_captcha"
                                                       data-authurl="//captcha.hd.mi.com/captcha/auth?answer={answer}&service=order.mi.com&_ov=0"/>
                                                <div class="captcha-img">
                                                    <img alt="<?=__('验证码')?>" title="<?=__('点击更换验证码')?>" id="J_ecardCaptchaImg">
                                                </div>
                                            </div>
                                            <div class="form-section form-btns">
                                                <button class="btn btn-primary" id="J_bindEcard"><?=__('绑定礼品卡')?></button>
                                                <button class="btn btn-gray J_ecardCancel"><?=__('取消')?></button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="recycle-box hide" id="J_recycleBox">
                                        <div class="ecard-list recycle-list">
                                            <div id="J_recycleList">
                                            </div>
                                            <div class="ecard-info" id="J_recycleInfo"></div>
                                            <div class="btns">
                                                <a href="javascript:void(0);" class="btn btn-primary"
                                                   id="J_useSelRecycle"><?=__('确认以上选择')?></a>
                                                <a href="javascript:void(0);" class="btn btn-gray J_recycleCancel"><?=__('取消')?>
                                                    <?=__('不使用现金券')?></a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="sms-box hide" id="J_ecardSmsBox">
                                        <div class="title"><?=__('已向您绑定的手机')?><span id="J_ecardMobile">（135****6910）</span><?=__('发送验证码')?>
                                            <i
                                                class="icon-qa" id="J_ecardQa">?</i></div>
                                        <div class="form-section clearfix">
                                            <label class="input-label" for="ecard_sms"><?=__('请输入验证码')?></label>
                                            <input class="input-text input-ecard" type="text" id="ecard_sms"
                                                   name="ecard_sms"/>
                                            <span id="J_smsCountdown" class="countdown hide"><i></i><?=__('秒后重新发送')?></span>
                                            <a href="javascript:void(0);" class="repeat hide"
                                               id="J_repeatSms"><?=__('重新发送')?></a>
                                        </div>
                                        <div class="form-section form-btns">
                                            <button class="btn btn-primary" id="J_checkEcardSms"><?=__('确定')?></button>
                                            <button class="btn btn-gray" id="J_cancelEcardSms"><?=__('取消')?></button>
                                        </div>
                                        <div class="qa-detail hide" id="J_ecardQaDetail">
                                            <?=__('为保证您的资金安全，消费时需通过绑定手机的认证。若您绑定的手机号已变更，可前往账号中心修改绑定的手机号，如果原来的手机号已无法使用，可通过申诉的方式更换手机号。')?><a
                                                href="<?=url('User_Security', 'index', '', '', array(), 'default', 'e', Zero_Registry::get('base_url') . '/account.php')?>"
                                                target="_blank"><?=__('前往账号中心')?>&gt;</a>
                                        </div>
                                    </div>

                                    <div class="loading">
                                        <div class="loader"></div>
                                    </div>
                                </div>

                                <!-- 加价购 -->
                                <div class="raise-buy-box">
                                    <ul id="J_raiseBuyList">

                                        <!--S 保障计划 产品选择弹框 -->
                                        <!--                                            <li-->
                                        <!--                                                class="J_showBaoxian  selected"-->
                                        <!--                                                data-parent_itemId="2170300017_0_buy"-->
                                        <!--                                                data-goodsId="2171600010"-->
                                        <!--                                                data-itemid="2171600010_0_insurance_@2170300017_0_buy"-->
                                        <!--                                                data-price="79"-->
                                        <!--                                                data-count="1"-->
                                        <!--                                                data-agreementurl="//cart.mi.com/static/insuranceAgreement.php?type=hm_note4"-->
                                        <!--                                                onclick="_msq.push(['trackEvent', '红米Note 4X 意外保险 红米Note 4X 全网通版 香槟金 32GB_订单确认页_未添加购物车', '红米Note 4X 意外保险 红米Note 4X 全网通版 香槟金 32GB', 'pcpid', '']);"-->
                                        <!--                                            >-->
                                        <!--                                                <div class="inner">-->
                                        <!--                                                    <i class="fa fa-plus icon-plus icon-plus"></i>红米Note 4X 意外保险 红米Note-->
                                        <!--                                                    4X 全网通版 香槟金 32GB-->
                                        <!--                                                </div>-->
                                        <!--                                                <div class="add-cart-result">-->
                                        <!--                                                    <a onclick="_msq.push(['trackEvent', '红米Note 4X 意外保险 红米Note 4X 全网通版 香槟金 32GB_订单确认页_删除', '红米Note 4X 意外保险 红米Note 4X 全网通版 香槟金 32GB', 'pcpid', '']);"-->
                                        <!--                                                       href="javascript:void(0);" class="J_del del"><i-->
                                        <!--                                                            class="fa fa-close"></i></a>-->
                                        <!--                                                    <i class="fa fa-selected"></i>已选购：<span>红米Note 4X 意外保险 红米Note 4X 全网通版 香槟金 32GB</span>-->
                                        <!--                                                </div>-->
                                        <!--                                            </li>-->
                                        <!--E 保障计划 产品选择弹框 -->
                                    </ul>
                                </div>
                            </div>


                            <!-- goods and activity -->
<!--                            --><?php //echo "<pre>";print_r($data); ?>
                            <div class="row">
                                <div class="money-box" id="J_moneyBox">
                                    <ul>
                                        <li class="clearfix">
                                            <label><?=__('商品数量')?>：</label>
                                            <span
                                                class="val"><?= $data['items'][$store_key]['totalSelGoods'] ?></span>
                                        </li>
                                        <li class="clearfix">
                                            <label><?=__('金额合计')?>：</label>
                                            <span
                                                class="val"><?= $data['items'][$store_key]['productMoneySelGoods'] ?></span>
                                        </li>
                                        <li class="clearfix">
                                            <label><?=__('会员折扣')?>：</label>
                                            <span
                                                class="val"><?= $data['items'][$store_key]['orderUserDiscount'] ?><?=__('元')?></span>
                                        </li>
                                        <li class="clearfix">
                                            <label><?=__('活动优惠')?>：</label>
                                            <span class="val">-0<?=__('元')?></span>
                                        </li>
                                    <!--     <li class="clearfix">
                                            <label><?=__('优惠券抵扣')?>：</label>
                                            <span class="val"><i class="J_couponVal" id="J_couponVal">-0</i><?=__('元')?></span>
                                        </li> -->
                                        <li class="clearfix">
                                            <label><?=__('红包抵扣')?>：</label>
                                            <span class="val"><i class="J_redenvelopesVal" id="J_redenvelopesVal">-0</i><?=__('元')?></span>
                                        </li>
                                        <li class="clearfix">
                                            <label><?=__('运费')?>：</label>
                                            <span class="val"><i class="J_postageVal"
                                                                 data-id="J_postageVal">0</i><?=__('元')?></span>
                                        </li>
                                        <li class="clearfix">
                                            <label><?=__('总金额')?>：</label>
                                            <span class="val"><i class="J_totalPrice"
                                                                 data-id="J_totalPrice"><?= $data['items'][$store_key]['order_money_select_items'] ?></i><?=__('元')?></span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- goods and activity end -->
                        </div>
                    </div>
                <?php endforeach; ?>
                <!-- 店铺 end -->
            <?php endif; ?>
            <!-- 购物车 end -->
            <!-- 商品 end -->

            <div class="section section-count clearfix" id="orderSelMoneyAmount">

                <div class="row">
                    <div class="money-box clearfix" id="J_moneyBox">
                        <ul>
                            <li class="clearfix total-price">
                                <label><?=__('应付总金额')?>：</label>
                                <span class="val"><em><em style="font-size: 25px;" class="J_totalPrice"
                                                          id="J_needPayMount" data-id="J_checkoutToPay">
                                    <?= $data['orderSelMoneyAmount'] ?></em></em><?=__('元')?>
                                </span>
                            </li>
                        </ul>

                    </div>
                </div>
                <!-- goods and sctivity end -->
            </div>

            <div class="section-bar clearfix">
                <div class="fl">
                    <div class="seleced-address hide" id="J_confirmAddress">
                    </div>
                    <div class="big-pro-tip hide J_confirmBigProTip"></div>
                </div>
                <div class="fr">
                    <a href="javascript:void(0);" class="btn btn-primary  btn-lg" data-style="zoom-in" id="J_checkoutToPay"><?=__('去结算')?></a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 大家点缺货提示 -->
<div class="big-pro-tip-pop hide" id="J_popBigProTip"></div>

<!-- 禮品卡提示 S-->
<div class="modal fade modal-hide modal-lipin" id="J_lipinTip" style="padding: 20px;">
    <div class="modal-header">
        <h3 class="title"><?=__('温馨提示')?></h3>
    </div>
    <div class="modal-body">
        <p>
            <?=__('为保障您的利益与安全，下单后优惠券或红包将会被使用，')?><br>
            <?=__('且订单信息将不可修改。')?><!--请确认收货信息：-->
        </p>
       <!-- <ul>
            <li class="clearfix">
                <strong>收&nbsp;&nbsp;货&nbsp;&nbsp;人：</strong>
                <span id="J_lipinUserName"></span>
            </li>
            <li class="clearfix">
                <strong>联系电话：</strong>
                <span id="J_lipinUserPhone"></span>
            </li>
            <li class="clearfix">
                <strong>收货地址：</strong>
                <span id="J_lipinUserAddress"></span>
            </li>
        </ul>-->
    </div>
    <div class="modal-footer">
        <a href="javascript:void(0);" class="btn btn-primary" id="J_lipinSubmit"><?=__('确认下单')?></a>
        <a href="javascript:void(0);" class="btn btn-gray" data-dismiss="modal"><?=__('返回修改')?></a>
    </div>
</div>
<!--  禮品卡提示 E-->

<!-- <div class="modal fade modal-hide modal-edit-address" id="J_modalEditAddress">
    <div class="modal-body">
        <iframe height="100%" width="100%"  frameborder="0" allowfullscreen=""></iframe>
    </div>
</div> -->

<div class="modal fade modal-hide fade modal-alert" id="J_modalAlert">
    <div class="modal-bd">
        <div class="text">
            <h3 id="J_alertMsg"></h3>
        </div>
        <div class="actions">
            <button class="btn btn-primary btn-lg" data-dismiss="modal"><?=__('确定')?></button>
        </div>
        <a class="close" data-dismiss="modal" href="javascript: void(0);"><i class="fa fa-close"></i></a>
    </div>
</div>

<div class="address-top-bar" id="J_addressTopBar">
    <div class="container">
        <a href="javascript:void(0);" class="btn btn-primary" id="J_addressTopBarBtn"><?=__('选择该收货地址')?></a>
        <div class="content1111" id="J_addressTopCon">
            <span class="uname"><?=__('名字')?></span><span class="utel"><?=__('名字')?></span>
        </div>
    </div>
</div>


<div class="modal modal-warning modal-hide" id="warning-bargain-1463">
    <div class="modal-hd">
        <h2 class="title"><?=__('温馨提示')?></h2>
        <a class="close" data-dismiss="modal" href="javascript: void(0);"><i class="fa fa-close"></i></a>
    </div>
    <div class="modal-bd">
        <p>
            <b><?=__('换卡说明')?>：</b>
            <br/><br/><?=__('移动2G / 3G卡升级为移动4G卡')?>
            <br/><?=__('传统SIM大卡换手机适配的micro卡')?>
        </p>
    </div>
</div>

<div class="modal modal-warning modal-hide" id="warning-bargain-1464">
    <div class="modal-hd">
        <h2 class="title"><?=__('温馨提示')?></h2>
        <a class="close" data-dismiss="modal" href="javascript: void(0);"><i class="fa fa-close"></i></a>
    </div>
    <div class="modal-bd">
        <p>
            <b><?=__('换卡说明')?>：</b>
            <br/><br/><?=__('移动2G / 3G卡升级为移动4G卡')?>
            <br/><?=__('传统SIM大卡换手机适配的nano卡')?>
        </p>
    </div>
</div>

<!-- 保险弹窗 -->
<!-- 保险弹窗 -->

<div class="modal in hide modal-baoxian" id="J_baoxian">
    <div class="modal-header">
        <h3><?=__('意外保障服务/意外损坏保险')?></h3>
        <span class="close" data-dismiss="modal"><i class="fa fa-close"></i></span>
    </div>
    <div class="modal-body">
        <div class="con-1">
            <h4><?=__('购买保障服务/保险的设备在意外受损时可获得免费维修或换新')?></h4>
            <ul class="icon-list clearfix">
                <li>
                    <span class="icon icon-1"></span>
                    <?=__('屏幕碎裂免费换新屏')?>
                </li>
                <li>
                    <span class="icon icon-2"></span>
                    <?=__('进水、摔落免费修')?>
                </li>
                <li>
                    <span class="icon icon-3"></span>
                    <?=__('修好为止')?>
                </li>
            </ul>
            <dl class="xuzhi">
                <dt><?=__('为保障您的权益，购买前请仔细阅读')?>：</dt>
                <dd>· <?=__('本保障服务/保险目前仅适用于有限的产品类型，不同产品的保障规则会有所差异，请以详细条款为准；')?></dd>
                <dd>· <?=__('本保障服务/保险自您收到设备起，有效期为一年，若您在收到设备7日内取消保障服务/保险，请连同设备一起申请退货。')?></dd>
                <dd>· <?=__('故意行为导致的设备损坏以及盗窃、抢劫、遗失设备等不在服务保障范围内（具体以详细条款为准）。')?></dd>
            </dl>
        </div>
    </div>
    <div class="modal-footer clearfix">
        <p>
            <span class="J_baoxianAgree">
                <i class="fa fa-checkbox"></i>
                <?=__('我已经阅读并同意')?>
            </span>
            《<a href="https://api.jr.mi.com/insurance/document/phone_accidentIns_rules.html"
                target="_blank"><?=__('保险条款')?></a>》、
            《<a href="https://api.jr.mi.com/insurance/document/phone_accidentIns_instruction.html"
                target="_blank"><?=__('投保须知')?></a>》、
            《<a href="https://api.jr.mi.com/insurance/document/phone_accidentIns_commonQuestions.html"
                target="_blank"><?=__('常见问题')?></a>》
        </p>
        <a class="btn btn-primary J_buyBaoxian"><span class="num"></span><?=__('确认并购买')?></a>
        <a class="btn btn-gray hide" data-dismiss="modal" aria-hidden="true"><?=__('取消')?></a>
    </div>
</div>

<div class="modal modal-hide fade modal-invoice-faq" id="J_modalInvoiceFaq">
    <div class="modal-hd">
        <h2 class="title"><<?=__('发票常见问题')?>/h2>
        <a class="close" data-dismiss="modal" href="javascript: void(0);"><i class="fa fa-close"></i></a>
    </div>
    <div class="modal-bd">
        <h4>1.<?=__('为什么当我选择开具单位抬头发票时，需要填写纳税⼈识别号？纳税⼈识别号哪⾥获取？')?></h4>
        <p>
            <?=__('根据国家税务总局公告2017年第16号第⼀条规定：⾃2017年7⽉1⽇起，购买⽅为企业的，索取增值税普通发票时，应向销售⽅提供纳税⼈识别号或统⼀社会信⽤代码；销售⽅为其开具增值税普通发票时，应在“购买⽅纳税⼈识别号”栏填写购买⽅的纳税⼈识别号或统⼀社会信⽤代码。不符合规定的发票，不得作为税收凭证。纳税⼈识别号有两种⽅式获取：①联系公司财务咨询开票信息；②登录全国组织代码管理中⼼查询。')?><span
                class="light">（*<?=__('商城⽬前使⽤的纸质发票类型属于通⽤机打发票，不在公告规定范畴内，发票规格本⾝⽆法添加税号，⽆需添加税号即可报销使⽤，所以暂不⽀持纸质发票填写单位企业税号。')?>）</span>
        </p>
        <h4>2.<?=__('非个人用户抬头的电子发票是否需要填写单位名称和纳税人识别号？')?></h4>
        <p><?=__('需要填写。国家税务总局要求，不符合规定的发票，不得作为税收凭证。')?></p>
        <h4>3.<?=__('填写税号付款后是否可修改？')?></h4>
        <p><?=__('暂不支持修改，请认真确认后付款。')?></p>
        <h4>4.<?=__('发票的类型有哪些？')?></h4>
        <p><?=__('目前可支持开具电子发票、通用机打发票。')?></p>
        <h4>5.<?=__('发票⾦额包含优惠券、礼品卡吗？')?></h4>
        <p><?=__('发票⾦额为实际⽀付⾦额，不包含优惠券、礼品卡等。')?></p>
        <h4>6.<?=__('什么是电⼦发票？')?></h4>
        <p><?=__('电⼦发票是指在购销商品、提供或者接受服务以及从事其他经营活动中，开具、收取的以电⼦⽅式存储的收付款凭证
            。⼩米⽹开具的电⼦发票均为真实有效的合法发票，与传统纸质发票具有同等法律效⼒，可作为⽤户维权、保修的有效凭据。')?></p>
        <h4>7.<?=__('电⼦发票什么时候开具？')?></h4>
        <p><?=__('订单在⽤户确认收货，订单完成后开具电⼦发票。')?></p>
        <h4>8.<?=__('电⼦发票在订单完成后，可在哪⾥查看？')?></h4>
        <p><?=__('订单完成后，你可以登录个人账户，在订单详情页中查看和下载PDF格式电子发票。')?></p>
        <h4>9.<?=__('电⼦发票如何验证？')?></h4>
        <p><?=__('电⼦发票下载成功后，客户可凭借电⼦发票上所标⽰的发票代码、发票号码、防伪码在国税局授权的发票服务平台或北京市国家税局⽹站进⾏查询验证。')?></p>
        <h4>10.<?=__('选择开具电⼦发票的顾客申请部分退货，发票如何处理？')?></h4>
        <p><?=__('开具电⼦发票的订单申请部分退货，原电⼦发票会通过系统⾃动冲红（原电⼦发票显⽰⽆效），并对未发⽣退货的商品重新⾃动开具电⼦发票。如整单退货，则我司将原电⼦发票做冲红处理（原电⼦发票显⽰⽆效）。')?></p>
        <h4>11.<?=__('遇到质量问题，电⼦发票是否能作为维权的依据？')?></h4>
        <p><?=__('根据北京市国家税务局、北京市地⽅税务局、北京市商务委员会、北京市⼯商⾏政管理局《关于电⼦发票应⽤试点若⼲事项的公告》（2013年第8号）、《关于扩
            ⼤电⼦发票应⽤试点范围若⼲事项的公告》（2013年第18号⽂），电⼦发票与纸质发票具有相同法律效⼒，可作为售后、维权凭据。')?></p>
    </div>
</div>

<div class="div hide">

</div>
<script id="J_newAddressTemplate" type="text/x-dot-template">
    <div class="address-item J_addressItem "
         data-ud_id="{{=it.ud_id}}"
         data-consignee="{{=it.uname}}"
         data-tel="{{=it.phone}}"
         data-province_id="{{=it.province}}"
         data-province_name="{{=it.provinceName}}"
         data-city_id="{{=it.city}}"
         data-city_name="{{=it.cityName}}"
         data-county_id="{{=it.county}}"
         data-county_name="{{=it.countyName}}"
         data-area="{{=it.area}}"
         data-area-name="{{=it.areaName}}"
         data-address="{{=it.address}}"
         data-tag_name="{{=it.tag}}">
        <dl>
            <dt>
                <span class="tag">{{=it.tag}}</span>
                <em class="uname">{{=it.uname}}</em>
            </dt>
            <dd class="utel">{{=it.phone}}</dd>
            <dd class="uaddress">
                {{=it.provinceName}} {{=it.cityName}} {{=it.countyName}} {{=it.areaName}}
                <br>
                {{=it.address}}
            </dd>
        </dl>
        <div class="actions">
            <a href="javascript:void(0);" class="modify J_addressModify">修改</a>
        </div>
    </div>
</script>

<script id="J_checkoutMoneyTemplate" type="text/x-dot-template">
    <ul>
        <li class="clearfix">
            <label><?=__('商品件数')?>：</label>
            <span class="val">{{=it.total_count}}<?=__('件')?></span>
        </li>
        <li class="clearfix">
            <label><?=__('商品总价')?>：</label>
            <span class="val">{{=it.productMoney}}<?=__('元')?></span>
        </li>
        {{? it.ecards.ecard_amount}}
        <li class="clearfix">
            <label><?=__('券卡支付')?>：</label>
            <span class="val">-{{=it.ecards.ecard_amount}}<?=__('元')?></span>
        </li>
        {{? }}
        <li class="clearfix">
            <label><?=__('活动优惠')?>：</label>
            <span class="val">-{{=it.activityDiscountMoney}}<?=__('元')?></span>
        </li>
        <li class="clearfix">
            <label><?=__('优惠券抵扣')?>：</label>
            <span class="val"><i id="J_couponVal">-0</i><?=__('元')?></span>
        </li>
        <li class="clearfix">
            <label><?=__('红包抵扣')?>：</label>
            <span class="val"><i id="J_redenvelopesVal">-0</i><?=__('元')?></span>
        </li>
        <li class="clearfix">
            <label><?=__('运费')?>：</label>
            <span class="val"><i data-id="J_postageVal">{{=it.shipment}}</i><?=__('元')?></span>
        </li>
        <li class="clearfix total-price">
            <label><?=__('应付总额')?>：</label>
            <span class="val"><em data-id="J_totalPrice">{{=it.need_pay_amount}}</em><?=__('元')?></span>
        </li>
    </ul>
</script>

<script id="J_checkoutGoodsTemplate" type="text/x-dot-template">
    {{~it :value:index}}
    <li class="clearfix">
        <div class="col col-img">
            <img src="{{=value.image_url}}" width="30" height="30">
        </div>
        <div class="col col-name">
            <a href="{{=value.product_url}}" target="_blank">
                {{=value.product_name}}
            </a>
        </div>
        <div class="col col-price">
            {{=value.salePrice}}<?=__('元')?> x {{=value.num}}
        </div>
        <div class="col col-status">
            <?=__('有货')?>
        </div>
        <div class="col col-total">
            {{=value.subtotal}}<?=__('元')?>
        </div>
    </li>
    {{~}}
</script>


<!--结算提示 -->
<script id="J_tipGoodsTemplate" type="text/x-dot-template">
    <div class="modal fade modal-hide  modal-tip-goods modal-tip-goods-{{=it.data.items.length}}"
         id="J_modalTipGoods">
        <div class="modal-hd">
            <h3 class="title">{{=it.msg}}</h3>
            <a class="close" data-dismiss="modal" href="javascript: void(0);"><i class="fa fa-close"></i></a>
        </div>
        <div class="modal-bd">
            {{? it.data.items && it.data.items.length}}
            <ul class="list clearfix" id="J_tipGoodskList">
                {{~it.data.items :itemValue:itemIndex}}
                <li>
                    {{? itemValue.image_url}}
                    <img src="{{=itemValue.image_url}}" width="160" height="160"
                         alt="{{=itemValue.product_name}}">
                    {{? }}
                    <h3>{{=itemValue.product_name}}</h3>
                    <p class="price">{{=itemValue.salePrice}}<?=__('元')?></p>
                </li>
                {{~}}
            </ul>
            {{? }}
        </div>
        <div class="modal-ft">
            <a href="<?= url('Cart', 'order') ?>" class="btn btn-primary"><?=__('返回购物车')?></a>
        </div>
    </div>
</script>

<!-- 购物卡列表 -->
<script id="J_ecardTemplate" type="text/x-dot-template">
    <div class="table-wrapper">
        <ul class="clearfix">
            <li class="col-1"><?=__('选择')?></li>
            {{? it.type === 'recycle'}}
            <li class="col-2"><?=__('券号')?></li>
            {{?? }}
            <li class="col-2"><?=__('卡号')?></li>
            {{? }}
            <li class="col-3"><?=__('本次使用')?>（<?=__('元')?>）</li>
            <li class="col-4"><?=__('余额')?>（<?=__('元')?>）</li>

            {{? it.type === 'normal'}}
            <li class="col-5"><?=__('有效期至')?></li>
            {{? }}
        </ul>
        {{? it.data.length > 5 }}
        <div class="table-scroll">
            {{?? }}
            <div>
                {{? }}
                <table>
                    <tbody>
                    {{~it.data :itemValue:itemIndex}}
                    {{? itemValue.isSel}}
                    <tr class="J_ecardItem selected" data-id="{{=itemValue.card_id}}"
                        data-balance="{{=itemValue.balance}}">
                        {{?? }}
                    <tr class="J_ecardItem" data-id="{{=itemValue.card_id}}"
                        data-balance="{{=itemValue.balance}}">
                        {{? }}
                        <td class="col-1"><i class="fa fa-* icon-checkbox J_ecardCheckbox">&#x221a;</i></td>
                        <td class="col-2">
                            {{=itemValue.card_id}}
                            {{? itemValue.type === 'phone_ecard' || itemValue.type === 'cash_ecard'}}
                            （{{=itemValue.name}}）
                            {{? }}
                        </td>
                        <td class="col-3 use J_income">0</td>
                        <td class="col-4 J_balance">{{=itemValue.balance}}</td>

                        {{? it.type === 'normal'}}
                        <td class="col-5">{{=itemValue.end_time_format}}</td>
                        {{? }}
                    </tr>
                    {{~}}
                    </tbody>
                </table>
            </div>
        </div>
</script>

<?php //$this->lazyJs('tt/checkout') ?>
<?php $this->lazyJs('checkout') ?>
<?php $this->lazyJs('usercenter') ?>
<?php //$this->lazyJs('plugins/validator/jquery.validator.min', true) ?>
<?php //$this->lazyJs('plugins/validator/zh-CN', true) ?>
<script>
    var J_RedenvelopsBox = document.querySelector('#J_RedenvelopsBox')
    var J_useRedenvelops = document.querySelector('#J_useRedenvelops')
    var s = document.querySelector('.s')
    var ss = document.querySelector('.ss')
    document.addEventListener("click", function (e) {
        if (e.target !== J_RedenvelopsBox && e.target !==J_useRedenvelops && e.target !== s && e.target !== ss ) {
                $('#J_RedenvelopsBox').addClass('hide')
        }
    })

</script>