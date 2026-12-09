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
     * @return array {ok, created, user_id, user, msg}
     */
    public static function loginOrRegister($mobile, $channelRow = null)
    {
        $mobile = PropertyMemberService::normalizeMobile($mobile);
        if ($mobile === '' || !preg_match('/^1\d{10}$/', $mobile))
        {
            return array(
                'ok'       => false,
                'created'  => false,
                'user_id'  => 0,
                'user'     => null,
                'msg'      => '手机号无效',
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
                    'ok'       => false,
                    'created'  => false,
                    'user_id'  => 0,
                    'user'     => null,
                    'msg'      => $err,
                );
            }
        }

        if ($flag && $userId > 0)
        {
            $flag = self::ensureMobileBind($userId, $mobile) && $flag;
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
            }
            return array(
                'ok'       => true,
                'created'  => $created,
                'user_id'  => $userId,
                'user'     => $userData,
                'msg'      => $created ? '注册并登录成功' : '登录成功',
            );
        }

        $LoginModel->sql->rollBack();
        return array(
            'ok'       => false,
            'created'  => false,
            'user_id'  => 0,
            'user'     => null,
            'msg'      => '静默登录失败',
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

    private static function ensureMobileBind($userId, $mobile)
    {
        $userId = intval($userId);
        $bindId = $mobile;
        try
        {
            $where = array(
                'bind_id'   => $bindId,
                'bind_type' => User_BindConnectModel::MOBILE,
            );
            $bindRow = User_BindConnectModel::getInstance()->findOne($where);
            if (!$bindRow)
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

            $info = array('user_mobile' => $mobile);
            User_InfoModel::getInstance()->editAccount($userId, $info);
            return true;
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
