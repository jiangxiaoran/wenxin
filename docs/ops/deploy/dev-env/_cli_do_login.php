<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
chdir('/home/wwwroot/default');
$_SERVER['REQUEST_METHOD'] = 'POST';
$acct = isset($argv[1]) ? $argv[1] : '18881486058';
$pwd  = isset($argv[2]) ? $argv[2] : 'svcTech123456';
$_POST = array(
    'user_account'  => $acct,
    'user_password' => $pwd,
);
$_REQUEST['ctl'] = 'Login';
$_REQUEST['met'] = 'doLogin';
$_REQUEST['typ'] = 'json';
$_GET = $_REQUEST;
include '/home/wwwroot/default/account.php';