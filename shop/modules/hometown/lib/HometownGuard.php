<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 用户提交内容的安全检查（设计 §10-6）：敏感词（配置 sensitive_words，私有词库放 hometown.local.json）。
 * 小程序上线前再接入微信内容安全接口（需 AppSecret，放 local 配置），此处为统一入口。
 */
class HometownGuard
{
    private static $words = null;

    public static function assertClean($text)
    {
        $hit = self::firstHit($text);
        if ($hit !== '')
        {
            throw new HometownException('内容包含不当词语，请修改后再提交', 'SENSITIVE');
        }
    }

    public static function firstHit($text)
    {
        if (self::$words === null)
        {
            $cfg = HometownBootstrap::config();
            self::$words = array();
            foreach (isset($cfg['sensitive_words']) && is_array($cfg['sensitive_words']) ? $cfg['sensitive_words'] : array() as $w)
            {
                $w = trim(strval($w));
                if ($w !== '')
                {
                    self::$words[] = $w;
                }
            }
        }
        // 去掉夹在字中间的空格/符号再比对，防止「敏 感 词」绕过
        $flat = preg_replace('/[\s\p{P}\p{S}]+/u', '', strval($text));
        if ($flat === null)
        {
            $flat = strval($text);
        }
        foreach (self::$words as $w)
        {
            if (mb_stripos($flat, $w, 0, 'UTF-8') !== false)
            {
                return $w;
            }
        }
        return '';
    }
}
