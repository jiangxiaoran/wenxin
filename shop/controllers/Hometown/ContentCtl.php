<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
require_once ROOT_PATH . '/shop/modules/hometown/lib/HometownCtlTrait.php';

/**
 * 家乡-内容列表/详情（由来、沿革、名人、古迹、非遗、村志、大事记、风貌…）
 * index.php?ctl=Hometown_Content&met=lists&region_id=&column=CELEBRITY&page=&rows=&typ=json
 * index.php?ctl=Hometown_Content&met=detail&id=&typ=json
 */
class Hometown_ContentCtl extends PlatformController
{
    use HometownCtlTrait;

    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        $this->hxBoot();
    }

    public function lists()
    {
        try
        {
            $region = HometownRegionService::mustOnline(i('region_id', 0));
            $code = strtoupper(trim(s('column', '')));
            if (!preg_match('/^[A-Z][A-Z0-9_]{1,31}$/', $code))
            {
                throw new HometownException('栏目参数错误', 'BAD_COLUMN');
            }
            $res = HometownContentService::listByColumn($region['id'], $code, array(
                'sub_tab'    => trim(s('sub_tab', '')),
                'page'       => i('page', 1),
                'rows'       => i('rows', 20),
                'with_items' => i('with_items', 0) === 1,
                'with_parent' => i('with_parent', 0) === 1,
            ));
            $res['region'] = HometownRegionService::present($region);
            $res['breadcrumb'] = HometownRegionService::breadcrumb($region);
            $res['banners'] = HometownPageService::bannersAt($region['id'], $code, 3);
            return $this->hxOk($res);
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    /** 三务公开首页：index.php?ctl=Hometown_Content&met=affairs&region_id=&typ=json */
    public function affairs()
    {
        try
        {
            return $this->hxOk(HometownContentService::affairs(i('region_id', 0)));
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
            return $this->hxOk(HometownContentService::detail(i('id', 0)));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }
}
