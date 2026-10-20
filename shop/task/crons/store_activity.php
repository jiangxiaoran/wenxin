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
    // return ;
}
Zero_Log::log(__FILE__, 'Order_InstallmentPaymentModel');
$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];
fb($crontab_file);
//执行任务

$order_base_row = Order_BaseModel::getInstance()->find(['order_state_id'=>2020,'order_paytype:in'=>[2,3]]);
foreach($order_base_row as $k => $v)
{
    if($v['order_state_id']>=2020 && $v['order_state_id']<2040)
    {
        $row = Order_InstallmentPaymentModel::getInstance()->findOne(['order_id'=>$v['order_id']]);
        if($row['order_pay_state']==2010 && $row['order_waitpay_etime'] < date('Y-m-d H:i:s'))
        {
            Order_InstallmentPaymentModel::getInstance()->edit($row['id'],['order_pay_state'=>2070]);
            Order_BaseModel::getInstance()->edit($v['order_id'],['order_state_id'=>2070]);
            Order_InfoModel::getInstance()->edit($v['order_id'],['order_state_id'=>2070]);
        }
        else
        {
             $flag = Order_InstallmentPaymentModel::getInstance()->refund($v);
             if($flag){
                  Order_BaseModel::getInstance()->edit($v['order_id'],['order_state_id'=>2070]);
                  Order_InfoModel::getInstance()->edit($v['order_id'],['order_state_id'=>2070]);
             }
        }
    }
}
$flag = true;
return $flag;
