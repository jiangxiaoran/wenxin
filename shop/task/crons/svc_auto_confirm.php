<?php
/**
 * 上门服务：超时自动确认完成
 * crontab 示例：*/5 * * * * /usr/bin/php56 /home/wwwroot/default/shop/task/crons/svc_auto_confirm.php
 * 或后台 Crontab 登记本文件名。
 */
chdir(dirname(__FILE__));

if (!defined('ROOT_PATH'))
{
    if (is_file('../../../shop/configs/config.ini.php'))
    {
        require_once '../../../shop/configs/config.ini.php';
    }
    else
    {
        die('请先运行 index.php 生成应用程序框架结构！');
    }
}

Zero_Log::log(__FILE__, 'crontab');

require_once ROOT_PATH . '/shop/modules/service/lib/ServiceBootstrap.php';
ServiceBootstrap::load();

$res = ServiceFulfillmentService::autoConfirmDue();
$n = is_array($res) && isset($res['count']) ? intval($res['count']) : 0;
Zero_Log::log('svc_auto_confirm done=' . $n . ' detail=' . json_encode($res), 'crontab');
echo 'svc_auto_confirm ok count=' . $n . PHP_EOL;
