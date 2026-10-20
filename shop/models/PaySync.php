<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author
 * 订单支付成功以后，同步接口信息，更新订单的状态
 */
ini_set('display_errors', 0);
error_reporting(E_ALL);

class PaySync
{


    /**
     * @param array $param
     * 查询接口同步订单信息
     */
    public function syncorderbatch($param=[]){
        // 5分钟之内的
        $counttime = time() - 5*60;


        if($param["act"]=="checkorder"){
            // 单独查询订单功能
            $where = [] ;
            $where["order_id"] = $param["order_id"];
        }else{
            $where = [] ;
            $where["order_time:>="] = $counttime ;
            $where["order_deal_time:>="] = $counttime ;
            // 待付款
            $where["order_is_paid:IN"] = [StateCode::ORDER_PAID_STATE_NO,StateCode::ORDER_PAID_STATE_PART] ;
            // 待付款
            $where["order_state_id:IN"] = [StateCode::ORDER_STATE_WAIT_PAY] ;
        }

        $order = [] ;
        $order["order_time"] = "ASC";
        $page = 1 ;
        $pagesize = 100 ;
        $list = Order_InfoModel::getInstance()->find($where, $order,$page,$pagesize);
        $Consume_DepositModel = Consume_DepositModel::getInstance();
        foreach ($list as $k=>$v){

            $order_id = $v["order_id"];
            $where=[];
            $where["order_ids:LIKE"] = "%".$order_id."%";
            $orderby = [] ;
            $orderby["ctc_time"] = "DESC";
            $consumeinfo = Consume_TradeCombineModel::getInstance()->findOne($where,$orderby);
            if($consumeinfo){
                $ctc_id = $consumeinfo["ctc_id"];
            }else{
               // continue ;
                $ctc_id = $order_id ;
            }
            // 外部支付单号
            $param = [] ;
            $param["out_trade_no"] =  $ctc_id ;
            $param["order_id"] =  $order_id ;
            $result = $this ->getOrderInfoFromAli($param);
            if($result["status"] == 200){

            }else{
                // 查询微信
                $result = $this ->getOrderInfoFromWx($param);
            }
            self::initinfos();
            //return true ;
            if($result["status"] == 200){
                 // 支付成功 跟新订单状态
                $Consume_DepositModel = new Consume_DepositModel();

                //开启事务
                $Consume_DepositModel->sql->startTransactionDb();
                $param = [] ;
                $param["order_id"] = $order_id ;
                $flag1 = $this ->processOrderDeposit($param);
                //$Consume_DepositModel->sql->rollBackDb();
                //$flag1 = 0 ;
                if ($flag1 && $Consume_DepositModel->sql->commitDb())
                {
                }
                else
                {
                    $Consume_DepositModel->sql->rollBackDb();
                }

            }else{


            }



        }


        return true ;
    }

