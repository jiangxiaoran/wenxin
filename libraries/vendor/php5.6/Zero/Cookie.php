<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Cookie extends Zero_Singleton
{
    private $secretKey;
    private $request;

    public function __construct()
    {
        if(Zero_Registry::isRegistered('request')) {
            $this->request = Zero_Registry::get('request');
        }
        else {
            $this->request = Zero_Request::getInstance();
        }
        if(Zero_Registry::isRegistered('cookie.secret_key')) {
            $this->secretKey = Zero_Registry::get('cookie.secret_key');
        }
        else
        {
            $this->secretKey = 'fafdjkl343890kjfqifjio1';
        }
        Zero_Hash::setKey($this->secretKey);
    }

    public function setHashKey($key)
    {
        $this->secretKey = $key;
        Zero_Hash::setKey($this->secretKey);
    }

    protected function decrypt($str)
    {
        $rs = Zero_Hash::decrypt($str);
        $data = decode_json($rs);
        return $data;
    }

    protected function encrypt($data)
    {
        $rs = encode_json($data, false);
        return Zero_Hash::encrypt($rs);
    }

    public function delCookie($name, $path = '/', $domain = NULL)
    {
        if(isset($this->request->cookie[$name]))
            setcookie($name, '', time() - 86400, $path, $domain);
    }

    public function get($name)
    {


        if(!isset($this->request->cookie[$name]))
            $rs = NULL;
        else
            $rs = $this->decrypt($this->request->cookie[$name]);
        return $rs;
    }

    public function set($name, $value = '', $expire = NULL, $path = '/', $domain = NULL, $secure = 0, $httponly = NULL)
    {
        $value = $this->encrypt($value);
        setcookie($name, $value, $expire, $path, $domain, $secure, $httponly);
        
        return $value;
    }

    public function setCookie($name, $value = '', $expire = NULL, $path = '/', $domain = NULL, $secure = 0, $httponly = NULL)
    {
        setcookie($name, $value, $expire, $path, $domain, $secure, $httponly);
        return $value;
    }

    public function getCookie($name)
    {
        if(!isset($this->request->cookie[$name]))
            $rs = NULL;
        else
            $rs = $this->request->cookie[$name];
        return $rs;
    }
}

?>