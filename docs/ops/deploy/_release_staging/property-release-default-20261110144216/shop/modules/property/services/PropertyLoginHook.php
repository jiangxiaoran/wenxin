<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 手机号快捷登录成功后的物业会员关联钩子。
 * 由 account Connect_WeixinCtl 轻触调用；本文件失败不得影响登录主流程。
 */
class PropertyLoginHook
{
    public static function afterMobileLogin($mallUserId, $mobile)
    {
        try
        {
            $base = ROOT_PATH . '/shop/modules/property';
            if (!class_exists('PropertyDb', false))
            {
                require_once $base . '/lib/PropertyOpenApiConstants.php';
                require_once $base . '/lib/PropertyDb.php';
                require_once $base . '/services/PropertyMemberService.php';
            }
            PropertyMemberService::tryLinkAfterMobileLogin($mallUserId, $mobile);
        }
        catch (Exception $e)
        {
            if (class_exists('Zero_Log', false))
            {
                Zero_Log::log('property link hook: ' . $e->getMessage(), 'property_link', Zero_Log::ERROR);
            }
        }
    }
}
