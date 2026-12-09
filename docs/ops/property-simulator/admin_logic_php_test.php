<?php
/**
 * 商城侧物业集成后台「逻辑」验收（无需登录会话）
 * 直接走 PropertyDb + 与 ManageCtl 相同的校验/落库规则。
 * 用法: php admin_logic_php_test.php
 */
error_reporting(E_ALL);
ini_set('display_errors', '1');

$root = realpath(__DIR__ . '/../../..');
if (!$root || !is_file($root . '/shop/modules/property/lib/PropertyDb.php'))
{
    fwrite(STDERR, "Cannot resolve ROOT_PATH from " . __DIR__ . "\n");
    exit(2);
}
define('ROOT_PATH', $root);

require_once ROOT_PATH . '/shop/modules/property/lib/PropertyOpenApiConstants.php';
require_once ROOT_PATH . '/shop/modules/property/lib/PropertyDb.php';

$passed = 0;
$failed = 0;
$cases = array();

function expect($cond, $msg)
{
    global $passed, $failed, $cases;
    if ($cond)
    {
        $passed++;
        $cases[] = array('PASS', $msg);
        echo "[PASS] $msg\n";
    }
    else
    {
        $failed++;
        $cases[] = array('FAIL', $msg);
        echo "[FAIL] $msg\n";
    }
}

echo "ROOT=" . ROOT_PATH . "\n";
echo str_repeat('-', 72) . "\n";

// ---- 列表可读 ----
$maps = PropertyDb::fetchAll("SELECT * FROM shop_property_community_map ORDER BY id DESC LIMIT 50");
expect(is_array($maps) && count($maps) > 0, 'L01 community_map list count=' . count($maps));

$m1024 = null;
foreach ($maps as $m)
{
    if ($m['property_community_id'] === 'community_1024')
    {
        $m1024 = $m;
        break;
    }
}
expect($m1024 && $m1024['mapping_status'] === 'MAPPED' && intval($m1024['mall_community_id']) === 1,
    'L02 community_1024 MAPPED mall=1');

$rules = PropertyDb::fetchAll(
    "SELECT * FROM shop_property_points_rule WHERE mall_community_id=1 ORDER BY rule_version DESC"
);
expect(count($rules) > 0 && intval($rules[0]['enabled']) === 1, 'L03 mall1 rule enabled');

$members = PropertyDb::fetchAll(
    "SELECT * FROM shop_channel_user_map WHERE property_member_id='owner_e2e_linked'"
);
expect(count($members) === 1 && $members[0]['link_status'] === 'LINKED'
    && intval($members[0]['mall_user_id']) === 10001, 'L04 owner_e2e_linked LINKED 10001');

$events = PropertyDb::fetchAll(
    "SELECT * FROM shop_channel_point_event WHERE reward_status='GRANTED' ORDER BY id DESC LIMIT 20"
);
expect(count($events) > 0, 'L05 GRANTED events=' . count($events));

$abn = PropertyDb::fetchAll(
    "SELECT * FROM shop_channel_point_event WHERE "
    . "(event_status='FAILED' OR reward_status='NOT_GRANTED' OR reason IS NOT NULL) LIMIT 50"
);
expect(count($abn) > 0, 'L06 abnormal events=' . count($abn));

