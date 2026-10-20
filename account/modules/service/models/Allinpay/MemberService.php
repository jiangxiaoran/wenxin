<?php if (!defined('ROOT_PATH')){exit('No Permission');}

include_once LIB_PATH . '/Api/allinpay/src/SDK/yunClient.php';
include_once LIB_PATH . '/Api/allinpay/src/Config/conf.php';


/**
运行前端页面时，把有关$demo的全部注释掉
 *
 */
//$demo = new Demo();
//$demo->createMember("TLSXTEST0011");
//$demo->sendVerificationCode("TLSXTEST0011","15110326881");
//$demo->bindPhone("TLSXTEST0011","15110326881");
//$demo->signContract("TLSXTEST0011");
//$demo->setRealName("TLSXTEST0011");
//$demo->getMemberInfo("TLSXTEST0011");
//$demo->applyBindBankCard("TLSXTEST0011","2","15110326881","6222020502006445105","崔爱芳","1","130984199010174829");
//$demo->bindBankCard("TLSXTEST0010");
//$demo->setSafeCard("TLSXTEST0010","6222020502006445105");
//$demo->queryBankCard("TLSXTEST0010","");
//$demo->unbindBankCard("TLSXTEST0010","6222020502006445105");
//$demo->lockMember("TLSXTEST0010");
//$demo->unlockMember("TLSXTEST0010");

class Allinpay_MemberService
{
    private  $logIns;
    private  $config;
    public function __construct(){
        $this->config = conf::getInstance();
        $this->config->loadConf(LIB_PATH . '/Api/allinpay/src/Config/config.php');

        if( !$this->statusMap ){
            $this->statusMap = include LIB_PATH . '/Api/allinpay/src/status.php';
        }
    }

    /*创建会员*/
    public function createMember($userId, $memberType = 3)
    {
        $param = array();
        $param["bizUserId"] = self::setBizUserId($userId);
        $param["memberType"] = $memberType;
        $param["source"] = self::getSourceid();
        $method = "allinpay.yunst.memberService.createMember";
        $yunClient = new yunClient();
        $data = $yunClient->request($method,$param);

        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;

        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /*设置企业会员信息*/
    public function setCompanyInfo($userId,$companyBasicInfo,$backUrl){
        $param = array();
        $param["bizUserId"] = self::setBizUserId($userId);
        $param["companyBasicInfo"] = $companyBasicInfo;
        $param["backUrl"] = $backUrl;
        $method = "allinpay.yunst.memberService.setCompanyInfo";
        $yunClient = new yunClient();
        $data = $yunClient->request($method,$param);

        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }

        return $data;
    }

