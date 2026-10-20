<link rel="stylesheet" type="text/css" href="<?= $this->css('checkout') ?>"/>
<!-- .site-mini-header END -->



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


<!-- 收货地址管理 -->
<div class="wrap shippingAddress clearfix">
    <ul class="clearfix">
        <li class="current">
            <a href="javascript:;" class="default">默认</a>
            <dl>
                <dt>
                    <svg class="icon" aria-hidden="true">
                        <use xlink:href="#icon-dizhi"></use>
                    </svg>
                    收货地址
                </dt>
                <dd>张三</dd>
                <dd>1666666666</dd>
                <dd>上海市闵行区出发滨路1023号出发滨路1023号</dd>
            </dl>
        </li>
        <li>
            <a href="javascript:;" class="default">默认</a>
            <dl>
                <dt>
                    <svg class="icon" aria-hidden="true">
                        <use xlink:href="#icon-dizhi"></use>
                    </svg>
                    收货地址
                </dt>
                <dd>张三</dd>
                <dd>1666666666</dd>
                <dd>上海市闵行区出发滨路1023号出发滨路1023号</dd>
            </dl>
        </li>
        <li>
            <a href="javascript:;" class="default">默认</a>
            <dl>
                <dt>
                    <svg class="icon" aria-hidden="true">
                        <use xlink:href="#icon-dizhi"></use>
                    </svg>
                    收货地址
                </dt>
                <dd>张三</dd>
                <dd>1666666666</dd>
                <dd>上海市闵行区出发滨路1023号出发滨路1023号</dd>
            </dl>
        </li>
    </ul>
    <div class="newAddress alignleft">
        <a href="javascript:;">新建地址</a>
        <a href="javascript:;">显示全部</a>
    </div>
</div>
<!-- 店铺名称1 -->
<div class="shopDetails wrap">
    <div class="container ">
        <div class="row shopDetails_head">
            <div class="col-xs-6">
                <div class="row ">
                    <div class="col-xs-6"><b>店铺名称</b></div>
                    <div class="col-xs-6">商品名称</div>
                </div>
            </div>
            <div class="col-xs-6">
                <div class="row">
                    <div class="col-xs-3">规格</div>
                    <div class="col-xs-3">单价</div>
                    <div class="col-xs-3">数量</div>
                    <div class="col-xs-3">小计</div>

                </div>
            </div>

        </div>
        <!-- 列表 -->
        <div class="row shopDetails_list">
            <div class="col-xs-6">
                <div class="row ">
                    <div class="col-xs-6 details_img">
                        <a href="javascript:;">
                            <img src="<?=Zero_Registry::get('base_url')?>/shop/static/src/default/images/讯有演示站-购物车_06.png" alt="">
                        </a>
                    </div>
                    <div class="col-xs-6 details_name">
                        三只松鼠零食大礼包，网红坚果组合休闲小吃
                    </div>
                </div>
            </div>
            <div class="col-xs-6">
                <div class="row details_right">
                    <div class="col-xs-3">1kg</div>
                    <div class="col-xs-3">49.9</div>
                    <div class="col-xs-3">&nbsp;&nbsp;2</div>
                    <div class="col-xs-3" style="color: red">￥49.9</div>

                </div>
            </div>
        </div>
        <!-- 列表 -->
        <div class="row shopDetails_list">
            <div class="col-xs-6">
                <div class="row ">
                    <div class="col-xs-6 details_img">
                        <a href="javascript:;">
                            <img src="<?=Zero_Registry::get('base_url')?>/shop/static/src/default/images/讯有演示站-购物车_06.png" alt="">
                        </a>
                    </div>
                    <div class="col-xs-6 details_name">
                        三只松鼠零食大礼包，网红坚果组合休闲小吃
                    </div>
                </div>
            </div>
            <div class="col-xs-6">
                <div class="row details_right">
                    <div class="col-xs-3">1kg</div>
                    <div class="col-xs-3">49.9</div>
                    <div class="col-xs-3">&nbsp;&nbsp;2</div>
                    <div class="col-xs-3" style="color: red">￥49.9</div>
                </div>
            </div>
        </div>
    </div>
    <!-- 备注 -->
    <div class="unitPrice">
        <div class="row unitPriceRow">
            <!-- 左 -->
            <div class="col-xs-6 unitPrice_left">
                <ul>
                    <li><span>备注 :</span> <textarea name="" id="beizhu" class="beizhu"></textarea></li>
                    <li class="message">发票信息 : <p></p>
                    </li>
                    <li class = "labelLi"><input type="checkbox" name="" id="invoice"><label for="invoice"></label>&nbsp;&nbsp;&nbsp;我要开发票</li>
                </ul>
            </div>
            <!-- 中 -->
            <div class="col-xs-3"></div>
            <!-- 右 -->
            <div class="col-xs-3 unitPrice_right">
                <div class="row">
                    <div class="col-xs-2"></div>

                    <div class="col-xs-5">
                        <li>金额汇总:</li>
                        <li>物流运费:</li>
                        <li>店铺合计:</li>
                    </div>
                    <div class="col-xs-5 unitPrice_li">
                        <li>99</li>
                        <li>￥0</li>
                        <li>99</li>
                    </div>
                </div>
                <ul>

                </ul>
            </div>

        </div>
    </div>