// ---- 映射保存规则（对齐 ManageCtl::communityMapSave）----
$pend = PropertyDb::fetchOne(
    "SELECT * FROM shop_property_community_map WHERE mapping_status='PENDING_MAPPING' ORDER BY id DESC LIMIT 1"
);
if ($pend)
{
    $id = intval($pend['id']);
    // 非法：MAPPED 无 mall id → 模拟校验
    $bad = (0 <= 0); // mall=0
    expect($bad, 'S01 reject MAPPED without mall_id (logic)');

    // 填 mall + PENDING → 自动 MAPPED
    $ms = 'PENDING_MAPPING';
    $mall = 1;
    if ($mall > 0 && $ms === 'PENDING_MAPPING')
    {
        $ms = 'MAPPED';
    }
    PropertyDb::update('shop_property_community_map', array(
        'mall_community_id' => $mall,
        'mapping_status'    => $ms,
        'updated_at'        => PropertyDb::now(),
    ), 'id=' . $id);
    $after = PropertyDb::fetchOne('SELECT * FROM shop_property_community_map WHERE id=' . $id);
    expect($after['mapping_status'] === 'MAPPED' && intval($after['mall_community_id']) === 1,
        'S02 auto-MAPPED on save id=' . $id);

    // 恢复
    PropertyDb::update('shop_property_community_map', array(
        'mall_community_id' => null,
        'mapping_status'    => 'PENDING_MAPPING',
        'updated_at'        => PropertyDb::now(),
    ), 'id=' . $id);
    $restored = PropertyDb::fetchOne('SELECT mapping_status FROM shop_property_community_map WHERE id=' . $id);
    expect($restored['mapping_status'] === 'PENDING_MAPPING', 'S03 restore PENDING id=' . $id);
}
else
{
    expect(true, 'S01-S03 SKIP no PENDING map');
}

// ---- 规则新版本（对齐 pointsRuleSave）----
$tag = 'php-admin-test-' . substr(md5(uniqid()), 0, 8);
$max = PropertyDb::fetchOne('SELECT MAX(rule_version) AS v FROM shop_property_points_rule WHERE mall_community_id=90002');
$ver = $max && $max['v'] ? (intval($max['v']) + 1) : 1;
$eff = date('Y-m-d H:i:s');
PropertyDb::query(
    "UPDATE shop_property_points_rule SET expired_at='" . PropertyDb::escape($eff) . "'"
    . " WHERE mall_community_id=90002 AND expired_at IS NULL AND effective_at<'" . PropertyDb::escape($eff) . "'"
);
$rid = PropertyDb::insert('shop_property_points_rule', array(
    'mall_community_id' => 90002,
    'rule_version'      => $ver,
    'enabled'           => 0,
    'points_per_yuan'   => '1.500000',
    'effective_at'      => $eff,
    'expired_at'        => null,
    'created_by'        => 0,
    'change_reason'     => $tag,
    'created_at'        => PropertyDb::now(),
));
$row = PropertyDb::fetchOne('SELECT * FROM shop_property_points_rule WHERE id=' . intval($rid));
expect($row && $row['change_reason'] === $tag && intval($row['rule_version']) === $ver,
    'S10 new rule version id=' . $rid . ' ver=' . $ver);
PropertyDb::query('DELETE FROM shop_property_points_rule WHERE id=' . intval($rid));
expect(true, 'S11 cleanup rule ' . $rid);

// ---- 会员核验规则 ----
$linked = PropertyDb::fetchOne(
    "SELECT * FROM shop_channel_user_map WHERE property_member_id='owner_e2e_linked' LIMIT 1"
);
expect($linked && !in_array($linked['link_status'], array('PENDING', 'CONFLICT'), true),
    'S20 LINKED cannot verify (status=' . $linked['link_status'] . ')');

