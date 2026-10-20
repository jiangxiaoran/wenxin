<?php
require_once '../configs/config.ini.php';
include  LIB_PATH . "/phpqrcode/phpqrcode.php";

$data = s('data', s('url'));

$w = i('w', 300);
$h = i('h', 300);


if (isset($_REQUEST["d"]))
{
    $file = 'qrcode.png';
    
    header("Content-type: octet/stream");
    header("Content-disposition:attachment;filename=".$file.";");
//header("Content-Length:".filesize($file));

}

$error_correction_level = QR_ECLEVEL_L;//容错级别
$matrix_point_size = $w / 37;//生成图片大小

QRcode::png($data, false, $error_correction_level, $matrix_point_size, 2);

die();
?>