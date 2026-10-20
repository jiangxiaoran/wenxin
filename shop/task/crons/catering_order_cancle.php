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


Zero_Log::log(__FILE__, 'crontab');

$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];

fb($crontab_file);
//执行云版本异步统计任务。

$order_rows = array();
$orderBaseModel = Catering_Order_BaseModel::getInstance();

//用户超过15分钟未付款 自动取消
$cond_row = array();
$cond_row['order_status']    = 1; //已付款
$cond_row['order_type']      = 2; //外卖订单
$cond_row['order_time:<']    = date('Y-m-d H:i:s',time() - 15 * 60 );
$order_data = $orderBaseModel->find( $cond_row );
if( $order_data ){
    $order_rows = array_merge($order_rows,$order_data);
}

//商家超过5分钟未接单 自动取消
$cond_row = array();
$cond_row['order_status']    = 2; //已付款,待接单
$cond_row['order_type']      = 2; //外卖订单
$cond_row['payment_time:<']    = date('Y-m-d H:i:s',time() - 5 * 60 );
$order_data = $orderBaseModel->find( $cond_row );
if( $order_data ){
    $order_rows = array_merge($order_rows,$order_data);
}

//骑手超过5分钟未接单 自动取消
$cond_row = array();
$cond_row['order_status']    = 3; //已付款
$cond_row['order_type']      = 2; //外卖订单
$cond_row['delivery_type']   = 1; //骑手配送
$cond_row['runner_state_id'] = 1; //骑手待接单
$cond_row['order_deal_time:<']    = date('Y-m-d H:i:s',time() - 5 * 60 );
$order_data = $orderBaseModel->find( $cond_row );
if( $order_data ){
    $order_rows = array_merge($order_rows,$order_data);
}

if( $order_rows ){
    $rs_row = array();
    //开启事务
    $orderBaseModel->sql->startTransactionDb();
    $order_id_row = array_column_unique($order_rows,'order_id');

    $flag = $orderBaseModel->edit($order_id_row,['order_status' => 6]);
    check_rs($flag,$rs_row);

    $refund_rows = array();
    foreach ($order_rows as $order_id => $order_base){
        if( $order_base['order_status'] > 1 ){
            $refund_rows[] = $order_base;
        }
    }

    if( $refund_rows ){
        $flag = $orderBaseModel->doRefund($refund_rows);
        check_rs($flag,$rs_row);
    }

    if (is_ok($rs_row) && $orderBaseModel->sql->commitDb())
    {

    }
    else
    {
        $orderBaseModel->sql->rollBackDb();

    }
}



$flag = true;
return $flag;