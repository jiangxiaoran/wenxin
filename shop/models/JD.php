<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     ye
 */
class JD
{

    const URL                     = '';                          //
    const HTTPS_DOMAIN_NAME       = 'https://bizapi.jd.com';     //
    const OAUTH2_METHOD_NAME      = '/oauth2';                   //token相关接口前缀
    const AREAAPI_METHOD_NAME     = '/api/area';                 //地址相关接口前缀
    const PRODUCTAPI_METHOD_NAME  = '/api/product';              //商品相关接口前缀
    const PRICEAPI_METHOD_NAME    = '/api/price';                //价格相关接口前缀
    const ORDERAPI_METHOD_NAME    = '/api/order';                //订单相关接口前缀
    const STOCKAPI_METHOD_NAME    = '/api/stock';                //库存相关接口前缀
    const AFTERAPI_METHOD_NAME    = '/api/afterSale';            //售后相关接口前缀
    const MESSAGE_METHOD_NAME     = '/api/message';            //信息推送接口前缀

    static $message = "";//消息
    static $success = "";
    static $resultCode = "";
    static $result = array();
   
   // 不兼容低版本php
    //const REQUEST_HEADER          = ["Content-Type"=>"application/x-www-form-urlencoded"]; //请求
    static $REQUEST_HEADER  = ["Content-Type"=>"application/x-www-form-urlencoded"]; //请求头

    /**
     * 获取Token
     */
    public static function getAccessToken(){
        $url                  = self::Oauth2Url('/accessToken');                              //请求url
        $header               = self::$REQUEST_HEADER;                                    //请求头

        $accessToken          = '';

        $time                 = time();
        $_thisDate            = date('Y-m-d H:i:s', $time);

        $clientSecret         = self::getClientSecret();
        $param                = array();                                                 //参数
        $param['grant_type']  = 'access_token';
        $param['client_id']   = self::getClientId();
        $param['username']    = self::getUserName();
        $password = self::getPassWord() ;
        $param['password']    = md5($password);
        $param['timestamp']   = $_thisDate;

        if($param['client_id'] && $param['password'] && $param['username']){
            try{
                // 生成token
                $param['sign']    = self::getSign($param['client_id'], $clientSecret, $param['username'], $param['password'], $param['grant_type'], $_thisDate);

                $param            = http_build_query($param);

                $responseText     = self::curlMethodResponse($url, $param, $header, true);   // 请求
                $accessToken      = self::HandleTokenData($responseText, $time);

            }catch (Exception $e){
                $ExceptionMsg        = array();
                $ExceptionMsg['msg'] = $e->getMessage();
                self::ErrorLogJd($e->getMessage(), 'JD_GET_ACCESS_EXCEPTION_TOKEN_ERROR');
            }

        }else{
            self::ErrorLogJd($param, 'JD_GET_ACCESS_TOKEN_ERROR');
        }


        return $accessToken;
    }


    /**
     * Token过期刷新token
     * @param string $refresh_token
     * @return string
     */
    public static function refreshAccessToken($refresh_token = ''){
        $url                          = self::Oauth2Url('/refreshToken');   //请求url
        $header                       = self::$REQUEST_HEADER;                       //请求头

        $accessToken                  = '';
        $time                         = time();

        if($refresh_token){
            $param                    = array();                                                       //参数
            $param['client_id']       = self::getClientId();
            $param['client_secret']   = self::getClientSecret();
            $param['refresh_token']   = $refresh_token;
            $responseText             = self::curlMethodResponse($url, $param, $header, true);   // 请求
            $accessToken              = self::HandleTokenData($responseText, $time);        //处理token 数据
        }

        return $accessToken;
    }

