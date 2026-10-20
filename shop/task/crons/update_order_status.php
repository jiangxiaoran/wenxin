<?php
chdir(dirname(__FILE__));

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


Zero_Log::log(__FILE__, 'crontab');

$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];

fb($crontab_file);
//执行任务，


   $Order_BaseModel = Order_BaseModel::getInstance();
   $kk = 0 ;
//1. 更新未付款订单，取消超时订单
    $order_id_row = Order_BaseModel::getAutoCancelOrderId();
    $data = array();
    $data['order_state_id'] = StateCode::ORDER_STATE_CANCEL;
    
    //一个一个取消
    foreach ($order_id_row as $order_id)
    {
        
        if($kk > 10){
          break ;
        }
        
        $flag = false;
        $Order_BaseModel->sql->startTransactionDb();

        $order_ids = array($order_id);
        $flag = $Order_BaseModel->cancel($order_ids);
        
        if ($flag && $Order_BaseModel->sql->commitDb())
        {
        }
        else
        {
            $Order_BaseModel->sql->rollBackDb();
            
            //记录系统错误日志。
            Zero_Log::log(sprintf('order_id : %s 取消出错', $order_id), 'crontab-cancel-order');
        }


        $kk = $kk + 1 ;
    }
 


//print_r($order_id_row);
//2. 更新为确认收货

    $kb = 0 ;
    $order_id_row = Order_BaseModel::getAutoFinishOrderId();

    $data = array();
    $data['order_state_id'] = StateCode::ORDER_STATE_FINISH;
    
    //一个一个取消
    foreach ($order_id_row as $order_id)
    {
        
        if($kb > 10){
               break ;
        }
        $flag = false;
        $Order_BaseModel->sql->startTransactionDb();
        
        $order_ids = array($order_id);

        $flag = $Order_BaseModel->receive($order_ids);

        
        if ($flag && $Order_BaseModel->sql->commitDb())
        {
        }
        else
        {
            $Order_BaseModel->sql->rollBackDb();
            
            //记录系统错误日志。
            Zero_Log::log(sprintf('order_id : %s 确认出错', $order_id), 'crontab-finish-order');
        }

         $kb = $kb + 1 ;
    }
    
    // usleep(10000);



$flag = true;
return $flag;