<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 交易订单-强调唯一订单-充值则先创建充值订单模型
 *
 * @category   Framework
 * @package    Model
 * @author     Xinze <i@xinze.me>
 * @copyright  Copyright (c) 2017-06-23, Xinze
 * @version    1.0
 * @todo
 */
class Consume_TradeModel extends Zero_Model
{
    public $_cacheName       = 'consume';
    public $_tableName       = 'consume_trade';
    public $_tablePrimaryKey = 'consume_trade_id';
    public $_useCache        = false;
    static $message = "" ;//提示消息

    public $fieldType = array();

	/**
	 *  默认key = $this->_tableName . '_cond'
	 * @access public
	 */
	public $_multiCond = array(
		'consume_trade_cond'=>array(
		    'order_id'=>null,
            'store_id'=>null,
            'chain_id' => null,
            'buyer_id'=>null,
            'trade_type_id'=>null,
            'user_id'=>null,
            'trade_is_paid'=>null,
            'billno' => null ,
            'allinpay_order_id' => null,
            'trade_create_time' => null
		)
	);

    public $_validateRules = array('integer'=>array('consume_trade_id', 'buyer_id', 'store_id', 'seller_id', 'trade_is_paid', 'order_state_id', 'trade_type_id', 'payment_channel_id', 'app_id', 'server_id', 'trade_mode_id', 'trade_year', 'trade_month', 'trade_day', 'trade_delete'), 'numeric'=>array('order_payment_amount', 'trade_payment_amount', 'trade_payment_money', 'trade_payment_recharge_card', 'trade_payment_points', 'trade_payment_credit', 'trade_payment_redpack', 'trade_discount', 'trade_amount'), 'date'=>array('trade_date', 'trade_create_time', 'trade_pay_time', 'trade_finish_time'));

