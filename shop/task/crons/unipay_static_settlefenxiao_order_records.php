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
// 分销订单的结算
// 处理需要走银商代付流程的分销订单
// 需要结合结算单处理
// 将申请提现的分销记录整理成对应的银联代付记录


ini_set('display_errors',1);
error_reporting(E_ALL);


Zero_Log::log(__FILE__, 'crontab');

$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];
fb($crontab_file);
//执行任务，

$Unipay_RecordModel = new Unipay_RecordModel();
$Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
$Payment_ChannelModel = new Payment_ChannelModel();
$Distribution_UserWithdrawModel = new Distribution_UserWithdrawModel();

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
$column_row["uo_active"] = "0";
$column_row["settletype"] = "2"; //  银商结算
$column_row["settle_status"] = "1"; //    1 待处理的 4 处理中 ,
$sort = array();
$sort["duw_time"] ="ASC" ;
// 一次处理 100
$page = 1  ;
$rows = 100 ;
$list  = $Distribution_UserOrderModel->lists($column_row, $sort, $page, $rows);


$Unipay_RecordModel->sql->startTransactionDb();
// 1 商家划付款  2 平台佣金款  3 分销订单金  4：提现佣金
$flag = true ;
$actorders = array(); // 处理的订单ID
foreach($list['items'] as $k=>$v){

    $uo_id = $v["uo_id"] ;
    $user_id = $v["user_id"] ;
    // 商家应该结算金额
    $os_amount = $v["uo_buy_commission"] + $v["uo_directseller_commission"] ;
    $actorders[] = $uo_id ;

    // 查询一下这个人的银联分账信息

    $where = [];
    $where["user_id"] = $user_id ;
    $user_separateaccount = $Separate_AccountModel ->findOne($where);
    if($user_separateaccount){
    }else{
        continue ;
    }
    $userbackname = $user_separateaccount["backname"];
    $userbankcode = $user_separateaccount["bankcode"];
    $userbankusername = $user_separateaccount["bankusername"];
    $userbanknum = $user_separateaccount["banknum"];
    if($userbackname && $userbankcode && $userbankusername && $userbanknum){

    }else{
        continue ;
    }

    // 根据订单号验证一下，书否已经存在，如果存在就不处理了
    $where = array();
    $where["order_id"] =   $uo_id ;
    $recordInfo = $Unipay_RecordModel -> find($where);
    if($recordInfo){
        // 如果存在就就不处理了
        continue ;
    }

    $record = array();
    $record["order_id"] =  $uo_id ; // 唯一的  数据库中也要做一个唯一性处理
    $record["amount"] =  $os_amount ; // 单位是元
    $record["store_amount"] =  0 ; // 单位是元
    $record["platcommionm"] =   0   ; // 平台分到的钱 单位是元
    $record["createtime"] =  time() ; // 创建时间
    $record["uptime"] =  time() ; // 更新时间
    if($record["amount"] >0){
        $record["status"] = "1" ; // 状态1 待处理
    }else{
        $record["status"] = "4" ; // 关闭，表示不用发送分账或者划付指令了
    }
    $record["billNo"] =  "" ; // 银联支付的单号信息
    $record["user_id"] =  $user_id  ; // 0 表示给平台分账的佣金
    $record["useraccouynt"] =  ""  ;
    $record["payment_type"] =  "" ;
    $record["unipaytype"] =  "" ;   // 支付方式
    $record["order_amount"] = 0 ;// 订单金额
    $record["order_return_amount"] = 0 ;// 订单的退款金额
    $record["store_id"] = 0 ;
    $record["accounttype"] = $accounttype ; // 分账的方式
    $record["recordtype"] = 3 ; //  1 分账 2 划付 3 代付
    $record["mid"] =  0 ;
    $record["platMid"] =  $platMid ;
    $record["groupid"] =  $groupid ;
    $record["companycode"] =  $companycode ;
    $record["storecompanycode"] =  "" ;
    $record["backname"] =  $userbackname ; // 开户行
    $record["bankcode"] =  $userbankcode ; // 卡户行行号
    $record["bankusername"] =  $userbankusername ; // 收款人姓名
    $record["banknum"] =  $userbanknum ; // 银行卡号
    $record["datatype"] =  2;// 1 来源与结算单子 2 分销订单 3 分销提现记录
    $flag1 = $Unipay_RecordModel -> add($record);
    $flag  = $flag  && $flag1 ;
    // 更新一下数据信息
    $fildrow = array();
    $fildrow["settle_status"] = 4 ; // 处理中
    $flag1 = $Distribution_UserOrderModel -> edit($duw_id,$fildrow) ;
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
    $flag1 = $Distribution_UserOrderModel -> edit($v,$fildrow) ;

}


$flag = true;
return $flag;
