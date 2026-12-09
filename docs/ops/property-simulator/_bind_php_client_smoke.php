<?php
/**
 * 不启整站：仅验证 PropertyBindOutboundClient 对 Mock 的签名与 0000。
 * 用法：php _bind_php_client_smoke.php
 * 先：python mock_server.py（8989）
 */
define('ROOT_PATH', dirname(dirname(dirname(__DIR__))));
require_once ROOT_PATH . '/shop/modules/property/services/PropertyBindOutboundClient.php';

$client = new PropertyBindOutboundClient(array(
    'enabled' => true,
    'base_url' => 'http://127.0.0.1:8989',
    'bind_path' => '/service/gateway/mall/member/bind',
    'secret_key' => 'test-secret-123',
    'timeout_sec' => 10,
    'connect_timeout_sec' => 3,
    'retry_on_50000' => 1,
    'retry_interval_sec' => 0,
));

$resp = $client->bind(array(
    'commId' => 1001,
    'mallMemberId' => 'PHP_SMOKE_001',
    'mobile' => '13800138000',
));

$code = isset($resp['code']) ? $resp['code'] : '';
$cust = (isset($resp['data']) && is_array($resp['data']) && isset($resp['data']['custId']))
    ? $resp['data']['custId'] : '';
$ok = ($code === '0000' && $cust !== '');
echo "http={$resp['http_status']} code={$code} custId={$cust} msg={$resp['msg']}\n";
echo $ok ? "RESULT: PASS\n" : "RESULT: FAIL\n";
exit($ok ? 0 : 1);
