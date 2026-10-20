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
    $baseCrontabModel = new Base_CrontabModel();
    $rows = $baseCrontabModel->checkTask(); //并非指执行自己, 将所有需要执行的都执行掉, 如果自己达到执行条件,也不执行.
    
    //终止执行下面内容, 否则会执行两次
    //return ;
}



  $day = date("d");
  $canrunday = array(1,2,3,4,5,6,7,8,9,10,11,12,14,15,16,17,18,19,29,21,22,23,24,25,26,27,28,29,30,31);
  if(!in_array( $day, $canrunday)){
     return true ;
  }

// 如果分账或者划付的金额是零，状态直接变成4 便是已经关闭不在处理


// ini_set('display_errors',1);
// error_reporting(E_ALL);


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
if(($plamptAccount["accounttype"] == "1"  || $plamptAccount["accounttype"] == "2" || $plamptAccount["accounttype"] == "3" || 
  $plamptAccount["accounttype"] == "3") && $plamptAccount["offonsettle"] == "2" ){
$accounttype  = $plamptAccount["accounttype"] ;
}else{
          // 没有开启资管分账，就不执行这个功能
  return false ;
}


 //ini_set("display_errors", "On"); 
 //error_reporting(E_ALL | E_STRICT);

// 查询已经完成的订单
$column_row  =  array();
// 完成时间跨度一天再结算
// 清算时间，完成之后，清算之后再结算
//  T + 1 日分账
$daty = 1 ;
$settime = time() - $daty*24*60*60 ;
$settime = date("Y-m-d H:i:s",$settime) ;
$column_row["order_finished_time:<"] = $settime ; 

$column_row["order_state_id"] =  StateCode::ORDER_STATE_FINISH ; //  "2060";
$column_row["order_is_paid"] =  StateCode::ORDER_PAID_STATE_YES ; //  已经付款的;
$column_row["unipayact"] = "1"; // 银联没有处理过的
$column_row["payment_type:IN"] = array(3,4);  // 选择银联支付的   // 1-微信  2-支付宝 3-银联-支付宝  4-银联-微信 
$column_row["unipay_status:IN"] = array(1,2,3,4,5); // 支付银联使用的分账方式


//$column_row  =  array();
//$column_row["order_id"] = "DD-20200926-0005";




$sort = array();
//$sort["order_finished_time"] ="ASC" ;
$sort["ylrecordtime"] ="ASC" ;

// 一次处理 1000
$page = 1  ;
$rows = 100 ; 
$order_rows  = $Order_InfoModel->getLists($column_row, $sort, $page, $rows);
$Unipay_RecordModel->sql->startTransactionDb();

