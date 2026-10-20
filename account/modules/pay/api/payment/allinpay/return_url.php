<?php
/* *
    同步返回。
 */
$_REQUEST['mdu'] = 'pay';
require_once '../../../../../../shop/configs/config.ini.php';


$order_id = $_REQUEST['order_id'];
$bizOrderNo = $_REQUEST['bizOrderNo'];

$Payment_Allinpay = new Payment_Allinpay();
if( $order_id && !$bizOrderNo ){
    $bizOrderNo = $Payment_Allinpay->getBizOrderNo( $order_id );
}

$notify_row = $Payment_Allinpay->getOrderData($bizOrderNo);
$jump_url = sprintf('%s/shop/api/order_proxy.php?order_id=%s', Zero_Registry::get('base_url'), $notify_row['order_id']);



//计算得出通知验证结果
if($notify_row && $notify_row['deposit_trade_status'] == 4)
{   

     //交易目前所处的状态。成功状态的值只有两个：
    //TRADE_FINISHED（普通即时到账的交易成功状态）；
    //TRADE_SUCCESS（开通了高级即时到账或机票分销产品后的交易成功状态）
    //判断该笔订单是否在商户网站中已经做过处理
    //如果没有做过处理，根据订单号（out_trade_no）在商户网站的订单系统中查到该笔订单的详细，并执行商户的业务程序
    //如果有做过处理，不执行商户的业务程序
    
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
        $msg = '支付成功';
        $status = 200;

        //location_to($jump_url, __('支付成功'));
        
    }
    else
    {
        $Consume_DepositModel->sql->rollBackDb();

        $msg = '支付失败';
        $status = 250;

        //location_to($jump_url, __('支付失败'));   
    }
    
}
else
{
    $msg = '支付失败';
    $status = 250;

    
}

if( $_REQUEST['typ'] == 'json' ){
    echo json_decode(array('data' => array(),'msg' => $msg,'status' => $status ));
} else {
    location_to($jump_url, __($msg));
}
?>