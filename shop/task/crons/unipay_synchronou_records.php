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

}

// 同步银联的通知信息，把银联代付 分账，化付的结果通知到对应的订单，结算单，分销订单，佣金提现中去

// ini_set('display_errors',1);
//error_reporting(E_ALL);
$Order_BaseModel = new Order_BaseModel();
$Order_DataModel = new Order_DataModel();
$Order_InfoModel =  Order_InfoModel::getInstance() ;
$Unipay_RecordModel = new Unipay_RecordModel();

// 分销佣金
$Distribution_UserOrderModel = new Distribution_UserOrderModel();
$Order_SettlementModel = new Order_SettlementModel();
$Distribution_UserOrderModel = new Distribution_UserOrderModel();
$Distribution_UserWithdrawModel = new Distribution_UserWithdrawModel();


$where = [] ;
$where["tasksynch_status"] = 0;
$where["status:IN"] = array(2,3,4);

$sort = [] ;
$sort["tasksynch_time"] = "ASC";

$page = 1 ;
$rows = 100 ;



$list  =$Unipay_RecordModel->lists($where, $sort, $page, $rows);



$Unipay_RecordModel->sql->startTransactionDb();

$flag = true ;
$actorders = array(); // 处理的订单ID
foreach($list['items'] as $k=>$v){
    $rdcordeid = $v["id"] ;
    $editid = $v["order_id"] ; // 单号
    $status  = $v["status"] ;  // 中状态  1 待处理 2 已经处理，3处理失败，4 处理成功'
    $datatype = $v["datatype"] ; // 数据来源 0 订单 1 结算单 2 分销记录 3分销提现'
    $actorders[] = $rdcordeid ;



    if($datatype == 0){
        // 订单的处理结果
        if($status == 4){

            $user_id = $v["user_id"] ;
            $amount = $v["amount"] ; // 结算的金额

            // 商家冻结资金减少
            $time = time();
            $sellerRecord = [];//买家流水记录
            $sellerRecord['order_id'] = $editid;
            $sellerRecord['user_id'] = $user_id;
            $sellerRecord['record_date'] = date('Y-m-d', $time);
            $sellerRecord['record_year'] = date('Y', $time);
            $sellerRecord['record_month'] = date('n', $time);
            $sellerRecord['record_day'] = date('j', $time);
            $sellerRecord['record_title'] = "银商订单结算【".$editid."】,冻结扣除金额".$amount;
            $sellerRecord['record_time']  = date('Y-m-d H:i:s', $time);
            $sellerRecord['payment_met_id']  = PaymentModel::PAYMENT_MET_MONEY;
            $sellerRecord['record_money']  = -$amount;
            $sellerRecord['trade_type_id']  = StateCode::TRADE_TYPE_SETTLEMENT;
            $sellerRecord['system_account_type']  = 1 ;
            $flag1 = Consume_RecordModel::getInstance()->add($sellerRecord);
            $flag  = $flag  && $flag1 ;

            $sellerResource = User_ResourceModel::getInstance()->getOne($user_id);
            $userMoneyFrozen = $sellerResource['user_money_frozen'];//冻结余额

            // 从冻结里面减去对应的金额
            $sellerResourceArr = [];
            $sellerResourceArr['user_money_frozen'] = -$amount;
            $flag1 = User_ResourceModel::getInstance()->edit($user_id, $sellerResourceArr, true);
            $flag  = $flag  && $flag1 ;



            $fildrow = array();
            $fildrow["settletype"] = 2 ; //  4-结算完成
            $fildrow["settle_note"] = "银商结算完成"  ;
            $fildrow["settle_time"] = date("Y-m-d H:i:s") ;
            $fildrow["settle_status"] = 2 ;
            $fildrow["ylrecordtime"] = time() ;

            $fildrow["order_is_settlemented"] = 1 ;
            $fildrow["order_settlement_time"] = date("Y-m-d H:i:s")  ;
            $flag1 = $Order_InfoModel -> edit($editid,$fildrow) ;
            $flag  = $flag  && $flag1 ;

            $fildrow = array();
            $fildrow["tasksynch_status"] = 1 ;
            $flag1 = $Unipay_RecordModel -> edit($rdcordeid,$fildrow) ;
            $flag  = $flag  && $flag1 ;

        }elseif($status == 3){
            $fildrow = array();
            $fildrow["settle_status"] = 3 ;
            $fildrow["ylrecordtime"] = time() ;
            $flag1 = $Order_InfoModel -> edit($editid,$fildrow) ;
            $flag  = $flag  && $flag1 ;
        }else{
            $fildrow = array();
            $fildrow["settle_status"] = 0 ;
            $fildrow["ylrecordtime"] = time() ;
            $flag1 = $Order_InfoModel -> edit($editid,$fildrow) ;
            $flag  = $flag  && $flag1 ;
        }

    }


    if($datatype == 1){
      // 跟新结算单
        if($status == 4){

            // 查询结算单
            $where = [] ;
            $where["os_id"] = $editid ;
            $info = $Order_SettlementModel ->findOne($where);
            $os_amount = $info["os_amount"]; // 应结金额
            $store_id = $info["store_id"];
            //$where = [] ;
            //$where["store_id"] = $store_id ;
            //$storebase = Store_BaseModel::getInstance()->findOne($where);

            if($os_amount >=0){
            }else{
                // 如果是负值，商家是欠平台的钱
                // 冻结的钱接着减少
                $os_amount = $os_amount * (-1);
            }

            $user_id = $v["user_id"] ;
            // 商家冻结资金减少
            $time = time();
            $sellerRecord = [];//买家流水记录
            $sellerRecord['order_id'] = $editid;
            $sellerRecord['user_id'] = $user_id;
            $sellerRecord['record_date'] = date('Y-m-d', $time);
            $sellerRecord['record_year'] = date('Y', $time);
            $sellerRecord['record_month'] = date('n', $time);
            $sellerRecord['record_day'] = date('j', $time);
            $sellerRecord['record_title'] = "银商结算单结算【".$editid."】,冻结扣除金额".$os_amount;
            $sellerRecord['record_time']  = date('Y-m-d H:i:s', $time);
            $sellerRecord['payment_met_id']  = PaymentModel::PAYMENT_MET_MONEY;
            $sellerRecord['record_money']  = -$os_amount;
            $sellerRecord['trade_type_id']  = StateCode::TRADE_TYPE_SETTLEMENT;
            $sellerRecord['system_account_type']  = 1 ;
            $flag1 = Consume_RecordModel::getInstance()->add($sellerRecord);
            $flag  = $flag  && $flag1 ;

            $sellerResource = User_ResourceModel::getInstance()->getOne($user_id);
            $userMoneyFrozen = $sellerResource['user_money_frozen'];//冻结余额

            // 从冻结里面减去对应的金额
            $sellerResourceArr = [];
            $sellerResourceArr['user_money_frozen'] = -$os_amount;
            $flag1 = User_ResourceModel::getInstance()->edit($user_id, $sellerResourceArr, true);
            $flag  = $flag  && $flag1 ;



            $fildrow = array();
            $fildrow["os_state"] = 4 ; //  4-结算完成
            $fildrow["os_pay_date"] = date("Y-m-d H:i:s") ;
            $fildrow["os_pay_content"] = "银商结算完成" ;
            $fildrow["third_status"] = 2 ;
            $fildrow["ylrecordtime"] = time() ;
            $flag1 = $Order_SettlementModel -> edit($editid,$fildrow) ;
            $flag  = $flag  && $flag1 ;

            $fildrow = array();
            $fildrow["tasksynch_status"] = 1 ;
            $flag1 = $Unipay_RecordModel -> edit($rdcordeid,$fildrow) ;
            $flag  = $flag  && $flag1 ;



        }elseif($status == 3){
            $fildrow = array();
            $fildrow["third_status"] = 3 ;
            $fildrow["ylrecordtime"] = time() ;
            $flag1 = $Order_SettlementModel -> edit($editid,$fildrow) ;
            $flag  = $flag  && $flag1 ;
        }else{
            $fildrow = array();
            $fildrow["third_status"] = 1 ;
            $fildrow["ylrecordtime"] = time() ;
            $flag1 = $Order_SettlementModel -> edit($editid,$fildrow) ;
            $flag  = $flag  && $flag1 ;
        }

    }
    if($datatype == 2){

        if($status == 4){
            $fildrow = array();
            $fildrow["settle_note"] = "银商结算完成"  ; //  4-结算完成
            $fildrow["settle_time"] = date("Y-m-d H:i:s") ;
            $fildrow["settle_status"] = 2 ;
            $fildrow["ylrecordtime"] = time() ;
            $flag1 = $Distribution_UserOrderModel -> edit($editid,$fildrow) ;
            $flag  = $flag  && $flag1 ;

            $fildrow = array();
            $fildrow["tasksynch_status"] = 1 ;
            $flag1 = $Unipay_RecordModel -> edit($rdcordeid,$fildrow) ;
            $flag  = $flag  && $flag1 ;
        }elseif($status == 3){
            $fildrow = array();
            $fildrow["settle_status"] = 3 ;
            $fildrow["ylrecordtime"] = time() ;
            $flag1 = $Distribution_UserOrderModel -> edit($editid,$fildrow) ;
            $flag  = $flag  && $flag1 ;
        }else{
            $fildrow = array();
            $fildrow["settle_status"] = 1 ;
            $fildrow["ylrecordtime"] = time() ;
            $flag1 = $Distribution_UserOrderModel -> edit($editid,$fildrow) ;
            $flag  = $flag  && $flag1 ;
        }

    }
    if($datatype == 3){
        // 分销提现

        if($status == 4){
            $fildrow = array();
            $fildrow["settle_note"] = "银商结算完成"  ; //  4-结算完成
            $fildrow["settle_time"] = date("Y-m-d H:i:s") ;
            $fildrow["settle_status"] = 2 ;
            $fildrow["ylrecordtime"] = time() ;
            $flag1 = $Distribution_UserWithdrawModel -> edit($editid,$fildrow) ;
            $flag  = $flag  && $flag1 ;

            $fildrow = array();
            $fildrow["tasksynch_status"] = 1 ;
            $flag1 = $Unipay_RecordModel -> edit($rdcordeid,$fildrow) ;
            $flag  = $flag  && $flag1 ;

        }elseif($status == 3){
            $fildrow = array();
            $fildrow["settle_status"] = 3 ;
            $fildrow["ylrecordtime"] = time() ;
            $flag1 = $Distribution_UserWithdrawModel -> edit($editid,$fildrow) ;
            $flag  = $flag  && $flag1 ;
        }else{
            $fildrow = array();
            $fildrow["settle_status"] = 1 ;
            $fildrow["ylrecordtime"] = time() ;
            $flag1 = $Distribution_UserWithdrawModel -> edit($editid,$fildrow) ;
            $flag  = $flag  && $flag1 ;


        }
    }


}


if($flag && $Unipay_RecordModel->sql->commitDb())
{
            
}
else
{
  $Unipay_RecordModel->sql->rollBackDb();
}

// 更新一下处理的时间信
foreach($actorders as $k=>$v){
  $fildrow = array();
  $fildrow["tasksynch_time"] = time() ;
  $flag1 = $Unipay_RecordModel -> edit($v,$fildrow) ;
}


        
$flag = true;
return $flag;
