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



$Payment_Allinpay = new Payment_Allinpay();
$notify_row = $Payment_Allinpay->getNotifyData();

$order_id = $notify_row['order_id'];
//判断订单类型
$prefix = substr($order_id, 0, 2);

Zero_Log::log(11111, 'allinpay_notify_test', Zero_Log::INFO);
Zero_Log::log($order_id, 'allinpay_notify_test', Zero_Log::INFO);
Zero_Log::log($prefix, 'allinpay_notify_test', Zero_Log::INFO);

//计算得出通知验证结果
if ($notify_row)
{   
    try
    {
        
        
       //支付渠道编码，区分不同的支付方式，支付宝，微信，其他......
       $_POST["paymentchannelcode"] = $Payment_Allinpay ->getPaymentChannelCode();

        if( 'DD' == $prefix || 'CZ' == $prefix ){
            //插入充值记录
            $Consume_DepositModel = new Consume_DepositModel();

            //开启事务
            $Consume_DepositModel->sql->startTransactionDb();
            $notify_row['payment_channel_id']     = $Payment_Allinpay->getChannelId();

            $rs = $Consume_DepositModel->processDeposit($notify_row);

            if ($rs && $Consume_DepositModel->sql->commitDb())
            {
                //处理一步回调-通知商城更新订单状态
                $Consume_DepositModel->notifyShop($notify_row);

                echo "SUCCESS";        //请不要修改或删除

            }
            else
            {
                $Consume_DepositModel->sql->rollBackDb();

                echo "FAIL";
            }
        } else {
            echo "SUCCESS";

            //记录流水
//            $orderDetail = $Payment_Allinpay->getOrderDetail($notify_row['deposit_order_no']);
//            $user_id     = substr($orderDetail['data']['buyerBizUserId'], 3, 5);
//            $timestart   = date('Y-m-d H:i:s',strtotime($orderDetail['data']['payDatetime']) - 3600);
//
//            $Payment_Allinpay->saveInExpDetail($user_id,$timestart);
//            Zero_Log::log($user_id, 'allinpay_notify_test', Zero_Log::INFO);
//            Zero_Log::log($timestart, 'allinpay_notify_test', Zero_Log::INFO);
//            Zero_Log::log(json_encode($data), 'allinpay_notify_test', Zero_Log::INFO);

        }

    }
    catch (Exception $e)
    {
        
    }
}
else
{
    //验证失败
    echo 'FAIL';
}
?>