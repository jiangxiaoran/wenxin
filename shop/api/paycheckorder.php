<?php
require_once '../configs/config.ini.php';
// 查询订单接口
$order_id = s("order_id");
if($order_id){

}else{
    resultdata("请传入订单参数order_id",250);
}


// 先简称一下订单状态

$where =[] ;
$where["order_id"] = $order_id;
$orderinfo = Order_InfoModel::getInstance()->findOne($where);
if($orderinfo){

}else{
    resultdata("订单不存在",250);
}
if($orderinfo["order_is_paid"] == StateCode::ORDER_PAID_STATE_YES){
    resultdata("订单已经支付",250);
}

if($orderinfo["order_state_id"] == StateCode::ORDER_STATE_CANCEL){
    resultdata("订单已经取消",250);
}



// 支付订单同步状态
// 对接接口查询处理   支付宝接口 ，微信接口
//执行任务，
$PaySync = new PaySync();
$param = [] ;
$param["act"] = "checkorder";
$param["order_id"] = $order_id ;
$flag1 = $PaySync ->syncorderbatch($param);
if($flag1){
    resultdata("成功");
}else{
    resultdata("失败",250);
}



function resultdata($message ="",$status=200,$data=[]){
  $res = [] ;
  $res["message"] = $message ;
  $res["status"] = $status ;
  $res["data"] = $data ;
  $content = json_encode($res,JSON_UNESCAPED_UNICODE);
  echo $content;
  die();

}


