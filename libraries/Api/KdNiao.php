<?php

/**
 * 快递鸟API
 *
 *
 * @category   Framework
 * @package    API
 * @author     Xinze <xinze@live.cn>
 * @copyright  Copyright (c) 2016, 黄新泽
 * @version    1.0
 * @todo
 */

/*

$e_business_id = 1256046;
$app_key = '0011e81b-2ae7-4fe1-a775-090544e1ded7';

$api = new Api_KdNiao($e_business_id, $app_key);

$request_rows =
	array (
		'OrderCode' => '012657018199',
		'ShipperCode' => 'YTO',
		'PayType' => 1,
		'MonthCode' => '7553045845',
		'ExpType' => 1,
		'Cost' => 1,
		'OtherCost' => 1,
		'Sender' =>
			array (
				'Company' => 'LV',
				'Name' => 'Taylor',
				'Mobile' => '15018442396',
				'ProvinceName' => '上海',
				'CityName' => '上海',
				'ExpAreaName' => '青浦区',
				'Address' => '明珠路',
			),
		'Receiver' =>
			array (
				'Company' => 'GCCUI',
				'Name' => 'Yann',
				'Mobile' => '15018442396',
				'ProvinceName' => '北京',
				'CityName' => '北京',
				'ExpAreaName' => '朝阳区',
				'Address' => '三里屯街道',
			),
		'Commodity' =>
			array (
				0 =>
					array (
						'GoodsName' => '鞋子',
						'Goodsquantity' => 1,
						'GoodsWeight' => 1,
					),
			),
		'AddService' =>
			array (
				0 =>
					array (
						'Name' => 'COD',
						'Value' => '1020',
					),
			),
		'Weight' => 1,
		'Quantity' => 1,
		'Volume' => 0,
		'Remark' => '小心轻放',
	);

echo $api->createOrderOnlineByJson($request_rows);




*/

defined('IP_SERVICE_URL') or define('IP_SERVICE_URL', 'http://www.kdniao.com/External/GetIp.aspx');

class Api_KdNiao
{
	private $eBusinessId; //电商ID
	private $appKey; //电商加密私钥，快递鸟提供，注意保管，不要泄漏
	private $reqURL; //请求url

	/**
	 * 构造函数
	 *
	 * @access    private
	 */
	public function __construct($e_business_id='1256046', $app_key='0011e81b-2ae7-4fe1-a775-090544e1ded7', $req_url = 'http://api.kdniao.com/Ebusiness/EbusinessOrderHandle.aspx')
	//public function __construct($e_business_id='1256046', $app_key='0011e81b-2ae7-4fe1-a775-090544e1ded7', $req_url = 'http://120.25.97.33:8081/api/apiservice')
	{
		$this->eBusinessId = $e_business_id;
		$this->appKey      = $app_key;
		$this->reqURL      = $req_url;
	}


	
	
	/**
	 * 电商Sign签名生成
	 * @param data 内容
	 * @param appkey Appkey
	 * @return DataSign签名
	 */
	public function encrypt($data, $appkey)
	{
		return urlencode(base64_encode(md5($data . $appkey)));
	}

	/**
	 * Json方式 在线下单
	 *
	 * @param array $request_data 请求的数据
	 *
	 * @return
	 *
	 * @access public
	 */
	public function createOrderOnlineByJson($request_data = array())
	{
		$request_data = json_encode($request_data, JSON_UNESCAPED_UNICODE);

		$datas             = array(
			'EBusinessID' => $this->eBusinessId,
			'RequestType' => '1001',
			'RequestData' => urlencode($request_data),
			'DataType' => '2',
		);

		$datas['DataSign'] = $this->encrypt($request_data, $this->appKey);
		$result            = $this->sendPost($this->reqURL, $datas);

		//根据公司业务处理返回的信息......

		return $result;
	}

