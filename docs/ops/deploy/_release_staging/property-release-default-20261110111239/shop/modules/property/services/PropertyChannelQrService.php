<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 渠道小程序码生成与元数据管理（阶段 4）
 * scene 约定：c_{channel_code}（总长 ≤32，符合微信无限码限制）
 * 页面默认：pages/index/index
 */
class PropertyChannelQrService
{
    const SCENE_PREFIX = 'c_';
    const DEFAULT_PAGE = 'pages/index/index';

    /**
     * 校验渠道编码唯一（排除自身）
     */
    public static function assertChannelCodeUnique($channelCode, $excludeChannelId = 0)
    {
        $code = trim(strval($channelCode));
        if ($code === '')
        {
            throw new Exception('渠道编码不能为空');
        }
        if (!preg_match('/^[A-Za-z0-9_\-]{1,28}$/', $code))
        {
            throw new Exception('渠道编码仅允许字母数字_-，且长度≤28（需留给 scene 前缀）');
        }

        $sql = "SELECT `channel_id`,`channel_code` FROM `shop_external_channel`"
            . " WHERE `channel_code`='" . PropertyDb::escape($code) . "'"
            . " AND IFNULL(`is_delete`,0)=0";
        if (intval($excludeChannelId) > 0)
        {
            $sql .= ' AND `channel_id`<>' . intval($excludeChannelId);
        }
        $sql .= ' LIMIT 1';
        $hit = PropertyDb::fetchOne($sql);
        if ($hit)
        {
            throw new Exception('渠道编码已存在: ' . $code);
        }
        return true;
    }

    public static function buildScene($channelCode)
    {
        $scene = self::SCENE_PREFIX . trim(strval($channelCode));
        if (strlen($scene) > 32)
        {
            throw new Exception('scene 超过 32 字节，请缩短 channel_code');
        }
        return $scene;
    }

    public static function parseScene($scene)
    {
        $scene = trim(strval($scene));
        if ($scene === '')
        {
            return null;
        }
        // 兼容 URL 编码
        $scene = urldecode($scene);
        if (strpos($scene, self::SCENE_PREFIX) === 0)
        {
            return substr($scene, strlen(self::SCENE_PREFIX));
        }
        // 兼容直接传 channel_code
        if (preg_match('/^[A-Za-z0-9_\-]{1,32}$/', $scene))
        {
            return $scene;
        }
        // 兼容 query 形态 channel_code=xxx
        if (preg_match('/(?:^|[&?])channel_code=([^&]+)/', $scene, $m))
        {
            return urldecode($m[1]);
        }
        return null;
    }

    /**
     * 生成并落库；失败可重试（新记录或更新原记录）
     * @return array row + file_url
     */
    public static function generate($channelId, $operatorUserId = 0, $page = null, $appId = null)
    {
        $channelId = intval($channelId);
        $ch = PropertyDb::fetchOne(
            'SELECT * FROM `shop_external_channel` WHERE `channel_id`=' . $channelId
            . ' AND IFNULL(`is_delete`,0)=0 LIMIT 1'
        );
        if (!$ch)
        {
            throw new Exception('渠道不存在');
        }

        $page = $page ? strval($page) : self::DEFAULT_PAGE;
        $page = ltrim($page, '/');
        $scene = self::buildScene($ch['channel_code']);
        $now = PropertyDb::now();

        if (!$appId && class_exists('Base_ConfigModel', false))
        {
            $appId = Base_ConfigModel::getConfig('wechat_xcx_app_id');
        }
        if (!$appId)
        {
            // 兜底读配置表
            try
            {
                $cfg = PropertyDb::fetchOne(
                    "SELECT `config_value` FROM `account_base_config` WHERE `config_key`='wechat_xcx_app_id' LIMIT 1"
                );
                $appId = $cfg ? $cfg['config_value'] : '';
            }
            catch (Exception $e)
            {
                $appId = '';
            }
        }

        $qrId = PropertyDb::insert('shop_channel_qrcode', array(
            'channel_id'  => $channelId,
            'scene'       => $scene,
            'app_id'      => strval($appId),
            'page'        => $page,
            'gen_status'  => 'PENDING',
            'file_path'   => '',
            'fail_reason' => '',
            'created_by'  => intval($operatorUserId),
            'created_at'  => $now,
            'updated_at'  => $now,
        ));

        try
        {
            $bin = self::callWechatUnlimited($scene, $page);
            if (!$bin || strlen($bin) < 100)
            {
                // 微信错误常返回 JSON
                $err = $bin;
                if (is_string($bin) && $bin !== '' && $bin[0] === '{')
                {
                    $j = json_decode($bin, true);
                    $err = isset($j['errmsg']) ? $j['errmsg'] : substr($bin, 0, 200);
                }
                throw new Exception('微信码生成失败: ' . $err);
            }

            $relDir = 'shop/data/upload/property/qrcode';
            $absDir = ROOT_PATH . '/' . $relDir;
            if (!is_dir($absDir) && !mkdir($absDir, 0755, true))
            {
                throw new Exception('无法创建二维码目录');
            }
            $fname = 'ch_' . $channelId . '_' . $qrId . '.png';
            $absFile = $absDir . '/' . $fname;
            if (file_put_contents($absFile, $bin) === false)
            {
                throw new Exception('二维码写入失败');
            }

            $relFile = $relDir . '/' . $fname;
            PropertyDb::update('shop_channel_qrcode', array(
                'gen_status'  => 'SUCCESS',
                'file_path'   => $relFile,
                'fail_reason' => '',
                'updated_at'  => PropertyDb::now(),
            ), '`id`=' . intval($qrId));
        }
        catch (Exception $e)
        {
            PropertyDb::update('shop_channel_qrcode', array(
                'gen_status'  => 'FAILED',
                'fail_reason' => mb_substr($e->getMessage(), 0, 250),
                'updated_at'  => PropertyDb::now(),
            ), '`id`=' . intval($qrId));
            throw $e;
        }

        return self::getOne($qrId);
    }

