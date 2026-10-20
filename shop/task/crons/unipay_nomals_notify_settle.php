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

//  通知银联商务清算完成的订单信息
//  银联支付自带的分账流程

// Zero_Log::log(__FILE__, 'crontab');


$Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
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
if($plamptAccount["accounttype"] == "1"){
$accounttype  = $plamptAccount["accounttype"] ;
}else{
    // 没有开启资管分账，就不执行这个功能
  return false ;
}




$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];

$Payment_UniPay = new Payment_UniPay();
$Payment_UniPay -> notifyUnipaySettle();


$flag = true;
return $flag;