<?php if (!defined('ROOT_PATH')) exit('No Permission');

//error_reporting(E_ALL);

 ini_set('display_errors', 0);
 error_reporting(E_ERROR | E_WARNING | E_PARSE);

/**
 * @author     Xinze <xinze@live.cn>
 */
class IndexCtl extends PayController
{
    public function __construct(&$ctl, $met, $typ)
    {
//        Zero_Log::log(json_encode($_REQUEST), '$_REQUEST', Zero_Log::INFO);

        parent::__construct($ctl, $met, $typ);

        //Zero_Perm::checkLogin();
    }

    public function index()
    {
        $this->setMet('consumeTradeIndex');
        $this->consumeTradeIndex();
    }

    /**
     * 获取可用的支付方式
     *
     * @access public
     */
    public function payType()
    {
        $data = Payment_TypeModel::getInstance()->getLists(array('payment_type_enable' => 1), array('payment_type_order' => 'ASC'));

        $this->render('pay', $data);
    }


    /**
     * 获取具体订单支付时候可用的支付渠道， 如果为直接支付，不可以多店铺下单
     *
     * @access public
     */
    public function payLists()
    {
        $clientsource = s("clientsource");
        $data['pay_info'] = array();

        $user_id      = Zero_Perm::getUserId();
        $resource_row = User_ResourceModel::getInstance()->getOne($user_id);

       // 是否开启分账  1 开启
      // $unipay_status = Base_ConfigModel::getConfig('unipay_status') ;

        $Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
       //$unipay_status = Base_ConfigModel::getConfig('unipay_status') ;
       // 默认没有开启分账信息
        $unipay_status = 0 ; 
       //获取分账的配置信息
        // 查询银联的分账账号信息
        $where = array();
        $where["code"] = "yinlian";
        $plamptAccount = $Separate_BaseModel -> findOne($where);
        if($plamptAccount){
            $unipay_status =  $plamptAccount["accounttype"] ;
        }



        //判断功能是否开启
        $data['pay_info']['user_money']         = 0;
        $data['pay_info']['user_recharge_card'] = 0;
        $data['pay_info']['user_credit']        = 0;
        $data['pay_info']['user_points']        = 0;

        // 是否开通白条 0 没有 1 可用
        $data['pay_info']['baitiao']        = 0 ;

        $order_ids                  = s('pay_sn', s('order_id'));
        $data['pay_info']['pay_sn'] = $order_ids;
       
    
        //值传递一个参数时$order_ids时以0为键的数组。
        if (is_array($order_ids))
        {
            $order_id_rows = $order_ids;
        }
        else
        {
            $order_id_rows = explode(',', $order_ids);
        }
        //读取订单信息


        $data['pay_info']['is_pay_passwd'] = 0;
        $user_pay_row                      = User_PayModel::getInstance()->getOne($user_id);

        if ($user_pay_row)
        {
            $data['pay_info']['is_pay_passwd'] = 1;
        }


        //支付信息
        $Consume_TradeModel = Consume_TradeModel::getInstance();


        $consume_trade_rows = $Consume_TradeModel->find(array('order_id' => $order_id_rows));
        $data['pay_info']['pay_amount']   = array_sum(array_column($consume_trade_rows, 'trade_payment_amount'));

        $data['pay_info']['payed_amount'] = array_sum(array_column($consume_trade_rows, 'trade_payment_money')) + array_sum(array_column($consume_trade_rows, 'trade_payment_recharge_card')) + array_sum(array_column($consume_trade_rows, 'trade_payment_points')) + array_sum(array_column($consume_trade_rows, 'trade_payment_credit')) + array_sum(array_column($consume_trade_rows, 'trade_payment_redpack'));;


        // 白条支付条件
        // 白条当前额度足够支付
        $Baitiao_UserresourceModel = new Baitiao_UserresourceModel();
        $where =[];
        $where["user_id"] =  $user_id  ;
        $where["status"] =  "2"  ;
        $baitiaoInfo = $Baitiao_UserresourceModel ->findOne($where);


        $btinfo = [];
        $btinfo["name"] = "白条支付";
        $btinfo["payment_channel_code"] = "baitiao";
        $btinfo["cashlimit"] =  $baitiaoInfo["cashlimit"];
        $btinfo["usedlimit"] =  $baitiaoInfo["usedlimit"];
        $btinfo["avaiablelimit"] =   $baitiaoInfo["cashlimit"] -  $baitiaoInfo["usedlimit"] ;
        $btinfo["period"] =  $baitiaoInfo["period"];
        $btinfo["rates"] =  $baitiaoInfo["rates"];
        $canuselimit =  $baitiaoInfo["canuselimit"];

        $priodlist = Baitiao_ConfigModel::getPriodList();
        if($priodlist){
        }else{
            $priodlist = [] ;
        }
        $cyclelist = [] ;
        foreach($priodlist as $k=>$v){
            $item = [] ;
            $item["time"] = $v ;
            $rates = $btinfo["rates"]/100 ;
            $item["interest"] = $rates * $data['pay_info']['pay_amount'] * $v ; // 利息
            $item["interest"] = sprintf("%.2f",$item["interest"]) ;
            $item["rates"] = $btinfo["rates"] ; // 利率
            if($btinfo["period"] >=$v){
                $item["can"] = 1 ;
            }else{
                $item["can"] = 0 ;
            }

            $item["title"] = $v."天";
            $item["subtitle"] = "利息". $item["interest"] ."元";

            if($k ==0){
                // 是否被选中
                $item["selected"] = 1;
            }else{
                $item["selected"] = 0;
            }




            $cyclelist[] = $item ;
        }
        $btinfo["cyclelist"] =  $cyclelist;


       if($baitiaoInfo &&  $baitiaoInfo["canuselimit"] <= $data['pay_info']['pay_amount'] &&  $btinfo["avaiablelimit"] >= $data['pay_info']['pay_amount']){
           // 启用
           $data['pay_info']['baitiao']        = 1 ;
           $data['pay_info']['btinfo']        = $btinfo ;


       }else{
           // 不启用
           $data['pay_info']['baitiao']        = 0 ;
           $data['pay_info']['btinfo']        = [] ;
       }





        $Payment_ChannelModel = Payment_ChannelModel::getInstance();

        $where_row = array();

        if (i('payment_type_id'))
        {
            //获取余额支付和其他渠道的支付方式
            $where_row['payment_type_id'] = array(
                i('payment_type_id'),
                0
            );
        }

        $where_row['payment_channel_enable'] = 1;
        $where_row['payment_type_id']        = StateCode::PAYMENT_TYPE_ONLINE;



        //判断是门店 店铺 平台
        if (Base_ConfigModel::getTradeModePlantform())
        {
            $where_row['store_id']        = 0;
            $where_row['chain_id']        = 0;
        }
        else
        {
            //判断店铺或者门店ID
            $store_id_row = array_column_unique($consume_trade_rows, 'store_id');
            $chain_id_row = array_column_unique($consume_trade_rows, 'chain_id');

            if (count($store_id_row) == 1)
            {
                //固定死， 是门店收银还是店铺收银。， 统一店铺收银
                if (true)
                {
                    $where_row['store_id']        = current($store_id_row);
                    $where_row['chain_id']        = 0;
                }
                else
                {
                    if (count($chain_id_row) === 0)
                    {
                        throw new Exception(__('订单信息有误，门店信息不存在！'));
                        $where_row['store_id']        = current($store_id_row);
                        $where_row['chain_id']        = 0;
                    }
                    elseif (count($chain_id_row) === 1)
                    {
                        $where_row['store_id']        = 0;
                        $where_row['chain_id']        = current($chain_id_row);
                    }
                    else
                    {
                        throw new Exception(__('多门店订单不可以一次支付，请分开支付！'));
                    }
                }
            }
            else
            {
                throw new Exception(__('多店铺订单不可以一次支付，请分开支付！'));
            }
        }

        //根据全局的支付类型选择对应的支付方式 1:系统默认 2：通联 3：银联
        $payType = Zero_Registry::get('pay_type');
        if($payType == 2){
            // 通联的
            $where_row['payment_channel_type'] = $payType;
        }else{
            // 系统默认的
            $where_row["payment_channel_code:IN"] = array("1");
            if($clientsource =="pc"){
                // pc端显示的支付方式
//                $where_row["payment_channel_code:IN"] = array("unipay","","alipay","money","wx_native","offmoney");
                $where_row["payment_channel_code:IN"] = array("unipay","","alipay","money","wx_native","recharge_card");
            }elseif($clientsource =="h5"){
                $where_row["payment_channel_code:IN"] = array("alipay","money","wx_native","unipayh5","unipayh5alipay","offmoney","recharge_card");
            }elseif($clientsource =="wx"){
                $where_row["payment_channel_code:IN"] = array("money","wx_native","unipaycommon","offmoney");
            }
            // 微信小程序的支付方式
            if($clientsource =="wxxcx"){
                $where_row["payment_channel_code:IN"] = array("unipaywxxcx","wx_native","money","offmoney");
            }

            if($clientsource =="app"){
                $where_row["payment_channel_code:IN"] = array("unipayapp","alipay","money","wx_native","offmoney","recharge_card");
            }

            if($unipay_status == "1" || $unipay_status == "2" || $unipay_status == "3" || $unipay_status == "4"){
                // 开启了分账的功能
                // 开启分账的情况下，pcpc上只显示银联支付的方式
                if($clientsource =="pc"){
                    $where_row["payment_channel_code:IN"] = array("unipay");
                }

                if($clientsource =="h5"){
                    $where_row["payment_channel_code:IN"] = array("unipayh5","unipayh5alipay");
                }

                if($clientsource =="wx"){
                    $where_row["payment_channel_code:IN"] = array("unipaycommon");
                }

                // 微信小程序的支付方式
                if($clientsource =="wxxcx"){
                    $where_row["payment_channel_code:IN"] = array("unipaywxxcx");
                }


                if($clientsource =="app"){
                    $where_row["payment_channel_code:IN"] = array("unipayapp");
                }

            }
        }

        
        $where_row["payment_channel_enable"] = "1";
        $orderby["payment_channel_order"] ="ASC" ;
        $data['pay_info']['payment_list'] = array_values($Payment_ChannelModel->find($where_row,$orderby));
        $extram_payment_list = array();



        foreach ($data['pay_info']['payment_list'] as $key=>$payment)
        {
            if ('money' == $payment['payment_channel_code'])
            {

                if ($payment['payment_channel_enable'])
                {
                    $data['pay_info']['user_money'] = $resource_row['user_money'];
                }


            }

            if ('recharge_card' == $payment['payment_channel_code'])
            {
                if ($payment['payment_channel_enable'])
                {
                    $data['pay_info']['user_recharge_card'] = $resource_row['user_recharge_card'];

                    //充值订单，剔除充值卡支付
                    if(count($consume_trade_rows) == 1)
                    {
                        $consume_trade_row = current($consume_trade_rows);
                        if($consume_trade_row['trade_type_id'] == StateCode::TRADE_TYPE_DEPOSIT)
                        {
                           // unset($data['pay_info']['payment_list'][$key]);
                        }
                    }
                }
            }


            if ('credit' == $payment['payment_channel_code'])
            {
                if ($payment['payment_channel_enable'])
                {
                    $data['pay_info']['user_credit'] = $resource_row['user_credit'];
                }
            }

            if ('points' == $payment['payment_channel_code'])
            {
                if ($payment['payment_channel_enable'])
                {
                    $data['pay_info']['user_points'] = $resource_row['user_points'];
                    $data['pay_info']['user_points_money'] = $resource_row['user_points'] * Base_ConfigModel::getConfig('points_vaue_rate', 100);
                }
            }

            
            // 如果是app支付的方式
            if('unipayapp' == $payment['payment_channel_code']){
             
              $item = array();
              $item["payment_channel_code"] = "unipayappwx" ;
              $item["payment_channel_name"] = "银联-app支付-微信" ;
              $extram_payment_list[] = $item ;

              $item = array();
              $item["payment_channel_code"] = "unipayappaliy" ;
              $item["payment_channel_name"] = "银联-app支付-支付宝" ;
              $extram_payment_list[] = $item ;

            }




        }


        $data['pay_info']['user_recharge_card'] = $resource_row['user_recharge_card'];

        $data['pay_info']['payment_list'] = array_values($data['pay_info']['payment_list']);
        if($extram_payment_list){
            $data['pay_info']['payment_list'] = array_merge($data['pay_info']['payment_list'],$extram_payment_list);
        }



        

        $this->render('pay', $data);
    }

