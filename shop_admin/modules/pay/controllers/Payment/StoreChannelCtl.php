<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 支付渠道-可以用config取代控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2016-11-12, Javi
 * @request int $payment_channel_id ID
 * @request string $payment_channel_code 代码名称
 * @request string $payment_channel_name 支付名称
 * @request string $payment_channel_config 支付接口配置信息(JSON)
 * @request int $payment_channel_status 接口状态
 * @request string $payment_channel_allow 类型
 * @request int $payment_channel_wechat 微信中是否可以使用
 * @request int $payment_channel_enable 是否启用
 */
class Payment_StoreChannelCtl extends PayAdminController
{
    /**
     * 支付渠道-可以用config取代首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 支付渠道-可以用config取代管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

     /**
     * 支付渠道-可以用config取代管理界面
     * 
     * @access public
     */
    public function setting()
    {
        $this->render('manage');
    }
}