    public static function getOne($id)
    {
        $row = PropertyDb::fetchOne('SELECT * FROM `shop_channel_qrcode` WHERE `id`=' . intval($id) . ' LIMIT 1');
        if (!$row)
        {
            return null;
        }
        $row['file_url'] = self::toPublicUrl($row['file_path']);
        return $row;
    }

    public static function listByChannel($channelId, $limit = 20)
    {
        $limit = max(1, min(100, intval($limit)));
        $rows = PropertyDb::fetchAll(
            'SELECT * FROM `shop_channel_qrcode` WHERE `channel_id`=' . intval($channelId)
            . ' ORDER BY `id` DESC LIMIT ' . $limit
        );
        foreach ($rows as &$r)
        {
            $r['file_url'] = self::toPublicUrl($r['file_path']);
        }
        return $rows;
    }

    public static function latestSuccess($channelId)
    {
        $row = PropertyDb::fetchOne(
            "SELECT * FROM `shop_channel_qrcode` WHERE `channel_id`=" . intval($channelId)
            . " AND `gen_status`='SUCCESS' ORDER BY `id` DESC LIMIT 1"
        );
        if ($row)
        {
            $row['file_url'] = self::toPublicUrl($row['file_path']);
        }
        return $row;
    }

    /**
     * 删除一条二维码元数据（可选删本地文件）。渠道本身不删；已发出的物料码不受影响。
     */
    public static function delete($id, $removeFile = true)
    {
        $id = intval($id);
        $row = PropertyDb::fetchOne('SELECT * FROM `shop_channel_qrcode` WHERE `id`=' . $id . ' LIMIT 1');
        if (!$row)
        {
            throw new Exception('记录不存在');
        }
        if ($removeFile && !empty($row['file_path']))
        {
            $abs = ROOT_PATH . '/' . ltrim(strval($row['file_path']), '/');
            if (is_file($abs))
            {
                @unlink($abs);
            }
        }
        PropertyDb::query('DELETE FROM `shop_channel_qrcode` WHERE `id`=' . $id . ' LIMIT 1');
        return true;
    }

    private static function toPublicUrl($relPath)
    {
        if (!$relPath)
        {
            return '';
        }
        $base = '';
        if (class_exists('Zero_Registry', false))
        {
            $base = rtrim(strval(Zero_Registry::get('base_url')), '/');
        }
        if ($base === '')
        {
            $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
            $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
            $base = ($https ? 'https://' : 'http://') . $host;
        }
        return $base . '/' . ltrim($relPath, '/');
    }