$flag = true ;
$actorders = array(); // 处理的订单ID
foreach($order_rows['items'] as $k=>$v){
  
   $order_id = $v["order_id"] ; // 订单号
   $billNo  = $v["billno"] ;  // 银联的商户单号
   $payment_type = $v["payment_type"] ; // 支付方式
   $unipaytype = $v["unipaytype"] ; // 银联的支付方式
   $store_id = $v["store_id"] ; // 店铺的id号
   $unpayinfo = $v["unpayinfo"] ; // 银联的分账信息
   $buyer_user_id =  $v["buyer_user_id"] ;// 买家的
   $actorders[] = $order_id ;


    // 根据订单号验证一下，书否已经存在，如果存在就不处理了 
  $where = array();
  $where["order_id"] =   $order_id ;
  $recordInfo = $Unipay_RecordModel -> find($where);
  if($recordInfo){
    // 如果存在就就不处理了
     continue ;
  }

   // 验证数据信息
    if($billNo  && $unipaytype && $unipaytype != 'null'){
     // 商户号和支付方式必须要有，否则不处理了，过滤掉
    }else{
        $fildrow = array();
        $fildrow["unipayact"] = 2 ; // 已经处理 下次就不要在处理了
        $flag1 = $Order_InfoModel -> edit($v["order_id"],$fildrow) ;
        $flag  = $flag  && $flag1 ;
        // 没有着支付数据就不处理，信息不全
        continue ;
    }
    $mid = isset($unpayinfo["mid"]) ? $unpayinfo["mid"] : ""  ; // 商户的ID  支付的时候传的
    $platMid = isset($unpayinfo["platMid"]) ? $unpayinfo["platMid"] : ""   ; // 平台商户号 支付的时候传的

  
   


   // 查询交易的店铺的信息
   $where = array();
   $where["store_id"] = $store_id ;
   $storeInfo = $Store_BaseModel -> findOne($where);
  
   $seller_id =  $storeInfo["user_id"] ;
   $platcommionm = 0 ; // 平台的分类佣金
   $allcommionm = 0 ; // 所有分出去的分账金额总和
   // 订单的信息表
   $where = array();
   $where["order_id"] = $order_id ;
   $orderBaseInfo = $Order_BaseModel -> findOne($where);
   // 订单的总额
   $order_amount = $orderBaseInfo["order_payment_amount"] ;


   // 获取退款的订单的钱 
   // 必须是退款完成的钱
   // 3120  RETURN_PROCESS_RECEIPT_CONFIRMATION
   // const RETURN_PROCESS_REFUND               = 3115; //退款确认0ReturnReturn
   // $order_id = "DD-20200708-0031";
   $where = array();
   $where["order_id"] = $order_id ;
   $returnList = $Order_ReturnModel -> find($where);
   $order_return_amount  = 0 ; // 退款完成的钱
   $canuser = array(StateCode::RETURN_PROCESS_CANCEL);  // 取消的退单 ，可以结算
   if($returnList){
      foreach($returnList as $k=>$v){
        
        if(!in_array($v["return_state_id"],$canuser)){
            $order_return_amount += $v["return_refund_amount"] ;
        }
      } 
   }
   // 应该分账的比例 
   $scale = ($order_amount -  $order_return_amount)/$order_amount ;
   if($scale>=0){

   }else{
      // 异常的单子下次再处理
      continue ;
   }


   if($accounttype == "1"){
      // 异步分账
      
          // 验证数据信息
         if($unpayinfo){
         }else{
          $fildrow = array();
          $fildrow["ylrecordtime"] = time() ; // 更新一下处理时间
          $flag1 = $Order_InfoModel -> edit($v["order_id"],$fildrow) ;
          $flag  = $flag  && $flag1 ;
          // 没有着支付数据就不处理，信息不全
          continue ;
         }

      $order_commission_fee = 0 ;
      $order_item_amount = 0 ; // 商品的钱
      $where = array();
      $where["order_id"] = $order_id ;
      $orderDataBaseInfo = $Order_DataModel -> find($where);
      foreach($orderDataBaseInfo as $kk=>$vv){         
         $order_commission_fee += $vv["order_commission_fee"] ;
         $order_item_amount += $vv["order_item_amount"] ;
      }
      $platcommionm = $order_commission_fee*$scale  ; // 平台得到的佣金
       // 分账汇总
      $allcommionm  += $order_commission_fee ;
         

   }

   if($accounttype == "2"){
       // 资管分账的
       // 平台的佣金
      $order_commission_fee = 0 ;
      $order_item_amount = 0 ; // 商品的钱
      $where = array();
      $where["order_id"] = $order_id ;
      $orderDataBaseInfo = $Order_DataModel -> find($where);
      foreach($orderDataBaseInfo as $kk=>$vv){         
         $order_commission_fee += $vv["order_commission_fee"] ;
         $order_item_amount += $vv["order_item_amount"] ;
      }
      $platcommionm = $order_commission_fee*$scale  ; // 平台得到的佣金
      // 分账汇总
      $allcommionm  += $order_commission_fee ;
   }
   
   

  // 查询供货商的的信息
  
  $where = array();
  $where["order_source_id"] = $order_id ;
  $fxOrderList = $Order_InfoModel -> find($where);


  foreach($fxOrderList as $kkkk=>$vvvv){
       
       $fxorderid = $vvvv["order_id"] ;
       $fxstore_id = $vvvv["store_id"] ;
       $where = array();
       $where["order_id"] = $fxorderid ;
       $fxOrderBase = $Order_BaseModel -> findOne($where);
       $fxorder_payment_amount = $fxOrderBase["order_payment_amount"]*$scale;
       // 分账汇总
       $allcommionm  +=  $fxOrderBase["order_payment_amount"] ;

       $where = array();
       $where["store_id"] = $fxstore_id ;
       $fxStoreInfo = $Store_BaseModel -> findOne($where);
       $fxuser_id = $fxStoreInfo["user_id"];
       if($fxOrderBase && $fxStoreInfo){
           // 记录供货商的货款分账款
           $record = array();
           $record["order_id"] =  $order_id ; // 唯一的  数据库中也要做一个唯一性处理
           $record["store_amount"] =   $fxorder_payment_amount  ; // 到的钱 单位是元
           $record["createtime"] =  time() ; // 创建时间
           $record["uptime"] =  time() ; // 更新时间
           if($record["store_amount"] >0){
              $record["status"] = "1" ; // 状态1 待处理
           }else{
              $record["status"] = "4" ; // 关闭，表示不用发送分账或者划付指令了
           }
          
           $record["billNo"] =  $billNo ; // 银联支付的单号信息
           $record["user_id"] =  $fxuser_id  ; // 0 表示给平台分账的佣金
           $record["useraccouynt"] =  ""  ;
           $record["payment_type"] =  $payment_type ;
           $record["unipaytype"] =  $unipaytype ;   // 支付方式
           $record["order_amount"] =  $order_amount ;// 订单金额
           $record["order_return_amount"] = $order_return_amount ;// 订单的退款金额
           $record["store_id"] = $store_id ;
           $record["accounttype"] = $accounttype ; // 分账的方式
           $record["recordtype"] = 2 ;  // 1 分账 2 划付 3 代付
           $record["mid"] =  $mid ;
           $record["platMid"] =  $platMid ;
           $flag1 = $Unipay_RecordModel -> add($record);
           $flag  = $flag  && $flag1 ;

        }



  }
  

  // 关于三级分销的功能的佣金
  // 佣金都是从平台的分类佣金中获取的
  // start
  
 

  $where  = array();
  $where["order_id"] = $order_id ;
  $listdistribu = $Distribution_UserOrderModel -> find($where);
  foreach($listdistribu as $disk=>$disv){
           
           // 三级分销的佣金
           $discommon = $disv["uo_buy_commission"] + $disv["uo_directseller_commission"] ;
           $disuserid = $disv["user_id"] ;
           $record = array();
           $record["order_id"] =  $order_id ; // 唯一的  数据库中也要做一个唯一性处理
           $record["store_amount"] =   $discommon * $scale  ; // 到的钱 单位是元
           $record["createtime"] =  time() ; // 创建时间
           $record["uptime"] =  time() ; // 更新时间
           if($record["store_amount"] >0){
              $record["status"] = "1" ; // 状态1 待处理
           }else{
              $record["status"] = "4" ; // 关闭，表示不用发送分账或者划付指令了
           }
           $record["billNo"] =  $billNo ; // 银联支付的单号信息
           $record["user_id"] =  $disuserid  ; // 0 表示给平台分账的佣金
           $record["useraccouynt"] =  ""  ;
           $record["payment_type"] =  $payment_type ;
           $record["unipaytype"] =  $unipaytype ;   // 支付方式
           $record["order_amount"] =  $order_amount ;// 订单金额
           $record["order_return_amount"] = $order_return_amount ;// 订单的退款金额
           $record["store_id"] = $store_id ;
           $record["accounttype"] = $accounttype ; // 分账的方式
           $record["recordtype"] = 3 ; // 3 代付的功能
           $record["mid"] =  $mid ;
           $record["platMid"] =  $platMid ;
           $flag1 = $Unipay_RecordModel -> add($record);
           $flag  = $flag  && $flag1 ;
           
  }


   // 1 平台分账的钱
   $record = array();
   $record["order_id"] =  $order_id ; // 唯一的  数据库中也要做一个唯一性处理
   $record["store_amount"] =   $platcommionm   ; // 平台分到的钱 单位是元
   $record["createtime"] =  time() ; // 创建时间
   $record["uptime"] =  time() ; // 更新时间
   if($record["store_amount"] >0){
        $record["status"] = "1" ; // 状态1 待处理
    }else{
        $record["status"] = "4" ; // 关闭，表示不用发送分账或者划付指令了
    }
   $record["billNo"] =  $billNo ; // 银联支付的单号信息
   $record["user_id"] =  0  ; // 0 表示给平台分账的佣金
   $record["useraccouynt"] =  "admin"  ;
   $record["payment_type"] =  $payment_type ;
   $record["unipaytype"] =  $unipaytype ;   // 支付方式
   $record["order_amount"] =  $order_amount ;// 订单金额
   $record["order_return_amount"] = $order_return_amount ;// 订单的退款金额
   $record["store_id"] = $store_id ;
   $record["accounttype"] = $accounttype ; // 分账的方式
   $record["recordtype"] = 1 ;
   $record["mid"] =  $mid ;
   $record["platMid"] =  $platMid ;

   
   $flag1 = $Unipay_RecordModel -> add($record);
   $flag  = $flag  && $flag1 ;


   
   // 给店铺划付的划款
   // 如果负数的钱咋办
   $store_amount =  $order_amount - $allcommionm  ;

   $record = array();
   $record["order_id"] =  $order_id ; // 唯一的  数据库中也要做一个唯一性处理
   $record["store_amount"] =  $store_amount * $scale ; // 单位是元
   $record["createtime"] =  time() ; // 创建时间
   $record["uptime"] =  time() ; // 更新时间
   if($record["store_amount"] >0){
        $record["status"] = "1" ; // 状态1 待处理
    }else{
        $record["status"] = "4" ; // 关闭，表示不用发送分账或者划付指令了
    }
   $record["billNo"] =  $billNo ; // 银联支付的单号信息
   $record["user_id"] =  $seller_id  ;
   $record["useraccouynt"] =  ""  ;
   $record["payment_type"] =  $payment_type ;
   $record["unipaytype"] =  $unipaytype ;   // 支付方式
   $record["order_amount"] =  $order_amount ;// 订单金额
   $record["order_return_amount"] = $order_return_amount ;// 订单的退款金额
   $record["store_id"] = $store_id ;
   $record["accounttype"] = $accounttype ; // 分账的方式
   $record["recordtype"] = "2" ; // 商家划付
   $record["mid"] =  $mid ;
   $record["platMid"] =  $platMid ;



  $flag1 = $Unipay_RecordModel -> add($record);
  $flag  = $flag  && $flag1 ;


  
    // 更新 ，表示处理过了，就不要处理了
  $fildrow = array();
  $fildrow["unipayact"] = 2 ; // 已经处理 下次就不要在处理了
  $fildrow["ylrecordtime"] = time() ;
  $flag1 = $Order_InfoModel -> edit($v["order_id"],$fildrow) ;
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
  $flag1 = $Order_InfoModel -> edit($v,$fildrow) ;

}


        
$flag = true;
return $flag;
