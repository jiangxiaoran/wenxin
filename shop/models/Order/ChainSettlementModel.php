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
class Order_ChainSettlementModel extends Zero_Model
{
    public $_cacheName       = 'chanin_order_settlement';
    public $_tableName       = 'chanin_order_settlement';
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
            'chain_id' => null,
            'os_state' => null,
            'os_id'=>null,
            'store_name' => null,
            'os_datetime' => null,
            'kind_id' =>null ,

        )
    );

    public $_validateRules = array('integer'=>array('os_start_time', 'os_end_time', 'os_state', 'store_id', 'kind_id'), 'numeric'=>array('os_shipping_amount', 'os_order_return_amount', 'os_amount'), 'date'=>array('os_datetime', 'os_date', 'os_pay_date'));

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


    //门店结算
    // 这个主要是以订单为基本单元
    public function settleChainOrder($item)
    {
        
        $settle_circle  = $item["sc_settle_circle"];
        $sc_settle_time = $item["sc_settle_last_time"];
        $store_id = $item["store_id"];
        $chain_id = $item["chain_id"];
        $chain_name = $item["chain_name"];
        $chain_time = $item["chain_time"];

        if($settle_circle>0){
        }else{
            return false ;
        }
        $store_base = Store_BaseModel::getInstance()->get($store_id );
        if($store_base){
        }else{
            return true ;
        }

        if($sc_settle_time>0){

        }else{
            //如果没有设置， 门店店铺的创建时间
            $sc_settle_time =  strtotime($chain_time);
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





        //是否触发结算
        // $next_settle_time < time()
        if ($next_settle_time < time()){

            $rs_row = array();
            //计算订单数据 商城的订单数据信息
            //需要一个左链接查询语句
            // 订单已经完成的
            // 订单已经结算的
            // 结算单没有结算的
            $sql = "select b.* , a.chain_id  from `shop_order_chain_code`  a left join `shop_order_info`  b on a.order_id = b.order_id  ";
            $sql .=" where 1=1 and a.chain_id='".$chain_id."'  ";

            $sql .=" and b.order_state_id='".StateCode::ORDER_STATE_FINISH."'  ";
            $sql .=" and b.order_is_paid='".StateCode::ORDER_PAID_STATE_YES."'  ";
            $sql .=" and b.order_is_settlemented='1' ";
            $sql .=" and b.order_deal_time <= '".$next_settle_time."' ";
            $sql .=" and a.order_is_settlemented='0' ";
            $sql .= " order by order_deal_time asc , order_finished_time ASC ";

            $Order_BaseModel = new Order_BaseModel();
            $settle_order    = $this->settleOrderBySql( $sql);

            //计算退单数据
             $settle_return = [] ;
             $settle_return["return_amount"] = $settle_order['return_amount'] ;
             $settle_return["return_redpacket_amount"] = $settle_order['return_redpacket_amount'] ;
             $settle_return["return_commision_amount"] = $settle_order['return_commision_amount'] ;
             $settle_return["return_subsite_commision_amount"] = $settle_order['return_subsite_commision_amount'] ;
             $settle_return['return_ids'] = $settle_order['return_ids'] ;

            //结算单编号（年月日订单type店铺id）
            $Number_SeqModel = new Number_SeqModel();
            $type_code = "CST";
            $order_id  = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-', $type_code, date('Ymd')));
            $add_settle_row['os_id'] = sprintf('%s', $order_id);
            //开始时间
            $add_settle_row['os_start_time'] = $sc_settle_time;
            //结束时间
            $add_settle_row['os_end_time'] = $next_settle_time;
            //订单金额
            $add_settle_row['os_order_amount'] = $settle_order['order_amount'];

            //运费
            $add_settle_row['os_shipping_amount'] = $settle_order['shipping_amount'];

            //退单金额
            $add_settle_row['os_order_return_amount'] = $settle_return['return_amount'];


            //应结金额（订单金额（含运费）+红包金额-佣金金额-退单金额-退还红包金额+退还佣金-店铺费用+定金订单中的未退定金+下单时使用的平台红包-全部退款时应扣除的平台红包）
            
            $add_settle_row['os_amount'] = $settle_order['order_amount']  - $settle_return['return_amount']  ;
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
            $add_settle_row['chain_id'] = $chain_id ;
            $add_settle_row['chain_name'] = $chain_name ;

            $flag = $this->add($add_settle_row);
            check_rs($flag,$rs_row);
            
            //修改点单结算状态
            if($settle_order['order_ids'] ){
                // 修改门店的订单信息
                $fieldrow = [] ;
                $fieldrow["order_settlement_time"] = get_datetime();
                $fieldrow["order_is_settlemented"] = 1;
                $flag = Order_ChainCodeModel::getInstance()->edit($settle_order['order_ids'],$fieldrow);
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
            // x 修改门店的结算时间问题
            $flag = Chain_BaseModel::getInstance()->edit($chain_id,['sc_settle_last_time'=>$next_settle_time,'sc_settle_next_time'=>$sc_settle_next_time]);
            check_rs($flag,$rs_row);
        }

        return $rs_row ? is_ok( $rs_row ) : true;
    }


    /**
     * 根据sql语句查询数据信
     * @param  array  $column_row [description]
     * @return [type]             [description]
     */
    public function   getInfoBySql($sql){
        $result = $this->sql->getAll($sql);
        return $result ;
    }

    // 统计订单信息

    public function settleOrderBySql($sql){


        $Order_InfoModel = Order_InfoModel::getInstance();
        $Order_DataModel = Order_DataModel::getInstance();
        $orderbase = Order_BaseModel::getInstance();
        $order_info_rows = $this ->getInfoBySql($sql);
        $order_id_rows   = array_column($order_info_rows,'order_id');
        $order_base_rows = $orderbase->get( $order_id_rows );
        $order_data_rows = $Order_DataModel->get( $order_id_rows );

        $data = [];
        foreach ($order_info_rows as $k=>$v){
            $order_id = $v["order_id"] ;
            $data[$order_id] = array_merge($order_base_rows[$order_id],$order_data_rows[$order_id],$v);
        }

        //订单金额
        $order_amount = 0;
        //运费
        $shipping_amount = 0;
        //佣金金额
        $commission_amount = 0;
        //红包金额
        $redpacket_amount = 0;
        //分站佣金
        $subsite_commission_amount = 0;

        //退订单金额
        $return_ids = [] ;
        // 查询出所有的退款单记录信息
        // 这个地方必须要查询所有的估计要写sql语句查询了
        $listorder = [] ; // 可以参与结算的订单
        $listorderids = [] ; // 有效的订单id号
        foreach($data as $k=>$v){

            $order_id = $v["order_id"] ;
            $column_row = [] ;
            $column_row["order_id"] = $order_id ;
            $sort = [] ;
            $Order_ReturnModel = new Order_ReturnModel();
            $settle_return_list = $Order_ReturnModel ->find($column_row,$sort);
            //退订单金额
            $return_amount = 0;
            //退佣金金额
            $return_commision_amount = 0;
            //退的平台红包金额
            $return_redpacket_amount = 0;
            $return_subsite_commision_amount = 0 ;
            $waitdo = 0 ; // 待处理的退单数量
            foreach($settle_return_list as $kk=>$vv){
                $return_state_id = $vv["return_state_id"];
                // 如果有待处理的退单，
                // 则这个订单不处理
                // 等待下个处理周期处理
                $youxiap_status = [];
                $youxiap_status[] = StateCode::RETURN_PROCESS_FINISH ; // 完成
                $youxiap_status[] = StateCode::RETURN_PROCESS_REFUSED ; // 拒绝
                $youxiap_status[] = StateCode::RETURN_PROCESS_CANCEL ; // 取消
                if(!in_array($return_state_id,$youxiap_status)){
                    $waitdo += 1 ;
                }

                if($return_state_id == StateCode::RETURN_PROCESS_FINISH){
                    // 退单完成的加入到统计中去
                    $return_ids[] = $vv["return_id"];
                    $return_amount += $vv["return_refund_amount"];
                    $return_commision_amount += $vv["return_commision_fee"];
                    $return_redpacket_amount += $vv["return_redpacket_amount"];
                    $return_subsite_commision_amount += $vv["return_subsite_commision_fee"];
                }
            }
            $v["return_ids"] = $return_ids ;
            $v["return_amount"] = $return_amount ;
            $v["return_commision_amount"] = $return_commision_amount ;
            $v["return_redpacket_amount"] = $return_redpacket_amount ;
            $v["return_subsite_commision_amount"] = $return_subsite_commision_amount ;
            if($waitdo == 0){
                $listorder[$k] = $v;
                $listorderids[] = $order_id ;
            }else{
                continue ;
            }

        }

        //结算订单部分的费用
        $res = [
            'order_ids'    =>  $listorderids,
            'order_amount' => array_sum(array_column($listorder,'order_payment_amount')),
            'shipping_amount' => array_sum(array_column($listorder,'order_shipping_fee')),
            'commission_amount' => array_sum(array_column($listorder,'order_commission_fee')),
            'redpacket_amount' => array_sum(array_column($listorder,'order_redpacket_price')),
            'subsite_commission_amount' => array_sum(array_column($listorder,'subsite_order_commission_fee')),
            'return_amount' => array_sum(array_column($listorder,'return_amount')),
            'return_commision_amount' => array_sum(array_column($listorder,'return_commision_amount')),
            'return_redpacket_amount' => array_sum(array_column($listorder,'return_redpacket_amount')),
            'return_subsite_commision_amount' => array_sum(array_column($listorder,'return_subsite_commision_amount')),
            'return_ids' => $return_ids,
        ];
        return $res;



    }



    
}

