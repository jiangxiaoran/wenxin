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
        'method'      => 3, // 库存变动=3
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
    $product_stock = json_decode($plain, true);
    $result  = true;

    if($product_stock) {
        $product_id     = $product_stock['product_id'];
        $inventory_type = $product_stock['inventory_type']; //变更后库存状态   1：有可售库存，0：无可售库存

        // 更新库存
        //如果是有库存，重新调用接口，更新库存
        //如果没有库存，更新商品库存为0
        if($inventory_type == 1){
            $stockMap = BenLai_ProductModel::getInstance()->fetchProductStockFromApi(array($product_id));

            if (empty($stockMap)) {
                $result= true;
            }else{
                $qty            = $stockMap[$product_id];
                $result   = BenLai_ProductModel::getInstance()->freshSkuStock($product_id,$qty);
            }

        }else{
            $result = BenLai_ProductModel::getInstance()->freshSkuStock($product_id,0);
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

exit('error');