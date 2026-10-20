<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_VerifyCode
{
    const MOBILE = 1;
    const IMAGE = 2;
    const EMAIL = 3;
    static 	private $_prefix = 'm|zero|';
    public function __construct()
    {
    }
    static public function getCode($key, $remark = NULL, $type = Zero_VerifyCode::IMAGE)
    {
        $rs = false;
        $cache_key = self::$_prefix . $key;
        switch ($type) {
            case Zero_VerifyCode::IMAGE:
                $rs = rand(1000, 9999);
                $cache = Zero_Cache::create('verify_code');

                $cache->save($rs,$cache_key);
                try {
                    Zero_Image_VerifyCode::createCaptchaImage($rs);
                }
                catch (Exception $e) {
                    echo $e->getMessage();
                }
                $rs = true;
                break;
            case Zero_VerifyCode::MOBILE://这里功能已移走
                break;
            case Zero_VerifyCode::EMAIL:
                $rs = rand(1000, 9999);
                $config_model = Base_ConfigModel::getConfig('message_notice_user_id', 10001);
                $user = User_InfoModel::getInstance()->getUser($config_model);
                $user = $user[$config_model];
                $args = array();
                $args['minutes'] = 5;
                $args['yzm'] = $rs;
                $args['user_name'] = $user['user_nickname'];
                $args['site_name'] = Base_ConfigModel::getConfig('site_name', '讯有商城');
                $args['date'] = get_datetime();

                $type = 'verifycode';

                $message_template = Message_TemplateModel::getInstance()->getOne($type);
                $title = Message_TemplateModel::getInstance()->dealMessageTemplate($message_template['message_email_title'], $args);
                $content = Message_TemplateModel::getInstance()->dealMessageTemplate($message_template['message_email_content'], $args);
                
                //$title = __('验证码');
                $mail = $key;

                $result = Zero_Utils_Mail::send($mail, $title, $content);



                if($result["status"] == 200)
                {
                    $cache = Zero_Cache::create('verify_code');
                    $cache->save($rs,$cache_key);
                }
                else{
                    $msg = $result["msg"];
                    throw new Exception(__('邮件发送失败！'. $msg));
                }
                $rs = true;
                break;
            default:
                break;
        }

        return $rs;
    }
    static public function checkCode($key, $rs = NULL)
    {
        $cache = Zero_Cache::create('verify_code');
        $key = self::$_prefix . $key;
        $code = $cache->get($key);
        Zero_Log::log($code, 'code', Zero_Log::INFO);
        if($code != $rs)
            return false;
        else
            return true;
    }
    static public function removeCode($key, $rs = NULL)
    {

        $cache = Zero_Cache::create('verify_code');
        $key = self::$_prefix . $key;
        return $cache->remove($key);
    }
}

?>