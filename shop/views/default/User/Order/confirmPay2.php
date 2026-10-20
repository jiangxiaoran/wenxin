<?php
$delivery = $data['order'][0]['delivery'];
$order_rows = $data['order'];
$order_payment_amount = 0;
foreach ($order_rows as $order_row){
    $order_payment_amount += $order_row['order_payment_amount'];
}


?>
<script>
    item_pay = {
        payment_type_id:"<?= $data['order'][0]['payment_type_id']?>",
        order_id:"<?= s('order_id', '')?>"
    }
</script>
<style>

    .order-detail ul li .content{
        margin: 0;
        padding: 0;
    }
    .order-detail ul li .label{
        float: left;
        width: 85px;
        line-height: 24px;
        margin-bottom: 8px;
        color: #333;
    }
    .payment-box .payment-body .box div{
        /*margin-top:15px;*/
        /*color:#76757a;*/
        padding:10px;
        color:#666;
        font-size:14px;
        border:1px solid #e7e7e7;
        margin-bottom:10px;
    }
    input[type='password'] {
        height: 40px;
        line-height: 40px;
        border: 1px solid #e1e1e1;
    }
    .pay-input {
        width: 264px !important;
    }
    .spanmt{
        line-height: 40px;
    }

</style>
<link rel="stylesheet" type="text/css" href="<?= $this->css('pay_comfirm') ?>"/>
<div class="page-main">
    <div class="container confirm-box">
        <form target="_blank" action="#" id="J_payForm" method="post">
            <div class="section section-order">
                <div class="order-info clearfix">
                    <div class="fl">
                        <h2 class="title">订单提交成功！去付款咯～</h2>
                        <p class="order-time" id="J_deliverDesc"></p>
                        <p class="order-time">签收须知：请您与快递一起当面拆箱验货<br/>
                                <!--请在<span class="pay-time-tip"><?php/*= @$order['time_remain'] */?></span>内完成支付, 超时后将取消订单</p>-->
                        <p class="post-info" id="J_postInfo">
                            收货信息：<?= $delivery['da_name'] . "&nbsp;&nbsp;" . substr_replace($delivery['da_mobile'], "***", 3, 4) ?>
                            &nbsp;&nbsp;
                            <?= $delivery['da_province'] ?>&nbsp;&nbsp;<?= $delivery['da_city'] ?>&nbsp;&nbsp;
                            <?= $delivery['da_county'] ?>&nbsp;&nbsp;<?= $delivery['da_address'] ?>
                        </p>
                    </div>
                    <div class="fr">
                        <p class="total">
                            应付总额：<span class="money"><em><?= $order_payment_amount ?></em>元</span>
                        </p>
                        <a href="javascript:void(0);" class="show-detail" id="J_showDetail">订单详情<i
                                class="fa fa-sort-down"></i></a>
                    </div>
                </div>
                <i class="iconfont icon-right">&#x221a;</i>
                <div class="order-detail">
                    <?php foreach ($order_rows as $order_row):?>
                    <ul>
                        <li class="clearfix">
                            <div class="label">订单号：</div>
                            <div class="content">
                                <span class="order-num">
                                    <?= $order_row['order_id'] ?>
                                </span>
                            </div>
                        </li>
                        <li class="clearfix">
                            <div class="label">收货信息：</div>
                            <div class="content">
                                <?= $order_row['delivery']['da_name'] . "&nbsp;&nbsp;" . substr_replace($order_row['delivery']['da_mobile'], "***", 3, 4) ?>
                                &nbsp;&nbsp;
                                <?= $order_row['delivery']['da_province'] ?>&nbsp;&nbsp;<?= $order_row['delivery']['da_city'] ?>&nbsp;&nbsp;
                                <?= $order_row['delivery']['da_county'] ?>&nbsp;&nbsp;<?= $order_row['delivery']['da_address'] ?>
                            </div>
                        </li>
                        <li class="clearfix">
                            <div class="label">商品名称：</div>
                            <div class="content">
                                <?= $order_row['order_title'] ?>
                            </div>
                        </li>
                        <li class="clearfix">
                            <div class="label">配送时间：</div>
                            <div class="content">
                                <?= $order_row['delivery_time_name'] ?>
                            </div>
                        </li>
                        <li class="clearfix">
                            <div class="label">发票信息：</div>
                            <div class="content">
                                <?= $order_row['order_invoice_title'] ?>
                            </div>
                        </li>
                    </ul>
                    <?php endforeach;?>
                </div>
            </div>


            <div class="section section-payment" id="J_paymentBox">
                <div class="cash-title" id="J_cashTitle">
                    选择以下支付方式付款
                </div>

                <div class="payment-box " >
                    <div class="payment-header clearfix">
                        <h3 class="title">站内支付 余额</h3>
                    </div>
                    <div class="payment-body">
                        <p class="yue_pay hide">使用余额支付</p>
                        <div class="box clearfix">

                            <div id="select_money" class="select_money" style="border-color: #e7e7e7;">
                                <span style="line-height: 30px;height: 30px;"><input type="checkbox" class="pay_yue" id="pay_money" name="choice" value="money" style="width: 22px;height: 22px;"><label for="pay_money">使用预存款支付（可用余额：￥<em id="availablePredeposit" v-text="pay_info.user_money"></em>）</label></span>
                                <span id="pay_money_span" v-if="pay_info.user_money < pay_info.pay_amount" style="height: 30px;margin-left:73px;color:red;" v-text="'可用余额不足'"></span>
                                <input type="hidden" name="money" id="money" :value="pay_info.user_money">
                                <!--  用余额支付的金额  -->
                                <input type="hidden" name="pm_money" id="pm_money" :value="pay_info.pay_amount">
                                <span id="pay_money_span" style="margin-left:73px;color:red;"></span>

                                <p id="pay_password" class="hide" style="margin-top: 10px;">
                                    <span class="spanmt">输入支付密码 :&nbsp;</span>
                                    <input type="password" class="inp pay-input" id="paymentPassword" autocomplete="off">
                                    <!-- @todo 忘记支付密码和支付的URL -->
                                    <span class="msg-box hide red">支付密码错误，<a style="color: hsl(205, 66%, 48%);border-bottom-color: hsl(206, 57%, 76%);text-decoration: underline;" href="#">忘记支付密码</a></span>
                                </p>
                            </div>

                        </div>
                    </div>
                </div>


                <div class="payment-box ">
                    <div class="payment-header clearfix">
                        <h3 class="title">选择在线支付</h3>
                        <span class="desc"></span>
                    </div>
                    <div class="payment-body">
                        <ul class="clearfix payment-list J_paymentList J_linksign-customize">
                            <li class="pay_type" v-for="item in pay_info.payment_list" v-if="item.payment_channel_code!='money' && item.payment_channel_code!='wx_app'">
                                <input type="radio" :data-channel_id="item.payment_channel_id" name="payment_channel_code" :value="item.payment_channel_code"/>
                                <img :src=" static_url + '/images/pay_type/'+item.payment_channel_code + '.png'" :alt="item.payment_channel_name" style="margin-left: 0;"/>
                            </li>
                        </ul>
