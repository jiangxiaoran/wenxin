<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

require_once __DIR__ . '/HometownBootstrap.php';

/**
 * 前后台控制器公用：统一加载模块、统一 JSON 返回（成功 200 / 业务错误 250 + error_code）。
 */
trait HometownCtlTrait
{
    protected function hxBoot()
    {
        HometownBootstrap::load();
    }

    protected function hxOk($data, $msg = 'success')
    {
        return $this->render('default', $data, $msg, 200);
    }

    protected function hxFail(Exception $e)
    {
        $code = ($e instanceof HometownException) ? $e->errorCode : 'SERVER_ERROR';
        if (!($e instanceof HometownException))
        {
            @error_log('[hometown] ' . get_class($e) . ': ' . $e->getMessage() . ' @' . $e->getFile() . ':' . $e->getLine());
        }
        return $this->render('default', array('error_code' => $code), $e->getMessage(), 250);
    }

    protected function hxUid()
    {
        $uid = intval(Zero_Perm::getUserId());
        if ($uid <= 0 && Zero_Perm::checkUserPerm())
        {
            // 父类只在统计插件开启时解析登录态，这里显式校验 perm_id/perm_key（或 Cookie）
            $uid = intval(Zero_Perm::getUserId());
        }
        return $uid;
    }

    protected function hxRequireLogin()
    {
        $uid = $this->hxUid();
        if ($uid <= 0)
        {
            throw new HometownException('请先登录', 'UNAUTHORIZED', 401);
        }
        return $uid;
    }

    protected function hxRequirePost()
    {
        if (strtoupper(isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET') !== 'POST')
        {
            throw new HometownException('请求方式错误', 'METHOD_NOT_ALLOWED', 405);
        }
    }

    /** 按 IP 简单限频（Redis 不可用时放行） */
    protected function hxRateLimit($bucket, $perMinute)
    {
        $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'unknown';
        if (!HometownCache::rateLimit($bucket . ':' . md5($ip . '|' . $this->hxUid()), $perMinute, 60))
        {
            throw new HometownException('操作太频繁，请稍后再试', 'RATE_LIMITED', 429);
        }
    }
}
