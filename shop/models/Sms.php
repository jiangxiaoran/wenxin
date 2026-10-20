<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     ye
 */
class Sms
{
    public static function send($mob, $content)
    {

        //error_log(var_export(func_get_args(),true),3,__FILE__.'.log');
        $Base_ConfigModel = new Base_ConfigModel();
        $service_user_id = $Base_ConfigModel->getConfigValue('service_user_id');
        $service_app_key = $Base_ConfigModel->getConfigValue('service_app_key');

        //$name     = $service_user_id;
        //$password = $service_app_key;

        $name     = $service_user_id;
        $password = $service_app_key;
        $password = md5($password);

        if (is_array($content))
        {
            $content = encode_json($content);
        }

        $content = urlencode($content);

        $url = "https://sms.xunyoutest.com/sms/api/sms.php?sms_account=" . $name . "&sms_pwd=" . $password. "&mobile=" . $mob . "&content=" . $content;
    

        fb($url);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_URL, $url);
        $result = curl_exec($ch);

        curl_close($ch);
        return $result;
    }

}