    public function payInfo(){
        $userId = Zero_Perm::getUserId();
        $payType = Zero_Registry::get('pay_type');//1：迅友支付 2：通联支付 3：银联支付

    }

    // 银联支付接口信息
    public function  unipay(){
       
     //  $pay_sn = s('pay_sn'); // 支付单号
       $payment_channel_code = s('payment_channel_code');  // 支付方式
       $pay_sn = s('pay_sn', s('order_id'));
       // 是否开启分账  1 开启
       
        $Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
       //$unipay_status = Base_ConfigModel::getConfig('unipay_status') ;
       // 默认没有开启分账信息
        $unipay_status = 0 ; 
       //获取分账的配置信息
        // 查询银联的分账账号信息
        $where = array();
        $where["code"] = "yinlian";
        $plamptAccount = $Separate_BaseModel -> findOne($where);
        if($plamptAccount){
            $unipay_status =  $plamptAccount["accounttype"] ;
        }


        
      if($pay_sn){
       
      }else{
        $msg    = __('支付单号不能为空');
        $status = 250;
        $data = array();
        return $this->render('pay', $data, $msg, $status);
      }

      if($payment_channel_code){
       
      }else{
        $msg    = __('支付方式不能为空');
        $status = 250;
        $data = array();
        return $this->render('pay', $data, $msg, $status);
      }


        $user_id = Zero_Perm::getUserId();

      if($user_id >0){
       
      }else{
        $msg    = __('请先登录');
        $status = 250;
        $data = array();
        return $this->render('pay', $data, $msg, $status);
      }

        //相应支付额度。
        //todo 在线支付前修正最终数据。
        if(is_array($pay_sn)){
            $order_id_row       = $pay_sn ;
        }else{
            $order_id_row       = explode(',', $pay_sn);
        }
        
        $Consume_TradeModel = new Consume_TradeModel();
        $trade_rows         = $Consume_TradeModel->find(array('order_id' => $order_id_row));

        //基于安全考虑，检测支付模式及数据
        //判断是门店 店铺 平台
        if (Base_ConfigModel::getTradeModePlantform())
        {
            $payment_store_id        = 0;
            $payment_chain_id        = 0;
        }
        else
        {
            //不可以联合支付。
            if (count($order_id_row) > 1)
            {
              //  throw new Exception(__('多订单不可以一次支付，请分开支付！'));
            }

            //获取店铺数据检测
            $trade_row_tmp = current($trade_rows);

            $payment_store_id        = $trade_row_tmp['store_id'];
            $payment_chain_id        = 0;
        }

        //待支付额度
        $trade_payment_amount = array_sum(array_column($trade_rows, 'trade_payment_amount'));


        if ($trade_payment_amount > 0)
        {


        }
        else
        {
            $msg    = __('待支付金额有误');
            $status = 250;
            $data = array();
            return $this->render('pay', $data, $msg, $status);    
        }
       
            
            $trade_row['trade_is_paid'] = in_array(StateCode::ORDER_PAID_STATE_YES, array_column_unique($trade_rows, 'trade_is_paid')) ? StateCode::ORDER_PAID_STATE_YES : StateCode::ORDER_PAID_STATE_NO;

            $trade_order_id_row = array_column_unique($trade_rows, 'order_id');

            //生成联合支付
            $consume_trade_combine_row = array();
            $consume_trade_combine_row['order_ids'] = $trade_order_id_row;
            $Consume_TradeCombineModel = Consume_TradeCombineModel::getInstance();
            $trade_row['order_id']    = $Consume_TradeCombineModel->addTradeCombine($consume_trade_combine_row, true);
            if (!$trade_row['order_id'])
            {
                throw new Exception(__('联合支付订单好有误！'));
            }


            $trade_row['trade_title'] = implode(',', array_column_unique($trade_rows, 'trade_title'));
            //付款金额
            $trade_row['trade_payment_amount'] = array_sum(array_column($trade_rows, 'trade_payment_amount'));
            $trade_row['quantity'] = 1;
            $trade_row['jump_url'] = ''; //构造不同的地址，WAP和PC，不同终端可能不一致

            if(in_array(StateCode::ORDER_STATE_CANCEL, array_column($trade_rows, 'order_state_id'))){
                 
                $msg    = __('订单已取消');
                $status = 250;
                $data = array();
                return $this->render('pay', $data, $msg, $status); 
            }

            // 判断一下是不是待支付的单子，是就接着执行
            
            if(in_array(StateCode::ORDER_PAID_STATE_YES, array_column($trade_rows, 'trade_is_paid'))){
                 
                $msg    = __('已经付款');
                $status = 250;
                $data = array();
                return $this->render('pay', $data, $msg, $status);
            }
            

            if($payment_channel_code == "unipay"){
                // 二维码支付功能
                    $codeurl = ""; // 支付二维码地址信息
                    foreach($trade_rows as $k=>$v){
                         $codeurl = $v["yinlianpaycodeurl"] ;
                    }
                    if($codeurl  != ""){
                       
                    }
            }
            

            
            // 银联的支付类型
            $trade_row["unipaytype"] =  $payment_channel_code ;
            $trade_row["unipay_status"] = $unipay_status ; // 是否开启分账 1 是
           

                    $Payment = PaymentModel::create($payment_channel_code, $payment_store_id, $payment_chain_id);

                    $trade_row['trade_title'] = str_replace(array(' ', '+', '%40'), array('', '', ''), $trade_row['trade_title']);
                    $trade_row['trade_desc'] = str_replace(array(' ', '+', '%40'), array('', '', ''), @$trade_row['trade_desc']);


                   // $trade_row['trade_title'] = __('银联支付');
                   // $trade_row['trade_desc'] = __('银联支付');

                    

                    // 组织数据信息
                    $Order_BaseModel = new Order_BaseModel();
                    $Order_DataModel = new Order_DataModel();
                    $orderInfo =  Order_InfoModel::getInstance() ;
                    $Payment_StoreChannelModel = new Payment_StoreChannelModel();
                    $Separate_AccountModel = new Separate_AccountModel();

                    $plat_commission_fee = 0 ;// 平台佣金
                    $storeAccount = array();

                  
                    if($unipay_status == "1"){
                            // 开启了分账，需要分账的账号信息
                            $where = array();
                            $where["order_id"] =  array_column_unique($trade_rows, 'order_id');
                            $orderBaseList = $Order_BaseModel -> find($where);

                            $where = array();
                            $where["order_id"] =  array_column_unique($trade_rows, 'order_id');
                            $orderDataList = $Order_DataModel -> find($where);

                            $where = array();
                            $where["order_id"] =  array_column_unique($trade_rows, 'order_id');
                            $orderInfoList = $orderInfo -> find($where);

                            foreach($orderBaseList as $k=>$v){
                                
                                $store_id = $v["store_id"] ;
                                $order_id = $v["order_id"] ;
                                
                                // 商家的商户号只写一个
                                /******
                                $param = array();
                                $param["payment_channel_code"] =  "unipay" ;
                                $param["store_id"] =  $store_id ;
                                $store_payChanner = $Payment_StoreChannelModel -> getConfig($param) ;
                                *****/
                                $where = array();
                                $where["store_id"] =  $store_id ;
                                $store_payChanner = $Separate_AccountModel -> findOne($where) ;



                                if($store_payChanner){

                                }else{
                                   
                                $msg    = "系统繁忙，请稍后重试";
                                $status = 250;
                                $data = array();
                                return $this->render('pay', $data, $msg, $status);
                                }

                                $order_payment_amount = $v["order_payment_amount"] ;
                                $order_commission_fee =  $orderDataList[$order_id]["order_commission_fee"] ;

                                $storeAccountItem = array();


                                // 查询供货商的账号信息
                                $where = array();
                                $where["order_source_id"] =  $order_id ;
                                $GongorderInfoList = $orderInfo -> find($where);
                                // 供货商的商户号信息
                                $gongList = array();
                                $gongprice =0 ;// 供货商总金额
                                foreach($GongorderInfoList as $gk=>$gv){
                                    $store_id = $gv["store_id"] ;
                                    $gongOrder_id = $gv["order_id"] ;


                                    $where = array();
                                    $where["store_id"] =  $store_id ;
                                    $where["status"] =  "1" ;
                                    $gong_store_payChanner = $Separate_AccountModel -> findOne($where) ;
                                    if($gong_store_payChanner && $gong_store_payChanner["mid"]){

                                    }else{
                                        $msg    = "商户未开通支付，请稍后重试";
                                        $status = 250;
                                        $data = array();
                                        return $this->render('pay', $data, $msg, $status);
                                    }

                                    $where = array();
                                    $where["order_id"] = $gongOrder_id ;
                                    $gong_orderbase = $Order_BaseModel -> findOne($where);

                                    $gitem = array();
                                    $gitem["mid"] = $gong_store_payChanner["mid"] ; // 供货商的商户号
                                    $gitem["store_amount"] = $gong_orderbase["order_payment_amount"] ; // 供货商的金额
                                    $gongList[] = $gitem ;
                                    $gongprice += $gitem["store_amount"] ;
                                }

                                $storeAccountItem["mid"] =   $store_payChanner["mid"] ; // 商户号 
                                $storeAccountItem["store_amount"] =    $order_payment_amount - $gongprice - $order_commission_fee ; 
                                // 订单的金额 - 供货商的金额 - 平台佣金
                                $storeAccountItem["plat_amount"] =    $order_commission_fee  ; // 平台佣金 
                                $storeAccountItem["gongList"] =    $gongList  ; // 供货商的信息


                                // 实际支付金额，减去佣金金额
                                $storeAccount[] = $storeAccountItem ;
                                $plat_commission_fee  += $order_commission_fee ;
                            }
                        
                        $trade_row['plat_commission_fee'] = $plat_commission_fee ; 
                        $trade_row['storeAccount'] = $storeAccount ; 

                    }

                    
                    

                    if($unipay_status == "2"){
                       // 开启了分账的模式
                        
                        $storeAccount  = array();
                        $plat_commission_fee  = 0 ;

                        $where = array();
                        $where["order_id"] =  array_column_unique($trade_rows, 'order_id');
                        $orderBaseList = $Order_BaseModel -> find($where);


                        $where = array();
                        $where["order_id"] =  array_column_unique($trade_rows, 'order_id');
                        $orderInfoList = $orderInfo -> find($where);


                        foreach($orderInfoList as $k=>$v){
                                
                                $store_id = $v["store_id"] ;
                                $order_id = $v["order_id"] ;

                                $where = array();
                                $where["order_id"] = $order_id ;
                                $orderbase = $Order_BaseModel -> findOne($where);

                                // 查询平台的钱信息
                                $where = array();
                                $where["order_id"] = $order_id ;
                                $orderDataInfo = $Order_DataModel -> findOne($where);
                        

                                $where = array();
                                $where["store_id"] =  $store_id ;
                                $where["status"] =  "1" ;
                                $store_payChanner = $Separate_AccountModel -> findOne($where) ;
                                if($store_payChanner && $store_payChanner["mid"]){

                                }else{
                                   
                                $msg    = "商户未开通支付，请稍后重试";
                                $status = 250;
                                $data = array();
                                return $this->render('pay', $data, $msg, $status);
                                }
                                
                                // 平台佣金
                                $order_commission_fee =  $orderDataInfo["order_commission_fee"] ;
                                // 订单金额
                                $order_payment_amount =  $orderbase["order_payment_amount"] ;
                                $storeAccountItem = array();
                                

                                // 查询供货商的账号信息
                                
                                $where = array();
                                $where["order_source_id"] =  $order_id ;
                                $GongorderInfoList = $orderInfo -> find($where);
                                
                                // 供货商的商户号信息
                                $gongList = array();
                                $gongprice =0 ;// 供货商总金额
                                foreach($GongorderInfoList as $gk=>$gv){
                                    $store_id = $gv["store_id"] ;
                                    $gongOrder_id = $gv["order_id"] ;
                                     


                                    $where = array();
                                    $where["store_id"] =  $store_id ;
                                    $where["status"] =  "1" ;
                                    $gong_store_payChanner = $Separate_AccountModel -> findOne($where) ;
                                    if($gong_store_payChanner && $gong_store_payChanner["mid"]){

                                    }else{
                                        $msg    = "系统繁忙，请稍后重试";
                                        $status = 250;
                                        $data = array();
                                        return $this->render('pay', $data, $msg, $status);
                                    }

                                    $where = array();
                                    $where["order_id"] = $gongOrder_id ;
                                    $gong_orderbase = $Order_BaseModel -> findOne($where);

                                    $gitem = array();
                                    $gitem["mid"] = $gong_store_payChanner["mid"] ; // 供货商的商户号
                                    $gitem["store_amount"] = $gong_orderbase["order_payment_amount"] ; // 供货商的金额
                                    $gongList[] = $gitem ;
                                    $gongprice += $gitem["store_amount"] ;
                                }

                                $storeAccountItem["mid"] =   $store_payChanner["mid"] ; // 商户号 
                                $storeAccountItem["store_amount"] =    $order_payment_amount - $gongprice - 0; 
                                // 订单的金额 - 供货商的金额 - 平台佣金
                                $storeAccountItem["plat_amount"] =    $order_commission_fee  ; // 平台佣金 
                                $storeAccountItem["gongList"] =    $gongList  ; // 供货商的信息

                               


                                // 实际支付金额，减去佣金金额
                                $storeAccount[] = $storeAccountItem ;
                        }

                        $trade_row['plat_commission_fee'] = 0 ; 
                        $trade_row['storeAccount'] = $storeAccount ; 

                    }
                   

                

                    
                    //return $this->render('pay', array(), 'aaa', 250);
                    $res = $Payment->pay($trade_row);

                    // 生成二维码成功
                    if($res["status"] != 200){
                       
                        $msg    = $res["msg"];
                        $status = 250;
                        $data = array();
                        return $this->render('pay', $data, $msg, $status);
                    }

                    
                    $responseInfo = $res["data"] ;

                 
              
                    $billNo = $res["data"]["billNo"] ; // 支付单号信息
                    $unpayinfo = $res["data"]["unpayinfo"] ; // 分账信息存存取起来
                    $unipaytype = $res["data"]["unipaytype"] ;  // 选择的银联支付方式

                    if($unipaytype && $billNo){

                    }else{
                        $msg    = "支付信息不全，请稍后重试";
                        $status = 250;
                        $data = array();
                        return $this->render('pay', $data, $msg, $status);
                    }
                  

                   
                    // 保存银联账单号
                   
                     foreach($trade_rows as $k=>$val){
                       
                        $trade_data = array();
                        $trade_data['billno'] = $billNo;
                        $trade_data['yinlianpaycodeurl'] = $codeurl;
                        $Consume_TradeModel->edit($val['consume_trade_id'], $trade_data); //where
                        $order_row = array();
                        $order_row["billno"]= $billNo;

                        $unpayinfo_item = array();
                        if(isset($unpayinfo[$val["order_id"]])){
                           $unpayinfo_item = $unpayinfo[$val["order_id"]] ;
                        }

                        $order_row["unpayinfo"]= $unpayinfo_item; // 银联的分账信息
                        $order_row["unipaytype"]= $unipaytype;
                        $order_row["unipay_status"]= $unipay_status;
                        $orderInfo->edit($val["order_id"] ,  $order_row);

                     }


                
                if($unipaytype == "unipay"){
                    
                    $billQRCode = $responseInfo["billQRCode"] ; // 支付链接的二维码

                    $url = Zero_Registry::get('base_url');
                    if ('http' == substr( $url, 0, 4 ))
                    {
                    }
                    else
                    {
                        $url = 'http:' . $url;
                    }

                    $codeurl = "";
                      // pc上的支付二维码信息
                    $codeurl = sprintf('%s/shop/api/qrcode.php?data=%s', Zero_Registry::get('base_url'), urlencode($billQRCode));
                     
                    $msg    = "生成支付二维码成功";
                    $status = 200;
                    $data = array();
                    $data["codeurl"] = $codeurl;
                    $data['aaa'] = $res['param'];
                    return $this->render('pay', $data, $msg, $status);
                }

                if($unipaytype == "unipayh5"){

                    $urlpay = $responseInfo["urlpay"] ;  // 支付跳转地址信息
                    // 银联的h5 支付信息
                    $msg    = "支付地址信息";
                    $status = 200;
                    $data = array();
                    $data["urlpay"] = $urlpay ;
                    return $this->render('pay', $data, $msg, $status);
                }

                 if($unipaytype == "unipayh5alipay"){
                    $urlpay = $responseInfo["urlpay"] ;  // 支付跳转地址信息
                    // 银联的h5 支付信息
                    $msg    = "支付地址信息";
                    $status = 200;
                    $data = array();
                    $data["urlpay"] = $urlpay ;
                    return $this->render('pay', $data, $msg, $status);
                }
                 if($unipaytype == "unipayh5wx"){
                    $urlpay = $responseInfo["urlpay"] ;  // 支付跳转地址信息
                    // 银联的h5 支付信息
                    $msg    = "支付地址信息";
                    $status = 200;
                    $data = array();
                    $data["urlpay"] = $urlpay ;
                    return $this->render('pay', $data, $msg, $status);
                }

                if($unipaytype == "unipaywxxcx"){
                   // $miniPayRequest = $res["data"]["miniPayRequest"] ;  // 小程序的支付信息

                    $msg    = "支付地址信息";
                    $status = 200;
                    $data = array();
                   // $data = $responseInfo ; // 接口响应的数据信息
                    
                    $miniPayRequest = $responseInfo["miniPayRequest"] ;
                    $data["appId"] = $miniPayRequest["appId"] ;
                    $data["nonceStr"] = $miniPayRequest["nonceStr"] ;
                    $data["package"] = $miniPayRequest["package"] ;
                    $data["paySign"] = $miniPayRequest["paySign"] ;
                    $data["signType"] = $miniPayRequest["signType"] ;
                    $timeStamp = $miniPayRequest["timeStamp"] ;
                    $data["timeStamp"] = "{$timeStamp}" ;

                   
                   $res = array();
                   $res["cmd_id"] = -100;
                   $res["code"] = 0;
                   $res["data"] = $data;
                   $res["msg"] = "微信小程序支付信息";
                   $res["status"] = 200 ;

                   echo json_encode($res);
                   die();
                    return $this->render('pay', $data, $msg, $status);
                }
                if($unipaytype == "unipayapp"){
                   
                    $msg    = "支付地址信息";
                    $status = 200;
                    $data = array();
                    $data = $responseInfo ; // 接口响应的数据信息
                    return $this->render('pay', $data, $msg, $status);
                }
                if($unipaytype == "unipayappaliy"){
                   
                    $msg    = "支付地址信息";
                    $status = 200;
                    $data = array();
                     $data = $responseInfo ; // 接口响应的数据信息
                    return $this->render('pay', $data, $msg, $status);
                }
                 if($unipaytype == "unipayappwx"){
                   
                    $msg    = "支付地址信息";
                    $status = 200;
                    $data = array();
                    $data = $responseInfo ; // 接口响应的数据信息
                    return $this->render('pay', $data, $msg, $status);
                }
                if($unipaytype == "unipaycommon"){
                    $urlpay = $responseInfo["urlpay"] ;  // 支付跳转地址信息
                    $msg    = "支付地址信息";
                    $status = 200;
                    $data = array();
                    $data["urlpay"] = $urlpay ;
                    return $this->render('pay', $data, $msg, $status);
                }


                

    }
    
