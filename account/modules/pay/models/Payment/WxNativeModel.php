 <?php if (!defined('ROOT_PATH')){exit('No Permission');}

require_once LIB_PATH . '/Api/wx/lib/WxPay.Api.php';
require_once LIB_PATH . '/Api/wx/lib/WxPay.Notify.php';

/**
 * @author     Xinze <xinze@live.cn>
 */
class Payment_WxNativeModel extends  WxPayNotify implements Payment_Interface
{
	/**
	 * 支付接口配置信息
	 *
	 * @var array
	 */
    protected $payment;
	/**
	 * 订单信息
	 *
	 * @var array
	 */
	protected $order;
	/**
	 * 支付接口标识
	 *
	 * @var string
	 */
	private $code = 'wx_native';
	/**
	 * 发送至支付宝的参数
	 *
	 * @var array
	 */
	private $parameter;

	/**
	 * 订单类型 buy商品购买,   deposit预存款充值
	 * @var unknown
	 */
	private $order_type;


	/**
	 * 通知结果
	 * @var unknown
	 */
	private $verifyResult = false;
	private $verifyData = array();

	private $returnResult = false;
	private $returnData = array();


	public $payment_channel_code = "wxnative";

	/**
	 * Constructor
	 *
	 * @param  array $payment_row 支付平台信息
	 * @param  array $order_row 订单信息
	 * @access public
	 */
	public function __construct($payment_row = array(), $order_row = array())
	{
		$this->payment = $payment_row;
		$this->order   = $order_row;


		/**
		 * TODO: 修改这里配置为您自己申请的商户信息
		 * 微信公众号信息配置
		 *
		 * APPID：绑定支付的APPID（必须配置，开户邮件中可查看）
		 *
		 * MCHID：商户号（必须配置，开户邮件中可查看）
		 *
		 * KEY：商户支付密钥，参考开户邮件设置（必须配置，登录商户平台自行设置）
		 * 设置地址：https://pay.weixin.qq.com/index.php/account/api_cert
		 *
		 * APPSECRET：公众帐号secert（仅JSAPI支付的时候需要配置， 登录公众平台，进入开发者中心可设置），
		 * 获取地址：https://mp.weixin.qq.com/advanced/advanced?action=dev&t=advanced/dev&token=2005451881&lang=zh_CN
		 * @var string
		 */
		$this->payment['appid'] = $payment_row['appid'];
		$this->payment['mchid']	= $payment_row['mchid'];
		$this->payment['key'] = $payment_row['key'];
		$this->payment['appsecret'] = $payment_row['appsecret'];
		

		//=======【证书路径设置】=====================================
		/**
		 * TODO：设置商户证书路径
		 * 证书路径,注意应该填写绝对路径（仅退款、撤销订单时需要，可登录商户平台下载，
		 * API证书下载地址：https://pay.weixin.qq.com/index.php/account/api_cert，下载之前需要安装商户操作证书）
		 * @var path
		 */
		$this->payment['sslcert_path'] = LIB_PATH . '/Api/wx/cert/apiclient_cert.pem';
		$this->payment['sslkey_path'] = LIB_PATH . '/Api/wx/cert/apiclient_key.pem';


		//=======【curl代理设置】===================================
		/**
		 * TODO：这里设置代理机器，只有需要代理的时候才设置，不需要代理，请设置为0.0.0.0和0
		 * 本例程通过curl使用HTTP POST方法，此处可修改代理服务器，
		 * 默认CURL_PROXY_HOST=0.0.0.0和CURL_PROXY_PORT=0，此时不开启代理（如有需要才设置）
		 * @var unknown_type
		 */

		$this->payment['curl_proxy_host'] = "0.0.0.0";//"10.152.18.220";
		$this->payment['curl_proxy_port'] = 0;//8080;

		//=======【上报信息配置】===================================
		/**
		 * TODO：接口调用上报等级，默认紧错误上报（注意：上报超时间为【1s】，上报无论成败【永不抛出异常】，
		 * 不会影响接口调用流程），开启上报之后，方便微信监控请求调用的质量，建议至少
		 * 开启错误上报。
		 * 上报等级，0.关闭上报; 1.仅错误出错上报; 2.全量上报
		 * @var int
		 */
		$this->payment['report_levenl'] = 1;


		//↑↑↑↑↑↑↑↑↑↑请在这里配置您的基本信息↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑
		// 支付类型 ，无需修改
		$this->payment['payment_type'] = "NATIVE";

		//服务器异步通知页面路径
		$this->payment['notify_url'] = Zero_Registry::get('app_url') . "/api/payment/wx/notify_url.php";
		//需http://格式的完整路径，不允许加?id=123这类自定义参数

		//页面跳转同步通知页面路径
		$this->payment['return_url'] = Zero_Registry::get('app_url') . "/api/payment/wx/return_url.php";
		//需http://格式的完整路径，不允许加?id=123这类自定义参数


		//检测订单状态url
		$this->payment['check_url'] = Zero_Registry::get('app_url') . "/api/payment/wx/check_url.php";

		//操作中断返回地址
		$this->payment['merchant_url'] = Zero_Registry::get('app_url') . "/api/payment/wx/merchant_url.php";
        
        
        $this->payment['jump_url'] = Zero_Registry::get('app_url') . "/api/payment/wx/return_url.php";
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

	/**
	 * 支付
	 *
	 * @access public
	 */
	public function pay($order_row,$app = false)
	{	

		if ($order_row)
		{
			$this->order = $order_row;
		}

		$this->payment["jump_url"] = $this->payment["jump_url"] . "?order_id=" . $order_row["order_id"] . "&from=" .s("from");

		if( $order_row['notify_url'] ){
			$this->payment["jump_url"] = $order_row['notify_url'];
		}

		if( $order_row['check_url'] ){
			$this->payment["jump_url"] = $order_row['check_url'];
		}

		if( $order_row['return_url'] ){
			$this->payment["jump_url"] = $order_row['return_url'];
		}

		//1 == order_state_id  待付款状态
        if (StateCode::ORDER_PAID_STATE_YES == $this->order['trade_is_paid'])
		{
			throw new Exception('订单状态不为待付款状态');
		}

		//商户订单号
		//$out_trade_no = $this->order['consume_trade_id'];  //使用交易支付订单号,pay_consume_trade_combine 多订单支付
		$out_trade_no = $this->order['order_id'];
		//商户网站订单系统中唯一订单号，必填

		//订单名称
		$subject = $this->order['trade_title'];
		$detail    = isset($this->order['trade_desc']) ? $this->order['trade_desc'] : '';
		$trade_remark    = isset($this->order['trade_remark']) ? $this->order['trade_remark'] : '';
		//必填

		//付款金额
		$total_fee = $this->order['trade_payment_amount'];

		$quantity = isset($this->order['quantity']) ? $this->order['quantity'] : 1;

		$extra_common_param = '';

		$time = time();

		include_once LIB_PATH . '/Api/wx/WxPay.NativePay.php';

		$notify = new NativePay();

		$input = new WxPayUnifiedOrder();
		$input->SetBody($subject);
		$input->SetAttach($extra_common_param);
		$input->SetOut_trade_no($out_trade_no);
		$input->SetTotal_fee($total_fee * 100);
		$input->SetTime_start(date("YmdHis"), $time);
		//$input->SetTime_expire(date("YmdHis", $time + 60 * 10));
		$input->SetGoods_tag($trade_remark);
		$input->SetNotify_url($this->payment['notify_url']);
		if($_GET['trade_type'] || $_POST['trade_type']){
             $input->SetTrade_type('APP');
        }else{
             $input->SetTrade_type("NATIVE");
        }
        
		$input->SetProduct_id($out_trade_no);

		// if($_GET['trade_type']){
  //            $input->SetTrade_type('APP');
  //       }else{
  //            $input->SetTrade_type("NATIVE");
  //       }

		$result = $notify->GetPayUrl($input);
		
		

		if ($result && 'SUCCESS' == $result['result_code'])
		{

		}
		else
		{
			$return_msg = $result["return_msg"];
			$return_msg = urlencode($return_msg);
			throw new Exception($return_msg);
		}


		if ($app === true)
        {
            return $result;
        }

		$code_url  = $result["code_url"];
		$url_data  = urlencode($code_url);

		$check_url = $this->payment['check_url'];
		$jump_url  = $this->payment['jump_url'];
		
        
		$res_row = array();
		$res_row['url_data'] = $url_data;
		$res_row['check_url'] = $check_url;
		$res_row['jump_url'] = $jump_url;
		$base_url = Zero_Registry::get('base_url');

		$test = json_encode( $result );
		print <<<EOT
<!DOCTYPE html>
<html>
<head>
	<meta content="text/html; charset=utf-8" http-equiv="Content-Type">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<script type="text/javascript" src="./account/static/src/common/js/libs.min.js?v=4.3.10"></script>
	<title>微信二维码</title>
	<style type="text/css">
	body {
		background:#fff;
		width: 100%;
		z-index: -10;
		padding: 0;
	}
	</style>
</head>
<body>
<div id="content" align="center">
    <div style="margin-left: 10px;margin-top:100px;color:#556B2F;font-size:30px;font-weight: bolder;">扫描支付模式</div><br/>
	<img alt="模式二扫码支付" src="{$base_url}/shop/api/qrcode.php?data={$url_data}" style="width:300px;height:px;"/>
</div>
<script type="text/javascript">
	var ajaxlock = false;
	var ajaxhandle;

	function synclogin(){

		if (!ajaxlock) {
			
			$.post("{$check_url}",{order_id:"{$out_trade_no}"},function(json){
				//console.log(json);
				if (json.status) {
					console.log(json.status);
					if (json.status==200) {
						alert('付款成功');
						ajaxlock = true;
						window.location.href = "{$jump_url}";
						clearInterval(ajaxhandle);
					}
				}
				ajaxlock = false;
			},'json');
		}
	}
	$(function(){
		ajaxhandle = setInterval("synclogin()",5000);
	});
</script>
</body>
</html>
EOT;
		die();
	}

	public function getPayResult($I_Ejk)
	{
		return $I_Ejk["trade_status"] == "TRADE_SUCCESS";
	}
	public function verifyNotify()
	{
		$this->Handle(false);
		return $this->verifyResult;
	}
	public function verifyReturn($QLWEC = null)
	{
		$eifyw = array();
		if ($QLWEC) {
			$HaKfM = new WxPayOrderQuery();
			$HaKfM->SetOut_trade_no($QLWEC);
			$eifyw = WxPayApi::orderQuery($HaKfM);
		}
		Zero_Log::log("\$return_result=" . encode_json($eifyw), "pay_wx_return", Zero_Log::INFO);
		$this->verifyData = $eifyw;
		if (isset($eifyw["trade_state"]) && "SUCCESS" == $eifyw["trade_state"]) {
			$this->returnResult = true;
		} else {
			$this->returnResult = false;
		}
		return $this->returnResult;
	}

	public function sign($parameter)
	{
		$sign_str = '';

		$sign_str = $this->getSignature($parameter, $parameter['key']);

		return $sign_str;
	}

	public function getSignature($parameter, $cp_key = null)
	{
	}

	/**
	 * 制作支付接口的请求地址 发送请求
	 *
	 * @access public
	 */
	public function request()
	{
	}

	/**
	 * 得到异步返回数据
	 *
	 * @access public
	 */
	public function getNotifyData()
	{
		$notify_row = $this->getReturnData();

		$notify_row['deposit_async']         = 1;

		return $notify_row;
	}

	/**
	 * 得到同步返回数据
	 *
	 * @access public
	 */
	public function getReturnData($Consume_TradeModel = null)
	{
		if (!$Consume_TradeModel)
		{
			/*
			$Consume_TradeModel = new Consume_TradeModel();

			$order_id = $notify_param['out_trade_no'];
			$notify_param = $Consume_TradeModel->getTradeByOrderId($order_id);
			*/
		}


		$notify_param = $this->verifyData;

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


	//查询订单

	public function NotifyProcess($data, &$msg)
	{
		Zero_Log::log("call back:" . json_encode($data), 'pay_wxnative_notify', Zero_Log::INFO);
		$notfiyOutput = array();

		if(!array_key_exists("transaction_id", $data)){
			$msg = "输入参数不正确";
			return false;
		}
		//查询订单，判断订单真实性
		if(!$this->Queryorder($data["transaction_id"])){
			$msg = "订单查询失败";
			return false;
		}

		$this->verifyResult = true;
		$this->verifyData = $data;

		Zero_Log::log('$data:' . encode_json($data), 'pay_wxnative_notify', Zero_Log::INFO);

		return true;
	}

	//重写回调处理函数

	public function Queryorder($transaction_id)
	{
		$input = new WxPayOrderQuery();
		$input->SetTransaction_id($transaction_id);
		$result = WxPayApi::orderQuery($input);

		Zero_Log::log("query:" . json_encode($result), 'pay_wxnative_notify', Zero_Log::INFO);

		if(array_key_exists("return_code", $result)
			&& array_key_exists("result_code", $result)
			&& $result["return_code"] == "SUCCESS"
			&& $result["result_code"] == "SUCCESS")
		{
			return true;
		}
		return false;
	}

	public function getChannelId(){
        return $this->payment['payment_channel_id'];
    }

    public function refund( $trade_row ){

	    try{
			$out_trade_no = $trade_row["out_trade_no"];
			$total_fee = $trade_row["total_fee"];
			$refund_fee = $trade_row["refund_fee"];
			$input = new WxPayRefund();
			$input->SetOut_trade_no($out_trade_no);
			$input->SetTotal_fee($total_fee);
			$input->SetRefund_fee($refund_fee);

			require_once LIB_PATH . '/Api/wx/lib/WxPay.Config.php';

			$config = new WxPayConfig();
		    $input->SetOut_refund_no("sdkphp".date("YmdHis"));
		    $input->SetOp_user_id($config->GetMerchantId());

		
			$result = WxPayApi::refund($config, $input);
			if ($result && 'SUCCESS' == $result['result_code'])
			{
				location_to($mweb_url);
			}
			else
			{
				
				throw new Exception(encode_json($result));
			}

		} catch(Exception $e) {

			Zero_Log::log('$data:' . encode_json($e), 'pay_refund', Zero_Log::INFO);

		}
    }

    public function refundQuery(){
    	$flag = false;
    	$out_refund_no = $_REQUEST["out_refund_no"];
		$input = new WxPayRefundQuery();
		$input->SetOut_refund_no($out_refund_no);

		require_once LIB_PATH . '/Api/wx/lib/WxPay.Config.php';

		$config = new WxPayConfig();
		
		$result = WxPayApi::refundQuery($config, $input);
		if ($result && 'SUCCESS' == $result['result_code'])
		{
			$flag = true;
		}
		return $flag;
    }
}

?>

