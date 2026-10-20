<?php if (!defined('ROOT_PATH')){exit('No Permission');}
/**
 * 验证码类, 所有的请求,必须带rand_key, 此key, 在请求的时候,传回后端.  这个key可以用account  mobile等替换,但是为了统一且这样可以方便远程调用,故使用随机key
 *
 *
 * @category   Framework
 * @package    Zero
 * @author     Javi <javi@xunyou021.com>
 * @copyright  Copyright (c) 2010, 讯有公司
 * @version    1.0
 * @todo
 */

class VerifyCodeCtl extends Zero_AppController
{
	public function index()
	{
		$this->image();
	}

	public function image()
	{
		//
		$key  = s('rand_key');
		$code = Zero_VerifyCode::getCode($key);

		die();
	}

	public function mobile()
	{
		//需要判断是否为手机号
		$key  = s('rand_key');

		$verify_code = Zero_VerifyCode::getCode($key, null, Zero_VerifyCode::MOBILE);

		$data = array();
		$data['verify_code'] = $verify_code;

		if ($verify_code)
		{
			$msg    = 'success';
			$status = 200;
		}
		else
		{
			$msg    = '失败';
			$status = 250;
		}
		$this->render('default', $data, $msg, $status);

	}

	public function email()
	{
		//需要判断是否为邮件
		$email  = s('rand_key');

		$verify_code = Zero_VerifyCode::getCode($email, null, Zero_VerifyCode::EMAIL);

		$data = array();
		$data['verify_code'] = $verify_code;

		if ($verify_code)
		{
			$msg    = 'success';
			$status = 200;
		}
		else
		{
			$msg    = '失败';
			$status = 250;
		}

		$this->render('default', $data, $msg, $status);
	}
}

?>