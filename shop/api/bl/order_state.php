<?php
/* 
 *订单状态变更
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

require_once '../../configs/config.ini.php';

// 接收数据
$raw  = file_get_contents('php://input');

error_log($raw, 3, basename(__FILE__) . '.log');


$post = json_decode($raw, true);


$logDir = __DIR__ . '/../benlai_log';

if (!is_dir($logDir)) {
    mkdir($logDir, 0755, true);
}

$logFile = $logDir . '/' . basename(__FILE__) . '.log';

// 写入日志
error_log(var_export($post, true), 3, $logFile);

// 参数校验
if (!$post || empty($post['data']) || strtolower($post['encryptType'])!=='sm4') {
    exit('error');
}

// 解密
$BenLai_Sm4 = new BenLai_Sm4();
$plain = $BenLai_Sm4->decryptEcb($post['data']);


error_log(var_export($post,true),3,$logFile);

if ($plain === false) {
    exit('error');
}
print_r($plain);die;
/*try {
    // ===================== 1. 先落库（未处理状态）=====================
    $field = [
        'method'      => 8, // 订单变动=8
        'status'      => 0, // 未处理
        'timestamp'   => get_datetime(),
        'dataJson'    => json_decode($plain, true),
        'create_time' => get_datetime(),
        'update_time' => get_datetime()
    ];
    $callback_id = BenLai_CallBack::getInstance()->save($field);

    if(!$callback_id){
        exit('error'); // 入库失败，返回失败，让对方重试
    }

    // ===================== 2. 执行业务逻辑（更新库存）=====================
    $data = json_decode($plain, true);
    $result  = true;


        // out_trade_no	        String	32	商户订单号	单合作方该值唯一
        // order_id	            String	32	本来对外平台订单号	对外平台唯一
        // order_status	        String	40	订单状态	详见数据字典
        // order_status_remark	String	40	订单状态描述	详见数据字典
        //  opt_date	            String	14	状态变更时间	格式'yyyyMMddHHmmss
       //ORDER_STATUS_INITIAL	订单初始
        //ORDER_STATUS_REVOKE	    订单作废
        //ORDER_STATUS_CANCEL	    订单取消
        //ORDER_STATUS_CONFIRM	订单确认
        //ORDER_STATUS_EXPRESS_WAIT	订单商品待出库
        //ORDER_STATUS_EXPRESS_PART	订单商品部分出库
        //ORDER_STATUS_EXPRESS_FULL	订单商品全出库
        //ORDER_STATUS_EXPRESS_COMPLETE	订单商品妥投完成


    if($data) {
        $out_trade_no      = $data['out_trade_no'];//商城内部的订单号
        $order_id          = $data['order_id'];//本来生活的订单号
        $order_status      = $data['order_status'];//订单状态
        $order_status_remark      = $data['order_status_remark'];//订单状态

        //仅仅针对部分出库，订单全部出库，订单妥投完成的状态进行处理
        if($order_id){

            if($order_status == 'ORDER_STATUS_EXPRESS_PART'){
                //订单商品部分出库
                $result = BenLai_OrderModel::getInstance()->orderPartSend($out_trade_no,$order_id,$order_status,$order_status_remark);
            }else if($order_status == 'ORDER_STATUS_EXPRESS_FULL'){
                //全部出库
                $result = BenLai_OrderModel::getInstance()->orderDelivery($out_trade_no,$order_id,$order_status,$order_status_remark);
            }else if($order_status == 'ORDER_STATUS_EXPRESS_COMPLETE'){
                //妥投完成
                $result = BenLai_OrderModel::getInstance()->orderFinish($out_trade_no,$order_id,$order_status,$order_status_remark);
            }

        }

    }

    // ===================== 3. 业务成功 → 更新为已处理 =====================
    if($result !== false) {
        BenLai_CallBack::getInstance()->edit($callback_id, [
            'status' => 1,
            'update_time' => get_datetime()
        ]);

        // 全部成功，最后返回 success
        exit('success');
    }

    // 库存更新失败
    exit('error');

} catch (Exception $e) {
    // 系统异常
    error_log('回调异常：'.$e->getMessage(), 3, $logFile);
    exit('error');
}

exit('error');*/