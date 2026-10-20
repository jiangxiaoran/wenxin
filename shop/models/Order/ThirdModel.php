<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 订单详细信息模型
 */
class Order_ThirdModel extends Zero_Model
{
    public $_cacheName       = 'order_third';
    public $_tableName       = 'order_third';
    public $_tablePrimaryKey = 'order_id';
    public $_useCache        = false;

    public $fieldType = array();

    public $_multiCond = array(
        'order_third_cond'=>array(
            'order_id' => null,
            'third_order_id' => null,
            'store_id'=>null,
            'buyer_user_id'=>null,
            'order_total_money'=>null,
            'order_price'=>null,
            'freight'=>null,
            'is_jd_order'=>null,
            'order_is_pay'=>null,
        )
    );

    public $_validateRules = array();

    public $_validateLabels= array();

    //订单是否确认
    const ORDER_STATE_ID_CANCEL = 1003;  //已取消
    const ORDER_STATE_ID_PASS   = 1002;  //确认并支付
    const ORDER_STATE_ID_NORMAL = 1001;  //未确认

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
     * 京东  确认订单
     * 因为确认预展库存订单会出现扣款的情况 所以要进行余额查询
     * @param null $order_id
     * @return bool
     * @throws Zero_Exception_Db
     */
    public function orderConfirmToJd($order_id = null){
        $rs_row = array();
        if($order_id){

            $Jingdong_ConfigModel           = Jingdong_ConfigModel::getInstance();
            $Order_BaseModel                = Order_BaseModel::getInstance();
            //查询是否是京东订单 且是否取消
            $Order_Base                     = $Order_BaseModel->getOne($order_id);



            if($Order_Base['is_jd_order'] == StateCode::JD_ORDER_YES){

                //取消未确认订单
                $order_third = $this->getOne($order_id);
                Zero_Log::log("r1=" . json_encode($order_third), 'jdpayInfo', Zero_Log::INFO);

                if($order_third['order_state_id'] == self::ORDER_STATE_ID_NORMAL && $order_third['order_state_id'] != self::ORDER_STATE_ID_CANCEL){

                    //余额查询
                    $token   = $Jingdong_ConfigModel->getAccessToken();
                    $Balance = JD::getUnionBalance($token);
                    // 京东支付订单日志
                    Zero_Log::log("r2=" . json_encode($Balance), 'jdpayInfo', Zero_Log::INFO);


                    /******
                    if($order_payment_amount >= $order_total_money){

                    }else{

                    $fieldrow = array();
                    $fieldrow["platcode"] = "3001";
                    $fieldrow["platmsg"] = "平台支付成功，处理失败，支付金额小于京东产品成本价格";
                    $fieldrow["jdpayres"] =  "" ;
                    $fieldrow["resultcode"] = "3001";
                    $fieldrow["resultmessage"] = "平台支付成功，处理失败，支付金额小于京东产品成本价格";
                    $this->edit($order_id,$fieldrow);


                    return true ;
                    }
                     *****/

                    $fieldrow = array();
                    $fieldrow["platcode"] = "2001";
                    $fieldrow["platmsg"] = "平台支付成功，待京东接口处理";
                    $fieldrow["jdpayres"] =  "" ;
                    $fieldrow["resultcode"] = "2001";
                    $fieldrow["resultmessage"] = "平台支付成功，待京东接口处理";
                    $this->edit($order_id,$fieldrow);


                    if($Balance['balance'] > $order_third['order_total_money']){  //判断余额是否充足

                        $flag = $this->edit($order_id, array('order_state_id'=>self::ORDER_STATE_ID_PASS, 'order_is_pay'=>StateCode::JD_ORDER_PAY_YES));
                        if($flag){
                            $header                         = JD::$REQUEST_HEADER;
                            $url                            = JD::OrderUrl('/confirmOrder');
                            $param                          = array();
                            $param['token']                 = $token;
                            $param['jdOrderId']             = $order_third['third_order_id'];
                            $text                           = JD::curlMethodResponse($url, $param, $header, true);
                            $data                           = json_decode($text, true);



                            // 京东支付订单日志
                            Zero_Log::log("r3=" . json_encode($data), 'jdpayInfo', Zero_Log::INFO);

                            if($data['success'] && $data['resultCode'] == '0003'){
                                $flag = true;

                                $fieldrow = array();
                                $fieldrow["platcode"] = "1002";
                                $fieldrow["platmsg"] = "下单成功，支付成功";
                                $fieldrow["jdpayres"] =  json_encode($data) ;
                                $fieldrow["resultcode"] =  $data['resultCode'] ;
                                $fieldrow["resultmessage"] = $data['resultMessage'] ;
                                $this->edit($order_id,$fieldrow);

                            }else{
                                if($data['resultCode'] == '3103'){  //错误码3103，代表该订单已确认下单，不需要重复确认。
                                    $flag = true;

                                    $fieldrow = array();
                                    $fieldrow["platcode"] = "1002";
                                    $fieldrow["platmsg"] = "下单成功，支付成功，订单已经确认";
                                    $fieldrow["jdpayres"] =  json_encode($data) ;
                                    $fieldrow["resultcode"] =  $data['resultCode'] ;
                                    $fieldrow["resultmessage"] = $data['resultMessage'] ;
                                    $this->edit($order_id,$fieldrow);
                                }else{
                                    //下单成功支付失败的情况，可以调用此接口重新支付
                                    $flag = JD::doPay($token, $order_third['third_order_id']);   //发起支付接口

                                    if($flag){
                                        $fieldrow = array();
                                        $fieldrow["platcode"] = "1002";
                                        $fieldrow["platmsg"] = "下单成功，支付接口支付成功";
                                        $fieldrow["jdpayres"] =  "" ;
                                        $fieldrow["resultcode"] = "1002" ;
                                        $fieldrow["resultmessage"] =  "下单成功，支付接口支付成功" ;
                                        $this->edit($order_id,$fieldrow);

                                    }else{
                                        $fieldrow = array();
                                        $fieldrow["platcode"] = "1004";
                                        $fieldrow["platmsg"] = "下单成功，支付接口支付失败";
                                        $fieldrow["jdpayres"] =  "" ;
                                        $fieldrow["resultcode"] =  "1004"; ;
                                        $fieldrow["resultmessage"] = "下单成功，支付接口支付失败" ;
                                        $this->edit($order_id,$fieldrow);
                                    }


                                }
                            }
                        }
                    }else{
                        // 京东支付订单日志
                        Zero_Log::log("r4=余额不足" , 'jdpayInfo', Zero_Log::INFO);
                        //此处应有通知告诉平台 京东账号余额不足
                        $flag = false;


                        $fieldrow = array();
                        $fieldrow["platcode"] = "1003";
                        $fieldrow["platmsg"] = "下单成功，支付失败";
                        $fieldrow["jdpayres"] =  json_encode($Balance) ;
                        $fieldrow["resultcode"] =  "1003"; ;
                        $fieldrow["resultmessage"] = "余额不足" ;
                        $this->edit($order_id,$fieldrow);
                    }
                    check_rs($flag, $rs_row);
                }
            }
        }

        // 商城支付成功，不管接口是否成功，都显示成功 true
        // 作用，方式接口问题导致，商城支付成功了，接口导致订单有问题
        // 可以在详情页面，处理异常的订单。重新调用一次接口
        return true ;
        //return is_ok($rs_row) ? true : false;
    }