    public $_validateLabels= array();


    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='pay', &$user=null)
    {
        $this->_useCache  = false;

        $this->_tabelPrefix  = TABLE_PAY_PREFIX;
        parent::__construct($db_id, $user);
    }

    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort  排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);

		return $data;
	}

	/**
	 * 根据订单号读取信息
	 *
	 * @param  int $order_id 订单id
	 * @return array $rows 返回的查询内容
	 * @access public
	 */
	public function getTradeByOrderId($order_id)
	{
		$cond_row = array('order_id'=>$order_id);
        
        $row = $this->findOne($cond_row);
        
		return $row;
	}
    
    
    /**
     * 各种额度支付变化
     *
     * @param  array $trade_rows 订单信息
     * @param  int $money 余额支付
     * @param  int $recharge_card 充值卡支付
     * @param  int $points 积分支付,此处为积分转换的支付额度。
     * @param  int $credit 信用支付
     * @param  int $redpack 红包支付
     * @return bool  处理结果
     * @access public
     */
    public function processOfflinePay($trade_rows, $money=0, $recharge_card=0, $points=0, $credit=0, $redpack=0,$offmoney=0)
    {

        $money = max(0, $money);
        $recharge_card = max(0, $recharge_card);
        $points = max(0, $points);
        $credit = max(0, $credit);
        $redpack = max(0, $redpack);
        
        
        
        $flag_row = array();
        $time = time();
        
        $paid_order_id_row = array();
        $part_paid_order_id_row = array();
        
        //积分抵扣，暂时忽略，不涉及此处支付。
        //按照次序，依次支付。
        foreach ($trade_rows as $trade_row)
        {
            $order_id  = $trade_row['order_id'];
            $user_id   = $trade_row['buyer_id'];
            $seller_id = $trade_row['seller_id'];
            $store_id  = $trade_row['store_id'];
             
            
            // 支付方式   1305 线下付款的
            $payment_type_id = $trade_row['payment_type_id'];
            if($payment_type_id == StateCode::PAYMENT_TYPE_OFFLINE){
               $offmoney = 1;
            }else{
                $offmoney = 0;
            }


           
            
            if (!$seller_id)
            {
                throw new Exception(__('卖家信息有误'));
            }
    
    
            if (!$user_id)
            {
                throw new Exception(__('买家信息有误'));
            }
    
    
           
    
            //判断当前余额
            $user_resource_row = User_ResourceModel::getInstance()->getOne($user_id);

            if ($user_resource_row['user_money'] <= 0)
            {
                $money = 0;
            }
            else
            {
                //判断是否够用。
                $money = min($user_resource_row['user_money'], $money);
            }


            if ($user_resource_row['user_recharge_card'] <= 0)
            {
                $recharge_card = 0;
            }
            else
            {
                //判断是否够用。
                $recharge_card = min($user_resource_row['user_recharge_card'], $recharge_card);
            }




            if ($user_resource_row['user_points'] <= 0)
            {
                $points = 0;
            }
            else
            {
                //判断积分是否够用。
                $points = min($user_resource_row['user_points'] * Base_ConfigModel::getConfig('points_vaue_rate', 100), $points);
            }
    
            if ($user_resource_row['user_credit'] <= 0)
            {
                $credit = 0;
            }
            else
            {
                //判断是否够用。
                $credit = min($user_resource_row['user_credit'], $credit);
            }
    
            if ($user_resource_row['user_redpack'] <= 0)
            {
                $redpack = 0;
            }
            else
            {
                //判断是否够用。
                $redpack = min($user_resource_row['user_redpack'], $redpack);
            }
            $Order_BaseModel = new Order_BaseModel();
            $order_base = $Order_BaseModel->getOne($trade_row['order_id']);
            if($order_base['is_pre']&&$order_base['pre_status']==1){
                //付尾款
                if($order_base['is_expand']==1){
                    $trade_row['trade_payment_amount'] =$trade_row['order_payment_amount']-$order_base['expand_price'];
                }else{
                    $trade_row['trade_payment_amount'] = $order_base['balance_price'];
                }
               
            }
            
            //当前订单需要支付额度
            $trade_payment_amount = $trade_row['trade_payment_amount'];
           
            $waiting_payment_amount  = $trade_payment_amount;

            if ($waiting_payment_amount && ($money || $recharge_card || $points || $credit || $redpack || $offmoney))
            {
                //
                //写入流水
                $consume_record_rows = array();
                $seller_consume_record_rows = array();
                // 充值卡流水
                $card_consume_record_rows = array();
                
                $consume_record_row = array();
                //$consume_record_row['consume_record_id'] = date('ymd');
                $consume_record_row['order_id'] = $order_id;
                $consume_record_row['user_id']  = $user_id;
                $consume_record_row['user_nickname']  = @$user_nickname;
                $consume_record_row['record_date']  = date('Y-m-d', $time);
    
                $consume_record_row['record_year']  = date('Y', $time);
                $consume_record_row['record_month']  = date('n', $time);
                $consume_record_row['record_day']  = date('j', $time);
    
                $consume_record_row['record_title']  = $trade_row['trade_title'];
                //$consume_record_row['record_desc']  = $trade_row['trade_title'];
                $consume_record_row['record_time']  = date('Y-m-d H:i:s', $time);
                 $consume_trades=Consume_TradeModel::getInstance()->findOne(array('order_id'=>$order_id));
                 if($consume_trades)
                 {
                  $consume_record_row['chain_id']=$consume_trades['chain_id'];
                 }else
                 {
                  $consume_record_row['chain_id']=0;  
                 }
               
                $trade_data = array();
                $resource_data = array();
                $seller_resource_data = array();
    
                //余额支付
                if ($money>0 && $waiting_payment_amount>0)
                {
                    
                    $consume_record_row['payment_met_id']  = PaymentModel::PAYMENT_MET_MONEY;
                    //订单支付完成
                    
                    if(isset($_POST["paymentchannelcode"]) && $_POST["paymentchannelcode"]){
                        // 支付渠道编码，区分支付宝，微信，其他的.......
                         $consume_record_row["payment_channel_code"] =  $_POST["paymentchannelcode"] ;
                    }
                

                    $money = number_format($money,'2',".","");
                    $waiting_payment_amount = number_format($waiting_payment_amount,'2',".","");




                    $aaa['moeny'] = $money;
                    $aaa['waiting_payment_amount'] = $waiting_payment_amount;
                    
                    if ( $money>= $waiting_payment_amount)
                    {
                        
                        $trade_data['trade_payment_amount'] = $trade_row['trade_payment_amount'] - $waiting_payment_amount;
                        $trade_data['trade_payment_money'] =  $trade_row['trade_payment_money'] + $waiting_payment_amount;
                        $resource_data['user_money'] = - $waiting_payment_amount;
                        
                        //扣除流水
                        $consume_record_row['record_money']  = -$waiting_payment_amount;
                        
                        //订单支付完成
                        $money = $money - $waiting_payment_amount;
                        $waiting_payment_amount = 0;
    
                    }
                    else
                    {
                       
                        $trade_data['trade_payment_amount'] = $trade_row['trade_payment_amount'] - $money;
                        $trade_data['trade_payment_money'] =  $trade_row['trade_payment_money'] + $money;
                        $resource_data['user_money'] = - $money;
    
                        //扣除流水
                        $consume_record_row['record_money']  = -$money;
                        
                        //订单未完成
                        $waiting_payment_amount = $waiting_payment_amount - $money;
                        $money = 0;
                    }
    
    
                    $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_SHOPPING;
                    $consume_record_row['user_id']  = $user_id;
                    $consume_record_row['user_nickname']  = @$user_nickname;
                    $consume_record_row['record_enable']  = "1"; // 有效的
                    $consume_record_rows[] = $consume_record_row;
                    
                    //卖家流水记录
                    $consume_record_row['user_id']  = $seller_id;
                    $consume_record_row['user_nickname']  = @$seller_nickname;
                    $consume_record_row['record_enable']  = "1"; // 冻结记录 2   ， 有效的 1

                    $consume_record_row['system_account_type']  = 2; // 1 账户余额 2冻结账户记录信息
    
    
                    if ($waiting_payment_amount <= 0)
                    {
                        $consume_record_row['record_money']  = -$consume_record_row['record_money'] ; //佣金平台获取。 是否需要加入一个统计字段中？
                        $consume_record_row['record_commission_fee']  = $trade_row['order_commission_fee']; //佣金平台获取
                    }
                    else
                    {
                        $consume_record_row['record_money'] = -$consume_record_row['record_money'];
                        $consume_record_row['record_commission_fee']  = 0; //佣金平台获取
                    }
                    
                    $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_SALES;
                    $seller_consume_record_rows[] = $consume_record_row;

                }
    
                //充值卡支付
                if ($recharge_card>0 && $waiting_payment_amount>0)
                {
                    $consume_record_row['payment_met_id']  = PaymentModel::PAYMENT_MET_RECHARGE_CARD;
                    
                    if ($recharge_card >= $waiting_payment_amount)
                    {
                        $trade_data['trade_payment_amount'] = $trade_row['trade_payment_amount'] - $waiting_payment_amount;
                        $trade_data['trade_payment_recharge_card'] =  $trade_row['trade_payment_recharge_card'] + $waiting_payment_amount;
                        $resource_data['user_recharge_card'] = - $waiting_payment_amount;
                        
                        //扣除流水
                        $consume_record_row['record_money']  = -$waiting_payment_amount;
                        
                        //订单支付完成
                        $recharge_card = $recharge_card - $waiting_payment_amount;
                        $waiting_payment_amount = 0;
                        
                    }
                    else
                    {


                        $trade_data['trade_payment_amount'] = $trade_row['trade_payment_amount'] - $recharge_card;
                        $trade_data['trade_payment_recharge_card'] =  $trade_row['trade_payment_recharge_card'] + $recharge_card;
                        $resource_data['user_recharge_card'] = - $recharge_card;
                        
                        //扣除流水
                        $consume_record_row['record_money']  = - $recharge_card;;
                        
                        //订单未完成
                        $waiting_payment_amount = $waiting_payment_amount - $recharge_card;
                        $recharge_card = 0;
    
                    }
    
                    $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_SHOPPING;
                    $consume_record_row['user_id']  = $user_id;
                    $consume_record_row['user_nickname']  = @$user_nickname;
                    $consume_record_row['system_account_type']  = 3; // 1 账户余额 2冻结账户记录信息 3 充值卡支付的

                    // $consume_record_rows[] = $consume_record_row;

                    $consume_record_rows = [] ;
                    //充值卡流水记录信息 分类记录流水
                    $card_consume_record_item = [] ;
                    $card_consume_record_item["user_id"] = $user_id;
                    $card_consume_record_item["record_money"] = $consume_record_row['record_money'];
                    $card_consume_record_rows[] =  $card_consume_record_item ;


                    
                    //卖家流水记录
                    $consume_record_row['user_id']  = $seller_id;
                    $consume_record_row['user_nickname']  = @$seller_nickname;

                    $consume_record_row['system_account_type']  = 2; // 1冻结账户记录信息
                    
                    if ($waiting_payment_amount <= 0)
                    {
                        $consume_record_row['record_money']  = -$consume_record_row['record_money'] ; //佣金平台获取。 是否需要加入一个统计字段中？
                        $consume_record_row['record_commission_fee']  = $trade_row['order_commission_fee']; //佣金平台获取
                    }
                    else
                    {
                        $consume_record_row['record_money'] = -$consume_record_row['record_money'];
                        $consume_record_row['record_commission_fee']  = 0; //佣金平台获取
                    }
                    
                    $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_SALES;
                    $seller_consume_record_rows[] = $consume_record_row;
                }
    
    
                //积分支付
                if ($points>0 && $waiting_payment_amount>0)
                {
                    $consume_record_row['payment_met_id']  = PaymentModel::PAYMENT_MET_POINTS;

                    //todo 判断积分是否够用。
                    if ($points >= $waiting_payment_amount)
                    {
                        $trade_data['trade_payment_amount'] = $trade_row['trade_payment_amount'] - $waiting_payment_amount;
                        $trade_data['trade_payment_points'] =  $trade_row['trade_payment_points'] + $waiting_payment_amount;
                        $resource_data['user_points'] =  - $waiting_payment_amount / Base_ConfigModel::getConfig('points_vaue_rate', 100); //扣除买家积分，积分和钱的比例
    
                        //扣除流水
                        $consume_record_row['record_money']  = -$waiting_payment_amount;
                        
                        //订单支付完成
                        $points = $points - $waiting_payment_amount;
                        $waiting_payment_amount = 0;
                    }
                    else
                    {
                        $trade_data['trade_payment_amount'] = $trade_row['trade_payment_amount'] - $points;
                        $trade_data['trade_payment_points'] =  $trade_row['trade_payment_points'] + $points;
                        $resource_data['user_points'] =  - $points / Base_ConfigModel::getConfig('points_vaue_rate', 100); //扣除买家积分，积分和钱的比例
                        
                        //扣除流水
                        $consume_record_row['record_money']  = - $points;;
                        
                        //订单未完成
                        $waiting_payment_amount = $waiting_payment_amount - $points;
                        $points = 0;
    
                    }
    
                    $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_SHOPPING;
                    $consume_record_row['user_id']  = $user_id;
                    $consume_record_row['user_nickname']  = @$user_nickname;
                    $consume_record_rows[] = $consume_record_row;
                    
                    //卖家流水记录
                    $consume_record_row['user_id']  = $seller_id;
                    $consume_record_row['user_nickname']  = @$seller_nickname;
                    $consume_record_row['system_account_type']  = 2; // 2冻结账户记录信息
    
                    if ($waiting_payment_amount <= 0)
                    {
                        $consume_record_row['record_money']  = -$consume_record_row['record_money'] ; //佣金平台获取。 是否需要加入一个统计字段中？
                        $consume_record_row['record_commission_fee']  = $trade_row['order_commission_fee']; //佣金平台获取
                    }
                    else
                    {
                        $consume_record_row['record_money'] = -$consume_record_row['record_money'];
                        $consume_record_row['record_commission_fee']  = 0; //佣金平台获取
                    }
                    
                    $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_SALES;
                    $seller_consume_record_rows[] = $consume_record_row;
                }
    
                //信用支付
                if ($credit>0 && $waiting_payment_amount>0)
                {
                    $consume_record_row['payment_met_id']  = PaymentModel::PAYMENT_MET_CREDIT;
                    
                    
                    if ($credit >= $waiting_payment_amount)
                    {
    
                        $trade_data['trade_payment_amount'] = $trade_row['trade_payment_amount'] - $waiting_payment_amount;
                        $trade_data['trade_payment_credit'] =  $trade_row['trade_payment_credit'] + $waiting_payment_amount;
                        $resource_data['user_credit'] = - $waiting_payment_amount;
    
                        //扣除流水
                        $consume_record_row['record_money']  = -$waiting_payment_amount;
                        
                        //订单支付完成
                        $credit = $credit - $waiting_payment_amount;
                        $waiting_payment_amount = 0;
    
                    }
                    else
                    {
    
                        $trade_data['trade_payment_amount'] = $trade_row['trade_payment_amount'] - $credit;
                        $trade_data['trade_payment_credit'] =  $trade_row['trade_payment_credit'] + $credit;
                        $resource_data['user_credit'] = - $credit;
                        
                        //扣除流水
                        $consume_record_row['record_money']  = - $credit;
                        
                        //订单未完成
                        $waiting_payment_amount = $waiting_payment_amount - $credit;
                        $credit = 0;
    
                    }
    
                    $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_SHOPPING;
                    $consume_record_row['user_id']  = $user_id;
                    $consume_record_row['user_nickname']  = @$user_nickname;
                    $consume_record_rows[] = $consume_record_row;
                    
                    //卖家流水记录
                    $consume_record_row['user_id']  = $seller_id;
                    $consume_record_row['user_nickname']  = @$seller_nickname;
                    $consume_record_row['system_account_type']  = 2; // 2冻结账户记录信息
    
                    if ($waiting_payment_amount <= 0)
                    {
                        $consume_record_row['record_money']  = -$consume_record_row['record_money'] ; //佣金平台获取。 是否需要加入一个统计字段中？
                        $consume_record_row['record_commission_fee']  = $trade_row['order_commission_fee']; //佣金平台获取
                    }
                    else
                    {
                        $consume_record_row['record_money'] = -$consume_record_row['record_money'];
                        $consume_record_row['record_commission_fee']  = 0; //佣金平台获取
                    }
                    
                    $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_SALES;
                    $seller_consume_record_rows[] = $consume_record_row;
                }
                
                //红包支付
                if ($redpack>0 && $waiting_payment_amount>0)
                {
                    $consume_record_row['payment_met_id']  = PaymentModel::PAYMENT_MET_REDPACK;
                    
                    
                    if ($redpack >= $waiting_payment_amount)
                    {
    
                        $trade_data['trade_payment_amount'] = $trade_row['trade_payment_amount'] - $waiting_payment_amount;
                        $trade_data['trade_payment_redpack'] =  $trade_row['trade_payment_redpack'] + $waiting_payment_amount;
                        $resource_data['user_redpack'] = - $waiting_payment_amount;
                        
                        //扣除流水
                        $consume_record_row['record_money']  = -$waiting_payment_amount;
                        
                        //订单支付完成
                        $redpack = $redpack - $waiting_payment_amount;
                        $waiting_payment_amount = 0;
    
                    }
                    else
                    {
                        $trade_data['trade_payment_amount'] = $trade_row['trade_payment_amount'] - $redpack;
                        $trade_data['trade_payment_redpack'] =  $trade_row['trade_payment_redpack'] + $redpack;
                        $resource_data['user_redpack'] = - $redpack;
                        //扣除流水
                        $consume_record_row['record_money']  = -$redpack;
                        
                        //订单未完成
                        $waiting_payment_amount = $waiting_payment_amount - $redpack;
                        $redpack = 0;
    
                    }
    
                    $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_SHOPPING;
                    $consume_record_row['user_id']  = $user_id;
                    $consume_record_row['user_nickname']  = @$user_nickname;
                    $consume_record_rows[] = $consume_record_row;
    
                    //卖家流水记录
                    $consume_record_row['user_id']  = $seller_id;
                    $consume_record_row['user_nickname']  = @$seller_nickname;

                    $consume_record_row['system_account_type']  = 2; // 2冻结账户记录信息
                    
                    if ($waiting_payment_amount <= 0)
                    {
                        $consume_record_row['record_money']  = -$consume_record_row['record_money']; //佣金平台获取。 是否需要加入一个统计字段中？
                        $consume_record_row['record_commission_fee']  = $trade_row['order_commission_fee']; //佣金平台获取
                    }
                    else
                    {
                        $consume_record_row['record_money'] = -$consume_record_row['record_money'];
                        $consume_record_row['record_commission_fee']  = 0; //佣金平台获取
                    }
                    
                    $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_SALES;
                    $seller_consume_record_rows[] = $consume_record_row;
                }
                
                
                

                // 如果是线下支付
                if($offmoney){
                  

                   $consume_record_row['payment_met_id']  = PaymentModel::PAYMENT_MET_MONEY;
                    //订单支付完成
                    $trade_data['order_state_id'] = StateCode::ORDER_STATE_WAIT_PAID ; // 已付款
                  


                    $resource_data['user_money'] = - $waiting_payment_amount;
                        
                    //订单支付完成
                     //卖家流水记录
                    $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_SHOPPING;
                    $consume_record_row['user_id']  = $seller_id;
                    $consume_record_row['user_nickname']  = @$seller_nickname;
                    $consume_record_row['record_enable']  = "1"; // 冻结记录 2   ， 有效的 1
                    $consume_record_row['record_money']  = $waiting_payment_amount; //佣金平台获取。 是否需要加入一个统计字段中？
                    $consume_record_row['record_commission_fee']  = $trade_row['order_commission_fee']; //佣金平台获取
                    $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_SALES;
                    $consume_record_row['system_account_type']  = 2; // 1冻结账户记录信息
                    $seller_consume_record_rows[] = $consume_record_row;

                    $waiting_payment_amount = 0 ;



                }
               






                
                if ($waiting_payment_amount <= 0)
                {
                    //订单处理
                    //更改订单状态, 可以完成订单支付状态
                    $trade_data['trade_is_paid'] = StateCode::ORDER_PAID_STATE_YES;
                    $paid_order_id_row[] = $order_id;
    
    
                    //支付佣金
                    if ($waiting_payment_amount <= 0)
                    {
                        //平台佣金总额
                        /********
                        $plantform_resource_row = array();
                        $plantform_resource_row['plantform_resource_id'] = time();
                        $plantform_resource_row['plantform_commission_fee'] = $trade_row['order_commission_fee'];
                        $flag_row[] = Plantform_ResourceModel::getInstance()->add($plantform_resource_row);
                        ******/
                        // 平台的佣金记录
                        if($trade_row['order_commission_fee'] >0){
                            $plantform_consume_record_row = $consume_record_row ;
                            $plantform_consume_record_row["user_id"] = PLANTFORM_UID;
                            $plantform_consume_record_row["user_nickname"] = "admin";
                            $plantform_consume_record_row["record_money"] = $trade_row['order_commission_fee'];
                            $plantform_consume_record_row["record_commission_fee"] = 0 ;
                            $plantform_consume_record_row["trade_type_id"] =  StateCode::TRADE_TYPE_COMMISSION ; // 佣金类型
                            $plantform_consume_record_row["record_enable"] = 1 ; // 1 有效的  2 冻结的
                            $plantform_consume_record_row["record_title"] =  $plantform_consume_record_row["record_title"]."【交易佣金】";
                            $plantform_consume_record_row['system_account_type']  = 2; // 2冻结账户记录信息
                            $flag_row[] = Consume_RecordModel::getInstance()->add($plantform_consume_record_row);
                            // 平台冻结资金增加
                            $platform_resource_data = array();
                            $platform_resource_data['user_money_frozen'] = $plantform_consume_record_row["record_money"] ;
                            $flag_row[] = User_ResourceModel::getInstance()->edit( $plantform_consume_record_row["user_id"], $platform_resource_data, true);
                        }

                    }
                }
                else
                {
                    //部分支付
                    $trade_data['trade_is_paid'] = StateCode::ORDER_PAID_STATE_PART;
                    $part_paid_order_id_row[] = $order_id;
                }
                 

                if($offmoney){
                   // 线下支付，买家不写流水记录
                   


                }else{


                    //买家数据账户余额
                    if ($consume_record_rows)
                    {
                        //file_put_contents('88.txt','2:'.json_encode($consume_record_rows).PHP_EOL,FILE_APPEND);
                        $flag_row[] = Consume_RecordModel::getInstance()->add($consume_record_rows);
                    }
                    // 充值卡支付的记录信息
                    if($card_consume_record_rows){
                        $flag_row[] = Consume_RechargeCardRecordModel::getInstance()->addBatchRecords($card_consume_record_rows);
                    }

                    $flag_row[] = User_ResourceModel::getInstance()->edit($user_id, $resource_data, true); //where

                }


                //卖家数据, 卖家金钱进入冻结收益中? 其它的支付方式，收益通过其它方式结算。 卖家可以通过trade记录统计
                //预存款支付影响
                if (isset($resource_data['user_money']))
                {
                    //流水记录
                    if ($seller_consume_record_rows)
                    {
                        //file_put_contents('88.txt','3:'.json_encode($seller_consume_record_rows).PHP_EOL,FILE_APPEND);
                        $flag_row[] = Consume_RecordModel::getInstance()->add($seller_consume_record_rows);
                    }

                  

                    // - - 为加
                    
                    /****
                    if ($waiting_payment_amount <= 0)
                    {
                        $seller_resource_data['user_money'] = -$resource_data['user_money'] - $trade_row['order_commission_fee'];
                    }
                    else
                    {
                        $seller_resource_data['user_money'] = -$resource_data['user_money'];
                    }

                    $flag_row[] = User_ResourceModel::getInstance()->edit($seller_id, $seller_resource_data, true);
                    ****/

                     // 付完了款以后
                    // 商家冻结资金增加 , 确认收货，账户余额增加
                    if ($waiting_payment_amount <= 0)
                    {
                        $seller_resource_data['user_money_frozen'] = -$resource_data['user_money'];
                    }
                    else
                    {
                        $seller_resource_data['user_money_frozen'] = -$resource_data['user_money'];
                    }
                    $flag_row[] = User_ResourceModel::getInstance()->edit($seller_id, $seller_resource_data, true);



                }


                //充值卡， 存入商家预存款账户
                if (isset($resource_data['user_recharge_card']))
                {
                    //流水记录
                    if ($seller_consume_record_rows)
                    {
                        //file_put_contents('88.txt','4:'.json_encode($seller_consume_record_rows).PHP_EOL,FILE_APPEND);
                        $flag_row[] = Consume_RecordModel::getInstance()->add($seller_consume_record_rows);
                    }

                    // - - 为加
                    if ($waiting_payment_amount <= 0)
                    {
                        $seller_resource_data['user_money_frozen'] = -$resource_data['user_recharge_card'] ;
                    }
                    else
                    {
                        $seller_resource_data['user_money_frozen'] = -$resource_data['user_recharge_card'];
                    }

                    $flag_row[] = User_ResourceModel::getInstance()->edit($seller_id, $seller_resource_data, true);
                }

                //积分支付影响， 存入商家预存款账户
                if (isset($resource_data['user_points']))
                {
                    //流水记录
                    if ($seller_consume_record_rows)
                    {
                        //file_put_contents('88.txt','5:'.json_encode($seller_consume_record_rows).PHP_EOL,FILE_APPEND);
                        $flag_row[] = Consume_RecordModel::getInstance()->add($seller_consume_record_rows);
                    }

                    // - - 为加
                    if ($waiting_payment_amount <= 0)
                    {
                        $seller_resource_data['user_money_frozen'] = -$resource_data['user_points'] * Base_ConfigModel::getConfig('points_vaue_rate', 100) ;
                    }
                    else
                    {
                        $seller_resource_data['user_money_frozen'] = -$resource_data['user_points'] * Base_ConfigModel::getConfig('points_vaue_rate', 100); //将积分转为抵扣预存款
                    }

                    $flag_row[] = User_ResourceModel::getInstance()->edit($seller_id, $seller_resource_data, true);
                }

                
                    if(isset($_POST["paymentchannelcode"]) && $_POST["paymentchannelcode"]){
                        // 支付渠道编码，区分支付宝，微信，其他的.......
                         $trade_data["payment_channel_code"] =  $_POST["paymentchannelcode"] ;
                    }


                // 如果有佣金支付，记录商家的佣金记录并且减去商家的账户余额
                // 商家用账户余额支付给平台佣金
                // 记录并且计算商家的佣金
                // 佣金是商家给平台的
                $flag_commission = true;

                if($order_base['is_pre']&&$order_base['pre_status']==0){
                    //限制预售付定金把佣金给付了
                    $flag_commission = false;
                }
                if($trade_row['order_commission_fee'] >0&&$flag_commission){

                    foreach($seller_consume_record_rows as $recodrkey=>$recordval){

                            $record_money = number_format("-".$trade_row['order_commission_fee'],'2');
                            $recordval["record_money"] = $record_money;
                            $recordval["record_commission_fee"] = 0 ;
                            $recordval["trade_type_id"] =  StateCode::TRADE_TYPE_COMMISSION ; // 佣金类型
                            $recordval["record_enable"] = 1 ; // 1 有效的  2 冻结的
                            $recordval["record_title"] =  $recordval["record_title"]."【交易佣金】";
                            $recordval['system_account_type']  = 2; // 1冻结账户记录信息
                            if(!$recordval['user_nickname']){
                                $recordval['user_nickname'] = '';
                            }
                            Zero_Log::log($recordval, 'recordval', Zero_Log::INFO);
                            $flag_row[] = Consume_RecordModel::getInstance()->add($recordval);
                            $seller_resource_data = array();
                            $seller_resource_data['user_money_frozen'] = $record_money  ;
                            $flag_row[] = User_ResourceModel::getInstance()->edit($recordval["user_id"], $seller_resource_data, true);

                    }
                }
                

                
                $flag_row[] = $this->edit($trade_row['consume_trade_id'], $trade_data); //where
            }
        }
          

        
        $flag1 = 1 ;

        if ($paid_order_id_row)
        {

            
            //本地服务器订单更改
            try
            {
                 $flag1 = 2 ;
                $flag_row[] = Order_BaseModel::getInstance()->setPaidYes($paid_order_id_row);
                //Order_BaseModel::getInstance()->setPaidYes($order_id_row);
            }
            catch (Exception $e)
            {   
                 $flag1 = 1 ;
                throw new Exception(__('订单支付失败').$e->getMessage());
               
                Zero_Log::log($e->getMessage(), Zero_Log::ERROR, 'pay_order_setPaidYes');
            }
        }
        
     
        if ($part_paid_order_id_row)
        {   
            
            //远程服务器订单更改放入
    
            //本地服务器订单更改
            try
            {   
                $flag1 = 2 ;
                $flag_row[] = Order_BaseModel::getInstance()->setPaidPart($part_paid_order_id_row);
                //Order_BaseModel::getInstance()->setPaidPart($order_id_row);
            }
            catch (Exception $e)
            {
                $flag1 = 1 ;
                throw new Exception(__('订单支付失败'));
            }
        }



        if($flag1 == 2){
            
        }else{
            $flag_row[] = false;
        }
        Zero_Log::log(json_encode($flag_row), 'flag_row', Zero_Log::INFO);
        
        return is_ok($flag_row);
    }
    
    

    // 开启分账的情况，退款的操作处理流程
    // 依靠银联支付
    public function fenZhangDoRefund($return_rows)
    {
        

        $Order_InfoModel =  Order_InfoModel::getInstance() ;
        $Payment_UniPay = new Payment_UniPay();
        
        $paid_return_id_row = array();
        
        $flag_row = array();
        $time = time();
        
        //积分抵扣，暂时忽略，不涉及此处支付。
        //按照次序，依次支付。
        foreach ($return_rows as $return_row)
        {
            $return_id  = $return_row['return_id'];
            $user_id   = $return_row['buyer_user_id'];
            $order_id   = $return_row['order_id'];
            $store_id  = $return_row['store_id'];

            $return_state_id = $return_row['return_state_id'];

            if($return_state_id == "3115"){
              // 如果是退款确认，则接着往下执行，否则 false

            }else{
                return false ;
            }


             //当前订单需要支付额度
            $return_refund_amount   = $return_row['return_refund_amount'];
            $waiting_refund_amount  = $return_refund_amount;

            //if ($waiting_refund_amount && ($money || $recharge_card || $points || $credit || $redpack))
            if ($waiting_refund_amount)
            {
               
                
                $where = array();
                $where["order_id"] =  $order_id  ;
                $orderInfo =  $Order_InfoModel -> findOne($where);
                
                $param = array();
                $param["billno"] = $orderInfo["billno"] ;
                $param["order_id"] = $orderInfo["order_id"] ;
                $param["order_is_paid"] = $orderInfo["order_is_paid"] ;
                $param["unipaytype"] = $orderInfo["unipaytype"] ; // 支付的方式 银联里面选择的支付方式
                $param["unpayinfo"] = $orderInfo["unpayinfo"] ;// 发送支付的信息
                $param["payment_type"] = $orderInfo["payment_type"] ; // 3 支付方式 ，3 表示银联的
                $param["refundAmount"] =  $return_refund_amount ;


                $flag1 = $Payment_UniPay -> refund($param);

                if($flag1){

                }else{
                    $msg = "退款失败"; 
                    throw new Exception($msg);
                    return fase ;
                }
                




                $trade_data = array();
                $resource_data = array();
                $resource_data['user_money'] = $waiting_refund_amount;
                
                $seller_resource_data = array();
                $seller_resource_data['user_money'] = -$waiting_refund_amount;
                
                //写入流水
                $consume_record_rows = array();
                $seller_consume_record_rows = array();
                
                $consume_record_row = array();
                //$consume_record_row['consume_record_id'] = date('ymd');
                $consume_record_row['order_id'] = $return_id;
                $consume_record_row['user_id']  = $user_id;
                $consume_record_row['user_nickname']  = @$user_nickname;
                $consume_record_row['record_date']  = date('Y-m-d', $time);
                
                $consume_record_row['record_year']  = date('Y', $time);
                $consume_record_row['record_month']  = date('n', $time);
                $consume_record_row['record_day']  = date('j', $time);
                
                $consume_record_row['record_title']  = __('退款单:') . $return_row['return_id'];
                //$consume_record_row['record_desc']  = $return_row['trade_title'];
                $consume_record_row['record_time']  = date('Y-m-d H:i:s', $time);
                
                
                
                $consume_record_row['payment_met_id']  = PaymentModel::PAYMENT_MET_MONEY;
                
                //增加流水
                $consume_record_row['record_money']  = $waiting_refund_amount; //佣金问题？
                $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_REFUND_GATHERING;
                $consume_record_row['user_id']  = $user_id;
                $consume_record_row['user_nickname']  = @$user_nickname;
                
                $consume_record_rows[] = $consume_record_row;
                
                //卖家流水记录
                $consume_record_row['user_id']  = $seller_id;
                $consume_record_row['user_nickname']  = @$seller_nickname;
                $consume_record_row['record_money'] = -$consume_record_row['record_money'];
                $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_REFUND_PAY;
                $seller_consume_record_rows[] = $consume_record_row;
                
                
                
                //买家数据
                if ($consume_record_rows)
                {
                    $flag_row[] = Consume_RecordModel::getInstance()->add($consume_record_rows);
                }


                if ($seller_consume_record_rows)
                {
                    $flag_row[] = Consume_RecordModel::getInstance()->add($seller_consume_record_rows);

                }
                
                $paid_return_id_row[] = $return_id;
            }
        }
        
        if ($paid_return_id_row)
        {
            //远程服务器订单更改放入
            
            //本地服务器订单更改
            try
            {
                $flag_row[] = Order_ReturnModel::getInstance()->setPaidYes($paid_return_id_row);
                //Order_BaseModel::getInstance()->setPaidYes($return_id_row);
            }
            catch (Exception $e)
            {
    
                Zero_Log::log($e->getMessage(), Zero_Log::ERROR, 'pay_order_setPaidYes');
            }
        }
        
        
        return is_ok($flag_row);
    }




    /**
     * 执行退款操作
     *
     * @param  array $return_rows 订单信息
     * @param  int $money 余额支付
     * @param  int $recharge_card 充值卡支付
     * @param  int $points 积分支付
     * @param  int $credit 信用支付
     * @param  int $redpack 红包支付
     * @return bool  处理结果
     * @access public
     */
    public function doRefund($return_rows)
    {
        Zero_Log::log($return_rows, 'return_rows', Zero_Log::INFO);
        $paid_return_id_row = array();
        $flag_row = array();
        $refund = RefundFactory::create();
        $UnionpayRefund = new UnionpayRefund();
        $Order_InfoModel = new Order_InfoModel();
        $Through_PaydoModel = new Through_PaydoModel();
        $Through_PayModel = new Through_PayModel();
        $Payment_ChannelModel = new Payment_ChannelModel();
        $Consume_DepositModel = new Consume_DepositModel();
        $Consume_TradeModel = new Consume_TradeModel();
        foreach ($return_rows as $return_row)
        {   
            $isunipay = "1" ; // 是否是银联退款 1 不是  2 是
            
            // 获取订单信息，判断一下支付方式
            $order_id   = $return_row['order_id'];
            $return_state_id = $return_row['return_state_id'];
            if($return_state_id == "3115"){
              // 如果是退款确认，则接着往下执行，否则 false

            }else{
                return false ;
            }
            
           
            $where = array();
            $where["order_id"] =  $order_id  ;
            //$where["payment_type:IN"] =  array(3,4);  // 选择银联支付的
            $orderInfo =  $Order_InfoModel -> findOne($where);
            $trade = $Consume_TradeModel->findOne($where);
            if($orderInfo['payment_channel_code']=='alipay'){
                $orderInfo['payment_type']=2;
            }
            if($orderInfo['payment_channel_code']=='wxnative'){
                $orderInfo['payment_type']=1;
            }

            if($orderInfo['payment_type']==3||$orderInfo['payment_type']==4){
                //银联
                $flag = $UnionpayRefund-> doRefund($return_row);
            }else if($orderInfo['payment_type']==2){
                $column_row = array();
                $column_row['payment_channel_code'] ='alipay';
                $payment_row = $Payment_ChannelModel->findOne($column_row);
                $consume_deposit = $Consume_DepositModel->findOne(array('order_id'=>$order_id));
                //支付宝
                $Through_PaydoModel->setAppid($payment_row['payment_channel_config']['appid']);
                $Through_PaydoModel->setRsaPrivateKey($payment_row['payment_channel_config']['rsaPrivateKey']);
                $Through_PaydoModel->setRefundAmount($return_row['return_refund_amount']);
                $Through_PaydoModel->setOutRequestNo($order_id);
                if($consume_deposit && $consume_deposit['deposit_trade_no']){
                    $Through_PaydoModel->settradeNo($consume_deposit['deposit_trade_no']);
                } else {
                    $Through_PaydoModel->setOutTradeNo($order_id);
                }
                $flag = $Through_PaydoModel-> doRefund($return_row);
            }else if($orderInfo['payment_type']==1){
                //微信
                $orderbase = Order_BaseModel::getInstance()->getOne($return_row['order_id']);
                $consume_deposit = $Consume_DepositModel->findOne(array('order_id'=>$order_id));
                $wxOrderNo = $consume_deposit['deposit_trade_no'];
                $flag = $Through_PayModel-> doRefund($orderbase['order_payment_amount'],$return_row['return_refund_amount'],$return_row['return_id'],$wxOrderNo,$order_id,$return_row);
            }else{
                //xunyou
                $flag = $refund-> doRefund($return_row);
            }

            if( $flag ){
                $paid_return_id_row[] = $flag;
            }
        }

        if ($paid_return_id_row)
        {
            try
            {
                $flag_row[] = Order_ReturnModel::getInstance()->setPaidYes($paid_return_id_row);
            }
            catch (Exception $e)
            {
                Zero_Log::log($e->getMessage(), Zero_Log::ERROR, 'pay_order_setPaidYes');
            }
        }
        return is_ok($flag_row);
    }

    public function addTradeRecord( $order_id_row ){
        $trade_rows  = Consume_TradeModel::getInstance()->find(array('order_id' => $order_id_row));
        if( !$trade_rows ){
            throw new Exception(__('交易信息有误'));
        }

        $time = time();
        foreach ( $trade_rows as $trade_row ){
            $order_id  = $trade_row['order_id'];
            $user_id   = $trade_row['buyer_id'];
            $seller_id = $trade_row['seller_id'];
            $store_id  = $trade_row['store_id'];

            if (!$seller_id)
            {
                throw new Exception(__('卖家信息有误'));
            }
    
            if (!$user_id)
            {
               throw new Exception(__('买家信息有误'));
            }
            $trade_payment_amount = $trade_row['trade_payment_amount'];

            //写入买家流水
            $consume_record_row    = array();
            $consume_record_row['order_id']    = $order_id;
            $consume_record_row['user_id']     = $user_id;
            $consume_record_row['user_nickname']  = @$user_nickname;
            $consume_record_row['record_date']  = date('Y-m-d', $time);
            $consume_record_row['record_year']  = date('Y', $time);
            $consume_record_row['record_month']  = date('n', $time);
            $consume_record_row['record_day']  = date('j', $time);
            $consume_record_row['record_title']  = $trade_row['trade_title'];
            $consume_record_row['record_time']  = date('Y-m-d H:i:s', $time);
            $consume_record_row['payment_met_id']  = PaymentModel::PAYMENT_MET_MONEY;
            $consume_record_row['record_money']  = -$trade_payment_amount;
            $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_SHOPPING;

            // $consume_record_rows[] = $consume_record_row;
            $flag_row[] = Consume_RecordModel::getInstance()->add($consume_record_row);


            //写入卖家流水
            $consume_record_row  = array();
            $consume_record_row['order_id']       = $order_id;
            $consume_record_row['user_id']        = $seller_id;
            $consume_record_row['user_nickname']  = @$seller_nickname;
            $consume_record_row['record_date']    = date('Y-m-d', $time);
            $consume_record_row['record_year']    = date('Y', $time);
            $consume_record_row['record_month']   = date('n', $time);
            $consume_record_row['record_day']     = date('j', $time);
            $consume_record_row['record_title']   = $trade_row['trade_title'];
            $consume_record_row['record_time']    = date('Y-m-d H:i:s', $time);
            $consume_record_row['payment_met_id']  = PaymentModel::PAYMENT_MET_MONEY;
            $consume_record_row['record_money']   = $trade_payment_amount - $trade_row['order_commission_fee'];
            $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_SALES;
            $consume_record_row['record_commission_fee']  = $trade_row['order_commission_fee']; //佣金平台获取

            $flag_row[] = Consume_RecordModel::getInstance()->add($consume_record_row);

            //写入卖家佣金获取
            $consume_record_row  = array();
            $consume_record_row['order_id']       = $order_id;
            $consume_record_row['user_id']        = $seller_id;
            $consume_record_row['user_nickname']  = @$seller_nickname;
            $consume_record_row['record_date']    = date('Y-m-d', $time);
            $consume_record_row['record_year']    = date('Y', $time);
            $consume_record_row['record_month']   = date('n', $time);
            $consume_record_row['record_day']     = date('j', $time);
            $consume_record_row['record_title']   = $trade_row['trade_title'];
            $consume_record_row['record_time']    = date('Y-m-d H:i:s', $time);
            $consume_record_row['payment_met_id']  = PaymentModel::PAYMENT_MET_MONEY;
            $consume_record_row['record_money']  =($trade_payment_amount) -( $trade_payment_amount - $trade_row['order_commission_fee']);
            $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_COMMISSION;
            $consume_record_row['record_commission_fee']  = $trade_row['order_commission_fee']; //佣金平台获取

            $flag_row[] = Consume_RecordModel::getInstance()->add($consume_record_row);
            
            //买家冻结资金
            $resource_data['user_money'] = - $trade_payment_amount;
            $flag_row[] = User_ResourceModel::getInstance()->edit($user_id, $resource_data, true);

            //买家冻结资金
            // $seller_resource_data['user_money'] = -$resource_data['user_money'] - $trade_row['order_commission_fee'];
            // 付完款以后，冻结资金增加
            $seller_resource_data = array();
            $seller_resource_data['user_money_frozen'] = -$resource_data['user_money'] - $trade_row['order_commission_fee'];
            $flag_row[] = User_ResourceModel::getInstance()->edit($seller_id, $seller_resource_data, true);

            //交易
            $trade_data['trade_payment_amount'] = 0;
            $trade_data['trade_payment_money']  =  $trade_payment_amount;
            $trade_data['trade_is_paid']        =  StateCode::ORDER_PAID_STATE_YES;
            $flag_row[] = Consume_TradeModel::getInstance()->edit($trade_row['consume_trade_id'], $trade_data);
        }
        return is_ok($flag_row);
    }


    // 卖家冻结资金转余额的功能
    public function freezenToBanks($seller_id=0,$order_row=array()){
      // 卖家订单转余额的功能
      if($seller_id && $order_row){

      }else{
        return false ;
      }
      
      $order_id = $order_row["order_id"] ;
      $where = array();
      $where["order_id"] = $order_id ;
      $where["user_id"] = $seller_id ;
      $where["record_enable"] = 2 ;
      $consume_recordInfo =  Consume_RecordModel::getInstance() ->findOne($where);
      if($consume_recordInfo){
        
      }else{
        return true ;
      }
      //
      //
      // 更新就为有效的
      $field = array();
      $field["record_enable"] = 1 ;
      $flag1 = Consume_RecordModel::getInstance() -> edit($consume_recordInfo["consume_record_id"],$field);
      $record_money = $consume_recordInfo["record_money"];
      if($record_money >=0){

      }else{
        return false ;
      }
      if($record_money ==0){
        return true ;
      }
      $seller_resource_data = array();
      $seller_resource_data["user_money"] = $record_money ;
      $seller_resource_data["user_money_frozen"] = -$record_money ;
      $flag = User_ResourceModel::getInstance()->edit($seller_id, $seller_resource_data, true);

      return $flag ;

    }
    
    /**
     * 结算完成冻结转余额功能
     * @param  [type] $amount   [description]
     * @param  [type] $user_id  [description]
     * @param  string $order_id [description]
     * @return [type]           [description]
     */
    public function  doSettle($amount,$user_id,$order_id = ''){
        
        $res = array("status"=>250,"msg"=>"");
        if(is_numeric($amount)){

        }else{
            throw new Exception(__('付款金额错误'));
            self::$message = "付款金额错误";
            return false;
        }
        if($user_id>0){

        }else{
            return false;
        }

       // 查询账户情况
        $where  = array();
        $where["user_id"] = $user_id ;
        $userResource = User_ResourceModel::getInstance()->findOne($where);
        if($userResource){

        }else{
            self::$message = "账户不存在";
            throw new Exception(__('账户不存在'));
            $res["msg"] = "账户不存在";
            return false ;
        }
        if($userResource["user_money_frozen"] >=0){

        }else{
             self::$message = "冻结金额不足，暂缓结算";
             throw new Exception(__('冻结金额不足，暂缓结算'));
            $res["msg"] = "冻结金额不足，暂缓结算";
            return false ;
        }

        $user_money_frozen = $userResource["user_money_frozen"] ;
        if($user_money_frozen>=$amount){

        }else{
            self::$message = "冻结金额不足，暂缓结算";
            throw new Exception(__('冻结金额不足，暂缓结算'));
            return false;
        }


        if($amount >=0){

              // 冻结金额减少
              // 账户余额增加
        
              $seller_resource_data = array();
              $seller_resource_data["user_money"] = $amount ;
              $seller_resource_data["user_money_frozen"] = -$amount ;
              $seller_resource_data["uptimes"] = date("Y-m-d H:i:s") ;
              $flag = User_ResourceModel::getInstance()->edit($user_id, $seller_resource_data, true);
              $Consume_PayMoneyRecordModel = new Consume_PayMoneyRecordModel();
              // 做一个流水记录
              $fieldrow = array();
              $fieldrow["os_id"] = $order_id ;
              $fieldrow["user_id"] = $user_id ;
              $fieldrow["record_money"] = $amount ;
              $fieldrow["create_time"] = date("Y-m-d H:i:s") ;
              $fieldrow["record_status"] = "2" ;
              $fieldrow["finished_time"] = date("Y-m-d H:i:s") ;
              $fieldrow["type"] = "1" ;  // 确认商家的流水记录 
              $flag1 = $Consume_PayMoneyRecordModel -> addBase($fieldrow);


              $flag =  $flag &&  $flag1 ;

      }else{
         
         //  如果是负值
         //  说明商家欠平台的钱
         //  从商家账户余额扣除
          $user_money = $userResource["user_money"] ;
          if($user_money >=0){

          }else{
            self::$message = "商家账户余额不足，暂缓结算";
            throw new Exception(__('商家账户余额不足，暂缓结算'));
            return false;
          }
        
          $canprrice =  $user_money + $amount  ;
          if($canprrice >=0){
          }else{
            self::$message = "商家账户余额不足，暂缓结算";
            throw new Exception(__('商家账户余额不足，暂缓结算'));
            return false;
          }

              $seller_resource_data = array();
              $seller_resource_data["user_money"] = $amount ;
              $seller_resource_data["uptimes"] = date("Y-m-d H:i:s") ;
              $flag = User_ResourceModel::getInstance()->edit($user_id, $seller_resource_data, true);

              // 添加一个流水记录
                $time = time();
                $consume_record_row = array();    
                $consume_record_row['order_id'] = $order_id ;
                $consume_record_row['user_id']  = $user_id;
                $consume_record_row['user_nickname']  = "";
                $consume_record_row['store_id']  = 0;
                $consume_record_row['chain_id']  = 0;
                $consume_record_row['record_total']  = $amount;
                $consume_record_row['record_money']  = $amount;
                $consume_record_row['record_date']  = date('Y-m-d', $time);
                $consume_record_row['record_year']  = date('Y', $time);
                $consume_record_row['record_month']  = date('n', $time);
                $consume_record_row['record_day']  = date('j', $time);
                $consume_record_row['record_title']  = "抵扣平台结算金";
                $consume_record_row['record_desc']  = "抵扣平台结算金";
                $consume_record_row['record_time']  = date('Y-m-d H:i:s', $time);
                $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_SETTLEMENT;
                $consume_record_row['record_enable']  = "1"; // 有效的
                        
                $Consume_RecordModel = new Consume_RecordModel();
                $flag1 = $Consume_RecordModel->add($consume_record_row);
                $flag =  $flag &&  $flag1 ;


                // 平台账户余额增加
                // 平台账户账户余额增加流水
                
                 $plantform_consume_record_row = $consume_record_row ;
                $plantform_consume_record_row["user_id"] = PLANTFORM_UID;
                $plantform_consume_record_row["user_nickname"] = "admin";
                $plantform_consume_record_row["record_money"] = -$amount;
                $plantform_consume_record_row["record_commission_fee"] = 0 ;
                $plantform_consume_record_row["trade_type_id"] =  StateCode::TRADE_TYPE_SETTLEMENT ; // 佣金类型
                $plantform_consume_record_row["record_enable"] = 1 ; // 1 有效的  2 冻结的
                $plantform_consume_record_row["record_title"] =   "平台获取商家抵扣的结算金";
                $flag1 = Consume_RecordModel::getInstance()->add($plantform_consume_record_row);
                $flag =  $flag &&  $flag1 ;
                            // 平台冻结资金增加
                $platform_resource_data = array();
                $platform_resource_data['user_money'] = $plantform_consume_record_row["record_money"] ;
                $platform_resource_data["uptimes"] = date("Y-m-d H:i:s") ;
                $flag1  = User_ResourceModel::getInstance()->edit( PLANTFORM_UID, $platform_resource_data, true);
                $flag =  $flag &&  $flag1 ;
                
              // 做一个流水记录
              $Consume_PayMoneyRecordModel = new Consume_PayMoneyRecordModel();
              $fieldrow = array();
              $fieldrow["os_id"] = $order_id ;
              $fieldrow["user_id"] = $user_id ;
              $fieldrow["record_money"] = $amount ;
              $fieldrow["create_time"] = date("Y-m-d H:i:s") ;
              $fieldrow["record_status"] = "2" ;
              $fieldrow["finished_time"] = date("Y-m-d H:i:s") ;
              $fieldrow["type"] = "1" ;  // 确认商家的流水记录 
              $flag1 = $Consume_PayMoneyRecordModel -> addBase($fieldrow);

              $flag =  $flag &&  $flag1 ;

      }


      return  $flag ;

    }
    
    /**
     * 增加账户账户金额功能
     * @param  [type] $amount   [description]
     * @param  [type] $user_id  [description]
     * @param  string $order_id [description]
     * @return [type]           [description]
     */
    public function  doAccountSettle($amount,$user_id,$order_id = ''){
        
        $res = array("status"=>250,"msg"=>"");
        if($amount>=0){

        }else{
            throw new Exception(__('付款金额错误'));
            return false;
        }
        if($user_id>0){

        }else{
             return false;
        }

       // 查询账户情况
        $where  = array();
        $where["user_id"] = $user_id ;
        $userResource = User_ResourceModel::getInstance()->findOne($where);
        if($userResource){

        }else{
            throw new Exception(__('账户不不存在'));
            $res["msg"] = "账户不不存在";
            return false ;
        }
       
      $user_resource_data = array();
      $user_resource_data["user_money"] = $amount ;
      $flag = User_ResourceModel::getInstance()->edit($user_id, $user_resource_data, true);
      
     // 流水记录的信息

        $time = time();
        $consume_record_row = array();    
        $consume_record_row['order_id'] = "";
        $consume_record_row['user_id']  = $user_id;
        $consume_record_row['user_nickname']  = "";
        $consume_record_row['store_id']  = 0;
        $consume_record_row['chain_id']  = 0;
        $consume_record_row['record_total']  = $amount;
        $consume_record_row['record_money']  = $amount;
        $consume_record_row['record_date']  = date('Y-m-d', $time);
        $consume_record_row['record_year']  = date('Y', $time);
        $consume_record_row['record_month']  = date('n', $time);
        $consume_record_row['record_day']  = date('j', $time);
        $consume_record_row['record_title']  = "分站佣金";
        $consume_record_row['record_desc']  = "结算单流水【$order_id】";
        $consume_record_row['record_time']  = date('Y-m-d H:i:s', $time);
        $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_COMMISSION;
        $consume_record_row['record_enable']  = "1"; // 有效的
                
        $Consume_RecordModel = new Consume_RecordModel();
        $flag1 = $Consume_RecordModel->add($consume_record_row);




      $Consume_PayMoneyRecordModel = new Consume_PayMoneyRecordModel();
      // 做一个流水记录
      $fieldrow = array();
      $fieldrow["os_id"] = $order_id ;
      $fieldrow["user_id"] = $user_id ;
      $fieldrow["record_money"] = $amount ;
      $fieldrow["create_time"] = date("Y-m-d H:i:s") ;
      $fieldrow["record_status"] = "2" ;
      $fieldrow["finished_time"] = date("Y-m-d H:i:s") ;
      $fieldrow["type"] = "2" ;  // 确认分站的流水记录
      
      $flag1 = $Consume_PayMoneyRecordModel -> addBase($fieldrow);



        return  $flag ;

    }



    // 白条支付功能

    /**
     * 白条支付额度支付变化
     *
     * @param  array $trade_rows 订单信息
     * @param  int $money 余额支付
     * @param  int $recharge_card 充值卡支付
     * @param  int $points 积分支付,此处为积分转换的支付额度。
     * @param  int $credit 信用支付
     * @param  int $redpack 红包支付
     * @return bool  处理结果
     * @access public
     */
    public function processBaitiaoPay($trade_rows,$param=[])
    {

        $userinfo  = Zero_Perm::getUserRow();
        $username = $userinfo["user_account"] ;

        $flag_row = array();
        $time = time();

        $paid_order_id_row = array();
        $part_paid_order_id_row = array();


        $periods = $param["periods"];

        // 白条支付
        $baitiao = 1 ;


        //按照次序，依次支付。
        foreach ($trade_rows as $trade_row)
        {
            $order_id  = $trade_row['order_id'];
            $user_id   = $trade_row['buyer_id'];
            $seller_id = $trade_row['seller_id'];
            $store_id  = $trade_row['store_id'];

            if (!$seller_id)
            {
                throw new Exception(__('卖家信息有误'));
            }
            if (!$user_id)
            {
                throw new Exception(__('买家信息有误'));
            }

            $Order_BaseModel = new Order_BaseModel();
            $order_base = $Order_BaseModel->getOne($trade_row['order_id']);
            //当前订单需要支付额度
            $trade_payment_amount = $trade_row['trade_payment_amount'];
            $waiting_payment_amount  = $trade_payment_amount;

            if ($waiting_payment_amount )
            {
                //
                //写入流水
                $consume_record_rows = array();
                $seller_consume_record_rows = array();

                $consume_record_row = array();
                //$consume_record_row['consume_record_id'] = date('ymd');
                $consume_record_row['order_id'] = $order_id;
                $consume_record_row['user_id']  = $user_id;
                $consume_record_row['user_nickname']  = "";
                $consume_record_row['record_date']  = date('Y-m-d', $time);

                $consume_record_row['record_year']  = date('Y', $time);
                $consume_record_row['record_month']  = date('n', $time);
                $consume_record_row['record_day']  = date('j', $time);

                $consume_record_row['record_title']  = $trade_row['trade_title'];
                //$consume_record_row['record_desc']  = $trade_row['trade_title'];
                $consume_record_row['record_time']  = date('Y-m-d H:i:s', $time);

                $trade_data = array();
                $resource_data = array();
                $seller_resource_data = array();



                // 查询白条信息
                // 白条支付条件
                // 白条当前额度足够支付
                $Baitiao_UserresourceModel = new Baitiao_UserresourceModel();
                $where =[];
                $where["user_id"] =  $user_id  ;
                $where["status"] =  "2"  ;
                $baitiaoInfo = $Baitiao_UserresourceModel ->findOne($where);

                if($baitiaoInfo){

                }else{
                    throw new Exception(__('白条不可使用'));
                    return true ;
                }

                $avaiablelimit = $baitiaoInfo["cashlimit"]  - $baitiaoInfo["usedlimit"] ;
                $canuselimit = $baitiaoInfo["canuselimit"] ;
                $rates = $baitiaoInfo["rates"] ;
                if($waiting_payment_amount >= $canuselimit){

                }else{
                    throw new Exception(__('订单没有达到最小启用额度'));
                    return true ;
                }
                if($waiting_payment_amount <=$avaiablelimit && $waiting_payment_amount>=0){

                }else{
                    throw new Exception(__('白条可用额度不足'));
                    return true ;
                }
                // 白条流水
                $Baitiao_RecordModel = new Baitiao_RecordModel();
                $fieldrow = [] ;
                $fieldrow["user_id"] = $user_id  ;
                $fieldrow["record_total"] = "-".$waiting_payment_amount  ;
                $fieldrow["current_total"] = $avaiablelimit  -  $waiting_payment_amount ;
                $fieldrow["record_title"] = $trade_row['trade_title']."【白条消费】"  ;
                $fieldrow["record_desc"] = $trade_row['trade_title']."【白条消费】"  ;
                $fieldrow["record_time"] =date("Y-m-d H:i:s")  ;
                $fieldrow["type_id"] = "1201" ;
                $flag1 = $Baitiao_RecordModel ->addBase($fieldrow);


                $flag_row[] = $flag1;
                // 白条账户变化
                 $baitiaoresourcedata = [] ;
                 $baitiaoresourcedata['usedlimit'] = $waiting_payment_amount ;
                 $flag_row[] = Baitiao_UserresourceModel::getInstance()->edit($baitiaoInfo["id"], $baitiaoresourcedata, true);


                 // 记录白条的交易信息
                $Baitiao_ConsumerecordModel = new Baitiao_ConsumerecordModel();

                $fieldrow = [] ;
                $fieldrow["order_id"] = $order_id  ;
                $fieldrow["user_id"] = $user_id  ;
                $fieldrow["record_total"] = $waiting_payment_amount  ;
                $fieldrow["record_title"] = $trade_row['trade_title']  ;
                $fieldrow["record_desc"] = $trade_row['trade_title']  ;
                $fieldrow["record_time"] =date("Y-m-d H:i:s")  ;
                $fieldrow["type_id"] = "1201" ;
                $fieldrow["paytime"] = date("Y-m-d H:i:s")   ;
                $fieldrow["username"] = "" ;
                $fieldrow["status"] = "2" ;
                $fieldrow["periods"] = $periods ;
                $fieldrow["rates"] = $rates ;
                $fieldrow["username"] = $username ;

                $flag1 = $Baitiao_ConsumerecordModel ->addBase($fieldrow);
                $flag_row[] = $flag1;




                    $consume_record_row['payment_met_id']  = PaymentModel::PAYMENT_MET_BAITIAO;
                    //订单支付完成
                    if(isset($_POST["paymentchannelcode"]) && $_POST["paymentchannelcode"]){
                        // 支付渠道编码，区分支付宝，微信，其他的.......
                        $consume_record_row["payment_channel_code"] =  $_POST["paymentchannelcode"] ;
                    }

                    $waiting_payment_amount = number_format($waiting_payment_amount,'2');
                    $resource_data['user_money'] = - $waiting_payment_amount;
                    $consume_record_row['record_money']  = -$waiting_payment_amount;

                    $consume_record_row['record_money']  = -$waiting_payment_amount;
                    $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_SHOPPING;
                    $consume_record_row['user_id']  = $user_id;
                    $consume_record_row['user_nickname']  = @$user_nickname;
                    $consume_record_row['record_enable']  = "1"; // 有效的
                    $consume_record_rows[] = $consume_record_row;

                    //卖家流水记录
                    $consume_record_row['user_id']  = $seller_id;
                    $consume_record_row['user_nickname']  = @$seller_nickname;
                    $consume_record_row['record_enable']  = "1"; // 冻结记录 2   ， 有效的 1
                    $consume_record_row['system_account_type']  = 2; // 1 账户余额 2冻结账户记录信息
                    $consume_record_row['record_money']  = -$consume_record_row['record_money'] ; //佣金平台获取。 是否需要加入一个统计字段中？
                    $consume_record_row['record_commission_fee']  = $trade_row['order_commission_fee']; //佣金平台获取
                    $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_SALES;
                    $seller_consume_record_rows[] = $consume_record_row;


                    //订单处理
                    //更改订单状态, 可以完成订单支付状态
                    $trade_data['trade_is_paid'] = StateCode::ORDER_PAID_STATE_YES;
                    $paid_order_id_row[] = $order_id;


                //卖家数据, 卖家金钱进入冻结收益中? 其它的支付方式，收益通过其它方式结算。 卖家可以通过trade记录统计

                    //流水记录

                    $flag_row[] = Consume_RecordModel::getInstance()->add($seller_consume_record_rows);
                    // 付完了款以后
                    // 商家冻结资金增加 , 确认收货，账户余额增加
                    $seller_resource_data['user_money_frozen'] = -$resource_data['user_money'];
                    $flag_row[] = User_ResourceModel::getInstance()->edit($seller_id, $seller_resource_data, true);


                if(isset($_POST["paymentchannelcode"]) && $_POST["paymentchannelcode"]){
                    // 支付渠道编码，区分支付宝，微信，其他的.......
                    $trade_data["payment_channel_code"] =  $_POST["paymentchannelcode"] ;
                }


                // 如果有佣金支付，记录商家的佣金记录并且减去商家的账户余额
                // 商家用账户余额支付给平台佣金
                // 记录并且计算商家的佣金
                // 佣金是商家给平台的

                if($trade_row['order_commission_fee'] >0){

                    foreach($seller_consume_record_rows as $recodrkey=>$recordval){

                        $record_money = number_format("-".$trade_row['order_commission_fee'],'2');
                        $recordval["record_money"] = $record_money;
                        $recordval["record_commission_fee"] = 0 ;
                        $recordval["trade_type_id"] =  StateCode::TRADE_TYPE_COMMISSION ; // 佣金类型
                        $recordval["record_enable"] = 1 ; // 1 有效的  2 冻结的
                        $recordval["record_title"] =  $recordval["record_title"]."【交易佣金】";
                        $recordval['system_account_type']  = 2; // 1冻结账户记录信息
                        if(!$recordval['user_nickname']){
                            $recordval['user_nickname'] = '';
                        }

                        $flag_row[] = Consume_RecordModel::getInstance()->add($recordval);
                        $seller_resource_data = array();
                        $seller_resource_data['user_money_frozen'] = $record_money  ;
                        $flag_row[] = User_ResourceModel::getInstance()->edit($recordval["user_id"], $seller_resource_data, true);

                    }

                    // 平台的佣金记录
                    $plantform_consume_record_row = $consume_record_row ;
                    $plantform_consume_record_row["user_id"] = PLANTFORM_UID;
                    $plantform_consume_record_row["user_nickname"] = "admin";
                    $plantform_consume_record_row["record_money"] = $trade_row['order_commission_fee'];
                    $plantform_consume_record_row["record_commission_fee"] = 0 ;
                    $plantform_consume_record_row["trade_type_id"] =  StateCode::TRADE_TYPE_COMMISSION ; // 佣金类型
                    $plantform_consume_record_row["record_enable"] = 1 ; // 1 有效的  2 冻结的
                    $plantform_consume_record_row["record_title"] =  $plantform_consume_record_row["record_title"]."【交易佣金】";
                    $plantform_consume_record_row['system_account_type']  = 2; // 2冻结账户记录信息
                    $flag_row[] = Consume_RecordModel::getInstance()->add($plantform_consume_record_row);
                    // 平台冻结资金增加
                    $platform_resource_data = array();
                    $platform_resource_data['user_money_frozen'] = $plantform_consume_record_row["record_money"] ;
                    $flag_row[] = User_ResourceModel::getInstance()->edit( $plantform_consume_record_row["user_id"], $platform_resource_data, true);

                }



                $flag_row[] = $this->edit($trade_row['consume_trade_id'], $trade_data); //where
            }
        }



        $flag1 = 1 ;
        if ($paid_order_id_row)
        {
            //本地服务器订单更改
            try
            {
                $flag1 = 2 ;
                $flag_row[] = Order_BaseModel::getInstance()->setPaidYes($paid_order_id_row);
                //Order_BaseModel::getInstance()->setPaidYes($order_id_row);
            }
            catch (Exception $e)
            {
                $flag1 = 1 ;
                throw new Exception(__('订单支付失败').$e->getMessage());

                Zero_Log::log($e->getMessage(), Zero_Log::ERROR, 'pay_order_setPaidYes');
            }
        }


        if($flag1 == 2){
        }else{
            $flag_row[] = false;
        }
        return is_ok($flag_row);
    }








}

