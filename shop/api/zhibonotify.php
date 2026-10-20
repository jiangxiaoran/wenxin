<?php
require_once '../configs/config.ini.php';
// 腾信视频直播通知地址信息

Zero_Log::log("r=" . json_encode($_REQUEST), 'tenzhibo_callback', Zero_Log::INFO);

/****
$broadcast_id = "2";
$BroadcastBaseModel = Store_BroadcastBaseModel::getInstance();
$where = [];
$where["broadcast_id"] = $broadcast_id;
$boradcastInfo = $BroadcastBaseModel ->findOne($where);
$room_id = $boradcastInfo["room_id"] ;
if($room_id){
    $auther = Store_BroadcastAnchorModel::getInstance();
    $anchor_id = $boradcastInfo["anchor_id"] ;
    $where = [];
    $where["anchor_id"] =  $anchor_id;
    $anchorInfo = $auther ->findOne($where);
    $content = [];
    $content["client_header"] = $anchorInfo["anchor_image"] ? $anchorInfo["anchor_image"] :"主播";
    $content["client_name"] = $anchorInfo["anchor_name"] ? $anchorInfo["anchor_name"] :"主播";
    $content["room_id"] = $room_id;
    $content["type"] = "zhubologinout";
    $payload = json_encode($content);

    $options = array();
    $Client = new \WebSocket\Client("wss://shop.xunyoutest.com:7272",$options);
    $Client ->send($payload);
}
 ****/


$TenZhibo = new TenZhibo();
$TenZhibo  ->stream_callback();