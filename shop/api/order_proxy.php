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

location_to($jump_url);

