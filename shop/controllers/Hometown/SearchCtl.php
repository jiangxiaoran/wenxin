<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
require_once ROOT_PATH . '/shop/modules/hometown/lib/HometownCtlTrait.php';

/**
 * 家乡-全局搜索
 * index.php?ctl=Hometown_Search&met=all&kw=&type=all|town|village|service|goods|content&region_id=&page=&typ=json
 */
class Hometown_SearchCtl extends PlatformController
{
    use HometownCtlTrait;

    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        $this->hxBoot();
    }

    public function all()
    {
        try
        {
            $this->hxRateLimit('search', HometownBootstrap::cfgInt('search_rate_per_minute', 60));
            // 关键词取原文（s() 会做 HTML 转义导致 & 等字符搜不到），服务内去标签 + SQL 转义
            $kw = isset($_REQUEST['kw']) && is_string($_REQUEST['kw']) ? $_REQUEST['kw'] : '';
            return $this->hxOk(HometownSearchService::search($kw, s('type', 'all'), i('region_id', 0), i('page', 1)));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }
}
