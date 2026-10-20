<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 充值-支付回调callback使用-确认付款控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2016-11-14, Javi
 * @request string $order_id 订单编号(DOT):合并支付则为多个订单号, 没有创建联合支付交易号
 * @request string $deposit_trade_no 交易号:支付宝etc
 * @request int $payment_channel_id 支付渠道
 * @request int $app_id 订单来源
 * @request int $server_id 服务器id:决定回调url
 * @request int $deposit_app_id_channel 支付渠道app_id
 * @request string $deposit_subject 商品名称
 * @request int $deposit_payment_type 支付类型
 * @request string $deposit_trade_status 交易状态
 * @request string $deposit_seller_id 卖家户号:支付宝etc
 * @request string $deposit_seller_email 卖家支付账号
 * @request string $deposit_buyer_id 买家支付用户号
 * @request string $deposit_buyer_email 买家支付账号
 * @request float $deposit_total_fee 交易金额
 * @request int $deposit_quantity 购买数量
 * @request float $deposit_price 商品单价
 * @request string $deposit_body 商品描述
 * @request string $deposit_gmt_create 交易创建时间
 * @request string $deposit_gmt_payment 交易付款时间
 * @request string $deposit_gmt_close 
 * @request int $deposit_is_total_fee_adjust 是否调整总价
 * @request int $deposit_use_coupon 是否使用红包买家
 * @request float $deposit_discount 折扣
 * @request string $deposit_notify_time 通知时间
 * @request string $deposit_notify_type 通知类型
 * @request string $deposit_notify_id 通知校验ID
 * @request string $deposit_sign_type 签名方式
 * @request string $deposit_sign 签名
 * @request string $deposit_extra_param 额外参数
 * @request string $deposit_service 支付
 * @request int $deposit_state 支付状态:0-默认; 1-接收正确数据处理完逻辑; 9-异常订单
 * @request int $deposit_async 是否同步:0-同步; 1-异步回调使用
 */
class Consume_DepositCtl extends PayAdminController
{
    /**
     * 充值-支付回调callback使用-确认付款首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 充值-支付回调callback使用-确认付款管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
}
