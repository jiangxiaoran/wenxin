<?php if (!defined('ROOT_PATH')){exit('No Permission');}
/**
 * @author    yesai
 */
class BenLai_Api
{
    public $gateway_url    = "https://openapi.benlai.com";
    private $clientId      = "B394059759954739";
    private $clientSecret  = "d3643a8bddfc46a690bd822e4b2f4bcd";

    const TOKEN_KEY        = 'bl_access_token';
    const REFRESH_KEY      = 'bl_refresh_token';
    const REFRESH_MAX_TTL  = 86400 * 90;
    const ACCESS_TTL_OFFSET = 180;

    private $cache;

    public function __construct()
    {
        $this->cache = Zero_Cache::create();
    }

    /**
     * 通用请求入口，失效自动重试一次
     */
    public function request($apiPath, $params = [], $method = 'GET', $contentType = 'application/x-www-form-urlencoded')
    {
        $response = $this->realRequest($apiPath, $params, $method, $contentType);
        if ($this->isTokenInvalid($response)) {
            $this->clearInvalidToken();
            $response = $this->realRequest($apiPath, $params, $method, $contentType);
        }
        return $response;
    }

    /**
     * 实际发起请求
     */
    private function realRequest($apiPath, $params = [], $method = 'GET', $contentType = 'application/x-www-form-urlencoded')
    {
        $token = $this->getToken();
        if (!$token) return false;

        $url = rtrim($this->gateway_url, '/') . $apiPath;
        $headers = [
            "Authorization: Bearer " . $token,
            "Cookie: acw_tc=ac11000117424723833833773e00699b699f50f1d54eb1f5365040479dac62"
        ];

        $ch = curl_init();
        if (strtoupper($method) === 'GET' && !empty($params)) {
            $url .= '?' . http_build_query($params);
        }
        if (strtoupper($method) === 'POST') {
            $headers[] = "Content-Type: " . $contentType;
        }

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        if (strtoupper($method) === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            $postData = strpos($contentType, 'application/json') !== false
                ? json_encode($params, JSON_UNESCAPED_UNICODE)
                : http_build_query($params);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        }

        $response = curl_exec($ch);
        curl_close($ch);
        return json_decode($response, true);
    }

    /**
     * 判断令牌失效 code=104
     */
    private function isTokenInvalid($response)
    {
        if (!is_array($response) || !isset($response['code'])) return false;
        return $response['code'] == 104;
    }

    /**
     * 清空失效令牌缓存
     */
    private function clearInvalidToken()
    {
        $this->cache->delete(self::TOKEN_KEY);
        $this->cache->delete(self::REFRESH_KEY);
    }

    /**
     * 获取有效令牌
     */
    public function getToken()
    {
        $token = $this->cache->get(self::TOKEN_KEY);
        if (!empty($token)) return $token;

        $refreshToken = $this->cache->get(self::REFRESH_KEY);
        if (!empty($refreshToken)) {
            $newToken = $this->refreshAccessToken($refreshToken);
            if ($newToken && !empty($newToken['access_token'])) {
                return $newToken['access_token'];
            }
        }
        return $this->getNewTokenAndSave();
    }

    /**
     * 全新申领令牌并缓存
     */
    private function getNewTokenAndSave()
    {
        $tokenInfo = $this->requestNewToken();
        if (!$tokenInfo || empty($tokenInfo['access_token'])) return false;

        $expire = intval($tokenInfo['expires_in']) - self::ACCESS_TTL_OFFSET;
        $this->cache->set(self::TOKEN_KEY, $tokenInfo['access_token'], 0, $expire);
        $this->cache->set(self::REFRESH_KEY, $tokenInfo['refresh_token'], 0, self::REFRESH_MAX_TTL);
        return $tokenInfo['access_token'];
    }

    /**
     * 客户端模式申请令牌
     */
    private function requestNewToken()
    {
        $basic = base64_encode($this->clientId . ':' . $this->clientSecret);
        $headers = [
            "Authorization: Basic " . $basic,
            "Content-Type: application/x-www-form-urlencoded",
            "Cookie: acw_tc=ac11000117424723833833773e00699b699f50f1d54eb1f5365040479dac62"
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->gateway_url . '/token');
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, 'grant_type=client_credentials');
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $res = curl_exec($ch);
        curl_close($ch);
        $result = json_decode($res, true);
        return (isset($result['code']) && $result['code'] === 0) ? $result['value'] : false;
    }

    /**
     * 刷新令牌
     */
    private function refreshAccessToken($refresh_token)
    {
        $basic = base64_encode($this->clientId . ':' . $this->clientSecret);
        $headers = [
            "Authorization: Basic " . $basic,
            "Content-Type: application/x-www-form-urlencoded",
            "Cookie: acw_tc=ac11000117424723833833773e00699b699f50f1d54eb1f5365040479dac62"
        ];

        $post = http_build_query([
            'grant_type'    => 'refresh_token',
            'refresh_token' => $refresh_token
        ]);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->gateway_url . '/token');
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $res = curl_exec($ch);
        curl_close($ch);
        $result = json_decode($res, true);

        if (!isset($result['code']) || $result['code'] !== 0 || empty($result['value'])) {
            $this->clearInvalidToken();
            return false;
        }

        $tokenInfo = $result['value'];
        $expire = intval($tokenInfo['expires_in']) - self::ACCESS_TTL_OFFSET;
        $this->cache->delete(self::REFRESH_KEY);
        $this->cache->set(self::TOKEN_KEY, $tokenInfo['access_token'], 0, $expire);
        $this->cache->set(self::REFRESH_KEY, $tokenInfo['refresh_token'], 0, self::REFRESH_MAX_TTL);
        return $tokenInfo;
    }
}