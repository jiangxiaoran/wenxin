<?php
if (!defined('ROOT_PATH'))
{
     $base_path = dirname(dirname(dirname(dirname(__FILE__))));
    if (is_file($base_path.'/shop/configs/config.ini.php'))
    {
         require_once  $base_path.'/shop/configs/config.ini.php';
    }
    else
    {
        die('请先运行index.php,生成应用程序框架结构！');
    }
  
  

    //不会重复包含, 否则会死循环: web调用不到此处, 通过crontab调用
   // $baseCrontabModel = new Base_CrontabModel();
   // $rows = $baseCrontabModel->checkTask(); //并非指执行自己, 将所有需要执行的都执行掉, 如果自己达到执行条件,也不执行.
    
    //终止执行下面内容, 否则会执行两次
    //return ;
}

ini_set("display_errors",0);
// 平台的结算功能
//ini_set("display_errors", "On"); 
//error_reporting(E_ALL | E_STRICT);
//Zero_Log::log(__FILE__, 'crontab');

$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];


//执行任务，
//查询确认收货完成的订单
//一次处理500条
//查询满足条件的订单

// 查询冻结的流水信息
// 查到了满足条件才处理
$seller_acset = Base_ConfigModel::getConfig("seller_acset");
$day = 0 ; // T+1 结算 ，默认是0天结算

$curtime = time();
$counttime = $curtime - $day*24*60*60;


$where = array();
$where["record_enable"] = 2 ;
$where["finished_time:<="] = date("Y-m-d H:i:s",$counttime) ;
$where["finished_time:>"] = "0000-00-00 00:00:00" ;
$where["finished_time:!="] = "0000-00-00 00:00:00" ;
$where["user_id"] = PLANTFORM_UID ; // 平台的账号

$sort = array();
$sort["act_account_time"] = "ASC" ;
$page = 1 ;
$rows = 500 ;
$list =  Consume_RecordModel::getInstance() -> lists($where, $sort, $page, $rows) ;

// 记录处理过的订单信息
$hasdActOrder = array();
$Order_InfoModel = new Order_InfoModel();
//开启事务
$Order_InfoModel->sql->startTransactionDb();
$rs_row = array();


foreach($list["items"] as $k=>$v){
  
  $consume_record_id = $v["consume_record_id"] ;
  $order_id = $v["order_id"] ;
  $user_id = $v["user_id"] ;
  $record_money  = $v["record_money"] ;
  $hasdActOrder[] = $consume_record_id  ;
  // 如果是订单类型的记录
  if($order_id){
      
      // 防止出现负值
      $where = array();
      $where["user_id"] = $user_id ;
      $infoAccount = User_ResourceModel::getInstance() ->findOne($where);
      if($infoAccount["user_money_frozen"] >=$record_money){
                     
      }else{
          continue ;              
      }
      $field = array();
      $field["record_enable"] = 1 ;
      $flag1 = Consume_RecordModel::getInstance() -> edit($v["consume_record_id"],$field);
      check_rs($flag1,$rs_row); 
      $resource_data = array();
      $resource_data["user_money"] = $record_money ;
      $resource_data["user_money_frozen"] = -$record_money ;
      $flag1 = User_ResourceModel::getInstance()->edit($user_id, $resource_data, true);
      check_rs($flag1,$rs_row); 
    }else{

      // 如果不是订单类型的就不进行处理了
      // 直接变成完成把
      $field = array();
      $field["record_enable"] = 1 ;
      $flag1 = Consume_RecordModel::getInstance() -> edit($v["consume_record_id"],$field);


      $flag1 = true ;
      check_rs($flag1,$rs_row); 
    }
}



if (is_ok($rs_row) && $Order_InfoModel->sql->commitDb())
{
            
}
else
{
    $Order_InfoModel->sql->rollBackDb();    
}


// 更新处理过的订单的状态时间
foreach($hasdActOrder as $k=>$v){
    $field = array();
    $field["act_account_time"] = time() ;
    $flag1 = Consume_RecordModel::getInstance() -> edit($v ,$field);
}


$flag = true;
return $flag;
