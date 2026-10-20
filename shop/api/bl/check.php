<?php
/* 
 *网易严选接收推送
 */
require_once '../../configs/config.ini.php';


echo 'success';

die;

// 接口接收处理
$raw  = file_get_contents('php://input');
$post = json_decode($raw, true);
if (!$post || empty($post['data']) || strtolower($post['encryptType'])!=='sm4') {
    exit('error');
}

$plain = BenLai_Sm4::decrypt($post['data']);
if ($plain !== false) {
    // 业务逻辑处理
    echo 'success';
}

die();


