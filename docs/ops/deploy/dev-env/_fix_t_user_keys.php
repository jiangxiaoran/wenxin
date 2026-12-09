<?php
/** 修复测站验收号的 user_key（CLI: php56 /tmp/_fix_t_user_keys.php） */
$mysqli = new mysqli('127.0.0.1', 'wfwx', getenv('SVC_DB_PASS') ?: '', 'wfwx', 3306);
if ($mysqli->connect_errno) {
    fwrite(STDERR, $mysqli->connect_error . "\n");
    exit(1);
}
$ids = array(10707, 10708);
foreach ($ids as $uid) {
    srand((double) microtime() * 1000000);
    $user_key = uniqid(rand());
    $uid = (int) $uid;
    $esc = $mysqli->real_escape_string($user_key);
    $mysqli->query("UPDATE account_user_base SET user_key='{$esc}' WHERE user_id={$uid}");
    echo "user_id={$uid} user_key={$user_key}\n";
}