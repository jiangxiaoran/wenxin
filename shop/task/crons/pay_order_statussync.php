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

// 支付订单同步状态
// 对接接口查询处理   支付宝接口 ，微信接口
//执行任务，
$PaySync = new PaySync();
$PaySync ->syncorderbatch();
$flag = true;
return $flag;
