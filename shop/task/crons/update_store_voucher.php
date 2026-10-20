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
//查出所有activity

$User_VoucherModel = User_VoucherModel::getInstance();
$expire_condition = array(
    'voucher_state_id' => StateCode::VOUCHER_STATE_UNUSED,
    'voucher_end_date:<' => get_datetime(time() + 60 * 60 * 24),
);
$expire_voucher_rows = $User_VoucherModel->find($expire_condition);



foreach ($expire_voucher_rows as $voucher_id=>$voucher_row) {
    $flag = true;



    // 优惠券即将到期提醒
    $message_id = 'imminent-expiration-reminder';
    $args = array(
        'endtime' => $voucher_row['voucher_end_date'],
    );
    Message_TemplateModel::getInstance()->sendNoticeMsg($voucher_row['user_id'], 0, $message_id, $args);


    if ($flag)
    {

    }
    else
    {
        //记录系统错误日志。
        Zero_Log::log(sprintf('voucher_id : %s 优惠券到期提醒', $voucher_id), 'crontab-finish-order');
    }
}

















$flag = true;
return $flag;