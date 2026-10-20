<?php
include_once LIB_PATH .'/Api/icbc/DefaultIcbcClient.php';
include_once LIB_PATH .'/Api/icbc/IcbcConstants.php';
include_once LIB_PATH . '/Api/icbc/IcbcEncrypt.php';
include_once LIB_PATH . '/Api/icbc/UiIcbcClient.php';
include_once LIB_PATH .'/Api/icbc/IcbcConfig.php';

class IcbcService
{
    /*
    * @var 网关
    */
    private $gateWay = "https://apipcs.dccnet.com.cn";

    /**
     * @var 应用ID
     */
    private $appid;

    /**
     * @var 私钥
     */
    private $privateKey;

    /**
     * @var 公钥
     */
    private $publicKey;

    /**
     * @var 加密盐
     */
    private $aesKey;

    public function __construct($appid,$privateKey,$publicKey,$aesKey)
    {
        $this->appid = $appid;
        $this->privateKey = $privateKey;
        $this->publicKey = $publicKey;
        $this->aesKey = $aesKey;
    }


    /**
     * 文件上传
     * @param $storeId
     * @param $imageUrl
     */
    public static function upload($storeId,$imageUrl){
        $base64Image = base64_encode(file_get_contents($imageUrl));
        $request = array(
            "serviceUrl" => IcbcConfig::GATEWAY . '/api/jft/api/vendor/pic/upload/V1',
            "method" => 'POST',
            "isNeedEncrypt" => false,
            "extraParams" => null,
            "biz_content" => array(
                "appId" => IcbcConfig::APPID,
                "outVendorId"=>$storeId,
                "imageFile"=>$base64Image
            )
        );
        $client = new DefaultIcbcClient(IcbcConfig::APPID,
            IcbcConfig::PRIVATE_KEY,
            IcbcConstants::$SIGN_TYPE_RSA2,
            '',
            '',
            IcbcConfig::GATEWAY_PUBLIC_KEY,
            '',
            '',
            '',
            '');
        $resp = $client->execute($request,'msgId634634','');
        $result = json_decode($resp,true);
        return $result;
    }

    /**
     * 商户注册
     * @param $params
     * @return array
     */
    public static function registerVendor($params){
        $bizContent = [
            "appId" => IcbcConfig::APPID,
            "outUpperVendorId"=>IcbcConfig::APPID,
            "outVendorId"=>$params['outVendorId'],
            "outUserId"=>$params['outUserId'],
            "vendorName"=>$params['vendorName'],
            "vendorShortName"=>$params['vendorShortName'],
            "vendorPhone"=>$params['vendorPhone'],
            "vendorEmail"=>$params['vendorEmail'],
            "province"=>$params['province'],
            "city" => $params['city'],
            "county"=>$params['county'],//
            "address"=>$params['address'],
            "postcode"=>$params['postcode'],
            "operatorName"=>$params['operatorName'],
            "operatorMobile"=>$params['operatorMobile'],
            "operatorEmail" => $params['operatorEmail'],
            "operatorIdNo" => $params['operatorIdNo'],
            "vendorType"=>$params['vendorType'],//
            "corprateName"=>$params['corprateName'],
            "corprateMobile"=>$params['corprateMobile'],
            "corprateIdType"=>$params['corprateIdType'],
            "corprateIdNo"=>$params['corprateIdNo'],
            "corprateIdPic1"=>$params['corprateIdPic1'],//
            "corprateIdPic2"=>$params['corprateIdPic2'],//
            "certType" => $params['certType'],
            "certNo"=>$params['certNo'],
            "certPic" => $params['certPic'],//
            "accountName" => $params['accountName'],
            "accountBankProvince" => $params['accountBankProvince'],
            "accountBankCity" => $params['accountBankCity'],
            "accountBankNm" => $params['accountBankNm'],
            "accountBankName" => $params['accountBankName'],
            "accountBankCode" => $params['accountBankCode'],
            "accountNo" => $params['accountNo'],
            "accountMobile" => $params['accountMobile'],
        ];
        $request = array(
            "serviceUrl" => IcbcConfig::GATEWAY . '/api/jft/api/vendor/info/register/V2',
            "method" => 'POST',
            "isNeedEncrypt" => false,
            "extraParams" => null,
            "biz_content" => $bizContent
        );
        $client = new DefaultIcbcClient(IcbcConfig::APPID,
            IcbcConfig::PRIVATE_KEY,
            IcbcConstants::$SIGN_TYPE_RSA2,
            '',
            '',
            IcbcConfig::GATEWAY_PUBLIC_KEY,
            '',
            '',
            '',
            '');
        $resp = $client->execute($request,'msgId634634','');
        $result = json_decode($resp,true);
        return $result;
    }

