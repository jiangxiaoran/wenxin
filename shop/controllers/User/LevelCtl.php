<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class User_LevelCtl extends UserCenterController
{
    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        Zero_Perm::checkLogin(true);
    }

    //会员等级信息，获取付费的基础数据信息
    public function getUserLevelData()
    {
        $user_id = Zero_Perm::getUserId();

        $user_level_rows = Base_UserLevelModel::getInstance()->find(['show_status'=>1],['user_level_id'=>'ASC']);
        $user_level_rows = array_values($user_level_rows);

        $data_level_rows = array();
        foreach($user_level_rows as $key=>$value){

            $monthly_fee   = $value['monthly_fee'];
            $quarterly_fee = $value['quarterly_fee'];
            $half_year_fee = $value['half_year_fee'];
            $annual_fee    = $value['annual_fee'];

            $data_level_rows[$key]['user_level_id']    = $value['user_level_id'];
            $data_level_rows[$key]['user_level_name']  = $value['user_level_name'];
            $data_level_rows[$key]['user_level_rate']  = $value['user_level_rate'];


            $data_level_rows[$key]['items'][0]['id']    = $value['user_level_id']."-monthly_fee";
            $data_level_rows[$key]['items'][0]['money'] = $monthly_fee;
            $data_level_rows[$key]['items'][0]['name']  = "月";

            $data_level_rows[$key]['items'][1]['id']    = $value['user_level_id']."-quarterly_fee";
            $data_level_rows[$key]['items'][1]['money'] = $quarterly_fee;
            $data_level_rows[$key]['items'][1]['name']  = "季度";

            $data_level_rows[$key]['items'][2]['id']    = $value['user_level_id']."-half_year_fee";
            $data_level_rows[$key]['items'][2]['money'] = $half_year_fee;
            $data_level_rows[$key]['items'][2]['name']  = "半年";

            $data_level_rows[$key]['items'][3]['id']    = $value['user_level_id']."-annual_fee";
            $data_level_rows[$key]['items'][3]['money'] = $annual_fee;
            $data_level_rows[$key]['items'][3]['name']  = "年";

        }


        $this->render('default', $data_level_rows);
    }


    /**
     * 购买vip会员
     *
     * @access public
     */
    public function addVipOrder()
    {
        $user_level_id_str  = s('user_level_id');
        $user_id        = Zero_Perm::getUserId();

        $user_level_str = explode("-",$user_level_id_str);

        $user_level_id  = $user_level_str[0];
        $pay_period      = $user_level_str[1];
        if($pay_period == "")
        {
            throw new Exception("参数有误");
        }

        $period_type = 0;    //周期类型
        if($pay_period == "monthly_fee") {
            $period_type = 1;
        }else if($pay_period == "quarterly_fee"){
            $period_type = 2;
        }else if($pay_period == "half_year_fee"){
            $period_type = 3;
        }else if($pay_period == "annual_fee"){
            $period_type = 4;
        }


        $user_level_row = Base_UserLevelModel::getInstance()->getOne($user_level_id);
        $payMoney       = $user_level_row[$pay_period];

        if($payMoney == 0)
        {
            throw new Exception("金额有误");
        }

        $user_base_row         = User_BaseModel::getInstance()->getOne($user_id);
        $current_user_level_id = $user_base_row['user_level_id'];

        //之前已经是会员
        if($current_user_level_id != 0)
        {
            //之间的会员是否到期
            $current_user_level_end_time = $user_base_row['due_time'];
            if (empty($current_user_level_end_time) || $current_user_level_end_time === '0000-00-00 00:00:00') {
                $due_timestamp = 0;
            } else {
                $due_timestamp = strtotime($current_user_level_end_time) ?: 0;
            }

            $time = get_time();
            //之前的会员已经到期，可以随意选择其他会员升级
            if($due_timestamp <= $time){

            }else{
                //之前的身份类型没有到期，更新的身份只能是之前的
                if($user_level_id != $current_user_level_id){
                    $msg_str = "您的会员身份未到期，仅可以选择原有的身份类型延长有效期";
                    throw new Exception($msg_str);
                }
            }

        }



        $order_id  = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-', "LV", date('Ymd')));

        //或者通过API
        $consume_trade_row['order_id']                    = $order_id; // 商户订单id
        $consume_trade_row['buyer_id']                    = $user_id; // 买家id
        $consume_trade_row['seller_id']                   = '10001'; // 卖家id
        $consume_trade_row['store_id']                    = 0; // 卖家id
        $consume_trade_row['order_state_id']              = StateCode::ORDER_STATE_WAIT_PAY; // 订单状态
        $consume_trade_row['trade_is_paid']               = StateCode::ORDER_PAID_STATE_NO; // 未支付
        $consume_trade_row['trade_type_id']               = StateCode::TRADE_TYPE_VIP; // 交易类型
        $consume_trade_row['payment_channel_id']          = 0; // 支付渠道
        $consume_trade_row['app_id']                      = 0; // app_id
        $consume_trade_row['server_id']                   = 0; // 服务器id
        $consume_trade_row['trade_mode_id']               = 1; // 交易类型:1-担保交易;  2-直接交易
        $consume_trade_row['order_payment_amount']        = $payMoney; // 总付款额度: trade_payment_amount + trade_payment_money + trade_payment_recharge_card + trade_payment_points
        $consume_trade_row['trade_payment_amount']        = $payMoney; // 实付金额:在线支付金额
        $consume_trade_row['trade_payment_money']         = 0; // 余额支付
        $consume_trade_row['trade_payment_recharge_card'] = 0; // 充值卡余额支付
        $consume_trade_row['trade_payment_points']        = 0; // 积分支付
        $consume_trade_row['trade_payment_credit']        = 0; // 信用支付
        $consume_trade_row['trade_payment_redpack']       = 0; // 红包支付
        $consume_trade_row['trade_discount']              = 0; // 折扣优惠
        $consume_trade_row['trade_amount']                = $payMoney; // 总额虚拟:trade_order_amount + trade_discount
        $consume_trade_row['trade_date']                  = date('Y-m-d'); // 年-月-日
        $consume_trade_row['trade_year']                  = date('Y'); // 年
        $consume_trade_row['trade_month']                 = date('n'); // 月
        $consume_trade_row['trade_day']                   = date('j'); // 日
        $consume_trade_row['trade_title']                 = '会员等级升级'; // 标题
        $Consume_TradeModel = Consume_TradeModel::getInstance();
        $flag               = $Consume_TradeModel->add($consume_trade_row);


        $user_row                      = Zero_Perm::getUserRow();
        $order_row = array();
        $order_row['order_id']         = $order_id;
        $order_row['user_level_id']    = $user_level_id;
        $order_row['item_id']          = $user_level_id_str;
        $order_row['item_name']        = "升级会员等级，付费：".$payMoney;
        $order_row['period_type']      = $period_type;
        $order_row['user_id']          = $user_id;
        $order_row['user_mobile']        = $user_row['user_account'];
        $order_row['user_nickname']    = $user_row['user_nickname'];
        $order_row['price']            = $payMoney;
        $order_row['uptime_time']      = get_datetime();
        $order_row['create_time']      = get_datetime();
        $order_row['status']           = 1;

        $User_LevelOrderModel = new User_LevelOrderModel();
        $flag1 = $User_LevelOrderModel->add($order_row);

        if ($flag&&$flag1)
        {
            $msg    = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg    = __('操作失败');
            $status = 250;
        }

        $data['pay_sn'] = $order_id;
        $data['payMoney'] = $payMoney;

        $this->render('pay', $data, $msg, $status);
    }



    
}
?>