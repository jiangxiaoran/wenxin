<?php

if (!defined('ROOT_PATH'))
{
    if (is_file('../../../shop/configs/config.ini.php'))
    {
        require_once '../../../shop/configs/config.ini.php';
    }
    else
    {
        die('请先运行index.php,生成应用程序框架结构！');
    }

    //不会重复包含, 否则会死循环: web调用不到此处, 通过crontab调用
    //$baseCrontabModel = new Base_CrontabModel();
   // $rows = $baseCrontabModel->checkTask(); //并非指执行自己, 将所有需要执行的都执行掉, 如果自己达到执行条件,也不执行.

    //终止执行下面内容, 否则会执行两次
    //return ;
}
//ini_set('display_errors', 1);
//error_reporting(E_ALL);

Zero_Log::log(__FILE__, 'crontab');

$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];

fb($crontab_file);
//执行任务



//检测京东商品的物流状态;
//获取未收货的京东订单；
$OrderBase = Order_BaseModel::getInstance();
$ThirdOrder = Order_ThirdModel::getInstance();
$Product_JingDongModel = Product_JingDongModel::getInstance();
$Order_ThirdModel = Order_ThirdModel::getInstance();

$OrderInfo = Order_InfoModel::getInstance();
$OrderItem = Order_ItemModel::getInstance();
$ProductBase = Product_BaseModel::getInstance();
$jdconf = array();
$jdconf['is_jd_order'] =2;
$jdconf['jd_tk_status'] = 1; // 有效的订单
$jdconf['order_state_id:IN'] =array(2020,2030,2040); // 待发货的订单
// $jdconf['order_id'] = "DD-20210429-0001";

$orderby = array();
$orderby["tk_time"] = "ASC" ;
$jdOrders = $OrderBase->find($jdconf,$orderby);



if(!empty($jdOrders)){
    $flag = array();
    //根据订单号，请求京东订单状态；
    foreach($jdOrders as $key=>$val){

        $responseData = $Product_JingDongModel->getOrderInfo($val['third_order_id']);
        if($responseData['success']){
            $result  = $responseData['result'];
            if(!empty($result['cOrder'])){
                $order_state = update_son_orderState($result['cOrder']);

                switch ($order_state['order_state_id']) {
                    case 2030:
                        $order_state = array();
                        $order_state['order_state_id'] = StateCode::ORDER_STATE_WAIT_SHIPPING; // 待发货
                        $flag[] = $OrderBase->edit($val['order_id'],$order_state);
                        $flag[] = $OrderInfo->edit($val['order_id'],$order_state);
                        break;
                     case 2040:
                        
                        $order_state = array();
                        $order_state['order_state_id'] = StateCode::ORDER_STATE_SHIPPED; // 已发货
                        $flag[] = $OrderBase->edit($val['order_id'],$order_state);
                        $order_state = array();
                        $order_state["order_state_id"] = StateCode::ORDER_STATE_SHIPPED; // 已发货
                        $order_state["order_is_shipped"] = StateCode::ORDER_SHIPPED_STATE_YES; // 已发货
                        $flag[] = $OrderInfo->edit($val['order_id'],$order_state);
                       
                        break;
                    default:
                        break;
                }

            }else{
                switch($result['jdOrderState']){
                    case '6'://店长最终审核--2013
                        $order_state['order_state_id'] = 2013;
                        $flag[] = $OrderBase->edit($val['order_id'],$order_state);
                        $flag[] = $OrderInfo->edit($val['order_id'],$order_state);
                        break;
                    case '7':
                    case '8':
                    case '9':
                    case '10'://2030-待发货;
                        $order_state = array();
                        $order_state['order_state_id'] = StateCode::ORDER_STATE_WAIT_SHIPPING; // 待发货
                        $flag[] = $OrderBase->edit($val['order_id'],$order_state);
                        
                        $order_state = array();
                        $order_state['order_state_id'] = StateCode::ORDER_STATE_WAIT_SHIPPING; // 待发货
                        $order_state['order_is_shipped'] = StateCode::ORDER_SHIPPED_STATE_NO; // 待发货

                        $flag[] = $OrderInfo->edit($val['order_id'],$order_state);
                        break;
                        break;

                    case '14'://2040-已发货/待收货确认
                    case '16'://2040-已发货/待收货确认
                    case '17'://2040-已发货/待收货确认
                    case '18'://2040-已发货/待收货确认
                    case '19'://---必须子订单全部相同
                      $order_state = array();
                        if($result['orderState'] == 0 && $result['state'] == 2){
                           // 线下客户拒收了
                           // 让订单变成取消的状态
                            $order_state['order_state_id'] = StateCode::ORDER_STATE_CANCEL; // 已发货
                            $flag[] = $OrderBase->edit($val['order_id'],$order_state);
                            $order_state = array();
                            $order_state["order_state_id"] = StateCode::ORDER_STATE_CANCEL; // 已发货
                            $order_state["order_is_shipped"] = StateCode::ORDER_SHIPPED_STATE_YES; // 已发货
                            $flag[] = $OrderInfo->edit($val['order_id'],$order_state);


                        }else{
                          
                            $order_state['order_state_id'] = StateCode::ORDER_STATE_SHIPPED; // 已发货
                            $flag[] = $OrderBase->edit($val['order_id'],$order_state);
                            $order_state = array();
                            $order_state["order_state_id"] = StateCode::ORDER_STATE_SHIPPED; // 已发货
                            $order_state["order_is_shipped"] = StateCode::ORDER_SHIPPED_STATE_YES; // 已发货
                            $flag[] = $OrderInfo->edit($val['order_id'],$order_state);
                        
                        }

                        break;

                }



                $orderState = $result['orderState'] ; // 订单状态 0 无效的  1 有效的
                if($orderState  == 0){
                  // 让订单变成取消的状态
                  $order_state = array();
                  $order_state['order_state_id'] = StateCode::ORDER_STATE_CANCEL; // 取消状态
                  $order_state['jd_tk_status'] = 0 ; // 无效的订单 取消了
                  $flag[] = $OrderBase->edit($val['order_id'],$order_state);
                  $order_state = array();
                  $order_state["order_state_id"] = StateCode::ORDER_STATE_CANCEL; // 取消状态
                  $flag[] = $OrderInfo->edit($val['order_id'],$order_state);

                  $fieldr = [];
                  $fieldr["order_state_id"] = Order_ThirdModel::ORDER_STATE_ID_CANCEL;
                  $fieldr["platmsg"] ="取消订单";
                  $flag[] = $Order_ThirdModel->edit($val['order_id'], $fieldr);


                  $OrderBase->sql->startTransactionDb();
                  $flag1 = handleReturncash($val['order_id']);
                  if($flag1){
                      $OrderBase->sql->commitDb();
                  }else{
                      $OrderBase->sql->rollBackDb();
                  }

                  continue ;
                }



                
            }



        }
        $Product_JingDongModel->delJdmessage($responseData);
    }


    Zero_Log::log($flag,  '909'.date("Y-m-d") . '-flag', Zero_Log::INFO);

    echo 'success';
    //将状态更新到平台的订单中;
}

