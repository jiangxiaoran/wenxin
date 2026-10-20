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

//ini_set("display_errors", "On"); 
// error_reporting(E_ALL | E_STRICT);
// 更新会员等级
// 先查询会员数据信息
// 根据经验值更新会员等级信息

$Base_UserLevelModel = Base_UserLevelModel::getInstance();
$where = [] ;
$where["user_id:>"] =0;
$order = [] ;
$order["leveluptime"] = "ASC" ;
$User_InfoModel = User_InfoModel::getInstance();
$userList = $User_InfoModel ->find($where,$order);
foreach($userList as $k=>$v){
    $user_id = $v['user_id'];
    $info_data = array('leveluptime'=>time());
    $flag = $User_InfoModel->edit($user_id, $info_data);
    $user_exp_total = $v['user_exp_total'];
    if($user_exp_total){
    }else{
        $user_exp_total = 0 ;
    }
    $where = [] ;
    $where["user_level_exp:<"] =  $user_exp_total ;
    $order = [] ;
    $order["user_level_exp"] = "DESC" ;
    $level_row = $Base_UserLevelModel->findOne( $where,$order);
    if($level_row){
    }else{
        continue ;
    }
    $info_data =[] ;
    $info_data["user_level_id"] = $level_row['user_level_id'] ;
    $flag = $User_InfoModel->edit($user_id, $info_data);
}





$flag = true;
return $flag;