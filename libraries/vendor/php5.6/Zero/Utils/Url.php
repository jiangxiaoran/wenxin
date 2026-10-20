<?php
class Zero_Utils_Url
{
	static public $charset = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
	static public function short($url)
	{
        $key = 'abc';
        $urlhash = md5($key . $url);
        $len = strlen($urlhash);

        for ($i = 0; $i < 4; $i++) {
            $urlhash_piece = substr($urlhash, $i * $len / 4, $len / 4);


            $hex = hexdec($urlhash_piece) & 0x3fffffff;

            $short_url = "http://t.cn/";

            for ($j = 0; $j < 6; $j++) {

                $short_url .= self::$charset[$hex & 0x0000003d];

                $hex = $hex >> 5;
            }

            $short_url_list[] = $short_url;
        }

        return $short_url_list;
    }

	static public function isRelative($url)
	{
		return strncmp($url, '//', 2) && (strpos($url, '://') === false);
	}
}
?>