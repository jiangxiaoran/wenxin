<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 充值-支付回调callback使用-确认付款模型
 *
 * @category   Framework
 * @package    Model
 * @author     Xinze <i@xinze.me>
 * @copyright  Copyright (c) 2017-06-23, Xinze
 * @version    1.0
 * @todo
 */
class Consume_DepositModel extends Zero_Model
{
    public $_cacheName       = 'consume';
    public $_tableName       = 'consume_deposit';
    public $_tablePrimaryKey = 'deposit_id';
    public $_useCache        = false;

    public $fieldType = array('store_id'=>'DOT', 'chain_id'=>'DOT');

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'consume_deposit_cond'=>array(
            'store_id'=>null,
            'chain_id'=>null,
            'user_id'=>null,
            'order_id'=>null,
            'deposit_trade_no'=>'string'
        )
    );

	
    public $_validateRules = array('integer'=>array('payment_channel_id', 'app_id', 'server_id', 'deposit_app_id_channel', 'deposit_payment_type', 'deposit_quantity', 'deposit_state', 'deposit_async', 'deposit_review'), 'numeric'=>array('deposit_total_fee', 'deposit_price', 'deposit_discount'), 'date'=>array('deposit_gmt_create', 'deposit_gmt_payment', 'deposit_gmt_close', 'deposit_notify_time'));

	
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
    
        $data['items'] = Payment_ChannelModel::fixChannelName($data['items']);
        
		return $data;
	}

	/**
	 * 支付完成接口调用
	 *
	 * @param  array $notify_row  回调通知数据
	 * @param  bool $return_insert_id 是否返回主键
	 * @param  int $money 余额支付
	 * @param  int $recharge_card 充值卡支付
	 * @param  int $points 积分支付
	 * @param  int $credit 信用支付
	 * @param  int $redpack 红包支付
	 * @return bool  处理结果
	 * @access public
	 */
	public function processDeposit($notify_row, $return_insert_id=true, $money=0, $recharge_card=0, $points=0, $credit=0, $redpack=0)
	{
		$order_id = $notify_row['order_id'];

		//$deposit_row = $this->getOne($order_id);
        
        $deposit_column_row = array('order_id'=>$order_id, 'deposit_trade_no'=>$notify_row['deposit_trade_no']);
		$deposit_row = $this->findOne($deposit_column_row);

		if (!$deposit_row)
		{
			//增加充值信息
			$flag = $this->add($notify_row, $return_insert_id);
            Zero_Log::log($flag, 'return_insert_id', Zero_Log::INFO);
		}
		else
		{
			//edit , 同步处理的时候, 数据可能确实,此处更新, 是否更新,判断数据
			$deposit_data = array();
			$deposit_data = $notify_row;
			unset($deposit_data['order_id']);

			//异步已经完成支付了,则不更新
			if (!$deposit_row['deposit_async'])
			{
				$flag = $this->edit($deposit_row['deposit_id'], $deposit_data);
			}
			else
			{
				$flag = 0;
			}
		}

		//读取最新记录
		if (false !== $flag)
		{
			//$deposit_row = $this->getOne($order_id);
            $deposit_row = $this->findOne($deposit_column_row);
		}
		else
		{
			return false;
		}


		//待走流程
		if ($deposit_row)
		{
            //判断是否(DOT)分割的多条订单,合并支付
            $order_id_row = explode(',', $order_id);

            
            $paid_order_id_row = array();
            
			if (0 == $deposit_row['deposit_state'])
			{
				$time = time();

				//订单信息
                
                $Consume_TradeModel = new Consume_TradeModel();
                $trade_rows = $Consume_TradeModel->find(array('order_id'=>$order_id_row));
                
                $flag_row = array();
                
                
                //用户账户增加充值额度
                $trade_row = current($trade_rows);
                $user_id = $trade_row['buyer_id'];
                $user_nickname  = '';
                
                //$User_ResourceModel = new User_ResourceModel();
                // $user_res_row = $User_ResourceModel->getOne($user_id);
                
                $user_res_data = array();
                $deposit_total_fee = $deposit_row['deposit_total_fee'];


                //写入充值流水
                $consume_record_row = array();
                //$consume_record_row['consume_record_id'] = date('ymd');
                $consume_record_row['order_id'] = $order_id;
                $consume_record_row['user_id']  = $user_id;
                $consume_record_row['user_nickname']  = $user_nickname;
                $consume_record_row['store_id']  = 0;
                $consume_record_row['chain_id']  = 0;
                $consume_record_row['record_total']  = $deposit_row['deposit_total_fee'];
                $consume_record_row['record_money']  = $deposit_row['deposit_total_fee'];
                $consume_record_row['record_date']  = date('Y-m-d', $time);
                
                
                $consume_record_row['record_year']  = date('Y', $time);
                $consume_record_row['record_month']  = date('n', $time);
                $consume_record_row['record_day']  = date('j', $time);
                
                $consume_record_row['record_title']  = $deposit_row['deposit_subject'];
                $consume_record_row['record_desc']  = $deposit_row['deposit_body'];
                $consume_record_row['record_time']  = date('Y-m-d H:i:s', $time);
                $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_DEPOSIT;
                $consume_record_row['payment_met_id']  = PaymentModel::PAYMENT_MET_MONEY;

                 $consume_record_row['record_enable']  = "1"; // 有效的

                if(isset($_POST["paymentchannelcode"]) && $_POST["paymentchannelcode"]){
                // 支付渠道编码，区分支付宝，微信，其他的.......
                    $consume_record_row["payment_channel_code"] =  $_POST["paymentchannelcode"] ;
                }
                
                
                $Consume_RecordModel = new Consume_RecordModel();
                $User_ResourceModel = new User_ResourceModel();

                if(StateCode::TRADE_TYPE_DEPOSIT == $trade_row['trade_type_id'])
                {


                    $user_res_row = $User_ResourceModel->getOne($user_id);
                    // 如果是充值订单
                    if ($user_res_row)
                    {
                        $flag_row[] = $User_ResourceModel->edit($user_id, array('user_money'=>$deposit_row['deposit_total_fee']), true); //where
                    }
                    else
                    {
                        $user_res_data['user_money'] = $deposit_row['deposit_total_fee'];
                        $user_res_data['user_id'] = $user_id;
                        $flag_row[] = $User_ResourceModel->add($user_res_data);
                    }
                    //end 用户账户增加充值额度
                    $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_DEPOSIT;
                    $consume_record_row['payment_met_id']  = PaymentModel::PAYMENT_MET_MONEY;
                    $consume_record_row['system_account_type']  = "1"; // 1 账户余额 2 冻结账户里面的
                    $flag_row[] = $Consume_RecordModel->add($consume_record_row);
                    //end 写入充值流水
                }



                
                $deposit_data = array();
                $deposit_data['deposit_state'] = 1;
                
                //数据传入，此处注释掉。
                $deposit_data['store_id'] = array_values(array_column_unique($trade_rows, 'store_id'));
                $deposit_data['chain_id'] = array_values(array_column_unique($trade_rows, 'chain_id'));
                $deposit_data['user_id'] = $user_id;
                
                //store_id
                
                $flag_row[] = $this->edit($deposit_row['deposit_id'], $deposit_data);
                
                
                //$money=0, $recharge_card=0, $points=0, $credit=0, $redpack=0
                
                foreach ($trade_rows as $trade_row)
                {
                    $order_id = $trade_row['order_id'];
                    
                    if ($deposit_total_fee>0 && $trade_row && StateCode::ORDER_PAID_STATE_YES!=$trade_row['trade_is_paid'])
                    {
                        $seller_id = $trade_row['seller_id'];
                        $seller_nickname = '';
    
                        //当前订单需要支付额度
                        $trade_payment_amount = $trade_row['trade_payment_amount'];
                        
                        if ($deposit_total_fee >= $trade_payment_amount)
                        {
                            //订单处理
                            //更改订单状态, 可以完成订单支付状态
                            $trade_data = array();
                            $trade_data['trade_is_paid'] = StateCode::ORDER_PAID_STATE_YES;
                            $trade_data['trade_payment_amount'] = 0;
                            $trade_data['trade_payment_money'] =   $trade_row['trade_payment_money'] + $trade_payment_amount;

                            if(isset($_POST["paymentchannelcode"]) && $_POST["paymentchannelcode"]){
                                // 支付渠道编码，区分支付宝，微信，其他的.......
                                $trade_data["payment_channel_code"] =  $_POST["paymentchannelcode"] ;
                            }

                            $flag_row[] = $Consume_TradeModel->edit($trade_row['consume_trade_id'], $trade_data); //where
    
                            //不是充值订单, 订单支付完成
                            if (StateCode::TRADE_TYPE_DEPOSIT != $trade_row['trade_type_id'])
                            {
                                $paid_order_id_row[] = $order_id;
                            }
    
    
                            $deposit_total_fee = $deposit_total_fee - $trade_payment_amount;
    
                        }
                        else
                        {
                            $trade_payment_amount = $deposit_total_fee;
                            
                            //订单处理
                            //不够支付完成
                            $trade_data = array();
                            $trade_data['trade_payment_amount'] = -$trade_payment_amount;
                            $trade_data['trade_payment_money'] =  $trade_payment_amount;


                            if(isset($_POST["paymentchannelcode"]) && $_POST["paymentchannelcode"]){
                                // 支付渠道编码，区分支付宝，微信，其他的.......
                                $trade_data["payment_channel_code"] =  $_POST["paymentchannelcode"] ;
                            }

                            
                            $flag_row[] = $Consume_TradeModel->edit($trade_row['consume_trade_id'], $trade_data, true); //where
    
                            $deposit_total_fee = 0;
                        }

                        // 白条还款
                        if (StateCode::TRADE_TYPE_BAITIAO == $trade_row['trade_type_id'])
                        {
                           $flag1 = $this -> baitiaoHandler($trade_row);
                        }

                        
                        //订单扣除流水
                        //订单消费流水
                        //涉及佣金结算问题
                        if (StateCode::TRADE_TYPE_SHOPPING == $trade_row['trade_type_id'])
                        {
                            //1. 买家流水及订单扣除
                            $consume_record_row['record_title']  = $trade_row['trade_title'];
                            //$consume_record_row['record_desc']   = $trade_row['trade_title'];
    
                            $consume_record_row['user_id']  = $user_id;
                            $consume_record_row['user_nickname']  = $user_nickname;
                            $consume_record_row['store_id']  = 0;
                            $consume_record_row['chain_id']  = 0;
    
                            $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_SHOPPING;
                            $consume_record_row['record_total']  = -$trade_payment_amount;
                            $consume_record_row['record_money']  = -$trade_payment_amount;

                            $consume_record_row['record_enable']  = "1"; // 有效的

                            // 屏蔽掉，原因，买家账户余额没有变换不用做记录
                            //$flag_row[] = $Consume_RecordModel->add($consume_record_row);
                            //$flag_row[] = $User_ResourceModel->edit($user_id, array('user_money'=>-$trade_payment_amount), true); //where
                            
                            //2. 卖家订单流水增加
                            $consume_record_row['user_id']  = $seller_id;
                            $consume_record_row['user_nickname']  = $seller_nickname;
                            $consume_record_row['store_id']  = $trade_row['store_id'];
                            $consume_record_row['chain_id']  = $trade_row['chain_id'];
    
                            $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_SALES;
                            //$consume_record_row['payment_type_id']  = StateCode::PAYMENT_TYPE_ONLINE;
                            //$consume_record_row['payment_channel_id']  = StateCode::PAYMENT_TYPE_ONLINE;
                            $consume_record_row['record_total']  = $trade_payment_amount;

                            $consume_record_row['record_enable']  = "1"; // 冻结的 2   ， 有效 1
                            $consume_record_row['system_account_type']  = "2"; // 冻结账户里面的


    
                            //卖家收益涉及佣金问题， 可以分多次付款，支付完成才扣佣金
                            if (in_array($order_id, $paid_order_id_row))
                            {
                                $consume_record_row['record_money']  = $trade_payment_amount ; //佣金平台获取。 是否需要加入一个统计字段中？
                                $consume_record_row['record_commission_fee']  = $trade_row['order_commission_fee']; //佣金平台获取

                            }
                            else
                            {
                                $consume_record_row['record_money']  = $trade_payment_amount;
                                $consume_record_row['record_commission_fee'] = 0 ;
                            }
                            $seller_consume_record_rows[] = $consume_record_row ;
                            $flag_row[] = $Consume_RecordModel->add($consume_record_row);
                            
                            //卖家收益，进入冻结中?
                           // $flag_row[] = $User_ResourceModel->edit($seller_id, array('user_money'=>$consume_record_row['record_money']), true); //where
                             // 卖家进入冻结中
                            $flag_row[] = $User_ResourceModel->edit($seller_id, array('user_money_frozen'=>$consume_record_row['record_money']), true);
                        }
                        
                        //线下买单
                        if (StateCode::TRADE_TYPE_FAVORABLE == $trade_row['trade_type_id'])
                        {
                            //1. 买家流水及订单扣除
                            $consume_record_row['record_title']  = $trade_row['trade_title'];
                            //$consume_record_row['record_desc']   = $trade_row['trade_title'];
        
                            $consume_record_row['user_id']  = $user_id;
                            $consume_record_row['user_nickname']  = $user_nickname;
                            $consume_record_row['store_id']  = 0;
                            $consume_record_row['chain_id']  = 0;
        
                            $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_FAVORABLE;
                            $consume_record_row['record_total']  = -$trade_payment_amount;
                            $consume_record_row['record_money']  = -$trade_payment_amount;

                            $consume_record_row['record_enable']  = "1"; // 有效的
                            $consume_record_row['system_account_type']  = "2"; // 冻结账户里面的

                            // 屏蔽掉，原因，买家账户余额没有变换不用做记录
                            // $flag_row[] = $Consume_RecordModel->add($consume_record_row);
                            //$flag_row[] = $User_ResourceModel->edit($user_id, array('user_money'=>-$trade_payment_amount), true); //where
        
                            //2. 卖家订单流水增加
                            $consume_record_row['user_id']  = $seller_id;
                            $consume_record_row['user_nickname']  = $seller_nickname;
                            $consume_record_row['store_id']  = $trade_row['store_id'];
                            $consume_record_row['chain_id']  = $trade_row['chain_id'];
        
                            $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_SALES;
                            //$consume_record_row['payment_type_id']  = StateCode::PAYMENT_TYPE_ONLINE;
                            //$consume_record_row['payment_channel_id']  = StateCode::PAYMENT_TYPE_ONLINE;
                            $consume_record_row['record_total']  = $trade_payment_amount;

                             $consume_record_row['record_enable']  = "1"; // 冻结的
        
                            //卖家收益涉及佣金问题， 可以分多次付款，支付完成才扣佣金
                            if (in_array($order_id, $paid_order_id_row))
                            {
                                $consume_record_row['record_money']  = $trade_payment_amount; //佣金平台获取。 是否需要加入一个统计字段中？
                                $consume_record_row['record_commission_fee']  = $trade_row['order_commission_fee']; //佣金平台获取
            

                            }
                            else
                            {
                                $consume_record_row['record_money']  = $trade_payment_amount;
                            }
                            $seller_consume_record_rows[] = $consume_record_row ;
                            $flag_row[] = $Consume_RecordModel->add($consume_record_row);
        
                            //卖家收益，进入冻结中?
                            //$flag_row[] = $User_ResourceModel->edit($seller_id, array('user_money'=>$consume_record_row['record_money']), true); //where

                              // 卖家进入冻结中
                            $flag_row[] = $User_ResourceModel->edit($seller_id, array('user_money_frozen'=>$consume_record_row['record_money']), true); 
                        }

                        //plus会员开通
                        if (StateCode::TRADE_TYPE_PLUS == $trade_row['trade_type_id'])
                        {
                            //购买plus会员流水
                            $consume_record_row['record_title']  = $trade_row['trade_title'];
                            //$consume_record_row['record_desc']   = $trade_row['trade_title'];
    
                            $consume_record_row['user_id']  = $user_id;
                            $consume_record_row['user_nickname']  = $user_nickname;
                            $consume_record_row['store_id']  = 0;
                            $consume_record_row['chain_id']  = 0;
    
                            $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_PLUS;
                            $consume_record_row['record_total']  = -$trade_payment_amount;
                            $consume_record_row['record_money']  = -$trade_payment_amount;

                            $consume_record_row['record_enable']  = "1"; // 有效的

                            // 屏蔽掉，原因，买家账户余额没有变换不用做记录
                            //$flag_row[] = $Consume_RecordModel->add($consume_record_row);
                            //$flag_row[] = $User_ResourceModel->edit($user_id, array('user_money'=>-$trade_payment_amount), true); //where
                            
                            //2. 平台收款流水
                            $consume_record_row['user_id']  = 10001;
                            $consume_record_row['user_nickname']  = '平台管理员';
                            $consume_record_row['store_id']  = '';
                            $consume_record_row['chain_id']  = '';
    
                            $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_SALES;
                            //$consume_record_row['payment_type_id']  = StateCode::PAYMENT_TYPE_ONLINE;
                            //$consume_record_row['payment_channel_id']  = StateCode::PAYMENT_TYPE_ONLINE;
                            $consume_record_row['record_total']  = $trade_payment_amount;

                            $consume_record_row['record_enable']  = "1"; // 冻结的 2   ， 有效 1
    
                         
                            $flag_row[] = $Consume_RecordModel->add($consume_record_row); 



                            //修改plus会员订单状态和plus会员状态
                            $Plus_UserCardRecordModel = new Plus_UserCardRecordModel();
                            $Plus_UserCardModel = new Plus_UserCardModel();
                            //添加plus会员，先查询用户有没有plus会员 如果没有就添加，有就修改到期时间和状态
                            $Plus_UserModel = new Plus_UserModel();
                            $plus_user = $Plus_UserModel->findOne(array('user_id'=>$plus_user_card_row['user_id']));

                            $plus_user_card_row = $Plus_UserCardModel->findOne(array('id'=>$order_id));
                            $plus_user_card['pay_time'] = get_date();
                            $plus_user_card['status'] = 2;
                            
                            if(in_array($plus_user_card_row['user_id'],$plus_user)){
                                //已存在会员，续费
                                if($plus_user_card_row['card_id']==3){
                                    //年卡 
                                    $plus_user_card['start_time'] = $plus_user['end_time'];
                                    $end_time = strtotime($plus_user['end_time'])+ 365*24*60*60;
                                    $plus_user_card['end_time'] = date('Y-m-d H:i:s',$end_time); 

                                }
                                if($plus_user_card_row['card_id']==2){
                                    //季卡
                                    $plus_user_card['start_time'] = $plus_user['end_time'];
                                    $end_time = strtotime($plus_user['end_time'])+  90*24*60*60;
                                    $plus_user_card['end_time'] = date('Y-m-d H:i:s',$end_time);    
                                }
                                if($plus_user_card_row['card_id']==1){
                                    //月卡 
                                    $plus_user_card['start_time'] = $plus_user['end_time'];
                                    $end_time = strtotime($plus_user['end_time'])+   30*24*60*60;
                                    $plus_user_card['end_time'] = date('Y-m-d H:i:s',$end_time); 
                                }
                                if($plus_user['status']==1){
                                    //有效会员 不改变card_id,续费
                                    $plus_user_edit['end_time'] =  $plus_user_card['end_time'];
                                }else{
                                    //无效会员，等于重新开通
                                    $plus_user_edit['start_time'] =  get_date();
                                    $plus_user_edit['end_time'] =  $plus_user_card['end_time'];
                                    $plus_user_edit['card_ids'] =  $plus_user_card_row['card_id'];
                                }
                                $plus_user_edit['status'] == 1;
                                $Plus_UserModel->edit($plus_user['id'],$plus_user_edit);

                            }else{
                                //开通会员,改变card_id
                                if($plus_user_card_row['card_id']==3){
                                    //年卡 
                                    $plus_user_card['start_time'] = get_date();
                                    $plus_user_card['end_time'] = date('Y-m-d H:i:s',strtotime('+1 year')); 

                                }
                                if($plus_user_card_row['card_id']==2){
                                    //季卡
                                    $plus_user_card['start_time'] = get_date();
                                    $plus_user_card['end_time'] = date('Y-m-d H:i:s',strtotime('+3 month')); 
                                }
                                if($plus_user_card_row['card_id']==1){
                                    //月卡 
                                    $plus_user_card['start_time'] = get_date();
                                    $plus_user_card['end_time'] = date('Y-m-d H:i:s',strtotime('+1 month')); 
                                }
                                $plus_user_add['user_id']     =  $plus_user_card_row['user_id'];
                                $plus_user_add['card_ids']    =  $plus_user_card_row['card_id'];
                                $plus_user_add['status']      =  1;
                                $plus_user_add['create_time'] =  get_date() ;
                                $plus_user_add['start_time']  =  $plus_user_card['start_time'];
                                $plus_user_add['end_time']    =  $plus_user_card['end_time'];
                                $Plus_UserModel->add($plus_user_add);
                               
                            }
                            

                            $plus_user_card['card_status'] = 1;
                            $flag = $Plus_UserCardModel->edit($order_id,$plus_user_card);
                            //添加流水
                            $plus_user_card_record['card_id'] = $plus_user_card_row['card_id'];
                            $plus_user_card_record['user_card_id'] = $plus_user_card_row['id'];
                            $plus_user_card_record['user_id'] = $plus_user_card_row['user_id'];
                            $plus_user_card_record['user_name'] = $plus_user_card_row['user_name'];
                            $plus_user_card_record['card_price'] = $plus_user_card_row['card_price'];
                            $plus_user_card_record['pay_time'] = get_date();
                            $plus_user_card_record['create_time'] = $plus_user_card_row['card_id'];
                            $plus_user_card_record['start_time'] = $plus_user_card['start_time'];
                            $plus_user_card_record['end_time'] = $plus_user_card['end_time'];
                            $plus_user_card_record['status'] = 2;
                            $Plus_UserCardRecordModel->add($plus_user_card_record);
                        }


                        //vip会员升级
                        if (StateCode::TRADE_TYPE_VIP == $trade_row['trade_type_id'])
                        {
                            //vip会员升级流水
                            $consume_record_row['record_title']    = $trade_row['trade_title'];
                            $consume_record_row['user_id']         = $user_id;
                            $consume_record_row['user_nickname']   = $user_nickname;
                            $consume_record_row['store_id']        = 0;
                            $consume_record_row['chain_id']        = 0;
                            $consume_record_row['trade_type_id']   = StateCode::TRADE_TYPE_VIP;
                            $consume_record_row['record_total']    = -$trade_payment_amount;
                            $consume_record_row['record_money']    = -$trade_payment_amount;
                            $consume_record_row['record_enable']   = "1"; // 有效的

                            // 屏蔽掉，原因，买家账户余额没有变换不用做记录
                            //$flag_row[] = $Consume_RecordModel->add($consume_record_row);
                            //$flag_row[] = $User_ResourceModel->edit($user_id, array('user_money'=>-$trade_payment_amount), true); //where

                            //2. 平台收款流水
                            $consume_record_row['user_id']         = 10001;
                            $consume_record_row['user_nickname']   = '平台管理员';
                            $consume_record_row['store_id']        = '';
                            $consume_record_row['chain_id']        = '';
                            $consume_record_row['trade_type_id']   = StateCode::TRADE_TYPE_SALES;
                            $consume_record_row['record_total']    = $trade_payment_amount;
                            $consume_record_row['record_enable']   = "1"; // 冻结的 2   ， 有效 1
                            $flag_row[] = $Consume_RecordModel->add($consume_record_row);
                        }


                        // 如果有佣金支付，记录商家的佣金记录并且减去商家的账户余额
                        // 商家用账户余额支付给平台佣金
                        // 记录并且计算商家的佣金
                        if(in_array($order_id, $paid_order_id_row) && $trade_row['order_commission_fee'] >0){

                            foreach($seller_consume_record_rows as $recodrkey=>$recordval){

                                    $record_money = $trade_row['order_commission_fee'] ;
                                    $recordval["record_money"] = "-".$record_money ;
                                    $recordval["record_commission_fee"] = 0 ;
                                    $recordval["trade_type_id"] =  StateCode::TRADE_TYPE_COMMISSION ; // 佣金类型
                                    $recordval["record_enable"] = 1 ; // 1 有效的  2 冻结的

                                    $recordval["record_title"] =  $recordval["record_title"]."【交易佣金】";
                                    $recordval['system_account_type']  = "2"; // 冻结账户里面的

                                    $flag_row[] = Consume_RecordModel::getInstance()->add($recordval);
                                    $seller_resource_data = array();
                                    $seller_resource_data['user_money_frozen'] = "-".$record_money ; ;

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
                            $plantform_consume_record_row['system_account_type']  = "2"; // 1 账户余额变化 2 冻结账户里面的
                            $flag_row[] = Consume_RecordModel::getInstance()->add($plantform_consume_record_row);
                            // 平台冻结资金增加
                            $platform_resource_data = array();
                            $platform_resource_data['user_money_frozen'] = $plantform_consume_record_row["record_money"] ;
                            $flag_row[] = User_ResourceModel::getInstance()->edit( $plantform_consume_record_row["user_id"], $platform_resource_data, true);


                        }




                    }
                    else
                    {
    
                        //不是充值订单, 订单支付完成
                        // 上门服务 SP* 交易不走购物 setPaidYes
                        if (StateCode::TRADE_TYPE_DEPOSIT != $trade_row['trade_type_id']
                            && strncmp(strval($order_id), 'SP', 2) !== 0)
                        {
                            $paid_order_id_row[] = $order_id;
                        }
                    }
                }
                

                if (is_ok($flag_row))
                {
    
                    if ($paid_order_id_row)
                    {
                        //远程服务器订单更改放入
    
                        //本地服务器订单更改
                        try
                        {
                            $flag_row[] = Order_BaseModel::getInstance()->setPaidYes($paid_order_id_row);
                            //Order_BaseModel::getInstance()->setPaidYes($paid_order_id_row);
                        }
                        catch (Exception $e)
                        {
    
                            Zero_Log::log($e->getMessage(), Zero_Log::ERROR, 'pay_order_setPaidYes');
                        }
                    }
    
                    try
                    {
                        // todo 暂时直接进入账户中，所以只有余额变动提醒
                        if (is_ok($flag_row)){
                            $message_id = 'balance-change-reminder';
                            $args = array(
                                //'change_amount' => $consume_record_row['record_money'],
                                'user_money' => $consume_record_row['record_money'],
                                'des' => $consume_record_row['record_desc'],
                                'user_money_freeze' => '0.00',
                            );
                            Message_TemplateModel::getInstance()->sendNoticeMsg($user_id, 0, $message_id, $args);
                        }
                    }
                    catch (Exception $e)
                    {

                    }
                    
                    return $return_insert_id ? $deposit_row['deposit_id'] : is_ok($flag_row);
                }
                else
                {
                    return false;
                }
			}
			else
			{
			    if ($paid_order_id_row)
                {
                    //本地服务器订单更改
                    try
                    {
                        $flag_row[] = Order_BaseModel::getInstance()->setPaidYes($paid_order_id_row);
                    }
                    catch (Exception $e)
                    {
                        Zero_Log::log($e->getMessage(), Zero_Log::ERROR, 'pay_order_setPaidYes');
                    }
    
                }
                
				return $return_insert_id ? $deposit_row['deposit_id'] : true;;
			}
		}
		else
		{
			return false;
		}
	}

	/**
	 * 支付完成后,异步通知商城,更新订单状态
	 *
	 * @param  array $order_id  需要修改状态的订单
	 * @return bool  处理结果
	 * @access public
	 */
	public function notifyShop($order_id)
	{
	    $notifyRow = is_array($order_id) ? $order_id : array('order_id' => $order_id);
	    $oidRaw = isset($notifyRow['order_id']) ? strval($notifyRow['order_id']) : '';
	    $firstOid = trim(explode(',', $oidRaw)[0]);

	    // 上门服务支付单（SP…）：禁止改 shop order_info，只更新 trade + 分流 svc
	    if ($firstOid !== '' && strncmp($firstOid, 'SP', 2) === 0)
	    {
	        $trade = new Consume_TradeModel();
	        $ok = $trade->edit($oidRaw, array('trade_is_paid' => StateCode::ORDER_PAID_STATE_YES));
	        try
	        {
	            $this->notifyServicePaymentIfNeeded($notifyRow);
	        }
	        catch (Exception $e)
	        {
	            Zero_Log::log('svc_pay_notify:' . $e->getMessage(), Zero_Log::ERROR, 'svc_payment_notify');
	        }
	        return $ok;
	    }

	    $order = new Order_InfoModel();

        $order->edit($notifyRow['order_id'],['order_is_paid' => StateCode::ORDER_PAID_STATE_YES]);

	    $trade = new Consume_TradeModel();

	    //file_put_contents('88.txt','支付成功',FILE_APPEND);

        $ok = $trade->edit($notifyRow['order_id'],['trade_is_paid' => StateCode::ORDER_PAID_STATE_YES]);

        // 上门服务：支付成功后分流入账 svc_payment（幂等；SP 前缀或 mall_trade_no 映射）
        try
        {
            $this->notifyServicePaymentIfNeeded($notifyRow);
        }
        catch (Exception $e)
        {
            Zero_Log::log('svc_pay_notify:' . $e->getMessage(), Zero_Log::ERROR, 'svc_payment_notify');
        }

        return $ok;
	}

    /**
     * 将商城支付成功通知映射到上门服务支付单（商业级幂等入账）
     * @param array $notifyRow processDeposit 后的 notify 行（含 order_id / deposit_trade_no / deposit_total_fee）
     */
    protected function notifyServicePaymentIfNeeded($notifyRow)
    {
        if (!is_array($notifyRow) || empty($notifyRow['order_id']))
        {
            return;
        }
        $boot = ROOT_PATH . '/shop/modules/service/lib/ServiceBootstrap.php';
        if (!is_file($boot))
        {
            return;
        }
        require_once $boot;
        ServiceBootstrap::load();

        $parts = explode(',', strval($notifyRow['order_id']));
        $channelTradeNo = isset($notifyRow['deposit_trade_no']) ? strval($notifyRow['deposit_trade_no']) : '';
        $notifyId = '';
        if (!empty($notifyRow['deposit_notify_id']))
        {
            $notifyId = strval($notifyRow['deposit_notify_id']);
        }
        else if ($channelTradeNo !== '')
        {
            $notifyId = $channelTradeNo;
        }

        foreach ($parts as $mallTradeNo)
        {
            $mallTradeNo = trim($mallTradeNo);
            if ($mallTradeNo === '')
            {
                continue;
            }
            $payment = null;
            if (strncmp($mallTradeNo, 'SP', 2) === 0)
            {
                $payment = ServicePaymentAdapter::getByNo($mallTradeNo);
            }
            if (!$payment)
            {
                $payment = ServiceDb::fetchOne(
                    "SELECT * FROM `svc_payment` WHERE `mall_trade_no`='" . ServiceDb::escape($mallTradeNo) . "'"
                    . " AND `status`='PENDING' ORDER BY `id` DESC LIMIT 1"
                );
            }
            if (!$payment && strncmp($mallTradeNo, 'SP', 2) !== 0)
            {
                // 亦尝试 payment_no 直接相等（部分通道可能回传 payment_no）
                $payment = ServicePaymentAdapter::getByNo($mallTradeNo);
            }
            if (!$payment)
            {
                continue;
            }
            // 金额以服务侧支付单为准（分），避免渠道元/分单位歧义
            $paidFen = intval($payment['amount']);
            $nid = $notifyId !== '' ? $notifyId : ('dep_' . $mallTradeNo);
            ServicePaymentAdapter::handleChannelNotify(
                $payment['payment_no'],
                $paidFen,
                $channelTradeNo !== '' ? $channelTradeNo : ('CH' . $mallTradeNo),
                $nid
            );
            if (empty($payment['mall_trade_no']) || $payment['mall_trade_no'] !== $mallTradeNo)
            {
                ServiceDb::update('svc_payment', array(
                    'mall_trade_no' => $mallTradeNo,
                    'updated_at'    => ServiceDb::now(),
                ), '`id`=' . intval($payment['id']));
            }
        }
    }


    public function doRefund($return)
    {
        $returnId = $return['return_id'];
        $userId = $return['buyer_user_id'];
        $storeId  = $return['store_id'];
        $store = Store_BaseModel::getInstance()->getOne($storeId);
        $sellerId = $store['user_id'];
        if (!$sellerId)
        {
            throw new Exception(__('卖家信息有误'));
        }
        if (!$userId)
        {
            throw new Exception(__('买家信息有误'));
        }
        //当前订单需要支付额度
        $returnRefundAmount   = $return['return_refund_amount'];
        if(!$returnRefundAmount || !$returnRefundAmount < 0){
            throw new Exception(__('退款金额有误'));
        }
        $time = time();
        $flagRow = [];

        // 1 平台先退佣金给商家
        // 2：商家退钱给买家
        // 平台退回佣金
        $returnCommisionFee = $return['return_commision_fee'];
        if($returnCommisionFee > 0){
            $adminResource = User_ResourceModel::getInstance()->getOne(PLANTFORM_UID);
            //先从冻结余额里面退再从可用余额里面退必须保证用户可以退款
            $userMoney = $adminResource['user_money'];//可用余额
            $userMoneyFrozen = $adminResource['user_money_frozen'];//冻结余额
            $adminResourceArr = [];

            if($userMoneyFrozen >= $returnCommisionFee){
                // 减去冻结资金
                $adminResourceArr['user_money_frozen'] = -$returnCommisionFee;
            }else{
                // 减去冻结资金
                $adminResourceArr['user_money_frozen'] = "-".$userMoneyFrozen ;
                $user_money_returncash = $returnCommisionFee - $userMoneyFrozen ;
                // 减去账户余额
                $adminResourceArr['user_money'] = "-".$user_money_returncash ;
            }
            $flag = User_ResourceModel::getInstance()->edit(PLANTFORM_UID, $adminResourceArr, true);
            if(check_rs($flag,$flagRow) === false){
                throw new Exception(__('平台佣金退款失败'));
            }
            $adminRecord = [];//流水记录
            $adminRecord['order_id'] = $returnId;
            $adminRecord['user_id'] = PLANTFORM_UID;
            $adminRecord['record_date'] = date('Y-m-d', $time);
            $adminRecord['record_year'] = date('Y', $time);
            $adminRecord['record_month'] = date('n', $time);
            $adminRecord['record_day'] = date('j', $time);
            $adminRecord['record_title'] = __('退款单:') . $return['return_id'];
            $adminRecord['record_time']  = date('Y-m-d H:i:s', $time);
            $adminRecord['payment_met_id']  = PaymentModel::PAYMENT_MET_MONEY;
            $adminRecord['record_money']  = -$returnCommisionFee;
            $adminRecord['trade_type_id']  = StateCode::TRADE_TYPE_COMMISSION;
            $flag = Consume_RecordModel::getInstance()->add($adminRecord);
            if(check_rs($flag,$flagRow) === false){
                throw new Exception(__('添加平台佣金流水记录失败'));
            }

            // 给卖家增加账户余额
            // 佣金退回给卖家
            $sellerRecord = [];//买家流水记录
            $sellerRecord['order_id'] = $returnId;
            $sellerRecord['user_id'] = $sellerId;
            $sellerRecord['record_date'] = date('Y-m-d', $time);
            $sellerRecord['record_year'] = date('Y', $time);
            $sellerRecord['record_month'] = date('n', $time);
            $sellerRecord['record_day'] = date('j', $time);
            $sellerRecord['record_title'] = __('退款单:') . $return['return_id'];
            $sellerRecord['record_time']  = date('Y-m-d H:i:s', $time);
            $sellerRecord["record_money"] = $returnCommisionFee ;
            $sellerRecord["payment_met_id"] = PaymentModel::PAYMENT_MET_MONEY ;
            $sellerRecord["trade_type_id"] =  StateCode::TRADE_TYPE_COMMISSION ;
            $sellerRecord['record_title']=  $sellerRecord['record_title']."【退交易佣金】";
            //添加流水记录
            $flag = Consume_RecordModel::getInstance()->add($sellerRecord);
            if(check_rs($flag,$flagRow) === false){
                throw new Exception(__('添加佣金退款记录失败'));
            }
            //修改用户余额
            $sellerResource = [] ;
            $sellerResource = ['user_money_frozen' => $returnCommisionFee];
            $flag = User_ResourceModel::getInstance()->edit($sellerId, $sellerResource, true);
            if(check_rs($flag,$flagRow) === false){
                throw new Exception(__('平台退佣金失败'));
            }
        }
        $sellerRecord = [];//买家流水记录
        $sellerRecord['order_id'] = $returnId;
        $sellerRecord['user_id'] = $sellerId;
        $sellerRecord['record_date'] = date('Y-m-d', $time);
        $sellerRecord['record_year'] = date('Y', $time);
        $sellerRecord['record_month'] = date('n', $time);
        $sellerRecord['record_day'] = date('j', $time);
        $sellerRecord['record_title'] = __('退款单:') . $return['return_id'];
        $sellerRecord['record_time']  = date('Y-m-d H:i:s', $time);
        $sellerRecord['payment_met_id']  = PaymentModel::PAYMENT_MET_MONEY;
        $sellerRecord['record_money']  = -$returnRefundAmount;
        $sellerRecord['trade_type_id']  = StateCode::TRADE_TYPE_REFUND_GATHERING;

        //商家余额  先从冻结余额里面退 如果不足就从可用余额里面退 如果商家余额不足 继续退款 必须保证用户的钱可退 退款之后商家的余额为负值
        $sellerResource = User_ResourceModel::getInstance()->getOne($sellerId);
        $userMoney = $sellerResource['user_money'];//可用余额
        $userMoneyFrozen = $sellerResource['user_money_frozen'];//冻结余额


        $sellerResourceArr = [];
        if($userMoneyFrozen >= $returnRefundAmount){
            // 减去冻结资金
            $sellerResourceArr['user_money_frozen'] = -$returnRefundAmount;
        }else{
            // 减去冻结资金
            $sellerResourceArr['user_money_frozen'] = "-".$userMoneyFrozen ;
            $user_money_returncash = $returnRefundAmount - $userMoneyFrozen ;
            // 减去账户余额
            $sellerResourceArr['user_money'] = "-".$user_money_returncash ;
        }

        $flag = User_ResourceModel::getInstance()->edit($sellerId, $sellerResourceArr, true);
        if(check_rs($flag,$flagRow) === false){
            throw new Exception(__('用户退款失败'));
        }
        $flag = Consume_RecordModel::getInstance()->add($sellerRecord);
        if(check_rs($flag,$flagRow) === false){
            throw new Exception(__('添加退款记录失败'));
        }

        return is_ok($flagRow) ? $returnId : false;
    }

    // 处理白条还款功能 , 还款成功，更新白条的一下信息
    public function  baitiaoHandler($tradrows=[]){
      $falg = true ;

       $billrecordid = $tradrows["billrecordid"] ;
       $billnoid = $tradrows["billnoid"] ;
       $baitiaoaccountid = $tradrows["baitiaoaccountid"] ;
       $trade_amount = $tradrows["trade_amount"] ;

        $Baitiao_RepayrecordModel = new Baitiao_RepayrecordModel();
        $Baitiao_ConsumerecordModel = new Baitiao_ConsumerecordModel();

        // 更新还款流水 ，更新状态
        $recorddata = array();
        $recorddata['status'] = 2     ; //
        $recorddata['paytime'] = date("Y-m-d H:i:s")    ; // 账号类型
        $flag1 =  $Baitiao_RepayrecordModel->editBase($billrecordid, $recorddata);

        // 查询一下还款的本金
        $where = [] ;
        $where["id"] = $billrecordid;
        $billrecordinfo = $Baitiao_RepayrecordModel ->findOne($where);
        $bashcash = $billrecordinfo["bashcash"] ;


        // 账单更新已经还款的金额
        $consumedata = [] ;
        $consumedata['repaycash'] = $trade_amount ;  // 实际还款总额 本金 + 利息
        $consumedata['repaybashcash'] = $bashcash ; // 还款本金
        $consumedata['returnpaytime'] =  date("Y-m-d H:i:s")    ; // 这个账单的还款时间

        $flag1  = Baitiao_ConsumerecordModel::getInstance()->edit($billnoid, $consumedata, true);

        // 如果本金 已经还完 则结束

        $where = [] ;
        $where["id"] = $billnoid;
        $billrecordinfo = $Baitiao_ConsumerecordModel ->findOne($where);
        $repaybashcash = $billrecordinfo["repaybashcash"] ;
        $record_total = $billrecordinfo["record_total"] ;
        if($repaybashcash >= $record_total){
            $consumedata = [] ;
            $consumedata['repaystatus'] = 2 ;  //2 结清
            $flag1  = Baitiao_ConsumerecordModel::getInstance()->edit($billnoid, $consumedata, true);
        }

        // 白条账户变化
        // 更新使用的额度，减少
        $baitiaoresourcedata = [] ;
        $baitiaoresourcedata['usedlimit'] = "-".$bashcash ;
        $flag1 = Baitiao_UserresourceModel::getInstance()->edit($baitiaoaccountid, $baitiaoresourcedata, true);

        return $falg ;
    }

}

