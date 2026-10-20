<?php
include_once LIB_PATH . "/HttpUtil/Auth.php";

/**
 * 系统内部一个远程请求的小工具
 **/
class Request
{
    public static function get($url,$params = []){
        $curl = curl_init();//初始化curl
        $params['timestamp'] = get_datetime();
        $params['token'] = Auth::createToken($params);
        $params = http_build_query($params);
        $pos = strpos($url, "?");
        if ($pos === false) {
            $url = $url . "?" . $params;
        } else {
            $url = $url . "&" . $params;
        }
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_HEADER, false);//设置header
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);//要求结果为字符串且输出到屏幕上
        curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 3600);//设置等待时间
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        $data = curl_exec($curl);
        // 显示错误信息
        if (curl_error($curl)) {
            return false;
        } else {
            // 打印返回的内容
            curl_close($curl);
            return json_decode($data,true);
        }
    }

    public static function post($url,$params = []){
        $token = Auth::createToken($params);
        $params['timestamp'] = get_datetime();
        $params['token'] = $token;
        $curl = curl_init();//初始化curl
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, 1);//post提交方式
        curl_setopt($curl, CURLOPT_POSTFIELDS, $params);//设置传送的参数
        curl_setopt($curl, CURLOPT_HEADER, false);//设置header
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);//要求结果为字符串且输出到屏幕上
        curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 3600);//设置等待时间
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        $data = curl_exec($curl);
        // 显示错误信息
        if (curl_error($curl)) {
            return false;
        } else {
            // 打印返回的内容
            curl_close($curl);
            return json_decode($data,true);
        }
    }

}