    /**
     * 处理返回的token数据
     */
    public static function HandleTokenData($responseText, $time){
        $accessToken      = '';
        $responseData     = json_decode($responseText, true);
        if($responseData['success']){
            //返回token
            $accessToken           = $responseData['result']['access_token'];      //token
            $expires_in            = $responseData['result']['expires_in'];        //86400 24小时有效期
            $refresh_token         = $responseData['result']['refresh_token'];     //token过期时用于刷新token
            $refresh_token_expires = $responseData['result']['refresh_token_expires'];     //token过期时用于刷新token
            //信息存入数据库
            $config_data     = array();
            $config_data['config_value']                  = $accessToken;              //token
            $config_data['config_token_expires']          = ($time + $expires_in);     //token到期时间
            $config_data['config_refresh_token']          = $refresh_token;            //用于刷新token
            $config_data['config_refresh_token_expires']  = $refresh_token_expires;    //refresh_token到期时间

            //修改token
            $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
            $config_key           = 'access_token';
            $Jingdong_ConfigModel->editAccessTokenMsg($config_key, $config_data);

        }else{
            $tokenMsg = array();
            $tokenMsg['info']  = '获取token失败';
            $tokenMsg['msg']   = $responseData['resultMessage'];
            $tokenMsg['code']  = $responseData['resultCode'];
            self::ErrorLogJd($tokenMsg, 'JD_GET_ACCESS_TOKEN_ERROR');
        }
        return $accessToken;
    }

    /**
     * 对接账号(由京东人员提供)
     */
    public static function getClientId(){

        $clientId = Jingdong_ConfigModel::getInstance()
            ->JdConfigValue('client_id');

        return trim($clientId);
    }

    /**
     * 对接账号密钥(由京东人员提供)
     */
    public static function getClientSecret(){
        $clientSecret = Jingdong_ConfigModel::getInstance()
            ->JdConfigValue('client_secret');
        return trim($clientSecret);
    }

    /**
     * 京东用户名
     */
    public static function getUserName(){
        $userName = Jingdong_ConfigModel::getInstance()
            ->JdConfigValue('user_name');;
        return trim($userName);
    }

    /**
     * 京东的密码，该字段需要把京东提供的密码进行32位md5加密，然后将结果转成小写进行传输。
     */
    public static function getPassWord(){
        $passWord = Jingdong_ConfigModel::getInstance()
            ->JdConfigValue('pass_word');;
        return trim($passWord);
    }


    /**
     * 京东PIN。必须是相同合同下的pin。
     */
    public static function getPin(){
        $pin = Jingdong_ConfigModel::getInstance()
            ->JdConfigValue('user_name');;
        return trim($pin);
    }

    /**
     * 签名
     */
    public static function getSign($client_id = null, $client_secret = null, $username = null, $password = null, $grant_type = null, $timestamp = null){
        $sign = '';

        if($client_id && $client_secret && $username && $password && $grant_type && $timestamp){

            $sign = $client_secret . $timestamp . $client_id . $username . $password . $grant_type . $client_secret;

            $sign = md5($sign);
            $sign = strtoupper($sign);
        }

        return $sign;
    }