//核查子订单状态并更新

function update_son_orderState($cOrder){

    $OrderBase = Order_BaseModel::getInstance();
    $ThirdOrder = Order_ThirdModel::getInstance();
    $OrderItem = Order_ItemModel::getInstance();
    $ProductBase = Product_BaseModel::getInstance();
    $OrderInfo = Order_InfoModel::getInstance();

    $result['cOrder'] = $cOrder;
    //提取订单状态；
    foreach($result['cOrder'] as $key=>$val){
        $sonOrderState = $val['jdOrderState'];
        $order_state = according_jdSate($sonOrderState);
        //根据京东ID，获取本地的ID，
        $sonOrder = $OrderBase->findOne(array('third_order_id'=>$val['pOrder']));
        $sonOrderId = $sonOrder['order_id'];
        //根据sku_id 获取item表的product_id;
        $sku_id = $val['sku'][0]['skuId'];
        $ProductInfos = $ProductBase->findOne(array('sku_ids'=>$sku_id,'store_id'=>$sonOrder['store_id']));
        $product_id = $ProductInfos['product_id'];

        //
        //多条件查询，然后更新商品状态
        $itemconf['order_id'] = $sonOrderId;
        $itemconf['product_id'] = $product_id;
        $itemconf['store_id'] = $sonOrder['store_id'];

        $itemData['order_state_id'] = $order_state['order_state_id'];

        $OrderItem->editCond($itemconf,$itemData);



    }
    //检测是否有子订单;如果有，取第一个更新状态;


    $newOrser = array_column($result['cOrder'],'jdOrderState');
    $sonOrderStateAll = array_unique($newOrser);
    if((array_values($sonOrderStateAll)==[16,19]) ||(array_values($sonOrderStateAll)==[19,16])|| (array_values($sonOrderStateAll)==[16])||(array_values($sonOrderStateAll)==[19])){
        //表示所有子订单为待收货或者已签收
        $order_state['order_state_id'] = 2040;
    }else{
        $son_order_state = $result['cOrder'][0]['jdOrderState'];
        $order_state = according_jdSate($son_order_state);
        if($order_state['order_state_id']==2040 ){
            $order_state['order_state_id'] = 2030;
        }
    }
    return $order_state;
}



