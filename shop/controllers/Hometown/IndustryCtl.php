<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
require_once ROOT_PATH . '/shop/modules/hometown/lib/HometownCtlTrait.php';

/**
 * 家乡-本村产业（主要产业、产量数据、大宗产品、头部企业）
 * index.php?ctl=Hometown_Industry&met=page&region_id=&typ=json
 */
class Hometown_IndustryCtl extends PlatformController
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
            return $this->hxOk(HometownBulkService::industry(i('region_id', 0)));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }
}
