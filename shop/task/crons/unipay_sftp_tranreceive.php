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

 $day = date("d");
  $canrunday = array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31);
  if(!in_array( $day, $canrunday)){
     return true ;
  }


  
// 执行划付任务的计划任务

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
if($plamptAccount["accounttype"] == "2" && $plamptAccount["offonsettle"] == "2" ){
$accounttype  = $plamptAccount["accounttype"] ;
}else{
    // 没有开启资管分账，就不执行这个功能
  return false ;
}




// 作用
// 1：sftp读取结果文件，并且保存在本地服务器上
// 2：更新记录状态结果
// Zero_Log::log(__FILE__, 'crontab');
//ini_set("display_errors", "On"); 
 //       error_reporting(E_ALL | E_STRICT);

$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];
$Unipay_RecordModel = new Unipay_RecordModel();
$Unipay_RecordModel -> sftpTranReceive();

$flag = true;
return $flag;