	/**
	 * XML方式 在线下单
	 *
	 * @param array $request_data 请求的数据
	 */
	public function createOrderOnlineByXml($request_data = '')
	{
		$request_data = "<?xml version=\"1.0\" encoding=\"utf-8\" ?>".
			"<Content>".
			"<LogisticsWeight>1.5</LogisticsWeight>".
			"<OrderCode>test_123456</OrderCode>".
			"<LogisticsVol>0.5</LogisticsVol>".
			"<HQPOrderDesc>测试在线下单接口 20150510</HQPOrderDesc>".
			"<HQPPayType>1</HQPPayType>".
			"<IsNeedPay>1</IsNeedPay>".
			"<Payment>1000</Payment>".
			"<OrderType>1</OrderType>".
			"<StartDate>2015-05-10 19:36:50</StartDate>".
			"<EndDate>2015-05-11 19:36:50</EndDate>".
			"<ShipperCode>LB</ShipperCode>".
			"<LogisticCode></LogisticCode>".
			"<ToName>张三</ToName>".
			"<ToAddressArea>深圳市南山区南新路2055号</ToAddressArea>".
			"<ToTel></ToTel>".
			"<ToMobile>13800000000</ToMobile>".
			"<ToPostCode></ToPostCode>".
			"<ToProvinceID>广东省</ToProvinceID>".
			"<ToCityID>深圳市</ToCityID>".
			"<ToExpAreaID>南山区</ToExpAreaID>".
			"<FromCompany>快递鸟科技</FromCompany>".
			"<FromName>李四</FromName>".
			"<FromAddressArea>深圳市福田区华强北路211号</FromAddressArea>".
			"<FromTel></FromTel>".
			"<FromMobile>13888888888</FromMobile>".
			"<FromPostCode></FromPostCode>".
			"<FromProvinceID>广东省</FromProvinceID>".
			"<FromCityID>深圳市</FromCityID>".
			"<FromExpAreaID>福田区</FromExpAreaID>".
			"<Cost>12</Cost>".
			"<OtherCost>1</OtherCost>".
			"<Commoditys>".
			"<Commodity>".
			"<GoodsName>惠普显示器</GoodsName>".
			"<GoodsCode>ABCD_123456789</GoodsCode>".
			"<Goodsquantity>2</Goodsquantity>".
			"<GoodsPrice>850</GoodsPrice>".
			"</Commodity>".
			"<Commodity>".
			"<GoodsName>神州笔记本</GoodsName>".
			"<GoodsCode>QWERT_456456</GoodsCode>".
			"<Goodsquantity>2</Goodsquantity>".
			"<GoodsPrice>4200</GoodsPrice>".
			"</Commodity>".
			"</Commoditys>".
			"</Content>";

		$datas             = array(
			'EBusinessID' => $this->eBusinessId,
			'RequestType' => '1001',
			'RequestData' => urlencode($request_data),
			'DataType' => '1',
		);
		$datas['DataSign'] = $this->encrypt($request_data, $this->appKey);
		$result            = $this->sendPost($this->reqURL, $datas);

		//根据公司业务处理返回的信息......

		return $result;
	}

	/**
	 * Json方式 取消订单
	 *
	 * @param array $request_data 请求的数据
	 *
	 * @return
	 *
	 * @access public
	 */
	public function cancelOrderOnlineByJson($request_data = array())
	{
		$request_data = json_encode($request_data);


		$datas             = array(
			'EBusinessID' => $this->eBusinessId,
			'RequestType' => '1004',
			'RequestData' => urlencode($request_data),
			'DataType' => '2',
		);

		$datas['DataSign'] = $this->encrypt($request_data, $this->appKey);
		$result            = $this->sendPost($this->reqURL, $datas);

		//根据公司业务处理返回的信息......

		return $result;
	}

	/**
	 * Json方式 查询订单物流轨迹
	 */
	public function getOrderTracesByJson($request_data,$type=1002)
	{
		$request_data = json_encode($request_data);
		$datas             = array(
			'EBusinessID' => $this->eBusinessId,
			'RequestType' => $type,
			'RequestData' => urlencode($request_data),
			'DataType' => '2',
		);
		$datas['DataSign'] = $this->encrypt($request_data, $this->appKey);
		$result            = $this->sendPost($this->reqURL, $datas);

		//根据公司业务处理返回的信息......

		return $result;
	}

