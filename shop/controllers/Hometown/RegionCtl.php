<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
require_once ROOT_PATH . '/shop/modules/hometown/lib/HometownCtlTrait.php';

/**
 * 家乡-区域与我的家乡
 * index.php?ctl=Hometown_Region&met=tree|children|detail|myHome|setHome|follow&typ=json
 */
class Hometown_RegionCtl extends PlatformController
{
    use HometownCtlTrait;

    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        $this->hxBoot();
    }

    /** 区域选择器：县 → 镇街 → 村 */
    public function tree()
    {
        try
        {
            return $this->hxOk(array('items' => HometownRegionService::tree()));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    /** 下辖村庄（支持村名搜索） */
    public function children()
    {
        try
        {
            $parent = HometownRegionService::mustOnline(i('parent_id', 0));
            return $this->hxOk(array('items' => HometownRegionService::children($parent['id'], s('keyword', ''))));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function detail()
    {
        try
        {
            $row = HometownRegionService::mustOnline(i('region_id', 0));
            return $this->hxOk(array(
                'region'     => HometownRegionService::present($row),
                'breadcrumb' => HometownRegionService::breadcrumb($row),
            ));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    /** 地图模式：kind=VILLAGES 下辖村庄 / SCENE 本村风貌 */
    public function map()
    {
        try
        {
            return $this->hxOk(HometownRegionService::mapData(i('region_id', 0), s('kind', 'VILLAGES')));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    /** 我的家乡；未登录或未设置时返回默认区域，前端据此落到镇/村首页 */
    public function myHome()
    {
        try
        {
            $uid = $this->hxUid();
            $mine = $uid > 0 ? HometownUserHomeService::present(HometownUserHomeService::get($uid)) : array('home' => null, 'follows' => array());
            $def = HometownRegionService::defaultRegion();
            $mine['default'] = $def ? HometownRegionService::present($def) : null;
            $mine['logged_in'] = $uid > 0;
            return $this->hxOk($mine);
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function setHome()
    {
        try
        {
            $uid = $this->hxRequireLogin();
            $this->hxRateLimit('setHome', 20);
            return $this->hxOk(HometownUserHomeService::setHome($uid, i('region_id', 0), strtoupper(s('source', 'MANUAL'))));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function follow()
    {
        try
        {
            $uid = $this->hxRequireLogin();
            $this->hxRateLimit('follow', 30);
            return $this->hxOk(HometownUserHomeService::follow($uid, i('region_id', 0), i('on', 1) === 1));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }
}