</div>
<!-- 店铺名称2 -->
<div class="shopDetails wrap">
    <div class="container ">
        <div class="row shopDetails_head">
            <div class="col-xs-6">
                <div class="row ">
                    <div class="col-xs-6"><b>店铺名称</b></div>
                    <div class="col-xs-6">商品名称</div>
                </div>
            </div>
            <div class="col-xs-6">
                <div class="row">
                    <div class="col-xs-3">规格</div>
                    <div class="col-xs-3">单价</div>
                    <div class="col-xs-3">数量</div>
                    <div class="col-xs-3">小计</div>

                </div>
            </div>

        </div>
        <!-- 列表 -->
        <div class="row shopDetails_list">
            <div class="col-xs-6">
                <div class="row ">
                    <div class="col-xs-6 details_img">
                        <a href="javascript:;">
                            <img src="<?=Zero_Registry::get('base_url')?>/shop/static/src/default/images/讯有演示站-购物车_06.png" alt="">
                        </a>
                    </div>
                    <div class="col-xs-6 details_name">
                        三只松鼠零食大礼包，网红坚果组合休闲小吃
                    </div>
                </div>
            </div>
            <div class="col-xs-6">
                <div class="row details_right">
                    <div class="col-xs-3">1kg</div>
                    <div class="col-xs-3">49.9</div>
                    <div class="col-xs-3">&nbsp;&nbsp;2</div>
                    <div class="col-xs-3" style="color: red">￥49.9</div>

                </div>
            </div>
        </div>
        <!-- 列表 -->
        <div class="row shopDetails_list">
            <div class="col-xs-6">
                <div class="row ">
                    <div class="col-xs-6 details_img">
                        <a href="javascript:;">
                            <img src="<?=Zero_Registry::get('base_url')?>/shop/static/src/default/images/讯有演示站-购物车_06.png" alt="">
                        </a>
                    </div>
                    <div class="col-xs-6 details_name">
                        三只松鼠零食大礼包，网红坚果组合休闲小吃
                    </div>
                </div>
            </div>
            <div class="col-xs-6">
                <div class="row details_right">
                    <div class="col-xs-3">1kg</div>
                    <div class="col-xs-3">49.9</div>
                    <div class="col-xs-3">&nbsp;&nbsp;2</div>
                    <div class="col-xs-3" style="color: red">￥49.9</div>
                </div>
            </div>
        </div>
    </div>
    <!-- 备注 -->
    <div class="unitPrice">
        <div class="row unitPriceRow">
                <!-- 左 -->
                <div class="col-xs-6 unitPrice_left">
                        <ul>
                            <li><span>备注 :</span> <textarea name="" id="beizhu" class="beizhu"></textarea></li>
                            <li class="message">发票信息 : <p></p>
                            </li>
                            <li class = "labelLi" id = "labelLi">
                                <input type="checkbox" name="" id="invoice2"><label for="invoice2" id = "invoice2_label"></label>&nbsp;&nbsp;&nbsp;我要开发票
                            </li>
                        </ul>
                    </div>
            <!-- 中 -->
            <div class="col-xs-3"></div>
            <!-- 右 -->
            <div class="col-xs-3 unitPrice_right">
                <div class="row">
                    <div class="col-xs-2"></div>

                    <div class="col-xs-5">
                        <li>金额汇总:</li>
                        <li>物流运费:</li>
                        <li>店铺合计:</li>
                    </div>
                    <div class="col-xs-5 unitPrice_li">
                        <li>99</li>
                        <li>￥0</li>
                        <li>99</li>
                    </div>
                </div>
                <ul>

                </ul>
            </div>

        </div>
    </div>
</div>
<!-- 去付款  -->
<div class="toPay">
    <div class="wrap">
        <div class="row">
            <div class="col-xs-5"></div>
            <div class="col-xs-1"></div>
            <div class="col-xs-2">
                普通会员折扣: <b>-￥9.99</b>
            </div>
            <div class="col-xs-2 realPay">
                实付款: <b>￥199.9</b>
            </div>
            <div class="col-xs-2 fukuan">
                <a href="<?=url('User_Order', 'confirmPay2', '', 'order_id=DD-20191113-0011')?>">去付款</a>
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
            <?=__('为保障您的利益与安全，下单后优惠券将会被使用，')?><br>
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