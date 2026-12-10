<?php
/**
 * 家乡每日任务（建议每天凌晨执行一次）：文明积分清零往年余额、年底提醒；会客厅超期未受理留言自动督办；文明积分兑换中断单核对、兑换订单取消退积分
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
$urged = HometownGuestService::urgeOverdue();
$repaired = HometownCivilExchangeService::repairPending();
$goods = HometownCivilGoodsService::syncOrders();
$attributed = HometownOrderSourceService::sync();
echo 'cleared=' . intval($res['cleared']) . ' reminded=' . intval($res['reminded']) . ' urged=' . intval($urged) . ' exchange_repaired=' . intval($repaired)
    . ' goods_repaired=' . intval($goods['repaired']) . ' goods_refunded=' . intval($goods['refunded']) . ' attributed=' . intval($attributed);
return true;
