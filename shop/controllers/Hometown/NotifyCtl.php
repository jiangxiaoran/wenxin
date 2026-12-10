<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
require_once ROOT_PATH . '/shop/modules/hometown/lib/HometownCtlTrait.php';

/**
 * 家乡-小程序订阅消息
 * index.php?ctl=Hometown_Notify&met=templates&typ=json   已配置的模板（场景 => 模板ID），前端点按钮时据此弹授权
 * index.php?ctl=Hometown_Notify&met=subscribe&typ=json   POST code（wx.login）, accepted（用户允许的模板ID，逗号分隔）
 */
class Hometown_NotifyCtl extends PlatformController
{
    use HometownCtlTrait;

    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        $this->hxBoot();
    }

    public function templates()
    {
        try
        {
            return $this->hxOk(array('templates' => (object) HometownNotify::templates()));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function subscribe()
    {
        try
        {
            $this->hxRequirePost();
            $uid = $this->hxRequireLogin();
            $this->hxRateLimit('wxsub', 30);
            $accepted = isset($_POST['accepted']) && is_string($_POST['accepted']) ? explode(',', $_POST['accepted']) : array();
            $n = HometownNotify::register($uid, s('code', ''), array_slice(array_map('trim', $accepted), 0, 5));
            return $this->hxOk(array('count' => $n), '已开启提醒');
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }
}
