<?php
/**
 * PropertyBindService → 本机 Mock（对方交付：tenant_001 / 小区1001 / 业主13800000001→9001）
 * 前置：mock_server.py --peer-e2e；_bind_e2e_local_prep.py
 */
error_reporting(E_ALL);
ini_set('display_errors', '1');

$root = realpath(__DIR__ . '/../../..');
define('ROOT_PATH', $root);

require_once ROOT_PATH . '/shop/modules/property/lib/PropertyOpenApiConstants.php';
require_once ROOT_PATH . '/shop/modules/property/lib/PropertyDb.php';
require_once ROOT_PATH . '/shop/modules/property/services/PropertyMemberService.php';
require_once ROOT_PATH . '/shop/modules/property/services/PropertyBindOutboundClient.php';
require_once ROOT_PATH . '/shop/modules/property/services/PropertyBindService.php';

$usersFile = __DIR__ . '/_bind_e2e_local_users.json';
if (!is_file($usersFile))
{
    fwrite(STDERR, "missing $usersFile — run _bind_e2e_local_prep.py first\n");
    exit(2);
}
$meta = json_decode(file_get_contents($usersFile), true);
$channelId = intval($meta['channel_id']);
$commId = intval($meta['comm_id']);
$uid1 = intval($meta['users']['13800000001']);
$uid2 = isset($meta['users']['13800000002']) ? intval($meta['users']['13800000002']) : 0;

$cfg = PropertyBindOutboundClient::resolveConfig('tenant_001');
echo "outbound base={$cfg['base_url']} path={$cfg['bind_path']} secret_set="
    . (!empty($cfg['secret_key']) ? 'yes' : 'no') . "\n";
echo "channel={$channelId} commId={$commId} user1={$uid1} user2={$uid2}\n";

$pass = 0;
$fail = 0;
function check($ok, $msg)
{
    global $pass, $fail;
    echo ($ok ? '[PASS] ' : '[FAIL] ') . $msg . "\n";
    if ($ok) { $pass++; } else { $fail++; }
}

// 1) 业主1
$r1 = PropertyBindService::bindAfterEntry($uid1, '13800000001', $channelId, '', $commId);
$d1 = isset($r1['data']) && is_array($r1['data']) ? $r1['data'] : array();
$pmid1 = '';
if (isset($r1['map_row']['property_member_id']))
{
    $pmid1 = strval($r1['map_row']['property_member_id']);
}
elseif (isset($d1['custId']))
{
    $pmid1 = strval($d1['custId']);
}
check(
    isset($r1['status']) && $r1['status'] === 'SUCCESS' && $pmid1 === '9001',
    '业主1 1001/13800000001 → SUCCESS custId=9001 status=' . (isset($r1['status']) ? $r1['status'] : '-')
    . ' code=' . (isset($r1['code']) ? $r1['code'] : '-')
    . ' pmid=' . $pmid1
    . ' msg=' . (isset($r1['msg']) ? $r1['msg'] : '')
);
echo '  raw=' . json_encode($r1, JSON_UNESCAPED_UNICODE) . "\n";

// 2) 幂等
$r2 = PropertyBindService::bindAfterEntry($uid1, '13800000001', $channelId, '', $commId);
$pmid2 = '';
if (isset($r2['map_row']['property_member_id']))
{
    $pmid2 = strval($r2['map_row']['property_member_id']);
}
elseif (isset($r2['data']['property_member_id']))
{
    $pmid2 = strval($r2['data']['property_member_id']);
}
check(
    isset($r2['status']) && $r2['status'] === 'SUCCESS' && $pmid2 === '9001',
    '幂等再绑 status=' . (isset($r2['status']) ? $r2['status'] : '-') . ' pmid=' . $pmid2
);

// 3) 业主2
if ($uid2 > 0)
{
    $r3 = PropertyBindService::bindAfterEntry($uid2, '13800000002', $channelId, '', $commId);
    $pmid3 = '';
    if (isset($r3['map_row']['property_member_id']))
    {
        $pmid3 = strval($r3['map_row']['property_member_id']);
    }
    elseif (isset($r3['data']['property_member_id']))
    {
        $pmid3 = strval($r3['data']['property_member_id']);
    }
    check(
        isset($r3['status']) && $r3['status'] === 'SUCCESS' && $pmid3 === '9002',
        '业主2 → 9002 status=' . (isset($r3['status']) ? $r3['status'] : '-') . ' pmid=' . $pmid3
        . ' msg=' . (isset($r3['msg']) ? $r3['msg'] : '')
    );
}

// 4) 未开通小区 1002
$r4 = PropertyBindService::bindAfterEntry($uid1, '13800000001', $channelId, '', 1002);
check(
    isset($r4['status']) && $r4['status'] !== 'SUCCESS'
    && (isset($r4['code']) && (strval($r4['code']) === '40001' || strpos(strval($r4['msg']), '40001') !== false || strval($r4['code']) === 'BIND_FAILED' || $r4['status'] === 'FAILED')),
    '未开通小区1002 应失败 status=' . (isset($r4['status']) ? $r4['status'] : '-')
    . ' code=' . (isset($r4['code']) ? $r4['code'] : '-')
    . ' msg=' . (isset($r4['msg']) ? $r4['msg'] : '')
);
echo '  raw4=' . json_encode($r4, JSON_UNESCAPED_UNICODE) . "\n";

// DB 落库
$row = PropertyDb::fetchOne(
    "SELECT property_member_id,link_status,mall_user_id FROM shop_channel_user_map"
    . " WHERE channel_id={$channelId} AND property_tenant_id='tenant_001'"
    . " AND mall_user_id={$uid1} ORDER BY id DESC LIMIT 1"
);
check(
    $row && strval($row['property_member_id']) === '9001' && strval($row['link_status']) === 'LINKED',
    '落库 LINKED property_member_id=9001 got=' . json_encode($row, JSON_UNESCAPED_UNICODE)
);

echo "RESULT: {$pass} PASS / {$fail} FAIL\n";
exit($fail === 0 ? 0 : 1);
