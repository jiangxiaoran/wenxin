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
// 门店结算单生成

Zero_Log::log(__FILE__, 'crontab');

$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];

fb($crontab_file);
//执行任务，


$Order_SettlementModel = Order_ChainSettlementModel::getInstance();

// 门店结算 门店有结算周期
// 根据门店的结算周期写




$Chain_BaseModel = Chain_BaseModel::getInstance();

$order_row = array();
$order_row["sc_settle_next_time"] = "ASC";
$where = [] ;
$where["sc_settle_circle:>"] = 0;
$chainlist = $Chain_BaseModel ->find($where);



//一个一个取消
foreach ($chainlist as  $k=>$v)
{
        $flag = false;
        //执行结算操作
        $rs_row = array();
        //开启事务
        $Order_SettlementModel->sql->startTransactionDb();
        //结算门店的订单信息
        $flag = $Order_SettlementModel->settleChainOrder($v);
        check_rs($flag,$rs_row);
        if(is_ok($rs_row) && $Order_SettlementModel->sql->commitDb())
        {

        }
        else
        {
            $Order_SettlementModel->sql->rollBackDb();
        }
    
}

$flag = true;
return $flag;
