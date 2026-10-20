<?php
require_once '../../configs/config.ini.php';

$is_cli = preg_match("/cli/i", php_sapi_name()) ? true : false;

if($is_cli){

    WY_WYSkuModel::getInstance()->getGoodsSkuID();

    echo "执行成功";


}






?>