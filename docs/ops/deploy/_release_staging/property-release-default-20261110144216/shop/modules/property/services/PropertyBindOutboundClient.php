<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 商城 → 物业「会员绑定」出站客户端（契约 V1.1）
 * 鉴权：BOSS-TIMESTAMP + body → HMAC-SHA256 → BOSS-TOKEN（小写 hex）
 *
 * 配置：shop/modules/property/config/bind_outbound.json
 * - 扁平字段：单物业时直接写 base_url / bind_path / secret_key
 * - profiles：多物业时按 property_tenant_id 覆盖（见 example）
 * 运行时只读 bind_outbound.json；*.e2e.json 仅为备份样例，不会自动加载
 */
class PropertyBindOutboundClient
{
    private $cfg;

    public function __construct($cfg = null)
    {
        $this->cfg = $cfg ? $cfg : self::resolveConfig('');
    }

    /**
     * 按物业租户取配置（多物业）
     * @param string $propertyTenantId
     * @return PropertyBindOutboundClient
     */
    public static function forTenant($propertyTenantId)
    {
        return new self(self::resolveConfig(strval($propertyTenantId)));
    }

    public static function loadConfig()
    {
        $dir = ROOT_PATH . '/shop/modules/property/config';
        $path = $dir . '/bind_outbound.json';
        if (!is_file($path))
        {
            $path = $dir . '/bind_outbound.example.json';
        }
        if (!is_file($path))
        {
            return array();
        }
        $raw = file_get_contents($path);
        $j = json_decode($raw, true);
        return is_array($j) ? $j : array();
    }

    /**
     * 合并：顶层默认 + profiles[tenant] 或 default_profile
     */
    public static function resolveConfig($propertyTenantId = '')
    {
        $all = self::loadConfig();
        $base = self::extractEndpoint($all);
        $profiles = (isset($all['profiles']) && is_array($all['profiles'])) ? $all['profiles'] : array();

        $propertyTenantId = strval($propertyTenantId);
        if ($propertyTenantId !== '' && isset($profiles[$propertyTenantId]) && is_array($profiles[$propertyTenantId]))
        {
            return array_merge($base, self::extractEndpoint($profiles[$propertyTenantId]));
        }

        if (!empty($all['default_profile']))
        {
            $name = strval($all['default_profile']);
            if (isset($profiles[$name]) && is_array($profiles[$name]))
            {
                return array_merge($base, self::extractEndpoint($profiles[$name]));
            }
        }

        return $base;
    }

    private static function extractEndpoint($arr)
    {
        $keys = array(
            'enabled', 'base_url', 'bind_path', 'secret_key',
            'timeout_sec', 'connect_timeout_sec', 'retry_on_50000', 'retry_interval_sec',
            'silent_jump_require_sign', 'silent_jump_sign_skew_sec', 'silent_jump_sign_secret',
        );
        $out = array(
            'enabled' => false,
            'base_url' => '',
            'bind_path' => '/service/gateway/mall/member/bind',
            'secret_key' => '',
            'timeout_sec' => 10,
            'connect_timeout_sec' => 3,
            'retry_on_50000' => 3,
            'retry_interval_sec' => 1,
            'silent_jump_require_sign' => false,
            'silent_jump_sign_skew_sec' => 600,
            'silent_jump_sign_secret' => '',
        );
        if (!is_array($arr))
        {
            return $out;
        }
        foreach ($keys as $k)
        {
            if (array_key_exists($k, $arr))
            {
                $out[$k] = $arr[$k];
            }
        }
        return $out;
    }

    public function isEnabled()
    {
        return !empty($this->cfg['enabled']) && !empty($this->cfg['base_url']) && !empty($this->cfg['secret_key']);
    }

    public function getConfig()
    {
        return $this->cfg;
    }

