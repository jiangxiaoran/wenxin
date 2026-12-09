<?php
$m = new mysqli('127.0.0.1', 'wfwx', 'z3hrNypL2spfFn7S@&', 'wfwx', 3307);
if ($m->connect_errno) {
    fwrite(STDERR, $m->connect_error . "\n");
    exit(1);
}
$m->set_charset('utf8mb4');
$sql = file_get_contents(dirname(__FILE__) . '/../../sql/service/003_local_demo_catalog_seed.sql');
$parts = preg_split('/;\s*[\r\n]+/', $sql);
$ok = 0;
foreach ($parts as $p) {
    $p = trim($p);
    if ($p === '' || preg_match('/^--/', $p) || stripos($p, 'SET NAMES') === 0 || stripos($p, 'SELECT DATABASE') === 0) {
        if (stripos($p, 'SET NAMES') === 0 || stripos($p, 'SELECT DATABASE') === 0) {
            @$m->query($p);
        }
        continue;
    }
    // strip leading comment lines inside chunk
    $lines = explode("\n", $p);
    $clean = array();
    foreach ($lines as $line) {
        if (preg_match('/^\s*--/', $line)) continue;
        $clean[] = $line;
    }
    $p = trim(implode("\n", $clean));
    if ($p === '') continue;
    if (!$m->query($p)) {
        fwrite(STDERR, 'FAIL: ' . $m->error . "\n" . substr($p, 0, 160) . "\n");
        exit(2);
    }
    $ok++;
}
echo "ok=$ok\n";
$r = $m->query('SELECT id,parent_id,name FROM svc_category WHERE deleted_at IS NULL ORDER BY parent_id,sort_order,id');
while ($row = $r->fetch_assoc()) echo $row['id'] . "\t" . $row['parent_id'] . "\t" . $row['name'] . "\n";
echo "----\n";
$r = $m->query('SELECT id,category_id,service_name,status FROM svc_item WHERE deleted_at IS NULL AND status=\'ON_SALE\'');
while ($row = $r->fetch_assoc()) echo $row['id'] . "\t" . $row['category_id'] . "\t" . $row['service_name'] . "\n";
