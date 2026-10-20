<?php
/* 
 *本来生活库存消息通知
 */
require_once '../../configs/config.ini.php';

// 接收数据
$raw  = file_get_contents('php://input');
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

error_log(var_export($plain,true),3,$logFile);

if ($plain === false) {
    exit('error');
}

try {
    // ===================== 1. 先落库（未处理状态）=====================
    $field = [
        'method'      => 11, // 售后单变更=11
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

    // ===================== 2. 执行业务逻辑（售后单变更）=====================
    $data = json_decode($plain, true);
    $result = false;

    /*
     *  rma_id	            String	32	售后单号
        rma_status	        String	20	售后单状态	详见数据字典
        rma_status_remark	String	20	售后单状态描述	详见数据字典
        out_trade_no	    String	32	商户订单号	合作方该值唯一
        order_id	        String	32	本来对外平台订单号	对外平台唯一
        opt_date	        String	14	状态变更时间	格式'yyyyMMddHHmmss'

        RMA_STATUS_INITIAL	待审核
        RMA_STATUS_CONFIRM	已审核
        RMA_STATUS_COMPLETE	已处理
        RMA_STATUS_ABOLISH	作废
     *
     */

    if(!empty($data)) {
        $rma_id                 = $data['rma_id'];
        $rma_status             = $data['rma_status'];
        $rma_status_remark      = $data['rma_status_remark'];
        $out_trade_no           = $data['out_trade_no'];
        $order_id               = $data['order_id'];
        $opt_date               = $data['opt_date'];


        // 更新状态
        $result = BenLai_ReturnModel::getInstance()->doRefundFinish($rma_id,$rma_status);
    }

    // ===================== 3. 业务成功 → 更新为已处理 =====================
    if($result) {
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
    error_log('回调异常：'.$e->getMessage(), 3, __FILE__.'.err.log');
    exit('error');
}

exit('error');