    /**
     * 发起售后申请
     * @param array $params
     * @return array
     */
    public static function createAfsApply($params = array()){
        $data = array();
        $data['flag']        = false;
        $data['msg']         = '发起申请失败！';
        $data['resultCode']  = '';
        if(is_array($params) && $params) {
            $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
            $token                = $Jingdong_ConfigModel->getAccessToken();
            $header               = self::$REQUEST_HEADER;
            $url                  = self::AfterSaleUrl('/createAfsApply');
            $afsData              = array();
            $afsData['jdOrderId']                                = $params['jdOrderId'];
            $afsData['customerExpect']                           = 10;    //售后类型：退货(10)、换货(20)、维修(30)
            $afsData['questionDesc']                             = '';
            $afsData['isNeedDetectionReport']                    = 'true';
            $afsData['isHasPackage']                             = 'false';
            $afsData['packageDesc']                              = '0';
            $afsData['questionPic']                              = $params['return_item_image']; //问题描述图片.最多2000字符
            // 客户实体
            $afsData['asCustomerDto']['customerContactName']     = $params['da_name'];
            $afsData['asCustomerDto']['customerTel']             = $params['da_mobile'];
            $afsData['asCustomerDto']['customerMobilePhone']     = $params['da_mobile'];
            // 取件信息实体 asPickwareDto
            $afsData['asPickwareDto']['pickwareType']            = '4';
            $afsData['asPickwareDto']['pickwareProvince']        = $params['jd_provinceId'];
            $afsData['asPickwareDto']['pickwareCity']            = $params['jd_cityId'];
            $afsData['asPickwareDto']['pickwareCounty']          = $params['jd_countyId'];
            $afsData['asPickwareDto']['pickwareVillage']         = $params['jd_townId'];
            $afsData['asPickwareDto']['pickwareAddress']         = $params['address'];
            // 返件信息实体
            $afsData['asReturnwareDto']['returnwareType']        = '10';
            $afsData['asReturnwareDto']['returnwareProvince']    = $params['jd_provinceId'];
            $afsData['asReturnwareDto']['returnwareCity']        = '0';
            $afsData['asReturnwareDto']['returnwareCounty']      = '0';
            $afsData['asReturnwareDto']['returnwareVillage']     = '0';
            $afsData['asReturnwareDto']['returnwareAddress']     = $params['address'];
            //申请单明细
            $afsData['asDetailDto']['skuId']                     = $params['skuId'];
            $afsData['asDetailDto']['skuNum']                    = $params['skuNum'];

            $param                                               = array();
            $param['token']                                      = $token;
            $param['param']                                      = json_encode($afsData);
            $responseText  =  self::curlMethodResponse($url, $param, $header, true);   // 请求
            $responseData  = json_decode($responseText, true);

            if($responseData['resultCode'] === '0' && $responseData['success'])
            {
                $data['flag']        = true;
                $data['msg']         = '';
                $data['resultCode']  = '';
                    //退单成功
            }else{
                $data['flag']        = false;
                $data['msg']         = $responseData['resultMessage'];
                $data['resultCode']  = $responseData['resultCode'];
            }
        }
        return $data;
    }


    /**
     * 查询可售后商品
     * @param array $params param={"jdOrderId":40245152920,"skuId":800032}
     * @param array $params
     * @return bool
     */
    public static function getAvailableNumberComp($params = array()){
        $flag = false;
        if(is_array($params) && $params){
            $Jingdong_ConfigModel           = Jingdong_ConfigModel::getInstance();
            $token                          = $Jingdong_ConfigModel->getAccessToken();
            $header                         = self::$REQUEST_HEADER;
            $url                            = self::AfterSaleUrl('/getAvailableNumberComp');

            $param                          = array();
            $param['token']                 = $token;
            $param['param']                 = json_encode($params);

            $responseText                   = self::curlMethodResponse($url, $param, $header, true);   // 请求
            $responseData                   = json_decode($responseText, true);
            if($responseData['success']){
                $expect = self::getCustomerExpectComp($params, $token);   //查询是否支持退货
                if($expect){
                    $code = array_column($expect, 'code');
                    if(in_array(20, $code)){  //服务类型码：退货(10)、换货(20)、维修(30)
                        $flag = true;
                    }
                }
            }else{
              // 无效订单的原因
               
               $Product_JingDongModel = Product_JingDongModel::getInstance();
               $orderdetail = $Product_JingDongModel->getOrderInfo($params["jdOrderId"]);

               $result = $orderdetail["result"];
               if($result["orderState"] == 0){

                 self::$message = "京东平台订单已经取消";
                 return false ;
               }
               if($result["state"] == 2){
                
                  self::$message = "拒收订单";
                 return false ;
               }
               $jdOrderState = $result["jdOrderState"] ;
               switch( $jdOrderState){
                   case   1 :
                        self::$message = "新建订单";
                       return false ;
                        break;
                   case   2 :
                   case   3 :
                   case   4 :
                       self::$message = "等待支付";
                       return false ;
                   break;
                   case 5:
                         throw new Exception(__('订单暂停'));
                       self::$message = "订单暂停";
                       return false ;
                    break ;
                    default:
                    break ;
                }
            }
        }
        return $flag;
    }


