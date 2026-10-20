<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2018\12\6 0006
 * Time: 16:04
 */
/*页面浏览*/

// $data = array();
// $data['username'] = 'ma';
// echo Cp::pageViews($data);

/*商品浏览*/
/*
$data = array();
$data['username'] = "haha";

$data['store_user'] = 'ma';
$data['store_id'] = '9';
$data['store_name'] = '测试店铺';

$data['gid'] = 8;
$data['asku'] = "asku";
$data['title'] = "title";
$data['price'] = "350";
$data['cover'] = "cover";
echo Cp::goodsViews($data);
*/
/*商品收藏*/
/*
$data = array();
$data['username'] = "haha";

$data['store_user'] = 'ma';
$data['store_id'] = '9';
$data['store_name'] = '测试店铺';

$data['gid'] = 8;
$data['asku'] = "asku";
$data['title'] = "title";
$data['price'] = "350";
$data['cover'] = "cover";
echo Cp::goodCollection($data);
*/
/*商品收藏*/
/*
$data = array();
$data['username'] = "haha";

$data['order_no'] = "order8080";
$data['amount'] = 5600;
$data['coupon'] = 1500;
$data['pay'] = 4100;
$data['pay_way'] = 2;
$data['goods_num'] = 20;
$data['goods_id'] = json_encode([8=>20]);
echo Cp::order($data);*/
/*店铺收藏*/
/*
$data = array();
$data['username'] = "haha";

$data['store_id'] = '9';
echo Cp::storeCollection($data);*/
require_once 'config.php';
class Cp_Data {
    public function __construct()
    {
    }
    public function __destruct()
    {
        // TODO: Implement __destruct() method.
    }
    public function userLogin()
    {
        $res = json_decode(self::curl_request(Config::LOGIN,['username'=>Config::USERNAME,'password'=>Config::PASSWORD]),true);
        return $res['access_token'];
    }
    public static function pageViews(array $data)
    {
        self::formatDate($data);
        return self::curl_request(Config::PVIEWS.self::userLogin(),$data);
    }

    public static function goodsViews(array $data)
    {
        self::formatDate($data);
        self::pageViews($data);
        return self::curl_request(Config::GVIEWS.self::userLogin(),$data);
    }

    public static function goodCollection(array $data)
    {
        self::formatDate($data);
        //self::pageViews($data);
        return self::curl_request(Config::GCOL.self::userLogin(),$data);
    }

    public static function order(array $data)
    {
        self::formatDate($data);
        self::pageViews($data);
        return self::curl_request(Config::ORDER.self::userLogin(),$data);
    }

    public static function storeCollection(array $data)
    {
        self::formatDate($data);
        //self::pageViews($data);
        return self::curl_request(Config::SCOL.self::userLogin(),$data);
    }

