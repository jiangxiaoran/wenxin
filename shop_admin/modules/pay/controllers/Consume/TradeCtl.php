<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 交易订单-强调唯一订单-充值则先创建充值订单控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2016-11-15, Javi
 * @request int $consume_trade_id 交易订单id
 * @request string $order_id 商户订单id
 * @request int $buyer_id 买家id
 * @request int $seller_id 卖家id
 * @request int $order_state_id 订单状态
 * @request int $trade_type_id 交易类型
 * @request int $payment_channel_id 支付渠道
 * @request int $app_id app_id
 * @request int $server_id 服务器id
 * @request int $trade_type 交易类型:1-担保交易;  2-直接交易
 * @request float $order_payment_amount 总付款额度: trade_payment_amount + trade_payment_money + trade_payment_recharge_card + trade_payment_points
 * @request float $trade_payment_amount 实付金额:在线支付金额
 * @request float $trade_payment_money 余额支付
 * @request float $trade_payment_recharge_card 充值卡余额支付
 * @request float $trade_payment_points 积分支付
 * @request float $trade_discount 折扣优惠
 * @request float $trade_amount 总额虚拟:trade_order_amount + trade_discount
 * @request string $trade_date 年-月-日
 * @request int $trade_year 年
 * @request int $trade_month 月
 * @request int $trade_day 日
 * @request string $trade_title 标题
 * @request string $trade_desc 描述
 * @request string $trade_remark 备注
 * @request string $trade_create_time 创建时间
 * @request string $trade_pay_time 付款时间
 * @request string $trade_finish_time 结束时间
 * @request int $trade_delete 是否删除
 */
class Consume_TradeCtl extends PayAdminController
{
    /**
     * 交易订单-强调唯一订单-充值则先创建充值订单首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 交易订单-强调唯一订单-充值则先创建充值订单管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
    
    /**
     * 交易订单-强调唯一订单-充值则先创建充值订单管理界面
     *
     * @access public
     */
    public function offlinePay()
    {
        $user_id = i('user_id');
    
        $_POST['user_id'] = $user_id;
        
        $data = $this->getUrl('Payment_Channel', 'resource', 'pay');

        $this->render('manage', $data['data']);
    }

    public function pushlist()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 99999999); //每页记录条数
        $sort = grid_sort();
        $column_row = array();

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            if ($store_id = Zero_Perm::getStoreId())
            {
                $column_row['store_id'] = $store_id;
            }

            if ($chain_id = Zero_Perm::getChainId())
            {
                $column_row['chain_id'] = $chain_id;
            }
        }

        if ($buyer_id = s("buyer_id"))
        {
            $column_row['order_id'] = $buyer_id;
        }

        if ($trade_is_paid = s("trade_is_paid"))
        {
            $column_row['trade_is_paid'] = $trade_is_paid;
        }

        if($start_datetime = s('start_datetime')){
            $column_row['trade_create_time:>='] = $start_datetime;
        }

        if($end_datetime = s('end_datetime')){
            $column_row['trade_create_time:<='] = $end_datetime;
        }


        $data = Consume_TradeModel::getInstance()->getLists($column_row, $sort, $page, $rows);
        $data['items'] = User_InfoModel::fixUserAvatar($data['items']);
        $order_ids  = array_column($data['items'], 'order_id');
        $res=Order_BaseModel::getInstance()->get($order_ids);

        if (i('export', 0) === 1) {
            /*$filename = "Order export";
            header("Content-type: application/vnd.ms-excel; charset=utf-8");
            header("Content-Disposition: attachment; filename=$filename.xls");*/

            $arr1 = [
                "3010" => "未付款",
                "3011" => "待付款审核",
                "3012" => "部分付款",
                "3013" => "已付款"
            ];

            $arr2 = [
                "2010" => "待付款",
                "2011" => "待订单审核",
                "2013" => "待财务审核",
                "2020" => "待配货/待出库审核",
                "2030" => "待发货",
                "2040" => "已发货/待收货确认",
                "2060" => "已完成/已签收",
                "2070" => "已取消/已作废"
            ];

            $arr3 = [
                "1201" => "购物",
                "1202" => "转账",
                "1203" => "充值",
                "1204" => "提现",
                "1205" => "销售",
                "1206" => "佣金"
            ];

            $doc[] = ['交易订单id', '标题', '商户订单id', '买家姓名', '支付状态', '订单状态', '交易类型', '交易模式', '实付金额', '余额支付','充值卡余额支付', '积分支付', '信用支付', '红包支付','折扣优惠', '年-月-日','备注', '创建时间'];
            foreach ($data['items'] as $k => $one) {
                if($one['order_id']==$res[$one['order_id']]['order_id'])
                {
                    $order_state_id= $res[$one['order_id']]['order_state_id'];
                }else{
                    $order_state_id = $one['order_state_id'];
                }

                $doc[] = [
                    $one['consume_trade_id'],
                    $one['trade_title'],
                    $one['order_id'],
                    $one['buyer_nickname'],
                    $arr1[$one['trade_is_paid']],
                    $arr2[$order_state_id],
                    $arr3[$one['trade_type_id']],
                    $one['trade_mode_id'] == 1 ? '担保交易' : '直接交易',
                    $one['trade_payment_amount'],
                    $one['trade_payment_money'],
                    $one['trade_payment_recharge_card'],
                    $one['trade_payment_points'],
                    $one['trade_payment_credit'],
                    $one['trade_payment_redpack'],
                    $one['trade_discount'],
                    $one['trade_date'],
                    $one['trade_remark'],
                    $one['trade_create_time']
                ];
            }

            Tool_Excel::header_file($doc, '订单收款统计.xls', '订单收款统计');
            exit();
        }

        for($i=0;$i<count($data['items']);$i++)
        {
            if($data['items'][$i]['order_id']==$res[$data['items'][$i]['order_id']]['order_id'])
            {
                $data['items'][$i]['order_state_id']= $res[$data['items'][$i]['order_id']]['order_state_id'];
            }
        }

        $this->render('pay', $data);
    }

}
