<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
require_once ROOT_PATH . '/shop/modules/hometown/lib/HometownCtlTrait.php';

/**
 * 家乡-排行榜与评选
 * index.php?ctl=Hometown_Board&met=lists&region_id=&category=&typ=json      区域榜单（带前三）
 * index.php?ctl=Hometown_Board&met=detail&board_id=&typ=json                 榜单详情 + 本人今日剩余票数
 * index.php?ctl=Hometown_Board&met=candidate&id=&typ=json                    候选人事迹
 * index.php?ctl=Hometown_Board&met=vote&typ=json  POST candidate_id, device_id 投票（须登录且绑定手机号）
 */
class Hometown_BoardCtl extends PlatformController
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
            $category = strtoupper(trim(s('category', '')));
            return $this->hxOk(HometownBoardService::lists(i('region_id', 0), $category));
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
            return $this->hxOk(HometownBoardService::detail(i('board_id', 0), $this->hxUid()));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function candidate()
    {
        try
        {
            return $this->hxOk(HometownBoardService::candidate(i('id', 0)));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function vote()
    {
        try
        {
            if (strtoupper(isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET') !== 'POST')
            {
                throw new HometownException('请求方式错误', 'METHOD_NOT_ALLOWED', 405);
            }
            $uid = $this->hxRequireLogin();
            $this->hxRateLimit('vote', 20);
            $res = HometownBoardService::vote($uid, i('candidate_id', 0), array(
                'ip'        => HometownAdminLogService::clientIp(),
                'device_id' => s('device_id', ''),
                'openid'    => s('openid', ''),
            ));
            return $this->hxOk($res, '投票成功');
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }
}
