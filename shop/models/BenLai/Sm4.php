<?php

class BenLai_Sm4
{
    // 密钥（实例属性）
    private $secretKey = null;

    // SM4算法常量
    private $ck = [
        0x00070E15, 0x1C232A31, 0x383F464D, 0x545B6269,
        0x70777E85, 0x8C939AA1, 0xA8AFB6BD, 0xC4CBD2D9,
        0xE0E7EEF5, 0xFC030A11, 0x181F262D, 0x343B4249,
        0x50575E65, 0x6C737A81, 0x888F969D, 0xA4ABB2B9,
        0xC0C7CED5, 0xDCE3EAF1, 0xF8FF060D, 0x141B2229,
        0x30373E45, 0x4C535A61, 0x686F767D, 0x848B9299,
        0xA0A7AEB5, 0xBCC3CAD1, 0xD8DFE6ED, 0xF4FB0209,
        0x10171E25, 0x2C333A41, 0x484F565D, 0x646B7279
    ];

    private $fk = [0xA3B1BAC6, 0x56AA3350, 0x677D9197, 0xB27022DC];

    private $sbox = [
        0xD6,0x90,0xE9,0xFE,0xCC,0xE1,0x3D,0xB7,0x16,0xB6,0x14,0xC2,0x28,0xFB,0x2C,0x05,
        0x2B,0x67,0x9A,0x76,0x2A,0xBE,0x04,0xC3,0xAA,0x44,0x13,0x26,0x49,0x86,0x06,0x99,
        0x9C,0x42,0x50,0xF4,0x91,0xEF,0x98,0x7A,0x33,0x54,0x0B,0x43,0xED,0xCF,0xAC,0x62,
        0xE4,0xB3,0x1C,0xA9,0xC9,0x08,0xE8,0x95,0x80,0xDF,0x94,0xFA,0x75,0x8F,0x3F,0xA6,
        0x47,0x07,0xA7,0xFC,0xF3,0x73,0x17,0xBA,0x83,0x59,0x3C,0x19,0xE6,0x85,0x4F,0xA8,
        0x68,0x6B,0x81,0xB2,0x71,0x64,0xDA,0x8B,0xF8,0xEB,0x0F,0x4B,0x70,0x56,0x9D,0x35,
        0x1E,0x24,0x0E,0x5E,0x63,0x58,0xD1,0xA2,0x25,0x22,0x7C,0x3B,0x01,0x21,0x78,0x87,
        0xD4,0x00,0x46,0x57,0x9F,0xD3,0x27,0x52,0x4C,0x36,0x02,0xE7,0xA0,0xC4,0xC8,0x9E,
        0xEA,0xBF,0x8A,0xD2,0x40,0xC7,0x38,0xB5,0xA3,0xF7,0xF2,0xCE,0xF9,0x61,0x15,0xA1,
        0xE0,0xAE,0x5D,0xA4,0x9B,0x34,0x1A,0x55,0xAD,0x93,0x32,0x30,0xF5,0x8C,0xB1,0xE3,
        0x1D,0xF6,0xE2,0x2E,0x82,0x66,0xCA,0x60,0xC0,0x29,0x23,0xAB,0x0D,0x53,0x4E,0x6F,
        0xD5,0xDB,0x37,0x45,0xDE,0xFD,0x8E,0x2F,0x03,0xFF,0x6A,0x72,0x6D,0x6C,0x5B,0x51,
        0x8D,0x1B,0xAF,0x92,0xBB,0xDD,0xBC,0x7F,0x11,0xD9,0x5C,0x41,0x1F,0x10,0x5A,0xD8,
        0x0A,0xC1,0x31,0x88,0xA5,0xCD,0x7B,0xBD,0x2D,0x74,0xD0,0x12,0xB8,0xE5,0xB4,0xB0,
        0x89,0x69,0x97,0x4A,0x0C,0x96,0x77,0x7E,0x65,0xB9,0xF1,0x09,0xC5,0x6E,0xC6,0x84,
        0x18,0xF0,0x7D,0xEC,0x3A,0xDC,0x4D,0x20,0x79,0xEE,0x5F,0x3E,0xD7,0xCB,0x39,0x48
    ];

    /**
     * 构造函数
     *
     * @param string|null $key 密钥（可选，如果不传则从数据库查询）
     * @throws Exception
     */
    public function __construct($key = null)
    {
        if ($key !== null) {
            $this->setKey($key);
        } else {
            $this->setKey('iIj7BdlTYI70XukZ');
        }
    }

    /**
     * 设置密钥
     *
     * @param string $key 原始字符串密钥（16字节）
     * @throws Exception
     */
    public function setKey($key)
    {
        if (strlen($key) != 16) {
            throw new Exception("密钥长度必须是16字节，当前长度：" . strlen($key));
        }
        $this->secretKey = $key;
    }

    /**
     * SM4解密（ECB模式，PKCS5Padding）
     *
     * @param string $cipherText Base64编码的密文
     * @return string 解密后的明文
     * @throws Exception
     */
    public function decryptEcb($cipherText)
    {
        if ($this->secretKey === null) {
            throw new Exception("请先设置密钥");
        }

        $keyBytes = $this->secretKey;

        if (strlen($keyBytes) != 16) {
            throw new Exception("密钥长度必须是16字节");
        }

        $keyArray = array_values(unpack('N*', $keyBytes));
        $roundKeys = $this->generateRoundKeys($keyArray);

        $cipherData = base64_decode($cipherText);
        if ($cipherData === false) {
            throw new Exception("Base64解码失败");
        }

        $plainData = '';
        $blockSize = 16;
        $dataLength = strlen($cipherData);

        for ($i = 0; $i < $dataLength; $i += $blockSize) {
            $block = substr($cipherData, $i, $blockSize);
            if (strlen($block) != $blockSize) {
                throw new Exception("密文长度不是16的倍数");
            }
            $blockArray = array_values(unpack('N*', $block));
            $decryptedBlock = $this->decryptBlock($blockArray, $roundKeys);
            $plainData .= pack('N*', $decryptedBlock[0], $decryptedBlock[1], $decryptedBlock[2], $decryptedBlock[3]);
        }

        $plainData = $this->removePadding($plainData);

        return $plainData;
    }

