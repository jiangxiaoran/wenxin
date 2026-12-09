<?php
define('ROOT_PATH', realpath(__DIR__ . '/../../..'));
require_once ROOT_PATH . '/shop/modules/property/services/PropertyBindOutboundClient.php';

$client = PropertyBindOutboundClient::forTenant('tenant_001');
$cfg = $client->getConfig();
echo "secret=[" . $cfg['secret_key'] . "]\n";
echo "base=" . $cfg['base_url'] . " path=" . $cfg['bind_path'] . "\n";

$bodyObj = array(
    'mallMemberId' => '10709',
    'mobile' => '13800000001',
    'commId' => 1001,
);
$flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
$body = json_encode($bodyObj, $flags);
$ts = '1730700000000';
$sign = hash_hmac('sha256', $ts . $body, $cfg['secret_key']);
echo "body=$body\n";
echo "sign=$sign\n";

$resp = $client->bind($bodyObj);
echo "live http={$resp['http_status']} code={$resp['code']} msg={$resp['msg']}\n";
echo "data=" . json_encode($resp['data']) . "\n";
