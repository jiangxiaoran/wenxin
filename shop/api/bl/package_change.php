<?php
/* 
 *本来生活包裹单信息变更 通知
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
        'method'      => 10, // 包裹单变更=10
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

    // ===================== 2. 执行业务逻辑（更新包裹单信息）=====================
    $data = json_decode($plain, true);
    $result = true;

    if($data) {
        $boxId        = $data['boxId'];
        $out_trade_no = $data['out_trade_no'];
        $order_id     = $data['order_id'];
        $result = BenLai_OrderModel::getInstance()->queryBox($boxId);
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