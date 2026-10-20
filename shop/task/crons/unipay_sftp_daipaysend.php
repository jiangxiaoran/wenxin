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
    

    //终止执行下面内容, 否则会执行两次
    // return ;
}

// 代付的功能

  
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
if($plamptAccount["accounttype"] == "2"  && $plamptAccount["offonsettle"] == "2"){
$accounttype  = $plamptAccount["accounttype"] ;
}else{
    // 没有开启资管分账，就不执行这个功能
  return false ;
}


// 作用：
// 1：生成报文文件
// 通过sftp 发送文件

// Zero_Log::log(__FILE__, 'crontab');

$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];


$Unipay_RecordModel = new Unipay_RecordModel();
$Unipay_RecordModel -> sftpRepaySend();


$flag = true;
return $flag;