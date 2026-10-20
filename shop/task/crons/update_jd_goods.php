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
//执行任务



//写对应的定时执行程序

//获取为0的sku_id；
$JdModel = Product_JingDongModel::getInstance();

$jdconf['price']=0;
$jdconf['platform_state']=1001;

//获取总共有多少条记录
$sql = "select count(sku_id) as counts from shop_product_jingdong where price=0 and platform_state=1001";

$numbers = $JdModel->getRows($sql);
$numbers = (int)$numbers['counts'];

$order_row = array();
$result = $JdModel->find($jdconf, $order_row, $page = 1,$numbers);
$sku_ids = array_column($result,'sku_id');

$Product_JingDongModel = Product_JingDongModel::getInstance();

$data = $Product_JingDongModel->getPrice($sku_ids);

echo 1111;
$flag = true;
return $flag;

