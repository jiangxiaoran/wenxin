<?php
if (!defined('ROOT_PATH')) {
    exit('No Permission');
}


// 银联的sdk
//require_once LIB_PATH.'/Api/yinlianpay/utils/Log.php';
include(LIB_PATH.'/Api/yinlianpay/utils/Requests.php');

Requests::register_autoloader();
include(LIB_PATH.'/Api/yinlianpay/utils/Cache.php');

include(LIB_PATH.'/Api/yinlianpay/utils/Tools.php');
include(LIB_PATH.'/Api/yinlianpay/utils/Requests/Hooker.php');
include(LIB_PATH.'/Api/yinlianpay/utils/Requests/Hooks.php');
include(LIB_PATH.'/Api/yinlianpay/utils/Requests/Cookie/Jar.php');
include(LIB_PATH.'/Api/yinlianpay/utils/Requests/IRI.php');
include(LIB_PATH.'/Api/yinlianpay/utils/Requests/IDNAEncoder.php');
include(LIB_PATH.'/Api/yinlianpay/utils/Requests/Transport.php');
include(LIB_PATH.'/Api/yinlianpay/utils/Requests/Transport/cURL.php');
include(LIB_PATH.'/Api/yinlianpay/utils/Requests/Response.php');
include(LIB_PATH.'/Api/yinlianpay/utils/Requests/Utility/CaseInsensitiveDictionary.php');
include(LIB_PATH.'/Api/yinlianpay/utils/Requests/Exception.php');

include(LIB_PATH.'/Api/yinlianpay/utils/Requests/Response/Headers.php');
include(LIB_PATH.'/Api/yinlianpay/utils/Requests/Cookie.php');


/**
 * @author  
 */
class Payment_UniPay implements Payment_Interface
{
    public $notifyUrl;
    public $returnUrl;
   
    // 扫码付款接口   
    //  测试地址 https://qr-test2.chinaums.com/netpay-route-server/api/
    //  生产地址  https://qr.chinaums.com/netpay-route-server/api/
    //                             https://qr.chinaums.com/netpay-route-server/api/
    public $gatewayQrcodeUrl    = 'https://qr.chinaums.com/netpay-route-server/api/';
    
    // 测试地址  http://58.247.0.18:29015/v1/token/access
    // 生产地址 https://api-mop.chinaums.com/v1/token/access
    public $getwapytoken = "http://58.247.0.18:29015/v1/token/access";

    // 退款接口信
    public $refund = "http://58.247.0.18:29015/v1/netpay/bills/refund";
    // 新版的退款请求参数信息
    // 测试地址 https://qr-test2.chinaums.com/netpay-route-server/api/
    // 正式地址信 https://qr.chinaums.com/netpay-route-server/api/
    
    public $refundcommon = "https://qr.chinaums.com/netpay-route-server/api/";
    

    // h5测试接口地址信
    // h5  生产接口地址信息  https://qr.chinaums.com/netpay-portal/webpay/pay.do
    //  测试地址  https://qr-test2.chinaums.com/netpay-portal/webpay/pay.do
    public $h5Url = "https://qr.chinaums.com/netpay-portal/webpay/pay.do";




    // 银联的公众号支付接口地址信息
    // 生成地址信息https://qr.chinaums.com/netpay-portal/webpay/pay.do
    // 测试地址信息 https://qr-test2.chinaums.com/netpay-portal/webpay/pay.do
     public $commonUrl = "https://qr.chinaums.com/netpay-portal/webpay/pay.do";

     // 小程序的接口地址信
     // 生成地址信  https://qr.chinaums.com/netpay-route-server/api/
     // 正式地址 https://qr.chinaums.com/netpay-route-server/api/
     // 测试地址 https://qr-test2.chinaums.com/netpay-route-server/api/
     public $xcxurl = 'https://qr.chinaums.com/netpay-route-server/api/';

     // 银联商务的ap支付
     // 生产地址信息 https://qr.chinaums.com/netpay-route-server/api/
     // 测试地址 https://qr-test2.chinaums.com/netpay-route-server/api/
     public $appurl ='https://qr.chinaums.com/netpay-route-server/api/' ;


     // 银联的分账接口信息
     // 异步分账
     // 测试地址信息   https://qr-test2.chinaums.com/netpay-route-server/api/
     // 生产接口地址信息  https://qr.chinaums.com/netpay-route-server/api/
     public $fenzhangUrl = "https://qr.chinaums.com/netpay-route-server/api/";


     // 资金托管的分账接口信息
     
    public $fenzhangzijinUrl = "https://test-cloudpay.chinaums.com:29403/channel/Business/UnifyMulti/";




    // 查询的地址信息
    // 测试地址 https://qr-test2.chinaums.com/netpay-route-server/api/
    // 生产地址 https://qr.chinaums.com/netpay-route-server/api/
    public $queryUrl = "https://qr.chinaums.com/netpay-route-server/api/";   




    public $mid ;
    public $tid ;


    public $appId ;
    public $appKey ;
    public $sourceid ;
    public $md5key ;

     public $cache;

    public $msgId ;// 消息ID  原样返回 非必须填写
    public $msgSrc ; // 消息来源  必须填写字段


    public $result = array("status"=>200,"msg"=>"","data"=>array()); // 状态信息

    public $payment_channel_code = "unipay";


 
    public function __construct($payment_row = array(), $order_row = array()){

        $this->payment = $payment_row;
        $this->mid           = trim($payment_row['mid']);
        $this->tid   = trim($payment_row['tid']);
        $this->payment_channel_code = trim($payment_row['payment_channel_code']);
        
        $this->appId   = trim($payment_row['appId']);
        $this->appKey   = trim($payment_row['appKey']);
        $this->sourceid   = trim($payment_row['sourceid']);
        $this->md5key   = trim($payment_row['md5key']);
        $this->msgId   = trim($payment_row['msgSrcId']);
        $this->msgSrc   = trim($payment_row['msgSrc']);
        if($payment_row['subappid']){
            $this->subappid   = trim($payment_row['subappid']);
        }else{
            $this->subappid   = "";
        }
        



        $this->cache = new Cache();

        // pc扫码支付的通知地址信息
        $this->notifyUrl       = Zero_Registry::get('app_url') . "/api/payment/unipay/notify_url.php";
        $this->returnUrl       = Zero_Registry::get('app_url') . "/api/payment/unipay/return_url.php";
        // h5支付的通知地址信
        
        $this->notifyh5Url       = Zero_Registry::get('app_url') . "/api/payment/unipay/notifyh5_url.php";
        $this->returnh5Url       = Zero_Registry::get('app_url') . "/api/payment/unipay/returnh5_url.php";

        // 银联的 支付宝
        $this->notifyh5aliyUrl       = Zero_Registry::get('app_url') . "/api/payment/unipay/notifyh5aliy_url.php";
        $this->returnh5aliyUrl       = Zero_Registry::get('app_url') . "/api/payment/unipay/returnh5aliy_url.php";
 
        // 银联的微信端
        $this->notifyh5wxUrl       = Zero_Registry::get('app_url') . "/api/payment/unipay/notifyh5wx_url.php";
        $this->returnh5wxUrl       = Zero_Registry::get('app_url') . "/api/payment/unipay/returnh5wx_url.php";


        // 微信公众号的支付方式
        
        $this->notifyWxcommonUrl       = Zero_Registry::get('app_url') . "/api/payment/unipay/notifyWxcommon_url.php";
        $this->returnWxcommonUrl       = Zero_Registry::get('app_url') . "/api/payment/unipay/returnWxcommon_url.php";

        // 微信小程序的回调地址信息
        
        $this->notifyWxxcxUrl       = Zero_Registry::get('app_url') . "/api/payment/unipay/notifyWxxcx_url.php";
        $this->returnWxxcxUrl       = Zero_Registry::get('app_url') . "/api/payment/unipay/returnWxxcx_url.php";

        // app的回调地址信息
        
        $this->notifyapUrl       = Zero_Registry::get('app_url') . "/api/payment/unipay/notifyapp_url.php";
        $this->returnappUrl       = Zero_Registry::get('app_url') . "/api/payment/unipay/returnapp_url.php";


    }

     // 获取系统支付渠道编码
    public function getPaymentChannelCode(){
       return $this ->payment_channel_code;
    }
    // 设置支付渠道编码
    public function setPaymentChannelCode($code=""){
        if($code){
            $this ->payment_channel_code = $code ;
        }
    }

    public function pay($order_row = array())
    {
        

        if($order_row["unipaytype"] == "unipay"){
              $vY833 = $this->unipay_pc($order_row);
              return $vY833  ; 
        }elseif($order_row["unipaytype"] == "unipayh5"){
             
              $vY833 = $this->unipayFrive($order_row);
              return $vY833  ; 

        }elseif($order_row["unipaytype"] == "unipaywxxcx"){
              
              $vY833 = $this->unipayWxxcx($order_row);
              return $vY833  ; 
        }elseif($order_row["unipaytype"] == "unipayapp"){
              $vY833 = $this->unipayApp($order_row);
              return $vY833  ; 
        }elseif($order_row["unipaytype"] == "unipayappaliy"){
              $vY833 = $this->unipayApp($order_row);
              return $vY833  ; 
        }elseif($order_row["unipaytype"] == "unipayappwx"){
              $vY833 = $this->unipayApp($order_row);
              return $vY833  ; 
        }elseif($order_row["unipaytype"] == "unipaycommon"){
              $vY833 = $this->unipayCimmon($order_row);
              return $vY833  ; 
        }elseif($order_row["unipaytype"] == "unipayh5alipay"){
              $vY833 = $this->unipayFriveAlipay($order_row);
              return $vY833  ; 
        }elseif($order_row["unipaytype"] == "unipayh5wx"){
              $vY833 = $this->unipayFriveWx($order_row);
              return $vY833  ; 
        }



        
    }
    
    
    // 根据银联要求生成单号
    public function createMerOrderId($msgId ="",$order_id=""){
        
        $merOrderId = "" ;
              // 生成商户订单号信息
        $order_id = explode("-",$order_id);
        $order_id = implode("",$order_id) ;
        $order_id = str_replace("DD","",$order_id);
       // $merOrderId =  $msgId.$order_id.date("His",time()).rand(10,99)."D"   ;

        $merOrderId =  $msgId.$order_id.rand(10,99)."D"   ;

        return $merOrderId ;
    }


    




    
    /**
     * 银联的app支付功能
     * @return [type] [description]
     */
    public function  unipayApp($order_row){
       
        $mid =  $this->mid   ;
        $tid =  $this->tid   ;
        $url = $this -> appurl ;
        $msgId =  $this->msgId   ;
        $msgSrc =  $this->msgSrc   ;
        $subappid =  $this->subappid   ;
       
        
        $Authorization = "" ;//  报文头，认证内容 字符串

        $param = array();
        $param["msgSrc"] =  $msgSrc  ;  // 消息来源  必须填写字段

        
        $payment_channel_code_sub = $order_row["unipaytype"] ;

        $billno = "";

        if($payment_channel_code_sub == "unipayappwxxcx"){
           $param["msgType"] = "wx.appPreOrder"   ; 
           $param["tradeType"] = "APP" ; // 交易类型  
           $billno ="1";
        }
        if($payment_channel_code_sub == "unipayappwx"){
          // $param["msgType"] = "wx.unifiedOrder"   ;  
           $param["tradeType"] = "APP" ; // 交易类型  
           $param["msgType"] = "wx.appPreOrder"   ; 
           // $param["subAppId"] = "wxca180d43d8ac5fac" ;

           $param["subAppId"] = $subappid ;

           //$param["msgType"] = "wx.appPreOrde"   ; 
           //$param["subAppId"] = "wx0d59b7fd8b6dcf99" ;

           $billno ="2"; 
        }
        if($payment_channel_code_sub == "unipayappaliy"){
           $param["msgType"] = "trade.precreate"   ;  

           $billno ="3"; 
        }
        if($payment_channel_code_sub == "unipayapp"){
           $param["msgType"] = "uac.appOrder"   ;  

           $billno ="3"; 
        }
         if($payment_channel_code_sub == "unipayappapple"){
           $param["msgType"] = "applepay.order"   ; 

           $billno ="5";  
        }



        /***
            微信（app跳转小程序支付）
            wx.appPreOrder  （存量商户需改为新的msgType）
            微信（直连）
            wx.unifiedOrder
            支付宝：
            trade.precreate
            全民付：
            qmf.order
            银联云闪付（走银联全渠道）：
            uac.appOrder

            ApplePay支付：
            applepay.order
        ****/

        $param["requestTimestamp"] = date("Y-m-d H:i:s",time())  ;  // 报文请求时间
        // 生成商户订单号信息
       
        $merOrderId = $this -> createMerOrderId($msgId,$order_row["order_id"])  ;
        $param["merOrderId"] = $merOrderId ;  // 商户订单号


        $param["mid"] = $mid  ; // 商户号
        $param["tid"] = $tid  ; // 终端号

        //$param["subAppId"] = ""  ; // 微信子商户appId

        
        $param["instMid"] = "APPDEFAULT"  ; // 业务类型 必须填写
        $param["totalAmount"] =$order_row["trade_payment_amount"] * 100    ; // 订单支付金额 

        $param["notifyUrl"] = $this->notifyapUrl ;  // 通知的url
        $param["showUrl"] = $this->returnappUrl ;  // 网页跳转地址

        // 分账处理的功能
        $unpayinfo = array();
        if($order_row["unipay_status"] == 1 ){
         // 开启分账的功能信息
        $param["asynDivisionFlag"] = "true"  ; // 异步分账标记
        $param["divisionFlag"] = "true"  ; // 分账标记
        $param["platformAmount"] = $order_row["plat_commission_fee"] * 100 ; // 平台商户分账金额
      
        $subOrders = array(); // 子订单信息
        foreach($order_row["storeAccount"] as $k=>$v){
            $subOrderItem = array();
            $subOrderItem["mid"] = $v["mid"] ;//  子商户 号
            $subOrderItem["totalAmount"] = $v["store_amount"] * 100 ; // 子商户 分账金 额
            $subOrders[] =  $subOrderItem  ;
            
            // 供货商的资金信息
            $gongList = $v["gongList"] ;
            if($gongList && is_array($gongList)){
                foreach ($gongList as $gongk => $gongv) {
                    $subOrderItem = array();
                    $subOrderItem["mid"] = $gongv["mid"] ;//  子商户 号
                    $subOrderItem["totalAmount"] = $gongv["store_amount"] * 100 ; // 子商户 分账金 额
                    $subOrders[] =  $subOrderItem  ;
                }
            }

            // 记录一下分账信息
            $item  = array();
            $item["mid"] =  $v["mid"] ;
            $item["store_amount"] =  $v["store_amount"] ;
            $item["platMid"] =   $mid ;
            $item["platcommionm"] =   $v["plat_amount"]  ;
            $item["gongList"] =   $v["gongList"]  ;


            $unpayinfo[$order_row["order_id"]] =$item ;
        }
        $subOrders = json_encode($subOrders,JSON_UNESCAPED_UNICODE);
        $param["subOrders"] = $subOrders ;

        }



        if($order_row["unipay_status"] == "2"){
            // 资管分账模式
            
             // 开启分账的功能信息
                $param["divisionFlag"] = "true"  ; // 分账标记
                $param["platformAmount"] = 0 ; // 平台商户分账金额
               
                $subOrders = array(); // 子订单信息
                foreach($order_row["storeAccount"] as $k=>$v){
                        $subOrderItem = array();
                        $subOrderItem["mid"] = $v["mid"] ;//  子商户 号
                        $subOrderItem["totalAmount"] = $v["store_amount"] * 100 ; // 子商户 分账金 额
                        $subOrders[] =  $subOrderItem  ;
                        
                        // 供货商的资金信息
                        $gongList = $v["gongList"] ;
                        if($gongList && is_array($gongList)){
                            foreach ($gongList as $gongk => $gongv) {
                                $subOrderItem = array();
                                $subOrderItem["mid"] = $gongv["mid"] ;//  子商户 号
                                $subOrderItem["totalAmount"] = $gongv["store_amount"] * 100 ; // 子商户 分账金 额
                                $subOrders[] =  $subOrderItem  ;
                            }
                        }

                        // 记录一下分账信息
                        $item  = array();
                        $item["mid"] =  $v["mid"] ;
                        $item["store_amount"] =  $v["store_amount"] ;
                        $item["platMid"] =   $mid ;
                        $item["platcommionm"] =   $v["plat_amount"]  ;
                        $item["gongList"] =   $v["gongList"]  ;


                        $unpayinfo[$order_row["order_id"]] =$item ;
                }
                $subOrders = json_encode($subOrders,JSON_UNESCAPED_UNICODE);
                $param["subOrders"] = $subOrders ;

        }
      
        $param["signType"] = "SHA256" ; // 签名算法
        
       // $param["merchantUserId "] = ""  ; // 商户用户号 全名付下必须填写

        $param["sign"]  = $this ->encrypt_sha256($param) ;


        if($param["subOrders"] ){
            $param["subOrders"]  = json_decode($param["subOrders"],true);
        }
        $postData = $param ;


         $header = array('Content-Type'=>'application/json');
         $reqdata = json_encode($postData,JSON_UNESCAPED_UNICODE);


         if($payment_channel_code_sub == "unipayappwx"){
             //print_r($reqdata);
             //die ;
          
         }


         $content = Requests::post($url,$header,$reqdata);
         $payres = $content->body;


         
         if($payment_channel_code_sub == "unipayappwx"){

            //print_r($payres);
            //  die ;
         }


         $res = array();
         if($payres){
            $payres = json_decode($payres,true) ;
        }else{
           $res["status"] = 250 ;
           $res["msg"] =  "失败" ;
           return $res ;
        }

         $res = array();
         if($payres["errCode"] == "SUCCESS"){
             $res = array();
             $res["status"] = 200 ;
             $res["msg"] = "获取响应成功" ; 
             $res["data"]["billNo"] = $param["merOrderId"];
             $res["data"]["unpayinfo"] = $unpayinfo ; // 分账的信息
             $res["data"]["unipaytype"] =  $order_row["unipaytype"] ;
            
             $res["data"]["appPayRequest"] =  $payres["appPayRequest"] ;
             $res["data"]["seqId"] =  $payres["seqId"] ;
             $res["data"]["qrCode"] =  $payres["qrCode"] ;

         }else{
           $res["status"] = 250 ;
           $res["msg"] =$payres["errMsg"]   ;

         }

        return $res ;






    }