	/**
	 * XML方式 查询订单物流轨迹
	 */
	public function getOrderTracesByXml($request_data = '')
	{
		$request_data= "<?xml version=\"1.0\" encoding=\"utf-8\" ?>".
			"<Content>".
			"<OrderCode></OrderCode>".
			"<ShipperCode>SF</ShipperCode>".
			"<LogisticCode>589707398027</LogisticCode>".
			"</Content>";

		$datas             = array(
			'EBusinessID' => $this->eBusinessId,
			'RequestType' => '1002',
			'RequestData' => urlencode($request_data),
			'DataType' => '1',
		);
		$datas['DataSign'] = $this->encrypt($request_data, $this->appKey);
		$result            = $this->sendPost($this->reqURL, $datas);

		//根据公司业务处理返回的信息......

		return $result;
	}


	/**
	 * Json方式  物流信息订阅
	 */
	public function subOrderTracesByJson($request_data = array())
	{
		$request_data="{'Code': 'SF','Item': [".
			"{'No': '909261024507','Bk': 'test'},".
			"{'No': '589554393102','Bk': 'test'},".
			"{'No': '589522101958','Bk': 'test'},".
			"{'No': '909198822942', 'Bk': 'test'}".
			"]}";

		$datas             = array(
			'EBusinessID' => $this->eBusinessId,
			'RequestType' => '1005',
			'RequestData' => urlencode($request_data),
			'DataType' => '2',
		);
		$datas['DataSign'] = $this->encrypt($request_data, $this->appKey);
		$result            = $this->sendPost($this->reqURL, $datas);

		//根据公司业务处理返回的信息......

		return $result;
	}

	/**
	 * XML方式  物流信息订阅
	 */
	public function subOrderTracesByXml($request_data = '')
	{
		$request_data="<?xml version=\"1.0\" encoding=\"utf-8\" ?>".
			"<Content>".
			"<Code>SF</Code>".
			"<Items>".
			"<Item>".
			"<No>909261024507</No>".
			"<Bk>test</Bk>".
			"</Item>".
			"<Item>".
			"<No>909261024507</No>".
			"<Bk>test</Bk>".
			"</Item>".
			"</Items>".
			"</Content>";

		$datas             = array(
			'EBusinessID' => $this->eBusinessId,
			'RequestType' => '1005',
			'RequestData' => urlencode($request_data),
			'DataType' => '1',
		);
		$datas['DataSign'] = $this->encrypt($request_data, $this->appKey);
		$result            = $this->sendPost($this->reqURL, $datas);

		//根据公司业务处理返回的信息......

		return $result;
	}


	/**
	 * Json方式 电子面单
	 *
	 * @param array $request_data 请求的数据
	 *
	 * @return
	 *
	 * @access public
	 */
	public function createWayBillOnlineByJson($request_data = array())
	{
		$request_data = json_encode($request_data);

		$datas             = array(
			'EBusinessID' => $this->eBusinessId,
			'RequestType' => '1007',
			'RequestData' => urlencode($request_data),
			'DataType' => '2',
		);

		$datas['DataSign'] = $this->encrypt($request_data, $this->appKey);
		$result            = $this->sendPost($this->reqURL, $datas);

		//根据公司业务处理返回的信息......

		return $result;
	}


	/**
	 *  post提交数据
	 * @param  string $url 请求Url
	 * @param  array $datas 提交的数据
	 * @return url响应返回的html
	 */
	public function sendPost($url, $datas)
	{
		/*
		$temps = array();
		foreach ($datas as $key => $value)
		{
			$temps[] = sprintf('%s=%s', $key, $value);
		}
		$post_data  = implode('&', $temps);
		$url_info   = parse_url($url);
		$httpheader = "POST " . $url_info['path'] . " HTTP/1.0\r\n";
		$httpheader .= "Host:" . $url_info['host'] . "\r\n";
		$httpheader .= "Content-Type:application/x-www-form-urlencoded\r\n";
		$httpheader .= "Content-Length:" . strlen($post_data) . "\r\n";
		$httpheader .= "Connection:close\r\n\r\n";
		$httpheader .= $post_data;
		$fd = fsockopen($url_info['host'], 80);
		fwrite($fd, $httpheader);
		$gets = "";
		while (!feof($fd))
		{
			$gets .= fread($fd, 128);
		}
		
		fclose($fd);
		*/
		$gets = get_url($url, $datas);
		return $gets;
	}

