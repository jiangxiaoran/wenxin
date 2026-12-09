<?php
/**
 * 测站 T：创建可账密登录的验收会员 svctech / svcuser，并将技师档案绑到 svctech。
 * php56 SVC_DB_PASS=... /tmp/_seed_t_svc_accounts.php
 */
error_reporting(E_ALL);
ini_set('display_errors', '1');

$pass = getenv('SVC_DB_PASS') ?: '';
$mysqli = new mysqli('127.0.0.1', 'wfwx', $pass, 'wfwx', 3306);
if ($mysqli->connect_errno) {
    fwrite(STDERR, $mysqli->connect_error . "\n");
    exit(1);
}
$mysqli->set_charset('utf8mb4');

function mk_creds($plain)
{
    srand((double) microtime() * 1000000);
    $salt = uniqid(rand());
    $user_key = uniqid(rand());
    $user_token = uniqid(rand());
    $user_password = md5($salt . md5($plain));
    return array($salt, $user_key, $user_token, $user_password);
}

function ensure_user($mysqli, $account, $plain, $nickname)
{
    $esc_acc = $mysqli->real_escape_string($account);
    $r = $mysqli->query("SELECT user_id FROM account_user_base WHERE user_account='{$esc_acc}' LIMIT 1");
    if ($r && ($row = $r->fetch_assoc())) {
        list($salt, $user_key, $user_token, $hpw) = mk_creds($plain);
        $uid = (int) $row['user_id'];
        $mysqli->query(
            "UPDATE account_user_base SET user_salt='{$salt}',user_key='{$user_key}',user_token='{$user_token}',"
            . "user_password='{$hpw}',user_state=2,rights_group_id=1,user_level_id=1 WHERE user_id={$uid}"
        );
        echo "update user {$account} uid={$uid}\n";
        return $uid;
    }
    list($salt, $user_key, $user_token, $hpw) = mk_creds($plain);
    $now = date('Y-m-d H:i:s');
  $mysqli->query(
        "INSERT INTO account_user_base (user_account,user_password,user_nickname,user_state,user_key,user_salt,user_token,"
        . "rights_group_id,user_is_admin,user_runner,user_runner_state,user_level_id) VALUES "
        . "('{$esc_acc}','{$hpw}','{$mysqli->real_escape_string($nickname)}',2,'{$user_key}','{$salt}','{$user_token}',"
        . "1,0,1001,1001,1)"
    );
    $uid = (int) $mysqli->insert_id;
    $mysqli->query(
        "INSERT INTO account_user_login (user_id,user_reg_time,user_reg_ip,user_lastlogin_time,user_lastlogin_ip,user_count_login)"
        . " VALUES ({$uid},'{$now}','127.0.0.1','{$now}','127.0.0.1',0)"
    );
    $mysqli->query("INSERT INTO account_user_info (user_id,user_mobile,user_level_id) VALUES ({$uid},'{$esc_acc}',1)");
    $mysqli->query(
        "INSERT INTO account_user_bind_connect (user_id,bind_id,bind_type,bind_active) VALUES ({$uid},'{$esc_acc}',1,1)"
        . " ON DUPLICATE KEY UPDATE bind_active=1"
    );
    echo "create user {$account} uid={$uid}\n";
    return $uid;
}

$tech_uid = ensure_user($mysqli, 'svctech', 'svcTech123456', '测站技师');
$user_uid = ensure_user($mysqli, 'svcuser', 'svcUser123456', '测站客户');

$r = $mysqli->query("SELECT id FROM svc_technician WHERE deleted_at IS NULL ORDER BY id ASC LIMIT 1");
if ($r && ($t = $r->fetch_assoc())) {
    $tid = (int) $t['id'];
    $mysqli->query("UPDATE svc_technician SET user_id={$tech_uid},audit_status='APPROVED',work_status='ONLINE' WHERE id={$tid}");
    echo "bind svc_technician.id={$tid} -> user_id={$tech_uid}\n";
}

echo "DONE tech={$tech_uid} user={$user_uid}\n";