<!--                        <div class="event-desc">-->
<!--                            <p>支 付 宝：支付宝扫码支付，赢1999元红包</p>-->
<!--                            <p>钱包：绑定新卡支付，享最高立减99元</p>-->
<!--                            <a href="" class="more" target="_blank">了解更多&gt;</a>-->
<!--                        </div>-->
                    </div>
                    <div class="mg clearfix" style="margin-top:14px;">
                        <p class="">支付金额：<em class="online_money" data-pay_money="<?= $order_payment_amount ?>">￥<?= $order_payment_amount ?></em></p>
                    </div>
                </div>
                <div class="pay-btn"> <a href="javascript:void(0);" id="pay_btn" class="btn btn-primary btn-lg">确认支付</a> </div>



            </div>
        </form>
    </div>
</div>

<!--现金账户 提示框-->
<div class="modal fade modal-hide modal-balance-pay" id="J_balancePay">
    <div class="modal-header">
        <h3>现金账户安全验证</h3>
        <span class="close" data-dismiss="modal"><i class="iconfont">&#xe602;</i></span>
    </div>
    <div class="modal-body">
        <p>
            为了确保您的购物安全<br>
            已向您当前的联系电话 <span class="num" id="J_cashPayPhone"></span> 发送验证码
        </p>
        <div class="form-section">
            <label class="input-label" for="verifycode">请输入验证码</label>
            <input class="input-text" type="text" id="verifycode" name="verifycode">
            <span class="btn btn-block hide" id="J_sendAgain"></span>
        </div>
        <div class="tip" id="J_checkCodeTip"></div>
    </div>
    <div class="modal-footer">
        <a class="btn btn-gray" data-dismiss="modal" href="javascript:void(0);">取消</a>
        <a class="btn btn-primary" id="J_checkCodeBtn" href="javascript:void(0);">确认</a>
    </div>