	public function buildForm( $order_id,$logistic_code ){

		//OrderCode:需要打印的订单号，和调用快递鸟电子面单的订单号一致，PortName：本地打印机名称，请参考使用手册设置打印机名称。支持多打印机同时打印。
		//$request_data = '[{"OrderCode":"'.$order_id.'","PortName":"Fax"}]'; 

		$request_data = json_encode([['OrderCode'=>$order_id,'LogisticCode'=>$logistic_code,'PortName'=>'Fax']]);
		
		$request_data_encode = urlencode($request_data);
		//$data_sign = $this->encrypt(get_client_ip().$request_data_encode, $this->appKey);
		$data_sign = $this->encrypt(get_ip().$request_data, $this->appKey);
		//是否预览，0-不预览 1-预览
		$is_priview = '1';
		$api_url = 'http://www.kdniao.com/External/PrintOrder.aspx';


		// $data = ['RequestData'=>$request_data,'EBusinessID'=>$this->eBusinessId,'DataSign'=>$data_sign,'is_priview'=>$is_priview];
		// $headers = array('Content-Type: application/x-www-form-urlencoded');
		// $curl = curl_init(); // 启动一个CURL会话
		// curl_setopt($curl, CURLOPT_URL, $api_url); // 要访问的地址
		// curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0); // 对认证证书来源的检查
		// curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0); // 从证书中检查SSL加密算法是否存在
		// curl_setopt($curl, CURLOPT_USERAGENT, $_SERVER['HTTP_USER_AGENT']); // 模拟用户使用的浏览器
		// curl_setopt($curl, CURLOPT_FOLLOWLOCATION, 1); // 使用自动跳转
		// curl_setopt($curl, CURLOPT_AUTOREFERER, 1); // 自动设置Referer
		// curl_setopt($curl, CURLOPT_POST, 0); // 发送一个常规的Post请求
		// curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data)); // Post提交的数据包
		// curl_setopt($curl, CURLOPT_TIMEOUT, 30); // 设置超时限制防止死循环
		// curl_setopt($curl, CURLOPT_HEADER, 0); // 显示返回的Header区域内容
		// curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1); // 获取的信息以文件流的形式返回
		// curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
		// $result = curl_exec($curl); // 执行操作

		// // if (curl_errno($curl)) {
		// //     echo 'Errno'.curl_error($curl);//捕抓异常
		// // }
		// // curl_close($curl); // 关闭CURL会话
		// echo($result);
		// return;
		//组装表单
		$form = '<form id="form" method="POST" action="'.$api_url.'"><input type="hidden" name="RequestData" value=\''.$request_data.'\'/><input type="hidden" name="EBusinessID" value="'.$this->eBusinessId.'"/><input type="hidden" name="DataSign" value="'.$data_sign.'"/><input type="hidden" name="IsPriview" value="'.$is_priview.'"/><script>form.submit();</script>';
		print_r($form);die();
	}
}

/**
 * 判断是否为内网IP
 * @param ip IP
 * @return 是否内网IP
 */
function is_private_ip($ip) {
    return !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
}

/**
 * 获取客户端IP(非用户服务器IP)
 * @return 客户端IP
 */
function get_client_ip() {
	//获取客户端IP
	if(getenv('HTTP_CLIENT_IP') && strcasecmp(getenv('HTTP_CLIENT_IP'), 'unknown')) {
        $ip = getenv('HTTP_CLIENT_IP');
    } elseif(getenv('HTTP_X_FORWARDED_FOR') && strcasecmp(getenv('HTTP_X_FORWARDED_FOR'), 'unknown')) {
        $ip = getenv('HTTP_X_FORWARDED_FOR');
    } elseif(getenv('REMOTE_ADDR') && strcasecmp(getenv('REMOTE_ADDR'), 'unknown')) {
        $ip = getenv('REMOTE_ADDR');
    } elseif(isset($_SERVER['REMOTE_ADDR']) && $_SERVER['REMOTE_ADDR'] && strcasecmp($_SERVER['REMOTE_ADDR'], 'unknown')) {
        $ip = $_SERVER['REMOTE_ADDR'];
    }

	if(!$ip || is_private_ip($ip)) {
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, IP_SERVICE_URL);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		$output = curl_exec($ch);
		return $output;
	}
	else{
		return $res;
	}
}

?>