    /**
     * 查询商品售后类型
     * @param array $params param={"jdOrderId":40245152920,"skuId":800032}
     * @param array $params
     * @return bool
     */
    public static function getCustomerExpectComp($params = array(), $token = ''){
        $result = array();
        if(is_array($params) && $params && $token){
            $Jingdong_ConfigModel           = Jingdong_ConfigModel::getInstance();
            $header                         = self::$REQUEST_HEADER;
            $url                            = self::AfterSaleUrl('/getCustomerExpectComp');

            $param                          = array();
            $param['token']                 = $token;
            $param['param']                 = json_encode($params);

            $responseText                   = self::curlMethodResponse($url, $param, $header, true);   // 请求
            $responseData                   = json_decode($responseText, true);
            if($responseData['success']){
                if(!is_array($responseData['result'])){
                    $result = $responseData;
                }
            }
        }
        return $result;
    }



    /**
     * 订单相关 - 提交订单至京东
     * @param null $order_id
     * @param array $order_info
     * @param array $skuNumInfo
     * @param array $user_address
     * @return array|bool
     */
    public static function submitOrderToJD($order_id = null, $order_row = array(),$skuNumInfo = array(), $user_address = array()){
        $data = array();

        if($order_id && $order_row && $skuNumInfo && $user_address){
            $Jingdong_ConfigModel           = Jingdong_ConfigModel::getInstance();
            $header                         = self::$REQUEST_HEADER;
            $url                            = self::OrderUrl('/submitOrder');

            $param                          = array();
            $param['token']                 = $Jingdong_ConfigModel->getAccessToken();
            $param['thirdOrder']            = $order_id;                             //第三方的订单单号，必须在100字符以内
            $param['sku']                   = json_encode($skuNumInfo);              //
            $param['name']                  = $user_address['ud_name'];              //收货人 - 姓名
            $param['province']              = $user_address['jd_provinceId'];        //收货人 - 省
            $param['city']                  = $user_address['jd_cityId'];            //收货人 - 市
            $param['county']                = $user_address['jd_countyId'];         //收货人 - 区
            $param['town']                  = (is_null($user_address['jd_townId']) || $user_address['jd_townId'] == '' ) ? 0 : $user_address['jd_townId'];            //收货人 - 街道
            $param['address']               = $user_address['address'];              //收货人 - 详细地址
            $param['mobile']                = $user_address['da_mobile'];            //收货人 - 手机号
//        $param['email']            = $user_address['da_email'];                //收货人 - 邮箱
            $param['email']                 = '123456@qq.com';                    //收货人 - 邮箱
            $param['remark']                = $order_row['remark'] ? $order_row['remark'] : '无' ;
            $param['invoiceState']          = $order_row['invoiceState']   ? (int)$order_row['invoiceState'] : (int)2; //开票方式(2为集中开票，4 订单完成后开票)
            $param['invoiceType']           = $order_row['invoiceType']    ? (int)$order_row['invoiceType'] : (int)3;  //发票类型（2增值税专用发票；3 电子票）当发票类型为2时，开票方式只支持2集中开票
            $param['selectedInvoiceTitle']  = $order_row['selectedInvoiceTitle'] ? (int)$order_row['selectedInvoiceTitle'] : 4;  //发票类型：4：个人，5：单位
            $param['companyName']           = $order_row['companyName']    ? $order_row['companyName'] : '';  //发票抬头  (如果selectedInvoiceTitle=5则此字段必须) 需regCompanyName跟此字段传递一致
            $param['invoiceContent']        = $order_row['invoiceContent'] ? (int)$order_row['invoiceContent'] : (int)1; //1:明细，100：大类
            $param['invoicePhone']          = $user_address['da_mobile'];     //收票人电话
            $param['regCompanyName']        = $order_row['regCompanyName'] ? $order_row['regCompanyName'] : '';   //专票资质公司名称
            $param['regCode']               = $order_row['regCode']        ? $order_row['regCode'] : '';          //专票资质纳税人识别号
            $param['paymentType']           = $order_row['paymentType']    ? (int)$order_row['paymentType'] : (int)4;   //预存款方式
            $param['isUseBalance']          = $order_row['isUseBalance']   ? (int)$order_row['isUseBalance'] : (int)1;   //使用余额paymentType=4时，此值固定是1 其他支付方式0
            $param['submitState']           = $order_row['submitState']    ? (int)$order_row['submitState'] : (int)0;  //是否预占库存，0是预占库存（需要调用确认订单接口），1是不预占库存，直接进入生产

            //提交订单
            $responseText                   = self::curlMethodResponse($url, $param, $header, true);   // 请求
            $responseData                   = json_decode($responseText, true);
            if($responseData['success']){
                $result = $responseData['result'];
                if(!is_array($result)){
                    $result = json_decode($responseData['result'], true);
                }
                //返回的数据
                $data['jdOrderId']          = $result['jdOrderId'];               //京东订单号
                $data['orderPrice']         = $result['orderPrice'];              //订单总金额（不包含运费）
                $data['freight']            = $result['freight'];                 //运费
                $data['orderNakedPrice']    = $result['orderNakedPrice'];         //订单未税金额
                $data['orderTaxPrice']      = $result['orderTaxPrice'];           //订单税额
                $data['sku']                = $result['sku'];                     //订单包含的商品信息列表 

                $Order_ThirdModel = Order_ThirdModel::getInstance();
                $third_row        = array();
                $third_row['order_id']             = $order_id;
                $third_row['is_jd_order']          = StateCode::JD_ORDER_YES;
                $third_row['third_order_id']       = $data['jdOrderId'];
                $third_row['order_total_money']    = $data['orderPrice'] + $data['freight'];
                $third_row['order_price']          = $data['orderPrice'];
                $third_row['freight']              = $data['freight'];
                $third_row['order_naked_price']    = $data['orderNakedPrice'];
                $third_row['order_tax_price']      = $data['orderTaxPrice'];
                $third_row['order_param']          = is_array($data['sku']) ? json_encode($data['sku']) : $data['sku'];
                $third_row['store_id']             = $order_row['store_id'];
                $third_row['buyer_user_id']        = $order_row['buyer_user_id'];

                $flag = $Order_ThirdModel->add($third_row);
                //如果存入本地失败 则走京东取消订单接口(暂时不走)
                if(!$flag){

                }
            }else{

                 if(isset($responseData["resultMessage"])){
                    self::$message = $responseData["resultMessage"];
                    self::$success = $responseData["success"];
                    self::$resultCode = $responseData["resultCode"];
                    self::$result = $responseData["result"];
                }
                self::ErrorLogJd($responseText, 'JD_SUBMIT_ORDER_ERROR');
            }
        }
        return $data ? $data : false;
    }