    /**
     * @param array $bodyObj 含 mallMemberId、mobile，可选 commId
     * @return array {http_status, code, msg, data, raw}
     */
    public function bind(array $bodyObj)
    {
        if (!$this->isEnabled())
        {
            return array(
                'http_status' => 0,
                'code' => 'CONFIG_DISABLED',
                'msg' => '出站绑定未配置或未启用',
                'data' => null,
                'raw' => '',
            );
        }

        $path = isset($this->cfg['bind_path']) ? $this->cfg['bind_path'] : '/service/gateway/mall/member/bind';
        $url = rtrim($this->cfg['base_url'], '/') . $path;
        $maxRetry = max(1, intval(isset($this->cfg['retry_on_50000']) ? $this->cfg['retry_on_50000'] : 3));
        $interval = max(0, intval(isset($this->cfg['retry_interval_sec']) ? $this->cfg['retry_interval_sec'] : 1));

        $last = null;
        for ($i = 0; $i < $maxRetry; $i++)
        {
            if ($i > 0 && $interval > 0)
            {
                sleep($interval);
            }
            $last = $this->requestOnce($url, $bodyObj);
            $code = isset($last['code']) ? $last['code'] : '';
            if ($code !== '50000' && $last['http_status'] > 0)
            {
                break;
            }
            if ($last['http_status'] === 0 && $i < $maxRetry - 1)
            {
                continue;
            }
            if ($code === '50000' && $i < $maxRetry - 1)
            {
                continue;
            }
            break;
        }
        return $last;
    }

    private function requestOnce($url, array $bodyObj)
    {
        $flags = 0;
        if (defined('JSON_UNESCAPED_UNICODE'))
        {
            $flags |= JSON_UNESCAPED_UNICODE;
        }
        if (defined('JSON_UNESCAPED_SLASHES'))
        {
            $flags |= JSON_UNESCAPED_SLASHES;
        }
        $body = $flags ? json_encode($bodyObj, $flags) : json_encode($bodyObj);
        $timestamp = sprintf('%.0f', microtime(true) * 1000);
        $token = $this->sign($timestamp, $body);

        $connectTimeout = intval(isset($this->cfg['connect_timeout_sec']) ? $this->cfg['connect_timeout_sec'] : 3);
        $timeout = intval(isset($this->cfg['timeout_sec']) ? $this->cfg['timeout_sec'] : 10);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $connectTimeout);
        curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json; charset=UTF-8',
            'BOSS-TOKEN: ' . $token,
            'BOSS-TIMESTAMP: ' . $timestamp,
        ));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        $raw = curl_exec($ch);
        $errno = curl_errno($ch);
        $err = curl_error($ch);
        $http = intval(curl_getinfo($ch, CURLINFO_HTTP_CODE));
        curl_close($ch);

        if ($errno)
        {
            return array(
                'http_status' => 0,
                'code' => 'NETWORK_ERROR',
                'msg' => $err ? $err : ('curl errno ' . $errno),
                'data' => null,
                'raw' => '',
            );
        }

        $payload = json_decode($raw, true);
        if (!is_array($payload))
        {
            return array(
                'http_status' => $http,
                'code' => ($http === 401) ? '40100' : 'BAD_RESPONSE',
                'msg' => ($http === 401) ? '鉴权失败' : '响应非 JSON',
                'data' => null,
                'raw' => strval($raw),
            );
        }

        $msg = '';
        if (isset($payload['msg']))
        {
            $msg = strval($payload['msg']);
        }
        elseif (isset($payload['message']))
        {
            $msg = strval($payload['message']);
        }

        return array(
            'http_status' => $http,
            'code' => isset($payload['code']) ? strval($payload['code']) : (($http === 401) ? '40100' : ''),
            'msg' => $msg,
            'data' => isset($payload['data']) ? $payload['data'] : null,
            'raw' => strval($raw),
        );
    }

    private function sign($timestamp, $body)
    {
        $plain = strval($timestamp) . strval($body);
        return hash_hmac('sha256', $plain, strval($this->cfg['secret_key']));
    }
}
