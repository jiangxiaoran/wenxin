<?php
require_once '../../../../../../shop/configs/config.ini.php';

$out_trade_no = $_REQUEST['merOrderId'];
$where = array();
$where["billno"] = $out_trade_no;
$trade_row_tmp = Consume_TradeModel::getInstance()->findOne($where);
$order_id =  $trade_row_tmp["order_id"] ;  
$channel = "unipayh5alipay";
$unpayModel = PaymentModel::create($channel);
$jump_url = sprintf('%s/shop/api/order_proxy.php?order_id=%s', $registry['base_url'], $order_id);
location_to($jump_url, __('支付成功'));
            
?>