    /**
     * 订单相关 - 确认收货
     * @param string $token
     * @param string $jdOrderId
     * @return bool
     */
    public static function confirmReceived($token = '', $jdOrderId = ''){
        $flag = false;
        if($token && $jdOrderId){
            $header                    = self::$REQUEST_HEADER;
            $url                       = self::OrderUrl('/confirmReceived');
            $param                     = array();
            $param['token']            = $token;
            $param['jdOrderId']        = $jdOrderId;
            $text                      = JD::curlMethodResponse($url, $param, $header, true);
            $data                      = json_decode($text, true);

            $result                    = $data['result'];
            if($data['success'] && $data['resultCode'] == '0000'){
                $flag = true;
            }else{
//                if($data['resultCode'] == '3404'){throw  new Exception(__('订单号不存在！'));}
                self::ErrorLogJd($data, 'JD_CONFIRM_ORDER_ERROR');
            }
        }
        return $flag;
    }


    /**
     * 支付相关 - 查询余额
     * @param string $token
     * @return mixed
     */
     public static function getUnionBalance($token = ''){
         $balance                        = array();
         $balance['balance']             = 0;
         $balance['geious']              = array();
         if($token){
             $header                    = self::$REQUEST_HEADER;
             $url                       = self::PriceUrl('/getUnionBalance');
             $param                     = array();
             $param['token']            = $token;
             $param['pin']              = self::getPin();
             $param['type']             = '1,2';                 //账户余额类型 1：账户余额。 2：金采余额。
             $text                      = JD::curlMethodResponse($url, $param, $header, true);
             $data                      = json_decode($text, true);

             if($data['success']){
                 $result                = $data['result'];
                 $balance['balance']    = $result['balance']['remainLimit'];  //余额 int
                 $balance['geious']     = is_null($result['geious']) ? array() : $result['geious'];  //金彩余额信息 array
             }
         }

         return $balance;
     }


