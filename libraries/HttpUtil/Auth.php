<?php
include_once LIB_PATH . "/HttpUtil/ApiException.php";
include_once LIB_PATH . "/HttpUtil/ResCode.php";

class Auth
{
    public static $appid = 10001;
    public static $appsercet = "fdsofe850352580535";
    public static $timeout = 3600;

    /**
     * @param $reqParms
     */
    public static function checkAuth($reqParams){
        $reqParams = self::filterParams($reqParams);
        $token = $reqParams['token'];
        $time  = $reqParams['timestamp'];
        unset($reqParams['token']);
        if(!$token || !$time){
            throw new ApiException(ResCode::getMessage(ResCode::INVALID_PARAMS),ResCode::INVALID_PARAMS);
        }
        if($token != self::createToken($reqParams)){
            throw new ApiException(ResCode::getMessage(ResCode::INVALID_TOKEN),ResCode::INVALID_TOKEN);
        }
        if(strtotime($time) - time() > self::$timeout){
            throw new ApiException(ResCode::getMessage(ResCode::TIMEOUT),ResCode::TIMEOUT);
        }
        return true;
    }

    /**
     * @return mixed
     */
    public static function createToken($params = [])
    {
        $params['appid'] = self::$appid;
        $params['appsercet'] = self::$appsercet;
        array_multiksort($params, SORT_STRING);
        $paramString = http_build_query($params);
        $token =  md5($paramString);
        return $token;
    }

    /**
     * 过滤参数
     */
    public static function filterParams($params = []){
        return array_filter($params, function($key){
            return !in_array($key,['mdu','ctl','met','typ']);
        },ARRAY_FILTER_USE_KEY);
    }

}