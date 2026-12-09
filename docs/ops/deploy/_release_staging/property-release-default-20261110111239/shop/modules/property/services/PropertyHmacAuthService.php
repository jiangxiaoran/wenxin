<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * HMAC-SHA256 认证 / 时间窗 / nonce 防重放（API 契约 V1.x §3）
 */
class PropertyHmacAuthService
{
    /**
     * @return array client row
     */
    public static function authenticate($method, $requestPath, $rawBody, $headers)
    {
        $clientId  = self::h($headers, 'X-Client-Id');
        $timestamp = self::h($headers, 'X-Timestamp');
        $nonce     = self::h($headers, 'X-Nonce');
        $requestId = self::h($headers, 'X-Request-Id');
        $signature = self::h($headers, 'X-Signature');
        $keyId     = self::h($headers, 'X-Key-Id');

        if ($clientId === '' || $timestamp === '' || $nonce === '' || $requestId === '' || $signature === '' || $keyId === '')
        {
            throw new PropertyOpenApiException(401, 'AUTH_FAILED', '缺少认证头');
        }

        // 兼容秒/毫秒；禁用 intval(毫秒)——32 位 PHP 会溢出成 INT_MAX，误判时间窗
        $tsDigits = preg_replace('/\D+/', '', strval($timestamp));
        if ($tsDigits === '')
        {
            throw new PropertyOpenApiException(401, 'AUTH_FAILED', '时间戳无效');
        }
        if (strlen($tsDigits) >= 13)
        {
            // 毫秒：取前 10 位作秒（2038 前足够；避免 32 位溢出）
            $tsSec = intval(substr($tsDigits, 0, 10));
        }
        else
        {
            $tsSec = intval($tsDigits);
        }

        if (abs(time() - $tsSec) > PropertyOpenApiConstants::TIMESTAMP_SKEW_SECONDS)
        {
            throw new PropertyOpenApiException(401, 'AUTH_FAILED', '时间戳超出允许窗口');
        }

        $client = PropertyDb::fetchOne(
            "SELECT * FROM `shop_property_api_client` WHERE `client_id`='" . PropertyDb::escape($clientId) . "'"
            . " AND `key_id`='" . PropertyDb::escape($keyId) . "' LIMIT 1"
        );

        if (!$client || $client['status'] !== 'ACTIVE')
        {
            throw new PropertyOpenApiException(401, 'AUTH_FAILED', '客户端或密钥无效');
        }

        if (!empty($client['allowed_ips']))
        {
            $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
            $allow = array_map('trim', explode(',', $client['allowed_ips']));
            if ($ip && !in_array($ip, $allow, true))
            {
                throw new PropertyOpenApiException(403, 'PERMISSION_DENIED', 'IP 不在白名单');
            }
        }

        $bodyHash = hash('sha256', $rawBody === null ? '' : $rawBody);
        $canonical = strtoupper($method) . "\n"
            . $requestPath . "\n"
            . $timestamp . "\n"
            . $nonce . "\n"
            . $requestId . "\n"
            . $bodyHash;

        $expect = hash_hmac('sha256', $canonical, $client['secret']);
        if (!self::hashEquals(strtolower($expect), strtolower($signature)))
        {
            throw new PropertyOpenApiException(401, 'AUTH_FAILED', '签名校验失败');
        }

        self::consumeNonce($clientId, $nonce, $requestId, $tsSec);

        return $client;
    }

    private static function consumeNonce($clientId, $nonce, $requestId, $tsSec)
    {
        $now = PropertyDb::now();
        $expires = date('Y-m-d H:i:s', $tsSec + PropertyOpenApiConstants::TIMESTAMP_SKEW_SECONDS + 60);

        // 清理过期（轻量）
        try
        {
            PropertyDb::query("DELETE FROM `shop_property_api_nonce` WHERE `expires_at`<'" . PropertyDb::escape($now) . "' LIMIT 200");
        }
        catch (Exception $e)
        {
            // ignore cleanup failure
        }

        try
        {
            PropertyDb::insert('shop_property_api_nonce', array(
                'client_id'   => $clientId,
                'nonce'       => $nonce,
                'request_id'  => $requestId,
                'expires_at'  => $expires,
                'created_at'  => $now,
            ));
        }
        catch (Exception $e)
        {
            throw new PropertyOpenApiException(401, 'AUTH_FAILED', 'nonce 重放或冲突');
        }
    }

    private static function h($headers, $name)
    {
        $key = strtolower($name);
        foreach ($headers as $k => $v)
        {
            if (strtolower($k) === $key)
            {
                return trim(is_array($v) ? $v[0] : $v);
            }
        }
        // 常见 CGI 形式
        $serverKey = 'HTTP_' . strtoupper(str_replace('-', '_', $name));
        if (isset($_SERVER[$serverKey]))
        {
            return trim($_SERVER[$serverKey]);
        }
        return '';
    }

    private static function hashEquals($a, $b)
    {
        if (function_exists('hash_equals'))
        {
            return hash_equals($a, $b);
        }
        if (strlen($a) !== strlen($b))
        {
            return false;
        }
        $r = 0;
        $len = strlen($a);
        for ($i = 0; $i < $len; $i++)
        {
            $r |= ord($a[$i]) ^ ord($b[$i]);
        }
        return $r === 0;
    }
}
