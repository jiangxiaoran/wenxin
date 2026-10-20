<?php
$delivery = $data['order'][0]['delivery'];
$order_rows = $data['order'];
$order_payment_amount = 0;
//echo "<pre>";print_r($order_rows);die;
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

[v-cloak]{

display: none;
}
  .out-item{
    border-color: #e7e7e7; 
    }
    .citem-a{
        line-height: 30px !important;
        height: 30px !important;
    }
    .pay_yue{
        width: 22px !important;
        height: 22px !important;
    }
    .item-p{
        margin-top: 10px;
        border: none !important;

    }

    .info-item{
         border:none !important;
         border-bottom: 1px solid #e7e7e7 !important;
         position:relative;
    }
    .item-title{
      display:block;
      position:absolute;
      top:0px;
      left: 0px;
      border:none !important;
    }
    .item-content{
      display:block;
      position:relative;
      margin-left:70px;
      height: 15px;
      line-height: 15px;
      border:none !important;
    }
    
    .proffimg{
        /*****
        display:block;
        width: 100% !important;
        height: 100% !important;
        border: 1px solid #e1e1e1;
        border-radius: 0;
        padding: 0px;
        ****/

        display: inline-block;
        
         border: 1px solid #e1e1e1;
         padding: 7px;
        line-height: 1.42857143;

    }
    .proffimg  .proimg-ims{
        display:block;
        width: 100px;
        height: 100px;

    }

    .item-h{
         height: auto !important;
    }
    #proff-main{
        position:relative;
        border:none !important;
        /*****
        width: 116px !important;
        height: 116px !important;
        ****/
    }
    #proff-main AAAdiv.moxie-shim-html5{
        width: 100% !important;
        height: 100% !important;
        border:none !important;
        z-index: 999 !important;
        cursor:pointer;
    }

    #proff-main div.moxie-shim-html5{
       
        border:none !important;
       
    }
    .tips{
        font-size: 14px;
    }
    .flex {
        display: flex;
    }
    .cardListBox {
        display: none;
    }
    .cardList {

    }
    .cardList .selected {
        border:1px solid #ff6700 !important;
    }
    .cardList .card {
        width: 174px;
        height: 60px;
        border: 1px solid #999;
        margin-right: 14px;
        margin-bottom: 14px;
        border: 1px solid #e0e0e0;
        padding: 10px;
    }

    .cardList .card p {
        color: #333;
    }
    .cardList .card span {
        color: #666;
    }

    /**** 白条 ***/

   .pay-channel-type{
        width: 100%;
        line-height: 32px;
        padding-top: 8px;
       position: relative;
    }

    .pay-channel-type div {
        padding: 0px !important;
        color: #666;
        font-size: 14px;
        border: 0px solid #e7e7e7 !important;
        margin-bottom: 0px !important;
        margin: 0px !important;
    }

    .pointer-g{
        cursor: pointer;
    }

    .pay-channel-type  .pay-channel-logo {
        width: 26px;
        height: auto;
        margin: 0 auto;
        margin-right: 8px;
        vertical-align: middle;
    }
    .pay-channel-type .pay-channel-name{
        font-size: 16px;
        color: #333;
        font-family: Microsoft Yahei;
        margin-right: 5px;
        vertical-align: top;
        font-weight: 700;
    }
    .base-popover-outer{
        display: inline-block;
    }
    .base-popover-outer .base-popover-wrapper {
        display: inline-block;
        vertical-align: middle;
        width: 14px;
        height: 14px;
    }

    .base-popover-outer .base-popover-wrapper .base-popover {
        vertical-align: top;
    }
    .icons-popover {
        width: 14px;
        height: 14px;
        background-position: -1px -62px;
    }


    .pay-instalments{
        width: 100%;
        white-space: pre-wrap;
    }
    li, ol, ul {
        list-style-type: none;
        list-style: none;
        display: inline-block;
    }
    .pay-instalments .pay-instalments-item {
        position: relative;
        display: inline-block;
        height: 50px;
        text-align: center;
        border: 1px solid #b0c2e1;
        margin: 0 10px 0px 0;
        padding: 10px 15px;
        box-sizing: border-box;
        line-height: 10px;
        border-radius: 2px;
    }
    .pay-instalments .pay-instalments-item-title{
        font-weight: 700;
    }

    .pay-instalments .pay-instalments-item-disable{
        opacity: .6;
        border: 1px solid #d0d0d0;
    }
    .check01{width: 22px; height: 22px;    position: absolute;
        left: 8px;    top: 15px;}
    div.baitab01{margin-left: 28px !important;}
    .pay-instalments-item-can{ cursor: pointer;}

    li.pay-instalments-item-can:hover {
        border-color: #ff6700;
    }
    .pay-instalments .selected{ border-color: #ff6700;}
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

            <div class="payment-box "  v-cloak   v-for="item in pay_info.payment_list" v-if="item.payment_channel_code == 'money' ">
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

                <!-- 充值卡支付 -->

                <div class="payment-box "  v-cloak   v-for="item in pay_info.payment_list" v-if="item.payment_channel_code == 'recharge_card' ">
                    <div class="payment-header clearfix">
                        <h3 class="title">充值卡 余额</h3>
                    </div>
                    <div class="payment-body">
                        <p class="yue_pay hide">使用充值卡支付</p>
                        <div class="box clearfix">

                            <div id="select_rechargecard" class="select_rechargecard" style="border-color: #e7e7e7;">
                                <span style="line-height: 30px;height: 30px;">
                                    <input type="checkbox" class="pay_rechargecardcard" id="pay_rechargecardcard" name="choice"  :value="item.payment_channel_code" style="width: 22px;height: 22px;">
                                    <label for="pay_money">使用充值卡支付（可用余额：￥<em id="availarechargecard" v-text="pay_info.user_recharge_card"></em>）</label>
                                </span>
                                <span id="pay_money_span" v-if="pay_info.user_recharge_card < pay_info.pay_amount" style="height: 30px;margin-left:73px;color:red;" v-text="'可用余额不足'"></span>
                                <input type="hidden" name="moneyrechargecard" id="moneyrechargecard" :value="pay_info.user_recharge_card">
                                <!--  用余额支付的金额  -->
                                <input type="hidden" name="moneyrechargecard" id="pmmoneyrechargecard" :value="pay_info.pay_amount">
                                <span id="pay_money_span" style="margin-left:73px;color:red;"></span>

                                <p id="payrecards_password" class="hide" style="margin-top: 10px;">
                                    <span class="spanmt">输入支付密码 :&nbsp;</span>
                                    <input type="password" class="inp pay-input" id="paymentcardPassword" autocomplete="off">
                                    <!-- @todo 忘记支付密码和支付的URL -->
                                    <span class="msg-box hide red">支付密码错误，<a style="color: hsl(205, 66%, 48%);border-bottom-color: hsl(206, 57%, 76%);text-decoration: underline;" href="#">忘记支付密码</a></span>
                                </p>
                            </div>

                        </div>
                    </div>
                </div>


              
                <!--线下支付-->
                <div class="payment-box "  v-cloak   v-for="item in pay_info.payment_list" v-if="item.payment_channel_code == 'offmoney' ">
                    <div class="payment-header clearfix">
                        <h3 class="title">线下付款</h3>
                    </div>
                    <div class="payment-body">
                        <p class="yue_pay hide">使用线下付款</p>
                        <div class="box clearfix">
                            <input type="" name="">
                            <div id="select_offmoney" class="select_offmoney out-item" >
                                <span class="citem-a">
                                    <input type="checkbox" class="pay_yue" id="pay_offmoney" name="choice" 
                                    :value="item.payment_channel_code"   :data-channel_id="item.payment_channel_id" >
                                    <label for="pay_offmoney">使用线下付款</label>
                                </span>

                                <div id="info_offmoney" class="item-p hide">
                                   <div  class="info-item">
                                     <div class="item-title">公司名称:</div>
                                     <span class="item-content" v-html="item.payment_channel_config.paycomoney"></span>
                                   </div>
                                   <div  class="info-item">
                                     <div class="item-title">开户银行:</div>
                                     <div class="item-content" v-html="item.payment_channel_config.paybanks"></div>
                                   </div>
                                   <div  class="info-item">
                                     <div class="item-title">收款账号:</div>
                                     <div class="item-content" v-html="item.payment_channel_config.paynumber"></div>
                                   </div>

                                   <div  class="info-item">
                                     <div class="item-title">支付凭证:</div>
                                     <div class="item-content item-h" >
                                         <div id="proff-main">
                                         <a href="javascript:void(0);"  data-toggle="image" class="proffimg  picture_upload_common" id="proof_btn">
                                            <input type="hidden" class="form-control" name="proof"  id="proof" value="" />
                                            <img  src="<?= $this->img('/default_01.png') ?> " class="proimg-ims"   width="100" height="100" />
                                        </a>
                                        </div>
                                        <p class="tips">线下付款完成，请上传支付凭证,等待订单审核</p>

                                      </div>
                                   </div>

                                </div>
                               
                            </div>

                        </div>
                    </div>
                </div>

                <!---   白条支付  ---->
                <div class="payment-box "   v-cloak    v-if="pay_info.baitiao == '1' " >
                    <div class="payment-header clearfix">
                        <h3 class="title">白条支付</h3>
                    </div>
                    <div class="payment-body">
                        <div class="box clearfix">

                            <div  class="pay-channel-type float-left">
                                <input type="checkbox" id="baitiao" name="baitiao" value="baitiao" class="pay_yue check01" >
                                <div  class="pointer-g baitab01">
                                    <img  src="<?= $this->img('/pay_type/baitiao.png') ?>" class="pay-channel-logo">
                                    <strong  class="pay-channel-name">白条支付</strong>
                                    <div  class="base-popover icons icons-popover"></div>
                                </div>


                                <div class="pay-instalments">
                                    <ul>
                                        <li v-for="item in pay_info.btinfo.cyclelist" class="pay-instalments-item  " :class="[item.can == 1?'pay-instalments-item-can':'pay-instalments-item-disable']">
                                            <div class="pay-instalments-item-title" v-html="item.title"></div>
                                            <div>
                                                <span v-html="item.subtitle"></span>
                                            </div>
                                            <input type="hidden"  name="periods" :value="item.time">
                                        </li>

                                    </ul>
                                </div>

                                <div class="payitems">
                                    <p id="password" class="zifupwd" style="margin-top: 10px;">
                                        <span class="spanmt">输入支付密码 :&nbsp;</span>
                                        <input type="password" class="inp pay-input" id="baitiaopassword" autocomplete="off">
                                    </p>
                                </div>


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
                            <li class="pay_type" v-for="(item , k) in pay_info.payment_list" v-if="item.payment_channel_code!='money' && item.payment_channel_code!='wx_app' && item.payment_channel_code!= 'offmoney' && item.payment_channel_code != 'recharge_card'"  :class="{selected:k == 0}"  >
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

                    <div class="cardListBox">
                        <div class="payment-header clearfix">
                            <h3 class="title">选择银行卡</h3>
                        </div>
                        <div class="payment-body">
                            <ul class="clearfix flex cardList">
                                <?php foreach ($data['bindCardList'] as $cardItem) :?>
                                    <li class="card" >
                                        <input type="radio" name="bankCardNo" value="<?=$cardItem['user_bank_id']?>" style="display: none" />
                                        <p><?=$cardItem['bank_name']?></p>
                                        <span><?=$cardItem['user_bank_card_code']?></span>
                                    </li>
                                <?php endforeach;?>

                                <li class="card" style="display: flex;align-items: center;justify-content: center" >
                                    <a href="<?=url('Index', 'userBank', 'pay', '', array(), 'default', 'e', Zero_Registry::get('base_url') . '/account.php')?>" style="color: #ff6700;">添加银行卡</a>

                                <li>

                            </ul>
                        </div>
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



<!------银联的支付二维码------------>

<style type="text/css">

 .content{width:80%;margin:200px auto; }
                .hide_box{z-index:999;filter:alpha(opacity=50);background:#666;opacity: 0.5;-moz-opacity: 0.5;left:0;top:0;height:99%;width:100%;position:fixed;display:none;}
        .shang_box{width:540px;height:540px;padding:10px;background-color:#fff;border-radius:10px;position:fixed;z-index:1000;left:50%;top:50%;margin-left:-280px;margin-top:-280px;border:1px dotted #dedede;display:none;}
        .shang_box img{border:none;border-width:0;}
        .dashang{display:block;width:100px;margin:5px auto;height:25px;line-height:25px;padding:10px;background-color:#E74851;color:#fff;text-align:center;text-decoration:none;border-radius:10px;font-weight:bold;font-size:16px;transition: all 0.3s;}
        .dashang:hover{opacity:0.8;padding:15px;font-size:18px;}
        .shang_close{float:right;display:inline-block;}
                .shang_logo{display:block;text-align:center;margin:20px auto;}
        .shang_tit{width: 100%;height: 75px;text-align: center;line-height: 66px;color: #a3a3a3;font-size: 16px;background: url('img/cy-reward-title-bg.jpg');font-family: 'Microsoft YaHei';margin-top: 7px;margin-right:2px;}
        .shang_tit p{color:#a3a3a3;text-align:center;font-size:16px;}
        .shang_payimg{width:140px;padding:10px;border:6px solid #EA5F00;margin:0 auto;border-radius:3px;height:140px;}
        .shang_payimg img{display:block;text-align:center;width:140px; }
        .pay_explain{text-align:center;margin:10px auto;font-size:12px;color:#545454;}
        .radiobox{width: 16px;height: 16px;background: url('img/radio2.jpg');display: block;float: left;margin-top: 5px;margin-right: 14px;}
        .checked .radiobox{background:url('img/radio1.jpg');}
        .shang_payselect{text-align:center;margin:0 auto;margin-top:40px;cursor:pointer;height:60px;width:395px;}
        .shang_payselect .pay_item{display:inline-block;margin-right:10px;float:left;}
        .shang_info{clear:both;}
        .shang_info p,.shang_info a{color:#C3C3C3;text-align:center;font-size:12px;text-decoration:none;line-height:2em;}
        .yunlogo{ width:42px; }


</style>


 <div class="content" id="uniapppay">
       </div>
    <div class="hide_box"></div>
    <div class="shang_box">
        <a class="shang_close" href="javascript:void(0)" onClick="dashangToggle()" title="关闭"><img src="<?= $this->img('/pay/unipay/close.jpg') ?>" alt="取消" /></a>
        
        <div class="shang_tit">
            <p>打开扫一扫，即可进行支付!</p>
        </div>
        <div class="shang_payimg">
            <img  class="saouisao" id="saouisao" src="<?= $this->img('/pay/unipay/timg.gif') ?>"   alt="扫码支付" title="扫一扫"  wait-url="<?= $this->img('/pay/unipay/timg.gif') ?>"  pay-code="" />
        </div>
        <div class="shang_payselect">
            <div class="pay_item checked" data-id="alipay">
                <span class="radiobox"></span>
                <span class="pay_logo"><img src="<?= $this->img('/pay/unipay/alipay.jpg') ?>" alt="支付宝"    /></span>
            </div>
            <div class="pay_item" data-id="weipay">
                <span class="radiobox"></span>
                <span class="pay_logo"><img src="<?= $this->img('/pay/unipay//wechat.jpg') ?>" alt="微信" /></span>
            </div>

            <div class="pay_item" data-id="yunpay">
                <span class="radiobox"></span>
                <span class="pay_logo"><img  class="yunlogo" src="<?= $this->img('/pay/unipay/yunpay.jpg') ?>"  />
                </span>
            </div>

            


        </div>
        <div class="shang_info">
            <p>打开<span id="shang_pay_txt">支付宝、微信、云闪付</span>扫一扫，即可进行扫码支付</p>
           
        </div>
    </div>
 

<!---->


<script type="text/javascript" src="<?=$this->js('vue.min', true)?>"></script>
<script type="text/javascript" src="<?=$this->js('libs.min', true)?>"></script>
<?php $this->lazyJs('img-upload') ?>
<?php $this->lazyJs('pay-lists') ?>