</div>

<!-- 支付提示框 -->
<div class="modal fade modal-hide modal-pay-tip" id="J_payTip" aria-hidden="false">
    <div class="modal-header">
        <h3>正在支付...</h3>
        <a class="close" data-dismiss="modal" href="javascript: void(0);"><i class="iconfont">&#xe602;</i></a>
    </div>
    <div class="modal-body clearfix">
        <div class="success">
            <h4>支付成功了</h4>
            <p><a href="<?= url('User_Order', 'detail', '', array('order_id' => s('order_id','')))?>">立即查看订单详情 &gt;</a></p>
        </div>
        <div class="fail">
            <h4>如果支付失败</h4>
            <p><a href="#" target="_blank">查看支付常见问题 &gt;</a></p>
        </div>
    </div>
</div>

<div class="modal modal-hide fade modal-alert" id="J_modalAlert">
    <div class="modal-bd">
        <div class="text">
            <h3 id="J_alertMsg"></h3>
        </div>
        <div class="actions">
            <button class="btn btn-primary btn-lg" data-dismiss="modal">确定</button>
        </div>
        <a class="close" data-dismiss="modal" href="javascript: void(0);"><i class="iconfont">&#xe602;</i></a>
    </div>
</div>

<div class="modal modal-hide fade modal-alipay" id="J_modalAlipay">
    <div class="modal-bd">
        <div class="loading">
            <div class="loader"></div>
        </div>
        <iframe name="alipayQrcodeIframe" scrolling="no" frameborder="0" width="100%" height="100%"></iframe>
    </div>
    <a class="close" data-dismiss="modal" href="javascript: void(0);"><i class="iconfont">&#xe602;</i></a>
</div>

<div class="modal modal-hide fade modal-weixin-pay" id="J_modalWeixinPay">
    <div class="modal-hd">
        <span class="title">微信支付</span>
        <a class="close" data-dismiss="modal" href="javascript: void(0);"><i class="iconfont">&#xe602;</i></a>
    </div>
    <div class="modal-bd" id="J_showWeixinPayExample">
        <div class="code" id="J_weixinPayCode">
            <div class="loading">
                <div class="loader"></div>
            </div>
        </div>
        <div class="msg">
            请使用 <span>微信</span> 扫一扫<br>二维码完成支付
        </div>
    </div>
    <div class="example" id="J_weixinPayExample"></div>
</div>

<div class="deliver-beta hide" id="J_deliverBeta">
    <p>预计送达时间功能处于测试阶段，若您在下单时已选择“周末送货”或“工作日送货”，则会顺延至您要求的时间，如果发现预计送达时间不准确，期待您的反馈，我们会及时改进。</p>
    <a href="//static.mi.com/feedback/" target="_blank">问题反馈 &gt;</a>

    <i class="arrow arrow-a"></i>
    <i class="arrow arrow-b"></i>
</div>



<script type="text/javascript" src="<?=$this->js('vue.min', true)?>"></script>
<?php $this->lazyJs('pay-lists') ?>