    /**
     * 微信小程序
     */

    public function  unipayWxxcx($order_row){


        
        $mid =  $this->mid   ;
        $tid =  $this->tid   ;
        $msgId =  $this->msgId   ;
        $msgSrc =  $this->msgSrc   ;
        $url = $this -> xcxurl ;



        
        $Authorization = "" ;//  报文头，认证内容 字符串

        $param = array();
       // $param["msgId"] =  $msgId  ;  // 消息ID  原样返回 非必须填写
        $param["msgSrc"] = $msgSrc  ;  // 消息来源  必须填写字段
       // $param["srcReserve"] = $order_row["order_id"] ; // 请求系统预留字段 非必须填写
        $param["msgType"] = "wx.unifiedOrder"   ;  
        //消息类型  支付宝H5支付：trade.h5Pay 微信H5支付：WXPay.h5Pay 银联在线无卡：qmf.h5Pay银联云闪付（走银联全渠道）uac.order

        $param["requestTimestamp"] = date("Y-m-d H:i:s",time())  ;  // 报文请求时间
        
        // 生成商户订单号信息
        $merOrderId = $this -> createMerOrderId($msgId,$order_row["order_id"])  ;

        $param["merOrderId"] = $merOrderId  ;  // 商户订单号
        $param["mid"] = $mid  ; // 商户号
        $param["tid"] = $tid  ; // 终端号
        $param["instMid"] = "MINIDEFAULT"  ; // 业务类型 必须填写
      //  $param["attachedData"] = ""  ; // 商户附加信息
     //   $param["orderDesc"] = $order_row["trade_desc"]   ;  // 订单描述
     //  $param["originalAmount"] =$order_row["trade_payment_amount"] * 100    ; // 订单原始金额  
        $param["totalAmount"] =$order_row["trade_payment_amount"] * 100    ; // 订单支付金额 

       // $expireTime = time() + 30 ;
      //  $param["expireTime"] = $expireTime  ;  // 订单 国过期时间
        $param["notifyUrl"] = $this->notifyWxxcxUrl ;  // 通知的url
        $param["returnUrl"] = $this->returnWxxcxUrl ;  // 网页跳转地址

 
      $param["signType"] = "SHA256" ; // 签名算法
     // $param["secureTransaction"] = false ; // 是否担保交易
     // $param["limitCreditCard"] = false ; // 是否需要限制信用卡支付
        // 分账处理的功能
        $unpayinfo = array();
        // $order_row["unipay_status"] = 0 ;
        if($order_row["unipay_status"] == 1 ){
         // 开启分账的功能信息
         $param["asynDivisionFlag"] = "true"  ; // 异步分账标记
        $param["divisionFlag"] = "true"  ; // 分账标记
        $param["platformAmount"] = $order_row["plat_commission_fee"] * 100 ; // 平台商户分账金额
        
        $subOrders = array(); // 子订单信息
        foreach($order_row["storeAccount"] as $k=>$v){
                        $subOrderItem = array();
                        $subOrderItem["mid"] = $v["mid"] ;//  子商户 号
                        $subOrderItem["totalAmount"] = $v["store_amount"] * 100 ; // 子商户 分账金 额
                        $subOrders[] =  $subOrderItem  ;
                        
                        // 供货商的资金信息
                        $gongList = $v["gongList"] ;
                        if($gongList && is_array($gongList)){
                            foreach ($gongList as $gongk => $gongv) {
                                $subOrderItem = array();
                                $subOrderItem["mid"] = $gongv["mid"] ;//  子商户 号
                                $subOrderItem["totalAmount"] = $gongv["store_amount"] * 100 ; // 子商户 分账金 额
                                $subOrders[] =  $subOrderItem  ;
                            }
                        }

                        // 记录一下分账信息
                        $item  = array();
                        $item["mid"] =  $v["mid"] ;
                        $item["store_amount"] =  $v["store_amount"] ;
                        $item["platMid"] =   $mid ;
                        $item["platcommionm"] =   $v["plat_amount"]  ;
                        $item["gongList"] =   $v["gongList"]  ;


                        $unpayinfo[$order_row["order_id"]] =$item ;


        }
        
       //  $subOrders = json_encode($subOrders,JSON_UNESCAPED_UNICODE);
        $subOrders = json_encode($subOrders,JSON_UNESCAPED_UNICODE);

        $param["subOrders"] = $subOrders ;

        }



        if($order_row["unipay_status"] == "2"){
            // 资管分账模式
            
             // 开启分账的功能信息
                $param["divisionFlag"] = "true"  ; // 分账标记
                $param["platformAmount"] = 0 ; // 平台商户分账金额
               
                $subOrders = array(); // 子订单信息
                foreach($order_row["storeAccount"] as $k=>$v){
                        $subOrderItem = array();
                        $subOrderItem["mid"] = $v["mid"] ;//  子商户 号
                        $subOrderItem["totalAmount"] = $v["store_amount"] * 100 ; // 子商户 分账金 额
                        $subOrders[] =  $subOrderItem  ;
                        
                        // 供货商的资金信息
                        $gongList = $v["gongList"] ;
                        if($gongList && is_array($gongList)){
                            foreach ($gongList as $gongk => $gongv) {
                                $subOrderItem = array();
                                $subOrderItem["mid"] = $gongv["mid"] ;//  子商户 号
                                $subOrderItem["totalAmount"] = $gongv["store_amount"] * 100 ; // 子商户 分账金 额
                                $subOrders[] =  $subOrderItem  ;
                            }
                        }

                        // 记录一下分账信息
                        $item  = array();
                        $item["mid"] =  $v["mid"] ;
                        $item["store_amount"] =  $v["store_amount"] ;
                        $item["platMid"] =   $mid ;
                        $item["platcommionm"] =   $v["plat_amount"]  ;
                        $item["gongList"] =   $v["gongList"]  ;


                        $unpayinfo[$order_row["order_id"]] =$item ;
                }
                $subOrders = json_encode($subOrders,JSON_UNESCAPED_UNICODE);
                $param["subOrders"] = $subOrders ;

        }
       
        $wechat_xcx_app_id = Base_ConfigModel::getConfig("wechat_xcx_app_id") ;
        $param["tradeType"] = "MINI" ;
        $param["subAppId"] =  $wechat_xcx_app_id ;
        $param["subOpenId"] =  s("openid") ;

       //  $param["sub_openid"] =  s("openid") ;
       

        //$param["sign"]  = $this ->h5sign($param) ;
        $param["sign"]  = $this ->encrypt_sha256($param) ;

         if($param["subOrders"] ){
            $param["subOrders"]  = json_decode($param["subOrders"],true);
        }
        $postData = $param ;
       

         $header = array('Content-Type'=>'application/json');
         $reqdata = json_encode($postData,JSON_UNESCAPED_UNICODE);
         

         $content = Requests::post($url,$header,$reqdata);
         $payres = $content->body;


       
         $res = array();
         if($payres){
            $payres = json_decode($payres,true) ;
        }else{
           $res["status"] = 250 ;
           $res["msg"] =  "失败" ;
           return $res ;
        }



         $res = array();
         if($payres["errCode"] == "SUCCESS"){
             $res = array();
             $res["status"] = 200 ;
             $res["msg"] = "获取响应成功" ; 
             $res["data"]["seqId"] = $payres["seqId"]  ;
             $res["data"]["billNo"] = $param["merOrderId"];
             $res["data"]["unpayinfo"] = $unpayinfo ; // 分账的信息
             $res["data"]["unipaytype"] =  $order_row["unipaytype"] ;
             $res["data"]["miniPayRequest"] =  $payres["miniPayRequest"] ;
           
             

         }else{
           $res["status"] = 250 ;
           $res["msg"] =$payres["errMsg"]   ;

         }

        return $res ;



         


    }

    public function unipayCimmon($order_row){
       

        

        $mid =  $this->mid   ;
        $tid =  $this->tid   ;
        $msgId =  $this->msgId   ;
        $msgSrc =  $this->msgSrc   ;
        $url = $this -> commonUrl ;

        
        $Authorization = "" ;//  报文头，认证内容 字符串

        $param = array();
       // $param["msgId"] =  $msgId  ;  // 消息ID  原样返回 非必须填写
        $param["msgSrc"] = $msgSrc  ;  // 消息来源  必须填写字段
       // $param["srcReserve"] = $order_row["order_id"] ; // 请求系统预留字段 非必须填写
        $param["msgType"] = "WXPay.jsPay"   ;  
        //消息类型  支付宝H5支付：trade.h5Pay 微信H5支付：WXPay.h5Pay 银联在线无卡：qmf.h5Pay银联云闪付（走银联全渠道）uac.order

        $param["requestTimestamp"] = date("Y-m-d H:i:s",time())  ;  // 报文请求时间
        
        // 生成商户订单号信息
        $merOrderId = $this -> createMerOrderId($msgId,$order_row["order_id"])  ;
        $param["merOrderId"] = $merOrderId  ;  // 商户订单号
        $param["mid"] = $mid  ; // 商户号
        $param["tid"] = $tid  ; // 终端号
        $param["instMid"] = "YUEDANDEFAULT"  ; // 业务类型 必须填写
      //  $param["attachedData"] = ""  ; // 商户附加信息
     //   $param["orderDesc"] = $order_row["trade_desc"]   ;  // 订单描述
     //  $param["originalAmount"] =$order_row["trade_payment_amount"] * 100    ; // 订单原始金额  
        $param["totalAmount"] =$order_row["trade_payment_amount"] * 100    ; // 订单支付金额 

       // $expireTime = time() + 30 ;
      //  $param["expireTime"] = $expireTime  ;  // 订单 国过期时间
        $param["notifyUrl"] = $this->notifyWxcommonUrl ;  // 通知的url
        $param["returnUrl"] = $this->returnWxcommonUrl ;  // 网页跳转地址


      $param["signType"] = "SHA256" ; // 签名算法
     // $param["secureTransaction"] = false ; // 是否担保交易
     // $param["limitCreditCard"] = false ; // 是否需要限制信用卡支付
        // 分账处理的功能
        $unpayinfo = array();
        // $order_row["unipay_status"] = 0 ;
        if($order_row["unipay_status"] == 1 ){
         // 开启分账的功能信息
         $param["asynDivisionFlag"] = "true"  ; // 异步分账标记
        $param["divisionFlag"] = "true"  ; // 分账标记
        $param["platformAmount"] = $order_row["plat_commission_fee"] * 100 ; // 平台商户分账金额
        
        $subOrders = array(); // 子订单信息
        foreach($order_row["storeAccount"] as $k=>$v){
                        $subOrderItem = array();
                        $subOrderItem["mid"] = $v["mid"] ;//  子商户 号
                        $subOrderItem["totalAmount"] = $v["store_amount"] * 100 ; // 子商户 分账金 额
                        $subOrders[] =  $subOrderItem  ;
                        
                        // 供货商的资金信息
                        $gongList = $v["gongList"] ;
                        if($gongList && is_array($gongList)){
                            foreach ($gongList as $gongk => $gongv) {
                                $subOrderItem = array();
                                $subOrderItem["mid"] = $gongv["mid"] ;//  子商户 号
                                $subOrderItem["totalAmount"] = $gongv["store_amount"] * 100 ; // 子商户 分账金 额
                                $subOrders[] =  $subOrderItem  ;
                            }
                        }

                        // 记录一下分账信息
                        $item  = array();
                        $item["mid"] =  $v["mid"] ;
                        $item["store_amount"] =  $v["store_amount"] ;
                        $item["platMid"] =   $mid ;
                        $item["platcommionm"] =   $v["plat_amount"]  ;
                        $item["gongList"] =   $v["gongList"]  ;


                        $unpayinfo[$order_row["order_id"]] =$item ;

        }
        
       //  $subOrders = json_encode($subOrders,JSON_UNESCAPED_UNICODE);
        $subOrders = json_encode($subOrders,JSON_UNESCAPED_UNICODE);

        $param["subOrders"] = $subOrders ;

        }



        if($order_row["unipay_status"] == "2"){
            // 资管分账模式
            
             // 开启分账的功能信息
                $param["divisionFlag"] = "true"  ; // 分账标记
                $param["platformAmount"] = 0 ; // 平台商户分账金额
               
                $subOrders = array(); // 子订单信息
                foreach($order_row["storeAccount"] as $k=>$v){
                        $subOrderItem = array();
                        $subOrderItem["mid"] = $v["mid"] ;//  子商户 号
                        $subOrderItem["totalAmount"] = $v["store_amount"] * 100 ; // 子商户 分账金 额
                        $subOrders[] =  $subOrderItem  ;
                        
                        // 供货商的资金信息
                        $gongList = $v["gongList"] ;
                        if($gongList && is_array($gongList)){
                            foreach ($gongList as $gongk => $gongv) {
                                $subOrderItem = array();
                                $subOrderItem["mid"] = $gongv["mid"] ;//  子商户 号
                                $subOrderItem["totalAmount"] = $gongv["store_amount"] * 100 ; // 子商户 分账金 额
                                $subOrders[] =  $subOrderItem  ;
                            }
                        }

                        // 记录一下分账信息
                        $item  = array();
                        $item["mid"] =  $v["mid"] ;
                        $item["store_amount"] =  $v["store_amount"] ;
                        $item["platMid"] =   $mid ;
                        $item["platcommionm"] =   $v["plat_amount"]  ;
                        $item["gongList"] =   $v["gongList"]  ;


                        $unpayinfo[$order_row["order_id"]] =$item ;
                }
                $subOrders = json_encode($subOrders,JSON_UNESCAPED_UNICODE);
                $param["subOrders"] = $subOrders ;

        }


        //$param["sign"]  = $this ->h5sign($param) ;
        $param["sign"]  = $this ->encrypt_sha256($param) ;
        $postData = $param ;
        $postData = http_build_query($postData, null, '&');
        $url_pay = $url."?".$postData ;


      
         $res = array();
         $res["status"] = 200 ;
         $res["msg"] = "获取支付地址信息" ; 
         $res["data"]["urlpay"] = $url_pay ;  // h5跳转的地址信
         $res["data"]["billNo"] = $param["merOrderId"]  ;
         $res["data"]["unpayinfo"] = $unpayinfo ; // 分账的信息
         $res["data"]["unipaytype"] =  $order_row["unipaytype"] ;

        return $res ;




    }
   