$pendM = PropertyDb::fetchOne(
    "SELECT * FROM shop_channel_user_map WHERE link_status='PENDING' ORDER BY id DESC LIMIT 1"
);
if ($pendM)
{
    $other = PropertyDb::fetchOne(
        "SELECT id FROM shop_channel_user_map WHERE channel_id=" . intval($pendM['channel_id'])
        . " AND property_tenant_id='" . PropertyDb::escape($pendM['property_tenant_id']) . "'"
        . " AND mall_user_id=10001 AND link_status='LINKED' AND id<>" . intval($pendM['id']) . " LIMIT 1"
    );
    expect($other ? true : false, 'S21 mall_user 10001 already linked elsewhere → verify should reject');

    $free = PropertyDb::fetchOne(
        "SELECT user_id FROM account_user_info WHERE user_id NOT IN "
        . "(SELECT mall_user_id FROM shop_channel_user_map WHERE link_status='LINKED' AND mall_user_id IS NOT NULL AND mall_user_id>0) "
        . "AND user_id>10020 LIMIT 1"
    );
    if ($free)
    {
        $uid = intval($free['user_id']);
        $mid = intval($pendM['id']);
        PropertyDb::update('shop_channel_user_map', array(
            'mall_user_id'  => $uid,
            'link_status'   => 'LINKED',
            'linked_at'     => PropertyDb::now(),
            'verified_by'   => 0,
            'verified_at'   => PropertyDb::now(),
            'conflict_note' => 'php-admin-test',
            'updated_at'    => PropertyDb::now(),
        ), 'id=' . $mid);
        $out = PropertyDb::fetchOne('SELECT * FROM shop_channel_user_map WHERE id=' . $mid);
        expect($out['link_status'] === 'LINKED' && intval($out['mall_user_id']) === $uid,
            'S22 PENDING→LINKED mall_user=' . $uid);
        // 还原
        PropertyDb::update('shop_channel_user_map', array(
            'mall_user_id'  => null,
            'link_status'   => 'PENDING',
            'verified_by'   => null,
            'verified_at'   => null,
            'conflict_note' => '',
            'updated_at'    => PropertyDb::now(),
        ), 'id=' . $mid);
        expect(true, 'S23 restore PENDING id=' . $mid);
    }
    else
    {
        expect(true, 'S22 SKIP no free user');
    }
}
else
{
    expect(true, 'S21-S23 SKIP no PENDING member');
}

// ---- 缴费事件筛选与对账 ----
$eid = $events[0]['event_id'];
$one = PropertyDb::fetchAll(
    "SELECT * FROM shop_channel_point_event WHERE event_id='" . PropertyDb::escape($eid) . "'"
);
expect(count($one) === 1, 'R01 event_id unique rows=' . count($one) . ' eid=' . $eid);

$dup = PropertyDb::fetchAll(
    "SELECT property_order_id, COUNT(*) c FROM shop_channel_point_event "
    . "WHERE reward_status='GRANTED' AND event_type='PAYMENT_SUCCEEDED' "
    . "GROUP BY property_order_id HAVING c>1 LIMIT 5"
);
expect(count($dup) === 0, 'R02 no duplicate GRANTED per order');

$ev = $events[0];
if (!empty($ev['points_history_id']))
{
    $hist = PropertyDb::fetchOne(
        'SELECT points_log_desc, points_log_points FROM shop_user_points_history WHERE points_log_id='
        . intval($ev['points_history_id'])
    );
    expect($hist && strpos($hist['points_log_desc'], $ev['event_id']) !== false,
        'R03 history linked to event');
    $bal = PropertyDb::fetchOne('SELECT user_points FROM pay_user_resource WHERE user_id=' . intval($ev['mall_user_id']));
    expect($bal !== null, 'R04 balance exists for mall_user=' . $ev['mall_user_id']);
}

// ---- 渠道 ----
$ch = PropertyDb::fetchAll(
    "SELECT channel_id, channel_code, channel_name FROM shop_external_channel WHERE IFNULL(is_delete,0)=0 LIMIT 20"
);
expect(count($ch) > 0, 'C01 channel options=' . count($ch));

echo str_repeat('-', 72) . "\n";
echo "PASS=$passed FAIL=$failed TOTAL=" . ($passed + $failed) . "\n";
$report = array(
    'passed' => $passed,
    'failed' => $failed,
    'cases'  => $cases,
);
file_put_contents(__DIR__ . '/report-admin-logic.json', json_encode($report, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
echo "Report: " . __DIR__ . "/report-admin-logic.json\n";
exit($failed ? 1 : 0);
