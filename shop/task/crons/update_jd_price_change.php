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

//更新价格，京东价格与本地商品池的价格变动问题；

testmessage();

function testmessage()
{
    $Product_JingDongModel = Product_JingDongModel::getInstance();
    $datas = Product_JingDongModel::getInstance()->productMessagePrice();
    if(!empty($datas)){
        //更新价格到本地的京东商品池；price  Jdprice
        $res = $Product_JingDongModel->getPriceChange($datas);

        $Product_JingDongModel->delJdmessage($datas);

        //执行成功，将ID推动给jD,删除此消息；

        //15分钟执行一次；
    }
}



