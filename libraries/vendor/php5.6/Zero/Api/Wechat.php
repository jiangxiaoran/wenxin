<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Api_Wechat extends Api_Wechat
{
	protected function log($log)
	{
	    reutrn;
	}
	protected function setCache($key, $value, $expire)
	{
        $name = $this->cacheName != "" ? $this->cacheName :'default';

		$cache = Zero_Cache::create($name);

		if($expire)
        {
            $cache->setLifeTime($expire);
            return $cache->save($value, $key, NULL, 0, $expire);
        }
        else
        {
            return $cache->save($value, $key);
        }

		$rETFd = Zero_Registry::getInstance();
	}
	protected function getCache($key)
	{
        $name = $this->cacheName != "" ? $this->cacheName :'default';
		$cache = Zero_Cache::create($name);
        return $cache->get($key);
	}
	protected function removeCache($key)
	{
        $name = $this->cacheName != "" ? $this->cacheName :'default';
		$cache = Zero_Cache::create($name);
        return $cache->remove($key);
	}
	public function getWechatTplData()
	{
	    //系统预留
        $data = array();
        return $data;
	}

	/**
     * GET 请求
     * @param string $url
     */
    private function http_get($url){
        $oCurl = curl_init();
        if(stripos($url,"https://")!==FALSE){
            curl_setopt($oCurl, CURLOPT_SSL_VERIFYPEER, FALSE);
            curl_setopt($oCurl, CURLOPT_SSL_VERIFYHOST, FALSE);
            curl_setopt($oCurl, CURLOPT_SSLVERSION, 1); //CURL_SSLVERSION_TLSv1
        }
        curl_setopt($oCurl, CURLOPT_URL, $url);
        curl_setopt($oCurl, CURLOPT_RETURNTRANSFER, 1 );
        $sContent = curl_exec($oCurl);
        $aStatus = curl_getinfo($oCurl);
        curl_close($oCurl);
        if(intval($aStatus["http_code"])==200){
            return $sContent;
        }else{
            return false;
        }
    }

	public function checkAuth($appid='',$appsecret='')
	{      


		if (!$appid || !$appsecret) {         
			$appid = $this->options['appid'];        
			$appsecret = $this->options['appsecret']; 

			$this->appid = $appid;
			$this->appsecret = $appsecret;      
		}       

		
		//TODO: get the cache access_token      
		$result = $this->http_get(self::API_URL_PREFIX.'/token?grant_type=client_credential&'.'appid='.$appid.'&secret='.$appsecret); 

		
		if ($result){
		    $json = json_decode($result,true);         
		    if (!$json || isset($json['errcode'])) {           
			    $this->errCode = $json['errcode'];           
			    $this->errMsg = $json['errmsg'];           
			    return false;         
			}         
			$this->access_token = $json['access_token'];         
			$expire = $json['expires_in'] ? intval($json['expires_in'])-100 : 3600;         
			//TODO: cache access_token         
			return $this->access_token;       
		}      

		return false;    
	}

	  /**
     * 获取JSAPI授权TICKET
     * @param string $appid 用于多个appid时使用,可空
     * @param string $jsapi_ticket 手动指定jsapi_ticket，非必要情况不建议用
     */
    public function getJsTicket($appid='',$jsapi_ticket=''){
    		
    		
        if (!$this->access_token && !$this->checkAuth()) return false;
        if (!$appid) $appid = $this->appid;

      
        if ($jsapi_ticket) { //手动指定token，优先使用
            $this->jsapi_ticket = $jsapi_ticket;
            return $this->jsapi_ticket;
        }
        

        $result = $this->http_get(self::API_URL_PREFIX.'/ticket/getticket?&type=jsapi&access_token='.$this->access_token);

       

        if ($result)
        {
            $json = json_decode($result,true);


            if (!$json || !empty($json['errcode'])) {
                $this->errCode = $json['errcode'];
                $this->errMsg = $json['errmsg'];
                return false;
            }


            $this->jsapi_ticket = $json['ticket'];
            $expire = $json['expires_in'] ? intval($json['expires_in'])-100 : 3600; 
          
            
            return $this->jsapi_ticket;
        }
        return false;
    }

    
}
?>