<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Http
{
    public function __construct()
    {

    }
    static public function get($url)
    {
        $ch = new Curl(true);
        $ch->setGetData($url);
        $data = $ch->exec();
        $code = $ch->getHttpResponseCode();
        if($code == 200)
        {
            $data = array('result' => true, 'data' => $data);
        }
        else{
            $errno = $ch->getErrorNo();
            $info = $ch->getHttpInfo();
            $msg = $ch->getErrorMsg();
            $data = array('result' => false, 'errno' => $errno, 'msg' => $msg, 'info' => $info);
        }
        $ch->close();
        return $data;
    }
    static public function post($url, $data = array())
    {
        $ch = new Curl(true);
        $ch->setPostData($url, $data);
        $data = $ch->exec();
        $code = $ch->getHttpResponseCode();
        if($code == 200){
            $data = array('result' => true, 'data' => $data);
        }
        else {
            $msg = $ch->getErrorMsg();
            $errno = $ch->getErrorNo();
            $info = $ch->getHttpInfo();
            $data = array('result' => false, 'errno' => $errno, 'msg' => $msg, 'info' => $info);
        }
        $ch->close();
        return $data;
    }
}
?>