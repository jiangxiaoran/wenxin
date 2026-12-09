<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 后台操作留痕 hx_admin_log（设计 §5.3）。写日志失败不影响主流程。
 */
class HometownAdminLogService
{
    public static function clientIp()
    {
        $ip = isset($_SERVER['REMOTE_ADDR']) ? strval($_SERVER['REMOTE_ADDR']) : '';
        return substr($ip, 0, 45);
    }

    public static function write($adminId, $module, $action, $targetId, $regionId, $before = null, $after = null)
    {
        try
        {
            HometownDb::insert('hx_admin_log', array(
                'admin_id'    => intval($adminId),
                'region_id'   => intval($regionId),
                'module'      => substr(strval($module), 0, 32),
                'action'      => substr(strval($action), 0, 32),
                'target_id'   => intval($targetId),
                'before_json' => $before === null ? null : json_encode($before, JSON_UNESCAPED_UNICODE),
                'after_json'  => $after === null ? null : json_encode($after, JSON_UNESCAPED_UNICODE),
                'client_ip'   => self::clientIp(),
                'created_at'  => HometownDb::now(),
            ));
        }
        catch (Exception $e)
        {
            @error_log('[hometown] admin log failed: ' . $e->getMessage());
        }
    }
}
