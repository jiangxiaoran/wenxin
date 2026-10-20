<?php
if (!defined('ROOT_PATH'))
{
    $base_path = dirname(dirname(dirname(dirname(__FILE__))));
    if (is_file($base_path.'/shop/configs/config.ini.php'))
    {
         require_once  $base_path.'/shop/configs/config.ini.php';
    }
    else
    {
        die('请先运行index.php,生成应用程序框架结构！');
    }
  
}

// 更新活动状态的计划任务信息
// 建议每分钟执行一次

Zero_Log::log(__FILE__, 'crontab');

$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];

fb($crontab_file);
//执行任务，

 $Store_ActivityBaseModel = new Store_ActivityBaseModel();
 $Store_ActivityBaseModel -> checkActivityStatus();

$flag = true;
return $flag;