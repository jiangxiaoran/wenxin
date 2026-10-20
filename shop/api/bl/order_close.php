<?php
/* 
 *订单关闭
 * 订单内部分商品配送的关闭信息推送，会告知合作方订单中哪些商品无法履约。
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
        'method'      => 9, // 订单关闭=9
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

    // ===================== 2. 执行业务逻辑=====================
    $data = json_decode($plain, true);
    $result  = true;

    /*
        * out_trade_no	        String	32	商户订单号	单合作方该值唯一
        * order_id	            String	32	本来对外平台订单号	对外平台唯一
        * order_detail	        List		无法配送商品列表
        * opt_date	            String	14	状态变更时间	格式'yyyyMMddHHmmss'
     *
     * product_id	    String	        11	    商品编号
     * product_name	String	        50	    商品名称
     * quantity	    int	            32	    商品数量
     * price	        Decimal	        13,2	商品单价	保留2位小数
    */

    if($data) {
        $out_trade_no       = $data['out_trade_no'];//商城内部的订单号
        $order_id           = $data['order_id'];//本来生活的订单号
        $order_detail       = $data['order_detail'];//无法配送商品列表
        $opt_date           = $data['opt_date'];

        //关闭订单的数据
        if($order_id){
            $result = BenLai_OrderSkuModel::getInstance()->orderSkuClose($out_trade_no,$order_detail);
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