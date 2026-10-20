<?php
require_once '../configs/config.ini.php';

parse_str(file_get_contents("php://input"),$_REQUEST);

ksort($_REQUEST);
$str = http_build_query($_REQUEST);
$str= urldecode($str);
$token = strtoupper(MD5($str));
$return = array();
$return['error']   = 0;   //200-成功；非200，需返回错误原因，方便检查接口调用失败原因。
$return['code']    = 200;
$return['token']    = $token;
echo json_encode($return);die;






