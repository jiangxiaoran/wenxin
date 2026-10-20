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
testmessage();
//处理服务单消息
function testmessage()
{

    $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
    $header = JD::$REQUEST_HEADER;
    $token = $Jingdong_ConfigModel->getAccessToken();
    $returnUrl = JD::AfterSaleUrl('/getServiceListPage');//售后URL
    $q = [
        'jdOrderId' => 136167645997,
        'pageIndex' => 1,
        'pageSize' => 20,
    ];
    $params['param'] = json_encode($q, JSON_UNESCAPED_UNICODE);
    $params['token']=$token;
    $detailText = JD::curlMethodResponse($returnUrl, $params, $header, true);
    var_dump($detailText);
}


