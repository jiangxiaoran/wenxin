<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 订单结算模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-11-07, Javi
 * @version    1.0
 * @todo
 */
class Order_SettlementModel extends Zero_Model
{
    public $_cacheName       = 'order';
    public $_tableName       = 'order_settlement';
    public $_tablePrimaryKey = 'os_id';
    public $_useCache        = false;
    public $_useListCache    = false;
    static $settletype = 1 ; 
    // 结算方式 1 以时间区间为标准  在某一个结算周期以内的以 完成的订单  和 完成的退款单参与结算
    static $message = "" ;//提示消息

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'order_settlement_cond'=>array(
            'store_id' => null,
            'os_state' => null,
            'os_id'=>null,
            'store_name' => null,
            'os_datetime' => null,
            'kind_id' =>null ,
            'third_status' =>null,
            'ylrecordtime' =>null,

        )
    );

    public $_validateRules = array('integer'=>array('os_start_time', 'os_end_time', 'os_state', 'store_id', 'kind_id'), 'numeric'=>array('os_order_amount', 'os_shipping_amount', 'os_order_return_amount', 'os_commission_amount', 'os_commission_return_amount', 'os_store_expense_amount', 'os_amount'), 'date'=>array('os_datetime', 'os_date', 'os_pay_date'));

    public $_validateLabels= array();


    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='shop_data', &$user=null)
    {
        $this->_useCache  = CHE;

        $this->_tabelPrefix  = TABLE_SHOP_DATA_PREFIX;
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


    //店铺实物订单结算
    public function settleOrder( $store_id )
    {   
        //冗余判断计算
        $settle_circle  = Store_ConfigModel::getSettleCircle($store_id);
        $sc_settle_time = Store_ConfigModel::getSettleTime($store_id);

        if($settle_circle>0){
        }else{
            return false ;
        }
       
        $store_base = Store_BaseModel::getInstance()->get( $store_id );
        //月结算
        if (30 == $settle_circle)
        {
            //$sc_settle_time
            $next_settle_time = strtotime("+1 month", $sc_settle_time);
        }
        else
        {
            $next_settle_time = strtotime("+{$settle_circle} days", $sc_settle_time);
        }

        //是否触发结算
        if ($next_settle_time < time()){

            $rs_row = array();

            //计算订单数据
            $order_column_row = [
                'store_id' => $store_id,
                'order_deal_time:>=' => $sc_settle_time,
                'order_deal_time:<' => $next_settle_time,
                'order_state_id' => StateCode::ORDER_STATE_FINISH,
                'order_is_settlemented' => 0,
            ];
            
            $Order_BaseModel = new Order_BaseModel();

            $settle_order    = $Order_BaseModel->settleOrder($order_column_row);
            
            //计算退单数据
            $sc_settle_time_return = date("Y-m-d H:i:s",$sc_settle_time);
            $next_settle_time_return = date("Y-m-d H:i:s",$next_settle_time);
            $return_column_row = [
                'store_id' => $store_id,
                'return_finish_time:>=' => $sc_settle_time_return,
                'return_finish_time:<' => $next_settle_time_return,
                'return_state_id' => StateCode::RETURN_PROCESS_FINISH,
                'return_is_settlemented' => 0,
            ];

            $Order_ReturnModel = new Order_ReturnModel();

            $settle_return     = $Order_ReturnModel->settleReturn( $return_column_row );

            //结算单编号（年月日订单type店铺id）
           
            $Number_SeqModel = new Number_SeqModel();
            $type_code = StateCode::getCode(StateCode::ORDER_TYPE_ST);
            $order_id  = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-', $type_code, date('Ymd')));

            $add_settle_row['os_id'] = sprintf('%s', $order_id);
            //开始时间
            $add_settle_row['os_start_time'] = $sc_settle_time;
            //结束时间
            $add_settle_row['os_end_time'] = $next_settle_time;
            //订单金额
            $add_settle_row['os_order_amount'] = $settle_order['order_amount'];
            //佣金金额
            $add_settle_row['os_commission_amount'] = $settle_order['commission_amount'];
            //红包金额
            $add_settle_row['os_redpacket_amount'] = $settle_order['redpacket_amount'];
            //运费
            $add_settle_row['os_shipping_amount'] = $settle_order['shipping_amount'];
            //退单金额
            $add_settle_row['os_order_return_amount'] = $settle_return['return_amount'];
            //退还金额
            $add_settle_row['os_commission_return_amount'] = $settle_return['return_commision_amount'];
            //退还红包金额
            $add_settle_row['os_redpacket_return_amount'] = $settle_return['return_redpacket_amount'];
            
            // 分站佣金
            $add_settle_row['os_subsite_commission_amount'] = $settle_order['subsite_commission_amount'];
            // 分站退还佣金
            $add_settle_row['os_subsite_commission_return_amount'] = $settle_return['return_subsite_commision_amount'];
            //店铺促销活动费用
            $add_settle_row['os_store_expense_amount '] = 0;
            //应结金额（订单金额（含运费）+红包金额-佣金金额-退单金额-退还红包金额+退还佣金-店铺费用+定金订单中的未退定金+下单时使用的平台红包-全部退款时应扣除的平台红包）
            
            $add_settle_row['os_amount'] = $settle_order['order_amount'] + $settle_order['redpacket_amount'] - $settle_order['commission_amount'] - $settle_return['return_amount'] - $settle_return['return_redpacket_amount'] + $settle_return['return_commision_amount'] - 
            $settle_order['subsite_commission_amount'] +  $settle_return['return_subsite_commision_amount'] ;
            //生成结算单时间
            $add_settle_row['os_datetime'] = get_datetime();
            //结算单年月
            $add_settle_row['os_date'] = date('Y-m-d');
            //结算订单类型
            $add_settle_row['kind_id'] = 0;

              //店铺id
            $add_settle_row['store_id'] = $store_id ;
            //店铺名

            $add_settle_row['store_name'] = $store_base[$store_id]['store_name'];
            
            $order_ids = $settle_order['order_ids'] ;
            $add_settle_row['os_order_ids'] = implode(",",$order_ids) ; // 记录订单的信息


            $os_return_ids = $settle_return['return_ids'];
            if($os_return_ids){
                 $add_settle_row['os_return_ids'] = implode(",",$os_return_ids) ; // 记录订单的信息
            }else{
                 $add_settle_row['os_return_ids'] = ""; // 退款单记录信息
            }
           
            
           
            $flag = $this->add($add_settle_row);
          
            check_rs($flag,$rs_row);
            
            //修改点单结算状态
            if( $settle_order['order_ids'] ){
                $flag = Order_InfoModel::getInstance()->edit($settle_order['order_ids'],['order_settlement_time' => get_datetime() ,'order_is_settlemented' =>1]);
                check_rs($flag,$rs_row);
            }

            //修改退单状态
            if( $settle_return['return_ids'] ){
                $flag = Order_ReturnModel::getInstance()->edit($settle_return['return_ids'],['return_settlement_time' => get_datetime() ,'return_is_settlemented' =>1]);
                check_rs($flag,$rs_row);
            }

            //修改店铺结算时间
            $sc_settle_last_time = $sc_settle_time;
            //月结算
            if (30 == $settle_circle)
            {
                //$sc_settle_time
                $sc_settle_next_time = strtotime("+1 month", $next_settle_time);
            }
            else
            {
                $sc_settle_next_time = strtotime("+{$settle_circle} days", $next_settle_time);
            }

            $flag = Store_ConfigModel::getInstance()->edit($store_id,['sc_settle_last_time'=>$next_settle_time,'sc_settle_next_time'=>$sc_settle_next_time]);
            check_rs($flag,$rs_row);
        }
        
        
        return $rs_row ? is_ok( $rs_row ) : true;
    }

    /**
     * 执行结算完成操作
     *
     * @param  float $amount 结算金额
     * @param  int $user_id 用户ID
     * @return bool  处理结果
     * @access public
     */

    public function doSettle($amount,$user_id,$order_id = '')
    {
        self::$message = Consume_TradeModel::$message ;//提示消息
        return Consume_TradeModel::getInstance()->doSettle($amount,$user_id,$order_id);
    }
    
  


    


    /**
     * 结算单个数
     * @return int
     * @access public
     */
    public function getSettleNumByWhere($where = [])
    {
        return $this->getNum($where);
    }


    /**
     * 结算单金额
     * @return float
     * @access public
     */
    public function getSettleSumByWhere($where = [])
    {   

        return $this->getSum('os_amount',$where);
    }

    /**
     * 待结算单金额
     * @return float
     * @access public
     */
    public function getWaitSettleSumByWhere($where = [])
    {   
        // 没有完成的都是待结算的
        $where["os_state:IN"] = array(1,2,3) ; 
        $data = array_shift($this->getSum( 'os_amount',$where ));
        return $data['os_amount'] ? number_format($data['os_amount'],2) : 0;

    }




    //店铺实物订单结算
    // 冻结资金直接到店铺余额中去
    //可以申请，申请的时候 从 商家冻结是0  账户余额 0  商家同意以后  从商家账户减去 10  -10  相当于前平台10块钱。 0  。
    // 结算的这个单子能计算 10   从冻结减去  -10  账户余额多出   如果冻结资金里面的钱不够，这个订单先不结算 ，等到里面的钱足够了 ，才结算
    public function settleNomalOrder( $store_id )
    {
        $rs_row = array();
        //冗余判断计算
        $settle_circle  = Store_ConfigModel::getSettleCircle($store_id);
        $sc_settle_time = Store_ConfigModel::getSettleTime($store_id);

        $store_info = array();
        $seller_id = 0 ;
        $user_money = 0 ;
        $user_money_frozen = 0 ;
        $store_base = Store_BaseModel::getInstance()->get( $store_id );
        if($store_base){
            $store_base = array_values($store_base);
            $store_info = $store_base[0];
            $seller_id =  $store_info["user_id"] ;
            $where = array();
            $where["user_id"] = $seller_id ;
            $userresource= User_ResourceModel::getInstance() ->findOne($where);
            $user_money = $userresource["user_money"];
            $user_money_frozen = $userresource["user_money_frozen"];
        }

        //月结算
        if (30 == $settle_circle)
        {
            //$sc_settle_time
            $next_settle_time = strtotime("+1 month", $sc_settle_time);
        }
        else
        {
            $next_settle_time = strtotime("+{$settle_circle} days", $sc_settle_time);
        }

        $rs_row = array();
        //是否触发结算
        if ($next_settle_time < time()) {


            //计算订单数据
            $order_column_row = [
                'store_id' => $store_id,
                'order_deal_time:<' => $next_settle_time,
                'order_state_id' => StateCode::ORDER_STATE_FINISH,
                 'order_is_settlemented' => 0,
            ];

            $sort = array();
            $sort["order_deal_time"] = "ASC";

            $Order_BaseModel = Order_BaseModel::getInstance();
            $Order_InfoModel = Order_InfoModel::getInstance();
            $Order_DataModel = Order_DataModel::getInstance();
            $Order_ReturnModel = new Order_ReturnModel();
            $order_info_rows = $Order_InfoModel->find($order_column_row, $sort);

            $order_id_rows = array_column($order_info_rows, 'order_id');
            $order_base_rows = $Order_BaseModel->get($order_id_rows);
            $order_data_rows = $Order_DataModel->get($order_id_rows);

            $data = [];
            foreach ($order_id_rows as $order_id) {
                $data[$order_id] = array_merge($order_base_rows[$order_id], $order_data_rows[$order_id], $order_info_rows[$order_id]);
            }
            // 订单处理
            foreach ($data as $k => $v) {
                //开启事务
                $Order_BaseModel->sql->startTransactionDb();
                $order_id = $v["order_id"];
                $settle_orderids = [];
                //订单金额
                $order_amount = $v["order_payment_amount"];
                //运费
                $shipping_amount = $v["order_shipping_fee"];
                //佣金金额
                $commission_amount = $v["order_commission_fee"];
                //红包金额
                $redpacket_amount = $v["order_redpacket_price"];
                //分站佣金
                $subsite_commission_amount = $v["subsite_order_commission_fee"];

                $return_amount = 0;
                $return_redpacket_amount = 0;
                $return_commision_amount = 0;
                $return_subsite_commision_amount = 0;

                $return_ids = array();
                $where = array();
                $where["order_id"] = $order_id;
                $where["return_is_settlemented"] = 0;
                $where["return_state_id"] = StateCode::RETURN_PROCESS_FINISH;
                $settle_return = $Order_ReturnModel->find($where);

                foreach ($settle_return as $rk => $rv) {
                    $return_amount += $rv["return_refund_amount"];
                    $return_redpacket_amount += $rv["return_redpacket_amount"];
                    $return_commision_amount += $rv["return_commision_fee"];
                    $return_subsite_commision_amount += $rv["return_subsite_commision_fee"];
                    $return_ids[] = $rv["return_id"];

                }

                // 店铺结算的金额
                $store_cash = $order_amount + $redpacket_amount - $commission_amount - $return_amount - $return_redpacket_amount + $return_commision_amount - $subsite_commission_amount + $return_subsite_commision_amount;

                if ($user_money_frozen >= $store_cash) {

                    // 冻结资金的钱足够
                    // 商家结算
                    $seller_resource_data = array();
                    $seller_resource_data["user_money"] = $store_cash;
                    $seller_resource_data["user_money_frozen"] = -$store_cash;
                    $flag1 = User_ResourceModel::getInstance()->edit($seller_id, $seller_resource_data, true);
                    check_rs($flag1, $rs_row);
                    $user_money_frozen = $user_money_frozen - $store_cash;

                    // 平台的结算金额
                    $plat_cash = $commission_amount - $return_commision_amount - $redpacket_amount + $return_redpacket_amount;
                    if ($plat_cash >= 0) {
                        $resource_data = array();
                        $resource_data["user_money"] = $plat_cash;
                        $resource_data["user_money_frozen"] = -$plat_cash;
                        $plat_id = PLANTFORM_UID;
                        $flag1 = User_ResourceModel::getInstance()->edit($plat_id, $resource_data, true);
                        check_rs($flag1, $rs_row);
                    }
                    $settle_orderids[] = $order_id;
                }

                if($seller_id >0){
                }else{
                    $settle_orderids = [] ;
                    // 无店铺的情况下
                    // 平台的结算金额
                    $plat_cash = $commission_amount - $return_commision_amount - $redpacket_amount + $return_redpacket_amount;
                    if ($plat_cash >= 0) {
                        $resource_data = array();
                        $resource_data["user_money"] = $plat_cash;
                        $resource_data["user_money_frozen"] = -$plat_cash;
                        $plat_id = PLANTFORM_UID;
                        $flag1 = User_ResourceModel::getInstance()->edit($plat_id, $resource_data, true);
                        check_rs($flag1, $rs_row);
                    }
                    $settle_orderids[] = $order_id;
                }


                //修改点单结算状态
                if ($settle_orderids) {
                    $flag = Order_InfoModel::getInstance()->edit($settle_orderids, ['order_settlement_time' => get_datetime(), 'order_is_settlemented' => 1]);
                    check_rs($flag, $rs_row);
                    if ($return_ids) {
                        $flag = Order_ReturnModel::getInstance()->edit($return_ids, ['return_settlement_time' => get_datetime(), 'return_is_settlemented' => 1]);
                        check_rs($flag, $rs_row);
                    }
                }




                if (is_ok($rs_row) && $Order_BaseModel->sql->commitDb())
                {
                }
                else
                {
                    $Order_BaseModel->sql->rollBackDb();
                }


            }


            //修改店铺结算时间
            $sc_settle_last_time = $sc_settle_time;
            //月结算
            if (30 == $settle_circle) {
                $sc_settle_next_time = strtotime("+1 month", $next_settle_time);
            } else {
                $sc_settle_next_time = strtotime("+{$settle_circle} days", $next_settle_time);
            }
            $flag = Store_ConfigModel::getInstance()->edit($store_id, ['sc_settle_last_time' => $next_settle_time, 'sc_settle_next_time' => $sc_settle_next_time]);
            check_rs($flag, $rs_row);

        }

        return $rs_row ? is_ok( $rs_row ) : true;
    }




    //店铺结算
    // 这个主要是以订单为基本单元
    public function settleXuyouOrder($store_id)
    {
        if($store_id >0){
        }else{
            return true ;
        }
        //冗余判断计算
        $settle_circle  = Store_ConfigModel::getSettleCircle($store_id);
        $sc_settle_time = Store_ConfigModel::getSettleTime($store_id);

        if($settle_circle>0){
        }else{
            return false ;
        }
        $store_base = Store_BaseModel::getInstance()->get( $store_id );
        if($store_base){

        }else{
            return true ;
        }
        //月结算
        if (30 == $settle_circle)
        {
            //$sc_settle_time
            $next_settle_time = strtotime("+1 month", $sc_settle_time);
        }
        else
        {
            $next_settle_time = strtotime("+{$settle_circle} days", $sc_settle_time);
        }

        $accounttype  = 0 ; // 结算方式 0  商城自带的  1 银联资管分账
        // 查询一下分账模式
        $where = array();
        $where["code"] = "yinlian";
        $Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
        $plamptAccount = $Separate_BaseModel -> findOne($where);
        if($plamptAccount){
            $type_array= [2] ;
            if(in_array($plamptAccount["accounttype"],$type_array)){
                $accounttype  = 1 ;
            }
        }



        //是否触发结算
        // $next_settle_time < time()
        if ($next_settle_time < time()){

            $rs_row = array();
            //计算订单数据 商城的订单数据信息
            if($accounttype == 1){
                $order_column_row = [
                    'store_id' => $store_id,
                    'order_deal_time:<' => $next_settle_time,
                    'order_state_id' => StateCode::ORDER_STATE_FINISH,
                    'order_is_paid' => StateCode::ORDER_PAID_STATE_YES, //  已经付款的;
                    'order_is_settlemented' => 0,
                    'unipay_status:NOT IN' =>array(1,2,3,4,5),
                ];

            }else{
                $order_column_row = [
                    'store_id' => $store_id,
                    'order_deal_time:<' => $next_settle_time,
                    'order_state_id' => StateCode::ORDER_STATE_FINISH,
                    'order_is_paid' => StateCode::ORDER_PAID_STATE_YES, //  已经付款的;
                    'order_is_settlemented' => 0,
                    // 'payment_type_id:IN' =>array(1,1302,1303,1304,1305), // 担保交易付款到平台的都算 有问题的
                ];
            }


            $Order_BaseModel = new Order_BaseModel();
            $order = [] ;
            $order["order_deal_time"] = "ASC";
            $order["order_finished_time"] = "ASC";
            $settle_order    = $Order_BaseModel->settleOrderByOdr($order_column_row,$order);
            //计算退单数据
             $settle_return = [] ;
             $settle_return["return_amount"] = $settle_order['return_amount'] ;
             $settle_return["return_redpacket_amount"] = $settle_order['return_redpacket_amount'] ;
             $settle_return["return_commision_amount"] = $settle_order['return_commision_amount'] ;
             $settle_return["return_subsite_commision_amount"] = $settle_order['return_subsite_commision_amount'] ;
             $settle_return['return_ids'] = $settle_order['return_ids'] ;

            //结算单编号（年月日订单type店铺id）
            $Number_SeqModel = new Number_SeqModel();
            $type_code = StateCode::getCode(StateCode::ORDER_TYPE_ST);
            $order_id  = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-', $type_code, date('Ymd')));
            $add_settle_row['os_id'] = sprintf('%s', $order_id);
            //开始时间
            $add_settle_row['os_start_time'] = $sc_settle_time;
            //结束时间
            $add_settle_row['os_end_time'] = $next_settle_time;
            //订单金额
            $add_settle_row['os_order_amount'] = $settle_order['order_amount'];
            //佣金金额
            $add_settle_row['os_commission_amount'] = $settle_order['commission_amount'];
            //红包金额
            $add_settle_row['os_redpacket_amount'] = $settle_order['redpacket_amount'];
            //运费
            $add_settle_row['os_shipping_amount'] = $settle_order['shipping_amount'];
            // 分站佣金
            $add_settle_row['os_subsite_commission_amount'] = $settle_order['subsite_commission_amount'];
            //退单金额
            $add_settle_row['os_order_return_amount'] = $settle_return['return_amount'];
            //退还金额
            $add_settle_row['os_commission_return_amount'] = $settle_return['return_commision_amount'];
            //退还红包金额
            $add_settle_row['os_redpacket_return_amount'] = $settle_return['return_redpacket_amount'];
            // 分站退还佣金
            $add_settle_row['os_subsite_commission_return_amount'] = $settle_return['return_subsite_commision_amount'];
            //店铺促销活动费用
            $add_settle_row['os_store_expense_amount '] = 0;
            //应结金额（订单金额（含运费）+红包金额-佣金金额-退单金额-退还红包金额+退还佣金-店铺费用+定金订单中的未退定金+下单时使用的平台红包-全部退款时应扣除的平台红包）
            
            $add_settle_row['os_amount'] = $settle_order['order_amount'] + $settle_order['redpacket_amount'] - $settle_order['commission_amount'] - $settle_return['return_amount'] - $settle_return['return_redpacket_amount'] + $settle_return['return_commision_amount'] - 
            $settle_order['subsite_commission_amount'] +  $settle_return['return_subsite_commision_amount'] ;
            //生成结算单时间
            $add_settle_row['os_datetime'] = get_datetime();
            //结算单年月
            $add_settle_row['os_date'] = date('Y-m-d');
            //结算订单类型
            $add_settle_row['kind_id'] = 1;
              //店铺id
            $add_settle_row['store_id'] = $store_id ;
            //店铺名
            $add_settle_row['store_name'] = $store_base[$store_id]['store_name'];
            
            $order_ids = $settle_order['order_ids'] ;
            $add_settle_row['os_order_ids'] = implode(",",$order_ids) ; // 记录订单的信息

            $os_return_ids = $settle_return['return_ids'];
            if($os_return_ids){
                 $add_settle_row['os_return_ids'] = implode(",",$os_return_ids) ; // 记录订单的信息
             }else{
                 $add_settle_row['os_return_ids'] = ""; // 退款单记录信息
             }

            $flag = $this->add($add_settle_row);
            check_rs($flag,$rs_row);
            
            //修改点单结算状态
            if( $settle_order['order_ids'] ){
                $flag = Order_InfoModel::getInstance()->edit($settle_order['order_ids'],['order_settlement_time' => get_datetime() ,'order_is_settlemented' =>1]);
                check_rs($flag,$rs_row);
            }

            //修改退单状态
            if( $settle_return['return_ids'] ){
                $flag = Order_ReturnModel::getInstance()->edit($settle_return['return_ids'],['return_settlement_time' => get_datetime() ,'return_is_settlemented' =>1]);
                check_rs($flag,$rs_row);
            }


            if($accounttype == 1){
                // start if
                //计算订单数据 银联支付获取的订单信息统计数据信息

            $order_column_row = [
                'store_id' => $store_id,
                'order_deal_time:<' => $next_settle_time,
                'order_state_id' => StateCode::ORDER_STATE_FINISH,
                'order_is_paid' => StateCode::ORDER_PAID_STATE_YES, //  已经付款的;
                'unipay_status:IN' =>array(1,2,3,4,5), // 支付银联使用的分账方式，资管分账
                'order_is_settlemented' => 0,
            ];
            $Order_BaseModel = new Order_BaseModel();
            $order = [] ;
            $order["order_deal_time"] = "ASC";
            $order["order_finished_time"] = "ASC";
            $settle_order    = $Order_BaseModel->settleOrderByOdr($order_column_row,$order);

            //计算退单数据
            $settle_return = [] ;
            $settle_return["return_amount"] = $settle_order['return_amount'] ;
            $settle_return["return_redpacket_amount"] = $settle_order['return_redpacket_amount'] ;
            $settle_return["return_commision_amount"] = $settle_order['return_commision_amount'] ;
            $settle_return["return_subsite_commision_amount"] = $settle_order['return_subsite_commision_amount'] ;
            $settle_return['return_ids'] = $settle_order['return_ids'] ;

            //结算单编号（年月日订单type店铺id）
            $Number_SeqModel = new Number_SeqModel();
            $type_code = StateCode::getCode(StateCode::ORDER_TYPE_ST);
            $order_id  = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-', $type_code, date('Ymd')));
            $add_settle_row['os_id'] = sprintf('%s', $order_id);
            //开始时间
            $add_settle_row['os_start_time'] = $sc_settle_time;
            //结束时间
            $add_settle_row['os_end_time'] = $next_settle_time;
            //订单金额
            $add_settle_row['os_order_amount'] = $settle_order['order_amount'];
            //佣金金额
            $add_settle_row['os_commission_amount'] = $settle_order['commission_amount'];
            //红包金额
            $add_settle_row['os_redpacket_amount'] = $settle_order['redpacket_amount'];
            //运费
            $add_settle_row['os_shipping_amount'] = $settle_order['shipping_amount'];
            // 分站佣金
            $add_settle_row['os_subsite_commission_amount'] = $settle_order['subsite_commission_amount'];
            //退单金额
            $add_settle_row['os_order_return_amount'] = $settle_return['return_amount'];
            //退还金额
            $add_settle_row['os_commission_return_amount'] = $settle_return['return_commision_amount'];
            //退还红包金额
            $add_settle_row['os_redpacket_return_amount'] = $settle_return['return_redpacket_amount'];
            // 分站退还佣金
            $add_settle_row['os_subsite_commission_return_amount'] = $settle_return['return_subsite_commision_amount'];
            //店铺促销活动费用
            $add_settle_row['os_store_expense_amount '] = 0;
            //应结金额（订单金额（含运费）+红包金额-佣金金额-退单金额-退还红包金额+退还佣金-店铺费用+定金订单中的未退定金+下单时使用的平台红包-全部退款时应扣除的平台红包）

            $add_settle_row['os_amount'] = $settle_order['order_amount'] + $settle_order['redpacket_amount'] - $settle_order['commission_amount'] - $settle_return['return_amount'] - $settle_return['return_redpacket_amount'] + $settle_return['return_commision_amount'] -
                $settle_order['subsite_commission_amount'] +  $settle_return['return_subsite_commision_amount'] ;
            //生成结算单时间
            $add_settle_row['os_datetime'] = get_datetime();
            //结算单年月
            $add_settle_row['os_date'] = date('Y-m-d');
            //结算订单类型 银联类型的结算单
            $add_settle_row['kind_id'] = 2001;
            //店铺id
            $add_settle_row['store_id'] = $store_id ;
            //店铺名
            $add_settle_row['store_name'] = $store_base[$store_id]['store_name'];

            $order_ids = $settle_order['order_ids'] ;
            $add_settle_row['os_order_ids'] = implode(",",$order_ids) ; // 记录订单的信息

            $os_return_ids = $settle_return['return_ids'];
            if($os_return_ids){
                $add_settle_row['os_return_ids'] = implode(",",$os_return_ids) ; // 记录订单的信息
            }else{
                $add_settle_row['os_return_ids'] = ""; // 退款单记录信息
            }
            $add_settle_row['os_state'] = "1"; // 结算完成
            $add_settle_row['third_status'] = "1"; // 待处理 等待第三方处理的


            $flag = $this->add($add_settle_row);
            check_rs($flag,$rs_row);

            //修改点单结算状态
            if( $settle_order['order_ids'] ){
                $flag = Order_InfoModel::getInstance()->edit($settle_order['order_ids'],['order_settlement_time' => get_datetime() ,'order_is_settlemented' =>1,'unipayact'=>2]);
                check_rs($flag,$rs_row);
            }
            //修改退单状态
            if($settle_return['return_ids'] ){
                $flag = Order_ReturnModel::getInstance()->edit($settle_return['return_ids'],['return_settlement_time' => get_datetime() ,'return_is_settlemented' =>1]);
                check_rs($flag,$rs_row);
            }

            // end if
            }



            //修改店铺结算时间
            $sc_settle_last_time = $sc_settle_time;
            //月结算
            if (30 == $settle_circle)
            {
                //$sc_settle_time
                $sc_settle_next_time = strtotime("+1 month", $next_settle_time);
            }
            else
            {
                $sc_settle_next_time = strtotime("+{$settle_circle} days", $next_settle_time);
            }

            $flag = Store_ConfigModel::getInstance()->edit($store_id,['sc_settle_last_time'=>$next_settle_time,'sc_settle_next_time'=>$sc_settle_next_time]);
            check_rs($flag,$rs_row);
        }

        return $rs_row ? is_ok( $rs_row ) : true;
    }



    
}

