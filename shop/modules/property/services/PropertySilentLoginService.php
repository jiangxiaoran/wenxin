<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 物业跳转静默开户/登录（仅身份，不同步积分）
 *
 * - 密码置空，走 wxmobileLogin（与安全猫第三方「空密码会话」一致）
 * - 禁止调用 syncThirdPoints / thirdMobileLoginOrRegister 整段逻辑
 * - 可选写入渠道 channel_id / user_level_id（渠道专属商品可见性）
 */
class PropertySilentLoginService
{
    /**
     * @param string     $mobile
     * @param array|null $channelRow shop_external_channel 行（须已判定为物业渠道）
     * @return array {ok, created, user_id, user, msg, mobile_preserved, wx_bound, need_openid}
     */
    public static function loginOrRegister($mobile, $channelRow = null)
    {
        $mobile = PropertyMemberService::normalizeMobile($mobile);
        if ($mobile === '' || !preg_match('/^1\d{10}$/', $mobile))
        {
            return array(
                'ok'               => false,
                'created'          => false,
                'user_id'          => 0,
                'user'             => null,
                'msg'              => '手机号无效',
                'mobile_preserved' => false,
                'wx_bound'         => 0,
                'need_openid'      => 1,
            );
        }

        self::ensureLoginModel();

        // 空密码手机号会话登录（与 LoginCtl::thirdMobileLoginOrRegister 身份段一致，无积分）
        $_POST['logintype'] = 'wxmobileLogin';
        $userAccount = strtolower($mobile);
        $LoginModel = new LoginModel();
        $LoginModel->sql->startTransaction();
        $created = false;
        $userId = 0;
        $userData = null;
        $flag = true;
        $mobilePreserved = false;
        $bindMsg = '';

        $data = $LoginModel->login($userAccount);
        if ($data)
        {
            $userId = intval($data['user_id']);
            $userData = $data;
        }
        else
        {
            $msgBag = $LoginModel->msg->getMsg();
            $code = (is_array($msgBag) && isset($msgBag[0]['code'])) ? $msgBag[0]['code'] : '';
            if (strval($code) === '9001')
            {
                $data = $LoginModel->register($userAccount);
                $userId = $data && isset($data['user_id']) ? intval($data['user_id']) : 0;
                if ($userId > 0)
                {
                    $res = $LoginModel->doLogin($userId);
                    $userData = (array)$data + (array)$res;
                    $created = true;
                    if (class_exists('Base_ConfigModel', false) && Base_ConfigModel::ifPlantformFx())
                    {
                        User_BaseModel::addSourceUserId($userId);
                    }
                }
                else
                {
                    $flag = false;
                }
            }
            else
            {
                $flag = false;
                $LoginModel->sql->rollBack();
                $err = is_array($msgBag) && isset($msgBag[0]['msg']) ? $msgBag[0]['msg'] : '登录失败';
                return array(
                    'ok'               => false,
                    'created'          => false,
                    'user_id'          => 0,
                    'user'             => null,
                    'msg'              => $err,
                    'mobile_preserved' => false,
                    'wx_bound'         => 0,
                    'need_openid'      => 1,
                );
            }
        }

        if ($flag && $userId > 0)
        {
            $bindRes = self::ensureMobileBind($userId, $mobile);
            $flag = !empty($bindRes['ok']) && $flag;
            $mobilePreserved = !empty($bindRes['mobile_preserved']);
            $bindMsg = isset($bindRes['msg']) ? strval($bindRes['msg']) : '';
            if (is_array($channelRow) && !empty($channelRow['channel_id']))
            {
                $flag = self::applyChannelAttr($userId, $channelRow) && $flag;
            }
        }

        if ($flag && $userId > 0 && $LoginModel->sql->commit())
        {
            // commit 后会话字段已在 login/doLogin 中；若 register 路径需保证 key
            if (!$userData || empty($userData['key']))
            {
                $userData = $LoginModel->doLogin($userId);
            }
            if (is_array($userData))
            {
                unset($userData['user_password'], $userData['user_key'], $userData['user_token'], $userData['user_salt']);
                // 回包带上资料手机号，避免客户端误用跳转号覆盖展示
                try
                {
                    $infoRow = User_InfoModel::getInstance()->getOne($userId);
                    if ($infoRow && isset($infoRow['user_mobile']))
                    {
                        $userData['user_mobile'] = $infoRow['user_mobile'];
                    }
                }
                catch (Exception $e)
                {
                }
            }
            $wxBound = self::hasWeixinBind($userId) ? 1 : 0;
            $msg = $created ? '注册并登录成功' : '登录成功';
            if ($mobilePreserved && $bindMsg !== '')
            {
                $msg = $bindMsg;
            }
            return array(
                'ok'               => true,
                'created'          => $created,
                'user_id'          => $userId,
                'user'             => $userData,
                'msg'              => $msg,
                'mobile_preserved' => $mobilePreserved,
                'wx_bound'         => $wxBound,
                // 静默登录不发 openid；小程序下次发版应据此补拉并合并本地会话
                'need_openid'      => 1,
            );
        }

        $LoginModel->sql->rollBack();
        return array(
            'ok'               => false,
            'created'          => false,
            'user_id'          => 0,
            'user'             => null,
            'msg'              => ($bindMsg !== '' ? $bindMsg : '静默登录失败'),
            'mobile_preserved' => false,
            'wx_bound'         => 0,
            'need_openid'      => 1,
        );
    }

