<?php

chdir(dirname(__FILE__));

//chdir(__DIR__);

require_once '../../configs/config.ini.php';

$is_cli = preg_match("/cli/i", php_sapi_name()) ? true : false;

if($is_cli){

    //BenLai_ProductCategoryModel::getInstance()->syncCategory();
    //BenLai_ProductIdModel::getInstance()->syncProductIds();
    BenLai_ProductModel::getInstance()->syncAllProduct();

    echo "执行成功";


}






?>