    // 查询订单的状态
    public function  checkOrserStatus(){
      
      
    
       $pay_sn = s('pay_sn', s('order_id'));

      
      if($pay_sn){
       
      }else{
        $msg    = __('支付单号不能为空');
        $status = 250;
        $data = array();
        return $this->render('pay', $data, $msg, $status);
      }


      $user_id = Zero_Perm::getUserId();

      if($user_id >0){
      }else{
        $msg    = __('请先登录');
        $status = 250;
        $data = array();
        return $this->render('pay', $data, $msg, $status);
      }

        //相应支付额度。
        //todo 在线支付前修正最终数据。

        $order_id_row       = explode(',', $pay_sn);

     

        
                    // 保存银联账单号
            $orderInfo =  Order_InfoModel::getInstance() ;
            
            $where = array();
            $where["order_id"] =  $order_id_row  ;
            $orderList = $orderInfo -> find($where);

            if($orderList){

            }else{
                $msg    = __('订单信息不存在');
                $status = 250;
                $data = array();
                return $this->render('pay', $data, $msg, $status);
            }
            
            $flag = true ;
            foreach($orderList as $k=>$v){
               
               // $order_state_id = "" ;
               if($v["order_is_paid"] == StateCode::ORDER_PAID_STATE_YES){
                  $flag = $flag && true ;   // 已经付款
               }else{
                  $flag = $flag && false ;
               }

            }


            if($flag){
               
                $msg    = "订单支付成功";
                $status = 200;
                $data = array();
            
            }else{
               
                $msg    = "待付款";
                $status = 250;
                $data = array();
            }

            return $this->render('pay', $data, $msg, $status);

    }


    

    /**
     * 快捷充值
     *
     * @access public
     */
    public function rechargePage()
    {
        $id = i("id");
        $data = array();

        $pay_sn = s('pay_sn');
        if( $pay_sn ) {
            $res   = Consume_TradeModel::getInstance()->findOne(array('order_id'=>$pay_sn));

            $_REQUEST['recharge_amount'] = $res['order_payment_amount'];
        }
        $data["header-title"] = __("充值");
        $this->render('pay', $data);
    }

    /**
     * 充值
     *
     * @access public
     */
    public function rechargeManage()
    {
        $this->render('pay', array());
    }

    /**
     * 充值
     *
     * @access public
     */
    public function recharge()
    {
        $type_code = StateCode::getCode(StateCode::TRADE_TYPE_DEPOSIT);
        $order_id  = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-', $type_code, date('Ymd')));

        //或者通过API
        $consume_trade_row['order_id']                    = $order_id; // 商户订单id
        $consume_trade_row['buyer_id']                    = Zero_Perm::getUserId(); // 买家id
        $consume_trade_row['seller_id']                   = 0; // 卖家id
        $consume_trade_row['store_id']                    = 0; // 卖家id
        $consume_trade_row['order_state_id']              = StateCode::ORDER_STATE_WAIT_PAY; // 订单状态
        $consume_trade_row['trade_is_paid']               = StateCode::ORDER_PAID_STATE_NO; // 未支付
        $consume_trade_row['trade_type_id']               = StateCode::TRADE_TYPE_DEPOSIT; // 交易类型
        $consume_trade_row['payment_channel_id']          = 0; // 支付渠道
        $consume_trade_row['app_id']                      = 0; // app_id
        $consume_trade_row['server_id']                   = 0; // 服务器id
        $consume_trade_row['trade_mode_id']               = 1; // 交易类型:1-担保交易;  2-直接交易
        $consume_trade_row['order_payment_amount']        = f('pdr_amount'); // 总付款额度: trade_payment_amount + trade_payment_money + trade_payment_recharge_card + trade_payment_points
        $consume_trade_row['trade_payment_amount']        = f('pdr_amount'); // 实付金额:在线支付金额
        $consume_trade_row['trade_payment_money']         = 0; // 余额支付
        $consume_trade_row['trade_payment_recharge_card'] = 0; // 充值卡余额支付
        $consume_trade_row['trade_payment_points']        = 0; // 积分支付
        $consume_trade_row['trade_payment_credit']        = 0; // 信用支付
        $consume_trade_row['trade_payment_redpack']       = 0; // 红包支付
        $consume_trade_row['trade_discount']              = 0; // 折扣优惠
        $consume_trade_row['trade_amount']                = f('pdr_amount'); // 总额虚拟:trade_order_amount + trade_discount
        $consume_trade_row['trade_date']                  = date('Y-m-d'); // 年-月-日
        $consume_trade_row['trade_year']                  = date('Y'); // 年
        $consume_trade_row['trade_month']                 = date('n'); // 月
        $consume_trade_row['trade_day']                   = date('j'); // 日
        $consume_trade_row['trade_title']                 = '充值'; // 标题

        $Consume_TradeModel = Consume_TradeModel::getInstance();
        $flag               = $Consume_TradeModel->add($consume_trade_row);

        if ($flag)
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
        $this->render('pay', $data, $msg, $status);
    }