    /**
     * 支付相关 - 查询余额变动明细
     * @param string $token
     * @return mixed
     */
    public static function getBalanceDetail($token = '', $jdOrderId = '', $pageNum = 1, $pageSize = 20, $startDate = '', $endDate = ''){
        $result                        = array();
        if($token){
            $header                    = self::$REQUEST_HEADER;
            $url                       = self::PriceUrl('/getBalanceDetail');
            $param                     = array();
            $param['token']            = $token;
            if($pageNum)  {$param['pageNum']        = $pageNum;}
            if($pageSize) {$param['pageSize']       = $pageSize;}
            if($jdOrderId){$param['orderId']        = $jdOrderId;}
            if($startDate){$param['startDate']      = $startDate;}
            if($endDate)  {$param['endDate']        = $endDate;}

            $text                      = JD::curlMethodResponse($url, $param, $header, true);
            $data                      = json_decode($text, true);

            if($data['success']){
                $result                = $data['result'];
            }
        }

        return $result;
    }

    /**
     * 支付相关 - 下单成功支付失败的情况，可以调用此接口重新支付
     * @param string $token
     * @return mixed
     */
    public static function doPay($token = '', $jdOrderId = ''){
        $flag                          = false;
        if($token && $jdOrderId){
            $header                    = self::$REQUEST_HEADER;
            $url                       = self::PriceUrl('/doPay');
            $param                     = array();
            $param['token']            = $token;
            $param['dOrderId']         = $jdOrderId;

            $text                      = JD::curlMethodResponse($url, $param, $header, true);
            $data                      = json_decode($text, true);
            $result                    = $data['result'];
            // 京东支付订单日志
            Zero_Log::log("r5=" . json_encode($data), 'jdpayInfo', Zero_Log::INFO);
            if($data['success']){
                $flag                  = true;
            }else{
                if($data['resultCode'] == '3404'){  //订单已支付, 请勿重复支付！
                    $flag                  = true;
                }
            }
        }

        return $flag;
    }

    /**
     * 地址详情转换京东地址编码
     * @param string $detailed_address
     * @return array
     */
    public static function getJDAddressFromAddress($detailed_address = ''){
        $address = array();

        if($detailed_address){
            $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();

            $header               = self::$REQUEST_HEADER;
            $url                  = self::AreaUrl('/getJDAddressFromAddress');
            $param     = array();
            $param['token']       = $Jingdong_ConfigModel->getAccessToken();
            $param['address']     = $detailed_address;

            $responseText         = self::curlMethodResponse($url, $param, $header, true);   // 请求
            $responseData         = json_decode($responseText, true);

            if($responseData['success']){
                $result      = $responseData['result'];
                //ID
                $address['nationId']            = $result['nationId'];       //国家
                $address['provinceId']          = $result['provinceId'];     //省
                $address['cityId']              = $result['cityId'];         //市
                $address['countyId']            = $result['countyId'];       //区
                $address['townId']              = $result['townId'];         //镇/街道
                //名字
                $address['nation']              = $result['nation'];       //国家
                $address['province']            = $result['province'];     //省
                $address['city']                = $result['city'];         //市
                $address['county']              = $result['county'];       //区
                $address['town']                = $result['town'];         //镇/街道
                //拼接 另town有可能时null所以需要判断
                $town = is_null($result['town']) ? '' : $result['town'];
                $address['detailed']            = $result['nation'] . $result['province'] . $result['city'] . $result['county'] . $town;
                $address['detailed_address']    = $detailed_address;
            }
        }

        return $address;
    }

    /**
     * 查询推送信息 - 默认价格变动信息
     * @param $type
     */
    public static function messageGet($type = Product_JingDongModel::MESSAGE_TYPE_PRODUCT_PRICE){
        $result               = array();
        $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
        $token                = $Jingdong_ConfigModel->getAccessToken();
        if($token){
            $header               = self::$REQUEST_HEADER;
            $url                  = self::MessageUrl('/get');
            $param     = array();
            $param['token']       = $token;
            $param['type']        = (string)$type;
            $responseText         = self::curlMethodResponse($url, $param, $header, true);   // 请求
            $responseData         = json_decode($responseText, true);
            if($responseData['success']){
                $result           = $responseData['result'];
            }
        }

        return $result;
    }

