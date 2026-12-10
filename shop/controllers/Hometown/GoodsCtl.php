<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
require_once ROOT_PATH . '/shop/modules/hometown/lib/HometownCtlTrait.php';

/**
 * 家乡-好物直达（商城商品频道视图，点「直达」跳商城商品详情下单）
 * index.php?ctl=Hometown_Goods&met=page&region_id=&typ=json                          分类 Tab + 头图
 * index.php?ctl=Hometown_Goods&met=lists&channel_id=&region_id=&keyword=&page=&typ=json  商品列表（本镇村商品优先）
 * index.php?ctl=Hometown_Goods&met=track&product_id=&entry=GOODS|BULK|SEARCH&region_id=&share_uid=&typ=json  从家乡进入商品详情（订单归因；未登录不记）
 */
class Hometown_GoodsCtl extends PlatformController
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
            return $this->hxOk(HometownGoodsService::page(i('region_id', 0)));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function lists()
    {
        try
        {
            $this->hxRateLimit('goods', 120);
            return $this->hxOk(HometownGoodsService::lists(i('channel_id', 0), i('region_id', 0), s('keyword', ''), i('page', 1), $this->hxUid()));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function track()
    {
        try
        {
            $uid = $this->hxUid();
            if ($uid > 0)
            {
                $this->hxRateLimit('goods_track', 120);
                HometownOrderSourceService::track($uid, i('product_id', 0), s('entry', ''), i('region_id', 0), i('share_uid', 0));
            }
            return $this->hxOk(array());
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }
}
