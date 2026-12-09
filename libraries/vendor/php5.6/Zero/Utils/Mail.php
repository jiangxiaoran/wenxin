<?php

class Zero_Utils_Mail
{
	public static function send($email_to, $title, $con)
	{
		//其它全局变量
		$email_row = request_row('email');

		$title    = $title;
		$email_to = $email_to;
		$con      = $con;  
		$reply    = $email_to;  //收件人

		$email_host = Base_ConfigModel::getConfig("email_host");
		$email_addr = Base_ConfigModel::getConfig("email_addr");
		$email_pass = Base_ConfigModel::getConfig("email_pass");
		$email_id   = Base_ConfigModel::getConfig("email_id");
        $email_port = Base_ConfigModel::getConfig("email_port");
        $email_secure = Base_ConfigModel::getConfig("email_secure");
        
		//include_once(LIB_PATH . "/PHPMailer/PHPMailer/class.phpmailer.php");

		include_once(LIB_PATH . "/PHPMailer/PHPMailer/PHPMailerAutoload.php");
		try
		{
			$mail = new PHPMailer(true);
			$mail->isSMTP();
			$mail->SMTPSecure = "ssl";
			//$mail->SMTPDebug = 3;
			// 测站/老旧 OpenSSL 常因证书链校验失败导致 SMTP connect() failed
			$mail->SMTPOptions = array(
				'ssl' => array(
					'verify_peer' => false,
					'verify_peer_name' => false,
					'allow_self_signed' => true,
				),
			);

			$mail->CharSet  = 'UTF-8'; //设置邮件的字符编码，这很重要，不然中文乱码
			$mail->SMTPAuth = true; //开启认证
            $mail->Port     = !$email_port ? 25 : $email_port;
			$mail->Host     = $email_host;
			$mail->Username = $email_addr;
			$mail->Password = $email_pass;
//$mail->IsSendmail(); //如果没有sendmail组件就注释掉，否则出现“Could not execute: /var/qmail/bin/sendmail ”的错误提示
			$mail->addReplyTo($email_addr, $email_id);//回复地址
			$mail->From     = $email_addr;
			$mail->FromName = $email_id;
            $mail->SMTPSecure = $email_secure;
			$mail->addAddress($email_to);
			$mail->Subject = $title;
			$mail->Body    = $con;
			//$mail->AltBody  = "To view the message, please use an HTML compatible email viewer!"; //当邮件不支持html时备用显示，可以省略
			$mail->WordWrap = 80; // 设置每行字符串的长度
//$mail->AddAttachment("f:/test.png"); //可以添加附件
			$mail->isHTML(true);
			$re = $mail->send();
		}
		catch (phpmailerException $e)
		{
			$re  = false;
			$msg = "邮件发送失败：" . $e->errorMessage();
			//$sss = $mail->ErrorInfo;
		}


		if ($re)
		{
			$status = 200;
			$msg    = __('邮件发送成功!');
		}
		else
		{
			$msg    = __('邮件发送失败') . $msg;
			$status = 250;
		}
		//var_dump( $e->errorMessage() );die;
		return array('msg'=>$msg, 'status'=>$status);


	}

	function autoDetect()
    {
        return true;
    }

}

?>