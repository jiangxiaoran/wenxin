<?php
$m = new mysqli('127.0.0.1', 'wfwx', 'z3hrNypL2spfFn7S@&', 'wfwx', 3307);
$m->set_charset('utf8mb4');
$r = $m->query('SELECT id,parent_id,name,status,sort_order FROM svc_category WHERE deleted_at IS NULL ORDER BY sort_order,id');
while ($row = $r->fetch_assoc()) {
    echo json_encode($row, JSON_UNESCAPED_UNICODE) . "\n";
}
echo "----items----\n";
$r2 = $m->query('SELECT id,category_id,service_name,base_price,status FROM svc_item WHERE deleted_at IS NULL');
while ($row = $r2->fetch_assoc()) {
    echo json_encode($row, JSON_UNESCAPED_UNICODE) . "\n";
}