    /**
     * h5 接口下单
     */
    public function  unipayFrive($order_row){
       

        $mid =  $this->mid   ;
        $tid =  $this->tid   ;
        $msgId =  $this->msgId   ;
        $msgSrc =  $this->msgSrc   ;

        $url = $this -> h5Url ;

        
        $Authorization = "" ;//  报文头，认证内容 字符串

        $param = array();
       // $param["msgId"] =  $msgId  ;  // 消息ID  原样返回 非必须填写
        $param["msgSrc"] = $msgSrc  ;  // 消息来源  必须填写字段
       // $param["srcReserve"] = $order_row["order_id"] ; // 请求系统预留字段 非必须填写
        $param["msgType"] = "uac.order"   ;  
        //消息类型  支付宝H5支付：trade.h5Pay 微信H5支付：WXPay.h5Pay 银联在线无卡：qmf.h5Pay银联云闪付（走银联全渠道）uac.order

        $param["requestTimestamp"] = date("Y-m-d H:i:s",time())  ;  // 报文请求时间
        
        // 生成商户订单号信息
        $merOrderId = $this -> createMerOrderId($msgId,$order_row["order_id"])  ;
        $param["merOrderId"] = $merOrderId  ;  // 商户订单号
        $param["mid"] = $mid  ; // 商户号
        $param["tid"] = $tid  ; // 终端号
        $param["instMid"] = "H5DEFAULT"  ; // 业务类型 必须填写
      //  $param["attachedData"] = ""  ; // 商户附加信息
     //   $param["orderDesc"] = $order_row["trade_desc"]   ;  // 订单描述
     //  $param["originalAmount"] =$order_row["trade_payment_amount"] * 100    ; // 订单原始金额  
        $param["totalAmount"] =$order_row["trade_payment_amount"] * 100    ; // 订单支付金额 

       // $expireTime = time() + 30 ;
      //  $param["expireTime"] = $expireTime  ;  // 订单 国过期时间
        $param["notifyUrl"] = $this->notifyh5Url ;  // 通知的url
        $param["returnUrl"] = $this->returnh5Url ;  // 网页跳转地址

 
      $param["signType"] = "SHA256" ; // 签名算法
     // $param["secureTransaction"] = false ; // 是否担保交易
     // $param["limitCreditCard"] = false ; // 是否需要限制信用卡支付
        // 分账处理的功能
        $unpayinfo = array();
        // $order_row["unipay_status"] = 0 ;
        if($order_row["unipay_status"] == 1 ){
         // 开启分账的功能信息
         $param["asynDivisionFlag"] = "true"  ; // 异步分账标记
        $param["divisionFlag"] = "true"  ; // 分账标记
        $param["platformAmount"] = $order_row["plat_commission_fee"] * 100 ; // 平台商户分账金额
      
        $subOrders = array(); // 子订单信息
        foreach($order_row["storeAccount"] as $k=>$v){
                        $subOrderItem = array();
                        $subOrderItem["mid"] = $v["mid"] ;//  子商户 号
                        $subOrderItem["totalAmount"] = $v["store_amount"] * 100 ; // 子商户 分账金 额
                        $subOrders[] =  $subOrderItem  ;
                        
                        // 供货商的资金信息
                        $gongList = $v["gongList"] ;
                        if($gongList && is_array($gongList)){
                            foreach ($gongList as $gongk => $gongv) {
                                $subOrderItem = array();
                                $subOrderItem["mid"] = $gongv["mid"] ;//  子商户 号
                                $subOrderItem["totalAmount"] = $gongv["store_amount"] * 100 ; // 子商户 分账金 额
                                $subOrders[] =  $subOrderItem  ;
                            }
                        }

                        // 记录一下分账信息
                        $item  = array();
                        $item["mid"] =  $v["mid"] ;
                        $item["store_amount"] =  $v["store_amount"] ;
                        $item["platMid"] =   $mid ;
                        $item["platcommionm"] =   $v["plat_amount"]  ;
                        $item["gongList"] =   $v["gongList"]  ;


                        $unpayinfo[$order_row["order_id"]] =$item ;

        }
        
       //  $subOrders = json_encode($subOrders,JSON_UNESCAPED_UNICODE);
        $subOrders = json_encode($subOrders,JSON_UNESCAPED_UNICODE);

        $param["subOrders"] = $subOrders ;

        }


        if($order_row["unipay_status"] == "2"){
            // 资管分账模式
            
             // 开启分账的功能信息
                $param["divisionFlag"] = "true"  ; // 分账标记
                $param["platformAmount"] = 0 ; // 平台商户分账金额
               
                $subOrders = array(); // 子订单信息
                foreach($order_row["storeAccount"] as $k=>$v){
                        $subOrderItem = array();
                        $subOrderItem["mid"] = $v["mid"] ;//  子商户 号
                        $subOrderItem["totalAmount"] = $v["store_amount"] * 100 ; // 子商户 分账金 额
                        $subOrders[] =  $subOrderItem  ;
                        
                        // 供货商的资金信息
                        $gongList = $v["gongList"] ;
                        if($gongList && is_array($gongList)){
                            foreach ($gongList as $gongk => $gongv) {
                                $subOrderItem = array();
                                $subOrderItem["mid"] = $gongv["mid"] ;//  子商户 号
                                $subOrderItem["totalAmount"] = $gongv["store_amount"] * 100 ; // 子商户 分账金 额
                                $subOrders[] =  $subOrderItem  ;
                            }
                        }

                        // 记录一下分账信息
                        $item  = array();
                        $item["mid"] =  $v["mid"] ;
                        $item["store_amount"] =  $v["store_amount"] ;
                        $item["platMid"] =   $mid ;
                        $item["platcommionm"] =   $v["plat_amount"]  ;
                        $item["gongList"] =   $v["gongList"]  ;


                        $unpayinfo[$order_row["order_id"]] =$item ;
                }
                $subOrders = json_encode($subOrders,JSON_UNESCAPED_UNICODE);
                $param["subOrders"] = $subOrders ;

        }


        //$param["sign"]  = $this ->h5sign($param) ;
        $param["sign"]  = $this ->encrypt_sha256($param) ;


        $postData = $param ;
        $postData = http_build_query($postData, null, '&');
        $url_pay = $url."?".$postData ;

      
         $res = array();
         $res["status"] = 200 ;
         $res["msg"] = "获取支付地址信息" ; 
         $res["data"]["urlpay"] = $url_pay ;  // h5跳转的地址信
         $res["data"]["billNo"] = $param["merOrderId"]  ;
         $res["data"]["unpayinfo"] = $unpayinfo ; // 分账的信息
         $res["data"]["unipaytype"] =  $order_row["unipaytype"] ;

        return $res ;




    }


    /**
     * h5 接口下单  支付宝
     */
    public function  unipayFriveAlipay($order_row){
       
        
        $mid =  $this->mid   ;
        $tid =  $this->tid   ;
        $msgId =  $this->msgId   ;
        $msgSrc =  $this->msgSrc   ;

        $url = $this -> h5Url ;

        
        $Authorization = "" ;//  报文头，认证内容 字符串

        $param = array();
       // $param["msgId"] =  $msgId  ;  // 消息ID  原样返回 非必须填写
        $param["msgSrc"] = $msgSrc  ;  // 消息来源  必须填写字段
       // $param["srcReserve"] = $order_row["order_id"] ; // 请求系统预留字段 非必须填写
        $param["msgType"] = "trade.h5Pay"   ;  
        //消息类型  支付宝H5支付：trade.h5Pay 微信H5支付：WXPay.h5Pay 银联在线无卡：qmf.h5Pay银联云闪付（走银联全渠道）uac.order

        $param["requestTimestamp"] = date("Y-m-d H:i:s",time())  ;  // 报文请求时间
        
        // 生成商户订单号信息
        $merOrderId = $this -> createMerOrderId($msgId,$order_row["order_id"])  ;
        $param["merOrderId"] = $merOrderId  ;  // 商户订单号
        $param["mid"] = $mid  ; // 商户号
        $param["tid"] = $tid  ; // 终端号
        $param["instMid"] = "H5DEFAULT"  ; // 业务类型 必须填写
      //  $param["attachedData"] = ""  ; // 商户附加信息
     //   $param["orderDesc"] = $order_row["trade_desc"]   ;  // 订单描述
     //  $param["originalAmount"] =$order_row["trade_payment_amount"] * 100    ; // 订单原始金额  
        $param["totalAmount"] =$order_row["trade_payment_amount"] * 100    ; // 订单支付金额 

       // $expireTime = time() + 30 ;
      //  $param["expireTime"] = $expireTime  ;  // 订单 国过期时间
        $param["notifyUrl"] = $this->notifyh5aliyUrl ;  // 通知的url
        $param["returnUrl"] = $this->returnh5aliyUrl ;  // 网页跳转地址


 
      $param["signType"] = "SHA256" ; // 签名算法
     // $param["secureTransaction"] = false ; // 是否担保交易
     // $param["limitCreditCard"] = false ; // 是否需要限制信用卡支付
        // 分账处理的功能
        $unpayinfo = array();
        // $order_row["unipay_status"] = 0 ;
        if($order_row["unipay_status"] == 1 ){
         // 开启分账的功能信息
        $param["asynDivisionFlag"] = "true"  ; // 异步分账标记
        $param["divisionFlag"] = "true"  ; // 分账标记
        $param["platformAmount"] = $order_row["plat_commission_fee"] * 100 ; // 平台商户分账金额
       
        $subOrders = array(); // 子订单信息
        foreach($order_row["storeAccount"] as $k=>$v){
                         $subOrderItem = array();
                        $subOrderItem["mid"] = $v["mid"] ;//  子商户 号
                        $subOrderItem["totalAmount"] = $v["store_amount"] * 100 ; // 子商户 分账金 额
                        $subOrders[] =  $subOrderItem  ;
                        
                        // 供货商的资金信息
                        $gongList = $v["gongList"] ;
                        if($gongList && is_array($gongList)){
                            foreach ($gongList as $gongk => $gongv) {
                                $subOrderItem = array();
                                $subOrderItem["mid"] = $gongv["mid"] ;//  子商户 号
                                $subOrderItem["totalAmount"] = $gongv["store_amount"] * 100 ; // 子商户 分账金 额
                                $subOrders[] =  $subOrderItem  ;
                            }
                        }

                        // 记录一下分账信息
                        $item  = array();
                        $item["mid"] =  $v["mid"] ;
                        $item["store_amount"] =  $v["store_amount"] ;
                        $item["platMid"] =   $mid ;
                        $item["platcommionm"] =   $v["plat_amount"]  ;
                        $item["gongList"] =   $v["gongList"]  ;


                        $unpayinfo[$order_row["order_id"]] =$item ;


        }
        
       //  $subOrders = json_encode($subOrders,JSON_UNESCAPED_UNICODE);
        $subOrders = json_encode($subOrders,JSON_UNESCAPED_UNICODE);

        $param["subOrders"] = $subOrders ;

        }



        if($order_row["unipay_status"] == "2"){
            // 资管分账模式
            
             // 开启分账的功能信息
                $param["divisionFlag"] = "true"  ; // 分账标记
                $param["platformAmount"] = 0 ; // 平台商户分账金额
               
                $subOrders = array(); // 子订单信息
                foreach($order_row["storeAccount"] as $k=>$v){
                        $subOrderItem = array();
                        $subOrderItem["mid"] = $v["mid"] ;//  子商户 号
                        $subOrderItem["totalAmount"] = $v["store_amount"] * 100 ; // 子商户 分账金 额
                        $subOrders[] =  $subOrderItem  ;
                        
                        // 供货商的资金信息
                        $gongList = $v["gongList"] ;
                        if($gongList && is_array($gongList)){
                            foreach ($gongList as $gongk => $gongv) {
                                $subOrderItem = array();
                                $subOrderItem["mid"] = $gongv["mid"] ;//  子商户 号
                                $subOrderItem["totalAmount"] = $gongv["store_amount"] * 100 ; // 子商户 分账金 额
                                $subOrders[] =  $subOrderItem  ;
                            }
                        }

                        // 记录一下分账信息
                        $item  = array();
                        $item["mid"] =  $v["mid"] ;
                        $item["store_amount"] =  $v["store_amount"] ;
                        $item["platMid"] =   $mid ;
                        $item["platcommionm"] =   $v["plat_amount"]  ;
                        $item["gongList"] =   $v["gongList"]  ;


                        $unpayinfo[$order_row["order_id"]] =$item ;
                }
                $subOrders = json_encode($subOrders,JSON_UNESCAPED_UNICODE);
                $param["subOrders"] = $subOrders ;

        }


        //$param["sign"]  = $this ->h5sign($param) ;
        $param["sign"]  = $this ->encrypt_sha256($param) ;

        $postData = $param ;
        $postData = http_build_query($postData, null, '&');
        $url_pay = $url."?".$postData ;


      
         $res = array();
         $res["status"] = 200 ;
         $res["msg"] = "获取支付地址信息" ; 
         $res["data"]["urlpay"] = $url_pay ;  // h5跳转的地址信
         $res["data"]["billNo"] = $param["merOrderId"]  ;
         $res["data"]["unpayinfo"] = $unpayinfo ; // 分账的信息
         $res["data"]["unipaytype"] =  $order_row["unipaytype"] ;

        return $res ;



    }


