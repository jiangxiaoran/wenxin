<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 物业跳转静默入口（无需先登录）
 *
 * ctl=Property_Entry&met=silentJump&typ=json
 * 顺序：验参/验签 → 静默登录注册 → 出站 bind → 返回 user + bind
 * 不调用 syncThirdPoints；入口 B（仅渠道码）不走本接口
 */
class Property_EntryCtl extends PlatformController
{
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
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
        require_once $base . '/services/PropertySilentLoginService.php';
    }

    /**
     * 入口 A：带手机号的物业跳转
     * 入参：mobile；channel_id 或 channel_code；可选 comm_id/commId、timestamp、sign
     */
    public function silentJump()
    {
        $mobile = s('mobile', '');
        $channelId = i('channel_id', 0);
        $channelCode = s('channel_code', '');
        $commId = s('comm_id', s('commId', ''));
        $timestamp = s('timestamp', '');
        $sign = s('sign', '');

        $mobile = PropertyMemberService::normalizeMobile($mobile);
        if ($mobile === '')
        {
            return $this->render('default', array(), __('手机号不能为空'), 250);
        }
        if ($channelId <= 0 && $channelCode === '')
        {
            return $this->render('default', array(), __('渠道不能为空'), 250);
        }

        $channel = PropertyBindService::resolveChannel($channelId, $channelCode);
        if (!$channel)
        {
            return $this->render('default', array(
                'bind' => array(
                    'status' => 'SKIPPED',
                    'code'   => 'CHANNEL_REQUIRED',
                    'msg'    => '非物业渠道或渠道无效',
                ),
            ), __('非物业渠道，请使用普通登录'), 250);
        }

        $cfg = PropertyBindOutboundClient::loadConfig();
        $requireSign = !empty($cfg['silent_jump_require_sign']);
        $skew = isset($cfg['silent_jump_sign_skew_sec']) ? intval($cfg['silent_jump_sign_skew_sec']) : 600;
        $secret = '';
        if (!empty($channel['channel_secret']))
        {
            $secret = strval($channel['channel_secret']);
        }
        elseif (!empty($cfg['silent_jump_sign_secret']))
        {
            $secret = strval($cfg['silent_jump_sign_secret']);
        }

        // 验签字段与请求方一致：仅纳入请求中非空的业务参数
        $signParams = array(
            'mobile'    => $mobile,
            'timestamp' => $timestamp,
            'sign'      => $sign,
        );
        if ($channelCode !== '')
        {
            $signParams['channel_code'] = $channelCode;
        }
        if ($channelId > 0)
        {
            $signParams['channel_id'] = strval($channelId);
        }
        if ($commId !== '' && intval($commId) > 0)
        {
            $signParams['comm_id'] = strval(intval($commId));
        }

        $vr = PropertySilentLoginService::verifyJumpSign($signParams, $secret, $requireSign, $skew);
        if (empty($vr['ok']))
        {
            return $this->render('default', array(), __($vr['msg']), 250);
        }

        try
        {
            $login = PropertySilentLoginService::loginOrRegister($mobile, $channel);
        }
        catch (Exception $e)
        {
            return $this->render('default', array(), $e->getMessage(), 250);
        }

        if (empty($login['ok']) || empty($login['user_id']))
        {
            return $this->render('default', array(), isset($login['msg']) ? $login['msg'] : __('静默登录失败'), 250);
        }

        $userId = intval($login['user_id']);
        $commIdVal = ($commId !== '' && intval($commId) > 0) ? intval($commId) : null;

        try
        {
            $bind = PropertyBindService::bindAfterEntry(
                $userId,
                $mobile,
                intval($channel['channel_id']),
                isset($channel['channel_code']) ? $channel['channel_code'] : $channelCode,
                $commIdVal
            );
        }
        catch (Exception $e)
        {
            // 已登录成功：绑定异常仍返回会话，便于进店
            $bind = array(
                'status' => 'FAILED',
                'code'   => 'BIND_EXCEPTION',
                'msg'    => $e->getMessage(),
                'data'   => null,
            );
        }

        $out = array(
            'user'             => $login['user'],
            'created'          => !empty($login['created']),
            'bind'             => $bind,
            // Phase1 服务端加固回包；小程序下次发版消费 need_openid / 合并本地 openId
            'mobile_preserved' => !empty($login['mobile_preserved']),
            'wx_bound'         => isset($login['wx_bound']) ? intval($login['wx_bound']) : 0,
            'need_openid'      => isset($login['need_openid']) ? intval($login['need_openid']) : 1,
        );

        // 业务 HTTP：登录成功即 200；绑定失败由 bind.status 表达（非业主可逛）
        $msg = isset($bind['msg']) ? $bind['msg'] : (isset($login['msg']) ? $login['msg'] : '');
        if (isset($bind['status']) && $bind['status'] === 'FAILED')
        {
            if ($msg === '' || $msg === null)
            {
                $msg = __('未匹配到物业业主，已进入商城（普通会员）');
            }
        }
        elseif (isset($bind['status']) && $bind['status'] === 'SUCCESS')
        {
            $msg = isset($bind['msg']) ? $bind['msg'] : __('绑定成功');
        }
        elseif (isset($bind['status']) && $bind['status'] === 'NEED_COMMUNITY')
        {
            $msg = isset($bind['msg']) ? $bind['msg'] : __('请选择小区');
        }

        return $this->render('default', $out, $msg, 200);
    }
}