    /**
     * 充值套餐
     *
     * @access public
     */
    public function rechargeByLevel()
    {
        $type_code = StateCode::getCode(StateCode::TRADE_TYPE_DEPOSIT);
        $order_id  = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-', $type_code, date('Ymd')));

        $recharge_level_id = i('recharge_level_id');


        $recharge_level_row = Base_RechargeLevelModel::getInstance()->getOne($recharge_level_id);

        $pdr_amount = $recharge_level_row['recharge_level_value'];

        //或者通过API
        $consume_trade_row['order_id']                    = $order_id; // 商户订单id
        $consume_trade_row['buyer_id']                    = Zero_Perm::getUserId(); // 买家id
        $consume_trade_row['seller_id']                   = 0; // 卖家id
        $consume_trade_row['store_id']                    = 0; // 卖家id
        $consume_trade_row['order_state_id']              = StateCode::ORDER_STATE_WAIT_PAY; // 订单状态
        $consume_trade_row['trade_is_paid']               = StateCode::ORDER_PAID_STATE_NO; // 未支付
        $consume_trade_row['trade_type_id']               = StateCode::TRADE_TYPE_DEPOSIT; // 交易类型
        $consume_trade_row['payment_channel_id']          = 0; // 支付渠道
        $consume_trade_row['app_id']                      = 0; // app_id
        $consume_trade_row['server_id']                   = 0; // 服务器id
        $consume_trade_row['trade_mode_id']               = 1; // 交易类型:1-担保交易;  2-直接交易
        $consume_trade_row['order_payment_amount']        = $pdr_amount; // 总付款额度: trade_payment_amount + trade_payment_money + trade_payment_recharge_card + trade_payment_points
        $consume_trade_row['trade_payment_amount']        = $pdr_amount; // 实付金额:在线支付金额
        $consume_trade_row['trade_payment_money']         = 0; // 余额支付
        $consume_trade_row['trade_payment_recharge_card'] = 0; // 充值卡余额支付
        $consume_trade_row['trade_payment_points']        = 0; // 积分支付
        $consume_trade_row['trade_payment_credit']        = 0; // 信用支付
        $consume_trade_row['trade_payment_redpack']       = 0; // 红包支付
        $consume_trade_row['trade_discount']              = 0; // 折扣优惠
        $consume_trade_row['trade_amount']                = $pdr_amount; // 总额虚拟:trade_order_amount + trade_discount
        $consume_trade_row['trade_date']                  = date('Y-m-d'); // 年-月-日
        $consume_trade_row['trade_year']                  = date('Y'); // 年
        $consume_trade_row['trade_month']                 = date('n'); // 月
        $consume_trade_row['trade_day']                   = date('j'); // 日
        $consume_trade_row['trade_title']                 = '预购充值'; // 标题

        $Consume_TradeModel = Consume_TradeModel::getInstance();
        $flag               = $Consume_TradeModel->add($consume_trade_row);

        if ($flag)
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
        $this->render('pay', $data, $msg, $status);
    }

    public function listRechargeLevel()
    {
        $data = Base_RechargeLevelModel::getInstance()->getLists(array(), array('recharge_level_value'=>'ASC'));
        $this->render('pay', $data);
    }
    /**
     * 线下买单
     *
     * @access public
     */
    public function favorable()
    {
        $store_id = i('store_id');

        //获取卖家

        //获取买家信息 $base_row['store_id']
        $epl_row = Store_EmployeeModel::getInstance()->findOne(array('store_id'=>$store_id, 'employee_is_admin'=>1));

        if ($epl_row)
        {
            $seller_id = $epl_row['user_id'];
        }
        else
        {
            throw new Exception(__('商家用户不存在'));
        }

        $type_code = StateCode::getCode(StateCode::TRADE_TYPE_FAVORABLE);
        $order_id  = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-', $type_code, date('Ymd')));

        $pdr_amount = f('pdr_amount');
        $order_commission_fee = $pdr_amount * 0.15; //商品平台佣金。

        //或者通过API
        $consume_trade_row['order_id']                    = $order_id; // 商户订单id
        $consume_trade_row['buyer_id']                    = Zero_Perm::getUserId(); // 买家id
        $consume_trade_row['seller_id']                   = $seller_id; // 卖家id
        $consume_trade_row['store_id']                    = $store_id; // 卖家id
        $consume_trade_row['order_state_id']              = StateCode::ORDER_STATE_WAIT_PAY; // 订单状态
        $consume_trade_row['trade_is_paid']               = StateCode::ORDER_PAID_STATE_NO; // 未支付
        $consume_trade_row['trade_type_id']               = StateCode::TRADE_TYPE_FAVORABLE; // 交易类型
        $consume_trade_row['payment_channel_id']          = 0; // 支付渠道
        $consume_trade_row['app_id']                      = 0; // app_id
        $consume_trade_row['server_id']                   = 0; // 服务器id
        $consume_trade_row['trade_mode_id']               = 1; // 交易类型:1-担保交易;  2-直接交易
        $consume_trade_row['order_payment_amount']        = $pdr_amount; // 总付款额度: trade_payment_amount + trade_payment_money + trade_payment_recharge_card + trade_payment_points
        $consume_trade_row['trade_payment_amount']        = $pdr_amount; // 实付金额:在线支付金额
        $consume_trade_row['order_commission_fee']        = $order_commission_fee; //
        $consume_trade_row['trade_payment_money']         = 0; // 余额支付
        $consume_trade_row['trade_payment_recharge_card'] = 0; // 充值卡余额支付
        $consume_trade_row['trade_payment_points']        = 0; // 积分支付
        $consume_trade_row['trade_payment_credit']        = 0; // 信用支付
        $consume_trade_row['trade_payment_redpack']       = 0; // 红包支付
        $consume_trade_row['trade_discount']              = 0; // 折扣优惠
        $consume_trade_row['trade_amount']                = $pdr_amount; // 总额虚拟:trade_order_amount + trade_discount
        $consume_trade_row['trade_date']                  = date('Y-m-d'); // 年-月-日
        $consume_trade_row['trade_year']                  = date('Y'); // 年
        $consume_trade_row['trade_month']                 = date('n'); // 月
        $consume_trade_row['trade_day']                   = date('j'); // 日
        $consume_trade_row['trade_title']                 = __('线下付款'); // 标题

        $Consume_TradeModel = Consume_TradeModel::getInstance();
        $flag               = $Consume_TradeModel->add($consume_trade_row);

        if ($flag)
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
        $this->render('pay', $data, $msg, $status);
    }


    /**
     * 线下买单
     *
     * @access public
     */
    public function other()
    {
        $store_id = i('store_id');

        //获取卖家

        //获取买家信息 $base_row['store_id']
        $epl_row = Store_EmployeeModel::getInstance()->findOne(array('store_id'=>$store_id, 'employee_is_admin'=>1));

        if ($epl_row)
        {
            $seller_id = $epl_row['user_id'];
        }
        else
        {
            throw new Exception(__('商家用户不存在'));
        }

        $type_code = StateCode::getCode(StateCode::TRADE_TYPE_FAVORABLE);
        $order_id  = Number_SeqModel::getInstance()->createNextSeq(sprintf('%s-%s-', $type_code, date('Ymd')));

        //或者通过API
        $consume_trade_row['order_id']                    = $order_id; // 商户订单id
        $consume_trade_row['buyer_id']                    = Zero_Perm::getUserId(); // 买家id
        $consume_trade_row['seller_id']                   = $seller_id; // 卖家id
        $consume_trade_row['store_id']                    = $store_id; // 卖家id
        $consume_trade_row['order_state_id']              = StateCode::ORDER_STATE_WAIT_PAY; // 订单状态
        $consume_trade_row['trade_is_paid']               = StateCode::ORDER_PAID_STATE_NO; // 未支付
        $consume_trade_row['trade_type_id']               = StateCode::TRADE_TYPE_FAVORABLE; // 交易类型
        $consume_trade_row['payment_channel_id']          = 0; // 支付渠道
        $consume_trade_row['app_id']                      = 0; // app_id
        $consume_trade_row['server_id']                   = 0; // 服务器id
        $consume_trade_row['trade_mode_id']               = 1; // 交易类型:1-担保交易;  2-直接交易
        $consume_trade_row['order_payment_amount']        = f('pdr_amount'); // 总付款额度: trade_payment_amount + trade_payment_money + trade_payment_recharge_card + trade_payment_points
        $consume_trade_row['trade_payment_amount']        = f('pdr_amount'); // 实付金额:在线支付金额
        $consume_trade_row['trade_payment_money']         = 0; // 余额支付
        $consume_trade_row['trade_payment_recharge_card'] = 0; // 充值卡余额支付
        $consume_trade_row['trade_payment_points']        = 0; // 积分支付
        $consume_trade_row['trade_payment_credit']        = 0; // 信用支付
        $consume_trade_row['trade_payment_redpack']       = 0; // 红包支付
        $consume_trade_row['trade_discount']              = 0; // 折扣优惠
        $consume_trade_row['trade_amount']                = f('pdr_amount'); // 总额虚拟:trade_order_amount + trade_discount
        $consume_trade_row['trade_date']                  = date('Y-m-d'); // 年-月-日
        $consume_trade_row['trade_year']                  = date('Y'); // 年
        $consume_trade_row['trade_month']                 = date('n'); // 月
        $consume_trade_row['trade_day']                   = date('j'); // 日
        $consume_trade_row['trade_title']                 = __('线下付款'); // 标题

        $Consume_TradeModel = Consume_TradeModel::getInstance();
        $flag               = $Consume_TradeModel->add($consume_trade_row);

        if ($flag)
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
        $this->render('pay', $data, $msg, $status);
    }


    /**
     * 确认支付页面
     */
    public function confirmPay()
    {
        $data = array();
        $this->render('pay', $data);
    }


    /**
     * 检测支付密码接口
     */
    public function checkPayPasswd()
    {
        $password = s('password');
        $user_id  = Zero_Perm::getUserId();

        $msg = '';

        $flag = User_PayModel::getInstance()->checkPayPasswd($user_id, $password, $msg);

        if ($flag)
        {
            $msg    = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg    = $msg;
            $status = 250;
        }

        $this->render('pay', array(), $msg, $status);
    }

    /**
     * 获取支付密码
     * @param boolean $render 是否RESTFUL API风格进行返回
     * @access public
     * @return render|array
     */
    public function getPayPasswd($render = true)
    {
        $user_id = Zero_Perm::getUserId();

        $user_pay_row = User_PayModel::getInstance()->getOne($user_id);

        if (!$render)
        {
            if ($user_pay_row)
            {
                return array('isSet' => 1);
            }
            return array('isSet' => 0);
        }

        if ($user_pay_row)
        {
            $msg    = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg    = __('未设置支付密码');
            $status = 250;
        }

        $this->render('pay', array(), $msg, $status);
    }


    /**
     * 重置密码接口
     */
    public function resetPayPassword()
    {
        $password = s('password');
        $user_id  = Zero_Perm::getUserId();

        $user_pay_row = User_PayModel::getInstance()->getOne($user_id);

        if (@$user_pay_row['user_pay_salt'])
        {
            $user_salt = $user_pay_row['user_pay_salt'];
        }
        else
        {
            $user_salt = uniqid(rand());
        }

        $salt_password = md5($user_salt . md5($password));

        $data['user_pay_salt']   = $user_salt;
        $data['user_pay_passwd'] = $salt_password;
        $data['user_id']         = $user_id;

        $flag = User_PayModel::getInstance()->save($data);

        if ($flag !== false)
        {
            $msg    = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg    = __('修改支付密码错误');
            $status = 250;
        }

        $this->render('pay', array(), $msg, $status);
    }

    /**
     * 根据旧密码修改支付密码
     */
    public function changePayPassword()
    {
        $old_password = s('old_pay_password');
        $password = s('new_pay_password');

        $user_id  = Zero_Perm::getUserId();

        $user_pay_row = User_PayModel::getInstance()->getOne($user_id);


        if (@$user_pay_row['user_pay_salt'])
        {
            $user_salt = $user_pay_row['user_pay_salt'];
            //判断旧密码是否正确

            $salt_password = md5($user_salt . md5($old_password));

            if ($salt_password != $user_pay_row['user_pay_passwd'])
            {
                throw  new Exception(__('原支付密码不正确！'));
            }
        }
        else
        {
            $user_salt = uniqid(rand());
        }

        $salt_password = md5($user_salt . md5($password));

        $data['user_pay_salt']   = $user_salt;
        $data['user_pay_passwd'] = $salt_password;
        $data['user_id']         = $user_id;

        $flag = User_PayModel::getInstance()->save($data);

        if ($flag !== false)
        {
            $msg    = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg    = __('修改支付密码错误');
            $status = 250;
        }

        $this->render('pay', array(), $msg, $status);
    }

