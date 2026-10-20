<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 退款退货-发货退货,卖家也可以决定不退货退款，买家申请退款不支持。卖家可以主动退款。模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-09-18, Javi
 * @version    1.0
 * @todo
 */
class Order_ReturnModel extends Zero_Model
{
    public $_cacheName       = 'order';
    public $_tableName       = 'order_return';
    public $_tablePrimaryKey = 'return_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    // 是否执行了退款
    public $doRefund = null;

    /**
     * @return null
     */
    public function getDoRefund()
    {
        return $this->doRefund;
    }

    /**
     * @param null $doRefund
     */
    public function setDoRefund($doRefund)
    {
        $this->doRefund = $doRefund ? true : false;
    }




    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'order_return_cond' => array(
            'buyer_user_id' => null,
            'return_id' => 'string',
            'seller_user_id' => null,
            'store_id' => null,
            'return_state_id' => null,
            'return_parent_id' => null,
            'return_finish_time' => null,
            'return_is_settlemented' => null,
            'start_datetime' => null,
            'order_id' => null,
            'subsite_id' => null,
            'subsite_is_settlemented' => null,
            'return_add_time' => null,
            'service_type_id' => null,
            'return_item_isjd' => null,
            'return_refund_amount'=>null,
            'channel_id'=>null
        )
    );

    public $_validateRules = array('integer'=>array('service_type_id', 'store_id', 'buyer_user_id', 'return_reason_id', 'return_post_code', 'express_id', 'plantform_return_state_id', 'return_state_id', 'return_flag', 'return_type', 'return_order_lock', 'return_item_state_id'), 'numeric'=>array('return_refund_amount', 'return_commision_fee'), 'date'=>array('return_add_time', 'return_store_time', 'return_finish_time'));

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
     * 添加退货申请，根据订单的某一个item进行添加
     * 1.添加退货单基础表
     * 2.添加退货单据表
     * 3.修改订单退货数量，如果该退货单未成功完成则在更具退货单修改回来
     *
     * @param array $return_data 添加退货单的基础数据
     *
     * @return boolean 全部成功返回true，否则返回false
     * @todo 未考虑各种活动，优惠券等
     */
    public function addReturnByItem($return_data)
    {
        $rs_row = array();

        $return_row             = $return_data['return'];
        $return_item_rows       = $return_data['items'];
    
        $Order_InfoModel        = Order_InfoModel::getInstance();
        $Order_ItemModel        = Order_ItemModel::getInstance();
        $Order_BaseModel        = Order_BaseModel::getInstance();
        $Order_ReturnItemModel  = Order_ReturnItemModel::getInstance();
        $consume_trade_model    = Consume_TradeModel::getInstance();
        $Order_DataModel        = Order_DataModel::getInstance();
        //$reason_row           = Order_ReturnReasonModel::getInstance()->find(array());
        $order_item_row = $Order_ItemModel->get(array_column($return_data['items'], 'order_item_id'));
        $order_info_row = $Order_InfoModel->getOne( $return_row['order_id'] );

        $order_base_row = $Order_BaseModel->get(array_column($order_item_row, 'order_id'));

        $order_item_row_info = array_values($order_item_row);
        $order_item_row_info = $order_item_row_info[0];
        // 实际交易金额
        $order_item_amount_good  = $order_item_row_info["order_item_amount"] ;
        $order_item_id = $order_item_row_info["order_item_id"] ;

        // 实际支付的金额
        $order_payment_amount =  array_sum(array_column($order_base_row, 'order_payment_amount')) ;
        $order_state_id =  $order_info_row["order_state_id"] ;


        $where = array();
        $where["order_id"] = $return_row['order_id'] ;
        $orderDataInfo = $Order_DataModel ->findOne($where);

        $order_item_amount = $orderDataInfo["order_item_amount"] ; // 交易金额
        $order_commission_fee = $orderDataInfo["order_commission_fee"] ; // 平台佣金
        $subsite_order_commission_fee = $orderDataInfo["subsite_order_commission_fee"] ; // 分站佣金
        $store_amount = $order_item_amount - $order_commission_fee -  $subsite_order_commission_fee ; // 商家货款

        $order_shipping_fee_amount = $orderDataInfo["order_shipping_fee_amount"] ; // 运费



        foreach ($return_item_rows as $return_item_row)
        {
            if( $order_info_row['cart_type_id'] == 2 ){
                if ($return_item_row['return_item_subtotal'] > $order_item_row[$return_item_row['order_item_id']]['order_item_points_fee'] || $return_item_row['return_item_subtotal'] < 0)
                {
                    throw new Zero_Exception_Db(__('退货单金额错误!'.'不能超过积分总额:'.$order_item_row[$return_item_row['order_item_id']]['order_item_points_fee']));
                }
            }
            $return_row['return_refund_amount'] = @$return_row['return_refund_amount'] + $return_item_row['return_item_subtotal'];
            //$return_row['return_refund_points_amount'] = @$return_row['return_refund_points_amount'] + $return_item_row['return_item_point'];
        }

        $time = get_datetime();

        $return_row['return_add_time'] = $time; // 添加时间
        $return_row['return_year'] = date('Y',strtotime($time));
        $return_row['return_month'] = date('m',strtotime($time));
        $return_row['return_day'] = date('d',strtotime($time));
        $return_row['service_type_id'] = $order_info_row['kind_id'] == 1202 ? 4 : 2;

        $return_row['has_self_order']       = $order_info_row["has_self_order"] ;
        $return_row['has_wy_order']         = $order_info_row["has_wy_order"] ;
        $return_row['has_benlai_order']     = $order_info_row["has_benlai_order"] ;
        $return_row['order_source_flag']    = $order_info_row["order_source_flag"] ;


        $type_code = StateCode::getCode(StateCode::ORDER_TYPE_TH);
        $return_id  = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-', $type_code, date('Ymd').$order_item_id));
        $return_row['return_id'] = $return_id;


        // 关于佣金先按照比例退吧
        $scale = $return_row["return_refund_amount"] /  $order_payment_amount ;


        $return_commision_fee =  $order_commission_fee*$scale ;
        $return_subsite_commision_fee =  $subsite_order_commission_fee*$scale ;
        // 店铺应该退的金额
        $return_store_refund_amount = $return_row["return_refund_amount"]  -  $return_commision_fee - $return_subsite_commision_fee ;

        $return_row['return_commision_fee'] = sprintf("%.2f", $return_commision_fee);
        $return_row['return_subsite_commision_fee'] = sprintf("%.2f", $return_subsite_commision_fee);
        $return_row['return_store_refund_amount'] = $return_row["return_refund_amount"] ;

        
        // 验证一下数据，防止多次申请
        // 查询出所有申请过的就数据信息
        $where = array();
        $where["order_id"] = $return_row['order_id'] ;
        // 卖家拒绝的 和 卖家取消的
        $where["return_state_id:NOT IN"] = array(StateCode::RETURN_PROCESS_REFUSED,StateCode::RETURN_PROCESS_CANCEL);
        $list = $this -> find($where);
        
        // 已经在申请处理的退款金额
        $hasereturn_refund_amount = 0;
        foreach($list as $k=>$v){
            
            $return_state_id = $v["return_state_id"];
            if($return_state_id == StateCode::RETURN_PROCESS_REFUSED || $return_state_id == StateCode::RETURN_PROCESS_CANCEL){
               continue ;
            }
            $retuid =  $v["return_id"];
            $where = [];
            $where["return_id"] = $retuid ;
            $where["order_item_id"] = $order_item_id ;
            $listitem = $Order_ReturnItemModel ->find($where);
            foreach($listitem as $itemkey=>$itemval){
                $hasereturn_refund_amount += $itemval["return_item_subtotal"];
            }
        }



        foreach ($return_item_rows as $return_item_row)
        {
            $returntemsubtotal = $return_item_row["return_item_subtotal"] ;
            // 验证一下单个商品是否满足要求
            $orderiteminfo = $order_item_row[$return_item_row['order_item_id']];
            $orderitemunitprice = $orderiteminfo["order_item_unit_price"] ;
            $orderitemquantity = $orderiteminfo["order_item_quantity"] ;
            $orderitemreturnnum =  $orderiteminfo["order_item_return_num"] ;
            // 单个商品支持最大金额
            $itemcancost = $orderitemunitprice * $orderitemquantity ;
            // 单个商品已经退的东西
            $itemhasrecurncash = 0 ;
            foreach($list as $k=>$v){
                $returnstateid = $v["return_state_id"];
                if($returnstateid == StateCode::RETURN_PROCESS_REFUSED || $returnstateid == StateCode::RETURN_PROCESS_CANCEL){
                    continue ;
                }
                $retuid =  $v["return_id"];
                $where = [];
                $where["return_id"] = $retuid ;
                $where["order_item_id"] = $return_item_row['order_item_id']  ;
                $listitem = $Order_ReturnItemModel ->find($where);
                foreach($listitem as $itemkey=>$itemval){
                    $itemhasrecurncash += $itemval["return_item_subtotal"];
                }
            }
            $itemcancost = $itemcancost - $itemhasrecurncash ;

            // 查询不出取消 和 拒绝的单子
            if($returntemsubtotal >$itemcancost){
                throw new Zero_Exception_Db(__('商品退款金额不能超过:'.$itemcancost));
                return  false ;
            }
        }




        // 可以退款金额
        $canrefund_amount =  $order_payment_amount - $hasereturn_refund_amount ;
        // 如果已经发货，则不能退运费
        if( $order_state_id ==StateCode::ORDER_STATE_SHIPPED || $order_state_id ==StateCode::ORDER_STATE_RECEIVED || $order_state_id ==StateCode::ORDER_STATE_FINISH ){
            // 2040-已发货/待收货确认;2060
            $canrefund_amount  = $canrefund_amount  -  $order_shipping_fee_amount ;
        }

        if($return_row["return_refund_amount"] > $canrefund_amount ){
            throw new Zero_Exception_Db(__('退货单金额错误!'."可退款金额为：".$canrefund_amount));
            return false;
        }

      
        $flag = $this->add($return_row, false);

        if (false === check_rs($return_id, $rs_row))
        {
            throw new Zero_Exception_Db(__('保存退货基础单失败!'));
        }

        foreach ($return_item_rows as $key=>$return_item_row){
            $return_item_rows[$key]['return_id'] = $return_id;

            $return_item_rows[$key]['external_sku_id']   = $order_item_row[$return_item_row['order_item_id']]['external_sku_id'];
            $return_item_rows[$key]['goods_source_id']   = $order_item_row[$return_item_row['order_item_id']]['goods_source_id'];
            $return_item_rows[$key]['return_item_point'] = $order_item_row[$return_item_row['order_item_id']]['item_unit_points'];
        }

        $flag = $Order_ReturnItemModel->add($return_item_rows, true);

        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('保存退货单失败!'));
        }
    
    
        foreach ($return_item_rows as $return_item_row)
        {
            $flag = $Order_ItemModel->edit($return_item_row['order_item_id'], array('order_item_return_num' => $return_item_row['return_item_num']),
                true);
    
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('修改订单信息失败!'));
            }
        }

        $flag  = $this->synReturn( $return_id,$return_data );
       
        check_rs($flag, $rs_row);

        return is_ok($rs_row) ? $return_id : 0;
    }

   
    /**
     * 修改订单为下一个待处理状态
     *
     * @param  int $return_id_row   退货订单id
     * @param  int $store_id       所属店铺
     * @param  int $return_state_id 当前订单状态
     *
     * @access public
     */
    public function editNextState(&$return_id_row, $store_id, $return_state_id, $return_rows = array(),$return_next_state_id = 0)
    {       

        $rs_row = array();
         
        //获取订单的下一条状态
       if (!$return_next_state_id) {

            $return_row = current($return_rows);
            
            if( $return_row['return_type'] == 2 ){
                switch ($return_state_id) {
                    case StateCode::RETURN_PROCESS_SUBMIT:
                        $return_next_state_id = StateCode::RETURN_PROCESS_CHECK;
                        break;
                    case StateCode::RETURN_PROCESS_CHECK:
                        $return_next_state_id = StateCode::RETURN_PROCESS_RECEIVED;
                        break;
                    case StateCode::RETURN_PROCESS_RECEIVED:
                        $return_next_state_id = StateCode::RETURN_PROCESS_REFUND;
                        break;
                    case StateCode::RETURN_PROCESS_REFUND:
                        $return_next_state_id = StateCode::RETURN_PROCESS_RECEIPT_CONFIRMATION;
                        break;
                    case StateCode::RETURN_PROCESS_RECEIPT_CONFIRMATION:
                        $return_next_state_id = StateCode::RETURN_PROCESS_FINISH;
                        break;
                }
            } else {
                switch ($return_state_id) {
                    case StateCode::RETURN_PROCESS_SUBMIT:
                        $return_next_state_id = StateCode::RETURN_PROCESS_CHECK;
                        break;
                    case StateCode::RETURN_PROCESS_CHECK:
                        $return_next_state_id = StateCode::RETURN_PROCESS_REFUND;
                        break;
                    case StateCode::RETURN_PROCESS_REFUND:
                        $return_next_state_id = StateCode::RETURN_PROCESS_FINISH;
                        break;
                    case StateCode::RETURN_PROCESS_RECEIPT_CONFIRMATION:
                        $return_next_state_id = StateCode::RETURN_PROCESS_FINISH;
                        break;
                }
            }   
        }
        

        $data_column = array();
        $data_column['return_state_id'] = $return_next_state_id;


        if (Store_ConfigModel::checkNeedRefund($return_state_id, $return_next_state_id)) {

            //执行真正退款逻辑
            //卖家账户扣款，买家账户增加
            //佣金问题
            $data_column['return_is_paid'] = 1;

            $flag = $this->doRefund($return_rows);


            if (false === check_rs($flag, $rs_row)) {
                $this->setDoRefund(true);
            }
        }

        //当前状态
        if ($return_state_id == StateCode::RETURN_PROCESS_CHECK)//待审核
        {

        }
        if ($return_state_id == StateCode::RETURN_PROCESS_RECEIVED)//收货确认0ReturnReturn
        {
        }

        if ($return_state_id == StateCode::RETURN_PROCESS_RECEIPT_CONFIRMATION) //客户】收款确认0ReturnReturn
        {

        }

        $flag = $this->editReturnNextState($return_id_row, $return_state_id, $data_column);
       
        check_rs($flag, $rs_row);

        return is_ok($rs_row) ? $return_id_row : false;
    }
    
    /**
     * 同步修改订单状态
     *
     * @param  int $return_id_row   退货订单id
     * @param  int $return_state_id 当前订单状态
     *
     * @access public
     */
    public function editSynState(&$return_id_row, $return_state_id,$return_next_state_id, $return_rows = array())
    {
        $rs_row = array();
        
        //获取订单的下一条状态
        $data_column = array();
        $data_column['return_state_id'] = $return_next_state_id;



        //$flag = $this->editOrderInfoNextState($return_id_row, $return_state_id, $order_next_state_id);
        //check_rs($flag, $rs_row);
        
        
        //添加日志
        //$flag = $this->addReturnStateLog($return_rows, $return_state_id, $order_next_state_id);
        //check_rs($flag, $rs_row);


        if (Store_ConfigModel::checkNeedRefund($return_state_id, $return_next_state_id)) {
            //执行真正退款逻辑
            //卖家账户扣款，买家账户增加
            //佣金问题
            $data_column['return_is_paid'] = 1;
            $flag = $this->doRefund($return_rows);
            if (false === check_rs($flag, $rs_row)) {
                $this->setDoRefund(true);
            }
        }
        //当前状态
        if ($return_state_id == StateCode::RETURN_PROCESS_CHECK)//待审核
        {

        }
        if ($return_state_id == StateCode::RETURN_PROCESS_RECEIVED)//收货确认0ReturnReturn
        {
        }

        if ($return_state_id == StateCode::RETURN_PROCESS_RECEIPT_CONFIRMATION) //客户】收款确认0ReturnReturn
        {

        }

        $flag = $this->editReturnNextState($return_id_row, $return_state_id, $data_column);
        check_rs($flag, $rs_row);

        return is_ok($rs_row) ? $return_id_row : false;
    }

    /**
     * 修改订单为下一个待处理状态
     *
     * @param  int $return_id_row        退货订单id
     * @param  int $return_state_id      当前订单状态
     * @param  int $order_next_state_id 下一个状态
     *
     * @access public
     */
    public function editReturnNextState(&$return_id_row, $return_state_id, $data_column)
    {

        $fieldrow = [] ;
        $fieldrow["return_state_id"] = $return_state_id ;
        if($return_state_id  == StateCode::RETURN_PROCESS_FINISH){
            // 完成时间
            $fieldrow['return_finish_time'] = date('Y-m-d H:i:s',time());
            $fieldrow['return_store_time'] = date('Y-m-d H:i:s',time());
        }

        foreach ($data_column as $k=>$v){
            if($k == "return_state_id" && $v == StateCode::RETURN_PROCESS_FINISH){
                // 完成时间
                $data_column['return_finish_time'] = date('Y-m-d H:i:s',time());
                $data_column['return_store_time'] = date('Y-m-d H:i:s',time());
            }
            if($k == "return_state_id" && $v == StateCode::RETURN_PROCESS_RECEIPT_CONFIRMATION){
                // 完成时间
                $data_column['return_finish_time'] = date('Y-m-d H:i:s',time());
                $data_column['return_store_time'] = date('Y-m-d H:i:s',time());
            }
        }


        $flag = $this->edit($return_id_row, $data_column, null, $fieldrow);
        
    
        
        return $flag;
    }


    /**
     * 退单审核
     *
     * @param  int $return_id_row 退货订单id
     * @param  array|null $return_rows 订单数据
     *
     * @param $state_id
     * @return bool
     * @throws Exception
     * @access public
     */
    public function review($return_id_row, $return_rows = array(), $state_id)
    {
        $rs_row        = array();
        $review_id_row = array();

        //检测数据是否合法,过滤允许修改的数据
        if ($return_id_row)
        {

            if (!is_array($return_id_row))
            {
                $tmp = $return_id_row;
                $return_id_row = array();
                $return_id_row[] = $tmp;
            }

            //第一个数据不匹配，从数据库读取，如果传入数组，则一定要匹配
            if (!isset($return_rows[$return_id_row[0]]))
            {
                $return_rows = $this->get($return_id_row);
            }

            foreach ($return_id_row as $return_id)
            {

                switch ($state_id){
                    case StateCode::RETURN_PROCESS_CHECK:
                        if (self::ifReview($return_rows[$return_id]['return_state_id'])) {
                            $review_id_row[] = $return_id;
                        }
                        break;
                    case StateCode::RETURN_PROCESS_RECEIVED:
                       

                        if (self::ifReceived($return_rows[$return_id]['return_state_id']))
                        {
                            $review_id_row[] = $return_id;
                        }
                       
                        break;
                    case StateCode::RETURN_PROCESS_REFUND:

                        if (self::ifRefund($return_rows[$return_id]['return_state_id'], $return_rows[$return_id]['return_is_paid']))
                        {
                            $review_id_row[] = $return_id;
                        }
                        break;
                    default:
                        throw  new Exception(__('处理状态码错误！'));
                }
            }
        }
        else
        {
            throw  new Exception(__('请选择需要审核的退单！'));
        }


        if (!$review_id_row)
        {
            throw  new Exception(__('无符合审核条件的退单！'));
        }

        $return_id_row = $review_id_row;

        //修改订单状态, 随机取一个订单获取店铺id
        $return_row = current($return_rows);
        $store_id  = $return_row['store_id'];


        $flag = $this->editNextState($return_id_row, $store_id, $state_id, $return_rows );
        if ($flag) {
            foreach ($return_rows as $return_row){
                if (in_array($return_row['return_id'], $return_id_row)){
                    // 用户退款提醒
                    $message_id1 = 'refunds-and-reminders';
                    $args1 = array(
                        'order_id' => $return_row['return_id']
                    );
                    Message_TemplateModel::getInstance()->sendNoticeMsg($return_row['buyer_user_id'], 0, $message_id1, $args1);

                    // 商家退款提醒
                    $message_id2 = 'refund-reminder';
                    $args2 = array(
                        'order_id' => $return_row['return_id']
                    );
                    Message_TemplateModel::getInstance()->sendNoticeMsg(0, $return_row['store_id'], $message_id2, $args2);
                }
            }
        }

        return $flag ? $return_id_row : false;
    }
    
     /**
     * 退单审核
     *
     * @param  int $return_id_row 退货订单id
     * @param  array|null $return_rows 订单数据
     *
     * @param $state_id 需要更新的
     * @return bool
     * @throws Exception
     * @access public
     */
    public function synReview($return_id_row, $return_rows = array(), $return_state_id ,$return_next_state_id )
    {
        $rs_row        = array();
        $review_id_row = array();

        //检测数据是否合法,过滤允许修改的数据
        if ($return_id_row)
        {

            if (!is_array($return_id_row))
            {
                $tmp = $return_id_row;
                $return_id_row = array();
                $return_id_row[] = $tmp;
            }

            //第一个数据不匹配，从数据库读取，如果传入数组，则一定要匹配
            if (!isset($return_rows[$return_id_row[0]]))
            {
                $return_rows = $this->get($return_id_row);
            }



            foreach ($return_id_row as $return_id)
            {
                switch ($return_state_id){
                    case StateCode::RETURN_PROCESS_CHECK:
                        if (self::ifReview($return_rows[$return_id]['return_state_id'])) {
                            $review_id_row[] = $return_id;
                        }
                        break;
                    case StateCode::RETURN_PROCESS_RECEIVED:
                        if (self::ifReceived($return_rows[$return_id]['return_state_id']))
                        {
                            $review_id_row[] = $return_id;
                        }
                        break;
                    case StateCode::RETURN_PROCESS_REFUND:
                        if (self::ifRefund($return_rows[$return_id]['return_state_id'], $return_rows[$return_id]['return_is_paid']))
                        {
                            $review_id_row[] = $return_id;
                        }
                        break;
                    default:
                        throw  new Exception(__('处理状态码错误！'));
                }
            }
        }
        else
        {
            throw  new Exception(__('请选择需要审核的退单！'));
        }

        if (!$review_id_row)
        {
            throw  new Exception(__('无符合审核条件的退单！'));
        }

        $return_id_row = $review_id_row;

        $rs_row = array();
        $data_column = array();
        $data_column['return_state_id'] = $return_next_state_id;

        if (Store_ConfigModel::checkNeedRefund($return_state_id, $return_next_state_id)) {
            $data_column['return_is_paid'] = 1;
            $flag = $this->doRefund($return_rows);
            if (false === check_rs($flag, $rs_row)) {
                $this->setDoRefund(true);
            }
        }

        $flag = $this->editReturnNextState($return_id_row, $return_state_id, $data_column);
        check_rs($flag, $rs_row);

//        if ($flag && $this->getDoRefund()) {
        if ($flag && $this->getDoRefund()) {
            foreach ($return_rows as $return_row){
                if (in_array($return_row['return_id'], $return_id_row)){
                    // 用户退款提醒
                    $message_id1 = 'refunds-and-reminders';
                    $args1 = array(
                        'order_id' => $return_row['return_id']
                    );
                    Message_TemplateModel::getInstance()->sendNoticeMsg($return_row['buyer_user_id'], 0, $message_id1, $args1);

                    // 商家退款提醒
                    $message_id2 = 'refund-reminder';
                    $args2 = array(
                        'order_id' => $return_row['return_id']
                    );
                    Message_TemplateModel::getInstance()->sendNoticeMsg(0, $return_row['store_id'], $message_id2, $args2);
                }
            }
        }

        return $flag ? $flag : false;
    }

    /**
     * 执行退款操作
     *
     * @param  int        $return_id_row 退货退货订单id
     * @param  array|null $return_rows   订单数据
     *
     * @access public
     * @return array|false
     */
    public function refund($return_id_row, $return_rows = array())
    {
        $rs_row        = array();
        $review_id_row = array();
        
        //检测数据是否合法,过滤允许修改的数据
        if ($return_id_row)
        {
            if (!is_array($return_id_row))
            {
                $return_id_row[] = $return_id_row;
            }
            
            //第一个数据不匹配，从数据库读取，如果传入数组，则一定要匹配
            if (!isset($return_rows[$return_id_row[0]]))
            {
                $return_rows = $this->get($return_id_row);
            }
            
            foreach ($return_id_row as $return_id)
            {
                if (self::ifRefund($return_rows[$return_id]['return_state_id'], $return_rows[$return_id]['return_is_paid']))
                {
                    $review_id_row[] = $return_id;
                }
            }
        }
        else
        {
            throw  new Exception(__('请选择需要退款的订单'));
            
        }
        
        if (!$review_id_row)
        {
            throw  new Exception(__('无符合退款条件的订单！'));
        }
        
        $return_id_row = $review_id_row;
        
        //修改订单状态, 随机去一个订单获取店铺id
        $return_row = current($return_rows);
        $store_id  = $return_row['store_id'];
        
        $flag = $this->editNextState($return_id_row, $store_id, StateCode::RETURN_PROCESS_REFUND, $return_rows);
        
        return $flag ? $return_id_row : false;
    }
    
    /**
     * 是否可以审核
     *
     * @param  int $return_state_id 订单状态
     *
     * @access public
     * @return bool
     */
    public static function ifReview($return_state_id)
    {
        return $return_state_id == StateCode::RETURN_PROCESS_CHECK || $return_state_id == StateCode::RETURN_PROCESS_SUBMIT;
    }

    /**
     * 是否可以审核
     *
     * @param  int $return_state_id 订单状态
     *
     * @access public
     * @return bool
     */
    public static function canReview($return_row,&$return_parent_row = array())
    {   
        if( empty($return_parent_row )){
            $return_parent_row = (new self())->findOne( array('return_parent_id'=>$return_row['return_id']));
        }
       
        return !$return_parent_row && $return_row['return_state_id'] == StateCode::RETURN_PROCESS_CHECK || $return_row['return_state_id'] == StateCode::RETURN_PROCESS_SUBMIT;
    }
    /**
     * 是否可以确认收货
     *
     * @param  int $return_state_id 订单状态
     *
     * @access public
     * @return bool
     */
    public static function ifReceived($return_state_id)
    {
        return $return_state_id == StateCode::RETURN_PROCESS_RECEIVED;
    }

    /**
     * 是否可以确认收货
     *
     * @param  int $return_state_id 订单状态
     *
     * @access public
     * @return bool
     */
    public static function canReceived($return_row,&$return_parent_row = array())
    {   
        if( empty($return_parent_row )){
            $return_parent_row = (new self())->findOne( array('return_parent_id'=>$return_row['return_id']));
        }
        return !$return_parent_row && $return_row['return_state_id'] == StateCode::RETURN_PROCESS_RECEIVED;
    }
    public function getAll($column_row)
    {
    $data=Order_ReturnModel::getInstance()->lists($column_row);  
    foreach ($data['items'] as $k => $v) {
     $order_item=Order_ItemModel::getInstance()->findOne(['order_id'=>$v['order_id']]);
     if($order_item)
     {
        $data['items'][$k]['item_name']=$order_item['item_name'];    //退款商品
     }
     $user_base=User_BaseModel::getInstance()->getOne($v['buyer_user_id']);
     if($user_base)
     {
         $data['items'][$k]['user_name']=$user_base['user_nickname'];    //客户名称
     }
    $order_return=Order_ReturnReasonModel::getInstance()->getOne($v['return_reason_id']);
    if($order_return)
    {
        $data['items'][$k]['return_reason_name']=$order_return['return_reason_name'];    //退款理由
    }
    }
    return $data;
    }
    /**
     * 是否可以执行退款操作
     *
     * @param  int $return_state_id 订单状态
     *
     * @param $return_is_paid
     * @return bool
     * @access public
     */
    public static function ifRefund($return_state_id, $return_is_paid)
    {
        return in_array($return_state_id, array(
                StateCode::RETURN_PROCESS_RECEIVED,
                StateCode::RETURN_PROCESS_REFUND,
                StateCode::RETURN_PROCESS_RECEIPT_CONFIRMATION
            )) && !$return_is_paid;
    }
    
     /**
     * 是否可以执行退款操作
     *
     * @param  int $return_state_id 订单状态
     *
     * @access public
     * @return bool
     */
    public static function canRefund($return_row,&$return_parent_row = array())
    {   
        if( empty($return_parent_row )){
            $return_parent_row = (new self())->findOne( array('return_parent_id'=>$return_row['return_id']));
        }

        return !$return_parent_row && in_array($return_row['return_state_id'], array(
                StateCode::RETURN_PROCESS_RECEIVED,
                StateCode::RETURN_PROCESS_REFUND,
                StateCode::RETURN_PROCESS_RECEIPT_CONFIRMATION
            )) && !$return_row['return_is_paid'];
    }

     /**
     * 是否可以执行退款操作
     *
     * @param  int $return_state_id 订单状态
     *
     * @access public
     * @return bool
     */
    public static function canConfirmRefund($return_id,$return_row)
    {   

        if( empty($return_row) || $return_id != $return_row['return_id'] ){
            $return_row = (new self())->getOne( $return_id );
        }
        
        return !$return_row['return_parent_id'] && $return_row['return_state_id'] == StateCode::RETURN_PROCESS_REFUND;
        
    }

    /**
     * 修改为退款已经支付状态
     *
     * @param  int $return_state_id 订单状态
     *
     * @access public
     * @return bool
     */
    public function setPaidYes($return_state_id, $return_is_paid)
    {
        $flag = $this->edit($return_state_id, array('return_is_paid' => 1), null,
                                                     array('return_is_paid' => 0));
        
        return $flag;
    }

    
    public function  getReturnDetail($return_id)
    {

        $return_row = array();
    
        $return_row = $this->getOne($return_id);


        $return_item_rows = Order_ReturnItemModel::getInstance()->find(array('return_id'=>$return_id));
        $order_item_ids = array_column($return_item_rows, 'order_item_id');
        
        $order_row = Order_BaseModel::getInstance()->getOrderDetail($return_row['order_id']);
        $return_reason_rows = Order_ReturnReasonModel::getInstance()->find(array());
        
        $order_items  = Order_ItemModel::getInstance()->find(array('order_id' => $return_row['order_id']));
        $activity_num=0;
        foreach ($order_items as $k=> $v) {
           if($v['activity_type_id']==1102)
           {
            $activity_num+=1;
           }
        }

        //退货商品数据
        $return_item_temp_rows = array();
        
        foreach ($order_row['items'] as $item)
        {
            if (in_array($item['order_item_id'], $order_item_ids))
            {
                $order_item = Order_ReturnItemModel::getInstance()->findOne(['order_id'=>$return_row['order_id'],'order_item_id'=>$item['order_item_id']]);
                $return_item_temp_rows[$item['order_item_id']]['spec'] = $item['spec_info'];
                $return_item_temp_rows[$item['order_item_id']]['return_info'] = Order_ReturnModel::getInstance()->getOne($order_item['return_id']);
                $return_item_temp_rows[$item['order_item_id']]['item_name'] = $item['item_name'];
                $return_item_temp_rows[$item['order_item_id']]['item_id'] = $item['item_id'];
                $return_item_temp_rows[$item['order_item_id']]['order_item_image'] = $item['order_item_image'];
                @$return_item_temp_rows[$item['order_item_id']]['unit_id'] = $item['unit_id'];
                @$return_item_temp_rows[$item['order_item_id']]['unit_name'] = $item['unit_name'];
                $return_item_temp_rows[$item['order_item_id']]['order_item_unit_price'] = $item['order_item_unit_price'];
                $return_item_temp_rows[$item['order_item_id']]['order_item_quantity'] = $item['order_item_quantity'];
                @$return_item_temp_rows[$item['order_item_id']]['order_item_weight_total'] = $item['order_item_weight_total'];
                $return_item_temp_rows[$item['order_item_id']]['order_item_amount'] = $item['order_item_amount'];
                $return_item_temp_rows[$item['order_item_id']]['order_item_note'] = $item['order_item_note'];
                  if(  $activity_num==2){
              foreach ($order_items as $k=> $v) {
              if($v['order_item_unit_price']==0) { $return_item_temp_rows[$item['order_item_id']]['song']=$order_items[$k];}
              }
              }
            }
        }
    
        foreach ($return_item_rows as $return_id=>$return_item_row)
        {
            $return_item_rows[$return_id] =  $return_item_row + $return_item_temp_rows[$return_item_row['order_item_id']];
        }
    
        $return_row['buyer_user_name'] = $order_row['buyer_user_name'] ;

        $return_row['submit_return_refund_amount'] = array_sum(array_column($return_item_rows, 'return_item_subtotal'));

        $return_row['order_item_ids'] = $order_item_ids;
        $return_row['return_reason_name'] = @$return_reason_rows[$return_row['return_reason_id']]['return_reason_name'];
        $return_row['items'] = array_values($return_item_rows);
        $return_row['return_state_name'] = StateCode::getText($return_row['return_state_id'],1);
        $return_row['plantform_return_state_name'] = $this->getPlantformReturnStateId($return_row['plantform_return_state_id']);
        $return_row['can_review']   = self::canReview($return_row);
        $return_row['can_received'] = self::canReceived($return_row);
        $return_row['can_refund']   = self::canRefund($return_row);
        $return_row['can_confirmrefund']   = self::canConfirmRefund($return_row['return_id'],$return_row);

        if($return_row['order_source_flag'] == 4){
            $bl_return = BenLai_ReturnModel::getInstance()->findOne(array('out_rma_id'=>$return_row['return_id']));
            $return_row['rma_status'] = $bl_return['rma_status'];
            $return_row['rma_status_remark'] = $bl_return['rma_status_remark'];
        }

        return $return_row;
    }

    public function getPlantformReturnStateId($plantform_return_state_id) {

        switch ($plantform_return_state_id) {
            case StateCode::PLANTFORM_RETURN_STATE_WAITING:
                $state_name = '待处理';
                break;
            case StateCode::PLANTFORM_RETURN_STATE_AGREE:
                $state_name = '待处理';
                break;
            case StateCode::PLANTFORM_RETURN_PROCESS_FINISH:
                $state_name = '待处理';
                break;
            default:
                $state_name = '未知状态';
        }
        return $state_name;
    }


    
    /**
     * 读取分页列表
     * 1.读取退货单
     * 2.读取退货单明细
     * 3.读取退货单明细对应的商品的item
     * 4.读取对应退货单对应的店铺信息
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
        //file_put_contents("66.txt",json_encode($column_row));
        $data = $this->lists($column_row, $sort, $page, $rows);
        
        if ($data['items']){

            $return_ids = array_column($data['items'], 'return_id');
            $store_ids = array_column($data['items'], 'store_id');

            $Order_ItemModel = Order_ItemModel::getInstance();
            $Store_BaseModel = Store_BaseModel::getInstance();
            $Order_ReturnItemModel = Order_ReturnItemModel::getInstance();
            $Product_BaseModel = Product_BaseModel::getInstance();
            $Base_ProductUnitModel = Base_ProductUnitModel::getInstance();
            $Order_ReturnReasonModel = Order_ReturnReasonModel::getInstance();


            $return_item_rows = $Order_ReturnItemModel->find(array('return_id:in'=> $return_ids));
            $store_rows = $Store_BaseModel->get($store_ids);
            $order_item_rows = $Order_ItemModel->get(array_column($return_item_rows, 'order_item_id'));
            $goods_product_rows = $Product_BaseModel->get(array_column($order_item_rows, 'product_id'));
            $unit_rows = $Base_ProductUnitModel->get(array_column($goods_product_rows, 'unit_id'));
            $reason_rows = $Order_ReturnReasonModel->find(array());


       foreach ($data['items'] as $key=>$item) {
                 $data['items'][$key]['items'] = array();
                $data['items'][$key]['return_reason_name'] = $reason_rows[$item['return_reason_id']]['return_reason_name'];
                foreach ($return_item_rows as $id=>$return_item_row) {
                  if ($return_item_row['return_id'] == $item['return_id']) {
                        $this_product_id = $order_item_rows[$return_item_row['order_item_id']]['product_id'];
                        if($order_item_rows[$return_item_row['order_item_id']])
                        {
                             $data['items'][$key]['items'][] = array('unit_name' => @$unit_rows[$this_product_id], 'return_reason_name' => @$reason_rows[$return_item_row['return_reason_id']]['return_reason_name'])+ @$return_item_row +@(array)$goods_product_rows[$this_product_id]+ $order_item_rows[$return_item_row['order_item_id']];
                         }else{
                             $data['items'][$key]['items'][] = array('unit_name' => @$unit_rows[$this_product_id], 'return_reason_name' => @$reason_rows[$return_item_row['return_reason_id']]['return_reason_name'])+ @$return_item_row +@(array)$goods_product_rows[$this_product_id];
                         }
                        // $data['items'][$key]['items'][] = array('unit_name' => @$unit_rows[$this_product_id], 'return_reason_name' => @$reason_rows[$return_item_row['return_reason_id']]['return_reason_name'])+ @$return_item_row +@(array)$goods_product_rows[$this_product_id];
                         // $data['items'][$key]['items'][] = $order_item_rows[$return_item_row['order_item_id']];

                        unset($return_item_rows[$id]);
                    }
                }

                foreach ($store_rows as $store_id=>$store_row) {
                    if ($store_id == $item['store_id']){
                        $data['items'][$key]['store'] = $store_row;
                    }
                }

                $data['items'][$key]['return_state_name'] = StateCode::getText($data['items'][$key]['return_state_id']);
                //$data['items'][$key]['return_type_name'] = StateCode::getText( $data['items'][$key]['return_type']);
                $data['items'][$key]['submit_return_refund_amount'] = array_sum(array_column( $data['items'][$key]['items'], 'return_item_subtotal'));
                $data['items'][$key]['return_num'] = array_sum(array_column( $data['items'][$key]['items'], 'return_item_num'));
            }
            User_InfoModel::fixUserAvatar($data['items']);
            Order_ReturnReasonModel::fixData($data['items']);
        }


        
        return $data;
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
    public function doRefund($return_rows, $money=0, $recharge_card=0, $points=0, $credit=0, $redpack=0)
    {   
        $return_row     = current( $return_rows );
        $order_id       = $return_row['order_id'];
        $order_info_row = Order_InfoModel::getInstance()->getOne( $order_id );

        if($order_info_row['cart_type_id'] == 2)
        {
            $rs_row = array();
            $store_base = Store_BaseModel::getInstance()->getOne( $return_row['store_id'] );

            $flag = User_ResourceModel::points($return_row['buyer_user_id'], $return_row['return_refund_amount'], PointsTypeModel::POINTS_TYPE_CONSUME_RETRUN, sprintf(__("%s 退还积分"), $return_row['return_refund_amount']), $return_row['store_id']);
            check_rs($flag, $rs_row);

            $flag = User_ResourceModel::points($store_base['user_id'], -$return_row['return_refund_amount'], PointsTypeModel::POINTS_TYPE_CONSUME_RETRUN, sprintf(__("%s 退还积分换购"), $return_row['return_refund_amount']), $return_row['store_id']);
            check_rs($flag, $rs_row);

            return is_ok( $rs_row );
        }
        else
        {
            $return_ids       = array_column($return_rows, 'return_id');
            $return_item_rows = Order_ReturnItemModel::getInstance()->find(array('return_id'=>$return_ids));
            $rs_row = array();

            foreach ($return_item_rows as $return_item_row) {
                if($return_item_row['return_item_point'] > 0){
                    $flag = User_ResourceModel::points($return_row['buyer_user_id'], $return_item_row['return_item_point'], PointsTypeModel::POINTS_TYPE_CONSUME_RETRUN, sprintf(__("%s 退还积分"), $return_item_row['return_item_point']), $return_row['store_id']);
                    check_rs($flag, $rs_row);
                }
            }
        }


        return Consume_TradeModel::getInstance()->doRefund($return_rows);
    }

    


    /**
     * 获取自动完成退单
     *
     * @param $now_time integer 时间
     */
    public function getAutoRefundReturnId($now_time = null)
    {
        $where = array('return_state_id' => array(
            StateCode::RETURN_PROCESS_SUBMIT,
            StateCode::RETURN_PROCESS_CHECK,
            StateCode::RETURN_PROCESS_RECEIVED,
            StateCode::RETURN_PROCESS_REFUND,
        ), 'return_is_paid' => 0);

        // todo 根据退款退货原因和当前退单状态变更处理时间
        if ($now_time)
        {
            $time = $now_time - 60 * 60 * 24 * 5;
        }
        else
        {
            $time = time() - 60 * 60 * 24 * 5;
        }

        $where['order_time:<'] = $time;

        return Order_ReturnModel::getInstance()->findKey($where);
    }

    /**
     * 获取自动确认收款
     *
     * @param $now_time integer 时间
     */
    public function getAutoFinishReturnId($now_time = null)
    {
        $where = array('return_state_id' => StateCode::RETURN_PROCESS_RECEIPT_CONFIRMATION, 'return_is_paid' => 1);

        if ($now_time)
        {
            $time = $now_time - 60 * 60 * 24 * 3;
        }
        else
        {
            $time = time() - 60 * 60 * 24 * 3;
        }

        $where['return_store_time:<'] = $time;

        return Order_ReturnModel::getInstance()->findKey($where);
    }


    /**
     * 退单自动处理,一个一个进行处理
     * @param $return_id string 订单ID
     * @param $return_row array 退单
     *
     * @return boolean
     */
    public function autoDealReturn($return_id)
    {
        $rs_row = array();
        $need_query = false;


        $return_row = $this->getOnde($return_id);
        if ($return_row['return_state_id'] == StateCode::RETURN_PROCESS_CHECK) {
            $flag = $this->review($return_id, $return_row, StateCode::RETURN_PROCESS_CHECK);
            check_rs($flag, $rs_row);
            $need_query = true;
        }


        // 是否需要重新查询
        if ($need_query) {
            $return_row = $this->getOnde($return_id);
            $need_query = false;
        }
        if ($return_row['return_state_id'] == StateCode::RETURN_PROCESS_RECEIVED) {
            $flag = $this->review($return_id, $return_row, StateCode::RETURN_PROCESS_RECEIVED);
            check_rs($flag, $rs_row);
            $need_query = true;
        }

        // 是否需要重新查询
        if ($need_query) {
            $return_row = $this->getOnde($return_id);
        }
        if ($return_row['return_state_id'] == StateCode::RETURN_PROCESS_REFUND) {
            $flag = $this->review($return_id, $return_row, StateCode::RETURN_PROCESS_REFUND);
            check_rs($flag, $rs_row);
        }

        return (is_ok($rs_row) && $rs_row) ? $return_id : false;
    }
    /**
     * @param $return_item_state_id int|array 退货单条件
     * @param $store_id int|array 店铺ID
     * @return integer 退货单数量
     * @access public
     */
    public function getReturnNum($return_item_state_id = null, $store_id=null)
    {
        $where = array();

        if (null !== $return_item_state_id)
        {
            $where['return_state_id'] = $return_item_state_id;
        }

        if (null !== $store_id)
        {
            $where['store_id'] = $store_id;
        }

        if (null !== $return_item_state_id)
        {
            $where['store_id'] = $store_id;
        }

        return Order_ReturnModel::getInstance()->getNum($where);
    }

    public static function formatTimeline($return_num_rows, $start_time, $time, $is_assoc = true)
    {
        foreach ($return_num_rows as $order_num_row) {
            $key = $order_num_row['return_year'] . '_' . $order_num_row['return_month'] . '_' . $order_num_row['return_day'];
            $timeline_rows[$key] = $order_num_row;
        }


        for ($start_time; $start_time < $time; $start_time = $start_time + 60 * 60 * 24) {
            $month = date('n', $start_time);
            $day = date('j', $start_time);
            $year = date('Y', $start_time);

            $key = $year . '_' . $month . '_' . $day;

            if (!isset($timeline_rows[$key])) {
                $timeline_rows[$key] = array('num' => 0, 'time' => $month . '/' . $day, 'return_year' => $year, 'return_month' => $month, 'return_day' => $day);
            } else {
                $timeline_rows[$key]['time'] = $month . '/' . $day;
            }
        }

        ksort($timeline_rows);

        if ($is_assoc) {
            return $timeline_rows;
        } else {
            return array_values($timeline_rows);
        }
    }

    /**
     * 以天为单位统计订单数量
     *
     * @param  int $days 天之前
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getReturnNumTimeline($days=7, $is_assoc = true)
    {
        $order_return_table = $this->_tabelPrefix . 'order_return';
        $days_pre = $days-1;
        $time = time();
        $start_time = strtotime("-$days_pre days", strtotime(get_date()));


        $statecode = StateCode::RETURN_PROCESS_CANCEL;
        $sql = <<<SQL
            SELECT
			    count(*) AS num,
			    return_year,
                return_month,
                return_day
            FROM
                {$order_return_table}
            WHERE
                return_add_time > {$start_time} and return_state_id<>{$statecode}
            GROUP BY return_year, return_month, return_day
SQL;


        $return_num_rows = $this->sql->getAll($sql);

        $timeline_rows = self::formatTimeline($return_num_rows, $start_time, $time, $is_assoc);

        return $timeline_rows;
    }

    public function synReturn( $return_id,$return_data ){
        $rs_row = array();

        $return_row            = $return_data['return'];
        $return_item_rows      = $return_data['items'];
       
        $Product_ItemModel     = Product_ItemModel::getInstance();
        $Order_InfoModel       = Order_InfoModel::getInstance();
        $Order_ItemModel       = Order_ItemModel::getInstance();
        $Order_ReturnItemModel = Order_ReturnItemModel::getInstance();
        $Order_DataModel       = Order_DataModel::getInstance();

        //$reason_row            = Order_ReturnReasonModel::getInstance()->find(array());

        //分销订单
        $dist_order_row = $Order_InfoModel->findOne(array('order_source_id'=>$return_row['order_id']));
        $order_id = $dist_order_row["order_id"] ;

    
        $where = array();
        $where["order_id"] = $order_id  ;
        $orderDataInfo = $Order_DataModel ->findOne($where);
        $order_item_amount = $orderDataInfo["order_item_amount"] ; // 交易金额
        $order_commission_fee = $orderDataInfo["order_commission_fee"] ; // 平台佣金
        $subsite_order_commission_fee = $orderDataInfo["subsite_order_commission_fee"] ; // 分站佣金
        $store_amount = $order_item_amount - $order_commission_fee -  $subsite_order_commission_fee ; // 商家货款





        if( $dist_order_row ){
           
            $return_row['order_id']                 = $dist_order_row['order_id'];                // 订单编号
            $return_row['buyer_user_id']            = $dist_order_row['buyer_user_id'];
            $return_row['store_id']                 = $dist_order_row['store_id'];
            $return_row['return_parent_id']         = $return_id;

            foreach ($return_item_rows as $key => $return_item_row)
            {   
                $order_item     = $Order_ItemModel->getOne( $return_item_row['order_item_id'] );
                $item_row       = $Product_ItemModel->getOne( $order_item['item_id'] );
                $item_parent_id = $item_row['item_parent_id'];
                $order_item_row = $Order_ItemModel->findOne(array('item_id'=>$item_parent_id,'order_id'=>$dist_order_row['order_id']));
                if( !$order_item_row ){
                    throw  new Exception(__('无符合条件的商品！'));
                }
                
                $return_item_subtotal = min(@$return_row['return_refund_amount'] + $return_item_row['return_item_subtotal'],$order_item_row['order_item_payment_amount']);
               
                $return_item_rows[$key]['order_id']      = $dist_order_row['order_id'];
                $return_item_rows[$key]['order_item_id'] = $order_item_row['order_item_id'];
                $return_item_rows[$key]['return_item_subtotal'] = $return_item_subtotal;
                $return_row['return_refund_amount'] = $return_item_subtotal;
            }

            $type_code = StateCode::getCode(StateCode::ORDER_TYPE_FX);
            $return_id  = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-', $type_code, date('Ymd')));
            $return_row['return_id'] = $return_id;

            
        
            // 修改关于供货商退款的数据

             $time = get_datetime();
             $return_row['return_add_time'] = $time; // 添加时间
             $return_row['return_year'] = date('Y',strtotime($time));
             $return_row['return_month'] = date('m',strtotime($time));
             $return_row['return_day'] = date('d',strtotime($time));

             $return_row['service_type_id'] = $dist_order_row['kind_id'] == 1202 ? 4 : 2;

    

            // 关于佣金先按照比例退吧
            $scale = $return_row["return_refund_amount"] /  $order_item_amount ;


            $return_commision_fee =  $order_commission_fee*$scale ;
            $return_subsite_commision_fee =  $subsite_order_commission_fee*$scale ;
            // 店铺应该退的金额
            $return_store_refund_amount = $return_row["return_refund_amount"]  -  $return_commision_fee - $return_subsite_commision_fee ;

            $return_row['return_commision_fee'] = sprintf("%.2f", $return_commision_fee);
            $return_row['return_subsite_commision_fee'] = sprintf("%.2f", $return_subsite_commision_fee);
            $return_row['return_store_refund_amount'] = $return_row["return_refund_amount"] ;

            
            // 验证一下数据，防止多次申请
            // 查询出所有申请过的就数据信息
            $where = array();
            $where["order_id"] =  $order_id ;
            // 卖家拒绝的 和 卖家取消的
            $where["return_state_id:NOT IN"] = array(StateCode::RETURN_PROCESS_REFUSED,StateCode::RETURN_PROCESS_CANCEL);
            $list = $this -> find($where);
            
            // 已经在申请处理的退款金额
            $hasereturn_refund_amount = 0;
            foreach($list as $k=>$v){
                
                $return_state_id = $v["return_state_id"];
                if($return_state_id == StateCode::RETURN_PROCESS_REFUSED || $return_state_id == StateCode::RETURN_PROCESS_CANCEL){
                   continue ;
                }
                $hasereturn_refund_amount += $v["return_refund_amount"];
            }
            // 可以退款金额
            $canrefund_amount =  $order_item_amount - $hasereturn_refund_amount ;

//            if($return_row["return_refund_amount"] > $canrefund_amount ){
//                  throw new Zero_Exception_Db(__('退货单金额错误!'."可退款金额为：".$canrefund_amount));
//                  return false;
//            }
            
          
            $return_id = $this->add($return_row, false);
             

            if (false === check_rs($return_id, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存退货基础单失败!'));
            }

            foreach ($return_item_rows as $key=>$return_item_row){
                $return_item_rows[$key]['return_id'] = $return_id;
            }
            $flag = $Order_ReturnItemModel->add($return_item_rows, true);
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('保存退货单失败!'));
            }
            foreach ($return_item_rows as $return_item_row)
            {
                $flag = $Order_ItemModel->edit($return_item_row['order_item_id'], array('order_item_return_num' => $return_item_row['return_item_num']),
                    true);
        
                if (false === check_rs($flag, $rs_row))
                {
                    throw new Zero_Exception_Db(__('修改订单信息失败!'));
                }
            }

            return is_ok($rs_row) ? $return_id : 0;
        }
        //同步退货信息
        return true;
    }

    /**
     * 同步拒绝退货
     *
     */
    public function synRefuseReturn( $return_id,$return_row = array()  ){

        if( empty($return_row) || $return_id != $return_row['return_id'] ){
            $return_row = $this->getOne( $return_id );
        }
        
        if( $return_row['return_parent_id'] ){
            $rs_row = array();
            $return_id  = $return_row['return_parent_id'];
            $data_column['return_store_message'] = $return_row['return_store_message'];
            $data_column['return_state_id']      = $return_row['return_state_id'];

            $flag = $this->edit($return_id, $data_column);
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('同步拒绝退单失败!'));
            }
            return is_ok( $rs_row );
        }
        return true;
    }

    /**
     * 同步取消退货
     *
     */
    public function synCancelReturn( $return_id,$return_row = array()){

        $return_rows = $this->find( array('return_parent_id'=>$return_id) );
        if( $return_rows ){
            $rs_row = array();

            $return_ids = array_column($return_rows, 'return_id');
            $data_column['return_state_id'] = StateCode::RETURN_PROCESS_CANCEL;
            $flag = $this->edit($return_ids,$data_column);
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('同步取消退单失败!'));
            }
            return is_ok( $rs_row );
        }
        return true;
    }

     /**
     * 同步确认退货
     *
     */
    public function synReviewReturn( $return_id,$return_row = array()){
        if( empty($return_row) || $return_id != $return_row['return_id'] ){
            $return_row = $this->getOne( $return_id );
        }

        if( $return_row['return_parent_id'] ){
            $return_id = $return_row['return_parent_id'];
            $rs_row = array();
            $data_column['return_flag'] = $return_row['return_flag'];
            $data_column['return_store_message'] = $return_row['return_store_message'];

            $flag = $this->edit( $return_id,$data_column);
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('修改订单信息失败!'));
            }
            $row  = $this->getOne( $return_id );
            $flag = $this->synReview($return_id, $row, StateCode::RETURN_PROCESS_CHECK,$return_row['return_state_id']);

            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('修改订单信息失败!'));
            }
            return is_ok( $rs_row );
        }
        return true;
    }

     /**
     * 同步确认退货
     *
     */
    public function synReceiveReturn( $return_id,$return_row = array()){
        if( empty($return_row) || $return_id != $return_row['return_id'] ){
            $return_row = $this->getOne( $return_id );
        }
        if( $return_row['return_parent_id'] ){
            $return_id = $return_row['return_parent_id'];
            $rs_row = array();
            $row  = $this->getOne( $return_id );
            $flag = $this->synReview($return_id, $row, StateCode::RETURN_PROCESS_RECEIVED,$return_row['return_state_id']);
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('修改订单信息失败!'));
            }
            return is_ok( $rs_row );
        }
        return true;
    }

     /**
     * 同步确认退款
     *
     */
    public function synRefundReturn( $return_id,$return_row = array()){
        if( empty($return_row) || $return_id != $return_row['return_id'] ){
            $return_row = $this->getOne( $return_id );
        }
        if( $return_row['return_parent_id'] ){
            $return_id = $return_row['return_parent_id'];
            $rs_row = array();
            $row  = $this->getOne( $return_id );
            $flag = $this->synReview($return_id, $row, StateCode::RETURN_PROCESS_REFUND,$return_row['return_state_id']);
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('修改订单信息失败!'));
            }
            return is_ok( $rs_row );
        }
        return true;
    }


      /**
     * 鍚屾纭閫€娆     *
     */
    public function synConfirmRefund( $return_id ){
        $return_rows = $this->find( array('return_parent_id'=>$return_id) );
        if( $return_rows ){
            $rs_row = array();

            $return_ids = array_column($return_rows, 'return_id');
            $data_column['return_state_id'] = StateCode::RETURN_PROCESS_FINISH;
            $flag = $this->edit($return_ids,$data_column);
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('鍚屾鍙栨秷閫€鍗曞け璐'));
            }
            return is_ok( $rs_row );
        }
        return true;
    }

     /**
     * 退款单结算
     *
     */
    public function settleReturn($column_row = array(), $sort = array()){
      
        $data = $this->find( $column_row,$sort );
        
        //订单金额
        $return_amount = 0;
        //佣金金额
        $return_commision_amount = 0;
        //红包金额
        $return_redpacket_amount = 0;
       

        //结算订单部分的费用
        $res = [
            'return_ids' => array_column($data,'return_id'),
            'return_amount' => array_sum(array_column($data,'return_refund_amount')),
            'return_commision_amount' => array_sum(array_column($data,'return_commision_fee')),
            'return_redpacket_amount' => array_sum(array_column($data,'return_redpacket_amount')),
            'return_subsite_commision_amount' => array_sum(array_column($data,'return_subsite_commision_fee'))
        ];

        return $res;
    }

    /**
     * 查询退款的订单号
     */
    public  static function getReturnOrderids($column = array()){

        $return = new Order_ReturnModel();
        $where = [] ;
        if($column["store_id"]){
            $where["store_id"] = $column["store_id"] ;
        }
        if($column["return_state_id:NOTIN"]){
            $where["return_state_id:NOT IN"] = $column["return_state_id:NOTIN"] ;
        }
        $lists = $return ->getInfoBySql($where);
        if(!$lists){
          return [] ;
        }
        $order_ids = array_column( $lists,"order_id") ;
        return  $order_ids ;

    }

    public function   getInfoBySql($column_row = array()){
     
        $sql = "SELECT * FROM  {$this->_tableName} WHERE 1=1 ";
       
        $where = " " ;
        foreach($column_row as $k=>$v){
            
            $sumble = explode(":",$k);
            $filed = $sumble[0] ;
            $simple = "=" ;


            if(isset($sumble[1])){
               $simple = $sumble[1] ;
               $simple = trim($simple) ;
            }
            switch($simple) {
                case '=':
                    $where .= " and {$filed} =  '".$v."'" ;
                    break;
                case 'NOT IN' :

                    if (is_array($v))
                    {
                        $v = implode(",",$v);
                        $where .= " and {$filed}  {$simple} (".$v.")" ;
                    }
                    else
                    {
                        $where .= " and {$filed}  {$simple} (".$v.")" ;
                    }
                    break;
                default:
                    $where .= " and {$filed}  {$simple} '".$v."'" ;
                    # code...
                    break;
            }
           
        }
         
        $sql .= $where ;
        $result = $this->sql->getAll($sql);
        return $result ;
    }

    //取消订单之后，异步通知之后的处理,变更状态为审核通过，审核未通过
    public function doOrderCancel($channelOrderId, $skuId,$cancelStatus,$rejectReason){
        $wy_order_base = WY_WYOrderModel::getInstance()->getOne($channelOrderId);
        $order_id = $wy_order_base['order_id'];

        $return_item  = Order_ReturnItemModel::getInstance()->findOne(['order_id'=>$order_id,'external_sku_id'=>$skuId]);
        $return_order = $this->getOne($return_item['return_id']);

        $field = array();
        //取消异步通知成功
        if($cancelStatus == 1){
            $field['outer_state_id'] = 4;
        }else{
        //取消异步通知失败
            $field['outer_state_id'] = 9;
        }

        $flag = $this->edit($return_item['return_id'],$field);

        return $flag;

    }


    //网易完成售后回调
    public function doRefundFinish($asApplyId){
        $wy_return_row = WY_ReturnModel::getInstance()->findOne(['asApplyId'=>$asApplyId]);

        $return_row = $this->getOne($wy_return_row['return_id']);

        $WY_ReturnModel = WY_ReturnModel::getInstance();
        $WY_ReturnModel->sql->startTransactionDb();

        $rs_row = array();
        $field_row = array();
        $field_row['status']        = 4;
        $field_row['update_time']   = get_datetime();
        $up_flag1 = $WY_ReturnModel->editCond(['asApplyId'=>$asApplyId],$field_row);
        check_rs($up_flag1,$rs_row);

        //状态为完成
        $flag2    = $this->edit($wy_return_row['outApplyId'],array('outer_state_id'=>4));
        check_rs($flag2,$rs_row);
        $flag3    = $this->review($wy_return_row['outApplyId'], $return_row, StateCode::RETURN_PROCESS_RECEIVED);
        check_rs($flag3,$rs_row);

        if (is_ok( $rs_row ) && $WY_ReturnModel->sql->commitDb())
        {
            return true;
        }
        else
        {
            $WY_ReturnModel->sql->rollBackDb();
            return false;
        }

    }




    public function getFieldSum( $field,$column_row ){
        $data = array_shift($this->getSum( $field,$column_row ));
        return $data[$field] ? number_format($data[$field],2) : 0;
    }



}

