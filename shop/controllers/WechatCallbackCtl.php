<?php if (!defined('ROOT_PATH'))
{
	exit('No Permission');
}

use Zero\Api\Wechat;

/**
 * @author     Javi <javi@xunyou021.com>
 */
class WechatCallbackCtl extends PlatformController
{
	public function index()
	{
		$options = array(
			'token' => '9Ixxxxxxx',
			//填写应用接口的Token
			'encodingaeskey' => 'd4o9WVg8sxxxxxxxxxxxxxxxxxxxxxx',
			//填写加密用的EncodingAESKey
			'appid' => 'wxa07979baxxxxxxxx',
			'debug' => true
			//填写高级调用功能的appid
		);

		$Wechat = new Wechat($options);
		$flag  = $Wechat->valid(); //注意, 企业号与普通公众号不同，必须打开验证，不要注释掉

		if ($flag)
		{
			$type  = $Wechat->getRev()->getRevType();

			switch ($type)
			{
				case Wechat::MSGTYPE_TEXT:
					$Wechat->text("hello, I'm wechat")->reply();
					exit;
					break;
				case Wechat::MSGTYPE_EVENT:
					break;
				case Wechat::MSGTYPE_IMAGE:
					break;
				default:
					$Wechat->text("help info")->reply();
			}
		}
	}
}

?>