<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 积分兑换订单控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-25, Javi
 * @request string $points_order_id 兑换订单编号
 * @request int $points_user_id 兑换会员id
 * @request string $points_addtime 兑换订单生成时间
 * @request string $points_payment_time 支付(付款)时间
 * @request string $points_shipping_time 配送时间
 * @request string $points_order_tracking_number 物流单号
 * @request string $express_id 物流公司id
 * @request string $points_order_endtime 订单完成时间
 * @request int $points_order_points 兑换总积分
 * @request float $points_order_amount 兑换订单总金额
 * @request int $points_order_shipping_type 运费承担方式(ENUM):0-表示平台;1-表示买家
 * @request float $points_order_shipping_fee 运费金额
 * @request string $points_order_message 订单留言
 * @request int $points_order_state 订单状态(ENUM):1-(已下单，等待发货);2-(已发货，等待收货);3-(确认收货)4(取消)
 */
class Points_OrderCtl extends AdminController
{
    /**
     * 积分兑换订单首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 积分兑换订单管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

}
