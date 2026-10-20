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
	return ;
}


Zero_Log::log(__FILE__, 'crontab');

$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];

fb($crontab_file);
//执行任务，


$Store_BaseModel = Store_BaseModel::getInstance();


//1. 更新过期店铺
$where = array('store_is_open'=>1);
$where['store_end_time:<'] = time();
$store_id_row = $Store_BaseModel->findKey($where);


$data = array();
$data['store_is_open'] = 0;

//一个一个取消
foreach ($store_id_row as $store_id)
{
    $flag = false;
    $Store_BaseModel->sql->startTransactionDb();

    $flag = $Store_BaseModel->editStore($store_id, $data);

    if ($flag && $Store_BaseModel->sql->commitDb())
    {
    }
    else
    {
        $Store_BaseModel->sql->rollBackDb();
        
        //记录系统错误日志。
        Zero_Log::log(sprintf('store_id : %s 关闭出错', $store_id), 'crontab-cancel-order');
    }
}


$flag = true;
return $flag;