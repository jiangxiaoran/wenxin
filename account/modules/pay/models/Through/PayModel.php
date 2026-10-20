<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 微信退款模型
 *
 * @package    Model
 * @copyright  Copyright (c) 2021-05-25
 */
class Through_PayModel extends Zero_Model
{
    /* @var $userPointsHistoryModel User_PointsHistoryModel */
    public $userPointsHistoryModel = null;

    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);

        //$this->userPointsHistoryModel = new User_PointsHistoryModel();

        $this->storeBaseModel = Store_BaseModel::getInstance();

        $this->model = $this->storeBaseModel;
    }

    /**
     * 退款
     * @param float $totalFee 订单金额 单位元
     * @param float $refundFee 退款金额 单位元
     * @param string $refundNo 退款单号
     * @param string $wxOrderNo 微信订单号
     * @param string $orderNo 商户订单号
     * @return string
     */
    public function doRefund($totalFee, $refundFee, $refundNo, $wxOrderNo='',$orderNo='',$return)
    {

        $Payment_ChannelModel = new Payment_ChannelModel();
        $column_row = array();
        $column_row['payment_channel_code'] ='wx_native';
        $payment_row = $Payment_ChannelModel->findOne($column_row);


        $config = array(
            'mch_id' => $payment_row["payment_channel_config"]["mchid"],
            'appid' => $payment_row["payment_channel_config"]["wechat_app_id"],
            'key' => $payment_row["payment_channel_config"]["key"],
        );
        $unified = array(
            'appid' => $config['appid'],
            'mch_id' => $config['mch_id'],
            'nonce_str' => self::createNonceStr(),
            'total_fee' => floatval($totalFee) * 100,       //订单金额 
            'refund_fee' => floatval($refundFee) * 100,       //退款金额 
            'sign_type' => 'MD5',           //签名类型 支持HMAC-SHA256和MD5，默认为MD5
            'out_trade_no'=>$orderNo,    //商户订单号
            'transaction_id' => $wxOrderNo,
            'out_refund_no'=>$refundNo,        //商户退款单号
            'refund_desc'=>'商品已售完',     //退款原因（选填）
        );
        $unified['sign'] = self::getSign($unified, $config['key']);
        Zero_Log::log($unified, 'return_wx4', Zero_Log::INFO);
        $responseXml = $this->curlPost("https://api.mch.weixin.qq.com/secapi/pay/refund", self::arrayToXml($unified));
        Zero_Log::log($responseXml, 'return_wx5', Zero_Log::INFO);
        $unifiedOrder = simplexml_load_string($responseXml, 'SimpleXMLElement', LIBXML_NOCDATA);


        if ($unifiedOrder === false) {
            throw new Zero_Exception_Db(__("parse xml error"));
        }
        if ($unifiedOrder->return_code != 'SUCCESS') {
            $message = $unifiedOrder->return_msg;
            throw new Zero_Exception_Db(__($message));
        }
        if ($unifiedOrder->result_code != 'SUCCESS') {
            $message = $unifiedOrder->err_code_des;
            throw new Zero_Exception_Db(__($message));
        }


        $Consume_DepositModel = new Consume_DepositModel();
        $flag=$Consume_DepositModel->doRefund($return);
        if($flag)
        {
            return true;
        }else{
            return false;
        }

    }

    public static function curlGet($url = '', $options = array())
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        if (!empty($options)) {
            curl_setopt_array($ch, $options);
        }
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        $data = curl_exec($ch);
        curl_close($ch);
        return $data;
    }

    public function curlPost($url = '', $postData = '', $options = array())
    {
        if (is_array($postData)) {
            $postData = http_build_query($postData);
        }
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30); //设置cURL允许执行的最长秒数

        if (!empty($options)) {
            curl_setopt_array($ch, $options);
        }

        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch,CURLOPT_SSLCERTTYPE,'PEM');
        curl_setopt($ch,CURLOPT_SSLCERT, LIB_PATH . '/Api/wx/cert/apiclient_cert.pem');
        curl_setopt($ch,CURLOPT_SSLKEYTYPE,'PEM');
        curl_setopt($ch,CURLOPT_SSLKEY, LIB_PATH . '/Api/wx/cert/apiclient_key.pem');
        $data = curl_exec($ch);
        curl_close($ch);
        return $data;
    }

    public static function createNonceStr($length = 16)
    {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $str = '';
        for ($i = 0; $i < $length; $i++) {
            $str .= substr($chars, mt_rand(0, strlen($chars) - 1), 1);
        }
        return $str;
    }
    public static function arrayToXml($arr)
    {
        $xml = "<xml>";
        foreach ($arr as $key => $val) {
            if (is_numeric($val)) {
                $xml .= "<" . $key . ">" . $val . "</" . $key . ">";
            } else
                $xml .= "<" . $key . "><![CDATA[" . $val . "]]></" . $key . ">";
        }
        $xml .= "</xml>";
        return $xml;
    }

    public static function getSign($params, $key)
    {
        ksort($params, SORT_STRING);
        $unSignParaString = self::formatQueryParaMap($params, false);
        $signStr = strtoupper(md5($unSignParaString . "&key=" . $key));
        return $signStr;
    }
    public static function formatQueryParaMap($paraMap, $urlEncode = false)
    {
        $buff = "";
        ksort($paraMap);
        foreach ($paraMap as $k => $v) {
            if (null != $v && "null" != $v) {
                if ($urlEncode) {
                    $v = urlencode($v);
                }
                $buff .= $k . "=" . $v . "&";
            }
        }
        $reqPar = '';
        if (strlen($buff) > 0) {
            $reqPar = substr($buff, 0, strlen($buff) - 1);
        }
        return $reqPar;
    }



}
