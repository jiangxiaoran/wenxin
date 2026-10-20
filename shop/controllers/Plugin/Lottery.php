<?php

/**
 * 大转盘
 *
 *
 *
 * @category   Framework
 * @package    Log
 * @author     Javi <javi@xunyou021.com>
 * @copyright  Copyright (c) 2015, 讯有公司
 * @version    1.0
 * @todo
 *
 */
class Plugin_Lottery implements Zero_Plugin_Interface {

    
    function __construct()
    {
    }
    
    public static function desc()
    {
        return __('转盘抽奖，让粉丝爱不释手.');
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
}

?>