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
  
}


Zero_Log::log(__FILE__, 'crontab');

$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];

fb($crontab_file);
//执行任务，


$Order_SettlementModel = Order_SettlementModel::getInstance();

//1. 店铺结算 - order_is_settlemented， 根据店铺逐一结算

//读取店铺， 逐一计算结算周期
//$store_id_row = $Store_BaseModel->findKey();
// $store_id_row = Store_ConfigModel::getInstance()->findKey(array('sc_settle_next_time:<'=>time()));


$order_row = array();
$order_row["sc_settle_next_time"] = "ASC";
$where = array();
$where["sc_settle_circle:>"] = 0;
$store_id_row = Store_ConfigModel::getInstance()->findKey($where,$order_row);

//一个一个取消
foreach ($store_id_row as $store_id)
{
    $flag = false;
    
    //冗余判断计算
    $settle_circle  = Store_ConfigModel::getSettleCircle($store_id); // 结算周期
    $sc_settle_time = Store_ConfigModel::getSettleTime($store_id); // 上次结算时间

    if($settle_circle >0){

    }else{
        continue ;
    }
   
    //月结算
    if (30 == $settle_circle)
    {
        //$sc_settle_time
        $next_settle_time = strtotime("+1 month", $sc_settle_time); // 下次结算时间
    }
    else
    {
        $next_settle_time = strtotime("+{$settle_circle} days", $sc_settle_time);// 下次结算时间
    }
    
   
    //是否触发结算
    if ($next_settle_time < time())
    {   
     
        //执行结算操作
        
       
        //1. 店铺待结算订单
            
        //平台应付金额 = 订单金额(含运费) - 佣金金额 - 退单金额 + 退还佣金 - 店铺促销费用 + 定金订单中的未退定金 + 下单时使用的平台红包 - 全部退款时应扣除的平台红包 - 分销佣金；
        $rs_row = array();

        //开启事务
        $Order_SettlementModel->sql->startTransactionDb();

        //店铺实物订单结算
        $flag = $Order_SettlementModel-> settleOrder($store_id);
        check_rs($flag,$rs_row);

        //店铺虚拟订单结算
        // $data1 = $Order_SettlementModel->settleVirtualOrder($store_id);
        // check_rs($data1['flag'],$rs_row);
        

        if (is_ok($rs_row) && $Order_SettlementModel->sql->commitDb())
        {
            //结算单等待确认提醒
            // $message = new MessageModel();
            // $message->sendMessage('Settlement sheet for confirmation',$val['user_id'], $val['user_name'], $data['os_id'], $shop_name = NULL, 1, 1, $end_time = $data['end_time'],$common_id=NULL,$goods_id=NULL,$des=NULL, $start_time = $data['start_time']);

            // $message->sendMessage('Settlement sheet for confirmation',$val['user_id'], $val['user_name'], $data1['os_id'], $shop_name = NULL, 1, 1, $end_time = $data1['end_time'],$common_id=NULL,$goods_id=NULL,$des=NULL, $start_time = $data1['start_time']);
        }
        else
        {
            $Order_SettlementModel->sql->rollBackDb();
        
            //记录系统错误日志。
            Zero_Log::log(sprintf('store_id : %s 结算出错', $store_id), 'crontab-cancel-order');
        }
    }
    
}


$flag = true;
return $flag;