    public function managePayPassword()
    {
        $data = $this->getPayPasswd(false);
        $this->render('user', $data);
    }

    /**
     * 支付操作
     *
     * @access public
     */
    public function pay()
    {
        $user_id = Zero_Perm::getUserId();
        
          // 是否开启分账  1 开启
      // $unipay_status = Base_ConfigModel::getConfig('unipay_status') ;

       $Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
       //$unipay_status = Base_ConfigModel::getConfig('unipay_status') ;
       // 默认没有开启分账信息
        $unipay_status = 0 ; 
       //获取分账的配置信息
        // 查询银联的分账账号信息
        $where = array();
        $where["code"] = "yinlian";
        $plamptAccount = $Separate_BaseModel -> findOne($where);
        if($plamptAccount){
            $unipay_status =  $plamptAccount["accounttype"] ;
        }



        //相应支付额度。
        //todo 在线支付前修正最终数据。
        $trade_payment_money         = f('pm_money');   //选中余额支付方式
        $trade_payment_recharge_card = f('pm_recharge_card'); //选中充值卡支付方式

        $trade_payment_points  = f('pm_points');
        $trade_payment_credit  = f('pm_credit');
        $trade_payment_redpack = f('pm_redpack');


        $order_id_str = s('pay_sn', s('order_id'));
        $order_id_row       = explode(',', $order_id_str);

        $payment_channel_code = s('payment_channel_code');

        //todo $payment_channel_code 是否启用
        if (!$payment_channel_code)
        {
            $payment_channel_id   = i('payment_channel_id');

            if ($payment_channel_row  = Payment_ChannelModel::getInstance()->getOne($payment_channel_id))
            {
                $payment_channel_code = $payment_channel_row['payment_channel_code'];
            }
        }


        $Consume_TradeModel = new Consume_TradeModel();
        $trade_rows         = $Consume_TradeModel->find(array('order_id' => $order_id_row));
       
        $order_rows = Order_BaseModel::getInstance()->get($order_id_row);
        foreach ($order_rows as $order_row){
            if($order_row['order_state_id'] != StateCode::ORDER_STATE_WAIT_PAY){
                $registry = Zero_Registry::getInstance();
                if (Zero_Utils_Device::isMobile())
                {
                    $jump_url = sprintf('%s/#/pages/order/orderDetail?type=back&order_id=%s', $registry['wap_url'], $order_row['order_id']);
                }
                else
                {
                    $jump_url = urlh($registry['index_page'],'User_Order', 'detail', '', '', array('order_id'=>$order_row['order_id']));
                    $jump_url =  str_replace("account.php","index.php", $jump_url);
                }
               
                if(s("typ") == "json"){
                    $data = array();
                    $msg = "处理完成";
                    $status = 200 ;
                    $this->render('default', $data, $msg, $status);
                    return true ;
               }else{
                 die("<script>location.href='{$jump_url}'; </script>");
               }


            }
        }

        //基于安全考虑，检测支付模式及数据
        //判断是门店 店铺 平台
        if (Base_ConfigModel::getTradeModePlantform())
        {
            $payment_store_id        = 0;
            $payment_chain_id        = 0;
        }
        else
        {
            //不可以联合支付。
            if (count($order_id_row) > 1)
            {
                //throw new Exception(__('多订单不可以一次支付，请分开支付！'));
            }

            //获取店铺数据检测
            $trade_row_tmp = current($trade_rows);

            //固定死， 是门店收银还是店铺收银。， 统一店铺收银
            if (true)
            {
                $payment_store_id        = $trade_row_tmp['store_id'];
                $payment_chain_id        = 0;
            }
            else
            {
                $payment_store_id        = 0;
                $payment_chain_id        = $trade_row_tmp['chain_id'];;
            }
        }

        //待支付额度
        $trade_payment_amount = array_sum(array_column($trade_rows, 'trade_payment_amount'));

        if ($trade_payment_amount > 0)
        {
            if ($trade_payment_money || $trade_payment_recharge_card || $trade_payment_points || $trade_payment_credit || $trade_payment_redpack)
            {
                //计算支付额度， 顺序按照  $trade_payment_recharge_card  < $trade_payment_money <   $trade_payment_redpack  < trade_payment_points < $trade_payment_credit
            
                //判断支付密码
                $password = s('password');

                // 修复金钱漏洞

                $msg  = '';
                 if($payment_channel_code!='alipay' && $payment_channel_code!='wx_native'  )
                {
                   $flag = User_PayModel::getInstance()->checkPayPasswd($user_id, $password, $msg);
                }
                if ($flag)
                {
                    //开启事务
                    $Consume_TradeModel->sql->startTransactionDb();

                    //余额支付或者充值卡支付

                    // 余额支付
//                    $_POST["paymentchannelcode"] = "money";
                    $_POST["paymentchannelcode"] =  $payment_channel_code;

                    $flag = $Consume_TradeModel->processOfflinePay($trade_rows, $trade_payment_money, $trade_payment_recharge_card, $trade_payment_points, $trade_payment_credit, $trade_payment_redpack);

                    //重新加载数据
                    if ($flag && $Consume_TradeModel->sql->commitDb())
                    {
                        $trade_rows = $Consume_TradeModel->find(array('order_id' => $order_id_row));
                    }
                    else
                    {
                        //错误，则在线支付
                        $Consume_TradeModel->sql->rollBackDb();
                    }
                }
                else
                {
                    throw new Exception(__('支付密码错误！'));
                }




                if(s("typ") == "json"){
                        if($flag){
                            $bag = i('bag');
                              //购买礼包升级
                            if($bag==1){
                                User_InfoModel::getInstance()->distribution_level($user_id,1);     
                            }
                            if($bag==2){
                                User_InfoModel::getInstance()->distribution_level($user_id,2);
                            }
                            if($bag==3){
                                User_InfoModel::getInstance()->distribution_level($user_id,3);
                            }
                            $data = array();
                            $msg = "支付成功";
                            $status = 200 ;

                        }else{
                          $data = array();
                          $msg = "支付失败";
                          $status = 250 ;
                
                        }
                        $this->render('default', $data, $msg, $status);
                        return true ;
                }




            }
            //StateCode::ORDER_PAID_STATE_YES
            /*
            if (1 != $this->order['order_state_id'])
            {
                throw new Exception('订单状态不为待付款状态');
            }
            */

            $trade_row['trade_is_paid'] = in_array(StateCode::ORDER_PAID_STATE_YES, array_column_unique($trade_rows, 'trade_is_paid')) ? StateCode::ORDER_PAID_STATE_YES : StateCode::ORDER_PAID_STATE_NO;



            $trade_order_id_row = array_column_unique($trade_rows, 'order_id');

            if (count($trade_order_id_row) > 1)
            {
                //生成联合支付
                $consume_trade_combine_row = array();
                $consume_trade_combine_row['order_ids'] = $trade_order_id_row;

                $Consume_TradeCombineModel = Consume_TradeCombineModel::getInstance();

                 

                $trade_row['order_id']    = $Consume_TradeCombineModel->addTradeCombine($consume_trade_combine_row, true);


                if (!$trade_row['order_id'])
                {
                    throw new Exception(__('联合支付订单好有误！'));
                }
            }
            else
            {
                $trade_row['order_id']    = implode(',', $trade_order_id_row);
            }


            $trade_row['trade_title'] = implode(',', array_column_unique($trade_rows, 'trade_title'));

            //付款金额
            $trade_row['trade_payment_amount'] = array_sum(array_column($trade_rows, 'trade_payment_amount'));
            $trade_row['quantity'] = 1;

            $trade_row['jump_url'] = ''; //构造不同的地址，WAP和PC，不同终端可能不一致
            $trade_row['user_id'] = $user_id;
            //取消的不给支付

            if ($trade_row['trade_payment_amount'] > 0)
            {
                if ($trade_row && $trade_row['trade_payment_amount'] > 0 && !in_array(StateCode::ORDER_STATE_CANCEL, array_column($trade_rows, 'order_state_id')))
                {

                    
                    // 判断微信小程序的功能
                    $openid = s('openid');
                    if(($payment_channel_code == "wx_native" || $payment_channel_code == "unipaywxxcx") && $openid){
                       
                       // 查询银联的小程序是否开启，如果开启，优先使用银联的小程序支付
                       
                        $Payment_ChannelModel = Payment_ChannelModel::getInstance();
                        $where = array();
                        $where['payment_channel_enable'] = 1;
                        $where["payment_channel_code:IN"] = array("unipaywxxcx"); 
                        $paychannelInfo = $Payment_ChannelModel->find($where);
                        if($paychannelInfo){
                              
                              $_REQUEST["payment_channel_code"] = "unipaywxxcx";
                              $this ->unipay();
                              return true ;

                        }
                         
                        if($unipay_status >0){
                            // 如果开启了分账信息
                            // 必须使用银联小程序的银联支付信息
                            if($paychannelInfo){
                                  $_REQUEST["payment_channel_code"] = "unipaywxxcx";
                                  $this ->unipay();
                                  return true ;
                            }else{

                                 throw new Exception(__('银联微信小程序未开启'));
                                 return true ;
                            }

                        }

                    }

                    $Payment = PaymentModel::create($payment_channel_code, $payment_store_id, $payment_chain_id);

                    $trade_row['trade_title'] = str_replace(array(' ', '+', '%40'), array('', '', ''), $trade_row['trade_title']);
                    $trade_row['trade_desc'] = str_replace(array(' ', '+', '%40'), array('', '', ''), @$trade_row['trade_desc']);

//                    $trade_row['trade_title'] = __('支付宝支付');
//                    $trade_row['trade_desc'] = __('支付宝支付');
                    $trade_row['trade_title'] = $this->GBsubstr($trade_row['trade_title'],0,32);
                    $trade_row['trade_desc'] = $this->GBsubstr($trade_row['trade_desc'],0,32);

                    if ($Payment)
                    {
                        //判断是预付还是直接支付。
                        if (i('prepay_flag'))
                        {

                            Zero_Log::log(111, 'prepay_flag_111', Zero_Log::INFO);


                            $js_api_parameters = $Payment->prePay($trade_row);
                            $js_api_parameters_row = json_decode($js_api_parameters);

                            

                            $data = new Zero_Data();
                            $data->setError('', 0, $js_api_parameters_row, 200);
                            $d = $data->getDataRows();

                            $protocol_data = Zero_Data::encodeProtocolData($d);

                            if ($jsonp_callback = s('jsonp_callback'))
                            {
                                exit($jsonp_callback . '(' . $protocol_data . ')');
                            }
                            else
                            {
                                echo $protocol_data;
                            }

                            exit();
                        }
                        else
                        {   
                           
                            //die("B");
                            $data = $Payment->pay($trade_row);

                            if('json' == $this->typ){
                                if(!$data['state']){
                                    $msg = $data['msg'] ? $data['msg'] : __("支付失败！");
                                    throw new Exception($msg);
                                }
                                return $this->render('default', $data);
                            }

                        }

                        die();
                    }
                    else
                    {
                        $this->forward(__('错误的支付渠道'));
                    }
                }
                else
                {
                    $msg = __('待付款订单信息有误');
                }
            }
            else
            {
                $bag = i('bag');
                  //购买礼包升级
                if($bag==1){
                    User_InfoModel::getInstance()->distribution_level($user_id,1);     
                }
                if($bag==2){
                    User_InfoModel::getInstance()->distribution_level($user_id,2);
                }
                if($bag==3){
                    User_InfoModel::getInstance()->distribution_level($user_id,3);
                }

                if ('e' == $this->typ)
                {
                    $registry = Zero_Registry::getInstance();
                    //file_put_contents('66.txt',json_encode($registry));
                    $order_id = $order_id_row[0];
                    $jump_url = sprintf('%s/shop/api/order_proxy.php?order_id=%s',$registry['base_url'], $order_id);

                   
                    /*
                    if (Zero_Utils_Device::isMobile())
                    {
                        $row = Order_InfoModel::getInstance()->getOne($order_id);
                        if (StateCode::PRODUCT_KIND_ENTITY == $row['kind_id'])
                        {
                            $jump_url = sprintf('%s/tmpl/member/order_detail.html?order_id=%s', $registry['wap_url'], $order_id);
                        }
                        else
                        {
                            $jump_url = sprintf('%s/tmpl/member/vr_order_detail.html?order_id=%s', $registry['wap_url'], $order_id);
                        }
                    }
                    else
                    {
                        $jump_url = urlh('index.php', 'User_Order', 'detail', '', '', array('order_id'=>$order_id));
                    }
                    */
                    $str = substr($order_id, 0,2);
                    if($str=='BZ'){
                        $jump_url_order = urlh('index.php', 'Join', 'index', '', '');
                    }else{
                        
                        $jump_url_order = urlh('index.php', 'User_Order', 'index', '', '');
                    }
                    
                    $msg_str = <<<OEF
                    <meta charset="utf-8" />
<script>
    if (window.opener)
    {
        window.opener.location.href = "{$jump_url_order}";
        window.close();
    }
    else
    {
        alert("{$msg}!");

        //支付成功，跳转到订单
        window.location.href = "{$jump_url}";
    }
</script>
OEF;
                }
                else
                {

                    $msg_str = $msg;
                }
            }
        }
        else
        {
            $bag = i('bag');
              //购买礼包升级
            if($bag==1){
                User_InfoModel::getInstance()->distribution_level($user_id,1);     
            }
            if($bag==2){
                User_InfoModel::getInstance()->distribution_level($user_id,2);
            }
            if($bag==3){
                User_InfoModel::getInstance()->distribution_level($user_id,3);
            }
            $msg = __('支付成功！');
            if ('e' == $this->typ )
            {

                $registry = Zero_Registry::getInstance();
                $order_id = $order_id_row[0];
                $jump_url = sprintf('%s/shop/api/order_proxy.php?order_id=%s',$registry['base_url'], $order_id);

                $msg_str = <<<OEF
                <meta charset="utf-8" />
<script>
    if (window.opener)
    {
        window.opener.location.href = window.opener.SYS.URL.user.order_index.replace('json', 'e');
        window.close();
    }
    else
    {
        alert("{$msg}!");

        //支付成功，跳转到订单
        window.location.href = "{$jump_url}";
    }
</script>
OEF;
            }
            else
            {
                $msg_str = $msg;
            }

            if('json' == $this->typ){
                $data = [] ;
                $status = 200 ;
                $this->render('default', $data, $msg, $status);
                return true ;
            }


        }
        $this->showMsg($msg_str);
    }


