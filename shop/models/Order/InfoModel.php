<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 订单信息模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-07, Javi
 * @version    1.0
 * @todo
 */
class Order_InfoModel extends Zero_Model
{
    public $_cacheName       = 'order';
    public $_tableName       = 'order_info';
    public $_tablePrimaryKey = 'order_id';
    public $_useCache        = false;

    public $fieldType = array('unpayinfo' => 'JSON',"offpay_info" => 'JSON');

    
    
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'order_info_cond'=>array(
            'order_id'           => null,
            'order_title'           => null,
            'kind_id'           => null,
            'order_buyer_hidden' => null,
            'store_id'          => null,
            'buyer_user_id'     => null,
            'order_is_paid'     => null,
            'order_is_received' => null,
            'order_is_out'      => null,
            'order_is_shipped'      => null,
            'order_state_id'    => null,
            'order_buyer_evaluation_status'    => null,
            'order_year' => null,
            'order_month' => null,
            'order_day' => null,
            'chain_id' => null,
            'delivery_type_id' => null,
            'order_is_offline' => null,
            'order_source_id' => null,
            'order_is_settlemented' => null,
            'order_finished_time'=>null,
            'order_time' => null,
            'order_deal_time'=>null,
            'subsite_id' => null,
            'subsite_is_settlemented' => null,
            'runner_id' => null,
            'runner_state_id' => null,
            'stock_up_time' => null,
            'unipayact' => null ,
            'payment_type' => null ,
            'order_type' => null,
            'cart_type_id' => null,
            'unipay_status' => null ,
            'order_pay_deadline' => null,
            'act_account_status' => null,
            'micro_store_id'=>null,
            'micro_is_sett'=>null,
            'is_micro_order'=>null,
            'order_return_state_id' =>null,
            'payment_type_id' =>null,
            'invoice_is_write' =>null,
            'channel_id' =>null
        )
    );


    
    public $_validateRules = array('integer'=>array('store_id', 'buyer_user_id', 'kind_id', 'order_lock_status', 'order_is_settlemented', 'order_buyer_evaluation_status', 'order_seller_evaluation_status', 'order_year', 'order_month', 'order_day', 'order_buyer_hidden', 'order_shop_hidden', 'payment_type_id', 'order_state_id', 'order_is_review', 'order_finance_review', 'order_is_paid', 'order_is_out', 'order_is_received'), 'date'=>array('order_settlement_time', 'payment_time'));


    public $_validateLabels= array();


    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='shop_data', &$user=null)
    {
        $this->_useCache  = false;//CHE;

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
    

    // 银联支付的订单，查询接口，判断信息
    public function  unipayStatus($order_id){
          
        $where = array();
        $where["order_id"] = $order_id ;
        $orderInfo = $this ->findOne($where);
      
          // 3010
        if($orderInfo["order_is_paid"] == StateCode::ORDER_PAID_STATE_NO && $orderInfo["unipaytype"] && $orderInfo["billno"] && 
            $orderInfo["billno"]){
             // 银联的支付信息
             $param = array();
             $param["payment_type"] = $orderInfo["payment_type"] ;
             $param["billno"] = $orderInfo["billno"] ;
             $param["unipaytype"] = $orderInfo["unipaytype"] ;
             $param["order_id"] = $orderInfo["order_id"] ;

             $Payment_UniPay = new Payment_UniPay();
             $unipayOrderInfo = $Payment_UniPay -> getOrderInfo($param);



             if($unipayOrderInfo["status"] = "TRADE_SUCCESS"){
                 // 支付成功
                 // 更新订单的状态为已经支付
                 $param = array();
                 $param["billno"] = $orderInfo["billno"] ;
                 $param["unipaytype"] = $orderInfo["unipaytype"] ;

                 $param["merOrderId"] = $unipayOrderInfo["merOrderId"] ;
                 $param["createTime"] = date("Y-m-d H:i:s") ;
                 $param["status"] = $unipayOrderInfo["status"] ;
                 $param["payTime"] = $unipayOrderInfo["settleDate"] ;
                 $param["totalAmount"] = $unipayOrderInfo["totalAmount"] ;
                 $param["signType"] = "" ;
                 $param["sign"] = "" ;
                 $this ->upStatus($param);
            
             }
           

        }

    }

    // 更新订单的状态
    public function  upStatus($param = array()){
        
        $billNo = $param["billno"] ;
        $unipaytype = $param["unipaytype"] ;

        

        // 根据返回的商户账单号查询，这个数据信息
        $Consume_TradeModel = Consume_TradeModel::getInstance() ;
        $Consume_DepositModel = new Consume_DepositModel();
        $orderInfo =  Order_InfoModel::getInstance() ;
        $where  = array();
        $where["billno"] = $billNo ;
        $trade_row_tmp = $Consume_TradeModel ->find($where);
        if($trade_row_tmp){
        }else{
            return false;
        }

        // 银联的h5 支付宝支付通知地址信息
        $channel = $unipaytype ;
        $unpayModel = PaymentModel::create($channel);


        $order_ids = array_column($trade_row_tmp,"order_id") ;
        $resparam = array();
        $resparam["order_ids"] =  $order_ids ;
        $resparam["payment_type"] =  "3" ;
        $resparam["merOrderId"] =  $param["merOrderId"]  ;
        $resparam["createTime"] =  $param["createTime"]  ;
        $resparam["status"] =  $param["status"]  ;
        $resparam["payTime"] =  $param["payTime"]  ;
        $resparam["totalAmount"] =  $param["totalAmount"]  ;
        $resparam["signType"] =  $param["signType"]  ;
        $resparam["sign"] =  $param["sign"]  ;
        // 获取通知地址信息数据信息
        $notify_row = $unpayModel ->getNotifyH5Data($resparam );
         // 更新一下通知时间
        foreach($trade_row_tmp as $k=>$val){
            // 记录一下通知时间
            $trade_data = array();
            $trade_data['yinliannotifytime'] = date("Y-m-d H:i:s",time());                  
            $Consume_TradeModel->edit($val['consume_trade_id'], $trade_data); //wher
            // 更新一下支付方式 和 待待处理的字段信息
            //  分账要使用
            $order_row = array();
            $order_row["payment_type"] = $_POST["payment_type"] ;
            $order_row["unipayact"] = $_POST["unipayact"] ;
            $order_row["unipay_res"] = json_encode($resparam,JSON_UNESCAPED_UNICODE) ;
            $orderInfo->edit($val["order_id"] ,  $order_row);

        }

      
        $flag = true ;
        //开启事务
        $Consume_DepositModel->sql->startTransactionDb();
        foreach($trade_row_tmp  as $k=>$v){
   
            $payment_store_id        = $v['store_id'];
            $payment_chain_id        = 0;
            $notify_row['store_id']               = $payment_store_id                   ; // 所属店铺
            $notify_row['chain_id']               = $payment_chain_id                   ; // 所属门店
            $notify_row["order_id"] = $v['order_id'];
            $rs = $Consume_DepositModel->processDeposit($notify_row);
            $flag = $flag && $rs ;
            $flag1 = $Consume_DepositModel->notifyShop($notify_row);
         }                      
         if($flag &&  $Consume_DepositModel->sql->commitDb()){
         }else{
            $Consume_DepositModel->sql->rollBackDb();
         }
         return  $flag  ;
        



    }



    //获取导出订单列表
    public function getOrderLists($column_row = array())
    {
        $sql = 'SELECT * FROM shop_order_info WHERE buyer_user_id>0 ';
        if(!empty($column_row))
        {
            foreach ($column_row as $key=>$val){
                if($val){
                    if(strpos($key,':') !== false){
                        $cond = explode(':',$key);
                        if($cond[1] && $cond[1] != 'IN'){
                            $sql .= ' AND '.$cond[0].$cond[1].' "'.$val.'"';
                        }

                        if($cond[1] && $cond[1] == 'IN'){
                            if(empty($val)){
                                $val = -1;
                            }else{
                                $val = implode(',',$val);
                            }
                            $sql.= ' AND '.$cond[0].' IN ('.$val.')';
                        }
                    }else{
                        if(is_numeric($val)){
                            $sql .= ' AND '.$key.' = '.$val;
                        }else{
                            $sql .= " AND ".$key." = '".$val."'";
                        }
                    }
                }
            }
        }

        $sql.=' ORDER BY order_time DESC';
        $data = $this->sql->getAll($sql);

        return $data;
    }

   
}
