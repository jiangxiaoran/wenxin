<?php

/**
 * 统计插件
 *
 *
 *
 * @category   Framework
 * @package    Log
 * @author     Javi <javi@xunyou021.com>
 * @copyright  Copyright (c) 2018, LQK
 * @version    1.0
 * @todo
 *
 */
class Plugin_Statistics implements Zero_Plugin_Interface {

    
    function __construct()
    {   
        //注册这个插件
        //第一个参数是钩子的名称
        //第二个参数是pluginManager的引用
        //第三个是插件所执行的方法
        Zero_Plugin_Manager::getInstance()->register('desc', $this, 'desc');
        Zero_Plugin_Manager::getInstance()->register('page_views', $this, 'pageViews');
        Zero_Plugin_Manager::getInstance()->register('goods_views',  $this, 'goodsViews');
        Zero_Plugin_Manager::getInstance()->register('good_collection',   $this, 'goodCollection');
        Zero_Plugin_Manager::getInstance()->register('order', $this, 'order');
        Zero_Plugin_Manager::getInstance()->register('store_collection', $this, 'storeCollection');

    }
    
    public static function desc()
    {
        return __('数据统计插件.');
    }
    
    public static function isBuildIn()
    {
        return false;
    }
    
    public static function isAllowDisabled()
    {
        return true;
    }
    
    public static function getMenu()
    {
        return array(
            array(
                'id'=>'1',
                'lable'=>'啊啊啊啊'
            )
        );
    }
    
     /**
     * 过滤查询条件数组
     *
     * @param  array $cart_rows 购物车数据
     *
     * @return array $data_rows 格式化后的数据
     * @access public
     */
    public function getCartInfo($store_rows, $activity_data = array())
    {
        return $store_rows;
    }

    /*页面浏览*/
    /*
    $data = array();
    $data['username'] = 'ma';
    echo Cp::pageViews($data);
    */
    public static function pageViews( $user_name = NULL ){
        $data = array();
        $data['username']   = $user_name ? $user_name : '游客';
        return Cp_Data::pageViews( $data );
    }


   /*商品浏览*/
    /*
    $data = array();
    $data['username'] = "haha";

    $data['store_user'] = 'ma';
    $data['store_id'] = '9';
    $data['store_name'] = '测试店铺';

    $data['gid'] = 8;
    $data['asku'] = "asku";
    $data['title'] = "title";
    $data['price'] = "350";
    $data['cover'] = "cover";
    echo Cp::goodsViews($data);
    */
    public static function goodsViews( $item_id,$user_name = NULL ){

        $data = array();
        $item_row = Product_BaseModel::getInstance()->getProductItemOne($item_id);
        $store_id = $item_row['store_id'];
        $store_row = Store_BaseModel::getInstance()->getOne($store_id);
        $store_user= User_BaseModel::getInstance()->getOne($store_row['user_id']);

        $data['username']   = $user_name ? $user_name : '游客';
        $data['store_user'] = $store_user['user_account'];
        $data['store_id']   = $store_row['store_id'];
        $data['store_name'] = $store_row['store_name'];
        $data['gid']        = $item_row['item_id'];
        $data['asku']       = $item_row['item_number'];
        $data['title']      = $item_row['product_item_name'];
        $data['cover']      = $item_row['product_image'];
        $data['price']      = $item_row['item_unit_price'];
       
        return Cp_Data::goodsViews( $data );
    }

    /*商品收藏*/
    /*
    $data = array();
    $data['username'] = "haha";

    $data['store_user'] = 'ma';
    $data['store_id'] = '9';
    $data['store_name'] = '测试店铺';

    $data['gid'] = 8;
    $data['asku'] = "asku";
    $data['title'] = "title";
    $data['price'] = "350";
    $data['cover'] = "cover";
    echo Cp::goodCollection($data);
    */
    public static function goodCollection( $item_id,$user_name = NULL ){
        $data = array();
        $item_row = Product_BaseModel::getInstance()->getProductItemOne($item_id);
        $store_id = $item_row['store_id'];
        $store_row = Store_BaseModel::getInstance()->getOne($store_id);
        $store_user= User_BaseModel::getInstance()->getOne($store_row['user_id']);

        $data['username']   = $user_name ? $user_name : '游客';
        $data['store_user'] = $store_user['user_account'];
        $data['store_id']   = $store_row['store_id'];
        $data['store_name'] = $store_row['store_name'];
        $data['gid']        = $item_row['item_id'];
        $data['asku']       = $item_row['item_number'];
        $data['title']      = $item_row['product_item_name'];
        $data['cover']      = $item_row['product_image'];
        $data['price']      = $item_row['item_unit_price'];

        return Cp_Data::goodCollection( $data );
    }

    /*订单*/
    /*
    $data = array();
    $data['username'] = "haha";

    $data['order_no'] = "order8080";
    $data['amount'] = 5600;
    $data['coupon'] = 1500;
    $data['pay'] = 4100;
    $data['pay_way'] = 2;
    $data['goods_num'] = 20;
    $data['goods_id'] = json_encode([8=>20]);
    echo Cp::order($data);*/
   public static function order( $order_id,$user_name = NULL ){
        $data = array();
        $Order_BaseModel = Order_BaseModel::getInstance();
        $order_rows  = $Order_BaseModel->get($order_id);
        if( $order_rows ){
            foreach ($order_rows as $order_id => $row ) {
                $order_row = $Order_BaseModel->getOrderDetail($order_id, $row);
                $data = array();
                $data['username']   = $user_name ? $user_name : '游客';
                $data['order_no']   = $order_id;
                $data['amount']     = $order_row['order_item_amount'] * 100;
                $data['coupon']     = $order_row['order_discount_amount'] * 100;
                $data['pay']        = $order_row['order_payment_amount'] * 100;
                $data['pay_way']    = 1;
                $data['goods_num']  = array_sum(array_column($order_row['items'], 'order_item_quantity'));
                $data['goods_id']   = json_encode(array_column($order_row['items'], 'item_unit_price','order_item_id'));
                $res = Cp_Data::order( $data );
            }
        }
   }

   /*店铺收藏*/
    /*
    $data = array();
    $data['username'] = "haha";

    $data['store_id'] = '9';
    echo Cp::storeCollection($data);*/
    public static function storeCollection( $store_id = 0,$user_name = NULL ){
        $data = array();
        $data['store_id'] = $store_id;
        $data['username']   = $user_name ? $user_name : '游客';
        return Cp_Data::storeCollection( $data );
    }
}

?>