    public function curl_request($url,$post=''){
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_0);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array("Expect: "));
        curl_setopt($curl, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4 );
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($post));
        curl_setopt($curl, CURLOPT_TIMEOUT, 10);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, FALSE);
        $data = curl_exec($curl);
        if (curl_errno($curl)) {
            return curl_error($curl);
        }
        curl_close($curl);
        return $data;
    }

    public function formatDate(array &$data)
    {
        $data['admin_id'] = Config::ADMINID;
        $data['site_id'] = Config::SITEID;
        $data['ip'] = self::ip();
        $data['os'] = self::get_os();
        $data['broswer'] = self::get_broswer();
        $data['lang'] = self::get_lang();
        $data['url'] = self::url();
        $data['session_id'] = self::get_session();
    }

    public function url()
    {
        return 'http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
    }

    public function ip() {
        if(getenv('HTTP_CLIENT_IP') && strcasecmp(getenv('HTTP_CLIENT_IP'), 'unknown')) {
            $ip = getenv('HTTP_CLIENT_IP');
        } elseif(getenv('HTTP_X_FORWARDED_FOR') && strcasecmp(getenv('HTTP_X_FORWARDED_FOR'), 'unknown')) {
            $ip = getenv('HTTP_X_FORWARDED_FOR');
        } elseif(getenv('REMOTE_ADDR') && strcasecmp(getenv('REMOTE_ADDR'), 'unknown')) {
            $ip = getenv('REMOTE_ADDR');
        } elseif(isset($_SERVER['REMOTE_ADDR']) && $_SERVER['REMOTE_ADDR'] && strcasecmp($_SERVER['REMOTE_ADDR'], 'unknown')) {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        $res =  preg_match ( '/[\d\.]{7,15}/', $ip, $matches ) ? $matches [0] : '';
        return $res;
    }

    public function get_session()
    {
        if(session_status() !== 2)
            session_start();
        return session_id();
    }
    public function get_lang() {
        if (!empty($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
            $lang = $_SERVER['HTTP_ACCEPT_LANGUAGE'];
            $lang = substr($lang, 0, 5);
            if (preg_match('/zh-cn/i',$lang)) {
                $lang = '简体中文';
            } else if (preg_match('/zh/i',$lang)) {
                $lang = '繁体中文';
            } else {
                $lang = 'English';
            }
            return $lang;
        } else {
            return 'unknow';
        }
    }

    public function get_os() {
        if (!empty($_SERVER['HTTP_USER_AGENT'])) {
            $os = $_SERVER['HTTP_USER_AGENT'];
            if (preg_match('/win/i', $os)) {
                $os = 'Windows';
            } else if (preg_match('/mac/i', $os)) {
                $os = 'MAC';
            } else if (preg_match('/linux/i', $os)) {
                $os = 'Linux';
            } else if (preg_match('/unix/i', $os)) {
                $os = 'Unix';
            } else if (preg_match('/bsd/i', $os)) {
                $os = 'BSD';
            } else {
                $os = 'Other';
            }
            return $os;
        } else {
            return 'unknow';
        }
    }

    public function get_broswer(){

        $sys = $_SERVER['HTTP_USER_AGENT'];  //获取用户代理字符串

        if (stripos($sys, "Firefox/") > 0) {

            preg_match("/Firefox\/([^;)]+)+/i", $sys, $b);
            $exp[0] = "Firefox";
            $exp[1] = $b[1];  //获取火狐浏览器的版本号

        } elseif (stripos($sys, "Maxthon") > 0) {

            preg_match("/Maxthon\/([\d.]+)/i", $sys, $aoyou);
            $exp[0] = "傲游";
            $exp[1] = $aoyou[1];

        } elseif (stripos($sys, "Baiduspider") > 0) {

            $exp[0] = "百度";
            $exp[1] = '蜘蛛';

        }elseif (stripos($sys, "YisouSpider") > 0) {

            $exp[0] = "一搜";
            $exp[1] = '蜘蛛';

        }elseif (stripos($sys, "Googlebot") > 0) {

            $exp[0] = "谷歌";
            $exp[1] = '蜘蛛';

        }elseif (stripos($sys, "Android 4.3") > 0) {

            $exp[0] = "安卓";
            $exp[1] = '4.3';

        }
        elseif (stripos($sys, "MSIE") > 0) {

            preg_match("/MSIEs+([^;)]+)+/i", $sys, $ie);
            $exp[0] = "IE";
            $exp[1] = $ie[1];  //获取IE的版本号

        } elseif (stripos($sys, "OPR") > 0) {

            preg_match("/OPR\/([\d.]+)/i", $sys, $opera);
            $exp[0] = "Opera";
            $exp[1] = $opera[1];

        } elseif(stripos($sys, "Edge") > 0) {

            //win10 Edge浏览器 添加了chrome内核标记 在判断Chrome之前匹配
            preg_match("/Edge\/([\d.]+)/i", $sys, $Edge);
            $exp[0] = "Edge";
            $exp[1] = $Edge[1];

        } elseif (stripos($sys, "Chrome") > 0) {

            preg_match("/Chrome\/([\d.]+)/i", $sys, $google);
            $exp[0] = "Chrome";
            $exp[1] = $google[1];  //获取google chrome的版本号

        } elseif(stripos($sys,'rv:')>0 && stripos($sys,'Gecko')>0){

            preg_match("/rv:([\d.]+)/i", $sys, $IE);
            $exp[0] = "IE";
            $exp[1] = $IE[1];

        }else if(stripos($sys,'AhrefsBot')>0){

            $exp[0] = "AhrefsBot";
            $exp[1] = '蜘蛛';

        }else if(stripos($sys,'Safari')>0){

            preg_match("/([\d.]+)/i", $sys, $safari);
            $exp[0] = "Safari";
            $exp[1] = $safari[1];

        }else if(stripos($sys,'bingbot')>0){

            $exp[0] = "必应";
            $exp[1] = '蜘蛛';

        }else if(stripos($sys,'WinHttp')>0){

            $exp[0] = "windows";
            $exp[1] = 'WinHttp 请求接口工具';

        }else if(stripos($sys,'iPhone OS 10')>0){

            $exp[0] = "iPhone";
            $exp[1] = 'OS 10';

        }else if(stripos($sys,'Sogou')>0){

            $exp[0] = "搜狗";
            $exp[1] = '蜘蛛';

        }else if(stripos($sys,'HUAWEIM')>0){

            $exp[0] = "华为";
            $exp[1] = '手机端';

        }else if(stripos($sys,'Dalvik')>0){

            $exp[0] = "安卓";
            $exp[1] = 'Dalvik虚拟机';

        }else if(stripos($sys,'Mac OS X 10')>0){

            $exp[0] = "MAC";
            $exp[1] = 'OS X10';

        }else if(stripos($sys,'Opera/9.8')>0){
            $exp[0] = "Opera";
            $exp[1] = '9.8';
        }else if(stripos($sys,'JikeSpider')>0){

            $exp[0] = "即刻";
            $exp[1] = '蜘蛛';

        }else if(stripos($sys,'Baiduspider')>0){

            $exp[0] = "百度";
            $exp[1] = '蜘蛛';

        }
        else {

            $exp[0] = $sys;
            $exp[1] = "";

        }

        return $exp[0].' '.$exp[1];

    }
}