    function GBsubstr($str, $start=0, $length, $charset="utf-8", $suffix="")

    {

        if(function_exists("mb_substr")){

            return mb_substr($str, $start, $length, $charset).$suffix;

        }

        elseif(function_exists('iconv_substr')){

            return iconv_substr($str,$start,$length,$charset).$suffix;

        }

        $re['utf-8'] = "/[\x01-\x7f]|[\xc2-\xdf][\x80-\xbf]|[\xe0-\xef][\x80-\xbf]{2}|[\xf0-\xff][\x80-\xbf]{3}/";

        $re['gb2312'] = "/[\x01-\x7f]|[\xb0-\xf7][\xa0-\xfe]/";

        $re['gbk']  = "/[\x01-\x7f]|[\x81-\xfe][\x40-\xfe]/";

        $re['big5']  = "/[\x01-\x7f]|[\x81-\xfe]([\x40-\x7e]|\xa1-\xfe])/";

        preg_match_all($re[$charset], $str, $match);

        $slice = join("",array_slice($match[0], $start, $length));

        return $slice.$suffix;

    }


    function payed(){
        $order_id           = s('order_id');

        $Consume_TradeModel = Consume_TradeModel::getInstance();
        $Consume_TradeModel->sql->startTransactionDb();
        $trade_row          = $Consume_TradeModel->findOne(array('order_id' => $order_id));

        if ( $trade_row && $trade_row['trade_payment_amount']*1 == 0){

            $flag_row[] = $Consume_TradeModel->edit( $trade_row['order_id'],array('trade_is_paid'=>StateCode::ORDER_PAID_STATE_YES));

            //本地服务器订单更改
            try
            {

                $flag_row[] = Order_BaseModel::getInstance()->setPaidYes(array($trade_row['order_id']));
//                var_dump(array($trade_row['order_id']));die;

            }
            catch (Exception $e)
            {
                Zero_Log::log($e->getMessage(), Zero_Log::ERROR, 'pay_order_setPaidYes');
            }
        }


        if( is_ok( $flag_row) && $Consume_TradeModel->sql->commitDb() ){
            $msg = __('支付成功！');

            if ('e' == $this->typ)
            {
                $registry = Zero_Registry::getInstance();
                $order_id = $trade_row['order_id'];
                $jump_url = sprintf('%s/shop/api/order_proxy.php?order_id=%s', $registry['base_url'] , $order_id);
                $msg_str = <<<OEF
<script>
    if (window.opener)
    {
        window.opener.location.href = window.opener.SYS.URL.user.order_index.replace('json', 'e');
        window.close();
    }
    else
    {
        alert("{$msg}!");

        //支付成功，跳转到订单
       

        window.location.href = "{$jump_url}";
    }
</script>
OEF;
            }
            else
            {
                $msg_str = $msg;
            }
        } else {
            $Consume_TradeModel->sql->rollBackDb();
            $msg = __('支付失败！');
        }

        $this->showMsg($msg_str);
    }

    //PC 端 资源UI 和wap端的获取用户预存余额信息
    public function resourceIndex()
    {
        Zero_Perm::checkLogin(true);
        $user_id = Zero_Perm::getUserId();
        $data    = array();

        if ($user_id)
        {
            $data   = User_ResourceModel::getInstance()->getOne($user_id);

            //用户其它资源, 临时直接读取
            $sns_row = User_SnsModel::getInstance()->getOne($user_id);
            $data = $data + $sns_row;

            //佣金问题, 临时直接读取
            $user_commission = Distribution_UserCommissionModel::getInstance()->getOne($user_id);
            $data = $data + $user_commission;

            //可用佣金 = 历史总佣金 - 已结算
            $data['user_commission'] = floatval(@$data['commission_amount'] - @$data['commission_settled']);

            // 用户经验值
            $user_info_row = User_InfoModel::getInstance()->getOne($user_id);
            $data['user_growth'] = $user_info_row['user_exp_total'];

            //余额总数
            $banlance = GeneralFactory::create('Balance',$user_id)->toArrayAdapter();
            $data['user_money'] = $banlance['user_money'];
            $data['user_money_frozen'] = $banlance['user_money_frozen'];
            $data['user_amount'] = $data['user_money'] + $data['user_money_frozen'];
            $data['money_recharge_enable']= Base_ConfigModel::getConfig('money_recharge_enable');

            $msg    = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg    = __('操作失败');
            $status = 250;
        }

        $this->render('pay', $data, $msg, $status);
    }

    public function resource()
    {
        $this->resourceIndex();
    }

    public function consumeRecord()
    {
        $user_id = Zero_Perm::getUserId();
        $data    = array();
        $aDataSet=r("aDataSet");

        if ($user_id)
        {
            $sort = array('consume_record_id' => 'DESC');

            $rows = i('rows', i('iDisplayLength', 10)); //每页记录条数
          //  echo $aDataSet[3]['value'];die;
           
            $page = i('page', max(1, ceil_r(($aDataSet[3]['value']+10) / $rows)));  //当前页码
           // echo $page;die;
            $column_row            = array();

            $record_time = s("record_time");
            if($record_time)
            {
                $column_row['record_time']=$record_time;
            }

            if ($trade_type_id = i('trade_type_id', 0))
            {
                $column_row['trade_type_id'] = $trade_type_id;
            }
            else
            {
                if ($change_type = i('change_type', 0))
                {
                    if ($change_type == 1)
                    {
                        $column_row['trade_type_id'] = array(StateCode::TRADE_TYPE_SHOPPING, StateCode::TRADE_TYPE_TRANSFER, StateCode::TRADE_TYPE_WITHDRAW, StateCode::TRADE_TYPE_REFUND_PAY, StateCode::TRADE_TYPE_COMMISSION_TRANSFER);
                    }

                    if ($change_type == 2)
                    {
                        $column_row['record_enable'] = 1;
                        $column_row['trade_type_id'] = array(StateCode::TRADE_TYPE_DEPOSIT, StateCode::TRADE_TYPE_SALES, StateCode::TRADE_TYPE_COMMISSION, StateCode::TRADE_TYPE_REFUND_GATHERING, StateCode::TRADE_TYPE_TRANSFER_GATHERING);
                    }

                    if ($change_type == 3)
                    {
                        $column_row['record_enable'] = 1;
                        $column_row['trade_type_id'] = array(StateCode::TRADE_TYPE_SALES, );
                    }

                    if ($change_type == 4)
                    {
                        $column_row['record_enable'] = 1;
                        $column_row['trade_type_id'] = [StateCode::TRADE_TYPE_SHOPPING,StateCode::TRADE_TYPE_WITHDRAW];
                    }

                    if ($change_type == 5)
                    {
                        $column_row['record_enable'] = 1;
                        $column_row['trade_type_id'] = array(StateCode::TRADE_TYPE_SALES, StateCode::TRADE_TYPE_WITHDRAW,StateCode::TRADE_TYPE_SHOPPING);
                    }
                }

            }

            $column_row['user_id'] = $user_id;
            $column_row['record_enable:IN'] = array(1,2); // 显示有效的 1有效 2 冻结的
            $data = Consume_RecordModel::getInstance()->getLists($column_row, $sort, $page, $rows);

            $msg    = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg    = __('操作失败');
            $status = 250;
        }

        $this->render('pay', $data, $msg, $status);
    }

    public function consumeRecord2()
    {
        $user_id = Zero_Perm::getUserId();
        $data    = array();

        if ($user_id)
        {
            $sort = array('consume_record_id' => 'DESC');

            $rows = i('rows', i('iDisplayLength', 10)); //每页记录条数
            $page = i('page', max(1, ceil_r((i('iDisplayStart')+1) / $rows)));  //当前页码
            $column_row            = array();
            $column_row['trade_type_id'] = array(StateCode::TRADE_TYPE_SHOPPING,StateCode::TRADE_TYPE_REFUND_GATHERING,StateCode::TRADE_TYPE_REFUND_PAY,StateCode::TRADE_TYPE_COMMISSION);
            /*if ($trade_type_id = i('trade_type_id', 0))
            {
                $column_row['trade_type_id'] = $trade_type_id;
            }
            else
            {
                if ($change_type = i('change_type', 0))
                {
                    if ($change_type == 1)
                    {
                        $column_row['trade_type_id'] = array(StateCode::TRADE_TYPE_SHOPPING, StateCode::TRADE_TYPE_TRANSFER, StateCode::TRADE_TYPE_WITHDRAW, StateCode::TRADE_TYPE_REFUND_PAY, StateCode::TRADE_TYPE_COMMISSION_TRANSFER);
                    }

                    if ($change_type == 2)
                    {
                        $column_row['record_enable'] = 1;
                        $column_row['trade_type_id'] = array(StateCode::TRADE_TYPE_DEPOSIT, StateCode::TRADE_TYPE_SALES, StateCode::TRADE_TYPE_COMMISSION, StateCode::TRADE_TYPE_REFUND_GATHERING, StateCode::TRADE_TYPE_TRANSFER_GATHERING);
                    }
                }

            }*/

            $column_row['user_id'] = $user_id;
            $data = Consume_RecordModel::getInstance()->getLists($column_row, $sort, $page, $rows);

            $msg    = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg    = __('操作失败');
            $status = 250;
        }

        $this->render('pay', $data, $msg, $status);
    }


    public function consumeDeposit()
    {
        $user_id = Zero_Perm::getUserId();

        $column_row            = array();
        $column_row['user_id'] = $user_id;

        $data = Consume_DepositModel::getInstance()->getLists($column_row);

        $this->render('pay', $data);
    }

    //PC 端交易记录UI
    public function consumeTradeIndex()
    {
        $this->render('pay', array());
    }

