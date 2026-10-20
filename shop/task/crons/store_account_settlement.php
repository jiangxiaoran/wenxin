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
    

    //终止执行下面内容, 否则会执行两次
    //return ;
}
// 冻结金额转成余额的功能
//ini_set("display_errors", "On");
//error_reporting(E_ALL | E_STRICT);
Zero_Log::log(__FILE__, 'crontab');

$file_name_row = pathinfo(__FILE__);
$crontab_file = $file_name_row['basename'];

// 次计划任务作用
// 兼容过度老版本的shop，冻结资金转余额
// 订单完成以后按照结算周期计算。默认是 7天
// 此处和 结算单管理是互斥的。不能要同是开始。
// 结算周期到了，直接冻结资金自动到余额中去。

$Order_SettlementModel = Order_SettlementModel::getInstance();

//1. 店铺结算 - order_is_settlemented， 根据店铺逐一结算
//读取店铺， 逐一计算结算周期
//$store_id_row = $Store_BaseModel->findKey();

$order_row = array();
$order_row["sc_settle_next_time"] = "ASC";
$where = array();
$where["sc_settle_circle:>"] = 0;
$store_id_row = Store_ConfigModel::getInstance()->findKey($where,$order_row);

//一个一个取消
foreach ($store_id_row as $store_id)
{
        $flag = false;
        //1. 店铺待结算订单
        //平台应付金额 = 订单金额(含运费) - 佣金金额 - 退单金额 + 退还佣金 - 店铺促销费用 + 定金订单中的未退定金 + 下单时使用的平台红包 - 全部退款时应扣除的平台红包 - 分销佣金；
        //店铺实物订单结算
        $flag = $Order_SettlementModel->settleNomalOrder($store_id);
        if($flag){
        }else{
            //记录系统错误日志。
            Zero_Log::log(sprintf('store_id : %s 结算出错', $store_id), 'crontab-settountle');
        }
}
$flag = true;
return $flag;


