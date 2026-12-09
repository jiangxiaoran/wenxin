<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

class ServiceBootstrap
{
    public static function load()
    {
        static $done = false;
        if ($done)
        {
            return;
        }
        $base = ROOT_PATH . '/shop/modules/service';
        require_once $base . '/lib/ServiceConstants.php';
        require_once $base . '/lib/ServiceException.php';
        require_once $base . '/lib/ServiceDb.php';
        require_once $base . '/services/ServiceCatalogService.php';
        require_once $base . '/services/ServiceOrderService.php';
        require_once $base . '/services/ServiceTechnicianService.php';
        require_once $base . '/services/ServiceDispatchService.php';
        require_once $base . '/services/ServiceFulfillmentService.php';
        require_once $base . '/services/ServicePaymentAdapter.php';
        require_once $base . '/services/ServiceLogService.php';
        require_once $base . '/services/ServiceQuoteService.php';
        require_once $base . '/services/ServiceWalletService.php';
        require_once $base . '/services/ServiceSettlementService.php';
        require_once $base . '/services/ServiceRefundService.php';
        require_once $base . '/services/ServiceWithdrawService.php';
        require_once $base . '/services/ServiceChannelRefund.php';
        require_once $base . '/services/ServiceNotifyService.php';
        $done = true;
    }

    public static function config()
    {
        static $json = null;
        if ($json !== null)
        {
            return $json;
        }
        $cfg = ROOT_PATH . '/shop/modules/service/config/mvp.json';
        $json = array();
        if (is_file($cfg))
        {
            $parsed = json_decode(@file_get_contents($cfg), true);
            if (is_array($parsed))
            {
                $json = $parsed;
            }
        }
        return $json;
    }

    /** MVP 本地/测站可开 mock 支付；生产默认关 */
    public static function mockPayEnabled()
    {
        $cfg = self::config();
        return !empty($cfg['mock_pay']);
    }

    public static function maxOrdersPerSlot()
    {
        $cfg = self::config();
        $n = isset($cfg['max_orders_per_slot']) ? intval($cfg['max_orders_per_slot']) : 20;
        return $n > 0 ? $n : 20;
    }

    /** 超时自动确认小时数；0=关闭 */
    public static function autoConfirmHours()
    {
        $cfg = self::config();
        return isset($cfg['auto_confirm_hours']) ? intval($cfg['auto_confirm_hours']) : 0;
    }

    /** 技师完工凭证上传上限（字节），默认 20MB */
    public static function proofUploadMaxBytes()
    {
        $cfg = self::config();
        $n = isset($cfg['proof_upload_max_bytes']) ? intval($cfg['proof_upload_max_bytes']) : 0;
        return $n > 0 ? $n : (20 * 1024 * 1024);
    }
}
