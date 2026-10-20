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
class Subsite_OrderSettlementModel extends Zero_Model
{
    public $_cacheName       = 'subsite';
    public $_tableName       = 'subsite_order_settlement';
    public $_tablePrimaryKey = 'os_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'subsite_order_settlement_cond'=>array(
            'os_id'=>null,
            'os_start_time'=>null,
            'os_end_time'=>null,
            'subsite_id' => null,
            'subsite_name' => null,
        )
    );

    public $_validateRules = array('integer'=>array('os_start_time', 'os_end_time', 'os_state', 'subsite_id', 'kind_id'), 'numeric'=>array('os_order_amount', 'os_order_return_amount', 'os_commission_amount', 'os_commission_return_amount', 'os_amount'), 'date'=>array('os_datetime', 'os_date', 'os_pay_date'));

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
    public function settleOrder( $subsite_id )
    {   
        //冗余判断计算
        $settle_circle  = Subsite_ConfigModel::getSettleCircle($subsite_id);
        $sc_settle_time = Subsite_ConfigModel::getSettleTime($subsite_id);
      
        $subsite_base = Subsite_BaseModel::getInstance()->get( $subsite_id );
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
                'subsite_id' => $subsite_id,
                'order_deal_time:>=' => $sc_settle_time,
                'order_deal_time:<' => $next_settle_time,
                'order_state_id' => StateCode::ORDER_STATE_FINISH,
                'subsite_is_settlemented' => 0,
                'order_is_settlemented' => 1, // 商家的结算单先出单
            ];
            
            $Order_BaseModel = new Order_BaseModel();

            $settle_order    = $Order_BaseModel->settleOrder($order_column_row);
             

            //计算退单数据
            $return_column_row = [
                'subsite_id' => $subsite_id,
                'return_finish_time:>=' => $sc_settle_time,
                'return_finish_time:<' => $next_settle_time,
                'return_state_id' => StateCode::RETURN_PROCESS_FINISH,
                'subsite_is_settlemented' => 0,
                'return_is_settlemented' => 1 , // 商家的结算单先出单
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
            $add_settle_row['os_commission_amount'] = $settle_order['subsite_commission_amount'];
            //退单金额
            $add_settle_row['os_order_return_amount'] = $settle_return['return_amount'];
            //退还佣金金额
            $add_settle_row['os_commission_return_amount'] = $settle_return['return_subsite_commision_amount'];

            //应结金额
            $add_settle_row['os_amount'] = $settle_order['subsite_commission_amount'] - $settle_return['return_subsite_commision_amount'];
            //生成结算单时间
            $add_settle_row['os_datetime'] = get_datetime();
            //结算单年月
            $add_settle_row['os_date'] = date('Y-m');
            //结算订单类型
            $add_settle_row['kind_id'] = 0;

              //店铺id
            $add_settle_row['subsite_id'] = $subsite_id ;
            //店铺名

            $add_settle_row['subsite_name'] = $subsite_base[$subsite_id]['subsite_name'];

            $order_ids = $settle_order['order_ids'] ;
            $add_settle_row['os_order_ids'] = implode(",",$order_ids) ; // 记录订单的信息
            

            $flag = $this->add($add_settle_row);

            check_rs($flag,$rs_row);
            
           
            //修改点单结算状态
            if( $settle_order['order_ids'] ){
                $flag = Order_InfoModel::getInstance()->edit($settle_order['order_ids'],['subsite_settlement_time' => get_datetime() ,'subsite_is_settlemented' =>1]);
                check_rs($flag,$rs_row);
            }

            //修改退单状态
            if( $settle_return['return_ids'] ){
                $flag = Order_ReturnModel::getInstance()->edit($settle_return['return_ids'],['subsite_settlement_time' => get_datetime() ,'subsite_is_settlemented' =>1]);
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
           
            $flag = Subsite_ConfigModel::getInstance()->edit($subsite_id,['subsite_settle_last_time'=>$next_settle_time,'subsite_settle_next_time'=>$sc_settle_next_time]);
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
     * 城市分账结算单付款的功能
     * @param  [type] $amount   [description]
     * @param  [type] $user_id  [description]
     * @param  string $order_id [description]
     * @return [type]           [description]
     */
    public function doSubsiteSettle($amount,$user_id,$order_id = '')
    {
        return Consume_TradeModel::getInstance()->doAccountSettle($amount,$user_id,$order_id);
    }


    
}

