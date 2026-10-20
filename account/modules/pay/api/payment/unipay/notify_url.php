<?php
require_once '../../../../../../shop/configs/config.ini.php';




/***
 $ssss='{"billPayment":"{\"payTime\":\"2020-07-07 19:14:01\",\"paySeqId\":\"00769301516N\",\"invoiceAmount\":20,\"settleDate\":\"2020-07-07\",\"buyerId\":\"o8wNP0XQ2ZHS0cCHSwdAt4_3sKdM\",\"receiptAmount\":20,\"totalAmount\":20,\"billBizType\":\"bills\",\"buyerPayAmount\":20,\"targetOrderId\":\"4200000603202007072243553693\",\"merOrderId\":\"3194DD20200707002015941199420\",\"status\":\"TRADE_SUCCESS\",\"targetSys\":\"WXPay\"}","qrCodeId":"31942007074290542196931721","billDesc":"\u94f6\u8054\u5546\u52a1\u5fae\u4fe1\u516c\u4f17\u53f7\u4ee3\u8fd0\u8425\u5e73\u53f0","sign":"C84604E30E681B4EEFAC5A4AAF069F37A39113CB248BD7F27AB737C5A2FA67CB","merName":"\u94f6\u8054\u5546\u52a1\u5fae\u4fe1\u516c\u4f17\u53f7\u4ee3\u8fd0\u8425\u5e73\u53f0","mid":"89842065734010D","billDate":"2020-07-07","qrCodeType":"BILLPAY","tid":"3BUNSY68","instMid":"QRPAYDEFAULT","RB":"Mybg","receiptAmount":"20","totalAmount":"20","createTime":"2020-07-07 19:05:42","billStatus":"PAID","signType":"SHA256","notifyId":"906da807-e26a-4b07-b8c7-01415caf6a47","billNo":"3194DD2020070700201594119942","subInst":"UMS-MARKET","seqId":"00769301516N","billQRCode":"https:\/\/qr.chinaums.com\/bills\/qrCode.do?id=31942007074290542196931721"}';

 $_POST = json_decode($ssss,true) ;

$_POST["billNo"] ="3194DD2020070700201594119942";
 * ***/



// Zero_Log::log($_REQUEST, 'pay_yinlian_notifycode', Zero_Log::INFO);
// Zero_Log::log("r="."ssssss" , 'pay_yinlian_notify', Zero_Log::INFO);

$mid = $_POST["mid"] ;
$tid = $_POST["tid"] ;
$billNo = $_POST["billNo"] ;
$billStatus = $_POST["billStatus"] ;
$billPayment = $_POST["billPayment"] ;
$sign = $_POST["sign"] ;

$resparam = $_POST ;
$billPayment = json_decode($billPayment,true) ;


//$billPayment["status"] = "TRADE_SUCCESS";
//$billStatus = "PAID";

if($billStatus == "PAID" &&  $billPayment["status"] == "TRADE_SUCCESS"){
}else{
   echo "FAILED"; 
   die();
}


$unpayModel = PaymentModel::create('unipay');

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


// $billPayment["paySeqId"]  = "111";
$merOrderId = $billPayment["merOrderId"] ;  // 商户订单号
$paySeqId = $billPayment["paySeqId"] ; // 交易参考号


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
$resparam["status"] =  $billPayment["status"] ;



// 获取通知地址信息数据信息
 $notify_row = $unpayModel ->getNotifyData($resparam );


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

 // $notify_row = $unpayModel ->getNotifyData($arr);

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



 if($flag&&$Consume_DepositModel->sql->commitDb()){

    echo "SUCCESS";  
 }else{
  
     $Consume_DepositModel->sql->rollBackDb();
      echo "FAILED";  
 }











?>