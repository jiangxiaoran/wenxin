<?php if (!defined('ROOT_PATH')){exit('No Permission');}

require_once LIB_PATH . '/Api/wx/lib/WxPay.Api.php';
require_once LIB_PATH . '/Api/wx/lib/WxPay.Notify.php';

/**
 * @author     Xinze <xinze@live.cn>
 */
class Payment_WxJsModel extends  Payment_WxNativeModel
{
 
 public $payment_channel_code = "wxjs";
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
public function prePay($order_row)
{

    if ($order_row)
    {
        $this->order = $order_row;
    }
    $this->payment['jump_url'] = $this->payment['jump_url'] . '?order_id=' . $order_row['order_id'];

    //1 == order_state_id  待付款状态
    if (StateCode::ORDER_PAID_STATE_YES == $this->order['trade_is_paid'])
    {
        throw new Exception('订单状态不为待付款状态');
    }

    $out_trade_no = $this->order['order_id'];
    $subject = $this->order['trade_title'];
    $trade_remark = '';
    $extra_common_param = '';

    $total_fee = $this->order['trade_payment_amount'];
    $time = time();

    include_once LIB_PATH . '/Api/wx/WxPay.JsApiPay.php';


    $tools = new JsApiPay();
    $openId = $_GET['openid'] ? $_GET['openid'] : $tools->GetOpenid();


    $input = new WxPayUnifiedOrder();
    $input->SetBody($subject);
    $input->SetAttach($extra_common_param);
    $input->SetOut_trade_no($out_trade_no);
    $input->SetTotal_fee($total_fee * 100);
    $input->SetTime_start(date('YmdHis'), $time);
    $input->SetGoods_tag($trade_remark);
    $input->SetNotify_url($this->payment['notify_url']);
    $input->SetTrade_type('JSAPI');
    $input->SetOpenid($openId);

    error_log(var_export($input,true),3,__FILE__.'.log');

    $result = WxPayApi::unifiedOrder($input);

    error_log(var_export($result,true),3,__FILE__.'.log');

    if ($result && 'SUCCESS' == $result['result_code'])
    {

    }
    else {
        Zero_Log::log('GetPayUrl RES:=' . encode_json($result), Zero_Log::INFO, 'pay_wxjs_info');
        throw new Exception(encode_json($result));
    }

    $jsApiParameters = $tools->GetJsApiParameters($result);
//    $editAddress = $tools->GetEditAddressParameters();

//    Zero_Log::log('GetPayUrl RES:=' . encode_json($jsApiParameters), Zero_Log::INFO, 'pay_wxjs_info');
//    throw new Exception(encode_json($jsApiParameters));


    return $jsApiParameters;
}
    /**
     * 支付
     *
     * @access public
     */
    public function pay($order_row)
    {   
        
        if ($order_row)
        {
            $this->order = $order_row;
        }
        
        $this->payment["jump_url"] = $this->payment["jump_url"] . "?order_id=" . $order_row["order_id"] . "&from=" . s('from');
        $jump_url = $this->payment["jump_url"];
        


        //1 == order_state_id  待付款状态
        if (StateCode::ORDER_PAID_STATE_YES == $this->order['trade_is_paid'])
        {
            throw new Exception('订单状态不为待付款状态');
        }
        
        //商户订单号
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
        
        
        include_once LIB_PATH . '/Api/wx/WxPay.JsApiPay.php';

        //①、获取用户openid
        $tools = new JsApiPay();

        $openId = $tools->GetOpenid(); 

        //②、统一下单
        $input = new WxPayUnifiedOrder();
        $input->SetBody($subject);
        $input->SetAttach($extra_common_param);
        $input->SetOut_trade_no($out_trade_no);
        $input->SetTotal_fee($total_fee * 100);
        $input->SetTime_start(date("YmdHis"), $time);
        $input->SetTime_expire(date("YmdHis", $time + 60 * 10));
        $input->SetGoods_tag($trade_remark);
        $input->SetNotify_url($this->payment['notify_url']);
        $input->SetTrade_type("JSAPI");
        $input->SetOpenid($openId);
        $result = WxPayApi::unifiedOrder($input);
        
      
       
        if ($result && 'SUCCESS' == $result['result_code'])
        {
            
        }
        else
        {
            
            Zero_Log::log('GetPayUrl RES:=' . encode_json($result), Zero_Log::INFO, 'pay_wxjs_info');
            throw new Exception(encode_json($result));
        }
    
    
        $jsApiParameters = $tools->GetJsApiParameters($result);
        
        //获取共享收货地址js函数参数
        $editAddress = $tools->GetEditAddressParameters();
        
        
        //③、在支持成功回调通知中处理成功之后的事宜，见 notify.php
        /**
         * 注意：
         * 1、当你的回调地址不可访问的时候，回调通知会失败，可以通过查询订单来确认支付是否成功
         * 2、jsapi支付时需要填入用户openid，WxPay.JsApiPay.php中有获取openid流程 （文档可以参考微信公众平台“网页授权接口”，
         * 参考http://mp.weixin.qq.com/wiki/17/c0f37d5704f0b64713d5d2c37b468d75.html）
         */
       
        if ($jsApiParameters)
        {
            
        }
        else
        {   
           
            Zero_Log::log('GetPayUrl RES:=' . encode_json($jsApiParameters), Zero_Log::INFO, 'pay_wxjs_info');
            throw new Exception(encode_json($jsApiParameters));
        }
        
        $jump_url = $this->payment['jump_url'];

          
        print <<<EOT

<html>
<head>
    <meta http-equiv="content-type" content="text/html;charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/> 
    <title>微信支付</title>
    <script type="text/javascript">
	//调用微信JS api 支付
	function jsApiCall()
	{
		WeixinJSBridge.invoke(
			'getBrandWCPayRequest',
			{$jsApiParameters},
			function(res){
				WeixinJSBridge.log(res.err_msg);

				if (res.err_msg == "get_brand_wcpay_request:ok")
				{
                    alert('支付成功');


				    window.location.href = "{$jump_url}";
				}
				else
				{
                    if (res.err_msg == "get_brand_wcpay_request:cancel")
                    {
				        alert('取消支付');
                        history.back(-1);
                    }
				    else
				    {
				        alert(res.err_code+res.err_desc+res.err_msg);
                        history.back(-1);
				    }
				}
			}
		);
	}

	function callpay()
	{
		if (typeof WeixinJSBridge == "undefined"){
		    if( document.addEventListener ){
		        document.addEventListener('WeixinJSBridgeReady', jsApiCall, false);
		    }else if (document.attachEvent){
		        document.attachEvent('WeixinJSBridgeReady', jsApiCall); 
		        document.attachEvent('onWeixinJSBridgeReady', jsApiCall);
		    }
		}else{
		    jsApiCall();
		}
	}
	</script>
	<script type="text/javascript">
	//获取共享地址
	function editAddress()
	{
		WeixinJSBridge.invoke(
			'editAddress',
			{$editAddress},
			function(res){
				var value1 = res.proviceFirstStageName;
				var value2 = res.addressCitySecondStageName;
				var value3 = res.addressCountiesThirdStageName;
				var value4 = res.addressDetailInfo;
				var tel = res.telNumber;
				
				alert(value1 + value2 + value3 + value4 + ":" + tel);
			}
		);
	}
	
	/*
	window.onload = function(){
		if (typeof WeixinJSBridge == "undefined"){
		    if( document.addEventListener ){
		        document.addEventListener('WeixinJSBridgeReady', editAddress, false);
		    }else if (document.attachEvent){
		        document.attachEvent('WeixinJSBridgeReady', editAddress); 
		        document.attachEvent('onWeixinJSBridgeReady', editAddress);
		    }
		}else{
			editAddress();
		}
	};
	*/
	

	window.onload = function(){
		if (typeof WeixinJSBridge == "undefined"){
		    if( document.addEventListener ){
		        document.addEventListener('WeixinJSBridgeReady', callpay, false);
		    }else if (document.attachEvent){
		        document.attachEvent('WeixinJSBridgeReady', callpay); 
		        document.attachEvent('onWeixinJSBridgeReady', callpay);
		    }
		}else{
			callpay();
		}
	};

	</script>
</head>
<body>
	<!--
    <br/>
    <font color="#9ACD32"><b>该笔订单支付金额为<span style="color:#f00;font-size:50px">1分</span>钱</b></font><br/><br/>
	<div align="center">
		<button style="width:210px; height:50px; border-radius: 15px;background-color:#FE6714; border:0px #FE6714 solid; cursor: pointer;  color:white;  font-size:16px;" type="button" onclick="callpay()" >立即支付</button>
	</div>-->
</body>
</html>
EOT;
        die();
    }


}

?>


