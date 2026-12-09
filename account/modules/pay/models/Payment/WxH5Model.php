<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
require_once LIB_PATH . '/Api/wx/lib/WxPay.Api.php';
require_once LIB_PATH . '/Api/wx/lib/WxPay.Notify.php';

class Payment_WxH5Model extends Payment_WxNativeModel
{
	public $payment_channel_code = "wxh5";
	public function pay($order_row)
	{
		//$this->payment['jump_url'] = $this->payment['jump_url'] . '?order_id=' . $order_row['order_id'];
        $vY833 = $this->prePay($order_row);
		exit();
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

	public function prePay($order_row)
	{
	    //isset($this->order['trade_remark'])
		//$this->order['trade_remark']
        //isset($this->order['quantity'])
		//$this->order['quantity']
		//isset($this->order['trade_desc'])
		//$this->order['trade_desc']
		//exit();

        $this->order = $order_row;

        $this->payment["jump_url"] = $this->payment["jump_url"] . "?order_id=" . $order_row["order_id"] . "&from=" . s('from');


        if(StateCode::ORDER_PAID_STATE_YES == $this->order['trade_is_paid'])
		{
            throw new Exception('订单状态不为待付款状态');
            exit();
		}

        $input = new WxPayUnifiedOrder();

		$out_trade_no = $this->order['order_id'];
		$input->SetProduct_id($out_trade_no);

        $subject = $this->order['trade_title'];
        $input->SetBody($subject);

            $total_fee = $this->order['trade_payment_amount'];
            $input->SetTotal_fee($total_fee * 100);

		$extra_common_param = '';


		$trade_remark = '';

		//$ni1ub = Zero_Registry::get('base_url');

		$input->SetGoods_tag($trade_remark);


		$input->SetAttach($extra_common_param);

		$input->SetTrade_type('MWEB');

		$input->SetNotify_url($this->payment['notify_url']);

		//$hmojQ = 1;
        //$KTjEG = '';
		$input->SetOut_trade_no($out_trade_no);

        $time = time();
		$input->SetTime_start(date('YmdHis'), $time);


        include_once LIB_PATH . '/Api/wx/WxPay.NativePay.php';
        $notify = new NativePay();
        $result = $notify->GetPayUrl($input);
        if('SUCCESS' == $result['result_code'])
		{
            $mweb_url = $result['mweb_url'];
            $url_data = urlencode($mweb_url);

            $check_url = $this->payment['check_url'];
            $jump_url = $this->payment['jump_url'];
            $return_url = $this->payment['return_url'];

            // 微信 MWEB 付完后靠 mweb_url 上的 redirect_url 回商户页。
            // 与 jump_url 对齐：return_url.php?order_id&from → order_proxy → /wap/#/pages/order/orderFinish
            // （此前只算了 $redirect_url 未拼上，安全猫/H5 付完落地会与商城不一致）
            $redirect_raw = $jump_url ? $jump_url : ($return_url . '?order_id=' . $out_trade_no);
            $redirect_url = urlencode($redirect_raw);
            if ($redirect_url !== '' && strpos($mweb_url, 'redirect_url=') === false)
            {
                $mweb_url .= (strpos($mweb_url, '?') === false ? '?' : '&') . 'redirect_url=' . $redirect_url;
            }

            $res_row = array();
            $res_row['jump_url'] = $jump_url;
            $res_row['check_url'] = $check_url;
            $res_row['url_data'] = $url_data;
            $res_row['redirect_url'] = $redirect_raw;

            location_to($mweb_url);
		}
		else
		{
            throw new Exception(encode_json($result));
            exit();
		}


        //Zero_Log::log('GetPayUrl RES:=' . encode_json($result), Zero_Log::INFO, 'pay_wx_info');
	}
}

?>

