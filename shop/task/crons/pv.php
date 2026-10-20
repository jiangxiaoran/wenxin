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

$data=array();

$data['today_data_pv'] = Log_BaseModel::getInstance()->getDataPv(0);
$data['yestoday_data_pv'] = Log_BaseModel::getInstance()->getDataPv(1);
$data['all_data_pv'] = Log_BaseModel::getInstance()->getDataPv(-1);

$data['today_data_uv'] = Log_BaseModel::getInstance()->getDataUv(0);
$data['yestoday_data_uv'] = Log_BaseModel::getInstance()->getDataUv(1);
$data['all_data_uv'] = Log_BaseModel::getInstance()->getDataUv(-1);

$id=[1];
$user_pv=User_PvModel::getInstance()->getOne($id);
$data['all_data_pv']+=$user_pv['all_data_pv'];
$res= User_PvModel::getInstance()->edit($id,$data);
if(true)
{
    //更新成功，把一周之前的数据删除
    $zhou= date("Y-m-d H:i:s",strtotime("-7 day"));
    $where['ct:<=']=$zhou;
    $res= Log_BaseModel::getInstance()->getLists($where);
    $ids=array_column($res['items'],'id');
    if($ids)
    {
        $flag= Log_BaseModel::getInstance()->remove($ids);
    }


}




$flag = true;
return $flag;