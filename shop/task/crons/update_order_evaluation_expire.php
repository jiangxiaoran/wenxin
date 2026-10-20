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
    return ;
}


Zero_Log::log(__FILE__, 'crontab');

$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];

fb($crontab_file);
// 执行任务



// 写对应的定时执行程序
/* @var $Order_BaseModel Order_BaseModel */
$Order_BaseModel = Order_BaseModel::getInstance();
/* @var $Order_InfoModel Order_InfoModel */
$Order_InfoModel = Order_InfoModel::getInstance();
/* @var $Order_ItemModel Order_ItemModel */
$Order_ItemModel = Order_ItemModel::getInstance();

$expire_order_id_row = $Order_BaseModel->getExpireEvaOrderId();

// 将未评价订单设置为评价失效订单
$flag = $Order_InfoModel->edit($expire_order_id_row, array('order_buyer_evaluation_status' => StateCode::ORDER_EVALUATION_TIMEOUT));
if (!$expire_order_id_row || $flag)
{

}
else
{
    //记录系统错误日志。
    Zero_Log::log(sprintf('未评价订单设置为评价失效'), 'crontab-finish-order');
}

$expire_order_item_id_row = $Order_BaseModel->getExpireEvaOrderItemId();

// 未评价订单的ITEM设置为评价失效
$flag = $Order_ItemModel->editCond(array('order_id' => $expire_order_item_id_row), array('order_item_evaluation_status' => StateCode::ORDER_ITEM_EVALUATION_TIMEOUT));

if (!$expire_order_id_row || $flag)
{

}
else
{
    //记录系统错误日志。
    Zero_Log::log(sprintf('未评价订单的ITEM设置为评价失效'), 'crontab-finish-order');
}




$flag = true;
return $flag;