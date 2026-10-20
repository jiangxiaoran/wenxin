<?php
require_once '../../../../../../shop/configs/config.ini.php';
require_once realpath(__DIR__.'/../../../../../../libraries/Api/alipay/pagepay/service') . '/AlipayTradeService.php';
$_REQUEST['mdu'] = 'pay';



spl_autoload_register('framework_autoload');



$order_id = $_REQUEST['out_trade_no'];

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

$arr = $_GET;

$alipayModel = PaymentModel::create('alipay');
$config = $alipayModel->getConfig();

$alipaySevice = new AlipayTradeService($config);
$result = $alipaySevice->check($arr);



//
$jump_url = sprintf('%s/shop/api/order_proxy.php?order_id=%s', $registry['base_url'], $order_id);


//计算得出通知验证结果
if ($result)
{   
    // if($arr['trade_status'] != 'TRADE_SUCCESS'){
    //     echo $arr['trade_status'];    exit;
    // }

    $notify_row = $alipayModel->getReturnData($arr);
    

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
        
        if ($rs && $Consume_DepositModel->sql->commitDb())
        {

            location_to($jump_url, __('支付成功'));
            echo "success";        //请不要修改或删除
        }
        else
        {
            $Consume_DepositModel->sql->rollBackDb();

             location_to($jump_url, __('支付失败'));
            echo "fail";
        }


        //封装, return $rs


        //$trade_row
    }
    else
    {
        echo "fail";
    }


}
else
{
	//验证失败
	echo "fail3";
}
?>