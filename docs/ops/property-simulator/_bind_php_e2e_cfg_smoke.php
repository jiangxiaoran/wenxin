<?php
/** 按 default_profile / tenant 解析 bind_outbound.json，打一枪物业隧道 */
define('ROOT_PATH', dirname(dirname(dirname(__DIR__))));
require_once ROOT_PATH . '/shop/modules/property/services/PropertyBindOutboundClient.php';

$tenant = isset($argv[1]) ? $argv[1] : '';
$cfg = PropertyBindOutboundClient::resolveConfig($tenant);
echo 'tenant=' . ($tenant !== '' ? $tenant : '(default_profile)') . "\n";
echo 'base=' . (isset($cfg['base_url']) ? $cfg['base_url'] : '') . "\n";
echo 'path=' . (isset($cfg['bind_path']) ? $cfg['bind_path'] : '') . "\n";
echo 'secret_set=' . (!empty($cfg['secret_key']) ? 'yes' : 'no') . "\n";

$client = $tenant !== ''
    ? PropertyBindOutboundClient::forTenant($tenant)
    : new PropertyBindOutboundClient();
$resp = $client->bind(array(
    'commId' => 1001,
    'mallMemberId' => 'PHP_E2E_CFG',
    'mobile' => '13800000001',
));
$code = isset($resp['code']) ? $resp['code'] : '';
$cust = (isset($resp['data']) && is_array($resp['data']) && isset($resp['data']['custId']))
    ? $resp['data']['custId'] : '';
$ok = ($code === '0000' && strval($cust) === '9001');
echo "http={$resp['http_status']} code={$code} custId={$cust} msg={$resp['msg']}\n";
echo $ok ? "RESULT: PASS\n" : "RESULT: FAIL\n";
exit($ok ? 0 : 1);