    /**
     * 京东  取消订单
     */
    public function orderCancelToJd($order_id = null){
         $rs_row = array();
         if($order_id){
             $Jingdong_ConfigModel           = Jingdong_ConfigModel::getInstance();
             $Order_BaseModel                = Order_BaseModel::getInstance();
             //查询是否是京东订单 且是否取消
             $Order_Base                      = $Order_BaseModel->getOne($order_id);
             if($Order_Base['is_jd_order'] == StateCode::JD_ORDER_YES){

                 //取消未确认订单
                 $order_third = $this->getOne($order_id);
                 if($order_third['order_state_id'] == self::ORDER_STATE_ID_NORMAL && $order_third['order_state_id'] != self::ORDER_STATE_ID_CANCEL){
                     $flag = $this->edit($order_id, array('order_state_id'=>self::ORDER_STATE_ID_CANCEL));
                     if($flag){
                         $header                         = JD::$REQUEST_HEADER;
                         $url                            = JD::OrderUrl('/cancel');
                         $param                          = array();
                         $param['token']                 = $Jingdong_ConfigModel->getAccessToken();
                         $param['jdOrderId']             = $order_third['third_order_id'];
                         $text                           = JD::curlMethodResponse($url, $param, $header, true);
                         $data                           = json_decode($text, true);
                         if($data['success'] && $data['resultCode'] == '0002'){
                             $flag = true;
                         }else{
                             $flag = false;
                         }
                     }
                     check_rs($flag, $rs_row);
                 }
             }
         }
        return is_ok($rs_row) ? true : false;
    }