    public function consumeTrade()
    {
        $user_id = Zero_Perm::getUserId();
        $data    = array();
        if ($user_id)
        {
            $rows = i('rows', i('iDisplayLength', 10)); //每页记录条数
            $page = i('page', max(1, ceil_r((i('iDisplayStart')+1) / $rows)));  //当前页码

            $sort = array('consume_trade_id' => 'DESC');

            $column_row             = array();
            $column_row['buyer_id'] = $user_id;
            $column_row['trade_type_id'] = StateCode::TRADE_TYPE_DEPOSIT;
            $column_row['trade_is_paid'] = StateCode::ORDER_PAID_STATE_YES;
            $data   = Consume_TradeModel::getInstance()->getLists($column_row, $sort, $page, $rows);
            $msg    = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg    = __('操作失败');
            $status = 250;
        }
        $this->render('pay', $data, $msg, $status);
    }


    public function consumeWithdraw()
    {
        $user_id = Zero_Perm::getUserId();

        $column_row            = array();
        $column_row['user_id'] = $user_id;
        $sort = array('withdraw_time' => 'DESC');
        //$column_row['trade_type_id'] = StateCode::TRADE_TYPE_DEPOSIT;

        $data = Consume_WithdrawModel::getInstance()->getLists($column_row,$sort);

        $this->render('pay', $data);
    }

    public function withdrawIndex()
    {
        $user_id = Zero_Perm::getUserId();
        $widthdraw = GeneralFactory::create('Withdraw');
        $bankLists = $widthdraw->getBankCardLists($user_id);
        $data['bank_list'] = $bankLists;

        $member = (new Member($user_id))->toArrayAdapter();
        $data['user_is_contract'] = $member['user_is_contract'];
        $this->render('pay',$data);
    }

    public function withdrawInfo()
    {
        $user_id = Zero_Perm::getUserId();

        $withdraw_id = i('withdraw_id');

        $data = Consume_WithdrawModel::getInstance()->getOne($withdraw_id);
        if($data['withdraw_bank'] == -1)
        {
            $data['withdraw_bank'] = "微信收款";
        }
        else if($data['withdraw_bank'] == -2)
        {
            $data['withdraw_bank'] = "支付宝收款";
        }
        else
        {
            $bank=User_BankCardModel::getInstance()->getOne($data['withdraw_bank']);
            $data['withdraw_bank'] = $bank['bank_name'];
            $bank_base=    Base_BankModel::getInstance()->getOne($bank['bank_id']);
            $data['withdraw_bank'] = $bank_base['bank_name'];
            $data['user_bank_card_address'] = $bank['user_bank_card_address'];



        }
        $this->render('pay', $data);
    }

    public function getConsumeRecord()
    {

        $column_row = array();
        $order_id = s('order_id');
        if ($order_id) {
            $column_row['order_id'] = $order_id;
        }
        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();
            $column_row['user_id'] = $user_id;
        }

        $data = Consume_RecordModel::getInstance()->findOne($column_row);