    // 查询支付宝
    public function getOrderInfoFromAli($param=[]){
        $_POST["paymentchannelcode"] = "ali";
        $results = [] ;
        $out_trade_no = $param["out_trade_no"];
        $order_id =  $param["order_id"];
        if($out_trade_no){

        }else{
            return $results ;
        }

        $Payment_ChannelModel = new Payment_ChannelModel();
        $channercode = "alipay";
        $config_row = $Payment_ChannelModel->getChannelConfig($channercode);
        if($config_row){
        }else{
            return $results ;
        }
        $appid  = $config_row["appid"];
        $rsaPrivateKey  = $config_row["rsaPrivateKey"];
        $alipayPublicKey  = $config_row["alipayPublicKey"];

        require_once LIB_PATH .'/Api/alipay/AopSdk.php';


        $aop = new AopClient;
        $aop->gatewayUrl = "https://openapi.alipay.com/gateway.do";
        $aop->appId = $appid ;
        $aop->rsaPrivateKey =  $rsaPrivateKey;
        $aop->alipayrsaPublicKey = $alipayPublicKey;
        $aop->format = "json";
        $aop->charset = "UTF-8";
        $aop->signType = "RSA2";


        $request = new AlipayTradeQueryRequest();

        $trade_no = "22222";

        $reqparam = [] ;
        $reqparam["out_trade_no"] = $out_trade_no ;
        // $reqparam["trade_no"] = $trade_no ;
        $requestJson = json_encode($reqparam);

        $request->setBizContent($requestJson);
        $response = $aop->execute($request);
        if($response){
        }else{
            return $results ;
        }
        $response =  json_decode( json_encode( $response),true);
        if($response){
        }else{
            return $results ;
        }
        $code = $response["alipay_trade_query_response"]["code"];
        $msg = $response["alipay_trade_query_response"]["msg"]; // Success
        $trade_status = $response["alipay_trade_query_response"]["trade_status"]; //
        if($code == "10000" && $trade_status == "TRADE_SUCCESS"){
            $results["status"] = 200;
        }else{
            $results["status"] = 250;
        }
        $results["data"] = $response ;


        // 生成文件
        $filename = "alipay/".$order_id.".txt";
        $content = json_encode($results,JSON_UNESCAPED_UNICODE);
        self::createFileLog($filename,$content);


       return $results ;
    }
    public function getOrderInfoFromWx($param=[]){
        $_POST["paymentchannelcode"] = "wx";
        $results = [] ;
        $out_trade_no = $param["out_trade_no"];
        $order_id =  $param["order_id"];
        if($out_trade_no){

        }else{
            return $results ;
        }

        $Payment_ChannelModel = new Payment_ChannelModel();
        $channercode = "wx_native";
        $config_row = $Payment_ChannelModel->getChannelConfig($channercode);
        if($config_row){
        }else{
            return $results ;
        }

        !defined('APPID_DEF') && define('APPID_DEF', $config_row['wechat_app_id']);
        !defined('APPSECRET_DEF') && define('APPSECRET_DEF', $config_row['wechat_app_secret']);
        //微信变量, 不变动程序,修正数据
        !defined('MCHID_DEF') && define('MCHID_DEF', $config_row['mchid']);
        !defined('KEY_DEF') && define('KEY_DEF', $config_row['key']);

        !defined('SSLCERT_PATH') && define('SSLCERT_PATH', LIB_PATH . '/Api/wx/cert/apiclient_cert.pem');
        !defined('SSLKEY_PATH') && define('SSLKEY_PATH', LIB_PATH . '/Api/wx/cert/apiclient_key.pem');

        !defined('SSLCERT_PATH_DEF') && define('SSLCERT_PATH_DEF', LIB_PATH . '/Api/wx/cert/apiclient_cert.pem');
        !defined('SSLKEY_PATH_DEF') && define('SSLKEY_PATH_DEF', LIB_PATH . '/Api/wx/cert/apiclient_key.pem');


        require_once LIB_PATH . '/Api/wx/lib/WxPay.Api.php';
        $results = [] ;

        // 调用支付宝接口查询订单信息
        //         初始化值对象
        $input = new WxPayUnifiedOrder();
        $input ->SetOut_trade_no( $out_trade_no);
        $orderwxinfo = WxPayApi::orderQuery($input);

        $result_code = $orderwxinfo["result_code"] ;
        $return_code = $orderwxinfo["return_code"] ;
        $trade_state = $orderwxinfo["trade_state"] ;

        if($result_code == "SUCCESS" && $trade_state == "SUCCESS"){
            $results["status"] = 200;
        }else{
            $results["status"] = 250;
        }
        $results["data"] = $orderwxinfo ;
        if($orderwxinfo["trade_type"]){
            $_POST["paymentchannelcode"] = $orderwxinfo["trade_type"];
        }

        // 生成文件
        $filename = "wx/".$order_id.".txt";
        $content = json_encode($results,JSON_UNESCAPED_UNICODE);
        self::createFileLog($filename,$content);

        return $results ;

    }