    /**
     * 将商品与京东那边支付的差价 转给（或扣除只保留差价）商家
     * 有肯存在差价为负的情况
     * @param string $order_id
     * @return bool
     */
    public function JDpriceDifferenceToStore($order_id = ''){

        $flag   = false;
        $rs_row = array();

        if($order_id){
            $Order_BaseModel                    = Order_BaseModel::getInstance();
            $Store_BaseModel                    = Store_BaseModel::getInstance();
            $User_ResourceModel                 = User_ResourceModel::getInstance();
            $Consume_RecordModel                = Consume_RecordModel::getInstance();
            $User_BaseModel                     = User_BaseModel::getInstance();
            $Order_Base                         = $Order_BaseModel->getOne($order_id);
            $order_third                        = $this->getOne($order_id);


            //京东收益
            $difference_profit = $Order_Base['order_payment_amount'] - $order_third['plantform_store_total_price'];

            if(1){
                 $store_id         = $Order_Base['store_id'];
                 $Store_Base       = $Store_BaseModel->getOne($store_id);
                 $store_user_id    = $Store_Base['user_id'];

                 $store_resource   = $User_ResourceModel->getOne($store_user_id);
                 $store_user_money = $store_resource['user_money'];

                 //发放收益--------------------------------------------------
                $store_profit = $Order_Base['order_payment_amount'] - $order_third['plantform_store_total_price'];//店铺利润
                //扣除店铺手续费,获得店铺的利润;
                $store_profit = $store_profit-$order_third['service_charge_money'];

                //平台利润,平台给店铺的价格-京东价格；
                $plantfrom_profit = $order_third['plantform_store_total_price']-$order_third['order_total_money'];//平台利润
                //发放收益--------------------------------------------------end

                 if((float)$order_third['service_charge_money']<0){
                     $store_user_money = $store_user_money - (float)$order_third['plantform_store_total_price']+(float)$order_third['service_charge_money'];
                 }else{
                     $store_user_money = $store_user_money - (float)$order_third['plantform_store_total_price']-(float)$order_third['service_charge_money'];
                 }

                if($store_user_money<0){
                    $store_user_money=0;
                }

                 $flag = $User_ResourceModel->edit($store_user_id, array('user_money'=>$store_user_money));
                 check_rs($flag, $rs_row);
                 //添加记录
                $consume_record_row = array();
                $time = time();
                $user_base = $User_BaseModel->getOne($store_user_id);
                $consume_record_row['order_id']       = $order_id;
                $consume_record_row['user_id']        = $store_user_id;
                $consume_record_row['user_nickname']  = $user_base['user_nickname'];
                $consume_record_row['store_id']       = $store_id;

                $consume_record_row['chain_id']       = 0;
                $consume_record_row['record_total']   = '-'.$order_third['plantform_store_total_price'];
                $consume_record_row['record_money']   = '-'.$order_third['plantform_store_total_price'];
                $consume_record_row['record_date']    = date('Y-m-d', $time);
                $consume_record_row['record_year']    = date('Y', $time);
                $consume_record_row['record_month']   = date('n', $time);
                $consume_record_row['record_day']     = date('j', $time);
                if($difference_profit < 0){
                    $f = '-';
                }else{
                    $f = '+';
                }
                $consume_record_row['record_title']   = '店铺批发价扣款' . $f . abs($difference_profit);
                $consume_record_row['record_desc']    = '超时退款';
                $consume_record_row['record_time']    = date('Y-m-d H:i:s', $time);
                $consume_record_row['trade_type_id']  = StateCode::TRADE_TYPE_SALES;
                $consume_record_row['payment_met_id'] = PaymentModel::PAYMENT_MET_MONEY;

                $flag = $Consume_RecordModel->add($consume_record_row);
                check_rs($flag, $rs_row);

                $flag = is_ok($rs_row) ? true : false;
            }else{
                $flag = true;
            }


        }

        return $flag;
    }


    /**
     * 查询配送信息
     * @param string $order_id
     * @return array|mixed
     */
    public function JDorderTrack($order_id = ''){
        $data = array();
        //$order_third = $this->getOne($order_id);

        if($order_id){
            $Jingdong_ConfigModel           = Jingdong_ConfigModel::getInstance();
            $header                         = JD::$REQUEST_HEADER;
            $url                            = JD::OrderUrl('/orderTrack');
            $param                          = array();
            $param['token']                 = $Jingdong_ConfigModel->getAccessToken();
            $param['jdOrderId']             = $order_id;
            $param['waybillCode'] = 1;
            $text                           = JD::curlMethodResponse($url, $param, $header, true);
            $responseData                   = json_decode($text, true);

            if($responseData['success']){
                $data = $responseData['result'];
            }


        }
        return $data;
    }


}
