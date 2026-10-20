<?php
class Zero_Hash
{
    static private $_key = 'fjsakjlkg&*^%)(89042432';
    static public function encryptNative($txt)//new
    {
        $key = hash('sha256', self::$_key, true);
        return strtr(base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_256, hash('sha256', $key, true), $txt, MCRYPT_MODE_ECB)), '+/=', '-_,');
    }
    static public function decryptNative($txt)//new
    {
        $key = hash('sha256', self::$_key, true);
        return trim(mcrypt_decrypt(MCRYPT_RIJNDAEL_256, hash('sha256', $key, true), base64_decode(strtr($txt, '-_,', '+/=')), MCRYPT_MODE_ECB));
    }
    static public function encrypt($txt)
    {
        srand((double) microtime() * 1000000);
        $encrypt_key = md5(rand(0, 32000));

        $ctr = 0;
        $tmp = '';

        $txt_len = strlen($txt);
        $encrypt_key_len = strlen($encrypt_key);

        for($i  = 0;$i  < $txt_len;$i ++)
        {
            $ctr = $ctr == $encrypt_key_len ? 0 : $ctr;

            $tmp .= $encrypt_key[$ctr] . ($txt[$i ] ^ $encrypt_key[$ctr++]);
        }

        return base64_encode(self::passportKey($tmp));
        //return self::encryptNative($txt);//目前不知道通过什么条件判断走这个方法的
    }
    static public function decrypt($txt)
    {
        $txt = self::passportKey(base64_decode($txt));

        $tmp = '';

        $txt_len = strlen($txt);

        for($i  = 0; $i  <$txt_len; $i ++)
        {
            $tmp .= $txt[$i ] ^ $txt[++$i ];
        }
        return $tmp;
        //return self::decryptNative($txt);//系统预留
    }
    static public function passportKey($txt)
    {
        $encrypt_key = md5(self::$_key);

        $ctr = 0;
        $tmp = '';

        $txt_len = strlen($txt);
        $encrypt_key_len = strlen($encrypt_key);

        for($i  = 0; $i  < $txt_len; $i ++)
        {
            $ctr = $ctr == $encrypt_key_len ? 0 : $ctr;
            $tmp .= $txt[$i ] ^ $encrypt_key[$ctr++];
        }

        return $tmp;
    }
    static public function setKey($key = NULL)
    {
        if($key) {
            self::$_key = $key;
            return true;
        }
        else {
            return false;
        }
    }
    static public function getKey()
    {
        return self::$_key;
    }
    static public function hashNum($str, $level = 1, $dir = false)
    {
        if($str) {
            $md5_user = md5(strtolower($str));
            if($level == 1) {
                return hexdec($md5_user[0]);
            }
            else {
                $level_row = array();
                if($dir) {
                    for($i  = 0;$i  < $level;$i ++)
                    {
                        $level_row[$i ] = hexdec($md5_user[$i ]);
                    }
                }
                else {
                    for($i  = 0;$i  < $level;$i ++)
                    {
                        $level_row[$i ] = hexdec($md5_user[$i ]);
                    }
                }
                return $level_row;
            }

        }
        else {
            return false;
        }

    }
    static public function getToken()//new
    {
        $token = self::encrypt(time());
        return $token;
    }
    static public function getTokenValue()//new
    {
        $token = self::encrypt(time());
        return $token;
    }
    static public function checkToken()//new
    {
        $expires = self::decrypt(s('token_hash'));
        return $expires && ((time() - $expires) < 5400);
    }
    static public function bkdrHash($str)//new
    {
        return intval(str_replace("-","",$str));
        $seed = 131;
        $hash = 0;
        $cnt = strlen($str);

        for($i  = 0;$i <$cnt;$i ++)
        {
            $hash = ((floatval($hash * $seed) & 2147483647) + ord($str[$i ])) & 2147483647;
        }

        return $hash & 2147483647;
    }
}
?>