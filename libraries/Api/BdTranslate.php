<?php
/***************************************************************************

 * Copyright (c) 2015 Baidu.com, Inc. All Rights Reserved
 * 
**************************************************************************/



/**
 * @file baidu_transapi.php 
 * @author mouyantao(mouyantao@baidu.com)
 * @date 2015/06/23 14:32:18
 * @brief 
 *  
 **/

// define("CURL_TIMEOUT",   10); 
// define("URL",            "http://api.fanyi.baidu.com/api/trans/vip/translate"); 
// define("APP_ID",         "YOUR APP ID"); //替换为您的APPID
// define("SEC_KEY",        "YOUR SEC KEY");//替换为您的密钥

// 通用翻译API HTTP地址：

// http://api.fanyi.baidu.com/api/trans/vip/translate

// 通用翻译API HTTPS地址：

// https://fanyi-api.baidu.com/api/trans/vip/translate

class Api_BdTranslate{
    private $reqURL; //电商ID
    private $appID; 
    private $secKey; 

    /**
     * 构造函数
     *
     * @access    private
     */
    public function __construct($app_id='20190227000271801', $sec_key='WtnAcZi1gZMD9aZZH8c0', $req_url = 'https://fanyi-api.baidu.com/api/trans/vip/translate')
    {
        $this->appID       = $app_id;
        $this->secKey      = $sec_key;
        $this->reqURL      = $req_url;
    }

    public function translate($query, $from, $to){
         $args = array(
            'q' => $query,
            'appid' => $this->appID,
            'salt' => rand(10000,99999),
            'from' => $from,
            'to' => $to,

        );
        $args['sign'] = $this->buildSign($query, $this->appID, $args['salt'], $this->secKey);

        $ret = $this->call($this->reqURL, $args);
       
        $ret = json_decode($ret, true);
        return $ret; 
    }

    public function buildSign($query, $appID, $salt, $secKey){
        $str = $appID . $query . $salt . $secKey;
        $ret = md5($str);
        return $ret;
    }

    public function call($url, $args=null, $method="post", $testflag = 0, $timeout = 10, $headers=array()){
        $ret = false;
        $i = 0; 
        while($ret === false) 
        {
            if($i > 1)
                break;
            if($i > 0) 
            {
                sleep(1);
            }
            $ret = $this->callOnce($url, $args, $method, false, $timeout, $headers);

            $i++;
        }
        return $ret;
    }

    public function callOnce( $url, $args=null, $method="post", $withCookie = false, $timeout = 10, $headers=array() ){
        $ch = curl_init();
        if($method == "post") 
        {
            $data = $this->convert($args);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_POST, 1);
        }
        else 
        {
            $data = $this->convert($args);
            if($data) 
            {
                if(stripos($url, "?") > 0) 
                {
                    $url .= "&$data";
                }
                else 
                {
                    $url .= "?$data";
                }
            }
        }
        
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        if(!empty($headers)) 
        {
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        }
        if($withCookie)
        {
            curl_setopt($ch, CURLOPT_COOKIEJAR, $_COOKIE);
        }
        $r = curl_exec($ch);
       
        curl_close($ch);
        return $r;
    }

    public function convert(&$args){
        $data = '';
        if (is_array($args))
        {
            foreach ($args as $key=>$val)
            {
                if (is_array($val))
                {
                    foreach ($val as $k=>$v)
                    {
                        $data .= $key.'['.$k.']='.rawurlencode($v).'&';
                    }
                }
                else
                {
                    $data .="$key=".rawurlencode($val)."&";
                }
            }
            return trim($data, "&");
        }
        return $args;
    }

}


?>
