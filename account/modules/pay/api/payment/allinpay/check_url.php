<?php
/* *
 * 功能：支付宝服务器异步通知页面
 * 版本：3.3
 * 日期：2012-07-23
 * 说明：
 * 以下代码只是为了方便商户测试而提供的样例代码，商户可以根据自己网站的需要，按照技术文档编写,并非一定要使用该代码。
 * 该代码仅供学习和研究支付宝接口使用，只是提供一个参考。


 *************************页面功能说明*************************
 * 创建该页面文件时，请留心该页面文件中无任何HTML代码及空格。
 * 该页面不能在本机电脑测试，请到服务器上做测试。请确保外部可以访问该页面。
 * 该页面调试工具请使用写文本函数logResult，该函数已被默认关闭，见alipay_notify_class.php中的函数verifyNotify
 * 如果没有收到该页面返回的 success 信息，支付宝会在24小时内按一定的时间策略重发通知
 */
$_REQUEST['mdu'] = 'pay';
require_once '../../../../../../shop/configs/config.ini.php';


$order_id   = $_REQUEST['order_id'];
$bizOrderNo = $_REQUEST['bizOrderNo'];

$Payment_Allinpay = new Payment_Allinpay();
if( $order_id && !$bizOrderNo ){
    $bizOrderNo = $Payment_Allinpay->getBizOrderNo( $order_id );
}

$notify_row = $Payment_Allinpay->getOrderData($bizOrderNo);

//计算得出通知验证结果
if ($notify_row)
{
    if( $notify_row['deposit_trade_status'] == 4 )
    {
        //交易目前所处的状态。成功状态的值只有两个：
        //TRADE_FINISHED（普通即时到账的交易成功状态）；
        //TRADE_SUCCESS（开通了高级即时到账或机票分销产品后的交易成功状态）
        //判断该笔订单是否在商户网站中已经做过处理
        //如果没有做过处理，根据订单号（out_trade_no）在商户网站的订单系统中查到该笔订单的详细，并执行商户的业务程序
        //如果有做过处理，不执行商户的业务程序
        //
        
          //支付渠道编码，区分不同的支付方式，支付宝，微信，其他......
        $_POST["paymentchannelcode"] = $Payment_Allinpay ->getPaymentChannelCode();


        $Consume_DepositModel = new Consume_DepositModel();
        //开启事务
        $Consume_DepositModel->sql->startTransactionDb();
        $notify_row['payment_channel_id']     = $Payment_Allinpay->getChannelId();

        $rs = $Consume_DepositModel->processDeposit($notify_row);

        if ($rs && $Consume_DepositModel->sql->commitDb())
        {

            //处理一步回调-通知商城更新订单状态
            $Consume_DepositModel->notifyShop($notify_row);

            //echo "success";        //请不要修改或删除
            $data['status'] = 200;

        }
        else
        {
            $Consume_DepositModel->sql->rollBackDb();

            $data['status'] = 250;
            Zero_Log::log('数据处理 失败 $order_id : ' . $order_id, 'pay_wx_return', Zero_Log::ERROR);

        }
    }
    else
    {
        $data['status'] = 250;
    }
}
else
{
    //验证失败
    //echo 'FAIL';
    $data['status'] = 250;
}


echo json_encode($data);
?>