    /**
     * 商户修改
     * @param $params
     * @return array
     */
    public static function modifyVendor($params){
        $biz_content = [
            "appId" => IcbcConfig::APPID,
            "outVendorId"=>$params['outVendorId'],
            "vendorName"=>$params['vendorName'],
            "vendorShortName"=>$params['vendorShortName'],
            "vendorPhone"=>$params['vendorPhone'],
            "vendorEmail"=>$params['vendorEmail'],
            "province"=>$params['province'],
            "city" => $params['city'],
            "county"=>$params['county'],//
            "address"=>$params['address'],
            "postcode"=>$params['postcode'],
            "operatorName"=>$params['operatorName'],
            "operatorMobile"=>$params['operatorMobile'],
            "operatorEmail" => $params['operatorEmail'],
            "operatorIdNo" => $params['operatorIdNo'],
            "vendorType"=>$params['vendorType'],//
            "corprateName"=>$params['corprateName'],
            "corprateMobile"=>$params['corprateMobile'],
            "corprateIdType"=>$params['corprateIdType'],
            "corprateIdNo"=>$params['corprateIdNo'],
            "corprateIdPic1"=>$params['corprateIdPic1'],//
            "corprateIdPic2"=>$params['corprateIdPic2'],//
            "certType" => $params['certType'],
            "certNo"=>$params['certNo'],
            "certValidityl"=>"",
            "certPic" => $params['certPic'],//
            "accountName" => $params['accountName'],
            "accountBankProvince" => $params['accountBankProvince'],
            "accountBankCity" => $params['accountBankCity'],
            "accountBankNm" => $params['accountBankNm'],
            "accountBankName" => $params['accountBankName'],
            "accountBankCode" => $params['accountBankCode'],
            "accountNo" => $params['accountNo'],
            "accountMobile" => $params['accountMobile'],
        ];
        $request = array(
            "serviceUrl" => IcbcConfig::GATEWAY . '/api/jft/api/vendor/info/modify/V1',
            "method" => 'POST',
            "isNeedEncrypt" => false,
            "extraParams" => null,
            "biz_content" => $biz_content
        );
        $client = new DefaultIcbcClient(IcbcConfig::APPID,
            IcbcConfig::PRIVATE_KEY,
            IcbcConstants::$SIGN_TYPE_RSA2,
            '',
            '',
            IcbcConfig::GATEWAY_PUBLIC_KEY,
            '',
            '',
            '',
            '');
        $resp = $client->execute($request,'msgId634634','');
        $result = json_decode($resp,true);
        return $result;
    }

    /**
     * 查询商户信息
     */
    public static function queryVendor($storeId){
        $request = array(
            "serviceUrl" => IcbcConfig::GATEWAY . '/api/jft/api/vendor/info/query/V1',
            "method" => 'POST',
            "isNeedEncrypt" => false,
            "extraParams" => null,
            "biz_content" => [
                "appId" => IcbcConfig::APPID,
                "outVendorId" => $storeId
            ]
        );
        $client = new DefaultIcbcClient(IcbcConfig::APPID,
            IcbcConfig::PRIVATE_KEY,
            IcbcConstants::$SIGN_TYPE_RSA2,
            '',
            '',
            IcbcConfig::GATEWAY_PUBLIC_KEY,
            '',
            '',
            '',
            '');
        $resp = $client->execute($request,'msgId634634','');
        $result = json_decode($resp,true);
        return $result;
    }

