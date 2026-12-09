<?php
/**
 * 本机上门服务 MVP 闭环冒烟（CLI）
 * php docs/ops/deploy/dev-env/smoke_svc_mvp.php --root=Q:/work/wenxin/code
 */
$is_cli = preg_match('/cli/i', php_sapi_name());
if (!$is_cli) { fwrite(STDERR, "CLI only\n"); exit(1); }

$root = '';
foreach ($argv as $i => $arg) {
    if ($i === 0) continue;
    if (preg_match('/^--root=(.*)$/', $arg, $m)) $root = $m[1];
}
if ($root === '') $root = realpath(dirname(__FILE__) . '/../../../..');
$root = realpath($root);
if (!$root || !is_file($root . '/shop/configs/config.ini.php')) {
    fwrite(STDERR, "Invalid root\n"); exit(1);
}

define('ROOT_PATH', $root);
chdir($root . '/shop');
require_once $root . '/shop/configs/config.ini.php';
require_once $root . '/shop/modules/service/lib/ServiceBootstrap.php';
ServiceBootstrap::load();

function step($n, $ok, $msg) {
    echo ($ok ? '[OK] ' : '[FAIL] ') . $n . ' ' . $msg . "\n";
    if (!$ok) exit(2);
}

try {
    $cat = ServiceCatalogService::saveCategory(array('name' => 'MVP保洁', 'status' => 'ENABLED'));
    step(1, !empty($cat['id']), 'category id=' . $cat['id']);

    $item = ServiceCatalogService::saveItem(array(
        'category_id'  => intval($cat['id']),
        'service_name' => '日常保洁MVP',
        'base_price'   => 100, // 1元
        'status'       => ServiceConstants::ITEM_ON_SALE,
        'pricing_type' => ServiceConstants::PRICING_FIXED,
    ));
    step(2, !empty($item['id']), 'item id=' . $item['id'] . ' price=' . $item['base_price']);

    // 找一个普通用户
    $u = ServiceDb::fetchOne('SELECT user_id FROM account_user_base WHERE user_state=1 ORDER BY user_id DESC LIMIT 1');
    if (!$u) $u = ServiceDb::fetchOne('SELECT user_id FROM account_user_base ORDER BY user_id DESC LIMIT 1');
    step(3, !empty($u['user_id']), 'user_id=' . $u['user_id']);
    $userId = intval($u['user_id']);

    $techUser = ServiceDb::fetchOne('SELECT user_id FROM account_user_base WHERE user_id<>' . $userId . ' ORDER BY user_id DESC LIMIT 1');
    if (!$techUser) $techUser = $u;
    $tech = ServiceTechnicianService::upsert(array(
        'user_id' => intval($techUser['user_id']),
        'real_name' => 'MVP技师',
        'mobile' => '13800000000',
        'audit_status' => 'APPROVED',
        'work_status' => 'ONLINE',
    ));
    ServiceTechnicianService::bindSkill(intval($tech['id']), intval($item['id']), 'APPROVED');
    step(4, !empty($tech['id']), 'technician id=' . $tech['id']);

    $created = ServiceOrderService::create($userId, array(
        'service_id' => intval($item['id']),
        'quantity' => 1,
        'contact_name' => '测试用户',
        'contact_mobile' => '13900001111',
        'appointment_date' => date('Y-m-d', strtotime('+1 day')),
        'appointment_time_slot' => '09:00-11:00',
        'address' => array('detail' => '测试路1号'),
    ));
    $order = $created['order'];
    $payment = $created['payment'];
    step(5, $order['order_status'] === 'PENDING_PAYMENT', 'order ' . $order['order_no']);

    $payRes = ServicePaymentAdapter::mockPaySuccess($payment['payment_no'], 'SYSTEM', 0);
    $order = $payRes['order'];
    step(6, $order['order_status'] === 'PENDING_DISPATCH' && $order['pay_status'] === 'PAID', 'paid');

    $order = ServiceDispatchService::assign(intval($order['id']), intval($tech['id']), 0);
    step(
        7,
        $order['order_status'] === 'ACCEPTED'
            && $order['fulfillment_status'] === ServiceConstants::FULFILL_NOT_STARTED,
        'assigned NOT_STARTED tech=' . $order['technician_id']
    );

    ServiceDispatchService::acceptByTechnician(intval($tech['id']), intval($order['id']));
    $order = ServiceOrderService::getById(intval($order['id']));
    step(
        8,
        $order['fulfillment_status'] === ServiceConstants::FULFILL_WAITING_ARRIVAL,
        'tech accept WAITING_ARRIVAL'
    );

    $order = ServiceFulfillmentService::depart(intval($tech['id']), intval($order['id']));
    step(9, $order['fulfillment_status'] === ServiceConstants::FULFILL_EN_ROUTE, 'depart EN_ROUTE');

    $order = ServiceFulfillmentService::arrive(intval($tech['id']), intval($order['id']));
    $order = ServiceFulfillmentService::start(intval($tech['id']), intval($order['id']));
    $order = ServiceFulfillmentService::complete(intval($tech['id']), intval($order['id']), array('http://example.com/p.jpg'), 'done');
    step(10, $order['order_status'] === 'PENDING_CONFIRM', 'waiting confirm');

    $order = ServiceFulfillmentService::confirmByUser($userId, intval($order['id']));
    step(11, $order['order_status'] === 'COMPLETED', 'COMPLETED');

    step(
        12,
        ServiceBootstrap::proofUploadMaxBytes() >= 20 * 1024 * 1024,
        'proofUploadMaxBytes=' . ServiceBootstrap::proofUploadMaxBytes()
    );

    echo "=== MVP smoke PASS order_no={$order['order_no']} ===\n";
    exit(0);
} catch (Exception $e) {
    echo '[FAIL] ' . $e->getMessage() . "\n";
    exit(2);
}
