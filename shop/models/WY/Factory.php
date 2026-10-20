<?php
/**
 * 工厂类
 * 通过这个类，统一管理第三方商品，第三方订单。
 *
 *工厂模式优点，当类名修改的时候，不需要逐个修改实例化对象
 * @category   Framework
 * @package    Db
 * @author     Yesai <tech03@yuanfeng.cn>
 * @copyright  Copyright (c) 2017,
 * @version    1.0
 * @todo       
 */
class WY_Factory
{
    /**
     * 得到对象句柄
     *
     * @param array  $platform 商品平台来源
     *
     * @return Object   goodsModel Object
     *
     * @access public
     */
    public static function createGoodsInstance($platform)
    {
        $goodsModel = null;

        if ('WY' == $platform)
        {
            $goodsModel = new WY_WYGoods();
        }
        else if ('WL' == $platform)
        {
            //$goodsModel = new JD_JDGoods();
        }
        
        return $goodsModel;
    }


    /**
     * 得到对象句柄
     *
     * @param array  $platform 商品平台来源
     *
     * @return Object   orderModel Object
     *
     * @access public
     */
    public static function createOrderInstance($platform)
    {
        $orderModel = null;

        if ('WY' == $platform)
        {
            $orderModel = new WY_WYOrder();
        }

        else if ('JD' == $platform)
        {
            //$orderModel = new Api_JD_JDOrder();
        }

        return $orderModel;
    }
    
}