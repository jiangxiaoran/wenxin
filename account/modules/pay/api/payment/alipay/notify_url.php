<?php
require_once '../../../../../../shop/configs/config.ini.php';
require_once realpath(__DIR__.'/../../../../../../libraries/Api/alipay/pagepay/service') . '/AlipayTradeService.php';
$_REQUEST['mdu'] = 'pay';


spl_autoload_register('framework_autoload');
//基于安全考虑，检测支付模式及数据
//判断是门店 店铺 平台
if (Base_ConfigModel::getTradeModePlantform())
{
    $payment_store_id        = 0;
    $payment_chain_id        = 0;
}
else
{
    //不可以联合支付。
    $out_trade_no = s('out_trade_no');
    $trade_row_tmp = Consume_TradeModel::getInstance()->findOne(array('order_id'=>$out_trade_no));
    
    //固定死， 是门店收银还是店铺收银。， 统一店铺收银
    if (true)
    {
        $payment_store_id        = $trade_row_tmp['store_id'];
        $payment_chain_id        = 0;
    }
    else
    {
        $payment_store_id        = 0;
        $payment_chain_id        = $trade_row_tmp['chain_id'];;
    }
}

$alipayModel = PaymentModel::create('alipay');
$config = $alipayModel->getConfig();
$arr   = $_POST;

$alipaySevice = new AlipayTradeService($config);
$alipaySevice->writeLog(var_export($_POST,true));
$result = $alipaySevice->check($arr);

// Zero_Log::log(json_encode($result), 'result', Zero_Log::INFO);

//计算得出通知验证结果
if ($result)
{   
    if($arr['trade_status'] != 'TRADE_SUCCESS'){
        echo "FAIL1";    exit;
    }

    $notify_row = $alipayModel->getNotifyData($arr);
   Zero_Log::log(json_encode($notify_row), 'notify_row', Zero_Log::INFO);


    //支付渠道编码，区分不同的支付方式，支付宝，微信，其他......
    $_POST["paymentchannelcode"] = $alipayModel ->getPaymentChannelCode();

    
    if ($notify_row)
    {   

        //插入充值记录
        $Consume_DepositModel = new Consume_DepositModel();
        
    
        //开启事务
        $Consume_DepositModel->sql->startTransactionDb();
        
       
        $notify_row['store_id']               = $payment_store_id                   ; // 所属店铺
        $notify_row['chain_id']               = $payment_chain_id                   ; // 所属门店
        $notify_row['payment_channel_id']     = $alipayModel->getChannelId();
        
        $rs = $Consume_DepositModel->processDeposit($notify_row);
        Zero_Log::log($rs, 'processDeposit', Zero_Log::INFO);

        if ($rs && $Consume_DepositModel->sql->commitDb())
        {
            //处理一步回调-通知商城更新订单状态
            $flag = $Consume_DepositModel->notifyShop($notify_row);
             Zero_Log::log($flag, 'notifyShop', Zero_Log::INFO);
            echo "success";        //请不要修改或删除
        }
        else
        {
            $Consume_DepositModel->sql->rollBackDb();
            echo "fail";
        }


        //封装, return $rs


        //$trade_row
    }
    else
    {
        echo "fail2";
    }


}
else
{
    //验证失败
    echo "fail3";
}
?>