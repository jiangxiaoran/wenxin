<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

class PropertyApiLogService
{
    public static function write($row)
    {
        try
        {
            $data = array(
                'request_id'        => isset($row['request_id']) ? $row['request_id'] : '',
                'client_id'         => isset($row['client_id']) ? $row['client_id'] : '',
                'channel_id'        => isset($row['channel_id']) ? intval($row['channel_id']) : 0,
                'api_path'          => isset($row['api_path']) ? $row['api_path'] : '',
                'http_method'       => isset($row['http_method']) ? $row['http_method'] : '',
                'http_status'       => isset($row['http_status']) ? intval($row['http_status']) : 0,
                'biz_code'          => isset($row['biz_code']) ? $row['biz_code'] : '',
                'cost_ms'           => isset($row['cost_ms']) ? intval($row['cost_ms']) : 0,
                'event_id'          => isset($row['event_id']) ? $row['event_id'] : null,
                'property_order_id' => isset($row['property_order_id']) ? $row['property_order_id'] : null,
                'request_hash'      => isset($row['request_hash']) ? $row['request_hash'] : '',
                'error_message'     => isset($row['error_message']) ? mb_substr($row['error_message'], 0, 500) : '',
                'created_at'        => PropertyDb::now(),
            );
            PropertyDb::insert('shop_channel_api_log', $data);
        }
        catch (Exception $e)
        {
            // 审计失败不影响主流程
        }
    }
}
