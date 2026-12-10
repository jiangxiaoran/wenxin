<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
require_once ROOT_PATH . '/shop/modules/hometown/lib/HometownCtlTrait.php';

/**
 * 家乡-便民服务
 * index.php?ctl=Hometown_Convenience&met=page&region_id=&typ=json   频道页（头图、八宫格、便民公告、常用服务）
 */
class Hometown_ConvenienceCtl extends PlatformController
{
    use HometownCtlTrait;

    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        $this->hxBoot();
    }

    public function page()
    {
        try
        {
            return $this->hxOk(HometownConvenienceService::page(i('region_id', 0)));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }
}
