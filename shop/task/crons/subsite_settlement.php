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


Zero_Log::log(__FILE__, 'crontab');

$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];

fb($crontab_file);
//执行任务，


$Subsite_OrderSettlementModel = Subsite_OrderSettlementModel::getInstance();
$subsite_ids  = Subsite_BaseModel::getInstance()->findKey(array('subsite_enable'=>1));
$subsite_id_row = Subsite_ConfigModel::getInstance()->findKey(array('subsite_settle_next_time:<'=>time(),'subsite_id'=>$subsite_ids));


//一个一个取消
foreach ($subsite_id_row as $subsite_id)
{   

    $flag = false;
    
    //冗余判断计算
    $settle_circle  = Subsite_ConfigModel::getSettleCircle($subsite_id);
    $sc_settle_time = Subsite_ConfigModel::getSettleTime($subsite_id);
    
    //月结算
    if (30 == $settle_circle)
    {
        //$sc_settle_time
        $next_settle_time = strtotime("+1 month", $sc_settle_time);
    }
    else
    {
        $next_settle_time = strtotime("+{$settle_circle} days", $sc_settle_time);
    }
    
    //是否触发结算
    if ($next_settle_time < time())
    {   
       
      
        $rs_row = array();

        //开启事务
        $Subsite_OrderSettlementModel->sql->startTransactionDb();

        //店铺实物订单结算
        $flag = $Subsite_OrderSettlementModel->settleOrder($subsite_id); 
        check_rs($flag,$rs_row);

       
        if (is_ok($rs_row) && $Subsite_OrderSettlementModel->sql->commitDb())
        {
            
        }
        else
        {
            $Subsite_OrderSettlementModel->sql->rollBackDb();
        
            //记录系统错误日志。
            Zero_Log::log(sprintf('subsite_id : %s 结算出错', $subsite_id), 'crontab-cancel-order');
        }
    }
    
}


$flag = true;
return $flag;
