<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
require_once ROOT_PATH . '/shop/modules/hometown/lib/HometownCtlTrait.php';

/**
 * 家乡-书记会客厅：留言 / 意见信箱 / 监督举报
 * index.php?ctl=Hometown_Message&met=hall&region_id=&typ=json          会客厅首页（干部名片、办理数据、公示前 3 条）
 * index.php?ctl=Hometown_Message&met=publicList&region_id=&page=&typ=json 留言办理公示
 * index.php?ctl=Hometown_Message&met=create&typ=json   POST              提交（须登录且绑定手机号）
 * index.php?ctl=Hometown_Message&met=myList&page=&typ=json               我的留言
 * index.php?ctl=Hometown_Message&met=detail&id=&typ=json                 详情（本人或已公示）
 * index.php?ctl=Hometown_Message&met=rate&typ=json     POST id, rating   办结后评价
 */
class Hometown_MessageCtl extends PlatformController
{
    use HometownCtlTrait;

    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        $this->hxBoot();
    }

    public function hall()
    {
        try
        {
            return $this->hxOk(HometownGuestService::hall(i('region_id', 0)));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function publicList()
    {
        try
        {
            HometownRegionService::mustOnline(i('region_id', 0));
            return $this->hxOk(HometownGuestService::publicList(i('region_id', 0), i('page', 1), i('rows', 20)));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function create()
    {
        try
        {
            $this->hxRequirePost();
            $uid = $this->hxRequireLogin();
            $this->hxRateLimit('msg', 5);
            $in = array();
            foreach (array('region_id', 'channel', 'category', 'title', 'content', 'images', 'contact_mobile', 'is_anonymous', 'is_public') as $k)
            {
                if (isset($_POST[$k]))
                {
                    $in[$k] = is_array($_POST[$k]) ? $_POST[$k] : strval($_POST[$k]);
                }
            }
            return $this->hxOk(HometownGuestService::create($uid, $in), '提交成功');
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function myList()
    {
        try
        {
            return $this->hxOk(HometownGuestService::myList($this->hxRequireLogin(), i('page', 1), i('rows', 20)));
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
            return $this->hxOk(HometownGuestService::detail($this->hxUid(), i('id', 0)));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function rate()
    {
        try
        {
            $this->hxRequirePost();
            $uid = $this->hxRequireLogin();
            $rating = isset($_POST['rating']) ? strtoupper(strval($_POST['rating'])) : '';
            $note = isset($_POST['note']) ? strval($_POST['note']) : '';
            HometownGuestService::rate($uid, i('id', 0), $rating, $note);
            return $this->hxOk(array(), '感谢您的评价');
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }
}