        $this->render('pay', $data);
    }


    public function addWithdraw()
    {
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id; // 会员支付ID
        $data['order_id']              = s('order_id'); // 所属订单
        $data['withdraw_amount']       = f('withdraw_amount'); // 提现额度
        $data['withdraw_state']        = 2; // 是否成功(BOOL):2-申请中;1-提现通过
        $data['withdraw_desc']         = s('withdraw_desc'); // 描述
        $data['withdraw_bank']         = s('withdraw_bank'); // 银行
        $data['withdraw_mobile']       = s('withdraw_mobile'); // 电话
        $data['withdraw_account_no']   = s('withdraw_account_no'); // 银行账户
        $data['withdraw_account_name'] = s('withdraw_account_name'); // 开户名称
        $data['withdraw_fee']          = $data['withdraw_amount'] * Base_ConfigModel::getConfig('withdraw_fee_rate', 0.00) / 100; // 提现手续费
        $data['withdraw_time']         = get_datetime(); // 创建时间
        $data['password']              = s('password');



        $result = GeneralFactory::create('Withdraw')->doWithdraw($user_id,$data);
//        $result=Consume_WithdrawModel::getInstance()->getOne();
        if($result['state']){
            $status = 200;
            $msg = __('操作成功');
            $withdraw_id = $result['data']["withdraw_id"];
            $data['withdraw_id']              = $withdraw_id;
        }else{
            $status = 250;
            $msg = $result['msg'];
            $data['withdraw_id']              = 0;
        }
        $this->render('pay', $result['data'], $msg, $status);
    }

    public function payWithdraw(){
        $userId = Zero_Perm::getUserId();
        $data['bizOrderNo'] = s('bizOrderNo');
        $data['verifyCode'] = s('verifyCode');
        $widthdraw = GeneralFactory::create('Withdraw');
        $result = $widthdraw->payByBackSMS($userId,$data);
        if ($result['state'] )
        {
            $status = 200;
            $data   = $result['data'];
        } else {
            $msg    = $result['msg'];
            $status = 250;
            $data   = array();
        }

        $this->render('pay', $result, $msg, $status);
    }


    public function main()
    {
        $this->render();
    }

    public function userBank()
    {
        $user_id = Zero_Perm::getUserId();
        $widthdraw = GeneralFactory::create('Withdraw');
        $bankLists = $widthdraw->getBankCardLists($user_id);
        $data['items'] = $bankLists?$bankLists:[];
        $data['total'] = 1;
        $data['records'] = count($bankLists);
        
        // 银行卡
        $data['bank_list'] = Base_BankModel::getInstance()->find();


        $this->render('pay', $data);
    }

    public function getUserBank()
    {
        $user_id = Zero_Perm::getUserId();

        $user_bank_id = i('id',0);

        $data = User_BankCardModel::getInstance()->findOne(array('user_id' => $user_id , 'user_bank_id' =>$user_bank_id));
       
         $data['user_bank_card_code']="\"".$data['user_bank_card_code']."\"";
           
        $this->render('pay', $data);
    }

    public function addUserBank()
    {
        $user_id = Zero_Perm::getUserId();
        $data['user_id'] = $user_id; // 会员ID
        $data['user_id']                 = $user_id; // 用户id
        $data['bank_id']                 = i('bank_id'); // 银行id
        $data['bank_name']               = s('bank_name'); // 银行名称
        $data['user_bank_card_code']     = s('user_bank_card_code'); // 卡号
        $data['user_bank_card_address']  = s('user_bank_card_address'); // 开户行地址
        $data['user_bank_enable']        = 1; // 状态
        $data['user_bank_card_name']     = s('user_bank_card_name'); // 持卡人姓名
        $data['user_bank_card_mobile']   = s('user_bank_card_mobile'); // 电话
        $data['user_identity_no']        = s('user_identity_no');//身份证
        $data['user_bank_card_time']     = get_datetime(); // 创建时间
        $data['user_bank_default']  = i('user_bank_default',0);
        $widthdraw = GeneralFactory::create('Withdraw');
        $result = $widthdraw->addBankCard($user_id,$data);

        if ($result['state']) {
            $msg    = __('操作成功');
            $status = 200;
            if($result['data']){
                $data = $result['data'];
            }
        } else {
            $msg = $result['msg'];
            $status = 250;
        }
        $this->render('pay', $data, $msg, $status);
    }

    public function removeUserBank()
    {
        $userId = Zero_Perm::getUserId();
        $id = i('id');
        $widthdraw = GeneralFactory::create('Withdraw');
        $result = $widthdraw->deleteBankCard($userId,$id);
        if ($result['state'])
        {
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $msg = $result['msg'];
            $status = 250;
        }
        $this->render('pay', array(), $msg, $status);
    }

    //确认绑定银行卡
    public function bindUserBank(){
        $userId = Zero_Perm::getUserId();
        $bankCard['tranceNum'] = s('tranceNum');//流水号
        $bankCard['phone']     = s('phone');//手机号
        $bankCard['verificationCode'] = s('verificationCode');//验证码
        $widthdraw = GeneralFactory::create('Withdraw');
        $res = $widthdraw->bindUserBank($userId,$bankCard);
        if ($res['state'])
        {
            $data = $res['data'];
            $msg    = __('操作成功');
            $status = 200;
        } else {
            $msg    = $res['msg'];
            $status = 250;
            $data   = array();
        }
        $this->render('pay', $data, $msg, $status);
    }


    /**
     * 检测支付密码接口
     */
    public function checkPayVerify()
    {
        $userId = Zero_Perm::getUserId();
        $data['bizOrderNo'] = s('bizOrderNo');
        $data['verifyCode'] = s('verifyCode');
        $widthdraw = GeneralFactory::create('Withdraw');
        $result = $widthdraw->checkPayVerify($userId,$data);
        if ($result['state'] )
        {
            $status = 200;
            $data   = $result['data'];
        } else {
            $msg    = $result['msg'];
            $status = 250;
            $data   = array();
        }

        $this->render('pay',$data,$msg, $status);
    }

    public function goPayVerify(){
        $userId = Zero_Perm::getUserId();
        $data['bizOrderNo'] = s('bizOrderNo');
        $data['verifyCode'] = s('verifyCode');
        $widthdraw = GeneralFactory::create('Withdraw');
        $result = $widthdraw->payBySMS($userId,$data);

        $this->render('pay');

    }


    public function alipay()
    {

        $order_id_str = s('pay_sn', s('order_id'));
        $order_id_row = explode(',', $order_id_str);

        $data = array();

        $Consume_TradeModel = new Consume_TradeModel();
        $trade_rows         = $Consume_TradeModel->find(array('order_id' => $order_id_row));

        $trade_row['trade_is_paid'] = in_array(StateCode::ORDER_PAID_STATE_YES, array_column_unique($trade_rows, 'trade_is_paid')) ? StateCode::ORDER_PAID_STATE_YES : StateCode::ORDER_PAID_STATE_NO;


        $trade_order_id_row = array_column_unique($trade_rows, 'order_id');

        if (count($trade_order_id_row) > 1)
        {
            //生成联合支付
            $consume_trade_combine_row = array();
            $consume_trade_combine_row['order_ids'] = $trade_order_id_row;

            $Consume_TradeCombineModel = Consume_TradeCombineModel::getInstance();

            $trade_row['order_id']    = $Consume_TradeCombineModel->addTradeCombine($consume_trade_combine_row, true);

            if (!$trade_row['order_id'])
            {
                throw new Exception(__('联合支付订单号有误！'));
            }
        }
        else
        {
            $trade_row['order_id']    = implode(',', $trade_order_id_row);
        }


        $trade_row['trade_title'] = implode(',', array_column_unique($trade_rows, 'trade_title'));

        //付款金额
        $trade_row['trade_payment_amount'] = array_sum(array_column($trade_rows, 'trade_payment_amount'));

        $trade_row['quantity'] = 1;

        $trade_row['jump_url'] = ''; //构造不同的地址，WAP和PC，不同终端可能不一致

        //取消的不给支付
        if ($trade_row['trade_payment_amount'] > 0)
        {
            if ($trade_row && $trade_row['trade_payment_amount'] > 0 && !in_array(StateCode::ORDER_STATE_CANCEL, array_column($trade_rows, 'order_state_id')))
            {

                $trade_row['trade_title'] = str_replace(array(' ', '+', '%40'), array('', '', ''), $trade_row['trade_title']);
                $trade_row['trade_desc'] = str_replace(array(' ', '+', '%40'), array('', '', ''), @$trade_row['trade_desc']);

                if($trade_row['trade_type_id'] == StateCode::TRADE_TYPE_DEPOSIT)
                {
                    $trade_row['trade_title'] = __('充值');
                    $trade_row['trade_desc']  = __('充值');
                }
                else
                {
                    $trade_row['trade_title'] = __('在线购物');
                    $trade_row['trade_desc']  = __('在线购物');
                }


                $alipayModel = PaymentModel::create('alipay');
                $response    = $alipayModel->getPayString($trade_row);

                $data = array('orderString'=> $response);

                // return $this->render('pay', [1111],'success',200);

            }
            else
            {
                throw new Exception(__('待付款订单信息有误'));

            }
        }

        spl_autoload_register('framework_autoload');
        Zero_Log::log($response, 'getalPayString', Zero_Log::INFO);
        $this->render('pay', $data,'success',200);

    }

    public function wxpay()
    {
        $order_id_str = s('pay_sn', s('order_id'));
        $order_id_row = explode(',', $order_id_str);

        $data = array();

        $Consume_TradeModel = new Consume_TradeModel();
        $trade_rows         = $Consume_TradeModel->find(array('order_id' => $order_id_row));

        $trade_row['trade_is_paid'] = in_array(StateCode::ORDER_PAID_STATE_YES, array_column_unique($trade_rows, 'trade_is_paid')) ? StateCode::ORDER_PAID_STATE_YES : StateCode::ORDER_PAID_STATE_NO;

        Zero_Log::log(json_encode($_REQUEST), '$_REQUEST', Zero_Log::INFO);

        $trade_order_id_row = array_column_unique($trade_rows, 'order_id');

        if (count($trade_order_id_row) > 1)
        {
            //生成联合支付
            $consume_trade_combine_row = array();
            $consume_trade_combine_row['order_ids'] = $trade_order_id_row;

            $Consume_TradeCombineModel = Consume_TradeCombineModel::getInstance();

            $trade_row['order_id']    = $Consume_TradeCombineModel->addTradeCombine($consume_trade_combine_row, true);


            if (!$trade_row['order_id'])
            {
                throw new Exception(__('联合支付订单好有误！'));
            }
        }
        else
        {
            $trade_row['order_id']    = implode(',', $trade_order_id_row);
        }


        $trade_row['trade_title'] = implode(',', array_column_unique($trade_rows, 'trade_title'));

        //付款金额
        $trade_row['trade_payment_amount'] = array_sum(array_column($trade_rows, 'trade_payment_amount'));

        $trade_row['quantity'] = 1;

        $trade_row['jump_url'] = ''; //构造不同的地址，WAP和PC，不同终端可能不一致

        //取消的不给支付
        if ($trade_row['trade_payment_amount'] > 0)
        {
            if ($trade_row && $trade_row['trade_payment_amount'] > 0 && !in_array(StateCode::ORDER_STATE_CANCEL, array_column($trade_rows, 'order_state_id')))
            {
                $Payment = PaymentModel::create('wx_app');

                $trade_row['trade_title'] = str_replace(array(' ', '+', '%40'), array('', '', ''), $trade_row['trade_title']);
                $trade_row['trade_desc'] = str_replace(array(' ', '+', '%40'), array('', '', ''), @$trade_row['trade_desc']);

                $trade_row['trade_title'] = __('在线购物');
                $trade_row['trade_desc'] = __('在线购物');

                if ($Payment)
                {
                    $result = $Payment->pay($trade_row,true);

                    $payres = array();
                    $payres["appid"] =  $result["appid"] ;
                    $payres["noncestr"] =  $result["nonce_str"] ;
                    $payres["package"] =  (string)"Sign=WXPay" ;
                    $payres["partnerid"] =  $result["mch_id"] ;
                    $payres["prepayid"] =  $result["prepay_id"] ;
                    $payres["timestamp"] =  (string)time()  ;
                    $payres["sign"] =  $this->wxinUse($payres)  ;


                    $newpayres = array();
                    $newpayres["appid"] =  $result["appid"] ;
                    $newpayres["noncestr"] =  $result["nonce_str"] ;
                    $newpayres["package"] =  (string)"Sign=WXPay" ;
                    $newpayres["partnerid"] =  $result["mch_id"] ;
                    $newpayres["prepayid"] =  $result["prepay_id"] ;
                    $newpayres["timestamp"] =  (string)time()  ;
                    $newpayres["sign"] = substr($this->wxinUse($newpayres),0,30);
                    $newpayres["nonce_str"] =  $result["nonce_str"] ;
                    $newpayres["mch_id"] =  $result["mch_id"] ;
                    $newpayres["timeStamp"] = $newpayres["timestamp"];
                    $newpayres["prepay_id"] =  $result["prepay_id"] ;
                    //file_put_contents("99.txt",json_encode($newpayres));
                    $data = array('orderString'=> $newpayres,"payres"=>$payres , 'APPID'=> APPID_DEF, 'MCHID'=> MCHID_DEF,'timeStamp'=>$result["timestamp"]);


                   // $data = array('orderString'=> $result, 'APPID'=> APPID_DEF, 'MCHID'=> MCHID_DEF,'timeStamp'=>(string)time());
                }
                else
                {
                    throw new Exception(__('错误的支付渠道'));
                }
            }
            else
            {
                throw new Exception(__('待付款订单信息有误'));
            }
        }

        Zero_Log::log($result, 'getwxPayString', Zero_Log::INFO);
        $this->render('pay', $data,'success',200);
    }



    public function ToUrlParams($param=array())
    {
        $buff = "";
        foreach ($param as $k => $v)
        {
            if($k != "sign" && $v != "" && !is_array($v)){
                $buff .= $k . "=" . $v . "&";
            }
        }
        
        $buff = trim($buff, "&");
        return $buff;
    }



    // 理是定义的微信签名
   public function  wxinUse($param=array()){
      
            include_once LIB_PATH . '/Api/wx/WxPay.NativePay.php';
            $notify = new NativePay();
            $input = new WxPayUnifiedOrder();

            //签名步骤一：按字典序排序参数
            ksort($param);
            $string = $this->ToUrlParams($param);
           //签名步骤二：在string后加入KEY
            $string = $string . "&key=".WxPayConfig::KEY;

        
           //签名步骤三：MD5加密
            $string = md5($string);
           //签名步骤四：所有字符转为大写
            $result = strtoupper($string);
            return  $result  ;
   
   }
  
  /**
   * 线下付款的东西
   * @return [type] [description]
   */
  public function  offPay(){
     
    $channel_id = s("channel_id") ;
    $payment_channel_code = s("payment_channel_code") ;
    $order_id = s("order_id") ; 
    $proof = s("proof") ;

    if($channel_id){
    }else{
        throw new Exception(__('支付渠道channel_id不能为空'));
        return false ;
    }
    if($payment_channel_code){
    }else{
        throw new Exception(__('支付渠道payment_channel_code不能为空'));
        return false ;
    }
    if($order_id){
    }else{
        throw new Exception(__('订单号order_id不能为空'));
        return false ;
    }
     if($proof){
    }else{
        throw new Exception(__('付款凭证不能为空'));
        return false ;
    }

    $Payment_ChannelModel = new Payment_ChannelModel();
    $where = array();
    $where["payment_channel_id"]  =$channel_id ;
    $where["payment_channel_enable"]  = 1 ;
    $payChannerInfo = $Payment_ChannelModel -> findOne($where);
    if($payChannerInfo){

    }else{
         throw new Exception(__('系统繁忙，支付渠道没配置'));
        return false ;
    }


    $Order_BaseModel = new Order_BaseModel();
    $Order_InfoModel = new Order_InfoModel();
    $Order_ItemModel = new Order_ItemModel();
    $Consume_TradeModel = new Consume_TradeModel();

    // 验证一下数据信息
    
    $where = array();
    $where["order_id"] = $order_id ;
    $info = $Order_InfoModel -> findOne($where);
    $order_state_id = $info["order_state_id"];

   
    
    $useStatas = array();
    $useStatas[] = StateCode::ORDER_STATE_WAIT_REVIEW ;
    $useStatas[] = StateCode::ORDER_STATE_WAIT_PAY ;

    if(in_array($order_state_id,$useStatas)){

    }else{
        throw new Exception(__('无效的订单，不能重复提交'));
        return false ;
    }

    if($order_state_id == StateCode::ORDER_STATE_WAIT_REVIEW){
        throw new Exception(__('已经提交，等待审核'));
        return false ;
    }


    $paycomoney = $payChannerInfo["payment_channel_config"]["paycomoney"] ;
    $paybanks = $payChannerInfo["payment_channel_config"]["paybanks"] ;
    $paynumber = $payChannerInfo["payment_channel_config"]["paynumber"] ;
    

    

    $offpay_info = array();
    $offpay_info = $payChannerInfo["payment_channel_config"];
    $offpay_info["proof"] = $proof;

    $flag = true ;

    $Order_InfoModel->sql->startTransactionDb();
    $filerow = array();
    $filerow["order_state_id"] = StateCode::ORDER_STATE_WAIT_REVIEW; // 2011-待订单审核
    $filerow["order_is_paid"] = StateCode::ORDER_PAID_STATE_YES; // 已经付款
    $filerow["order_is_review"] = "3"; // 3-待审核 0-未审核;1-审核通过; 2:审核没通过',
    $filerow["payment_type_id"] = StateCode::PAYMENT_TYPE_OFFLINE; // 线下付款
    $filerow["review_note"] = "线下付款，等待审核";
    $filerow["offpay_info"] = $offpay_info ;
    $filerow["payment_time"] = date("Y-m-d H:i:s");

    

    $flag1 = $Order_InfoModel ->edit($order_id, $filerow);
    $flag = $flag && $flag1;


    $filerow = array();
    $filerow["order_state_id"] = StateCode::ORDER_STATE_WAIT_REVIEW; // 2011-待订单审核
    $flag1 = $Order_BaseModel ->edit($order_id, $filerow);
    $flag = $flag && $flag1;

    $where = array();
    $where["order_id"] =$order_id; 

    $consuleinfo = $Consume_TradeModel -> find($where);
    $consume_trade_ids = array_column($consuleinfo,"consume_trade_id");

    $filerow = array();
    $filerow["order_state_id"] = StateCode::ORDER_STATE_WAIT_REVIEW; // 2011-待订单审核  已经付款 待审核
    $filerow["trade_is_paid"] = StateCode::ORDER_PAID_STATE_YES;
    $flag1 = $Consume_TradeModel ->edit($consume_trade_ids, $filerow);
    $flag = $flag && $flag1;
    
    $data = array();
    if($flag && $Order_InfoModel->sql->commitDb()){
        $msg    = __('下单成功，等待审核');
        $status = 200;
    }else{
        $Order_InfoModel->sql->rollBackDb();
        $msg    = __('下单失败');
        $status = 250;
    }
   
    
     $this->render('pay', $data, $msg,$status);


  }



    /**
     * // 白条付款
     * @return [type] [description]
     */
    public function  baitiaoPay(){


        $payment_channel_code = "baitiao" ;
        $order_id = s("order_id") ;
        $periods = s("periods") ;
        $password = s("password") ;

        $user_id = Zero_Perm::getUserId();


        if($order_id){
        }else{
            throw new Exception(__('订单号order_id不能为空'));
            return false ;
        }
        if($periods){
        }else{
            throw new Exception(__('请选择使用天数'));
            return false ;
        }


        if($password){
        }else{
            throw new Exception(__('请输入支付密码'));
            return false ;
        }

        // 验证一下支付密码是否正确
        $msg = '' ;
        $flag1 = User_PayModel::getInstance()->checkPayPasswd($user_id, $password, $msg);
        if($flag1){

        }else{
            throw new Exception(__('支付密码错误'));
            return false ;
        }



        //相应支付额度。
        //todo 在线支付前修正最终数据。
        if(is_array($order_id)){
            $order_id_row       = $order_id ;
        }else{
            $order_id_row       = explode(',', $order_id);
        }



        $Order_BaseModel = new Order_BaseModel();
        $Order_InfoModel = new Order_InfoModel();
        $Order_ItemModel = new Order_ItemModel();
        $Consume_TradeModel = new Consume_TradeModel();

        // 验证一下数据信息
        $where = [] ;
        $where["order_id"] = $order_id_row ;
        $trade_rows         = $Consume_TradeModel->find($where);
        // 验证一下是否已经支付过，支付过就不进行支付
        foreach($trade_rows as $k=>$v){
            if($v["order_state_id"] == StateCode::ORDER_STATE_WAIT_PAY){
            }else{
                throw new Exception(__('无效的订单，不能重复提交'));
                return false ;
            }
        }


        $flag = true ;
        $Order_InfoModel->sql->startTransactionDb();
        $_POST["paymentchannelcode"] =  $payment_channel_code;

        $param = [] ;
        $param["periods"] = $periods ;

        $flag1 = $Consume_TradeModel->processBaitiaoPay($trade_rows, $param);
        $flag = $flag && $flag1;
        $data = array();
        if($flag && $Order_InfoModel->sql->commitDb()){
            $msg    = __('支付成功');
            $status = 200;
        }else{
            $Order_InfoModel->sql->rollBackDb();
            $msg    = __('支付失败');
            $status = 250;
        }
        $this->render('pay', $data, $msg,$status);

    }











}

?>