    /**
     * 直连微信 getwxacodeunlimit（不依赖 Zero_Api_Wechat 是否带 getWxAcodeUnlimit，本机库常缺此方法）
     */
    private static function callWechatUnlimited($scene, $page)
    {
        $cred = self::resolveXcxCredentials();
        $appId = $cred['app_id'];
        $secret = $cred['secret'];
        if ($appId === '' || $secret === '')
        {
            throw new Exception('未配置小程序 wechat_xcx_app_id/secret（请在账户/站点配置中填写正式 AppID 与 AppSecret）');
        }
        if (strlen($appId) < 10 || $appId === '3213' || $secret === '3213')
        {
            throw new Exception('小程序 AppID/Secret 仍为占位值，本地无法向微信申请码；请配置真实小程序凭证后再生成');
        }

        $tokenUrl = 'https://api.weixin.qq.com/cgi-bin/token?grant_type=client_credential'
            . '&appid=' . urlencode($appId) . '&secret=' . urlencode($secret);
        $tokenRaw = self::httpRequest($tokenUrl);
        $tokenJson = json_decode($tokenRaw, true);
        if (!$tokenJson || empty($tokenJson['access_token']))
        {
            $err = is_array($tokenJson)
                ? (isset($tokenJson['errmsg']) ? $tokenJson['errmsg'] : json_encode($tokenJson))
                : 'token 响应为空';
            throw new Exception('获取微信 access_token 失败: ' . $err);
        }
        $accessToken = $tokenJson['access_token'];

        $apiUrl = 'https://api.weixin.qq.com/wxa/getwxacodeunlimit?access_token=' . urlencode($accessToken);
        // 无限码：scene ≤32；page 不带前导 /
        $payload = json_encode(array(
            'scene' => strval($scene),
            'page'  => ltrim(strval($page), '/'),
            'width' => 430,
        ));
        $bin = self::httpRequest($apiUrl, $payload, 'POST');
        if ($bin === false || $bin === '')
        {
            throw new Exception('微信 getwxacodeunlimit 无响应');
        }
        // 失败时微信返回 JSON
        if (isset($bin[0]) && $bin[0] === '{')
        {
            $j = json_decode($bin, true);
            $errmsg = (is_array($j) && isset($j['errmsg'])) ? $j['errmsg'] : substr($bin, 0, 200);
            $errcode = (is_array($j) && isset($j['errcode'])) ? $j['errcode'] : '';
            throw new Exception('微信码生成失败[' . $errcode . ']: ' . $errmsg);
        }
        return $bin;
    }

    /**
     * 优先 Base_ConfigModel；若为占位则回退 account_base_config（本机 shop 配置常为测试占位）
     */
    private static function resolveXcxCredentials()
    {
        $appId = '';
        $secret = '';
        if (class_exists('Base_ConfigModel', false))
        {
            $appId = strval(Base_ConfigModel::getConfig('wechat_xcx_app_id'));
            $secret = strval(Base_ConfigModel::getConfig('wechat_xcx_app_secret'));
        }
        $needFallback = ($appId === '' || $secret === '' || $appId === '3213' || $secret === '3213' || strlen($appId) < 10);
        if ($needFallback)
        {
            try
            {
                $rowId = PropertyDb::fetchOne(
                    "SELECT config_value FROM account_base_config WHERE config_key='wechat_xcx_app_id' LIMIT 1"
                );
                $rowSec = PropertyDb::fetchOne(
                    "SELECT config_value FROM account_base_config WHERE config_key='wechat_xcx_app_secret' LIMIT 1"
                );
                if ($rowId && $rowId['config_value'])
                {
                    $appId = strval($rowId['config_value']);
                }
                if ($rowSec && $rowSec['config_value'])
                {
                    $secret = strval($rowSec['config_value']);
                }
            }
            catch (Exception $e)
            {
                // ignore
            }
        }
        return array('app_id' => $appId, 'secret' => $secret);
    }

    private static function httpRequest($url, $data = '', $method = 'GET')
    {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 8);
        curl_setopt($curl, CURLOPT_TIMEOUT, 20);
        if (strtoupper($method) === 'POST')
        {
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
            curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json; charset=utf-8'));
        }
        $out = curl_exec($curl);
        $errno = curl_errno($curl);
        $err = curl_error($curl);
        curl_close($curl);
        if ($errno)
        {
            throw new Exception('请求微信失败: ' . $err);
        }
        return $out;
    }
}