//根据京东订单状态，返回自己的订单状态

function according_jdSate($son_order_state){

    switch($son_order_state){
        case '6':
            $order_state['order_state_id'] = 2013;
            break;
        case '7':
        case '8':
        case '9':
        case '10':
            $order_state['order_state_id'] = StateCode::ORDER_STATE_WAIT_SHIPPING; // 待发货;
            break;
        case '14':
        case '16':
        case '17':
        case '18':
        case '19':
            $order_state['order_state_id'] =  StateCode::ORDER_STATE_SHIPPED; // 已发货;
            break;
        default:
            $order_state['order_state_id'] = 2013;
            break;
    }
    return $order_state;
}


// 取消，已经付款的订单，
// 取消的情况下，退款给买家账号余额里面去
function  handleReturncash($order_id){
     if($order_id){

     }else{
         return false ;
     }
    $flag = true ;
    $time = time();
    $OrderInfo = Order_InfoModel::getInstance();
    $OrderBase = Order_BaseModel::getInstance();
    $OrderData = Order_DataModel::getInstance();

    $where = array();
    $where["order_id"] = $order_id ;
    $where["order_state_id"] = StateCode::ORDER_STATE_CANCEL; // 取消的
    $where["order_is_paid"] = "3013" ; // 已经付款的
    $orderInfo = $OrderInfo ->findOne($where);

    if($orderInfo){
        $buyer_user_id = $orderInfo["buyer_user_id"];
        $store_id = $orderInfo["store_id"];
        $store = Store_BaseModel::getInstance()->getOne($store_id);
        $sellerId = $store['user_id'];



        $where = array();
        $where["order_id"] = $order_id ;
        $orderBaseInfo = $OrderBase ->findOne($where);
        $returnRefundAmount = $orderBaseInfo["order_payment_amount"]; // 订单金额 退款的钱

        $where = array();
        $where["order_id"] = $order_id ;
        $orderDataInfo = $OrderData ->findOne($where);
        $returnCommisionFee = $orderDataInfo["order_commission_fee"] ; // 平台交易佣金




        // 平台退钱给卖家
        if($returnCommisionFee >0){
            $adminResource = User_ResourceModel::getInstance()->getOne(PLANTFORM_UID);
            //先从冻结余额里面退再从可用余额里面退必须保证用户可以退款
            $userMoney = $adminResource['user_money'];//可用余额
            $userMoneyFrozen = $adminResource['user_money_frozen'];//冻结余额
            $adminResourceArr = [];
            if($userMoneyFrozen >= $returnCommisionFee){
                // 减去冻结资金
                $adminResourceArr['user_money_frozen'] = -$returnCommisionFee;
            }else{
                // 减去冻结资金
                $adminResourceArr['user_money_frozen'] = "-".$userMoneyFrozen ;
                $user_money_returncash = $returnCommisionFee - $userMoneyFrozen ;
                // 减去账户余额
                $adminResourceArr['user_money'] = "-".$user_money_returncash ;
            }

            $flag1 = User_ResourceModel::getInstance()->edit(PLANTFORM_UID, $adminResourceArr, true);
            
            $flag = $flag && $flag1  ;

            $adminRecord = [];//流水记录
            $adminRecord['order_id'] = $order_id;
            $adminRecord['user_id'] = PLANTFORM_UID;
            $adminRecord['record_date'] = date('Y-m-d', $time);
            $adminRecord['record_year'] = date('Y', $time);
            $adminRecord['record_month'] = date('n', $time);
            $adminRecord['record_day'] = date('j', $time);
            $adminRecord['record_title'] = __('退款【京东】');
            $adminRecord['record_time']  = date('Y-m-d H:i:s', $time);
            $adminRecord['payment_met_id']  = PaymentModel::PAYMENT_MET_MONEY;
            $adminRecord['record_money']  = -$returnCommisionFee;
            $adminRecord['trade_type_id']  = StateCode::TRADE_TYPE_COMMISSION;

            $flag1 = Consume_RecordModel::getInstance()->add($adminRecord);


            $flag = $flag && $flag1  ;

            // 给卖家增加账户余额
            // 佣金退回给卖家
            $sellerRecord = [];//买家流水记录
            $sellerRecord['order_id'] = $order_id;
            $sellerRecord['user_id'] = $sellerId;
            $sellerRecord['record_date'] = date('Y-m-d', $time);
            $sellerRecord['record_year'] = date('Y', $time);
            $sellerRecord['record_month'] = date('n', $time);
            $sellerRecord['record_day'] = date('j', $time);
            $sellerRecord['record_time']  = date('Y-m-d H:i:s', $time);
            $sellerRecord["record_money"] = $returnCommisionFee ;
            $sellerRecord["payment_met_id"] = PaymentModel::PAYMENT_MET_MONEY ;
            $sellerRecord["trade_type_id"] =  StateCode::TRADE_TYPE_COMMISSION ;
            $sellerRecord['record_title']=  "【退交易佣金】【京东】";
            //添加流水记录
            $flag1 = Consume_RecordModel::getInstance()->add($sellerRecord);
            $flag = $flag && $flag1  ;
            //修改用户余额
            $sellerResource = [] ;
            $sellerResource = ['user_money_frozen' => $returnCommisionFee];
            $flag1 = User_ResourceModel::getInstance()->edit($sellerId, $sellerResource, true);
            $flag = $flag && $flag1  ;
        }

        // 退钱给买家

        $buyerRecord = [];//买家流水记录
        $buyerRecord['order_id'] = $order_id;
        $buyerRecord['user_id'] = $buyer_user_id;
        $buyerRecord['record_date'] = date('Y-m-d', $time);
        $buyerRecord['record_year'] = date('Y', $time);
        $buyerRecord['record_month'] = date('n', $time);
        $buyerRecord['record_day'] = date('j', $time);
        $buyerRecord['record_title'] = __('退款【京东】') ;
        $buyerRecord['record_time']  = date('Y-m-d H:i:s', $time);
        $buyerRecord['payment_met_id']  = PaymentModel::PAYMENT_MET_MONEY;
        $buyerRecord['record_money']  = $returnRefundAmount;
        $buyerRecord['trade_type_id']  = StateCode::TRADE_TYPE_REFUND_GATHERING;
        //修改用户余额
        $buyerResource = ['user_money' => $returnRefundAmount];
        $flag1 = User_ResourceModel::getInstance()->edit($buyer_user_id, $buyerResource, true);

        $flag = $flag && $flag1  ;
        //添加流水记录
        $flag1 = Consume_RecordModel::getInstance()->add($buyerRecord);

        $flag = $flag && $flag1  ;

        $sellerRecord = [];//水记录
        $sellerRecord['order_id'] = $order_id;
        $sellerRecord['user_id'] = $sellerId;
        $sellerRecord['record_date'] = date('Y-m-d', $time);
        $sellerRecord['record_year'] = date('Y', $time);
        $sellerRecord['record_month'] = date('n', $time);
        $sellerRecord['record_day'] = date('j', $time);
        $sellerRecord['record_title'] = __('退款【京东】') ;
        $sellerRecord['record_time']  = date('Y-m-d H:i:s', $time);
        $sellerRecord['payment_met_id']  = PaymentModel::PAYMENT_MET_MONEY;
        $sellerRecord['record_money']  = -$returnRefundAmount;
        $sellerRecord['trade_type_id']  = StateCode::TRADE_TYPE_REFUND_GATHERING;

        //商家余额  先从冻结余额里面退 如果不足就从可用余额里面退 如果商家余额不足 继续退款 必须保证用户的钱可退 退款之后商家的余额为负值
        $sellerResource = User_ResourceModel::getInstance()->getOne($sellerId);
        //$userMoney = $sellerResource['user_money'];//可用余额
        $userMoneyFrozen = $sellerResource['user_money_frozen'];//冻结余额

        $sellerResourceArr = [];
        if($userMoneyFrozen >= $returnRefundAmount){
            // 减去冻结资金
            $sellerResourceArr['user_money_frozen'] = -$returnRefundAmount;
        }else{
            // 减去冻结资金
            $sellerResourceArr['user_money_frozen'] = "-".$userMoneyFrozen ;
            $user_money_returncash = $returnRefundAmount - $userMoneyFrozen ;
            // 减去账户余额
            $sellerResourceArr['user_money'] = "-".$user_money_returncash ;
        }

        $flag1 = User_ResourceModel::getInstance()->edit($sellerId, $sellerResourceArr, true);
        $flag = $flag && $flag1  ;
        $flag1 = Consume_RecordModel::getInstance()->add($sellerRecord);
        $flag = $flag && $flag1  ;

    }

   return $flag ;

}




$flag = true;
return $flag;