    /**
     * 电脑端支付
     * @param $params
     */
    public static function pcpay($params){
        $request = array(
            "serviceUrl" => IcbcConfig::GATEWAY . '/ui/jft/ui/pay/pc/V2',
            "method" => 'POST',
            "isNeedEncrypt" => false,
            "biz_content" => array(
                "appId" => IcbcConfig::APPID,
                "goodsId"=> $params['goodsId'],
                "goodsName"=> $params['goodsName'],
                "outOrderId"=> $params['outOrderId'],
                "outUserId"=> $params['outUserId'],
                //"outVendorId"=> (string)$params['outVendorId'],//1222maaa
                "outVendorId"=> "1222maaa",//1222maaa
                "payAmount" => (string)$params['payAmount'],
                "payMethod" => "01",
                "payType" => $params['payType'],
                "trxChannel" => "02",
                "version" => "1.0.1",
                "trxIp" => get_ip(),
                "notifyUrl" => $params['notifyUrl'],
                "jumpUrl" => $params['jumpUrl'],
                "wxProPayUrl" => "https://www.yudujia.com/miniapp?order_id=xunyou0123456789",
                //"wxProPayUrl" => "https://www.yudujia.com/miniapp?orderId=".$outOrderId."&payAmount=0.02",
                "aliProPayUrl" => "http://www.xx.com"
            )
        );
        $client = new UiIcbcClient(IcbcConfig::APPID,
            IcbcConfig::PRIVATE_KEY,
            IcbcConstants::$SIGN_TYPE_RSA2,
            '',
            '',
            IcbcConfig::GATEWAY_PUBLIC_KEY,
            '',
            '',
            '',
            '');
        $html = $client->buildPostForm($request,'msgId634','');
        echo $html;
        die();
    }

    /**
     * h5支付
     * @param $params
     */
    public static function h5pay($params){
        $request = array(
            "serviceUrl" => IcbcConfig::GATEWAY . '/api/jft/api/pay/add/h5/traceless/order/V2',
            "method" => 'POST',
            "isNeedEncrypt" => false,
            "biz_content" => array(
                "appId" => IcbcConfig::APPID,
                "goodsId"=> $params["goodsId"],
                "goodsName"=> $params["goodsName"],
                "notifyUrl" => $params['notifyUrl'],
                "outOrderId"=> $params['outOrderId'],
                "outUserId"=> $params['outUserId'],
                "outVendorId"=> $params["outVendorId"],
                "payAmount" => (string)$params['payAmount'],
                "payType" => $params["payType"],
                "payMode" => $params["payMode"],
                "trxChannel" => "03",
                "trxIp" => "192.168.0.197",
                "trxIpCity" => "北京",
                "tpAppId" => $params["tpAppId"],
                "tpOpenId" => $params['tpOpenId'],
            )
        );
        var_dump($request);die();
        $client = new UiIcbcClient(IcbcConfig::APPID,
            IcbcConfig::PRIVATE_KEY,
            IcbcConstants::$SIGN_TYPE_RSA2,
            '',
            '',
            IcbcConfig::GATEWAY_PUBLIC_KEY,
            '',
            '',
            '',
            '');
        $html = $client->buildPostForm($request,'msgId634','');
        echo $html;
        die();
    }

    /**
     * h5支付
     * @param $params
     */
    public static function h5payv3(){
        $request = array(
            "serviceUrl" => IcbcConfig::GATEWAY . '/ui/jft/ui/pay/h5/V3',
            "method" => 'POST',
            "isNeedEncrypt" => false,
            "biz_content" => array(
                "appId" => IcbcConfig::APPID,
                "outOrderId"=> date('YmdHis'),
                "outVendorId"=> "1222maaa",
                "outUserId"=> "101",
                "payAmount" => "0.02",
                "payType" => "01",
                "payMode" => "03",
                "notifyUrl" => "www.woodxiao.com",
                "jumpUrl" => "www.woodxiao.com",
                "goodsId"=> "3212",
                "goodsName"=> "xx",
                "trxChannel" => "03",
                "trxIp" => "192.168.0.197",
                "trxIpCity" => "北京",
                "tpAppId" => "wx6545f9ffc88965e2",
                "tpOpenId" => "oq0KB06ngVwYXPImVnK94ArfPh8g",
            )
        );
        $client = new UiIcbcClient(IcbcConfig::APPID,
            IcbcConfig::PRIVATE_KEY,
            IcbcConstants::$SIGN_TYPE_RSA2,
            '',
            '',
            IcbcConfig::GATEWAY_PUBLIC_KEY,
            '',
            '',
            '',
            '');
        $html = $client->buildPostForm($request,'msgId634','');
        echo $html;
        die();
    }
    /**
     * 订单查询
     * @param $params
     */
    public static function orderQuery($params){
        $biz_content = [
            "appId" => IcbcConfig::APPID,
            "outVendorId"=>$params['outVendorId'],
            "outOrderId"=>$params['outOrderId']
        ];
        $request = array(
            "serviceUrl" => IcbcConfig::GATEWAY . '/api/jft/api/vendor/info/modify/V1',
            "method" => 'POST',
            "isNeedEncrypt" => false,
            "extraParams" => null,
            "biz_content" => $biz_content
        );
        $client = new DefaultIcbcClient(IcbcConfig::APPID,
            IcbcConfig::PRIVATE_KEY,
            IcbcConstants::$SIGN_TYPE_RSA2,
            '',
            '',
            IcbcConfig::GATEWAY_PUBLIC_KEY,
            '',
            '',
            '',
            '');
        $resp = $client->execute($request,'msgId634634','');
        $result = json_decode($resp,true);
        return $result;
    }