    /**
     * @param string $file
     * @param string $content
     * @param string $type
     * 生成文件信息
     */
    public static function createFileLog($file='',$content='',$type=""){

        $basefile = APP_PATH."/data/payinfo/".$file ;
        $basedir = dirname($basefile);
        if(!file_exists($basedir)){
          mkdir($basedir,0777);
        }
        if(!file_exists($basefile)){
         touch($basefile);
        }
        $myfile = fopen($basefile, "w");
        fwrite($myfile, $content);
        fclose($myfile);
        return true ;
    }

    /**
     * @param array $param
     *
     * 微信查询订单接口信息
     */
    public static function wxqueryorderbatch($param=[]){



    }

    /**
     * @param array $param
     * 支付订单查询接口信息
     */
    public static function alipayorderbatch($param=[]){

    }

   public static function  initinfos(){


       if (version_compare(PHP_VERSION, '5.3', '<'))
       {
           spl_autoload_register('framework_autoload');
       }
       else
       {
           spl_autoload_register('framework_autoload', true, true);
       }

       if (function_exists('__autoload'))
       {
           // Be polite and ensure that userland autoload gets retained
           spl_autoload_register('__autoload');
       }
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
    public function processOrderDeposit($notify_row)
    {
        // 数组
            $order_id = $notify_row['order_id'];

            //判断是否(DOT)分割的多条订单,合并支付
            $order_id_row = explode(',', $order_id);

            $paid_order_id_row = array();

                $time = time();

                //订单信息

                $Consume_TradeModel = new Consume_TradeModel();
                $trade_rows = $Consume_TradeModel->find(array('order_id'=>$order_id_row));



                $flag_row = array();

                //用户账户增加充值额度
                $trade_row = current($trade_rows);
                $user_id = $trade_row['buyer_id'];
                $user_nickname  = '';

                $deposit_row = [] ;
                $deposit_row["deposit_total_fee"] = array_sum(array_column( $trade_rows,"order_payment_amount")) ;
                $deposit_row["deposit_subject"] = $trade_row["trade_title"];
                $deposit_row["deposit_body"] = $trade_row["trade_title"];


                 $User_ResourceModel = new User_ResourceModel();
                // $user_res_row = $User_ResourceModel->getOne($user_id);

                $user_res_data = array();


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



                foreach ($trade_rows as $trade_row)
                {
                    $order_id = $trade_row['order_id'];

                    if ($trade_row && StateCode::ORDER_PAID_STATE_YES!=$trade_row['trade_is_paid'])
                    {
                        $seller_id = $trade_row['seller_id'];
                        $seller_nickname = '';

                        //当前订单需要支付额度
                        $trade_payment_amount = $trade_row['trade_payment_amount'];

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
                        if (StateCode::TRADE_TYPE_DEPOSIT != $trade_row['trade_type_id'])
                        {
                            $paid_order_id_row[] = $order_id;
                        }
                    }
                }



                try {


                    if ($flag_row && is_ok($flag_row))
                    {

                        if ($paid_order_id_row)
                        {
                            //远程服务器订单更改放入
                            $flag_row[] = Order_BaseModel::getInstance()->setPaidYes($paid_order_id_row);
                        }

                        return is_ok($flag_row);
                    }
                    else
                    {
                        return false;
                    }

                }catch (Exception $e){
                    return false;
                }




    }

    /**
     * CURL POST 请求
     * @param $url
     * @param $param
     * @return bool|string
     */
    public static function curlMethodResponse($url, $param = null, $header = array(), $is_post = true) {
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_TIMEOUT, 10);                   //
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);             // 返回数据不直接输出
        //头部
        if($header){
            curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
            curl_setopt($curl, CURLOPT_HEADER, 0);                 //返回response头部信息
        }

        //https
        if(substr($url, 0, 5) == 'https') {
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);     //SSL         报错时使用
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);     //SSL证书认证   报错时使用
        }

        if($is_post){
            curl_setopt($curl, CURLOPT_POST, true);                //post传输数据
            curl_setopt($curl, CURLOPT_POSTFIELDS, $param);              //post传输数据
        }else{
            curl_setopt($curl, CURLOPT_HTTPGET, 1);
        }

        $responseText  = curl_exec($curl);
        curl_close($curl);
        return $responseText;
    }



}