    // 删除消息推送
    public static  function messageDel($messid=''){
        $result = array();
         if($messid){

         }else{
            return $result ;
         }

        $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
        $token                = $Jingdong_ConfigModel->getAccessToken();
        if($token){
            $header               = self::$REQUEST_HEADER;
            $url                  = self::MessageUrl('/del');
            $param     = array();
            $param['token']       = $token;
            $param['id']        = (string)$messid;
            $responseText         = self::curlMethodResponse($url, $param, $header, true);   // 请求
            $responseData         = json_decode($responseText, true);
            if($responseData['success']){
                $result           = $responseData['result'];
            }
        }
        return $result;
    }
    
    
    /**
     * 获取商品不同类型数据公共方法
     * @param $method
     */
    public static function commonGetProductDataMethod($method = '', $param = array()){
        $result               = array();
        if($param && $method){
            $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
            $header               = self::$REQUEST_HEADER;
            $url                  = self::ProductUrl($method);

            $param['token']       = $Jingdong_ConfigModel->getAccessToken();
            $responseText         = self::curlMethodResponse($url, $param, $header, true);   // 请求
            $responseData         = json_decode($responseText, true);

            //返回成功
            if($responseData['success']){
                $result = $responseData['result'];
            }
        }
        return $result;
    }






    /**
     * 获取TOKEN请求方法
     * @param $method
     * @return string
     */
    public static function Oauth2Url($method){
       return self::HTTPS_DOMAIN_NAME . self::OAUTH2_METHOD_NAME . $method;
    }

    /**
     * 获取地址信息请求方法
     * @param $method
     * @return string
     */
    public static function AreaUrl($method){
        return self::HTTPS_DOMAIN_NAME . self::AREAAPI_METHOD_NAME . $method;
    }

    /**
     * 获取商品信息请求方法
     * @param $method
     * @return string
     */
    public static function ProductUrl($method){
        return self::HTTPS_DOMAIN_NAME . self::PRODUCTAPI_METHOD_NAME . $method;
    }

    /**
     * 获取商品价格/支付信息请求方法
     * @param $method
     * @return string
     */
    public static function PriceUrl($method){
        return self::HTTPS_DOMAIN_NAME . self::PRICEAPI_METHOD_NAME . $method;
    }


    /**
     * 获取订单信息请求方法
     * @param $method
     * @return string
     */
    public static function OrderUrl($method){
        return self::HTTPS_DOMAIN_NAME . self::ORDERAPI_METHOD_NAME . $method;
    }

    /**
     * 获取库存信息请求方法
     * @param $method
     * @return string
     */
    public static function StockUrl($method){
        return self::HTTPS_DOMAIN_NAME . self::STOCKAPI_METHOD_NAME . $method;
    }


    /**
     * 获取售后信息请求方法
     * @param $method
     * @return string
     */
    public static function AfterSaleUrl($method){
        return self::HTTPS_DOMAIN_NAME . self::AFTERAPI_METHOD_NAME . $method;
    }

    /**
     * 信息推送请求方法
     * @param $method
     * @return string
     */
    public static function MessageUrl($method){
        return self::HTTPS_DOMAIN_NAME . self::MESSAGE_METHOD_NAME . $method;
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
        if(empty($header)){
            $header = self::$REQUEST_HEADER;
        }

        curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
        curl_setopt($curl, CURLOPT_HEADER, 0);                 //返回response头部信息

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


    /**
     * 错误日志
     * @param array $error_str
     * @param string $file_name
     * @return bool
     */
    public static function ErrorLogJd($error_param = array(), $file_name = 'JD_ERROR_COMMON'){
        if(is_array($error_param) && $error_param){

            $error_str = '';

            ksort($error_param);
            foreach ($error_param as $key=>$val){
                $error_str .= $key . '='. $val . '&';
            }

            $error_str = rtrim($error_str, '&');

            Zero_Log::log($error_str,  $file_name, Zero_Log::INFO);
        }
        return true;
    }

}