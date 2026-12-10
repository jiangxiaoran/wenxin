<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 商城会员信息（只读）：账号库与商城库同库部署（与 HometownAdminCrudService::resolveUser 一致）。
 */
class HometownMember
{
    private static $mobileCache = array();

    /** 是否已绑定手机号（投票、议事、留言等写操作的前置条件） */
    public static function hasMobile($uid)
    {
        return self::mobile($uid) !== '';
    }

    public static function mobile($uid)
    {
        $uid = intval($uid);
        if ($uid <= 0)
        {
            return '';
        }
        if (isset(self::$mobileCache[$uid]))
        {
            return self::$mobileCache[$uid];
        }
        $m = strval(HometownDb::fetchValue('SELECT `user_mobile` FROM `account_user_info` WHERE `user_id`=' . $uid . ' LIMIT 1', ''));
        if (!preg_match('/^1\d{10}$/', $m))
        {
            // 手机号登录/注册的会员绑定记录在 account_user_bind_connect（bind_type=1 手机）
            $m = strval(HometownDb::fetchValue(
                'SELECT `bind_id` FROM `account_user_bind_connect` WHERE `user_id`=' . $uid . ' AND `bind_type`=1 AND `bind_active`=1 LIMIT 1', ''
            ));
            if (!preg_match('/^1\d{10}$/', $m))
            {
                $m = '';
            }
        }
        self::$mobileCache[$uid] = $m;
        return $m;
    }

    /** 脱敏手机号：138****0000 */
    public static function maskMobile($m)
    {
        $m = strval($m);
        return strlen($m) === 11 ? substr($m, 0, 3) . '****' . substr($m, 7) : '';
    }
}