    /**
     * 生成轮密钥
     */
    private function generateRoundKeys($key)
    {
        $k = array();
        for ($i = 0; $i < 4; $i++) {
            $k[$i] = $key[$i] ^ $this->fk[$i];
        }

        $roundKeys = array();
        for ($i = 0; $i < 32; $i++) {
            $k[$i + 4] = $k[$i] ^ $this->roundKeyT($k[$i + 1] ^ $k[$i + 2] ^ $k[$i + 3] ^ $this->ck[$i]);
            $roundKeys[$i] = $k[$i + 4];
        }

        return $roundKeys;
    }

    /**
     * 轮密钥T函数
     */
    private function roundKeyT($z)
    {
        $b = array();
        $b[0] = $this->sbox[($z >> 24) & 0xFF];
        $b[1] = $this->sbox[($z >> 16) & 0xFF];
        $b[2] = $this->sbox[($z >> 8) & 0xFF];
        $b[3] = $this->sbox[$z & 0xFF];

        $t = ($b[0] << 24) | ($b[1] << 16) | ($b[2] << 8) | $b[3];
        return $t ^ $this->leftRotate($t, 13) ^ $this->leftRotate($t, 23);
    }

    /**
     * 解密单个块
     */
    private function decryptBlock($cipher, $roundKeys)
    {
        $x = $cipher;

        for ($i = 31; $i >= 0; $i--) {
            $tmp = $x[1] ^ $x[2] ^ $x[3] ^ $roundKeys[$i];
            $t = $this->roundT($tmp);
            $x[0] = $x[0] ^ $t;

            $temp = $x[0];
            $x[0] = $x[1];
            $x[1] = $x[2];
            $x[2] = $x[3];
            $x[3] = $temp;
        }

        return array($x[3], $x[2], $x[1], $x[0]);
    }

    /**
     * 加密T函数
     */
    private function roundT($z)
    {
        $b = array();
        $b[0] = $this->sbox[($z >> 24) & 0xFF];
        $b[1] = $this->sbox[($z >> 16) & 0xFF];
        $b[2] = $this->sbox[($z >> 8) & 0xFF];
        $b[3] = $this->sbox[$z & 0xFF];

        $t = ($b[0] << 24) | ($b[1] << 16) | ($b[2] << 8) | $b[3];
        return $t ^ $this->leftRotate($t, 2) ^ $this->leftRotate($t, 10) ^
            $this->leftRotate($t, 18) ^ $this->leftRotate($t, 24);
    }

    /**
     * 循环左移
     */
    private function leftRotate($value, $bits)
    {
        return ($value << $bits) | (($value >> (32 - $bits)) & 0xFFFFFFFF);
    }

    /**
     * 去除PKCS5填充
     */
    private function removePadding($data)
    {
        $len = strlen($data);
        if ($len == 0) return $data;

        $padding = ord($data[$len - 1]);

        if ($padding > 0 && $padding <= 16) {
            $valid = true;
            for ($i = 0; $i < $padding; $i++) {
                if (ord($data[$len - 1 - $i]) != $padding) {
                    $valid = false;
                    break;
                }
            }
            if ($valid) {
                return substr($data, 0, $len - $padding);
            }
        }

        return $data;
    }

    /**
     * 验证时间戳（防止重放攻击）
     *
     * @param int $timestamp 毫秒级时间戳
     * @param int $maxAge 允许的最大时间差（秒），默认300秒
     * @throws Exception
     */
    private function verifyTimestamp($timestamp, $maxAge = 300)
    {
        $currentTime = round(microtime(true) * 1000);
        $timeDiff = abs($currentTime - $timestamp) / 1000;

        if ($timeDiff > $maxAge) {
            throw new Exception("消息已过期，时间差: " . $timeDiff . "秒");
        }
    }

    /**
     * 处理通知消息（主入口方法）
     *
     * @param array $notification 通知消息数组
     * @return array 解密后的数据
     * @throws Exception
     */
    public function processNotification($notification)
    {
        if ($this->secretKey === null) {
            throw new Exception("请先设置密钥");
        }

        if (!isset($notification['data']) || !isset($notification['encryptType'])) {
            throw new Exception("通知消息缺少必要字段");
        }

        $data = $notification['data'];
        $encryptType = $notification['encryptType'];
        $timestamp = isset($notification['timestamp']) ? $notification['timestamp'] : null;

        if (strtolower($encryptType) == 'sm4') {
            $decryptedData = $this->decryptEcb($data);

            $result = json_decode($decryptedData, true);
            if (json_last_error() != JSON_ERROR_NONE) {
                throw new Exception("JSON解析失败: " . json_last_error_msg());
            }

            if ($timestamp !== null) {
                $this->verifyTimestamp($timestamp);
            }

            return $result;
        } else {
            throw new Exception("不支持的加密类型: " . $encryptType);
        }
    }
}