    /**
     * h5 接口下单 微信
     */
    public function  unipayFriveWx($order_row){
       
        $mid =  $this->mid   ;
        $tid =  $this->tid   ;
        $msgId =  $this->msgId   ;
        $msgSrc =  $this->msgSrc   ;

        $url = $this -> h5Url ;

        
        $Authorization = "" ;//  报文头，认证内容 字符串

        $param = array();
       // $param["msgId"] =  $msgId  ;  // 消息ID  原样返回 非必须填写
        $param["msgSrc"] = $msgSrc  ;  // 消息来源  必须填写字段
       // $param["srcReserve"] = $order_row["order_id"] ; // 请求系统预留字段 非必须填写
        $param["msgType"] = "WXPay.h5Pay"   ;  
        //消息类型  支付宝H5支付：trade.h5Pay 微信H5支付：WXPay.h5Pay 银联在线无卡：qmf.h5Pay银联云闪付（走银联全渠道）uac.order

        $param["requestTimestamp"] = date("Y-m-d H:i:s",time())  ;  // 报文请求时间
        
        // 生成商户订单号信息
        $merOrderId = $this -> createMerOrderId($msgId,$order_row["order_id"])  ;
        $param["merOrderId"] = $merOrderId  ;  // 商户订单号
        $param["mid"] = $mid  ; // 商户号
        $param["tid"] = $tid  ; // 终端号
        $param["instMid"] = "H5DEFAULT"  ; // 业务类型 必须填写
      //  $param["attachedData"] = ""  ; // 商户附加信息
     //   $param["orderDesc"] = $order_row["trade_desc"]   ;  // 订单描述
     //  $param["originalAmount"] =$order_row["trade_payment_amount"] * 100    ; // 订单原始金额  
        $param["totalAmount"] =$order_row["trade_payment_amount"] * 100    ; // 订单支付金额 

       // $expireTime = time() + 30 ;
      //  $param["expireTime"] = $expireTime  ;  // 订单 国过期时间
        $param["notifyUrl"] = $this->notifyh5wxUrl ;  // 通知的url
        $param["returnUrl"] = $this->returnh5wxUrl ;  // 网页跳转地址

 

      $param["signType"] = "SHA256" ; // 签名算法
     // $param["secureTransaction"] = false ; // 是否担保交易
     // $param["limitCreditCard"] = false ; // 是否需要限制信用卡支付
        // 分账处理的功能
        $unpayinfo = array();
        // $order_row["unipay_status"] = 0 ;
        if($order_row["unipay_status"] == 1 ){
         // 开启分账的功能信息
         $param["asynDivisionFlag"] = "true"  ; // 异步分账标记
        $param["divisionFlag"] = "true"  ; // 分账标记
        $param["platformAmount"] = $order_row["plat_commission_fee"] * 100 ; // 平台商户分账金额
        
        $subOrders = array(); // 子订单信息
        foreach($order_row["storeAccount"] as $k=>$v){
                        $subOrderItem = array();
                        $subOrderItem["mid"] = $v["mid"] ;//  子商户 号
                        $subOrderItem["totalAmount"] = $v["store_amount"] * 100 ; // 子商户 分账金 额
                        $subOrders[] =  $subOrderItem  ;
                        
                        // 供货商的资金信息
                        $gongList = $v["gongList"] ;
                        if($gongList && is_array($gongList)){
                            foreach ($gongList as $gongk => $gongv) {
                                $subOrderItem = array();
                                $subOrderItem["mid"] = $gongv["mid"] ;//  子商户 号
                                $subOrderItem["totalAmount"] = $gongv["store_amount"] * 100 ; // 子商户 分账金 额
                                $subOrders[] =  $subOrderItem  ;
                            }
                        }

                        // 记录一下分账信息
                        $item  = array();
                        $item["mid"] =  $v["mid"] ;
                        $item["store_amount"] =  $v["store_amount"] ;
                        $item["platMid"] =   $mid ;
                        $item["platcommionm"] =   $v["plat_amount"]  ;
                        $item["gongList"] =   $v["gongList"]  ;


                        $unpayinfo[$order_row["order_id"]] =$item ;

        }
        
       //  $subOrders = json_encode($subOrders,JSON_UNESCAPED_UNICODE);
        $subOrders = json_encode($subOrders,JSON_UNESCAPED_UNICODE);

        $param["subOrders"] = $subOrders ;

        }



        if($order_row["unipay_status"] == "2"){
            // 资管分账模式
            
             // 开启分账的功能信息
                $param["divisionFlag"] = "true"  ; // 分账标记
                $param["platformAmount"] = 0 ; // 平台商户分账金额
               
                $subOrders = array(); // 子订单信息
                foreach($order_row["storeAccount"] as $k=>$v){
                        $subOrderItem = array();
                        $subOrderItem["mid"] = $v["mid"] ;//  子商户 号
                        $subOrderItem["totalAmount"] = $v["store_amount"] * 100 ; // 子商户 分账金 额
                        $subOrders[] =  $subOrderItem  ;
                        
                        // 供货商的资金信息
                        $gongList = $v["gongList"] ;
                        if($gongList && is_array($gongList)){
                            foreach ($gongList as $gongk => $gongv) {
                                $subOrderItem = array();
                                $subOrderItem["mid"] = $gongv["mid"] ;//  子商户 号
                                $subOrderItem["totalAmount"] = $gongv["store_amount"] * 100 ; // 子商户 分账金 额
                                $subOrders[] =  $subOrderItem  ;
                            }
                        }

                        // 记录一下分账信息
                        $item  = array();
                        $item["mid"] =  $v["mid"] ;
                        $item["store_amount"] =  $v["store_amount"] ;
                        $item["platMid"] =   $mid ;
                        $item["platcommionm"] =   $v["plat_amount"]  ;
                        $item["gongList"] =   $v["gongList"]  ;


                        $unpayinfo[$order_row["order_id"]] =$item ;
                }
                $subOrders = json_encode($subOrders,JSON_UNESCAPED_UNICODE);
                $param["subOrders"] = $subOrders ;

        }
        
  
       
       // $param["sceneType"] = "AND_WAP";
       // $param["sceneType"] = "AND_WAP";
       // $param["sceneType"] = "AND_WAP";

        //$param["sign"]  = $this ->h5sign($param) ;
        $param["sign"]  = $this ->encrypt_sha256($param) ;


       //  print_r(json_encode($param,JSON_UNESCAPED_UNICODE));
       // die ;


        $postData = $param ;
        $postData = http_build_query($postData, null, '&');
        $url_pay = $url."?".$postData ;
      
         $res = array();
         $res["status"] = 200 ;
         $res["msg"] = "获取支付地址信息" ; 
         $res["data"]["urlpay"] = $url_pay ;  // h5跳转的地址信
         $res["data"]["billNo"] = $param["merOrderId"]  ;
         $res["data"]["unpayinfo"] = $unpayinfo ; // 分账的信息
         $res["data"]["unipaytype"] =  $order_row["unipaytype"] ;

        return $res ;






    }


    public function unipay_pc($order_row)
    {   
        
        $mid =  $this->mid   ;
        $tid =  $this->tid   ;
        $msgId =  $this->msgId   ;
        $msgSrc =  $this->msgSrc   ;
        
        $Authorization = "" ;//  报文头，认证内容 字符串

        $param = array();
        $param["msgSrc"] = $msgSrc  ;  // 消息ID  原样返回 非必须填写
        $param["requestTimestamp"] = date("Y-m-d H:i:s",time())  ;  // 报文请求时间
        // $param["srcReserve"] = $order_row["order_id"] ; // 请求系统预留字段 非必须填写
        $param["msgType"] = "bills.getQRCode" ; 
        $param["mid"] =$mid  ;  // 商户号 必须填写
        $param["tid"] = $tid  ;  // 终端号 必须填写
        $param["instMid"] = "QRPAYDEFAULT"  ; // 业务类型 必须填写

         // 生成商户订单号信息
        $merOrderId = $this -> createMerOrderId($msgId,$order_row["order_id"])  ;

        $param["billNo"] = $merOrderId ;  // 账单号  重要 ，非必须填写
        $param["billDate"] = date("Y-m-d")  ; // 账单日期
       // $param["billDesc"] = $order_row["trade_desc"]  ;  // 账单表述，非必须填写
        $param["totalAmount"] = $order_row["trade_payment_amount"] * 100 ;  // 支付总金额 非需要填写 单位是分

        // 分账处理的功能
        $unpayinfo = array();
        if($order_row["unipay_status"] == 1 ){
                 // 开启分账的功能信息

                // 开启分账的功能信息
                $param["asynDivisionFlag"] = "true"  ; // 异步分账标记
                $param["divisionFlag"] = "true"  ; // 分账标记
                $param["platformAmount"] = $order_row["plat_commission_fee"] * 100 ; // 平台商户分账金额
               
                $subOrders = array(); // 子订单信息
                foreach($order_row["storeAccount"] as $k=>$v){
                        $subOrderItem = array();
                        $subOrderItem["mid"] = $v["mid"] ;//  子商户 号
                        $subOrderItem["totalAmount"] = $v["store_amount"] * 100 ; // 子商户 分账金 额
                        $subOrders[] =  $subOrderItem  ;
                        
                        // 供货商的资金信息
                        $gongList = $v["gongList"] ;
                        if($gongList && is_array($gongList)){
                            foreach ($gongList as $gongk => $gongv) {
                                $subOrderItem = array();
                                $subOrderItem["mid"] = $gongv["mid"] ;//  子商户 号
                                $subOrderItem["totalAmount"] = $gongv["store_amount"] * 100 ; // 子商户 分账金 额
                                $subOrders[] =  $subOrderItem  ;
                            }
                        }

                        // 记录一下分账信息
                        $item  = array();
                        $item["mid"] =  $v["mid"] ;
                        $item["store_amount"] =  $v["store_amount"] ;
                        $item["platMid"] =   $mid ;
                        $item["platcommionm"] =   $v["plat_amount"]  ;
                        $item["gongList"] =   $v["gongList"]  ;


                        $unpayinfo[$order_row["order_id"]] =$item ;


                }
                 $subOrders = json_encode($subOrders,JSON_UNESCAPED_UNICODE);
                 $param["subOrders"] = $subOrders ;
        }

        if($order_row["unipay_status"] == "2"){
            // 资管分账模式
            
             // 开启分账的功能信息
                $param["divisionFlag"] = "true"  ; // 分账标记
                $param["platformAmount"] = 0 ; // 平台商户分账金额
               
                $subOrders = array(); // 子订单信息
                foreach($order_row["storeAccount"] as $k=>$v){
                  

                        $subOrderItem = array();
                        $subOrderItem["mid"] = $v["mid"] ;//  子商户 号
                        $subOrderItem["totalAmount"] = $v["store_amount"] * 100 ; // 子商户 分账金 额
                        $subOrders[] =  $subOrderItem  ;
                        
                        // 供货商的资金信息
                        $gongList = $v["gongList"] ;
                        if($gongList && is_array($gongList)){
                            foreach ($gongList as $gongk => $gongv) {
                                $subOrderItem = array();
                                $subOrderItem["mid"] = $gongv["mid"] ;//  子商户 号
                                $subOrderItem["totalAmount"] = $gongv["store_amount"] * 100 ; // 子商户 分账金 额
                                $subOrders[] =  $subOrderItem  ;
                            }
                        }

                        // 记录一下分账信息
                        $item  = array();
                        $item["mid"] =  $v["mid"] ;
                        $item["store_amount"] =  $v["store_amount"] ;
                        $item["platMid"] =   $mid ;
                        $item["platcommionm"] =   $v["plat_amount"]  ;
                        $item["gongList"] =   $v["gongList"]  ;


                        $unpayinfo[$order_row["order_id"]] =$item ;





                }
                $subOrders = json_encode($subOrders,JSON_UNESCAPED_UNICODE);
                $param["subOrders"] = $subOrders ;

        }

   
        $param["notifyUrl"] = $this->notifyUrl ;  // 通知的url
        $param["returnUrl"] = $this->returnUrl ;  // 网页跳转地址
       
        $param["signType"] = "SHA256" ; // 签名算法

        // $param["systemId"] = ""; // 系统的id
        //$param["secureTransaction"] = false; //担保交易标志
        $param["walletOption"] = "MULTIPLE"; // 钱包选项

        $param["sign"]  = $this ->encrypt_sha256($param) ;
        
        if($param["subOrders"]){
            $param["subOrders"] =  json_decode( $param["subOrders"],true);
        }
       
        $postData = $param ;

        $postData = json_encode($postData,JSON_UNESCAPED_UNICODE);
        Zero_Log::log($postData, 'unipay_postData', Zero_Log::INFO);
        $header = array();
        $header["Content-Type"] = 'application/json' ;

        $url =  $this -> gatewayQrcodeUrl ;
        $content = Requests::post($url,$header,$postData);
        $payres =  $content->body;

    
        if($payres){
            $payres = json_decode($payres,true) ;
        }else{
           $res["status"] = 250 ;
           $res["msg"] =  "失败" ;

           return $res ;

        }
         


         $res = array();
         if($payres["errCode"] == "SUCCESS"){
           $res["status"] = 200 ;
           $res["msg"] = $payres["errMsg"] ; 
           $res["data"]["billQRCode"] = $payres["billQRCode"] ; // 二维码的链接地址信息
           $res["data"]["billNo"] = $payres["billNo"] ;
           $res["data"]["unpayinfo"] = $unpayinfo ; // 分账的信息
           $res["data"]["unipaytype"] =  $order_row["unipaytype"] ;


         }else{
           $res["status"] = 250 ;
           $res["msg"] =$payres["errMsg"] ;

         }
        $res['param'] = $param;
        return $res ;


    }

    public function getPayString($order_row)
    {       

      
    }

    public function getPayResult($param)
    {
       
    }

    public function verifyNotify()
    {
       
        
        // TODO: Implement verifyNotify() method.
    }


    // 银联的 h5的验证签名的功能
    public function verifyNotifyH5($param)
    {
       
       $sign = $param["sign"];
       $signType = $param["signType"];
       
       if($signType =="MD5"){
           $cursing =     $this ->  h5sign($param) ;
       }else{
         $cursing = $this ->encrypt_sha256($param);
       }
       

       if($cursing == $sign){
         return true ;
       }else{

        return false;
       }
        // TODO: Implement verifyNotify() method.
    }

    public function verifyReturn()
    {
        // TODO: Implement verifyReturn() method.
    }

    /**
     * 生成签名
     * @return 签名，本函数不覆盖sign成员变量，如要设置签名需要调用SetSign方法赋值
     */
    public function sign($parameter)
    {
        if($parameter){
        }else{
            return false ;
        }
        $parameter= array_filter($parameter);
        ksort($parameter);
        $buff = "";
        foreach ($parameter as $k => $v)
        {
            if($k != "sign" && $v != "" && !is_array($v)){
                $buff .= $k . "=" . $v . "&";
            }
        }
        $buff = trim($buff, "&");
        $string = $buff .$this->md5key ;
        $string = md5($string);
        $result = strtoupper($string);
        return $result;
    }
    
