<?php
require_once '../../../../../../shop/configs/config.ini.php';


/******
 Zero_Log::log("r=" . json_encode($_REQUEST), 'pay_yinliawxxincomm_notify', Zero_Log::INFO);


$sss = '{"payTime":"2020-07-07 10:14:09","connectSys":"OPENCHANNEL","sign":"1C74007C5550C0BD3E6F365736FD60A204A9CB35604B58A844FF572F7A0B1616","merName":"\u6d4b\u8bd5\u9000\u8d27555","mid":"898340149000005","invoiceAmount":"20","settleDate":"2020-07-07","billFunds":"\u73b0\u91d1\u652f\u4ed80.20\u5143\u3002","buyerId":"o8wNP0XQ2ZHS0cCHSwdAt4_3sKdM","mchntUuid":"4aa8728a06a04f7385869df8b659cd01","tid":"88880001","instMid":"YUEDANDEFAULT","receiptAmount":"20","targetOrderId":"4200000605202007075663790610","signType":"SHA256","orderDesc":"\u6d4b\u8bd5\u9000\u8d27555","seqId":"00769300638N","merOrderId":"3194DD202007070008","targetSys":"WXPay","totalAmount":"20","createTime":"2020-07-07 10:14:04","kB":"mcsF","buyerPayAmount":"20","notifyId":"55fa8a22-0938-49ff-a2b9-03e405afab65","subInst":"000100","status":"TRADE_SUCCESS"}';


$_POST = json_decode($sss,true) ;

****/


$billNo = $_POST["merOrderId"] ;  // 商户账单号信息
$billStatus = $_POST["status"] ;
$connectSys = $_POST["connectSys"] ;

// 额外的数据信息
$mid = $_POST["mid"] ;
$tid = $_POST["tid"] ;
$instMid = $_POST["instMid"] ;
$buyerId = $_POST["buyerId"] ;
$mchntUuid = $_POST["mchntUuid"] ;
$targetOrderId = $_POST["targetOrderId"] ;
$targetSys = $_POST["targetSys"] ;
$seqId = $_POST["seqId"] ;

$resparam = $_POST ;
if($billStatus == "TRADE_SUCCESS"){
}else{
   echo "FAILED"; 
   die();
}

// 银联的h5 支付宝支付通知地址信息
$channel = "unipayapp";
$unpayModel = PaymentModel::create($channel);
 // 验证签名
 $singfor = $unpayModel ->verifyNotifyH5($resparam);
 if(!$singfor){
  
  // 验签失败
  echo "FAILED"; 
   die();
 }

$_POST["payment_type"]  = "3" ; // 银联支付
$_POST["unipayact"]  = "1" ; // 待处理

//支付渠道编码，区分不同的支付方式，支付宝，微信，其他......
$_POST["paymentchannelcode"] = $unpayModel ->getPaymentChannelCode();


// 根据返回的商户账单号查询，这个数据信息
$Consume_TradeModel = Consume_TradeModel::getInstance() ;
$orderInfo =  Order_InfoModel::getInstance() ;

$where  = array();
$where["billno"] = $billNo ;
$trade_row_tmp = $Consume_TradeModel ->find($where);

if($trade_row_tmp){

}else{

  // 数据信息不存在
  echo "FAILED"; 
   die();
}

$order_ids = array_column($trade_row_tmp,"order_id") ;
$resparam["order_ids"] =  $order_ids ;
$resparam["payment_type"] =  $_POST["payment_type"] ;

// 获取通知地址信息数据信息
 $notify_row = $unpayModel ->getNotifyH5Data($resparam );

 // 更新一下通知时间
 foreach($trade_row_tmp as $k=>$val){
    // 记录一下通知时间
    $trade_data = array();
    $trade_data['yinliannotifytime'] = date("Y-m-d H:i:s",time());                  
    $Consume_TradeModel->edit($val['consume_trade_id'], $trade_data); //where
    
    // 更新一下支付方式 和 待待处理的字段信息
    //  分账要使用
    $order_row = array();
    $order_row["payment_type"] = $_POST["payment_type"] ;
    $order_row["unipayact"] = $_POST["unipayact"] ;

    $order_row["unipay_res"] = json_encode($resparam,JSON_UNESCAPED_UNICODE) ;
    $orderInfo->edit($val["order_id"] ,  $order_row);

 }



 $Consume_DepositModel = new Consume_DepositModel();

 $flag = true ;
 //开启事务
$Consume_DepositModel->sql->startTransactionDb();



 foreach($trade_row_tmp  as $k=>$v){
   
    $payment_store_id        = $v['store_id'];
    $payment_chain_id        = 0;
    
   
    $notify_row['store_id']               = $payment_store_id                   ; // 所属店铺
    $notify_row['chain_id']               = $payment_chain_id                   ; // 所属门店
    $notify_row["order_id"] = $v['order_id'];

    // $notify_row["deposit_trade_no"] = $paySeqId ;

    $rs = $Consume_DepositModel->processDeposit($notify_row);
    $flag = $flag && $rs ;




    $flag1 = $Consume_DepositModel->notifyShop($notify_row);
   // $flag = $flag && $flag1 ;

 }



 if($flag &&  $Consume_DepositModel->sql->commitDb()){

    echo "SUCCESS";  
 }else{
  
     $Consume_DepositModel->sql->rollBackDb();
      echo "FAILED";  
 }











?>