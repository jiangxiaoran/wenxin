<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
require_once ROOT_PATH . '/shop/modules/hometown/lib/HometownCtlTrait.php';

/**
 * 家乡-乡风文明 / 文明积分
 * index.php?ctl=Hometown_Civil&met=page&region_id=&typ=json        乡风文明页（文明评选、文明实践、我的积分动态）
 * index.php?ctl=Hometown_Civil&met=mine&region_id=&typ=json        我的文明积分（余额、排名、规则、流水第一页）
 * index.php?ctl=Hometown_Civil&met=logs&region_id=&page=&typ=json  我的积分流水分页
 * index.php?ctl=Hometown_Civil&met=goods&region_id=&typ=json       兑换本村好物（商品、余额、收货地址、记录）
 * index.php?ctl=Hometown_Civil&met=goodsExchange&typ=json          POST goods_id, quantity, address_id, req_id
 */
class Hometown_CivilCtl extends PlatformController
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
            return $this->hxOk(HometownCivilService::page(i('region_id', 0), $this->hxUid()));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function mine()
    {
        try
        {
            return $this->hxOk(HometownCivilService::mine($this->hxRequireLogin(), i('region_id', 0)));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function logs()
    {
        try
        {
            return $this->hxOk(HometownCivilService::logs($this->hxRequireLogin(), i('region_id', 0), i('page', 1), 20));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    /** 兑换商城积分：页面信息 */
    public function exchangeInfo()
    {
        try
        {
            return $this->hxOk(HometownCivilExchangeService::info($this->hxRequireLogin(), i('region_id', 0)));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    /** 兑换商城积分：POST region_id, points, req_id */
    public function exchange()
    {
        try
        {
            $this->hxRequirePost();
            $uid = $this->hxRequireLogin();
            $this->hxRateLimit('civil_ex', 10);
            $r = HometownCivilExchangeService::exchange($uid, i('region_id', 0), i('points', 0), s('req_id', ''));
            return $this->hxOk($r, $r['status'] === 'SUCCESS' ? '兑换成功' : $r['status_name']);
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    /** 兑换本村好物：商品、余额、收货地址、兑换记录 */
    public function goods()
    {
        try
        {
            return $this->hxOk(HometownCivilGoodsService::page($this->hxRequireLogin(), i('region_id', 0)));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    /** 兑换商品：POST goods_id, quantity, address_id, req_id */
    public function goodsExchange()
    {
        try
        {
            $this->hxRequirePost();
            $uid = $this->hxRequireLogin();
            $this->hxRateLimit('civil_exg', 6);
            $r = HometownCivilGoodsService::exchange($uid, i('goods_id', 0), i('quantity', 1), i('address_id', 0), s('req_id', ''));
            return $this->hxOk($r, $r['status'] === 'SUCCESS' ? '兑换成功' : $r['status_name']);
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }
}
