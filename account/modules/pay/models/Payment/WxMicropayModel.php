<?php if (!defined('ROOT_PATH')){exit('No Permission');}
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2020\1\6 0006
 * Time: 16:26
 */
require_once LIB_PATH . '/Api/wx/lib/WxPay.Api.php';
require_once LIB_PATH . '/Api/wx/WxPay.MicroPay.php';


class Payment_WxMicropayModel extends  Payment_WxNativeModel
{
    
    public $payment_channel_code = "wxmicro";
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
    public function pay($order_row)
    {
        $this->order = $order_row;
        $out_trade_no = $this->order['order_id'];
        $body = $this->order['trade_title'];
        $total_fee = $this->order['trade_payment_amount'];
        $auth_code = $this->order['auth_code'];

        try {
            $input = new WxPayMicroPay();
            $input->SetAuth_code($auth_code);
            $input->SetBody($body);
            $input->SetTotal_fee($total_fee * 100);
            $input->SetOut_trade_no($out_trade_no);
            // 通知支付成功
            //$input->SetNotify_url($this->payment['notify_url']);

            //
            $microPay = new MicroPay();

           
            $result = $microPay->pay($input);
             
            if('SUCCESS' == $result['result_code'])
            {
                $return_url = $this->payment['return_url'];

                $data = [] ;
                $data["status"] = 200 ;
                $data["message"] = "下单成功";
                $data["data"]["redirect_url"] = $return_url.'?order_id='.$out_trade_no.'&from=cash' ;
                $data["data"]["order_id"] = $out_trade_no ;
                $data["data"]["total_fee"] = $total_fee ;
                // 微信支付成功，返回结果
                return  $data ;
               
                //location_to($redirect_url);
            }
            else
            {
                throw new Exception(encode_json($result));
                exit();
            }


        } catch(Exception $e) {
            
            Zero_Log::log('GetPayUrl RES:=' . json_encode($e), 'pay_wxmicropay_info',Zero_Log::INFO);
            throw new Exception(encode_json($e));
        }
    }

}

?>

