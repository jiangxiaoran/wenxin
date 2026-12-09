<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
require_once ROOT_PATH . '/shop/modules/hometown/lib/HometownCtlTrait.php';

/**
 * 家乡-镇街/村首页（整页区块 + 首屏数据）
 * index.php?ctl=Hometown_Page&met=region&region_id=&typ=json
 */
class Hometown_PageCtl extends PlatformController
{
    use HometownCtlTrait;

    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        $this->hxBoot();
    }

    /** 按区域层级自动返回镇街或村首页；region_id 缺省时取默认区域 */
    public function region()
    {
        try
        {
            $rid = i('region_id', 0);
            if ($rid <= 0)
            {
                $def = HometownRegionService::defaultRegion();
                if (!$def)
                {
                    throw new HometownException('家乡频道暂未开通地区', 'NO_REGION', 404);
                }
                $rid = intval($def['id']);
            }
            return $this->hxOk(HometownPageService::build($rid));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function town()
    {
        return $this->region();
    }

    public function village()
    {
        return $this->region();
    }
}