    /**
     * 退款
     * @param $params
     */
    public static function refund($params){
        $biz_content = [
            "appId" => IcbcConfig::APPID,
            "vendorId"=> $params['vendorId'],
            "userId"=> $params['userId'],
            "payType" => $params['payType'],
            "orderId" => $params['orderId'],
            "refundId"=>  $params['refundId'],
            "refundAmount" => $params['refundAmount'],
            "notifyUrl" => $params['notifyUrl'],
        ];
        $request = array(
            "serviceUrl" => IcbcConfig::GATEWAY . '/api/jft/api/pay/refund/accept/V1',
            "method" => 'POST',
            "isNeedEncrypt" => false,
            "extraParams" => null,
            "biz_content" => $biz_content
        );
        $client = new DefaultIcbcClient(IcbcConfig::APPID,
            IcbcConfig::PRIVATE_KEY,
            IcbcConstants::$SIGN_TYPE_RSA2,
            '',
            '',
            IcbcConfig::GATEWAY_PUBLIC_KEY,
            '',
            '',
            '',
            '');
        $resp = $client->execute($request,'msgId634634','');
        $result = json_decode($resp,true);
        return $result;
    }

    /**
     * 退款查询
     * @param $params
     */
    public static function refundQuery($params){
        $biz_content = [
            "appId" => IcbcConfig::APPID,
            "vendorId"=> $params['vendorId'],
            "payType" => $params['payType'],
            "isParent" => $params['isParent'],
            "refundId"=>  $params['refundId']
        ];
        $request = array(
            "serviceUrl" => IcbcConfig::GATEWAY . '/api/jft/api/pay/refund/query/V1',
            "method" => 'POST',
            "isNeedEncrypt" => false,
            "extraParams" => null,
            "biz_content" => $biz_content
        );
        $client = new DefaultIcbcClient(IcbcConfig::APPID,
            IcbcConfig::PRIVATE_KEY,
            IcbcConstants::$SIGN_TYPE_RSA2,
            '',
            '',
            IcbcConfig::GATEWAY_PUBLIC_KEY,
            '',
            '',
            '',
            '');
        $resp = $client->execute($request,'msgId634634','');
        $result = json_decode($resp,true);
        return $result;
    }

    /*
     * 确认收货
     * @param $params
     */
    public static function accept($params){
        $biz_content = [
            "appId" => IcbcConfig::APPID,
            "vendorId"=> $params['vendorId'],
            "userId"=> $params['userId'],
            "payType" => $params['payType'],
            "orderId" => $params['orderId'],
            "notifyUrl" => $params['notifyUrl'],
        ];
        $request = array(
            "serviceUrl" => IcbcConfig::GATEWAY . '/api/jft/api/pay/unfreeze/accept/V1',
            "method" => 'POST',
            "isNeedEncrypt" => false,
            "extraParams" => null,
            "biz_content" => $biz_content
        );
        $client = new DefaultIcbcClient(IcbcConfig::APPID,
            IcbcConfig::PRIVATE_KEY,
            IcbcConstants::$SIGN_TYPE_RSA2,
            '',
            '',
            IcbcConfig::GATEWAY_PUBLIC_KEY,
            '',
            '',
            '',
            '');
        $resp = $client->execute($request,'msgId634634','');
        $result = json_decode($resp,true);
        return $result;
    }

    /**
     * 对账单下载
     * @param $params
     */
    public static function fileDownload($params){

    }

    /**
     * B2C对对账账单单下下载
     * @param $params
     */
    public static function jftFileDownload($params){

    }

}