    // 去掉空格值
    public function  parseVal($parameter){

        if($parameter){
        }else{
            return array() ;
        }
        
        $res = array();
        foreach($parameter as $k=>$v){
            if(!is_array($v) && $v){
                $res[$k] = trim($v);
            }elseif(!is_array($v)  && $v >=0){
                $res[$k] = trim($v);
            }if(is_array($v)){
                // $res[$k] = $v;
            }
        }
        return $res ;

    }

    // shhas256签名
   public function encrypt_sha256($parameter)
    {
        
        $parameter = $this ->parseVal($parameter) ;
        if($parameter){
        }else{
            return false ;
        }
       // $parameter= array_filter($parameter);
        ksort($parameter);
        $buff = "";
        foreach ($parameter as $k => $v)
        {
            if($k != "sign" && $v != "" && !is_array($v)){
                $buff .= $k . "=" . $v . "&";
            }
        }
        $buff = trim($buff, "&");
        $string = $buff .$this->md5key ;

        $res = hash("sha256", $string);
        $res = strtoupper($res);
        return $res ;

    }

    /**
     * h5 的生成签名
     * @return 签名，本函数不覆盖sign成员变量，如要设置签名需要调用SetSign方法赋值
     */
    public function h5sign($parameter)
    {
        $parameter = $this ->parseVal($parameter) ;
        if($parameter){
        }else{
            return false ;
        }
        ksort($parameter);
        $buff = "";
        foreach ($parameter as $k => $v)
        {
            if($k != "sign" && $v != "" && !is_array($v)){
                $buff .= $k . "=" . $v . "&";
            }
        }
        $buff = trim($buff, "&");
        $string = $buff .$this->md5key ;
      
        $string = md5($string);
        $res = strtoupper($string);
        return $res;
    }




    public function request()
    {
        // TODO: Implement request() method.
    }
    
    /**
     * 得到同步返回数据  银联的h5信息
     *
     * @access public
     */
    public function getNotifyH5Data($notify_param)
    {   
         
      
        //插入充值记录, 如果同步数据没有,从订单数据中读取过来
        $notify_row = array();
        /*****
        $Consume_TradeCombineModel = Consume_TradeCombineModel::getInstance();
        $trade_combine = $Consume_TradeCombineModel->getOne($billNo);
        if ($trade_combine) {
            $notify_row["order_id"] = implode(",", $trade_combine["order_ids"]);
        } else {
            $notify_row["order_id"] =implode(",", $notify_param["order_ids"]);
        }
        *****/
        $notify_row["order_id"] =implode(",", $notify_param["order_ids"]);
        //$notify_row['order_id'] = $notify_param['out_trade_no'];
        $notify_row['deposit_trade_no'] = $notify_param['merOrderId']; // 账单号
        $notify_row['deposit_subject'] = "" ;
        $notify_row['deposit_body'] = "" ;
        //$notify_row['deposit_buyer_email']  = $notify_param['buyer_email'];
        $notify_row['deposit_gmt_create'] =  date("Y-m-d H:i:s",time());
        $notify_row['deposit_notify_type'] = "" ;
        $notify_row['deposit_quantity'] = '0';
        $notify_row['deposit_notify_time'] = $notify_param['createTime'];
        $notify_row['deposit_seller_id'] = 0 ;
        $notify_row['deposit_trade_status'] = $notify_param['status'];
        $notify_row['deposit_is_total_fee_adjust'] =  0;


    
        $totalAmount = $notify_param['totalAmount'] / 100  ;

        $notify_row['deposit_total_fee'] =  sprintf("%.2f", $totalAmount)  ;  // 订单总金额
        $notify_row['deposit_gmt_payment'] =  $notify_param['payTime'] ;
        //$notify_row['deposit_seller_email']  = $notify_param['seller_email'];
        $notify_row['deposit_gmt_close'] = '0000-00-00 00:00:00';
        $notify_row['deposit_price'] =  '0';
        $notify_row['deposit_buyer_id'] = 0 ;
        $notify_row['deposit_notify_id'] = 0 ;
        $notify_row['deposit_use_coupon'] =  '';
        $notify_row['deposit_payment_type'] = StateCode::PAYMENT_TYPE_ONLINE;

        $notify_row['deposit_extra_param'] =  json_encode($notify_param,JSON_UNESCAPED_UNICODE) ;
        $notify_row['deposit_service'] = '';
        $notify_row['deposit_sign_type'] = $notify_param['signType'] ;
        $notify_row['deposit_sign'] = $notify_param['sign']  ;

        //根据$notify_param['payment_type']  || $_REQUEST['service']可以判断其它类型
        $notify_row['payment_channel_id'] = $notify_param['payment_type']  ;

        return $notify_row;
    }




    /**
     * 得到同步返回数据
     *
     * @access public
     */
    public function getNotifyData($notify_param)
    {   
         
      
       //插入充值记录, 如果同步数据没有,从订单数据中读取过来
        $notify_row = array();
        $Consume_TradeCombineModel = Consume_TradeCombineModel::getInstance();
        $trade_combine = $Consume_TradeCombineModel->getOne($billNo);
        if ($trade_combine) {
            $notify_row["order_id"] = implode(",", $trade_combine["order_ids"]);
        } else {
            $notify_row["order_id"] =implode(",", $notify_param["order_ids"]);
        }

        //$notify_row['order_id'] = $notify_param['out_trade_no'];
        $notify_row['deposit_trade_no'] = $notify_param['billNo']; // 账单号
        $notify_row['deposit_subject'] = "" ;
        $notify_row['deposit_body'] = "" ;
        //$notify_row['deposit_buyer_email']  = $notify_param['buyer_email'];
        $notify_row['deposit_gmt_create'] =  date("Y-m-d H:i:s",time());
        $notify_row['deposit_notify_type'] = "" ;
        $notify_row['deposit_quantity'] = '0';
        $notify_row['deposit_notify_time'] = $notify_param['createTime'];
        $notify_row['deposit_seller_id'] = 0 ;
        $notify_row['deposit_trade_status'] = $notify_param['status'];
        $notify_row['deposit_is_total_fee_adjust'] =  0;


    
        $totalAmount = $notify_param['totalAmount'] / 100  ;

        $notify_row['deposit_total_fee'] =  sprintf("%.2f", $totalAmount)  ;  // 订单总金额
        $notify_row['deposit_gmt_payment'] =  $notify_param['payTime'] ;
        //$notify_row['deposit_seller_email']  = $notify_param['seller_email'];
        $notify_row['deposit_gmt_close'] = '0000-00-00 00:00:00';
        $notify_row['deposit_price'] =  '0';
        $notify_row['deposit_buyer_id'] = 0 ;
        $notify_row['deposit_notify_id'] = 0 ;
        $notify_row['deposit_use_coupon'] =  '';
        $notify_row['deposit_payment_type'] = StateCode::PAYMENT_TYPE_ONLINE;

        $notify_row['deposit_extra_param'] =  json_encode($notify_param,JSON_UNESCAPED_UNICODE) ;
        $notify_row['deposit_service'] = '';
        $notify_row['deposit_sign_type'] = $notify_param['signType'] ;
        $notify_row['deposit_sign'] = $notify_param['sign']  ;

        //根据$notify_param['payment_type']  || $_REQUEST['service']可以判断其它类型
        $notify_row['payment_channel_id'] = $notify_param['payment_type']  ;

        return $notify_row;


    }


    /**
     * 得到同步返回数据
     *
     * @access public
     */
    public function getReturnData($notify_param)
    {   
        //插入充值记录, 如果同步数据没有,从订单数据中读取过来
        $notify_row = array();

        $Consume_TradeCombineModel = Consume_TradeCombineModel::getInstance();
        $trade_combine = $Consume_TradeCombineModel->getOne($notify_param["out_trade_no"]);
        if ($trade_combine) {
            $notify_row["order_id"] = implode(",", $trade_combine["order_ids"]);
        } else {
            $notify_row["order_id"] = $notify_param["out_trade_no"];
        }

        //$notify_row['order_id'] = $notify_param['out_trade_no'];
        $notify_row['deposit_trade_no'] = $notify_param['transaction_id'];

        $notify_row['deposit_quantity']  = isset($notify_param['quantity']) ? $notify_param['quantity'] : '0';
        $notify_row['deposit_notify_time']  = date('Y-m-d H:i:s');
        $notify_row['deposit_seller_id']  = $notify_param['mch_id'];

        $notify_row['deposit_is_total_fee_adjust']  = isset($notify_param['is_total_fee_adjust']) ? $notify_param['is_total_fee_adjust'] : 0;
        $notify_row['deposit_total_fee']  = $notify_param['total_fee']/100;

        $notify_row['deposit_price']  =     isset($notify_param['cash_fee']) ? $notify_param['cash_fee']/100 : '0';
        $notify_row['deposit_buyer_id']  = $notify_param['openid'];
        $notify_row['deposit_payment_type'] = StateCode::PAYMENT_TYPE_ONLINE;

        $notify_row['deposit_service']     = isset($notify_param['trade_type']) ? $notify_param['trade_type'] : '';
        $notify_row['deposit_sign']         = isset($notify_param['sign']) ? $notify_param['sign'] : '';

        $notify_row['deposit_extra_param']         = encode_json($notify_param);

        //根据$notify_param['payment_type']  || $_REQUEST['service']可以判断其它类型
        $notify_row['payment_channel_id']   =$this->payment["payment_channel_id"];

        return $notify_row;

    }



    public function getConfig()
    {
        
    }

    public function getChannelId(){
       return $this->payment['payment_channel_id'];
    }

    /**
     * post 请求数据信息
    **/
    public function postUrl($url, $postData = false, $header = false) {
    $ch = curl_init($url);
    curl_setopt($ch,CURLOPT_HEADER,0);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); //返回数据不直接输出
   // curl_setopt($ch, CURLOPT_ENCODING, "gzip"); //指定gzip压缩
    //add header
    if(!empty($header)) {
       // curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
    }
    //add ssl support
    if(substr($url, 0, 5) == 'https') {
       // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);    //SSL 报错时使用
       // curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);    //SSL 报错时使用
    }
    //add 302 support
   // curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
   // curl_setopt($ch,CURLOPT_COOKIEFILE, $this->lastCookieFile); //使用提交后得到的cookie数据
    //add post data support
    
  //  $postData = http_build_query($postData, null, '&');
   // print_r($postData);
   // die ;
    

    curl_setopt($ch,CURLOPT_POST, 1);
    curl_setopt($ch,CURLOPT_POSTFIELDS, $postData);
    
