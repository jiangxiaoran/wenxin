<?php
/* 
 *本来生活库存消息通知
 */
require_once '../../configs/config.ini.php';

// 接收数据
$raw  = file_get_contents('php://input');
$post = json_decode($raw, true);

error_log(var_export($post,true),3,__FILE__.'.log');

// 参数校验
if (!$post || empty($post['data']) || strtolower($post['encryptType'])!=='sm4') {
    exit('error');
}

// 解密
$BenLai_Sm4 = new BenLai_Sm4();
$plain = $BenLai_Sm4->decryptEcb($post['data']);

error_log(var_export($plain,true),3,__FILE__.'.log');

print_r($plain);die;

if ($plain === false) {
    exit('error');
}

try {
    // ===================== 1. 先落库（未处理状态）=====================
    $field = [
        'method'      => 6, // 商品图片=6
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
    $skuInventoryList = json_decode($plain, true);
    $stock_result = false;

    if($skuInventoryList) {
        // 更新库存
        $stock_result = BenLai_ProductModel::getInstance()->freshSkuStock($skuInventoryList);
    }

    // ===================== 3. 业务成功 → 更新为已处理 =====================
    if($stock_result) {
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