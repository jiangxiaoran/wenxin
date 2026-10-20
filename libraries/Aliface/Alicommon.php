<?php
require_once 'autoload.php';
use AlibabaCloud\Client\AlibabaCloud;
use AlibabaCloud\Client\Exception\ClientException;
use AlibabaCloud\Client\Exception\ServerException;
use AlibabaCloud\Ecs\Ecs;

class Aliface_Alicommon 
{
	/**
	 * @param {Object} $user_cardnum 身份证id
	 * @param {Object} $user_cardnum_images 照片
	 */
	public function DescribeVerifyToken($user_cardnum,$user_cardnum_images)
	{
		AlibabaCloud::accessKeyClient('LTAI4Fv3Ey2HKq6p4WvavYKK', '0ymiWICAgQkkgpYbOcJpKFiyjXX7Hh')->regionId('cn-hangzhou')->asDefaultClient();
		$request = AlibabaCloud::Cloudauth()->V20190307()->DescribeVerifyToken();
		$result = $request->withBizType('shimingrenzheng')->withBizId($user_cardnum)->withFaceRetainedImageUrl($user_cardnum_images)->connectTimeout(10)
		           ->timeout(10)->request();
	    $data =$result->toArray();
		return $data;
	}
	/**
	 * 查询结果
	 * @param {Object} $user_cardnum
	 */
	
	public function DescribeVerifyResult($user_cardnum)
	{
		AlibabaCloud::accessKeyClient('LTAI4Fv3Ey2HKq6p4WvavYKK', '0ymiWICAgQkkgpYbOcJpKFiyjXX7Hh')->regionId('cn-hangzhou')->asDefaultClient();
		$request = AlibabaCloud::Cloudauth()->V20190307()->DescribeVerifyResult();
		$result  = $request->withBizType('shimingrenzheng')->withBizId($user_cardnum)->connectTimeout(10)->timeout(10)->request();
	    $data    = $result->toArray();
		return $data;
	}
	
	
	   
}

