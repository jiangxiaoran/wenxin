<?php if (!defined('ROOT_PATH')){exit('No Permission');}

include_once LIB_PATH . '/Api/allinpay/src/SDK/yunClient.php';
include_once LIB_PATH . '/Api/allinpay/src/Config/conf.php';


/**
 * @author     Xinze <xinze@live.cn>
 */
class Allinpay_OrderService
{
    private  $config;

    /**
     * [depositApply 充值申请]
     * @param array $request  
     * @return [type] [description]
     */
    public function depositApply( $request ){
        $yunClient = new yunClient();
        $param["bizOrderNo"] = $request['bizOrderNo'];
        $param["bizUserId"]  = $request['bizUserId'];
        $param["accountSetNo"] = "400193";
        $param["amount"] = $request['amount'];
        $param["fee"] = $request['fee'];
        $param["validateType"] = $request['validateType'];
        $param["frontUrl"] = $request['frontUrl'];
        $param["backUrl"]  = $request['backUrl'];
        $param["payMethod"] = $request['payMethod'];
        $param["industryCode"] = "1910";
        $param["industryName"] = "其他";
        $param["source"] = $request['source'];
        $param["extendInfo"] = json_encode($request['extendInfo']);
        $method = "allinpay.yunst.orderService.depositApply";
        $data = $yunClient->request($method,$param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }


    /**
     * [consumeApply 消费申请]
     * @param array $request 
     * @return [type] [description]
     */
    public function consumeApply( $request ){
        $yunClient = new yunClient();
        $param["payerId"] = $request['payerId'];
        $param["recieverId"] = '#yunBizUserId_B2C#';
        $param["amount"] = $request['amount'];
        $param["fee"] = $request['fee'];
        $param["bizOrderNo"] = $request['bizOrderNo'];
        $param["validateType"] = $request['validateType'];
        $param["validateType"] = $request['validateType'];
        $param["splitRule"] = $request['splitRule'];
        $param["frontUrl"] = $request['frontUrl'];
        $param["backUrl"] = $request['backUrl'];
        $param["payMethod"] = $request['payMethod'];
        $param["industryCode"] = "1910";
        $param["industryName"] = "其他";
        $param["source"] = $request['source'];
        $param["extendInfo"] = $request['extendInfo'];;
        $method = "allinpay.yunst.orderService.consumeApply";
        $data = $yunClient->request($method,$param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }


    /**
     * [agentCollectApply 托管代收]
     * 支付方式【收银宝快捷支付】
     * @return [type] [description]
     */
    public function agentCollectApply($request)
    {
        $yunClient = new yunClient();
        $param["bizOrderNo"] = $request['bizOrderNo'];
        $param["payerId"] = $request['payerId'];
        $param["recieverList"] = $request['recieverList'];
        $param["tradeCode"] = "3001";
        $param["amount"] = $request['amount'];
        $param["backUrl"]  = $request['backUrl'];
        $param["validateType"] = $request['validateType'];
        $param["frontUrl"]  = $request['frontUrl'];
        $param["payMethod"] = $request['payMethod'];
        $param["industryCode"] = "1910";
        $param["industryName"] = "其他";
        $param["source"] = $request['source'];
        $param["extendInfo"] = json_encode($request['extendInfo']);
        $method = "allinpay.yunst.orderService.agentCollectApply";
        $data = $yunClient->request($method,$param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /**
     * [signalAgentPay 单笔托管代付]
     */
    public function signalAgentPay($request)
    {
        $yunClient = new yunClient();
        $param["bizOrderNo"] = $request['bizOrderNo'];
        $param["collectPayList"] = $request['collectPayList'];
        $param["bizUserId"] = $request['bizUserId'];
        $param["backUrl"] = $request['backUrl'];
        $param["amount"] = $request['amount'];
        $param["fee"] = $request['fee'];
        $param["accountSetNo"] = "400193";
        $param["tradeCode"] = "4001";
        $param['splitRuleList'] = $request['splitRuleList'];
        $param["extendInfo"] = json_encode($request['extendInfo']);
        $method = "allinpay.yunst.orderService.signalAgentPay";
        $data   = $yunClient->request($method,$param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /**
     * [freezeMoney 冻结金额]
     */
    public function freezeMoney($request)
    {
        $yunClient = new yunClient();
        $param["bizFreezenNo"] = $request['bizFreezenNo'];
        $param["bizUserId"] = $request['bizUserId'];
        $param["accountSetNo"] = "400193";
        $param["amount"] = $request['amount'];
        $method = "allinpay.yunst.orderService.freezeMoney";
        $data = $yunClient->request($method,$param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /**
     * [unfreezeMoney 解冻金额]
     */
    public function unfreezeMoney($request)
    {
        $yunClient = new yunClient();
        $param["bizFreezenNo"] = $request['bizFreezenNo'];
        $param["bizUserId"] = $request['bizUserId'];
        $param["accountSetNo"] = "400193";
        $param["amount"] = $request['amount'];
        $method = "allinpay.yunst.orderService.unfreezeMoney";
        $data = $yunClient->request($method,$param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }



    /**
     * [payBGCode 确认支付（后台+短信验证码确认）]
     * 收银宝快捷支付确认支付
     * @return [type] [description]
     */
    public function payByBackSMS($request)
    {
        $yunClient = new yunClient();
        $param["bizUserId"] = $request['bizUserId'];
        $param["bizOrderNo"] = $request['bizUserId'];
        $param["verificationCode"] = $request['verificationCode'];
        $param["consumerIp"] = get_ip();
        $method = "allinpay.yunst.orderService.payByBackSMS";
        $data = $yunClient->request($method,$param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /**
     * [payFront 确认支付（前台+密码确认）]
     * 收银宝网关支付确认支付
     * @return [type] [description]
     */
    public function payByPwd($request)
    {
        $yunClient = new yunClient();
        $param["bizUserId"] = $request["bizUserId"];
        $param["bizOrderNo"] = $request["bizOrderNo"];
        $param["jumpUrl"] = $request["jumpUrl"];
        $param["consumerIp"] = get_ip();
        $method = "allinpay.yunst.orderService.payByPwd";
        $data = $yunClient->concatUrlParams($method,$param);
        $url = "https://cloud.allinpay.com/gateway?".$data;
        header("Location:$url");
    }

    /**
     * [payFront 确认支付（前台+短信验证码确认）]
     * 收银宝网关支付确认支付
     * @return [type] [description]
     */
    public function payBySMS($request)
    {
        $yunClient = new yunClient();
        $param["bizUserId"] = $request["bizUserId"];
        $param["bizOrderNo"] = $request["bizOrderNo"];
        $param["verificationCode"] = $request["verificationCode"];
        $param["jumpUrl"] = $request["jumpUrl"];
        $param["consumerIp"] = get_ip();
        $method = "allinpay.yunst.orderService.payBySMS";
        $data = $yunClient->concatUrlParams($method,$param);
        $url = "https://cloud.allinpay.com/gateway?".$data;
        header("Location:$url");
    }


    /**
     * [withdrawApply 提现申请]
     * 支付方式默认为通联通代付
     * 提现方式默认为D0到账
     * @return [type] [description]
     */
    public function withdrawApply($request)
    {
        $yunClient = new yunClient();
        $param["bizOrderNo"] = $request["bizOrderNo"];
        $param["bizUserId"]  = $request["bizUserId"];
        $param["accountSetNo"] = $request['accountSetNo'];
        $param["amount"] = $request["amount"];
        $param["fee"] = $request["fee"];
        $param["validateType"] = $request['validateType'];
        $param["backUrl"] = $request["backUrl"];
        $param["bankCardNo"] = $yunClient->encryptAES($request["bankCardNo"]);
        $param["bankCardPro"] = 0;
        $param['withdrawType'] = 'D0';
        $param["industryCode"] = "1910";
        $param["industryName"] = "其他";
        $param["source"] = $request["source"];
        $param["extendInfo"] = json_encode($request["extendInfo"]);
        $method = "allinpay.yunst.orderService.withdrawApply";
        $data   = $yunClient->request($method,$param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }



    /**
     * [refund 退款申请]
     * 支持充值、消费、托管代收（未代付、已代付）、平台转账订单发起退款。
     * 支持个人会员、企业会员相关订单的退款，不支持平台自身发起订单的退款。
     * @return [type] [description]
     */
    public function refund($request)
    {
        $yunClient = new yunClient();
        $param["bizOrderNo"] = $request["bizOrderNo"];
        $param["oriBizOrderNo"] = $request["oriBizOrderNo"];
        $param["bizUserId"] = $request["bizUserId"];
        $param["refundType"] = "D0";
        $param["refundList"] = $request["refundList"];
        $param["amount"]  = $request["amount"];
        $param["backUrl"] = $request["backUrl"];
        $param["extendInfo"] = json_encode($request["extendInfo"]);
        $method = "allinpay.yunst.orderService.refund";
        $data = $yunClient->request($method,$param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /**
     * [applicationTransfer 平台转账]
     * 目前只支持从平台标准余额账户集、保证金账户、营销专用账户、预付卡账户集和自定义 A 帐户转账到用户托管账户余额。
     * 源帐户集：标准余额账户集、平台保证金账户、营销专用账户、预付卡账户集和自定义 A 帐户所属的账户集。
     * 目标账户集：通商云分配给业务端的托管专用账户集。
     * @return [type] [description]
     */
    public function applicationTransfer($request)
    {
        $yunClient = new yunClient();
        $param["bizTransferNo"] = $request["bizTransferNo"];
        $param["sourceAccountSetNo"] = $request["sourceAccountSetNo"];
        $param["targetBizUserId"] = $request["targetBizUserId"];
        $param["targetAccountSetNo"] = "400193";
        $param["amount"] = $request["amount"];
        $param["backUrl"] = $request["backUrl"];
        $param["extendInfo"] = $request["extendInfo"];
        $method = "allinpay.yunst.orderService.applicationTransfer";
        $data = $yunClient->request($method,$param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /**
     * [queryBalance 查询余额]
     * @return [type] [description]
     */
    public function queryBalance( $userId,$accountSetNo = '400193' )
    {
        $yunClient = new yunClient();
        $param["bizUserId"] = Allinpay_MemberService::getBizUserId($userId);
        $param["accountSetNo"] = $accountSetNo;
        $method = "allinpay.yunst.orderService.queryBalance";
        $data = $yunClient->request($method,$param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /**
     * [getOrderDetail 查询订单状态]
     * @return [type] [description]
     */
    public function getOrderDetail( $bizOrderNo )
    {
        $yunClient = new yunClient();
        $param["bizOrderNo"] = $bizOrderNo;
        $method = "allinpay.yunst.orderService.getOrderDetail";
        $data = $yunClient->request($method,$param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /**
     * [queryInExpDetail 查询账户收支明细]
     * @return [type] [description]
     */
    public function queryInExpDetail($userId,$timestart = null,$timeend = null,$startPosition = 1,$queryNum = 100 )
    {
        $yunClient = new yunClient();
        $param["bizUserId"] = MemberService::getBizUserId($userId);
        //$param["accountSetNo"] = '400193';
        if( !$timestart ){
            $timestart = date("Y-m-d H:i:s",strtotime("-30 day"));
        }
        if( !$timeend ){
            $timeend = date("Y-m-d",time());
        }
        $param["dateStart"] = $timestart;
        $param["dateEnd"] = $timeend;
        $param["startPosition"] = $startPosition;
        $param["queryNum"] = $queryNum;
        $method = "allinpay.yunst.orderService.queryInExpDetail";
        $data = $yunClient->request($method,$param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /**
     * [getPaymentInformationDetail]
     * @return [type] [description]
     */
    public function getPaymentInformationDetail($request)
    {
        $yunClient = new yunClient();
        $param["bizOrderNo"] = $request["bizOrderNo"];
        $param["accountSetNo"] = "400193";
        $param["dateStart"] = $request["dateStart"];
        $param["dateEnd"] = $request["dateEnd"];
        $serviceName = "OrderService";
        $motherName = "getPaymentInformationDetail";
        $data = $yunClient->request($serviceName, $motherName, $param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /**
     * [getPayeeFundsInTransitDetail 收款方在途资金明细查询]
     * @return [type] [description]
     */
    public function getPayeeFundsInTransitDetail($request)
    {
        $yunClient = new yunClient();
        $param["bizUserId"] = $request["bizUserId"];
        $param["bizOrderNo"] = $request["bizOrderNo"];
        $param["accountSetNo"] = "400193";
        $param["dateStart"] = $request["dateStart"];
        $param["dateEnd"] = $request["dateEnd"];;
        $serviceName = "OrderService";
        $motherName = "getPaymentInformationDetail";
        $data = $yunClient->request($serviceName, $motherName, $param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /**
     * [queryReserveFundBalance 通联通头寸查询]
     * @return [type] [description]
     */
    public function queryReserveFundBalance()
    {
        $yunClient = new yunClient();
        $param["sysid"] =  $this->config->getConf('sysid');
        $serviceName = "MerchantService";
        $motherName = "queryReserveFundBalance";
        $data = $yunClient->request($serviceName, $motherName, $param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /**
     * [getCheckAccountFile 平台集合对账下载]
     */
    public function getCheckAccountFile($timestart,$fileType)
    {
        $yunClient = new yunClient();
        $param["date"] = date("Ymd",strtotime($timestart));
        $param["fileType"] = $fileType;
        $method = "allinpay.yunst.orderService.getCheckAccountFile";
        $data = $yunClient->request($method,$param);
        set_time_limit(0);
        $file = file_get_contents($url);
        file_put_contents("./DownFile/$data.txt", $file);
    }


    /**
     * [downfile 平台集合对账下载 浏览器下载]
     * @param  [type] $fileurl [description]
     * @return [type]          [description]
     */
    public function downfile($fileurl)
    {
        $filename=$fileurl;
        $file  =  fopen($filename, "rb");
        Header( "Content-type:  application/octet-stream ");
        Header( "Accept-Ranges:  bytes ");
        Header( "Content-Disposition:  attachment;  filename= downfile.txt");
        $contents = "";
        while (!feof($file)) {
            $contents .= fread($file, 8192);
        }
        echo $contents;
        fclose($file);
    }

    /**
     * [downloadFile 平台集合对账下载 直接下载]
     * @param  [type] $url  [description]
     * @param  [type] $data [description]
     * @return [type]       [description]
     */
    private function downloadFile($url, $data)
    {
        set_time_limit(0);
        $file = file_get_contents($url);
        file_put_contents("./DownFile/$data.txt", $file);
    }

    /**
     * [queryMerchantBalance 平台账户集余额查询]
     * 支持查询平台在通商云系统中各账户集余额
     * @return [type] [description]
     */
    public function queryMerchantBalance()
    {
        $yunClient = new yunClient();
        $param["accountSetNo"] = "100001";
        $method = "allinpay.yunst.merchantService.queryMerchantBalance";
        $data = $yunClient->request($method,$param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }
}
