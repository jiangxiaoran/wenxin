<?php
/**
 * 家乡-文明积分每日任务：清零往年余额、年底提醒（建议每天凌晨执行一次）
 * 10 1 * * * curl -L 域名/shop/task/crons/hometown_civil.php
 */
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
}
require_once ROOT_PATH . '/shop/modules/hometown/lib/HometownBootstrap.php';
HometownBootstrap::load();
$res = HometownCivilService::cronDaily();
echo 'cleared=' . intval($res['cleared']) . ' reminded=' . intval($res['reminded']);
return true;
