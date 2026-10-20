<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author
 * 百度接口对接
 */
include(LIB_PATH.'/Api/speek/AipSpeech.php');
class BaiduHelper
{


    public $app_id = '';
    public $api_key = '';
    public $secret_key = '';

    public function __construct()
    {
        $this ->app_id = "" ;
        $this ->api_key = "" ;
         $this ->secret_key = "" ;
    }

    /**
     * @param array $params
     * 语音识别接口
     */
    public function speck($params=[]){
        $app_id = $this ->app_id ;
        $api_key = $this ->api_key ;
        $secret_key = $this ->secret_key ;
        $client = new AipSpeech($app_id, $api_key, $secret_key);
        $filepath = $params["filepath"] ;
        $result = $client->asr(file_get_contents($filepath), 'pcm', 16000, array(
            'dev_pid' => 1537,
        ));
        $data = json_decode($result,true);
        return  $data ;
    }

}