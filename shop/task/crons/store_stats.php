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

// 店铺统计功能
Zero_Log::log(__FILE__, 'crontab');

$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];

$model = new Store_BaseModel();
$model -> storeStatics();


$flag = true;
return $flag;
