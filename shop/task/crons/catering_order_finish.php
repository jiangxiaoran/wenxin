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

//送达60分钟用户未确认收货 自动确认收货
$cond_row = array();
$cond_row['order_status']    = 4; //已发货
$cond_row['order_type']      = 2; //外卖订单
$cond_row['runner_state_id'] = 5; //骑手已送达
$cond_row['delivered_time:<']    = date('Y-m-d H:i:s',time() - 60 * 60 );
$order_rows = $orderBaseModel->find( $cond_row );

if( $order_rows ){
    $rs_row = array();
    //开启事务
    $orderBaseModel->sql->startTransactionDb();
    $order_id_row = array_column_unique($order_rows,'order_id');

    $flag = $this->orderBaseModel->edit($order_id_row,array('order_status'=>5,'order_deal_time' => get_datetime()));
    check_rs($flag,$rs_row);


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