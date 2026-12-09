<?php
require_once '../configs/config.ini.php';

$order_id = s('order_id');




//判断订单类型
$prefix = substr($order_id, 0, 2);

Zero_Log::log($prefix, '$prefix', Zero_Log::INFO);


if ('CA' == $prefix)        //餐饮
{   

    if( s('from') == 'cash' ){
        $jump_url = sprintf('%s/catering/cash/#/order', Zero_Registry::get('base_url'));
    } elseif( s('from') == 'waiter' ) {
        $jump_url = sprintf('%s/catering/waiter/#/placeOrder/%s', Zero_Registry::get('base_url'), $order_id);
    } elseif( s('from') == 'customer' ){
        $order_base = Catering_Order_BaseModel::getInstance()->getOne( $order_id );
        // if( $order_base['order_type'] == 2 ){
        //     $jump_url = sprintf('%s/catering/customer/#/orderDetail/%s', Zero_Registry::get('base_url'),$order_id);
        // } else {
        //     $jump_url = sprintf('%s/catering/customer/#/paySuccess/%s', Zero_Registry::get('base_url'), $order_id);
        // }

        $jump_url = sprintf('%s/catering/customer/#/paySuccess/%s', Zero_Registry::get('base_url'), $order_id);
    }
   
} elseif ('CZ' == $prefix)        //充值
{
    if (Zero_Utils_Device::isMobile())
    {
        $jump_url = sprintf('%s/#/pages/order/orderFinish?type=order&order_id=%s', $registry['wap_url'], $order_id);
    }
    else
    {
        $jump_url = urlh('account.php','Index', 'resourceIndex', 'pay', '');
    }
}
elseif ('XX' == $prefix)    //线下
{
    if (Zero_Utils_Device::isMobile())
    {
        $jump_url = sprintf('%s/#/pages/order/orderFinish?type=order&order_id=%s', $registry['wap_url'], $order_id);
    }
    else
    {
        $jump_url = urlh($registry['index_page'],'User_Order', 'detail', '', '', array('order_id'=>$order_id));
    }
}
else
{
    //购物订单
    $row = Order_InfoModel::getInstance()->getOne($order_id);
    
    if (Zero_Utils_Device::isMobile())
    {
        
        $jump_url = sprintf('%s/#/pages/order/orderFinish?type=order&order_id=%s', $registry['wap_url'], $order_id);

    }
    else
    {
        
        $jump_url = urlh($registry['index_page'],'User_Order', 'detail', '', '', array('order_id'=>$order_id));
    }
}


Zero_Log::log($jump_url, '$prefix', Zero_Log::INFO);

// iOS / WKWebView：HTTP 302 的 Location 常丢弃 #hash，导致落到 WAP 根路径而非 orderFinish。
// 含 hash 的成功页改用前端跳转，Android/PC 无 hash 仍走原 Location。
if (!empty($jump_url) && strpos($jump_url, '#') !== false)
{
	$safe = htmlspecialchars($jump_url, ENT_QUOTES, 'UTF-8');
	header('Content-Type: text/html; charset=utf-8');
	echo '<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
	echo '<title>支付完成</title></head><body>';
	echo '<p style="font-family:sans-serif;text-align:center;margin-top:40px;">支付完成，正在跳转…</p>';
	echo '<script>location.replace(' . json_encode($jump_url) . ');</script>';
	echo '<noscript><a href="' . $safe . '">点击进入订单完成页</a></noscript>';
	echo '</body></html>';
	exit;
}

location_to($jump_url);

