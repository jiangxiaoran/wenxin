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

$cond_row['freezen_state']    = 1; //已付款
$cond_row['freezen_amount:>'] = 0; //外卖订单
$cond_row['freezen_time:<']   = strtotime("-7 days");
$userBalance = User_BalanceModel::getInstance();
$balanceLists = $userBalance->find($cond_row);

if( $balanceLists ){
    $Payment_Allinpay = new Payment_Allinpay();
    foreach ($balanceLists as $balanceItem){
        $res = $Payment_Allinpay->unfreezeMoney( $balanceItem['user_id'],$balanceItem['freezen_amount'],$balanceItem['freezen_no'] );
        if($res['state']){
            $flag = $userBalance->unfreeze($balanceItem['id'],$balanceItem['freezen_amount']);
        }
    }
}


$flag = true;
return $flag;