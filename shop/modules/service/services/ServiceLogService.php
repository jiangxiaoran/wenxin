<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

class ServiceLogService
{
    public static function op($bizType, $bizId, $action, $operatorType, $operatorId = 0, $detail = null)
    {
        ServiceDb::insert('svc_operation_log', array(
            'biz_type'      => $bizType,
            'biz_id'        => intval($bizId),
            'action'        => $action,
            'operator_type' => $operatorType,
            'operator_id'   => intval($operatorId) > 0 ? intval($operatorId) : null,
            'detail_json'   => $detail === null ? null : json_encode($detail, JSON_UNESCAPED_UNICODE),
            'created_at'    => ServiceDb::now(),
        ));
    }

    public static function status($orderId, $field, $from, $to, $operatorType, $operatorId = 0, $remark = '')
    {
        ServiceDb::insert('svc_order_status_log', array(
            'order_id'      => intval($orderId),
            'from_status'   => $from,
            'to_status'     => $to,
            'status_field'  => $field,
            'operator_type' => $operatorType,
            'operator_id'   => intval($operatorId) > 0 ? intval($operatorId) : null,
            'remark'        => $remark,
            'created_at'    => ServiceDb::now(),
        ));
    }
}