    /**
     * 校验跳转签名（可选强制）
     * 算法：参与字段 ASCII 排序，空值剔除，key=value&… 末尾直接拼 secret，MD5 小写
     *
     * @param array  $params 含 channel_code/channel_id/mobile/timestamp/comm_id（可选）与 sign
     * @param string $secret
     * @param bool   $required 为 true 时缺签或错签均失败
     * @param int    $skewSec  时间窗
     * @return array {ok, msg}
     */
    public static function verifyJumpSign(array $params, $secret, $required = false, $skewSec = 600)
    {
        $sign = isset($params['sign']) ? strtolower(trim(strval($params['sign']))) : '';
        $ts = isset($params['timestamp']) ? trim(strval($params['timestamp'])) : '';
        $secret = strval($secret);

        if ($sign === '' && $ts === '')
        {
            if ($required)
            {
                return array('ok' => false, 'msg' => '缺少签名');
            }
            return array('ok' => true, 'msg' => 'unsigned_allowed');
        }

        if ($secret === '')
        {
            return array('ok' => false, 'msg' => '渠道未配置签名密钥');
        }
        if ($sign === '' || $ts === '')
        {
            return array('ok' => false, 'msg' => '签名参数不完整');
        }
        if (!preg_match('/^\d+$/', $ts))
        {
            return array('ok' => false, 'msg' => '时间戳无效');
        }
        $skewSec = max(60, intval($skewSec));
        if (abs(time() - intval($ts)) > $skewSec)
        {
            return array('ok' => false, 'msg' => '签名已过期');
        }

        $build = array();
        foreach (array('channel_code', 'channel_id', 'comm_id', 'mobile', 'timestamp') as $k)
        {
            if (!isset($params[$k]))
            {
                continue;
            }
            $v = is_scalar($params[$k]) ? trim(strval($params[$k])) : '';
            if ($v === '' || $k === 'sign')
            {
                continue;
            }
            $build[$k] = $v;
        }
        ksort($build);
        $parts = array();
        foreach ($build as $k => $v)
        {
            $parts[] = $k . '=' . $v;
        }
        $expect = md5(implode('&', $parts) . $secret);
        if (!hash_equals($expect, $sign))
        {
            return array('ok' => false, 'msg' => '签名校验失败');
        }
        return array('ok' => true, 'msg' => 'ok');
    }

    /**
     * 手机号绑定加固（服务端 Phase1）：
     * - 跳转号已绑到其他 user → 拒绝（防串号）
     * - 当前账号已有不同非空 user_mobile → 不覆盖（防「界面新号、资产老号」）
     * - 仅当资料手机号为空或已等于跳转号时才写入
     *
     * @return array {ok, mobile_preserved, msg}
     */
    private static function ensureMobileBind($userId, $mobile)
    {
        $userId = intval($userId);
        $bindId = $mobile;
        $out = array('ok' => false, 'mobile_preserved' => false, 'msg' => '');
        try
        {
            $where = array(
                'bind_id'   => $bindId,
                'bind_type' => User_BindConnectModel::MOBILE,
            );
            $bindRow = User_BindConnectModel::getInstance()->findOne($where);
            if ($bindRow)
            {
                $boundUid = intval($bindRow['user_id']);
                if ($boundUid > 0 && $boundUid !== $userId)
                {
                    $out['msg'] = '该手机号已绑定其他商城账号';
                    return $out;
                }
            }
            else
            {
                $row = array(
                    'bind_active' => '1',
                    'user_id'     => $userId,
                    'bind_type'   => User_BindConnectModel::MOBILE,
                    'bind_id'     => $bindId,
                    'bind_openid' => $bindId,
                );
                User_BindConnectModel::getInstance()->add($row);
            }

            $curMobile = '';
            $infoRow = User_InfoModel::getInstance()->getOne($userId);
            if ($infoRow && !empty($infoRow['user_mobile']))
            {
                $curMobile = PropertyMemberService::normalizeMobile($infoRow['user_mobile']);
            }
            if ($curMobile !== '' && $curMobile !== $mobile)
            {
                // 保留原资料手机号，避免 silentJump 把老号账号「改显示成」物业新号
                $out['ok'] = true;
                $out['mobile_preserved'] = true;
                $out['msg'] = '已进入原账号，未覆盖原手机号';
                return $out;
            }
            if ($curMobile !== $mobile)
            {
                User_InfoModel::getInstance()->editAccount($userId, array('user_mobile' => $mobile));
            }
            $out['ok'] = true;
            return $out;
        }
        catch (Exception $e)
        {
            $out['msg'] = '手机号绑定失败';
            return $out;
        }
    }

    /**
     * 当前用户是否已有微信绑定（供小程序判断是否需补 openid）
     */
    public static function hasWeixinBind($userId)
    {
        $userId = intval($userId);
        if ($userId <= 0)
        {
            return false;
        }
        try
        {
            $row = User_BindConnectModel::getInstance()->getBind($userId, User_BindConnectModel::WEIXIN);
            return !empty($row);
        }
        catch (Exception $e)
        {
            return false;
        }
    }

    private static function applyChannelAttr($userId, array $channelRow)
    {
        $userId = intval($userId);
        $channelId = intval($channelRow['channel_id']);
        $levelId = isset($channelRow['user_level_id']) ? intval($channelRow['user_level_id']) : 0;
        try
        {
            $base = array('channel_id' => $channelId);
            if ($levelId > 0)
            {
                $base['user_level_id'] = $levelId;
                User_InfoModel::getInstance()->editAccount($userId, array(
                    'user_level_id' => $levelId,
                ));
            }
            User_BaseModel::getInstance()->edit($userId, $base, false);
            return true;
        }
        catch (Exception $e)
        {
            return false;
        }
    }

    private static function ensureLoginModel()
    {
        if (!class_exists('LoginModel', false))
        {
            $path = ROOT_PATH . '/account/models/LoginModel.php';
            if (is_file($path))
            {
                require_once $path;
            }
        }
        if (!class_exists('LoginModel', false))
        {
            throw new Exception('LoginModel 不可用');
        }
    }
}
