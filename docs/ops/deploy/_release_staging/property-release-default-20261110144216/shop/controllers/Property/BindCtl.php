<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 小程序/前台：物业按需绑定（登录后调用）
 * ctl=Property_Bind&met=bindAfterEntry|bindWithCommId&typ=json
 */
class Property_BindCtl extends UserCenterController
{
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        Zero_Perm::checkLogin(true);
        $this->loadLibs();
    }

    private function loadLibs()
    {
        $base = ROOT_PATH . '/shop/modules/property';
        require_once $base . '/lib/PropertyOpenApiConstants.php';
        require_once $base . '/lib/PropertyDb.php';
        require_once $base . '/services/PropertyMemberService.php';
        require_once $base . '/services/PropertyBindOutboundClient.php';
        require_once $base . '/services/PropertyBindService.php';
    }

    /**
     * 登录后按入口参数绑定
     * 入参：channel_id 或 channel_code；可选 comm_id / commId
     */
    public function bindAfterEntry()
    {
        $userId = intval(Zero_Perm::getUserId());
        $mobile = $this->resolveLoginMobile($userId);
        if ($mobile === '')
        {
            return $this->render('default', array(), __('无法获取登录手机号'), 250);
        }

        $channelId = i('channel_id', 0);
        $channelCode = s('channel_code', '');
        $commId = s('comm_id', s('commId', ''));
        $commIdVal = ($commId !== '' && intval($commId) > 0) ? intval($commId) : null;

        try
        {
            $result = PropertyBindService::bindAfterEntry($userId, $mobile, $channelId, $channelCode, $commIdVal);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }

        $httpBiz = 200;
        if ($result['status'] === 'FAILED')
        {
            $httpBiz = 250;
        }
        elseif ($result['status'] === 'SKIPPED')
        {
            $httpBiz = 200;
        }
        elseif ($result['status'] === 'NEED_COMMUNITY')
        {
            $httpBiz = 200;
        }

        return $this->render('default', $result, isset($result['msg']) ? $result['msg'] : '', $httpBiz);
    }

    /**
     * 多小区选择后再次绑定（40403）
     */
    public function bindWithCommId()
    {
        $userId = intval(Zero_Perm::getUserId());
        $mobile = $this->resolveLoginMobile($userId);
        if ($mobile === '')
        {
            return $this->render('default', array(), __('无法获取登录手机号'), 250);
        }

        $channelId = i('channel_id', 0);
        $channelCode = s('channel_code', '');
        $commId = i('comm_id', i('commId', 0));
        if ($commId <= 0)
        {
            return $this->render('default', array(), __('请选择小区'), 250);
        }

        try
        {
            $result = PropertyBindService::bindAfterEntry($userId, $mobile, $channelId, $channelCode, $commId);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }

        $httpBiz = ($result['status'] === 'SUCCESS' || $result['status'] === 'NEED_COMMUNITY') ? 200 : 250;
        return $this->render('default', $result, isset($result['msg']) ? $result['msg'] : '', $httpBiz);
    }

    private function resolveLoginMobile($userId)
    {
        $userId = intval($userId);
        if ($userId <= 0)
        {
            return '';
        }
        try
        {
            $info = User_InfoModel::getInstance()->getOne($userId);
            if ($info && !empty($info['user_mobile']))
            {
                return PropertyMemberService::normalizeMobile($info['user_mobile']);
            }
        }
        catch (Exception $e)
        {
        }
        return '';
    }
}
