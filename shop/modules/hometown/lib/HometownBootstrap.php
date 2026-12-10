<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 家乡模块（hometown）入口：
 *   require_once ROOT_PATH . '/shop/modules/hometown/lib/HometownBootstrap.php';
 *   HometownBootstrap::load();
 *
 * 模块代码全部集中在 shop/modules/hometown；
 * 前台控制器 shop/controllers/Hometown/*Ctl.php、后台 shop_admin/controllers/Hometown/ManageCtl.php 只做参数解析与渲染。
 * 兼容 PHP 5.6 ～ 8.x：不用 ?? / 类型声明 / 箭头函数等 PHP7+ 语法。
 */
class HometownBootstrap
{
    public static function load()
    {
        static $done = false;
        if ($done)
        {
            return;
        }
        if (!ini_get('date.timezone'))
        {
            @date_default_timezone_set('Asia/Shanghai');
        }
        $base = ROOT_PATH . '/shop/modules/hometown';
        require_once $base . '/lib/HometownConstants.php';
        require_once $base . '/lib/HometownException.php';
        require_once $base . '/lib/HometownDb.php';
        require_once $base . '/lib/HometownCache.php';
        require_once $base . '/lib/HometownHtml.php';
        require_once $base . '/lib/HometownAuth.php';
        require_once $base . '/lib/HometownMember.php';
        require_once $base . '/lib/HometownGuard.php';
        require_once $base . '/lib/HometownNotify.php';
        require_once $base . '/services/HometownRegionService.php';
        require_once $base . '/services/HometownContentService.php';
        require_once $base . '/services/HometownPageService.php';
        require_once $base . '/services/HometownSearchService.php';
        require_once $base . '/services/HometownUserHomeService.php';
        require_once $base . '/services/HometownBoardService.php';
        require_once $base . '/services/HometownGuestService.php';
        require_once $base . '/services/HometownTopicService.php';
        require_once $base . '/services/HometownResidentService.php';
        require_once $base . '/services/HometownCivilService.php';
        require_once $base . '/services/HometownCivilExchangeService.php';
        require_once $base . '/services/HometownGoodsService.php';
        require_once $base . '/services/HometownInvestService.php';
        require_once $base . '/services/HometownConvenienceService.php';
        require_once $base . '/services/HometownBulkService.php';
        require_once $base . '/services/HometownCivilGoodsService.php';
        require_once $base . '/services/HometownDecorService.php';
        require_once $base . '/services/HometownOrderSourceService.php';
        require_once $base . '/services/HometownMobileAdminService.php';
        require_once $base . '/services/HometownAdminLogService.php';
        require_once $base . '/services/HometownAdminSchema.php';
        require_once $base . '/services/HometownAdminCrudService.php';
        $done = true;
    }

    /** config/hometown.json 合并 hometown.local.json（本机/生产私有，不入仓库） */
    public static function config()
    {
        static $cfg = null;
        if ($cfg !== null)
        {
            return $cfg;
        }
        $cfg = array();
        $dir = ROOT_PATH . '/shop/modules/hometown/config/';
        foreach (array('hometown.json', 'hometown.local.json') as $f)
        {
            if (is_file($dir . $f))
            {
                $parsed = json_decode(@file_get_contents($dir . $f), true);
                if (is_array($parsed))
                {
                    $cfg = array_merge($cfg, $parsed);
                }
            }
        }
        return $cfg;
    }

    public static function cfg($key, $default = null)
    {
        $c = self::config();
        return array_key_exists($key, $c) ? $c[$key] : $default;
    }

    public static function cfgInt($key, $default)
    {
        $v = intval(self::cfg($key, $default));
        return $v > 0 ? $v : intval($default);
    }
}
