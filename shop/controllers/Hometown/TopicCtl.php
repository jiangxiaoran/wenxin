<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
require_once ROOT_PATH . '/shop/modules/hometown/lib/HometownCtlTrait.php';

/**
 * 家乡-议事协商（投票只作民意参考）
 * index.php?ctl=Hometown_Topic&met=home&region_id=&typ=json        首页（当前议题 + 列表）
 * index.php?ctl=Hometown_Topic&met=detail&id=&typ=json             详情（票数、我的票、意见、执行进度）
 * index.php?ctl=Hometown_Topic&met=comments&id=&page=&typ=json     协商意见分页
 * index.php?ctl=Hometown_Topic&met=comment&typ=json   POST id, content
 * index.php?ctl=Hometown_Topic&met=vote&typ=json      POST id, option=YES|NO|ABSTAIN（截止前可改票）
 * index.php?ctl=Hometown_Topic&met=propose&typ=json   POST region_id, title, content, images
 * index.php?ctl=Hometown_Topic&met=mine&typ=json                     我的提议
 */
class Hometown_TopicCtl extends PlatformController
{
    use HometownCtlTrait;

    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        $this->hxBoot();
    }

    public function home()
    {
        try
        {
            return $this->hxOk(HometownTopicService::home(i('region_id', 0), $this->hxUid()));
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
            return $this->hxOk(HometownTopicService::detail(i('id', 0), $this->hxUid()));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function comments()
    {
        try
        {
            return $this->hxOk(HometownTopicService::comments(i('id', 0), i('page', 1), i('rows', 20)));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function comment()
    {
        try
        {
            $this->hxRequirePost();
            $uid = $this->hxRequireLogin();
            $this->hxRateLimit('tcmt', 10);
            return $this->hxOk(HometownTopicService::comment($uid, i('id', 0), isset($_POST['content']) && is_string($_POST['content']) ? $_POST['content'] : ''), '发表成功');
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
            $this->hxRequirePost();
            $uid = $this->hxRequireLogin();
            $this->hxRateLimit('tvote', 20);
            $res = HometownTopicService::vote($uid, i('id', 0), s('option', ''), array(
                'ip'        => HometownAdminLogService::clientIp(),
                'device_id' => s('device_id', ''),
            ));
            return $this->hxOk($res, $res['changed'] ? '已改票' : '投票成功');
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function propose()
    {
        try
        {
            $this->hxRequirePost();
            $uid = $this->hxRequireLogin();
            $this->hxRateLimit('tprop', 5);
            $in = array();
            foreach (array('region_id', 'title', 'content', 'images') as $k)
            {
                $in[$k] = isset($_POST[$k]) && is_string($_POST[$k]) ? $_POST[$k] : '';
            }
            return $this->hxOk(HometownTopicService::propose($uid, $in), '提交成功，村委审核后发布');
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
            return $this->hxOk(HometownTopicService::myProposals($this->hxRequireLogin()));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }
}