    try {
        $content = curl_exec($ch); //执行并存储结果
    } catch (\Exception $e) {
        $this->_log($e->getMessage());
    }
    $curlError = curl_error($ch);
    if(!empty($curlError)) {
        $this->_log($curlError);
    }
    curl_close($ch);
    return $content;
    }


    /**
     * get请求数据信息
     */

    public function getUrl($url, $header = false) {
        $ch = curl_init($url);
        curl_setopt($ch,CURLOPT_HEADER,0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); //返回数据不直接输出
        curl_setopt($ch, CURLOPT_ENCODING, "gzip"); //指定gzip压缩
        //add header
        if(!empty($header)) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        }
        //add ssl support
        if(substr($url, 0, 5) == 'https') {
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);    //SSL 报错时使用
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);    //SSL 报错时使用
        }
        //add 302 support
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch,CURLOPT_COOKIEFILE, $this->lastCookieFile); //使用提交后得到的cookie数据
        try {
            $content = curl_exec($ch); //执行并存储结果
        } catch (\Exception $e) {
            $this->_log($e->getMessage());
        }
        $curlError = curl_error($ch);
        if(!empty($curlError)) {
            $this->_log($curlError);
        }
        curl_close($ch);
        return $content;
    }
    

    public function SHA256Hex($str){
    $re=hash('sha256', $str, true);
    return bin2hex($re);
    

    }

    // 处理客户端的请求数据信息
    
     public function execute($url,$data,$header){

            if($url){

            }else{
                die("url不能为空") ;
            }

        try{
         
            $header = array('Content-Type'=>'application/json');
           
            if($this->cache->getCache("token")==false){
                    $token = $this -> getToken();
                    $this->cache->setCache("token",$token);
            }else{
                    $token = $this->cache->getCache("token");
            }

            $header = array('Content-Type'=>'application/json',"Authorization"=>'OPEN-ACCESS-TOKEN AccessToken='.$token);
            $reqdata = json_encode($data,JSON_UNESCAPED_UNICODE);

            // $data = '{"data":'.$reqdata.'}';
            $content = Requests::post($url,$header,$reqdata);

         
            return $content->body;
        }catch (Exception $e){
            print_r('错误--'.$e);
            
        }
    }

    public  function getToken(){


        
        $appId = $this ->appId ;
        $appKey = $this ->appKey ;

        $url = $this ->getwapytoken ;


        $nonce = Tools::create_uuid();
        $timestamp = date("YmdHis",time());
        $str = $appId.$timestamp.$nonce.$appKey;
        $data = json_encode(array('appId'=>$appId,'appKey'=>$appKey,'nonce'=>$nonce,'signature'=>sha1($str),'timestamp'=>$timestamp));
      
        $response = Requests::post($url, array(
            'Content-Type'=>'application/json'
        ),$data);
        $jsonMap = json_decode($response->body,true);
        

        foreach($jsonMap as $key => $value){
            if($key=='accessToken'){
                return $value;
            }
        }
        return false;
    }
    
    
     // 去掉空格值
    public function  parseFenVal($parameter){

        if($parameter){
        }else{
            return array() ;
        }
        
        $res = array();
        foreach($parameter as $k=>$v){
            if(!is_array($v) && $v){
                $res[$k] = trim($v);
            }elseif(!is_array($v)  && $v >=0){
                $res[$k] = trim($v);
            }if(is_array($v)){
                // $res[$k] = $v;
            }
        }
        return $res ;

    }


    /**
     * 生成签名  分账签名
     * @return 签名，本函数不覆盖sign成员变量，如要设置签名需要调用SetSign方法赋值
     */
    public function fenzhang_sign($parameter)
    {  
        if($parameter){
        }else{
            return false ;
        }
        $parameter = $this ->parseFenVal($parameter) ;

        $singkey =  $this->md5key  ;
        ksort($parameter);
        $buff = "";
        foreach ($parameter as $k => $v)
        {
            if($k != "sign" && $v != "" && !is_array($v)){
                $buff .= $k . "=" . $v . "&";
            }
        }

        $buff = trim($buff, "&");
        $string = $buff .$singkey ;

        $privateKey = "";
        $result = $this -> getFenzhangSign($string,$privateKey);
    
        return $result;

    }


    public function getFenzhangSign($content, $privateKey){
       
        $key = openssl_get_privatekey($privateKey);
        openssl_sign($content, $signature, $key, "SHA256");
        openssl_free_key($key);
        $sign = base64_encode($signature);
        return $sign;
    }

    //验证 sha256WithRSA 签名
    public   function verifyFenzhang($content, $sign, $publicKey){
        $key = openssl_get_publickey($publicKey);
        $ok = openssl_verify($content,base64_decode($sign), $key, 'SHA256');
        openssl_free_key($openssl_public_key);
        return $ok;
    }


    // 通知银联商务处理清算
    // 中京的分账对接
    public  function   notifySettle(){
        
        #打印日志调试错误#

ini_set("display_errors", "On"); 
error_reporting(E_ALL | E_STRICT);


      
        $Order_BaseModel = new Order_BaseModel();
        $Order_DataModel = new Order_DataModel();
        $Order_InfoModel =  Order_InfoModel::getInstance() ;
        $Payment_StoreChannelModel = new Payment_StoreChannelModel();
        $Unipay_RecordModel = new Unipay_RecordModel();

        $Payment_ChannelModel = new Payment_ChannelModel();
        
        $payment_channel_code = "unipay";
        $config = $Payment_ChannelModel -> getChannelConfig($payment_channel_code) ;

    
          $transCode = $config["transCode"];  // 交易码
          $transCode = trim($transCode) ;
          $verNo = $config["verNo"] ;   // 版本号
          $verNo = trim($verNo) ;
          $channelId = $config["channelId"] ;   // 渠道号
          $channelId = trim($channelId) ;
          $groupId = $config["groupId"] ;   // 集团号
          $groupId = trim($groupId) ;

          if($transCode &&  $verNo && $channelId && $groupId){

          }else{
              return false ;
          }
        
        $url = "https://test-cloudpay.chinaums.com:29403/channel/Business/UnifyMulti/{$transCode}";



        $column_row = array();
        $column_row["status:IN"] = array('1','3'); // 待处理，以及处理失败的都查询出来处理
        $page = 1  ;
        $rows = 1 ; 
        $sort = array();
        $sort["uptime"] = "ASC" ;
        $order_rows  = $Unipay_RecordModel->getLists($column_row, $sort, $page, $rows);

     
        foreach($order_rows["items"] as $k=>$v){
              

              $messageHeader = array();
              $messageHeader["transCode"] = $transCode ; //  交易码  银联告诉
              $messageHeader["verNo"] = $verNo ;     // 版本号  银联告诉
              $messageHeader["srcReqDate"] = date("Ymd",time());  // 请求系统日期
              $messageHeader["srcReqTime"] = date("His",time());  // 请求系统时间 
              $messageHeader["srcReqId"] = $v["order_id"] ;  // 请求系统流水号   商城自行生成    以订单号为准
              $messageHeader["channelId"] = $channelId ;  // 渠道号  商户资金自主管理系统唯一识别入口
              $messageHeader["groupId"] = $groupId ;  // 集团号 集团接入商户自主管理系统的集团号 接入时候，公司分配

              $messageHeader["merNo"] = $v["mid"]  ; 
              $messageHeader["payAmt"] = $v["store_amount"] * 100  ;  //单位是分


              $signature = $this ->fenzhang_sign($messageHeader) ;
              $messageHeader["signature"] = $signature  ;  // 签名 银联告知商户的签名
              $reqdata = json_encode($messageHeader,JSON_UNESCAPED_UNICODE);



               $header = array();
               $header["Content-Type"] = "application/json" ;
               $content = Requests::post($url,$header,$reqdata);

               $response =  $content->body;

              if($response){
                    $response = json_decode($response,true) ;
              }else{
               // 如果接口没有数据信
                  $response = array();
                 // 发送求情失败了
                   $firow = array();
                   $firow["status"] = 3 ;
                   $Unipay_RecordModel-> edit($v["id"],$firow);
              }

               $respCode = $response["respCode"];
               if($respCode == 200){
                   // 成功
                   // 发送求情成功
                   $firow = array();
                   $firow["status"] = 2 ;
                   $Unipay_RecordModel-> edit($v["id"],$firow);
               }
                
                // 更新一下处理时间
                $firow = array();
                $firow["uptime"] = time() ;
                $firow["reqdata"] = json_encode($messageHeader); // 请求的数据信息
                $firow["resdata"] = $response ; // 接口相应的数据信息

                $Unipay_RecordModel-> edit($v["id"],$firow);

        }


        return  true ;


    }




     // 银联的分账对接信息
     // 
     public  function   notifyUnipaySettle(){
        
        #打印日志调试错误#

    //ini_set("display_errors", "On"); 
    //     error_reporting(E_ALL | E_STRICT);
        $unipay_status = 0 ;
        $Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
        //获取分账的配置信息
        // 查询银联的分账账号信息
        $where = array();
        $where["code"] = "yinlian";
        $plamptAccount = $Separate_BaseModel -> findOne($where);
        if($plamptAccount){
        }else{
            return  false ;
        }
        $unipay_status  = $plamptAccount["accounttype"] ;
        if($unipay_status == 1){

        }else{
            // 关闭银联的分账接口信息
            return false ;
        }



        
        $url = $this -> fenzhangUrl ;

      
        $Order_BaseModel = new Order_BaseModel();
        $Order_DataModel = new Order_DataModel();
        $Order_InfoModel =  Order_InfoModel::getInstance() ;
        $Payment_StoreChannelModel = new Payment_StoreChannelModel();
        $Unipay_RecordModel = new Unipay_RecordModel();

        $Payment_ChannelModel = new Payment_ChannelModel();
        
        $column_row = array();
        $column_row["status:IN"] = array('1','3'); // 待处理，以及处理失败的都查询出来处理
        $page = 1  ;
        $rows = 1 ; 
        $sort = array();
        $sort["uptime"] = "ASC" ;
        $order_rows  = $Unipay_RecordModel->getLists($column_row, $sort, $page, $rows);

     
        foreach($order_rows["items"] as $k=>$v){
              
              $unipaytype = $v["unipaytype"] ;

              $unipaytype = "unipay";
              $payment_channel_code = $unipaytype;
              $config = $Payment_ChannelModel -> getChannelConfig($payment_channel_code) ;

              
              if($config){

              }else{
               
                $reqdata = array();
                $reqdata["msg"] = "支付渠道配置信息错误".$unipaytype;
                $response = array();
                $firow = array();
                $firow["uptime"] = time() ;
                $firow["reqdata"] = json_encode($reqdata); // 请求的数据信息
                $firow["resdata"] = $response ; // 接口相应的数据信息
                $Unipay_RecordModel-> edit($v["id"],$firow);
                continue ;
              }
              $msgId = "";
              $msgSrc = "";
              $mid = "" ;
              $tid = "" ;
              $md5key = "";

              if($config["msgSrcId"]){
                  $msgId = trim($config["msgSrcId"]) ;
              }
              if($config["msgSrc"]){
                  $msgSrc = trim($config["msgSrc"]) ;
              }
              if($config["mid"]){
                  $mid = trim($config["mid"]) ;
              }
              if($config["tid"]){
                  $tid = trim($config["tid"]) ;
              }

              if($config["md5key"] ){
                $md5key = trim($config["md5key"]);
                $this->md5key  =  $md5key ;
             }
    

              if($msgId && $msgSrc && $mid && $tid && $md5key){

              }else{
                // 更新一下处理时间
                
                $reqdata = array();
                $reqdata["msg"] = "支付渠道配置信息错误".$unipaytype;
                $response = array();
                $firow = array();
                $firow["uptime"] = time() ;
                $firow["reqdata"] = json_encode($reqdata,JSON_UNESCAPED_UNICODE); // 请求的数据信息
                $firow["resdata"] = $response ; // 接口相应的数据信息
                $Unipay_RecordModel-> edit($v["id"],$firow);


                continue ;
              }

              $param = array();
              $param["msgSrc"] = $msgSrc ;
              $param["msgType"] = "subOrdersConfirm" ;
              $param["requestTimestamp"] = date("Y-m-d H:i:s",time()) ;
              $param["merOrderId"] = $v["billNo"]."0";
              $param["mid"] = $mid  ;
              $param["tid"] = $tid ;
              $param["platformAmount"] = $v["platcommionm"] * 100 ; // 单位是分

              $subOrders = array();
              $subOrdersItem = array();
              $subOrdersItem["mid"] = $v["mid"];
              $subOrdersItem["totalAmount"] = $v["store_amount"] * 100 ; // 单位是分

              $subOrders[] = $subOrdersItem;
              $subOrders = json_encode($subOrders,JSON_UNESCAPED_UNICODE);
              $param["subOrders"] = $subOrders ;
              $param["signType"] = "SHA256" ;
              $param["sign"]  = $this ->encrypt_sha256($param)  ;
          
             if($param["subOrders"] ){
                $param["subOrders"]  = json_decode($param["subOrders"],true);
              }

               $postData = $param ;
               $postData = json_encode($postData,JSON_UNESCAPED_UNICODE);

                $header = array();
                $header["Content-Type"] = 'application/json' ;
                $content = Requests::post($url,$header,$postData);
                $payres =  $content->body;


                if($payres){
                    $payres = json_decode($payres,true) ;
                }else{
                   
                    $reqdata = array();
                    $reqdata["msg"] = "接口数据超时没有数据信息".$unipaytype;
                    $reqdata["param"] = $param ;
                    $response = array();
                    $firow = array();
                    $firow["uptime"] = time() ;
                    $firow["reqdata"] = json_encode($reqdata,JSON_UNESCAPED_UNICODE); // 请求的数据信息
                    $firow["resdata"] = $response ; // 接口相应的数据信息
                    $Unipay_RecordModel-> edit($v["id"],$firow);

                   continue ;
                }

             $res = array();
             if($payres["errCode"] == "SUCCESS" && $payres["asynDivisionStatus"] == "success" ){
                   // 成功
                    $reqdata = array();
                    $reqdata["msg"] = "成功".$unipaytype;
                    $reqdata["param"] = $param ;


                   $response = $payres ;
                   $firow = array();
                   $firow["status"] = 2 ;
                   $firow["reqdata"] = json_encode($reqdata,JSON_UNESCAPED_UNICODE); // 请求的数据信息
                   $firow["resdata"] = $response ; // 接口相应的数据信息
                   $Unipay_RecordModel-> edit($v["id"],$firow);


             }else{ 
                    // 失败信息
                    $reqdata = array();
                    $reqdata["msg"] = "失败".$unipaytype;
                    $reqdata["param"] = $param ;
                    $response = $payres ;
                    $firow = array();
                    $firow["status"] = 3 ;
                    $firow["uptime"] = time() ;
                    $firow["reqdata"] = json_encode($reqdata,JSON_UNESCAPED_UNICODE); // 请求的数据信息
                    $firow["resdata"] = $response ; // 接口相应的数据信息
                    $Unipay_RecordModel-> edit($v["id"],$firow);


             }


    

        }


        return  true ;


    }



    /**
     * 退款处理
     * @return [type] [description]
     */
    public function  refund($option = array()){
        
        if($option["unipaytype"] == "unipay"){
          // pc端二维码吗的退款处理
           return  $this ->refundqrcode($option) ;
        }

        $returnUrl = $this -> refundcommon  ;
        $unipaytype = $option["unipaytype"] ; // 选择得支付方式，对应 paychaner里面的东西 coe

       
        if($unipaytype == "unipayapp" || $unipaytype == "unipayappaliy" || $unipaytype == "unipayappwx"){
          // app支付
           $unipaytype = "unipayapp" ;
        }
        $payment_channel_code = $unipaytype ;
        $Payment_ChannelModel = new Payment_ChannelModel();
        // 获取支付渠道使用的配置信息
        $config = $Payment_ChannelModel ->getChannelConfig($payment_channel_code) ;
        if($config){

        }else{
            $msg = "支付渠道配置信息错误".$option["unipaytype"] ;
            throw new Zero_Exception_Db(__($msg));
            return false ;
        }
        $mid ="";
        if($config["mid"] ){
           $mid = trim($config["mid"]);
        }
        $tid ="";
        if($config["tid"] ){
           $tid = trim($config["tid"]);
        }
        $msgId ="";
        if($config["msgId"] ){
           $msgId = trim($config["msgId"]);
        }
        $msgSrc ="";
        if($config["msgSrc"] ){
           $msgSrc = trim($config["msgSrc"]);
        }
        $md5key ="";
        if($config["md5key"] ){
           $md5key = trim($config["md5key"]);
           $this->md5key  =  $md5key ;
        }

        if($mid && $tid && $msgSrc && $md5key ){

        }else{
         
            $msg = "支付渠道配置信息错误" ;
            throw new Zero_Exception_Db(__($msg));
            return false ;
        }
        $unpayinfo = $option["unpayinfo"]  ;

     
        $param = array();
        // $param["msgId"] = ""; // 消息ID
        $param["msgSrc"] = $msgSrc ; // 消息ID
        $param["requestTimestamp"] =  date("Y-m-d H:i:s",time());
        $param["msgType"]  = "refund"; 
        $param["merOrderId"]  = $option["billno"]; 
        $param["mid"]  = $mid; // 商户号
        $param["tid"]  = $tid; // 终端号
        $param["instMid"]  = "YUEDANDEFAULT"; 
        $param["refundAmount"]  =$option["refundAmount"] * 100 ; // 要退货的金额 单位是分

         // 由于退款的金额是可以手动输入的
        // 按照比例退款处理
        $order_payment_amount = $option["order_payment_amount"] ; // 订单金额
        //计算退款比例
        $returncal = $option["refundAmount"] / $order_payment_amount ;

        $ifquan = 1; // 是否全额 1 不是  2 是
        if($returncal == 1 ){
            $ifquan = 2;
        }


        if($unpayinfo && is_array($unpayinfo)){

          
          // 平台佣金站交易尔的比例  佣金 / 订单交易
          $scale =  $unpayinfo["platcommionm"] /  $order_payment_amount  ;

           $platformAmount =  $scale * $option["refundAmount"] ;
           if($platformAmount>0){
             $platformAmount =  sprintf("%.2f", $platformAmount ) ;
           }else{
             $platformAmount = 0 ;
           }
           // 如果全额退款
           if($ifquan == 2){
             $platformAmount = 0 ;
           }
           // 如果开启了资管分账字符那么平台的是0
           if($option["unipay_status"] == "2"){
               $platformAmount = 0 ;
           }
           $allreturncomm = 0 ;
           // 订单启用了分账 
            $allreturncomm  += $platformAmount ;
            $param["platformAmount"]  = $platformAmount * 100;  // 平台商户退款金额
           
            $subOrders = array();
            $isdaili = 1 ;
            // 如果是供货商的就全额退款
            
            if(isset($unpayinfo["gongList"])){
                $gongList = $unpayinfo["gongList"];
                foreach($gongList as $gongk=>$gongv){
                    $subOrdersItem = array();
                    $subOrdersItem["mid"] = $gongv["mid"];  // 子商户号
                    $scale =  $gongv["store_amount"] /  $order_payment_amount  ;
                    $store_amount =  $scale * $option["refundAmount"] ;
                    $store_amount =  sprintf("%.2f", $store_amount ) ;

                    $allreturncomm  += $store_amount ;
                    $subOrdersItem["totalAmount"] = $store_amount * 100 ;   // 子商户分账金额

                    $subOrders[] = $subOrdersItem ;

                    $isdaili = 2 ;
                }
            }


            // 店铺退款的金额
            $store_amount = $option["refundAmount"] - $allreturncomm  ; 
            $store_amount =  sprintf("%.2f", $store_amount ) ;

            $subOrdersItem = array();
            $subOrdersItem["mid"] = $unpayinfo["mid"];  // 子商户号
            $subOrdersItem["totalAmount"] = $store_amount * 100 ;   // 子商户分账金额
            $subOrders[] = $subOrdersItem ;

            $subOrders = json_encode($subOrders,JSON_UNESCAPED_UNICODE);

            $param["subOrders"]  = $subOrders ; // 字订单号
            
            // 由于银联不支持上传两个商户号，退款就只能全额退款了
            if($isdaili == 2 ){
                unset($param["subOrders"]);
                unset($param["platformAmount"]);
                $param["refundAmount"]  = $order_payment_amount * 100 ; // 全额退款。没法，银联要求

            }

        }
        
        $param["signType"]  = "SHA256" ; // 字订单号
        $param["sign"]  = $this ->encrypt_sha256($param)  ;
        
        if($param["subOrders"] ){
            $param["subOrders"]  = json_decode($param["subOrders"],true);
        }
    
        $postData = $param ;
        $postData = json_encode($postData,JSON_UNESCAPED_UNICODE);

        $header = array();
        $header["Content-Type"] = 'application/json' ;
        $content = Requests::post($returnUrl,$header,$postData);
        $payres =  $content->body;


        if($payres){
            $payres = json_decode($payres,true) ;
        }else{
            $msg = "退款接口返回失败".$payres  ;
            throw new Zero_Exception_Db(__($msg));
            return false ;
        }

         $res = array();
         if($payres["errCode"] == "SUCCESS" && $payres["refundStatus"] == "SUCCESS" ){
           $res["status"] = 200 ;
           $res["msg"] = "退款成功"  ; 
           $res["data"]["merOrderId"] = $payres["merOrderId"] ; // 商户订单号
           $res["data"]["refundTargetOrderId"] = $payres["refundTargetOrderId"] ; //  目标系统退货订单号
           $res["data"]["refundStatus"] = $payres["refundStatus"] ; // 退款状态
           $res["data"]["refundAmount"] = $payres["refundAmount"] ; // 总退款金额
           $res["data"]["refundInvoiceAmount"] = $payres["refundInvoiceAmount"] ; // 实付部分退款金额

           $res["data"]["seqId"] = isset($payres["seqId"]) ? $payres["seqId"] : ""  ; // 平台流水号
           $res["data"]["targetOrderId"] = isset($payres["targetOrderId"]) ? $payres["targetOrderId"] : "" ; //  第三方订单号
           $res["data"]["billNo"] = isset($payres["billNo"]) ? $payres["billNo"] : "" ; // 账单号
           $res["data"]["refundOrderId"] = isset($payres["refundOrderId"]) ? $payres["refundOrderId"] : ""  ; // 退货订单号
           $res["data"]["yinRetype"] = "1" ; 

           $this->result =  $res ;

           return  true ;
         }else{
         
            $msg = "退款接口返回失败".$payres["errMsg"]     ;
            throw new Zero_Exception_Db(__($msg));
            return false ;

         }

      

    }




    
    /**
     * pc端扫码支付的退款处理
     * @return [type] [description]
     */
    public function  refundqrcode($option = array()){
        
        $returnUrl = $this -> refundcommon  ;
        $unipaytype = $option["unipaytype"] ; // 选择得支付方式，对应 paychaner里面的东西 coe


        $payment_channel_code = $unipaytype ;
        $Payment_ChannelModel = new Payment_ChannelModel();
        // 获取支付渠道使用的配置信息
        $config = $Payment_ChannelModel ->getChannelConfig($payment_channel_code) ;
        if($config){

        }else{
            $msg = "支付渠道配置信息错误".$option["unipaytype"] ;
            throw new Zero_Exception_Db(__($msg));
            return false ;
        }
        $mid ="";
        if($config["mid"] ){
           $mid = trim($config["mid"]);
        }
        $tid ="";
        if($config["tid"] ){
           $tid = trim($config["tid"]);
        }
        $msgId ="";
        if($config["msgId"] ){
           $msgId = trim($config["msgId"]);
        }
        $msgSrc ="";
        if($config["msgSrc"] ){
           $msgSrc = trim($config["msgSrc"]);
        }
        $md5key ="";
        if($config["md5key"] ){
           $md5key = trim($config["md5key"]);
           $this->md5key  =  $md5key ;
        }

        if($mid && $tid && $msgSrc && $md5key ){

        }else{
         
            $msg = "支付渠道配置信息错误" ;
            throw new Zero_Exception_Db(__($msg));
            return false ;
        }
        $unpayinfo = $option["unpayinfo"]  ;

     
        $param = array();
        // $param["msgId"] = ""; // 消息ID
        $param["msgSrc"] = $msgSrc ; // 消息ID
        $param["requestTimestamp"] =  date("Y-m-d H:i:s",time());
        $param["msgType"]  = "bills.refund"; 
        $param["billDate"]  = date("Y-m-d",time());
        $param["billNo"]  = $option["billno"]; 
        $param["mid"]  = $mid; // 商户号
        $param["tid"]  = $tid; // 终端号
        $param["instMid"]  = "QRPAYDEFAULT"; 
        $param["refundAmount"]  =$option["refundAmount"] * 100 ; // 要退货的金额 单位是分

          // 由于退款的金额是可以手动输入的
        // 按照比例退款处理
        $order_payment_amount = $option["order_payment_amount"] ; // 订单金额
        //计算退款比例
        $returncal = $option["refundAmount"] / $order_payment_amount ;

        $ifquan = 1; // 是否全额 1 不是  2 是
        if($returncal == 1 ){
            $ifquan = 2;
        }


        if($unpayinfo && is_array($unpayinfo)){


            // 平台佣金站交易尔的比例  佣金 / 订单交易
          $scale =  $unpayinfo["platcommionm"] /  $order_payment_amount  ;

           $platformAmount =  $scale * $option["refundAmount"] ;
           if($platformAmount>0){
             $platformAmount =  sprintf("%.2f", $platformAmount ) ;
           }else{
             $platformAmount = 0 ;
           }
           // 如果全额退款
           if($ifquan == 2){
             $platformAmount = 0 ;
           }
           // 如果开启了资管分账字符那么平台的是0
           if($option["unipay_status"] == "2"){
               $platformAmount = 0 ;
           }
           
           $allreturncomm = 0 ;
           // 订单启用了分账 
            $allreturncomm  += $platformAmount ;
            $param["platformAmount"]  = $platformAmount * 100;  // 平台商户退款金额
           
            $subOrders = array();
            $isdaili = 1 ;
            // 如果是供货商的就全额退款
            
            if(isset($unpayinfo["gongList"])){
                $gongList = $unpayinfo["gongList"];
                foreach($gongList as $gongk=>$gongv){
                    $subOrdersItem = array();
                    $subOrdersItem["mid"] = $gongv["mid"];  // 子商户号
                    $scale =  $gongv["store_amount"] /  $order_payment_amount  ;
                    $store_amount =  $scale * $option["refundAmount"] ;
                    $store_amount =  sprintf("%.2f", $store_amount ) ;

                    $allreturncomm  += $store_amount ;
                    $subOrdersItem["totalAmount"] = $store_amount * 100 ;   // 子商户分账金额

                    $subOrders[] = $subOrdersItem ;

                    $isdaili = 2 ;
                }
            }


            // 店铺退款的金额
            $store_amount = $option["refundAmount"] - $allreturncomm  ; 
            $store_amount =  sprintf("%.2f", $store_amount ) ;

            $subOrdersItem = array();
            $subOrdersItem["mid"] = $unpayinfo["mid"];  // 子商户号
            $subOrdersItem["totalAmount"] = $store_amount * 100 ;   // 子商户分账金额
            $subOrders[] = $subOrdersItem ;

            $subOrders = json_encode($subOrders,JSON_UNESCAPED_UNICODE);

            $param["subOrders"]  = $subOrders ; // 字订单号
            
            // 由于银联不支持上传两个商户号，退款就只能全额退款了
            if($isdaili == 2 ){
                unset($param["subOrders"]);
                unset($param["platformAmount"]);
                $param["refundAmount"]  = $order_payment_amount * 100 ; // 全额退款。没法，银联要求

            }


        }
        
        $param["signType"]  = "SHA256" ; // 字订单号
        $param["sign"]  = $this ->encrypt_sha256($param)  ;
          
        if($param["subOrders"] ){
            $param["subOrders"]  = json_decode($param["subOrders"],true);
        }
        $postData = $param ;
        $postData = json_encode($postData,JSON_UNESCAPED_UNICODE);

        $header = array();
        $header["Content-Type"] = 'application/json' ;
        $content = Requests::post($returnUrl,$header,$postData);
        $payres =  $content->body;

       

        if($payres){
            $payres = json_decode($payres,true) ;
        }else{
            $msg = "退款接口返回失败".$payres  ;
            throw new Zero_Exception_Db(__($msg));
            return false ;
        }

       
        
         $res = array();
         if($payres["errCode"] == "SUCCESS" && $payres["refundStatus"] == "SUCCESS" ){
           $res["status"] = 200 ;
           $res["msg"] = "退款成功"  ; 
           $res["data"]["merOrderId"] = $payres["merOrderId"] ; // 商户订单号
           
           $res["data"]["refundTargetOrderId"] = $payres["refundTargetOrderId"] ; //  目标系统退货订单号
           $res["data"]["refundStatus"] = $payres["refundStatus"] ; // 退款状态
           $res["data"]["refundAmount"] = $payres["refundAmount"] ; // 总退款金额
           $res["data"]["refundInvoiceAmount"] = $payres["refundInvoiceAmount"] ; // 实付部分退款金额

           $res["data"]["seqId"] = isset($payres["seqId"]) ? $payres["seqId"] : ""  ; // 平台流水号
           $res["data"]["targetOrderId"] = isset($payres["targetOrderId"]) ? $payres["targetOrderId"] : "" ; //  第三方订单号
           $res["data"]["billNo"] = isset($payres["billNo"]) ? $payres["billNo"] : "" ; // 账单号
           $res["data"]["refundOrderId"] = isset($payres["refundOrderId"]) ? $payres["refundOrderId"] : ""  ; // 退货订单号
           $res["data"]["yinRetype"] = "2" ; 



           $this->result =  $res ;
           return  true ;
         }else{
         
            $msg = "退款接口返回失败".$payres["errMsg"]     ;
            throw new Zero_Exception_Db(__($msg));
            return false ;

         }



    }

    public function getResult(){
        return  $this->result  ;
    }

    /**
     * 确认收货的地方，触发分账逻辑
     */
    public function  rsysparate($orderrow = array()){
           return true ;
           if($orderrow){

           }else{
            return true ;
           }
           $orderrow = array_values($orderrow);
           $orderrow = $orderrow[0] ;
           $order_id = $orderrow["order_id"] ;


           
           // 做一个分账的记录，然后触发分账的接口信息
            $Order_BaseModel = new Order_BaseModel();
            $Order_DataModel = new Order_DataModel();
            $Order_InfoModel =  Order_InfoModel::getInstance() ;
            $Payment_StoreChannelModel = new Payment_StoreChannelModel();
            $Unipay_RecordModel = new Unipay_RecordModel();
            $Order_ReturnModel = new Order_ReturnModel();


            $where = array();
            $where["order_id"]  =  $order_id  ;
           // $where["order_state_id"]  =  StateCode::ORDER_STATE_FINISH ; //  "2060";
            $where["order_is_paid"]  =  StateCode::ORDER_PAID_STATE_YES ; //  已经付款的;
            $where["unipayact"]  =  "1"; // 银联没有处理过的
            $where["payment_type:IN"]  = array(3,4);  // 选择银联支付的   // 1-微信  2-支付宝 3-银联-支付宝  4-银联-微信 

            $orderinfo = $Order_InfoModel->findOne($where);

            if($orderinfo){

            }else{
                return true ;
            }


            $Unipay_RecordModel->sql->startTransactionDb();
            
            $flag = true ;

            $order_id = $orderinfo["order_id"] ;
            $billNo  = $orderinfo["billno"] ;
            $unpayinfo = $orderinfo["unpayinfo"] ; // 银联的分账信息
            $payment_type = $orderinfo["payment_type"] ;
            $unipaytype = $orderinfo["unipaytype"] ;

           if($unpayinfo && $billNo  && $unipaytype){

           }else{
            
            $fildrow = array();
            $fildrow["unipayact"] = 2 ; // 已经处理 下次就不要在处理了
            $flag1 = $Order_InfoModel -> edit($orderinfo["order_id"],$fildrow) ;
            $flag  = $flag  && $flag1 ;

            // 没有着支付数据就不处理，信息不全
            return true ;
           }


           $where = array();
           $where["order_id"] = $order_id ;
           $orderBaseInfo = $Order_BaseModel -> findOne($where);
           $order_amount = $orderBaseInfo["order_payment_amount"] ;


           $where = array();
           $where["order_id"] = $order_id ;
           $where["return_state_id"] = StateCode::RETURN_PROCESS_RECEIPT_CONFIRMATION ;
           $returnList = $Order_ReturnModel -> find($where);
           $order_return_amount  = 0 ; // 退款完成的钱
           if($returnList){
             $order_return_amount =  array_sum(array_column($returnList,'return_refund_amount'));
           }

            // 应该分账的比
            $scale = ($order_amount -  $order_return_amount)/$order_amount ;



           
           $mid = $unpayinfo["mid"] ; // 商户的ID
           $store_amount = $unpayinfo["store_amount"] ; // 这边单子商户分到的钱
           $platMid = $unpayinfo["platMid"] ; // 平台商户号
           $platcommionm = $unpayinfo["platcommionm"] ; // 平台得到的佣金


           $record = array();
           $record["order_id"] =  $order_id ; // 唯一的  数据库中也要做一个唯一性处理
           $record["mid"] =  $mid ;
           $record["store_amount"] =  $store_amount * $scale ; // 单位是元
           $record["platMid"] =  $platMid ; 
           $record["platcommionm"] =  $platcommionm * $scale ;  // 单位是元
           $record["createtime"] =  time() ; // 创建时间
           $record["uptime"] =  time() ; // 更新时间
           $record["status"] = "1" ; // 状态1 待处理
           $record["billNo"] =  $billNo ; // 银联支付的单号信息

           
           $record["payment_type"] =  $payment_type ;
           $record["unipaytype"] =  $unipaytype ;   // 支付方式
           $record["order_amount"] =  $order_amount ;// 订单金额
           $record["order_return_amount"] = $order_return_amount ;// 订单的退款金额

           $where = array();
           $where["order_id"] =   $order_id ;
           $recordInfo = $Unipay_RecordModel -> find($where);
           if($recordInfo){
            
           }else{
               $flag1 = $Unipay_RecordModel -> add($record);
               $flag  = $flag  && $flag1 ;
           }
   
          $fildrow = array();
          $fildrow["unipayact"] = 2 ; // 已经处理 下次就不要在处理了
          $flag1 = $Order_InfoModel -> edit($order_id,$fildrow) ;
          $flag  = $flag  && $flag1 ;

            if ($flag && $Unipay_RecordModel->sql->commitDb())
            {
                        
            }
            else
            {
                $Unipay_RecordModel->sql->rollBackDb();
            }
            

            // 触发接口，分账请求
            
            // 是否开启分账  1 开启
            // $unipay_status = Base_ConfigModel::getConfig('unipay_status') ;

            $unipay_status = 0 ;
            $Separate_BaseModel = new Separate_BaseModel(); // 平台配置的分账账号
            //获取分账的配置信息
            // 查询银联的分账账号信息
            $where = array();
            $where["code"] = "yinlian";
            $plamptAccount = $Separate_BaseModel -> findOne($where);
            if($plamptAccount){
                $unipay_status  = $plamptAccount["accounttype"] ;
            }



            

            if($unipay_status == 1){
              // 开启银联的分账，使用银联的分账接口
              
                $param = array();
                $param["order_id"] =   $order_id ;

                $this -> notifyCorfirmUnipaySettle($param);

            }else{
              // 关闭了 使用银联的资金托管的功能
              $param = array();
              $param["order_id"] =   $order_id ;
              $this -> notifyZijinMgrUnipaySettle($param);

            }

           return  true ;

    }
    
    // 资金托管的账号分账流程信息
    
    public  function   notifyZijinMgrUnipaySettle($param = array()){
        
        #打印日志调试错误#

    //     ini_set("display_errors", "On"); 
    //     error_reporting(E_ALL | E_STRICT);
        
        $order_id = $param["order_id"];
        $url = $this -> fenzhangzijinUrl ;

      
        $Order_BaseModel = new Order_BaseModel();
        $Order_DataModel = new Order_DataModel();
        $Order_InfoModel =  Order_InfoModel::getInstance() ;
        $Payment_StoreChannelModel = new Payment_StoreChannelModel();
        $Unipay_RecordModel = new Unipay_RecordModel();

        $Payment_ChannelModel = new Payment_ChannelModel();
        
        $column_row = array();
        $column_row["status:IN"] = array('1','3'); // 待处理，以及处理失败的都查询出来处理
        $column_row["order_id"] =   $order_id ;

        $recordList = $Unipay_RecordModel-> find($column_row);

      
    
        foreach($recordList as $k=>$v){
              
              $unipaytype = $v["unipaytype"] ;
              $unipaytype = "unipay";
              $payment_channel_code = $unipaytype;
              $config = $Payment_ChannelModel -> getChannelConfig($payment_channel_code) ;

          
          
              if($config){

              }else{
               
                $reqdata = array();
                $reqdata["msg"] = "支付渠道配置信息错误".$unipaytype;
                $response = array();
                $firow = array();
                $firow["uptime"] = time() ;
                $firow["reqdata"] = json_encode($reqdata); // 请求的数据信息
                $firow["resdata"] = $response ; // 接口相应的数据信息
                $Unipay_RecordModel-> edit($v["id"],$firow);
                continue ;
              }
              $transCode = "";  // 交易码
              $verNo = ""; // 版本号
              $channelId = "" ; // 渠道号
              $groupId = "" ; //集团号
               $md5key = ""; // 通讯密码
          
        
              if($config["transCode"]){
                  $transCode = trim($config["transCode"]) ;
              }
              if($config["verNo"]){
                  $verNo = trim($config["verNo"]) ;
              }
              if($config["channelId"]){
                  $channelId = trim($config["channelId"]) ;
              }
              if($config["groupId"]){
                  $groupId = trim($config["groupId"]) ;
              }
              if($config["md5key"] ){
                $md5key = trim($config["md5key"]);
                $this->md5key  =  $md5key ;
             }
              

    

              if($transCode && $verNo && $channelId && $groupId ){

              }else{
                // 更新一下处理时间
                
                $reqdata = array();
                $reqdata["msg"] = "支付渠道配置信息错误".$unipaytype;
                $response = array();
                $firow = array();
                $firow["uptime"] = time() ;
                $firow["reqdata"] = json_encode($reqdata,JSON_UNESCAPED_UNICODE); // 请求的数据信息
                $firow["resdata"] = $response ; // 接口相应的数据信息
                $Unipay_RecordModel-> edit($v["id"],$firow);

                continue ;
              }



              $messageHeader = array();
              $messageHeader["transCode"] = $transCode ; //  交易码  银联告诉
              $messageHeader["verNo"] = $verNo ;     // 版本号  银联告诉
              $messageHeader["srcReqDate"] = date("Ymd",time());  // 请求系统日期
              $messageHeader["srcReqTime"] = date("His",time());  // 请求系统时间 
              $messageHeader["srcReqId"] = $v["order_id"] ;  // 请求系统流水号   商城自行生成    以订单号为准
              $messageHeader["channelId"] = $channelId ;  // 渠道号  商户资金自主管理系统唯一识别入口
              $messageHeader["groupId"] = $groupId ;  // 集团号 集团接入商户自主管理系统的集团号 接入时候，公司分配

              $messageHeader["merNo"] = $v["mid"]  ; 
              $messageHeader["payAmt"] = $v["store_amount"] * 100  ;  //单位是分
              
              print_r($messageHeader);
              die ;

              $signature = $this ->fenzhang_sign($messageHeader) ;
              $messageHeader["signature"] = $signature  ;  // 签名 银联告知商户的签名
              $reqdata = json_encode($messageHeader,JSON_UNESCAPED_UNICODE);



               $header = array();
               $header["Content-Type"] = "application/json" ;
               $content = Requests::post($url,$header,$reqdata);

               $response =  $content->body;

              if($response){
                    $response = json_decode($response,true) ;
              }else{
               // 如果接口没有数据信
                    $reqdata = array();
                    $reqdata["msg"] = "接口数据超时没有数据信息".$unipaytype;
                    $reqdata["param"] = $messageHeader ;
                    $response = array();
                    $firow = array();
                    $firow["uptime"] = time() ;
                    $firow["reqdata"] = json_encode($reqdata,JSON_UNESCAPED_UNICODE); // 请求的数据信息
                    $firow["resdata"] = $response ; // 接口相应的数据信息
                    $Unipay_RecordModel-> edit($v["id"],$firow);
              }

               $respCode = $response["respCode"];
               if($respCode == 200){
                   // 成功
                   // 成功
                    $reqdata = array();
                    $reqdata["msg"] = "成功".$unipaytype;
                    $reqdata["param"] = $messageHeader ;


                   $response = $response ;
                   $firow = array();
                   $firow["status"] = 2 ;
                   $firow["reqdata"] = json_encode($reqdata,JSON_UNESCAPED_UNICODE); // 请求的数据信息
                   $firow["resdata"] = $response ; // 接口相应的数据信息
                   $Unipay_RecordModel-> edit($v["id"],$firow);

               }else{ 
                    // 失败信息
                    $reqdata = array();
                    $reqdata["msg"] = "失败".$unipaytype;
                    $reqdata["param"] = $messageHeader ;
                    $response = $response ;
                    $firow = array();
                    $firow["status"] = 3 ;
                    $firow["uptime"] = time() ;
                    $firow["reqdata"] = json_encode($reqdata,JSON_UNESCAPED_UNICODE); // 请求的数据信息
                    $firow["resdata"] = $response ; // 接口相应的数据信息
                    $Unipay_RecordModel-> edit($v["id"],$firow);


             }
                
    

        }


        return  true ;


    }
    




    // 确认分账
    public  function   notifyCorfirmUnipaySettle($param = array()){
        
        #打印日志调试错误#

    //ini_set("display_errors", "On"); 
    //     error_reporting(E_ALL | E_STRICT);
        
        $order_id = $param["order_id"];
        $url = $this -> fenzhangUrl ;

      
        $Order_BaseModel = new Order_BaseModel();
        $Order_DataModel = new Order_DataModel();
        $Order_InfoModel =  Order_InfoModel::getInstance() ;
        $Payment_StoreChannelModel = new Payment_StoreChannelModel();
        $Unipay_RecordModel = new Unipay_RecordModel();

        $Payment_ChannelModel = new Payment_ChannelModel();
        
        $column_row = array();
        $column_row["status:IN"] = array('1','3'); // 待处理，以及处理失败的都查询出来处理
        $column_row["order_id"] =   $order_id ;

        $recordList = $Unipay_RecordModel-> find($column_row);

      
    
        foreach($recordList as $k=>$v){
              
              $unipaytype = $v["unipaytype"] ;
              // $unipaytype = "unipay";
              $payment_channel_code = $unipaytype;
              $config = $Payment_ChannelModel -> getChannelConfig($payment_channel_code) ;

          
              if($config){

              }else{
               
                $reqdata = array();
                $reqdata["msg"] = "支付渠道配置信息错误".$unipaytype;
                $response = array();
                $firow = array();
                $firow["uptime"] = time() ;
                $firow["reqdata"] = json_encode($reqdata); // 请求的数据信息
                $firow["resdata"] = $response ; // 接口相应的数据信息
                $Unipay_RecordModel-> edit($v["id"],$firow);
                continue ;
              }
              $msgId = "";
              $msgSrc = "";
              $mid = "" ;
              $tid = "" ;
              $md5key = "" ;

              if($config["msgSrcId"]){
                  $msgId = trim($config["msgSrcId"]) ;
              }
              if($config["msgSrc"]){
                  $msgSrc = trim($config["msgSrc"]) ;
              }
              if($config["mid"]){
                  $mid = trim($config["mid"]) ;
              }
              if($config["tid"]){
                  $tid = trim($config["tid"]) ;
              }
              if($config["md5key"] ){
                $md5key = trim($config["md5key"]);
                $this->md5key  =  $md5key ;
             }

    

              if($msgId && $msgSrc && $mid && $tid && $md5key){

              }else{
                // 更新一下处理时间
                
                $reqdata = array();
                $reqdata["msg"] = "支付渠道配置信息错误".$unipaytype;
                $response = array();
                $firow = array();
                $firow["uptime"] = time() ;
                $firow["reqdata"] = json_encode($reqdata,JSON_UNESCAPED_UNICODE); // 请求的数据信息
                $firow["resdata"] = $response ; // 接口相应的数据信息
                $Unipay_RecordModel-> edit($v["id"],$firow);

                continue ;
              }
             

              $param = array();
              $param["msgSrc"] = $msgSrc ;
              $param["msgType"] = "subOrdersConfirm" ;
              $param["requestTimestamp"] = date("Y-m-d H:i:s",time()) ;
              $param["merOrderId"] = $v["billNo"]."0";
              $param["mid"] = $mid  ;
              $param["tid"] = $tid ;
              $param["platformAmount"] = $v["platcommionm"] * 100 ; // 单位是分

              $subOrders = array();
              $subOrdersItem = array();
              $subOrdersItem["mid"] = $v["mid"];
              $subOrdersItem["totalAmount"] = $v["store_amount"] * 100 ; // 单位是分

              $subOrders[] = $subOrdersItem;
              $subOrders = json_encode($subOrders,JSON_UNESCAPED_UNICODE);
              $param["subOrders"] = $subOrders ;
              $param["signType"] = "SHA256" ;
              $param["sign"]  = $this ->encrypt_sha256($param)  ;
          
             if($param["subOrders"] ){
                $param["subOrders"]  = json_decode($param["subOrders"],true);
              }

               $postData = $param ;

               $postData = json_encode($postData,JSON_UNESCAPED_UNICODE);

             
                $header = array();
                $header["Content-Type"] = 'application/json' ;
                $content = Requests::post($url,$header,$postData);
                $payres =  $content->body;



                if($payres){
                    $payres = json_decode($payres,true) ;
                }else{
                   
                    $reqdata = array();
                    $reqdata["msg"] = "接口数据超时没有数据信息".$unipaytype;
                    $reqdata["param"] = $param ;
                    $response = array();
                    $firow = array();
                    $firow["uptime"] = time() ;
                    $firow["reqdata"] = json_encode($reqdata,JSON_UNESCAPED_UNICODE); // 请求的数据信息
                    $firow["resdata"] = $response ; // 接口相应的数据信息
                    $Unipay_RecordModel-> edit($v["id"],$firow);

                   continue ;
                }


             

             $res = array();
             if($payres["errCode"] == "SUCCESS"  ){
                   // 成功
                    $reqdata = array();
                    $reqdata["msg"] = "成功".$unipaytype;
                    $reqdata["param"] = $param ;


                   $response = $payres ;
                   $firow = array();
                   $firow["status"] = 2 ;
                   $firow["reqdata"] = json_encode($reqdata,JSON_UNESCAPED_UNICODE); // 请求的数据信息
                   $firow["resdata"] = $response ; // 接口相应的数据信息
                   $Unipay_RecordModel-> edit($v["id"],$firow);


             }else{ 
                    // 失败信息
                    $reqdata = array();
                    $reqdata["msg"] = "失败".$unipaytype;
                    $reqdata["param"] = $param ;
                    $response = $payres ;
                    $firow = array();
                    $firow["status"] = 3 ;
                    $firow["uptime"] = time() ;
                    $firow["reqdata"] = json_encode($reqdata,JSON_UNESCAPED_UNICODE); // 请求的数据信息
                    $firow["resdata"] = $response ; // 接口相应的数据信息
                    $Unipay_RecordModel-> edit($v["id"],$firow);


             }


    

        }


        return  true ;


    }


    
    // 通过接口查询银联的订单信息

    public function  getOrderInfo($options = array()){
            
            $billno = $options["billno"] ;  // 发给银联的订单号
            $unipaytype = $options["unipaytype"] ; // 支付方式
            $url = $this-> queryUrl;

            if($billno  && $unipaytype ){

            }else{
                return array();
            }
            
            if($unipaytype == "unipayapp" || $unipaytype == "unipayappaliy" || $unipaytype == "unipayappwx"){
          // app支付
                $unipaytype = "unipayapp" ;
            }

              // $unipaytype = "unipay";
              $payment_channel_code = $unipaytype;
              $Payment_ChannelModel = new  Payment_ChannelModel();
              $config = $Payment_ChannelModel -> getChannelConfig($payment_channel_code) ;
              if($config){
              }else{
                 return array();
              }
              $msgId = "";
              $msgSrc = "";
              $mid = "" ;
              $tid = "" ;
              $md5key = "" ;

              if($config["msgSrcId"]){
                  $msgId = trim($config["msgSrcId"]) ;
              }
              if($config["msgSrc"]){
                  $msgSrc = trim($config["msgSrc"]) ;
              }
              if($config["mid"]){
                  $mid = trim($config["mid"]) ;
              }
              if($config["tid"]){
                  $tid = trim($config["tid"]) ;
              }
              if($config["md5key"] ){
                $md5key = trim($config["md5key"]);
                $this->md5key  =  $md5key ;
             }


              if($msgId && $msgSrc && $mid && $tid && $md5key){
              }else{
                // 更新一下处理时间
                return array();
              }
             

              $param = array();
              $param["msgSrc"] = $msgSrc ;
              $param["msgType"] = "query" ;
              $param["requestTimestamp"] = date("Y-m-d H:i:s",time()) ;
              $param["mid"] = $mid  ;
              $param["tid"] = $tid ;
              $param["instMid"] = "H5DEFAULT" ; //
              $param["merOrderId"] =  $billno."0"; ;

              $param["signType"] = "SHA256" ;
              $param["sign"]  = $this ->encrypt_sha256($param)  ;

            $postData = $param ;
            $postData = json_encode($postData,JSON_UNESCAPED_UNICODE);
          
         
            $header = array();
            $header["Content-Type"] = 'application/json' ;
            $content = Requests::post($url,$header,$postData);
            $payres =  $content->body;
            if($payres){
                $payres = json_decode($payres,true) ;
            }else{
                return array();                  
            }
            if($payres["errCode"] == "SUCCESS"){  
               $data = array();
               $data["status"] =  $payres["status"] ;
               $data["seqId"] =  $payres["seqId"] ;
               $data["merOrderId"] =  $payres["merOrderId"] ;
               $data["totalAmount"] =  $payres["totalAmount"] ;
               $data["targetOrderId"] =  $payres["targetOrderId"] ;
               $data["targetSys"] =  $payres["targetSys"] ;
               $data["settleDate"] =  $payres["settleDate"] ;


               return $data  ;
            }else{
                return array();
            }


    }


    







}