<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Image_VerifyCode
{
	private $width = 180;
	private $height = 65;
	private $fontSize = 1;
	private $fontFamily = 'kangti.ttf';
	private $code;
	private $stringType;
	private $captchaTemp;
	private $captchaImage;
	public function __construct($code, $width, $height)
	{
        $this->stringType = 1;
        $this->code = $code;
		$this->fontSize = $this->getFontSize();

	}

	private function getFontSize()
	{
		if($this->stringType == 1)
        {
            return (int) $this->width / strlen($this->code);
        }
        else
        {
            return (int) $this->width / self::cstrlen($this->code) + 10;
        }
	}
	private function getStringLength()
	{
		return $this->stringType == 1 ? strlen($this->code) : self::cstrlen($this->code) / 2;
	}
	private function createTemp()
	{
		$this->captchaTemp = @(imagecreate($this->width, $this->height));
		imagecolorallocate($this->captchaTemp, 232, 246, 252);
	}
	private function writeCode()
	{
		for($i=0;$i < $this->getStringLength();$i++)
        {
            $num = floor(($this->width - floor($this->fontSize * $this->getStringLength())) / $this->getStringLength()) - 8;
            $x = ($num * $i) + ($this->fontSize * $i);
            $color = imagecolorallocate($this->captchaImage, mt_rand(0,255),mt_rand(0,255),mt_rand(0,255));

            $y = mt_rand($this->fontSize, $this->fontSize + ($this->height - $this->fontSize));
            imagettftext($this->captchaImage, mt_rand($this->fontSize - 5, $this->fontSize + 5), mt_rand(-15, 15), $x, $y, $color, self::getFontPath($this->fontFamily), self::csubstr($this->code, $i, 1));
        }
	}
	static private function getFontPath($fontFamily)
	{
		return dirname(__FILE__) . '/' . $fontFamily;
	}
	private function createImage()
	{
        $this->captchaImage = @(imagecreate($this->width, $this->height)) or die("Cannot Initialize new GD image stream");;
        imagecolorallocate($this->captchaImage, 255, 255, 255);
        //imagefill($this->captchaImage,0,0,$color);
        for($i=0;$i<$this->width;$i++)
        {
            for($j=0;$j<$this->height;$j++)
            {
                $ref = imagecolorat($this->captchaTemp, $i, $j);
                imagesetpixel($this->captchaImage, (int) $i + 5 + (sin((($j / $this->height) * 2 * M_PI) - (M_PI * 0.5)) * 3), $j, $ref);
            }
        }
	}
	private function disturbImage()
	{
        for($i = 0;$i < 50;$i++)
        {
            $color = imagecolorallocate($this->captchaImage, mt_rand(0, 255), mt_rand(0, 255), mt_rand(0, 255));
            imagesetpixel($this->captchaImage, mt_rand(0, $this->width), mt_rand(0, $this->height), $color);
        }

        for($i = 0;$i < 10;$i++)
        {
            $color = imagecolorallocate($this->captchaImage, mt_rand(0, 255), mt_rand(0, 255), mt_rand(0, 255));
            $width = mt_rand(1, $this->width - 1);
            $height = mt_rand(1, $this->height - 1);
            imageline($this->captchaImage, 0, $width, imagesx($this->captchaImage), $height, $color);
        }

	}
	static private function cstrlen($code)
	{
		if(!empty($code))
        {
            return (strlen($code) + mb_strlen($code, 'UTF8')) / 2;
        }
		else
        {
            return 0;
        }
	}
	static private function csubstr($str, $start, $length, $charset="utf-8", $suffix=false)
	{
        if(function_exists("mb_substr")){
            $slice = mb_substr($str, $start, $length, $charset);
        }elseif(function_exists('iconv_substr')) {
            $slice = iconv_substr($str,$start,$length,$charset);
            if(false === $slice) {
                $slice = '';
            }
        }else{
            $re['utf-8']   = "/[\x01-\x7f]|[\xc2-\xdf][\x80-\xbf]|[\xe0-\xef][\x80-\xbf]{2}|[\xf0-\xff][\x80-\xbf]{3}/";
            $re['gb2312'] = "/[\x01-\x7f]|[\xb0-\xf7][\xa0-\xfe]/";
            $re['gbk']    = "/[\x01-\x7f]|[\x81-\xfe][\x40-\xfe]/";
            $re['big5']   = "/[\x01-\x7f]|[\x81-\xfe]([\x40-\x7e]|\xa1-\xfe])/";
            preg_match_all($re[$charset], $str, $match);
            $slice = join("",array_slice($match[0], $start, $length));
        }
        return $suffix ? $slice.'...' : $slice;
	}
	public function printImage()
	{
        header("Content-Type: image/png");
		$this->createTemp();
		$this->createImage();
        $this->writeCode();
        $this->disturbImage();
		imagepng($this->captchaImage);
        imagedestroy($this->captchaTemp);
        imagedestroy($this->captchaImage);
		exit();
	}
	static public function createCaptchaImage($code = '', $width = 0, $height = 0)
	{
		$verifyCode = new self($code, $width, $height);
		$verifyCode->printImage();
	}
}
?>