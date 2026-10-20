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

updateJdpicToStore();

//更新京东图片到店铺



function updateJdpicToStore()
{


    //获取状态为允许导入的京东商品
    $jdcnf['automatic_import']=1;

    $Product_JingDongModel = Product_JingDongModel::getInstance();
    $Product_BaseModel     = Product_BaseModel::getInstance();

    //获取总共有多少条记录---------------------start
    $sql = "select count(sku_id) as counts from shop_product_jingdong where is_up_pic=0";



    $numbers = $Product_JingDongModel->getRows($sql);
    $numbers = (int)$numbers['counts'];

    /*分页*/
    $pageSize = 5000;
    $pageNum = ceil($numbers/$pageSize);
    $pageVal = 1;
    $page = ($pageVal-1)*$pageSize;
    /*分页end*/

    $sku_sql = "select sku_id from shop_product_jingdong where is_up_pic=0 limit {$page},{$pageSize}";//获取所有的sku_id;

    $jd_sku = $Product_JingDongModel->getAll($sku_sql);




    $order_row = array();
    //获取总共有多少条记录---------------end
    register_shutdown_function('loop_jd_datas_all_label',$jd_sku);
    echo 'before' . PHP_EOL;
    exit();
    //loop_jd_datas_all($jd_sku);
     echo "ok";

}





//循环执行函数2，导入商品到店铺并增加分类
function loop_jd_datas_all($sku_ids)
{

    $Product_JingDongModel = Product_JingDongModel::getInstance();
    set_time_limit(5);
    ob_end_clean();
    ob_implicit_flush();
    header('X-Accel-Buffering: no');
    $ids_box = array();
    foreach ($sku_ids as $key=>$suk_id){

        $state = $Product_JingDongModel->up_jd_price($suk_id);
        echo "<br>";
        echo "正在执行第{$key}条";
        //等待10s继续执行
        sleep(5);
        ob_flush();
        flush();

    }
    return true;
}


//循环执行函数2，导入商品到店铺并增加分类
function loop_jd_datas_all_label($sku_ids)
{

    $Product_JingDongModel = Product_JingDongModel::getInstance();
    set_time_limit(5);
    ob_end_clean();
    ob_implicit_flush();
    header('X-Accel-Buffering: no');
    $ids_box = array();
    foreach ($sku_ids as $key=>$suk_id){

        $state = $Product_JingDongModel->up_jd_price_label($suk_id);
        echo "<br>";
        echo "正在执行第{$key}条";
        //等待10s继续执行
        sleep(5);
        ob_flush();
        flush();

    }
    return true;
}


echo 1111;
$flag = true;
return $flag;

