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
//执行任务



//写对应的定时执行程序
/* @var $Order_ReturnModel Order_ReturnModel */
$Order_ReturnModel = Order_ReturnModel::getInstance();


// 自动确认审核及退款
$return_id_row = $Order_ReturnModel->getAutoRefundReturnId();
$data = array();
$data['return_state_id'] = StateCode::RETURN_PROCESS_RECEIPT_CONFIRMATION;

//一个一个取消
foreach ($return_id_row as $return_id)
{
    $flag = false;
    $Order_ReturnModel->sql->startTransactionDb();

    $return_ids = array($return_id);

    $flag = $Order_ReturnModel->autoDealReturn($return_id);

    if ($flag && $Order_ReturnModel->sql->commitDb())
    {
    }
    else
    {
        $Order_ReturnModel->sql->rollBackDb();

        //记录系统错误日志。
        Zero_Log::log(sprintf('return_id : %s 取消出错', $return_id), 'crontab-cancel-order');
    }
}



// 自动确认收款
$return_id_row = $Order_ReturnModel->getAutoFinishReturnId();
$data = array();
$data['return_state_id'] = StateCode::RETURN_PROCESS_FINISH;

//一个一个取消
foreach ($return_id_row as $return_id)
{
    $flag = false;

    $return_ids = array($return_id);
    $flag = $Order_ReturnModel->edit($return_id, array('return_state_id'=>StateCode::RETURN_PROCESS_FINISH));

    if ($flag)
    {
    }
    else
    {
        //记录系统错误日志。
        Zero_Log::log(sprintf('return_id : %s 取消出错', $return_id), 'crontab-cancel-order');
    }
}














$flag = true;
return $flag;