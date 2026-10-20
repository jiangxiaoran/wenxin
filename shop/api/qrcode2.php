<?php
error_reporting(0);
function cache_shutdown_error() {
    $_error = error_get_last();
    if ($_error && in_array($_error['type'], array(1, 4, 16, 64, 256, 4096, E_ALL))) {
        echo '<font color=red>你的代码出错了：</font></br>';
        echo '致命错误:' . $_error['message'] . '</br>';
        echo '文件:' . $_error['file'] . '</br>';
        echo '在第' . $_error['line'] . '行</br>';
    }
}
register_shutdown_function("cache_shutdown_error");
require_once '../configs/config.ini.php';
include  LIB_PATH . "/phpqrcode/phpqrcode.php";
$data = "94";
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
//ob_clean();
QRcode::png2($data, false, $error_correction_level, $matrix_point_size, 2);
die();
?>