    /*企业信息审核结果通知*/
    public function verifyResult($userId){
        $param = array();
        $param["bizUserId"] = self::getBizUserId($userId);
        $method = "allinpay.yunst.memberService.setCompanyInfo";
        $yunClient = new yunClient();
        $data = $yunClient->request($method,$param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /*发送验证码*/
    public function sendVerificationCode($userId,$phone,$verificationCodeType = 9)
    {
        $param = array();
        $param["bizUserId"] = self::getBizUserId($userId);
        $param["phone"] = $phone;
        $param["verificationCodeType"] = $verificationCodeType;
        $method = "allinpay.yunst.memberService.sendVerificationCode";
        $yunClient = new yunClient();
        $data = $yunClient->request($method,$param);

        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }


    /*绑定手机*/
    public function bindPhone($userId,$phone,$verifCode)
    {
        $param = array();
        $param["bizUserId"] = self::getBizUserId($userId);
        $param["phone"] = $phone;
        $param["verificationCode"] = $verifCode;

        $method = "allinpay.yunst.memberService.bindPhone";
        $yunClient = new yunClient();
        $data = $yunClient->request($method,$param);

        return $data;
    }


    /*接触绑定手机*/
    public function unbindPhone($userId,$phone,$verifCode)
    {
        $param = array();
        $param["bizUserId"] = self::getBizUserId($userId);
        $param["phone"] = $phone;
        $param["verificationCode"] = $verifCode;

        $method = "allinpay.yunst.memberService.unbindPhone";
        $yunClient = new yunClient();
        $data = $yunClient->request($method,$param);

        return $data;

    }

    /*会员电子协议签约*/
    public function signContract($userId)
    {
        $param = array();
        $param["bizUserId"] = self::getBizUserId($userId);
        $param["jumpUrl"] = url('User_Security', 'signNoify', '', '', array(), 'default', 'e',  Zero_Registry::get('base_url') . '/account.php', true);
        $param["noContractUrl"] = url('User_Security', 'index', '', '', array(), 'default', 'e',  Zero_Registry::get('base_url') . '/account.php', true);
        $param["backUrl"] = "http://shop.xiangwojia.com/";
        $param["source"] = self::getSourceid();
        $method = "allinpay.yunst.memberService.signContract";
        $yunClient = new yunClient();
        $data = $yunClient->concatUrlParams($method,$param);
        $url = "https://cloud.allinpay.com/gateway?".$data;
        //$url = "https://fintech.allinpay.com/yungateway/member/signContract.html".$data;

        header("Location:$url");
    }

    /*会员电子协议签约查询*/
    public function signContractQuery($userId)
    {
        $param = array();
        $param["bizUserId"] = self::getBizUserId($userId);
        if( Zero_Utils_Device::isMobile() ){
            $param["jumpUrl"] = sprintf('%s/wap/tmpl/member/member_account.html', Zero_Registry::get('base_url'));

        } else {
            $param["jumpUrl"] = url('User_Security', 'signNoify', '', '', array(), 'default', 'e',  Zero_Registry::get('base_url') . '/account.php', true);
        }

        $param["source"] = Zero_Utils_Device::isMobile() ? 1 : 2;
        $method = "allinpay.yunst.memberService.signContractQuery";
        $yunClient = new yunClient();
        $data = $yunClient->concatUrlParams($method,$param);

        $url = "https://fintech.allinpay.com/yungateway/member/signContractQuery.html?".$data;
        $url = "https://cloud.allinpay.com/gateway?".$data;

        header("Location:$url");
    }

    /*个人实名认证*/
    public function setRealName($userId,$userName,$identityNo)
    {
        // $param["name"] = "崔爱芳";
        // $param["identityNo"] = $yunClient->RsaEncode("1309841990101744829");//身份证号加密
        $yunClient = new yunClient();

        $param = array();
        $param["bizUserId"] = self::getBizUserId($userId);
        $param["name"] = $userName;
        $param["isAuth"] = "true";
        $param["identityType"] = 1;
        $param["identityNo"] = $yunClient->encryptAES($identityNo);

        $method = "allinpay.yunst.memberService.setRealName";
        $data = $yunClient->request($method,$param);

        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }



    /*获取会员信息*/
    public function getMemberInfo($userId){
        $param = array();
        $param["bizUserId"] = self::getBizUserId($userId);
        $yunClient   = new yunClient();
        $method = "allinpay.yunst.memberService.getMemberInfo";
        $data = $yunClient->request($method,$param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /*查询卡 bin*/
    public function getBankCardBin( $cardNo ){
        $param = array();
        $yunClient = new yunClient();
        $param["cardNo"] = $yunClient->encryptAES($cardNo);
        $method = "allinpay.yunst.memberService.getBankCardBin";
        $data = $yunClient->request($method,$param);

        if ($data && $data['status'] == "OK") {
            $data = json_decode($data['data'], 1);
            $data['cardBinInfo'] = $data['cardBinInfo'];
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }


    /*请求绑定银行卡*/
    public function applyBindBankCard($userId,$cardNo,$name,$identityNo,$phone,$validate='1234',$cvv2='321')
    {
        $yunClient = new yunClient();
        $param = array();
        $param["bizUserId"] = self::getBizUserId($userId);
        $param["cardNo"] = $yunClient->encryptAES($cardNo);
        $param["name"] = $name;
        $param["phone"] = $phone;
        $param["cardCheck"] = 7;
        $param["identityType"] = 1;
        $param["identityNo"] = $yunClient->encryptAES($identityNo);
        $param["validate"] = $yunClient->encryptAES($validate);
        $param["cvv2"] = $yunClient->encryptAES($cvv2);
        $method = "allinpay.yunst.memberService.applyBindBankCard";
        $data = $yunClient->request($method,$param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;

    }

    /*确认绑定银行卡*/
    public function bindBankCard($userId,$phone,$verificationCode,$tranceNum,$validate='1234',$cvv2='321')
    {
        $param = array();
        $yunClient = new yunClient();
        $param["bizUserId"] = self::getBizUserId($userId);
        $param["tranceNum"] = $tranceNum;
        $param["phone"] = $phone;
        $param["verificationCode"] = $verificationCode;
        $param["validate"] = $yunClient->encryptAES($validate);
        $param["cvv2"] = $yunClient->encryptAES($cvv2);
        $method = "allinpay.yunst.memberService.bindBankCard";
        $data = $yunClient->request($method,$param);

        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }


    /*绑定安全卡*/
    public function setSafeCard($userId,$cardNo)
    {
        //$this->logIns->logMessage("=========yunLog--setSafeCard===========");
        $serviceName = "MemberService";
        $motherName = "setSafeCard";
        $param["bizUserId"] = self::getBizUserId($userId);
        $yunClient = new yunClient();
        $param["cardNo"] =$yunClient->RsaEncode($cardNo);
        $param["setSafeCard"] = true;
        $data=$yunClient->request($serviceName, $motherName,$param);
        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }


    /*查询绑定银行卡*/
    public function queryBankCard($userId,$cardNo = '')
    {
        $param = array();
        $yunClient = new yunClient();
        $param["bizUserId"] = self::getBizUserId($userId);
        $method = "allinpay.yunst.memberService.queryBankCard";
        $data = $yunClient->request($method,$param);

        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /*解绑银行卡*/
    public function unbindBankCard($userId,$cardNo)
    {
        $param = array();
        $yunClient = new yunClient();
        $param["bizUserId"] = self::getBizUserId($userId);
        $param["cardNo"] = $yunClient->encryptAES($cardNo);

        $method = "allinpay.yunst.memberService.unbindBankCard";
        $data = $yunClient->request($method,$param);

        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /*锁定会员*/
    public function lockMember($userId)
    {
        $param = array();
        $yunClient = new yunClient();
        $param["bizUserId"] = self::getBizUserId($userId);
        $method = "allinpay.yunst.memberService.lockMember";
        $data = $yunClient->request($method,$param);

        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /*解锁会员*/
    public function unlockMember($userId)
    {
        $param = array();
        $yunClient = new yunClient();
        $param["bizUserId"] = self::getBizUserId($userId);
        $method = "allinpay.yunst.memberService.unlockMember";
        $data = $yunClient->request($method,$param);

        if ($data && $data['subCode'] == "OK") {
            $data['state'] = true;
        } else {
            $data['msg'] = $data['subMsg'];
            $data['state'] = false;
        }
        return $data;
    }

    /*设置支付密码*/
    public function setPayPwd($userId,$name,$identityNo,$phone,$jumpUrl)
    {

        $param = array();
        $yunClient = new yunClient();
        $param["bizUserId"] = self::getBizUserId($userId);
        //$param["name"] = $name;
        $param["phone"] = $phone;
        $param["identityType"] = 1;
        $param["identityNo"] = $yunClient->encryptAES($identityNo);
        $param["jumpUrl"] = $jumpUrl;
        $param["backUrl"] = "";
        $method = "allinpay.yunst.memberService.setPayPwd";
        $data = $yunClient->concatUrlParams($method,$param);
        $url = "http://test.allinpay.com/op/gateway?".$data;

        header("Location:$url");


    }

    /*修改支付密码*/
    public function updatePayPwd($userId,$name,$identityNo,$jumpUrl)
    {
        $param = array();
        $yunClient = new yunClient();
        $param["bizUserId"] = self::getBizUserId($userId);
        $param["name"] = $name;
        $param["identityType"] = 1;
        $param["identityNo"] = $yunClient->encryptAES($identityNo);
        $param["jumpUrl"] = $jumpUrl;
        $param["backUrl"] = "";
        $method = "allinpay.yunst.memberService.updatePayPwd";
        $data = $yunClient->concatUrlParams($method,$param);
        $url = "http://test.allinpay.com/op/gateway?".$data;
        $this->logIns->logMessage("[修改支付密码【密码验证版】]",Log::INFO,$url);
        header("Location:$url");
    }

    /**
     * [resetPayPwd 重置支付密码【密码验证版】]
     */
    public function resetPayPwd($userId,$name,$phone,$identityNo,$jumpUrl = "",$backUrl = "")
    {
        $param = array();
        $yunClient = new yunClient();
        $param["bizUserId"] = self::getBizUserId($userId);
        $param["name"] = $name;
        $param["phone"] = $phone;
        $param["identityType"] = 1;
        $param["identityNo"] = $yunClient->encryptAES($identityNo);
        $param["jumpUrl"] = $jumpUrl;
        $param["backUrl"] = $backUrl;
        $method = "allinpay.yunst.memberService.resetPayPwd";
        $data = $yunClient->concatUrlParams($method,$param);
        $url = "http://test.allinpay.com/op/gateway?".$data;
        header("Location:$url");
    }

    /**
     * [updatePhoneByPayPwd 修改绑定手机【密码验证版】]
     */
    public function updatePhoneByPayPwd($userId,$name,$oldphone,$identityNo,$jumpUrl = "",$backUrl = "")
    {
        $param = array();
        $yunClient = new yunClient();
        $param["bizUserId"] = self::getBizUserId($userId);
        $param["name"] = $name;
        $param["oldPhone"] = $oldPhone;
        $param["identityType"] = 1;
        $param["identityNo"] = $yunClient->encryptAES($identityNo);
        $param["jumpUrl"] = $jumpUrl;
        $param["backUrl"] = $backUrl;
        $method = "allinpay.yunst.memberService.updatePhoneByPayPwd";
        $data = $yunClient->concatUrlParams($method,$param);
        $url = "http://test.allinpay.com/op/gateway?".$data;
        header("Location:$url");
    }

    /**
     * [applyBindAcct 会员绑定支付账户用户标识]
     */
    public function applyBindAcct($userId,$operationType,$acctType,$acct)
    {
        $param = array();
        $yunClient = new yunClient();
        $param["bizUserId"] = self::getBizUserId($userId);
        $param["operationType"] = $operationType;
        $param["acctType"] = $acctType;
        $param["acct"] = $acct;
        $method = "allinpay.yunst.memberService.applyBindAcct";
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
     * [queryReserveFundBalance 通联通头寸查询]
     */
    public function queryReserveFundBalance(){

        $param['sysid'] = '2002141050372732927';
        $yunClient = new yunClient();
        $method = "allinpay.yunst.merchantService.queryReserveFundBalance";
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
     * [encryptAES 加密]
     */
    public  function encryptAES($string){
        $yunClient = new yunClient();
        return $yunClient->encryptAES($string);
    }

    /**
     * [testdecryptAES 测试AES解密]
     */
    public function decryptAES($string)
    {
        $yunClient = new yunClient();
        $data = $yunClient->decryptAES($string);
        return $data;
    }


    /*设置ID*/
    public static function setBizUserId($user_id){
        return '#yunBizUserId_B2C#' == $user_id ? $user_id : md5($user_id.uniqid());
    }

    /*获取ID*/
    public static function getBizUserId($userId){
        $userInfoModel = User_InfoModel::getInstance();
        $userInfo = $userInfoModel->getOne($userId);
        if(!$userInfo['user_allinpay_id'] || $userInfo['user_allinpay_id'] == 'null'){
            $data = self::createMember($userId);
            if($data['state']){
                $userInfoModel->edit($userId,array('user_allinpay_id' =>  $data['data']['bizUserId']));
                return $data['data']['memberInfo']['bizUserId'];
            }
        }
        return $userInfo['user_allinpay_id'];
    }

    /**
     * 获取SOURCEID
     * @return [type] [description]
     */
    public static function getSourceid(){
        return Zero_Utils_Device::isMobile() ? 1 : 2;
    }
}
