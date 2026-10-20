<?php if (!defined('ROOT_PATH')){exit('No Permission');}

/**
 * @author    yesai
 */
class WY_WY
{
	/**
	 *接口地址
	 */
	//public  static $router_url 			= "https://dye-api.test.yanxuanka.com/openapi/access/channel/";


	public  static $router_url 			= "https://api.yanxuanka.com/openapi/access/channel/";
	/*
	 * 严选提供的渠道方标识
	*/
    public  static $app_key 		    = 'af9222dddcfc47cb907db58b29b1b71b';
	/*
	 * app_secret
	 * */
    public  static $app_secret 			= '096b80ff76c44d77ad4bb4aecd77bad5';

    public  static $host = array("Content-type: application/x-www-form-urlencoded");// 域名不帶http://

	/**
	 *
	 * @access public
	 */
	public function __construct()
	{

	}

    public static function initial(){

       // WY_WYOrderModel::getInstance()->express();
        WY_WYSkuModel::getInstance()->getGoodsSkuID();
    }

    /**
     * 创建公共请求参数
     * @access public
     */
	public static function createPubParameter($method)
	{
		return  array(
            'appKey'	=>self::$app_key,
			'method'	=>$method,
			'timestamp' =>date('Y-m-d H:i:s',time())
		);
	}

    /**
     * 生成签名
     * @access public
     */
	public static function getSign($param)
	{
        ksort($param);

        $info='';
        foreach ($param as $key => $val)
        {
            $info.=$key;
            $info.='=';
            $info.=$val;
        }
        $info = self::$app_secret.''.$info.''.self::$app_secret;
        $sign =strtoupper(md5($info));

        return $sign;
	}

    /*验证签名，防止数据篡改*/
    public static function checkSign($requestData,$post_sign)
    {
        unset($requestData['sign']);
        $sign = WY_WY::getSign($requestData);
        if($post_sign != $sign)
        {
            $return = array();
            $code = 0;
            $return['code'] = $code;   //200-成功；非200，需返回错误原因，方便检查接口调用失败原因。
            $return['result']  = false;
            $return['msg']  = "签名有误";


            header("Content-type: application/json; charset=utf-8");
            echo json_encode($return,JSON_UNESCAPED_UNICODE); //中文
            die;
        }

    }

    /**
     *
     * @param
     * @param
     * @access public
     */
	public static function getPost($param)
	{
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL,self::$router_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_POSTFIELDS,http_build_query($param));
		//curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
        $result = curl_exec($ch);

        curl_close($ch);

        print_r($result);
	}

}

