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
    

    //终止执行下面内容, 否则会执行两次
    //return ;
}
// 功能
// 统计结算单，到银联分行记录表里面，以便银联分账接口处理
// 如果分账或者划付的金额是零，状态直接变成4 便是已经关闭不在处理


ini_set('display_errors',1);
error_reporting(E_ALL);


Zero_Log::log(__FILE__, 'crontab');

$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];
fb($crontab_file);
//执行任务，

$Order_BaseModel = new Order_BaseModel();
$Order_DataModel = new Order_DataModel();
$Order_InfoModel =  Order_InfoModel::getInstance() ;
$Payment_StoreChannelModel = new Payment_StoreChannelModel();
$Unipay_RecordModel = new Unipay_RecordModel();
$Order_ReturnModel = new Order_ReturnModel();

$Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号

$Payment_ChannelModel = new Payment_ChannelModel();
$Store_BaseModel = new Store_BaseModel();
// 分销佣金
$Distribution_UserOrderModel = new Distribution_UserOrderModel();
// 用户的分账信息记录
$Separate_AccountModel = new Separate_AccountModel();


//获取分账的配置信息
// 查询银联的分账账号信息
$where = array();
$where["code"] = "yinlian";
$plamptAccount = $Separate_BaseModel -> findOne($where);
if($plamptAccount){

}else{
  return  false ;
}

$accounttype  = 0 ;
if($plamptAccount["accounttype"] == "2" ){
   $accounttype  = $plamptAccount["accounttype"] ;
}else{
    // 没有开启资管分账，就不执行这个功能
  return false ;
}

$groupid = $plamptAccount["groupid"] ;
$platbankname = $plamptAccount["platbankname"] ;
$platusername = $plamptAccount["platusername"] ;
$platbankaccount = $plamptAccount["platbankaccount"] ;
$platbankcode = $plamptAccount["platbankcode"] ;
$companycode = $plamptAccount["companycode"] ; // 平台的企业用户号
if($groupid && $platbankname && $platusername && $platbankaccount && $platbankcode && $companycode){

}else{
    return false;
}
// '分销结算方式 1 提现 2 自动',
$fenxiaotype = $plamptAccount["fenxiaotype"] ;



$Order_SettlementModel = new Order_SettlementModel();

// 查询已经完成的订单
$column_row  =  array();
$column_row["kind_id"] = "2001";
$column_row["os_state"] = "1"; // 8 待处理  9 失败   4 成功
$column_row["third_status"] = "1"; //   '第三方接口处理状态0未知 1 待处理 2 处理中  3： 失败 4 成功',
$sort = array();
$sort["os_datetime"] ="ASC" ;
$sort["ylrecordtime"] ="ASC" ;
// 一次处理 100
$page = 1  ;
$rows = 100 ; 
$list  = $Order_SettlementModel->getLists($column_row, $sort, $page, $rows);
$Unipay_RecordModel->sql->startTransactionDb();

// 1 商家划付款  2 平台佣金款  3 分销金

