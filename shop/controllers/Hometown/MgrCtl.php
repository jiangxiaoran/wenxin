<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
require_once ROOT_PATH . '/shop/modules/hometown/lib/HometownCtlTrait.php';

/**
 * 家乡-村长手机管理端（只给 hx_admin_region 绑定了镇/村的会员）
 * index.php?ctl=Hometown_Mgr&met=entry|home|messages|message|appointments|topics|residents&typ=json
 * POST: act（entity,id,key,remark）、grant（region_id,user_ids,points,title）
 */
class Hometown_MgrCtl extends PlatformController
{
    use HometownCtlTrait;

    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        $this->hxBoot();
    }

    public function entry()
    {
        try
        {
            return $this->hxOk(HometownMobileAdminService::entry($this->hxUid()));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function home()
    {
        return $this->hxRun(function ($uid) {
            return HometownMobileAdminService::home($uid, i('region_id', 0));
        });
    }

    public function messages()
    {
        return $this->hxRun(function ($uid) {
            return HometownMobileAdminService::messages($uid, i('region_id', 0), s('tab', 'todo'), i('page', 1));
        });
    }

    public function message()
    {
        return $this->hxRun(function ($uid) {
            return HometownMobileAdminService::message($uid, i('id', 0));
        });
    }

    public function appointments()
    {
        return $this->hxRun(function ($uid) {
            return HometownMobileAdminService::appointments($uid, i('region_id', 0), s('tab', 'todo'), i('page', 1));
        });
    }

    public function topics()
    {
        return $this->hxRun(function ($uid) {
            return HometownMobileAdminService::topics($uid, i('region_id', 0), i('page', 1));
        });
    }

    public function residents()
    {
        return $this->hxRun(function ($uid) {
            return HometownMobileAdminService::residents($uid, i('region_id', 0), s('tab', 'pending'), i('page', 1));
        });
    }

    public function act()
    {
        try
        {
            $this->hxRequirePost();
            $uid = $this->hxRequireLogin();
            $this->hxRateLimit('mgr_act', 30);
            $msg = HometownMobileAdminService::act($uid, s('entity', ''), i('id', 0), s('key', ''), s('remark', ''));
            return $this->hxOk(array('msg' => $msg), $msg);
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    public function grant()
    {
        try
        {
            $this->hxRequirePost();
            $uid = $this->hxRequireLogin();
            $this->hxRateLimit('mgr_grant', 10);
            $ids = isset($_POST['user_ids']) && is_string($_POST['user_ids']) ? explode(',', $_POST['user_ids']) : array();
            $msg = HometownMobileAdminService::grant($uid, i('region_id', 0), $ids, i('points', 0), s('title', ''));
            return $this->hxOk(array('msg' => $msg), $msg);
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }

    private function hxRun($fn)
    {
        try
        {
            $uid = $this->hxRequireLogin();
            return $this->hxOk($fn($uid));
        }
        catch (Exception $e)
        {
            return $this->hxFail($e);
        }
    }
}