$flag = true ;
$actorders = array(); // 处理的订单ID
foreach($list['items'] as $k=>$v){

   $os_id = $v["os_id"] ;
   $store_id = $v["store_id"] ;
   // 商家应该结算金额
   $os_amount = $v["os_amount"] ;
    // 平台佣金
    $os_commission_amount = $v["os_commission_amount"] ;
    // 平台退还佣金
    $os_commission_return_amount = $v["os_commission_return_amount"] ;
    $os_subsite_commission_amount = $v["os_subsite_commission_amount"] ;
    $os_subsite_commission_return_amount = $v["os_subsite_commission_return_amount"] ;
    $os_order_amount = $v["os_order_amount"] ;
    $os_order_return_amount = $v["os_order_return_amount"] ;
    $os_order_ids =  $v["os_order_ids"] ; // 结算的订单数据信息
    $actorders[] = $os_id ;

        // 根据订单号验证一下，书否已经存在，如果存在就不处理了
      $where = array();
      $where["order_id"] =   $os_id ;
      $recordInfo = $Unipay_RecordModel -> find($where);
      if($recordInfo){
        // 如果存在就就不处理了
         continue ;
      }

      $where = [];
      $where["store_id"] = $store_id ;
      $store_account = $Separate_AccountModel ->findOne($where);
      $seller_id = $store_account["user_id"] ;
        // 商家 企业用户号
      $storecompanycode = $store_account["companycode"];
      $storebackname = $store_account["backname"];
      $storebankcode = $store_account["bankcode"];
      $storebankusername = $store_account["bankusername"];
      $storebanknum = $store_account["banknum"];

      //商家  商户号
      $mid = $store_account["mid"];
      $platMid = "";// 平台商户号 支付的时候传的
      if($storecompanycode){
      }else{
         continue ;
      }


    // 1 平台分账的钱
    $platcommionm = $os_commission_amount  -  $os_commission_return_amount ;
    $record = array();
    $record["order_id"] =  $os_id ; // 唯一的  数据库中也要做一个唯一性处理
    $record["amount"] =  $platcommionm; // 结算金额
    $record["store_amount"] =   $os_amount   ; // 平台分到的钱 单位是元
    $record["platcommionm"] =   $platcommionm   ; // 平台分到的钱 单位是元
    $record["createtime"] =  time() ; // 创建时间
    $record["uptime"] =  time() ; // 更新时间
    if($record["amount"] >0){
        $record["status"] = "1" ; // 状态1 待处理
    }else{
        $record["status"] = "4" ; // 关闭，表示不用发送分账或者划付指令了 ,结算结束
    }
    $record["billNo"] = "" ; // 银联支付的单号信息
    $record["user_id"] =  0  ; // 0 表示给平台分账的佣金
    $record["useraccouynt"] =  "admin"  ;
    $record["payment_type"] =  "" ;
    $record["unipaytype"] =  "" ;   // 支付方式
    $record["order_amount"] = $os_order_amount ;// 订单金额
    $record["order_return_amount"] = $os_order_return_amount ;// 订单的退款金额
    $record["store_id"] = $store_id ;
    $record["accounttype"] = $accounttype ; // 分账的方式
    $record["recordtype"] = 1 ;  // 1 分账 2 划付 3 代付
    $record["mid"] =  $mid ;
    $record["platMid"] =  $platMid ;
    $record["groupid"] =  $groupid ;
    $record["companycode"] =  "" ;
    $record["storecompanycode"] =  $storecompanycode ;
    $record["backname"] =  $platbankname ; // 开户行
    $record["bankcode"] =  $platbankcode ; // 卡户行行号
    $record["bankusername"] =  $platusername ; // 收款人姓名
    $record["banknum"] =  $platbankaccount ; // 银行卡号
    $record["datatype"] =  1;// 1 来源与结算单子

    $flag1 = $Unipay_RecordModel -> add($record);
    $flag  = $flag  && $flag1 ;


    if($fenxiaotype == 2){
            // 执行自动分账处理
            // 三级分销的钱
            $orderids = explode(",",$os_order_ids);
            $where  = array();
            $where["order_id"] =  $orderids;
            $where["settletype"] =  2;  // 走银商结算流程的分销
            $where["settle_status"] =  1 ; // 0 待处理  1 结算中  2 结算完成  3 结算失败  4 处理中
            $listdistribu = $Distribution_UserOrderModel -> find($where);
            foreach($listdistribu as $disk=>$disv){
                $uo_id = $disv["uo_id"] ;
                // 三级分销的佣金
                $discommon = $disv["uo_buy_commission"] + $disv["uo_directseller_commission"] ;
                $disuserid = $disv["user_id"] ;

                $record = array();
                $record["order_id"] =  $uo_id ; // 唯一的  数据库中也要做一个唯一性处理
                $record["amount"] =  $discommon ; // 单位是元
                $record["store_amount"] =  $os_amount ; // 单位是元
                $record["platcommionm"] =   $platcommionm   ; // 平台分到的钱 单位是元
                $record["createtime"] =  time() ; // 创建时间
                $record["uptime"] =  time() ; // 更新时间
                if($record["amount"] >0){
                    $record["status"] = "1" ; // 状态1 待处理
                }else{
                    $record["status"] = "4" ; // 关闭，表示不用发送分账或者划付指令了
                }
                $record["billNo"] =  "" ; // 银联支付的单号信息
                $record["user_id"] =  $disuserid  ; // 0 表示给平台分账的佣金
                $record["useraccouynt"] =  ""  ;
                $record["payment_type"] =  "" ;
                $record["unipaytype"] =  "" ;   // 支付方式
                $record["order_amount"] = $os_order_amount ;// 订单金额
                $record["order_return_amount"] = $os_order_return_amount ;// 订单的退款金额
                $record["store_id"] = $store_id ;
                $record["accounttype"] = $accounttype ; // 分账的方式
                $record["recordtype"] = 3 ; //  1 分账 2 划付 3 代付
                $record["mid"] =  $mid ;
                $record["platMid"] =  $platMid ;
                $record["groupid"] =  $groupid ;
                $record["companycode"] =  $companycode ;
                $record["storecompanycode"] =  $storecompanycode ;
                $record["bankcode"] =  "" ; // 卡户行行号
                $record["bankusername"] =  "" ; // 收款人姓名
                $record["banknum"] =  ""; // 银行卡号
                $record["datatype"] =  2;// 1 来源与结算单子
                $flag1 = $Unipay_RecordModel -> add($record);
                $flag  = $flag  && $flag1 ;
                // 更新一下数据信息
                $fildrow = array();
                $fildrow["settle_status"] = 4 ; // 4  处理中

                $flag1 = $Distribution_UserOrderModel -> edit($uo_id,$fildrow) ;
                $flag  = $flag  && $flag1 ;

                // 更新订单产品表 ，表示分销已经结算处理了
                $fildrow = array();
                $fildrow["fenxiao_status"] = 1 ; // 已经处理 下次就不要在处理了
                $flag1 = $Order_InfoModel -> edit($disv["order_id"],$fildrow) ;
                $flag  = $flag  && $flag1 ;
            }

    }



    // 商家销售的钱
    $record = array();
    $record["order_id"] =  $os_id ; // 唯一的  数据库中也要做一个唯一性处理
    $record["amount"] =  $os_amount ; // 单位是元
    $record["store_amount"] =  $os_amount ; // 单位是元
    $record["platcommionm"] =   $platcommionm   ; // 平台分到的钱 单位是元
    $record["createtime"] =  time() ; // 创建时间
    $record["uptime"] =  time() ; // 更新时间
    if($record["amount"] >0){
        $record["status"] = "1" ; // 状态1 待处理
    }else{
        $record["status"] = "4" ; // 关闭，表示不用发送分账或者划付指令了
    }
    $record["billNo"] =  "" ; // 银联支付的单号信息
    $record["user_id"] =  $seller_id  ;
    $record["useraccouynt"] =  ""  ;
    $record["payment_type"] = ""  ;
    $record["unipaytype"] = "";   // 支付方式
    $record["order_amount"] = $os_order_amount ;// 订单金额
    $record["order_return_amount"] = $os_order_return_amount ;// 订单的退款金额
    $record["store_id"] = $store_id ;
    $record["accounttype"] = $accounttype ; // 分账的方式
    $record["recordtype"] = "2" ;  // 1 分账 2 划付 3 代付
    $record["mid"] =  $mid ;
    $record["platMid"] =  $platMid ;
    $record["groupid"] =  $groupid ;
    $record["companycode"] =  "" ;
    $record["storecompanycode"] =  $storecompanycode ;
    $record["backname"] =  $storebackname ; // 开户行
    $record["bankcode"] =  $storebankcode ; // 卡户行行号
    $record["bankusername"] =  $storebankusername ; // 收款人姓名
    $record["banknum"] =  $storebanknum ; // 银行卡号
    $record["datatype"] =  1;// 1 来源与结算单子

    $flag1 = $Unipay_RecordModel -> add($record);
    $flag  = $flag  && $flag1 ;


    // 更新 ，表示处理过了，就不要处理了
    $fildrow = array();
    $fildrow["third_status"] = 2 ; // 已经处理 下次就不要在处理了  处理中
    $fildrow["ylrecordtime"] = time() ;
    $flag1 = $Order_SettlementModel -> edit($os_id,$fildrow) ;
    $flag  = $flag  && $flag1 ;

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
  $fildrow["ylrecordtime"] = time() ;
  $flag1 = $Order_SettlementModel -> edit($v,$fildrow) ;

}


        
$flag = true;
return $flag;
